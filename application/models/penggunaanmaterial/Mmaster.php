<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                0 AS NO,
                a.id,
                e_bagian_name,
                i_document,
                to_char(d_document, 'dd-mm-yyyy') AS d_document,
                a.e_remark,
                a.i_status,
                e_status_name,
                label_color,
                f.i_level,
			    l.e_level_name,
                a.id_company,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM tm_stb_sparepart a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            INNER JOIN tr_status_document c ON c.i_status = a.i_status
            LEFT JOIN tr_menu_approve f ON a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu'
            LEFT JOIN public.tr_level l ON f.i_level = l.i_level
            LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5'
            AND a.id_company = '$idcompany'
            AND a.i_bagian IN (
                SELECT i_bagian
                FROM tr_departement_cover
                WHERE i_departement = '" . $this->session->userdata('i_departement') . "'
                    AND id_company = '" . $this->session->userdata('id_company') . "'
                    AND username = '" . $this->session->userdata('username') . "'
                )
                $where
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC ", FALSE);
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id      = trim($data['id']);
            $i_menu  = $data['i_menu'];
            $i_status = $data['i_status'];
            $i_level = $data['i_level'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 5)) {
                    if ($i_status == '6') {
                        $data .= "<a href=\"#\" title='Print' onclick='cetak($id); return false;'><i class='ti-printer mr-3 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }
                // if (check_role($i_menu, 6) && $i_status == '6') {
                //     $data .= "<a href=\"".base_url($folder.'/cform/export/'.encrypt_url($id))."\" target='_blank' title='Export PP'><i class='ti-download text-dark mr-3 fa-lg'></i></a>";
                // }
            }
            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function bagian() {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			INNER JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' and c.f_usage_sparepart = true
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    // public function runningnumber($thbl, $tahun, $ibagian)
    // {
    //     $kode = 'STB';
    //     $query  = $this->db->query("
    //         SELECT max(right(i_document, 6)) AS max
    //         from tm_stb_sparepart a
    //         WHERE to_char (d_document, 'yyyy') >= '$tahun' and TO_CHAR(d_document, 'YYMM') = '$thbl'
    //         AND i_status <> '5'
    //         AND a.i_bagian = '$ibagian'
    //         AND a.id_company = $this->id_company
    //         group by 1
    //     ", false);

    //     $kode2 = $this->db->query("
    //         select coalesce(b.e_kode_lokasi,'') as e_kode_lokasi from tr_bagian a 
    //         left join tr_type b on (a.i_type = b.i_type) 
    //         where a.i_bagian = '$ibagian' AND a.id_company = $this->id_company
    //     ")->row()->e_kode_lokasi;

    //     if ($query->num_rows() > 0) {
    //         $no = $query->row()->max;
    //         $number = $no + 1;
    //         settype($number, "string");
    //         $n = strlen($number);
    //         while ($n < 6) {
    //             $number = "0" . $number;
    //             $n = strlen($number);
    //         }
    //         $number = $kode . "-". $kode2. "-" . $thbl . "-" . $number;
    //         return $number;
    //     } else {
    //         $number = "000001";
    //         $nomer  = $kode . "-". $kode2. "-" . $thbl . "-" . $number;
    //         return $nomer;
    //     }
    // }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $kode = 'STB';

        // Manual query for max running number
        $sql_max = "
            SELECT MAX(RIGHT(i_document, 6)) AS max_number
            FROM tm_stb_sparepart
            WHERE TO_CHAR(d_document, 'YYYY') >= '$tahun'
                AND TO_CHAR(d_document, 'YYMM') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = {$this->id_company}
        ";
        $query_max = $this->db->query($sql_max);

        // Manual query for kode lokasi
        $sql_lokasi = "
            SELECT COALESCE(b.e_kode_lokasi, '') AS e_kode_lokasi
            FROM tr_bagian a
            LEFT JOIN tr_type b ON a.i_type = b.i_type
            WHERE a.i_bagian = '$ibagian'
                AND a.id_company = {$this->id_company}
        ";
        $kode2 = $this->db->query($sql_lokasi)->row()->e_kode_lokasi;

        // Generate number
        if ($query_max->num_rows() > 0 && $query_max->row()->max_number) {
            $no = (int)$query_max->row()->max_number + 1;
        } else {
            $no = 1;
        }

        $number = str_pad($no, 6, '0', STR_PAD_LEFT);
        return "$kode-$kode2-$thbl-$number";
    }

    public function kelompok($cari, $ibagian)
    {
        $cari = str_replace("'", "", $cari);
        return $this->db->query("
            SELECT i_kode_kelompok, e_nama_kelompok from tr_bagian a
            inner join tr_type b on (a.i_type = b.i_type)
            inner join tr_kelompok_barang c on (b.i_kode_group_barang = c.i_kode_group_barang and a.id_company = c.id_company)
            where i_bagian = '$ibagian' and a.id_company  = $this->id_company and c.f_status = true
            and (i_kode_kelompok ILIKE '%$cari%' or e_nama_kelompok ILIKE '%$cari%')
            order by 2 asc
        ", FALSE);
    }

    public function jenis($cari, $ikelompok, $ibagian)
    {
        $cari = str_replace("'", "", $cari);
        return $this->db->query("
            SELECT i_type_code, e_type_name from tr_item_type 
            where f_status = true AND id_company = $this->id_company and i_kode_kelompok = '$ikelompok' and (i_type_code ILIKE '%$cari%' OR e_type_name ILIKE '%$cari%')
            ORDER by 2 asc
        ", FALSE);
    }

    public function material($cari, $ikategori, $ijenis, $ibagian)
    {
        $kategori = '';
        $jenis = '';
        if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
            $kategori = " AND a.i_kode_kelompok = '$ikategori' ";
        } 

        if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
            $jenis = " AND a.i_type_code = '$ijenis' ";
        } 

        $sql = <<<SQL
        SELECT
                a.id,
                i_material,
                e_material_name,
                i_kode_kelompok,
                e_satuan_name,
                a.i_satuan_code
            FROM tr_material a
            INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
            INNER JOIN tr_type c ON c.i_kode_group_barang = a.i_kode_group_barang 
            INNER JOIN tr_bagian d ON d.i_bagian = '$ibagian' AND d.id_company = a.id_company AND d.i_type = c.i_type
            WHERE a.f_status = true AND a.id_company = $this->id_company
                AND (i_material ILIKE '%$cari%' OR e_material_name ILIKE '%$cari%') $kategori $jenis
            AND (
                (c.f_usage_sparepart = true AND a.f_usage_sparepart = true)
                OR c.f_usage_sparepart = false 
            )
            ORDER BY i_material
        SQL;

        return $this->db->query($sql);
    }

    public function getmaterial($ibagian, $idmaterial) {

        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        return $this->db->query("
           SELECT a.id as i_material, e_material_name, i_kode_kelompok, a.i_satuan_code, b.e_satuan_name , coalesce(n_saldo_akhir,0) as n_stok
            from tr_material a
            INNER JOIN tr_satuan b on (b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company)
            left join produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian','6','') as c on a.id = c.id_material
            where a.id = $idmaterial
        ", FALSE);
    }

    // cek kode save 
    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stb_sparepart');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stb_sparepart');
        return $this->db->get()->row()->id + 1;
    }

    public function insertheader($id, $ibagian, $i_document, $d_document,$remark)
    {
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id'                => $id,
            'i_document'        => $i_document,
            'd_document'        => $d_document,
            'i_bagian'          => $ibagian,
            'e_remark'          => $remark,
            'id_company'        => $idcompany,
            'd_entry'           => current_datetime()
        );
        $this->db->insert('tm_stb_sparepart', $data);
    }

    public function insertdetail($id, $imaterial, $nquantity, $eremark)
    {
        $data = array(
            'id_document'   => $id,
            'id_material'   => $imaterial,
            'n_quantity'    => $nquantity,
            'e_remark'      => $eremark
        );
        $this->db->insert('tm_stb_sparepart_item', $data);
    }

    public function dataheader($id)
    {
        $this->db->select('a.*, b.e_bagian_name');
        $this->db->from('tm_stb_sparepart a');
        $this->db->join('tr_bagian b', 'b.i_bagian = a.i_bagian AND a.id_company = b.id_company', 'inner');
        $this->db->where('a.id', $id);
        return $this->db->get();
    }

    public function datadetail($id)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        // $this->db->select('a.*, b.i_material, b.e_material_name, c.i_satuan_code, c.e_satuan_name, b.i_kode_kelompok');
        // $this->db->from('tm_stb_sparepart_item a');
        // $this->db->join('tr_material b', 'b.id = a.id_material', 'inner');
        // $this->db->join('tr_satuan c', 'c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company', 'inner');
        // $this->db->where('a.id_document', $id);
        // $this->db->order_by('b.e_material_name', 'ASC');
        $ibagian = $this->db->query("SELECT i_bagian from tm_stb_sparepart where id = $id")->row()->i_bagian;
        return $this->db->query("
            SELECT a.*, b.i_material, b.e_material_name, c.i_satuan_code, c.e_satuan_name, b.i_kode_kelompok, coalesce(n_saldo_akhir,0) as n_stok
            FROM tm_stb_sparepart_item a
            INNER JOIN tr_material b ON b.id = a.id_material
            INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company
            left join produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian','6','') as d on b.id = d.id_material
            WHERE a.id_document = '$id'
            ORDER BY b.e_material_name ASC;
        ");
    }

    public function updateheader($id, $ibagian, $i_document, $d_document, $remark)
    {
        $data = array(
            'id'                => $id,
            'i_document'        => $i_document,
            'd_document'        => $d_document,
            'i_bagian'          => $ibagian,
            'i_status'          => 1,
            'e_remark'          => $remark,
            'd_update'          => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stb_sparepart', $data);
    }

    public function deletedetail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_stb_sparepart_item');
    }


    public function cekStockMaterialApprove($id)
    {
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $ibagian = $this->db->query("SELECT i_bagian from tm_stb_sparepart where id = $id")->row()->i_bagian;
        $getData = $this->db->query("
            SELECT a.n_quantity, coalesce(n_saldo_akhir,0) as n_stok
            FROM tm_stb_sparepart_item a
            left join produksi.f_mutasi_material_git($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian','6','') as d on a.id_material = d.id_material
            WHERE a.id_document = '$id' and a.n_quantity > coalesce(n_saldo_akhir,0) limit 1
        ");

        if ($getData->num_rows() > 0) {
            return false;
        } else {
            return true;
        }
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }



























   

    

    public function supplier($cari)
    {
        return $this->db->query("SELECT
            DISTINCT 
                a.id,
                a.i_supplier,
                a.e_supplier_name
            FROM
                tr_supplier a
            INNER JOIN tr_supplier_materialprice b ON
                (b.i_supplier = a.i_supplier)
            WHERE
                a.f_status = 't'
                AND (a.e_supplier_name ILIKE '%$cari%'
                    OR a.i_supplier ILIKE '%$cari%')
                    AND a.id_company = '$this->id_company'
        ", FALSE);
    }

    public function budgeting($cari)
    {
        // Backup 2022-09-21
        /* return $this->db->query("SELECT
                a.id, a.i_document, to_char(a.d_document, 'DD FMMonth YYYY') AS d_document, to_char(to_date(b.periode, 'yyyymm'), 'FMMonth YYYY') as periode
            FROM
                tm_budgeting a
            INNER JOIN tm_forecast_produksi b on (a.id_referensi = b.id)
            WHERE
                a.i_status = '6' and a.i_status_rp = '6' and a.id not in ( select id_budgeting from tm_stb_sparepart where i_status not in ('5', '9', '4') and id_company = '$this->id_company' and id_budgeting is not null)
                AND (a.i_document ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
        ", FALSE); */
        return $this->db->query("SELECT DISTINCT a.id,
                a.i_document,
                to_char(a.d_document, 'DD FMMonth YYYY') AS d_document,
                to_char(to_date(b.periode, 'yyyymm'), 'FMMonth YYYY') AS periode
            FROM
                tm_budgeting a
            INNER JOIN tm_forecast_produksi b ON (a.id_referensi = b.id)
            INNER JOIN tm_budgeting_item_material c ON (c.id_document = a.id)
            INNER JOIN tr_material d ON (d.id = c.id_material)
            WHERE a.i_status = '6'
                AND a.i_status_rp = '6'
                AND a.id || d.i_material NOT IN (
                    SELECT
                        id_budgeting || i_material
                    FROM
                        tm_stb_sparepart a,
                        tm_stb_sparepart_item b
                    WHERE
                        a.id = b.id_document
                        AND i_status NOT IN ('5', '9', '4')
                            AND a.id_company = '$this->id_company'
                            AND id_budgeting IS NOT NULL
                )
                AND (a.i_document ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
                ORDER BY 2;
        ", FALSE);
    }

    public function get_list_referensi($cari='', $i_bagian)
    {
        $sql = <<<SQL
            SELECT DISTINCT a.id,
                a.i_document,
                to_char(a.d_document, 'DD FMMonth YYYY') AS d_document,
                to_char(to_date(e.periode, 'yyyymm'), 'FMMonth YYYY') AS periode
                /* b.id_material, b.n_budgeting, x.n_quantity_pp*/    
            FROM tm_budgeting_rp a
            INNER JOIN tm_budgeting_rp_item b ON (b.id_document = a.id)
            INNER JOIN tm_budgeting c ON c.id = a.id_referensi 
            INNER JOIN tm_forecast_produksi e ON e.id = c.id_referensi 
            INNER JOIN tr_material d ON (d.id = b.id_material)
            INNER JOIN (
                    SELECT b.i_kode_group_barang 
                    FROM tr_bagian a
                    INNER JOIN tr_type b ON b.i_type = a.i_type
                    WHERE a.i_bagian = '$i_bagian' AND a.id_company = $this->id_company
            ) g ON g.i_kode_group_barang = d.i_kode_group_barang 
            LEFT JOIN (
                    SELECT a.id_budgeting, c.id AS id_material, sum (b.n_quantity) n_quantity_pp
                    FROM tm_stb_sparepart a 
                    INNER JOIN tm_stb_sparepart_item b ON b.id_document = a.id
                    INNER JOIN tr_material c ON c.i_material = b.i_material AND c.id_company = a.id_company
                    WHERE a.id_company = $this->id_company 
                        AND a.i_status NOT IN ('5', '9', '4')
                        AND a.id_budgeting IS NOT NULL 
                    GROUP BY 1, 2
            ) x ON x.id_budgeting = b.id_document AND x.id_material = b.id_material
            WHERE a.i_status = '6'
                AND CONCAT(a.id, d.i_material) NOT IN (
                    SELECT CONCAT (id_budgeting, i_material)
                    FROM tm_stb_sparepart a, tm_stb_sparepart_item b
                    WHERE a.id = b.id_document
                        AND i_status NOT IN ('5', '9', '4')
                            AND a.id_company = '$this->id_company'
                            AND id_budgeting IS NOT NULL
                )
                AND (a.i_document ILIKE '%$cari%')
                AND a.id_company = '$this->id_company'
                AND ((b.n_budgeting - COALESCE(x.n_quantity_pp, 0)) > 0)
                ORDER BY 2
        SQL;

        return $this->db->query($sql, FALSE);
    }

  



    public function materialbudget($cari, $ikategori, $ijenis, $ibagian, $dpp)
    {
        $iperiode = date('Ym', strtotime($dpp));
        $kategori = "";
        $jenis    = "";
        if ($this->session->userdata('i_departement') != '4' || $this->session->userdata('i_departement') != '1') {
            if (($ikategori != '' || $ikategori != null) && $ikategori != 'all') {
                $kategori = "AND i_kode_kelompok = '$ikategori' ";
            } else {
                $kategori = "AND i_kode_kelompok 
                IN (SELECT
                        i_kode_kelompok
                    FROM
                        tr_bagian_kelompokbarang
                    WHERE
                        i_bagian = '$ibagian'
                        AND id_company = '" . $this->session->userdata('id_company') . "')";
            }

            if (($ijenis != '' || $ijenis != null) && $ijenis != 'all') {
                $jenis = "AND i_type_code = '$ijenis' ";
            } else {
                $jenis = "AND i_type_code 
                IN (SELECT
                        i_type_code
                    FROM
                        tr_item_type
                    WHERE
                        f_status = 't'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND i_kode_kelompok IN 
                            (SELECT
                                i_kode_kelompok
                            FROM
                                tr_bagian_kelompokbarang
                            WHERE
                                i_bagian = '$ibagian'
                                AND id_company = '" . $this->session->userdata('id_company') . "'))";
            }
        }
        return $this->db->query("
            SELECT DISTINCT 
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE e.e_satuan_name
                END AS e_satuan_name,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code
            FROM
                tr_material a
            INNER JOIN 
                tm_budgeting_item_material c ON
                (a.id = c.id_material)
            INNER JOIN tm_budgeting d ON
                (d.id = c.id_document)
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
            WHERE
                to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND (i_material ILIKE '%$cari%'
                    OR e_material_name ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "'
                AND d.i_status = '6'
                $kategori
                $jenis
            ORDER BY
                i_material
        ", FALSE);
    }

    /** Rubah 2021-11-24 */
    public function getmaterialbudgetold($imaterial, $dpp)
    {
        $iperiode = date('Ym', strtotime($dpp));
        return $this->db->query("
            SELECT DISTINCT 
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE e.e_satuan_name
                END AS e_satuan_name,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code,
                c.n_budgeting_sisa AS n_sisa
            FROM
                tr_material a
            INNER JOIN 
                tm_budgeting_item_material c ON
                (a.id = c.id_material)
            INNER JOIN tm_budgeting d ON
                (d.id = c.id_document)
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
            WHERE
                to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "'
                AND d.i_status = '6'
                AND i_material = '$imaterial'

            /* SELECT
                i_material,
                e_material_name,
                i_kode_kelompok,
                e_satuan_name,
                a.i_satuan_code,
                c.n_budgeting_sisa AS n_sisa
            FROM
                tr_material a,
                tr_satuan b,
                tm_budgeting_item_material c,
                tm_budgeting d
            WHERE
                a.i_satuan_code = b.i_satuan_code
                AND a.id = c.id_material
                AND c.id_document = d.id
                AND to_char(d.d_document, 'YYYYmm') = '$iperiode'
                AND a.f_status = 't'
                AND i_material = '$imaterial'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
                AND b.id_company = '" . $this->session->userdata('id_company') . "' */
        ", FALSE);
    }

    public function get_list_referensi_detail($i_budgeting, $i_bagian)
    {
        $sql = <<<SQL
            SELECT DISTINCT 
                    i_material,
                    e_material_name,
                    i_kode_kelompok,
                    CASE
                        WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                        ELSE e.e_satuan_name
                    END AS e_satuan_name,
                    CASE
                        WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                        ELSE c.i_satuan_code_konversi
                    END AS i_satuan_code,
                    /*c.n_budgeting_sisa AS n_sisa,*/
                    (c.n_budgeting - COALESCE(x.n_quantity_pp, 0)) AS n_sisa,
                    CASE WHEN (c.e_remark ISNULL OR c.e_remark = '' OR c.e_remark = 'null') THEN '' ELSE c.e_remark END AS e_remark,
                    c.id_supplier, COALESCE (c.v_price / (((c.n_ppn * 100)+100)/100),0) as v_price, COALESCE (c.v_price_adj / (((c.n_ppn * 100)+100)/100),0) as v_price_adj,
                    f.i_supplier, f.e_supplier_name,
                    c.v_price_include,
                    c.v_price_exclude
                FROM tr_material a
                INNER JOIN tm_budgeting_rp_item c ON a.id = c.id_material
                INNER JOIN tm_budgeting_rp d ON d.id = c.id_document
                INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND a.id_company = b.id_company
                LEFT JOIN tr_satuan e ON e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company
                LEFT JOIN tr_supplier f ON (c.id_supplier = f.id)
                LEFT JOIN (
                        SELECT a.id_budgeting, c.id AS id_material, sum (b.n_quantity) n_quantity_pp
                        FROM tm_stb_sparepart a 
                        INNER JOIN tm_stb_sparepart_item b ON b.id_document = a.id
                        INNER JOIN tr_material c ON c.i_material = b.i_material AND c.id_company = a.id_company
                        WHERE a.id_company = $this->id_company 
                            AND a.i_status NOT IN ('5', '9', '4')
                            AND a.id_budgeting IS NOT NULL 
                        GROUP BY 1, 2
                ) x ON x.id_budgeting = d.id AND x.id_material = c.id_material
                WHERE d.id = $i_budgeting
                    AND a.i_kode_group_barang IN (
                        SELECT i_kode_group_barang 
                        FROM tr_type 
                        WHERE i_type IN (
                            SELECT i_type 
                            FROM tr_bagian 
                            WHERE i_bagian = '$i_bagian' 
                            AND id_company = '$this->id_company'
                        )
                    )
                    AND CONCAT (d.id, a.i_material) NOT IN (
                        SELECT CONCAT (id_budgeting, i_material)
                        FROM tm_stb_sparepart a, tm_stb_sparepart_item b
                        WHERE a.id = b.id_document
                            AND i_status NOT IN ('5', '9', '4') AND a.id_company = '$this->id_company'
                            AND id_budgeting IS NOT NULL
                    )
                    AND ((c.n_budgeting - COALESCE(x.n_quantity_pp, 0)) > 0)
        SQL;
        
        return $this->db->query($sql, FALSE);
    }

    public function getmaterialbudget($i_budgeting, $i_bagian)
    {
        return $this->db->query("SELECT DISTINCT 
                i_material,
                e_material_name,
                i_kode_kelompok,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.e_satuan_name
                    ELSE e.e_satuan_name
                END AS e_satuan_name,
                CASE
                    WHEN c.i_satuan_code_konversi ISNULL THEN b.i_satuan_code
                    ELSE c.i_satuan_code_konversi
                END AS i_satuan_code,
                c.n_budgeting_sisa AS n_sisa,
                CASE WHEN (c.e_remark ISNULL OR c.e_remark = '' OR c.e_remark = 'null') THEN '' ELSE c.e_remark END AS e_remark,
                c.id_supplier, COALESCE (c.v_price / (((c.n_ppn * 100)+100)/100),0) as v_price, COALESCE (c.v_price_adj / (((c.n_ppn * 100)+100)/100),0) as v_price_adj,
                f.i_supplier, f.e_supplier_name
            FROM
                tr_material a
            INNER JOIN 
                tm_budgeting_item_material c ON
                (a.id = c.id_material)
            INNER JOIN tm_budgeting d ON
                (d.id = c.id_document)
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_satuan e ON
                (e.i_satuan_code = c.i_satuan_code_konversi AND c.id_company = e.id_company)
            LEFT JOIN tr_supplier f ON (c.id_supplier = f.id)
            WHERE
                d.id = $i_budgeting
                AND a.i_kode_group_barang IN (
                    SELECT i_kode_group_barang 
                    FROM tr_type 
                    WHERE i_type IN (
                        SELECT i_type 
                        FROM tr_bagian 
                        WHERE i_bagian = '$i_bagian' 
                        AND id_company = '$this->id_company'
                    )
                )
                AND d.id || a.i_material NOT IN (
                    SELECT
                        id_budgeting || i_material
                    FROM
                        tm_stb_sparepart a,
                        tm_stb_sparepart_item b
                    WHERE
                        a.id = b.id_document
                        AND i_status NOT IN ('5', '9', '4')
                            AND a.id_company = '$this->id_company'
                            AND id_budgeting IS NOT NULL
                )
        ", FALSE);
    }

    public function getmaterialprice($i_supplier, $i_material, $d_document)
    {
        return $this->db->query("SELECT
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
                AND b.id = '$i_supplier'
                AND d_akhir ISNULL
        ", FALSE);
    }

   

    

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				from tm_stb_sparepart a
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
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stb_sparepart');", FALSE);
            }
        }
        /* if ($istatus=='6') {
            $query = $this->db->query("SELECT f_budgeting, d_document FROM tm_stb_sparepart WHERE id = '$id' ", FALSE);
            if ($query->num_rows()>0) {
                $budgeting = $query->row()->f_budgeting;
                $iperiode  = date('Ym', strtotime($query->row()->d_document));
                if ($budgeting=='t') {
                    $getitem = $this->db->query("SELECT i_material, n_quantity FROM tm_stb_sparepart_item WHERE id_document = '$id' ", FALSE);
                    if ($getitem->num_rows()>0) {
                        foreach ($getitem->result() as $key) {
                            $this->db->query("UPDATE
                                tm_budgeting_item_material x
                            SET
                                n_budgeting_sisa = n_budgeting_sisa - $key->n_quantity
                            FROM
                                tm_budgeting y,
                                tr_material z
                            WHERE
                                y.id = x.id_document
                                AND x.id_material = z.id
                                AND to_char(y.d_document, 'YYYYmm') = '$iperiode'
                                AND z.i_material = '$key->i_material' ", FALSE);
                        }
                    }
                }
                $data = array(
                    'i_status'  => $istatus,
                    'e_approve' => $this->session->userdata('username'),
                    'd_approve' => date('Y-m-d'),
                );
            }else{
                $data = array(
                    'i_status'  => $istatus,
                    'e_approve' => $this->session->userdata('username'),
                    'd_approve' => date('Y-m-d'),
                );
            }
        } */ else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stb_sparepart', $data);
    }

    

    public function datadetail1($id)
    {
        return $this->db->query("SELECT a.*, b.e_material_name, c.e_satuan_name, d.i_supplier, d.e_supplier_name
            FROM tm_stb_sparepart_item a
            INNER JOIN tr_material b ON b.i_material = a.i_material AND a.id_company = b.id_company
            INNER JOIN tr_satuan c ON c.i_satuan_code = a.i_satuan_code AND a.id_company = c.id_company
            left JOIN tr_supplier d ON d.id = a.id_supplier AND a.id_company = d.id_company
            WHERE a.id_document = '$id'
            AND b.i_kode_group_barang = CASE
                WHEN (
                SELECT
                    i_kode_group_barang
                FROM
                    tr_type
                WHERE
                    i_departement = '$this->i_departement') ISNULL THEN b.i_kode_group_barang
                ELSE (
                SELECT
                    i_kode_group_barang
                FROM
                    tr_type
                WHERE
                    i_departement = '$this->i_departement')
            END
            ORDER BY b.e_material_name
        ");
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function get_data_export_header($id)
    {
        $this->db->select("b.e_bagian_name, a.d_document, a.i_document, CASE WHEN f_budgeting = TRUE THEN 'Budgeting' ELSE 'Out of Budget' END budgeting");
        $this->db->from("tm_stb_sparepart a");
        $this->db->join("tr_bagian b","b.i_bagian = a.i_bagian AND a.id_company = b.id_company","inner");
        $this->db->where("a.id", $id);
        return $this->db->get();
    }

    public function get_data_export_item($id)
    {
        $this->db->select("
            a.i_material, upper(trim(b.e_material_name)) e_material_name, 
            upper(trim(c.e_satuan_name)) e_satuan_name, a.n_quantity, 
            CASE WHEN a.e_remark = 'null' OR a.e_remark = '' THEN NULL ELSE a.e_remark END e_remark
        ");
        $this->db->from("tm_stb_sparepart_item a");
        $this->db->join("tr_material b","(b.i_material  = a.i_material AND a.id_company  = b.id_company)","inner");
        $this->db->join("tr_satuan c","(c.i_satuan_code = a.i_satuan_code AND a.id_company = c.id_company)","inner");
        $this->db->where("a.id_document", $id);
        $this->db->order_by(1);
        return $this->db->get();
    }

    public function get_supplier_material_price($id_supplier, $i_material)
    {
        $sql = <<<SQL
            SELECT b.i_type_pajak, COALESCE(c.n_ppn, 11) n_ppn, a.* 
            FROM tr_supplier_materialprice a
            INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company 
            INNER JOIN public.tr_tax_amount c ON a.d_berlaku BETWEEN c.d_start AND c.d_finish 
            WHERE b.id = $id_supplier AND a.i_material = '$i_material' 
            ORDER BY a.d_berlaku DESC LIMIT 1;
        SQL;

        return $this->db->query($sql);
    }

    public function get_update_item_v_price_include_exclude()
    {
        $sql = <<<SQL
            SELECT * FROM tm_stb_sparepart_item 
            WHERE id_supplier IS NOT NULL 
                AND (v_price_include IS NULL AND v_price_exclude IS NULL)
        SQL;
        return $this->db->query($sql);
    }

    public function update_item_v_price_include_exclude($id, $v_price_include, $v_price_exclude)
    {
        $sql = <<<SQL
            UPDATE tm_stb_sparepart_item SET v_price_include=$v_price_include, v_price_exclude=$v_price_exclude WHERE id = $id
        SQL;
        return $this->db->query($sql);
    }

    public function get_all_budgeting_referensi_not_null()
    {
        $sql = <<<SQL
                SELECT a.id, a.id_budgeting, c.id AS id_budgeting_rp 
                FROM tm_stb_sparepart a
                INNER JOIN tm_budgeting b ON b.id = a.id_budgeting 
                INNER JOIN tm_budgeting_rp c ON c.id_referensi = b.id
                WHERE a.id_budgeting IS NOT NULL 
        SQL;
        return $this->db->query($sql);
    }

    public function update_referensi_from_budgeting_rp($id, $id_budgeting_rp)
    {
        $data = [
            'id_budgeting' => $id_budgeting_rp, 
        ];
        $this->db->where('id', $id);
        $this->db->update('tm_stb_sparepart', $data);
    }

    public function data_list_approval($folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter());
        $sql = <<<SQL
            SELECT a.id AS no, a.id, b.e_bagian_name, a.i_document, a.d_document, a.d_batas_pengiriman, a.e_remark
            FROM tm_stb_sparepart a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN public.tr_menu_approve e ON (
                    e.i_menu = '$this->i_menu' 
                    AND (e.i_level = '$this->i_level')
                    AND e.n_urut = a.i_approve_urutan 
                )
            WHERE a.id_company = $this->id_company AND a.i_status = '2' ORDER BY 1 DESC
        SQL;

        $datatables->query($sql);

        // $datatables->edit("v_price", function ($data) {
        //     return "Rp.".formatRoundOrInt($data["v_price"]);
        // });

        $datatables->add("action", function ($data) {
            $id = $data["id"];
            $data = "";
            $data .="<label class=\"custom-control custom-checkbox\">
                <input type='checkbox' data-id='$id' class='custom-control-input form-control cekbok'>
                <span class=\"custom-control-indicator\"></span><span class=\"custom-control-description\"></span>";
            return $data;
        });
        $datatables->hide("id");
        return $datatables->generate();
    }

}
/* End of file Mmaster.php */