<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $datatables->query("
                        SELECT
                        0 as no,
                        a.id,
                        a.i_supplier,
                        a.e_supplier_name,
                        a.i_supplier_group,
                        b.e_supplier_group_name,
                        d.e_level_name,
                        a.e_supplier_city,
                        a.e_supplier_phone,
                        a.i_level,
                        a.i_kepala_pusat,
                        a.id_company,
                        case
                          when
                             a.f_status = TRUE
                          then
                             'Aktif'
                          else
                             'Tidak Aktif'
                           end
                           as status,
                        '$i_menu' as i_menu,
                        '$folder' as folder
                    FROM
                        tr_supplier a
                        LEFT JOIN tr_supplier_group b ON a.i_supplier_group = b.i_supplier_group AND a.id_company = b.id_company
                        LEFT JOIN tr_level_perusahaan d ON a.i_level =  d.i_level AND a.id_company = d.id_company
                    WHERE
                        a.id_company = '$idcompany'
                    order by CASE a.f_status WHEN true THEN 1 else 2 end , e_supplier_name
                        ");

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

        $datatables->add('action', function ($data) {
            $id             = trim($data['id']);
            $isupplier      = trim($data['i_supplier']);
            $isuppliergroup = trim($data['i_supplier_group']);
            $ipusat         = trim($data['i_kepala_pusat']);
            $ilevelcompany  = trim($data['i_level']);
            $i_menu = $data['i_menu'];
            $folder     = $data['folder'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$isupplier/$isuppliergroup/$ipusat/$ilevelcompany/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/$isupplier/$isuppliergroup/$ipusat/$ilevelcompany/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id');
        $datatables->hide('i_supplier_group');
        $datatables->hide('i_level');
        $datatables->hide('i_kepala_pusat');
        $datatables->hide('folder');
        $datatables->hide('id_company');

        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status, i_supplier');
        $this->db->from('tr_supplier');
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

            $data = array(
                'f_status' => $stat
            );
            $this->db->where('i_supplier', $row->i_supplier);
            $this->db->where('id_company', $this->id_company);
            $this->db->where('id', $id);
            $this->db->update('tr_supplier', $data);
        }
    }


    public function getsuppliergroup($id)
    {
        return $this->db->query("SELECT i_supplier_group FROM tr_supplier_group WHERE i_supplier_group='$id' AND f_supplier = TRUE", FALSE);
    }

    public function get_jenis_pph()
    {
        $this->db->select('*');
        $this->db->from('produksi.tr_jenis_pph');
        return $this->db->get();
    }

    public function get_bank($idcompany)
    {
        return $this->db->query("SELECT i_bank, e_bank_name FROM tr_bank WHERE f_status = 't' ORDER BY e_bank_name", FALSE)->result();
    }

    public function get_type_pajak()
    {
        return $this->db->query("SELECT i_type_pajak, e_type_pajak_name from tr_type_pajak", FALSE)->result();
    }

    public function getsupplier_group($idcompany)
    {
        return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND f_supplier = TRUE AND e_supplier_group_name NOT IN (SELECT e_supplier_group_name FROM tr_supplier_group WHERE e_supplier_group_name ilike '%Customer%')", FALSE)->result();
    }

    public function getjenisindustry($isuppliergroup, $idcompany)
    {
        return $this->db->query("
                                SELECT i_type_industry, e_type_industry_name FROM tr_type_industry WHERE id_company = '$idcompany' AND f_status = 't'
                                ", FALSE);
    }


    public function getbarang($isupplier, $idcompany)
    {
        return $this->db->query("
                                select a.i_kode_kelompok, b.e_nama_kelompok from tr_supplier_kelompokbarang a
                                inner join tr_kelompok_barang b on (a.i_kode_kelompok = b.i_kode_kelompok and a.id_company = b.id_company)
                                where a.i_supplier = '$isupplier' and a.id_company = '$idcompany'
                                ", FALSE);
    }

    public function getmakloon($isupplier, $idcompany)
    {
        return $this->db->query("
                                select a.i_type_makloon, c.e_type_makloon_name from tr_supplier_makloon a
                                inner join tr_type_makloon c on (a.i_type_makloon = c.i_type_makloon and a.id_company = c.id_company)
                                where a.i_supplier = '$isupplier' and a.id_company = '$idcompany'
                                ", FALSE);
    }


    public function cekkategori($ijenismakloon)
    {
        if ($ijenismakloon == '') {
            return $this->db->query("
                                    SELECT DISTINCT
                                        a.i_kode_kelompok,
                                        b.e_nama
                                    FROM
                                        tr_material a
                                        LEFT JOIN tr_kelompok_barang b
                                        ON (a.i_kode_kelompok = b.i_kode_kelompok)
                                    ORDER BY
                                        a.i_kode_kelompok
                                    ", FALSE);
        } else {
            return $this->db->query("
                                    SELECT
                                        i_kode_kelompok,
                                        e_nama
                                    FROM
                                        tr_kelompok_barang
                                    WHERE
                                        i_kode_group_barang
                                        IN (
                                            SELECT
                                                i_kode_group_barang
                                            FROM
                                                tr_type_makloon
                                            WHERE
                                                i_type_makloon = '$ijenismakloon'
                                        )
                                    ORDER BY
                                        i_kode_kelompok
                                    ", FALSE);
        }
    }

    public function cek_data($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        return $this->db->query("
                                SELECT
                                    a.*,
                                    b.e_type_industry_name,
                                    c.e_level_name,
                                    f.e_supplier_group_name,
                                    a.i_level,
                                    g.e_bank_name
                                FROM
                                    tr_supplier a
                                    LEFT JOIN tr_type_industry b
                                    ON (a.i_type_industry = b.i_type_industry)
                                    LEFT JOIN tr_level_perusahaan c
                                    ON (a.i_level = c.i_level)
                                    LEFT JOIN tr_supplier_group f
                                    ON (a.i_supplier_group = f.i_supplier_group)
                                    LEFT JOIN tr_bank g
                                    ON (a.i_bank = g.i_bank)
                                WHERE
                                    a.i_supplier = '$id'
                                AND
                                    a.id_company = '$idcompany'
                                ", FALSE);
    }

    function get_type_industry($idcompany)
    {
        $this->db->select('*');
        $this->db->from('tr_type_industry');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    function get_level_company($idcompany)
    {
        return $this->db->query("
                                SELECT
                                    *
                                FROM
                                    tr_level_perusahaan
                                WHERE
                                    id_company = '$idcompany'
                                ", FALSE);
    }

    public function cek_data_edit($isupplier, $isupplierold)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT i_supplier from tr_supplier where i_supplier = '$isupplier' and i_supplier <> '$isupplierold' AND
                                    id_company = '$idcompany'
                                ", FALSE);
    }

    public function bacakategoriproduct($isupplier, $itypemakloon)
    {
        $cek =  $this->db->query("
                                SELECT
                                    i_supplier_group
                                FROM
                                    tr_supplier_group
                                WHERE
                                    i_supplier_group IN (SELECT i_supplier_group FROM tr_supplier WHERE i_supplier = '$isupplier' AND i_type_makloon is null)
                                ", FALSE);
        if ($cek->num_rows() > 0) {
            return $this->db->query("
                                    SELECT DISTINCT
                                        a.i_kode_kelompok,
                                        b.e_nama
                                    FROM
                                        tr_material a
                                        LEFT JOIN  tr_kelompok_barang b
                                        ON (a.i_kode_kelompok = b.i_kode_kelompok)
                                    WHERE
                                        a.i_kode_kelompok
                                        NOT IN (
                                            SELECT
                                                i_kode_kelompok
                                            FROM
                                                tr_supplier
                                            WHERE
                                                i_supplier = '$isupplier'
                                        )
                                    ORDER BY
                                        a.i_kode_kelompok
                                    ", FALSE)->result();
        } else {
            return $this->db->query("
                                SELECT
                                    i_kode_kelompok,
                                    e_nama
                                FROM
                                    tr_kelompok_barang
                                WHERE
                                    i_kode_group_barang
                                    IN (
                                        SELECT
                                            i_kode_group_barang
                                        FROM
                                            tr_type_makloon
                                        WHERE
                                            i_type_makloon = '$itypemakloon'
                                    )
                                    AND
                                    i_kode_kelompok
                                    NOT IN (
                                        SELECT
                                            i_kode_kelompok
                                        FROM
                                            tr_supplier
                                        WHERE
                                            i_supplier = '$isupplier'
                                    )
                                ORDER BY
                                        i_kode_kelompok
                                ", FALSE)->result();
        }
    }

    public function bacakategoriproduk($isupplier)
    {
        $query = $this->db->query("
                                    SELECT
                                        a.i_kode_kelompok,
                                        b.e_nama
                                    FROM
                                        tr_supplier a
                                        LEFT JOIN tr_kelompok_barang b
                                        ON (a.i_kode_kelompok = b.i_kode_kelompok)
                                    WHERE
                                        a.i_supplier = '$isupplier'
                                    ", FALSE);
        if ($query->num_rows() > 0) {
            return $query->result();
        }
    }

    public function getpusat($isuppliergroup, $ilevelcompany, $idcompany)
    {
        return $this->db->query("
                                SELECT
                                    i_supplier as i_kepala_pusat,
                                    e_supplier_name as e_pusat,
                                    i_level as level
                                FROM
                                    tr_supplier
                                WHERE
                                    f_status = 't'
                                    AND i_supplier_group = '$isuppliergroup'
                                    AND i_level = 'PLV00'
                                    AND id_company = '$idcompany'
                                ", FALSE);
    }

    function get_level_company_edit()
    {
        return $this->db->query("
                                SELECT
                                    *
                                FROM
                                    tr_level_perusahaan
                                WHERE
                                    i_level != 'PLV1001'
                                ", FALSE);
    }

    function getkategoriproduct($ijenismakloon, $idcompany)
    {
        return $this->db->query("
                                SELECT
                                    a.i_kode_kelompok,
                                    a.e_nama_kelompok || ' - ' || b.e_nama_group_barang as e_nama
                                FROM tr_kelompok_barang a
                                LEFT JOIN tr_group_barang b on (b.i_kode_group_barang = a.i_kode_group_barang AND a.id_company = b.id_company)
                                WHERE a.id_company = '$idcompany'
                                ORDER BY b.i_kode_group_barang, a.e_nama_kelompok
                                ", FALSE);
    }

    function getkategoriproduct2($cari, $idcompany)
    {
        return $this->db->query("
                                WITH cte as (
                                    SELECT
                                    a.i_kode_kelompok,
                                    a.e_nama_kelompok || ' - ' || b.e_nama_group_barang as e_nama
                                    FROM tr_kelompok_barang a
                                    LEFT JOIN tr_group_barang b on (b.i_kode_group_barang = a.i_kode_group_barang and a.id_company = b.id_company)
                                    WHERE a.id_company='$idcompany'
                                    ORDER BY b.i_kode_group_barang, a.e_nama_kelompok
                                )
                                select * from cte where e_nama ilike '%$cari%'

                                ", FALSE);
    }

    function getmakloon2($cari)
    {
        return $this->db->query("
                                WITH cte as (
                                    SELECT
                                    a.i_type_makloon,
                                    a.e_type_makloon_name as e_nama
                                    FROM tr_type_makloon a
                                    ORDER BY e_type_makloon_name
                                )
                                select * from cte where e_nama ilike '%$cari%'

                                ", FALSE);
    }

    public function getkategoripembelian()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT DISTINCT
                                    a.i_kode_kelompok,
                                    b.e_nama_kelompok as e_nama
                                FROM tr_material a
                                LEFT JOIN  tr_kelompok_barang b  ON (a.i_kode_kelompok = b.i_kode_kelompok AND a.id_company = b.id_company)
                                WHERE a.id_company = '$idcompany'
                                ORDER BY b.e_nama_kelompok
                                ", FALSE);
    }

    public function deletedetail($isupplier, $idcompany)
    {
        $this->db->query(" DELETE FROM tr_supplier_makloon WHERE i_supplier='$isupplier' AND id_company = '$idcompany'");
        $this->db->query(" DELETE FROM tr_supplier_kelompokbarang WHERE i_supplier='$isupplier' AND id_company = '$idcompany'");
    }

    function get_jenismakloon()
    {
        $this->db->select('*');
        $this->db->from('tr_type_makloon');
        return $this->db->get();
    }


    public function insert($isupplier, $isuppliername, $isupplieraddres, $esupplierownername, $isupplierphone, $isupplierfax, $isupplierpostalcode, $isuppliercity, $pkp, $ftipepajak, $isuppliernpwp, $esuppliernpwpname, $isuppliernpwpaddress, $isuppliertoplength, $isuppliergroup, $itypeindustry, $ilevelcompany, $enamabank, $inorekening, $enamarekening, $isupplierdiskon, $ikepalapusat, $idcompany, $jenis_pembelian, $inter_exter, $id_company_erp = null, $ntarif = 0, $idjenispph = null, $e_supplier_origin, $e_supplier_kelompok)
    {
        $inter_exter = ($inter_exter == '') ? null : $inter_exter;
        $data = array(
            'i_supplier'              => $isupplier,
            'e_supplier_name'         => $isuppliername,
            'e_supplier_address'      => $isupplieraddres,
            'e_supplier_ownername'    => $esupplierownername,
            'e_supplier_phone'        => $isupplierphone,
            'e_supplier_fax'          => $isupplierfax,
            'e_supplier_postalcode'   => $isupplierpostalcode,
            'e_supplier_city'         => $isuppliercity,
            'f_pkp'                   => $pkp,
            'i_type_pajak'            => $ftipepajak,
            'i_supplier_npwp'         => $isuppliernpwp,
            'e_npwp_name'             => $esuppliernpwpname,
            'e_npwp_address'          => $isuppliernpwpaddress,
            'n_supplier_toplength'    => $isuppliertoplength,
            'i_supplier_group'        => $isuppliergroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_bank'                  => $enamabank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'n_diskon'                => $isupplierdiskon,
            'i_kepala_pusat'          => $ikepalapusat,
            'id_company'              => $idcompany,
            'd_entry'                 => current_datetime(),
            'jenis_pembelian'         => $jenis_pembelian,
            'id_kategori_jahit'       => $inter_exter,
            'n_tarif'                 => ($ntarif != '') ? $ntarif : null,
            'id_jenis_pph'            => ($idjenispph != '') ? $idjenispph : null,
            'e_supplier_origin'       => $e_supplier_origin,
            'e_supplier_kelompok'     => $e_supplier_kelompok,
        );

        if ($id_company_erp != null) {
            $data['id_company_erp'] = $id_company_erp;
        }

        $this->db->insert('tr_supplier', $data);
    }

    public function insert_kelompokbarang($isupplier, $ikategoriproduk, $idcompany)
    {
        $data = array(
            'i_supplier'       => $isupplier,
            'i_kode_kelompok'  => $ikategoriproduk,
            'id_company'       => $idcompany,
        );
        $this->db->insert('tr_supplier_kelompokbarang', $data);
    }

    public function insert_makloon($isupplier, $ijenismakloon, $idcompany)
    {
        $data = array(
            'i_supplier'        => $isupplier,
            'i_type_makloon'    => $ijenismakloon,
            'id_company'        => $idcompany,
        );
        $this->db->insert('tr_supplier_makloon', $data);
    }

    public function get_data($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        return $this->db->query("
                                SELECT
                                    a.*,
                                    b.e_type_industry_name,
                                    c.e_level_name,
                                    f.e_supplier_group_name,
                                    a.i_level,
                                    g.e_bank_name,
                                    a.id_company_erp,
                                    h.short,
                                    h.name
                                FROM
                                    tr_supplier a
                                    LEFT JOIN tr_type_industry b
                                    ON (a.i_type_industry = b.i_type_industry)
                                    LEFT JOIN tr_level_perusahaan c
                                    ON (a.i_level = c.i_level)
                                    LEFT JOIN tr_supplier_group f
                                    ON (a.i_supplier_group = f.i_supplier_group)
                                    LEFT JOIN tr_bank g
                                    ON (a.i_bank = g.i_bank)
                                    LEFT JOIN public.company h ON h.id = a.id_company_erp
                                WHERE
                                    a.id = '$id'
                                AND
                                    a.id_company = '$idcompany'
                                ", FALSE);
    }

    public function update($id, $isupplierold, $isupplier, $isuppliername, $isupplieraddres, $esupplierownername, $isupplierphone, $isupplierfax, $isupplierpostalcode, $isuppliercity, $pkp, $ftipepajak, $isuppliernpwp, $esuppliernpwpname, $isuppliernpwpaddress, $isuppliertoplength, $isuppliergroup, $itypeindustry, $ilevelcompany, $enamabank, $inorekening, $enamarekening, $isupplierdiskon, $ikepalapusat, $idcompany, $jenis_pembelian, $inter_exter, $id_company_erp = null, $ntarif = 0, $idjenispph = null, $e_supplier_origin, $e_supplier_kelompok)
    {
        $inter_exter = ($inter_exter == '') ? null : $inter_exter;
        if ($isupplierdiskon == null || $isupplierdiskon == '') {
            $isupplierdiskon = 0;
        }

        $data = array(
            'i_supplier'              => $isupplier,
            'e_supplier_name'         => $isuppliername,
            'e_supplier_address'      => $isupplieraddres,
            'e_supplier_ownername'    => $esupplierownername,
            'e_supplier_phone'        => $isupplierphone,
            'e_supplier_fax'          => $isupplierfax,
            'e_supplier_postalcode'   => $isupplierpostalcode,
            'e_supplier_city'         => $isuppliercity,
            'f_pkp'                   => $pkp,
            'i_type_pajak'            => $ftipepajak,
            'i_supplier_npwp'         => $isuppliernpwp,
            'e_npwp_name'             => $esuppliernpwpname,
            'e_npwp_address'          => $isuppliernpwpaddress,
            'n_supplier_toplength'    => $isuppliertoplength,
            'i_supplier_group'        => $isuppliergroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_bank'                  => $enamabank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'n_diskon'                => $isupplierdiskon,
            'i_kepala_pusat'          => $ikepalapusat,
            'd_update'                => current_datetime(),
            'jenis_pembelian'         => $jenis_pembelian,
            'id_kategori_jahit'       => $inter_exter,
            'id_company_erp'          => $id_company_erp,
            'n_tarif'                 => ($ntarif != '') ? $ntarif : null,
            'id_jenis_pph'            => ($idjenispph != '') ? $idjenispph : null,
            'e_supplier_origin'       => $e_supplier_origin,
            'e_supplier_kelompok'     => $e_supplier_kelompok,
        );
        $this->db->where('i_supplier', $isupplierold);
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tr_supplier', $data);
    }

    public function get_list_perusahaan_erp($q = '')
    {
        $sql = <<<SQL
            SELECT id, name, short FROM public.company WHERE f_status = 't' AND i_apps = '2' AND id <> 0 AND (name ILIKE '%$q%' OR short ILIKE '%$q%') ORDER BY name ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_f_jasa()
    {
        $is_f_jasa = 'f';
        $sql = "SELECT f_jasa FROM public.company WHERE id = $this->id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return $query->row()->f_jasa;
        }

        return $is_f_jasa;
    }

    public function get_list_bank()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_bank, e_bank_name) AS no_urut,
                    trim(upper(i_bank)) AS i_bank,
                    trim(upper(e_bank_name)) AS e_bank_name
                FROM tr_bank
                WHERE /* id_company = $this->id_company AND */ f_status = 't'
            )
            SELECT
                'Bank' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Bank', i_bank,
                        'Nama Bank', e_bank_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_type_pajak()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_type_pajak, e_type_pajak_name) AS no_urut,
                    trim(upper(i_type_pajak)) AS i_type_pajak,
                    trim(upper(e_type_pajak_name)) AS e_type_pajak_name
                FROM tr_type_pajak
            )
            SELECT
                'Type Pajak' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Type Pajak', i_type_pajak,
                        'Nama Type Pajak', e_type_pajak_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_supplier_group()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_supplier_group, e_supplier_group_name) AS no_urut,
                    trim(upper(i_supplier_group)) AS i_supplier_group,
                    trim(upper(e_supplier_group_name)) AS e_supplier_group_name
                FROM tr_supplier_group
                WHERE id_company = $this->id_company AND f_status = 't' AND f_supplier = TRUE
            )
            SELECT
                'Kategori Partner' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kategori Partner', i_supplier_group,
                        'Nama Kategori Partner', e_supplier_group_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_type_industry()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_type_industry, e_type_industry_name) AS no_urut,
                    trim(upper(i_type_industry)) AS i_type_industry,
                    trim(upper(e_type_industry_name)) AS e_type_industry_name
                FROM tr_type_industry
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Jenis Partner' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Jenis Partner', i_type_industry,
                        'Nama Jenis Partner', e_type_industry_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_level_perusahaan()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_level, e_level_name) AS no_urut,
                    trim(upper(i_level)) AS i_level,
                    trim(upper(e_level_name)) AS e_level_name
                FROM tr_level_perusahaan
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Level Perusahaan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Level Perusahaan', i_level,
                        'Nama Level Perusahaan', e_level_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kepala_pusat()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_supplier, e_supplier_name) AS no_urut,
                    trim(upper(i_supplier)) AS i_supplier,
                    trim(upper(e_supplier_name)) AS e_supplier_name
                FROM tr_supplier
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Kepala Pusat' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kepala Pusat', i_supplier,
                        'Nama Kepala Pusat', e_supplier_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kategori_jahit()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY e_nama_kategori) AS no_urut,
                    trim(upper(e_nama_kategori)) AS e_nama_kategori
                FROM tr_kategori_jahit
                WHERE f_status = 't'
            )
            SELECT
                'Kode Kategori Jahit' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Nama Kode Kategori Jahit', e_nama_kategori
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_company_erp()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY short, name) AS no_urut,
                    trim(upper(short)) AS short,
                    trim(upper(name)) AS e_company_erp_name
                FROM public.company
                WHERE id NOT IN ($this->id_company) AND f_status = 't'
            )
            SELECT
                'Company ERP' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Company ERP', short,
                        'Nama Company ERP', e_company_erp_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_jenis_pph()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY e_jenis_name) AS no_urut,
                    trim(upper(e_jenis_name)) AS e_jenis_name
                FROM tr_jenis_pph
                WHERE f_status = 't'
            )
            SELECT
                'Jenis PPh' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Nama Jenis PPh', e_jenis_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_type_makloon()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_type_makloon, e_type_makloon_name) AS no_urut,
                    trim(upper(i_type_makloon)) AS i_type_makloon,
                    trim(upper(e_type_makloon_name)) AS e_type_makloon_name
                FROM tr_type_makloon
                WHERE f_status = 't'
            )
            SELECT
                'Type Makloon' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Type Makloon', i_type_makloon,
                        'Nama Type Makloon', e_type_makloon_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kelompok_supplier()
    {
        $sql = <<<SQL
            WITH cte(i_kelompok_supplier,e_kelompok_supplier) AS (
                VALUES ('B','Badan'),('P','Perorangan'),('F','Final')
            )
            SELECT
                'Kelompok Supplier' as title,
                json_agg(
                    json_build_object(
                        'Kode Kelompok Supplier', i_kelompok_supplier,
                        'Nama Kelompok Supplier', e_kelompok_supplier
                    )
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_asal_supplier()
    {
        $sql = <<<SQL
            WITH cte(i_asal_supplier,e_asal_supplier) AS (
                VALUES ('L','Lokal'),('I','Import')
            )
            SELECT
                'Asal Supplier' as title,
                json_agg(
                    json_build_object(
                        'Kode Asal Supplier', i_asal_supplier,
                        'Nama Asal Supplier', e_asal_supplier
                    )
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function cek_supplier_exists($i_supplier, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tr_supplier WHERE i_supplier = '$i_supplier' AND id_company = $id_company AND f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_supplier_exists($id_company)
    {
        $sql = <<<SQL
            SELECT i_supplier FROM tr_supplier WHERE id_company = $id_company AND f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function simpan_upload($params = [])
    {
        $keys_data_upload = array_keys($params[0]);
        $keys_data_upload = join(",", $keys_data_upload);

        $values_data_upload = [];
        foreach ($params as $key => $param) {
            $__value = "('" . join("','", array_values($param)) . "')";
            $values_data_upload[] = $__value;
        }
        $values_data_upload = join(",", $values_data_upload);

        $this->restart_sequence();

        $sql_data_upload = <<<SQL
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , data_normalized AS (
                SELECT
                    id_company::int                     AS id_company,
                    upper(trim(i_supplier))              AS i_supplier,
                    upper(trim(i_bank))        AS i_bank,
                    upper(trim(i_type_pajak))        AS i_type_pajak,
                    upper(trim(i_supplier_group))        AS i_supplier_group,
                    upper(trim(i_type_industry))         AS i_type_industry,
                    upper(trim(i_level))                 AS i_level,
                    upper(trim(i_kepala_pusat))          AS i_kepala_pusat,
                    upper(trim(id_kategori_jahit))      AS id_kategori_jahit,
                    upper(trim(id_company_erp))      AS id_company_erp,
                    upper(trim(id_jenis_pph))     AS id_jenis_pph,
                    string_to_array(upper(trim(id_type_makloon)), ',') AS type_makloon_array,
                    e_supplier_name,
                    e_supplier_address,
                    e_supplier_ownername,
                    e_supplier_phone,
                    e_supplier_fax,
                    e_supplier_postalcode,
                    e_supplier_city,
                    f_pkp,
                    i_supplier_npwp,
                    e_npwp_name,
                    e_npwp_address,
                    n_supplier_toplength,
                    i_no_rekening,
                    e_nama_rekening,
                    n_diskon,
                    jenis_pembelian,
                    v_tarif_pph,
                    n_tarif,
                    e_supplier_kelompok,
                    e_supplier_origin
                FROM data_upload
            ),
            type_makloon_lookup AS (
                SELECT
                    id_company,
                    i_type_makloon,
                    id
                FROM tr_type_makloon
            ),
            insert_supplier as (
                insert into tr_supplier (id_company,
                    i_supplier,
                    i_bank,
                    i_type_pajak,
                    i_supplier_group,
                    i_type_industry,
                    i_level,
                    i_kepala_pusat,
                    id_kategori_jahit,
                    id_company_erp,
                    id_jenis_pph,
                    e_supplier_name,
                    e_supplier_address,
                    e_supplier_ownername,
                    e_supplier_phone,
                    e_supplier_fax,
                    e_supplier_postalcode,
                    e_supplier_city,
                    f_pkp,
                    i_supplier_npwp,
                    e_npwp_name,
                    e_npwp_address,
                    n_supplier_toplength,
                    i_no_rekening,
                    e_nama_rekening,
                    n_diskon,
                    jenis_pembelian,
                    v_tarif_pph,
                    n_tarif,
                    e_supplier_kelompok,
                    e_supplier_origin
                )
                SELECT
                    a.id_company,
                    a.i_supplier,
                    m.i_bank,
                    n.i_type_pajak,
                    o.i_supplier_group,
                    p.i_type_industry,
                    q.i_level,
                    r.i_kepala_pusat,
                    s.id as id_kategori_jahit,
                    u.id AS id_company_erp,
                    v.id as id_jenis_pph,
                    a.e_supplier_name,
                    a.e_supplier_address,
                    a.e_supplier_ownername,
                    a.e_supplier_phone,
                    a.e_supplier_fax,
                    a.e_supplier_postalcode,
                    a.e_supplier_city,
                    case when a.f_pkp <> '' then a.f_pkp::boolean else false end AS f_pkp,
                    a.i_supplier_npwp,
                    a.e_npwp_name,
                    a.e_npwp_address,
                    case when a.n_supplier_toplength <> '' then a.n_supplier_toplength::numeric else 0 end AS n_supplier_toplength,
                    a.i_no_rekening,
                    a.e_nama_rekening,
                    case when a.n_diskon <> '' then a.n_diskon::numeric else 0 end AS n_diskon,
                    a.jenis_pembelian,
                    case when a.v_tarif_pph <> '' then a.v_tarif_pph::numeric else 0 end AS v_tarif_pph,
                    case when a.n_tarif <> '' then a.n_tarif::numeric else 0 end AS n_tarif,
                    a.e_supplier_kelompok,
                    a.e_supplier_origin
                FROM data_normalized a
                LEFT JOIN tr_bank m
                    ON m.i_bank = a.i_bank
                /* AND m.id_company = a.id_company */
                LEFT JOIN tr_type_pajak n
                    ON n.i_type_pajak = a.i_type_pajak
                LEFT JOIN tr_supplier_group o
                    ON o.i_supplier_group = a.i_supplier_group
                AND o.id_company = a.id_company
                LEFT JOIN tr_type_industry p
                    ON p.e_type_industry_name = a.i_type_industry
                AND p.id_company = a.id_company
                LEFT JOIN tr_level_perusahaan q
                    ON q.e_level_name = a.i_level
                AND q.id_company = a.id_company
                LEFT JOIN tr_supplier r
                    ON r.i_supplier = a.i_kepala_pusat
                AND r.id_company = a.id_company
                LEFT JOIN tr_kategori_jahit s
                    ON s.e_nama_kategori = a.id_kategori_jahit
                LEFT JOIN public.company u
                    ON u.short = a.id_company_erp
                LEFT JOIN tr_jenis_pph v
                    ON v.e_jenis_name = a.id_jenis_pph
                on conflict(i_supplier, id_company) do nothing
            )
            INSERT INTO tr_supplier_makloon (i_supplier, i_type_makloon, id_company)
            SELECT
                a.i_supplier,
                b.i_type_makloon,
                a.id_company
            FROM data_normalized a
            LEFT JOIN tr_type_makloon b on b.i_type_makloon = ANY(a.type_makloon_array) and b.id_company = a.id_company
            WHERE b.i_type_makloon is not null
            ON CONFLICT (i_supplier, i_type_makloon, id_company) do nothing;
        SQL;

        return $this->db->query($sql_data_upload);
    }

    public function restart_sequence()
    {
        $sql_alter_sequence = <<<SQL
            SELECT setval('produksi.tr_supplier_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tr_supplier), 1), false);
        SQL;
        $this->db->query($sql_alter_sequence);
    }
}

/* End of file Mmaster.php */
