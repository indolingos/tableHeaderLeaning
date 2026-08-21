<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    /*----------  DAFTAR DATA MASUK GUDANG JADI SESUAI GUDANG PEMBUAT  ----------*/
    
    function data($i_menu,$folder,$dfrom,$dto)
    {
        if ($dfrom!='' && $dto!='') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        }else{
            $and   = "";
        }

        /* $cek = $this->db->query("SELECT
                i_bagian
            FROM
                tm_masuk_gudang_jadi a
            WHERE
                i_status <> '5'
                AND id_company = '".$this->session->userdata('id_company')."'
                $and
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND id_company = '".$this->session->userdata('id_company')."'
                        AND username = '".$this->session->userdata('username')."')

        ", FALSE);
        if ($this->session->userdata('i_departement')=='1') {
            $bagian = "";
        }else{
            if ($cek->num_rows()>0) {                
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            }else{
                $bagian = "AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND id_company = '".$this->session->userdata('id_company')."'
                        AND username = '".$this->session->userdata('username')."')";
            }
        } */
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT DISTINCT 0 AS NO,
                    a.id AS id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    concat(d.e_bagian_name, ' - ', c2.name) AS e_bagian_name,
                    a.id_document_reff,
                    CASE
                        WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL 
                            THEN CASE WHEN d.i_type = '12' 
                                THEN '[PCK] ' 
                                WHEN d.i_type = '23' 
                                    THEN '[WIP] ' 
                                    ELSE '' END || e.i_keluar_qc
                        WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL 
                            THEN f.i_document
                        ELSE 'Tanpa Referensi'
                    END AS i_referensi,
                    a.e_remark,
                    e_status_name,
                    label_color,
                    g.i_level,
                    l.e_level_name,
                    a.i_status,
                    k.id_closing,
                    '$i_menu' AS i_menu,
                    '$folder' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto
                FROM tm_masuk_gudang_jadi a
                INNER JOIN tr_status_document b ON (b.i_status = a.i_status)
                -- INNER JOIN tm_masuk_gudang_jadi_item c ON (c.id_document = a.id)
                INNER JOIN tr_bagian d ON (d.id = a.id_bagian_pengirim)
                LEFT JOIN public.company c2 ON c2.id = d.id_company
                LEFT JOIN tm_keluar_qc e ON (e.id = a.id_document_reff)
                LEFT JOIN tm_keluar_gudang_jadi f ON (f.id = a.id_document_reff AND a.id_bagian_pengirim = f.id_bagian_tujuan)                  
                LEFT JOIN tr_menu_approve g ON (a.i_approve_urutan = g.n_urut AND g.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (g.i_level = l.i_level)
                INNER JOIN tr_type t on (t.i_type = d.i_type)         
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))       
                WHERE a.i_status <> '5'
                    AND a.id_company = '$this->company'
                    $and
                    AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND id_company = '".$this->session->userdata('id_company')."'
                        AND username = '".$this->session->userdata('username')."')
                ORDER BY a.id DESC";

        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name']. ' '. $data['e_level_name']  ;
            }
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        });

        $datatables->add('action', function ($data) {
            $id         = $data['id'];
            $id_reff    = $data['id_document_reff'];
            $i_status   = trim($data['i_status']);
            $i_level    = $data['i_level'];
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $id_closing        = $data['id_closing'];
            $data       = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$id_reff\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status=='1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_document_reff');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BACA BAGIAN PEMBUAT  ----------*/    

    public function bagian($id=null)
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('a.f_status', 't');
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        $where_and = '';
        if ($id != null) {
            $where_and = " AND a.id=$id";
        }
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' $where_and
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  BACA BAGIAN PENGIRIM  ----------*/    

    public function pengirim($i_menu=null, $ibagian=null, $cari=null)
    {        
        if ($i_menu == null) {
            $i_menu = $this->i_menu;
        }

        $cari = str_replace("'", "", $cari);

        $id_company = $this->session->userdata('id_company');

        $sql_a = "SELECT a.id, a.i_bagian,a.e_bagian_name, c.name 
                FROM tr_bagian a
                JOIN public.company c ON c.id = a.id_company 
                WHERE i_type IN ('12','23')  AND a.f_status = TRUE 
                    AND (a.i_bagian ILIKE '%$cari%' OR a.e_bagian_name ILIKE '%$cari%')
                    AND a.id_company = '$id_company'";

        $sql_b = "SELECT a.id, a.i_bagian,a.e_bagian_name, c.name 
                FROM tr_bagian a
                JOIN public.company c ON c.id = a.id_company 
                WHERE i_type IN ('12','23') AND a.f_status = TRUE
                    AND (a.i_bagian ILIKE '%$cari%' OR a.e_bagian_name ILIKE '%$cari%')
                    AND a.id_type_makloon IS NOT NULL
                    AND a.id_company != '$id_company'";

        $sql = "$sql_a UNION ALL $sql_b";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }    

    public function jeniskeluar(){
        return $this->db->get("tr_jenis_barang_keluar");
    }

    /*----------  RUNNING NO DOKUMEN  ----------*/    

    public function runningnumber($thbl,$tahun,$ibagian)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM tm_masuk_gudang_jadi 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '".$this->session->userdata('id_company')."'
            ORDER BY id DESC");
        if ($cek->num_rows()>0) {
            $kode = $cek->row()->kode;
        }else{
            $kode = 'BBM';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_masuk_gudang_jadi
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '".$this->session->userdata('id_company')."'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 2) = substring('$thbl',1,2)
        ", false);
        if ($query->num_rows() > 0){          
            foreach($query->result() as $row){
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number,"string");
            $n = strlen($number);        
            while($n < 4){            
                $number = "0".$number;
                $n = strlen($number);
            }
            $number = $kode."-".$thbl."-".$number;
            return $number;    
        }else{      
            $number = "0001";
            $nomer  = $kode."-".$thbl."-".$number;
            return $nomer;
        }
    }

    /*----------  CEK NO DOKUMEN  ----------*/
    
    public function cek_kode($kode,$ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_gudang_jadi');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI DATA REFERENSI  ----------*/
    
    public function datareferensi($cari,$ipengirim,$ibagian)
    {
        $idcompany = $this->session->userdata('id_company');

        $sql_keluar_gudang_jadi = "SELECT DISTINCT 
                                        a.id,
                                        i_document,
                                        a.id_bagian_tujuan AS id_bagian, a.e_remark,
                                        c.n_quantity,
                                        0 AS n_quantity_terima,
                                        0 AS n_sisa,
                                        '' AS i_document_om
                                    FROM tm_keluar_gudang_jadi a
                                    INNER JOIN tr_bagian b ON (b.id = a.id_bagian_tujuan)
                                    INNER JOIN tm_keluar_gudang_jadi_item c ON (c.id_document = a.id)
                                    WHERE a.id_company = '$idcompany'
                                        AND a.i_status = '6'
                                        AND c.n_quantity_sisa > 0";

        /** ambil data yg sudah masuk untuk pengecualian */
        // $sql_masuk_gudang_jadi = "SELECT id_document_reff  
        //                             FROM tm_masuk_gudang_jadi tmgj
        //                             WHERE tmgj.i_status IN ('1', '2', '3', '6', '8')";

        $sql_keluar_qc = "SELECT DISTINCT
                                a.id,
                                case 
                                    when d.i_type = '12' then '[PCK] ' 
                                    when d.i_type = '23' then '[WIP] ' 
                                        else '' 
                                end || a.i_keluar_qc AS i_document,
                                c.id AS id_bagian, a.e_remark,
                                b.n_quantity_product AS n_quantity,
                                COALESCE (e.n_quantity, 0) AS n_quantity_terima,
		                        (b.n_quantity_product - COALESCE (e.n_quantity, 0)) AS n_sisa,
                                COALESCE(string_agg(DISTINCT b.i_document_om, ', '), '') AS i_document_om
                            FROM tm_keluar_qc a
                            INNER JOIN tm_keluar_qc_item b ON (b.id_keluar_qc = a.id)
                            INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                            inner join tr_type d on (c.i_type = d.i_type)
                            LEFT JOIN (
                                SELECT 
                                    h.id_product_base, 
                                    g.id_document_reff AS id_keluar_qc,
                                    SUM(h.n_quantity) AS n_quantity
                                FROM tm_masuk_gudang_jadi g
                                JOIN tm_masuk_gudang_jadi_item h ON h.id_document = g.id
                                WHERE g.i_status IN ('1','2','3','6')
                                GROUP BY g.id_document_reff, h.id_product_base
                            ) e ON e.id_keluar_qc = a.id AND e.id_product_base = b.id_product
                            WHERE a.id_company_tujuan = '$idcompany'
                                AND a.i_status = '6'
                                AND b.n_sisa > 0 
                                AND a.d_keluar_qc >= date_trunc('month', current_date - INTERVAL '12 month')::date 
		                        AND (b.n_quantity_product - COALESCE (e.n_quantity, 0)) > 0
                                AND a.i_tujuan = '$ibagian'
                            GROUP BY 1,2,3,4,5,6,7";
                                /*AND a.id NOT IN ($sql_masuk_gudang_jadi)*/

        $sql = "SELECT id, i_document, id_bagian, e_remark, i_document_om, sum(n_sisa) n_sisa
                FROM ( 
                        $sql_keluar_gudang_jadi UNION ALL $sql_keluar_qc
                    ) AS x
                WHERE id_bagian = '$ipengirim' and (i_document ilike '%$cari%' or e_remark ilike '%$cari%' OR i_document_om ILIKE '%$cari%')
                    AND n_sisa > 0
                GROUP BY 1, 2, 3, 4, 5
                ORDER BY 1";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    /*----------  HEADER DATA REFERENSI  ----------*/    

    public function headerreferensi($id,$ipengirim,$ibagian)
    {
        $idcompany = $this->session->userdata('id_company');

        // $sql = "SELECT *
        //         FROM (
        //                 SELECT a.id,
        //                     '0' AS id_jenis_barang_keluar,
        //                     '' AS e_jenis_name,
        //                     a.id_bagian_tujuan AS id_bagian
        //                 FROM tm_keluar_gudang_jadi a
        //                 INNER JOIN tr_bagian b ON (b.id = a.id_bagian_tujuan)
        //                 WHERE a.id_company = '$idcompany'
        //                     AND a.i_status = '6'
        //                 UNION ALL
        //                 SELECT DISTINCT 
        //                     a.id,
        //                     a.id_jenis_barang_keluar, 
        //                     b.e_jenis_name,
        //                     c.id AS id_bagian
        //                 FROM tm_keluar_qc a 
        //                 INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
        //                 LEFT JOIN tr_jenis_barang_keluar b ON (b.id = a.id_jenis_barang_keluar)
        //                 WHERE a.id_company = '$idcompany'
        //                     AND i_status = '6'
        //                     AND a.i_tujuan = '$ibagian'
        //             ) AS x
        //         WHERE id_bagian = '$ipengirim' AND id = '$id'";

        $sql = "SELECT tkq.*, tjbk.e_jenis_name FROM tm_keluar_qc tkq
                INNER JOIN tr_jenis_barang_keluar tjbk ON tjbk.id = tkq.id_jenis_barang_keluar
                WHERE tkq.id = '$id'";
        
        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    /*----------  DETAIL DATA REFERENSI  ----------*/    

    public function detailreferensi($id,$ipengirim,$ibagian)
    {
        // $idcompany = $this->session->userdata('id_company');
        // return $this->db->query("SELECT
        //         *
        //     FROM
        //         (
        //         SELECT
        //             a.id,
        //             a.id_bagian_tujuan AS id_bagian,
        //             id_product_base AS id_product,
        //             i_product_base AS i_product,
        //             e_product_basename AS e_product,
        //             e_color_name,
        //             n_quantity_sisa
        //         FROM
        //             tm_keluar_gudang_jadi a
        //         INNER JOIN tr_bagian b ON
        //             (b.id = a.id_bagian_tujuan)
        //         INNER JOIN tm_keluar_gudang_jadi_item c ON
        //             (c.id_document = a.id)
        //         INNER JOIN tr_product_base d ON
        //             (d.id = c.id_product_base)
        //         INNER JOIN tr_color e ON
        //             (e.i_color = d.i_color
        //             AND d.id_company = e.id_company)
        //         WHERE
        //             a.id_company = '$idcompany'
        //             AND a.i_status = '6'
        //             AND c.n_quantity_sisa > 0
        //     UNION ALL
        //         SELECT
        //             a.id,
        //             c.id AS id_bagian,
        //             id_product,
        //             i_product_base AS i_product,
        //             e_product_basename AS e_product,
        //             e_color_name,
        //             n_sisa AS n_quantity_sisa
        //         FROM
        //             tm_keluar_qc a
        //         INNER JOIN tm_keluar_qc_item b ON
        //             (b.id_keluar_qc = a.id)
        //         INNER JOIN tr_bagian c ON
        //             (c.i_bagian = a.i_bagian
        //             AND a.id_company = c.id_company)
        //         INNER JOIN tr_product_base d ON
        //             (d.id = b.id_product)
        //         INNER JOIN tr_color e ON
        //             (e.i_color = d.i_color
        //             AND d.id_company = e.id_company)
        //         WHERE
        //             a.id_company = '$idcompany'
        //             AND i_status = '6'
        //             AND b.n_sisa > 0
        //             AND a.i_tujuan = '$ibagian') AS x
        //     WHERE
        //         id_bagian = '$ipengirim'
        //         AND id = '$id'
        //     ORDER BY
        //         4
        //     ",
        //     FALSE
        // );

        $sql = "SELECT
                    a.id,
                    c.id AS id_bagian,
                    id_product,
                    i_product_base AS i_product,
                    e_product_basename AS e_product,
                    e_color_name,
                    (b.n_quantity_product - COALESCE (h.n_quantity, 0)) AS n_quantity_product,
                    (b.n_quantity_product - COALESCE (h.n_quantity, 0)) AS n_quantity_sisa,
                    s.e_remark AS e_size_remark,
                    COALESCE (h.n_quantity, 0) AS n_quantity_terima,
	                (b.n_quantity_product - COALESCE (h.n_quantity, 0)) AS n_sisa
                FROM tm_keluar_qc a
                INNER JOIN tm_keluar_qc_item b ON (b.id_keluar_qc = a.id)
                INNER JOIN tr_bagian c ON (c.i_bagian = a.i_bagian AND a.id_company = c.id_company)
                INNER JOIN tr_product_base d ON (d.id = b.id_product)
                INNER JOIN tr_color e ON (e.i_color = d.i_color AND d.id_company = e.id_company)
                LEFT JOIN tr_size s ON s.id = d.id_size
                /*
                LEFT JOIN tm_masuk_gudang_jadi g ON g.id_document_reff = a.id AND g.i_status IN ('1','2','3','6')
                LEFT JOIN tm_masuk_gudang_jadi_item h ON h.id_document = g.id AND h.id_product_base = b.id_product
                */
                LEFT JOIN (
                    SELECT 
                        h.id_product_base, 
                        g.id_document_reff AS id_keluar_qc,
                        SUM(h.n_quantity) AS n_quantity
                    FROM tm_masuk_gudang_jadi g
                    JOIN tm_masuk_gudang_jadi_item h ON h.id_document = g.id
                    WHERE g.i_status IN ('1','2','3','6')
                    GROUP BY g.id_document_reff, h.id_product_base
                ) h ON h.id_keluar_qc = a.id AND h.id_product_base = b.id_product
                WHERE a.id = '$id' 
                    /* AND b.n_sisa > 0 */
                    AND (b.n_quantity_product - COALESCE(h.n_quantity, 0)) > 0
                ORDER BY no_urut_unity ASC, b.id, i_product_base, e_color_name ASC";

        return $this->db->query($sql);
    }

    public function product($cari){
        return $this->db->query("SELECT
                a.id,
                a.i_product_base,
                a.e_product_basename,
                b.e_color_name
            FROM
                tr_product_base a,
                tr_color b
            WHERE
                a.i_color = b.i_color
                AND b.id_company = a.id_company 
                AND a.id_company = '$this->company'
                AND (a.i_product_base ILIKE '%$cari%'
                    OR a.e_product_basename ILIKE '%$cari%')
            ORDER BY
                a.i_product_base
        ", FALSE);
    }

    /*----------  SIMPAN DATA HEADER DAN DETAIL  ----------*/    

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_gudang_jadi');
        return $this->db->get()->row()->id+1;
    }

    public function simpan($id,$idocument,$ddocument,$ibagian,$ipengirim,$ijenis,$ireff,$eremark, $i_sj_supplier=null, $i_document_om=null)
    {
        $data = array(
            'id'                 => $id,
            'id_company'         => $this->session->userdata('id_company'),
            'i_document'         => $idocument,
            'd_document'         => $ddocument,
            'i_bagian'           => $ibagian,
            'id_bagian_pengirim' => $ipengirim,
            'id_document_reff'   => $ireff,
            'e_remark'           => $eremark,
            'd_entry'            => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
        );

        if ($i_sj_supplier != null) {
            $data['i_sj_supplier'] = $i_sj_supplier;
        }

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->insert('tm_masuk_gudang_jadi', $data);
    }

    public function simpandetail($id,$ireff,$idproduct,$nquantity,$nquantityreff,$eremark, $id_barcodes=[])
    {
        if($id_barcodes) {
            $array_barcodes = "{" . join(",", $id_barcodes) . "}" ;
        } else {
            $array_barcodes = null;
        }

        $data = array(
            'id_company'         => $this->session->userdata('id_company'),
            'id_document'        => $id,
            'id_document_reff'   => $ireff,
            'id_product_base'    => $idproduct,
            'n_quantity'         => $nquantity,
            'n_quantity_sisa'    => $nquantity,
            'n_quantity_reff'    => $nquantityreff,
            'e_remark'           => $eremark,
            'id_barcodes' => $array_barcodes
        );

        $this->db->insert('tm_masuk_gudang_jadi_item', $data);
    }

    /*----------  GET DATA HEADER EDIT, VIEW DAN APPROVE  ----------*/
    
    public function dataedit($id)
    {
        return $this->db->query("SELECT
                a.id,
                a.i_document,
                a.i_bagian,
                a.id_bagian_pengirim,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                id_document_reff,
                /* CASE
                    WHEN f.i_document ISNULL THEN e.i_keluar_qc
                    ELSE f.i_document
                END AS i_referensi, */
                CASE
                    WHEN f.i_document ISNULL AND e.i_keluar_qc NOTNULL THEN  case when d.i_type = '12' then '[PCK] ' when d.i_type = '23' then '[WIP] ' else '' end || e.i_keluar_qc
                    WHEN f.i_document NOTNULL AND e.i_keluar_qc ISNULL THEN f.i_document
                    ELSE 'Tanpa Referensi'
                END AS i_referensi,
                b.e_bagian_name,
                d.e_bagian_name AS e_bagian_pengirim,
                a.e_remark,
                a.i_status,
                a.id_jenis_barang_keluar,
                g.e_jenis_name,
                c2.name,
                a.e_remark_scan,
                a.i_sj_supplier,
                a.i_document_om
            FROM tm_masuk_gudang_jadi a
            INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
            INNER JOIN tr_bagian d ON (d.id = a.id_bagian_pengirim)
            LEFT JOIN public.company c2 ON c2.id = d.id_company
            LEFT JOIN tm_keluar_qc e ON (e.id = a.id_document_reff)
            LEFT JOIN tm_keluar_gudang_jadi f ON (f.id = a.id_document_reff AND a.id_bagian_pengirim = f.id_bagian_tujuan)
            LEFT JOIN tr_jenis_barang_keluar g ON (g.id = a.id_jenis_barang_keluar)
            INNER JOIN tr_type h on (h.i_type = d.i_type)
            WHERE
                a.id = '$id'",FALSE
        );
        return $this->db->get();
    }

    /*----------  GET DATA DETAIL EDIT, VIEW DAN APPROVE  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query("SELECT
                i_product_base AS i_product,
                a.id_product_base AS id_product,
                e_product_basename AS e_product,
                e_color_name,
                a.e_remark,
                a.n_quantity,
                CASE
                    WHEN n_sisa ISNULL THEN h.n_quantity_sisa
                    ELSE n_sisa
                END AS n_quantity_sisa,
                a.n_quantity_reff,
                array_to_json(a.id_barcodes) AS id_barcodes,
                s.e_remark AS e_size_remark
            FROM
                tm_masuk_gudang_jadi_item a
            INNER JOIN tm_masuk_gudang_jadi b ON
                (b.id = a.id_document)
            INNER JOIN tr_product_base c ON
                (c.id = a.id_product_base)
            INNER JOIN tr_color d ON
                (d.i_color = c.i_color
                AND c.id_company = d.id_company)
            INNER JOIN tr_bagian i ON
                (i.id = b.id_bagian_pengirim)
            LEFT JOIN tm_keluar_qc e ON
                (e.id = b.id_document_reff
                AND i.i_bagian = e.i_bagian)
            LEFT JOIN tm_keluar_gudang_jadi f ON
                (f.id = b.id_document_reff
                AND b.id_bagian_pengirim = f.id_bagian_tujuan)
            LEFT JOIN tm_keluar_qc_item g ON
                (g.id_keluar_qc = e.id
                AND a.id_product_base = g.id_product)
            LEFT JOIN tm_keluar_gudang_jadi_item h ON
                (h.id_document = f.id
                AND a.id_product_base = h.id_product_base)
            LEFT JOIN tr_size s ON s.id = c.id_size
            WHERE
                a.id_document = '$id'
            ORDER BY
                1
            ",
            FALSE
        );
    }

    /*----------  UPDATE DATA  ----------*/   

    public function update($id,$idocument,$ddocument,$ibagian,$ipengirim,$ijenis,$ireff,$eremark, $i_sj_supplier=null, $i_document_om=null)
    {
        $data = array(
            'id_company'         => $this->session->userdata('id_company'),
            'i_document'         => $idocument,
            'd_document'         => $ddocument,
            'i_bagian'           => $ibagian,
            'id_bagian_pengirim' => $ipengirim,
            'id_document_reff'   => $ireff,
            'e_remark'           => $eremark,
            'd_update'           => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
        );

        if ($i_sj_supplier != null) {
            $data['i_sj_supplier'] = $i_sj_supplier;
        }

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        $this->db->where('id',$id);
        $this->db->update('tm_masuk_gudang_jadi', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (UPDATE)  ----------*/    

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_masuk_gudang_jadi_item');
    }

    /*----------  UPDATE STATUS DOKUMEN  ----------*/

    public function changestatus($id, $istatus)
    {
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_masuk_gudang_jadi a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
            	if ($awal->i_approve_urutan - 1 == 0 ) {
            		$data = array(
	                    'i_status'  => $istatus,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
            	}
            	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
            	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {

                    /** testing RFID, tidak update sisa */
                    if (!$this->is_rfid()) {
                        $this->updatesisa($id);
                    }

                    /** update sisa OM */
                    $this->update_sisa_by_document_om($id, $this->id_company);

                    // $this->db->query("UPDATE tm_keluar_qc_item query
                    // SET n_quantity_product = subquery.n_quantity,
                    //     n_sisa = 0,
                    //     f_item_complete = 't'
                    // FROM (SELECT id_document_reff,id_product_base, n_quantity 
                    // FROM tm_masuk_gudang_jadi_item WHERE id_document = '$id') AS subquery
                    // WHERE query.id_keluar_qc = subquery.id_document_reff AND subquery.id_product_base = query.id_product");
                    $data = array(
	                    'i_status'  => $istatus,
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
            	}
                $now = date('Y-m-d');
            	$this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_gudang_jadi');", FALSE);
                }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_gudang_jadi', $data);
    }
    /* public function changestatus($id,$istatus)
    {
        if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_gudang_jadi', $data);
    } */

    /*----------  UPDATE SISA REFERENSI  ----------*/

    public function updatesisa($id)
    {
        /*----------  Cek ada diqc  ----------*/
        
        $cekada = $this->db->query("SELECT
                id_document_reff
            FROM
                tm_masuk_gudang_jadi a
            INNER JOIN tr_bagian b ON
                (b.id = a.id_bagian_pengirim)
            INNER JOIN tm_keluar_qc c ON
                (c.id = a.id_document_reff
                AND b.i_bagian = c.i_bagian)
            WHERE
                a.id = $id
        ", FALSE);

        if ($cekada->num_rows()>0) {
            $idreff = $cekada->row()->id_document_reff;
        }else{
            $idreff = 0;
        }

        if ($idreff!=0) {                
                $query = $this->db->query("SELECT 
                    id_document_reff,
                    id_product_base,
                    n_quantity
                FROM 
                    tm_masuk_gudang_jadi_item
                WHERE id_document = $id
            ", FALSE);
            
            /*----------  Jika Ada Di qc Update qc, Jika Tidak Ada Update Di Gudang Lain  ----------*/
            
            if ($cekada->num_rows()>0) {
                if ($query->num_rows()>0) {
                    foreach ($query->result() as $key) {
                        
                        /*----------  Cek Sisa Di qc Tidak Kurang Dari Pemenuhan  ----------*/
                        
                        $ceksisa1 = $this->db->query("SELECT 
                                n_sisa
                                FROM 
                                tm_keluar_qc_item
                                WHERE 
                                id_keluar_qc = $key->id_document_reff
                                AND id_product = $key->id_product_base
                                AND n_sisa >= $key->n_quantity
                                ", FALSE);
                        if ($ceksisa1->num_rows()>0) {
                            
                            /*----------  Update Sisa Di qc  ----------*/
                            
                            $this->db->query("UPDATE 
                                tm_keluar_qc_item
                            SET 
                                n_sisa = n_sisa - $key->n_quantity
                            WHERE 
                            id_keluar_qc = $key->id_document_reff
                            AND id_product = $key->id_product_base
                            AND n_sisa >= $key->n_quantity
                            ", FALSE);
                        }
                        // else{
                        //     die();
                        // }
                    }
                }
            }else{
                if ($query->num_rows()>0) {
                    foreach ($query->result() as $key) {

                        /*----------  Cek Sisa Di Gudang Lain Tidak Kurang Dari Pemenuhan  ----------*/
                        
                        $ceksisa2 = $this->db->query("SELECT 
                            n_quantity_sisa
                        FROM 
                            tm_keluar_gudang_jadi_item
                        WHERE 
                            id_document = $key->id_document_reff
                            AND id_product_base = $key->id_product_base
                            AND n_quantity_sisa >= $key->n_quantity
                            ", FALSE);
                            if ($ceksisa2->num_rows()>0) {
                                    
                                    /*----------  Update Sisa Di Gudang Lain  ----------*/
                                    
                                $this->db->query("UPDATE 
                                        tm_keluar_gudang_jadi_item
                                    SET 
                                        n_quantity_sisa = n_quantity_sisa - $key->n_quantity
                                    WHERE 
                                        id_document = $key->id_document_reff
                                        AND id_product_base = $key->id_product_base
                                        AND n_quantity_sisa >= $key->n_quantity
                                    ", FALSE);
                            }
                            // else{
                            //     die();
                            // }
                    }
                }
            }
        }
    }

    public function idbagian($ibagian)
    {
        return $this->db->query("SELECT 
            id
        FROM 
            tr_bagian
        WHERE 
            i_bagian = '$ibagian'
            AND id_company = '$this->company'
        ", FALSE);
    }

    public function verifikasi_barcode($id, $id_reff=null, $e_table='tm_keluar_qc')
    {
        $sql = "SELECT b.*, a.id_product_base, a.id_product_wip
                FROM tr_proses a
                INNER JOIN tr_proses_detail b ON b.id = a.id
                WHERE b.id='$id' 
                AND id_document = '$id_reff'
                AND e_table = '$e_table'";

        return $this->db->query($sql); 
    }

    public function get_status_document_reference($id_reff) 
    {
        $sql = "SELECT a.id, a.i_document, a.i_status, array_to_json(b.id_barcodes) as id_barcodes
                FROM tm_masuk_gudang_jadi a
                INNER JOIN tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                WHERE a.id_document_reff = '$id_reff'
                    AND i_status NOT IN ('5', '9')";

        return $this->db->query($sql);
    }
    
    public function running_number($tgl, $i_bagian, $i_document_ref=null) {        
        require_once APPPATH . 'libraries/Running_number.php';
        
        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_masuk_gudang_jadi',null,null,null,null,null,null,null,null,null,true,$i_document_ref);
        return $running_number->generate();
    }

    public function is_rfid($id_company=null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM public.company WHERE id = $id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return @$query->row()->f_rfid == 't' ? true : false;
        }

        return false;
    }

    /** check dokumen referensi keluar packing yg masih ada sisa pengiriman */
    public function is_valid($id_ref)
    {
        $is_valid = false;

        $sql = <<<SQL
                    SELECT a.id, b.sisa
                    FROM tm_masuk_gudang_jadi a
                    INNER JOIN (
                            SELECT a.id, sum(b.n_sisa) AS sisa
                            FROM tm_keluar_qc a
                            INNER JOIN tm_keluar_qc_item b ON b.id_keluar_qc = a.id
                            WHERE a.id = $id_ref
                            GROUP BY 1
                    )b ON b.id = a.id_document_reff
                    WHERE a.i_status = '6'
        SQL;

        $query = $this->db->query($sql);
        // belum ada di penerimaan
        if ($query->num_rows() == 0) {
            $is_valid = true;
        } else {
            // sudah ada penerimaan, cek sisa
            $result = $query->row();
            if ($result->sisa > 0) {
                $is_valid = true;
            }
        }

        return $is_valid;
    }



    public function get_bagian($q=''){
        return $this->db->query(
            "SELECT id, short, upper(name) AS e_company_name
            FROM public.company 
            WHERE f_unity = TRUE AND (short ILIKE '%$q%' OR name ILIKE '%$q%')
            ORDER BY 2"
        );
    }

    public function update_sisa_by_document_om($id, $id_company)
    {    
        /** cek dokumen OM */
        $sql = "SELECT i_document_om FROM tm_masuk_gudang_jadi WHERE id=$id";
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1 && @$query->row()->i_document_om != '') {
            $i_document_om = $query->row()->i_document_om;
            
            /** konvert i_dokumen_om ke array */
            $array = explode(',', $i_document_om);
            foreach ($array as $i) {
                /** sanitize input */
                $i = trim($i);
                /** cek ke OM barang jadi */
                $sql = "SELECT * FROM tm_order_makloon_barang_jadi WHERE i_document = '$i' AND id_company=$id_company AND i_status = '6'";
                $query = $this->db->query($sql);
                if ($query->num_rows() >= 1) {
                    /** sebelum update check hasil dari sisa, jika minus return error */
                    $sql = <<<SQL
                        SELECT (a.n_quantity_sisa - x.n_quantity) AS n_quantity_sisa  
                        FROM tm_order_makloon_barang_jadi_item a
                        INNER JOIN  (
                            SELECT d.id, b.id_product_base, b.n_quantity
                            FROM tm_masuk_gudang_jadi a
                            INNER JOIN tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = a.i_document_om AND c.id_company = a.id_company
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = b.id_product_base
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status = '6' /*AND a.i_status NOT IN ('5', '9')*/ AND b.id_company = $id_company
                        ) x ON x.id = a.id
                    SQL;
                    $query = $this->db->query($sql);
                    foreach (@$query->result() as $row) {
                        if ((int) $row->n_quantity_sisa < 0) {
                            // break the process
                            $data = [
                                'error' => [
                                    'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                                ]
                            ];
                            echo json_encode($data);
                            die();
                        }
                    }

                    /** update quantity sisa */
                    $sql = <<<SQL
                        UPDATE tm_order_makloon_barang_jadi_item a
                        SET n_quantity_sisa = n_quantity_sisa - x.n_quantity
                        FROM ( 
                            SELECT d.id, b.id_product_base, b.n_quantity 
                            FROM tm_masuk_gudang_jadi a
                            INNER JOIN tm_masuk_gudang_jadi_item b ON b.id_document = a.id
                            INNER JOIN tm_order_makloon_barang_jadi c ON c.i_document = a.i_document_om AND c.id_company = a.id_company 
                            INNER JOIN tm_order_makloon_barang_jadi_item d ON d.id_document = c.id AND d.id_product_base = b.id_product_base
                            WHERE a.id = $id AND a.i_document_om = '$i_document_om' AND c.i_status = '6' AND a.i_status = '6' AND b.id_company = $id_company
                        ) x
                        WHERE x.id = a.id
                    SQL;                    
                    $this->db->query($sql);
                } 
            }
        }
    }

    public function data_referensi($id_company, $dfrom, $dto, $i_menu)
    {
        // $sql_joined = null;
        // $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $id_company]);

        // if ($query->num_rows() > 0) {
        //     $all_sql = [];
        //     foreach ($query->result() as $key) {
        //         $sql = <<<SQL
        //             SELECT * FROM produksi.dblink(
        //                     'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
        //                     $$
        //                     select a.i_company, a.i_store AS i_store, a.i_stb_store AS i_stb_store, a.i_customer_id, a.i_sj, a.d_sj, regexp_replace(c.i_product_supplier, 'PG$', '') AS i_product,
        //                     replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
        //                     replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
        //                     from tm_sj a 
        //                     inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
        //                     inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
        //                     inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
        //                     LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
        //                     WHERE a.d_sj BETWEEN '$dfrom' AND '$dto' AND a.f_sj_cancel = 'f'
        //                         AND a.i_sj_type = '02' AND b.n_deliver > 0
        //                         AND a.i_customer_id = '$key->id_company_from' 
        //                         AND a.i_company = '$key->id_company_unity' 
        //                         AND (
        //                                 (
        //                                     (b.i_product like '%P' OR b.i_product LIKE '%PE') 
        //                                     AND b.i_product NOT like '%JP'
        //                                 ) 
        //                                 OR b.i_product LIKE '%PACK'
        //                                 OR b.i_product LIKE '%PG'
        //                                 OR b.i_product LIKE '%PR'
        //                             )
        //                     ORDER BY a.d_sj DESC, n_item_no ASC
        //                     $$
        //                 ) AS get_data (
        //                     i_company int,
        //                     i_store varchar(10),
        //                     i_stb_store varchar(10),
        //                     i_customer_id int,
        //                     i_sj varchar(50),
        //                     d_sj date,
        //                     i_product varchar(50),
        //                     e_product_name text,
        //                     e_product_motifname varchar(30),
        //                     d_sj_entry timestamp WITHOUT time ZONE,
        //                     n_deliver NUMERIC,
        //                     n_item_no int,
        //                     i_spb_po varchar
        //                 )
        //         SQL;

        //         $all_sql[] = $sql;
        //     }

        //     $sql_joined = join(" UNION ALL ", $all_sql);
        // }
        
        // if ($sql_joined == null) {
        //     return null;
        // }

        // var_dump($sql_joined); die();

        $link_db = null;
        $sql = <<<SQL
            SELECT
                url_db, db_port, user_postgre, password_postgre, db_name,
                string_agg(DISTINCT id_company_unity::text, ',') AS id_company_unity,
                string_agg(DISTINCT id_company_from::text, ',') AS id_company_from
            FROM "produksi"."tr_link_db" WHERE "f_status" = 'true' 
                AND "id_company_tujuan" = $id_company
                AND db_name = '$this->DB_UNITY'
            GROUP BY 1,2,3,4,5
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $link_db = $query->row();
        } 

        if ($link_db == null) {
            return null;
        }

        $sql_joined = <<<SQL
                    SELECT * FROM produksi.dblink(
                    'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
                    $$
                    select a.i_company, a.i_store AS i_store, a.i_stb_store AS i_stb_store, a.i_customer_id, a.i_sj, a.d_sj, regexp_replace(c.i_product_supplier, 'PG$', '') AS i_product,
                    replace(b.e_product_name, 'JASA PACKING ', '') as e_product_name, 
                    replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, s.e_size_name, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
                    from tm_sj a 
                    inner join tm_sj_item b on b.i_company=a.i_company and b.i_sj_type=a.i_sj_type and b.i_area=a.i_area and b.i_sj=a.i_sj
                    inner join tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                    inner join tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true and d.i_size = b.i_size)
                    LEFT JOIN tr_size s ON (s.i_size = d.i_size)
                    LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                    WHERE a.d_sj BETWEEN '$dfrom' AND '$dto' AND a.f_sj_cancel = 'f'
                        AND a.i_sj_type = '02' AND b.n_deliver > 0
                        AND a.i_customer_id IN ($link_db->id_company_from) 
                        AND a.i_company IN ($link_db->id_company_unity) 
                        AND (
                                (
                                    (b.i_product like '%P' OR b.i_product LIKE '%PE') 
                                    AND b.i_product NOT like '%JP'
                                ) 
                                OR b.i_product LIKE '%PACK'
                                OR b.i_product LIKE '%PG'
                                OR b.i_product LIKE '%PR'
                            )
                    ORDER BY a.d_sj DESC, n_item_no ASC
                    $$
                ) AS get_data (
                    i_company int,
                    i_store varchar(10),
                    i_stb_store varchar(10),
                    i_customer_id int,
                    i_sj varchar(50),
                    d_sj date,
                    i_product varchar(50),
                    e_product_name text,
                    e_product_motifname varchar(30),
                    e_size_name varchar(30),
                    d_sj_entry timestamp WITHOUT time ZONE,
                    n_deliver NUMERIC,
                    n_item_no int,
                    i_spb_po varchar
                )
        SQL;

        $sql = <<<SQL
            WITH CTE AS ($sql_joined),
            CTB AS (
                    SELECT DISTINCT ON (a.i_spb_po, a.i_sj, a.n_item_no)
                        a.*,
                        d.e_bagian_name, f."name", d.id AS id_bagian_pengirim,
                        g.id,
                        b.id AS id_om,
                        c.id AS id_document_ref,
                        c.i_keluar_qc AS i_document_ref,
                        g.id AS id_product_base,
                        a.i_product AS i_product_erp,
                        a.e_product_name AS e_product_name_erp,
                        g.e_color_name,
                        /* g.e_size_name, */
                        g.id AS id_color
                    FROM CTE a
                    INNER JOIN tm_order_makloon_barang_jadi b ON b.i_document = a.i_spb_po AND b.id_company = $this->id_company
                    INNER JOIN tm_keluar_qc c ON c.id = b.id_document_ref AND b.table_name = 'tm_keluar_qc'
                    INNER JOIN tr_bagian d ON d.id_company_unity = a.i_company AND d.i_store_unity = COALESCE(a.i_store, a.i_stb_store) AND d.i_type = '12' /*AND d.id_type_makloon_jasa = b.id_type_makloon*/
                    INNER JOIN tr_type_makloon e ON e.id = ANY(d.id_type_makloon)
                    INNER JOIN public.company f ON f.id = d.id_company
                    LEFT JOIN (
                            SELECT a.id, a.i_product_base, a.e_product_basename, b.id AS id_color, b.e_color_name, c.e_size_name
                            FROM tr_product_base a
                            INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company AND b.f_status = 't'
                            INNER JOIN tr_size c ON c.id = a.id_size
                            WHERE a.id_company = $id_company AND a.f_status = 't'
                    ) g ON g.i_product_base = trim(a.i_product) AND trim(g.e_color_name) = trim(a.e_product_motifname) AND upper(trim(g.e_size_name)) = upper(trim(a.e_size_name))
                    /*LEFT JOIN tr_product_base g ON g.i_product_base = trim(a.i_product) AND g.id_company = $this->id_company
                    LEFT JOIN tr_color h ON h.i_color = g.i_color AND h.id_company = g.id_company AND trim(h.e_color_name) = trim(a.e_product_motifname) 
                    LEFT JOIN tr_size i ON i.id = g.id_size*/
                    WHERE b.i_status = '6' AND b.id_company = $this->id_company 
            ),
            CTC AS (
                SELECT 
                    i_company, i_store, i_customer_id, i_sj, d_sj,
                    i_product, e_product_name, e_product_motifname,
                    d_sj_entry, n_deliver, n_item_no,
                    i_spb_po, e_bagian_name, "name",
                    id_bagian_pengirim, id, id_om,
                    id_document_ref, i_document_ref,
                    id_product_base, i_product_erp, e_product_name_erp, e_color_name, e_size_name, id_color
                FROM CTB
                UNION ALL 	
                SELECT 
                    a.id_company AS i_company, NULL AS i_store, NULL AS i_customer_id, a.i_document AS i_sj, a.d_document AS d_sj,
                    d.i_product_base AS i_product, d.e_product_basename AS e_product_name, e.e_color_name AS e_product_motifname,
                    a.d_entry AS d_sj_entry, aa.n_quantity AS n_deliver, aa.id AS n_item_no,
                    c.i_referensi_om AS i_spb_po, b.e_bagian_name, bb."name",
                    b.id AS id_bagian_pengirim, 0 AS id, c.id_referensi_makloon AS id_om,
                    c.id AS id_document_ref, c.i_document AS i_document_ref,
                    aa.id_product AS id_product_base, d.i_product_base AS i_product, d.e_product_basename AS e_product_name, e.e_color_name, e_size_name, e.id AS id_color
                FROM tm_sj a
                INNER JOIN tm_sj_item aa ON aa.id_document = a.id
                /* INNER JOIN tr_bagian b ON b.id = a.id_bagian_realisasi */
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company 
                INNER JOIN public.company bb ON bb.id = b.id_company
                INNER JOIN tm_spj c ON c.id = a.id_document_reff AND a.e_table_name = 'tm_spj'
                INNER JOIN tr_product_base d ON d.id = aa.id_product AND aa.e_table_name = 'tr_product_base'
                INNER JOIN tr_color e ON e.i_color = d.i_color AND e.id_company = d.id_company 
                INNER JOIN tr_size f ON f.id = d.id_size 
                INNER JOIN tr_customer g ON g.id = a.id_customer AND g.id_company_customer = $this->id_company
                LEFT JOIN tm_masuk_gudang_jadi h ON h.i_sj_supplier = a.i_document AND h.i_document_om = c.i_referensi_om AND h.id_company = $this->id_company AND h.i_status NOT IN ('5', '9')
                WHERE a.e_table_name = 'tm_spj' AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    AND h.id IS NULL
                    AND (
                            (
                                (aa.i_product_jasa like '%P' OR aa.i_product_jasa LIKE '%PE') 
                                AND aa.i_product_jasa NOT like '%JP'
                            ) 
                            OR aa.i_product_jasa LIKE '%PACK'
                            OR aa.i_product_jasa LIKE '%PG'
                            OR aa.i_product_jasa LIKE '%PR'
                        )
                ORDER BY 1 DESC 	
            )
            SELECT
                ROW_NUMBER() OVER() AS NO,
                i_sj,
                to_char(d_sj, 'dd-mm-YYYY') AS d_sj,
                i_spb_po,
                i_document_ref,
                concat (e_bagian_name, ' - ', name) AS e_supplier_name,
                a.id_bagian_pengirim,
                id_om,
                id_document_ref,
                json_agg(a ORDER BY n_item_no) AS data_json,
                c.id_closing
            FROM CTC a
            LEFT JOIN (
                SELECT 
                    a.id AS id_masuk_gudang_jadi, 
                    b.id AS id_keluar_qc,
                    a.i_document, 
                    a.i_document_om, 
                    b.i_keluar_qc		
                FROM tm_masuk_gudang_jadi a
                INNER JOIN tm_keluar_qc b ON b.id = a.id_document_reff
                WHERE a.i_status IN ('1', '2', '3', '6') AND b.i_status = '6'
                    AND b.id_company_tujuan = a.id_company
                    AND a.id_company = $id_company	
                    ORDER BY a.id DESC, b.id DESC
            ) b ON b.i_document_om = a.i_spb_po AND b.i_keluar_qc = a.i_sj
            LEFT JOIN (
                SELECT b.id_closing, b.id_closing_transaction, a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                INNER JOIN tm_menu c ON c.id_closing_transaction = b.id_closing_transaction 
                WHERE c.i_menu = '$this->i_menu' AND a.id_company = $id_company AND b.f_open_closing = 'f'
            ) c ON c.i_periode = to_char(a.d_sj, 'yyyymm')
            WHERE b.id_masuk_gudang_jadi IS NULL AND 
                b.id_keluar_qc IS NULL
            GROUP BY 2,	3, 4, 5, 6, 7, 8, 9, 11
        SQL;

        // var_dump($sql); die();

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($dfrom, $dto) {
            $no = $data['no'];
            $id_bagian_pengirim = $data['id_bagian_pengirim'];
            $id_document_ref = $data['id_document_ref'];
            $i_document_ref = $data['i_document_ref'];
            $json = $data['data_json'];
            $json_value = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            $id_closing = $data['id_closing'];
            $action = <<<HTML
                <label class="custom-control custom-checkbox d-none">
                        <input type="checkbox" id="chk_$no" name="items[$no][chk]">
                        <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
                        <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
                        <input type="hidden" id="id_bagian_pengirim_$no" name="items[$no][id_bagian_pengirim]" value="$id_bagian_pengirim">
                        <input type="hidden" id="id_document_ref_$no" name="items[$no][id_document_ref]" value="$id_document_ref">
                        <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
                        <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
                </label>
                <a href="javascript:void(0)" class="submit-form" onclick="submitForm($no)">
                    <i class='fa-lg ti-new-window'></i>
                </a>
            HTML;
            if ($id_closing != null) {
                $action = <<<HTML
                    <span class="label label-inverse label-rouded">Closing</span>
                HTML;
            }
            return $action;
            
            // $form_opener = $this->pquery->form_remote_tag(array('url' => site_url($this->global['folder'] .'/cform/list_referensi'), 'id' => 'form-filter', 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal'));
            // $action = <<<HTML
            //     $form_opener    
            //         <input type="hidden" id="dfrom" name="items[][dfrom]" value="$dfrom">
            //         <input type="hidden" id="dto" name="items[][dto]" value="$dto">
            //         <input type="hidden" id="id_bagian_pengirim" name="items[][id_bagian_pengirim]" value="$id_bagian_pengirim">
            //         <input type="hidden" id="id_document_ref" name="items[][id_document_ref]" value="$id_document_ref">
            //         <input type="hidden" id="i_document_ref" name="items[][i_document_ref]" value="$i_document_ref">
            //         <input type="hidden" id="data_json" name="items[][data_json]" value='$json_value'>
            //         <a href="#" id="submit-form">
            //             <i class='fa-lg ti-new-window'></i>
            //         </a>
            //     </form>
            // HTML;
            return $action;
        });
        
        $datatables->hide('id_om');
        $datatables->hide('id_document_ref');
        // $datatables->hide('i_document_ref');
        $datatables->hide('id_bagian_pengirim');
        $datatables->hide('data_json');
        $datatables->hide('id_closing');
        return $datatables->generate();

    }

    public function query_bagian($id)
    {
        $sql = "SELECT * FROM tr_bagian WHERE id=$id";
        return $this->db->query($sql);
    }

    public function generate_stb_packing($items)
    {
        /** insert header */


        /** insert items */
    }

    public function get_last_surat_jalan_id($i_sj, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tm_keluar_qc WHERE i_keluar_qc = $i_sj AND id_company = $id_company AND id_company_tujuan = $this->id_company
        SQL;    

        $query = $this->db->query($sql);
        if (@$query->row()->id != null) {
            return $query->row()->id;
        }

        return null;
    }

}
/* End of file Mmaster.php */