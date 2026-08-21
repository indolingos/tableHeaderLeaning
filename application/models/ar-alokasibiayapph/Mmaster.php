<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA ALOKASI BIAYA PPH  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto, $estatus)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        $encrypted_estatus = encrypt_url($estatus);

        $where = '';
        if ($estatus != '') {
            $where = "a.i_status in('$estatus')";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() OVER () AS NO,
                a.i_alokasi as id,
                a.i_alokasi_id as i_document,
                to_char(a.d_alokasi, 'dd-mm-yyyy') AS d_document,
                to_char(a.d_bukti_potong, 'dd-mm-yyyy') AS d_bukti_potong,
                b.e_supplier_customer_name,
                a.i_bukti,
                a.v_bukti_potong,
                a.v_bayar,
                a.e_remark,
                a.f_jenis_alokasi,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                a.i_approve_urutan,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$encrypted_estatus' as e_status
            FROM
                tm_alokasi_biaya_pph a
            INNER JOIN (
                select id, e_customer_name as e_supplier_customer_name, 'tr_customer' as e_table_name FROM tr_customer
                where id_company = $this->company
                union
                select id, e_supplier_name as e_supplier_customer_name, 'tr_supplier' as e_table_name FROM tr_supplier
                where id_company = $this->company
                order by 1 asc
            ) b on b.id||b.e_table_name = a.id_supplier_customer||a.e_table_name
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian c on (c.id = a.id_bagian)
            LEFT JOIN public.tr_menu_approve e on 
                (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_alokasi, 'yyyymm'))
            WHERE
                a.i_status <> '5'
                AND a.id_company = $this->company
                AND d_alokasi BETWEEN '$dfrom' AND '$dto'
                AND c.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
                $where
            ORDER BY a.i_alokasi desc
        ", FALSE);

        $datatables->edit('v_bukti_potong', function ($data) {
            $v_bukti_potong = $data['v_bukti_potong'];
            return number_format($v_bukti_potong);
        });

        $datatables->edit('v_bayar', function ($data) {
            $v_bayar = $data['v_bayar'];
            return number_format($v_bayar);
        });

        $datatables->edit('f_jenis_alokasi', function ($data) {
            $f_jenis_alokasi = $data['f_jenis_alokasi'];
            if ($f_jenis_alokasi == 't') {
                $color = 'danger';
                $label = 'Penjualan';
            } else {
                $color = 'info';
                $label = 'Pembelian';
            }
            return '<span class="label label-' . $color . ' label-rouded">' . $label . '</span>';
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $data['e_departement_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $ddocument = $data['d_document'];
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $estatus = $data['e_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing = $data['id_closing'];
            $data = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$estatus/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$estatus\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('e_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('i_approve_urutan');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function getStatus($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto = date('Y-m-d', strtotime($dto));
        return $this->db->query("SELECT DISTINCT
        CASE WHEN a.i_status = '2' THEN
            e_status_name || ' ' || l.e_level_name
        ELSE
            e_status_name
        END as e_status_name
        FROM
            tm_alokasi_biaya_pph a
        INNER JOIN tr_bagian b ON
            (a.id_bagian = b.id)
        INNER JOIN tr_status_document d ON
            (d.i_status = a.i_status)
        LEFT JOIN public.tr_menu_approve e on 
            (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
        LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
        LEFT JOIN public.tr_departement td on (e.i_departement = td.i_departement)
        WHERE
            a.i_status <> '5'
            AND a.id_company = $this->company
            AND d_alokasi BETWEEN '$dfrom' AND '$dto'
            AND b.i_bagian IN (SELECT
                    i_bagian
                FROM
                    tr_departement_cover
                WHERE
                    i_departement = '$this->departement'
                    AND username = '$this->username'
                    AND id_company = $this->company)");
    }

    public function supplier_customer($cari, $f_jenis_alokasi)
    {
        if ($f_jenis_alokasi) {
            $sql = <<<SQL
                SELECT id, i_customer as i_supplier_customer, e_customer_name as e_supplier_customer_name, 'tr_customer' as e_table_name
                FROM tr_customer
                WHERE id_company = $this->id_company and f_status = 't' and (i_customer ilike '%$cari%' OR e_customer_name ilike '%$cari%')
            SQL;
        } else {
            $sql = <<<SQL
                SELECT id, i_supplier as i_supplier_customer, e_supplier_name as e_supplier_customer_name, 'tr_supplier' as e_table_name
                FROM tr_supplier
                WHERE id_company = $this->id_company and f_status = 't' and (i_supplier ilike '%$cari%' OR e_supplier_name ilike '%$cari%') and i_supplier_group = 'KTG02'
            SQL;
        }
        return $this->db->query($sql);
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian($i_type)
    {
        /* in ('14','15') 14 AR = 15 AP */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND c.i_type = '$i_type'
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $f_jenis_alokasi)
    {
        $kode = 'AH';
        if (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_alokasi_id, 9, 4)) AS max 
                FROM tm_alokasi_biaya_pph
                WHERE to_char (d_alokasi, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND f_jenis_alokasi = '$f_jenis_alokasi'
                AND id_company = '$this->id_company'
                AND i_alokasi_id ILIKE '$kode%'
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    /*----------  CEK DOKUMEN SUDAH ADA  ----------*/

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_alokasi_id');
        $this->db->from('tm_alokasi_biaya_pph');
        $this->db->where('i_alokasi_id', $kode);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  BACA NOTA  ----------*/

    public function nota($cari, $f_jenis_alokasi, $id_supplier_customer)
    {
        if ($f_jenis_alokasi) {
            $sql = <<<SQL
                SELECT DISTINCT
                    a.id,
                    i_document_new as i_document,
                    to_char(d_document, 'dd-mm-yyyy') as d_document,
                    '' as i_faktur_supplier,
                    v_bersih as v_nota_netto,
                    v_sisa - round(v_dpp * (n_tarif/100),0) as v_nota_sisa,
                    v_dpp as v_nota_dpp,
                    round(v_dpp * (n_tarif/100),0) as v_biaya_pph,
                    'tm_nota_penjualan' as e_table_name
                FROM
                    tm_nota_penjualan a
                INNER JOIN public.company b on b.id = a.id_company
                WHERE
                    a.i_status = '6'
                    AND (i_document ILIKE '%$cari%' 
                    OR d_document::text ILIKE '%$cari%')
                    AND a.id_company = $this->company
                    AND a.id_customer = $id_supplier_customer
                    AND a.f_jasa = 't'
                    and a.v_sisa > 0
                    AND a.id||'tm_nota_penjualan' NOT IN (
                        SELECT a.id_nota||a.e_table_name 
                        FROM tm_alokasi_biaya_pph_item a
                        INNER JOIN tm_alokasi_biaya_pph b on b.i_alokasi = a.i_alokasi
                        WHERE b.id_company = $this->company and b.i_status in ('1','2','3','6')
                    )
                ORDER BY i_document
            SQL;
        } else {
            $sql = <<<SQL
                select * FROM (
                    SELECT DISTINCT
                        a.id,
                        i_document,
                        to_char(d_document, 'dd-mm-yyyy') as d_document,
                        concat(' - ', i_faktur_supplier) as i_faktur_supplier,
                        v_total_netto as v_nota_netto,
                        v_sisa - round(v_total_dpp * (n_tarif/100),0) as v_nota_sisa,
                        v_total_dpp as v_nota_dpp,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                        'tm_faktur_makloon_barang_jadi' as e_table_name
                    FROM
                        tm_faktur_makloon_barang_jadi a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE
                        a.i_status IN ('6','11')
                        AND (i_document ILIKE '%$cari%' 
                        OR d_document::text ILIKE '%$cari%'
                        OR i_faktur_supplier ILIKE '%$cari%')
                        AND a.id_company = $this->company
                        AND a.id_supplier = $id_supplier_customer
                        and a.v_sisa > 0
                    UNION
                    SELECT DISTINCT
                        a.id,
                        i_faktur_supplier as i_document,
                        to_char(d_document, 'dd-mm-yyyy') as d_document,
                        concat(' - ', i_faktur_supplier) as i_faktur_supplier,
                        v_total_netto as v_nota_netto,
                        v_sisa - round(v_total_dpp * (n_tarif/100),0) as v_nota_sisa,
                        v_total_dpp as v_nota_dpp,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                        'tm_faktur_makloon_material' as e_table_name
                    FROM
                        tm_faktur_makloon_material a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE
                        a.i_status IN ('6','11')
                        AND (i_document ILIKE '%$cari%' 
                        OR d_document::text ILIKE '%$cari%'
                        OR i_faktur_supplier ILIKE '%$cari%')
                        AND a.id_company = $this->company
                        AND a.id_supplier = $id_supplier_customer
                        and a.v_sisa > 0
                    ORDER BY i_document
                ) a
                WHERE a.id||a.e_table_name NOT IN (
                    SELECT a.id_nota||a.e_table_name 
                    FROM tm_alokasi_biaya_pph_item a
                    INNER JOIN tm_alokasi_biaya_pph b on b.i_alokasi = a.i_alokasi
                    WHERE b.id_company = $this->company and b.i_status in ('1','2','3','6')
                )
                ORDER BY i_document
            SQL;
        }
        return $this->db->query($sql, FALSE);
    }

    public function serverside_list_nota($id_supplier_customer, $f_jenis_alokasi, $i_alokasi)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $and = '';
        if ($i_alokasi) {
            $and = " AND a.i_alokasi <> $i_alokasi";
        }

        if ($f_jenis_alokasi) {
            $sql = <<<SQL
                SELECT DISTINCT
                    a.id,
                    coalesce(i_document_new, i_document) as i_document,
                    to_char(d_document, 'dd-mm-yyyy') as d_document,
                    '' as i_faktur_supplier,
                    v_bersih as v_nota_netto,
                    v_sisa - round(v_dpp * (n_tarif/100),0) as v_nota_sisa,
                    v_dpp as v_nota_dpp,
                    round(v_dpp * (n_tarif/100),0) as v_biaya_pph,
                    'tm_nota_penjualan' as e_table_name
                FROM
                    tm_nota_penjualan a
                INNER JOIN public.company b on b.id = a.id_company
                WHERE
                    a.i_status = '6'
                    AND a.id_company = $this->company
                    AND a.id_customer = $id_supplier_customer
                    AND a.f_jasa = 't'
                    AND a.id||'tm_nota_penjualan' NOT IN (
                        SELECT a.id_nota||a.e_table_name 
                        FROM tm_alokasi_biaya_pph_item a
                        INNER JOIN tm_alokasi_biaya_pph b on b.i_alokasi = a.i_alokasi
                        WHERE b.id_company = $this->company and b.i_status in ('1','2','3','6')
                        $and
                    )
                ORDER BY i_document
            SQL;
        } else {
            $sql = <<<SQL
                select * FROM (
                    SELECT DISTINCT
                        a.id,
                        coalesce(i_faktur_supplier, i_document) as i_document,
                        to_char(d_document, 'dd-mm-yyyy') as d_document,
                        concat(' - ', i_faktur_supplier) as i_faktur_supplier,
                        v_total_netto as v_nota_netto,
                        v_sisa - round(v_total_dpp * (n_tarif/100),0) as v_nota_sisa,
                        v_total_dpp as v_nota_dpp,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                        'tm_faktur_makloon_barang_jadi' as e_table_name
                    FROM
                        tm_faktur_makloon_barang_jadi a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE
                        a.i_status IN ('6','11')
                        AND a.id_company = $this->company
                        AND a.id_supplier = $id_supplier_customer
                    UNION
                    SELECT DISTINCT
                        a.id,
                        coalesce(i_faktur_supplier, i_document) as i_document,
                        to_char(d_document, 'dd-mm-yyyy') as d_document,
                        concat(' - ', i_faktur_supplier) as i_faktur_supplier,
                        v_total_netto as v_nota_netto,
                        v_sisa - round(v_total_dpp * (n_tarif/100),0) as v_nota_sisa,
                        v_total_dpp as v_nota_dpp,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                        'tm_faktur_makloon_material' as e_table_name
                    FROM
                        tm_faktur_makloon_material a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE
                        a.i_status IN ('6','11')
                        AND a.id_company = $this->company
                        AND a.id_supplier = $id_supplier_customer
                    ORDER BY i_document
                ) a
                WHERE a.id||a.e_table_name NOT IN (
                    SELECT a.id_nota||a.e_table_name 
                    FROM tm_alokasi_biaya_pph_item a
                    INNER JOIN tm_alokasi_biaya_pph b on b.i_alokasi = a.i_alokasi
                    WHERE b.id_company = $this->company and b.i_status in ('1','2','3','6')
                    $and
                )
                ORDER BY i_document
            SQL;
        }

        $query = "
            WITH cte as (
                $sql
            ) select
                id,
                i_document,
                d_document,
                i_faktur_supplier,
                v_nota_netto,
                'Rp ' || to_char(v_nota_netto, 'FM999,999,999,999') AS v_nota_netto_rp,
                v_nota_sisa,
                'Rp ' || to_char(v_nota_sisa, 'FM999,999,999,999') AS v_nota_sisa_rp,
                v_nota_dpp,
                'Rp ' || to_char(v_nota_dpp, 'FM999,999,999,999') AS v_nota_dpp_rp,
                v_biaya_pph,
                'Rp ' || to_char(v_biaya_pph, 'FM999,999,999,999') AS v_biaya_pph_rp,
                e_table_name
            from cte
        ";

        $datatables->query($query);

        $datatables->edit('id', function ($data) {

            $nota = $data['id'];

            $data = '
                    <div class="form-check text-center">
                        <label class="custom-control custom-control-inline">
                        <input type="checkbox"
                            class="cekbok form-check-input single-checkbox big-check"
                            data-id_nota="' . $nota . '"
                            data-i_document="' . $data['i_document'] . '"
                            data-d_nota="' . $data['d_document'] . '"
                            data-i_faktur_supplier="' . $data['i_faktur_supplier'] . '"
                            data-v_nota_netto="' . $data['v_nota_netto'] . '"
                            data-v_nota_sisa="' . $data['v_nota_sisa'] . '"
                            data-v_nota_dpp="' . $data['v_nota_dpp'] . '"
                            data-v_biaya_pph="' . $data['v_biaya_pph'] . '"
                            data-e_table_name="' . $data['e_table_name'] . '"
                        >
                        </label>
                    </div>
                    ';

            return $data;
        });

        $datatables->hide('v_nota_netto');
        $datatables->hide('v_nota_sisa');
        $datatables->hide('v_nota_dpp');
        $datatables->hide('v_nota_dpp_rp');
        $datatables->hide('v_biaya_pph');
        $datatables->hide('e_table_name');
        $datatables->hide('i_faktur_supplier');

        return $datatables->generate();
    }

    /*----------  GET DETAIL NOTA  ----------*/

    public function getproduct($idproduct, $ddocument)
    {
        $dberlaku = date('Y-m-d', strtotime($ddocument));
        $dakhir = date('Y-m-d', strtotime('+1 year', strtotime($ddocument))); /*tambah tanggal sebanyak 1 tahun*/
        $periode = date('Ym', strtotime($ddocument));

        return $this->db->query(
            "SELECT
                x.*
            FROM
                (
                SELECT
                    a.id_company,
                    a.id AS id_product,
                    a.i_product_base,
                    a.e_product_basename,
                    b.v_price,
                    b.d_berlaku,
                    CASE
                        WHEN d_akhir ISNULL THEN '$dakhir'
                        ELSE d_akhir
                    END AS d_akhir,
                    '$periode' AS periode
                FROM
                    tr_product_base a
                INNER JOIN (
                        SELECT a.id_product_base, a.id_company, round(a.v_price * c.n_dpp) as v_price, a.d_berlaku, a.d_akhir, d.i_satuan_code
                        FROM tr_harga_jualbrgjd a
                        INNER JOIN tr_harga_kode b on b.id = a.id_harga_kode and b.f_default = 't' and b.f_status = 't'
                        INNER JOIN public.tr_tax_amount c ON current_date BETWEEN c.d_start AND c.d_finish
                        INNER JOIN tr_satuan d on d.id = a.id_satuan
                    ) b ON
                    (a.id = id_product_base
                    AND a.id_company = b.id_company AND a.i_satuan_code = b.i_satuan_code
                WHERE
                    a.id_company = $this->company
                    AND a.id = '$idproduct' ) AS x
            WHERE
                x.d_berlaku <= '$dberlaku'
                AND x.d_akhir >= '$dberlaku'
            ",
            FALSE
        );
    }

    /*----------  RUNNING ID ALOKASI BIAYA PPH  ----------*/

    public function runningid()
    {
        $this->db->select('max(i_alokasi) AS id');
        $this->db->from('produksi.tm_alokasi_biaya_pph');
        return $this->db->get()->row()->id + 1;
    }

    /*----------  NOT RUNNING ID ALOKASI BIAYA PPH  ----------*/

    public function notrunningid()
    {
        $this->db->select('max(i_alokasi) AS id');
        $this->db->from('produksi.tm_alokasi_biaya_pph');
        return $this->db->get()->row()->id;
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function insertheader($id, $i_alokasi_id, $d_alokasi, $d_bukti_potong, $f_jenis_alokasi, $ibagian, $id_supplier_customer, $e_table_name, $i_bukti, $v_bukti_potong, $v_bayar, $v_sisa, $eremarkh)
    {
        $data = array(
            'i_alokasi'                => $id,
            'id_company'        => $this->company,
            'i_alokasi_id'        => $i_alokasi_id,
            'd_alokasi'        => $d_alokasi,
            'd_bukti_potong'        => $d_bukti_potong,
            'f_jenis_alokasi'        => $f_jenis_alokasi,
            'id_supplier_customer'        => $id_supplier_customer,
            'e_table_name'        => $e_table_name,
            'id_bagian'          => $ibagian,
            'i_bukti'           => $i_bukti,
            'v_bukti_potong'           => $v_bukti_potong,
            'v_bayar'           => $v_bayar,
            'v_sisa'           => $v_sisa,
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
        );
        $this->db->insert('produksi.tm_alokasi_biaya_pph', $data);
    }

    /*----------  SIMPAN DATA ITEM  ----------*/

    public function insertdetail($id, $idnota, $etablename, $dnota, $vnotanetto, $vbiayapph, $vnotasisa, $eremark, $no)
    {
        $data = array(
            'id_company' => $this->company,
            'i_alokasi' => $id,
            'id_nota' => $idnota,
            'e_table_name' => $etablename,
            'd_nota' => $dnota,
            'v_jumlah' => $vnotanetto,
            'v_biaya_pph' => $vbiayapph,
            'v_sisa' => $vnotasisa,
            'n_item_no' => $no,
            'e_remark' => $eremark,
        );
        $this->db->insert('produksi.tm_alokasi_biaya_pph_item', $data);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function editheader($id)
    {
        return $this->db->query(
            "SELECT
                a.i_alokasi,
                a.id_bagian,
                a.id_supplier_customer,
                concat(b.i_supplier_customer, ' - ', b.e_supplier_customer_name) as e_supplier_customer_name,
                i_alokasi_id,
                to_char(d_alokasi, 'dd-mm-yyyy') AS d_alokasi,
                to_char(d_bukti_potong, 'dd-mm-yyyy') AS d_bukti_potong,
                a.e_table_name,
                f_jenis_alokasi,
                i_bukti,
                v_bukti_potong,
                v_bayar,
                v_sisa,
                e_remark,
                i_status,
                a.i_approve_urutan
            FROM
                tm_alokasi_biaya_pph a
            INNER JOIN (
                select id, i_customer as i_supplier_customer, e_customer_name as e_supplier_customer_name, 'tr_customer' as e_table_name FROM tr_customer
                where id_company = $this->company
                union
                select id, i_supplier as i_supplier_customer, e_supplier_name as e_supplier_customer_name, 'tr_supplier' as e_table_name FROM tr_supplier
                where id_company = $this->company
                order by 1 asc
            ) b on b.id||b.e_table_name = a.id_supplier_customer||a.e_table_name
            WHERE
                a.i_alokasi = $id
        ",
            FALSE
        );
    }

    /*----------  GET VIEW, EDIT & APPROVE ITEM  ----------*/

    public function edititem($id)
    {
        $i_periode = date('Ym');
        $dfrom = date('Y-m-01');
        $dto = date('Y-m-t');

        return $this->db->query(
            "SELECT DISTINCT
                a.*,
                b.i_document,
                b.i_faktur_supplier
            FROM
                tm_alokasi_biaya_pph_item a
            INNER JOIN tm_alokasi_biaya_pph ab on ab.i_alokasi = a.i_alokasi
            INNER JOIN (
                SELECT DISTINCT
                    a.id,
                    coalesce(i_document_new, i_document) as i_faktur_supplier,
                    a.id_customer as id_supplier_customer,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') as d_document,
                    v_bersih as v_nota_netto,
                    v_sisa as v_nota_sisa,
                    v_dpp as v_nota_dpp,
                    round(v_dpp * (n_tarif/100),0) as v_biaya_pph,
                    'tm_nota_penjualan' as e_table_name
                FROM
                    tm_nota_penjualan a
                INNER JOIN public.company b on b.id = a.id_company
                WHERE
                    a.i_status = '6'
                    AND a.id_company = $this->company
                    AND a.f_jasa = 't'
                union
                SELECT DISTINCT
                    a.id,
                    coalesce(a.i_faktur_supplier, a.i_document) as i_faktur_supplier,
                    a.id_supplier as id_supplier_customer,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') as d_document,
                    v_total_netto as v_nota_netto,
                    v_sisa as v_nota_sisa,
                    v_total_dpp as v_nota_dpp,
                    round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                    'tm_faktur_makloon_barang_jadi' as e_table_name
                FROM
                    tm_faktur_makloon_barang_jadi a
                INNER JOIN tr_supplier b on b.id = a.id_supplier
                WHERE
                    a.i_status IN ('6','11')
                    AND a.id_company = $this->company
                UNION
                SELECT DISTINCT
                    a.id,
                    coalesce(a.i_faktur_supplier, a.i_document) as i_faktur_supplier,
                    a.id_supplier as id_supplier_customer,
                    i_document,
                    to_char(d_document, 'dd-mm-yyyy') as d_document,
                    v_total_netto as v_nota_netto,
                    v_sisa as v_nota_sisa,
                    v_total_dpp as v_nota_dpp,
                    round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph,
                    'tm_faktur_makloon_material' as e_table_name
                FROM
                    tm_faktur_makloon_material a
                INNER JOIN tr_supplier b on b.id = a.id_supplier
                WHERE
                    a.i_status IN ('6','11')
                    AND a.id_company = $this->company
                ORDER BY i_document
            ) b on b.id = a.id_nota and b.id_supplier_customer = ab.id_supplier_customer and b.e_table_name = a.e_table_name
            WHERE
                a.i_alokasi = '$id'
            ORDER BY
                a.i_alokasi_item
        ",
            FALSE
        );
    }

    /*----------  CEK DOKUMEN SUDAH ADA PAS EDIT  ----------*/

    public function cek_kode_edit($kode, $ibagian, $kodeold, $ibagianold)
    {
        $this->db->select('i_alokasi_id');
        $this->db->from('tm_alokasi_biaya_pph');
        $this->db->where('i_alokasi_id <>', $kodeold);
        $this->db->where('i_alokasi_id', $kode);
        $this->db->where('id_bagian <>', $ibagianold);
        $this->db->where('id_bagian', $ibagian);
        $this->db->where('id_company', $this->company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  DELETE DETAIL PAS EDIT  ----------*/

    public function delete($id)
    {
        $this->db->where('i_alokasi', $id);
        $this->db->delete('tm_alokasi_biaya_pph_item');
    }

    /*----------  UPDATE HEADER  ----------*/

    public function updateheader($id, $i_alokasi_id, $d_alokasi, $d_bukti_potong, $f_jenis_alokasi, $ibagian, $id_supplier_customer, $e_table_name, $i_bukti, $v_bukti_potong, $v_bayar, $v_sisa, $eremarkh)
    {
        $data = array(
            'id_company'        => $this->company,
            'i_alokasi_id'        => $i_alokasi_id,
            'd_alokasi'        => $d_alokasi,
            'd_bukti_potong'        => $d_bukti_potong,
            'f_jenis_alokasi'        => $f_jenis_alokasi,
            'id_supplier_customer'        => $id_supplier_customer,
            'e_table_name'        => $e_table_name,
            'id_bagian'          => $ibagian,
            'i_bukti'           => $i_bukti,
            'v_bukti_potong'           => $v_bukti_potong,
            'v_bayar'           => $v_bayar,
            'v_sisa'           => $v_sisa,
            'e_remark'          => $eremarkh,
            'd_entry'           => current_datetime(),
        );
        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_biaya_pph', $data);
    }

    /*----------  RUBAH STATUS  ----------*/

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d');
        $awal = $this->db->query("
                SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut, coalesce(min(b.n_urut),1) as n_urut_min from tm_alokasi_biaya_pph a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.i_alokasi = '$id'
                group by 1,2", FALSE)->row();
        if ($istatus == '3' || $istatus == '6') {
            if ($istatus == '3') {
                if ($awal->i_approve_urutan - 1 == 0) {
                    $data = array(
                        'i_status' => $istatus,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan - 1,
                    );
                }
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => $now,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
                    INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                        ('$this->i_menu','$this->level','$id','$this->username','$now','tm_alokasi_biaya_pph');", FALSE);

                /* UPDATE SISA NOTA - BIAYA PPh */
                $this->db->query(
                    "WITH cte as (
                        SELECT DISTINCT
                            a.*
                        FROM
                            tm_alokasi_biaya_pph_item a
                        WHERE
                            a.i_alokasi = '$id'
                        ORDER BY
                            a.i_alokasi_item
                    ), update_nota_penjualan as (
                        UPDATE tm_nota_penjualan a SET v_sisa = a.v_sisa - b.v_biaya_pph FROM (
                            select * from cte
                        ) b where b.id_nota = a.id and b.e_table_name = 'tm_nota_penjualan'
                    ), update_faktur_makloon_barang_jadi as (
                        UPDATE tm_faktur_makloon_barang_jadi a SET v_sisa = a.v_sisa - b.v_biaya_pph FROM (
                            select * from cte
                        ) b where b.id_nota = a.id and b.e_table_name = 'tm_faktur_makloon_barang_jadi'
                    )
                    UPDATE tm_faktur_makloon_material a SET v_sisa = a.v_sisa - b.v_biaya_pph FROM (
                        select * from cte
                    ) b where b.id_nota = a.id and b.e_table_name = 'tm_faktur_makloon_material'
                ",
                    FALSE
                );
            }
        } else if ($istatus == '2') {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => $awal->i_approve_urutan,
            );
        } else {
            $data = array(
                'i_status' => $istatus,
                'i_approve_urutan' => 1,
            );
        }
        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_biaya_pph', $data);
    }

    /*----------  END RUBAH STATUS  ----------*/

    /*----------  UPDATE STATUS PRINT  ----------*/

    public function updateprint($id)
    {
        $this->db->query("
            UPDATE tm_alokasi_biaya_pph SET n_print = n_print + 1 WHERE i_alokasi = $id
        ", FALSE);
    }

    /*======================================================
     *  HELPER UNTUK FITUR UPLOAD TEMPLATE EXCEL
     *====================================================== */

    /**
     * Cari 1 supplier/customer berdasarkan nama persis (case-insensitive, trim spasi).
     * Dipakai untuk mencocokkan kolom NAMA di excel dengan master data.
     */
    public function cari_supplier_customer_by_name($nama, $f_jenis_alokasi)
    {
        $nama = trim($nama);
        if ($f_jenis_alokasi == 't') {
            $sql = <<<SQL
                SELECT id, i_customer as i_supplier_customer, e_customer_name as e_supplier_customer_name, 'tr_customer' as e_table_name
                FROM tr_customer
                WHERE id_company = $this->company AND f_status = 't'
                AND lower(trim(e_customer_name)) ILIKE '%'||lower(trim(?))||'%'
                LIMIT 1
            SQL;
        } else {
            $sql = <<<SQL
                SELECT id, i_supplier as i_supplier_customer, e_supplier_name as e_supplier_customer_name, 'tr_supplier' as e_table_name
                FROM tr_supplier
                WHERE id_company = $this->company AND f_status = 't' AND i_supplier_group = 'KTG02'
                AND lower(trim(e_supplier_name)) ILIKE '%'||lower(trim(?))||'%'
                LIMIT 1
            SQL;
        }
        $query = $this->db->query($sql, array($nama));
        return $query->num_rows() > 0 ? $query->row() : null;
    }

    /**
     * Cari 1 nota/faktur berdasarkan nomor dokumen persis (i_document), dibatasi
     * ke supplier/customer yang sudah cocok dan yang belum pernah dialokasikan.
     * Return: id_nota, e_table_name, v_nota_netto, v_nota_sisa, v_biaya_pph_sistem (hasil hitung sistem, untuk dibandingkan)
     */
    public function cari_nota_by_document($i_document, $id_supplier_customer, $f_jenis_alokasi)
    {
        $i_document = trim($i_document);

        if ($f_jenis_alokasi == 't') {
            $sql = <<<SQL
                SELECT
                    a.id as id_nota,
                    'tm_nota_penjualan' as e_table_name,
                    v_bersih as v_nota_netto,
                    v_sisa as v_nota_sisa,
                    round(v_dpp * (n_tarif/100),0) as v_biaya_pph_sistem
                FROM tm_nota_penjualan a
                INNER JOIN public.company b on b.id = a.id_company
                WHERE a.i_status = '6'
                    AND a.id_company = $this->company
                    AND a.f_jasa = 't'
                    AND a.id_customer = ?
                    AND trim(upper(a.i_document_new)) = ?
                    AND a.v_sisa > 0
                    AND a.id||'tm_nota_penjualan' NOT IN (
                        SELECT x.id_nota||x.e_table_name
                        FROM tm_alokasi_biaya_pph_item x
                        INNER JOIN tm_alokasi_biaya_pph y ON y.i_alokasi = x.i_alokasi
                        WHERE y.id_company = $this->company AND y.i_status in ('1','2','3','6')
                    )
                LIMIT 1
            SQL;
        } else {
            $sql = <<<SQL
                select * FROM (
                    SELECT
                        a.id as id_nota,
                        'tm_faktur_makloon_barang_jadi' as e_table_name,
                        v_total_netto as v_nota_netto,
                        v_sisa as v_nota_sisa,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph_sistem
                    FROM tm_faktur_makloon_barang_jadi a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE a.i_status IN ('6','11')
                        AND a.id_company = $this->company
                        AND a.id_supplier = ?
                        AND trim(upper(a.i_faktur_supplier)) = ?
                        AND a.v_sisa > 0
                    UNION
                    SELECT
                        a.id as id_nota,
                        'tm_faktur_makloon_material' as e_table_name,
                        v_total_netto as v_nota_netto,
                        v_sisa as v_nota_sisa,
                        round(v_total_dpp * (n_tarif/100),0) as v_biaya_pph_sistem
                    FROM tm_faktur_makloon_material a
                    INNER JOIN tr_supplier b on b.id = a.id_supplier
                    WHERE a.i_status IN ('6','11')
                        AND a.id_company = $this->company
                        AND a.id_supplier = ?
                        AND trim(upper(a.i_faktur_supplier)) = ?
                        AND a.v_sisa > 0
                ) a
                WHERE a.id_nota||a.e_table_name NOT IN (
                    SELECT x.id_nota||x.e_table_name
                    FROM tm_alokasi_biaya_pph_item x
                    INNER JOIN tm_alokasi_biaya_pph y ON y.i_alokasi = x.i_alokasi
                    WHERE y.id_company = $this->company AND y.i_status in ('1','2','3','6')
                )
                LIMIT 1
            SQL;
            $query = $this->db->query($sql, array($id_supplier_customer, strtoupper($i_document), $id_supplier_customer, strtoupper($i_document)));
            return $query->num_rows() > 0 ? $query->row() : null;
        }

        $query = $this->db->query($sql, array($id_supplier_customer, strtoupper($i_document)));
        return $query->num_rows() > 0 ? $query->row() : null;
    }
}
/* End of file Mmaster.php */