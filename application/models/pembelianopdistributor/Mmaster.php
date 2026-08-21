<?php
defined("BASEPATH") or exit("No direct script access allowed");

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    public $table_header = 'tm_opbb_distributor';
    public $table_item = 'tm_opbb_distributor_item';


    public function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany = $this->session->userdata("id_company");

        if ($dfrom != "" && $dto != "") {
            $dfrom = date("Y-m-d", strtotime($dfrom));
            $dto = date("Y-m-d", strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter());

        $sql = <<<SQL
                SELECT
                    a.id AS nomor,
                    a.id,
                    initcap(d.e_supplier_name) AS e_supplier_name,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    initcap(COALESCE(c.e_bagian_name, c2.e_customer_name)) AS e_bagian_name,
                    string_agg(DISTINCT COALESCE(g.i_document, g2.i_document), ', ') i_document_ref,
                    string_agg(DISTINCT to_char(COALESCE(g.d_document, g2.d_document), 'dd-mm-yyyy')::TEXT, ', ') d_document_ref,
                    a.e_remark,
                    a.i_status,
                    f.e_status_name,
                    a.n_print,
                    a.id_company,
                    f.label_color,
                    x.i_level,
                    l.e_level_name,
                    a.i_status_op,
                    k.id_closing
                FROM tm_opbb_distributor a
                INNER JOIN (
                    SELECT DISTINCT ON (a.id_document) 
                        a.id_document, id_product,
                        array_agg(DISTINCT COALESCE(a.id_spmb, 0)) id_spmb,
                        array_agg(DISTINCT COALESCE(a.id_spb, 0)) id_spb,
                        sum(n_quantity) n_quantity
                    FROM tm_opbb_distributor_item a
                    INNER JOIN tm_opbb_distributor b ON b.id = a.id_document
                    WHERE b.id_company = $this->id_company AND b.i_status NOT IN ('5')
                    GROUP BY 1, 2
                    HAVING sum(n_quantity) > 0 
                    ) b ON (a.id = b.id_document)
                LEFT JOIN tm_spmb g ON g.id = ANY (b.id_spmb)
                LEFT JOIN tm_spmb_item h ON h.id_document = g.id
                LEFT JOIN tm_spb g2 ON g2.id = ANY (b.id_spb)
                LEFT JOIN tm_spb_item h2 ON h2.id_document = g2.id
                LEFT JOIN tr_bagian c ON g.id_bagian = c.id
                LEFT JOIN tr_customer c2 ON c2.id = g2.id_customer
                LEFT JOIN tr_supplier d ON (a.i_supplier = d.i_supplier AND a.id_company = d.id_company)
                LEFT JOIN tr_status_op e ON (a.i_status_op = e.i_status_op)
                LEFT JOIN tr_status_document f ON (a.i_status = f.i_status)
                LEFT JOIN tr_menu_approve x ON (a.i_approve_urutan = x.n_urut AND x.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (x.i_level = l.i_level)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')
                LEFT JOIN (
                            SELECT
                                b.id_closing,
                                id_closing_transaction,
                                a.i_periode,
                                b.f_open_closing
                            FROM tm_closing a
                            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                            WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                    ) k ON
                    (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.i_status NOT IN ('5')
                    AND a.id_company = $this->id_company
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                GROUP BY a.id, c.e_bagian_name, c2.e_customer_name, d.e_supplier_name,  e.e_status_op,  f.e_status_name,  f.label_color,  x.i_level,  l.e_level_name,  b.n_quantity, k.id_closing
                ORDER BY
                    CASE
                        WHEN a.i_status = '2' THEN 0
                        ELSE 1
                    END,
                    a.i_document DESC
        SQL;
        // var_dump($sql); die();
        $datatables->query($sql, FALSE);

        $datatables->edit("i_document_ref", function ($data) {
            $i_document_ref = trim($data["i_document_ref"]);
            if (strlen($i_document_ref) > 25) {
                return substr($i_document_ref, 0, 25) . " ..";
            }
            return $i_document_ref;
        });

        $datatables->edit("e_status_name", function ($data) {
            $i_status = trim($data["i_status"]);
            if ($i_status == '2') {
                return '<span class="label label-' .
                    $data["label_color"] .
                    ' label-rouded">' .
                    $data["e_status_name"] . ' ' . $data['e_level_name'] .
                    "</span>";
            } else {
                return '<span class="label label-' .
                    $data["label_color"] .
                    ' label-rouded">' .
                    $data["e_status_name"] .
                    "</span>";
            }
        });

        $datatables->edit('n_print', function ($data) {
            if ($data['n_print'] > 0) {
                $status = 'Sudah ' . $data['n_print'] . ' x';
                $warna  = 'info';
            } else {
                $status = 'Belum';
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        });

        $datatables->add("action", function ($data) use ($i_menu, $folder, $dfrom, $dto) {
            $id = $data["id"];
            $i_status = $data['i_status'];
            $id_closing = $data["id_closing"];
            $data = "";

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Lihat Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if($id_closing == null) {
                if (
                    check_role($i_menu, 3) &&
                    ($i_status == "1" ||
                        $i_status == "2" ||
                        $i_status == "3" ||
                        $i_status == "7")
                ) {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                }

                if (
                    check_role($i_menu, 5) &&
                    $i_status == "6"
                ) {
                    $data .= "<a href=\"#\" title='Print' onclick='printx(\"$id\",\"$dfrom\",\"$dto\",\"#main\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }

                if (check_role($i_menu, 7) && $i_status == "2") {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>&nbsp;";
                }
    
                if (check_role($i_menu, 4) && $i_status == "1") {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide("i_status");
        $datatables->hide("i_status_op");
        $datatables->hide("id");
        $datatables->hide("id_company");
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('label_color');

        return $datatables->generate();
    }

    public function data_referensi($folder, $dfrom, $dto)
    {
        if ($dfrom != "" && $dto != "") {
            $dfrom = date("Y-m-d", strtotime($dfrom));
            $dto = date("Y-m-d", strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status='6'";
        } else {
            $where = "AND a.i_status = '6'";
        }

        $datatables = new Datatables(new CodeigniterAdapter());

        // $sql = <<<SQL
        //     WITH CTE AS (
        //         SELECT
        //             0 AS nomor,
        //             ROW_NUMBER() OVER (ORDER BY b.id, d.id) AS i,
        //             c.i_bagian,
        //             b.id AS id_spmb_item,
        //             c.e_bagian_name,
        //             a.i_document,
        //             to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
        //             a.i_status,
        //             a.id AS id_spmb,
        //             d.id AS id_product,
        //             d.i_product_base|| ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
        //             b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
        //             k.id_closing,
        //             '$folder' AS folder
        //         FROM tm_spmb a
        //         INNER JOIN tm_spmb_item b ON b.id_document = a.id
        //         INNER JOIN tr_bagian c ON c.id = a.id_bagian
        //         INNER JOIN tr_product_base d ON d.id = b.id_product
        //         INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
        //         LEFT JOIN tr_size db ON db.id = d.id_size
        //         LEFT JOIN (
        //             SELECT
        //                 b.id_spmb,
        //                 b.id_product,
        //                 sum(b.n_quantity) AS n_quantity
        //             FROM tm_opbb_distributor a
        //             INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
        //             INNER JOIN tr_product_base c ON c.id = b.id_product	
        //             WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
        //             GROUP BY 1, 2 	
        //         ) e ON (e.id_spmb = a.id AND e.id_product = b.id_product)		
        //         LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
        //         LEFT JOIN (
        //             SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
        //             FROM tm_closing a
        //             INNER JOIN tm_closing_item b ON b.id_closing = a.id
        //             WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
        //             ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
        //         WHERE a.id_company = $this->id_company AND a.i_status = '6' AND a.f_request_op = 't'
        //             AND b.n_quantity_request_op > 0
        //             $where                    
        //         ORDER BY a.i_document, a.d_document, d.i_product_base, d.e_product_basename
        //         )
        //         SELECT DISTINCT ON (id_spmb, id_product) 
        //             nomor, i, i_bagian, e_bagian_name, i_document, d_document, i_status, id_spmb, id_product, nama, n_sisa, id_spmb_item, id_closing, folder,
        //             (SELECT count(i) AS jml FROM CTE) AS jml
        //         FROM CTE
        //         WHERE n_sisa > 0
        // SQL;
        // var_dump($sql); die();

        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    0 AS nomor,
                    c.i_bagian,
                    b.id AS id_spmb_item,
                    NULL AS id_spb_item,
                    c.e_bagian_name,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    a.i_status,
                    a.id AS id_spmb,
                    NULL AS id_spb,
                    d.id AS id_product,
                    d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
                    b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
                    k.id_closing,
                    '$folder' AS folder
                FROM tm_spmb a
                INNER JOIN tr_area ae ON ae.id = a.id_area
                INNER JOIN tm_spmb_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian
                INNER JOIN tr_product_base d ON d.id = b.id_product
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
                LEFT JOIN tr_size db ON db.id = d.id_size
                LEFT JOIN (
                        SELECT b.id_spmb, b.id_product, sum(b.n_quantity) AS n_quantity
                    FROM tm_opbb_distributor a
                    INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                    INNER JOIN tr_product_base c ON c.id = b.id_product
                    WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                    GROUP BY 1, 2 ) e ON (e.id_spmb = a.id AND e.id_product = b.id_product)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON b.id_closing = a.id
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '6'
                    AND a.f_request_op = 't'
                    AND b.n_quantity_request_op > 0
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'	
                UNION ALL 	
                SELECT 
                    0 AS nomor,
                    c.i_bagian,
                    NULL AS id_spmb_item,
                    b.id AS id_spb_item,
                    aa.e_customer_name AS e_bagian_name,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    a.i_status,
                    NULL AS id_spmb,
                    a.id AS id_spb,
                    d.id AS id_product,
                    d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
                    b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
                    k.id_closing,
                    '$folder' AS folder
                FROM tm_spb a
                INNER JOIN tr_customer aa ON aa.id = a.id_customer
                INNER JOIN tm_spb_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                INNER JOIN tr_product_base d ON d.id = b.id_product
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
                LEFT JOIN tr_size db ON db.id = d.id_size
                LEFT JOIN (
                        SELECT b.id_spb, b.id_product, sum(b.n_quantity) AS n_quantity
                    FROM tm_opbb_distributor a
                    INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                    INNER JOIN tr_product_base c ON c.id = b.id_product
                    WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                    GROUP BY 1, 2 
                ) e ON (e.id_spb = a.id AND e.id_product = b.id_product)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON b.id_closing = a.id
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm') )
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '6'
                    AND a.f_request_op = 't' 
                    AND b.n_quantity_request_op > 0	
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'	
                ORDER BY i_document, d_document, nama/*, i_product, e_product_basename*/ 
            )
            SELECT
                DISTINCT 
                0 AS no, nomor AS i, i_bagian, e_bagian_name, i_document, d_document, i_status, 
                COALESCE(id_spmb, 0) id_spmb, COALESCE(id_spb, 0) id_spb, 
                id_product, nama, n_sisa, 
                COALESCE(id_spmb_item, 0) id_spmb_item, COALESCE(id_spb_item, 0) id_spb_item, 
                id_closing,
                (SELECT count(nomor) AS jml FROM CTE) AS jml
            FROM CTE
            WHERE n_sisa > 0
        SQL;
                
        $datatables->query($sql, false);

        $datatables->edit('n_sisa', function ($data) {
            return number_format($data['n_sisa'], 2);
        });

        $datatables->add("action", function ($data) use ($folder) {
            $i = $data["i"];
            $jml = $data["jml"];
            $i_document = $data["i_document"];
            $i_bagian = $data["i_bagian"];            
            $i_status = $data["i_status"];
            $id_product = $data["id_product"];
            $id_spmb = $data["id_spmb"];
            $id_spb = $data['id_spb'];
            $id_spmb_item = $data["id_spmb_item"];
            $id_spb_item = $data['id_spb_item'];
            $id_closing = $data["id_closing"];
            $id = "$id_spmb|$id_spmb_item|$id_spb|$id_spb_item|$id_product";
            $data = "";
            $id_closing = null;
            if($id_closing == null) {
                $data .=
                    "
                    <label class=\"custom-control custom-checkbox\"> 
                    <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>
                    <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>
                    <input id=\"id_spmb" . $i . "\" name=\"id_spmb" . $i . "\" value=\"" . $id_spmb . "\" type=\"hidden\">
                    <input id=\"id_spmb_item" . $i . "\" name=\"id_spmb_item" . $i . "\" value=\"" . $id_spmb_item . "\" type=\"hidden\">
                    <input id=\"jml\" name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
                    <input id=\"id_product" . $i . "\" name=\"id_product" . $i . "\" value=\"" . $id_product . "\" type=\"hidden\">";
            }
            return $data;
        });        
        $datatables->hide("i_bagian");
        $datatables->hide("i_status");
        $datatables->hide("id_spmb");
        $datatables->hide("id_spb");
        $datatables->hide("id_spmb_item");
        $datatables->hide("id_spb_item");
        $datatables->hide("id_product");
        $datatables->hide("jml");
        $datatables->hide("i");
        $datatables->hide("id_closing");
        return $datatables->generate();
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian AND a.id_company = b.id_company', 'inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('i_level', $this->session->userdata('i_level'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query(
            "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
                AND a.i_type = '$this->I_TYPE_PEMBELIAN'
			ORDER BY 4, 3 ASC NULLS LAST
        ",
            false
        );
    }

    public function cek_kode($kode)
    {
        $this->db->select("i_op");
        $this->db->from("tm_opbb");
        $this->db->where("i_op", $kode);
        $this->db->where("id_company", $this->session->userdata("id_company"));
        $this->db->where_not_in("i_status", "5");
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun)
    {
        if($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun);
        }
        $cek = $this->db->query(
            "
            SELECT 
                substring(i_document, 1, 2) AS kode 
            FROM $this->table_header 
            WHERE i_status <> '5'
            AND id_company = $this->id_company
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = "OP";
        }
        $query = $this->db->query(
            "
            SELECT max(substring(i_document, 9, 6)) AS max
            FROM $this->table_header
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND id_company = $this->id_company
            AND substring(i_document, 1, 2) = '$kode'
            AND substring(i_document, 4, 2) = substring('$thbl',1,2)
        ",
            false
        );
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*public function gudang($cari, $idepart)
    {
        return $this->db->query(
            "SELECT * FROM tr_bagian WHERE (UPPER(i_bagian) LIKE '%$cari%' OR UPPER(e_bagian_name) LIKE '%$cari%') AND id_company = '" . $this->session->userdata("id_company") . "' ORDER BY e_bagian_name",
            FALSE
        );
    }*/

    /*public function getpp($dfrom1, $dto1, $igudang)
    {
        return $this->db->query(
            "SELECT i_pp FROM tm_pp WHERE d_pp >= '$dfrom1' AND d_pp <=  '$dto1' AND i_status = '6'  AND i_bagian = '$igudang' AND id_company = '" . $this->session->userdata("id_company") . "'",
            FALSE
        );
    }*/

    public function getsup($id_product)
    {
        $id_product = implode(",", $id_product);
        $sql = <<<SQL
            SELECT DISTINCT b.i_supplier,
                b.e_supplier_name,
                jenis_pembelian
            FROM tr_supplier_product_price a
            INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
            INNER JOIN tr_product_base c ON c.id = a.id_product_base
            WHERE b.id_company = $this->id_company
                AND c.id IN ($id_product)
                AND b.f_status = 't'
            ORDER BY 1, 2
        SQL;
        // var_dump($sql); die();
        return $this->db->query($sql, false);
    }

    public function getsup_new($id_spb, $id_spmb)
    {        
        $sql = <<<SQL
            WITH CTE AS (
                SELECT b.id_product
                FROM tm_spb a 
                INNER JOIN tm_spb_item b ON b.id_document = a.id AND b.id_document = $id_spb
                UNION ALL 
                SELECT b.id_product
                FROM tm_spmb a
                INNER JOIN tm_spmb_item b ON b.id_document = a.id AND b.id_document = $id_spmb
                ORDER BY 1
            )
            SELECT DISTINCT b.i_supplier,
                b.e_supplier_name,
                jenis_pembelian, i_type_pajak, n_diskon, f_pkp, n_supplier_toplength
            FROM tr_supplier_product_price a
            INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
            INNER JOIN tr_product_base c ON c.id = a.id_product_base
            WHERE b.id_company = $this->id_company
                AND c.id IN (SELECT DISTINCT id_product FROM CTE)
                AND b.f_status = 't'
            ORDER BY 1, 2
        SQL;
        
        return $this->db->query($sql, false);
    }

    /*public function get_pp_item($dfrom, $dto, $igudang, $i_supplier, $ipp)
    {
        if (!isset($dfrom)) $dfrom = date('Y-m-d');
        if (!isset($dto)) $dto = date('Y-m-d');

        return $this->db->query(
            "
                              SELECT
                                 x.*,
                                 (
                                    SELECT
                                       SUM(a.n_quantity) 
                                    FROM
                                       $this->table_item a,
                                       $this->table_header b 
                                    WHERE
                                       a.id_document = b.id 
                                       AND a.i_material = x.i_material 
                                       AND b.i_status != '9' 
                                 ) AS qty_op 
                              FROM
                                 (
                                    SELECT
                                       a.i_pp,
                                       a.i_bagian,
                                       f.e_bagian_name,
                                       b.i_material,
                                       d.e_material_name,
                                       b.i_satuan_code,
                                       e.e_satuan_name,
                                       b.n_quantity,
                                       g.i_supplier,
                                       b.n_sisa 
                                    FROM
                                       tm_spmb a 
                                       LEFT JOIN
                                          tm_pp_item b 
                                          ON (a.i_pp = b.i_pp)
                                       LEFT JOIN
                                          tr_material d 
                                          ON (b.i_material = d.i_material and a.id_company = d.id_company)
                                       LEFT JOIN
                                          tr_satuan e 
                                          ON (b.i_satuan_code = e.i_satuan_code and a.id_company = e.id_company)
                                       LEFT JOIN
                                          tr_bagian f 
                                          ON (a.i_bagian = f.i_bagian and a.id_company = a.id_company = f.id_company)
                                       LEFT JOIN
                                          tr_supplier_materialprice g 
                                          ON (b.i_material = g.i_material AND g.i_supplier = '$i_supplier' AND a.id_company = g.id_company)
                                    WHERE
                                       a.i_status != '9' 
                                       AND a.d_document >= '$dfrom' 
                                       AND a.d_document <= '$dto' 
                                       AND a.i_bagian = '$igudang' 
                                       AND a.i_pp = '$ipp' 
                                       AND a.id_company = '" . $this->session->userdata("id_company") . "'
                                       AND b.n_sisa NOT IN ('0.00')
                                    ORDER BY
                                       d.e_material_name,
                                       b.i_material,
                                       a.i_pp 
                                 ) AS x 
                              ORDER BY
                                 x.i_pp,
                                 x.e_bagian_name,
                                 x.e_material_name
                              ",
            false
        );
    }*/

    public function cek_data($id)
    {
        $sql = <<<SQL
                WITH MAX_DATE AS (
                    SELECT DISTINCT $id AS id, a.id AS id_spmb, 0 AS id_spb, max(d_document) AS d_document_ref
                    FROM tm_spmb a
                    INNER JOIN tm_spmb_item b ON b.id_document = a.id
                    INNER JOIN tm_opbb_distributor_item c ON c.id_spmb = a.id AND c.id_product = b.id_product
                    WHERE c.id_document = $id
                    GROUP BY 1,2,3
                    UNION ALL
                    SELECT DISTINCT $id AS id, 0 AS id_spmb, a.id AS id_spb, max(d_document) AS d_document_ref
                    FROM tm_spb a
                    INNER JOIN tm_spb_item b ON b.id_document = a.id
                    INNER JOIN tm_opbb_distributor_item c ON c.id_spb = a.id AND c.id_product = b.id_product
                    WHERE c.id_document = $id 
                    GROUP BY 1,2,3
                    ORDER BY 1 DESC, 2 DESC 
                )
                SELECT
                    DISTINCT a.id,
                    a.i_document,
                    a.i_status,
                    a.i_status_op,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    a.i_bagian,
                    f.e_bagian_name AS bagian_pembuat,
                    to_char(a.d_batas_pemenuhan, 'dd-mm-yyyy') AS d_batas_pemenuhan,
                    a.i_status_op,
                    d.e_status_op,
                    /* array_agg(DISTINCT(e.e_bagian_name)) AS e_bagian_name, */
                    a.i_supplier,
                    g.e_supplier_name,
                    g.e_supplier_address,
                    a.e_remark,
                    a.n_top,
                    0 AS n_diskon,
                    a.i_type_pajak,
                    a.f_pkp,
                    a.jenis_pembelian,
                    h.d_document_ref,
                    initcap(COALESCE(v.e_name, a.e_approve)) AS e_approve,
                    initcap(a.e_created) AS e_created,
                    initcap(COALESCE(w.e_name, v.username_atasan)) AS e_approve_2
                FROM $this->table_header a
                LEFT JOIN $this->table_item b ON b.id_document = a.id
                LEFT JOIN tm_spmb c ON c.id = b.id_spmb
                LEFT JOIN tr_status_op d ON d.i_status_op = a.i_status_op
                /* LEFT JOIN tr_bagian e ON e.id = c.id_bagian*/
                LEFT JOIN tr_bagian f ON (a.i_bagian = f.i_bagian AND a.id_company = f.id_company)
                LEFT JOIN tr_supplier g ON (g.i_supplier = a.i_supplier AND a.id_company = g.id_company)
                LEFT JOIN MAX_DATE h ON (
                    (h.id_spb = b.id_spb AND h.id = a.id)
                    OR 
                    (h.id_spmb = b.id_spmb AND h.id = a.id)
                )
                LEFT JOIN tm_user v ON v.username = a.e_approve AND a.id_company = v.id_company
                LEFT JOIN tm_user w ON w.username = v.username_atasan AND w.id_company = $this->id_company
                WHERE a.id = $id AND a.id_company = $this->id_company
                GROUP BY  1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 12, 13, 14, 15, 16, 17, 18, 20, v.e_name, w.e_name, v.username_atasan
        SQL;
        // var_dump($sql); die();
        return $this->db->query($sql, false);
    }

    public function get_item($id)
    {
        $sql = <<<SQL
                SELECT
                    a.id,
                    a.id_document,
                    a.id_spmb,
                    a.id_spb,
                    a.id_product,
                    e.i_product_base,
                    e.e_product_basename,
                    ea.e_color_name,
                    eb.e_size_name,
                    a.n_quantity,
                    a.v_price,
                    a.e_remark,
                    a.v_price,
                    a.v_gross,
                    a.v_netto,
                    a.n_diskon_1,
                    a.n_diskon_2,
                    a.n_diskon_3,
                    a.v_diskon_1,
                    a.v_diskon_2,
                    a.v_diskon_3,
                    a.e_remark AS remark,
                    e.i_satuan_code,
                    COALESCE(c.i_document, c2.i_document) AS i_document_ref,
                    COALESCE(d.n_quantity_request_op, d2.n_quantity_request_op) n_quantity_request_op,
                    regexp_replace(e.e_product_basename, '[^\w]+', ' ', 'g') AS e_product_basename,
                    f.e_satuan_name,
                    g.e_status_op,
                    to_char(COALESCE(c.d_document, c2.d_document), 'dd-mm-yyyy') AS d_document_ref,
                    h.e_bagian_name,
                    b.i_bagian
                FROM  $this->table_item  a
                LEFT JOIN $this->table_header b ON (a.id_document = b.id)
                LEFT JOIN tm_spmb c ON c.id = a.id_spmb
                LEFT JOIN tm_spb c2 ON c2.id = a.id_spb
                LEFT JOIN tm_spmb_item d ON d.id_document = c.id AND d.id_product = a.id_product
                LEFT JOIN tm_spb_item d2 ON d2.id_document = c2.id AND d2.id_product = a.id_product
                LEFT JOIN tr_product_base e ON e.id = COALESCE(d.id_product, d2.id_product)
                LEFT JOIN tr_color ea ON ea.i_color = e.i_color AND ea.id_company = e.id_company
                LEFT JOIN tr_size eb ON eb.id = e.id_size
                LEFT JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company 
                LEFT JOIN tr_status_op g ON b.i_status_op = g.i_status_op
                LEFT JOIN tr_bagian h ON (h.id = c.id_bagian OR (h.i_bagian = c2.i_bagian AND h.id_company = c2.id_company))
                WHERE a.id_document = $id AND b.id_company = $this->id_company
                ORDER BY a.id, e.e_product_basename 
        SQL;
        return $this->db->query($sql, false);
    }

    public function get_item_total($idop, $idcompany)
    {
        return $this->db->query(
            "
              select a.i_material,b.e_material_name , sum(n_quantity) as n_sisa , v_price, v_price_ppn, a.v_price_default , c.e_satuan_name, a.n_min_order, d.e_satuan_name AS e_satuan_name_beli
              from $this->table_item a
              inner join tr_material b on (a.i_material = b.i_material and a.id_company = b.id_company)
              inner join tr_satuan c on (c.i_satuan_code = a.i_satuan_code and c.id_company = b.id_company )
              inner join tr_satuan d on (d.i_satuan_code = a.i_satuan_code_beli and d.id_company = a.id_company)
              where a.id_document = '$idop' and a.id_company = '$idcompany'
              group by a.i_material , b.e_material_name , v_price, v_price_ppn, a.v_price_default , c.e_satuan_name, a.n_min_order, d.e_satuan_name
              order by b.e_material_name                   
            ",
            false
        );
    }

    public function get_item_cetak($idpp, $idop, $idcompany)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_document,
                a.id_pp,
                case when a.i_material_supplier isnull then a.i_material else a.i_material_supplier end as i_material,
                a.n_quantity,
                case when a.v_price_ppn > 0 then a.v_price_ppn else a.v_price end as v_price,
                a.e_remark,
                a.f_btb_complete,
                a.f_op_faktur, 
                a.n_min_order, 
                a.v_price_default,
                b.*,
                a.e_remark AS remark,
                COALESCE (a.i_satuan_code_beli, a.i_satuan_code) AS i_satuan_code,
                d.i_pp,
                d.n_sisa,
                e.e_material_name,
                f.e_satuan_name,
                g.e_status_op,
                d.id as id_pp_item,
                to_char(c.d_pp, 'dd-mm-yyyy') as d_pp,
                h.e_bagian_name,
                a.v_price AS v_price_exclude,
                a.n_ppn
            FROM 
            $this->table_item a
            LEFT JOIN $this->table_header b ON (a.id_document = b.id)
            LEFT JOIN tm_pp c ON (a.id_pp = c.id and a.id_company = c.id_company)
            LEFT JOIN tm_pp_item d ON (a.id_pp = d.id_pp and a.i_material = d.i_material and a.id_company = d.id_company)
            LEFT JOIN tr_material e ON (a.i_material = e.i_material and a.id_company = e.id_company)
            LEFT JOIN tr_satuan f ON (COALESCE (a.i_satuan_code_beli, a.i_satuan_code) = f.i_satuan_code and a.id_company = f.id_company)
            LEFT JOIN tr_status_op g ON (b.i_status_op = g.i_status_op)
            LEFT JOIN tr_bagian h ON (c.i_bagian = h.i_bagian and c.id_company = h.id_company)
            WHERE a.id_document = '$idop' AND a.id_company = '$idcompany' AND a.n_quantity > 0
            order by a.id_pp, e.e_material_name
            ",
            false
        );
    }

    /*public function getPPitem($dfrom, $dto, $i_supplier, $ipp)
    {
        //header("Content-Type: application/json", true);   
        $dfrom      = $this->input->post('dfrom');
        $dto        = $this->input->post('dto');
        $i_supplier  = $this->input->post('isupplier');
        $igudang    = $this->input->post('igudang');
        $ipp        = $this->input->post('ipp');

        if (isset($dfrom)) {
            $tmp   = explode('-', $dfrom);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dfrom1 = $year . '-' . $month . '-' . $day;
        }
        if (isset($dto)) {
            $tmp   = explode('-', $dto);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dto1 = $year . '-' . $month . '-' . $day;
        }
        if (!isset($dfrom)) $dfrom = date('Y-m-d');
        if (!isset($dto)) $dto = date('Y-m-d');
        $this->db->select(
            "x.*,
                               (
                                  select
                                     sum(a.n_quantity) 
                                  from
                                     $this->table_item a,
                                     $this->table_header b 
                                  where
                                     a.i_document = b.i_op 
                                     and a.i_pp = x.i_pp 
                                     and a.i_material = x.i_material 
                                     and a.i_satuan = x.i_satuan 
                                     and b.f_op_cancel = 'f' 
                               )
                               as qty_op 
                            from
                               (
                                  SELECT
                                     a.i_pp,
                                     a.i_kode_master,
                                     f.e_nama_master,
                                     b.i_material,
                                     d.e_material_name,
                                     b.i_satuan,
                                     e.e_satuan,
                                     b.n_quantity,
                                     b.v_price,
                                     g.i_supplier,
                                     b.n_pemenuhan 
                                  FROM
                                     tm_spmb a 
                                     JOIN
                                        tm_pp_item b 
                                        ON a.i_pp = b.i_pp 
                                        and b.f_op_complete = 'false' 
                                     JOIN
                                        tr_material d 
                                        ON b.i_material = d.i_material 
                                     JOIN
                                        tr_satuan e 
                                        ON b.i_satuan = e.i_satuan 
                                     JOIN
                                        tr_master_gudang f 
                                        ON a.i_kode_master = f.i_kode_master 
                                     JOIN
                                        tr_supplier_materialprice g 
                                        ON b.i_material = g.i_material 
                                        and g.i_supplier = '$i_supplier' 
                                  WHERE
                                     f_pp_cancel = 'f' 
                                     and a.d_document >= '$dfrom1' 
                                     and a.d_document <= '$dto1' 
                                     and a.i_kode_master = '$igudang' 
                                     and a.i_pp = '$ipp' 
                                     and b.n_sisa not in 
                                     (
                                        '0.00'
                                     )
                                  ORDER BY
                                     d.e_material_name,
                                     b.i_material,
                                     a.i_pp 
                               )
                               as x 
                            order by
                               x.i_pp,
                               x.e_nama_master,
                               x.e_material_name",
            false
        );
        //and b.i_satuan=g.i_satuan
        return $this->db->get();
    }

    function get_harga($dfrom, $dto, $i_supplier)
    {
      // $db_debug = $this->db->db_debug;
      // $this->db->db_debug = FALSE;
        $dfrom      = $this->input->post('dfrom');
        $dto        = $this->input->post('dto');
        $i_supplier  = $this->input->post('isupplier');
        if (isset($dfrom)) {
            $tmp   = explode('-', $dfrom);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dfrom1 = $year . '-' . $month . '-' . $day;
        }
        if (isset($dto)) {
            $tmp   = explode('-', $dto);
            $day   = $tmp[0];
            $month = $tmp[1];
            $year  = $tmp[2];
            $dto1 = $year . '-' . $month . '-' . $day;
        }
        if (!isset($dfrom)) $dfrom = date('Y-m-d');
        if (!isset($dto)) $dto = date('Y-m-d');
        $this->db->select(
            "x.*, 
                          (
                             select
                                sum(a.n_quantity) as op 
                             from
                                $this->table_item a,
                                $this->table_header b 
                             where
                                a.i_document = b.i_op 
                                and a.i_material = x.i_material 
                                and a.i_satuan = x.i_satuan 
                                and a.i_pp = x.i_pp 
                                and b.f_op_cancel = 'f' 
                          )
                          as op 
                          from
                             (
                                SELECT
                                   a.i_pp,
                                   a.i_material,
                                   c.e_material_name,
                                   a.i_satuan,
                                   d.e_satuan,
                                   a.n_quantity,
                                   b.v_price,
                                   a.v_price as hrgpp,
                                   f.i_kode_master,
                                   g.e_nama_master 
                                FROM
                                   tm_pp_item a 
                                   LEFT JOIN
                                      tr_supplier_materialprice b 
                                      ON a.i_material = b.i_material 
                                      and b.i_supplier = '$i_supplier' 
                                   JOIN
                                      tr_material c 
                                      ON a.i_material = c.i_material 
                                   JOIN
                                      tr_satuan d 
                                      ON a.i_satuan = d.i_satuan 
                                   JOIN
                                      tm_pp f 
                                      ON a.i_pp = f.i_pp 
                                   JOIN
                                      tr_master_gudang g 
                                      ON f.i_kode_master = g.i_kode_master 
                                where
                                   f.d_pp >= '$dfrom1' 
                                   and f.d_pp <= '$dto1' 
                                GROUP BY
                                   a.i_pp,
                                   a.i_material,
                                   c.e_material_name,
                                   a.i_satuan,
                                   d.e_satuan,
                                   a.n_quantity,
                                   b.v_price,
                                   a.v_price,
                                   f.i_kode_master,
                                   g.e_nama_master,
                                   b.i_price_no 
                                ORDER BY
                                   b.i_price_no DESC 
                             )
                             as x",
            false
        );
        return $this->db->get();
      // WHERE a.i_material = '$imaterial' AND a.i_pp = '$ipp
    }*/

    function get_head($id_spmb_item, $id_spb_item, $i_supplier)
    {
        $id_spmb_item = implode(",", $id_spmb_item);
        $id_spb_item = implode(",", $id_spb_item);

        if ((int) $id_spmb_item > 0) {
            // referensi dari SPMB
            $sql = <<<SQL
                SELECT 
                    b.id_company,
                    array_agg(distinct(f.e_bagian_name)) AS e_bagian_name,
                    '$i_supplier' as i_supplier,
                    h.e_supplier_name,
                    h.n_supplier_toplength,
                    h.n_diskon,
                    h.i_type_pajak,
                    h.f_pkp,
                    (SELECT max(d_document) as d_document_ref FROM tm_spmb a, tm_spmb_item b WHERE a.id = b.id_document AND b.id IN ($id_spmb_item)) as d_document_ref
                FROM
                    tm_spmb b
                    INNER JOIN tm_spmb_item a on a.id_document = b.id
                    LEFT JOIN tr_supplier h ON (h.i_supplier = '$i_supplier' AND b.id_company = h.id_company)
                    LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                WHERE
                    b.i_status = '6' AND b.id_company = $this->id_company and a.id IN ($id_spmb_item)
                    group by 1, 3, 4, 5, 6, 7, 8
            SQL;
            return $this->db->query($sql);
        }

        // referensi dari SPB
        $sql = <<<SQL
            SELECT 
                b.id_company,
                array_agg(distinct(f.e_bagian_name)) AS e_bagian_name,
                '$i_supplier' as i_supplier,
                h.e_supplier_name,
                h.n_supplier_toplength,
                h.n_diskon,
                h.i_type_pajak,
                h.f_pkp,
                (SELECT max(d_document) as d_document_ref FROM tm_spb a, tm_spb_item b WHERE a.id = b.id_document AND b.id IN ($id_spb_item)) as d_document_ref
            FROM tm_spb b
                INNER JOIN tm_spb_item a on a.id_document = b.id
                LEFT JOIN tr_supplier h ON (h.i_supplier = '$i_supplier' AND b.id_company = h.id_company)
                LEFT JOIN tr_bagian f ON f.i_bagian = b.i_bagian AND f.id_company = b.id_company
            WHERE b.i_status = '6' AND b.id_company = $this->id_company and a.id IN ($id_spb_item)
            group by 1, 3, 4, 5, 6, 7, 8
        SQL;
        
        return $this->db->query($sql, false );
    }

    function get_head_new($id_spmb, $id_spb, $i_supplier=null)
    {
        if ((int) $id_spmb > 0) {
            // referensi dari SPMB
            $sql = <<<SQL
                SELECT 
                    b.id_company,
                    array_agg(distinct(f.e_bagian_name)) AS e_bagian_name,
                    (SELECT max(d_document) as d_document_ref FROM tm_spmb a, tm_spmb_item b WHERE a.id = b.id_document AND b.id_document IN ($id_spmb)) as d_document_ref
                FROM
                    tm_spmb b
                    INNER JOIN tm_spmb_item a on a.id_document = b.id
                    LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                WHERE
                    b.i_status = '6' AND b.id_company = $this->id_company and a.id_document IN ($id_spmb)
                    group by 1
            SQL;
            return $this->db->query($sql);
        }

        // referensi dari SPB
        $sql = <<<SQL
            SELECT 
                b.id_company,
                array_agg(distinct(f.e_bagian_name)) AS e_bagian_name,
                (SELECT max(d_document) as d_document_ref FROM tm_spb a, tm_spb_item b WHERE a.id = b.id_document AND b.id IN ($id_spb)) as d_document_ref
            FROM tm_spb b
                INNER JOIN tm_spb_item a on a.id_document = b.id
                LEFT JOIN tr_bagian f ON f.i_bagian = b.i_bagian AND f.id_company = b.id_company
            WHERE b.i_status = '6' AND b.id_company = $this->id_company and a.id_document IN ($id_spb)
            group by 1
        SQL;
        
        return $this->db->query($sql, false );
    }

    function get_harga1($id_spmb_item, $id_spb_item, $i_supplier, $jenis=null)
    {        
        $id_spmb_item = implode(",", $id_spmb_item);
        $id_spb_item = implode(",", $id_spb_item);

        if ((int) $id_spmb_item > 0) {
            // referensi dari SPBM
            $sql = <<<SQL
                    SELECT DISTINCT
                    x.*,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                    (
                        SELECT sum(coalesce(a.n_quantity,0)) as qty_op
                        FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                        WHERE a.id_document = b.id 
                            AND a.id_product = x.id_product
                            AND a.id_spmb = x.id_spmb
                            AND b.i_status IN ('2','6')
                            AND b.id_company = $this->id_company
                        ) AS qty_op
                    FROM
                    (
                        SELECT 
                            a.id_document AS id_spmb,
                            null AS id_spb,
                            b.i_document AS i_document_ref,
                            b.d_document AS d_document_ref,
                            a.id_product,
                            d.i_product_base,
                            regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                            da.e_color_name,
                            db.e_size_name,
                            d.i_satuan_code,
                            e.e_satuan_name,
                            a.n_quantity,
                            c.v_price,
                            a.v_price as harga_spmb,
                            f.i_bagian,
                            f.e_bagian_name,
                            c.i_supplier,
                            h.e_supplier_name,
                            a.n_quantity_realisasi,
                            a.n_quantity_request_op,
                            h.n_supplier_toplength,
                            h.n_diskon,
                            h.i_type_pajak,
                            h.f_pkp,
                            coalesce(c.n_order, 0) as n_order,
                            CASE 
                                WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                    THEN d.i_product_base
                                ELSE c.i_product_base_supplier 
                            END AS i_product_base_supplier ,
                            0 AS v_price_include,
                            0 AS v_price_exclude
                        FROM tm_spmb_item a
                        LEFT JOIN  tm_spmb b ON b.id = a.id_document
                        LEFT JOIN (
                            SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                            FROM (
                                SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                                FROM tr_supplier_product_price 
                                WHERE i_status='6' AND f_status = true 
                                    AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                    ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                            ) AS x
                            INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                        ) AS c ON (c.i_supplier = '$i_supplier' 
                                AND c.id_company = a.id_company 
                                AND a.id_product = c.id_product_base 
                            )
                        LEFT JOIN tr_product_base d ON d.id = a.id_product
                        LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                        LEFT JOIN tr_size db ON db.id = d.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                        LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                        LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                        WHERE b.i_status = '6' AND a.id_company = $this->id_company
                            AND a.id IN ($id_spmb_item)
                            AND a.n_quantity_request_op > 0
                        ORDER BY d.i_product_base, d.e_product_basename ASC
                    ) AS x  
                    LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish)
                    ORDER BY x.id_spmb, x.e_product_basename
            SQL;
    
            return $this->db->query($sql, FALSE);
        }

        // referensi dari SPB 
        $sql = <<<SQL
                SELECT DISTINCT
                x.*,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                (
                    SELECT sum(coalesce(a.n_quantity,0)) as qty_op
                    FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                    WHERE a.id_document = b.id 
                        AND a.id_product = x.id_product
                        AND a.id_spb = x.id_spb
                        AND b.i_status IN ('2','6')
                        AND b.id_company = $this->id_company
                    ) AS qty_op
                FROM
                (
                    SELECT 
                        null AS id_spmb,
                        a.id_document AS id_spb,
                        b.i_document AS i_document_ref,
                        b.d_document AS d_document_ref,
                        a.id_product,
                        d.i_product_base,
                        regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                        da.e_color_name,
                        db.e_size_name,
                        d.i_satuan_code,
                        e.e_satuan_name,
                        a.n_quantity,
                        c.v_price,
                        a.v_price as harga_spmb,
                        f.i_bagian,
                        f.e_bagian_name,
                        c.i_supplier,
                        h.e_supplier_name,
                        a.n_quantity_realisasi,
                        a.n_quantity_request_op,
                        h.n_supplier_toplength,
                        h.n_diskon,
                        h.i_type_pajak,
                        h.f_pkp,
                        coalesce(c.n_order, 0) as n_order,
                        CASE 
                            WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                THEN d.i_product_base
                            ELSE c.i_product_base_supplier 
                        END AS i_product_base_supplier ,
                        0 AS v_price_include,
                        0 AS v_price_exclude
                    FROM tm_spb_item a
                    LEFT JOIN tm_spb b ON b.id = a.id_document
                    LEFT JOIN (
                        SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                        FROM (
                            SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                            FROM tr_supplier_product_price 
                            WHERE i_status='6' AND f_status = true 
                                AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                        ) AS x
                        INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                    ) AS c ON (c.i_supplier = '$i_supplier' 
                            AND c.id_company = a.id_company 
                            AND a.id_product = c.id_product_base 
                        )
                    LEFT JOIN tr_product_base d ON d.id = a.id_product
                    LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                    LEFT JOIN tr_size db ON db.id = d.id_size
                    LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tr_bagian f ON f.i_bagian = b.i_bagian AND f.id_company = b.id_company
                    LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                    WHERE b.i_status = '6' AND a.id_company = $this->id_company
                        AND a.id IN ($id_spb_item)
                        AND a.n_quantity_request_op > 0
                    ORDER BY d.i_product_base, d.e_product_basename ASC
                ) AS x  
                LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish)
                ORDER BY x.id_spmb, x.e_product_basename
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);

    }

    /** perbedaan gengan get_harga 1 adalah ini menggunakan id header sebagai join table nya */
    function get_harga2($id_spmb_item, $id_spb_item, $i_supplier, $jenis=null)
    {        
        $id_spmb_item = implode(",", $id_spmb_item);
        $id_spb_item = implode(",", $id_spb_item);

        if ((int) $id_spmb_item > 0) {
            // referensi dari SPBM
            $sql = <<<SQL
                    SELECT DISTINCT
                    x.*,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                    (
                        SELECT sum(coalesce(a.n_quantity,0)) as qty_op
                        FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                        WHERE a.id_document = b.id 
                            AND a.id_product = x.id_product
                            AND a.id_spmb = x.id_spmb
                            AND b.i_status IN ('2','6')
                            AND b.id_company = $this->id_company
                        ) AS qty_op
                    FROM
                    (
                        SELECT 
                            a.id_document AS id_spmb,
                            null AS id_spb,
                            b.i_document AS i_document_ref,
                            b.d_document AS d_document_ref,
                            a.id_product,
                            d.i_product_base,
                            regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                            da.e_color_name,
                            db.e_size_name,
                            d.i_satuan_code,
                            e.e_satuan_name,
                            a.n_quantity,
                            c.v_price,
                            a.v_price as harga_spmb,
                            f.i_bagian,
                            f.e_bagian_name,
                            c.i_supplier,
                            h.e_supplier_name,
                            a.n_quantity_realisasi,
                            a.n_quantity_request_op,
                            h.n_supplier_toplength,
                            h.n_diskon,
                            h.i_type_pajak,
                            h.f_pkp,
                            coalesce(c.n_order, 0) as n_order,
                            CASE 
                                WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                    THEN d.i_product_base
                                ELSE c.i_product_base_supplier 
                            END AS i_product_base_supplier ,
                            0 AS v_price_include,
                            0 AS v_price_exclude
                        FROM tm_spmb_item a
                        INNER JOIN tm_spmb_item a1 on a1.id = a.id
                        LEFT JOIN tm_spmb b ON b.id = a.id_document                        
                        LEFT JOIN (
                            SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                            FROM (
                                SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                                FROM tr_supplier_product_price 
                                WHERE i_status='6' AND f_status = true 
                                    AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                    ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                            ) AS x
                            INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                        ) AS c ON (c.i_supplier = '$i_supplier' 
                                AND c.id_company = a.id_company 
                                AND a.id_product = c.id_product_base 
                            )
                        LEFT JOIN tr_product_base d ON d.id = a.id_product
                        LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                        LEFT JOIN tr_size db ON db.id = d.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                        LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                        LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                        LEFT JOIN (
                                SELECT b.id_spb, b.id_product
                                FROM tm_opbb_distributor a
                                INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                                INNER JOIN tr_product_base c ON c.id = b.id_product
                                WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                                GROUP BY 1, 2 
                                ORDER BY 1 DESC
                        ) i ON i.id_spb = a.id_document AND i.id_product = a.id_product
                        WHERE b.i_status = '6' AND a.id_company = $this->id_company
                            AND b.id IN (
                                SELECT id_document FROM tm_spmb_item WHERE id IN ($id_spmb_item)
                            )
                            AND a1.id_document = b.id
                            AND a.n_quantity_request_op > 0
                            AND i.id_product IS NULL
                        ORDER BY d.i_product_base, d.e_product_basename ASC
                    ) AS x  
                    LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish)
                    ORDER BY x.id_spmb, x.e_product_basename
            SQL;
    
            return $this->db->query($sql, FALSE);
        }

        // referensi dari SPB 
        $sql = <<<SQL
                SELECT DISTINCT
                x.*,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                (
                    SELECT sum(coalesce(a.n_quantity,0)) as qty_op
                    FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                    WHERE a.id_document = b.id 
                        AND a.id_product = x.id_product
                        AND a.id_spb = x.id_spb
                        AND b.i_status IN ('2','6')
                        AND b.id_company = $this->id_company
                    ) AS qty_op
                FROM
                (
                    SELECT 
                        null AS id_spmb,
                        a.id_document AS id_spb,
                        b.i_document AS i_document_ref,
                        b.d_document AS d_document_ref,
                        a.id_product,
                        d.i_product_base,
                        regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                        da.e_color_name,
                        db.e_size_name,
                        d.i_satuan_code,
                        e.e_satuan_name,
                        a.n_quantity,
                        c.v_price,
                        a.v_price as harga_spmb,
                        f.i_bagian,
                        f.e_bagian_name,
                        c.i_supplier,
                        h.e_supplier_name,
                        a.n_quantity_realisasi,
                        a.n_quantity_request_op,
                        h.n_supplier_toplength,
                        h.n_diskon,
                        h.i_type_pajak,
                        h.f_pkp,
                        coalesce(c.n_order, 0) as n_order,
                        CASE 
                            WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                THEN d.i_product_base
                            ELSE c.i_product_base_supplier 
                        END AS i_product_base_supplier ,
                        0 AS v_price_include,
                        0 AS v_price_exclude
                    FROM tm_spb_item a
                    INNER JOIN tm_spb_item a1 ON a1.id = a.id
                    LEFT JOIN tm_spb b ON b.id = a.id_document
                    LEFT JOIN (
                        SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                        FROM (
                            SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                            FROM tr_supplier_product_price 
                            WHERE i_status='6' AND f_status = true 
                                AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                        ) AS x
                        INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                    ) AS c ON (c.i_supplier = '$i_supplier' 
                            AND c.id_company = a.id_company 
                            AND a.id_product = c.id_product_base 
                        )
                    LEFT JOIN tr_product_base d ON d.id = a.id_product
                    LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                    LEFT JOIN tr_size db ON db.id = d.id_size
                    LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tr_bagian f ON f.i_bagian = b.i_bagian AND f.id_company = b.id_company
                    LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                    LEFT JOIN (
                            SELECT b.id_spb, b.id_product
                            FROM tm_opbb_distributor a
                            INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                            INNER JOIN tr_product_base c ON c.id = b.id_product
                            WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                            GROUP BY 1, 2 
                            ORDER BY 1 DESC
                    ) i ON i.id_spb = a.id_document AND i.id_product = a.id_product
                    WHERE b.i_status = '6' AND a.id_company = $this->id_company
                        AND b.id IN (
                            SELECT id_document FROM tm_spb_item WHERE id IN ($id_spb_item)
                        )
                        AND a.n_quantity_request_op > 0
                        AND i.id_product IS NULL
                    ORDER BY d.i_product_base, d.e_product_basename ASC
                ) AS x  
                LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish)
                ORDER BY x.id_spmb, x.e_product_basename
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    function get_harga2_new($id_spmb, $id_spb, $i_supplier=null, $jenis=null)
    {
        if ($i_supplier == null) {
            return;
        }

        if ((int) $id_spmb > 0) {
            // referensi dari SPMB
            $sql = <<<SQL
                    SELECT DISTINCT
                    x.*,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                    CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                    l1.qty_op,
                    x.n_quantity_request_op - COALESCE(l1.qty_op, 0) AS n_quantity_request_op /* meng-overide n_quantity_request_op */
                    FROM
                    (
                        SELECT 
                            a.id_document AS id_spmb,
                            null AS id_spb,
                            b.i_document AS i_document_ref,
                            b.d_document AS d_document_ref,
                            a.id_product,
                            d.i_product_base,
                            regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                            da.e_color_name,
                            db.e_size_name,
                            d.i_satuan_code,
                            e.e_satuan_name,
                            a.n_quantity,
                            c.v_price,
                            a.v_price as harga_spmb,
                            f.i_bagian,
                            f.e_bagian_name,
                            c.i_supplier,
                            h.e_supplier_name,
                            a.n_quantity_realisasi,
                            a.n_quantity_request_op,
                            h.n_supplier_toplength,
                            h.n_diskon,
                            h.i_type_pajak,
                            h.f_pkp,
                            coalesce(c.n_order, 0) as n_order,
                            CASE 
                                WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                    THEN d.i_product_base
                                ELSE c.i_product_base_supplier 
                            END AS i_product_base_supplier ,
                            0 AS v_price_include,
                            0 AS v_price_exclude
                        FROM tm_spmb_item a
                        INNER JOIN tm_spmb_item a1 on a1.id = a.id
                        LEFT JOIN tm_spmb b ON b.id = a.id_document                        
                        LEFT JOIN (
                            SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                            FROM (
                                SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                                FROM tr_supplier_product_price 
                                WHERE i_status='6' AND f_status = true 
                                    AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                    ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                            ) AS x
                            INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                        ) AS c ON (c.i_supplier = '$i_supplier' 
                                AND c.id_company = a.id_company 
                                AND a.id_product = c.id_product_base 
                            )
                        LEFT JOIN tr_product_base d ON d.id = a.id_product
                        LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                        LEFT JOIN tr_size db ON db.id = d.id_size
                        LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                        LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                        LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                        LEFT JOIN (
                                SELECT b.id_spb, b.id_product
                                FROM tm_opbb_distributor a
                                INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                                INNER JOIN tr_product_base c ON c.id = b.id_product
                                WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                                GROUP BY 1, 2 
                                ORDER BY 1 DESC
                        ) i ON i.id_spb = a.id_document AND i.id_product = a.id_product
                        WHERE b.i_status = '6' AND a.id_company = $this->id_company
                            AND b.id IN (
                                SELECT id_document FROM tm_spmb_item WHERE id_document IN ($id_spmb)
                            )
                            AND a1.id_document = b.id
                            AND a.n_quantity_request_op > 0
                            AND i.id_product IS NULL
                        ORDER BY d.i_product_base, d.e_product_basename ASC
                    ) AS x
                    LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish),
                    LATERAL (
                            SELECT
                                sum(COALESCE(a.n_quantity, 0))
                                AS qty_op
                            FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                            WHERE a.id_document = b.id
                                AND a.id_product = x.id_product
                                AND a.id_spmb = x.id_spmb
                                AND b.i_status IN ('1', '2', '6')
                                AND b.id_company = $this->id_company
                    ) l1
                    WHERE /* n_quantity > COALESCE(l1.qty_op, 0) */ COALESCE (l1.qty_op, 0) = 0
                    AND v_price > 0
                    ORDER BY x.id_spmb, x.e_product_basename
            SQL;
            // var_dump($sql); die();
    
            return $this->db->query($sql, FALSE);
        }

        // referensi dari SPB 
        $sql = <<<SQL
                SELECT DISTINCT
                x.*,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_tax ELSE 0 END AS n_tax,
                CASE WHEN x.i_type_pajak = 'I' THEN z.n_dpp ELSE 0 END AS n_dpp,
                l1.qty_op,
                x.n_quantity_request_op - COALESCE(l1.qty_op, 0) AS n_quantity_request_op /* meng-overide n_quantity_request_op */
                FROM
                (
                    SELECT 
                        null AS id_spmb,
                        a.id_document AS id_spb,
                        b.i_document AS i_document_ref,
                        b.d_document AS d_document_ref,
                        a.id_product,
                        d.i_product_base,
                        regexp_replace(d.e_product_basename, '[^\w]+',' ','g') AS e_product_basename,
                        da.e_color_name,
                        db.e_size_name,
                        d.i_satuan_code,
                        e.e_satuan_name,
                        a.n_quantity,
                        c.v_price,
                        a.v_price as harga_spmb,
                        f.i_bagian,
                        f.e_bagian_name,
                        c.i_supplier,
                        h.e_supplier_name,
                        a.n_quantity_realisasi,
                        a.n_quantity_request_op,
                        h.n_supplier_toplength,
                        h.n_diskon,
                        h.i_type_pajak,
                        h.f_pkp,
                        coalesce(c.n_order, 0) as n_order,
                        CASE 
                            WHEN c.i_product_base_supplier = '' or c.i_product_base_supplier IS NULL 
                                THEN d.i_product_base
                            ELSE c.i_product_base_supplier 
                        END AS i_product_base_supplier ,
                        0 AS v_price_include,
                        0 AS v_price_exclude
                    FROM tm_spb_item a
                    INNER JOIN tm_spb_item a1 ON a1.id = a.id
                    LEFT JOIN tm_spb b ON b.id = a.id_document
                    LEFT JOIN (
                        SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                        FROM (
                            SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                            FROM tr_supplier_product_price 
                            WHERE i_status='6' AND f_status = true 
                                AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                                ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                        ) AS x
                        INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                    ) AS c ON (c.i_supplier = '$i_supplier' 
                            AND c.id_company = a.id_company 
                            AND a.id_product = c.id_product_base 
                        )
                    LEFT JOIN tr_product_base d ON d.id = a.id_product
                    LEFT JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company
                    LEFT JOIN tr_size db ON db.id = d.id_size
                    LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                    LEFT JOIN tr_bagian f ON f.i_bagian = b.i_bagian AND f.id_company = b.id_company
                    LEFT JOIN tr_supplier h ON h.i_supplier = '$i_supplier' AND h.id_company = a.id_company
                    LEFT JOIN (
                            SELECT b.id_spb, b.id_product
                            FROM tm_opbb_distributor a
                            INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                            INNER JOIN tr_product_base c ON c.id = b.id_product
                            WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                            GROUP BY 1, 2 
                            ORDER BY 1 DESC
                    ) i ON i.id_spb = a.id_document AND i.id_product = a.id_product
                    WHERE b.i_status = '6' AND a.id_company = $this->id_company
                        AND b.id IN (
                            SELECT id_document FROM tm_spb_item WHERE id_document IN ($id_spb)
                        )
                        AND a.n_quantity_request_op > 0
                        AND i.id_product IS NULL
                    ORDER BY d.i_product_base, d.e_product_basename ASC
                ) AS x
                LEFT JOIN public.tr_tax_amount z ON (d_document_ref BETWEEN z.d_start AND z.d_finish),
                LATERAL (
                        SELECT
                            sum(COALESCE(a.n_quantity, 0))
                            AS qty_op
                        FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                        WHERE a.id_document = b.id
                            AND a.id_product = x.id_product
                            AND a.id_spb = x.id_spb
                            AND b.i_status IN ('1', '2', '6')
                            AND b.id_company = $this->id_company
                ) l1
                WHERE /* n_quantity > COALESCE(l1.qty_op, 0) */ COALESCE(l1.qty_op, 0) = 0
                AND v_price > 0
                ORDER BY x.id_spmb, x.e_product_basename
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);

    }

    public function getmaterialprice($i_supplier, $i_material, $d_document)
    {
        return $this->db->query(
            "SELECT
                v_price
            FROM
                tr_supplier_materialprice a
            INNER JOIN tr_supplier b ON
                (b.i_supplier = a.i_supplier
                    AND a.id_company = b.id_company)
            WHERE
                a.id_company = '$this->id_company'
                AND i_status = '6'
                AND i_material = '$i_material'
                AND b.i_supplier = '$i_supplier'
                AND d_akhir ISNULL
        ",
            false
        );
    }

    function get_total($id_spmb_item, $i_supplier, $jenis=null)
    {
        $id_spmb_item = implode(",", $id_spmb_item);
        $sql = <<<SQL
            SELECT 
            x.*,
            case when x.i_type_pajak = 'I' then z.n_tax else 0 end as n_tax,
            case when x.i_type_pajak = 'I' then z.n_dpp else 0 end as n_dpp,
            (
                SELECT sum(coalesce(a.n_quantity,0)) as qty_op
                FROM tm_opbb_distributor_item a, tm_opbb_distributor b
                WHERE a.id_document = b.id
                        AND a.id_product = x.id_product
                        AND a.id_spmb = x.id_spmb
                        AND b.i_status IN ('2','6')
                        AND b.id_company = $this->id_company
            ) AS qty_op
            FROM
                (
                SELECT
                    d.i_product_base,
                    d.e_product_basename,
                    d.i_satuan_code,
                    e.e_satuan_name,
                    f.i_bagian,
                    f.e_bagian_name,
                    c.i_supplier,
                    h.e_supplier_name,
                    sum(a.n_sisa) as n_sisa,
                    h.n_supplier_toplength,
                    h.n_diskon,
                    h.i_type_pajak,
                    h.f_pkp,
                    coalesce(c.n_order, 0) as n_order,
                    b.d_document,
                    a.id_document AS id_spmb,
                    a.id_product
                FROM tm_spmb_item a
                LEFT JOIN tm_spmb b ON b.id = a.id_document
                LEFT JOIN (
                    SELECT id_company , i_supplier , id_product_base, y.v_price, y.n_order, y.f_ppn, y.i_satuan_konversi, y.i_product_base_supplier 
                    FROM (
                        SELECT DISTINCT ON (id_company ,i_supplier , id_product_base, i_satuan_konversi) id 
                        FROM tr_supplier_product_price 
                        WHERE i_status='6' AND f_status = true 
                            AND (d_akhir IS NULL OR d_akhir >= current_date) AND d_berlaku <= current_date
                            ORDER BY id_company, i_supplier, id_product_base, i_satuan_konversi, d_berlaku desc
                    ) AS x
                    INNER JOIN tr_supplier_product_price y on (x.id = y.id)
                ) as c ON (c.i_supplier = '$i_supplier' AND c.id_company = a.id_company 
                                            AND a.id_product = c.id_product_base)                
                LEFT JOIN tr_product_base d ON d.id = a.id_product
                LEFT JOIN tr_satuan e ON e.i_satuan_code = d.i_satuan_code AND e.id_company = d.id_company
                LEFT JOIN tr_bagian f ON f.id = b.id_bagian
                LEFT JOIN tr_supplier h ON (c.i_supplier = h.i_supplier AND a.id_company = h.id_company)
                WHERE b.i_status = '6' AND a.id_company = $this->id_company AND a.id IN ($id_spmb_item)
                GROUP BY a.id_product, d.i_product_base, d.e_product_basename, d.i_satuan_code,
                    e.e_satuan_name, c.v_price, a.v_price, f.i_bagian, f.e_bagian_name,
                    c.i_supplier, h.e_supplier_name, h.n_supplier_toplength, h.n_diskon,
                    h.i_type_pajak, h.f_pkp, c.n_order, b.d_document, a.id_document
                ORDER BY  d.i_product_base,  d.e_product_basename
                ) as x  
            LEFT JOIN public.tr_tax_amount z ON (d_document BETWEEN z.d_start AND z.d_finish)
            ORDER BY x.i_product_base, x.e_product_basename
        SQL;
        return $this->db->query($sql, false);
    }

    public function cek_sup($i_supplier)
    {
        return $this->db->query(
            "SELECT *, GREATEST(COALESCE(n_supplier_toplength,30),30) AS top FROM tr_supplier WHERE i_supplier='$i_supplier' AND id_company = $this->id_company",
            false
        );
    }

    public function importancestatus($cari)
    {
        return $this->db->query(
            "SELECT * FROM tr_status_op WHERE (UPPER(i_status_op) LIKE '%$cari%' OR UPPER(e_status_op) LIKE '%$cari%') ORDER BY i_status_op",
            false
        );
    }

    public function paymenttype($cari)
    {
        return $this->db->query(
            "SELECT * FROM tr_payment_type WHERE (UPPER(i_payment_type) LIKE '%$cari%' OR UPPER(e_payment_type_name) LIKE '%$cari%') ORDER BY i_payment_type",
            false
        );
    }

    public function runningid()
    {
        $this->db->select("max(id) AS id");
        $this->db->from("tm_opbb");
        return $this->db->get()->row()->id + 1;
    }

    /*public function cekstock($ipp, $imaterial)
    {
        return $this->db->query("SELECT n_sisa FROM tm_pp_item WHERE i_pp = '$ipp' AND i_material = '$imaterial'", FALSE);
    }*/

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $this->table_header a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status'  => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    /* aksi update ke referens */

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->username,
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_opbb');", FALSE);
            }
        } else {
            $data = [
                "i_status" => $istatus,
            ];
        }
        $this->db->where("id", $id);
        $this->db->update($this->table_header, $data);
    }

    public function estatus($istatus)
    {
        $this->db->select("e_status_name");
        $this->db->from("tr_status_document");
        $this->db->where("i_status", $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    /*public function updatestock($ipp, $imaterial, $total)
    {
        $this->db->set(
            array(
                'n_sisa' => $total,
            )
        );
        $this->db->where('i_pp', $ipp);
        $this->db->where('i_material', $imaterial);
        $this->db->update('tm_pp_item');
    }*/

    public function updateharga(
        $id,
        $imaterial,
        $nquantity,
        $vprice,
        $vpricedefault,
        $minorder,
        $vpriceppn
    ) {
        $this->db->set([
            "i_status_harga" => '2',
        ]);
        $this->db->where("id", $id);
        $this->db->update("tm_opbb");

        $this->db->set([
            /* "n_quantity" => $nquantity,
            "n_sisa" => $nquantity, */
            "v_price" => $vprice,
            // "n_min_order" => $minorder,
            "v_price_default" => $vpricedefault,
            "v_price_ppn" => $vpriceppn,
        ]);
        $this->db->where("id_op", $id);
        $this->db->where("i_material", $imaterial);
        $this->db->update("$this->table_item");
    }

    public function insert_header(
        $i_bagian, $i_document, $d_document, $d_batas_pemenuhan, $i_supplier, $n_top, $i_type_pajak, $f_pkp, $jenis_pembelian, $i_status_op, $e_remark
    )
    {
        $data = [
            'id_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'd_batas_pemenuhan' => $d_batas_pemenuhan,
            'i_supplier' => $i_supplier,
            'n_top' => $n_top,
            'i_type_pajak' => $i_type_pajak,
            'f_pkp' => $f_pkp,
            'jenis_pembelian' => $jenis_pembelian,
            'i_status_op' => $i_status_op,
            'e_remark' => $e_remark,
            "e_created" => $this->session->e_name,
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header(
        $id, $i_bagian, $i_document, $d_document, $d_batas_pemenuhan, $i_supplier, $n_top, $i_type_pajak, $f_pkp, $jenis_pembelian, $i_status_op, $e_remark
    )
    {
        $data = [
            'id_company' => $this->id_company,
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'd_batas_pemenuhan' => $d_batas_pemenuhan,
            'i_supplier' => $i_supplier,
            'n_top' => $n_top,
            'i_type_pajak' => $i_type_pajak,
            'f_pkp' => $f_pkp,
            'jenis_pembelian' => $jenis_pembelian,
            'i_status_op' => $i_status_op,
            'e_remark' => $e_remark,
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function insert_detail(
        $insert_id, $id_spmb, $id_product, $e_remark, $n_quantity, $n_quantity_sisa, $i_satuan_code, $v_price, $v_gross,
        $n_diskon_1, $n_diskon_2, $n_diskon_3,
        $v_diskon_1, $v_diskon_2, $v_diskon_3,
        $v_total, $id_spb
    ) 
    {
        $data = [
            'id_document' => $insert_id,
            'id_spmb' => ($id_spmb != '') ? $id_spmb : null,
            'id_product' => $id_product,
            'e_remark' => $e_remark,
            'n_quantity' => $n_quantity,
            'n_quantity_sisa' => $n_quantity_sisa,
            'i_satuan_code' => $i_satuan_code,
            'v_price' => $v_price,
            'v_gross' => $v_gross,
            'n_diskon_1' => $n_diskon_1,
            'n_diskon_2' => $n_diskon_2,
            'n_diskon_3' => $n_diskon_3,
            'v_diskon_1' => $v_diskon_1,
            'v_diskon_2' => $v_diskon_2,
            'v_diskon_3' => $v_diskon_3,
            'v_netto' => $v_total,
            'id_spb' => ($id_spb != '') ? $id_spb : null,
        ];

        $this->db->insert($this->table_item, $data);
    }

    public function updatedetail(
        $id,
        $idpp,
        $imaterial,
        $nquantity,
        $nsisa,
        $vprice,
        $eremark,
        $vpricedefault,
        $minorder,
        $isatuan,
        $vpriceppn,
        $ppn,
        $imaterialsupplier
    ) {
        $idcompany = $this->session->userdata("id_company");
        $data = [
            "id_op" => $id,
            "id_pp" => $idpp,
            "i_material" => $imaterial,
            "n_quantity" => $nquantity,
            "n_sisa" => $nsisa,
            "v_price" => $vprice,
            "v_price_temporary" => $vprice,
            "e_remark" => $eremark,
            "n_min_order" => $minorder,
            "v_price_default" => $vpricedefault,
            "i_satuan_code" => $isatuan,
            "v_price_ppn" => $vpriceppn,
            "n_ppn" => $ppn,
            "i_material_supplier" => $imaterialsupplier
        ];
        $this->db->where("id_op", $id);
        $this->db->where("id_pp", $idpp);
        $this->db->where("i_material", $imaterial);
        $this->db->where("id_company", $idcompany);
        $this->db->update("$this->table_item", $data);
    }

    /*public function send($kode)
    {
        $data = array(
            'e_approval' => '2'
        );

        $this->db->where('i_op', $kode);
        $this->db->update('tm_opbb', $data);
    }

   */
    public function delete_detail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);
    }

    public function update(
        $id,
        $iop,
        $dateop,
        $ibagian,
        $i_supplier,
        $ntop,
        $ndiskon,
        $itypepajak,
        $importantstatus,
        $datedeliv,
        $eremark,
        $fpkp,
        $esuppliername
    ) {
        $idcompany = $this->session->userdata("id_company");
        $data = [
            "id" => $id,
            "i_op" => $iop,
            "d_op" => $dateop,
            "i_bagian" => $ibagian,
            "i_supplier" => $i_supplier,
            "n_top" => $ntop,
            "n_diskon" => $ndiskon,
            "i_type_pajak" => $itypepajak,
            "i_status_op" => $importantstatus,
            "d_deliv" => $datedeliv,
            "e_remark" => $eremark,
            "d_update" => current_datetime(),
            "f_pkp" => $fpkp,
            "e_supplier_name" => $esuppliername,
        ];

        $this->db->where("id", $id);
        $this->db->where("id_company", $idcompany);
        $this->db->update("tm_opbb", $data);
    }

    /*public function update2($iop, $imaterial, $ipp, $isatuan, $nquantity, $vprice, $eremark)
    {
        $data = array(
            'i_op'          => $iop,
            'i_material'    => $imaterial,
            'i_pp'          => $ipp,
            'i_satuan'      => $isatuan,
            'n_quantity'    => $nquantity,
            'v_price'       => $vprice,
            'e_remark'      => $eremark,
        );

        $this->db->where('i_material', $imaterial);
        $this->db->update('$this->table_item', $data);
    }

    public function approve($iop)
    {
        $data = array(
            'e_approval' => '5',
            'd_approve' => date("d F Y H:i:s"),
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function approvenext($iop)
    {
        $data = array(
            'e_approval' => '5',
            'd_approve' => date("d F Y H:i:s"),
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function cancel($iop)
    {
        $this->db->set(
            array(
                'e_approval'   => '9',
                'f_op_cancel'  => 't'
            )
        );
        $this->db->where('i_op', $iop);
        return $this->db->update('tm_opbb');
    }

    public function sendd($iop)
    {
        $data = array(
            'e_approval' => '2'
        );

        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function cancel_approve($iop)
    {
        $data = array(
            'e_approval' => '7',
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function change_approve($iop)
    {
        $data = array(
            'e_approval' => '3',
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function reject_approve($iop)
    {
        $data = array(
            'e_approval' => '4',
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    public function appr2($iop)
    {
        $data = array(
            'e_approval' => '6',
        );
        $this->db->where('i_op', $iop);
        $this->db->update('tm_opbb', $data);
    }

    function getdataheader($id)
    {
        $this->db->select(
            "distinct a.i_document, d.i_pp, a.i_payment_type, a.d_document, a.e_remark, a.f_op_cancel, b.i_supplier, b.e_supplier_name, d.e_approve, a.d_deliv, c.i_kode_master, e.e_nama_master, a.e_approval, d_pp, a.important_status, f.e_status
                        from $this->table_header a
                        join tr_supplier b on a.i_supplier = b.i_supplier
                        join $this->table_item c on a.i_document = c.i_op
                        join tm_pp d on c.i_pp = d.i_pp
                        join tr_master_gudang e on c.i_kode_master = e.i_kode_master
                        join tm_status_dokumen f on a.e_approval=f.i_status
                        where a.i_document='$id'",
            false
        );

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        }
    }

    function getdatadetail($id)
    {
        $this->db->select(
            "a.i_document, a.i_pp, a.i_material, a.i_satuan,a.e_remark, a.i_kode_master, a.n_pemenuhan, b.e_material_name, c.e_satuan, d.i_kode_master,  b.e_material_name, c.e_satuan, d.i_kode_master, e.e_nama_master, sum(v_price) as total, po.d_document, a.n_quantity
                        from $this->table_item a
                        join tr_material b on a.i_material = b.i_material
                        join tr_satuan c on a.i_satuan = c.i_satuan
                        join tm_pp d on a.i_pp = d.i_pp
                        join tr_master_gudang e on d.i_kode_master = e.i_kode_master
                        join $this->table_header po on a.i_document =po.i_op
                        where a.i_document='$id'
                        group by a.i_document, a.i_pp, a.i_material, a.i_satuan,a.e_remark, a.i_kode_master, a.n_pemenuhan, b.e_material_name, c.e_satuan, d.i_kode_master, e.e_nama_master, po.d_document, a.n_quantity",
            false
        );

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        }
    }*/

    public function cetakop($idop)
    {
        return $this->db->query(
            "
                               SELECT DISTINCT a.id, a.i_document, a.i_status, to_char(a.d_document,'dd-mm-yyyy') AS d_document, a.i_bagian, 
                              f.e_bagian_name as bagian_pembuat, to_char(a.d_deliv,'dd-mm-yyyy') AS d_deliv, 
                              a.i_status_op, d.e_status_op,  array_agg(distinct(e.e_bagian_name)) AS e_bagian_name, 
                              a.i_supplier, COALESCE(g.e_supplier_name, a.e_supplier_name) e_supplier_name , g.e_supplier_address, a.e_remark, a.n_top, a.n_diskon, 
                              a.i_type_pajak, a.f_pkp , a.jenis_pembelian,
                              initcap(COALESCE(v.e_name, a.e_approve)) AS e_approve,
                              initcap(a.e_created) AS e_created,
                              initcap(COALESCE(w.e_name, v.username_atasan)) AS e_approve_2
                              FROM $this->table_header a 
                              LEFT JOIN $this->table_item b ON (a.id = b.id_op) 
                              LEFT JOIN tm_pp c ON (b.id_pp = c.id and a.id_company = c.id_company) 
                              LEFT JOIN tr_status_op d ON (a.i_status_op = d.i_status_op) 
                              LEFT JOIN tr_bagian e ON (c.i_bagian = e.i_bagian and a.id_company = e.id_company) 
                              LEFT JOIN tr_bagian f ON (a.i_bagian = f.i_bagian and a.id_company = f.id_company) 
                              LEFT JOIN tr_supplier g ON (g.i_supplier = a.i_supplier and a.id_company = g.id_company) 
                              LEFT JOIN tm_user v ON v.username = a.e_approve AND a.id_company = v.id_company
                              LEFT JOIN tm_user w ON w.username = v.username_atasan AND w.id_company = " . $this->session->userdata("id_company") . "
                              WHERE b.id_op = '$idop' AND a.id_company = '" .
                $this->session->userdata("id_company") .
                "' and a.i_status IN ('6','14')
                              group by 1,2,3,4,5,6,7,8,9,11,12,13,14,15,16,17,18, v.e_name, v.username_atasan, w.e_name
                              ",
            false
        );
    }

    public function get_cetakid()
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query(
            " SELECT * FROM tr_cetak WHERE id_company = '$idcompany'",
            false
        );
    }

    public function updateprint($id)
    {
        $sql = <<<SQL
            UPDATE $this->table_header SET n_print = n_print + 1 WHERE id = $id
        SQL;
        $this->db->query($sql, false);
    }

    public function changestatusx($id, $istatus)
    {
        if ($istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan_harga AS i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from $this->table_header a
				inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
				where a.id = '$id'
				group by 1,2", FALSE)->row();
            if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                $data = array(
                    "i_status_harga" => $istatus,
                    'i_approve_urutan_harga'  => $awal->i_approve_urutan + 1,
                );
            } else {
                $data = array(
                    'i_approve_urutan_harga'  => $awal->i_approve_urutan + 1,
                );
            }
            $now = date('Y-m-d');
            $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_opbb');", FALSE);
        } else {
            $data = array(
                "i_status_harga" => $istatus,
            );
        }
        $this->db->where("id", $id);
        $this->db->update("tm_opbb", $data);
    }



    public function get_item_sisa($idpp, $idop, $idcompany)
    {
        return $this->db->query(
            "SELECT
                a.id,
                a.id_document,
                a.id_pp,
                a.i_material,
                a.i_material_supplier,
                a.n_quantity,
                a.v_price,
                a.e_remark,
                a.f_btb_complete,
                a.f_op_faktur, 
                b.i_bagian,
                a.e_remark AS remark,
                d.i_satuan_code,
                d.i_pp,
                a.n_sisa,
                regexp_replace(e.e_material_name, '[^\w]+',' ','g') AS e_material_name,
                f.e_satuan_name,
                g.e_status_op,
                d.id as id_pp_item,
                to_char(c.d_pp, 'dd-mm-yyyy') as d_pp,
                h.e_bagian_name
            FROM 
                $this->table_item a
            LEFT JOIN 
                $this->table_header b ON (a.id_document = b.id)
            LEFT JOIN 
                tm_pp c ON (a.id_pp = c.id and a.id_company = c.id_company)
            LEFT JOIN 
                tm_pp_item d ON (a.id_pp = d.id_pp and a.i_material = d.i_material and a.id_company = d.id_company)
            LEFT JOIN 
                tr_material e ON (a.i_material = e.i_material and a.id_company = e.id_company)
            LEFT JOIN
                tr_satuan f ON (a.i_satuan_code_beli = f.i_satuan_code and a.id_company = f.id_company)
            LEFT JOIN
                tr_status_op g ON (b.i_status_op = g.i_status_op)
            LEFT JOIN
                tr_bagian h ON (c.i_bagian = h.i_bagian and c.id_company = h.id_company)
            WHERE
                a.id_document = '$idop' AND a.id_company = '$idcompany'
                AND a.n_sisa > 0
            order by a.id_pp, e.e_material_name
            ",
            false
        );
    }

    public function update_item_pp($id)
    {
        $this->db->query(
            "UPDATE tm_pp_item a SET n_sisa = n_sisa + COALESCE (b.n_quantity,0) FROM (
                SELECT b.id_pp, b.i_material, sum(e.n_qty_op) AS n_quantity
                FROM $this->table_header a
                INNER JOIN $this->table_item b ON (b.id_op = a.id)
                INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
                LEFT JOIN tr_material_konversi d ON (d.id_material = c.id AND b.i_satuan_code_beli = d.i_satuan_code_konversi),
                LATERAL (
                    SELECT CASE 
                        WHEN b.i_satuan_code = b.i_satuan_code_beli THEN b.n_quantity
                        WHEN d.id IS NOT NULL AND d.e_operator = '*' THEN b.n_quantity / d.n_faktor 
                        WHEN d.id IS NOT NULL AND d.e_operator = '/' THEN b.n_quantity * d.n_faktor ELSE b.n_quantity 
                    END AS n_qty_op
                ) e 
                WHERE a.id = '$id'
                GROUP BY 1, 2
            ) b WHERE b.id_pp = a.id_pp AND a.i_material = b.i_material AND a.id_company = '$this->id_company'"
        );
    }

    public function update_item_supplier($ipp, $idpp, $id, $imaterial, $n_qty_sisa, $n_qty_revisi, $i_satuan_code,$e_note_subtitution, $id_op_item)
    {
        $this->db->query("UPDATE $this->table_item SET n_quantity = n_quantity -($n_qty_revisi), n_sisa = n_sisa - ($n_qty_revisi) WHERE id_op = '$id' AND i_material = '$imaterial' AND i_satuan_code = '$i_satuan_code'");
        // $this->db->query("UPDATE tm_pp_item SET n_sisa = n_sisa + ($n_qty_revisi) WHERE id_pp = '$idpp' AND i_material = '$imaterial' AND i_satuan_code = '$i_satuan_code'");
        $data = array(
            'id_op_item' => $id_op_item,
            'n_quantity' => $n_qty_revisi,
            'e_note' => $e_note_subtitution
        );
        $this->db->insert('$this->table_item_revisi', $data);

    }

    public function check_sum_op_item($id)
    {
        return $this->db->query("SELECT sum(n_quantity) as n_quantity FROM $this->table_item WHERE id_op = $id")->row()->n_quantity; 
    }

    public function batal_dokumen_op($id)
    {
        $idcompany = $this->session->userdata("id_company");
        $data = [
            'i_status' => 9,
            'i_approve_urutan' => 1
        ];

        $this->db->where("id", $id);
        $this->db->where("id_company", $idcompany);
        $this->db->update("tm_opbb", $data);
    }

    public function get_sisa($id)
    {
        return $this->db->query(
            "SELECT b.n_quantity,
                /*
                b.n_quantity - COALESCE((
                    SELECT sum(n_quantity) FROM $this->table_header aa, $this->table_item bb 
                    WHERE bb.id_op = aa.id AND aa.i_status = '6' 
                    AND bb.id_pp = b.id_pp AND b.i_material = bb.i_material
                    AND aa.id_company = '$this->id_company'
                ),0) AS n_quantity_sisa,
                */
		        b.i_satuan_code,
                a.n_quantity AS n_quantity_pemenuhan, a.i_satuan_code_beli, a.i_material, b.n_sisa AS n_quantity_sisa
            FROM $this->table_item a
            INNER JOIN tm_pp_item b ON (b.id_pp = a.id_pp AND a.i_material = b.i_material)
            WHERE a.id_document = '$id';"
        );
    }

    public function get_sisa_pp_konversi($id)
    {
        return $this->db->query(
            "SELECT b.id_pp, b.i_material, f.n_sisa, e.n_qty_op AS n_quantity
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON (b.id_op = a.id)
            INNER JOIN tr_material c ON (c.i_material = b.i_material AND b.id_company = c.id_company)
            INNER JOIN tm_pp_item f ON (f.id_pp = b.id_pp AND b.i_material = f.i_material)
            /*LEFT JOIN tr_material_konversi d ON (d.id_material = c.id AND b.i_satuan_code_beli = d.i_satuan_code_konversi),*/
            LEFT JOIN tr_material_konversi d ON (d.id_material = c.id AND CASE WHEN b.i_satuan_code_beli = c.i_satuan_code THEN b.i_satuan_code = d.i_satuan_code_konversi ELSE b.i_satuan_code_beli = d.i_satuan_code_konversi END),
            LATERAL (
                SELECT CASE WHEN b.i_satuan_code_beli = c.i_satuan_code THEN TRUE ELSE FALSE END AS f_sama
            ) AS l0,
            LATERAL (
                SELECT CASE 
                     WHEN f_sama = TRUE  AND d.e_operator = '*' THEN b.n_quantity * d.n_faktor
                    WHEN f_sama = TRUE  AND d.e_operator = '/' THEN b.n_quantity / d.n_faktor
                    WHEN b.i_satuan_code = b.i_satuan_code_beli THEN b.n_quantity
                    WHEN d.id IS NOT NULL AND d.e_operator = '*' THEN b.n_quantity / d.n_faktor 
                    WHEN d.id IS NOT NULL AND d.e_operator = '/' THEN b.n_quantity * d.n_faktor ELSE b.n_quantity 
                END AS n_qty_op
            ) e 
            WHERE a.id = '$id' AND  (f.n_sisa + 0.10) < e.n_qty_op"
        );
    }

    public function get_satuan_konversi($i_material, $id_company)
    {
        $sql = <<<SQL
            SELECT b.e_satuan_name, a.* FROM tr_material_konversi a
            INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code_konversi AND b.id_company = a.id_company
            WHERE id_material IN (
                SELECT id FROM tr_material 
                WHERE i_material = '$i_material' 
                    AND id_company = '$id_company'
            )
            AND a.id_company  = '$id_company'
        SQL;

        return $this->db->query($sql);
    }

    public function get_harga_konversi($i_material, $id_company, $i_supplier, $i_satuan) {
        $sql = <<<SQL
            SELECT * FROM tr_supplier_materialprice
            WHERE i_material = '$i_material' AND i_supplier = '$i_supplier' AND i_satuan_konversi ='$i_satuan' AND id_company = $id_company
            ORDER BY d_berlaku DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function konversi_nilai_satuan($i_material, $i_satuan, $n_quantity, $i_satuan_hasil)
    {
        $id_company = $this->id_company;

        /** konvert ke satuan master */
        $sql = <<<SQL
        SELECT b.i_satuan_code, a.* 
        FROM tr_material_konversi a
        INNER JOIN tr_material b ON b.id = a.id_material
        WHERE id_material = (
                            SELECT id
                            FROM tr_material a
                            WHERE i_material = '$i_material' AND id_company = '$id_company' )
            AND i_satuan_code_konversi = '$i_satuan'
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row();

        $operator = $result->e_operator;
        //revert conversion, jika operator * maka lawannya /
        switch ($operator) {
            case '*' : {
                $operator = '/'; break;
            }
            case '/' : {
                $operator = '*'; break;
            }
            case '+' : {
                $operator = '-'; break;
            }
            case '-' : {
                $operator = '+'; break;
            }
            default: break;
        }

        $qty_satuan_master = "$n_quantity $operator $result->n_faktor";
        $qty_satuan_master = eval('return ' . $qty_satuan_master . ';');

        /** konvert ket satuan hasil */
        $sql = <<<SQL
            SELECT * FROM tr_material_konversi WHERE id_material = (
                SELECT id FROM tr_material a
                WHERE i_material =  '$i_material' 
                    AND id_company = '$id_company'
                ) AND i_satuan_code_konversi = '$i_satuan_hasil'
        SQL;
        $query = $this->db->query($sql);
        $result = $query->row();

        $quantity_satuan_hasil = "$qty_satuan_master $result->e_operator $result->n_faktor";
        $quantity_satuan_hasil = eval('return ' . $quantity_satuan_hasil . ';');

        return $quantity_satuan_hasil;
    }

    public function get_company()
	{
		$sql = <<<SQL
			SELECT * FROM public.company WHERE id = $this->id_company
		SQL;
		return $this->db->query($sql);
	}

    // public function data_referensi_header($folder, $dfrom, $dto)
    // {
    //     if ($dfrom != "" && $dto != "") {
    //         $dfrom = date("Y-m-d", strtotime($dfrom));
    //         $dto = date("Y-m-d", strtotime($dto));
    //         $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status='6'";
    //     } else {
    //         $where = "AND a.i_status = '6'";
    //     }

    //     $datatables = new Datatables(new CodeigniterAdapter());

    //     $sql = <<<SQL
    //         WITH CTE AS (
    //             SELECT
    //                 0 AS nomor,
    //                 c.i_bagian,
    //                 b.id AS id_spmb_item,
    //                 NULL AS id_spb_item,
    //                 c.e_bagian_name,
    //                 a.i_document,
    //                 to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
    //                 ae.e_area,
    //                 a.i_status,
    //                 a.id AS id_spmb,
    //                 NULL AS id_spb,
    //                 d.id AS id_product,
    //                 d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
    //                 b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
    //                 k.id_closing,
    //                 '$folder' AS folder
    //             FROM tm_spmb a
    //             INNER JOIN tr_area ae ON ae.id = a.id_area
    //             INNER JOIN tm_spmb_item b ON b.id_document = a.id
    //             INNER JOIN tr_bagian c ON c.id = a.id_bagian
    //             INNER JOIN tr_product_base d ON d.id = b.id_product
    //             INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
    //             LEFT JOIN tr_size db ON db.id = d.id_size
    //             LEFT JOIN (
    //                     SELECT b.id_spmb, b.id_product, sum(b.n_quantity) AS n_quantity
    //                     FROM tm_opbb_distributor a
    //                     INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
    //                     INNER JOIN tr_product_base c ON c.id = b.id_product
    //                     WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
    //                     GROUP BY 1, 2 ) e ON (e.id_spmb = a.id AND e.id_product = b.id_product)
    //             LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
    //             LEFT JOIN (
    //                 SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
    //                 FROM tm_closing a
    //                 INNER JOIN tm_closing_item b ON b.id_closing = a.id
    //                 WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
    //             ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
    //             WHERE a.id_company = $this->id_company
    //                 AND a.i_status = '6'
    //                 AND a.f_request_op = 't'
    //                 AND b.n_quantity_request_op > 0
    //                 AND a.d_document BETWEEN '$dfrom' AND '$dto'
    //                 AND a.i_status = '6'
    //                 AND e.id_product IS NULL	
    //             UNION ALL 	
    //             SELECT 
    //                 0 AS nomor,
    //                 c.i_bagian,
    //                 NULL AS id_spmb_item,
    //                 b.id AS id_spb_item,
    //                 aa.e_customer_name AS e_bagian_name,
    //                 a.i_document,
    //                 to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
    //                 ab.e_area,
    //                 a.i_status,
    //                 NULL AS id_spmb,
    //                 a.id AS id_spb,
    //                 d.id AS id_product,
    //                 d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
    //                 b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
    //                 k.id_closing,
    //                 '$folder' AS folder
    //             FROM tm_spb a
    //             INNER JOIN tr_customer aa ON aa.id = a.id_customer
    //             INNER JOIN tr_area ab ON ab.id = aa.id_area
    //             INNER JOIN tm_spb_item b ON b.id_document = a.id
    //             INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
    //             INNER JOIN tr_product_base d ON d.id = b.id_product
    //             INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
    //             LEFT JOIN tr_size db ON db.id = d.id_size
    //             LEFT JOIN (
    //                     SELECT b.id_spb, b.id_product, sum(b.n_quantity) AS n_quantity
    //                     FROM tm_opbb_distributor a
    //                     INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
    //                     INNER JOIN tr_product_base c ON c.id = b.id_product
    //                     WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
    //                     GROUP BY 1, 2 
    //             ) e ON (e.id_spb = a.id AND e.id_product = b.id_product)
    //             LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
    //             LEFT JOIN (
    //                 SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
    //                 FROM tm_closing a
    //                 INNER JOIN tm_closing_item b ON b.id_closing = a.id
    //                 WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
    //             ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm') )
    //             WHERE a.id_company = $this->id_company
    //                 AND a.i_status = '6'
    //                 AND a.f_request_op = 't' 
    //                 AND b.n_quantity_request_op > 0	
    //                 AND a.d_document BETWEEN '$dfrom' AND '$dto'
    //                 AND a.i_status = '6'	
    //                 AND e.id_product IS NULl
    //             ORDER BY i_document, d_document, nama/*, i_product, e_product_basename*/ 
    //         )
    //         SELECT
    //             0 AS no, nomor AS i, i_bagian, e_bagian_name, i_document, d_document, i_status, 
    //             COALESCE(id_spmb, 0) id_spmb, COALESCE(id_spb, 0) id_spb, e_area, 
    //             COALESCE(string_agg(id_spmb_item::TEXT, ','), '0') id_spmb_item,
    //             COALESCE(string_agg(id_spb_item::TEXT, ',') , '0') id_spb_item,
    //             id_closing,
    //             (SELECT count(nomor) AS jml FROM CTE) AS jml,
    //             string_agg(id_product::TEXT, ',') id_product, 
    //             string_agg(nama, ',') nama, 
    //             SUM(n_sisa) n_sisa
    //         FROM CTE
    //         WHERE n_sisa > 0
    //         GROUP BY 1, 2, 3, 4, 5,	6, 7, 8, 9, 10, 13
    //     SQL;
                
    //     $datatables->query($sql, false);

    //     $datatables->add("action", function ($data) use ($folder) {
    //         $i = $data["i"];
    //         $jml = $data["jml"];
    //         $id_product = $data["id_product"];
    //         $id_spmb = $data["id_spmb"];
    //         $id_spb = $data['id_spb'];
    //         $id_spmb_item = $data["id_spmb_item"];
    //         $id_spb_item = $data['id_spb_item'];
    //         $id_closing = $data["id_closing"];
    //         $id = "$id_spmb|$id_spmb_item|$id_spb|$id_spb_item|$id_product";
    //         $data = "";
            
    //         if($id_closing == null) {
    //             $data .=
    //                 "
    //                 <label class=\"custom-control custom-checkbox\">
    //                 <a href=\"javascript:void(0)\" class=\"trigger-button-proses\">
    //                     <i class='ti-new-window'></i>
    //                     <input type='checkbox' id='chk$i' name='chk$i' data-i='$i' data-id='$id' class='custom-control-input cekbok'>                    
    //                     <input id=\"id_spmb" . $i . "\" name=\"id_spmb" . $i . "\" value=\"" . $id_spmb . "\" type=\"hidden\">
    //                     <input id=\"id_spmb_item" . $i . "\" name=\"id_spmb_item" . $i . "\" value=\"" . $id_spmb_item . "\" type=\"hidden\">
    //                     <input id=\"jml\" name=\"jml\" value=\"" . $jml . "\" type=\"hidden\">
    //                     <input id=\"id_product" . $i . "\" name=\"id_product" . $i . "\" value=\"" . $id_product . "\" type=\"hidden\">
    //                 </a>";
    //         }
    //         return $data;
    //     });        
    //     $datatables->hide("i_bagian");
    //     $datatables->hide("i_status");
    //     $datatables->hide("id_spmb");
    //     $datatables->hide("id_spb");
    //     $datatables->hide("id_spmb_item");
    //     $datatables->hide("id_spb_item");
    //     $datatables->hide("id_product");
    //     $datatables->hide("nama");
    //     $datatables->hide("n_sisa");
    //     $datatables->hide("jml");
    //     $datatables->hide("i");
    //     $datatables->hide("id_closing");
    //     return $datatables->generate();
    // }

    public function data_referensi_header($folder, $dfrom, $dto)
    {
        if ($dfrom != "" && $dto != "") {
            $dfrom = date("Y-m-d", strtotime($dfrom));
            $dto = date("Y-m-d", strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto' AND a.i_status='6'";
        } else {
            $where = "AND a.i_status = '6'";
        }

        $datatables = new Datatables(new CodeigniterAdapter());

        $sql = <<<SQL
            WITH CTE AS (
                SELECT
                    0 AS nomor,
                    c.i_bagian,
                    b.id AS id_spmb_item,
                    NULL AS id_spb_item,
                    c.e_bagian_name,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    ae.e_area,
                    a.i_status,
                    a.id AS id_spmb,
                    NULL AS id_spb,
                    d.id AS id_product,
                    d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
                    b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
                    k.id_closing,
                    '$folder' AS folder
                FROM tm_spmb a
                INNER JOIN tr_area ae ON ae.id = a.id_area
                INNER JOIN tm_spmb_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.id = a.id_bagian
                INNER JOIN tr_product_base d ON d.id = b.id_product
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
                LEFT JOIN tr_size db ON db.id = d.id_size
                LEFT JOIN (
                        SELECT b.id_spmb, b.id_product, sum(b.n_quantity) AS n_quantity
                        FROM tm_opbb_distributor a
                        INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                        INNER JOIN tr_product_base c ON c.id = b.id_product
                        WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                        GROUP BY 1, 2 ) e ON (e.id_spmb = a.id AND e.id_product = b.id_product)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON b.id_closing = a.id
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm'))
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '6'
                    AND a.f_request_op = 't'
                    AND b.n_quantity_request_op > 0
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'
                    AND e.id_product IS NULL	
                UNION ALL 	
                SELECT 
                    0 AS nomor,
                    c.i_bagian,
                    NULL AS id_spmb_item,
                    b.id AS id_spb_item,
                    aa.e_customer_name AS e_bagian_name,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    ab.e_area,
                    a.i_status,
                    NULL AS id_spmb,
                    a.id AS id_spb,
                    d.id AS id_product,
                    d.i_product_base || ' - ' || d.e_product_basename || ' - ' || da.e_color_name || ' - ' || db.e_size_name AS nama,
                    b.n_quantity - COALESCE(e.n_quantity, 0) AS n_sisa,
                    k.id_closing,
                    '$folder' AS folder
                FROM tm_spb a
                INNER JOIN tr_customer aa ON aa.id = a.id_customer
                INNER JOIN tr_area ab ON ab.id = aa.id_area
                INNER JOIN tm_spb_item b ON b.id_document = a.id
                INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company 
                INNER JOIN tr_product_base d ON d.id = b.id_product
                INNER JOIN tr_color da ON da.i_color = d.i_color AND da.id_company = d.id_company AND da.f_status = 't'
                LEFT JOIN tr_size db ON db.id = d.id_size
                LEFT JOIN (
                        SELECT b.id_spb, b.id_product, sum(b.n_quantity) AS n_quantity
                        FROM tm_opbb_distributor a
                        INNER JOIN tm_opbb_distributor_item b ON b.id_document = a.id
                        INNER JOIN tr_product_base c ON c.id = b.id_product
                        WHERE a.i_status IN ('1', '2', '6') AND a.id_company = $this->id_company
                        GROUP BY 1, 2 
                ) e ON (e.id_spb = a.id AND e.id_product = b.id_product)
                LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction, a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON b.id_closing = a.id
                    WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = to_char(a.d_document, 'yyyymm') )
                WHERE a.id_company = $this->id_company
                    AND a.i_status = '6'
                    AND a.f_request_op = 't' 
                    AND b.n_quantity_request_op > 0	
                    AND a.d_document BETWEEN '$dfrom' AND '$dto'
                    AND a.i_status = '6'	
                    AND e.id_product IS NULl
                ORDER BY i_document, d_document, nama/*, i_product, e_product_basename*/ 
            )
            SELECT
                0 AS no, nomor AS i, i_bagian, e_bagian_name, i_document, d_document, i_status, 
                COALESCE(id_spmb, 0) id_spmb, COALESCE(id_spb, 0) id_spb, e_area, 
                COALESCE(string_agg(id_spmb_item::TEXT, ','), '0') id_spmb_item,
                COALESCE(string_agg(id_spb_item::TEXT, ',') , '0') id_spb_item,
                id_closing,
                (SELECT count(nomor) AS jml FROM CTE) AS jml,
                string_agg(id_product::TEXT, ',') id_product, 
                string_agg(nama, ',') nama, 
                SUM(n_sisa) n_sisa
            FROM CTE
            WHERE n_sisa > 0
            GROUP BY 1, 2, 3, 4, 5,	6, 7, 8, 9, 10, 13
        SQL;
                
        $datatables->query($sql, false);

        $datatables->add("action", function ($data) use ($folder) {
            $i = $data["i"];
            $id_spmb = $data["id_spmb"];
            $id_spb = $data['id_spb'];
            $id_closing = $data["id_closing"];
            $data = "";
            
            if($id_closing == null) {
                $data .=
                    "
                    <label class=\"custom-control custom-checkbox\">
                    <a href=\"javascript:void(0)\" class=\"trigger-button-proses-new\">
                        <i class='ti-new-window'></i>
                        <input id=\"id_spmb" . $i . "\" name=\"id_spmb" . $i . "\" value=\"" . $id_spmb . "\" type=\"hidden\">
                        <input id=\"id_spb" . $i . "\" name=\"id_spb" . $i . "\" value=\"" . $id_spb . "\" type=\"hidden\">
                    </a>";
            }
            return $data;
        });        
        $datatables->hide("i_bagian");
        $datatables->hide("i_status");
        $datatables->hide("id_spmb");
        $datatables->hide("id_spb");
        $datatables->hide("id_spmb_item");
        $datatables->hide("id_spb_item");
        $datatables->hide("id_product");
        $datatables->hide("nama");
        $datatables->hide("n_sisa");
        $datatables->hide("jml");
        $datatables->hide("i");
        $datatables->hide("id_closing");
        return $datatables->generate();
    }    

}
/* End of file Mmaster.php */
