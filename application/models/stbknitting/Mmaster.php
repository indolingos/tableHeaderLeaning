<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table_header = 'tm_stb_knitting';
    protected $table_item = 'tm_stb_knitting_item';
    protected $table_sub_item = 'tm_stb_knitting_item_benang';

    public $TIPE_KNITTING = '29';
    public $TIPE_GREY = '34';

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        $cek = $this->db->query(
            "SELECT
                i_bagian
            FROM
                $this->table_header a
            WHERE
                i_status <> '5'
                AND id_company = '" . $this->session->userdata('id_company') . "'
                $where
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')
            ",
            FALSE
        );
        if ($this->session->userdata('i_departement') == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                            i_bagian
                        FROM
                            tr_departement_cover
                        WHERE
                            i_departement = '" . $this->session->userdata('i_departement') . "'
                            AND id_company = '" . $this->session->userdata('id_company') . "'
                            AND username = '" . $this->session->userdata('username') . "')";
            }
        }

        $sql = <<<SQL
            SELECT
                ROW_NUMBER() OVER() AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document,
                'dd-mm-yyyy') AS d_document,
                a.i_bagian,
                b.e_bagian_name,
                a.e_remark,
                a.id_company,
                a.i_status,
                c.e_status_name,
                c.label_color,
                f.i_level,
                l.e_level_name,
                a.f_print,
                a.n_print,
                k.id_closing
            FROM $this->table_header a 
            INNER JOIN tr_bagian b ON b.id = a.id_bagian_tujuan
            INNER JOIN public.company bb ON bb.id = b.id_company
            LEFT JOIN tr_status_document c ON a.i_status = c.i_status
            LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu g ON
                (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.id_company = '$idcompany' AND a.i_status <> '5'
            $where $bagian
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.d_document DESC, a.id DESC
        SQL;

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit(
            'n_print',
            function ($data) {
                if ($data['n_print'] > 0) {
                    $status = 'Sudah ' . $data['n_print'] . ' x';
                    $warna  = 'info';
                } else {
                    $status = 'Belum';
                    $warna  = 'danger';
                }
                return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
            }
        );

        $datatables->add('action', function ($data) use ($dfrom, $dto, $i_menu, $folder) {
            $id = trim($data['id']);
            $ibagian = $data['i_bagian'];
            $i_status = trim($data['i_status']);
            $i_level = $data['i_level'];
            $f_print = $data['f_print'];
            $n_print = $data['n_print'];
            $id_closing = $data['id_closing'];

            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }

                if (check_role($i_menu, 5) && ($i_status == '6') && ($f_print == 'f')) {
                    $data .= "<a href=\"#\" title='Cetak' onclick='cetak(\"$id\"); return false;'><i class='ti-printer mr-3 text-warning fa-lg'></i></a>";
                }

                /** user power rollback 8 */
                if (check_role($i_menu, 8) && ($i_status == '6') && ($f_print == 't')) {
                    $data .= "<a href=\"#\" title='Cetak Ulang' onclick='cetak_ulang(\"$id\"); return false;'><i class='ti-reload mr-3 text-info fa-lg'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('f_print');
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

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM $this->table_header a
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table_header');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function changestatus_20211213($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function bagian()
    {
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' 
                AND b.i_departement = '$this->i_departement' 
                AND username = '$this->username' 
                AND a.id_company = '$this->id_company'
                AND c.i_type IN ('$this->TIPE_KNITTING')
                AND a.e_jenis_bagian <> 'EKSTERNAL'
            ORDER BY 4, 3 ASC NULLS LAST
        SQL;

        return $this->db->query($sql, false);
    }

    public function bagian_cari($cari)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' AND lower(a.e_bagian_name) ILIKE lower('%$cari%')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from($this->table_header);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /**
     * @param $date format dd-mm-yyyy
     */
    public function generate_nomor_dokumen($date, $i_bagian)
    {
        $prefix = 'STB';

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $e_periode = date('Y-m', strtotime($date));
        $where_tanggal = " AND to_char(a.d_document, 'yyyy-mm') = '$e_periode'";
        $ym = date('ym', strtotime($date));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS cnt
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian
            INNER JOIN tr_type c ON	c.i_type = b.i_type
            INNER JOIN public.company d ON d.id = a.id_company
            WHERE a.i_bagian = '$i_bagian'
                AND a.id_company = '$this->id_company'
                $where_tanggal
                AND a.i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = (int) $query->row()->cnt + 1;
        $max = sprintf('%06d', $result);

        /** kode lokasi */
        $sql = <<<SQL
            SELECT b.e_kode_lokasi 
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type 
            WHERE i_bagian = '$i_bagian' AND id_company = '$this->id_company'
        SQL;

        $query = $this->db->query($sql);
        $kode_lokasi = $query->row()->e_kode_lokasi;

        $generated = "$prefix-$kode_lokasi-$ym-$max";

        return $generated;
    }

    public function runningnumber($thbl, $tahun, $ibagian, $id = '')
    {
        $split = explode("|", $ibagian);
        $id_company = $split[0];
        $ibagian = $split[1];
        $query = $this->db->query("SELECT b.e_no_doc_retur, b.e_no_doc FROM tr_bagian a 
            INNER JOIN tr_kategori_jahit b ON (b.id = a.id_kategori_jahit) 
            WHERE id_company = '$id_company' AND a.i_bagian = '$ibagian'");
        if ($query->num_rows() > 0) {
            $kode = $query->row()->e_no_doc_retur;
        } else {
            $kode = 'SJR';
        }
        $and = '';
        if (strlen($id) > 0) {
            $and = "AND id <> '$id' ";
        }
        // var_dump($kode);
        if (strlen($kode) == 4) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 11, 4)) AS max 
                FROM $this->table_header
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
                $and
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max 
                FROM $this->table_header
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
                $and;
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql  = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max 
                FROM $this->table_header
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
                $and
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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

    public function runningnumber_20220614($thbl, $tahun, $ibagian)
    {
        //var_dump($thbl);
        $cek = $this->db->query("
            SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM $this->table_header
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                $this->table_header
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 2) = substring('$thbl',1,2)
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from($this->table_header);
        return $this->db->get()->row()->id + 1;
    }

    public function bagian_tujuan($id_company, $q, $i_bagian = null)
    {
        $where_and = '';
        if ($i_bagian != null) {
            $where_and = "AND a.i_bagian <> '$i_bagian'";
        }

        /** custom order berdasarkan session company dulu */
        $sql = <<<SQL
            SELECT b.name, a.id, a.i_bagian, a.e_bagian_name, a.i_type
            FROM tr_bagian a
            INNER JOIN public.company b ON b.id = a.id_company 
            WHERE a.i_type IN ('$this->TIPE_GREY') 
                AND b.f_status = 't'
                AND (b.name ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%') $where_and
                ORDER BY 
                    CASE WHEN b.id = $id_company THEN 0
                        ELSE 1
                    END,
                    a.e_bagian_name ASC
        SQL;

        return $this->db->query($sql);
    }

    public function dataproduct($cari)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM tr_product_base a
                                    INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE a.id_company = '$idcompany' AND a.f_hidden = 'f'
                                    AND (upper(a.i_product_base) LIKE '%$cari%'
                                        OR upper(a.e_product_basename) LIKE '%$cari%') ", FALSE);
    }

    public function data_material_grey($cari = '')
    {
        $idcompany  = $this->session->userdata('id_company');
        $sql = <<<SQL
                SELECT  
                    a.id,
                    a.i_material,
                    a.e_material_name,
                    a.i_satuan_code,
                    b.e_satuan_name
                FROM tr_material a
                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                INNER JOIN tr_material_tekstil c ON c.id_material = a.id
                WHERE a.id_company = '$idcompany' AND a.i_kode_group_barang = 'GRB0008'
                    AND (a.i_material ILIKE '%$cari%' OR a.e_material_name ILIKE '%$cari%') 
                    ORDER BY a.i_material ASC
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function data_material_grey_composition($id_material, $i_bagian)
    {
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        $periode = date('Ym');

        $sql = <<<SQL
                    SELECT 
                        e.id, e.i_material, e.e_material_name, d.n_persen, COALESCE(x.n_saldo_akhir, 0) n_saldo_akhir
                    FROM tr_material a
                    INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                    INNER JOIN tr_material_tekstil c ON c.id_material = a.id
                    INNER JOIN tr_material_tekstil_item d ON d.id_material_tekstil = c.id
                    INNER JOIN tr_material e ON e.id = d.id_material
                    LEFT JOIN f_mutasi_knitting_category_benang(
                        $this->id_company, '$periode', '9999-01-01', '9999-01-31', '$d_from', '$d_to', '$i_bagian'
                    ) x ON x.id_material = e.id
                    WHERE a.id = '$id_material'
                    
        SQL;
        // var_dump($sql);

        return $this->db->query($sql, FALSE);
    }

    public function data_material($cari = '')
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_material,
                                        a.e_material_name,
                                        a.i_satuan_code,
                                        b.e_satuan_name
                                    FROM tr_material a
                                    INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                    WHERE a.id_company = '$idcompany' AND a.i_kode_group_barang = 'GRB0008'
                                    AND (upper(a.i_material) LIKE '%$cari%' OR upper(a.e_material_name) LIKE '%$cari%') ", FALSE);
    }

    public function alasanrepair($cari = '')
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT  
                id,
                e_alasan_name,
                e_group, e_remark
            FROM
                tr_alasan_retur_repair where f_status = true and e_alasan_name ilike '%$cari%'", FALSE);
    }

    public function getproduct($eproduct)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("            
                                    SELECT 
                                        a.id as id_product, 
                                        a.i_product_base,
                                        a.e_product_basename,
                                        b.id as id_color,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM
                                        tr_product_base a
                                    INNER JOIN tr_color b ON
                                        (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE
                                        a.id_company = '$idcompany'
                                    AND 
                                        a.id = '$eproduct'
        ", FALSE);
    }

    public function getstok($idproduct, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                /* CASE
                 WHEN c.saldo_akhir IS NULL THEN 0 
                 WHEN c.saldo_akhir < 0 THEN 0 ELSE c.saldo_akhir
                END AS saldo_akhir, */
                CASE
                 WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) IS NULL THEN 0 
                 WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) < 0 THEN 0 ELSE (c.n_saldo_akhir_repair + c.n_saldo_akhir)
                END AS saldo_akhir
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
                LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                (c.id_product_base = a.id AND c.id_company = '$idcompany')
            WHERE
                a.id = '$idproduct'
                AND a.id_company = '$idcompany'
                AND a.f_status = 't'
                AND b.f_status = 't'
            ORDER BY
                a.id ASC
        ", FALSE);
    }

    public function insert_header($id_company, $i_document, $d_document, $i_bagian, $id_bagian_tujuan, $e_remark)
    {
        $data = [
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_bagian_tujuan' => $id_bagian_tujuan,
            'e_remark' => $e_remark,
            'i_status' => 1,
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function insert_detail($id_document, $id_material, $n_quantity, $n_quantity_roll, $e_remark)
    {
        $data = [
            'id_document' => $id_document,
            'id_material' => $id_material,
            'n_quantity' => $n_quantity,
            'n_quantity_roll' => $n_quantity_roll,
            'e_remark' => $e_remark
        ];
        $this->db->insert($this->table_item, $data);
    }

    public function insert_detail_benang($id_document, $id_item, $id_material_benang, $n_quantity)
    {
        $data = [
            'id_document' => $id_document,
            'id_item' => $id_item,
            'id_material_benang' => $id_material_benang,
            'n_quantity' => $n_quantity
        ];
        $this->db->insert($this->table_sub_item, $data);
    }

    public function update_header($id, $id_company, $i_document, $d_document, $i_bagian, $id_bagian_tujuan, $e_remark)
    {
        $data = [
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_bagian_tujuan' => $id_bagian_tujuan,
            'e_remark' => $e_remark
        ];
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function get_header($id)
    {
        $sql = <<<SQL
            SELECT
                a.id, a.i_bagian, b.e_bagian_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                a.id_bagian_tujuan,
                b2.e_bagian_name AS e_bagian_name_tujuan,
                a.e_remark,
                a.i_status,
                a.id_document_ref,
                r.i_document AS i_document_ref,
                r.d_document AS d_document_ref
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN tr_bagian b2 ON b2.id = a.id_bagian_tujuan
            LEFT JOIN tm_stb_gudang_benang r on r.id = a.id_document_ref
            WHERE a.id = '$id' 
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function get_detail($id)
    {
        $sql = <<<SQL
            SELECT
                a.id_document,
                a.id as id_item,
                a.id_material,
                e.i_material,
                e.e_material_name,
                a.n_quantity,
                a.n_quantity_roll,
                e.i_satuan_code, 
                f.e_satuan_name,
                a.e_remark,
                a.n_jumlah_beam,
                a.n_jumlah_lembaran,
                a.n_jumlah_putaran,
                a.v_beam_total,
                a.v_brutto,
                a.v_netto
            FROM
                $this->table_item a  
                INNER JOIN $this->table_header d ON a.id_document = d.id 
                INNER JOIN tr_material e ON e.id = a.id_material
                INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company 
            WHERE
                a.id_document = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_detail_benang($id)
    {
        $periode = date('Ym');
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');

        $sql = <<<SQL
            SELECT a.*, e.i_material, e.e_material_name, f.e_satuan_name, d.n_persen, COALESCE(x.n_saldo_akhir, 0) n_saldo_akhir
            FROM $this->table_sub_item a  
            INNER JOIN tm_stb_knitting_item b ON b.id = a.id_item 
            INNER JOIN tr_material_tekstil c ON c.id_material = b.id_material 
            INNER JOIN tr_material_tekstil_item d ON d.id_material_tekstil = c.id AND d.id_material = a.id_material_benang 
            INNER JOIN tr_material e ON e.id = a.id_material_benang
            INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
            INNER JOIN $this->table_header h ON h.id = a.id_document
            LEFT JOIN f_mutasi_knitting_category_benang(
                        $this->id_company, '$periode', '9999-01-01', '9999-01-31', '$d_from', '$d_to'
                    ) x ON x.id_material = e.id AND x.i_bagian = h.i_bagian AND x.id_company = h.id_company
            WHERE a.id_document = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function cek_datadetail($id, $idcompany, $ibagian)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query(
            "SELECT
                a.id_document,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                c.id as id_color,
                c.i_color,
                c.e_color_name,
                coalesce(f.saldo_akhir,0) saldo_akhir,
                a.n_quantity as n_quantity_product,
                a.e_remark,
                a.id_alasan_retur_repair,
                e.e_alasan_name,
                s.e_remark AS e_size_remark
            FROM
                $this->table_item a  
                JOIN $this->table_header d ON a.id_document = d.id 
                JOIN tr_product_base b ON a.id_product = b.id AND d.id_company = b.id_company 
                JOIN tr_color c ON b.i_color = c.i_color AND d.id_company = c.id_company 
                LEFT JOIN tr_alasan_retur_repair e ON e.id = a.id_alasan_retur_repair
                JOIN (
                    SELECT DISTINCT  a.id,
                        CASE
                        WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) IS NULL THEN 0 
                        WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) < 0 THEN 0 ELSE (c.n_saldo_akhir_repair + c.n_saldo_akhir)
                        END AS saldo_akhir
                    FROM
                        tr_product_base a
                    INNER JOIN tr_color b ON
                        (a.i_color = b.i_color
                        AND a.id_company = b.id_company)
                        LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                        (c.id_product_base = a.id AND c.id_company = '$idcompany')
                    WHERE
                        a.id_company = '$idcompany'
                        AND a.f_status = 't'
                        AND b.f_status = 't'
                    ) f ON f.id = a.id_product
                LEFT JOIN tr_size s ON s.id = b.id_size
            WHERE a.id_document = '$id' AND d.id_company = '$idcompany'
            ",
            FALSE
        );
    }

    public function view_datadetail($id)
    {
        $sql = <<<SQL
            SELECT
                a.id_document,
                a.id_material,
                e.i_material,
                e.e_material_name,
                a.n_quantity,
                a.e_remark
            FROM
                $this->table_item a  
                INNER JOIN $this->table_header d ON a.id_document = d.id 
                INNER JOIN tr_material e ON e.id = a.id_material
            WHERE
                a.id_document = '$id'
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function delete_detail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);

        $this->db->where('id_document', $id);
        $this->db->delete($this->table_sub_item);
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

    public function cek_data_print($id, $idcompany = null)
    {
        $sql = "SELECT
                    a.*,
                    to_char(a.d_document, 'dd-mm-yyyy') as date_document,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c2.name AS e_company_receive_name
                FROM $this->table_header a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND b.id_company = a.id_company)
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_bagian_company
                INNER JOIN public.company c2 ON c2.id = b2.id_company
                WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function view_datadetail_print($id, $idcompany)
    {

        $sql = "SELECT
                a.id_document,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                c.id as id_color,
                c.i_color,
                c.e_color_name,
                a.n_quantity,
                a.e_remark,
                a.id_alasan_retur_repair,
                e.e_alasan_name,
                s.e_satuan_name,
                ss.e_remark AS e_size_remark
            FROM
                $this->table_item a  
                JOIN $this->table_header d ON a.id_document = d.id 
                JOIN tr_product_base b ON a.id_product = b.id AND d.id_company = b.id_company 
                JOIN tr_color c ON b.i_color = c.i_color AND d.id_company = c.id_company 
                LEFT JOIN tr_alasan_retur_repair e ON e.id = a.id_alasan_retur_repair
                LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
                LEFT JOIN tr_size ss ON ss.id = b.id_size
            WHERE
                a.id_document = '$id' 
                AND d.id_company = '$idcompany'";

        return $this->db->query($sql);
    }

    private function update_generated_nomor_dokumen_by_group($id_company, $i_bagian, $i_tujuan, $id_company_tujuan)
    {
        /** group by periode */
        $sql = "SELECT to_char(d_document, 'YYYYmm') AS periode
                FROM $this->table_header 
                WHERE id_company = '$id_company' 
                    AND i_bagian = '$i_bagian' 
                    AND i_tujuan = '$i_tujuan' 
                    AND id_bagian_company = '$id_company_tujuan' 
                GROUP BY periode
                ORDER BY periode ASC";

        $query_periode = $this->db->query($sql);

        foreach ($query_periode->result() as $periode) {

            $current_periode = $periode->periode;

            $sql = "SELECT * 
                    FROM $this->table_header
                    WHERE id_company = '$id_company' 
                        AND i_bagian = '$i_bagian' 
                        AND i_tujuan = '$i_tujuan' 
                        AND id_bagian_company = '$id_company_tujuan'
                        AND TO_CHAR(d_document, 'YYYYmm') = '$current_periode'
                    ORDER BY id ASC";

            $query = $this->db->query($sql);
            $count = 1; //sprintf('%04d', $count);
            foreach ($query->result() as $row) {
                $id = $row->id;
                $i_document_old = $row->i_document;
                $suffix = substr($i_document_old, -4);
                $i_document = str_replace($suffix, sprintf('%04d', $count), $i_document_old);
                $sql = "UPDATE $this->table_header SET i_document = '$i_document' WHERE id = $id";
                // var_dump($sql, '<br>');
                $this->db->query($sql);
                $count++;
            }
        }
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id='$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function updateprint($id)
    {
        $sql = <<<SQL
            UPDATE $this->table_header SET f_print = TRUE, n_print=n_print +1 WHERE id=$id
        SQL;
        $this->db->query($sql);
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE $this->table_header SET f_print = FALSE WHERE id=$id";
        $this->db->query($sql);
    }

    public function list_document_ref($id_company, $q = '', $i_bagian, $id_bagian_tujuan)
    {
        $sql = <<<SQL
            SELECT a.id, a.i_document, a.d_document, a.e_remark
            FROM tm_stb_gudang_benang a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN tr_bagian b2 ON b2.id = a.id_bagian_tujuan 
            WHERE a.id_company = $id_company
                AND i_status = '6' 
                AND b.id = $id_bagian_tujuan
                AND b2.i_bagian = '$i_bagian' and b2.id_company = $id_company
                AND a.id NOT IN (
                    SELECT id_document_ref FROM tm_masuk_warping WHERE id_company = $id_company AND i_status NOT IN ('4', '5', '9')
                )
                AND (a.i_document ILIKE '%$q%' OR a.e_remark ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function get_document_ref($id)
    {
        $sql = <<<SQL
            SELECT a.*, c.i_material, c.e_material_name, d.e_satuan_name 
            FROM tm_stb_gudang_benang_item a
            INNER JOIN tm_stb_gudang_benang b ON b.id = a.id_document 
            INNER JOIN tr_material c ON c.id = a.id_material
            INNER JOIN tr_satuan d ON d.i_satuan_code = a.i_satuan_code AND d.id_company = b.id_company 
            WHERE id_document = $id;
        SQL;

        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */