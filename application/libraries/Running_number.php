<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Running_number 
{
    protected $ci;
    protected $result = null;
    protected $kode;

    public $id_company;
    public $id_company_tujuan;
    public $company_short;
    public $bagian;
    public $tujuan;
    public $date;
    public $table;  
    public $i_document_column;
    public $d_document_column;  
    public $SJ = 'SJ';
    public $STB = 'STB';
    public $i_menu;
    public $id_jenis_barang_keluar;
    public $is_btm = false;
    public $i_document_ref; // cukup cek STB atau SJ


    /*
    params @string $bagian 
    params @string $tujuan
    params @string $date (default: current date)
    params @string $table (default: null)
    params @string $d_document
    params @string $i_document
    */

    public function __construct(
        $bagian=null, $tujuan=null, $date=null, 
        $table=null, $d_document_column=null, $i_document_column=null, 
        $id_company_tujuan=null, $id_bagian_tujuan=null, $is_retur=false, 
        $prefix1=null, $id_company=null, $i_menu=null,
        $id_jenis_barang_keluar=null, $is_btm=false, $i_document_ref=null
    ) {
        $this->ci = &get_instance();

        $this->bagian = $bagian;
        $this->tujuan = $tujuan;

        if ($date == null) {
            $date = date('Y-m-d');
        }
        $this->date = $date;

        $this->table = $table;

        $this->d_document_column = 'd_document';
        if ($d_document_column != null) {
            $this->d_document_column = $d_document_column;
        }   

        $this->i_document_column = 'i_document';
        if ($i_document_column != null) {
            $this->i_document_column = $i_document_column;
        }

        if ($id_company_tujuan != null) {
            $this->id_company_tujuan = $id_company_tujuan;
        }

        if ($is_retur == true) {
            $this->SJ = 'SJP';
            $this->STB = 'STBR';
        }

        /* set manual prefix/kode dokumen, 
        contoh di menu Gudang jadi/Retur Penjualan
        */
        if ($prefix1 != null) {
            $this->STB = $prefix1;
            $this->SJ = $prefix1;
        }

        /** kondisi JKN ke PKN di STB Cutting, cek ke tr_tujuan_menu */
        $this->id_jenis_barang_keluar = $id_jenis_barang_keluar;
        $this->i_menu = $i_menu;
        if ($this->i_menu != null) {
            $this->SJ = $this->get_prefix_by_menu();
        }

        if ($id_bagian_tujuan != null) {
            $query_tujuan = $this->get_bagian_by_id($id_bagian_tujuan);
            $this->tujuan = "$query_tujuan->id_company|$query_tujuan->i_bagian";
        }

        $this->id_company = $this->ci->session->userdata('id_company');
        if ($id_company != null) {
            $this->id_company = $id_company;
        }
        $this->company_short = $this->ci->session->userdata('short');
        // $this->company_short = $this->get_company_short();

        
        $this->is_btm = true;
        $this->i_document_ref = $i_document_ref;

        $this->generate();
    }


    public function generate() {
        $tanggal = date('Y-m-d', strtotime($this->date));
        $periode = date('ym', strtotime($tanggal));

        /** default company tujuan, sama dengan company session */
        $id_company_tujuan = $this->id_company;
        $i_bagian_tujuan = null;

        if (strpos($this->tujuan, '|') !== false) {
            $array_tujuan = explode('|', @$this->tujuan) ?? [];
            /** isi array 3 di modul retur cutting ke gudang */
            if (count($array_tujuan) >= 3) {
                $id_bagian_tujuan = $array_tujuan[0] ?? null;
                $id_company_tujuan = $array_tujuan[1] ?? null;
                $i_bagian_tujuan = $array_tujuan[2] ?? null;
            } else {
                $id_company_tujuan = $array_tujuan[0] ?? null;
                $i_bagian_tujuan = $array_tujuan[1] ?? null;
            }
        } else {
            $i_bagian_tujuan = $this->tujuan;
        }

        /** tentukan prefix berdasarkan bagian yang dituju */
        $this->kode = $this->STB;

        $bagian_pembuat = $this->get_bagian($this->bagian, $this->id_company);
        $bagian_tujuan = $this->get_bagian($i_bagian_tujuan, $id_company_tujuan) ?? null;

        /* 
        cek antaran tipe bagian internal/eksternal, internal = 1, eksternal = 2
        internal -> internal = STB => 2
        internal -> eksternal = SJ => 3
        eksternal -> internal = SJ => 3
        eksternal -> eksternal = SJ => 4
        */
        $sum_internal_eksternal = (int) @$bagian_tujuan->id_kategori_jahit + (int) @$bagian_pembuat->id_kategori_jahit;

        if (($id_company_tujuan != null && $bagian_tujuan != null) 
            &&
            $id_company_tujuan != $this->id_company or ($sum_internal_eksternal > 2)) {
            $this->kode = $this->SJ;
        }

        /** jika bagian pembuat bukan kategori jahit */
        if ( @$bagian_pembuat->id_kategori_jahit == null && $sum_internal_eksternal >= 2) {
            $this->kode = $this->SJ;
        }

        /** jika bagian pembuat eksternal dan tujuan masih sesama company */
        if (@$bagian_pembuat->id_kategori_jahit == 2 && ($this->id_company == $id_company_tujuan)) {
            $this->kode = $this->SJ;
        }

        /**
         *  override dari parameter id_company_tujuan, jika kondisi tujuan langsung ke company tidak ada bagian. contoh STB Cutting
         * */
        if ($this->id_company_tujuan != null && $this->id_company != $this->id_company_tujuan) {
            $this->kode = $this->SJ;
        }


        /** override untuk kondisi penerimaan dari SJ makloon
         * penerimaan finishing
         *  */ 
        if ($this->is_btm && strtolower($this->i_document_ref) == 'sj') {
            $this->kode = 'BTM';
        }

        /** pengelompokan berdasarkan bagian */
        $sql = <<<SQL
                SELECT MAX(CAST(SUBSTRING($this->i_document_column FROM '-([0-9]+)$') AS integer)) AS count
                FROM $this->table
                    WHERE i_bagian = '$this->bagian'
                    AND id_company = $this->id_company
                    AND to_char($this->d_document_column, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND $this->i_document_column LIKE '%$this->kode%';
        SQL;

        /** pengelompokan berdasarakan tipe bagian 
         * antisipasi error diluar pengeditan maka dibuat kondisi if btm
        */
        if ($this->is_btm) {
            $sql = <<<SQL
                    WITH CTE AS (
                        SELECT i_type FROM tr_bagian WHERE i_bagian = '$this->bagian' AND id_company = $this->id_company
                    )
                    SELECT MAX(CAST(SUBSTRING($this->i_document_column FROM '-([0-9]+)$') AS integer)) AS count
                    FROM $this->table a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type IN (SELECT i_type FROM CTE)
                        AND a.id_company = $this->id_company
                        AND to_char($this->d_document_column, 'yymm') = '$periode'
                        AND i_status <> '5'
                        AND $this->i_document_column LIKE '%$this->kode%';
            SQL;
        }
        // var_dump($sql); die();

        $query = $this->ci->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        $kode_lokasi = $this->company_short;
        
        // if ($this->kode == $this->STB) {
            $sql = <<<SQL
                SELECT b.e_kode_lokasi 
                FROM tr_bagian a
                INNER JOIN tr_type b ON b.i_type = a.i_type 
                WHERE i_bagian = '$this->bagian' AND id_company = $this->id_company
            SQL;

            $query = $this->ci->db->query($sql);
            if ($query->num_rows() >= 1) {
                $kode_lokasi = $query->row()->e_kode_lokasi;
            } else {
                $kode_lokasi = '000';
            }
        // }

        /** 
         * contoh format baru untuk dokumen SJ per 2025-07-11 
         * SJ-DSG-PGN-2507-000001
        */
        if ($this->kode == 'SJ') {
            $kode_lokasi = $this->company_short . "-" . $kode_lokasi;
        }

        $this->result = $this->kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        // cek dulu jika ada cancel number pada periode yg sama
        // $cancel_number = $this->get_cancel_running_number($periode);
        // if ($cancel_number != null && $cancel_number != '') {
        //     return $cancel_number;
        // }

        return $this->result;
    }

    protected function get_bagian($i_bagian, $id_company)
    {
        if ($i_bagian != '' && $id_company != '') {
            $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";
            return $this->ci->db->query($sql)->row();
        }
        return null;
    }

    protected function get_bagian_by_id($id_bagian) {
        $sql = "SELECT * FROM tr_bagian WHERE id = $id_bagian";
        $query = $this->ci->db->query($sql);
        if ($query->num_rows() > 0) { 
            return $query->row();
        }

        return null;
    }

    protected function get_company_short()
    {
        $short = '000';
        
        $sql = "SELECT * FROM public.company WHERE id = $this->id_company";
        $query = $this->ci->db->query($sql);
        if ($query->num_rows() > 0) {
            $short = $query->row()->short;
        }

        return ($short != '') ? $short : '000';
    }

    public function get_cancel_running_number($periode=null)
    {
        if ($periode == null) {
            $periode = date('Y-m');
        }

        $sql = <<<SQL
            SELECT $this->i_document_column AS i_document
            FROM $this->table
            WHERE i_status IN ('5', '9')
                AND to_char($this->d_document_column, 'yymm') = '$periode'
                AND $this->i_document_column LIKE '%$this->kode%'
                AND $this->i_document_column NOT IN (
                                                    SELECT $this->i_document_column
                                                    FROM $this->table
                                                    WHERE i_status IN ('1', '2', '3', '6')
                                                        AND to_char($this->d_document_column, 'yymm') = '$periode'
                                                        AND $this->i_document_column LIKE '%$this->kode%'
                )
            ORDER BY $this->i_document_column ASC
        SQL;
        $query = $this->ci->db->query($sql);

        if ($query->num_rows() > 0) {
            /** kembalikan nomor dokumen paling lawas dari kriteria pencarian */
            $result = $query->result()[0];
            return $result->i_document;
        }

        return null;
    }

    protected function get_prefix_by_menu()
    {
        /** default = STB */
        $prefix = 'STB';

        $column = 'e_no_doc';
        if ($this->id_jenis_barang_keluar == 2) {
            /*jenis barang perbaikan*/
            $column = 'e_no_doc_retur';
        }

        if ($this->id_company == null) {
            $this->id_company = $this->ci->session->userdata('id_company');
        }
        
        $sql = <<<SQL
            SELECT DISTINCT $column 
            FROM tr_tujuan_menu a
            INNER JOIN tr_kategori_jahit b ON b.id = a.id_kategori 
            WHERE id_company = $this->id_company 
            AND i_menu = '$this->i_menu'
        SQL;

        $query = $this->ci->db->query($sql);
        if ($query->num_rows() > 0 && $query->row()->$column != '') {
            $prefix = $query->row()->$column;
        }

        return $prefix;
    }

}