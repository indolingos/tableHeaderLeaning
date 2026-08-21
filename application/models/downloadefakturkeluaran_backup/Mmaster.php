<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function getpartner()
    {
        $this->db->select("i_unit_jahit, e_unitjahit_name from tr_unit_jahit order by e_unitjahit_name", false);
        return $this->db->get()->result();
    }

    function data($dto, $jenis, $partner)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        if ($jenis == "semua") {
            $datatables->query("
               select  ROW_NUMBER() OVER(order by e_supplier_name, i_nota) as no, e_supplier_name, e_supplier_address, top, jenis, i_nota, d_pajak, jatuh_tempo, saldo, umur, telat, status, keterangan
                from (
                    select  e_supplier_name, e_supplier_address, top || ' Hari' as top,
                    'Faktur Makloon Bis Bisan' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                    case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                    case when v_netto = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan  from (
                        select a.i_supplier, c.e_supplier_name, c.e_supplier_address, c.top,
                        a.i_sj_keluar, a.i_nota, a.i_pajak, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                        to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                        to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                        a.v_netto, a.v_sisa
                        from tm_notamakloonbis2an a
                        inner join (
                            select i_supplier, e_supplier_name, e_supplier_address, 
                            case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                        ) as c on (a.i_supplier = c.i_supplier) 
                        where a.i_status_dokumen = '6' and a.i_supplier = case when '$partner' = 'semua' then a.i_supplier else '$partner' end
                    ) as x
                    where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                    UNION ALL
                    select e_supplier_name, e_supplier_address, top || ' Hari' as top,
                    'Faktur Makloon Jahit' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo , umur || ' Hari' as umur, telat || ' Hari' as telat, 
                    case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                    case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                        select a.partner, c.e_supplier_name, c.e_supplier_address, c.top,
                        a.i_sj_keluar, a.i_nota, a.no_pajakmakloon, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                        to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                        to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                        a.v_total, a.v_sisa
                        from tm_notamakloonjahit a
                        inner join (
                            select i_supplier, e_supplier_name, e_supplier_address, 
                            case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                        ) as c on (a.partner = c.i_supplier) 
                        where a.i_status_dokumen = '6' and a.partner = case when '$partner' = 'semua' then a.partner else '$partner' end
                    ) as x
                    where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                    UNION ALL
                    select e_supplier_name, e_supplier_address, top || ' Hari' as top,
                    'Faktur Makloon Packing' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                    case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                    case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                        select a.partner, c.e_supplier_name, c.e_supplier_address, c.top,
                        a.i_sj_keluar, a.i_nota, a.no_pajakmakloon, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                        to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                        to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                        a.v_total, a.v_sisa
                        from tm_notamakloonpacking a
                        inner join (
                            select i_supplier, e_supplier_name, e_supplier_address, 
                            case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                        ) as c on (a.partner = c.i_supplier)
                        where a.i_status_dokumen = '6' and a.partner = case when '$partner' = 'semua' then a.partner else '$partner' end
                    ) as x
                    where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                    UNION ALL
                    select e_supplier_name, e_supplier_address, top || ' Hari' as top,
                    'Faktur Pembelian' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                    case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                    case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                    select a.i_supplier, c.e_supplier_name, c.e_supplier_address, c.top,
                    a.i_nota, a.i_pajak, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                    to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                    to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                    a.v_total, a.v_sisa
                    from tm_notabtb a
                    inner join (
                        select i_supplier, e_supplier_name, e_supplier_address, 
                        case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                    ) as c on (a.i_supplier = c.i_supplier)
                    where a.f_nota_cancel = 'f' and a.i_supplier = case when '$partner' = 'semua' then a.i_supplier else '$partner' end
                    ) as x
                    where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                ) as x
            ", false);
        } else if ($jenis == "JNM0002") {
            if ($partner == 'semua') {
                $partner = "";
            } else {
                $partner = "and a.i_supplier = '$partner'";
            }
            $datatables->query("
            select ROW_NUMBER() OVER(order by i_nota) as no, e_supplier_name, e_supplier_address, top || ' Hari' as top,
                'Faktur Makloon Bis Bisan' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                case when v_netto = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan  from (
                    select a.i_supplier, c.e_supplier_name, c.e_supplier_address, c.top,
                    a.i_sj_keluar, a.i_nota, a.i_pajak, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                    to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                    to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                    a.v_netto, a.v_sisa
                    from tm_notamakloonbis2an a
                    inner join (
                        select i_supplier, e_supplier_name, e_supplier_address, 
                        case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                    ) as c on (a.i_supplier = c.i_supplier)
                    where a.i_status_dokumen = '6' $partner
                ) as x
                where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                order by e_supplier_name
            ", false);
        } else if ($jenis == "JNM0006") {
            if ($partner == 'semua') {
                $partner = "";
            } else {
                $partner = "and a.partner = '$partner'";
            }
            $datatables->query("
                select ROW_NUMBER() OVER(order by i_nota) as no, e_supplier_name, e_supplier_address, top || ' Hari' as top,
                'Faktur Makloon Jahit' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo , umur || ' Hari' as umur, telat || ' Hari' as telat, 
                case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                    select a.partner, c.e_supplier_name, c.e_supplier_address, c.top,
                    a.i_sj_keluar, a.i_nota, a.no_pajakmakloon, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                    to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                    to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                    a.v_total, a.v_sisa
                    from tm_notamakloonjahit a
                    inner join (
                        select i_supplier, e_supplier_name, e_supplier_address, 
                        case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                    ) as c on (a.partner = c.i_supplier)
                    where a.i_status_dokumen = '6' $partner
                ) as x
                where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                order by e_supplier_name
            ", false);
        } else if ($jenis == "JNM0007") {
            if ($partner == 'semua') {
                $partner = "";
            } else {
                $partner = "and a.partner = '$partner'";
            }
            $datatables->query("
                select ROW_NUMBER() OVER(order by i_nota) as no, e_supplier_name, e_supplier_address, top || ' Hari' as top,
                'Faktur Makloon Packing' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                    select a.partner, c.e_supplier_name, c.e_supplier_address, c.top,
                    a.i_sj_keluar, a.i_nota, a.no_pajakmakloon, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                    to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                    to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                    a.v_total, a.v_sisa
                    from tm_notamakloonpacking a
                    inner join (
                        select i_supplier, e_supplier_name, e_supplier_address, 
                        case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                    ) as c on (a.partner = c.i_supplier)
                    where a.i_status_dokumen = '6' $partner
                ) as x
                where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                order by e_supplier_name
            ", false);
        } else if ($jenis == "KTG0001") {
            if ($partner == 'semua') {
                $partner = "";
            } else {
                $partner = "and a.i_supplier = '$partner'";
            }
            $datatables->query("
                select ROW_NUMBER() OVER(order by e_supplier_name,i_nota) as no, e_supplier_name, e_supplier_address, top || ' Hari' as top,
                'Faktur Pembelian' as jenis, i_nota, to_char(d_pajak, 'dd-mm-yyyy') as d_pajak, jatuh_tempo, v_sisa as saldo, umur || ' Hari' as umur, telat || ' Hari' as telat, 
                case when telat > 0 then 'Jatuh Tempo' else 'Belum Jatuh Tempo' end as status, 
                case when v_total = v_sisa then 'Nota Utuh' else 'Nota Sisa' end as keterangan from (
                select a.i_supplier, c.e_supplier_name, c.e_supplier_address, c.top,
                a.i_nota, a.i_pajak, a.d_pajak, a.d_pajak::date+c.top as jatuh_tempo,
                to_date('$dto','dd-mm-yyyy') - a.d_pajak::date as umur, 
                to_date('$dto','dd-mm-yyyy') - (a.d_pajak::date+c.top) as Telat,
                a.v_total, a.v_sisa
                from tm_notabtb a
                inner join (
                    select i_supplier, e_supplier_name, e_supplier_address, 
                    case when n_supplier_toplength is null then 0 else n_supplier_toplength end as top from tr_supplier
                ) as c on (a.i_supplier = c.i_supplier)
                where a.f_nota_cancel = 'f' $partner
                ) as x
                where d_pajak <= to_date('$dto','dd-mm-yyyy') and v_sisa > 0
                order by e_supplier_name
            ", false);
        }


        $datatables->edit('saldo', function ($data) {
            $data = "Rp. " . number_format($data['saldo']);
            return $data;
        });
        // $datatables->edit('f_bonk_cancel', function ($data) {
        //     $f_bonk_cancel = trim($data['f_bonk_cancel']);
        //     if($f_bonk_cancel == 'f'){
        //         return  "Aktif";
        //     }else {
        //         return "Batal";
        //     }
        // });
        // $datatables->edit('e_status', function ($data) {
        //   return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status'].'</span>';
        // });

        // $datatables->add('action', function ($data) {
        // $i_sj    = trim($data['i_sj']);
        // $i_menu     = $data['i_menu'];
        // $i_status    = trim($data['i_status']);
        // $i_departement= trim($data['i_departement']);
        // $i_level      = trim($data['i_level']);

        // $data       = '';

        // if(check_role($i_menu, 2)){
        //     $data .= "<a href=\"#\" onclick='show(\"penerimaanbarangunitjahit/cform/view/$i_sj/\",\"#main\"); return false;'><i class='fa fa-eye'></i></a>&nbsp;&nbsp;";
        // }

        // if(check_role($i_menu, 3)){
        //     if ($i_status == '1'|| $i_status == '3' || $i_status == '7') {
        //         $data .= "<a href=\"#\" onclick='show(\"penerimaanbarangunitjahit/cform/edit/$i_sj/\",\"#main\"); return false;'><i class='fa fa-pencil'></i></a>";
        //     }

        //     if ((($i_departement == '18' && $i_level == '6') || ($i_departement == '1' && $i_level == '1')) && $i_status == '2') {
        //         $data .= "<a href=\"#\" onclick='show(\"penerimaanbarangunitjahit/cform/approval/$i_sj\",\"#main\"); return false;'><i class='fa fa-check-square'></i></a>";
        //     }
        // }
        // if ($i_status!='6') {
        //     $data .= "&nbsp;&nbsp;<a href=\"#\" onclick='hapus(\"$i_sj\"); return false;'><i class='fa fa-trash'></i></a>";
        // }


        // return $data;
        // });

        // $datatables->hide('icolor');
        // $datatables->hide('git');

        return $datatables->generate();
    }

    public function partner($cari, $jenis)
    {
        $cari = str_replace("'", "", $cari);
        return $this->db->query(" 
            select i_customer, e_customer_name, e_customer_npwp, urut from (
                select i_customer, e_customer_name, e_customer_npwp, '2' as urut from tr_customer where f_customer_pkp = 't'
                union all
                select 'semua' as i_customer, 'semua' as e_customer_name, 'semua' as e_customer_npwp, '1' as urut
            ) as x
            where e_customer_name ilike '%$cari%' or e_customer_npwp ilike '%$cari%' or i_customer ilike '%$cari%' order by e_customer_name", FALSE);
    }


    public function get_list_document($id_company, $d_from, $d_to, $cari)
    {
        $sql = <<<SQL
            SELECT a.*, coalesce(a.i_document_new,a.i_document) AS i_document FROM tm_nota_penjualan a
            WHERE a.id_company = '$id_company'
            AND a.d_document::DATE BETWEEN '$d_from' AND '$d_to'
            AND a.i_status <> '5'
            AND a.i_document ILIKE '%$cari%'
            ORDER BY coalesce(a.i_document_new,a.i_document) ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_export_csv($id_company, $i_document_awal, $i_document_akhir)
    {
        $sql = <<<SQL
            SELECT
                CASE 
                    WHEN b.i_customer_npwp IS NOT NULL AND trim(b.i_customer_npwp) != '' 
                    THEN regexp_replace(trim(b.i_customer_npwp), '[^\w]+', '', 'g')
                    WHEN b.i_nik IS NOT NULL AND trim(b.i_nik) != '' 
                    THEN regexp_replace(trim(b.i_nik), '[^\w]+', '', 'g')
                    ELSE '000000000000000'
                END AS i_customer_npwp,
                CASE WHEN b.e_customer_npwp IS NOT NULL AND b.e_customer_npwp != ''
                    THEN b.e_customer_npwp 
                    WHEN b.e_nik_name IS NOT NULL AND b.e_nik_name != ''
                    THEN b.e_nik_name 
                    ELSE b.e_customer_name 
                END AS e_customer_name,
                CASE WHEN b.i_customer_npwp_address IS NOT NULL AND b.i_customer_npwp_address != ''
                    THEN b.i_customer_npwp_address 
                    WHEN b.e_nik_alamat IS NOT NULL AND b.e_nik_alamat != ''
                    THEN b.e_nik_alamat 
                    ELSE b.e_customer_address
                END AS e_customer_address,
                b.e_customer_phone,	
                a.id,
                /* substring(regexp_replace(trim(a.i_pajak), '[^\w]+', '', 'g'),0,15)::TEXT i_pajak, */
                substring(regexp_replace(trim(a.i_pajak), '[^\w]+', '', 'g'),4,13)::TEXT i_pajak,
                a.d_document AS d_terima_faktur,
                a.i_document AS i_faktur_komersial,
                a.v_dpp,
                a.v_ppn,
                a.v_diskon,
                a.v_meterai
            FROM tm_nota_penjualan a
            INNER JOIN tr_customer b ON b.id = a.id_customer
            WHERE a.id_company = '$id_company'
                AND a.i_status = '6'
                AND a.i_pajak NOTNULL
                AND a.i_document BETWEEN '$i_document_awal' AND '$i_document_akhir'
                ORDER BY a.i_document, a.id ASC
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail_export_csv($id_document, $d_document)
    {
        $excluded_ids = [78288, 78289, 78395, 78422, 6811];
        if (formatYmd($d_document) < periode_perubahan_hitungan() && !in_array($id_document, $excluded_ids)) {
            $sql = <<<SQL
                SELECT     
                    trim(d.i_product_base) AS i_product_base,
                    trim(d.e_product_basename) AS e_product_basename,
                    c.v_price,
                    SUM(c.v_diskon_total) AS v_diskon_total,
                    SUM(c.v_total) AS v_total,
                    SUM(c.v_dpp) AS v_dpp,
                    SUM(c.v_ppn) AS v_ppn,
                    SUM(c.v_netto) AS v_netto,
                    SUM(c.n_quantity) n_quantity
                FROM tm_nota_penjualan_item c
                INNER JOIN tr_product_base d ON d.id = c.id_product 
                INNER JOIN tr_color e ON e.i_color = d.i_color AND e.id_company = d.id_company 
                LEFT JOIN tr_size f ON f.id = d.id_size
                WHERE c.id_document = $id_document
                GROUP BY 1,2,3
                ORDER BY 1 ASC
            SQL;
        } else {
            $sql = <<<SQL
                SELECT i_product_base, e_product_basename, v_price, n_quantity, v_gross AS v_total, v_discount_total AS v_diskon_total, v_dpp, v_ppn, v_netto FROM f_perhitungan_nota_item(0, '$id_document') ORDER BY 1
            SQL;
        }

        return $this->db->query($sql);
    }

    public function generate_i_pajak($id_company, $i_document_awal, $i_document_akhir)
    {
        // get active seri_pajak
        $sql = <<<SQL
            SELECT *, REPLACE(e_kode_awal||n_year||substring(
                LPAD(n_urut_awal::TEXT, 8, '0')
                ::varchar,0,4),'.','') AS i_pajak 
                FROM tr_seri_pajak WHERE f_status = 't' and f_current = 't' AND id_company = '$id_company';
        SQL;

        $query = $this->db->query($sql);

        if ($query->num_rows() <= 0) {
            return 0;
            // die("Error,  Seri Pajak Tidak Aktif");
        }

        $seri_pajak = $query->row();

        $series = $seri_pajak->n_urut_awal;
        $i_pajak = $seri_pajak->i_pajak;
        // check lanjutan urutan
        // $sql = <<<SQL
        //     SELECT COALESCE (
        //         MAX(SPLIT_PART(i_pajak, '.', 3))::INT
        //     , 0)::INT AS max
        //     FROM tm_nota_penjualan a
        //     WHERE id_company = '$id_company' AND i_pajak != ''
        // SQL; 

        $sql = <<<SQL
                SELECT COALESCE(
                    MAX(split_part::numeric), 0) AS max
                FROM (
                    SELECT /* substring(regexp_replace(trim(i_pajak), '[^\w]+', '', 'g'),3,13)::TEXT AS split_part */
                    regexp_split_to_table(i_pajak, '[^0-9]+') AS split_part
                    FROM tm_nota_penjualan
                    WHERE id_company = '$id_company' AND i_pajak != '' AND REPLACE (substring(i_pajak,0,15),'.','') = '$i_pajak'
                ) AS split_parts
                WHERE split_part ~ '^\d+$'
        SQL;

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $max = $query->row()->max;

        if ($max >= $series) {
            $series = $max;
            // increment next id
            $series = $series + 1;
        }
        // var_dump($max, $series); die();

        // get all nota by params
        $sql = <<<SQL
            SELECT id, i_document
            FROM tm_nota_penjualan
            WHERE id_company = '$id_company'
                AND i_status <> '5'
                AND i_document BETWEEN '$i_document_awal' AND '$i_document_akhir'
                AND (i_pajak IS NULL OR trim(i_pajak) = '')
            ORDER BY 2, 1 ASC
        SQL;

        $query = $this->db->query($sql);

        foreach ($query->result() as $row) {
            // check urutan terakhir 
            if ($series > $seri_pajak->n_urut_akhir) {
                // aktifkan seri pajak selanjutnya
                $result = $this->set_next_seri_pajak($seri_pajak->id);
                if ($result == 0) {
                    return 0;
                }

                // proses ulang
                $this->generate_i_pajak($id_company, $i_document_awal, $i_document_akhir);
                break;
            }

            $i_pajak = "$seri_pajak->e_kode_awal.$seri_pajak->n_year." . sprintf('%08d', $series);
            // update i_pajak 
            $sql = <<<SQL
                UPDATE tm_nota_penjualan SET i_pajak = '$i_pajak', d_pajak = 'NOW()' WHERE id = $row->id;
            SQL;
            $this->db->query($sql);

            $series++;
        }

        // 1 as success query
        return 1;
    }

    public function set_next_seri_pajak($id)
    {
        $sql = <<<SQL
            SELECT id, n_urut_awal, id_company
            FROM tr_seri_pajak
            WHERE n_urut_awal > (
                SELECT n_urut_akhir FROM tr_seri_pajak WHERE id = '$id'
            )
                AND id > '$id'
            ORDER BY n_urut_awal ASC
            LIMIT 1
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() <= 0) {
            return 0;
        }

        $id_company = $query->row()->id_company;

        $sql = <<<SQL
            UPDATE tr_seri_pajak SET f_current = 'f' WHERE id_company = '$id_company'
        SQL;
        $this->db->query($sql);

        $next_id = $query->row()->id;
        $sql = <<<SQL
            UPDATE tr_seri_pajak SET f_current = 't' WHERE id = '$next_id'
        SQL;
        $this->db->query($sql);
    }

    // public function generate_i_pajak($id_company, $i_document_awal, $i_document_akhir)
    // {
    //     $init = false;
    //     // get data nota penjualan
    //     $sql = <<<SQL
    //         SELECT * FROM tm_nota_penjualan WHERE i_pajak IS NOT NULL AND i_pajak != '' AND id_company = '$id_company';
    //     SQL;

    //     $query = $this->db->query($sql);

    //     if ($query->num_rows() <= 0) {
    //         $init = true;
    //     }

    //     $seri_pajak = null;
    //     if ($init) {
    //         // get seri_pajak pertama
    //         $sql = <<<SQL
    //             SELECT * FROM tr_seri_pajak WHERE f_status = 't' AND id_company = '$id_company' ORDER BY 1 ASC;
    //         SQL;

    //         $query = $this->db->query($sql);
    //         $seri_pajak = $query->first_row();
    //     } else {
    //         // get seri_pajak lanjutan
    //         $sql = <<<SQL
    //             SELECT * FROM tr_seri_pajak WHERE f_status = 't' AND id_company = '$id_company' ORDER BY 1 ASC;
    //         SQL;

    //         $query = $this->db->query($sql);
    //         $seri_pajak = $query->first_row();
    //     }
    // }

    public function get_data($date_from, $date_to, $faktur_first, $faktur_last, $i_faktur = null)
    {
        $date_from = formatYmd($date_from);
        $date_to = formatYmd($date_to);
        $and = (strlen(trim($faktur_first)) > 0 && strlen(trim($faktur_first)) > 0) ? "AND coalesce(a.i_document_new,a.i_document) BETWEEN '$faktur_first' AND '$faktur_last'" : '' ;
        $sql = '';
        if ($i_faktur == null) {
            $sql = <<<SQL
                SELECT a.id,
                    coalesce(a.i_document_new,a.i_document) AS RefDesc,
                    a.d_document AS TaxInvoiceDate,
                    regexp_replace(trim(c.detail_constant),'[^\w]+','','g') AS SellerIDTKU,
                    data_customer[2] AS BuyerTin,
                    data_customer[1] AS BuyerDocument,
                    'IDN' AS BuyerCountry,
                    CASE 
                        WHEN data_customer[1] = 'TIN' THEN '-'
                        WHEN data_customer[1] = 'National ID' THEN nik 
                        WHEN data_customer[1] = 'Other ID' THEN repeat('0', 16) 
                        ELSE '-' 
                    END AS BuyerDocumentNumber,
                    data_customer[3] AS BuyerName,
                    data_customer[4] AS BuyerAdress,
                    '-' AS BuyerEmail,
                    CASE WHEN data_customer[1] = 'TIN' THEN substring(concat(id_customer_idtku,'0000000000000'),1 ,22) ELSE '000000'END AS BuyerIDTKU
                FROM tm_nota_penjualan a
                INNER JOIN tr_customer b ON	(b.id = a.id_customer)
                LEFT JOIN public.constant c ON (c.constant = 'SellerIDTKU' AND c.id_company = a.id_company),
                LATERAL (
                    SELECT regexp_replace(trim(b.i_customer_npwp),'[^\w]+','','g') AS npwp, regexp_replace(trim(b.i_nik),'[^\w]+','','g') AS nik,
                    length(regexp_replace(trim(b.i_customer_npwp),'[^\w]+','','g')) AS npwp_length, length(regexp_replace(trim(b.i_nik),'[^\w]+','','g')) AS nik_length
                ) e,
                LATERAL (
                    SELECT CASE
                        when f_pkp = 'f' and nik_length = 16 and nik != '0000000000000000' then array['National ID', repeat('0', 16), e_nik_name, replace(e_nik_alamat,'&','dan')]
                        when f_pkp = 'f' and nik_length != 16 and npwp_length = 15 then array['Other ID', repeat('0', 16), a.e_customer_name, replace(e_customer_address,'&','dan')]
                        when f_pkp = 't' and npwp_length != 16 AND npwp_length = 15 then array['TIN', '0'||npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan')]
                        when f_pkp = 't' and npwp_length = 16 then array['TIN', npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan')]
                        when f_pkp = 't' and npwp_length not between 15 and 16 then array['National ID', repeat('0', 16), a.e_customer_name, replace(e_customer_address,'&','dan')]
                        else array['Other ID', repeat('0', 16), a.e_customer_name, replace(e_customer_address,'&','dan')]	
                    END AS data_customer
                ) d
                WHERE d_document BETWEEN '$date_from' AND '$date_to'
                    AND i_status = '6' AND a.id_company = '$this->id_company' $and
                ORDER BY a.i_document;
            SQL;
        } else {
            // $sql = <<<SQL
            //     SELECT 'A' AS Opt, '000000' AS Code, e_product_basename AS Name, Price, Qty, v_discount_total AS TotalDiscount, 
            //         TaxBase, OtherTaxBase, pembagi AS VATRate, VAT
            //     FROM f_perhitungan_nota_item_by_id($i_faktur) a
            //     LEFT JOIN tr_tax_amount x ON (a.d_document BETWEEN x.d_start AND x.d_finish AND x.f_active = TRUE),
            //     LATERAL (SELECT round(n_quantity,2) AS Qty, round(v_price,2) AS Price) v1,
            //     /* DPP */
            //     LATERAL (SELECT round((Price * Qty) - v_discount_total) AS TaxBase) v2,
            //     /* DPPLAIN */
            //     LATERAL (SELECT round(TaxBase * pengali/pembagi) AS OtherTaxBase) v3,
            //     /* PPN */
            //     LATERAL (SELECT round(OtherTaxBase * (pembagi / 100)) AS VAT) v4
            //     ORDER BY i_product_base;
            // SQL;

            /* BACKUP 1 FEBRUARI 2025 */
            /*$sql = <<<SQL
                SELECT 'A' AS Opt, '000000' AS Code, e_product_basename AS Name, Price, Qty, v6.v_discount_total AS TotalDiscount, 
                    TaxBase, OtherTaxBase, pembagi AS VATRate, VAT
                FROM f_perhitungan_nota_item_by_id($i_faktur) a
                LEFT JOIN tr_tax_amount x ON (a.d_document BETWEEN x.d_start AND x.d_finish AND x.f_active = TRUE),
                LATERAL (SELECT round(n_quantity,2) AS Qty, round(v_price,2) AS Price) v0,
                LATERAL (SELECT round(Qty * Price) AS TaxBaseFirst) v1,
                LATERAL (SELECT round(TaxBaseFirst * (a.n_diskon1/100)) AS v_discount_1) v2,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1) * (a.n_diskon2/100)) AS v_discount_2) v3,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1 - v_discount_2) * (a.n_diskon3/100)) AS v_discount_3) v4,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1 - v_discount_2 - v_discount_3) * (a.n_diskon4/100)) AS v_discount_4) v5,
                LATERAL (SELECT round(v_discount_1 + v_discount_2 + v_discount_3 + v_discount_4) AS v_discount_total) v6,
                LATERAL (SELECT round(TaxBaseFirst - v6.v_discount_total) AS TaxBase) v7,
                LATERAL (SELECT round(TaxBase * pengali/pembagi) AS OtherTaxBase) v8,
                LATERAL (SELECT round(OtherTaxBase * (pembagi / 100)) AS VAT) v9
                ORDER BY 3
            SQL;
            */
            $sql = <<<SQL
                WITH cte AS (
                    SELECT d.i_document, d.d_document, upper(b.e_product_basename) AS e_product_basename, c.i_satuan_code_pajak AS Unit, round(a.v_price,2) AS Price, 
                    a.n_diskon1, a.n_diskon2,a.n_diskon3,COALESCE(n_diskon4,0) AS n_diskon4,round(sum(a.n_quantity),2) AS Qty
                    FROM tm_nota_penjualan_item a
                    INNER JOIN tm_nota_penjualan d ON (d.id = a.id_document)
                    INNER JOIN tr_product_base b ON (b.id = a.id_product)
                    INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
                    WHERE a.id_document = '$i_faktur'
                    GROUP BY 1,2,3,4,5,6,7,8,9
                )
                SELECT 'A' AS Opt, '000000' AS Code, e_product_basename AS Name, Unit, Price, Qty, v6.v_discount_total AS TotalDiscount, 
                    TaxBase, OtherTaxBase, pembagi AS VATRate, VAT
                FROM cte a
                LEFT JOIN tr_tax_amount x ON (a.d_document BETWEEN x.d_start AND x.d_finish AND x.f_active = TRUE),
                LATERAL (SELECT round(Qty * Price,2) AS TaxBaseFirst) v1,
                LATERAL (SELECT round(TaxBaseFirst * (a.n_diskon1/100),2) AS v_discount_1) v2,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1) * (a.n_diskon2/100),2) AS v_discount_2) v3,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1 - v_discount_2) * (a.n_diskon3/100),2) AS v_discount_3) v4,
                LATERAL (SELECT round((TaxBaseFirst - v_discount_1 - v_discount_2 - v_discount_3) * (a.n_diskon4/100),2) AS v_discount_4) v5,
                LATERAL (SELECT round(v_discount_1 + v_discount_2 + v_discount_3 + v_discount_4,2) AS v_discount_total) v6,
                LATERAL (SELECT round(TaxBaseFirst - v6.v_discount_total,2) AS TaxBase) v7,
                LATERAL (SELECT round(TaxBase * pengali/pembagi,2) AS OtherTaxBase) v8,
                LATERAL (SELECT round(OtherTaxBase * (pembagi / 100),2) AS VAT) v9
                ORDER BY 3
            SQL;
        }
        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */