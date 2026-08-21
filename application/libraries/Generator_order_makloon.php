<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Generator_order_makloon
{
    protected $CI;

    private $table_header = 'tm_order_makloon_barang_jadi';
    private $table_detail = 'tm_order_makloon_barang_jadi_item';

    private $table_header_material = 'tm_order_makloon_material';
    private $table_detail_material = 'tm_order_makloon_material_item';

    private $table_header_panel = 'tm_order_makloon_panel';
    private $table_detail_panel = 'tm_order_makloon_panel_item';

    private $table_om_active = '';
    private $table_om_item_active = '';

    private $model_path = 'ordermakloonbarangjadi';

    private $id_company;
    private $d_from;
    private $d_to;
    
    private $table_name;
    private $mmaster;
    private $model;

    public $default_i_status = '2';
    
    /** setting default kode gudang */
    public $kode_gudang = '000';

    /** default i_bagian_ref */
    public $i_bagian_ref = null;

    /** default id_type_makloon */
    public $id_type_makloon = 'null';

    /** default id_supplier */
    public $id_supplier = 'null';

    /** kode perusahaan */
    public $ID_COMPANY_IMA = 9;
    public $ID_COMPANY_KKN = 12;

    protected $id_om = null;
    public $i_documnet_om = null;

    /** default i_document_ref */
    public $i_document_ref = null;

    public function __construct($id_company=null, $d_from=null, $d_to=null, $table_name=null) {
        $this->CI = &get_instance();

        /** default parameter */
        if ($id_company == null) {
            $id_company = $_SESSION['userdata']['id_company'];
        }
        $this->id_company = $id_company;

        if ($d_from == null) {
            $d_from = date('Y-m-d');
        }
        $this->d_from = $d_from;

        if ($d_to == null) {
            $d_to = date('Y-m-d');
        }
        $this->d_to = $d_to;
        
        if ($table_name != null) {
            $this->table_name = $table_name;
        }

        $this->mmaster = new helper_mmaster($this->table_name);

        $this->CI->load->model($this->model_path . '/Mmodel');
        $this->model = $this->CI->Mmodel;
    }

    public function get_order_makloon($id)
    {
        /* default: tm_order_makloon_barang_jadi*/
        $table_header = $this->table_header;

        if (in_array($this->table_name, ['tm_keluar_makloon', 'sjkeluarmakloon'])) {
            $table_header = $this->table_header_material;
        }

        /*
        if (in_array($this->table_name, ['tm_keluar_makloon_qcset_new', 'sjkeluarmakloonqcset'])) {
            $table_header = $this->table_header_panel;
        }
        */

        $sql = "SELECT * FROM $table_header WHERE id=$id";
        return $this->CI->db->query($sql, FALSE);
    }

    public function get_holidays_date($as_array=true)
    {
        $sql = "SELECT * FROM tr_holiday";
        $query = $this->CI->db->query($sql);
        if ($as_array) {    
            $holiday = [];
            foreach ($query->result() as $row) {
                $holiday[] = $row->d_holiday;
            }
            return $holiday;
        }

        return $query;
    }

    public function running_number_om($id_document_ref)
    {
        $table_header = $this->table_header;

        $table_ref = $this->mmaster->get_table_header_name();
        $model_ref = $this->mmaster->get_model_alias(); 
        if ($model_ref == 'sjkeluarmakloon') {
            $table_header = $this->table_header_material;
        }

        /** perubahan untuk makloon pengesetan masuk ke OM barang jadi */
        // $model_ref = $this->mmaster->get_model_alias(); 
        // if ($model_ref == 'sjkeluarmakloonqcset') {
        //     $table_header = $this->table_header_panel;
        // }

        /** jika generate ulang, baca existing */
        $sql = "SELECT * FROM $table_header WHERE id_document_ref=$id_document_ref AND table_name='$table_ref'";
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->i_document;
        }

        //** baca referensi */
        $table_ref = $this->mmaster->get_table_header_name();
        $d_document_ref_name = $this->mmaster->get_d_document_name();
        
        $sql = "SELECT * FROM $table_ref WHERE id=$id_document_ref";
        $src = $this->CI->db->query($sql)->row();

        $prefix = 'OM';        
        $e_periode = date('Y-m', strtotime($src->{$d_document_ref_name}));
        $where_tanggal = " AND to_char(a.d_document, 'yyyy-mm') = '$e_periode'";
        $ym = date('ym', strtotime($src->{$d_document_ref_name}));

        $i_bagian_ref = null; $id_company_ref = null;
        if (@$src->i_bagian != null) {
            $i_bagian_ref = $src->i_bagian;
        }

        // kondisi ID Bagian, tm_sj_keluar_makloon_jasa
        if ($i_bagian_ref == null) {
            $sql = <<<SQL
                SELECT b.i_bagian, a.id_company FROM $table_ref a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat
                WHERE a.id=$id_document_ref
            SQL;
            $src = $this->CI->db->query($sql)->row();
            $i_bagian_ref = $src->i_bagian;
        }

        if (@$src->id_company != null) {
            $id_company_ref = $src->id_company;
        }

        if ($i_bagian_ref != null && $id_company_ref != null) {
            $this->kode_gudang = $this->get_kode_gudang($i_bagian_ref, $id_company_ref);
        }

        $this->i_bagian_ref = $i_bagian_ref;

        /** kondisi baca table order makloon, bagian nya sebagai pembelian */
        // $sql = <<<SQL
        //     SELECT
        //         COALESCE (
        //             MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer))	
        //         , 0)
        //         + 1 AS new_number
        //     FROM $table_header a
        //     INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
        //     INNER JOIN tr_type c ON	c.i_type = b.i_type
        //     INNER JOIN public.company d ON d.id = a.id_company
        //     WHERE a.id_company = $src->id_company
        //         $where_tanggal
        //         AND a.i_status <> '5';
        // SQL;
        
        /** kondisi baca dari table referensi, urutan digit dikelompokan berdasarkan tipe bagian & id company */
        // $sql = <<<SQL
        //     SELECT 
        //         COALESCE(
        //             MAX(CAST(SUBSTRING(a.i_document FROM '-([0-9]+)$') AS integer))
        //         , 0)
        //         + 1 AS new_number
        //     FROM $table_header a
        //     INNER JOIN $table_ref b ON b.id = a.id_document_ref AND '$table_ref' = a.table_name 
        //     INNER JOIN tr_bagian c ON c.i_bagian = b.i_bagian AND c.id_company = b.id_company
        //     WHERE to_char(b.$d_document_ref_name, 'YYYY-MM') = '$e_periode'
        //         AND a.id_company = $src->id_company
        //         AND a.i_status NOT IN ('5', '9')
        //         AND c.i_type = (
        //                 SELECT b.i_type 
        //                 FROM $table_ref a
        //                 INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
        //                 WHERE a.id = $id_document_ref
        //         )
        // SQL;
        $sql = <<<SQL
            SELECT
                COALESCE( MAX(CAST(SUBSTRING(a.i_document FROM '-([0-9]+)$') AS integer)) ,
                0) + 1 AS new_number
            FROM $table_header a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian_ref AND b.id_company = a.id_company
            WHERE to_char(a.d_document, 'YYYY-MM') = '$e_periode'
                AND a.id_company = $src->id_company
                AND a.i_status NOT IN ('5', '9')
                AND b.i_type = (
                        SELECT b.i_type 
                        FROM $table_ref a
                        INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                        WHERE a.id = $id_document_ref
                )
        SQL;

        // memakai ID Bagian
        if ($table_ref == 'tm_sj_keluar_makloon_jasa') {
            $sql = <<<SQL
                    SELECT
                        COALESCE( MAX(CAST(SUBSTRING(a.i_document FROM '-([0-9]+)$') AS integer)) ,
                        0) + 1 AS new_number
                    FROM $table_header a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian_ref AND b.id_company = a.id_company
                    WHERE to_char(a.d_document, 'YYYY-MM') = '$e_periode'
                        AND a.id_company = $src->id_company
                        AND a.i_status NOT IN ('5', '9')
                        AND b.i_type = (
                                SELECT b.i_type 
                                FROM $table_ref a
                                INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat AND b.id_company = a.id_company
                                WHERE a.id = $id_document_ref
                        )
            SQL;
        }
        // var_dump($sql); die();

        $query = $this->CI->db->query($sql);
        $max = sprintf('%04d', $query->row()->new_number);

        $i_document_new = "$prefix-$ym-{$this->kode_gudang}-$max";
        return $i_document_new;
    }    

    /** ketentuan tgl dokumen
     * H-7 dari tgl penerimaan tidak di hari minggu / tgl merah / libur
     */
    public function generate_tanggal_om($id)
    {
        $table_name = $this->mmaster->get_table_header_name();
        $d_document_name = $this->mmaster->get_d_document_name();

        $sql = "SELECT * FROM $table_name WHERE id=$id";
        $src = $this->CI->db->query($sql)->row();

        $date = new DateTime($src->{$d_document_name});
        $originalMonth = $date->format('m');

        for ($i = 7; $i >= 1; $i--) {
            $checkDate = clone $date;
            $checkDate->modify("-$i days");

            if ($checkDate->format('m') !== $originalMonth) {
                continue;
            }

            $dayOfWeek = $checkDate->format('w'); // 0 = Sunday, 6 = Saturday
            $formattedDate = $checkDate->format('Y-m-d');

            if ($dayOfWeek != 0 && !in_array($formattedDate, $this->get_holidays_date())) {
                return $formattedDate;
            }
        }

        // If none found, return the original date
        return $date->format('Y-m-d');        
    }
    
    public function generate_tanggal_om_as_sj($id)
    {
        $table_name = $this->mmaster->get_table_header_name();
        $d_document_name = $this->mmaster->get_d_document_name();

        $sql = "SELECT * FROM $table_name WHERE id=$id";
        $src = $this->CI->db->query($sql)->row();

        return $src->{$d_document_name};   
    }

    public function get_bagian_pembelian($i_bagian_ref=null)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id_company = $this->id_company AND f_status = 't' AND i_type = '05'";

        /** kondisi perusahaan IMMA & KKN */
        if (($this->id_company == $this->ID_COMPANY_IMA || $this->id_company == $this->ID_COMPANY_KKN)
            &&
            $i_bagian_ref != null    
        ) {
            $sql .= "AND id IN (SELECT UNNEST(id_bagian_link) FROM tr_bagian WHERE id_company = $this->id_company AND i_bagian = '$i_bagian_ref')";
        }

        $sql .= " LIMIT 1";

        return $this->CI->db->query($sql);
    }

    public function get_i_bagian_ref($id_document_ref)
    {
        if ($this->i_bagian_ref != null) {
            return $this->i_bagian_ref;
        }

        $table_ref = $this->mmaster->get_table_header_name();
        $sql = <<<SQL
            SELECT * FROM $table_ref WHERE id = $id_document_ref;
        SQL;

        // sjkeluarmakloon jasa, atau yg memakai ID bagian
        if ($table_ref == 'tm_sj_keluar_makloon_jasa') {
            $sql = <<<SQL
                SELECT b.* FROM $table_ref a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian_pembuat
                WHERE a.id = $id_document_ref
            SQL;

            $query = $this->CI->db->query($sql);
            if ($query->num_rows() >= 1) {
                $i_bagian = $query->row()->i_bagian;
                $this->i_bagian_ref = $i_bagian;
                return $this->i_bagian_ref;
            }
        }

        $query = $this->CI->db->query($sql);
        if ($query->num_rows() >= 1) {
            $i_bagian = $query->row()->i_bagian;
            $this->i_bagian_ref = $i_bagian;
            return $this->i_bagian_ref;
        }

        return null;
    }

    public function get_i_document_ref($id_document_ref)
    {
        if ($this->i_document_ref != null) {
            return $this->i_document_ref;
        }

        $table_ref = $this->mmaster->get_table_header_name();
        $i_document_name = $this->mmaster->get_i_document_name();
        $sql = <<<SQL
            SELECT * FROM $table_ref WHERE id = $id_document_ref;
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() >= 1) {
            $i_document_ref = $query->row()->{$i_document_name};
            $this->i_document_ref = $i_document_ref;
            return $this->i_document_ref;
        }

        return null;
    }

    public function get_id_type_makloon($id_document_ref)
    {
        if ($this->id_type_makloon != null && $this->id_type_makloon != 'null') {
            return $this->id_type_makloon;
        }

        $table_ref = $this->mmaster->get_table_header_name();

        $sql = null;
        switch ($table_ref) {
            case 'tm_keluar_pengadaan': {
                $sql = <<<SQL
                        SELECT COALESCE(a.id_type_makloon, b.id_type_makloon_jasa) AS id_type_makloon
                        FROM $table_ref a
                        INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_bagian
                        WHERE a.id = $id_document_ref;
                    SQL;
                break;
            }

            case 'tm_keluar_qc': {
                $sql = <<<SQL
                    SELECT COALESCE(a.id_type_makloon, b.id_type_makloon_jasa) AS id_type_makloon
                    FROM $table_ref a
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_tujuan
                    WHERE a.id = $id_document_ref
                SQL;
                break;
            }

            case 'tm_keluar_makloon_packing':
            case 'tm_keluar_makloon':
            case 'tm_keluar_makloon_qcset_new': {
                $sql = "SELECT id_type_makloon FROM $table_ref WHERE id=$id_document_ref";
                break;
            }

            case 'tm_stb_material_cutting_new': {
                $sql = <<<SQL
                    SELECT b.id_type_makloon_jasa AS id_type_makloon
                    FROM $table_ref a
                    INNER JOIN tr_bagian b ON b.id = a.id_bagian_tujuan
                    WHERE a.id = $id_document_ref
                SQL;
                break;
            }

            case 'tm_sj_keluar_makloon_jasa': {
                $sql = <<<SQL
                    SELECT b.id AS id_type_makloon 
                    FROM tm_sj_keluar_makloon_jasa a
                    INNER JOIN tr_type_makloon b ON b.id_type_makloon_base = a.id_type_makloon AND b.id_company = a.id_company
                    WHERE a.id = $id_document_ref;
                SQL;
                break;
            }

            default: 
            break;
        }

        if ($sql != null) {
            $query = $this->CI->db->query($sql);
            if ($query->num_rows() >= 1) {
                $id_type_makloon = $query->row()->id_type_makloon;
                $this->id_type_makloon = $id_type_makloon;
                return $this->id_type_makloon;
            }
        }

        return null;
    }

    public function get_id_type_makloon_from_bagian($id_document_ref)
    {
        if ($this->id_type_makloon != null && $this->id_type_makloon != 'null') {
            return $this->id_type_makloon;
        }

        $table_ref = $this->mmaster->get_table_header_name();

        $sql = null;
        switch ($table_ref) {
            case 'tm_keluar_pengadaan': {
                $sql = <<<SQL
                        SELECT UNNEST (b.id_type_makloon) AS id_type_makloon
                        FROM tm_keluar_pengadaan a
                        INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company 
                        WHERE a.id = $id_document_ref
                        ORDER BY 1 DESC
                        LIMIT 1
                    SQL;
                break;
            }

            default: 
            break;
        }

        if ($sql != null) {
            $query = $this->CI->db->query($sql);
            if ($query->num_rows() >= 1) {
                $id_type_makloon = $query->row()->id_type_makloon;
                $this->id_type_makloon = $id_type_makloon;
                return $this->id_type_makloon;
            }
        }

        return null;
    }

    public function get_id_type_makloon_from_header($id_document_ref)
    {
        if ($this->id_type_makloon != null && $this->id_type_makloon != 'null') {
            return $this->id_type_makloon;
        }

        $table_ref = $this->mmaster->get_table_header_name();

        $sql = null;
        switch ($table_ref) {
            case 'tm_keluar_pengadaan': {
                $sql = <<<SQL
                        SELECT id_type_makloon
                        FROM tm_keluar_pengadaan a
                        WHERE a.id = $id_document_ref
                        ORDER BY 1 DESC
                    SQL;
                break;
            }

            case 'tm_keluar_qc': {
                $sql = <<<SQL
                        SELECT id_type_makloon
                        FROM tm_keluar_qc a
                        WHERE a.id = $id_document_ref
                        ORDER BY 1 DESC
                    SQL;
                break;
            }

            default: 
            break;
        }

        if ($sql != null) {
            $query = $this->CI->db->query($sql);
            if ($query->num_rows() >= 1) {
                $id_type_makloon = $query->row()->id_type_makloon;
                $this->id_type_makloon = $id_type_makloon;
                return $this->id_type_makloon;
            }
        }

        return null;
    }

    public function get_id_supplier($id_document_ref)
    {
        if ($this->id_supplier != null && $this->id_supplier != 'null') {
            return $this->id_supplier;
        }

        $table_ref = $this->mmaster->get_table_header_name();

        $sql = null;
        switch ($table_ref) {
            case 'tm_keluar_pengadaan': {
                $sql = <<<SQL
                        SELECT c.id_supplier 
                        FROM $table_ref a
                        LEFT JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_bagian 
                        LEFT JOIN tr_bagian_supplier c ON c.id_bagian = b.id AND c.id_company = a.id_company 
                        WHERE a.id = $id_document_ref;
                    SQL;
                break;
            }

            case 'tm_keluar_qc': {     
                $sql = <<<SQL
                        SELECT c.id_supplier 
                        FROM $table_ref a
                        LEFT JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_tujuan
                        LEFT JOIN tr_bagian_supplier c ON c.id_bagian = b.id AND c.id_company = a.id_company 
                        WHERE a.id = $id_document_ref;
                SQL;           
                break;
            }

            case 'tm_keluar_makloon_packing':
            case 'tm_keluar_makloon':
            case 'tm_keluar_makloon_qcset_new': {       
                $sql = "SELECT id_supplier FROM $table_ref WHERE id=$id_document_ref";      
                break;
            }

            case 'tm_stb_material_cutting_new': {
                $sql = <<<SQL
                    SELECT b.id_supplier
                    FROM tm_stb_material_cutting_new a 
                    LEFT JOIN tr_bagian_supplier b ON b.id_bagian = a.id_bagian_tujuan
                    WHERE a.id = $id_document_ref
                SQL;
                break;
            }

            case 'tm_stb_material_cutting_new': {
                $sql = <<<SQL
                    SELECT a.id_supplier
                    FROM tm_sj_keluar_makloon_jasa a
                    WHERE a.id = $id_document_ref
                SQL;
                break;
            }

            default: 
            break;
        }

        if ($sql != null) {
            $query = $this->CI->db->query($sql);
            if ($query->num_rows() >= 1) {
                $id_supplier = $query->row()->id_supplier;
                $this->id_supplier = $id_supplier;
                return $this->id_supplier;
            }
        }

        return null;
    }

    public function generate($id)
    {
        /** data order makloon barang jadi */
        $src = $this->get_order_makloon($id)->row();
        if ($src == null) {
            return;
        }
        $id_document_ref = $src->id_document_ref;
        $table_name = $src->table_name;

        switch($table_name) {
            case ($table_name == 'tm_keluar_makloon_packing'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_makloon_finishing($id_document_ref);
                break;
            }

            case ($table_name == 'tm_keluar_pengadaan'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_pengadaan($id_document_ref);
                break;
            }

            case ($table_name == 'tm_keluar_qc'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_finishing($id_document_ref);
                break;
            }

            case ($table_name == 'tm_stb_material_cutting_new'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_material_cutting_new($id_document_ref);
                break;
            }

            case ($table_name == 'tm_keluar_makloon_qcset_new'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_keluar_makloon_qcset($id_document_ref);
                break;
            }

            case ($table_name == 'tm_keluar_makloon'): {
                $this->set_table_om_active($this->table_header_material);
                $this->generate_from_sj_keluar_makloon($id_document_ref);
                break;
            }

            case ($table_name == 'tm_sj_keluar_makloon_jasa'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_keluar_makloon_jasa($id_document_ref);
                break;
            }

            default:
                // var_dump($table_name); die();
            break;
        }
    }

    public function generate_ref($id_document_ref)
    {   
        $model_ref = $this->mmaster->get_model_alias();

        switch ($model_ref) {
            /** Order makloon barang jadi */
            case ($model_ref == 'sjkeluarfinishing'):
            case ($model_ref == 'sjkeluarpacking'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_makloon_finishing($id_document_ref);
                break;
            }

            case ($model_ref == 'bonkkeluarpengadaan'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_pengadaan($id_document_ref);
                break;
            }

            case ($model_ref == 'bonkeluarqc'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_finishing($id_document_ref);
                break;
            }

            case ($model_ref == 'stbmaterialcutting_new'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_stb_material_cutting_new($id_document_ref);
                break;
            }
            /** Order makloon barang jadi */

            /** order makloon material */
            case ($model_ref == 'sjkeluarmakloon'): {
                $this->set_table_om_active($this->table_header_material);
                $this->generate_from_sj_keluar_makloon($id_document_ref);
                break;
            }
            /** order makloon material */

            /** order makloon pengesetan */
            case ($model_ref == 'sjkeluarmakloonqcset'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_keluar_makloon_qcset($id_document_ref);
                break;
            }
            /** order makloon pengesetan */

            /** order makloon barang jadi */
            case ($model_ref == 'sjkeluarmakloonjasa'): {
                $this->set_table_om_active($this->table_header);
                $this->generate_from_sj_keluar_makloon_jasa($id_document_ref);
                break;
            }

            default: break;
        }
    }

    public function generate_from_sj_makloon_finishing($id)
    {        
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }
        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }
        $i_document_sj = $this->get_i_document_ref($id);

        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_makloon_packing', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;       
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;

        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_detail WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id, $id AS id_document_ref, a.id_product_base,
                    '' AS e_remark, a.n_quantity, 
                    COALESCE(c.v_price, 0) v_price, 0 AS diskon,
                    CASE 
                        WHEN d.f_pkp = 't' THEN e.n_tax 
                        ELSE 0
                    END AS n_tax, e.pengali, e.pembagi, a.i_kode_jasa
                FROM tm_keluar_makloon_packing_item a
                INNER JOIN tm_keluar_makloon_packing b ON b.id = a.id_document                 
                LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE 
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku) 
                                id_product_base,
                                id_supplier,
                                id_type_makloon,
                                d_berlaku,
                                v_price,
                                COALESCE(d_akhir, '9999-12-31') AS d_akhir
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL AND id_company = '$this->id_company'
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                            /*
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon) id_product_base,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC 	
                            */
                ) c ON c.id_product_base = a.id_product_base AND c.id_type_makloon = b.id_type_makloon AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_document) BETWEEN c.d_berlaku AND c.d_akhir
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish 
                WHERE id_document = $id 
                AND a.n_quantity > 0
                ORDER BY 1 DESC
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail (
                id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_product_base)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity_sisa
        SQL;
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);
    }

    public function generate_from_stb_pengadaan($id)
    {
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }
        /** jika ID TYPE MAKLOON masih null, baca dari id_type_makloon tr_bagian */
        if ($id_type_makloon == null or $id_type_makloon == '' or $id_type_makloon == 'null') {
            $id_type_makloon = $this->get_id_type_makloon_from_bagian($id);
        }
        /** jika id type makloon masih null (perubahan bagian tujuan ke Gudang jasa) baca dari table header */
        if ($id_type_makloon == null or $id_type_makloon == '' or $id_type_makloon == 'null') {
            $id_type_makloon = $this->get_id_type_makloon_from_header($id);
        }
        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }
        $i_document_sj = $this->get_i_document_ref($id);

        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_pengadaan', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;      
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;
        
        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_detail WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id,
                    $id AS id_document_ref,
                    aa.id_product_base,
                    '' AS e_remark,
                    a.n_quantity_product_wip AS n_quantity,
                    COALESCE(c.v_price,	0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    a.i_kode_jasa
                    FROM tm_keluar_pengadaan_item_new a
                    INNER JOIN tr_product_wip aa ON aa.id = a.id_product_wip
                    INNER JOIN tm_keluar_pengadaan b ON b.id = a.id_keluar_pengadaan
                    LEFT JOIN tr_type_makloon bb ON bb.id_company = b.id_company AND bb.f_jahit = 't'
                    LEFT JOIN tr_bagian cc ON cc.i_bagian = b.i_tujuan AND cc.id_company = b.id_company_bagian 
                    LEFT JOIN tr_bagian_supplier ccc ON ccc.id_bagian = cc.id AND ccc.id_company = b.id_company
                    LEFT JOIN tr_supplier d ON d.id = ccc.id_supplier AND d.f_status = TRUE
                    LEFT JOIN (
                                SELECT
                                    DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku) 
                                    id_product_base,
                                    id_supplier,
                                    id_type_makloon,
                                    b.e_type_makloon_name,
                                    d_berlaku,
                                    v_price,
                                    COALESCE(d_akhir, '9999-12-31') AS d_akhir
                                FROM tr_makloon_wip a
                                INNER JOIN tr_type_makloon b ON (b.id = a.id_type_makloon)
                                WHERE i_status = '6' AND d_berlaku IS NOT NULL AND a.id_company = '$this->id_company'
                                ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                                /* SELECT
                                    DISTINCT ON (id_product_base, id_supplier, id_type_makloon) id_product_base,
                                    id_supplier,
                                    id_type_makloon,
                                    v_price,
                                    d_berlaku,
                                    d_entry
                                FROM tr_makloon_wip
                                WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                                ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC*/
                            ) c ON c.id_product_base = aa.id_product_base AND c.e_type_makloon_name = bb.e_type_makloon_name /* c.id_type_makloon = bb.id */ AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_keluar_pengadaan) BETWEEN c.d_berlaku AND c.d_akhir
                    LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_keluar_pengadaan) BETWEEN e.d_start AND e.d_finish
                WHERE id_keluar_pengadaan = $id 
                AND a.n_quantity_product_wip > 0
                ORDER BY 1 DESC
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail (
                id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa, 
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_product_base)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity_sisa
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        $this->CI->db->query($sql);
    }

    public function generate_from_stb_finishing($id)
    {
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }
        /** jika ID TYPE MAKLOON masih null, baca dari id_type_makloon tr_bagian */
        if ($id_type_makloon == null or $id_type_makloon == '' or $id_type_makloon == 'null') {
            $id_type_makloon = $this->get_id_type_makloon_from_bagian($id);
        }
        /** jika id type makloon masih null (perubahan bagian tujuan ke Gudang jasa) baca dari table header */
        if ($id_type_makloon == null or $id_type_makloon == '' or $id_type_makloon == 'null') {
            $id_type_makloon = $this->get_id_type_makloon_from_header($id);
        }
        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }
        $i_document_sj = $this->get_i_document_ref($id);

        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_qc', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()',
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;         
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;

        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_detail WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id,
                    $id AS id_document_ref,
                    aaa.id_product_base,
                    '' AS e_remark,
                    a.n_quantity_product AS n_quantity,
                    COALESCE(c.v_price, 0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    a.i_kode_jasa
                FROM tm_keluar_qc_item a
                INNER JOIN tr_product_base aa ON aa.id = a.id_product
                INNER JOIN tr_product_wip aaa ON aaa.id_product_base = aa.id
                INNER JOIN tm_keluar_qc b ON b.id = a.id_keluar_qc
                LEFT JOIN tr_bagian cc ON cc.i_bagian = b.i_tujuan AND cc.id_company = b.id_company_tujuan
                LEFT JOIN tr_type_makloon cd ON cd.id = COALESCE (b.id_type_makloon,cc.id_type_makloon_jasa)
                LEFT JOIN tr_type_makloon bb ON bb.id_company = b.id_company AND bb.e_type_makloon_name = cd.e_type_makloon_name
                /* LEFT JOIN tr_type_makloon bb ON bb.id_company = b.id_company AND bb.f_packing = 't'*//* bb.e_type_makloon_name = 'MAKLOON PACKING'*/
                    /* AND CASE WHEN cc.id_type_makloon_jasa IS NOT NULL THEN cc.id_type_makloon_jasa = bb.id ELSE TRUE END */
                LEFT JOIN tr_bagian_supplier ccc ON ccc.id_bagian = cc.id AND ccc.id_company = b.id_company
                LEFT JOIN tr_supplier d ON d.id = ccc.id_supplier AND d.f_status = TRUE
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku) 
                                id_product_base,
                                id_supplier,
                                id_type_makloon,
                                d_berlaku,
                                v_price,
                                COALESCE(d_akhir, '9999-12-31') AS d_akhir
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL AND id_company = '$this->id_company'
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                            /*
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon) id_product_base,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC 
                            */
                        ) c ON c.id_product_base = aaa.id_product_base AND c.id_type_makloon = bb.id AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_keluar_qc) BETWEEN c.d_berlaku AND c.d_akhir
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_keluar_qc) BETWEEN e.d_start AND e.d_finish
                WHERE id_keluar_qc = $id
                    AND a.n_quantity_product > 0
                ORDER BY 1 DESC 
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail (
                id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, 
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, i_Kode_jasa, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, i_kode_jasa, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_product_base)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity_sisa
        SQL;
        // var_dump($sql); die();
        
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        $this->CI->db->query($sql);
    }

    public function generate_from_stb_material_cutting_new($id)
    {
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }

        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }

        $i_document_sj = $this->get_i_document_ref($id);
        
        $i_kode_jasa = $this->get_default_kode_jasa($id, 'tm_stb_material_cutting_new');
        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_stb_material_cutting_new', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;
        
        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_detail WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id,
                    $id AS id_document_ref,
                    w.id_product_base,
                    '' AS e_remark,
                    ROUND((a.n_quantity_hasil_gelar * p.v_set)) AS n_quantity,
                    COALESCE(c.v_price, 0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    '$i_kode_jasa' AS i_kode_jasa
                FROM tm_stb_material_cutting_item_new a
                INNER JOIN tm_stb_material_cutting_new b ON b.id = a.id_document
                INNER JOIN tm_fccutting_material_new m ON m.id = a.id_fccutting_material_new
                INNER JOIN tm_fccutting_detail_new n ON n.id = m.id_fccutting_detail
                INNER JOIN tr_product_wip w ON w.id = n.id_product_wip
                INNER JOIN tr_product_base q ON q.id = w.id_product_base
                INNER JOIN tr_polacutting_new p ON p.id_product_wip = w.id AND p.id_material = m.id_material AND p.v_set = m.v_set 
                LEFT JOIN tr_type_makloon bb ON bb.id_company = b.id_company AND bb.f_cutting = 't'
                LEFT JOIN tr_bagian cc ON cc.id = b.id_bagian_tujuan 
                LEFT JOIN tr_bagian_supplier ccc ON ccc.id_bagian = cc.id AND ccc.id_company = b.id_company
                LEFT JOIN tr_supplier d ON d.id = ccc.id_supplier AND d.f_status = TRUE
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku) 
                                id_product_base,
                                id_supplier,
                                id_type_makloon,
                                d_berlaku,
                                v_price,
                                COALESCE(d_akhir, '9999-12-31') AS d_akhir
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL AND id_company = '$this->id_company'
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                            /*
                            SELECT
                                DISTINCT ON (id_product_base, id_supplier, id_type_makloon) id_product_base,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_wip
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC 
                            */
                        ) c ON c.id_product_base = w.id_product_base AND c.id_type_makloon = bb.id AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_document) BETWEEN c.d_berlaku AND c.d_akhir
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish
                WHERE a.id_document = $id AND ((a.n_quantity_hasil_gelar * p.v_set) > 0)
                    /** fix kondisi double saat generate ulang */ 
                    /* AND COALESCE(c.v_price,	0) > 0*/
                ORDER BY 1 DESC
            ),
            CTB AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, min(n_quantity) n_quantity, max(v_price) v_price, diskon, n_tax, pengali, pembagi, i_kode_jasa
                FROM CTE 
                GROUP BY 1,2,3,4,/*6,*/7,8,9,10,11
                /** grouping dengan max vprice agar item double diambil yg ada harga nya */
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTB a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail (
                id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price,
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_product_base)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity_sisa
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);
    }

    public function generate_from_sj_keluar_makloon($id)
    {        
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }

        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }

        $i_document_sj = $this->get_i_document_ref($id);

        $i_kode_jasa = $this->get_default_kode_jasa($id, 'tm_keluar_makloon');
        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_om_active (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_makloon', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;       
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;

        /** insert item */
        /** GENERATE baca dari material keluar */
        /*
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id, $id AS id_document_ref,                    
                    a.id_material_keluar AS id_material,
                    '' AS e_remark,
                    SUM(a.n_quantity_keluar) AS n_quantity,
                    COALESCE(c.v_price, 0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    '$i_kode_jasa' AS i_kode_jasa
                FROM tm_sj_makloon_keluar_item a
                INNER JOIN tm_keluar_makloon b ON b.id = a.id_document
                LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_material, id_supplier, id_type_makloon) id_material,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_material
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_material, id_supplier, id_type_makloon, d_berlaku DESC  
                    ) c ON c.id_material = a.id_material_keluar AND c.id_type_makloon = b.id_type_makloon AND c.id_supplier = d.id
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish
                WHERE id_document = $id AND a.id_material_keluar IS NOT NULL
                GROUP BY 1,2,3,4,6,7,8,9,10,11
                ORDER BY 1 DESC
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_material, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail_material (
                id_document, id_document_ref, id_material, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto
            )
            SELECT id, id_document_ref, id_material, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_material)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa
        SQL;
        */

        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_om_item_active WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** GENERATE baca dari material masuk */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id, $id AS id_document_ref,                    
                    aa.id_material_masuk AS id_material,
                    COALESCE(string_agg(a.e_remark, ', '), 'System') AS e_remark,
                    SUM(aa.n_quantity_masuk) AS n_quantity,
                    SUM(a.n_quantity_keluar) AS n_quantity_keluar,
                    COALESCE(c.v_price, 0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    '$i_kode_jasa' AS i_kode_jasa,
                    f.f_bis_bisan,
                    a.id_material_keluar AS id_materil_keluar
                FROM tm_sj_makloon_keluar_item a
                INNER JOIN tm_sj_makloon_keluar_masuk_item aa ON aa.id_keluar = a.id_keluar
                    AND aa.id_document = a.id_document
                    /* AND aa.id_material_keluar = a.id_material_keluar*/
                    AND aa.n_urutan = a.n_urutan
                INNER JOIN tm_keluar_makloon b ON b.id = a.id_document
                LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_material, id_supplier, id_type_makloon, d_berlaku) 
                                id_material,
                                id_supplier,
                                id_type_makloon,
                                d_berlaku,
                                v_price,
                                coalesce(d_akhir, '9999-12-31') AS d_akhir
                            FROM tr_makloon_material
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL AND id_company = '$this->id_company'
                            ORDER BY id_material, id_supplier, id_type_makloon, d_berlaku DESC
                            /*
                            SELECT
                                DISTINCT ON (id_material, id_supplier, id_type_makloon) id_material,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_material
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_material, id_supplier, id_type_makloon, d_berlaku DESC  
                            */
                    ) c ON c.id_material = aa.id_material_masuk AND c.id_type_makloon = b.id_type_makloon AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_document) BETWEEN c.d_berlaku AND c.d_akhir
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish
                LEFT JOIN tr_type_makloon f ON f.id = $id_type_makloon
                WHERE a.id_document = $id AND aa.id_material_masuk IS NOT NULL
                GROUP BY 1,2,3,7,8,9,10,11,12,13,14
                ORDER BY 1 DESC
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_material, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto,
                    f_bis_bisan, n_quantity_keluar
                FROM CTE a,
                LATERAL ( SELECT round(v_price * (CASE WHEN f_bis_bisan = 't' THEN n_quantity_keluar ELSE n_quantity END), 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail_material (
                id_document, id_document_ref, id_material, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_material, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_material)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header_material SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail_material
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header_material.id;
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);
    }

    public function generate_from_sj_keluar_makloon_qcset($id)
    {        
        // $d_document = $this->generate_tanggal_om($id);

        /** ketentuan baru 20250704, tanggal OM disamakan dengan tanggal SJ */
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }

        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }

        $i_document_sj = $this->get_i_document_ref($id);

        $i_kode_jasa = $this->get_default_kode_jasa($id, 'tm_keluar_makloon_qcset_new');
        /* insert header */      
        /*  
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header_panel (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_makloon_qcset_new', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', i_bagian_ref = '$i_bagian_ref', id_type_makloon = $id_type_makloon, id_supplier = $id_supplier
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;
        */

        /** insert header ke barang jadi */        
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_keluar_makloon_qcset_new', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;  
        
        // var_dump($sql); die();
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;

        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM tm_order_makloon_barang_jadi_item WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item OM Panel */
        /** jika terdapat item duplicate, maka ambil nilai terkecil */
        /*
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    ON (a.id_panel_item)
                    $insert_id AS id, $id AS id_document_ref,                    
                    a.id_panel_item,
                    '' AS e_remark,
                    a.n_quantity,
                    COALESCE(c.v_price, 0) v_price,
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax,
                    e.pengali,
                    e.pembagi,
                    '$i_kode_jasa' AS i_kode_jasa
                FROM tm_keluar_makloon_qcset_item_new a
                INNER JOIN tm_keluar_makloon_qcset_new b ON b.id = a.id_document                
                LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE
                LEFT JOIN (
                            SELECT
                                DISTINCT ON (id_panel_item, id_supplier, id_type_makloon) id_panel_item,
                                id_supplier,
                                id_type_makloon,
                                v_price,
                                d_berlaku,
                                d_entry
                            FROM tr_makloon_panel
                            WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                            ORDER BY id_panel_item, id_supplier, id_type_makloon, d_berlaku DESC  
                    ) c ON c.id_panel_item = a.id_panel_item AND c.id_type_makloon = b.id_type_makloon AND c.id_supplier = d.id
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish
                WHERE id_document = $id
                    AND a.n_quantity > 0
                ORDER BY id_panel_item, a.n_quantity ASC 
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_panel_item, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail_panel (
                id_document, id_document_ref, id_panel_item, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto
            )
            SELECT id, id_document_ref, id_panel_item, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_panel_item)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa
        SQL;
        */

        /** insert item ke barang jadi item */        
        $sql = <<<SQL
            WITH CTE AS (
                        SELECT DISTINCT ON (id, id_document_ref, id_product_base) 
                        $insert_id AS id,  $id AS id_document_ref, bc.id_product_base, '' AS e_remark,
                            (a.n_quantity / bb.n_qty_penyusun) AS n_quantity, COALESCE(c.v_price, 0) v_price, 0 AS diskon,
                            CASE
                                WHEN d.f_pkp = 't' THEN e.n_tax
                                ELSE 0
                            END AS n_tax,
                            e.pengali,
                            e.pembagi,
                            '$i_kode_jasa' AS i_kode_jasa
                        FROM tm_keluar_makloon_qcset_item_new a
                        INNER JOIN tm_keluar_makloon_qcset_new b ON b.id = a.id_document
                        INNER JOIN tm_panel_item bb ON bb.id = a.id_panel_item
                        INNER JOIN tr_product_wip bc ON bc.id = bb.id_product_wip
                        LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE
                        LEFT JOIN (
                                    SELECT
                                        DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku) 
                                        id_product_base,
                                        id_supplier,
                                        id_type_makloon,
                                        d_berlaku,
                                        v_price,
                                        COALESCE(d_akhir, '9999-12-31') AS d_akhir
                                    FROM tr_makloon_wip
                                    WHERE i_status = '6' AND d_berlaku IS NOT NULL  AND id_company = '$this->id_company'
                                    ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                                    /*
                                    SELECT DISTINCT ON (id_product_base, id_supplier, id_type_makloon) id_product_base,
                                        id_supplier, id_type_makloon, v_price, d_berlaku, d_entry
                                    FROM tr_makloon_wip
                                    WHERE i_status = '6' AND d_berlaku IS NOT NULL
                                    ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku DESC
                                    */
                                ) c ON c.id_product_base = bc.id_product_base AND c.id_type_makloon = b.id_type_makloon AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_document) BETWEEN c.d_berlaku AND c.d_akhir
                        LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish
                        WHERE id_document = $id
                        ORDER BY id, id_document_ref, id_product_base, a.n_quantity ASC
            ),
            QUERY AS (
                    SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, diskon, v_price, n_tax,
                        pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                    FROM CTE a,
                    LATERAL (SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                    LATERAL (SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                    LATERAL (SELECT
                                CASE
                                    WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2)
                                    ELSE 0
                                END AS v_dpp_new ) l3,
                    LATERAL (SELECT
                                CASE
                                    WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2)
                                    ELSE 0
                                END AS v_ppn) l4,
                    LATERAL (SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto) l5 
            )
            INSERT INTO tm_order_makloon_barang_jadi_item (
                    id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual,
                    v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa, v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
                )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price,
                    diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY 
            ON CONFLICT (id_document, id_document_ref, id_product_base) 
            DO UPDATE SET
                e_remark = EXCLUDED.e_remark,
                n_quantity = EXCLUDED.n_quantity,
                v_price = EXCLUDED.v_price,
                v_price_manual = EXCLUDED.v_price_manual,
                v_diskon_1 = EXCLUDED.v_diskon_1,
                v_diskon_total = EXCLUDED.v_diskon_total,
                n_ppn = EXCLUDED.n_ppn,
                n_pengali = EXCLUDED.n_pengali,
                n_pembagi = EXCLUDED.n_pembagi,
                v_total = EXCLUDED.v_total,
                v_dpp = EXCLUDED.v_dpp,
                v_dpp_new = EXCLUDED.v_dpp_new,
                v_ppn = EXCLUDED.v_ppn,
                v_netto = EXCLUDED.v_netto,
                i_kode_jasa = EXCLUDED.i_kode_jasa,
                n_quantity_sisa = EXCLUDED.n_quantity_sisa
        SQL;

        // var_dump($sql); die();
        $this->CI->db->query($sql);

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);
    }

    public function generate_from_sj_keluar_makloon_jasa($id)
    {
        $d_document = $this->generate_tanggal_om_as_sj($id);

        $i_document = $this->running_number_om($id);
        $i_bagian_ref = $this->get_i_bagian_ref($id);
        $bagian_pembelian = $this->get_bagian_pembelian($i_bagian_ref);
        $i_bagian = $bagian_pembelian->row()->i_bagian;
        $id_type_makloon = $this->get_id_type_makloon($id);
        if ($id_type_makloon == '') {
            $id_type_makloon = 'null';
        }
        $id_supplier = $this->get_id_supplier($id);
        if ($id_supplier == '') {
            $id_supplier = 'null';
        }
        $i_document_sj = $this->get_i_document_ref($id);

        /* insert header */
        $sql = <<<SQL
            WITH CTE AS (
                INSERT INTO $this->table_header (
                    i_document, d_document, i_bagian, id_document_ref, table_name, i_status, id_company, i_bagian_ref, id_type_makloon, id_supplier, i_document_sj
                )
                VALUES(
                    '$i_document', '$d_document', '$i_bagian', $id, 'tm_sj_keluar_makloon_jasa', '$this->default_i_status', $this->id_company, '$i_bagian_ref', $id_type_makloon, $id_supplier, '$i_document_sj'
                )
                ON CONFLICT (table_name, id_document_ref) DO UPDATE SET d_update='NOW()', 
                    i_bagian_ref = EXCLUDED.i_bagian_ref,
                    id_type_makloon = EXCLUDED.id_type_makloon,
                    id_supplier = EXCLUDED.id_supplier,
                    i_status = EXCLUDED.i_status
                RETURNING id
            )
            SELECT id FROM CTE
        SQL;       
        
        $query = $this->CI->db->query($sql)->row();
        $insert_id = $query->id;

        /** set ID OM */
        $this->id_om = $insert_id;

        /* delete item if exists */
        $sql = <<<SQL
            DELETE FROM $this->table_detail WHERE id_document = $insert_id;
        SQL;
        $this->CI->db->query($sql);

        /** insert item */
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    $insert_id AS id, $id AS id_document_ref, a.id_product as id_product_base,
                    '' AS e_remark, a.n_quantity, 
                    COALESCE(c.v_price, 0) v_price, 
                    0 AS diskon,
                    CASE
                        WHEN d.f_pkp = 't' THEN e.n_tax
                        ELSE 0
                    END AS n_tax, e.pengali, e.pembagi, bb.i_kode_jasa /* ini belum selesai kode jasa tidak ada di item nya */
                FROM tm_sj_keluar_makloon_jasa_item a
                INNER JOIN tm_sj_keluar_makloon_jasa b ON b.id = a.id_document     
                INNER JOIN tr_type_makloon_base bb ON bb.id = b.id_type_makloon
                INNER JOIN tr_type_makloon bc ON bc.id_type_makloon_base = bb.id AND bc.id_company = b.id_company AND bc.f_status = 't'
                LEFT JOIN tr_supplier d ON d.id = b.id_supplier AND d.f_status = TRUE 
                LEFT JOIN (
                    SELECT
                        DISTINCT ON (id_product_base, id_supplier, id_type_makloon, d_berlaku, e_table_name) 
                        id_product_base,
                        id_supplier,
                        id_type_makloon,
                        d_berlaku,
                        v_price,
                        COALESCE(d_akhir, '9999-12-31') AS d_akhir,
                        e_table_name
                    FROM tr_makloon_wip
                    WHERE i_status = '6' AND d_berlaku IS NOT NULL AND id_company = '$this->id_company'
                    ORDER BY id_product_base, id_supplier, id_type_makloon, d_berlaku, e_table_name DESC
                    /*
                    SELECT
                        DISTINCT ON
                        (id_product_base, id_supplier, id_type_makloon, e_table_name)
                        id_product_base, id_supplier, id_type_makloon, e_table_name, v_price, d_berlaku, d_entry
                    FROM tr_makloon_wip
                    WHERE i_status = '6' AND d_berlaku IS NOT NULL 
                    ORDER BY id_product_base, id_supplier, id_type_makloon, e_table_name, d_berlaku DESC 	
                    */
                ) c ON c.id_product_base = a.id_product AND c.id_type_makloon = bc.id AND c.id_supplier = d.id AND COALESCE('$d_document', b.d_document) BETWEEN c.d_berlaku AND c.d_akhir AND a.e_table_name = c.e_table_name
                LEFT JOIN tr_tax_amount e ON COALESCE('$d_document', b.d_document) BETWEEN e.d_start AND e.d_finish 
                WHERE id_document = $id 
                AND a.n_quantity > 0
                ORDER BY 1 DESC
            )
            , QUERY AS (
                SELECT 
                    id, id_document_ref, id_product_base, e_remark, n_quantity, diskon,
                    v_price, n_tax, pengali, pembagi, i_kode_jasa, l1.v_gross, l2.v_dpp, l3.v_dpp_new, l4.v_ppn, l5.v_netto
                FROM CTE a,
                LATERAL ( SELECT round(v_price * n_quantity, 2) AS v_gross ) l1,
                LATERAL ( SELECT round(l1.v_gross - diskon, 2) AS v_dpp ) l2,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l2.v_dpp * (pengali / pembagi), 2) ELSE 0 END AS v_dpp_new ) l3,
                LATERAL ( SELECT CASE WHEN n_tax > 0 THEN round(l3.v_dpp_new * (pembagi / 100), 2) ELSE 0 END AS v_ppn) l4,
                LATERAL ( SELECT round(l2.v_dpp + l4.v_ppn, 2) AS v_netto )l5
            )
            INSERT INTO $this->table_detail (
                id_document, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price_manual, 
                v_diskon_1, v_diskon_total, n_ppn, n_pengali, n_pembagi, i_kode_jasa,
                v_total, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity_sisa
            )
            SELECT id, id_document_ref, id_product_base, e_remark, n_quantity, v_price, v_price, 
                diskon, diskon, n_tax, pengali, pembagi, i_kode_jasa, v_gross, v_dpp, v_dpp_new, v_ppn, v_netto, n_quantity
            FROM QUERY
            ON CONFLICT (id_document, id_document_ref, id_product_base)
            DO UPDATE SET 
                e_remark=EXCLUDED.e_remark,
                n_quantity=EXCLUDED.n_quantity,
                v_price=EXCLUDED.v_price,
                v_price_manual=EXCLUDED.v_price_manual,
                v_diskon_1=EXCLUDED.v_diskon_1,
                v_diskon_total=EXCLUDED.v_diskon_total,
                n_ppn=EXCLUDED.n_ppn,
                n_pengali=EXCLUDED.n_pengali,
                n_pembagi=EXCLUDED.n_pembagi,                
                v_total=EXCLUDED.v_total,
                v_dpp=EXCLUDED.v_dpp,
                v_dpp_new=EXCLUDED.v_dpp_new,
                v_ppn=EXCLUDED.v_ppn,
                v_netto=EXCLUDED.v_netto,
                i_kode_jasa=EXCLUDED.i_kode_jasa,
                n_quantity_sisa=EXCLUDED.n_quantity_sisa
        SQL;
        $this->CI->db->query($sql);
        // var_dump($sql); die();

        /** update header */
        $sql = <<<SQL
            UPDATE $this->table_header SET 
                v_total_bruto = x.v_total_bruto,
                v_total_diskon = x.v_diskon_total,
                v_total_dpp = x.v_total_dpp,
                v_total_dpp_lain = x.v_total_dpp_new,
                v_total_ppn = x.v_total_ppn,
                v_total_netto = x.v_total_netto
            FROM (
                SELECT id_document,
                    round(sum(v_total), 2) AS v_total_bruto,
                    round(sum(v_diskon_total), 2) AS v_diskon_total,
                    round(sum(v_dpp), 2) AS v_total_dpp,
                    round(sum(v_dpp_new), 2) AS v_total_dpp_new,
                    round(sum(v_ppn), 2) AS v_total_ppn,
                    round(sum(v_netto), 2) AS v_total_netto
                FROM $this->table_detail 
                WHERE id_document = $insert_id
                GROUP BY 1
            ) x
            WHERE x.id_document = $this->table_header.id;
        SQL;
        // var_dump($sql); die();
        $this->CI->db->query($sql);
    }

    public function get_kode_gudang($i_bagian, $id_company) 
    {
        $sql = <<<SQL
            SELECT b.e_kode_lokasi 
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type
            WHERE a.i_bagian = '$i_bagian' AND a.id_company = $id_company
        SQL;
        $query = $this->CI->db->query($sql);

        if ($query->num_rows() >= 1) {
            if (@$query->row()->e_kode_lokasi != null) {
                $this->kode_gudang = $query->row()->e_kode_lokasi;
            }
        }

        return $this->kode_gudang;
    }

    /** 
     * penambahan kode Jasa di order_makloon_barang_jadi_item secara default baca dari tr_bagian id_type_makloon array pertama
     */
    public function get_default_kode_jasa($id, $table_name)
    {
        $sql = null;
        $kode = '';

        switch ($table_name) {
            case 'tm_stb_material_cutting_new':
                $sql = <<<SQL
                    SELECT x.i_kode_jasa
                    FROM tm_stb_material_cutting_new a
                    INNER JOIN tr_bagian b ON b.id = a.id_bagian_tujuan
                    INNER JOIN tr_type_makloon c ON c.id = b.id_type_makloon_jasa,
                    jsonb_to_recordset(c.b_tipe_jasa) AS x (e_nama_jasa text, i_kode_jasa text)
                    WHERE a.id = $id AND a.id_bagian_tujuan = b.id
                    LIMIT 1
                SQL;
            break;

            case 'tm_keluar_makloon':
                $sql = <<<SQL
                    SELECT x.i_kode_jasa
                    FROM tm_keluar_makloon a
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    INNER JOIN tr_type_makloon c ON c.id = a.id_type_makloon,
                        jsonb_to_recordset(c.b_tipe_jasa) AS x (e_nama_jasa TEXT, i_kode_jasa TEXT)
                    WHERE a.id = $id
                    LIMIT 1
                SQL;
            break;

            case 'tm_keluar_makloon_qcset_new':
                $sql = <<<SQL
                    SELECT x.i_kode_jasa
                    FROM tm_keluar_makloon_qcset_new a
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    INNER JOIN tr_type_makloon c ON c.id = a.id_type_makloon,
                        jsonb_to_recordset(c.b_tipe_jasa) AS x (e_nama_jasa TEXT, i_kode_jasa TEXT)
                    WHERE a.id = $id
                    LIMIT 1
                SQL;
            break;

            default: 
            break;
        }

        if ($sql != null) {
            $query = $this->CI->db->query($sql);

            if ($query->num_rows() >= 1 && @$query->row()->i_kode_jasa != null) {
                $kode = $query->row()->i_kode_jasa;
            }
        }

        return $kode;
    }

    public function set_table_om_active($table_name) {
        $this->table_om_active = $table_name;
        if ($table_name == $this->table_header) {
            $this->table_om_item_active = $this->table_detail;
        } 
        
        if ($table_name == $this->table_header_material) {
            $this->table_om_item_active = $this->table_detail_material;
        }        
    }

    public function get_table_om_active() {
        if ($this->table_om_active == null) {
            $this->table_om_active = $this->table_header; /** default OM barang jadi */
        }

        return $this->table_om_active;
    }

    public function update_act_revisi($id_document_ref=null)
    {
        /** kondisi hanya untuk referensi dari SJ Keluar Makloon material */
        $table_om = $this->get_table_om_active();

        /** jika SJ final approve ulang maka trigger ke status wait approval */
        $sql = <<<SQL
            UPDATE $table_om SET i_status = '2', i_approve_urutan = 1 WHERE id_document_ref = $id_document_ref AND table_name = 'tm_keluar_makloon'
        SQL;
        return $this->CI->db->query($sql);


        if ($this->id_om == null) {
            var_dump('UPDATE ACTION REVISI : ERROR ID OM !');
            return;
        }

        $table_om = $this->get_table_om_active();

        /** jika OM revisi maka trigger ke status wait approval */
        $sql = <<<SQL
            UPDATE $table_om SET i_status = '2', i_approve_urutan = 1 WHERE id = $this->id_om
        SQL;
        $this->CI->db->query($sql);
    }

}


/** function string bukan model class */
class helper_mmaster
{
    protected $table_name;

    public function __construct($table_name)
    {
        $this->table_name = $table_name;
    }

    public function get_table_header_name()
    {
        $string = '';

        switch ($this->table_name) {
            case 'sjkeluarfinishing':
            case 'sjkeluarpacking':
                $string = 'tm_keluar_makloon_packing';
                break;

            case 'bonkkeluarpengadaan':
                $string = 'tm_keluar_pengadaan';
                break;

            case 'bonkeluarqc':
                $string = 'tm_keluar_qc';
                break;

            case 'stbmaterialcutting_new':
                $string = 'tm_stb_material_cutting_new';
                break;

            case 'sjkeluarmakloon':
                $string = 'tm_keluar_makloon';
                break;

            case 'sjkeluarmakloonqcset':
                $string = 'tm_keluar_makloon_qcset_new';
                break;

            case 'sjkeluarmakloonjasa':
                $string = 'tm_sj_keluar_makloon_jasa';
                break;

            default: 
                $string = $this->table_name; // fallback to table name
            break;
        }

        return $string;
    }

    public function get_table_detail_name()
    {
        $string = '';

        switch ($this->table_name) {
            case 'tm_keluar_makloon_packing':
                $string = 'tm_keluar_makloon_packing_item';
                break;

            case 'tm_keluar_pengadaan':
                $string = 'tm_keluar_pengadaan_item_new';
                break;
                
            case 'tm_keluar_qc':
                $string = 'tm_keluar_qc_item';
                break;
            
            case 'tm_stb_material_cutting_new':
                $string = 'tm_stb_material_cutting_item_new';
                break;

            case 'tm_keluar_makloon':
                $string = 'tm_sj_makloon_keluar_item';
                // $string = 'tm_sj_makloon_keluar_masuk_item'; // material masuk
                break;

            case 'tm_keluar_makloon_qcset_new':
                $string = 'tm_keluar_makloon_qcset_item_new';
                break;

            default:  break;
        }

        return $string;
    }

    public function get_i_document_name()
    {
        $string = '';

        switch ($this->table_name) {
            case 'tm_keluar_makloon_packing':
            case 'sjkeluarfinishing':
            case 'sjkeluarpacking':
                $string = 'i_document';
                break;

            case 'tm_keluar_pengadaan':
            case 'bonkkeluarpengadaan':
                $string = 'i_keluar_pengadaan';
                break;

            case 'tm_keluar_qc':
            case 'bonkeluarqc':
                $string = 'i_keluar_qc';
                break;

            case 'tm_stb_material_cutting_new':
            case 'stbmaterialcutting_new':
                $string = 'i_document';
                break;

            case 'sjkeluarmakloon':
            case 'tm_keluar_makloon':
                $string = 'i_document';
                break;

            case 'sjkeluarmakloonqcset':
            case 'tm_keluar_makloon_qcset_new':
            case 'sjkeluarmakloonjasa':
            case 'tm_sj_keluar_makloon_jasa':
                $string = 'i_document';
                break;

            default: break;
        }

        return $string;
    }

    public function get_d_document_name()
    {
        $string = '';

        switch ($this->table_name) {
            case 'tm_keluar_makloon_packing':
            case 'sjkeluarfinishing':
            case 'sjkeluarpacking':
                $string = 'd_document';
                break;

            case 'tm_keluar_pengadaan':
            case 'bonkkeluarpengadaan':
                $string = 'd_keluar_pengadaan';
                break;

            case 'bonkeluarqc':
            case 'tm_keluar_qc':
                $string = 'd_keluar_qc';
                break;
            
            case 'tm_stb_material_cutting_new':
            case 'stbmaterialcutting_new':
                $string = 'd_document';
                break;

            case 'sjkeluarmakloon':
            case 'tm_keluar_makloon':
                $string = 'd_document';
                break;

            case 'sjkeluarmakloonqcset':
            case 'tm_keluar_makloon_qcset_new':
            case 'sjkeluarmakloonjasa':
            case 'tm_sj_keluar_makloon_jasa':
                $string = 'd_document';
                break;

            default: break;
        }

        return $string;
    }

    public function get_model_alias()
    {
        $string = '';

        switch ($this->table_name) {
            case 'tm_keluar_makloon_packing':
                $string = 'sjkeluarfinishing';
                break;

            case 'tm_keluar_pengadaan':
                $string = 'bonkkeluarpengadaan';
                break;

            case 'tm_keluar_qc':
                $string = 'bonkeluarqc';
                break;

            case 'tm_stb_material_cutting_new':
                $string = 'stbmaterialcutting_new';
                break;

            case 'tm_keluar_makloon':
                $string = 'sjkeluarmakloon';
                break;

            case 'tm_keluar_makloon_qcset_new':
                $string = 'sjkeluarmakloonqcset';
                break;

            case 'tm_sj_keluar_makloon_jasa':
                $string = 'sjkeluarmakloonjasa';
                break;

            default: 
                $string = $this->table_name; // fallback to table name
            break;
        }

        return $string;
    }

    // public function get_i_bagian_ref()
    // {
    //     $string = '';

    //     switch ($this->table_name) {
    //         case 'tm_keluar_makloon_packing':
    //         case 'sjkeluarfinishing':
    //         case 'sjkeluarpacking':
    //             $string = 'i_bagian';
    //             break;

    //         case 'tm_keluar_pengadaan':
    //         case 'bonkkeluarpengadaan':
    //             $string = 'i_bagian';
    //             break;

    //         case 'tm_keluar_qc':
    //         case 'bonkeluarqc':
    //             $string = 'i_bagian';
    //             break;

    //         case 'tm_stb_material_cutting_new':
    //         case 'stbmaterialcutting_new':
    //             $string = 'i_bagian';
    //             break;

    //         case 'sjkeluarmakloon':
    //         case 'tm_keluar_makloon':
    //             $string = 'i_bagian';
    //             break;

    //         case 'sjkeluarmakloonqcset':
    //         case 'tm_keluar_makloon_qcset_new':
    //             $string = 'i_bagian';
    //             break;

    //         default: break;
    //     }

    //     return $string;
    // }

}


class Generator_order_makloon_all {
    protected $CI;

    protected $ordermakloonbarangjadi = 'ordermakloonbarangjadi';
    protected $ordermakloonpanel = 'ordermakloonpanel';
    protected $ordermakloonmaterial = 'ordermakloonmaterial';
    
    public $id_company;
    public $d_from;
    public $d_to;
    public $model_code;
    public $EXTERNAL = 2;
    public $TYPE_FINISHING = 23;
    public $TYPE_PACKING = 12;


    
    public function __construct($id_company, $d_from, $d_to, $model_code)
    {
        $this->CI = &get_instance();

        $this->id_company = $id_company;
        $this->d_from = $d_from;
        $this->d_to = $d_to;
        $this->model_code = $model_code;
    }

    public function generate_all()
    {
        switch ($this->model_code) {
            case $this->ordermakloonbarangjadi: {
                $this->generate_all_order_makloon_barang_jadi();
                break;
            }

            case $this->ordermakloonpanel: {
                $this->generate_all_order_makloon_panel();
                break;
            }

            case $this->ordermakloonmaterial: {
                $this->generate_all_order_makloon_material();
                break;
            }

            default: break;
        }
    }

    public function generate_all_order_makloon_barang_jadi()
    {
        /** generate dari STB pengadaan */
        $sql = <<<SQL
            SELECT a.id
            FROM tm_keluar_pengadaan a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_bagian 
            WHERE
                a.id_company = $this->id_company
                AND d_keluar_pengadaan BETWEEN '$this->d_from' AND '$this->d_to'	
                AND a.i_status = '6'
                AND (a.id_company <> a.id_company_bagian
                    OR ( a.id_company = a.id_company_bagian AND b.id_kategori_jahit = $this->EXTERNAL )
                )
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_pengadaan');
                $generator->generate_ref($row->id);
            }
        }

        /** generate dari STB finishing */
        $sql = <<<SQL
            SELECT a.id
            FROM tm_keluar_qc a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_tujuan
            INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
            WHERE a.id_company = $this->id_company
                AND c.i_type = '$this->TYPE_FINISHING'
                AND d_keluar_qc BETWEEN '$this->d_from' AND '$this->d_to'
                AND a.i_status = '6'
                AND (a.id_company <> a.id_company_tujuan
                    OR ( a.id_company = a.id_company_tujuan AND b.id_kategori_jahit = $this->EXTERNAL ) 
                    )
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_qc');
                $generator->generate_ref($row->id);
            }
        }

        /** generate dari Pengeluaran SJ Makloon Finishing */
        $sql = <<<SQL
            SELECT a.id
            FROM tm_keluar_makloon_packing a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            WHERE
                a.id_company = $this->id_company
                AND b.i_type = '$this->TYPE_FINISHING'
                AND a.i_status = '6'
                AND d_document BETWEEN '$this->d_from' AND '$this->d_to'
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_makloon_packing');
                $generator->generate_ref($row->id);
            }
        }

        /** generate dari pengeluaran makloon packing */
        $sql = <<<SQL
            SELECT a.id
            FROM tm_keluar_makloon_packing a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            WHERE
                a.id_company = $this->id_company
                AND b.i_type = '$this->TYPE_PACKING'
                AND a.i_status = '6'
                AND d_document BETWEEN '$this->d_from' AND '$this->d_to'
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_makloon_packing');
                $generator->generate_ref($row->id);
            }
        }

        /** generate dari STB Gudang material Cutting */
        $sql = <<<SQL
            SELECT a.id
            FROM tm_stb_material_cutting_new a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN tr_bagian c ON c.id = a.id_bagian_tujuan
            WHERE
                a.id_company = $this->id_company
                AND ((c.id_company <> $this->id_company) OR (c.id_company = $this->id_company AND c.id_kategori_jahit = $this->EXTERNAL) )
                AND a.i_status = '6'
                AND d_document BETWEEN '$this->d_from' AND '$this->d_to'
                AND a.i_document ILIKE 'SJ%'
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_stb_material_cutting_new');
                $generator->generate_ref($row->id);
            }
        }

    }

    public function generate_all_order_makloon_panel()
    {
        /** generate dari SJ Keluar makloon pengesetan */
        $sql = <<<SQL
            SELECT a.id 
            FROM tm_keluar_makloon_qcset_new a
            WHERE a.id_company = $this->id_company
                AND a.i_status = '6'
                AND a.d_document BETWEEN '$this->d_from' AND '$this->d_to'
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_makloon_qcset_new');
                $generator->generate_ref($row->id);
            }
        }
    }

    public function generate_all_order_makloon_material()
    {
        /** generate dari SJ Keluar ke Internal / Makloon */
        $sql = <<<SQL
            SELECT a.id 
            FROM tm_keluar_makloon a 
            WHERE a.id_company = $this->id_company
                AND a.i_status = '6'
                AND a.d_document BETWEEN '$this->d_from' AND '$this->d_to'
        SQL;
        $query = $this->CI->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $generator = new Generator_order_makloon($this->id_company, null, null, 'tm_keluar_makloon');
                $generator->generate_ref($row->id);
            }
        }
    }

}