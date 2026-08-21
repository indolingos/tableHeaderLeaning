<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Style;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Protection;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '21206';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');

        $this->global['folder'] = $data[0]['e_folder'];
$this->e_database = $data[0]['e_database'];
$this->id_primary = $data[0]['id_primary'];
$this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];

        $this->doc_qe = $data[0]['doc_qe'];
        $this->load->library('fungsi');

        $this->lang->load('app_lang', 'indonesia');

        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'        => $this->global['folder'],
            'title'         => "Export All " . $this->global['title'],
            'title_list'    => 'List ' . $this->global['title'],
            'all_role'      => $this->mmaster->get_all_role()
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);
        $this->load->view($this->global['folder'] . '/vform', $data);
    }

    public function get_bagian()
    {
        $filter = [];
        $data   = $this->mmaster->get_bagian($this->input->get('q'));
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id, 
                    'text'  => $row->e_bagian_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function get_zona()
    {
        $filter = [];
        $data   = $this->mmaster->get_zona($this->input->get('q'), $this->input->get('i_bagian'));
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id, 
                    'text'  => $row->e_zona_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function get_lorong()
    {
        $filter = [];
        $data   = $this->mmaster->get_lorong($this->input->get('q'), $this->input->get('i_zona'));
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id, 
                    'text'  => $row->e_lorong_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function get_rak()
    {
        $filter = [];
        $data   = $this->mmaster->get_rak($this->input->get('q'), $this->input->get('i_lorong'));
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id, 
                    'text'  => $row->e_rak_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function get_tingkat_rak()
    {
        $filter = [];
        $data   = $this->mmaster->get_tingkat_rak($this->input->get('q'), $this->input->get('i_rak'));
        
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->id, 
                    'text'  => $row->e_tingkat_rak_name,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function get_produk()
    {
        $filter = [];
        $data   = $this->mmaster->get_produk($this->input->get('q'));
        
        if ($data->num_rows()>0) {
            foreach ($data->result() as $row) {
                $filter[] = array(
                    'id'    => $row->i_product_base, 
                    'text'  => $row->e_product_basename,
                );
            }
        }else{
            $filter[] = array(
                'id'   => null,
                'text' => "Tidak Ada Data"
            );
        }
        echo json_encode($filter);
    }

    public function view_laporan()
    {
        /** Parameter */
        // $date_from = formatYmd($this->input->get('date_from'));
        // $date_to = formatYmd($this->input->get('date_to'));
        $i_bagian = $this->input->get('i_bagian');
        $i_zona = $this->input->get('i_zona');
        $i_lorong = $this->input->get('i_lorong');
        $i_rak = $this->input->get('i_rak');
        $i_tingkat_rak = $this->input->get('i_tingkat_rak');
        $i_product = $this->input->get('i_product');

        $laporan = $this->input->get('laporan');
        $title = replace_space($this->input->get('title'));

        $response =  array(
            'folder'    => $this->global['folder'],
            'laporan'   => $laporan,
            'title'     => $title,
            'i_bagian' => $i_bagian,
            'i_zona' => $i_zona,
            'i_lorong' => $i_lorong,
            'i_rak' => $i_rak,
            'i_tingkat_rak' => $i_tingkat_rak,
            'i_product' => $i_product,
            // 'd_from'    => $date_from,
            // 'd_to'      => $date_to,
        );

        // var_dump($response); die;

        $this->load->view($this->global['folder'] . '/vform_laporan', $response);
    }

    public function data()
    {
        header('Content-type: application/json; charset=utf-8');
        /** Parameter GET */
        $search = $this->input->get('search');
        $offset = $this->input->get('offset');
        $limit = $this->input->get('limit');
        
        //$date_from = $this->input->get('date_from');
        //$date_to = $this->input->get('date_to');

        $i_bagian = $this->input->get('i_bagian');
        $i_zona = $this->input->get('i_zona');
        $i_lorong = $this->input->get('i_lorong');
        $i_rak = $this->input->get('i_rak');
        $i_tingkat_rak = $this->input->get('i_tingkat_rak');
        $i_product = $this->input->get('i_product');

        $laporan = $this->input->get('laporan');
        /** End Parameter */

        $data   = [];
        $rows   = $this->mmaster->data($search, $offset, $limit, $laporan, $i_bagian, $i_zona, $i_lorong, $i_rak, $i_tingkat_rak, $i_product, false)->num_rows();
        $query  = $this->mmaster->data($search, $offset, $limit, $laporan, $i_bagian, $i_zona, $i_lorong, $i_rak, $i_tingkat_rak, $i_product, true);
        $detail = [];
        if ($query->num_rows() > 0) {
            $no = 0;
            if ($laporan == 'export_barang_rak') {
                foreach ($query->result() as $key) {
                    $no++;
                    $detail[] = array(
                        'id' => $no,
                        'bagian' => $key->bagian,
                        'zona' => $key->zona,
                        'lorong' => $key->lorong,
                        'bagian_rak' => $key->bagian_rak,
                        'tingkat_rak' => $key->tingkat_rak,
                        'i_product_base' => $key->i_product_base,
                        'e_product_basename' => $key->e_product_basename,
                        'color' => $key->color,
                        'e_size_name' => $key->e_size_name,
                        'jumlah' => $key->n_qty,
                    );
                }
            }
        }
        $data = array(
            'total' => $rows,
            'totalNotFiltered' => $rows,
            "rows" => $detail,
        );
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function export_laporan()
    {

        /** Parameter */
        $i_bagian = $this->input->post('i_bagian');
        $i_zona = $this->input->post('i_zona');
        $i_lorong = $this->input->post('i_lorong');
        $i_rak = $this->input->post('i_rak');
        $i_tingkat_rak = $this->input->post('i_tingkat_rak');
        $i_product = $this->input->post('i_product');
        $laporan = $this->input->post('laporan');

        $nama_file = "";
        $ada_data = true;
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
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
                'textRotation' => 0,
                'wrapText' => TRUE
            ]
        );

        $sharedTitle->applyFromArray(
            [
                'alignment' => [
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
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
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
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
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    'left'   => ['borderStyle' => Border::BORDER_THIN],
                    'right'  => ['borderStyle' => Border::BORDER_THIN]
                ],
            ]

        );

        $sharedStyle3->applyFromArray(
            [
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => warna_rgb()],
                ],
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
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]
        );
        /** End Style */

        $abjad  = range('A', 'Z');
        $satu = 1;
        $dua = 2;
        $tiga = 3;
        $empat = 4;
        $lima = 5;
        
        if ($laporan == 'export_barang_rak') {
            

            $spreadsheet->getActiveSheet()->getDefaultColumnDimension()->setWidth(12);
            $spreadsheet->setActiveSheetIndex(0)->setCellValue("A1", strtoupper($this->session->e_company_name))
                ->setCellValue("A2", "DATA BARANG / RAK");
                // ->setCellValue("A3", "Periode : $date_from s/d $date_to");
            $spreadsheet->getActiveSheet()->setTitle('Laporan Data Barang Rak');

            $query = $this->mmaster->data($search = '', $offset = 0, $limit = 0, $laporan, $i_bagian, $i_zona, $i_lorong, $i_rak, $i_tingkat_rak, $i_product, false);
            $h = 4;
            $header = [
                'No',
                $this->lang->line('Bagian'),
                $this->lang->line('Zona'),
                $this->lang->line('Lorong'),
                $this->lang->line('Rak'),
                $this->lang->line('Tingkat Rak'),
                $this->lang->line('Kode Produk'),
                $this->lang->line('Nama Produk'),
                $this->lang->line('Warna'),
                $this->lang->line('Size'),
                $this->lang->line('Jumlah'),
            ];
            for ($i = 0; $i < count($header); $i++) {
                $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $h, $header[$i]);
            }

            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle1, $abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $lima);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $satu . ":" . $abjad[count($header) - 1] . $satu);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $dua . ":" . $abjad[count($header) - 1] . $dua);
            $spreadsheet->getActiveSheet()->mergeCells($abjad[0] . $tiga . ":" . $abjad[count($header) - 1] . $tiga);
            $spreadsheet->getActiveSheet()->freezePane($abjad[0] . ($h + 1));
            $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle3, $abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h);
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('CEE7FF');
            $spreadsheet->getActiveSheet()->getStyle($abjad[0] . $h . ":" . $abjad[count($header) - 1] . $h)->getAlignment()->setWrapText(true);
            $j = 5;
            $x = 5;
            $no = 0;

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $no++;
                    $isi = [
                        $no,
                        $row->bagian,
                        $row->zona,
                        $row->lorong,
                        $row->bagian_rak,
                        $row->tingkat_rak,
                        $row->i_product_base,
                        $row->e_product_basename,
                        $row->color,
                        $row->e_size_name,
                        $row->n_qty
                    ];
                    for ($i = 0; $i < count($isi); $i++) {
                        $spreadsheet->setActiveSheetIndex(0)->setCellValue($abjad[$i] . $j, $isi[$i]);
                        $spreadsheet->getActiveSheet()->duplicateStyle($sharedStyle2, $abjad[0] . $j . ":" . $abjad[count($header) - 1] . $j);
                    }
                    $j++;
                }
            } else {
                $ada_data = false;
            }

            $y = $j - 1;

            /** End Sheet */
            $nama_file = "Mutasi_Barang_Per_Rak.xlsx";
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $nama_file . '');
        header('Cache-Control: max-age=0');
        ob_start();
        $writer->save('php://output');
        $exceldata = ob_get_contents();
        ob_end_clean();
        $response =  array(
            'file'      => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($exceldata),
            'nama_file' => $nama_file,
            'data'      => $ada_data,
        );
        die(json_encode($response));
    }
}
/* End of file Cform.php */