<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $id_company = $this->session->userdata('id_company');

        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $sql_in_bagian = "SELECT i_bagian
                            FROM tr_departement_cover
                            WHERE i_departement = '$this->departement'
                                AND username = '$this->username'
                                AND id_company = $id_company";

        $cek = $this->db->query(
            "
            SELECT tb.i_bagian
            FROM tm_alokasi_kas a
            INNER JOIN tr_bagian tb ON tb.id = a.id_bagian
            WHERE i_status <> '5'
                AND a.id_company = $id_company
                AND i_bagian IN ($sql_in_bagian)",
            FALSE
        );
        if ($this->departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN ($sql_in_bagian) ";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT id,no,d_alokasi,i_alokasi_id,e_supplier_name,n_supplier_toplength,e_area,i_pv_id,e_bank_name,v_jumlah,v_lebih,i_status,e_status_name,label_color,i_level,e_level_name,id_closing,i_menu,folder,dfrom,dto FROM (
                SELECT DISTINCT tap.i_alokasi AS id,
                0 AS NO,
                tap.d_alokasi,
                tap.i_alokasi_id,
                ts.e_supplier_name,
                ts.n_supplier_toplength,
                ta.e_area,
                tp.i_pv_id,
                tap.e_bank_name,
                tap.v_jumlah,
                tap.v_lebih,
                tap.i_status,
                tsd.e_status_name,
                tsd.label_color,
                tma.i_level,
                tl.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                'ap-alokasihutang' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
                FROM tm_alokasi_hutang tap
                INNER JOIN tm_alokasi_hutang_item tapi ON tapi.i_alokasi = tap.i_alokasi
                INNER JOIN tr_status_document tsd ON tsd.i_status = tap.i_status
                LEFT JOIN tr_menu_approve tma ON (
                        tma.n_urut = tap.i_approve_urutan
                            AND tma.i_menu = '$i_menu'
                        )
                LEFT JOIN public.tr_level tl ON tl.i_level = tma.i_level
                LEFT JOIN tr_supplier ts ON ts.id = tap.id_supplier
                LEFT JOIN tr_area ta ON ta.id = tap.id_area
                LEFT JOIN tm_pv tp ON tp.i_pv = tap.i_pv
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tap.d_alokasi, 'yyyymm'))
                WHERE
                    tap.id_company = '$this->id_company'
                    AND tap.i_status <> '5'
                    AND tap.d_alokasi BETWEEN to_date('$dfrom','yyyy-mm-dd')
                        AND to_date('$dto', 'yyyy-mm-dd')
                ORDER BY tap.i_alokasi DESC
            ) cangs
            ORDER BY CASE WHEN cangs.i_status = '2' THEN 0 ELSE 1 END
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_jumlah', function ($data) {
            return "Rp. " . number_format($data['v_jumlah'], 2, ",", ".");
        });

        $datatables->edit('v_lebih', function ($data) {
            return "Rp. " . number_format($data['v_lebih'], 2, ",", ".");
        });

        $datatables->add('action', function ($data) {
            $id          = trim($data['id']);
            // $idjenis     = trim($data['id_jenis_alokasi']);
            $i_menu      = $data['i_menu'];
            $folder      = $data['folder'];
            $i_status    = $data['i_status'];
            $dfrom       = $data['dfrom'];
            $dto         = $data['dto'];
            $id_closing         = $data['id_closing'];
            $data        = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye '></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt '></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box'></i></a>&nbsp;&nbsp;&nbsp;";
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        // $datatables->hide('id_jenis_alokasi');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('v_lebih');
        $datatables->hide('e_area');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA KN  ----------*/

    public function datareferensi($folder, $i_menu, $dfrom, $dto)
    {
        $id_company = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                0 AS NO,
                id,
                id_item,
                i_referensi,
                d_referensi,
                e_partner_name,
                id_jenis_alokasi,
                e_jenis_name,
                e_kas_name,
                jumlah,
                sisa,
                e_remark,
                f_open,
                k.id_closing
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                (
                SELECT
                    a.id,
                    b.id AS id_item,
                    a.i_document AS i_referensi,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_referensi,
                    c.e_partner_name,
                    1 AS id_jenis_alokasi,
                    e.e_jenis_name,
                    d.e_kas_name,
                    b.n_nilai AS jumlah,
                    b.n_sisa AS sisa,
                    b.e_remark,
                    dd.f_open
                FROM
                    tm_kas_masuk_hutang a
                INNER JOIN tm_kas_masuk_hutang_item b ON
                    (b.id_document = a.id)
                INNER JOIN (
                    SELECT
                        id as id_partner,
                        e_customer_name as e_partner_name,
                        id_company
                    FROM
                        tr_customer
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_bagian_name as e_partner_name,
                        id_company
                    FROM
                        tr_bagian
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_nama_karyawan as e_partner_name,
                        id_company
                    FROM
                        tr_karyawan
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_supplier_name as e_partner_name,
                        id_company
                    FROM
                        tr_supplier
                ) c on (b.id_partner = c.id_partner
                AND b.id_company = c.id_company)
                INNER JOIN tr_kas_bank d ON
                    (d.id = a.id_kas_bank
                    AND a.id_company = d.id_company)
                INNER JOIN tr_coa dd ON (d.i_coa = dd.i_coa)
                INNER JOIN tr_jenis_alokasi_hutang e ON
                    (e.id = 1)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.n_sisa > 0
                    $and
            UNION ALL
                SELECT
                    a.id,
                    b.id AS id_item,
                    a.i_document AS i_referensi,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_referensi,
                    c.e_customer_name AS e_customer,
                    2 AS id_jenis_alokasi,
                    e.e_jenis_name,
                    d.e_kas_name,
                    b.v_jumlah AS jumlah,
                    b.v_sisa AS sisa,
                    a.e_remark,
                    dd.f_open
                FROM
                    tm_giro_cair a
                INNER JOIN tm_giro_cair_item b ON
                    (b.id_document = a.id)
                INNER JOIN tr_customer c ON
                    (c.id = a.id_customer
                    AND a.id_company = c.id_company)
                INNER JOIN tr_kas_bank d ON
                    (d.id = a.id_kas_bank
                    AND a.id_company = d.id_company)
                INNER JOIN tr_coa dd ON (d.i_coa = dd.i_coa)
                INNER JOIN tr_jenis_alokasi_hutang e ON
                    (e.id = 2)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.v_sisa > 0
                    $and
            UNION ALL
                SELECT
                    a.id,
                    b.id AS id_item,
                    a.i_document AS i_referensi,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_referensi,
                    c.e_partner_name,
                    3 AS id_jenis_alokasi,
                    e.e_jenis_name,
                    d.e_kas_name,
                    b.n_nilai AS jumlah,
                    b.n_sisa AS sisa,
                    a.e_remark,
                    dd.f_open
                FROM
                    tm_kas_konversi_masuk a
                INNER JOIN tm_kas_konversi_masuk_item b ON
                    (b.id_document = a.id)
                INNER JOIN (
                    SELECT
                        id as id_partner,
                        e_customer_name as e_partner_name,
                        id_company,
                        'customer' as group_partner
                    FROM
                        tr_customer
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_bagian_name as e_partner_name,
                        id_company,
                        'bagian' as group_partner
                    FROM
                        tr_bagian
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_nama_karyawan as e_partner_name,
                        id_company,
                        'karyawan' as group_partner
                    FROM
                        tr_karyawan
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_supplier_name as e_partner_name,
                        id_company,
                        'supplier' as group_partner
                    FROM
                        tr_supplier
                ) c on (b.id_customer = c.id_partner
                AND b.id_company = c.id_company
                AND a.e_partner_type = c.group_partner)
                INNER JOIN tr_kas_bank d ON
                    (d.id = a.id_kas_bank
                    AND a.id_company = d.id_company)
                INNER JOIN tr_coa dd ON (d.i_coa = dd.i_coa)
                INNER JOIN tr_jenis_alokasi_hutang e ON
                    (e.id = 3)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.n_sisa > 0
                    $and) AS x
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(to_date(a.d_referensi, 'DD-MM-YYYY'), 'yyyymm'))
            ORDER BY
                4
        ",
            FALSE
        );

        $datatables->edit('jumlah', function ($data) {
            return number_format($data['jumlah']);
        });

        $datatables->edit('sisa', function ($data) {
            return number_format($data['sisa']);
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $iditem   = trim($data['id_item']);
            $idjenis  = trim($data['id_jenis_alokasi']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $f_open      = $data['f_open'];
            $data     = '';

            if (check_role($i_menu, 1) && ($id_closing == null || $f_open == 't')) {
                $data .= "<a href=\"#\" title='Tambah Data Alokasi' onclick='show(\"$folder/cform/tambah/$id/$dfrom/$dto/$idjenis/$iditem\",\"#main\"); return false;'><i class='ti-new-window'></i></a>";
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_item');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_jenis_alokasi');
        $datatables->hide('id_closing');
        $datatables->hide('f_open');
        return $datatables->generate();
    }

    /*----------  DATA HEADER KN  ----------*/
    /*
    * Bercocok Tanam Diprogram
    * Jenis Alokasi{
        Jika 1 = Transfer
        Jika 2 = Giro
        Jika 3 = Tunai
    }
    */

    public function get_data_referensi($dfrom, $dto, $folder, $id_menu)
    {
        $id_company = $this->session->userdata('id_company');
        $dfrom  = date('Y-m-d', strtotime($dfrom));
        $dto    = date('Y-m-d', strtotime($dto));

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT
                    0 AS NO,
                    tpi.i_pv_item AS id,
                    tpi.d_bukti,
                    to_char(tp.d_pv,'YYYYMM') AS i_periode,
                    tc.e_coa_name,
                    tp.i_pv_id,
                    tp.e_remark AS i_pv_id_old,
                    tpi.i_area,
                    ta.e_area,
                    trrt.e_pv_refference_type_name,
                    tpi.v_pv AS jumlah,
                    (tpi.v_pv - coalesce(x.v_jumlah,0)) AS sisa,
                    tpi.e_remark,
                    tc2.f_open,
                    k.id_closing,
                    '2040122' AS id_menu,
                    'ap-alokasihutang' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto
            FROM tm_pv_item tpi
            INNER JOIN tm_pv tp ON tp.i_pv = tpi.i_pv
            INNER JOIN tr_coa tc ON tc.id = tp.i_coa
            INNER JOIN tr_coa tc2 ON tc2.id = tpi.i_coa	AND tc2.f_alokasi_bank_keluar = 't'
            LEFT JOIN tr_pv_refference_type trrt ON	(trrt.i_pv_refference_type = tpi.i_pv_refference_type)
            LEFT JOIN tr_area ta ON	ta.id = tpi.i_area
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tp.d_pv, 'yyyymm'))
            LEFT JOIN (
                select i_pv_item, sum(v_jumlah) as v_jumlah from tm_alokasi_hutang
                where i_status in ('1', '2', '3', '6')
                group by 1
            ) x ON (x.i_pv_item = tpi.i_pv_item)
            WHERE tp.i_company = '$id_company'
                AND tp.i_status = '6'
                AND tpi.d_bukti BETWEEN '$dfrom' AND '$dto'
                AND (tpi.v_pv - coalesce(x.v_jumlah,0)) > 0
                /* AND tc2.e_coa_name ILIKE '%hutang dagang%' */
            ORDER BY tpi.i_pv_item DESC
        SQL;

        // var_dump($sql); die();

        $datatables->query($sql, FALSE);

        $datatables->edit('jumlah', function ($data) {
            return "Rp." . number_format($data['jumlah'], 0, ",", ".");
        });

        $datatables->edit('sisa', function ($data) {
            return "Rp." . number_format($data['sisa'], 0, ",", ".");
        });

        $datatables->edit('e_remark', function ($data) {
            $str = $data['e_remark'];
            return wordwrap($str, 35, "<br>\n", true);
        });

        /** Cek Hak Akses, Apakah User Bisa Edit */
        $datatables->add('action', function ($data) {
            $id         = trim($data['id']);
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $i_area     = $data['i_area'];
            $folder = $data['folder'];
            $id_menu = $data['id_menu'];
            $id_closing = $data['id_closing'];
            $f_open = $data['f_open'];
            $data       = '';

            if (check_role($id_menu, 1) && ($id_closing == null || $f_open == 't')) {
                $onclick = "show('$folder/cform/tambah/$id/$dfrom/$dto','#main'); return false;";
                $data .= "<a href='#' onclick=$onclick title='Tambah Data'><i class='fa fa-check-circle-o success darken-4 fa-lg mr-1'></i></a>";
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_periode');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_menu');
        $datatables->hide('i_area');
        $datatables->hide('folder');
        $datatables->hide('id_closing');
        $datatables->hide('f_open');
        return $datatables->generate();
    }

    public function getdataref($id, $idjenis, $iditem)
    {
        if ($idjenis == 1) {
            /*----------  Baca Transfer  ----------*/
            return $this->db->query("
                SELECT
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    b.n_sisa AS v_sisa,
                    c.id_partner,
                    c.i_partner,
                    c.e_partner_name,
                    c.e_partner_address,
                    c.e_city_name,
                    c.group_partner
                FROM
                    tm_kas_masuk_hutang a
                INNER JOIN tm_kas_masuk_hutang_item b ON
                    (b.id_document = a.id)
                INNER JOIN (
                    SELECT
                        a.id as id_partner,
                        a.i_customer as i_partner,
                        a.e_customer_name as e_partner_name,
                        a.e_customer_address as e_partner_address,
                        b.e_city_name,
                        a.id_company,
                        'customer' as group_partner
                    FROM
                        tr_customer a
                        INNER JOIN tr_city b ON (
                            a.id_city = b.id
                        )
                    UNION ALL
                    SELECT
                        id as id_partner,
                        i_bagian as i_partner,
                        e_bagian_name as e_partner_name,
                        i_lokasi as e_partner_address,
                        '' as e_city_name,
                        id_company,
                        'bagian' as group_partner
                    FROM
                        tr_bagian
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_nik as i_partner,
                        e_nama_karyawan as e_partner_name,
                        e_alamat as e_partner_address,
                        e_kota as e_city_name,
                        id_company,
                        'karyawan' as group_partner
                    FROM
                        tr_karyawan
                    UNION ALL
                    SELECT
                        id as id_partner,
                        i_supplier as i_partner,
                        e_supplier_name as e_partner_name,
                        e_supplier_address as e_partner_address,
                        e_supplier_city as e_city_name,
                        id_company,
                        'supplier' as group_partner
                    FROM
                        tr_supplier
                ) c on (b.id_partner = c.id_partner
                AND b.id_company = c.id_company)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.n_sisa > 0
                    AND a.id = '$id'
                    AND b.id = '$iditem'
                ", FALSE);
        } elseif ($idjenis == 2) {
            /*----------  Baca Giro  ----------*/
            return $this->db->query("
                SELECT
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    b.v_sisa,
                    a.id_customer as id_partner,
                    c.i_customer as i_partner,
                    c.e_customer_name as e_partner_name,
                    c.e_customer_address as e_partner_address,
                    c.id_city,
                    d.e_city_name,
                    'customer' as group_partner
                FROM
                    tm_giro_cair a
                INNER JOIN tm_giro_cair_item b ON
                    (b.id_document = a.id)
                INNER JOIN tr_customer c ON
                    (c.id = a.id_customer
                    AND a.id_company = c.id_company)
                INNER JOIN tr_city d ON
                    (d.id = c.id_city)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.v_sisa > 0
                    AND a.id = '$id'
                    AND b.id = '$iditem'
                ", FALSE);
        } elseif ($idjenis == 3) {
            /*----------  Baca Tunai (Konversi)  ----------*/
            return $this->db->query("
                SELECT
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    b.n_sisa AS v_sisa,
                    c.id_partner,
                    c.i_partner,
                    c.e_partner_name,
                    c.e_partner_address,
                    c.e_city_name,
                    c.group_partner
                FROM
                    tm_kas_konversi_masuk a
                INNER JOIN tm_kas_konversi_masuk_item b ON
                    (b.id_document = a.id)
                INNER JOIN (
                    SELECT
                        a.id as id_partner,
                        a.i_customer as i_partner,
                        a.e_customer_name as e_partner_name,
                        a.e_customer_address as e_partner_address,
                        b.e_city_name,
                        a.id_company,
                        'customer' as group_partner
                    FROM
                        tr_customer a
                        INNER JOIN tr_city b ON (
                            a.id_city = b.id
                        )
                    UNION ALL
                    SELECT
                        id as id_partner,
                        i_bagian as i_partner,
                        e_bagian_name as e_partner_name,
                        i_lokasi as e_partner_address,
                        '' as e_city_name,
                        id_company,
                        'bagian' as group_partner
                    FROM
                        tr_bagian
                    UNION ALL
                    SELECT
                        id as id_partner,
                        e_nik as i_partner,
                        e_nama_karyawan as e_partner_name,
                        e_alamat as e_partner_address,
                        e_kota as e_city_name,
                        id_company,
                        'karyawan' as group_partner
                    FROM
                        tr_karyawan
                    UNION ALL
                    SELECT
                        id as id_partner,
                        i_supplier as i_partner,
                        e_supplier_name as e_partner_name,
                        e_supplier_address as e_partner_address,
                        e_supplier_city as e_city_name,
                        id_company,
                        'supplier' as group_partner
                    FROM
                        tr_supplier
                ) c on (b.id_customer = c.id_partner
                AND b.id_company = c.id_company)
                WHERE
                    a.i_status = '6'
                    AND a.id_company = '$this->company'
                    AND b.n_sisa > 0
                    AND a.id = '$id'
                    AND b.id = '$iditem'
                ", FALSE);
        }
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        $this->db->select('a.id, a.i_bagian, e_bagian_name, i_type')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->id_company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_alokasi_kas_bank
            WHERE
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'AKB';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_alokasi_kas_bank
            WHERE
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yyyy') >= '$tahun'
            ", FALSE);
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
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_alokasi_kas_bank');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI REFERENSI  ----------*/

    public function referensi($cari, $idcustomer)
    {
        return $this->db->query("
            SELECT
                x.id,
                x.i_document,
                x.d_document,
                x.id_partner,
                x.i_status,
                x.v_sisa,
                x.id_company,
                x.groupfaktur
            FROM
            (
                SELECT DISTINCT
                    id,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') AS d_document,
                    id_customer as id_partner,
                    i_status,
                    v_sisa,
                    id_company,
                    'Faktur Penjualan' AS groupfaktur
                FROM
                    tm_nota_penjualan
                UNION ALL
                SELECT DISTINCT
                    id,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') AS d_document,
                    id_partner,
                    i_status,
                    v_sisa,
                    id_company,
                    'Faktur Penjualan Bahan Baku' AS groupfaktur
                FROM
                    tm_nota_penjualan_bb
            ) AS x
            WHERE
                x.i_status = '6'
                AND x.id_partner = '$idcustomer'
                AND x.v_sisa > 0
                AND x.i_document ILIKE '%$cari%'
                AND x.id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                2
        ", FALSE);

        // return $this->db->query("
        //     SELECT
        //         DISTINCT id,
        //         i_document,
        //         to_char(d_document, 'dd-mm-yyyy') AS d_document
        //     FROM
        //         tm_nota_penjtualan
        //     WHERE
        //         i_status = '6'
        //         AND id_customer = '$idcustomer'
        //         AND v_sisa > 0
        //         AND (i_document ILIKE '%$cari%')
        //         AND id_company = '$this->company'
        //     ORDER BY
        //         3,
        //         2
        //     ", FALSE);
    }

    /*----------  GET DETAIL REFERENSI  ----------*/

    public function getdetailref($idnota, $idcustomer)
    {
        return $this->db->query("
            SELECT
                x.id,
                x.i_document,
                x.d_document,
                x.id_partner,
                x.i_status,
                x.v_sisa,
                x.id_company,
                x.groupfaktur
            FROM
            (
                SELECT DISTINCT
                    id,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') AS d_document,
                    id_customer as id_partner,
                    i_status,
                    v_sisa,
                    id_company,
                    'Faktur Penjualan' AS groupfaktur
                FROM
                    tm_nota_penjualan
                UNION ALL
                SELECT DISTINCT
                    id,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') AS d_document,
                    id_partner,
                    i_status,
                    v_sisa,
                    id_company,
                    'Faktur Penjualan Bahan Baku' AS groupfaktur
                FROM
                    tm_nota_penjualan_bb
            ) AS x
            WHERE
                x.i_status = '6'
                AND x.id_partner = '$idcustomer'
                AND x.v_sisa > 0
                AND x.id = '$idnota'
                AND x.id_company = '" . $this->session->userdata('id_company') . "'
        ", FALSE);
        // return $this->db->query("
        //     SELECT
        //         DISTINCT id,
        //         i_document,
        //         to_char(d_document, 'dd-mm-yyyy') AS d_document,
        //         v_sisa
        //     FROM
        //         tm_nota_penjualan
        //     WHERE
        //         i_status = '6'
        //         AND id_customer = '$idcustomer'
        //         AND v_sisa > 0
        //         AND id = $idnota
        //         AND id_company = '$this->company'
        //     ", FALSE);
    }

    /*----------  RUNNING ID  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_alokasi_kas_bank');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    // public function insertheader($id,$idocument,$ddocument,$ibagian,$idcustomer,$ecustomer,$idreferensi,$idreferensiitem,$idjenis,$vjumlah,$vlebih,$eremarkh, $grouppartner)
    // {
    //     $data = array(
    //         'id'                  => $id,
    //         'id_company'          => $this->company,
    //         'i_document'          => $idocument,
    //         'd_document'          => $ddocument,
    //         'i_bagian'            => $ibagian,
    //         'id_customer'         => $idcustomer,
    //         'e_customer_name'     => $ecustomer,
    //         'id_referensi'        => $idreferensi,
    //         'id_referensi_detail' => $idreferensiitem,
    //         'id_jenis_alokasi'    => $idjenis,
    //         'v_jumlah'            => $vjumlah,
    //         'v_lebih'             => $vlebih,
    //         'e_remark'            => $eremarkh,
    //         'group_partner'       => $grouppartner,
    //     );
    //     var_dump($data); die();
    //     $this->db->insert('tm_alokasi_kas_bank', $data);
    // }

    public function ap_kurang()
    {
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        $sql = "SELECT ta.id, ta.i_coa, ta.e_coa_name
                FROM tr_coa ta
                WHERE ta.f_kurang_bayar_ap = TRUE
                ORDER BY ta.i_coa";


        return $this->db->query($sql);
    }

    public function ap_lebih()
    {
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        $sql = "SELECT ta.id, ta.i_coa, ta.e_coa_name
                FROM tr_coa ta
                WHERE ta.f_lebih_bayar_ap = TRUE
                ORDER BY ta.i_coa";


        return $this->db->query($sql);
    }

    public function insert_alokasi_hutang(
        $i_alokasi_id,
        $i_pv,
        $i_pv_item,
        $d_alokasi,
        $e_bank_name,
        $v_jumlah,
        $v_lebih,
        $id_company = null,
        $id_area,
        $id_supplier,
        $id_bagian,
        $v_jumlah_debet,
        $v_jumlah_kredit
    ) {
        $id_company = $this->session->userdata('id_company');

        $data = [
            'i_alokasi_id' => $i_alokasi_id,
            'i_pv' => $i_pv,
            'i_pv_item' => $i_pv_item,
            'd_alokasi' => $d_alokasi,
            'e_bank_name' => $e_bank_name,
            'v_jumlah' => $v_jumlah,
            'v_credit' => $v_jumlah_kredit,
            'v_debet' => $v_jumlah_debet,
            'v_lebih' => $v_lebih,
            'id_company' => $id_company,
            'id_area' => $id_area,
            'id_supplier' => $id_supplier,
            'id_bagian' => $id_bagian,
        ];

        $this->db->insert('tm_alokasi_hutang', $data);
    }

    /** untuk detail update keterangan saja */
    public function update_alokasi_hutang_item($id, $e_remark)
    {
        $data = [
            'e_remark' => $e_remark
        ];

        $this->db->where('i_alokasi_item', $id);
        $this->db->update('tm_alokasi_hutang_item', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idreferensi, $idreferensiitem, $idnota, $vbayar, $vsisa, $eremark, $groupfaktur)
    {
        $data = array(
            'id_company'          => $this->company,
            'id_document'         => $id,
            'id_referensi'        => $idreferensi,
            'id_referensi_detail' => $idreferensiitem,
            'id_referensi_nota'   => $idnota,
            'v_jumlah'            => $vbayar,
            'v_sisa'              => $vsisa,
            'e_remark'            => $eremark,
            'group_faktur'        => $groupfaktur
        );
        $this->db->insert('tm_alokasi_kas_bank_item', $data);
    }

    public function insert_alokasi_hutang_item(
        $i_alokasi,
        $i_alokasi_item = null,
        $i_pv_item,
        $id_nota,
        $d_nota,
        $v_jumlah,
        $v_sisa,
        $v_debet,
        $n_item_no = null,
        $e_remark,
        $id_company = null,
        $id_area,
        $table_name = null,
        $n_pph = 0,
        $v_pph = 0
    ) {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $v_debet = ($v_debet == '') ? null : $v_debet;

        $data = [
            'i_alokasi' => $i_alokasi,
            // 'i_alokasi_item' => $i_alokasi_item,
            'i_pv_item' => $i_pv_item,
            'id_nota' => $id_nota,
            'd_nota' => $d_nota,
            'v_jumlah' => $v_jumlah,
            'v_debet' => $v_debet,
            'v_sisa' => $v_sisa,
            'n_item_no' => $n_item_no,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
            'id_area' => $id_area,
            'table_name' => $table_name,
            'n_pph' => $n_pph,
            'v_pph' => $v_pph,
        ];

        if ($table_name != null) {
            $data['table_name'] = $table_name;
        }

        $this->db->insert('tm_alokasi_hutang_item', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query("
            SELECT
                a.id,
                a.id_referensi,
                a.id_referensi_detail,
                a.id_jenis_alokasi,
                a.i_bagian,
                e_bagian_name,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                CASE
                    WHEN a.id_jenis_alokasi = 1 THEN f.i_document
                    WHEN a.id_jenis_alokasi = 2 THEN g.i_document
                    WHEN a.id_jenis_alokasi = 3 THEN h.i_document
                END AS i_referensi,
                CASE
                    WHEN a.id_jenis_alokasi = 1 THEN to_char(f.d_document, 'dd-mm-yyyy')
                    WHEN a.id_jenis_alokasi = 2 THEN to_char(g.d_document, 'dd-mm-yyyy')
                    WHEN a.id_jenis_alokasi = 3 THEN to_char(h.d_document, 'dd-mm-yyyy')
                END AS d_referensi,
                a.id_customer,
                c.i_partner,
                c.e_partner_name,
                a.e_remark,
                a.i_status,
                a.v_jumlah,
                c.e_partner_address,
                c.e_city_name
            FROM
                tm_alokasi_kas_bank a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                AND a.id_company = b.id_company)
            INNER JOIN (
                SELECT
                    a.id AS id_partner,
                    a.i_customer AS i_partner,
                    a.e_customer_name AS e_partner_name,
                    a.e_customer_address AS e_partner_address,
                    b.e_city_name,
                    a.id_company
                FROM
                    tr_customer a
                    INNER JOIN tr_city b ON (a.id_city = b.id)
                UNION ALL
                SELECT
                    id AS id_partner,
                    i_bagian AS i_partner,
                    e_bagian_name AS e_partner_name,
                    i_lokasi As e_partner_address,
                    '' AS e_city_name,
                    id_company
                FROM
                    tr_bagian
                UNION ALL
                SELECT
                    id AS id_partner,
                    e_nik AS i_partner,
                    e_nama_karyawan AS e_partner_name,
                    e_alamat AS e_partner_address,
                    e_kota AS e_city_name,
                    id_company
                FROM
                    tr_karyawan
                UNION ALL
                SELECT
                    id AS id_partner,
                    i_supplier AS i_partner,
                    e_supplier_name AS e_partner_name,
                    e_supplier_address AS e_partner_address,
                    e_supplier_city AS e_city_name,
                    id_company
                FROM
                    tr_supplier
            ) c ON (a.id_customer = c.id_partner
            AND a.id_company = c.id_company)
            LEFT JOIN tm_kas_masuk_hutang f ON
                (f.id = a.id_referensi
                AND a.id_company = f.id_company)
            LEFT JOIN tm_giro_cair g ON
                (g.id = a.id_referensi
                AND a.id_company = g.id_company)
            LEFT JOIN tm_kas_konversi_masuk h ON
                (h.id = a.id_referensi
                AND a.id_company = h.id_company)
            WHERE
                a.id = $id
        ", FALSE);
    }

    public function data_header($id)
    {
        $sql = "SELECT tap.*,
                    tr.i_pv,
                    tr.i_pv_id,
                    tr.d_pv,
                    tb.e_bagian_name,
                    ta.e_area,
                    ts.e_supplier_name,
                    tc2.e_coa_name,
                    tap.v_jumlah
                    /*tri.v_pv_saldo + tap.v_jumlah AS v_pv_saldo*/
                FROM tm_alokasi_hutang tap
                INNER JOIN tm_alokasi_hutang_item tapi ON tapi.i_alokasi = tap.i_alokasi
                INNER JOIN tm_pv tr ON tr.i_pv = tap.i_pv
                INNER JOIN tm_pv_item tri ON tri.i_pv_item = tap.i_pv_item
                INNER JOIN tr_bagian tb ON tb.id = tap.id_bagian
                LEFT JOIN tr_area ta ON ta.id = tap.id_area
                INNER JOIN tr_supplier ts ON ts.id = tap.id_supplier
                INNER JOIN tr_coa tc2 ON tc2.id = tr.i_coa
                WHERE tap.i_alokasi = '$id'";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function data_detail($id)
    {
        // $sql = "SELECT tapi.*,
        //         tn.i_nota,
        //         tn.d_nota,
        //         tn.i_faktur_supplier,
        //         tn.v_sisa AS v_nilai,
        //         tap.v_lebih,
        //         tn.v_sisa + tapi.v_jumlah AS v_nota
        //         FROM tm_alokasi_hutang_item tapi
        //         INNER JOIN tm_alokasi_hutang tap ON tap.i_alokasi = tapi.i_alokasi
        //         LEFT JOIN tm_notabtb tn ON tn.id = tapi.id_nota AND (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb')
        //         WHERE tapi.i_alokasi = $id";

        $sql = <<<SQL
                SELECT tapi.*,
                tap.v_lebih,
                COALESCE (tn.i_nota, r1.i_document, r2.i_document, r3.i_document) AS i_nota,
                COALESCE (tn.d_faktur_supplier, r1.d_faktur_supplier, r2.d_faktur_supplier, r3.d_faktur_supplier) AS d_nota,
                COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier) AS i_faktur_supplier,
                CASE
                    WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa
                    WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa
                    WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa
                    WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa
                END  AS v_nilai,
                CASE
                    WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa + tapi.v_jumlah
                    WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa + tapi.v_jumlah
                    WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa + tapi.v_jumlah
                    WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa + tapi.v_jumlah
                END AS v_nota
                FROM tm_alokasi_hutang_item tapi
                INNER JOIN tm_alokasi_hutang tap ON tap.i_alokasi = tapi.i_alokasi
                LEFT JOIN tm_notabtb tn ON tn.id = tapi.id_nota AND (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb')
                LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_barang_jadi'
                LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_material'
                LEFT JOIN tm_faktur_makloon_panel r3 ON r3.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_panel'
                WHERE tapi.i_alokasi = $id
        SQL;

        return $this->db->query($sql);
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        return $this->db->query("
            SELECT DISTINCT
                a.*,
                b.v_sisa_nota,
                b.v_nota,
                b.i_nota,
                b.id_nota,
                b.d_nota,
                b.group_faktur
            FROM
                tm_alokasi_kas_bank_item a
                INNER JOIN tm_alokasi_kas_bank c ON (
                    a.id_document = c.id
                    AND a.id_company = c.id_company
                )
                INNER JOIN (
                    SELECT
                        id AS id_nota,
                        i_document AS i_nota,
                        to_char(d_document, 'dd-mm-yyyy') AS d_nota,
                        id_company,
                        v_sisa AS v_sisa_nota,
                        v_bersih AS v_nota,
                        'Faktur Penjualan' AS group_faktur,
                        id_customer as id_partner
                    FROM
                        tm_nota_penjualan
                    UNION ALL
                    SELECT
                        id AS id_nota,
                        i_document AS i_nota,
                        to_char(d_document, 'dd-mm-yyyy') AS d_nota,
                        id_company,
                        v_sisa AS v_sisa_nota,
                        v_bersih AS v_nota,
                        'Faktur Penjualan Bahan Baku' AS group_faktur,
                        id_partner
                    FROM
                        tm_nota_penjualan_bb
                ) b ON (a.id_referensi_nota = b.id_nota
                AND a.group_faktur = b.group_faktur
                AND c.id_customer = b.id_partner
                AND a.id_company = b.id_company)
            WHERE
                a.id_document = '$id'
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                a.id
        ", FALSE);
        // return $this->db->query("
        //     SELECT
        //         DISTINCT a.*,
        //         b.v_bersih AS v_sisa_nota,
        //         b.i_document AS i_nota,
        //         b.id AS id_nota,
        //         to_char(b.d_document, 'dd-mm-yyyy') AS d_nota
        //     FROM
        //         tm_alokasi_kas_bsank_item a
        //     INNER JOIN tm_nota_penjualan b ON
        //         (b.id = a.id_referensi_nota
        //         AND a.id_company = b.id_company)
        //     WHERE
        //         a.id_document = $id
        //     ORDER BY
        //         a.id
        // ", FALSE);
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_document');
        $this->db->from('tm_alokasi_kas_bank');
        $this->db->where('i_document <>', $kodeold);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian <>', $ibagianold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete('tm_alokasi_kas_bank_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $idocument, $ddocument, $ibagian, $idcustomer, $ecustomer, $idreferensi, $idreferensiitem, $idjenis, $vjumlah, $vlebih, $eremarkh)
    {
        $data = array(
            'id_company'          => $this->company,
            'i_document'          => $idocument,
            'd_document'          => $ddocument,
            'i_bagian'            => $ibagian,
            'id_customer'         => $idcustomer,
            'e_customer_name'     => $ecustomer,
            'id_referensi'        => $idreferensi,
            'id_referensi_detail' => $idreferensiitem,
            'id_jenis_alokasi'    => $idjenis,
            'v_jumlah'            => $vjumlah,
            'v_lebih'             => $vlebih,
            'e_remark'            => $eremarkh,
            'd_update'            => current_datetime()
        );
        $this->db->where('id', $id);
        $this->db->update('tm_alokasi_kas_bank', $data);
    }

    public function update_header($id, $d_alokasi)
    {
        $data = [
            'd_alokasi' => $d_alokasi
        ];

        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_hutang', $data);
    }

    /*----------  UPDATE SISA KN  ----------*/

    public function updatesisa($id)
    {
        $query = $this->db->query("
            SELECT
                a.id_referensi,
                a.id_referensi_detail,
                b.id_jenis_alokasi,
                sum(a.v_jumlah) AS v_jumlah
            FROM
                tm_alokasi_kas_bank_item a,
                tm_alokasi_kas_bank b
            WHERE
                a.id_document = b.id
                AND a.id_document = '$id'
                AND a.id_company = '$this->company'
            GROUP BY
                1,2,3
            ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->id_jenis_alokasi == 1) {
                    $nsisa = $this->db->query("
                        SELECT
                            n_sisa
                        FROM
                            tm_kas_masuk_hutang
                        WHERE
                            id              = '$key->id_referensi'
                            AND id_company  = '$this->company'
                            AND n_sisa      >= '$key->v_jumlah'
                        ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_kas_masuk_hutang
                            SET
                                n_sisa = n_sisa - $key->v_jumlah
                            WHERE
                                id              = '$key->id_referensi'
                                AND id_company  = '$this->company'
                                AND n_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                        $this->db->query("
                            UPDATE
                                tm_kas_masuk_hutang_item
                            SET
                                n_sisa = n_sisa - $key->v_jumlah
                            WHERE
                                id_document     = '$key->id_referensi'
                                AND id          = '$key->id_referensi_detail'
                                AND id_company  = '$this->company'
                                AND n_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                    } else {
                        die();
                    }
                } elseif ($key->id_jenis_alokasi == 2) {
                    $nsisa = $this->db->query("
                        SELECT
                            v_sisa
                        FROM
                            tm_giro_cair_item
                        WHERE
                            id              = '$key->id_referensi_detail'
                            AND id_document = '$key->id_referensi'
                            AND id_company  = '$this->company'
                            AND v_sisa      >= '$key->v_jumlah'
                        ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_giro_cair_item
                            SET
                                v_sisa = v_sisa - $key->v_jumlah
                            WHERE
                                id              = '$key->id_referensi_detail'
                                AND id_document = '$key->id_referensi'
                                AND id_company  = '$this->company'
                                AND v_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                    } else {
                        die();
                    }
                } elseif ($key->id_jenis_alokasi == 3) {
                    $nsisa = $this->db->query("
                        SELECT
                            n_sisa
                        FROM
                            tm_kas_konversi_masuk_item
                        WHERE
                            id              = '$key->id_referensi_detail'
                            AND id_document = '$key->id_referensi'
                            AND id_company  = '$this->company'
                            AND n_sisa      >= '$key->v_jumlah'
                        ", FALSE);

                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_kas_konversi_masuk
                            SET
                                n_sisa_document = n_sisa_document - $key->v_jumlah
                            WHERE
                                id              = '$key->id_referensi'
                                AND id_company  = '$this->company'
                                AND n_sisa_document >= '$key->v_jumlah'
                            ", FALSE);
                        $this->db->query("
                            UPDATE
                                tm_kas_konversi_masuk_item
                            SET
                                n_sisa = n_sisa - $key->v_jumlah
                            WHERE
                                id_document     = '$key->id_referensi'
                                AND id          = '$key->id_referensi_detail'
                                AND id_company  = '$this->company'
                                AND n_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                    } else {
                        die();
                    }
                }
            }
        }
    }

    /*----------  UPDATE SISA NOTA  ----------*/

    public function updatesisanota($id)
    {
        $query = $this->db->query("
            SELECT
                id_referensi_nota,
                v_jumlah,
                group_faktur
            FROM
                tm_alokasi_kas_bank_item
            WHERE
                id_document = '$id'
                AND id_company = '$this->company'
            ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $key) {
                if ($key->group_faktur == 'Faktur Penjualan') {
                    $nsisa = $this->db->query("
                        SELECT
                            v_sisa
                        FROM
                            tm_nota_penjualan
                        WHERE
                            id              = '$key->id_referensi_nota'
                            AND id_company  = '$this->company'
                            AND v_sisa      >= '$key->v_jumlah'
                    ", FALSE);
                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_nota_penjualan
                            SET
                                v_sisa = v_sisa - $key->v_jumlah
                            WHERE
                                id              = '$key->id_referensi_nota'
                                AND id_company  = '$this->company'
                                AND v_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                    } else {
                        die();
                    }
                } else if ($key->group_faktur ==  'Faktur Penjualan Bahan Baku') {
                    $nsisa = $this->db->query("
                        SELECT
                            v_sisa
                        FROM
                            tm_nota_penjualan_bb
                        WHERE
                            id              = '$key->id_referensi_nota'
                            AND id_company  = '$this->company'
                            AND v_sisa      >= '$key->v_jumlah'
                    ", FALSE);
                    if ($nsisa->num_rows() > 0) {
                        $this->db->query("
                            UPDATE
                                tm_nota_penjualan_bb
                            SET
                                v_sisa = v_sisa - $key->v_jumlah
                            WHERE
                                id              = '$key->id_referensi_nota'
                                AND id_company  = '$this->company'
                                AND v_sisa      >= '$key->v_jumlah'
                            ", FALSE);
                    } else {
                        die();
                    }
                }
            }
        }
    }

    /*----------  RUBAH STATUS  ----------*/

    // public function estatus($istatus)
    // {
    //     $this->db->select('e_status_name');
    //     $this->db->from('tr_status_document');
    //     $this->db->where('i_status',$istatus);
    //     return $this->db->get()->row()->e_status_name;
    // }

    // public function changestatus($id,$istatus)
    // {
    //     if ($istatus=='6') {
    //         $data = array(
    //             'i_status'  => $istatus,
    //             'e_approve' => $this->username,
    //             'd_approve' => date('Y-m-d'),
    //         );
    //     }else{
    //         $data = array(
    //             'i_status'  => $istatus,
    //         );
    //     }
    //     $this->db->where('id', $id);
    //     $this->db->update('tm_alokasi_kas_bank', $data);
    // }

    public function update_header_jumlah_bayar($id, $v_jumlah)
    {
        $data = [
            'v_jumlah' => $v_jumlah
        ];

        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_hutang', $data);
    }

    private function change_status_insert_menu_approve($id, $i_menu, $i_level, $username)
    {
        $now = date('Y-m-d');

        $sql = "INSERT INTO tm_menu_approve
                    (i_menu, i_level, i_document, e_approve, d_approve, e_database)
                VALUES
                    ('$i_menu','$i_level','$id','$username','$now','tm_alokasi_hutang')";

        $this->db->query($sql, FALSE);
    }

    private function change_status_get_status_approval($id, $i_menu)
    {
        $sql = "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
            FROM tm_alokasi_hutang a
            JOIN tr_menu_approve b on (b.i_menu = '$i_menu')
            WHERE a.i_alokasi = '$id'
            GROUP BY 1,2";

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

                /** update nota dan voucher */
                $this->update_action_approve($id);
            }

            $this->change_status_insert_menu_approve($id, $this->i_menu, $this->i_level, $this->username);
        }

        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_hutang', $data);
    }

    private function update_action_approve($id)
    {
        $all_item = $this->data_detail($id);

        foreach ($all_item->result() as $item) {
            $id_nota = $item->id_nota;
            $v_jumlah = $item->v_jumlah;
            $e_remark = $item->e_remark;


            if ($item->table_name == null || $item->table_name == '' || $item->table_name == 'tm_notabtb') {
                /** update sisa faktur pembelian */
                $sql = <<<SQL
                    UPDATE tm_notabtb
                        SET v_sisa = v_sisa - '$v_jumlah',
                        e_remark = '$e_remark'
                        /* i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '12' ELSE i_status END */
                        WHERE id = '$id_nota'
                SQL;
            } else {
                /** update sisa faktur makloon barang jadi / material / panel */
                $table_name = $item->table_name;
                $sql = <<<SQL
                    UPDATE $table_name SET v_sisa = v_sisa - '$v_jumlah',
                        e_remark = '$e_remark'
                        /* i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '12' ELSE i_status END */
                        WHERE id = '$id_nota'
                SQL;
            }

            $this->db->query($sql);

            /** update sisa kas bank */
            $i_pv_item = $item->i_pv_item;
            $sql = <<<SQL
                UPDATE tm_pv_item SET v_pv_saldo = v_pv_saldo - '$v_jumlah' WHERE i_pv_item = '$i_pv_item'
            SQL;
            $this->db->query($sql, FALSE);
        }
    }

    public function checkSisa($id)
    {
        $id_company  = $this->session->userdata('id_company');

        $dataNota = $this->db->query("
            select i_alokasi, id_nota, v_jumlah, table_name from tm_alokasi_hutang_item
            where i_alokasi = ? and id_company = ?
        ", [$id, $id_company]);

        if ($dataNota->num_rows() > 0) {
            foreach ($dataNota->result() as $item) {

                // CEK SISA NOTA
                if ($item->table_name == 'tm_notabtb') {
                    $cekSisaNota = $this->db->query("
                        SELECT i_nota as i_document, v_sisa
                        FROM tm_notabtb
                        WHERE id = ? AND id_company = ?
                    ", [$item->id_nota, $id_company])->row();
                } else {
                    $cekSisaNota = $this->db->query("
                        SELECT i_document, v_sisa
                        FROM $item->table_name
                        WHERE id = ? AND id_company = ?
                    ", [$item->id_nota, $id_company])->row();
                }

                if ($cekSisaNota && $cekSisaNota->v_sisa < $item->v_jumlah) {
                    $response = [
                        'status' => false,
                        'message' => 'Nilai alokasi nota ' . $cekSisaNota->i_document . ' melebihi saldo tersedia!'
                    ];
                    return $response;
                }
            }
        }

        $dataPV = $this->db->query("
            select i_alokasi, i_pv_item, sum(v_jumlah) as v_jumlah from tm_alokasi_hutang_item
            where i_alokasi = ? and id_company = ?
            group by 1,2
        ", [$id, $id_company])->row();

        if ($dataPV) {
            $cekRV = $this->db->query("
                select v_pv_saldo from tm_pv_item where i_pv_item = ?
            ", [$dataPV->i_pv_item])->row();

            if ($dataPV->v_jumlah > $cekRV->v_pv_saldo) {
                $response = [
                    'status' => false,
                    'message' => 'Total Jumlah Bayar alokasi melebihi saldo PV yang tersedia!'
                ];
                return $response;
            }
        }

        $response = [
            'status' => true,
            'message' => null
        ];
        return $response;
    }

    /*----------  END RUBAH STATUS  ----------*/

    public function get_data_pv($id)
    {
        $sql = "SELECT
                a.i_pv_id,
                a.i_pv,
                b.i_pv_item,
                b.d_bukti,
                a.i_area,
                c.e_area,
                d.e_coa_name,
                b.v_pv,
                /*b.v_pv_saldo*/
                (b.v_pv - coalesce(x.v_jumlah,0)) AS v_pv_saldo
            FROM tm_pv a
            INNER JOIN tm_pv_item b ON (b.i_pv = a.i_pv)
            INNER JOIN tr_area c ON (c.id = a.i_area)
            INNER JOIN tr_coa d ON (d.id = a.i_coa)
            LEFT JOIN (
                select i_pv_item, sum(v_jumlah) as v_jumlah from tm_alokasi_hutang
                where i_status in ('1', '2', '3', '6')
                group by 1
            ) x ON (x.i_pv_item = b.i_pv_item)
            WHERE b.i_pv_item = '$id'";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function area()
    {
        $id_company = $this->session->userdata('id_company');
        $username = $this->session->userdata('username');

        $where = "WHERE tua.id_company = '$id_company' AND tua.username = '$username'";

        $sql = "SELECT ta.id, ta.i_area, ta.e_area
                FROM tm_user_area tua
                INNER JOIN tr_area ta ON ta.i_area = tua.i_area
                $where";


        return $this->db->query($sql);
    }

    public function get_all_customer($q = '', $id_area = null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = " AND id_company = '$id_company'";

        if ($id_area != null) {
            $where .= " AND id_area = $id_area";
        }

        if ($q != '') {
            $where .= " AND e_customer_name ILIKE '%$q%'";
        }

        $sql = "SELECT *
                FROM tr_customer tc
                WHERE f_status = 't' $where";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen($id_bagian, $tanggal)
    {

        $kode = 'AH';

        // $i_bagian = $this->get_bagian($id_bagian)->row()->i_bagian;

        /** reformat tanggal dd-mm-yyyy ke yyyy-mm-dd */
        $_tanggal = date('Y-m-d', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');

        $e_periode = date('Y-m', strtotime($_tanggal));
        $where_tanggal = " AND to_char(d_alokasi, 'yyyy-mm') = '$e_periode'";
        $periode = date('ym', strtotime($tanggal));

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_alokasi_id FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_alokasi_hutang a
            WHERE id_bagian = '$id_bagian'
                AND id_company = '$id_company'
                $where_tanggal
                AND i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function get_nota($search = '', $id_supplier, $id_company)
    {
        $sql = <<<SQL
                SELECT a.id, a.i_nota AS i_document, a.i_faktur_supplier, 'tm_notabtb' AS table_name
                FROM tm_notabtb a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier  AND b.id_company = a.id_company
                WHERE a.i_status in ('11', '6')
                    AND b.id = $id_supplier
                    AND a.id_company = $id_company
                    AND (a.i_nota ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                    AND v_sisa > 0
                UNION ALL
                SELECT a.id, a.i_document, a.i_faktur_supplier, 'tm_faktur_makloon_barang_jadi' AS table_name
                FROM tm_faktur_makloon_barang_jadi a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.i_status in ('11', '6')
                    AND b.id = $id_supplier
                    AND a.id_company = $id_company
                    AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                    AND a.v_sisa > 0
                UNION ALL
                SELECT a.id, a.i_document, a.i_faktur_supplier, 'tm_faktur_makloon_material' AS table_name
                FROM tm_faktur_makloon_material a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.i_status in ('11', '6')
                    AND b.id = $id_supplier
                    AND a.id_company = $id_company
                    AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                    AND a.v_sisa > 0
                UNION ALL
                SELECT a.id, a.i_document, a.i_faktur_supplier, 'tm_faktur_makloon_panel' AS table_name
                FROM tm_faktur_makloon_panel a
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                WHERE a.i_status in ('11', '6')
                    AND b.id = $id_supplier
                    AND a.id_company = $id_company
                    AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                    AND a.v_sisa > 0
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function get_detail_nota($id_nota, $table_name)
    {
        // default ambil data ke tm_notabtb
        $sql = <<<SQL
                SELECT d_nota, v_sisa, 0 v_pph, GREATEST (v_total,v_total_net) AS v_total_netto, 0 AS n_pph
                FROM tm_notabtb WHERE id = '$id_nota'
            SQL;


        if ($table_name != 'tm_notabtb') {
            /** dari makloon */
            $sql = <<<SQL
                    SELECT d_document AS d_nota, a.v_total_netto, a.v_sisa,
                    /* round(v_sisa/tta.n_dpp*b.v_tarif_pph) as v_pph, */
                    b.n_tarif as n_pph,
                    round(a.v_total_dpp * b.n_tarif/ 100) as v_pph
                    FROM $table_name a
                    JOIN tr_supplier b ON b.id = a.id_supplier
                    JOIN tr_tax_amount tta ON (tta.d_start<= a.d_document AND tta.d_finish>=a.d_document)
                    WHERE a.id = '$id_nota'
                SQL;
        }

        return $this->db->query($sql, FALSE);
    }

    public function serverside_list_nota($id_supplier)
    {
        $id_company  = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = "
            with cte as (
                SELECT
                    a.id as id_nota,
                    coalesce(a.i_faktur_supplier, a.i_nota) AS i_document,
                    d_nota,
                    GREATEST (v_total,v_total_net) AS v_total_netto,
                    v_sisa,
                    'Rp ' || to_char(v_sisa, 'FM999,999,999,999') AS v_sisa_rp,
                    0 AS n_pph,
                    0 v_pph,
                    'tm_notabtb' AS table_name,
                    i_status,
                    a.id_company,
                    b.id as id_supplier
                FROM tm_notabtb a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier  AND b.id_company = a.id_company
                UNION ALL
                SELECT
                    a.id as id_nota,
                    coalesce(a.i_faktur_supplier, a.i_document) as i_document,
                    a.d_document AS d_nota,
                    a.v_total_netto,
                    a.v_sisa,
                    'Rp ' || to_char(a.v_sisa, 'FM999,999,999,999') AS v_sisa_rp,
                    b.n_tarif as n_pph,
                    round(a.v_total_dpp * b.n_tarif/ 100) as v_pph,
                    'tm_faktur_makloon_barang_jadi' AS table_name,
                    i_status,
                    a.id_company,
                    b.id as id_supplier
                FROM tm_faktur_makloon_barang_jadi a
                JOIN tr_supplier b ON b.id = a.id_supplier
                JOIN tr_tax_amount tta ON (tta.d_start<= a.d_document AND tta.d_finish>=a.d_document)
                UNION ALL
                SELECT
                    a.id as id_nota,
                    coalesce(a.i_faktur_supplier, a.i_document) as i_document,
                    a.d_document AS d_nota,
                    a.v_total_netto,
                    a.v_sisa,
                    'Rp ' || to_char(a.v_sisa, 'FM999,999,999,999') AS v_sisa_rp,
                    b.n_tarif as n_pph,
                    round(a.v_total_dpp * b.n_tarif/ 100) as v_pph,
                    'tm_faktur_makloon_material' AS table_name,
                    i_status,
                    a.id_company,
                    b.id as id_supplier
                FROM tm_faktur_makloon_material a
                JOIN tr_supplier b ON b.id = a.id_supplier
                JOIN tr_tax_amount tta ON (tta.d_start<= a.d_document AND tta.d_finish>=a.d_document)
                UNION ALL
                SELECT
                    a.id as id_nota,
                    coalesce(a.i_faktur_supplier, a.i_document) as i_document,
                    a.d_document AS d_nota,
                    a.v_total_netto,
                    a.v_sisa,
                    'Rp ' || to_char(a.v_sisa, 'FM999,999,999,999') AS v_sisa_rp,
                    b.n_tarif as n_pph,
                    round(a.v_total_dpp * b.n_tarif/ 100) as v_pph,
                    'tm_faktur_makloon_panel' AS table_name,
                    i_status,
                    a.id_company,
                    b.id as id_supplier
                FROM tm_faktur_makloon_panel a
                JOIN tr_supplier b ON b.id = a.id_supplier
                JOIN tr_tax_amount tta ON (tta.d_start<= a.d_document AND tta.d_finish>=a.d_document)
            ) select id_nota, i_document, d_nota,
            'Rp ' || to_char(v_total_netto, 'FM999,999,999,999') AS v_total_netto_rp,
            v_total_netto, v_sisa, v_sisa_rp, n_pph, v_pph, table_name from cte
            WHERE i_status = '6' and v_sisa > 0
            AND id_supplier = $id_supplier
            AND id_company = $id_company
        ";

        $datatables->query($sql);

        $datatables->edit('id_nota', function ($data) {

            $nota = $data['id_nota']  . "|" . $data['table_name'];

            $data = '
                    <div class="form-check text-center">
                        <label class="custom-control custom-control-inline">
                        <input type="checkbox"
                            class="cekbok form-check-input single-checkbox big-check"
                            data-id_nota="' . $nota . '"
                            data-i_document="' . $data['i_document'] . '"
                            data-d_nota="' . $data['d_nota'] . '"
                            data-v_total_netto="' . $data['v_total_netto'] . '"
                            data-v_sisa="' . $data['v_sisa'] . '"
                            data-n_pph="' . $data['n_pph'] . '"
                            data-v_pph="' . $data['v_pph'] . '"
                            data-table_name="' . $data['table_name'] . '"
                        >
                        </label>
                    </div>
                    ';

            return $data;
        });

        $datatables->hide('v_sisa');
        $datatables->hide('n_pph');
        $datatables->hide('v_total_netto');
        $datatables->hide('table_name');

        return $datatables->generate();
    }

    public function get_bagian($id_bagian)
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE id = '$id_bagian'
        SQL;

        return $this->db->query($sql);
    }

    public function get_all_supplier($q = '', $id_area = null)
    {
        $id_company = $this->session->userdata('id_company');

        $where = "SELECT distinct b.id
                FROM tm_notabtb a
                INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier  AND b.id_company = a.id_company
                WHERE a.i_status IN ('11', '6')
                    AND a.id_company = $id_company
                    and a.v_sisa > 0
                UNION ALL
                SELECT distinct a.id_supplier
                FROM tm_faktur_makloon_barang_jadi a
                WHERE a.i_status IN ('11', '6')
                    AND a.id_company = $id_company
                    and a.v_sisa > 0
                UNION ALL
                SELECT distinct a.id_supplier
                FROM tm_faktur_makloon_material a
                WHERE a.i_status IN ('11', '6')
                    AND a.id_company = $id_company
                    and a.v_sisa > 0
                UNION ALL
                SELECT distinct a.id_supplier
                FROM tm_faktur_makloon_panel a
                WHERE a.i_status IN ('11', '6')
                    AND a.id_company = $id_company
                    and a.v_sisa > 0";

        $sql = <<<SQL
            SELECT *
            FROM tr_supplier ts
            WHERE ts.id_company = '$this->id_company'
                AND ts.f_status = 't'
                AND (ts.e_supplier_name ILIKE '%$q%' OR ts.i_supplier ILIKE '%$q%')
                AND ts.id in ($where)
            order by ts.e_supplier_name
        SQL;

        return $this->db->query($sql);
    }

    public function restore_alokasi($id)
    {
        $all_item = $this->data_detail($id);

        foreach ($all_item->result() as $item) {
            $id_nota = $item->id_nota;
            $v_jumlah = $item->v_jumlah;
            $e_remark = $item->e_remark;

            if ($item->table_name == null || $item->table_name == '' || $item->table_name == 'tm_notabtb') {
                /** update sisa faktur pembelian */
                $sql = <<<SQL
                    UPDATE tm_notabtb
                        SET v_sisa = v_sisa + '$v_jumlah',
                        e_remark = '$e_remark'/* ,
                        i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '6' ELSE i_status END */
                        WHERE id = '$id_nota'
                SQL;
            } else {
                /** update sisa faktur makloon barang jadi / material / panel */
                $table_name = $item->table_name;
                $sql = <<<SQL
                    UPDATE $table_name SET v_sisa = v_sisa + '$v_jumlah',
                        e_remark = '$e_remark'/* ,
                        i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '6' ELSE i_status END */
                        WHERE id = '$id_nota'
                SQL;
            }
            $this->db->query($sql);

            /** update sisa kas bank */
            $i_pv_item = $item->i_pv_item;
            $sql = <<<SQL
                UPDATE tm_pv_item SET v_pv_saldo = v_pv_saldo + '$v_jumlah' WHERE i_pv_item = '$i_pv_item'
            SQL;
            $this->db->query($sql, FALSE);
        }
    }
}
/* End of file Mmaster.php */
