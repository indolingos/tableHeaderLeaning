<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '201040505';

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

        $this->lang->load('app_lang', 'indonesia');

        $this->load->model($this->global['folder'].'/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan_backup_13122024()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $ibagian   = $this->input->post('ibagian', TRUE);

        $enamazona     = $this->input->post('enamazona', TRUE);
        $enamazonanew = '';
        
        $enamalorong     = $this->input->post('enamalorong', TRUE);
        $enamalorongnew = '';

        $enamarak     = $this->input->post('enamarak', TRUE);
        $enamaraknew = '';

        $enamatingkatrak     = $this->input->post('enamatingkatrak', TRUE);
        $enamatingkatraknew = '';

        $jmlzona     = $this->input->post('jmlzona', TRUE);
        $jmllorong     = $this->input->post('jmllorong', TRUE);
        $jmlrak     = $this->input->post('jmlrak', TRUE);
        $jmltingkatrak     = $this->input->post('jmltingkatrak', TRUE);
        
        if ($enamazona != '' && $enamalorong != '' && $enamarak != '' && $enamatingkatrak != '' && $jmlzona != '' && $jmllorong != '' && $jmlrak != '' && $jmltingkatrak != '' && $ibagian != ''){
            $this->db->trans_begin();
            $enamazonasplit = preg_split("/\s+/", $enamazona);
            foreach ($enamazonasplit as $w) {
                $enamazonanew .= mb_substr($w, 0, 1);
            }

            $enamalorongsplit = preg_split("/\s+/", $enamalorong);
            foreach ($enamalorongsplit as $w) {
                $enamalorongnew .= mb_substr($w, 0, 1);
            }
            
            $enamaraksplit = preg_split("/\s+/", $enamarak);
            foreach ($enamaraksplit as $w) {
                $enamaraknew .= mb_substr($w, 0, 1);
            }

            $enamatingkatraksplit = preg_split("/\s+/", $enamatingkatrak);
            foreach ($enamatingkatraksplit as $w) {
                $enamatingkatraknew .= mb_substr($w, 0, 1);
            }

            $numberzona = $this->mmaster->cek_kode_zona($enamazonanew);
            $numberlorong = $this->mmaster->cek_kode_lorong($enamalorongnew);
            $numberrak = $this->mmaster->cek_kode_rak($enamaraknew);
            $numbertingkatrak = $this->mmaster->cek_kode_tingkat_rak($enamatingkatraknew);
            $countzona = strlen($enamazonanew);
            $countlorong = strlen($enamalorongnew);
            $countrak = strlen($enamaraknew);
            $counttingkatrak = strlen($enamatingkatraknew);
            for($a = 1; $a <= $jmlzona; $a++) {
                $numberzona++;
                $enamazonapad = $enamazonanew /* . str_pad("$numberzona", 7-$countzona, '0', STR_PAD_LEFT) */;
                $ezonanamewithnumber = $enamazona;
                $id_zona = $this->mmaster->insertzona($enamazonapad,$ezonanamewithnumber,$ibagian);
                for($i = 1; $i <= $jmllorong; $i++) {
                    $numberlorong++;
                    $enamalorongpadtmp = $enamalorongnew . str_pad("$numberlorong", 2, '0', STR_PAD_LEFT);
                    $enamalorongpad = $enamazonapad . '-' . $enamalorongpadtmp;
                    $elorongnamewithnumber = $enamalorong . ' ' . $numberlorong;
                    $id_lorong = $this->mmaster->insertlorong($enamalorongpad,$elorongnamewithnumber,$id_zona);
                    for($u = 1; $u <= $jmlrak; $u++) {
                        $numberrak++;
                        $enamarakpadtmp = $enamaraknew . str_pad("$numberrak", 2, '0', STR_PAD_LEFT);
                        $enamarakpad = $enamazonapad . '-' . $enamalorongpadtmp . '-' .  $enamarakpadtmp;
                        $eraknamewithnumber = $enamarak . ' ' . $numberrak;
                        $id_rak = $this->mmaster->insertrak($enamarakpad,$eraknamewithnumber,$id_lorong);
                        $numbertingkatrak = 0;
                        for($e = 1; $e <= $jmltingkatrak; $e++) {
                            $numbertingkatrak++;
                            $enamatingkatrakpadtmp = $enamatingkatraknew . str_pad("$numbertingkatrak", 2, '0', STR_PAD_LEFT);
                            $enamatingkatrakpad = $enamazonapad . '-' . $enamalorongpadtmp . '-' . $enamarakpadtmp . '-' . $enamatingkatrakpadtmp;
                            $etingkatraknamewithnumber = $enamatingkatrak . ' ' . $numbertingkatrak;
                            $id_tingkatrak = $this->mmaster->inserttingkatrak($enamatingkatrakpad,$etingkatraknamewithnumber,$id_rak);
                        }
                    }
                }
            }
            /* echo '<pre>';
            var_dump($enamazonapad);
            echo '</pre>'; */
            /* die; */
            
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data '.$this->global['title'].' Nama Set : Zona = '.$enamazona.', Lorong = '.$enamalorong.', Rak = '.$enamarak.', Tingkat Rak = '.$enamatingkatrak);
                $data = array(
                    'sukses'  => true,
                    'kode'    => 'Nama Set : Zona = '.$enamazona.', Lorong = '.$enamalorong.', Rak = '.$enamarak.', Tingkat Rak = '.$enamatingkatrak
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function simpan()
    {

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $ibagian   = $this->input->post('ibagian', TRUE);

        $enamazona     = $this->input->post('enamazona', TRUE);
        $enamazonanew = '';
        
        $enamalorong     = $this->input->post('enamalorong', TRUE);
        $enamalorongnew = '';

        $enamarak     = $this->input->post('enamarak', TRUE);
        $enamaraknew = '';

        $enamatingkatrak     = $this->input->post('enamatingkatrak', TRUE);
        $enamatingkatraknew = '';

        $jmlzona     = $this->input->post('jmlzona', TRUE);
        $jmllorong     = $this->input->post('jmllorong', TRUE);
        $jmlrak     = $this->input->post('jmlrak', TRUE);
        $jmltingkatrak     = $this->input->post('jmltingkatrak', TRUE);
        
        if ($enamazona != '' && $enamalorong != '' && $enamarak != '' && $jmlzona != '' && $jmllorong != '' && $jmlrak != '' && $ibagian != ''){
            $this->db->trans_begin();
            $enamazonasplit = preg_split("/\s+/", $enamazona);
            foreach ($enamazonasplit as $w) {
                $enamazonanew .= mb_substr($w, 0, 1);
            }

            $enamalorongsplit = preg_split("/\s+/", $enamalorong);
            foreach ($enamalorongsplit as $w) {
                $enamalorongnew .= mb_substr($w, 0, 1);
            }
            
            $enamaraksplit = preg_split("/\s+/", $enamarak);
            foreach ($enamaraksplit as $w) {
                $enamaraknew .= mb_substr($w, 0, 1);
            }

            $enamatingkatraksplit = preg_split("/\s+/", $enamatingkatrak);
            foreach ($enamatingkatraksplit as $w) {
                $enamatingkatraknew .= mb_substr($w, 0, 1);
            }

            $numberzona = $this->mmaster->cek_kode_zona($enamazonanew);
            $numberlorong = $this->mmaster->cek_kode_lorong($enamalorongnew);
            $numberrak = $this->mmaster->cek_kode_rak($enamaraknew);
            $numbertingkatrak = $this->mmaster->cek_kode_tingkat_rak($enamatingkatraknew);
            $countzona = strlen($enamazonanew);
            $countlorong = strlen($enamalorongnew);
            $countrak = strlen($enamaraknew);
            $counttingkatrak = strlen($enamatingkatraknew);
            for($a = 1; $a <= $jmlzona; $a++) {
                $numberzona++;
                $enamazonapad = $enamazonanew /* . str_pad("$numberzona", 7-$countzona, '0', STR_PAD_LEFT) */;
                $ezonanamewithnumber = $enamazona;
                $id_zona = $this->mmaster->insertzona($enamazonapad,$ezonanamewithnumber,$ibagian);
                for($i = 1; $i <= $jmllorong; $i++) {
                    $numberlorong++;
                    $enamalorongpadtmp = $enamalorongnew . str_pad("$numberlorong", 2, '0', STR_PAD_LEFT);
                    $enamalorongpad = $enamazonapad . '-' . $enamalorongpadtmp;
                    $elorongnamewithnumber = $enamalorong . ' ' . $numberlorong;
                    $id_lorong = $this->mmaster->insertlorong($enamalorongpad,$elorongnamewithnumber,$id_zona);
                    for($u = 1; $u <= $jmlrak; $u++) {
                        $numberrak++;
                        $enamarakpadtmp = $enamaraknew . str_pad("$numberrak", 2, '0', STR_PAD_LEFT);
                        $enamarakpad = $enamazonapad . '-' . $enamalorongpadtmp . '-' .  $enamarakpadtmp;
                        $eraknamewithnumber = $enamarak . ' ' . $numberrak;
                        $id_rak = $this->mmaster->insertrak($enamarakpad,$eraknamewithnumber,$id_lorong);
                        $numbertingkatrak = 0;
                        for($e = 1; $e <= $jmltingkatrak; $e++) {
                            $numbertingkatrak++;
                            $enamatingkatrakpadtmp = $enamatingkatraknew . str_pad("$numbertingkatrak", 2, '0', STR_PAD_LEFT);
                            $enamatingkatrakpad = $enamazonapad . '-' . $enamalorongpadtmp . '-' . $enamarakpadtmp . '-' . $enamatingkatrakpadtmp;
                            $etingkatraknamewithnumber = $enamatingkatrak . ' ' . $numbertingkatrak;
                            $id_tingkatrak = $this->mmaster->inserttingkatrak($enamatingkatrakpad,$etingkatraknamewithnumber,$id_rak);
                        }
                    }
                }
            }
            /* echo '<pre>';
            var_dump($enamazonapad);
            echo '</pre>'; */
            /* die; */
            
            if($this->db->trans_status() === False){
                $this->db->trans_rollback();
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_commit();
                $this->Logger->write('Simpan Data '.$this->global['title'].' Nama Set : Zona = '.$enamazona.', Lorong = '.$enamalorong.', Rak = '.$enamarak.', Tingkat Rak = '.$enamatingkatrak);
                $data = array(
                    'sukses'  => true,
                    'kode'    => 'Nama Set : Zona = '.$enamazona.', Lorong = '.$enamalorong.', Rak = '.$enamarak.', Tingkat Rak = '.$enamatingkatrak
                );
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan', $data);  
    }

    public function ceknamazona()
    {
        $data = $this->mmaster->ceknamazona($this->input->post('kode',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function bagian()
    {
        $filter = [];
        //$lokasi = $this->input->get('lokasi');
            $data = $this->mmaster->bagian($this->input->get('q'));
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->id,  
                    'text' => $key->e_bagian_name,
                );
            }
            echo json_encode($filter);
    }
}

/* End of file Cform.php */