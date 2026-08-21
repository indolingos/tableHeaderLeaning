<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Cform extends CI_Controller
{
    public $global = [];
    public $i_menu = "2010911";

    public function __construct()
    {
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
        $this->global['title'] = $data[0]['e_menu'];
        $this->id_company = $this->session->userdata('id_company');

        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index()
    {

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title']
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vform', $data);
    }

    function data()
    {
        echo $this->mmaster->data($this->i_menu,$this->global['folder']);
    }

    public function tambah()
    {
        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],    
            'menu'       => $this->mmaster->listMenu()->result()            
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function simpan()
    {
        $this->db->trans_begin();

        $e_question  = $this->input->post('e_question', TRUE);
        $e_answer  = $this->input->post('e_answer', TRUE);
        $e_keyword  = $this->input->post('e_keyword', TRUE);

        $answer_cleaned = str_replace(['<p>', '</p>'], ['', '<br>'], $e_answer);
        $answer_cleaned = trim($answer_cleaned);
        $answer_cleaned = preg_replace('/<br>$/', '', $answer_cleaned);
        
        // INSERT HEADER
        $id_header = $this->mmaster->insert($e_question, $answer_cleaned, $e_keyword);

        // INSERT ITEM
        $i_menu  = $this->input->post('i_menu', TRUE);
        if (!empty($i_menu)) {
            foreach ($i_menu as $menu) {
                $dataItem = [
                    'id_document' => $id_header,
                    'i_menu'      => $menu
                ];
                $this->db->insert('tr_faq_item', $dataItem);
            }
        }

        // UPLOAD FILE
        if (isset($_FILES['faq_file']) && !empty($_FILES['faq_file']['name'][0])) {
            $file = $_FILES['faq_file'];
            $e_path_info  = $this->input->post('e_path_info', TRUE);

            foreach ($file['name'] as $key => $nama_file) {
                $tmp_name = $file['tmp_name'][$key];
                $upload = $this->mmaster->uploadDocument($tmp_name, $nama_file);

                $path_file = null;
                if ($upload['status'] == 200) {
                    $path_file = $upload['filename'];
                } else {
                    echo json_encode([
                        'sukses' => false,
                        'message' => "Maaf, File Gagal di Upload."
                    ]); 
                    return;
                }
            
                $this->db->insert('tr_faq_file', [
                    'id_document' => $id_header,
                    'e_path_file' => $path_file,
                    'e_path_info' => $e_path_info[$key], 
                ]);
            }
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data FAQ Gagal Disimpan.'
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data FAQ Berhasil Disimpan.'
            );
        }

        echo json_encode($data); 
    }

    public function edit()
    {
        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Edit ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
            'file'       => $this->mmaster->getFile($id),
            'menu'       => $this->mmaster->listMenu()->result()
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformupdate', $data);
    }

    public function update()
    {
        $this->db->trans_begin();

        $id  = $this->input->post('id', TRUE);
        $e_question  = $this->input->post('e_question', TRUE);
        $e_answer  = $this->input->post('e_answer', TRUE);
        $e_keyword  = $this->input->post('e_keyword', TRUE);

        $answer_cleaned = str_replace(['<p>', '</p>'], ['', '<br>'], $e_answer);
        $answer_cleaned = trim($answer_cleaned);
        $answer_cleaned = preg_replace('/<br>$/', '', $answer_cleaned);
        
        // UPDATE HEADER
        $this->mmaster->update($id, $e_question, $e_answer, $e_keyword);

        // UPDATE ITEM
        $this->db->where('id_document', $id);
        $this->db->delete('tr_faq_item');

        $i_menu  = $this->input->post('i_menu', TRUE);
        if (!empty($i_menu)) {
            foreach ($i_menu as $menu) {
                $dataItem = [
                    'id_document' => $id,
                    'i_menu'      => $menu
                ];
                $this->db->insert('tr_faq_item', $dataItem);
            }
        }

        // UPLOAD FILE
        if (isset($_FILES['faq_file']) && !empty($_FILES['faq_file']['name'])) {
            $idFile = $this->input->post('id_file');
            $e_path_file_old = $this->input->post("e_path_file_old");
            $e_path_info  = $this->input->post('e_path_info', TRUE);
            foreach ($idFile as $key => $file_id) {
    
                $path_file = $e_path_file_old[$key];
    
                $tmp_name = $_FILES["faq_file"]["tmp_name"][$key];
                $nama_file = $_FILES["faq_file"]["name"][$key];
    
                // CEK APAKAH TERDAPAT FILE APA TIDAK
                if ($tmp_name) {
                    
                    // JIKA ADA MAKA UPLOAD
                    $upload = $this->mmaster->uploadDocument($tmp_name, $nama_file, $path_file);
    
                    if ($upload['status'] == 200) {
    
                        $path_file = $upload['filename'];
                        
                        /** CEK APAKAH MEMILIKI ID FILE ATAU TIDAK, JIKA IYA MAKA UPDATE DATA, JIKA TIDAK MAKA INSERT DATA */
                        if ($file_id) {
                            $dataFile = [
                                'e_path_file' => $path_file,
                                'e_path_info' => $e_path_info[$key], 
                            ];
                            $this->db->where('id', $file_id);
                            $this->db->update('tr_faq_file', $dataFile);
                        } else {
                            $this->db->insert('tr_faq_file', [
                                'id_document' => $id,
                                'e_path_file' => $path_file,
                                'e_path_info' => $e_path_info[$key], 
                            ]);
                        }
                        
                    } else {
                        echo json_encode([
                            'sukses' => false,
                            'message' => "Maaf, File Gagal di Upload."
                        ]); 
                        return;
                    }
    
                // JIKA TIDAK MAKA UPDATE KETERANGAN NYA SAJA
                } else {
    
                    // KALO GADA ID NYA YA GABISA DIUPDATE LAH!!
                    if ($file_id) {
                        $dataFile = [
                            'e_path_info' => $e_path_info[$key], 
                        ];
                        $this->db->where('id', $file_id);
                        $this->db->update('tr_faq_file', $dataFile);
                    }
                }
            }
        }

        if ($this->db->trans_status() === False){
            $this->db->trans_rollback();
            $data = array(
                'sukses' => false,
                'message' => 'Data FAQ Gagal Diperbarui.'
            );
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Simpan Data '.$this->global['title']);
            $data = array(
                'sukses'  => true,
                'message' => 'Data FAQ Berhasil Diperbarui.'
            );
        }

        echo json_encode($data); 
    }

    public function deleteFile()
    {
        $idFile = $this->input->post('idFile');
        $path = $this->db->query("select * from tr_faq_file where id = $idFile")->row();

        $query = $this->db->query("select i_link, api_key, e_path_write from tr_link_apifile where f_status = true order by 1 desc limit 1")->row();

        $post_fields = [
            'api_key' => $query->api_key,
            'remove_old_path' => $path->e_path_file
        ];

        $url_server_b = "https://53.dialoguegroup.net/restapi/api/ApiFile/unlinkFile";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url_server_b);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {

            // JIKA BERHASIL HAPUS FILE, hapus juga datanya di database
            $this->db->where('id', $idFile);
            $this->db->delete('tr_faq_file');
        
            $response = [
                'status' => true
            ];
        } else {
            $response = [
                'status' => false
            ];
        }

        echo json_encode($response);
    }

    public function view()
    {
        $id = $this->uri->segment(4);

        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "View ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'data'       => $this->mmaster->getData($id)->row(),
            'file'       => $this->mmaster->getFile($id),
            'menu'       => $this->mmaster->listMenu()->result()
        );

        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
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
            if($this->db->trans_status()=== False){
                $this->db->trans_rollback();
            } else {
                $this->db->trans_commit();
                $this->Logger->write('Update status '.$this->global['title'].' Id : '.$id);
                echo json_encode($data);
            }
        }
    }
}

/* End of file Cform.php */