<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    private $KODE_RAW_MATERIAL = 'GRB0001';
    private $E_TYPE_GREY = 'GREY';
    private $E_KELOMPOK_KAIN = 'KAIN';

    public function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        /*$datatables->query(
            "WITH pp AS (
                SELECT DISTINCT i_material, id_company
                FROM tm_pp_item
                WHERE id_company = '$idcompany'
            ), budgeting AS (
                SELECT DISTINCT id_material AS id_material
                FROM tm_budgeting_item_material
                WHERE id_company = '$idcompany'
            )
            SELECT
                a.id as no,
                a.id,
                a.i_material,
                a.e_material_name,
                a.i_satuan_code,
                c.e_satuan_name,
                a.i_type_code,
                b.e_type_name,
                a.i_kode_kelompok,
                e.e_nama_kelompok,
                a.i_kode_group_barang,
                g.e_nama_group_barang,
                a.i_supplier,
                f.e_supplier_name,
                to_char(a.d_entry,'dd-mm-yyyy') AS d_register,
                a.id_company,
                case when coalesce(p.i_material, bb.id_material::varchar) is not null then 'Sudah' else 'Belum' end as status_transaksi,
                case when a.f_status = TRUE then 'Aktif' else 'Tidak Aktif' end as status,
                '$i_menu' as i_menu,
                '$folder' as folder,
                a.d_entry, a.d_update
                FROM tr_material a
                JOIN tr_item_type b ON a.i_type_code = b.i_type_code AND a.id_company = b.id_company
                JOIN tr_satuan c ON a.i_satuan_code = c.i_satuan_code AND a.id_company = c.id_company
                JOIN tr_kelompok_barang e ON a.i_kode_kelompok = e.i_kode_kelompok AND a.id_company = e.id_company
                LEFT JOIN tr_supplier f ON a.i_supplier = f.i_supplier AND a.id_company = f.id_company
                JOIN tr_group_barang g ON a.i_kode_group_barang = g.i_kode_group_barang AND a.id_company = g.id_company
                LEFT JOIN pp p ON (p.i_material = a.i_material AND p.id_company = a.id_company)
                LEFT JOIN budgeting bb ON (bb.id_material = a.id)
                WHERE
                a.id_company = '$idcompany'
                order by a.d_entry desc nulls last, a.d_update desc nulls last", false);*/

        $datatables->query(
            "SELECT
                a.id as no,
                a.id,
                a.i_material,
                a.e_material_name,
                a.i_satuan_code,
                c.e_satuan_name,
                a.i_type_code,
                b.e_type_name,
                a.i_kode_kelompok,
                e.e_nama_kelompok,
                a.i_kode_group_barang,
                g.e_nama_group_barang,
                a.i_supplier,
                f.e_supplier_name,
                to_char(a.d_entry,'dd-mm-yyyy') AS d_register,
                a.id_company,
                case when a.f_status = TRUE then 'Aktif' else 'Tidak Aktif' end as status,
                '$i_menu' as i_menu,
                '$folder' as folder,
                a.d_entry, a.d_update
            FROM tr_material a
            JOIN tr_item_type b ON a.i_type_code = b.i_type_code AND a.id_company = b.id_company
            JOIN tr_satuan c ON a.i_satuan_code = c.i_satuan_code AND a.id_company = c.id_company
            JOIN tr_kelompok_barang e ON a.i_kode_kelompok = e.i_kode_kelompok AND a.id_company = e.id_company
            LEFT JOIN tr_supplier f ON a.i_supplier = f.i_supplier AND a.id_company = f.id_company
            JOIN tr_group_barang g ON a.i_kode_group_barang = g.i_kode_group_barang AND a.id_company = g.id_company
            WHERE
            a.id_company = '$idcompany'
            order by a.d_entry desc nulls last, a.d_update desc nulls last",
            false
        );

        /* $datatables->edit('status_transaksi', function ($data) {
            $status = $data['status_transaksi'];
            $color = ($status == 'Sudah') ? 'info' : 'inverse';
            return '<span class="label label-'.$color.' label-rouded">'.$status.'</span>';
        }); */

        $datatables->edit(
            'status',
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $status     = $data['status'];
                if ($status == 'Aktif') {
                    $warna = 'success';
                } else {
                    $warna = 'danger';
                }
                $data    = '';
                if (check_role($id_menu, 3)) {
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                } else {
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                }
                return $data;
            }
        );

        $datatables->edit('e_supplier_name', function ($data) {
            $i_supplier = $data['i_supplier'];
            $e_supplier_name = $data['e_supplier_name'];
            return "$i_supplier - $e_supplier_name";
        });

        $datatables->add('action', function ($data) {
            $id         = trim($data['id']);
            $igroup     = trim($data['i_kode_group_barang']);
            $ikategori  = trim($data['i_kode_kelompok']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            // $status_transaksi = $data['status_transaksi'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$igroup/$ikategori/\",\"#main\"); return false;'><i class='ti-eye fa-2x text-success'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/$igroup/$ikategori/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x ml-3'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id_company');
        $datatables->hide('id');
        $datatables->hide('i_kode_group_barang');
        $datatables->hide('i_kode_kelompok');
        $datatables->hide('i_type_code');
        $datatables->hide('i_satuan_code');
        $datatables->hide('i_supplier');
        $datatables->hide('d_entry');
        $datatables->hide('d_update');

        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_material');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_material', $data);
    }

    /*public function getkelompokbarang($typecode){
        return $this->db->query("
                                SELECT
                                    a.i_type_code,
                                    a.e_type_name,
                                    a.i_kode_kelompok,
                                    b.e_nama_kelompok AS e_kategori,
                                    a.i_kode_group_barang,
                                    c.e_nama_group_barang
                                FROM
                                    tr_item_type a
                                    LEFT JOIN tr_kelompok_barang b
                                    ON (a.i_kode_kelompok = b.i_kode_kelompok)
                                    LEFT JOIN tr_group_barang c
                                    ON (a.i_kode_group_barang = c.i_kode_group_barang)
                                WHERE
                                    a.i_type_code = '$typecode'
                                ORDER BY
                                    e_nama_kelompok
                                ", FALSE);
    }

    /*public function getjenisbarang(){
        $idcompany      = $this->session->userdata('id_company');
        $idepartement   = $this->session->userdata('i_departement');
        return $this->db->query("SELECT DISTINCT
                                    a.i_departement,
                                    b.i_bagian,
                                    c.i_kode_kelompok,
                                    d.e_nama_kelompok,
                                    d.i_kode_group_barang,
                                    e.e_nama_group_barang,
                                    f.i_type_code,
                                    f.e_type_name
                                FROM
                                    tr_type a
                                    LEFT JOIN
                                        tr_bagian b
                                        ON (a.i_type = b.i_type and a.id_company=b.id_company)
                                    LEFT JOIN
                                        tr_bagian_kelompokbarang c
                                        ON (b.i_bagian = c.i_bagian and a.id_company=c.id_company)
                                    LEFT JOIN
                                        tr_kelompok_barang d
                                        ON (c.i_kode_kelompok = d.i_kode_kelompok and a.id_company=d.id_company)
                                    LEFT JOIN
                                        tr_group_barang e
                                        ON (d.i_kode_group_barang = e.i_kode_group_barang and a.id_company=e.id_company)
                                    LEFT JOIN
                                        tr_item_type f
                                        ON (d.i_kode_kelompok = f.i_kode_kelompok AND d.i_kode_group_barang = f.i_kode_group_barang AND e.i_kode_group_barang = f.i_kode_group_barang and a.id_company=f.id_company)
                                WHERE
                                    a.i_departement = '$idepartement' and a.id_company='$idcompany'", FALSE);
        return $this->db->query("SELECT * FROM tr_item_type WHERE  id_company= '$idcompany' or i_kode_group_barang='GRB0001' or i_kode_group_barang='GRB0004' or i_kode_group_barang='GRB0005' ORDER BY e_type_name", FALSE)->result();
    }*/

    public function getgroup($cari, $idcompany)
    {
        $cari = strtoupper($this->input->get('q'));
        return $this->db->query("
            SELECT
                DISTINCT i_kode_group_barang,
                e_nama_group_barang
            FROM
                tr_group_barang
            WHERE
                i_kode_group_barang in ('GRB0001', 'GRB0003', 'GRB0004', 'GRB0005', 'GRB0006', 'GRB0007', 'GRB0008')
                AND id_company = '$idcompany'
                AND f_status = 't'
                AND (i_kode_group_barang ILIKE '%$cari%'
                OR e_nama_group_barang ILIKE '%$cari%')
        ", FALSE);
    }

    public function getkategori($cari, $igroup, $idcompany)
    {
        return $this->db->query("
            SELECT
                i_kode_kelompok,
                e_nama_kelompok
            FROM
                tr_kelompok_barang
            WHERE
                f_status = 't'
                AND i_kode_group_barang = '$igroup'
                AND id_company = '$idcompany'
                AND (i_kode_kelompok ILIKE '%$cari%'
                OR e_nama_kelompok ILIKE '%$cari%')
            ORDER BY
                e_nama_kelompok
        ", FALSE);
    }

    public function getjenis($cari, $ikategori, $idcompany)
    {
        return $this->db->query("
            SELECT
                i_type_code,
                e_type_name
            FROM
                tr_item_type
            WHERE
            f_status = 't' and
                i_kode_kelompok = '$ikategori'
                AND id_company = '$idcompany'
                AND (i_type_code ILIKE '%$cari%'
                OR e_type_name ILIKE '%$cari%')
            ORDER BY
                e_type_name
        ", FALSE);
    }

    public function style($cari, $idcompany, $ibrand = null)
    {
        if ($ibrand != null) {
            $sql = <<<SQL
                SELECT a.i_style, a.e_style_name
                FROM tr_style a
                INNER JOIN tr_brand b on b.id = a.id_brand
                WHERE a.f_status = 't'
                    AND b.i_brand = '$ibrand'
                    AND a.id_company = '$idcompany' AND (a.i_style like '%$cari%' or a.e_style_name like '%$cari%')
                    ORDER BY a.e_style_name
            SQL;
            return $this->db->query($sql, FALSE);
        }

        return $this->db->query("SELECT i_style, e_style_name FROM tr_style WHERE f_status = 't' AND id_company = '$idcompany' AND (i_style like '%$cari%' or e_style_name like '%$cari%') ORDER BY e_style_name", FALSE);
    }

    public function brand($cari, $idcompany)
    {
        return $this->db->query("SELECT i_brand, e_brand_name FROM tr_brand WHERE f_status = 't' AND id_company = '$idcompany' AND (i_brand like '%$cari%' or e_brand_name like '%$cari%') ORDER BY e_brand_name", FALSE);
    }

    public function satuan($cari, $idcompany)
    {
        return $this->db->query("SELECT i_satuan_code, initcap(e_satuan_name) AS e_satuan_name FROM tr_satuan WHERE f_status = 't' AND id_company = '$idcompany' AND (i_satuan_code ILIKE '%$cari%' or e_satuan_name ILIKE '%$cari%') ORDER BY e_satuan_name", FALSE);
    }

    public function get_satuan_konversi($cari, $idcompany, $isatuanmaterial)
    {
        return $this->db->query("SELECT i_satuan_code, initcap(e_satuan_name) AS e_satuan_name FROM tr_satuan WHERE f_status = 't' AND id_company = '$idcompany' AND i_satuan_code <> '$isatuanmaterial' AND (i_satuan_code ILIKE '%$cari%' or e_satuan_name ILIKE '%$cari%') ORDER BY e_satuan_name", FALSE);
    }

    public function statusproduksi($cari)
    {
        return $this->db->query("SELECT i_status_produksi, e_status_produksi FROM tr_status_produksi WHERE (i_status_produksi like '%$cari%' or e_status_produksi like '%$cari%') ORDER BY e_status_produksi", FALSE);
    }

    public function supplier($cari, $idcompany)
    {
        return $this->db->query(
            "
                                SELECT distinct
                                    i_supplier,
                                    e_supplier_name
                                FROM
                                    tr_supplier
                                WHERE
                                    f_status = 't'
                                AND
                                    id_company = '$idcompany'
                                AND
                                    (i_supplier ilike '%$cari%' or e_supplier_name ilike '%$cari%')
                                ORDER BY e_supplier_name",
            FALSE
        );
        return $this->db->get();
    }

    public function divisi($cari, $idcompany)
    {
        return $this->db->query("SELECT id, i_kode_divisi, e_nama_divisi FROM tr_divisi WHERE id_company = '$idcompany' AND (i_kode_divisi like '%$cari%' or e_nama_divisi like '%$cari%') ORDER BY e_nama_divisi", FALSE);
    }

    public function cekgudang($username, $idcompany)
    {
        return $this->db->query("SELECT i_bagian, e_bagian_name FROM tr_bagian WHERE f_status = 't'", FALSE)->resutl();
    }

    public function get_databarang()
    {
        return $this->db->query("SELECT * FROM tr_material WHERE f_status = 't'", FALSE)->result();
    }

    public function cek_data($id, $idcompany)
    {
        return $this->db->query("
                                SELECT
                                    a.*,
                                    to_char(a.d_entry,'dd-mm-yyyy') as d_register,
                                    b.e_type_name,
                                    c.e_nama_kelompok,
                                    d.e_satuan_name as e_satuan_barang,
                                    e.e_satuan_name as e_satuan_berat,
                                    f.e_satuan_name as e_satuan_ukuran,
                                    g.e_brand_name,
                                    h.e_style_name,
                                    i.e_status_produksi,
                                    j.e_nama_group_barang,
                                    k.e_supplier_name,
                                    a.i_divisi,
                                    l.e_nama_divisi,
                                    m.id AS id_product_base,
                                    n.i_material AS i_material_parent,
                                    a.i_satuan_code_tekstil, o.e_satuan_name AS e_satuan_name_tekstil,
                                    p.i_supplier AS i_supplier_makloon_default,
                                    p.e_supplier_name AS e_supplier_name_makloon_default,
                                    q.e_type_makloon_name
                                FROM
                                    tr_material a
                                    LEFT JOIN tr_item_type b
                                    ON (a.i_type_code = b.i_type_code AND a.id_company = b.id_company)
                                    LEFT JOIN tr_kelompok_barang c
                                    ON (a.i_kode_kelompok = c.i_kode_kelompok AND a.id_company = c.id_company)
                                    LEFT JOIN tr_satuan d
                                    ON (a.i_satuan_code = d.i_satuan_code AND a.id_company = d.id_company)
                                    LEFT JOIN tr_satuan e
                                    ON (a.i_satuan_berat = e.i_satuan_code AND a.id_company = e.id_company)
                                    LEFT JOIN tr_satuan f
                                    ON (a.i_satuan_ukuran = f.i_satuan_code AND a.id_company = f.id_company)
                                    LEFT JOIN tr_brand g
                                    ON (a.i_brand = g.i_brand AND a.id_company = g.id_company)
                                    LEFT JOIN tr_style h
                                    ON (a.i_style = h.i_style AND a.id_company = h.id_company)
                                    LEFT JOIN tr_status_produksi i
                                    ON (a.i_status_produksi = i.i_status_produksi)
                                    LEFT JOIN tr_group_barang j
                                    ON (a.i_kode_group_barang = j.i_kode_group_barang AND a.id_company = j.id_company)
                                    LEFT JOIN tr_supplier k
                                    ON (a.i_supplier = k.i_supplier AND a.id_company = k.id_company)
                                    LEFT JOIN tr_divisi l
                                    ON (a.i_divisi = l.i_kode_divisi AND a.id_company = l.id_company)
                                    LEFT JOIN tr_product_base m ON m.id_material_jual = a.id
                                    LEFT JOIN tr_material n ON n.id = a.id_parent
                                    LEFT JOIN tr_satuan o ON o.i_satuan_code = a.i_satuan_code_tekstil AND o.id_company = a.id_company
                                    LEFT JOIN tr_supplier p ON p.id = a.id_supplier_makloon_default
                                    LEFT JOIN tr_type_makloon q ON Q.id = a.id_type_makloon_default
                                WHERE
                                    a.id = '$id'
                                AND
                                    a.id_company = '$idcompany'
                                ORDER BY
                                    a.i_material,
                                    a.e_material_name
                                ", FALSE);
    }

    public function cek_data_detail($id, $idcompany, $view = null)
    {
        $where_i_satuan_code = '';
        if ($view == null) {
            $where_i_satuan_code = "and c.i_satuan_code <> a.i_satuan_code_konversi";
        }

        return $this->db->query("SELECT
                a.*,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material_konversi a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code_konversi
                    AND a.id_company = b.id_company)
            INNER JOIN tr_material c ON c.id = a.id_material and c.id_company = a.id_company
            WHERE
                a.id_material = '$id' $where_i_satuan_code
            ORDER BY
                a.id", FALSE);
    }

    public function cek_data_detail_tekstil($id, $idcompany, $view = null)
    {
        $where_i_satuan_code = '';
        if ($view == null) {
            $where_i_satuan_code = "and c.i_satuan_code <> a.i_satuan_code_konversi";
        }

        return $this->db->query("SELECT
                a.*,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material_konversi_tekstil a
            INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code_konversi AND a.id_company = b.id_company
            INNER JOIN tr_material c ON c.id = a.id_material and c.id_company = a.id_company
            WHERE
                a.id_material = '$id' $where_i_satuan_code
            ORDER BY
                a.id", FALSE);
    }

    public function cek_data_detail_bisbisan($id, $idcompany)
    {
        return $this->db->query("
            SELECT a.id, a.id_jenis_potong, a.id_material, a.e_material_name,
            a.n_bisbisan , a.v_lebar_kain_awal, b.n_hilang_lebar, v_lebar_kain_akhir , v_jumlah_roll,
            b.n_tambah_panjang , n_panjang_bis, v_panjang_bis , b.e_jenis_potong
            from tr_material_bisbisan a
            inner join tr_jenis_potong b on (a.id_jenis_potong = b.id)
            where a.id_material  = '$id' and a.f_status = 't' and a.id_company = '$idcompany'
        ", FALSE);
    }

    public function cekkode($kode, $idcompany)
    {
        return $this->db->query("SELECT i_material FROM tr_material WHERE i_material ='$kode' AND id_company = '$idcompany'", FALSE);
    }

    public function getkode($ijenisbrg)
    {
        $this->db->select("
                                  max(i_material) AS i_material
                                FROM
                                  tr_material
                                WHERE
                                  i_type_code = '$ijenisbrg'
                                AND
                                  id_company = '" . $this->session->userdata('id_company') . "'
                                ORDER BY i_material
                                DESC LIMIT 1
                            ", FALSE);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $kuy   = $query->row();
            $i_material = $kuy->i_material;
        } else {
            $i_material = '';
        }
        return $i_material;
    }

    public function insert(
        $ikodebrg,
        $ijenisbrg,
        $isatuan,
        $enamabrg,
        $edeskripsi,
        $ikelompok,
        $isupplier,
        $npanjang,
        $nlebar,
        $ntinggi,
        $nberat,
        $isatuanberat,
        $isatuanukuran,
        $igroupbrg,
        $ibrand,
        $istyle,
        $istatusproduksi,
        $dateregister,
        $f_barcode_roll = null,
        $f_jual = null,
        $f_bahan_mentah = false,
        $bahan,
        $hasil,
        $f_usage_sparepart = false,
        $id_material_raw = [],
        $i_satuan_code_tekstil = '',
        $v_standard_price = 0,
        $f_bikin_sendiri = 'f',
        $n_toleransi_bs = 0,
        $id_supplier_makloon_default = null,
        $id_type_makloon_default = null
    ) {
        $idcompany  = $this->session->userdata('id_company');

        $query = $this->db->query("SELECT max(id)+1 AS id FROM tr_material", TRUE);
        if ($query->num_rows() > 0) {
            $id = $query->row()->id;
            if ($id == null) {
                $id = 1;
            } else {
                $id = $id;
            }
        } else {
            $id = 1;
        }

        /** check null */
        if ($istatusproduksi == '') {
            $istatusproduksi = null;
        }

        $data = array(
            'id'                    => $id,
            'i_material'            => $ikodebrg,
            'e_material_name'       => $enamabrg,
            'i_supplier'            => $isupplier,
            'i_type_code'           => $ijenisbrg,
            'i_kode_kelompok'       => $ikelompok,
            'i_satuan_code'         => $isatuan,
            'i_kode_group_barang'   => $igroupbrg,
            'n_panjang'             => $npanjang,
            'n_lebar'               => $nlebar,
            'n_tinggi'              => $ntinggi,
            'n_berat'               => $nberat,
            'i_satuan_berat'        => $isatuanberat,
            'i_satuan_ukuran'       => $isatuanukuran,
            'i_brand'               => $ibrand,
            'i_style'               => $istyle,
            'i_status_produksi'     => $istatusproduksi,
            //   'i_divisi'              => $idivisi,
            'e_remark'              => $edeskripsi,
            'id_company'            => $idcompany,
            //  'd_entry'               => $dateregister,
            'f_jual' => $f_jual,
            'f_bahan_mentah' => $f_bahan_mentah,
            'f_bahan_barcode' => $bahan,
            'f_hasil_barcode' => $hasil,
            'f_usage_sparepart' => $f_usage_sparepart,
            'f_barcode_roll' => $f_barcode_roll,
            'f_bikin_sendiri' => $f_bikin_sendiri,
            'n_toleransi_bs' => $n_toleransi_bs,
        );

        if (!empty($id_material_raw)) {
            $data['id_material_raw'] = "{" . join(',', $id_material_raw) . "}";
        }

        if ($i_satuan_code_tekstil != '') {
            $data['i_satuan_code_tekstil'] = $i_satuan_code_tekstil;
        }

        if ($v_standard_price > 0) {
            $data['v_standard_price'] = $v_standard_price;
        }

        if ($id_supplier_makloon_default != null) {
            $data['id_supplier_makloon_default'] = $id_supplier_makloon_default;
        }

        if ($id_type_makloon_default != null) {
            $data['id_type_makloon_default'] = $id_type_makloon_default;
        }

        // $this->db->insert('tr_material', $data);
        /** insert on conflict */
        $columns = implode(", ", array_keys($data));
        $values  = implode(", ", array_map(function ($v) {
            return "'" . addslashes($v) . "'";
        }, array_values($data)));
        $sql = <<<SQL
            INSERT INTO tr_material ($columns) VALUES ($values) ON CONFLICT (i_material, id_company) DO NOTHING
        SQL;
        $this->db->query($sql);

        $return_id_material = $data['id'];

        $jml = $this->input->post('jml');
        if ($jml > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                $table = array(
                    'id_company'             => $idcompany,
                    'id_material'            => $id,
                    'e_operator'             => $this->input->post('eperator' . $i, TRUE),
                    'n_faktor'               => $this->input->post('faktor' . $i, TRUE),
                    'i_satuan_code_konversi' => $this->input->post('isatuankonversi' . $i, TRUE),
                    'f_default'              => $this->input->post('default' . $i, TRUE),
                    'f_default_penjualan' => $this->input->post('default_penjualan' . $i, TRUE)
                );

                /** reset flag f_default tr_material konversi */
                if ($table['f_default'] == 't') {
                    $sql = <<<SQL
                        UPDATE tr_material_konversi SET f_default = FALSE WHERE id_material = $id;
                    SQL;
                    $this->db->query($sql);
                }

                $this->db->insert('tr_material_konversi', $table);
            }
        }

        $jml = $this->input->post('jml_tekstil');
        if ($jml > 0) {

            for ($i = 1; $i <= $jml; $i++) {
                $table = array(
                    'id_company'             => $idcompany,
                    'id_material'            => $id,
                    'e_operator'             => $this->input->post('eperator_tekstil' . $i, TRUE),
                    'n_faktor'               => $this->input->post('faktor_tekstil' . $i, TRUE),
                    'i_satuan_code_konversi' => $this->input->post('isatuankonversi_tekstil' . $i, TRUE),
                    'f_default'              => $this->input->post('default_tekstil' . $i, TRUE)
                );

                if ($table['f_default'] == 't') {
                    /** reset flag f_default tr_material konversi tekstil */
                    $sql = <<<SQL
                        UPDATE tr_material_konversi_tekstil SET f_default = FALSE WHERE id_material = $id;
                    SQL;
                    $this->db->query($sql);
                }

                $this->db->insert('tr_material_konversi_tekstil', $table);
            }
        }

        $jmlbis = $this->input->post('jmlbis');
        // $this->db->query("
        //    update tr_material_bisbisan set f_status = false WHERE id_material = '$id'
        // ", FALSE);
        if ($jmlbis > 0) {
            for ($i = 1; $i <= $jmlbis; $i++) {
                $n_bisbisan = $this->input->post('n_bisbisan' . $i, TRUE);
                $v_lebar_kain_awal = $this->input->post('v_lebar_kain_awal' . $i, TRUE);
                if ($n_bisbisan != '0' || $v_lebar_kain_awal != '0') {
                    // $id_jenis_potong = $this->input->post('id_jenis_potong'.$i,TRUE);
                    // $n_hilang_lebar         = $this->input->post('n_hilang_lebar'.$i,TRUE);
                    // $v_lebar_kain_akhir     = $this->input->post('v_lebar_kain_akhir'.$i,TRUE);
                    // $v_jumlah_roll          = $this->input->post('v_jumlah_roll'.$i,TRUE);
                    // $n_tambah_panjang       = $this->input->post('n_tambah_panjang'.$i,TRUE);
                    // $n_panjang_bis          = $this->input->post('n_panjang_bis'.$i,TRUE);
                    // $v_panjang_bis          = $this->input->post('v_panjang_bis'.$i,TRUE);

                    //  $this->db->query("
                    //    insert into tr_material_bisbisan(id_company, id_material, e_material_name, id_jenis_potong, n_bisbisan, v_lebar_kain_awal, n_hilang_lebar, v_lebar_kain_akhir, v_jumlah_roll, n_tambah_panjang, n_panjang_bis, v_panjang_bis)
                    //    values('$idcompany', '$id', '$enamabrg', '$id_jenis_potong', '$n_bisbisan', '$v_lebar_kain_awal', '$v_lebar_kain_akhir', '$v_jumlah_roll', '$n_tambah_panjang', '$n_panjang_bis', '$v_panjang_bis')
                    //    ON CONFLICT (id)
                    //    DO
                    //        UPDATE SET email
                    // ", FALSE);

                    $table = array(
                        'id_company'             => $idcompany,
                        'id_material'            => $id,
                        'e_material_name'        => $enamabrg,
                        'id_jenis_potong'        => $this->input->post('id_jenis_potong' . $i, TRUE),
                        'n_bisbisan'             => $n_bisbisan,
                        'v_lebar_kain_awal'      => $v_lebar_kain_awal,
                        'n_hilang_lebar'         => $this->input->post('n_hilang_lebar' . $i, TRUE),
                        'v_lebar_kain_akhir'     => $this->input->post('v_lebar_kain_akhir' . $i, TRUE),
                        'v_jumlah_roll'          => $this->input->post('v_jumlah_roll' . $i, TRUE),
                        'n_tambah_panjang'       => $this->input->post('n_tambah_panjang' . $i, TRUE),
                        'n_panjang_bis'          => $this->input->post('n_panjang_bis' . $i, TRUE),
                        'v_panjang_bis'          => $this->input->post('v_panjang_bis' . $i, TRUE)
                    );
                    $this->db->insert('tr_material_bisbisan', $table);
                }
            }
        }

        return $return_id_material;
    }

    public function get_dataheader()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
        a.id,
        a.i_material,
        a.e_material_name,
        a.i_satuan_code,
        c.e_satuan_name,
        a.i_type_code,
        b.e_type_name,
        a.i_kode_kelompok,
        e.e_nama_kelompok,
        a.i_kode_group_barang,
        g.e_nama_group_barang,
        a.i_supplier,
        f.e_supplier_name,
        to_char(a.d_entry,'dd-mm-yyyy') AS d_register,
        a.id_company,
        m.i_material AS i_material_grey,
        m.e_material_name AS e_material_grey_name
      FROM
        tr_material a
      JOIN tr_item_type b ON
        a.i_type_code = b.i_type_code AND a.id_company = b.id_company
      JOIN tr_satuan c ON
        a.i_satuan_code = c.i_satuan_code AND a.id_company = c.id_company
      JOIN tr_kelompok_barang e ON
        a.i_kode_kelompok = e.i_kode_kelompok AND a.id_company = e.id_company
      LEFT JOIN tr_supplier f ON
        a.i_supplier = f.i_supplier AND a.id_company = f.id_company
      JOIN tr_group_barang g ON
        a.i_kode_group_barang = g.i_kode_group_barang AND a.id_company = g.id_company
    LEFT JOIN tr_material m ON m.id = any(a.id_material_raw)
      WHERE
        a.f_status = 't' AND
        a.id_company = '$idcompany'
      order by a.d_entry desc nulls last, a.d_update desc nulls last, a.i_material, a.e_material_name");
    }

    public function get_datadetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.*,
                c.i_material,
                c.e_material_name,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material_konversi a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code_konversi
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material)
            WHERE
                a.id_material IN ('$id')
            ORDER BY
                c.i_material, c.e_material_name", FALSE);
    }

    public function get_datamaterial($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT
                a.i_material,
                a.e_material_name,
                c.e_operator,
                c.n_faktor,
                initcap(c.e_satuan_name) AS e_satuan_name_konversi,
                c.f_default,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN (SELECT
                a.id_material,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi,
                a.f_default,
                b.e_satuan_name
                FROM tr_material_konversi a
                LEFT JOIN tr_satuan b
                ON (a.i_satuan_code_konversi = i_satuan_code AND a.id_company = b.id_company)) C
            ON (c.id_material = a.id)
            WHERE
                a.id IN ('$id')
                AND c.e_operator IS NOT NULL
            ORDER BY
                a.i_material, a.e_material_name", FALSE);
    }

    public function get_databisbisan($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT a.id, a.id_jenis_potong, a.id_material, a.e_material_name,
            a.n_bisbisan , a.v_lebar_kain_awal, b.n_hilang_lebar, v_lebar_kain_akhir , v_jumlah_roll,
            b.n_tambah_panjang , n_panjang_bis, v_panjang_bis , b.e_jenis_potong,
            c.i_material
            from tr_material_bisbisan a
            inner join tr_jenis_potong b on (a.id_jenis_potong = b.id)
            LEFT JOIN tr_material c ON (c.id = a.id_material)
            where a.id_material IN ('$id') and a.f_status = 't' and a.id_company = '$idcompany'
            order by c.i_material, a.e_material_name
        ", FALSE);
    }

    public function update(
        $id,
        $ikodebrg,
        $ijenisbrg,
        $isatuan,
        $enamabrg,
        $edeskripsi,
        $ikelompok,
        $isupplier,
        $npanjang,
        $nlebar,
        $ntinggi,
        $nberat,
        $isatuanberat,
        $isatuanukuran,
        $igroupbrg,
        $ibrand,
        $istyle,
        $istatusproduksi,
        $dateregister,
        $f_barcode_roll,
        $f_jual,
        $f_bahan_mentah = false,
        $bahan,
        $hasil,
        $f_usage_sparepart = 'f',
        $id_material_raw = [],
        $i_satuan_code_tekstil = null,
        $v_standard_price = 0,
        $f_bikin_sendiri = 'f',
        $n_toleransi_bs = 0,
        $id_supplier_makloon_default = null,
        $id_type_makloon_default = null
    ) {

        $idcompany  = $this->session->userdata('id_company');
        $dupdate = date("Y-m-d H:i:s");
        $data = array(
            'i_material'            => $ikodebrg,
            'e_material_name'       => $enamabrg,
            'i_supplier'            => $isupplier,
            'i_type_code'           => $ijenisbrg,
            'i_kode_kelompok'       => $ikelompok,
            'i_satuan_code'         => $isatuan,
            // 'i_kode_group_barang'   => $igroupbrg,
            'n_panjang'             => $npanjang,
            'n_lebar'               => $nlebar,
            'n_tinggi'              => $ntinggi,
            'n_berat'               => $nberat,
            'i_satuan_berat'        => $isatuanberat,
            'i_satuan_ukuran'       => $isatuanukuran,
            'i_brand'               => $ibrand,
            'i_style'               => $istyle,
            'i_status_produksi'     => (!empty($istatusproduksi)) ? $istatusproduksi : NULL,
            // 'i_divisi'              => $idivisi,
            'e_remark'              => $edeskripsi,
            'd_entry'               => $dateregister,
            'd_update'              => $dupdate,
            'f_jual' => $f_jual,
            'f_bahan_mentah' => $f_bahan_mentah,
            'f_bahan_barcode' => $bahan,
            'f_hasil_barcode' => $hasil,
            'f_usage_sparepart' => $f_usage_sparepart,
            'f_barcode_roll' => $f_barcode_roll,
            'f_bikin_sendiri' => $f_bikin_sendiri,
            'n_toleransi_bs' => $n_toleransi_bs
        );

        if (!empty($id_material_raw)) {
            $data['id_material_raw'] = "{" . join(',', $id_material_raw) . "}";
        }
        if ($id_material_raw == '') {
            $data['id_material_raw'] = "{}";
        }

        if ($i_satuan_code_tekstil != null) {
            $data['i_satuan_code_tekstil'] = $i_satuan_code_tekstil;
        }

        if ($v_standard_price > 0) {
            $data['v_standard_price'] = $v_standard_price;
        }

        if ($id_supplier_makloon_default != null) {
            $data['id_supplier_makloon_default'] = $id_supplier_makloon_default;
        }

        if ($id_type_makloon_default != null) {
            $data['id_type_makloon_default'] = $id_type_makloon_default;
        }

        $this->db->where('id', $id);
        $this->db->update('tr_material', $data);


        $jml = $this->input->post('jml');
        if ($jml > 0) {
            $this->db->where('id_material', $id);
            $this->db->delete('tr_material_konversi');
            for ($i = 1; $i <= $jml; $i++) {
                $table = array(
                    'id_company'             => $this->session->id_company,
                    'id_material'            => $id,
                    'e_operator'             => $this->input->post('eperator' . $i, TRUE),
                    'n_faktor'               => $this->input->post('faktor' . $i, TRUE),
                    'i_satuan_code_konversi' => $this->input->post('isatuankonversi' . $i, TRUE),
                    'f_default'              => $this->input->post('default' . $i, TRUE),
                    'f_default_penjualan' => $this->input->post('default_penjualan' . $i, TRUE),
                    'f_penggunaan_sparepart' => $this->input->post('penggunaan_sparepart' . $i, TRUE)
                );

                if ($table['i_satuan_code_konversi'] == null) continue;

                /** insert update */
                $sql = <<<SQL
                    INSERT INTO tr_material_konversi (
                        id_company, id_material, i_satuan_code_konversi, e_operator, n_faktor, f_default, f_default_penjualan, f_penggunaan_sparepart
                    )
                    VALUES({$table["id_company"]}, {$table["id_material"]}, '{$table["i_satuan_code_konversi"]}', '{$table["e_operator"]}', '{$table["n_faktor"]}', '{$table["f_default"]}', '{$table["f_default_penjualan"]}', '{$table["f_penggunaan_sparepart"]}')
                    ON CONFLICT (id_material, id_company, i_satuan_code_konversi)
                    DO UPDATE SET
                        e_operator = '{$table["e_operator"]}',
                        n_faktor = '{$table["n_faktor"]}',
                        f_default = '{$table["f_default"]}',
                        f_default_penjualan = '{$table["f_default_penjualan"]}',
                        f_penggunaan_sparepart = '{$table["f_penggunaan_sparepart"]}';
                SQL;
                $this->db->query($sql);

                /** jika f_jual dan satuan konversi penjualan true, maka update satuan pemakaian ke product base */
                if ($f_jual == 't' && $table['f_default_penjualan'] == 't') {
                    $i_satuan_code_new = $table['i_satuan_code_konversi'];
                    $sql = <<<SQL
                        WITH CTE AS (
                            SELECT b.id
                            FROM produksi.tr_material a
                            INNER JOIN produksi.tr_product_base b ON b.id_material_jual = a.id
                            WHERE a.id = $id
                        )
                        UPDATE produksi.tr_product_base a
                        SET i_satuan_code = '$i_satuan_code_new'
                        FROM CTE x
                        WHERE x.id = a.id
                    SQL;
                    $this->db->query($sql);

                    $this->Logger->write("Update Data Material & Sparepart Kode : $ikodebrg, trigger update satuan produk base: $isatuan -> $i_satuan_code_new");
                }
            }
            $this->db->query("insert into produksi.tr_material_konversi(id_company, id_material, e_operator, n_faktor, i_satuan_code_konversi, f_default) SELECT id_company, id, '*', 1, i_satuan_code, false FROM tr_material WHERE id = $id;");
        }

        $this->db->where('id_material', $id);
        $this->db->delete('tr_material_konversi_tekstil');

        $jml = $this->input->post('jml_tekstil');
        if ($jml > 0) {
            for ($i = 1; $i <= $jml; $i++) {
                if (($this->input->post('isatuanmaterial_tekstil' . $i)) == null) {
                    continue;
                }
                $table = array(
                    'id_company'             => $idcompany,
                    'id_material'            => $id,
                    'e_operator'             => $this->input->post('eperator_tekstil' . $i, TRUE),
                    'n_faktor'               => $this->input->post('faktor_tekstil' . $i, TRUE),
                    'i_satuan_code_konversi' => $this->input->post('isatuanmaterial_tekstil' . $i, TRUE),
                    'f_default'              => $this->input->post('default_tekstil' . $i, TRUE) ?? 't'
                );

                /** insert update */
                $sql = <<<SQL
                    INSERT INTO tr_material_konversi_tekstil (
                        id_company, id_material, i_satuan_code_konversi, e_operator, n_faktor, f_default
                    )
                    VALUES({$table["id_company"]}, {$table["id_material"]}, '{$table["i_satuan_code_konversi"]}', '{$table["e_operator"]}', '{$table["n_faktor"]}', '{$table["f_default"]}')
                    ON CONFLICT (id_material, id_company, i_satuan_code_konversi)
                    DO UPDATE SET
                        e_operator = '{$table["e_operator"]}',
                        n_faktor = '{$table["n_faktor"]}',
                        f_default = '{$table["f_default"]}'
                SQL;
                $this->db->query($sql);
            }
        }

        $jmlbis = $this->input->post('jmlbis');
        $this->db->query("
           update tr_material_bisbisan set f_status = false WHERE id_material = '$id'
        ", FALSE);
        if ($jmlbis > 0) {
            for ($i = 1; $i <= $jmlbis; $i++) {
                $n_bisbisan = $this->input->post('n_bisbisan' . $i, TRUE);
                $v_lebar_kain_awal = $this->input->post('v_lebar_kain_awal' . $i, TRUE);
                if ($n_bisbisan != '0' || $v_lebar_kain_awal != '0') {
                    // $table = array(
                    //     'id_company'             => $idcompany,
                    //     'id_material'            => $id,
                    //     'e_material_name'        => $enamabrg,
                    //     'id_jenis_potong'        => $this->input->post('id_jenis_potong'.$i,TRUE),
                    //     'n_bisbisan'             => $n_bisbisan,
                    //     'v_lebar_kain_awal'      => $v_lebar_kain_awal,
                    //     'n_hilang_lebar'         => $this->input->post('n_hilang_lebar'.$i,TRUE),
                    //     'v_lebar_kain_akhir'     => $this->input->post('v_lebar_kain_akhir'.$i,TRUE),
                    //     'v_jumlah_roll'          => $this->input->post('v_jumlah_roll'.$i,TRUE),
                    //     'n_tambah_panjang'       => $this->input->post('n_tambah_panjang'.$i,TRUE),
                    //     'n_panjang_bis'          => $this->input->post('n_panjang_bis'.$i,TRUE),
                    //     'v_panjang_bis'          => $this->input->post('v_panjang_bis'.$i,TRUE)
                    // );
                    // $this->db->insert('tr_material_bisbisan', $table);

                    $id_jenis_potong = $this->input->post('id_jenis_potong' . $i, TRUE);
                    $n_hilang_lebar = $this->input->post('n_hilang_lebar' . $i, TRUE);
                    $v_lebar_kain_akhir = $this->input->post('v_lebar_kain_akhir' . $i, TRUE);
                    if ($v_lebar_kain_akhir == '') {
                        $v_lebar_kain_akhir = 0;
                    }
                    $v_jumlah_roll = $this->input->post('v_jumlah_roll' . $i, TRUE) ?? 0;
                    if ($v_jumlah_roll == '') {
                        $v_jumlah_roll = 0;
                    }
                    $n_tambah_panjang = $this->input->post('n_tambah_panjang' . $i, TRUE);
                    if ($n_tambah_panjang == '') {
                        $n_tambah_panjang = 0;
                    }
                    $n_panjang_bis = $this->input->post('n_panjang_bis' . $i, TRUE) ?? 0;
                    if ($n_panjang_bis == '') {
                        $n_panjang_bis = 0;
                    }
                    $v_panjang_bis = $this->input->post('v_panjang_bis' . $i, TRUE) ?? 0;
                    if ($v_panjang_bis == '') {
                        $v_panjang_bis = 0;
                    }

                    $sql = <<<SQL
                        INSERT INTO "tr_material_bisbisan" (
                            "id_company", "id_material", "e_material_name", "id_jenis_potong", "n_bisbisan", "v_lebar_kain_awal", "n_hilang_lebar", "v_lebar_kain_akhir", "v_jumlah_roll", "n_tambah_panjang", "n_panjang_bis", "v_panjang_bis"
                        ) VALUES (
                            $idcompany, $id, '$enamabrg', $id_jenis_potong, $n_bisbisan, $v_lebar_kain_awal, $n_hilang_lebar, $v_lebar_kain_akhir, $v_jumlah_roll, $n_tambah_panjang, $n_panjang_bis, $v_panjang_bis
                        ) ON CONFLICT (id_company, id_jenis_potong, id_material, n_bisbisan, n_panjang_bis, v_panjang_bis) DO UPDATE SET f_status = 't'
                    SQL;
                    $this->db->query($sql);
                }
            }
        }
    }

    public function update_satuan_pemakaian_product_base($id_material, $i_satuan_code_new)
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT b.id
                FROM tr_material a
                INNER JOIN tr_product_base b ON b.id_material_jual = a.id
                WHERE a.id = $id_material
            )
            UPDATE tr_product_base SET i_satuan_code = '$i_satuan_code_new'
            FROM CTE x
            WHERE x.id = tr_product_base.id
        SQL;

        return $this->db->query($sql);
    }


    public function get_jenis_potong($cari)
    {
        return $this->db->query("
            SELECT id, initcap(e_jenis_potong) AS e_jenis_potong FROM tr_jenis_potong WHERE f_status = 't' AND (e_jenis_potong like '%$cari%') ORDER BY e_jenis_potong
        ", FALSE);
    }

    public function get_jenis_potong_detail($id)
    {
        return $this->db->query("
            SELECT n_hilang_lebar, n_tambah_panjang from tr_jenis_potong WHERE id = '$id'
        ", FALSE);
    }

    public function create_product_base($id, $id_company, $i_kode_grup_barang)
    {
        $this->init_color();
        $this->init_kategori_subkategori();
        $this->init_brand_style();
        $this->init_size();

        /** color default */
        $query = $this->get_color_default($id_company);
        $i_color = $query->row()->i_color;

        /** brand default */
        $query = $this->get_brand_default($id_company);
        $id_brand = $query->row()->id;
        $i_brand = $query->row()->i_brand;

        /** series default */
        $query = $this->get_style_default($id_brand);
        $i_style = $query->row()->i_style;

        /** size default */
        $query = $this->get_size_default($id_company);
        $id_size = $query->row()->id;

        $sql = <<<SQL
                    INSERT INTO tr_product_base (
                        i_product_base, e_product_basename, i_product_wip, i_color, i_satuan_code,
                        i_kode_group_barang, i_kode_kelompok, i_type_code, i_brand, i_style, i_status_produksi,
                        d_surat_penawaran, id_company, d_daftar, i_color_wip, id_class_product,
                        d_launching, f_hidden, id_material_jual, id_size
                    )
                    SELECT a.i_material, a.e_material_name, a.i_material, '$i_color', a.i_satuan_code,
                        '$i_kode_grup_barang', 'KTGM001', 'SKGM001', '$i_brand', '$i_style', a.i_status_produksi,
                        'NOW()', $id_company, 'NOW()', '$i_color', 1,
                        'NOW()', 't', $id, $id_size
                    FROM tr_material a
                    WHERE id = $id
                    ON CONFLICT (id_material_jual, f_hidden) DO UPDATE SET f_hidden = EXCLUDED.f_hidden;
        SQL;
        $this->db->query($sql);

        // $id_product_base = $this->db->insert_id();
        // /** update id product ke tr_material */
        // $sql = <<<SQL
        //     UPDATE tr_material SET id_product_base = $id_product_base WHERE id = $id
        // SQL;
        // $this->db->query($sql);
    }

    private function init_color()
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_color WHERE e_color_name ILIKE '%TIDAK ADA%' AND id_company = '$id_company'
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() <= 0) {
            $sql = <<<SQL
                    INSERT INTO produksi.tr_color (i_color, e_color_name, f_status, d_entry, d_update, id_company)
                    VALUES('XX', 'TIDAK ADA', true, 'NOW()', NULL, '$id_company')
                    ON CONFLICT (i_color, id_company) DO NOTHING;
            SQL;
            $this->db->query($sql);
        }
    }

    private function init_kategori_subkategori()
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_kelompok_barang WHERE i_kode_kelompok = 'KTGM001' AND id_company = '$id_company'
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() <= 0) {
            // insert kategori & sub kategori
            $sql = <<<SQL
                    WITH A AS (
                                INSERT INTO produksi.tr_kelompok_barang (
                                    i_kode_kelompok, i_kode_group_barang, e_nama_kelompok, id_company)
                                VALUES(
                                    'KTGM001', 'GRB0001', 'MATERIAL', 27
                                )
                                ON CONFLICT (i_kode_kelompok, id_company) DO UPDATE SET d_update = 'NOW()'
                                RETURNING i_kode_kelompok, id_company
                            ),
                            B AS (
                                INSERT INTO produksi.tr_item_type (
                                    i_type_code, i_kode_kelompok, i_kode_group_barang, e_type_name, id_company
                                )
                                SELECT 'SKGM001', a.i_kode_kelompok, 'GRB0001', 'MATERIAL', a.id_company
                                FROM A a
                                ON CONFLICT (i_type_code, id_company) DO UPDATE SET d_update = 'NOW()'
                                RETURNING i_type_code
                            )
                            SELECT i_type_code
                            FROM B a;
            SQL;
            $this->db->query($sql);
        }
    }

    private function init_brand_style()
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_brand WHERE e_brand_name = 'NON BRAND' AND id_company = '$id_company';
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() <= 0) {
            // insert kategori & sub kategori
            $sql = <<<SQL
                        WITH A AS (
                            INSERT INTO produksi.tr_brand (i_brand, e_brand_name, id_company)
                            VALUES('BRND0XX', 'NON BRAND', '$id_company')
                            ON CONFLICT (i_brand, id_company) DO UPDATE SET d_update = 'NOW()'
                            RETURNING id, id_company
                        ),
                        B AS (
                            INSERT INTO produksi.tr_style (
                                i_style, e_style_name, id_company, id_brand
                            )
                            SELECT 'SERI0XX', 'NON SERIES', a.id_company, a.id
                            FROM A a
                            ON CONFLICT (i_style, id_company) DO UPDATE SET d_update = 'NOW()'
                            RETURNING id
                        )
                        SELECT id
                        FROM B a;
            SQL;
            $this->db->query($sql);
        } else {
            // jika brand ada, insert update series
            $brand = $query->row();
            $sql = <<<SQL
                    INSERT INTO produksi.tr_style (i_style, e_style_name, id_company, id_brand)
                    VALUES ('SERI0XX', 'NON SERIES', '$id_company', '$brand->id')
                    ON CONFLICT (i_style, id_company) DO UPDATE SET d_update = 'NOW()'
            SQL;
            $query = $this->db->query($sql);
        }
    }

    private function init_size()
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT * FROM tr_size WHERE e_size_name ILIKE '%ALL SIZE%' AND id_company = '$id_company'
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() <= 0) {
            $sql = <<<SQL
                    INSERT INTO produksi.tr_size (
                        id_company, i_size,	e_size_name, f_status, e_remark
                    )
                    VALUES($id_company, '00', 'ALL SIZE', true, '(ALL SIZE)');
            SQL;
            $this->db->query($sql);
        }
    }

    private function get_color_default($id_company)
    {
        $sql = "SELECT * FROM tr_color WHERE f_default = TRUE AND id_company = $id_company";
        return $this->db->query($sql);
    }

    private function get_brand_default($id_company)
    {
        $sql = "SELECT * FROM tr_brand WHERE e_brand_name = 'NON BRAND' AND id_company = $id_company;";
        return $this->db->query($sql);
    }

    private function get_style_default($id_brand)
    {
        $sql = "SELECT * FROM tr_style WHERE e_style_name = 'NON SERIES' AND id_brand = $id_brand";
        return $this->db->query($sql);
    }

    private function get_size_default($id_company)
    {
        $sql = "SELECT * FROM tr_size WHERE id_company = $id_company ORDER BY (CASE WHEN e_size_name ILIKE '%all size%' THEN 0 ELSE 1 END) LIMIT 1";
        return $this->db->query($sql);
    }

    public function update_fstatus_product($id, $i_material, $i_kode_grup_barang, $id_company, $status = 'f', $id_product_base = null)
    {
        if ($id_product_base != null) {
            // do nothing
        } else {
            $this->create_product_base($id, $id_company, $i_kode_grup_barang);
        }

        /* update status, dan sinkronisasi kategori */
        // $sql = "UPDATE tr_product_base SET f_status = '$status' WHERE i_product_base = '$i_material' AND id_company = '$id_company'";
        $sql = <<<SQL
            UPDATE tr_product_base SET f_status = '$status', i_kode_group_barang = x.i_kode_group_barang, e_product_basename = x.e_material_name, i_satuan_code = x.i_satuan_code
            FROM tr_material x
            WHERE tr_product_base.id_material_jual = x.id AND x.id = $id
        SQL;
        $this->db->query($sql);

        $sql = <<<SQL
            UPDATE tr_material a
            SET id_product_base = x.id
            FROM tr_product_base x
            WHERE x.i_product_base = a.i_material
                AND x.id_company = a.id_company
                AND x.f_status = 't'
                AND a.f_status = 't'
                AND a.id = $id
        SQL;
        return $this->db->query($sql);
    }

    public function get_all_material_jual($params)
    {
        $where_and = '';
        if ($params['id_company'] != null) {
            $where_and = "AND id_company = '" . $params['id_company'] . "'";
        }

        if ($params['e_remark'] != null) {
            $where_and .= " AND e_remark = '" . $params['e_remark'] . "'";
        }

        $sql = <<<SQL
            SELECT * FROM tr_material WHERE f_jual = 't' AND id_product_base IS NULL $where_and;
        SQL;

        return $this->db->query($sql);
    }

    public function is_material_bisbisan($id)
    {
        $sql = <<<SQL
            SELECT a.i_kode_kelompok, b.i_type_code, b.e_type_name
            FROM tr_kelompok_barang a
            INNER JOIN tr_item_type b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
            INNER JOIN tr_material c ON c.i_kode_kelompok = a.i_kode_kelompok AND c.i_type_code = b.i_type_code AND c.id_company = a.id_company
            WHERE (e_nama_kelompok ILIKE '%bis-bisan%' AND e_type_name ILIKE '%bis-bisan%')
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND c.id = $id
        SQL;
        $query = $this->db->query($sql);
        return ($query->num_rows() >= 1) ? true : false;
    }

    public function get_list_kain_utama($q = '', $id_company)
    {
        $sql = <<<SQL
            SELECT id, i_material, e_material_name
            FROM tr_material
            WHERE i_kode_group_barang = 'GRB0001' AND id_company = $id_company AND f_status = 't'
                AND (i_material ILIKE '%$q%' OR e_material_name ILIKE '%$q%')
        SQL;
        return $this->db->query($sql);
    }

    public function update_parent($id, $id_parent)
    {
        $sql = "UPDATE tr_material SET id_parent = $id_parent WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_list_group_barang($asArray = true)
    {
        $sql = <<<SQL
            SELECT i_kode_group_barang, e_nama_group_barang
            FROM tr_group_barang WHERE id_company = $this->id_company AND f_status = 't'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_kode_group_barang;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_kategori($asArray = true)
    {
        $sql = <<<SQL
            SELECT i_kode_kelompok, e_nama_kelompok, b.e_nama_group_barang
            FROM tr_kelompok_barang a
            LEFT JOIN tr_group_barang b ON b.i_kode_group_barang = a.i_kode_group_barang AND b.id_company = a.id_company
            WHERE a.id_company = $this->id_company AND a.f_status = 't'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_kode_kelompok;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_sub_kategori($asArray = true)
    {
        $sql = <<<SQL
                SELECT i_type_code, e_type_name, b.e_nama_kelompok, c.e_nama_group_barang
                FROM tr_item_type a
                INNER JOIN tr_kelompok_barang b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
                INNER JOIN tr_group_barang c ON c.i_kode_group_barang = b.i_kode_group_barang AND c.id_company = b.id_company
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_type_code;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_brand($asArray = true)
    {
        $sql = "SELECT i_brand, e_brand_name FROM tr_brand WHERE id_company = $this->id_company AND f_status = 't'";

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_brand;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_series($asArray = true)
    {
        $sql = <<<SQL
                SELECT a.i_style, a.e_style_name, b.e_brand_name
                FROM tr_style a
                INNER JOIN tr_brand b ON b.id = a.id_brand
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
            SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_style;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_status_produksi($asArray = true)
    {
        $sql = "SELECT i_status_produksi, e_status_produksi FROM tr_status_produksi;";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_status_produksi;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_class_product($asArray = true)
    {
        $sql = "SELECT id, trim(REPLACE(e_class_name, id||'.', '')) e_class_name FROM tr_class_product WHERE f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->e_class_name;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_supplier($asArray = true)
    {
        $sql = "SELECT i_supplier, e_supplier_name FROM tr_supplier WHERE id_company = $this->id_company AND f_status = 't'";
        $query = $this->db->query($sql);

        if ($asArray) {
            if ($query->num_rows() >= 1) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->e_supplier_name;
                }
                return $list;
            }
            return [];
        }

        return $query;
    }

    public function get_list_satuan($asArray = true)
    {
        $sql = "SELECT i_satuan_code, e_satuan_name FROM tr_satuan WHERE id_company = $this->id_company AND f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->e_satuan_name;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_material($id_company)
    {
        $sql = <<<SQL
            SELECT a.id, a.i_material, a.e_material_name, b.e_nama_group_barang, c.e_nama_kelompok, d.e_type_name,
                e.e_satuan_name, a.n_panjang, a.n_lebar, a.n_tinggi, a.n_berat,
                f.e_status_produksi, g.e_brand_name, h.e_style_name, i.e_supplier_name, a.e_remark,
                CASE WHEN a.f_jual = 't' THEN 'Ya' ELSE 'Tidak' END f_jual,
                CASE WHEN a.f_usage_sparepart = 't' THEN 'Ya' ELSE 'Tidak' END f_usage_sparepart,
                CASE WHEN a.f_bahan_barcode = 't' THEN 'Ya' ELSE 'Tidak' END f_bahan_barcode,
                CASE WHEN a.f_hasil_barcode = 't' THEN 'Ya' ELSE 'Tidak' END f_hasil_barcode,
                CASE WHEN a.f_barcode_roll = 't' THEN 'Ya' ELSE 'Tidak' END f_barcode_roll
            FROM tr_material a
            LEFT JOIN tr_group_barang b ON b.i_kode_group_barang = a.i_kode_group_barang AND b.id_company = a.id_company
            LEFT JOIN tr_kelompok_barang c ON c.i_kode_kelompok = a.i_kode_kelompok AND c.id_company = a.id_company
            LEFT JOIN tr_item_type d ON d.i_type_code = a.i_type_code AND d.i_kode_kelompok = c.i_kode_kelompok AND d.id_company = c.id_company
            LEFT JOIN tr_satuan e ON e.i_satuan_code = a.i_satuan_code AND e.id_company = a.id_company
            LEFT JOIN tr_status_produksi f ON f.i_status_produksi = a.i_status_produksi
            LEFT JOIN tr_brand g ON g.i_brand = a.i_brand AND g.id_company = a.id_company
            LEFT JOIN tr_style h ON h.id_brand = g.id AND h.i_style = a.i_style AND h.id_company = g.id_company
            LEFT JOIN tr_supplier i ON i.i_supplier = a.i_supplier AND i.id_company = a.id_company AND i.f_status = 't'
            WHERE a.id_company = $id_company AND a.f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function old_data($id)
    {
        $sql = "SELECT * FROM tr_material WHERE id=$id";
        return $this->db->query($sql);
    }

    public function get_i_sub_kategori_grey()
    {
        $sql = <<<SQL
            SELECT i_type_code FROM tr_item_type WHERE id_company = $this->id_company AND UPPER(e_type_name) = '$this->E_TYPE_GREY'
        SQL;

        return $this->db->query($sql);
    }

    public function get_i_kelompok_kain()
    {
        $sql = <<<SQL
            SELECT string_agg(i_kode_kelompok, ',') i_kode_kelompok FROM tr_kelompok_barang WHERE i_kode_group_barang = 'GRB0001' AND id_company = $this->id_company AND UPPER(e_nama_kelompok) ILIKE '%$this->E_KELOMPOK_KAIN%'
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_material_raw($cari = '')
    {
        $sql = <<<SQL
            SELECT id, i_material, e_material_name
            FROM tr_material
            WHERE f_status = 't' AND id_company = $this->id_company AND i_kode_group_barang = '$this->KODE_RAW_MATERIAL'
            AND (i_material ILIKE '%$cari%' OR e_material_name ILIKE '%$cari%')
            ORDER BY 2, 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_material_grey($cari = '')
    {
        $sql = <<<SQL
            SELECT a.id, a.i_material, a.e_material_name, a.i_satuan_code, c.e_satuan_name
            FROM tr_material a
            INNER JOIN tr_kelompok_barang b on b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
            INNER JOIN tr_satuan c ON c.i_satuan_code = a.i_satuan_code AND c.id_company = a.id_company
            WHERE a.f_status = 't' AND a.id_company = $this->id_company
                AND b.e_nama_kelompok ILIKE '%$this->E_TYPE_GREY%'
                AND (i_material ILIKE '%$cari%' OR e_material_name ILIKE '%$cari%')
            ORDER BY 2, 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function data_grey_cover($id)
    {
        $sql = <<<SQL
            SELECT b.id, b.i_material, b.e_material_name
            FROM tr_material a
            INNER JOIN tr_material b ON b.id = ANY(a.id_material_raw)
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function list_supplier_makloon($q = '')
    {
        $sql = <<<SQL
            select distinct b.id, b.i_supplier, b.e_supplier_name
            from tr_makloon_wip a
            inner join tr_supplier b on b.id = a.id_supplier
            inner join tr_type_makloon c on c.id = a.id_type_makloon
            where a.id_company = $this->id_company
                and (i_supplier ilike '%$q%' or e_supplier_name ilike '%$q%')
            order by 1
        SQL;
        return $this->db->query($sql);
    }

    public function list_type_makloon($id_supplier, $q = '')
    {
        $sql = <<<SQL
            select distinct c.id, c.e_type_makloon_name
            from tr_makloon_wip a
            inner join tr_supplier b on b.id = a.id_supplier
            inner join tr_type_makloon c on c.id = a.id_type_makloon
            where a.id_company = $this->id_company
            and b.id = $id_supplier and e_type_makloon_name ILIKE '%$q%'
            order by 2
        SQL;
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */
