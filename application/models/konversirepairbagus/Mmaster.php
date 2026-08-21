<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table = 'tm_konversi_repair_bagus';

    public function __construct() {}

    function data($i_menu, $folder, $dfrom, $dto, $search = '')
    {
        $id_company  = $this->session->userdata('id_company');
        $i_departement = $this->session->userdata('i_departement');
        $username = $this->session->userdata('username');

        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $where = "AND tpr.d_document BETWEEN '$dfrom' AND '$dto'";

        $datatables = new Datatables(new CodeigniterAdapter);

        /** departement cover */
        $bagian = "AND tpr.id_bagian IN (SELECT id_bagian 
                                        FROM tr_bagian tb
                                        INNER JOIN tr_departement_cover tdc ON tdc.i_bagian=tb.i_bagian AND tdc.id_company = tb.id_company                         
                                        WHERE tdc.i_departement = '$i_departement'
                                            AND tdc.id_company = '$id_company'
                                            AND username = '$username'
                                    )";

        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT 
                        tpr.id AS NO,
                        tpr.id,
                        tpr.i_document,
                        to_char(tpr.d_document, 'dd-mm-yyyy') AS d_document,
                        tb.e_bagian_name,
                        tpr.e_remark,
                        tpr.i_status,
                        tsd.e_status_name,
                        tsd.label_color,
                        tma.i_level,
                        tl.e_level_name,
                        k.id_closing,
                        '$dfrom' AS dfrom,
                        '$dto' AS dto,
                        '$i_menu' AS i_menu,
                        '$folder' AS folder
                    FROM $this->table tpr
                    INNER JOIN tm_konversi_repair_bagus_item tpri ON tpri.id_konversi = tpr.id
                    INNER JOIN tr_product_base ts ON ts.id = tpri.id_product_base
                    JOIN tr_bagian tb ON tb.id = tpr.id_bagian
                    JOIN tr_status_document tsd ON	tsd.i_status = tpr.i_status
                    LEFT JOIN tr_menu_approve tma ON tma.n_urut = tpr.i_approve_urutan AND tma.i_menu = '$i_menu'
                    LEFT JOIN public.tr_level tl ON	tma.i_level = tl.i_level
                    LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tpr.d_document, 'yyyymm'))
                    WHERE
                        tpr.i_status <> '5' AND tb.id_company = '$id_company'
                        AND tpr.d_document BETWEEN '$dfrom' AND '$dto'
                        AND (ts.i_product_base ILIKE '%$search%' OR ts.e_product_basename ILIKE '%$search%')
                        $bagian $where
                    ORDER BY tpr.i_document DESC
            )
            SELECT NO, id, i_document, d_document, e_bagian_name, e_remark, i_status, e_status_name, label_color, i_level,
                e_level_name, id_closing, dfrom, dto, i_menu, folder
                FROM CTE
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
        SQL;

        // var_dump($sql); die();  

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id           = trim($data['id']);
            $i_status     = trim($data['i_status']);
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_level      = $data['i_level'];
            $id_closing      = $data['id_closing'];

            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box mr-2 fa-lg text-primary'></i></a>";
                    // if (($i_level == $this->i_level || $this->i_level == 1)) {
                    // }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        // $datatables->hide('id_company');
        $datatables->hide('id');
        $datatables->hide('i_status');
        // $datatables->hide('i_bagian');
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

    public function __changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM $this->table a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    private function change_status_insert_menu_approve($id, $i_menu, $i_level, $username)
    {
        $now = date('Y-m-d');

        $sql = "INSERT INTO tm_menu_approve 
                    (i_menu, i_level, i_document, e_approve, d_approve, e_database) 
                VALUES
                    ('$i_menu','$i_level','$id','$username','$now','$this->table')";

        $this->db->query($sql, FALSE);
    }

    private function change_status_get_status_approval($id, $i_menu)
    {
        $sql = "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
            FROM $this->table a
            JOIN tr_menu_approve b on (b.i_menu = '$i_menu')
            WHERE a.id = '$id'
            GROUP BY 1,2";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    private function change_status_delete_approval($id, $i_menu, $i_level)
    {
        $sql = "DELETE FROM tm_menu_approve
                WHERE i_menu = '$i_menu' AND i_level = '$i_level' AND i_document = '$id'";

        $this->db->query($sql, FALSE);
    }

    public function changestatus($id, $istatus)
    {
        $approval = $this->change_status_get_status_approval($id, $this->i_menu)->row();

        $data = [
            'i_status' => $istatus
        ];

        /** change request */
        if ($istatus == '3') {
            if ($approval->i_approve_urutan - 1 != 0) {
                $data = [
                    'i_approve_urutan' => $approval->i_approve_urutan - 1
                ];
            }
            $this->change_status_delete_approval($id, $this->i_menu, $this->i_level);
        }

        /** approve */
        if ($istatus == '6') {
            $data = [
                'i_approve_urutan' => $approval->i_approve_urutan + 1,
            ];

            if ($approval->i_approve_urutan + 1 > $approval->n_urut) {
                $data = [
                    'i_status' => $istatus,
                    'i_approve_urutan' => $approval->i_approve_urutan + 1,
                    'e_approve' => $this->username,
                    'd_approve' => date('Y-m-d'),
                ];

                /** callback approve */
            }

            $this->change_status_insert_menu_approve($id, $this->i_menu, $this->i_level, $this->username);
        }

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    public function bagian()
    {
        $sql = "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, a.i_type FROM tr_bagian a 
                INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
                LEFT JOIN tr_type c on (a.i_type = c.i_type)
                LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
                WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' AND a.i_type IN ('$this->I_TYPE_PACKING')
                ORDER BY 4, 3 ASC NULLS LAST";

        return $this->db->query($sql, false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_qc');
        $this->db->from('tm_keluar_qc');
        $this->db->where('i_keluar_qc', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function jeniskeluar()
    {
        return $this->db->get_where("tr_jenis_barang_keluar", ["id" => "1"]);
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        $id_company = $this->id_company;

        $sql = "SELECT a.i_bagian, b.i_keluar_qc as kode
                FROM tr_tujuan_menu a
                INNER JOIN tm_keluar_qc b ON (b.id = a.id_kategori)
                WHERE id_company = '$id_company'
                    AND a.i_menu = '$this->i_menu'
                    AND i_bagian = '$itujuan'";

        $cek = $this->db->query($sql);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $count = strlen($kode);
        $start = $count + 2;
        $sub   = $count + 7;
        $query  = $this->db->query("
            SELECT
                max(substring(i_keluar_qc, $sub, 4)) AS max
            FROM
                tm_keluar_qc
            WHERE to_char (d_keluar_qc, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND i_tujuan = '$itujuan'
            AND id_company = '$id_company'
            AND substring(i_keluar_qc, 1, $count) = '$kode'
            AND substring(i_keluar_qc, $start, 2) = substring('$thbl', 1, 2)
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc');
        return $this->db->get()->row()->id + 1;
    }

    public function runningiditem()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc_item');
        return $this->db->get()->row()->id;
    }

    public function tujuan($i_menu, $idcompany)
    {
        $sql = "SELECT a.*, b.id AS id_bagian, b.e_bagian_name, c.name, c.id AS id_company
                FROM tr_tujuan_menu a
                JOIN tr_bagian b ON a.i_bagian = b.i_bagian
                JOIN public.company c ON c.id = b.id_company
                WHERE a.i_menu = '$i_menu'
                    AND a.id_company = '$idcompany'";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function dataproduct($cari, $itujuan = null)
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($itujuan != null) {
            $query = $this->get_bagian_by_id($itujuan);
            $idcompany = $query->row()->id_company;
        }

        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name
                                    FROM tr_product_base a
                                    INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    WHERE a.id_company = '$idcompany' AND a.f_hidden = 'f'
                                        AND (upper(a.i_product_base) LIKE '%$cari%' OR upper(a.e_product_basename) LIKE '%$cari%') 
                                ", FALSE);
    }

    public function dataproduct_mutasi($cari, $id_bagian, $d_document)
    {
        $idcompany = $this->session->userdata('id_company');

        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $sql_mutasi = "SELECT * FROM f_mutasi_repair_bagus($idcompany, $id_bagian, '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto')";

        $sql = "SELECT x.*, a.i_product_base, a.e_product_basename, c.e_color_name
                FROM ($sql_mutasi) x
                INNER JOIN tr_product_base a ON a.id = x.id_product_base
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                WHERE a.i_product_base ILIKE '%$cari%' 
                    OR a.e_product_basename ILIKE '%$cari%'
                    OR c.e_color_name ILIKE '%$cari%'
                LIMIT 10";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function dataproduct_mutasi_packing($cari, $id_bagian, $d_document)
    {
        $id_company = $this->session->userdata('id_company');
        $bagian = $this->get_bagian_by_id($id_bagian);
        $ibagian = $bagian->row()->i_bagian;

        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $sql_mutasi = "f_mutasi_stock_packing(
			'$id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$ibagian'
		)";

        $sql = "SELECT x.*, a.i_product_base, a.e_product_basename, c.e_color_name, d.e_remark AS e_size_remark
                FROM $sql_mutasi x
                INNER JOIN tr_product_base a ON a.id = x.id_product_base
                INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                LEFT JOIN tr_size d ON d.id = a.id_size
                WHERE a.f_hidden = 'f' AND (
                    a.i_product_base ILIKE '%$cari%' 
                    OR a.e_product_basename ILIKE '%$cari%'
                    OR c.e_color_name ILIKE '%$cari%'
                )
                /* LIMIT 50 */";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function getproduct($eproduct, $itujuan)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "SELECT tpb.id AS id_product, tpb.i_product_base, tpb.e_product_basename, tc.id AS id_color,
                    tpb.i_color, tc.e_color_name, s.e_remark AS e_size_remark
                FROM tr_product_base tpb
                INNER JOIN tr_color tc ON (
                                        tc.i_color = tpb.i_color AND tc.id_company = tpb.id_company
                                        )
                LEFT JOIN tr_size s ON s.id = tpb.id_size
                WHERE tpb.id = '$eproduct'";

        return $this->db->query($sql);
    }

    public function getproduct3($idproduct, $eproduct, $itujuan = null)
    {
        $split_product = explode("-", $eproduct);
        $i_product = trim($split_product[0]);
        $split = explode("|", $itujuan);
        $id_company_tujuan = $split[0];
        $itujuan = $split[1];
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT 
                a.id as id_product, 
                a.i_product_base,
                a.e_product_basename,
                b.id as id_color,
                a.i_color,
                b.e_color_name
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color AND a.id_company = b.id_company)
            WHERE
                a.id_company = '$id_company_tujuan'
            AND 
                a.i_product_base = '$i_product' and a.f_status = true
            AND
                a.id <> '$idproduct'
        ", FALSE);
    }

    public function getstok($idproduct, $idbagian, $d_document)
    {
        $bagian = $this->get_bagian_by_id($idbagian);
        $ibagian = $bagian->row()->i_bagian;

        $id_company = $this->session->userdata('id_company');

        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $from = "f_mutasi_stock_packing(
			'$id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$ibagian'
		)";

        $sql = "SELECT x.*, a.i_product_wip, upper(a.e_product_basename) AS e_product_basename, e_class_name,
					case when e_jenis_bagian isnull then upper(e_bagian_name) else upper(e_bagian_name||' - '||coalesce(e_jenis_bagian,'')) end as e_bagian_name, 
					upper(b.e_color_name) AS e_color_name,
					upper(d.e_nama_kelompok) AS e_nama_kelompok,
					upper(xx.e_brand_name) AS e_brand_name,
					upper(e.e_type_name) AS e_type_name
				FROM $from x
				INNER JOIN tr_product_base a ON (/* a.id_company = x.id_company AND */ a.id = x.id_product_base)
				INNER JOIN tr_color b ON (a.id_company = b.id_company AND a.i_color = b.i_color)
				INNER JOIN tr_kelompok_barang d ON (d.i_kode_kelompok = a.i_kode_kelompok AND a.id_company = d.id_company)
				INNER JOIN tr_item_type e ON (e.i_type_code = a.i_type_code AND a.id_company = e.id_company)
				LEFT JOIN tr_brand xx ON (xx.i_brand = a.i_brand AND a.id_company = xx.id_company)
				LEFT JOIN tr_class_product cc ON (cc.id = a.id_class_product)
				LEFT JOIN tr_bagian c ON (c.i_bagian = x.i_bagian AND x.id_company=c.id_company)
				WHERE x.id_company is not null
                    AND x.id_product_base = $idproduct
				ORDER BY e_class_name, a.i_product_wip, e_product_basename, e_color_name, id_company, e_bagian_name";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_company_tujuan = $idcompany;

        if (intval($itujuan) >= 1) {
            $query = $this->get_bagian_by_id($itujuan);
            $itujuan = $query->row()->i_bagian;
            $id_company_tujuan = $query->row()->id_company;
        }

        $data = array(
            'id_company'        => $idcompany,
            'id'                => $id,
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'e_remark'          => $eremark,
            'd_entry'           => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_company_tujuan' => $id_company_tujuan
        );
        $this->db->insert('tm_keluar_qc', $data);
    }

    public function insert_repair_bagus($id_bagian, $i_document, $d_document, $e_remark)
    {
        $data = array(
            'id_company' => $this->id_company,
            'id_bagian' => $id_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_entry' => current_datetime()
        );
        $this->db->insert($this->table, $data);
    }

    public function update_repair_bagus($id_bagian, $i_document, $d_document, $e_remark, $id)
    {
        $data = array(
            'id_bagian' => $id_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'e_remark' => $e_remark,
            'd_entry' => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    public function insert_repair_bagus_item($id_konversi, $id_product_base, $n_quantity, $e_remark)
    {
        $data = array(
            'id_konversi' => $id_konversi,
            'id_product_base' => $id_product_base,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark,
        );
        $this->db->insert('tm_konversi_repair_bagus_item', $data);
    }

    public function delete_repair_bagus_item($id_konversi)
    {
        $this->db->where('id_konversi', $id_konversi);
        $this->db->delete('tm_konversi_repair_bagus_item');
    }

    public function insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc'      => $id,
            'id_product'        => $iproduct,
            'id_color'          => $icolor,
            'n_quantity_product' => $nqtyproduct,
            'n_sisa'            => $nqtyproduct,
            'id_company'        => $idcompany,
            'e_remark'          => $edesc,
        );
        // var_dump($data); die();
        $this->db->insert('tm_keluar_qc_item', $data);
    }

    public function insertbundling($id, $iditem, $iproduct, $nqtyproduct)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc' => $id,
            'id_keluar_qc_item'      => $iditem,
            'id_product'        => $iproduct,
            'n_quantity_bundling' => $nqtyproduct,
            'id_company'        => $idcompany,
        );
        $this->db->insert('tm_keluar_qc_bundling', $data);
    }

    public function cek_data($id)
    {
        $sql = "SELECT 
                    tpr.*, 
                    e_bagian_name
                FROM tm_konversi_repair_bagus tpr
                LEFT JOIN tr_bagian tb ON tb.id = tpr.id_bagian
                WHERE tpr.id = '$id'";

        return $this->db->query($sql, FALSE);
    }

    public function cek_datadetail($id)
    {
        $sql = "SELECT 
                    tpri.*,
                    tpb.id,
                    tpb.i_product_base,
                    tpb.e_product_basename,        
                    tc.e_color_name,
                    s.e_remark AS e_size_remark
                FROM tm_konversi_repair_bagus_item tpri
                INNER JOIN tm_konversi_repair_bagus tpr ON tpr.id = tpri.id_konversi
                INNER JOIN tr_product_base tpb ON tpb.id = tpri.id_product_base
                INNER JOIN tr_color tc ON tc.i_color=tpb.i_color AND tc.id_company=tpb.id_company
                LEFT JOIN tr_size s ON s.id = tpb.id_size             
                WHERE tpr.id = '$id'";


        return $this->db->query($sql, FALSE);
    }

    public function cek_datadetail_with_stock($id)
    {
        /** get bagian */
        $sql = "SELECT b.i_bagian, b.id_company, a.d_document
                FROM tm_konversi_repair_bagus a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian
                WHERE a.id='$id'";

        $query = $this->db->query($sql)->row();

        $i_bagian = $query->i_bagian;
        $id_company = $query->id_company;
        /** */

        if ($query->d_document != null || $query->d_document != '') {
            $i_periode = date('Ym', strtotime($query->d_document));
            $dfrom = date('Y-m', strtotime($query->d_document)) . '-01';
            $dto = date('Y-m-t', strtotime($query->d_document));
        } else {
            $i_periode = date('Ym');
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }

        $sql = "SELECT 
                    tpri.*,
                    tpb.id,
                    tpb.i_product_base,
                    tpb.e_product_basename,        
                    tc.e_color_name,
                    s.n_saldo_akhir_repair,
                    ss.e_remark AS e_size_remark
                FROM tm_konversi_repair_bagus_item tpri
                INNER JOIN tm_konversi_repair_bagus tpr ON tpr.id = tpri.id_konversi
                INNER JOIN tr_product_base tpb ON tpb.id = tpri.id_product_base
                INNER JOIN tr_color tc ON tc.i_color=tpb.i_color AND tc.id_company=tpb.id_company
                LEFT JOIN f_mutasi_stock_packing(
                    '$id_company', '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$i_bagian'
                ) s ON s.id_product_base = tpb.id
                LEFT JOIN tr_size ss ON ss.id = tpb.id_size
                WHERE tpr.id = '$id'";

        // var_dump($sql);                

        return $this->db->query($sql, FALSE);
    }

    public function view_databundling($id, $company)
    {
        return $this->db->query("SELECT j.*, k.i_product_base, k.e_product_basename, l.e_color_name FROM tm_keluar_qc_bundling j
        INNER JOIN tm_keluar_qc_item a ON (a.id = j.id_keluar_qc_item)
        JOIN tr_product_base k ON (
            j.id_product = k.id AND j.id_company = k.id_company
        )
        JOIN tr_color l ON (
            k.i_color = l.i_color AND j.id_company = l.id_company
        )
        WHERE
            a.id_keluar_qc = '$id' 
            AND j.id_company = '$company'
        ORDER BY j.id_product", FALSE);
    }

    public function updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_company_tujuan = $idcompany;

        if (intval($itujuan) >= 1) {
            $query = $this->get_bagian_by_id($itujuan);
            $itujuan = $query->row()->i_bagian;
            $id_company_tujuan = $query->row()->id_company;
        }

        $data = array(
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'e_remark'          => $eremark,
            'd_update'          => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_company_tujuan' => $id_company_tujuan
        );
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);
    }

    public function deletedetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_item');
    }
    public function deletebundling($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_bundling');
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function get_bagian_by_id($id_bagian)
    {
        $this->db->select();
        $this->db->from('tr_bagian');
        $this->db->where('id', $id_bagian);
        return $this->db->get();
    }

    public function generate_nomor_dokumen($id_bagian, $itujuan = null, $tanggal)
    {
        $tanggal = date('Y-m-d', strtotime($tanggal));
        $periode = date('ym', strtotime($tanggal));

        $kode = 'KNV';

        $sql = "SELECT count(*) 
                FROM tm_konversi_repair_bagus tpr
                INNER JOIN tr_bagian tb ON tb.id = tpr.id_bagian 
                WHERE tb.id = '$id_bagian'
                    AND to_char(d_document, 'yymm') = '$periode'";

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function data_product_penerimaan($id_bagian, $keyword) {}

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("SELECT a.id_bagian, a.d_document AS d_document FROM tm_konversi_repair_bagus a INNER JOIN tr_bagian b ON b.id = a.id_bagian WHERE a.id = $id")->row();
        $id_bagian = $getData->id_bagian;
        $d_document = $getData->d_document;

        $idcompany = $this->session->userdata('id_company');
        $today = $d_document;
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        /* if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        } */

        /** override parameter fungsi, kalo pake -1 days tidak sama dengan laporan mutasi */
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $d_from = date('Y-m-01', strtotime($today));
        $d_to = date('Y-m-d', strtotime($today));

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            with cte as (
                SELECT a.id_company, a.i_document, a.d_document, b.i_bagian, 
                        to_char(a.d_document, 'YYYYMM') AS periode,
                        to_char(a.d_document, 'YYYY-MM-01')::date AS d_from,
                        a.d_document AS d_to
                FROM tm_konversi_repair_bagus a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian WHERE a.id = $id
            )
            ,cau as (
                SELECT a.id_product_base, a.n_quantity, b.i_product_base, b.e_product_basename, n_saldo_akhir_repair AS n_saldo_akhir_repair_total
                FROM tm_konversi_repair_bagus_item a
                INNER JOIN tm_konversi_repair_bagus aa on aa.id = a.id_konversi
                INNER JOIN tr_product_base b ON a.id_product_base =  b.id
                LEFT JOIN produksi.f_mutasi_stock_packing(
                    $idcompany, 
                    (SELECT periode FROM cte), '9999-01-01', '9999-01-31', 
                    (SELECT d_from FROM cte), 
                    (SELECT d_to FROM cte), 
                    (SELECT i_bagian FROM cte)
                ) c ON (c.id_product_base = a.id_product_base)
                WHERE a.id_konversi = $id
            )
            select string_agg(i_product_base, ',') as i_product_base from cau a
            where a.n_quantity > n_saldo_akhir_repair_total");

        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product_base != null) {
            return $list_product->row()->i_product_base;
        }

        return true;
    }
}
/* End of file Mmaster.php */
