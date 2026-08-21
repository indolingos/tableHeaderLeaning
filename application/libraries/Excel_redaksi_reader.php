<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


use PhpOffice\PhpSpreadsheet\IOFactory;

class Excel_redaksi_reader {

    protected $sheet;
    public $BAHAN_BAKU = 'BAHAN BAKU';
    public $RINCIAN_MARKER = 'RINCIAN MARKER';
    public $ACC_JAHIT = 'ACC JAHIT';
    public $ACC_PACKING = 'ACC PACKING';

    public $I_KODE_GROUP_BARANG_BAHAN_BAKU = 'GRB0001';
    public $I_KODE_GROUP_BARANG_ACC_JAHIT = 'GRB0005';
    public $I_KODE_GROUP_BARANG_ACC_PACKING = 'GRB0004';


    protected $VALIDATION_INDEX_MATERIAL = null;


    /**
     * Disesuaikan dengan format excel dari RND 
     * 
     * nama header tabel bahan baku, format nama kolom => abjad cell
     * */
    protected $header_bahan_baku = [
        'no' => 'D',
        'kode_bahan_baku' => 'E',
        'nama_bahan_baku' => 'F',
        'panel' => 'G',
        'warna' => 'H',
        'panel_qty' => 'I',
        'panel_panjang_cm' => 'J',
        'panel_lebar_cm' => 'K',
        'marker_qty' => 'L',
        'marker_panjang_cm' => 'M',
        'marker_lebar_cm' => 'N'
    ];

    protected $header_rincian_marker = [
        'no' => 'D',
        'kode_bahan_baku' => 'E',
        'nama_bahan_baku' => 'F',
        'panel' => 'G',
        'panjang_gelaran' => 'H',
        'lebar_gelaran' => 'I',
        'hasil_gelaran' => 'J',
        'qty_dalam_1_gelaran' => 'K',
        'luas_pemakaian' => 'L',
        'panjang_kebutuhan_cm' => 'M',
        'panjang_kebutuhan_m' => 'N'
    ];

    protected $header_acc_jahit = [
        'no' => 'D',
        'kode_acc_jahit' => 'E',
        'nama_acc_jahit' => 'F',
        'kategori' => 'G',
        'warna' => 'H',
        'qty' => 'I',
        'ukuran_awal_cm' => 'J',
        'ukuran_jadi_cm' => 'K',
        'posisi' => 'L',
        'cek' => 'N'
    ];

    protected $header_acc_packing = [
        'no' => 'D',
        'kode_acc_packing' => 'E',
        'nama_acc_packing' => 'F',
        'kategori' => 'G',
        'warna' => 'H',
        'qty' => 'I',
        'ukuran' => 'J',
        'cek' => 'N'
    ];

    protected $header_jasa = [
        'no' => 'D',
        'kode_jasa' => 'E',
        'nama_jasa' => 'F',
        'kategori' => 'G',
        'warna' => 'H',
        'qty' => 'I',
        'ukuran' => 'J',
        'cek' => 'N'
    ];

    protected $header_proses_operasional = [
        'no' => 'D',
        'kode_proses' => 'E',
        'nama_proses' => 'F',
        'kategori' => 'G',        
        'durasi_detik' => 'I',
        'durasi_menit' => 'J',
        'cek' => 'N'
    ];


    public function __construct()
    {
        
    }

    public function set_text_bahan_baku($bahan_baku='') 
    {
        $this->BAHAN_BAKU = $bahan_baku;
    }

    public function get_text_bahan_baku()
    {
        return $this->BAHAN_BAKU;
    }

    public function set_text_acc_jahit($acc_jahit='')
    {
        $this->ACC_JAHIT = $acc_jahit;
    }

    public function get_text_acc_jahit()
    {
        return $this->ACC_JAHIT;
    }

    public function set_text_acc_packing($acc_packing='')
    {
        $this->ACC_PACKING = $acc_packing;
    }

    public function get_text_acc_packing()
    {
        return $this->ACC_PACKING;
    }

    public function set_text_rincian_marker($rincian_marker='')
    {
        $this->RINCIAN_MARKER = $rincian_marker;
    }

    public function get_text_rincian_marker()
    {
        return $this->RINCIAN_MARKER;
    }

    private function build_lookup_index_material($params)
    {
        $data = [];

        if ($this->VALIDATION_INDEX_MATERIAL == null) {
            foreach ($params as $row) {
                if (!isset($data[$row['i_material']])) {
                }
                $data[$row['i_material']] = $row;
            }
        }

        if (!empty($data)) {
            $this->VALIDATION_INDEX_MATERIAL = $data;
        }
    }
    

    public function load($filePath)
    {
        $spreadsheet = IOFactory::load($filePath);
        $this->sheet = $spreadsheet->getActiveSheet();
        return $this;
    }

    /* ===============================
       GENERIC HELPERS
    ================================ */

    private function find_row_by_text($text)
    {
        foreach ($this->sheet->getRowIterator() as $row) {
            foreach ($row->getCellIterator() as $cell) {
                if (stripos((string)$cell->getValue(), $text) !== false) {
                    return $cell->getRow();
                }
            }
        }
        return null;
    }

    private function is_row_empty($row, $checkColumn)
    {
        return trim((string)$this->sheet->getCell($checkColumn.$row)->getValue()) === '';
    }

    /* ===============================
       TABLE 1: BAHAN BAKU
    ================================ */

    public function extract_bahan_baku()
    {
        $headerRow = $this->find_row_by_text($this->get_text_bahan_baku());
        if (!$headerRow) return [];

        $startRow = $headerRow + 2; // header + column names
        $data = [];

        for ($row = $startRow; $row <= $this->sheet->getHighestRow(); $row++) {

            if ($this->is_row_empty($row, 'E')) break;

            $_data = [];
            foreach ($this->header_bahan_baku as $key => $value) {
                $_data[$key] = $this->sheet->getCell("{$value}{$row}")->getCalculatedValue();
            }
            $data[] = $_data;            
        }

        return $data;
    }

    /* ===============================
       TABLE 2: CONTOH (SESUAI FORMAT FILE)
       Misalnya: AKSESORIS / BENANG / DLL
    ================================ */

    public function extract_acc_jahit()
    {
        $headerRow = $this->find_row_by_text($this->get_text_acc_jahit());        
        if (!$headerRow) return [];

        /** khusus ACC Jahit ada header yg di merge, jadi +3 */
        $startRow = $headerRow + 3;
        $data = [];

        for ($row = $startRow; $row <= $this->sheet->getHighestRow(); $row++) {

            if ($this->is_row_empty($row, 'E')) break;

            $_data = [];
            foreach ($this->header_acc_jahit as $key => $value) {
                $_data[$key] = $this->sheet->getCell("{$value}{$row}")->getCalculatedValue();
            }
            $data[] = $_data;  
        }

        return $data;
    }

    public function extract_acc_packing()
    {
        $headerRow = $this->find_row_by_text($this->get_text_acc_packing());
        if (!$headerRow) return [];

        $startRow = $headerRow + 2;
        $data = [];

        for ($row = $startRow; $row <= $this->sheet->getHighestRow(); $row++) {

            if ($this->is_row_empty($row, 'E')) break;

            $_data = [];
            foreach ($this->header_acc_packing as $key => $value) {
                $_data[$key] = $this->sheet->getCell("{$value}{$row}")->getCalculatedValue();
            }
            $data[] = $_data;  
        }

        return $data;
    }

    /* ===============================
       TABLE 3: RINCIAN MARKER
    ================================ */

    public function extract_rincian_marker()
    {
        $headerRow = $this->find_row_by_text($this->get_text_rincian_marker());
        if (!$headerRow) return [];

        $startRow = $headerRow + 2; // header + column names
        $data = [];

        for ($row = $startRow; $row <= $this->sheet->getHighestRow(); $row++) {

            if ($this->is_row_empty($row, 'E')) break;

            $_data = [];
            foreach ($this->header_rincian_marker as $key => $value) {
                $_data[$key] = $this->sheet->getCell("{$value}{$row}")->getCalculatedValue();
            }
            $data[] = $_data;           
        }

        return $data;
    }

    public function validasi_material($params=[], $src_validasi_material=[], $i_kode_group_barang=null)
    {
        if ($src_validasi_material) {
            /* build look up index */
            $this->build_lookup_index_material($src_validasi_material);
        }

        if ($i_kode_group_barang == null) {
            $i_kode_group_barang = $this->I_KODE_GROUP_BARANG_BAHAN_BAKU;
        }

        $result = [];

        foreach ($params as $param) {
            if (!isset($param['kode_bahan_baku']) && $i_kode_group_barang == $this->I_KODE_GROUP_BARANG_BAHAN_BAKU) {
                continue;
            }

            if (!isset($param['kode_acc_jahit']) && $i_kode_group_barang == $this->I_KODE_GROUP_BARANG_ACC_JAHIT) {
                continue;
            }

            if (!isset($param['kode_acc_packing']) && $i_kode_group_barang == $this->I_KODE_GROUP_BARANG_ACC_PACKING) {
                continue;
            }
            
            $_result = $param;
            $_result['i_kode_group_barang'] = $i_kode_group_barang;
            
            $i_material = null;

            $_result['id_material'] = 0;
            $_result['i_material'] = $i_material;
            $_result['e_material_name'] = null;
            $_result['i_satuan_code'] = null;
            $_result['message'] = 'Invalid Kode Bahan Baku';

            $f_kain_utama = 'f';
            $f_budgeting = 'f';
            $f_jahit = 'f';
            $f_packing = 'f';
            

            switch ($i_kode_group_barang) {
                case $this->I_KODE_GROUP_BARANG_BAHAN_BAKU:
                    $i_material = $param['kode_bahan_baku'];                    
                    $f_kain_utama = 't';
                    $f_budgeting = 't';
                    break;
            
                case $this->I_KODE_GROUP_BARANG_ACC_JAHIT:
                    $i_material = $param['kode_acc_jahit'];
                    $f_jahit = 't';
                    break;

                case $this->I_KODE_GROUP_BARANG_ACC_PACKING:
                    $i_material = $param['kode_acc_packing'];
                    $f_packing = 't';
                    break;

                default: break;
            }

            $_result['f_kain_utama'] = $f_kain_utama;
            $_result['f_budgeting'] = $f_budgeting;
            $_result['f_jahit'] = $f_jahit;
            $_result['f_packing'] = $f_packing;            

            /** validasi dengan src material */
            if ($i_material != null && isset($this->VALIDATION_INDEX_MATERIAL[$i_material])) {
                $_result['id_material'] = $this->VALIDATION_INDEX_MATERIAL[$i_material]['id_material'] ?? 0;
                $_result['i_material'] = $i_material;
                $_result['e_material_name'] = $this->VALIDATION_INDEX_MATERIAL[$i_material]['e_material_name'] ?? '';
                $_result['i_satuan_code'] = $this->VALIDATION_INDEX_MATERIAL[$i_material]['i_satuan_code'] ?? '';
                $_result['message'] = 'ok';
            }
            $result[] = $_result;
        }

        return $result;
    }

    public static function mergeArraysByKeys(array $a1, array $a2, array $keys)
    {
        $index = [];

        foreach ($a2 as $row) {
            $idx = implode('|', array_map(fn($k) => $row[$k], $keys));
            $index[$idx] = $row;
        }

        $result = [];
        foreach ($a1 as $row) {
            $idx = implode('|', array_map(fn($k) => $row[$k], $keys));
            if (isset($index[$idx])) {
                $result[] = array_merge($index[$idx], $row);
            }
        }

        return $result;
    }

    public static function stringAggArray(array $rows, array $groupKeys, string $aggKey, string $separator = ', ')
    {
        $grouped = [];

        foreach ($rows as $row) {
            // build composite group key
            $groupId = implode('|', array_map(fn($k) => $row[$k], $groupKeys));

            if (!isset($grouped[$groupId])) {
                $grouped[$groupId] = $row;
                $grouped[$groupId][$aggKey] = [$row[$aggKey]];
            } else {
                $grouped[$groupId][$aggKey][] = $row[$aggKey];
            }
        }

        // finalize aggregation
        foreach ($grouped as &$row) {
            $row[$aggKey] = implode(
                $separator,
                array_unique($row[$aggKey])
            );
        }

        return array_values($grouped);
    }




}

