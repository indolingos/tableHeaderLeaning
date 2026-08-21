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

        $datatables->query(
            "SELECT 0 as no,
                a.id,
                a.i_customer, 
                a.e_customer_name, 
                a.i_supplier_group, 
                b.e_supplier_group_name, 
                d.e_level_name,
                c.e_city_name, 
                a.e_customer_phone, 
                e.e_harga,
                a.i_level,
                a.i_kepala_pusat,
                a.f_status,
                a.id_company,
                a.id_area,
                v_customer_discount,
                n_customer_toplength,
                v_plafon,
                case
                    when
                        a.f_status = TRUE 
                    then
                        'Aktif' 
                    else
                        'Tidak Aktif' 
                    end
                    as status,
                case
                when
                    a.f_customer_new is true 
                then
                    case
                    when
                        a.d_approve is null 
                    then
                        'Wait for Approval' 
                    else
                        'Wait for Update Customer Status' end
                else 
                    'Final Approve'
                end as status_customer,
                a.d_approve,
                a.f_customer_new,
                f.i_departement,
                td.e_departement_name,
                l.e_level_name as level_dep_role,
                '$i_menu' as i_menu,
                '$folder' as folder 
            FROM 
                tr_customer a
                LEFT JOIN tr_supplier_group b
                    ON a.i_supplier_group = b.i_supplier_group and a.id_company = b.id_company
                LEFT JOIN tr_city c
                    ON a.id_city = c.id
                LEFT JOIN tr_level_perusahaan d
                    ON a.i_level =  d.i_level and a.id_company = d.id_company
                LEFT JOIN tr_harga_kode e ON (e.id = a.id_harga_kode and e.id_company = a.id_company)
                LEFT JOIN public.tr_menu_approve f on 
                    (f.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l on (f.i_level = l.i_level)
                LEFT JOIN public.tr_departement td on (f.i_departement = td.i_departement)
            WHERE
                a.id_company = '$idcompany' and f_hidden = 'f'
            ORDER BY a.f_status desc, a.d_approve NULLS FIRST",
            false
        );

        $datatables->edit('v_plafon', function ($data) {
            return '<span>' . number_format($data['v_plafon']) . '</span>';
        });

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

        $datatables->edit(
            'status_customer',
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $level_dep_role = $data['level_dep_role'];
                $e_departement_name = $data['e_departement_name'];
                $status_customer     = $data['status_customer'];
                if ($status_customer == 'Final Approve') {
                    $warna = 'success';
                } else {
                    $warna = 'primary';
                }
                $data   = "<span class=\"label label-$warna\">$status_customer $e_departement_name</span>";
                return $data;
            }
        );

        $datatables->add('action', function ($data) {
            $id             = trim($data['id']);
            $f_status       = trim($data['f_status']);
            $d_approve       = trim($data['d_approve']);
            $f_customer_new       = trim($data['f_customer_new']);
            $status_customer = trim($data['status_customer']);
            $ilevelcompany  = trim($data['i_level']);
            $icustomergroup = trim($data['i_supplier_group']);
            $ipusat         = trim($data['i_kepala_pusat']);
            $iarea          = $data['id_area'];
            $i_menu         = $data['i_menu'];
            $i_departement         = $data['i_departement'];
            $folder         = $data['folder'];
            $i_status = '';
            if ($status_customer == 'Wait for Approval') {
                $status = '1';
            } else {
                $status = '2';
            }
            // $iarea/$icustomergroup/$ilevelcompany/
            $data           = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='fa-lg ti-eye text-success mr-2'></i></a>";
            }
            if (check_role($i_menu, 3) && $f_status != 'f' && $f_customer_new == 'f') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
            }
            if ($f_status != 'f' && ($d_approve == null && $f_customer_new == 'f') && ($this->departement == $i_departement || $this->departement == '1')) {
                $data .= "<a href=\"#\" onclick='statusChange(\"$id\",\"$folder\",\"$status\"); return false;'><i class='ti-check-box text-primary fa-lg'></i></a>";
            }

            if (check_role($i_menu, 5) && $f_status != 'f' && $f_customer_new == 'f') {
                $data .= "<a href=\"#\" title='Print Pelanggan' onclick='cetak(\"$id\"); return false;'><i class='ti-printer text-warning fa-lg ml-2'></i></a>";
            }
            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('id_company');
        $datatables->hide('i_departement');
        $datatables->hide('e_departement_name');
        $datatables->hide('level_dep_role');
        $datatables->hide('id');
        $datatables->hide('f_status');
        $datatables->hide('d_approve');
        $datatables->hide('f_customer_new');
        $datatables->hide('i_supplier_group');
        $datatables->hide('i_level');
        $datatables->hide('i_kepala_pusat');
        $datatables->hide('id_area');

        return $datatables->generate();
    }

    public function get_periode_kunjungan()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_kode, 
                initcap(e_name) AS e_name ,
                n_hari
            FROM 
                tr_periode_kunjungan a
            WHERE 
                f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_status_customer()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_status, 
                initcap(e_status_name) AS e_status_name
            FROM 
                tr_status_customer a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_agama()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_agama, 
                initcap(e_agama_name) AS e_agama_name
            FROM 
                tr_agama a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_accessible_by()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_access, 
                initcap(e_access_name) AS e_access_name
            FROM 
                tr_accessible_by a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    public function get_customer_status()
    {
        return $this->db->query("SELECT 
                id , i_customer_status , e_customer_status_name 
            FROM 
                tr_customer_status tsg 
            WHERE id_company = '$this->id_company' and f_status = true
                and f_status_awal = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_payment()
    {
        return $this->db->query("SELECT 
                id , i_pola_pembayaran , e_pola_pembayaran_name 
            FROM 
                tr_pola_pembayaran tsg 
            WHERE f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_status_pernikahan()
    {
        return $this->db->query("SELECT 
                a.id, 
                i_status, 
                initcap(e_status_name) AS e_status_name
            FROM 
                tr_status_pernikahan a
            WHERE f_status = true
            ORDER BY 2 ASC
        ", FALSE);
    }

    /** Get provinsi */
    public function get_provinsi($cari)
    {
        return $this->db->query("SELECT 
                a.id, 
                i_kode_id, 
                initcap(e_provinsi) AS e_provinsi_name  
            FROM 
                tr_provinsi a
            WHERE 
                (e_provinsi ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kota($cari, $i_provinsi)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kota) AS e_kota_name  
            FROM 
                tr_kota a
            WHERE 
                (e_kota ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kecamatan($cari, $i_provinsi, $i_kota)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kecamatan) AS e_kecamatan_name  
            FROM 
                tr_kecamatan a
            WHERE 
                (e_kecamatan ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
                AND id_kota = '$i_kota'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_kelurahan($cari, $i_provinsi, $i_city, $i_region)
    {
        return $this->db->query("SELECT 
                DISTINCT
                a.id, 
                i_kode_id, 
                initcap(e_kelurahan) AS e_kelurahan_name  
            FROM 
                tr_kelurahan a
            WHERE 
                (e_kelurahan ILIKE '%$cari%' OR i_kode_id ILIKE '%$cari%')
                AND f_status = true
                AND id_provinsi = '$i_provinsi'
                AND id_kota = '$i_city'
                AND id_kecamatan = '$i_region'
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function get_pro_kot_kec_kel($provinsi, $kota, $kecamatan, $kelurahan)
    {
        $where_kec = '';
        $select = "DISTINCT a.id, c.e_kota, c.i_kode_id as i_kota_id, a.id_provinsi, d.e_provinsi, d.i_kode_id as i_provinsi_id";
        if ($kecamatan != '') {
            $select = "a.*, b.e_kecamatan, b.i_kode_id as i_kecamatan_id, c.e_kota, c.i_kode_id as i_kota_id, d.e_provinsi, d.i_kode_id as i_provinsi_id";
            $where_kec = "AND REGEXP_REPLACE(upper(b.e_kecamatan), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kecamatan%'), '\s', '', 'g')";
        }
        $where_kel = '';
        if ($kelurahan != '') {
            $select = "a.*, b.e_kecamatan, b.i_kode_id as i_kecamatan_id, c.e_kota, c.i_kode_id as i_kota_id, d.e_provinsi, d.i_kode_id as i_provinsi_id";
            $where_kel = "AND REGEXP_REPLACE(upper(a.e_kelurahan), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kelurahan%'), '\s', '', 'g')";
        }
        $where_prov = '';
        if ($provinsi != '') {
            $where_kel = "AND REGEXP_REPLACE(upper(d.e_provinsi), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$provinsi%'), '\s', '', 'g')";
        }
        return $this->db->query(
            "select $select from tr_kelurahan a
            inner join tr_kecamatan b on b.id = a.id_kecamatan
            inner join tr_kota c on c.id = b.id_kota and c.id = a.id_kota
            inner join tr_provinsi d on d.id = c.id_provinsi and d.id = b.id_provinsi and d.id = a.id_provinsi
            where REGEXP_REPLACE(upper(c.e_kota), '\s', '', 'g') ilike REGEXP_REPLACE(upper('%$kota%'), '\s', '', 'g') $where_prov $where_kec $where_kel",
            FALSE
        );
    }

    public function get_price_group($cari)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT * FROM tr_price_group_konsinyasi WHERE id_company = $id_company AND e_price_name ILIKE '%$cari%'";

        return $this->db->query($sql);
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_customer');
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
        $this->db->update('tr_customer', $data);
    }

    public function statuschange($id, $i_status)
    {
        if ($i_status == '1') {
            $data = array(
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        } else {
            $data = array(
                'f_customer_new' => 'f'
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        }
    }

    public function cek_data($icustomer)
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
                                    tr_customer a
                                    LEFT JOIN tr_type_industry b 
                                    ON (a.i_type_industry = b.i_type_industry and a.id_company = b.id_company)
                                    LEFT JOIN tr_level_perusahaan c
                                    ON (a.i_level = c.i_level and a.id_company = c.id_company)
                                    LEFT JOIN tr_supplier_group f
                                    ON (a.i_supplier_group = f.i_supplier_group and a.id_company = f.id_company)
                                    LEFT JOIN tr_bank g
                                    ON (a.i_bank = g.i_bank)
                                WHERE 
                                    a.i_customer = '$icustomer'
                                AND 
                                    a.id_company = '$idcompany'
                                ", FALSE);
    }

    public function bank()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT i_bank, e_bank_name FROM tr_bank WHERE f_status = 't' ORDER BY e_bank_name", FALSE)->result();
    }

    public function area()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT id as id_area, i_area, e_area FROM tr_area WHERE f_status = true and '$idcompany' = ANY(id_company) ORDER BY e_area", FALSE)->result();
    }

    public function get_group()
    {
        $idcompany  = $this->session->userdata('id_company');
        /* return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND e_supplier_group_name IN (SELECT e_supplier_group_name FROM tr_supplier_group WHERE e_supplier_group_name ilike '%Customer%' or e_supplier_group_name ilike '%Toko%' or e_supplier_group_name ilike '%Distributor%')", FALSE)->result(); */
        return $this->db->query("SELECT * FROM tr_supplier_group WHERE id_company = '$idcompany' AND f_status = TRUE AND f_status_cari = TRUE and (f_customer is true or (f_customer is true and f_supplier is true))", FALSE)->result();
    }

    public function get_type_industry()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_type_industry');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function get_level_company()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_level_perusahaan');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function get_brand_barang()
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_brand');
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }

    public function getpusat($isuppliergroup, $ilevelcompany)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                    i_customer as i_kepala_pusat, 
                                    e_customer_name as e_pusat, 
                                    i_level as level
                                FROM 
                                    tr_customer 
                                WHERE 
                                    f_status = 't'
                                    AND i_supplier_group = '$isuppliergroup'
                                    AND i_level = 'PLV00'
                                    AND id_company = '$idcompany'
                                ", FALSE);
    }

    public function getcity($iarea)
    {
        if ($iarea == '') {
            $iarea = '0';
        }
        return $this->db->query("
                                SELECT 
                                    id,
                                    i_city,
                                    e_city_name
                                FROM 
                                    tr_city 
                                WHERE 
                                    f_status = 't'
                                AND     
                                    id_area = '$iarea'
                                ORDER BY 
                                    e_city_name
                                ", FALSE);
    }

    public function harga()
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                                    SELECT
                                       id,
                                       i_harga,
                                       e_harga 
                                    FROM
                                       tr_harga_kode 
                                    WHERE
                                       id_company = '$idcompany' AND f_status = 't'
                                    ORDER BY
                                       e_harga

                                ", FALSE)->result();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tr_customer');
        return $this->db->get()->row()->id + 1;
    }

    /* NEW RUNNING NUMBER CUSTOMER */
    public function running_number_customer($id_area)
    {
        $generateA01ZZZ =
            "WITH single_chars AS (
            SELECT chr(i) as char1, chr(i) || LPAD(c::text,2,'0') AS char
            FROM generate_series(ascii('A'), ascii('Z')) AS i
            cross join generate_series(1, 99) as c
        ),
        double_chars AS (
            with double_char as (
            select distinct c1.char1 || c2.char1 as char
            FROM single_chars c1, single_chars c2
            )
            select char || c.text as char from double_char
            cross join generate_series(1, 9) as c
            order by 1
        ),
        triple_chars AS (
                with single_char as (
                    SELECT chr(i) AS char1
                    FROM generate_series(ascii('A'), ascii('Z')) AS i
                )
            SELECT c1.char1 || c2.char1 || c3.char1 AS char
            FROM single_char c1, single_char c2, single_char c3
        )
        SELECT char FROM single_chars
        UNION ALL
        SELECT char FROM double_chars
        UNION ALL
        SELECT char FROM triple_chars";

        $i_area = $this->db->query("SELECT i_area i_area FROM tr_area WHERE id = '$id_area' and f_status = 't'")->row()->i_area;
        $query = $this->db->query(
            "WITH generate_chars AS (
                $generateA01ZZZ
            ),
            generate_series_with_padding AS (
                SELECT LPAD(i::TEXT, 3, '0') AS char
                FROM generate_series(1, 999) AS i
            ),
            all_combinations AS (
                SELECT char FROM generate_series_with_padding
                UNION ALL
                SELECT char FROM generate_chars
            ),
            excluded_values AS (
                with NumericIDs AS (
                    SELECT LEFT(i_customer, 2) AS kode_area, RIGHT(i_customer, 3)::INT AS id
                    FROM tr_customer
                    WHERE RIGHT(i_customer, 3) ~ '^[0-9]+$' AND id_company = '$this->id_company' AND id_area = '$id_area' /* and f_status = 't' */
                    ORDER BY id
                ),
                AlphanumericIDs AS (
                    SELECT LEFT(i_customer, 2) AS kode_area,
                        SUBSTRING(RIGHT(i_customer, 3) FROM '^[A-Z]*') AS prefix,
                        CAST(SUBSTRING(RIGHT(i_customer, 3) FROM '[0-9]+$') AS INTEGER) AS num
                    FROM tr_customer
                    WHERE (
                                (RIGHT(i_customer, 3) ~ '^[A-Z]+[0-9]+$') or 
                                (RIGHT(i_customer, 3) ~ '^[A-Z]+$')
                            ) AND id_company = '$this->id_company' AND id_area = '$id_area' /* and f_status = 't' */
                )
                select LPAD(id::text, 3, '0') as char from NumericIDs
                union all
                select prefix || case when num is not null then case when length(prefix) < 2 then LPAD(num::text, 2, '0') else num::text end else '' end as char from AlphanumericIDs
                order by char
            )
            SELECT min(char) as i_customer
            FROM all_combinations
            WHERE char NOT IN (SELECT char FROM excluded_values)
            ORDER BY i_customer;",
            FALSE
        );

        if ($query->num_rows() > 0) {
            $number = $query->row()->i_customer;
            $nomor = $i_area . $number;
            return $nomor;
        } else {
            return false;
        }
    }

    public function insert($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar = null, $id_brand, $id_company_customer = null, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon, $id_price_group_konsinyasi)
    {
        $idcompany  = $this->session->userdata('id_company');

        $d_survey = (strlen($d_survey) > 0) ? formatYmd($d_survey) : null;

        $data = array(
            'id'                      => $id,
            'i_customer'              => $icustomer,
            'e_customer_name'         => $ecustomername,
            'e_customer_address'      => $ecustomeraddress,
            'id_city'                 => $ecity,
            'e_customer_postalcode'   => $epostalcode,
            'e_customer_phone'        => $ecustomerphone,
            'e_customer_fax'          => $ecustomerfax,
            'e_customer_contact'      => $ecustomercontact,
            'v_customer_discount'     => $ncustomerdiscount,
            'f_customer_konsinyasi'   => $fkonsinyasi,
            'n_customer_toplength'    => $ncustomertop,
            'f_pkp'                   => $fpkp,
            'i_customer_npwp'         => $icustomernpwp,
            'e_customer_npwp'         => $ecustomernpwpname,
            'i_customer_npwp_address' => $icustomerpwpaddress,
            'i_bank'                  => $ibank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'i_supplier_group'        => $igroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_kepala_pusat'          => $ikepalapusat,
            'id_company'              => $idcompany,
            'id_area'                 => $iarea,
            'v_customer_discount2'    => $ncustomerdiscount2,
            'v_customer_discount3'    => $ncustomerdiscount3,
            'id_harga_kode'           => ($iharga != '') ? $iharga : null,
            'd_entry'                 => current_datetime(),
            'e_shipping_address'      => $e_shipping_address,
            'e_billing_address'       => $e_billing_address,
            'f_customer_new'          => true,
            'f_meterai'               => $f_meterai,
            'i_nik'                   => $i_nik,
            'e_nik_name'              => $e_nik_name,
            'e_nik_alamat'            => $e_nik_alamat,
            'd_join'                  => date('Y-m-d'),
            'd_survey'                => $d_survey,
            'id_customer_idtku'       => $id_customer_idtku,
            'n_top_print'             => $n_top_print,
            'id_brand'    => $id_brand,
            'id_company_customer' => null,
            'id_periode_kunjungan' => ($iperiodekunjungan != '') ? $iperiodekunjungan : null,
            'id_provinsi' => $iprovinsi,
            'id_kota' => $ikota,
            'id_kecamatan' => $ikecamatan,
            'id_kelurahan' => $ikelurahan,
            'i_latitude' => $ilatitude,
            'i_longitude' => $ilongitude,
            'e_penanda_toko' => $epenandatoko,
            'n_building_m2' => ($nbuildingm2 != '') ? $nbuildingm2 : 0,
            'd_tanggal' => $tanggal,
            'd_start' => $d_start,
            'id_status_customer' => ($istatuscustomer != '') ? $istatuscustomer : null,
            'e_tempat_lahir_owner' => $tempat_lahir_owner,
            'e_tanggal_lahir_owner' => $tanggal_lahir_owner,
            'e_jenis_kelamin_owner' => $e_jenis_kelamin_owner,
            'id_agama' => ($iagama != '') ? $iagama : null,
            'e_email' => $eemail,
            'n_umur' => ($numur != '') ? $numur : 0,
            'e_nama_pasangan_pemilik' => $nama_pasangan_pemilik,
            'e_tempat_lahir_pasangan_owner' => $tempat_lahir_pasangan_owner,
            'd_birth_pasangan_owner' => $d_birth_pasangan_owner,
            'n_umur_pasangan' => ($n_umur_pasangan != '') ? $n_umur_pasangan : 0,
            'e_alamat_rumah' => $e_alamat_rumah,
            'id_accessible_by' => ($i_accessible_by != '') ? $i_accessible_by : null,
            'f_biaya_parkir' => $fbiayaparkir,
            'f_biaya_kuli' => $fbiayakuli,
            'v_plafon' => $plafon,
            'e_pic_name' => $epicname,
            'e_pic_phone' => $epicphone,
            'i_bank2' => $ibank2,
            'i_no_rekening2' => $inorekening2,
            'e_nama_rekening2' => $enamarekening2,
            'i_bank3' => $ibank3,
            'i_no_rekening3' => $inorekening3,
            'e_nama_rekening3' => $enamarekening3,
            'e_kompetitor1' => $ekompetitor1,
            'e_kompetitor2' => $ekompetitor2,
            'e_kompetitor3' => $ekompetitor3,
            'e_ekspedisi_pelanggan' => $eekspedisipelanggan,
            'e_ekspedisi_bayar' => $eekspedisibayar,
            'id_customer_status' => ($istatus != '') ? $istatus : null,
            'id_customer_payment' => ($ipayment != '') ? $ipayment : null,
            'id_status_pernikahan' => ($istatuspernikahan != '') ? $istatuspernikahan : null,
            'f_ppn' => $fppn,
            'f_kontra_bon' => $fkontrabon,
            'f_diskon_fleksibel' => $fdiskonfleksibel,
            'i_kode_group_bayar' => ($i_kode_group_bayar != '') ? $i_kode_group_bayar : null,
            'id_company_customer' => ($id_company_customer != '') ? $id_company_customer : null,
            'id_price_group_konsinyasi' => $id_price_group_konsinyasi
        );

        $this->db->insert('tr_customer', $data);
    }

    public function get_data($id)
    {
        $jumlah_kolom = $this->db->query("SELECT COUNT(*) AS jumlah_kolom
                            FROM information_schema.columns
                            WHERE table_schema = 'produksi'
                            AND table_name = 'tr_customer'")->row()->jumlah_kolom;
        $groupBy = implode(', ', range(1, ($jumlah_kolom + 22)));
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT a.*, b.e_city_name, coalesce(a.d_entry, a.d_update) as d_entry, c.e_area, e_city_name, CASE WHEN a.f_pkp = TRUE THEN 'PKP' ELSE 'Non-PKP' END AS pkp,
            d.e_type_industry_name AS e_customer_classname, e.i_sales AS i_salesman, e.e_sales AS e_salesman_name, f.i_harga as i_price_group, f.e_harga, a.i_kode_group_bayar, g.e_name as e_periode_kunjungan_name, concat(h.i_kode_id, ' - ', h.e_provinsi) as e_provinsi, concat(i.i_kode_id, ' - ', i.e_kota) as e_kota, concat(j.i_kode_id, ' - ', j.e_kecamatan) as e_kecamatan, concat(k.i_kode_id, ' - ', k.e_kelurahan) as e_kelurahan, l.e_status_name as e_status_customer_name, m.e_agama_name, n.e_access_name, concat(o.i_customer_status, ' - ', o.e_customer_status_name) e_customer_status_name, concat(p.i_pola_pembayaran, ' - ', p.e_pola_pembayaran_name) e_customer_payment_name, q.e_status_name as e_status_pernikahan_name, jsonb_agg(u.id) as id_brand, TO_JSON(ARRAY_AGG(CONCAT(v.id, '|', concat(v.i_price, ' - ', v.e_price_name)))) AS id_price_group_konsinyasi /* jsonb_agg(json_build_object('id', u.id, 'i_kode_group_barang', u.i_kode_group_barang, 'e_nama_group_barang', u.e_nama_group_barang)) as product_group */
            FROM tr_customer  a
            LEFT JOIN tr_area c on (c.id = a.id_area)
            LEFT JOIN tr_city b ON a.id_city = b.id
            LEFT JOIN tr_type_industry d ON (
                d.i_type_industry = a.i_type_industry AND a.id_company = d.id_company
            )
            LEFT JOIN (
                SELECT id_customer, i_sales, e_sales 
                FROM tm_spb a
                INNER JOIN tr_salesman b ON (b.id = a.id_salesman)
                WHERE a.id_company = '$idcompany' AND id_customer = '$id' 
                ORDER BY d_document ASC LIMIT 1
            ) e ON (e.id_customer = a.id)
            LEFT JOIN tr_harga_kode f ON (f.id = a.id_harga_kode)
            LEFT JOIN tr_periode_kunjungan g ON (g.id = a.id_periode_kunjungan)
            LEFT JOIN tr_provinsi h ON (h.id = a.id_provinsi)
            LEFT JOIN tr_kota i ON (i.id = a.id_kota)
            LEFT JOIN tr_kecamatan j ON (j.id = a.id_kecamatan)
            LEFT JOIN tr_kelurahan k ON (k.id = a.id_kelurahan)
            LEFT JOIN tr_status_customer l ON (l.id = a.id_status_customer)
            LEFT JOIN tr_agama m ON (m.id = a.id_agama)
            LEFT JOIN tr_accessible_by n ON (n.id = a.id_accessible_by)
            LEFT JOIN tr_customer_status o ON (o.id = a.id_customer_status)
            LEFT JOIN tr_pola_pembayaran p ON (p.id = a.id_customer_payment)
            LEFT JOIN tr_status_pernikahan q ON (q.id = a.id_status_pernikahan)
            LEFT JOIN tr_customer r ON (r.i_customer = a.i_kepala_pusat and r.id_company = a.id_company)
            LEFT JOIN tr_brand u ON (u.id = any(a.id_brand))
            LEFT JOIN tr_price_group_konsinyasi v ON v.id = ANY(a.id_price_group_konsinyasi::int[]) 
            WHERE a.id = '$id' 
            AND a.id_company = '$idcompany'
            GROUP BY $groupBy"
        );
    }

    public function update($id, $icustomer, $ecustomername, $ecustomeraddress, $ecity, $epostalcode, $ecustomerphone, $ecustomerfax, $ecustomercontact, $ncustomerdiscount, $fkonsinyasi, $ncustomertop, $n_top_print, $fpkp, $icustomernpwp, $ecustomernpwpname, $icustomerpwpaddress, $ibank, $inorekening, $enamarekening, $igroup, $itypeindustry, $ilevelcompany, $ikepalapusat, $ncustomerdiscount2, $ncustomerdiscount3, $iarea, $iharga, $e_shipping_address, $e_billing_address, $f_meterai, $i_nik, $e_nik_name, $e_nik_alamat, $d_survey, $id_customer_idtku, $i_kode_group_bayar = null, $id_brand, $id_company_customer = null, $iperiodekunjungan, $iprovinsi, $ikota, $ikecamatan, $ikelurahan, $ilatitude, $ilongitude, $epenandatoko, $nbuildingm2, $tanggal, $d_start, $istatuscustomer, $tempat_lahir_owner, $tanggal_lahir_owner, $e_jenis_kelamin_owner, $iagama, $eemail, $numur, $nama_pasangan_pemilik, $tempat_lahir_pasangan_owner, $d_birth_pasangan_owner, $n_umur_pasangan, $e_alamat_rumah, $i_accessible_by, $fbiayaparkir, $fbiayakuli, $plafon, $epicname, $epicphone, $ibank2, $inorekening2, $enamarekening2, $ibank3, $inorekening3, $enamarekening3, $ekompetitor1, $ekompetitor2, $ekompetitor3, $eekspedisipelanggan, $eekspedisibayar, $istatus, $ipayment, $istatuspernikahan, $fppn, $fdiskonfleksibel, $fkontrabon, $id_price_group_konsinyasi)
    {
        $idcompany  = $this->session->userdata('id_company');

        $d_survey = (strlen($d_survey) > 0) ? formatYmd($d_survey) : null;
        $ecity = ($ecity == '') ? null : $ecity;
        $ncustomerdiscount = ($ncustomerdiscount == '') ? 0 : $ncustomerdiscount;
        $ncustomerdiscount2 = ($ncustomerdiscount2 == '') ? 0 : $ncustomerdiscount2;
        $ncustomerdiscount3 = ($ncustomerdiscount3 == '') ? 0 : $ncustomerdiscount3;
        $data = array(
            'e_customer_name'         => $ecustomername,
            'e_customer_address'      => $ecustomeraddress,
            'id_city'                 => $ecity,
            'e_customer_postalcode'   => $epostalcode,
            'e_customer_phone'        => $ecustomerphone,
            'e_customer_fax'          => $ecustomerfax,
            'e_customer_contact'      => $ecustomercontact,
            'v_customer_discount'     => $ncustomerdiscount,
            'f_customer_konsinyasi'   => $fkonsinyasi,
            'n_customer_toplength'    => $ncustomertop,
            'f_pkp'                   => $fpkp,
            'i_customer_npwp'         => $icustomernpwp,
            'e_customer_npwp'         => $ecustomernpwpname,
            'i_customer_npwp_address' => $icustomerpwpaddress,
            'i_bank'                  => $ibank,
            'i_no_rekening'           => $inorekening,
            'e_nama_rekening'         => $enamarekening,
            'i_supplier_group'        => $igroup,
            'i_type_industry'         => $itypeindustry,
            'i_level'                 => $ilevelcompany,
            'i_kepala_pusat'          => $ikepalapusat,
            'id_company'              => $idcompany,
            'id_area'                 => $iarea,
            'v_customer_discount2'    => $ncustomerdiscount2,
            'v_customer_discount3'    => $ncustomerdiscount3,
            'id_harga_kode'           => ($iharga != '') ? $iharga : null,
            'd_entry'                 => current_datetime(),
            'e_shipping_address'      => $e_shipping_address,
            'e_billing_address'       => $e_billing_address,
            'f_customer_new'          => false,
            'f_meterai'               => $f_meterai,
            'i_nik'                   => $i_nik,
            'e_nik_name'              => $e_nik_name,
            'e_nik_alamat'            => $e_nik_alamat,
            'd_join'                  => date('Y-m-d'),
            'd_survey'                => $d_survey,
            'id_customer_idtku'       => $id_customer_idtku,
            'n_top_print'             => $n_top_print,
            'id_brand'    => $id_brand,
            'id_company_customer' => null,
            'id_periode_kunjungan' => ($iperiodekunjungan != '') ? $iperiodekunjungan : null,
            'id_provinsi' => $iprovinsi,
            'id_kota' => $ikota,
            'id_kecamatan' => $ikecamatan,
            'id_kelurahan' => $ikelurahan,
            'i_latitude' => $ilatitude,
            'i_longitude' => $ilongitude,
            'e_penanda_toko' => $epenandatoko,
            'n_building_m2' => ($nbuildingm2 != '') ? $nbuildingm2 : 0,
            'd_tanggal' => $tanggal,
            'd_start' => $d_start,
            'id_status_customer' => ($istatuscustomer != '') ? $istatuscustomer : null,
            'e_tempat_lahir_owner' => $tempat_lahir_owner,
            'e_tanggal_lahir_owner' => $tanggal_lahir_owner,
            'e_jenis_kelamin_owner' => $e_jenis_kelamin_owner,
            'id_agama' => ($iagama != '') ? $iagama : null,
            'e_email' => $eemail,
            'n_umur' => ($numur != '') ? $numur : 0,
            'e_nama_pasangan_pemilik' => $nama_pasangan_pemilik,
            'e_tempat_lahir_pasangan_owner' => $tempat_lahir_pasangan_owner,
            'd_birth_pasangan_owner' => $d_birth_pasangan_owner,
            'n_umur_pasangan' => ($n_umur_pasangan != '') ? $n_umur_pasangan : 0,
            'e_alamat_rumah' => $e_alamat_rumah,
            'id_accessible_by' => ($i_accessible_by != '') ? $i_accessible_by : null,
            'f_biaya_parkir' => $fbiayaparkir,
            'f_biaya_kuli' => $fbiayakuli,
            'v_plafon' => $plafon,
            'e_pic_name' => $epicname,
            'e_pic_phone' => $epicphone,
            'i_bank2' => $ibank2,
            'i_no_rekening2' => $inorekening2,
            'e_nama_rekening2' => $enamarekening2,
            'i_bank3' => $ibank3,
            'i_no_rekening3' => $inorekening3,
            'e_nama_rekening3' => $enamarekening3,
            'e_kompetitor1' => $ekompetitor1,
            'e_kompetitor2' => $ekompetitor2,
            'e_kompetitor3' => $ekompetitor3,
            'e_ekspedisi_pelanggan' => $eekspedisipelanggan,
            'e_ekspedisi_bayar' => $eekspedisibayar,
            'id_customer_status' => ($istatus != '') ? $istatus : null,
            'id_customer_payment' => ($ipayment != '') ? $ipayment : null,
            'id_status_pernikahan' => ($istatuspernikahan != '') ? $istatuspernikahan : null,
            'f_ppn' => $fppn,
            'f_kontra_bon' => $fkontrabon,
            'f_diskon_fleksibel' => $fdiskonfleksibel,
            'i_kode_group_bayar' => ($i_kode_group_bayar != '') ? $i_kode_group_bayar : null,
            'id_company_customer' => ($id_company_customer != '') ? $id_company_customer : null,
            'id_price_group_konsinyasi' => $id_price_group_konsinyasi,
        );

        $this->db->where('id', $id);
        $this->db->update('tr_customer', $data);
    }

    public function get_all_kode_group_bayar($id_company)
    {
        $sql = <<<SQL
            SELECT i_kode_group_bayar, e_kode_group_bayar_name FROM tm_group_bayar WHERE id_company = $id_company AND f_status = 't'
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

    public function list_company_erp()
    {
        $sql = "SELECT id, short, name FROM public.company WHERE f_status = 't' AND i_apps = '2' AND id NOT IN ($this->id_company, 0)";
        return $this->db->query($sql);
    }

    public function get_list_periode_kunjungan()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_kode, e_name) AS no_urut,
                    i_kode,
                    e_name
                FROM tr_periode_kunjungan
                WHERE f_status = 't'
            )
            SELECT
                'Periode Kunjungan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Periode Kunjungan', i_kode,
                        'Nama Periode Kunjungan', e_name
                    )
                    order by i_kode, e_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_provinsi()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_kode, e_provinsi) AS no_urut,
                    i_kode,
                    e_provinsi
                FROM tr_provinsi
                WHERE f_status = 't'
            )
            SELECT
                'Provinsi' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Provinsi', i_kode,
                        'Nama Provinsi', e_provinsi
                    )
                    order by i_kode, e_provinsi
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kota()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY b.e_provinsi, a.i_kode, a.e_kota) AS no_urut,
                    a.i_kode,
                    a.e_kota,
                    b.e_provinsi
                FROM tr_kota a
                LEFT JOIN tr_provinsi b ON a.id_provinsi = b.id
                WHERE a.f_status = 't'
            )
            SELECT
                'Kota' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kota', i_kode,
                        'Nama Kota', e_kota,
                        'Nama Provinsi', e_provinsi
                    )
                    order by e_provinsi, i_kode, e_kota
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kecamatan()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY c.e_provinsi, b.e_kota, a.i_kode, a.e_kecamatan) AS no_urut,
                    a.i_kode,
                    a.e_kecamatan,
                    b.e_kota,
                    c.e_provinsi
                FROM tr_kecamatan a
                LEFT JOIN tr_kota b ON a.id_kota = b.id
                LEFT JOIN tr_provinsi c ON b.id_provinsi = c.id and c.id = a.id_provinsi
                WHERE a.f_status = 't'
            )
            SELECT
                'Kecamatan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kecamatan', i_kode,
                        'Nama Kecamatan', e_kecamatan,
                        'Nama Kota', e_kota,
                        'Nama Provinsi', e_provinsi 
                    )
                    order by e_provinsi, e_kota, i_kode, e_kecamatan
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kelurahan()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY d.e_provinsi, c.e_kota, b.e_kecamatan, a.i_kode, a.e_kelurahan) AS no_urut,
                    a.i_kode,
                    a.e_kelurahan,
                    b.e_kecamatan,
                    c.e_kota,
                    d.e_provinsi
                FROM tr_kelurahan a
                left join tr_kecamatan b on a.id_kecamatan = b.id
                left join tr_kota c on b.id_kota = c.id and c.id = a.id_kota
                left join tr_provinsi d on c.id_provinsi = d.id and d.id = a.id_provinsi and d.id = b.id_provinsi
                WHERE a.f_status = 't'
            )
            SELECT
                'Kelurahan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kelurahan', i_kode,
                        'Nama Kelurahan', e_kelurahan,
                        'Nama Kecamatan', e_kecamatan,
                        'Nama Kota', e_kota,
                        'Nama Provinsi', e_provinsi
                    )
                    order by e_provinsi, e_kota, e_kecamatan, i_kode, e_kelurahan
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_area()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_area, e_area) AS no_urut,
                    i_area,
                    e_area
                FROM tr_area
                WHERE
                    $this->id_company = ANY(id_company)
                    AND f_status = 't'
            )
            SELECT
                'Area' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Area', i_area,
                        'Nama Area', e_area
                    )
                    order by i_area, e_area
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_city()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_city, e_city_name) AS no_urut,
                    i_city,
                    e_city_name
                FROM tr_city
                WHERE f_status = 't'
            )
            SELECT
                'City' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode City', i_city,
                        'Nama City', e_city_name
                    )
                    order by i_city, e_city_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_status_customer()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_status, e_status_name) AS no_urut,
                    i_status,
                    e_status_name
                FROM tr_status_customer
                WHERE f_status = 't'
            )
            SELECT
                'Status Customer' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Status', i_status,
                        'Nama Status', e_status_name
                    )
                    order by i_status, e_status_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_agama()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_agama, e_agama_name) AS no_urut,
                    i_agama,
                    e_agama_name
                FROM tr_agama
                WHERE f_status = 't'
            )
            SELECT
                'Agama' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Agama', i_agama,
                        'Nama Agama', e_agama_name
                    )
                    order by i_agama, e_agama_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_status_pernikahan()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_status, e_status_name) AS no_urut,
                    i_status,
                    e_status_name
                FROM tr_status_pernikahan
                WHERE f_status = 't'
            )
            SELECT
                'Status Pernikahan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Status', i_status,
                        'Nama Status', e_status_name
                    )
                    order by i_status, e_status_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_accessible_by()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_access, e_access_name) AS no_urut,
                    i_access,
                    e_access_name
                FROM tr_accessible_by
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Accessible By' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Access', i_access,
                        'Nama Access', e_access_name
                    )
                    order by i_access, e_access_name
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_harga_kode()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_harga, e_harga) AS no_urut,
                    i_harga,
                    e_harga
                FROM tr_harga_kode
                WHERE
                    id_company = $this->id_company
                    AND f_status = 't'
            )
            SELECT
                'Harga Kode' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Harga', i_harga,
                        'Nama Harga', e_harga
                    )
                    order by i_harga, e_harga
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_price_group_konsinyasi()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_price, e_price_name) AS no_urut,
                    i_price,
                    e_price_name
                FROM tr_price_group_konsinyasi
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Kelompok Harga Konsinyasi' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kelompok Harga', i_price,
                        'Nama Kelompok Harga', e_price_name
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
                    i_supplier_group,
                    e_supplier_group_name
                FROM tr_supplier_group
                WHERE id_company = $this->id_company AND f_status = 't'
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
                    i_type_industry,
                    e_type_industry_name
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
                    i_level,
                    e_level_name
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
                    ROW_NUMBER() OVER (ORDER BY i_customer, e_customer_name) AS no_urut,
                    i_customer,
                    e_customer_name
                FROM tr_customer
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Kepala Pusat' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kepala Pusat', i_customer,
                        'Nama Kepala Pusat', e_customer_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_kode_group_bayar()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_kode_group_bayar, e_kode_group_bayar_name) AS no_urut,
                    i_kode_group_bayar,
                    e_kode_group_bayar_name
                FROM tm_group_bayar
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Kode Group Bayar' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Kode Group Bayar', i_kode_group_bayar,
                        'Nama Kode Group Bayar', e_kode_group_bayar_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_brand()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_brand, e_brand_name) AS no_urut,
                    i_brand,
                    e_brand_name
                FROM tr_brand
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Brand' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Brand', i_brand,
                        'Nama Brand', e_brand_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_customer_status()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_customer_status, e_customer_status_name) AS no_urut,
                    i_customer_status,
                    e_customer_status_name
                FROM tr_customer_status
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Status Pelanggan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Status Pelanggan', i_customer_status,
                        'Nama Status Pelanggan', e_customer_status_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_customer_payment()
    {
        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    ROW_NUMBER() OVER (ORDER BY i_customer_payment, e_customer_payment_name) AS no_urut,
                    i_customer_payment,
                    e_customer_payment_name
                FROM tr_customer_payment
                WHERE id_company = $this->id_company AND f_status = 't'
            )
            SELECT
                'Payment Pelanggan' as title,
                json_agg(
                    json_build_object(
                        'No', no_urut,
                        'Kode Payment Pelanggan', i_customer_payment,
                        'Nama Payment Pelanggan', e_customer_payment_name
                    )
                    order by no_urut
                ) result
            FROM cte
        SQL;
        return $this->db->query($sql);
    }

    public function cek_customer_exists($i_customer, $id_company)
    {
        $sql = <<<SQL
            SELECT id FROM tr_customer WHERE i_customer = '$i_customer' AND id_company = $id_company AND f_status = 't'	
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_customer_exists($id_company)
    {
        $sql = <<<SQL
            SELECT i_customer FROM tr_customer WHERE id_company = $id_company AND f_status = 't'	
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
                    upper(trim(i_customer))              AS i_customer,
                    upper(trim(id_periode_kunjungan))    AS id_periode_kunjungan,
                    upper(trim(id_provinsi))             AS id_provinsi,
                    upper(trim(id_kota))                 AS id_kota,
                    upper(trim(id_kecamatan))            AS id_kecamatan,
                    upper(trim(id_kelurahan))            AS id_kelurahan,
                    upper(trim(id_area))                 AS id_area,
                    upper(trim(id_city))                 AS id_city,
                    upper(trim(id_status_customer))      AS id_status_customer,
                    upper(trim(id_agama))                AS id_agama,
                    upper(trim(id_status_pernikahan))    AS id_status_pernikahan,
                    upper(trim(id_accessible_by))        AS id_accessible_by,
                    upper(trim(id_harga_kode))           AS id_harga_kode,
                    upper(trim(i_supplier_group))        AS i_supplier_group,
                    upper(trim(i_type_industry))         AS i_type_industry,
                    upper(trim(i_level))                 AS i_level,
                    upper(trim(i_kepala_pusat))          AS i_kepala_pusat,
                    upper(trim(i_kode_group_bayar))      AS i_kode_group_bayar,
                    upper(trim(id_customer_status))      AS id_customer_status,
                    upper(trim(id_customer_payment))     AS id_customer_payment,
                    string_to_array(upper(trim(id_brand)), ',') AS brand_array,
                    string_to_array(upper(trim(id_price_group_konsinyasi)), ',') AS price_group_konsinyasi_array,
                    d_survey,
                    i_latitude,
                    i_longitude,
                    e_customer_name,
                    e_customer_address,
                    e_shipping_address,
                    e_billing_address,
                    e_penanda_toko,
                    e_customer_phone,
                    e_customer_fax,
                    n_building_m2,
                    d_tanggal,
                    d_start,
                    e_customer_postalcode,
                    i_nik,
                    e_nik_name,
                    e_tempat_lahir_owner,
                    e_tanggal_lahir_owner,
                    e_jenis_kelamin_owner,
                    e_customer_contact,
                    e_email,
                    n_umur,
                    e_nama_pasangan_pemilik,
                    e_tempat_lahir_pasangan_owner,
                    n_umur_pasangan,
                    e_nik_alamat,
                    e_alamat_rumah,
                    f_biaya_parkir,
                    f_biaya_kuli,
                    n_customer_toplength,
                    n_top_print,
                    v_customer_discount,
                    v_customer_discount2,
                    v_customer_discount3,
                    v_plafon,
                    f_ppn,
                    f_diskon_fleksibel,
                    e_pic_name,
                    e_pic_phone,
                    f_pkp,
                    i_customer_npwp,
                    id_customer_idtku,
                    e_customer_npwp,
                    i_customer_npwp_address,
                    i_bank,
                    i_no_rekening,
                    e_nama_rekening,
                    i_bank2,
                    i_no_rekening2,
                    e_nama_rekening2,
                    i_bank3,
                    i_no_rekening3,
                    e_nama_rekening3,
                    e_kompetitor1,
                    e_kompetitor2,
                    e_kompetitor3,
                    f_kontra_bon,
                    f_meterai,
                    e_ekspedisi_pelanggan,
                    e_ekspedisi_bayar,
                    f_customer_konsinyasi
                FROM data_upload
            ),
            brand_lookup AS (
                SELECT 
                    id_company,
                    i_brand,
                    id
                FROM tr_brand
            ),
            price_group_konsinyasi_lookup AS (
                SELECT 
                    id_company,
                    i_price,
                    id
                FROM tr_price_group_konsinyasi
            )
            insert into tr_customer (id_company,
                id_periode_kunjungan,
                id_provinsi,
                id_kota,
                id_kecamatan,
                id_kelurahan,
                id_area,
                id_city,
                id_status_customer,
                id_agama,
                id_status_pernikahan,
                id_accessible_by,
                id_harga_kode,
                i_supplier_group,
                i_type_industry,
                i_level,
                i_kepala_pusat,
                i_kode_group_bayar,
                id_brand,
                id_price_group_konsinyasi,
                id_customer_status,
                id_customer_payment,
                d_survey,
                i_latitude,
                i_longitude,
                i_customer,
                e_customer_name,
                e_customer_address,
                e_shipping_address,
                e_billing_address,
                e_penanda_toko,
                e_customer_phone,
                e_customer_fax,
                n_building_m2,
                d_tanggal,
                d_start,
                e_customer_postalcode,
                i_nik,
                e_nik_name,
                e_tempat_lahir_owner,
                e_tanggal_lahir_owner,
                e_jenis_kelamin_owner,
                e_customer_contact,
                e_email,
                n_umur,
                e_nama_pasangan_pemilik,
                e_tempat_lahir_pasangan_owner,
                n_umur_pasangan,
                e_nik_alamat,
                e_alamat_rumah,
                f_biaya_parkir,
                f_biaya_kuli,
                n_customer_toplength,
                n_top_print,
                v_customer_discount,
                v_customer_discount2,
                v_customer_discount3,
                v_plafon,
                f_ppn,
                f_diskon_fleksibel,
                e_pic_name,
                e_pic_phone,
                f_pkp,
                i_customer_npwp,
                id_customer_idtku,
                e_customer_npwp,
                i_customer_npwp_address,
                i_bank,
                i_no_rekening,
                e_nama_rekening,
                i_bank2,
                i_no_rekening2,
                e_nama_rekening2,
                i_bank3,
                i_no_rekening3,
                e_nama_rekening3,
                e_kompetitor1,
                e_kompetitor2,
                e_kompetitor3,
                f_kontra_bon,
                f_meterai,
                e_ekspedisi_pelanggan,
                e_ekspedisi_bayar,
                f_customer_konsinyasi,
                e_approve,
                d_approve
            )
            SELECT
                a.id_company,
                b.id    AS id_periode_kunjungan,
                c.id    AS id_provinsi,
                d.id    AS id_kota,
                e.id    AS id_kecamatan,
                f.id    AS id_kelurahan,
                g.id    AS id_area,
                h.id    AS id_city,
                i.id    AS id_status_customer,
                j.id    AS id_agama,
                k.id    AS id_status_pernikahan,
                l.id    AS id_accessible_by,
                m.id    AS id_harga_kode,
                o.i_supplier_group,
                p.i_type_industry,
                q.i_level,
                r.i_customer as i_kepala_pusat,
                s.i_kode_group_bayar,
                array_agg(t.id) FILTER (WHERE t.id IS NOT NULL) AS id_brand,
                array_agg(n.id) FILTER (WHERE n.id IS NOT NULL) AS id_price_group_konsinyasi,
                u.id    AS id_customer_status,
                v.id    AS id_customer_payment,
                case when a.d_survey <> '' then a.d_survey::date else null end as d_survey,
                a.i_latitude,
                a.i_longitude,
                a.i_customer,
                a.e_customer_name,
                a.e_customer_address,
                a.e_shipping_address,
                a.e_billing_address,
                a.e_penanda_toko,
                a.e_customer_phone,
                a.e_customer_fax,
                case when a.n_building_m2 <> '' then a.n_building_m2::numeric else 0 end as n_building_m2,
                case when a.d_tanggal <> '' then a.d_tanggal::date else null end as d_tanggal,
                case when a.d_start <> '' then a.d_start::date else null end as d_start,
                a.e_customer_postalcode,
                a.i_nik,
                a.e_nik_name,
                a.e_tempat_lahir_owner,
                a.e_tanggal_lahir_owner,
                a.e_jenis_kelamin_owner,
                a.e_customer_contact,
                a.e_email,
                case when a.n_umur <> '' then a.n_umur::numeric else 0 end as n_umur,
                a.e_nama_pasangan_pemilik,
                a.e_tempat_lahir_pasangan_owner,
                case when a.n_umur_pasangan <> '' then a.n_umur_pasangan::numeric else 0 end as n_umur_pasangan,
                a.e_nik_alamat,
                a.e_alamat_rumah,
                case when a.f_biaya_parkir <> '' then a.f_biaya_parkir::boolean else false end as f_biaya_parkir,
                case when a.f_biaya_kuli <> '' then a.f_biaya_kuli::boolean else false end as f_biaya_kuli,
                case when a.n_customer_toplength <> '' then a.n_customer_toplength::numeric else 0 end as n_customer_toplength,
                case when a.n_top_print <> '' then a.n_top_print::numeric else 0 end as n_top_print,
                case when a.v_customer_discount <> '' then a.v_customer_discount::numeric else 0 end as v_customer_discount,
                case when a.v_customer_discount2 <> '' then a.v_customer_discount2::numeric else 0 end as v_customer_discount2,
                case when a.v_customer_discount3 <> '' then a.v_customer_discount3::numeric else 0 end as v_customer_discount3,
                case when a.v_plafon <> '' then a.v_plafon::numeric else 0 end as v_plafon,
                case when a.f_ppn <> '' then a.f_ppn::boolean else false end as f_ppn,
                case when a.f_diskon_fleksibel <> '' then a.f_diskon_fleksibel::boolean else false end as f_diskon_fleksibel,
                a.e_pic_name,
                a.e_pic_phone,
                case when a.f_pkp <> '' then a.f_pkp::boolean else false end as f_pkp,
                a.i_customer_npwp,
                a.id_customer_idtku,
                a.e_customer_npwp,
                a.i_customer_npwp_address,
                a.i_bank,
                a.i_no_rekening,
                a.e_nama_rekening,
                a.i_bank2,
                a.i_no_rekening2,
                a.e_nama_rekening2,
                a.i_bank3,
                a.i_no_rekening3,
                a.e_nama_rekening3,
                a.e_kompetitor1,
                a.e_kompetitor2,
                a.e_kompetitor3,
                case when a.f_kontra_bon <> '' then a.f_kontra_bon::boolean else false end as f_kontra_bon,
                case when a.f_meterai <> '' then a.f_meterai::boolean else false end as f_meterai,
                a.e_ekspedisi_pelanggan,
                a.e_ekspedisi_bayar,
                case when a.f_customer_konsinyasi <> '' then a.f_customer_konsinyasi::boolean else false end as f_customer_konsinyasi,
                '$this->username',
                current_date
            FROM data_normalized a
            LEFT JOIN tr_periode_kunjungan b 
                ON b.i_kode = a.id_periode_kunjungan
            LEFT JOIN tr_provinsi c 
                ON c.e_provinsi = a.id_provinsi
            LEFT JOIN tr_kota d 
                ON d.e_kota = a.id_kota
            LEFT JOIN tr_kecamatan e 
                ON e.e_kecamatan = a.id_kecamatan
            LEFT JOIN tr_kelurahan f 
                ON f.e_kelurahan = a.id_kelurahan
            LEFT JOIN tr_area g 
                ON g.e_area = a.id_area
            AND a.id_company = ANY(g.id_company)
            LEFT JOIN tr_city h 
                ON h.e_city_name = a.id_city
            AND h.id_area = g.id
            LEFT JOIN tr_status_customer i 
                ON i.e_status_name = a.id_status_customer
            LEFT JOIN tr_agama j 
                ON j.e_agama_name = a.id_agama
            LEFT JOIN tr_status_pernikahan k 
                ON k.i_status = a.id_status_pernikahan
            LEFT JOIN tr_accessible_by l 
                ON l.i_access = a.id_accessible_by
            AND l.id_company = a.id_company
            LEFT JOIN tr_harga_kode m 
                ON m.i_harga = a.id_harga_kode
            AND m.id_company = a.id_company
            LEFT JOIN price_group_konsinyasi_lookup n
                ON n.i_price = ANY(a.price_group_konsinyasi_array)
            AND n.id_company = a.id_company
            LEFT JOIN tr_supplier_group o 
                ON o.i_supplier_group = a.i_supplier_group
            AND o.id_company = a.id_company
            LEFT JOIN tr_type_industry p 
                ON p.e_type_industry_name = a.i_type_industry
            AND p.id_company = a.id_company
            LEFT JOIN tr_level_perusahaan q 
                ON q.e_level_name = a.i_level
            AND q.id_company = a.id_company
            LEFT JOIN tr_customer r 
                ON r.i_customer = a.i_kepala_pusat
            AND r.id_company = a.id_company
            LEFT JOIN tm_group_bayar s 
                ON s.i_kode_group_bayar = a.i_kode_group_bayar
            AND s.id_company = a.id_company
            LEFT JOIN brand_lookup t
                ON t.i_brand = ANY(a.brand_array)
            AND t.id_company = a.id_company
            LEFT JOIN tr_customer_status u 
                ON u.i_customer_status = a.id_customer_status
            AND u.id_company = a.id_company
            LEFT JOIN tr_customer_payment v 
                ON v.i_customer_payment = a.id_customer_payment
            AND v.id_company = a.id_company
            GROUP BY
                a.id_company,
                b.id,c.id,d.id,e.id,f.id,g.id,h.id,
                i.id,j.id,k.id,l.id,m.id,
                o.i_supplier_group,p.i_type_industry,
                q.i_level,r.i_customer,s.i_kode_group_bayar,
                u.id,v.id, a.d_survey,
                a.i_latitude,
                a.i_longitude,
                a.i_customer,
                a.e_customer_name,
                a.e_customer_address,
                a.e_shipping_address,
                a.e_billing_address,
                a.e_penanda_toko,
                a.e_customer_phone,
                a.e_customer_fax,
                a.n_building_m2,
                a.d_tanggal,
                a.d_start,
                a.e_customer_postalcode,
                a.i_nik,
                a.e_nik_name,
                a.e_tempat_lahir_owner,
                a.e_tanggal_lahir_owner,
                a.e_jenis_kelamin_owner,
                a.e_customer_contact,
                a.e_email,
                a.n_umur,
                a.e_nama_pasangan_pemilik,
                a.e_tempat_lahir_pasangan_owner,
                a.n_umur_pasangan,
                a.e_nik_alamat,
                a.e_alamat_rumah,
                a.f_biaya_parkir,
                a.f_biaya_kuli,
                a.n_customer_toplength,
                a.n_top_print,
                a.v_customer_discount,
                a.v_customer_discount2,
                a.v_customer_discount3,
                a.v_plafon,
                a.f_ppn,
                a.f_diskon_fleksibel,
                a.e_pic_name,
                a.e_pic_phone,
                a.f_pkp,
                a.i_customer_npwp,
                a.id_customer_idtku,
                a.e_customer_npwp,
                a.i_customer_npwp_address,
                a.i_bank,
                a.i_no_rekening,
                a.e_nama_rekening,
                a.i_bank2,
                a.i_no_rekening2,
                a.e_nama_rekening2,
                a.i_bank3,
                a.i_no_rekening3,
                a.e_nama_rekening3,
                a.e_kompetitor1,
                a.e_kompetitor2,
                a.e_kompetitor3,
                a.f_kontra_bon,
                a.f_meterai,
                a.e_ekspedisi_pelanggan,
                a.e_ekspedisi_bayar,
                a.f_customer_konsinyasi,
                e_approve,
                d_approve
            on conflict(i_customer, id_company) do nothing;
        SQL;

        return $this->db->query($sql_data_upload);
    }

    public function restart_sequence()
    {
        $sql_alter_sequence = <<<SQL
            SELECT setval('produksi.tr_customer_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tr_customer), 1), false);
        SQL;
        $this->db->query($sql_alter_sequence);
    }
}
/* End of file Mmaster.php */