<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '20305';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->departement  = $this->session->i_departement;
        $this->company      = $this->session->id_company;
        $this->id_company   = $this->session->id_company;
        $this->level        = $this->session->i_level;
        $this->username     = $this->session->username;

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];

        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(4);
            if ($dto == '') {
                $dto = date('m-Y');
            }
        }
        
        $prev = date('m-Y', strtotime("01-".$dto . '-1 month'));
        $next = date('m-Y', strtotime("01-".$dto . '+1 month'));

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dto'       => $dto,
            'prev'       => $prev,
            'next'       => $next,
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data(){
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(4);
            if ($dto == '') {
                $dto = date('m-Y');
            }
        }
        echo $this->mmaster->data($this->i_menu, $this->global['folder'], $dto);
    }

    /* Closing */
	public function closing()
	{
		/** Cek Hak Akses, Apakah User Bisa Hapus */
		$data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

		$this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
		$id = $this->input->post('id', TRUE);
		$periode = date('Ym', strtotime('01-'.$this->input->post('periode', true)));
        $periodeakhir = $this->input->post('periode_akhir', true);
        if($periodeakhir != '') {
		    $periodeoriakhir = '01-'.$periodeakhir;
            $periodeakhir = date("Ym", strtotime('01-'.$periodeakhir));
        } else {
		    $periodeoriakhir = '';
            $periodeakhir = date("Ym", strtotime("-1 month"));
        }
		$periodeori = '01-'.$this->input->post('periode', true);

        $checktransaksigantung = $this->mmaster->checktransaksigantung($id, $periode, $periodeori, $periodeakhir);

        if(count($checktransaksigantung) > 0) {
            $data = array(
                'sukses' => false,
                'message' => $checktransaksigantung
            );
        } else {
            if ($this->form_validation->run() == false) {
                $data = array(
                    'sukses' => false,
                    'message' => null
                );
            } else {
                $this->db->trans_begin();
                $this->mmaster->closing($id, $periode, $periodeori, $periodeakhir, $periodeoriakhir);
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                        'message' => null
                    );
                } else {
                    $this->db->trans_commit();
                    $this->Logger->write('Closing Data ' . $this->global['title'] . ' Id : ' . $id . ' Periode : ' . $periode);
                    $data = array(
                        'sukses' => true,
                        'message' => null
                    );
                }
            }
        }
		echo json_encode($data);
	}

	public function openclosing()
	{
		/** Cek Hak Akses, Apakah User Bisa Hapus */
		$data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

		$this->form_validation->set_rules('id', 'id', 'trim|required|min_length[0]');
		$id = $this->input->post('id', TRUE);
		$periode = date('Ym', strtotime('01-'.$this->input->post('periode', true)));
		$periodeori = '01-'.$this->input->post('periode', true);
		if ($this->form_validation->run() == false) {
			$data = array(
				'sukses' => false,
			);
		} else {
			$this->db->trans_begin();
			$this->mmaster->open_closing($id, $periode);
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$data = array(
					'sukses' => false,
				);
			} else {
				$this->db->trans_commit();
				$this->Logger->write('Open Closing Data ' . $this->global['title'] . ' Id : ' . $id . ' Periode : ' . $periode);
				$data = array(
					'sukses' => true,
				);
			}
		}
		echo json_encode($data);
	}

    public function status()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->input->post('id', TRUE);
        if ($id=='') {
            $id = $this->uri->segment(4);
        }
        if ($id!='') {
            $this->db->trans_begin();
            $data = $this->mmaster->status($id);
            if(($this->db->trans_status()=== False)){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }

    public function tambah()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Tambah ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
        );


        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idept     = $this->input->post('idept', TRUE); 
        $edept = $this->input->post('edept', TRUE);  

        if ($idept != '' && $edept != ''){
            $cekada = $this->mmaster->cek_data($idept);
            if($cekada->num_rows() > 0){
                $data = array(
                    'sukses' => false
                );
            }else{
                $this->Logger->write('Simpan Data '.$this->global['title'].' Kode : '.$idept);
                $this->mmaster->insert($idept, $edept);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $edept
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idept = $this->uri->segment('4');

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'data'          => $this->mmaster->cek_data($idept)->row(),
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }

    public function update()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $idept     = $this->input->post('idept', TRUE); 
        $edept = $this->input->post('edept', TRUE);         

        if ($idept != '' && $edept != ''){
            $cekada = $this->mmaster->cek_data($idept);
            if($cekada->num_rows() > 0){                
                $this->mmaster->update($idept, $edept);
                $data = array(
                    'sukses'    => true,
                    'kode'      => $idept
                );
            }else{
                $data = array(
                    'sukses' => false
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }
}
/* End of file Cform.php */