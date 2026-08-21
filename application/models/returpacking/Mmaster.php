<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany = $this->session->userdata('id_company');
        $i_departement = $this->session->userdata('i_departement');
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto = date('Y-m-d', strtotime($dto));
            $where = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "SELECT i_bagian
                FROM tm_retur_produksi_gdjd
                WHERE i_status <> '5'
                    AND id_company = '$idcompany'
                    $where
                    AND i_bagian IN (
                                    SELECT i_bagian
                                    FROM tr_departement_cover
                                    WHERE i_departement = '$i_departement'
                                        AND id_company = '$id_company'
                                        AND username = '$username'
                                    )";

        $cek = $this->db->query($sql);

        if ($i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() == 1) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                                        SELECT i_bagian
                                        FROM tr_departement_cover
                                        WHERE i_departement = '$i_departement'
                                            AND id_company = '$id_company'
                                            AND username = '$username'
                                    )";
            }
        }

        $sql = "SELECT 0 as no,
                        a.id,
                        a.i_document,
                        to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                        b.id as id_bagian_tujuan,
                        bc.e_bagian_name pembuat,
                        concat(b.e_bagian_name, ' - ', c2.name) AS e_bagian_name,
                        bb.e_jenis_name,
                        a.e_remark,
                        a.id_company,
                        a.i_status,
                        c.e_status_name,
                        a.i_bagian,
                        c.label_color,
                        f.i_level,
                        l.e_level_name,
                        k.id_closing,
                        b.id_company as id_company_tujuan,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto,
                        '$i_menu' as i_menu,
                        '$folder' AS folder
                    FROM tm_retur_produksi_gdjd a 
                    JOIN tr_bagian b ON b.id = a.id_bagian_tujuan 
                    JOIN tr_jenis_barang_keluar bb ON (bb.id = a.id_jenis_barang_keluar)
                    JOIN tr_bagian bc ON (
                                        a.i_bagian = bc.i_bagian AND a.id_company = bc.id_company
                                    ) 
                    JOIN tr_status_document c ON a.i_status = c.i_status
                    LEFT JOIN tr_menu_approve f ON (
                                                a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
                                                )
                    LEFT JOIN public.tr_level l ON f.i_level = l.i_level
                    LEFT JOIN public.company c2 ON c2.id = b.id_company
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE (a.id_company = '$idcompany' OR b.id_company = '$idcompany')
                        AND a.i_status <> '5'
                        AND bc.i_type = '12'
                    $where $bagian
                    ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC";

        // var_dump($sql); die();                            

        $datatables->query($sql);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });
        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $id_company         = $data['id_company'];
            $id_company_tujuan         = $data['id_company_tujuan'];
            $i_status = trim($data['i_status']);
            $id_bagian_tujuan = trim($data['id_bagian_tujuan']);
            $ibagian = trim($data['i_bagian']);
            $folder = $data['folder'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_menu = $data['i_menu'];
            $i_level = $data['i_level'];
            $id_closing = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }
            if ($id_closing == null && ($id_company == $id_company_tujuan || $this->id_company == $id_company)) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-check-box mr-3 text-primary fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"" . base_url($folder . '/cform/cetak_sheet/' . encrypt_url($id) . '/' . encrypt_url($ibagian)) . "\" title='Checklist Sheet' target='_blank'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$ibagian\"); return false;'><i class='ti-printer text-primary fa-lg mr-3 fa-lg'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
        $datatables->hide('id_company_tujuan');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('id_bagian_tujuan');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }
    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }
    public function changestatus_20211218($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array('i_status' => $istatus, 'e_approve' => $this->session->userdata('username'), 'd_approve' => date('Y-m-d'),);
        } else {
            $data = array('i_status' => $istatus,);
        }
        $this->db->where('id', $id);
        $this->db->update('tm_retur_produksi_gdjd', $data);
    }
    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_retur_produksi_gdjd a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array('i_status' => $istatus,);
                } else {
                    $data = array('i_approve_urutan' => $awal->i_approve_urutan - 1,);
                }
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array('i_status' => $istatus, 'i_approve_urutan' => $awal->i_approve_urutan + 1, 'e_approve' => $this->username, 'd_approve' => date('Y-m-d'),);

                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_retur_produksi_gdjd'")->result();
                    $tujuan = $this->db->query("SELECT b.id_company, c.f_rfid FROM tm_retur_produksi_gdjd a
                                                INNER JOIN tr_bagian b ON a.id_bagian_tujuan = b.id 
                                                LEFT JOIN public.company c ON b.id_company = c.id
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_company, $rfid->i_rfid]);
                            }
                        }
                    }
                } else {
                    $data = array('i_approve_urutan' => $awal->i_approve_urutan + 1,);
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_retur_produksi_gdjd');", FALSE);
            }
        } else {
            $data = array('i_status' => $istatus,);
        }
        $this->db->where('id', $id);
        $this->db->update('tm_retur_produksi_gdjd', $data);
    }
    public function jeniskeluar()
    {
        $ids = ['1', '2'];
        $this->db->where_in('id', $ids);
        return $this->db->get("tr_jenis_barang_keluar");
    }
    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }
    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_retur_produksi_gdjd');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }
    public function runningnumber($thbl, $tahun, $ibagian)
    {
        //var_dump($thbl);
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 4) AS kode 
            FROM tm_retur_produksi_gdjd 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STBR';
        }
        $query = $this->db->query("
            SELECT
                max(substring(i_document, 11, 4)) AS max
            FROM
                tm_retur_produksi_gdjd
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_document, 1, 4) = '$kode'
            AND substring(i_document, 6, 2) = substring('$thbl',1,2)
            AND id_company = '" . $this->session->userdata("id_company") . "'
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }
    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_retur_produksi_gdjd');
        return $this->db->get()->row()->id + 1;
    }

    public function tujuan($i_menu, $idcompany = null)
    {
        $sql = "SELECT DISTINCT b.id AS id_bagian, b.e_bagian_name, c.name, c.id AS id_company
                FROM tr_bagian b 
                JOIN public.company c ON c.id = b.id_company
                WHERE b.f_status = TRUE AND b.i_type = '23' ";

        return $this->db->query($sql);
    }

    public function dataproduct($cari, $itujuan = null)
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($itujuan != null) {
            $query = $this->get_bagian_by_id($itujuan);
            $idcompany = $query->row()->id_company;
        }

        $sql = "SELECT  
                    a.id,
                    a.i_product_base,
                    a.e_product_basename,
                    a.i_color,
                    b.e_color_name,
                    s.e_remark AS e_size_remark
                FROM tr_product_base a
                INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                LEFT JOIN tr_size s ON s.id = a.id_size
                WHERE a.id_company = '$idcompany' AND a.f_status = 't' AND a.f_hidden = 'f'
                    AND (
                        upper(a.i_product_base) LIKE '%$cari%' 
                        OR upper(a.e_product_basename) LIKE '%$cari%'
                    )";

        return $this->db->query($sql);
    }

    public function marker($cari, $id_product_wip)
    {
        $idcompany = $this->session->userdata("id_company");
        return $this->db->query("SELECT
            DISTINCT a.id_marker,
            b.e_marker_name
        FROM
            tr_polacutting_new a
        INNER JOIN tr_marker b ON
            (b.id = a.id_marker)
        INNER JOIN tr_product_wip c ON 
            (c.id = a.id_product_wip)
        INNER JOIN tr_product_base d ON 
            (d.i_product_wip = c.i_product_wip)
        WHERE
            /* a.id_company = '$idcompany'
            AND */ a.f_status = 't'
            AND
            d.id = '$id_product_wip' 
            AND b.e_marker_name ILIKE '%$cari%';", false);
    }

    public function getproduct($eproduct, $emarker, $ibagian, $itujuan = null, $ijenis = 1, $dretur)
    {
        // $id_company  = $this->session->userdata('id_company');

        $id_company = $this->db->query("SELECT id_company FROM tr_bagian WHERE id = $itujuan")->row()->id_company;

        $today = date('Y-m-d', strtotime($dretur));
        $jangkaawal = date('Y-m-01', strtotime($dretur));
        $jangkaakhir = date('Y-m-d', strtotime($dretur . "-1 days"));
        $periode = date('Ym', strtotime($dretur));
        $where = '';
        if ($emarker != null || $emarker != '') {
            $where = "WHERE ad.id_marker = '$emarker'";
        }

        $sql = "SELECT distinct
                a.id as id_product, 
                a.i_product_base,
                a.e_product_basename,
                b.id as id_color,
                a.i_color,
                b.e_color_name,
                CASE 
                    WHEN '$ijenis' = 1 THEN 
                    CASE WHEN c.n_saldo_akhir IS NULL THEN 0 WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir END 
                ELSE
                    CASE WHEN c.n_saldo_akhir_repair IS NULL THEN 0 WHEN c.n_saldo_akhir_repair < 0 THEN 0 ELSE c.n_saldo_akhir_repair END 
                END AS n_saldo_akhir,
                d.id_marker,
                d.e_marker_name,
                s.e_remark AS e_size_remark
            FROM tr_product_base a
            INNER JOIN tr_color b ON b.i_color = a.i_color AND a.id_company = b.id_company
            LEFT JOIN (
                SELECT * FROM produksi.f_mutasi_stock_packing($id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                UNION
                SELECT * FROM produksi.f_mutasi_stock_packing_baca_eksternal($id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
            ) c ON (c.id_product_base = a.id /* AND c.id_company = '$id_company' */)
            INNER JOIN tr_product_wip cc ON (cc.i_product_wip = a.i_product_wip AND cc.id_company = a.id_company)
            LEFT JOIN (
                SELECT ad.*, bd.e_marker_name FROM tr_polacutting_new ad left JOIN tr_marker bd ON (bd.id = ad.id_marker) $where
            ) d ON (d.id_product_wip = cc.id AND d.id_company = cc.id_company)
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE 
                /* a.id_company = '$id_company' AND */ a.id = '$eproduct'";

        // var_dump($sql); 

        return $this->db->query($sql);
    }

    public function getproduct_material($eproduct, $emarker)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("SELECT DISTINCT
                a.id id_product_base,
                e.id id_material,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                d.v_set, d.v_gelar,
                round(1 / d.v_set * d.v_gelar,4) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON
                (c.id_product_base = a.id)
            INNER JOIN tr_polacutting_new d ON
                (d.id_product_wip = c.id)
            INNER JOIN tr_material e ON
                (e.id = d.id_material)
            INNER JOIN tr_satuan f ON
                (f.i_satuan_code = e.i_satuan_code
                    AND e.id_company = f.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir FROM f_mutasi_material
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', 'AKP001', '6', '') 
            ) s ON (s.id_material = e.id)
            WHERE
                /* a.id_company = '$this->id_company'
                AND */ e.i_kode_group_barang = 'GRB0004'
                AND a.id = '$eproduct' and d.id_marker = '$emarker'", FALSE);
    }

    function insertheader($id, $iretur, $ibagian, $dateretur, $id_bagian_tujuan, $eremarkh, $ijenis)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = [
            'id' => $id,
            'id_company' => $idcompany,
            'i_document' => $iretur,
            'd_document' => $dateretur,
            'i_bagian' => $ibagian,
            'id_bagian_tujuan' => $id_bagian_tujuan,
            'e_remark' => $eremarkh,
            'i_status' => '1',
            'id_jenis_barang_keluar' => $ijenis,
            'i_tujuan' => $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id = '$id_bagian_tujuan' ")->row()->i_bagian,
            'd_entry' => current_datetime()
        ];
        // var_dump($data); die();
        $this->db->set($data);
        $this->db->insert('tm_retur_produksi_gdjd');
    }

    function insertdetail($id, $iproduct, $imarker, $icolor, $nqtyproduct, $edesc)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->set(array(
            'id_document' => $id,
            'id_product' => $iproduct,
            'id_marker' => $imarker,
            'n_quantity' => $nqtyproduct,
            'n_sisa_retur' => $nqtyproduct,
            'id_company' => $idcompany,
            'e_remark' => $edesc,
        ));
        $this->db->insert('tm_retur_produksi_gdjd_item');
    }

    function cek_data($id, $idcompany)
    {
        $this->db->select(" a.id,
                            a.i_document as i_retur,
                            to_char(a.d_document, 'dd-mm-yyyy') as d_retur,
                            a.i_bagian,
                            a.i_tujuan,
                            a.e_remark,
                            a.i_status,
                            a.id_bagian_tujuan,
                            a.id_jenis_barang_keluar,
                            a.e_remark_scan
                            FROM tm_retur_produksi_gdjd a 
                            WHERE a.id = '$id'
                            /* AND a.id_company = '$idcompany'  */
                            ORDER BY d_document asc", false);
        return $this->db->get();
    }

    public function dataeditdetail($id, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $idcompany = $this->session->userdata('id_company');
        $sql = "SELECT a.id_document as i_retur, 
                    a.id_product,
                    b.i_product_base, 
                    b.e_product_basename, 
                    c.id as id_color,
                    b.i_color, 
                    c.e_color_name, 
                    a.n_quantity,
                    a.e_remark, 
                    coalesce(n_saldo_akhir,0) n_saldo_akhir,
                    i.id_material, i.n_quantity_rusak, 
                    i.n_quantity_bagus, m.i_material, m.e_material_name, t.e_satuan_name,
                    i.v_set, i.v_gelar,            
                    round(1 / i.v_set * i.v_gelar,4) AS n_kebutuhan,
                    i.n_quantity_bagus + i.n_quantity_rusak AS n_quantity_total,
                    a.id_marker, k.e_marker_name,
                    s.e_remark AS e_size_remark
                FROM tm_retur_produksi_gdjd_item a 
                JOIN tm_retur_produksi_gdjd d ON a.id_document = d.id 
                JOIN tr_bagian dd on dd.id = d.id_bagian_tujuan
                JOIN tr_product_base b ON a.id_product = b.id AND dd.id_company = b.id_company
                JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company 
                LEFT JOIN tm_retur_produksi_gdjd_item_detail i ON (
                    i.id_document = a.id_document AND a.id_product = i.id_product
                )
                LEFT JOIN tr_material m ON (m.id = i.id_material)
                LEFT JOIN tr_satuan t ON (
                    t.i_satuan_code = b.i_satuan_code AND b.id_company = t.id_company
                )
                /* LEFT JOIN tr_product_wip w ON (
                    w.id_product_base = b.id
                )
                LEFT JOIN tr_polacutting_new p ON (
                    p.id_product_wip = w.id AND m.id = p.id_material and p.id_marker = a.id_marker
                ) */
                LEFT JOIN (
                    SELECT * 
                    FROM produksi.f_mutasi_stock_packing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                ) e ON (e.id_product_base = a.id_product AND e.id_company = a.id_company)
                LEFT join tr_marker k ON (k.id = a.id_marker)
                LEFT JOIN tr_size s ON s.id = b.id_size
                WHERE a.id_document = '$id'
                ORDER BY a.id_product";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }
    function updateheader($id, $iretur, $dateretur, $ibagian, $itujuan, $eremarkh, $ijenis)
    {
        $idcompany = $this->session->userdata('id_company');
        $i_tujuan = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id = '$itujuan' ")->row()->i_bagian;
        $this->db->set(array('i_document' => $iretur, 'd_document' => $dateretur, 'i_bagian' => $ibagian, 'i_tujuan' => $i_tujuan, 'id_bagian_tujuan' => $itujuan, 'e_remark' => $eremarkh, 'd_update' => current_datetime(), 'id_jenis_barang_keluar' => $ijenis));
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_retur_produksi_gdjd');
    }
    function deletedetail($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->query("DELETE FROM tm_retur_produksi_gdjd_item WHERE id_document='$id' AND id_company = '$idcompany'");
        $this->db->query("DELETE FROM tm_retur_produksi_gdjd_item_detail WHERE id_document='$id'");
    }

    public function insert_item_detail($id_document, $id_product, $id_material, $n_quantity_rusak, $n_quantity_bagus, $v_gelar, $v_set)
    {
        $data = array(
            'id_document' => $id_document,
            'id_product' => $id_product,
            'id_material' => $id_material,
            'n_quantity_rusak' => $n_quantity_rusak,
            'n_quantity_bagus' => $n_quantity_bagus,
            'v_gelar' => $v_gelar,
            'v_set' => $v_set,
        );
        $this->db->insert('tm_retur_produksi_gdjd_item_detail', $data);
    }

    public function get_bagian_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('tr_bagian');
    }

    /**
     * 
     * parameter yang dipakai
     * 
     * @var integer $id_product
     * @var integer $id_bagian
     * @var String $d_from, 
     * @var String $d_to
     * 
     */
    public function get_stock_repair($params)
    {
        $id_product = $params['id_product'];
        $id_bagian = $params['id_bagian'];
        $d_from = @$params['d_from'];
        $d_to = @$params['d_to'];

        /** default adalah bulan berjalan */
        $current_date = date('Y-m-d');
        $current_periode = date('Ym');
        $current_periode_first_date = date('Y-m-01');
        $current_periode_last_date = date("Y-m-t", strtotime($current_date));

        if ($d_from == null) {
            $d_from = $current_periode_first_date;
        }

        if ($d_to == null) {
            $d_to = $current_periode_last_date;
        }

        $n_stock = 0;

        // TODO: (+) hitung dari product masuk yang dikonversi menjadi repair (product repair)
        $sql = "SELECT id_product_base, sum(n_quantity) 
                from tm_product_repair_item tpri 
                INNER JOIN tm_product_repair tpr ON tpr.id=tpri.id_product_repair 
                WHERE tpr.i_status = '6'
                    AND tpr.id_bagian = '$id_bagian'
                    AND tpr.d_document BETWEEN '$d_from' AND '$d_to'
                    AND id_product_base = '$id_product'
                GROUP BY 1";
        $q_product_repair = $this->db->query($sql);
        if (@$q_product_repair->row() != null) {
            $sum = $q_product_repair->row()->sum;
            $n_stock += intval($sum);
        };

        // TODO: (+) hitung dari saldo awal:
        $bagian = $this->get_bagian_by_id($id_bagian)->row();
        $sql = "SELECT id_product_base, sum(n_saldo_awal_repair)
                FROM tm_mutasi_saldoawal_base_unitpacking tmsbu 
                WHERE i_bagian = '$bagian->i_bagian' AND id_company = '$bagian->id_company'
                    AND e_mutasi_periode = '$current_periode'
                    AND id_product_base = '$id_product'
                GROUP BY 1;";
        $q_saldo_awal = $this->db->query($sql);
        if (@$q_saldo_awal->row() != null) {
            $sum = $q_saldo_awal->row()->sum;
            $n_stock += intval($sum);
        };

        // TODO: (+) hitung dari stock opname repair, diambil dari upload terakhir sesuai periode
        $sql = "SELECT id_product_base, n_quantity_repair 
                FROM tm_stockopname_unitpacking_item tsui
                INNER JOIN tm_stockopname_unitpacking tsu ON tsu.id = tsui.id_document 
                WHERE tsu.i_bagian = '$bagian->i_bagian' AND tsu.id_company = '$bagian->id_company'
                    AND tsu.i_periode = '$current_periode'
                    AND tsu.i_status = '6'
                    AND id_product_base = '$id_product'
                ORDER BY tsu.d_approve DESC, tsu.d_document DESC, tsu.d_entry DESC
                LIMIT 1";
        $q_so = $this->db->query($sql);
        if (@$q_so->row() != null) {
            $sum = $q_so->row()->n_quantity_repair;
            $n_stock += intval($sum);
        };

        // TODO: (+) hitung dari penerimaan retur dari gudang jadi
        $sql = "SELECT c.id_product_base, SUM(n_quantity) n_quantity
                FROM tm_masuk_retur_wip_item a
                INNER JOIN tm_masuk_retur_wip b ON b.id = a.id_document 
                INNER JOIN tr_product_wip c ON c.id = a.id_product_wip 
                WHERE b.id_company = $bagian->id_company 
                        AND b.i_status = '6'
                        AND b.i_bagian = '$bagian->i_bagian'
                        AND b.d_document BETWEEN '$current_periode_first_date' AND '$current_periode_last_date'
                        AND c.id_product_base = $id_product
                GROUP BY 1";
        $query = $this->db->query($sql);
        if (@$query->num_rows() >= 1) {
            $sum = $query->row()->n_quantity;
            $n_stock += intval($sum);
        };

        // TODO: (-) hitung dari STB Retur
        $sql = "SELECT id_product, sum(n_quantity) 
                FROM tm_retur_produksi_gdjd_item trpgi 
                INNER JOIN tm_retur_produksi_gdjd trpg ON trpg.id = trpgi.id_document 
                WHERE trpg.i_status = '6'
                    AND trpg.i_bagian = '$bagian->i_bagian' AND trpg.id_company ='$bagian->id_company'
                    AND trpg.d_document BETWEEN '$current_periode_first_date' AND '$current_periode_last_date'
                    AND id_product = '$id_product'
                GROUP BY 1;";
        $q_retur = $this->db->query($sql);
        if (@$q_retur->row() != null) {
            $sum = $q_retur->row()->sum;
            $n_stock -= intval($sum);
        };

        return $n_stock;
    }

    public function get_bagian($i_bagian, $id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE i_bagian ='$i_bagian' AND id_company='$id_company'";

        return $this->db->query($sql);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->id_company;
        }

        $sql = "SELECT e_kode_lokasi
                FROM tr_bagian tb
                INNER JOIN tr_type tt ON tt.i_type = tb.i_type AND tb.id_company = '$id_company'
                AND tb.i_bagian = '$i_bagian'";

        return $this->db->query($sql);
    }

    function cek_data_print($id, $idcompany)
    {
        $sql = "SELECT a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') as date_document,
                    a.i_bagian,
                    a.i_tujuan,
                    a.e_remark,
                    a.i_status,
                    a.id_bagian_tujuan,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c.name AS e_company_receive_name
                    FROM tm_retur_produksi_gdjd a 
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    INNER JOIN tr_bagian b2 ON b2.id = a.id_bagian_tujuan
                    INNER JOIN public.company c ON c.id = b2.id_company
                    WHERE a.id = '$id'
                    /* AND a.id_company = '$idcompany'  */
                    ORDER BY d_document asc";

        return $this->db->query($sql);
    }

    public function dataeditdetail_print($id, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $idcompany = $this->session->userdata('id_company');
        $sql = "SELECT distinct a.id_document as i_retur, 
                    a.id_product,
                    b.i_product_base, 
                    b.e_product_basename, 
                    c.id as id_color,
                    b.i_color, 
                    c.e_color_name, 
                    a.n_quantity,
                    a.e_remark,
                    s.e_satuan_name,
                    ss.e_remark AS e_size_remark
                FROM tm_retur_produksi_gdjd_item a 
                JOIN tm_retur_produksi_gdjd d ON a.id_document = d.id 
                JOIN tr_product_base b ON a.id_product = b.id /*AND d.id_company = b.id_company */
                JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company 
                LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                WHERE a.id_document = '$id'";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function dataeditdetail_print2($id, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        $idcompany = $this->session->userdata('id_company');
        $sql = "SELECT *, jml FROM (
                    SELECT DISTINCT  c.id, c.i_product_wip, upper(trim(c.e_product_wipname)) e_product_wipname,
                        upper(trim(d.e_color_name)) e_color_name, a.n_quantity, b.i_document,
                        ab.e_bagian_name, ab.e_bagian_name, bb.i_material, upper(trim(bb.e_material_name)) e_material_name, round(1 / i.v_set * i.v_gelar,4) AS n_qty_penyusun, b.d_document, 'polacutting' AS grup, cc.e_satuan_name, b.id_company, a.id_document 
                    FROM tm_retur_produksi_gdjd_item a
                    INNER JOIN tm_retur_produksi_gdjd b ON (b.id = a.id_document)
                    INNER JOIN tr_bagian ab ON (ab.id = b.id_bagian_tujuan)
                    INNER JOIN tr_product_wip c ON (c.id_product_base = a.id_product)
                    INNER JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
                    INNER JOIN tm_retur_produksi_gdjd_item_detail i ON i.id_document = a.id_document AND a.id_product = i.id_product
                    inner join tr_material bb on (bb.id = i.id_material)
                    inner join tr_satuan cc on (cc.i_satuan_code = bb.i_satuan_code and cc.id_company = bb.id_company)
                    WHERE a.id_document = '$id'
                    ORDER BY 1,2,9,11
                ) AS x
                INNER JOIN (
                    SELECT sum(jml) AS jml, id_product_wip FROM (
                        SELECT count(id_material) jml, id_product_wip FROM (SELECT id_material, id_product_wip FROM tr_polacutting_new a INNER JOIN tr_material b ON (b.id = a.id_material) WHERE b.i_kode_group_barang = 'GRB0004') a GROUP BY id_product_wip
                    ) x GROUP BY x.id_product_wip
                ) e ON (e.id_product_wip = x.id)
                WHERE x.id_document = '$id'";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function running_number($tgl, $i_bagian, $id_bagian_tujuan)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_retur_produksi_gdjd', null, null, null, $id_bagian_tujuan, true);
        return $running_number->generate();
    }

    public function is_rfid($id_company = null)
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

    public function cekStokProductMaterial($id)
    {
        $query = $this->db->query("SELECT i_bagian, d_document FROM tm_retur_produksi_gdjd WHERE id = $id");
        $i_bagian = $query->row()->i_bagian;
        $d_document = $query->row()->d_document;

        $idcompany = $this->id_company;
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';

        $periode = date('Ym', strtotime($d_document));
        $d_from = date('Y-m-01', strtotime($d_document));
        $d_to = $d_document;

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product AS id_product_base, a.n_quantity, b.i_product_base, c.id_jenis_barang_keluar
            FROM tm_retur_produksi_gdjd_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            INNER JOIN tm_retur_produksi_gdjd c ON c.id = a.id_document
            WHERE a.id_document = $id
        ")->result();

        foreach ($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT n_saldo_akhir, n_saldo_akhir_repair FROM produksi.f_mutasi_stock_packing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$d_from', '$d_to', '$i_bagian')
                WHERE id_product_base = '$product->id_product_base'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->id_jenis_barang_keluar == 1) {
                if ($product->n_quantity > (@$cek_saldo_product->n_saldo_akhir ?? 0)) {
                    return $product->i_product_base;
                }
            } else {
                if ($product->n_quantity > (@$cek_saldo_product->n_saldo_akhir_repair ?? 0)) {
                    return $product->i_product_base;
                }
            }
        }

        return true;
    }
}
/* End of file Mmaster.php */
