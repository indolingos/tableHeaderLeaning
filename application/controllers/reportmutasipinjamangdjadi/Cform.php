<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2050120';

    public function __construct(){
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->load->library('fungsi');

        $this->load->model($this->global['folder'].'/mmaster');
    }
    
    public function index(){
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => $this->global['title'], 
            'title_list' => 'List '.$this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vmainform', $data);
    }
    public function gudang(){
        $filter = [];
        $data = $this->mmaster->getbagian();
        foreach ($data->result() as $ibagian) {
            $filter[] = array(
                'id'    => $ibagian->i_bagian,
                'text'  => $ibagian->e_bagian_name,
            );
        }
        echo json_encode($filter);
    }

    public function partner(){
       
        $dfrom = $this->input->get('dawal');
        $tmp=explode("-",$dfrom);
            $th=$tmp[2];
            $bl=$tmp[1];
            $hr=$tmp[0];
            $periode = $bl.$th;

            $data = $this->mmaster->partner(str_replace("'","",$this->input->get('q')), $this->input->get('ibagian'), $this->input->get('dawal'), $this->input->get('dakhir'), $periode);
            if ($data->num_rows()>0) {
                 $filter[]= array(
                            'id'    => 'ALL',
                            'text'  => 'Semua Partner',
                        );
                $group   = [];
                $arr     = [];
                foreach ($data->result() as $key) {
                    $arr[] = $key->type_partner;
                }
                $unique_data = array_unique($arr);
                foreach($unique_data as $val) {
                    $child  = [];
                    foreach ($data->result() as $row) {
                        if ($val==$row->type_partner) {
                            $child[] = array(
                                'id' => $row->id_partner.'|'.$row->type_partner, 
                                'text' => $row->e_partner, 
                            );
                        }
                    }
                    $filter[] = array(
                        'id' => 0,
                        'text' => strtoupper($val),
                        'children' => $child
                    );
                }
            } else {
                $filter[] = array(
                    'id'   => null,
                    'text' => "Tidak Ada Data"
                );
            }
        // } else {
        //     $filter[] = array(
        //         'id'   => null,
        //         'text' => "Jenis Tujuan & Internal / Eksternal Harus Dipilih!"
        //     );
        // }
        echo json_encode($filter);
    }

    public function getkategori(){
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getkategori();
        if($query->num_rows()>0) {
            $c  = "";
            $spb = $query->result();
            foreach($spb as $row) {
                $c.="<option value=".$row->i_kode_kelompok." >".$row->e_nama_kelompok."</option>";
            }
            $kop  = "<option value=\"KTB\">  Semua Kategori Barang  ".$c."</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function getjenis(){
        $ikelompok = $this->input->post('ikelompok');
        $ibagian = $this->input->post('ibagian');
        $query = $this->mmaster->getjenis($ikelompok,$ibagian);
        if($query->num_rows()>0) {
            $c  = "";
            $spb = $query->result();
            foreach($spb as $row) {
                $c.="<option value=".$row->i_type_code." >".$row->e_type_name."</option>";
            }
            $kop  = "<option value=\"JNB\">  Semua Jenis Barang  ".$c."</option>";
            echo json_encode(array(
                'kop'   => $kop
            ));
        }else{
            $kop  = "<option value=\"\">Data Kosong</option>";
            echo json_encode(array(
                'kop'    => $kop,
                'kosong' => 'kopong'
            ));
        }
    }

    public function view(){

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id_company = $this->session->userdata('id_company');
        $ibagian    = $this->input->post("ibagian",true);
        $jnsbarang  = $this->input->post("jnsbarang",true);
        $ikelompok  = $this->input->post("ikelompok",true);

        $awal = DateTime::createFromFormat('d-m-Y', $this->input->post("dfrom",true));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->input->post("dto",true));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'dfrom'         => $this->input->post("dfrom",true),
            'dto'           => $this->input->post("dto",true),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang)->result(),
        );
        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }

    public function cetak(){

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $id_company     = $this->session->userdata('id_company');
        $ibagian        = $this->uri->segment(4);
        $jnsbarang      = $this->uri->segment(5);
        $ikelompok      = $this->uri->segment(6);
        $idpartner      = $this->uri->segment(7);
        $typepartner    = $this->uri->segment(8);

        $awal = DateTime::createFromFormat('d-m-Y', $this->uri->segment(9));
        $akhir   = DateTime::createFromFormat('d-m-Y', $this->uri->segment(10));

        $dfrom = $awal->format('Y-m-d');
        $dto = $akhir->format('Y-m-d');
        $d_jangka_awal = $awal->format('Y-m-01');
        $i_periode = $awal->format('Ym');
        $d_jangka_akhir = $awal->modify('-1 day')->format('Y-m-d');

        if ($d_jangka_awal == $dfrom) {
            $d_jangka_awal = '9999-01-01';
            $d_jangka_akhir = '9999-01-31';
        }
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "View ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'bagian'        => $this->mmaster->bacabagian($ibagian)->row(),
            'dfrom'         => $this->uri->segment(9),
            'dto'           => $this->uri->segment(10),
            'kategori'      => $this->mmaster->kategoribarang($ikelompok, $id_company)->row(),
            'jenis'         => $this->mmaster->jenisbarang($jnsbarang, $id_company)->row(),
            'partner'       => $this->mmaster->bacapartner($idpartner, $typepartner, $id_company)->row(),
            'data2'         => $this->mmaster->cek_datadet($id_company, $i_periode, $d_jangka_awal, $d_jangka_akhir, $dfrom, $dto, $ibagian, $ikelompok, $jnsbarang, $idpartner, $typepartner)->result(),
        );
        $this->Logger->write('Membuka Menu Cetak '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformprint', $data);
    }
}
/* End of file Cform.php */