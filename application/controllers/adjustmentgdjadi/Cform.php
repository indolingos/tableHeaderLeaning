<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
/* use PhpOffice\PhpSpreadsheet\Style\Fill; */
use PhpOffice\PhpSpreadsheet\Style\Style;
/* use PhpOffice\PhpSpreadsheet\Style\Alignment; */
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

if (function_exists('opcache_reset')) {
    opcache_reset();
}
class Cform extends CI_Controller {

    public $global = array();
    public $i_menu = '2050117';

    public function __construct()
    {
        parent::__construct();
        cek_session();
        
        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $this->departement = $this->session->i_departement;
        $this->company = $this->session->id_company;
        $this->level = $this->session->i_level;
        $this->username = $this->session->username;
        $this->f_include_print = $this->session->f_include_print;
        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title'] = $data[0]['e_menu'];
        $this->load->library('fungsi');
        $this->load->model($this->global['folder'].'/mmaster');
    }
    

    public function index(){
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
            if ($dfrom == '') {
                $dfrom = '01-' . date('m-Y');
            }
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
            if ($dto == '') {
                $dto = date('d-m-Y');
            }
        }

        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
            'dfrom'     => $dfrom,
            'dto'       => $dto,
        );

        $this->Logger->write('Membuka Menu '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformlist', $data);
    }

    function data(){
        $dfrom = $this->input->post('dfrom', TRUE);
        if ($dfrom == '') {
            $dfrom = $this->uri->segment(4);
        }
        $dto = $this->input->post('dto', TRUE);
        if ($dto == '') {
            $dto = $this->uri->segment(5);
        }

        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);
		echo $this->mmaster->data($this->global['folder'],$this->i_menu, $dfrom, $dto);
    }

    public function kelompok()
    {
        $filter = [];
        if ($this->input->get('ibagian')!='') {
            $data = $this->mmaster->kelompok($this->input->get('q'),$this->input->get('ibagian'));
            $filter[] = array(
                'id'   => 'all',  
                'text' => 'Semua Kategori',
            );
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->i_kode_kelompok,  
                    'text' => ucwords(strtolower($key->e_nama_kelompok)),
                );
            }          
            echo json_encode($filter);
        }else{            
            echo json_encode($filter);
        }
    }

    public function jenis()
    {
        $filter = [];
        if ($this->input->get('ibagian')!='') {
            $data = $this->mmaster->jenis($this->input->get('q'),$this->input->get('ikategori'),$this->input->get('ibagian'));
            $filter[] = array(
                'id'   => 'all',  
                'text' => 'Semua Jenis',
            );
            foreach($data->result() as $key){
                $filter[] = array(
                    'id'   => $key->i_type_code,  
                    'text' => ucwords(strtolower($key->e_type_name)),
                );
            }          
            echo json_encode($filter);
        }else{            
            echo json_encode($filter);
        }
    }

    public function material()
    {
        $filter = [];
        if ($this->input->get('ibagian')!='') {
            $data = $this->mmaster->material(str_replace("'","",$this->input->get('q')),$this->input->get('ikategori'),$this->input->get('ijenis'),$this->input->get('ibagian'));
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'   => $row->id,
                    'text' => $row->i_product_base.' - '.$row->e_product_basename,
                );
            }
            echo json_encode($filter);
        }else{
            echo json_encode($filter);
        }
    }
    
    public function produk()
    {
        $filter = [];
        $data = $this->mmaster->produk(str_replace("'","",$this->input->get('q')));
        foreach ($data->result() as $row) {
            $filter[] = array(
                'id'   => $row->id,
                'text' => $row->i_product_base.' - '.$row->e_product_basename,
            );
        }
        echo json_encode($filter);
    }
    
    public function tambah(){

        $data = check_role($this->i_menu, 1);
        if(!$data){
            redirect(base_url(),'refresh');
        }
        $data = array(
            'folder'     => $this->global['folder'],
            'title'      => "Tambah ".$this->global['title'],
            'title_list' => 'List '.$this->global['title'],
            'bagian'     => $this->mmaster->bagian()->result(),
            'number'     => "ADJ-".date('ym')."-000001",
            'dfrom'      => $this->uri->segment(4),
            'dto'        => $this->uri->segment(5),
        );

        $this->Logger->write('Membuka Menu Tambah '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformadd', $data);
    }

    public function number() {
        $number = "";
        if ($this->input->post('tgl', TRUE) != '') {
            $number = $this->mmaster->runningnumber(date('ym', strtotime($this->input->post('tgl', TRUE))),date('Y', strtotime($this->input->post('tgl', TRUE))),$this->input->post('ibagian', TRUE));
        }
        echo json_encode($number);
    }

    public function cekkode() {
        $data = $this->mmaster->cek_kode($this->input->post('kode',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    public function cekkodeedit() {
        $data = $this->mmaster->cek_kodeedit($this->input->post('kode',TRUE),$this->input->post('kodeold',TRUE),$this->input->post('ibagian',TRUE));
        if ($data->num_rows()>0) {
            echo json_encode(1);
        }else{
            echo json_encode(0);
        }
    }

    /*----------  CARI BARANG  ----------*/

    public function simpan()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post('ibagian', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $ddocument  = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);

        if ($idocument!='' && $ddocument!='' && $ibagian != '' && $jml>0) {
            $i_material  = $this->input->post('imaterial[]', true);
            $i_kode      = $this->input->post('ikode[]', true);
            $n_quantity  = str_replace(',','',$this->input->post('nquantity[]', true));
            $e_remark    = $this->input->post('eremark[]', true);
            $cekdata     = $this->mmaster->cek_kode($idocument,$ibagian);
            if ($cekdata->num_rows() > 0) {
                $data = array(
                    'sukses' => false,
                );
            } else {
                $this->db->trans_begin();
                $id = $this->mmaster->runningid();
                $this->mmaster->simpan($id, $idocument, $ddocument, $ibagian, $eremarkh);

                // var_dump($id,$idocument,$ddocument,$ibagian,$eremarkh);
                // die();
                $no = 0;
                foreach ($i_material as $imaterial) {
                    $imaterial  = $imaterial;
                    $ikode      = $i_kode[$no];
                    $nquantity  = $n_quantity[$no];
                    $eremark    = $e_remark[$no];
                    if (($imaterial != '' || $imaterial != null)) {
                        $this->mmaster->simpandetail($id, $imaterial, $nquantity, $eremark);
                    }
                    $no++;
                }
                //die();
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                    $this->Logger->write('Simpan Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }

        $this->load->view('pesan2', $data);
    }

     public function update() {
        $data = check_role($this->i_menu, 3);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $ibagian    = $this->input->post('ibagian', TRUE);
        $id    = $this->input->post('id', TRUE);
        $idocument  = $this->input->post('idocument', TRUE);
        $idocumentold  = $this->input->post('idocumentold', TRUE);
        $ddocument  = $this->input->post('ddocument', TRUE);
        if ($ddocument != '') {
            $ddocument = date('Y-m-d', strtotime($ddocument));
        }
        $eremarkh   = $this->input->post('eremarkh', TRUE);
        $jml        = $this->input->post('jml', TRUE);
       
        if ($idocument!='' && $ddocument!='' && $ibagian != '' && $jml>0) {
            $i_material  = $this->input->post('imaterial[]', true);
            $i_kode      = $this->input->post('ikode[]', true);
            $n_quantity  = str_replace(',','',$this->input->post('nquantity[]', true));
            $e_remark    = $this->input->post('eremark[]', true);
            $cekdata     = $this->mmaster->cek_kode($idocumentold,$ibagian);
            if ($cekdata->num_rows()==0) {
                $data = array(
                    'sukses' => false,
                );
            }else{
                $this->db->trans_begin();
                $this->mmaster->updateheader($id,$idocument,$ddocument,$ibagian,$eremarkh);
                $this->mmaster->deletedetail($id);

                $no = 0;
                foreach ($i_material as $imaterial) {
                    $imaterial  = $imaterial;
                    $nquantity  = $n_quantity[$no];
                    $eremark    = $e_remark[$no];
                    if (($imaterial != '' || $imaterial != null)) {
                        $this->mmaster->simpandetail($id,$imaterial,$nquantity,$eremark);
                    }
                    $no++;
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    $data = array(
                        'sukses' => false,
                    );
                } else {
                    $this->db->trans_commit();
                    $data = array(
                        'sukses' => true,
                        'kode'   => $idocument,
                        'id'     => $id
                    );
                    $this->Logger->write('Update Data ' . $this->global['title'] . ' Id : ' . $id);
                }
            }
        }else{
            $data = array(
                'sukses' => false,
            );
        }
        $this->load->view('pesan2', $data);
    }



    public function changestatus() {
        $id = $this->input->post('id', true);
        $istatus = $this->input->post('istatus', true);
        $this->db->trans_begin();
        $this->mmaster->changestatus($id, $istatus);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode (false);
        } else {
            $this->db->trans_commit();
            $this->Logger->write('Update Status ' . $this->global['folder'] . ' Menjadi : ' . $istatus . ' No : ' . $id);
            echo json_encode (true);
        }
   }  


   /*----------  MEMBUKA MENU EDIT  ----------*/
    
    public function edit()
    {

        $data = check_role($this->i_menu, 3);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "ADJ-".date('ym')."-123456",
        );

        $this->Logger->write('Membuka Menu Edit '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformedit', $data);
    }


     /*----------  MEMBUKA MENU Approve  ----------*/
    
    public function approval()
    {

        $data = check_role($this->i_menu, 7);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "ADJ-".date('ym')."-123456",
        );

        $this->Logger->write('Membuka Menu Approve '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformapprove', $data);
    }



    public function view(){

        $data = check_role($this->i_menu, 2);
        if(!$data){
            redirect(base_url(),'refresh');
        }

        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Edit ".$this->global['title'],
            'title_list'    => 'List '.$this->global['title'],
            'id'            => $this->uri->segment(4),
            'dfrom'         => $this->uri->segment(5),
            'dto'           => $this->uri->segment(6),
            'bagian'        => $this->mmaster->bagian()->result(),
            'data'          => $this->mmaster->dataedit($this->uri->segment(4))->row(),
            'datadetail'    => $this->mmaster->dataeditdetail($this->uri->segment(4))->result(),
            'number'        => "ADJ-".date('ym')."-123456",
        );
        
        $this->Logger->write('Membuka Menu View '.$this->global['title']);

        $this->load->view($this->global['folder'].'/vformview', $data);
    }


    public function audit_db_functions()
    {
        $data['results'] = $this->auditPostgresFunctionsFull(
            $this->db,
            [
                APPPATH . 'controllers',
                APPPATH . 'models'
            ]
        );

        $this->load->view($this->global['folder'].'/_vformaudit', $data);
    }

    function auditPostgresFunctions($db, $scanDirs = [])
    {
        // 1. Get DB functions
        $sql = "
            SELECT p.proname AS function_name
            FROM pg_proc p
            JOIN pg_namespace n ON n.oid = p.pronamespace
            WHERE n.nspname NOT IN ('pg_catalog', 'information_schema')
        ";

        $functions = array_column($db->query($sql)->result_array(), 'function_name');

        // 2. Read all PHP files
        $code = '';
        foreach ($scanDirs as $dir) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir)
            );

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $code .= file_get_contents($file->getPathname());
                }
            }
        }

        // 3. Match function usage
        $result = [];
        foreach ($functions as $fn) {
            $used = preg_match('/\b' . preg_quote($fn, '/') . '\s*\(/i', $code);
            $result[] = [
                'function' => $fn,
                'status'   => $used ? 'USED' : 'UNUSED'
            ];
        }

        return $result;
    }


    function auditPostgresFunctionsFull($db, array $scanDirs)
    {
        /* -------------------------------------------------
        * 1. All DB functions
        * ------------------------------------------------- */
        $functions = array_column(
            $db->query("
                SELECT p.proname
                FROM pg_proc p
                JOIN pg_namespace n ON n.oid = p.pronamespace
                WHERE n.nspname NOT IN ('pg_catalog', 'information_schema')
            ")->result_array(),
            'proname'
        );

        /* -------------------------------------------------
        * 2. Function → Function calls (POSITION based)
        * ------------------------------------------------- */
        $dbCallMap = [];

        $q = $db->query("
            SELECT DISTINCT
                f1.proname AS target_function,
                f2.proname AS called_by_function
            FROM pg_proc f1
            JOIN pg_proc f2 ON f1.oid <> f2.oid
            JOIN pg_namespace n1 ON n1.oid = f1.pronamespace
            JOIN pg_namespace n2 ON n2.oid = f2.pronamespace
            WHERE n1.nspname NOT IN ('pg_catalog', 'information_schema')
            AND n2.nspname NOT IN ('pg_catalog', 'information_schema')
            AND POSITION(
                    f1.proname || '('
                    IN pg_get_functiondef(f2.oid)
                ) > 0
        ");

        foreach ($q->result_array() as $r) {
            $dbCallMap[$r['target_function']][] = $r['called_by_function'];
        }

        /* -------------------------------------------------
        * 3. Function → Trigger usage (CATALOG SAFE)
        * ------------------------------------------------- */
        $triggerMap = [];

        $q = $db->query("
            SELECT
                p.proname  AS function_name,
                t.tgname   AS trigger_name,
                c.relname  AS table_name
            FROM pg_trigger t
            JOIN pg_proc p ON p.oid = t.tgfoid
            JOIN pg_class c ON c.oid = t.tgrelid
            JOIN pg_namespace n ON n.oid = p.pronamespace
            WHERE NOT t.tgisinternal
            AND n.nspname NOT IN ('pg_catalog', 'information_schema')
        ");

        foreach ($q->result_array() as $r) {
            $triggerMap[$r['function_name']][] =
                $r['trigger_name'] . ' @ ' . $r['table_name'];
        }

        /* -------------------------------------------------
        * 4. Scan application PHP code
        * ------------------------------------------------- */
        $code = '';
        foreach ($scanDirs as $dir) {
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dir)
            );
            foreach ($it as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $code .= file_get_contents($file->getPathname());
                }
            }
        }

        /* -------------------------------------------------
        * 5. Merge & classify
        * ------------------------------------------------- */
        $result = [];

        foreach ($functions as $fn) {
            $usedInApp     = preg_match('/\b' . preg_quote($fn, '/') . '\s*\(/i', $code);
            $usedInDb      = isset($dbCallMap[$fn]);
            $usedInTrigger = isset($triggerMap[$fn]);

            $result[] = [
                'function'      => $fn,
                'used_app'      => $usedInApp ? 'YES' : 'NO',
                'used_db'       => $usedInDb ? 'YES' : 'NO',
                'used_trigger'  => $usedInTrigger ? 'YES' : 'NO',
                'called_by'     => $dbCallMap[$fn] ?? [],
                'trigger_info' => $triggerMap[$fn] ?? [],
                'final_status' =>
                    ($usedInApp || $usedInDb || $usedInTrigger)
                        ? 'USED'
                        : 'UNUSED'
            ];
        }

        return $result;
    }

    public function export()
    {
        ini_set('memory_limit',-1);
        set_time_limit(300);
        /** Parameter */
        $ddocument = $this->uri->segment(6);
        $ibagian = urldecode($this->uri->segment(7));
        $dsplit = explode('-',$ddocument);
        $nama_file = "";
        /** End Parameter */

        /** Style And Create New Spreedsheet */
        $spreadsheet  = new Spreadsheet;
        $sharedTitle = new Style();
        $sharedStyle1 = new Style();
        $sharedStyle2 = new Style();
        $sharedStyle3 = new Style();
        /* $conditional3 = new Conditional(); */
        $spreadsheet->getActiveSheet()->getStyle('A1')->getAlignment()->applyFromArray(
            [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER, 'textRotation' => 0, 'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'size'   => 26
                ],
            ]
        );

        $sharedStyle1->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 14
                ],
            ]
        );

        $sharedStyle2->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => false,
                    'italic' => false,
                    'size'   => 11
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'font' => [
                    'name'   => 'Arial',
                    'bold'   => true,
                    'italic' => false,
                    'size'   => 11,
                ],
                'borders' => [
                    'top'    => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
                'alignment' => [
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        $abjad  = range('A', 'Z');
        $zero = 1;
        $satu = 2;
        $dua = 3;

        $validation = $spreadsheet->getActiveSheet()->getCell("AZ1")->getDataValidation();
        $validation->setType(DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setOperator(DataValidation::OPERATOR_BETWEEN);
        $validation->setFormula1('-999999999999999'); // batas bawah (boleh minus)
        $validation->setFormula2('999999999999999');  // batas atas
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Input is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Number Value allowed");

        /** Start Sheet */
        $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
        $spreadsheet->setActiveSheetIndex(0)
            ->setCellValue("A$zero", '')
            ->setCellValue("A$satu", strtoupper($this->session->e_company_name))
            ->setCellValue("A$dua", "FORMAT UPLOAD ADJUSTMENT GUDANG JADI");
        $spreadsheet->getActiveSheet()->setTitle('Format Adjustment Gudang Jadi');

        $validation = $spreadsheet->getActiveSheet()->getCell('K1')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setOperator(DataValidation::OPERATOR_BETWEEN);
        $validation->setFormula1('-999999999999999'); // batas bawah (boleh minus)
        $validation->setFormula2('999999999999999');  // batas atas
        $validation->setAllowBlank(true);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Input error');
        $validation->setError('Number is not allowed!');
        $validation->setPromptTitle('Allowed input');
        $validation->setPrompt("Only Value number allowed");

        $h = 4;
        $header = [
            '#',
            'ID BARANG',
            'NAMA BARANG',
            'QTY ADJUSTMENT',
            'KETERANGAN'
        ];
        for ($i = 0; $i < count($header); $i++) {
            $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            $spreadsheet->getActiveSheet()->getColumnDimension($abjad[$i])->setAutoSize(true);
        }

        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, "A" . $h . ":E" . $h);
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A2:E2");
        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, "A3:E3");
        $spreadsheet->getActiveSheet()->getStyle('A' . $h . ':E' . $h)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
        $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
        $spreadsheet->getActiveSheet()->mergeCells('A2:E2');
        $spreadsheet->getActiveSheet()->mergeCells('A3:E3');
        $j = 4;
        $i = 0;
        $no = 1;
        $sql = $this->mmaster->produk();
        if ($sql->num_rows() > 0) {
            foreach($sql->result() as $row) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("A". ($j + 1), $no);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("B". ($j + 1), $row->id);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("C". ($j + 1), $row->i_product_base . ' - ' . $row->e_product_basename . ' - ' . $row->e_color_name . ' - ' . $row->e_size_remark);
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("D". ($j + 1), '');
                $spreadsheet->setActiveSheetIndex(0)->setCellValue("E". ($j + 1), '');
                $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, "A" . ($j + 1) . ":E". ($j + 1));
                $spreadsheet->getActiveSheet()->setDataValidation("D" . ($j + 1), $validation);
                $j++;
                $no++;
                $i++;
            }
        }
        /* $spreadsheet->getActiveSheet()->getProtection()->setSheet(true);
        $spreadsheet->getActiveSheet()->getProtection()->setPassword('THEPASSWORD');
        $hrow = $spreadsheet->getActiveSheet(0)->getHighestDataRow('A'); */

        /* $spreadsheet->getActiveSheet()->getStyle("H6:H" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("I6:I" . $hrow)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
        $spreadsheet->getActiveSheet()->getStyle("A4:I4")->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED); */

        /** End Sheet */

        $writer = new Xlsx($spreadsheet);
        $nama_file = "Format_Adjustment_Gudang_Jadi.xlsx";
        // WAJIB: bersihkan output buffer
        if (ob_get_length()) {
            ob_end_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer->save('php://output');
        exit;
    }

    public function load()
    {
        $data = check_role($this->i_menu, 1);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $filename = $this->id_company . "_Adjustment_Gudang_Jadi.xlsx";
        $aray = array();

        $config = array(
            'upload_path'   => "./import/adjustmentgdjadi/",
            'allowed_types' => "xls|xlsx",
            'file_name'     => $filename,
            'overwrite'     => true
        );

        $this->load->library('upload', $config);
        if ($this->upload->do_upload("userfile")) {
            $data = array('upload_data' => $this->upload->data());

            $inputFileName = "./import/adjustmentgdjadi/" . $filename;
            $spreadsheet   = IOFactory::load($inputFileName);
            $worksheet     = $spreadsheet->getActiveSheet();
            $sheet         = $spreadsheet->getSheet(0);
            $hrow          = $sheet->getHighestDataRow('A');
            $data = [];
            
            for ($n = 5; $n <= $hrow; $n++) {
                $id_product = strtoupper($spreadsheet->getActiveSheet()->getCell('B' . $n)->getValue());
                $n_quantity = str_replace(',','',$spreadsheet->getActiveSheet()->getCell('D' . $n)->getValue());
                if ($id_product != "" && $n_quantity != "") {
                    $aray[] = array(
                        'id'                => $id_product,
                        'e_product_basename'     => strtoupper($spreadsheet->getActiveSheet()->getCell('C' . $n)->getValue()),
                        'n_quantity' => $n_quantity,
                        'keterangan'      => strtoupper($spreadsheet->getActiveSheet()->getCell('E' . $n)->getValue()),
                    );
                }
            }
            $param = array(
                'folder'        => $this->global['folder'],
                'title'         => "Tambah " . $this->global['title'],
                'title_list'    => $this->global['title'],
                'detail'    => $aray,
                'status'        => 'berhasil',
                'sama'          => true,
            );
            echo json_encode($param);
        } else {
            $param =  array(
                'status'        => 'gagal',
                'datadetail'    => $aray,
                'sama'          => false
            );
            echo json_encode($param);
        }
    }

}
/* End of file Cform.php */