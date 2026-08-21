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

    public function get_nota($dfrom, $dto) {
        $dfrom = formatYMD($dfrom);
        $dto = formatYMD($dto);
        return $this->db->query(
            "SELECT id as i_nota, coalesce(i_document_new,i_document) as i_nota_id, to_char(d_document, 'dd-mm-yyyy') as d_nota from tm_nota_penjualan where i_status = '6' AND d_document BETWEEN '$dfrom' AND '$dto' and id_company = '$this->id_company'
            order by 2 asc"
        );
    }

    public function data_nota($dfrom, $dto, $ffilter, $i_nota_mulai, $i_nota_akhir, $i_nota_satuan)
    {
        /** Jika perusahaan JKM gunakan i_document_new */
        $i_document_column = 'coalesce(a.i_document_new,a.i_document)';
        $i_document_columnx = 'coalesce(d.i_document_new,d.i_document)';
        /* if ($this->id_company == '30') {
            $i_document_column = 'i_document_new';
        } */

        $where_i_nota_id = "";
        $where_i_nota_idx = "";
        if($ffilter == 'on') {
            if($i_nota_satuan != null) {
                $i_nota_satuan = substr(to_pg_string($i_nota_satuan), 0, -4);
                if(strlen($i_nota_satuan) > 0) {
                    // $where_i_nota_id = "AND COALESCE(a.i_document, d.i_document_new) IN ($i_nota_satuan)";
                    // $where_i_nota_idx = "AND COALESCE(d.i_document, d.i_document_new) IN ($i_nota_satuan)";
                    $where_i_nota_id = "AND $i_document_column IN ($i_nota_satuan)";
                    $where_i_nota_idx = "AND $i_document_columnx IN ($i_nota_satuan)";
                }
            }
        } else {
            if ($i_nota_mulai == '0') {
                $i_nota_mulai = '0';
            }

            if ($i_nota_akhir == '0') {
                $i_nota_akhir = '0';
            }

            if($i_nota_mulai != '0' && $i_nota_akhir != '0') {
                // $where_i_nota_id = "AND a.i_document BETWEEN '$i_nota_mulai' AND '$i_nota_akhir'";
                // $where_i_nota_idx = "AND d.i_document BETWEEN '$i_nota_mulai' AND '$i_nota_akhir'";
                $where_i_nota_id = "AND $i_document_column BETWEEN '$i_nota_mulai' AND '$i_nota_akhir'";
                $where_i_nota_idx = "AND $i_document_columnx BETWEEN '$i_nota_mulai' AND '$i_nota_akhir'";
            }
        }

        $dfrom = formatYMD($dfrom);
		$dto = formatYMD($dto);

        $sql_new = <<<SQL
            select x.id as id,
                a.i_pajak as i_seri_pajak,
                $i_document_column as i_nota_id,
                to_char(a.d_document, 'DD FMMonth YYYY') AS d_nota,
                string_agg(DISTINCT b.i_document,', ' order by b.i_document) as i_do_id,
                string_agg(distinct to_char(b.d_document, 'DD FMMonth YYYY'), ', ') AS d_do,
                ' [ ' || f.i_customer || ' ] ' || f.e_customer_name AS customer,
                g.e_area as e_area_name,
                case when a.i_pajak is null then 'Belum Upload' else 'Sudah Upload' end as status_name,
                x.buyerdocument,
                x.buyerdocumentfull,
                x.data_tin_customer::text,
                (
                    select json_agg(obj)
                    from unnest(array[
                        jsonb_build_object(
                            'value', 'TIN',
                            'text', 'TIN NPWP',
                            'selected', case when x.buyerdocumentfull = 'TIN NPWP' then 'selected' else '' end
                        ),
                        jsonb_build_object(
                            'value', 'TIN',
                            'text', 'TIN NIK',
                            'selected', case when x.buyerdocumentfull = 'TIN NIK' then 'selected' else '' end
                        ),
                        jsonb_build_object(
                            'value', 'National ID',
                            'text', 'National ID',
                            'selected', case when x.buyerdocumentfull = 'National ID' then 'selected' else '' end
                        ),
                        jsonb_build_object(
                            'value', 'Other ID',
                            'text', 'Other ID',
                            'selected', case when x.buyerdocumentfull = 'Other ID' then 'selected' else '' end
                        )
                    ]) as obj
                ) as option_select,
                json_agg(distinct
                    jsonb_build_object(
                        'i_nota', x.id,
                        'refdesc', x.refdesc,
                        'taxinvoicedate', x.taxinvoicedate,
                        'selleridtku', x.selleridtku,
                        'buyertin', x.buyertin,
                        'buyerdocument', x.buyerdocument,
                        'buyercountry', x.buyercountry,
                        'buyerdocumentnumber', x.buyerdocumentnumber,
                        'buyername', x.buyername,
                        'buyeradress', x.buyeradress,
                        'buyeremail', x.buyeremail,
                        'buyeridtku', x.buyeridtku,
                        'detailnota', x.detail
                    )
                ) as nota_array,
                x.id as i_nota
            from (
                SELECT a.id,
                    $i_document_column AS RefDesc,
                    a.d_document AS TaxInvoiceDate,
                    regexp_replace(trim(c.detail_constant),'[^\w]+','','g') AS SellerIDTKU,
                    data_customer[2] AS BuyerTin,
                    data_customer[1] AS BuyerDocument,
                    'IDN' AS BuyerCountry,
                    data_customer[5] AS BuyerDocumentNumber,
                    data_customer[3] AS BuyerName,
                    data_customer[4] AS BuyerAdress,
                    '-' AS BuyerEmail,
                    data_customer[7] AS BuyerIDTKU,
                    data_customer[6] AS BuyerDocumentFull,
                    json_agg(distinct
                        jsonb_build_object(
                            'tinnpwp', jsonb_build_object(
                                'tinbuyerdocument', data_customer_npwp[1],
                                'tinbuyertin', data_customer_npwp[2],
                                'tinbuyername', data_customer_npwp[3],
                                'tinbuyeradress', data_customer_npwp[4],
                                'tinbuyerdocumentnumber', data_customer_npwp[5],
                                'tinbuyerdocumentfull', data_customer_npwp[6],
                                'tinbuyeridtku', data_customer_npwp[7]
                            ),
                            'tinnik', jsonb_build_object(
                                'tinbuyerdocument', data_customer_nik[1],
                                'tinbuyertin', data_customer_nik[2],
                                'tinbuyername', data_customer_nik[3],
                                'tinbuyeradress', data_customer_nik[4],
                                'tinbuyerdocumentnumber', data_customer_nik[5],
                                'tinbuyerdocumentfull', data_customer_nik[6],
                                'tinbuyeridtku', data_customer_nik[7]
                            ),
                            'tinnatid', jsonb_build_object(
                                'tinbuyerdocument', data_customer_natid[1],
                                'tinbuyertin', data_customer_natid[2],
                                'tinbuyername', data_customer_natid[3],
                                'tinbuyeradress', data_customer_natid[4],
                                'tinbuyerdocumentnumber', data_customer_natid[5],
                                'tinbuyerdocumentfull', data_customer_natid[6],
                                'tinbuyeridtku', data_customer_natid[7]
                            ),
                            'tinotid', jsonb_build_object(
                                'tinbuyerdocument', data_customer_otid[1],
                                'tinbuyertin', data_customer_otid[2],
                                'tinbuyername', data_customer_otid[3],
                                'tinbuyeradress', data_customer_otid[4],
                                'tinbuyerdocumentnumber', data_customer_otid[5],
                                'tinbuyerdocumentfull', data_customer_otid[6],
                                'tinbuyeridtku', data_customer_otid[7]
                            )
                        )
                    ) as data_tin_customer,
                    json_agg(distinct
                        jsonb_build_object(
                            'opt', aa.opt,
                            'code', aa.code,
                            'name', aa.name,
                            'unit', aa.unit,
                            'price', aa.price,
                            'qty', aa.qty,
                            'totaldiscount', aa.totaldiscount,
                            'taxbase', aa.taxbase,
                            'othertaxbase', aa.othertaxbase,
                            'vatrate', aa.vatrate,
                            'vat', aa.vat
                        )
                    ) as detail
                FROM tm_nota_penjualan a
                inner join (
                    WITH cte AS (
                        SELECT a.id_document, coalesce(d.i_document_new, d.i_document) AS i_document, d.d_document, upper(coalesce(a.e_product_jasa_name, b.e_product_basename)) AS e_product_basename, CASE WHEN d.f_jasa = 't' THEN 'UM.0032' ELSE c.i_satuan_code_pajak END AS Unit, round(a.v_price,2) AS Price,
                        a.n_diskon1, a.n_diskon2,a.n_diskon3,COALESCE(n_diskon4,0) AS n_diskon4, CASE WHEN d.f_jasa = 't' THEN 'B' ELSE 'A' END AS Opt, round(sum(a.n_quantity),2) AS Qty
                        FROM tm_nota_penjualan_item a
                        INNER JOIN tm_nota_penjualan d ON (d.id = a.id_document)
                        LEFT JOIN tr_product_base b ON (b.id = a.id_product)
                        LEFT JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND b.id_company = c.id_company)
                        WHERE d.d_document BETWEEN '$dfrom' AND '$dto' $where_i_nota_idx
                        AND d.i_status = '6' AND d.id_company = '$this->id_company' AND a.n_quantity > 0
                        GROUP BY 1,2,3,4,5,6,7,8,9,10,11
                        ORDER BY 1
                    )
                    SELECT a.id_document, a.Opt, '000000' AS Code, e_product_basename AS Name, Unit, Price, Qty, v6.v_discount_total AS TotalDiscount,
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
                    ORDER BY 1
                ) aa on (aa.id_document = a.id)
                INNER JOIN tr_customer b ON	(b.id = a.id_customer)
                LEFT JOIN public.constant c ON (c.constant = 'SellerIDTKU' AND c.id_company = a.id_company),
                LATERAL (
                    SELECT regexp_replace(trim(b.i_customer_npwp),'[^\w]+','','g') AS npwp, regexp_replace(trim(b.i_nik),'[^\w]+','','g') AS nik,
                length(regexp_replace(trim(b.i_customer_npwp),'[^\w]+','','g')) AS npwp_length, length(regexp_replace(trim(b.i_nik),'[^\w]+','','g')) AS nik_length
                ) e,
                LATERAL (
                    SELECT CASE
                        WHEN npwp_length = 16 then array['TIN', npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan'), repeat('0', 16), 'TIN NPWP', substring(concat(npwp,'0000000000000'),1 ,22)]
                        WHEN npwp_length != 16 AND npwp_length = 15 then array['TIN', '0'||npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan'), repeat('0', 16), 'TIN NPWP', substring(concat('0'||npwp,'0000000000000'),1 ,22)]
                        WHEN nik_length = 16 and nik != '0000000000000000' then array['TIN', nik, e_nik_name, replace(e_nik_alamat,'&','dan'), repeat('0', 16), 'TIN NIK', substring(concat(nik,'0000000000000'),1 ,22)]
                        WHEN nik_length = 15 then array['TIN', 'Tidak Valid', e_nik_name, replace(e_nik_alamat,'&','dan'), repeat('0', 16), 'TIN NIK', substring(concat('',''),1 ,22)]
                        WHEN nik_length = 16 and nik != '0000000000000000' then array['National ID', repeat('0', 16), e_nik_name, replace(e_nik_alamat,'&','dan'), nik, 'National ID', '000000']
                        WHEN nik_length = 15 then array['National ID', 'Tidak Valid', e_nik_name, replace(e_nik_alamat,'&','dan'), 'Tidak Valid', 'National ID', '000000']
                        else array['Other ID', repeat('0', 16), b.e_customer_name, replace(e_customer_address,'&','dan'), repeat('0', 16), 'Other ID', '000000']
                    END AS data_customer,
                    CASE
                        WHEN npwp_length = 16 then array['TIN', npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan'), repeat('0', 16), 'TIN NPWP', substring(concat(npwp,'0000000000000'),1 ,22)]
                        WHEN npwp_length != 16 AND npwp_length = 15 then array['TIN', '0'||npwp, e_customer_npwp, replace(i_customer_npwp_address,'&','dan'), repeat('0', 16), 'TIN NPWP', substring(concat('0'||npwp,'0000000000000'),1 ,22)]
                        else array['TIN', '', e_customer_npwp, replace(i_customer_npwp_address,'&','dan'), repeat('0', 16), 'TIN NPWP', substring(concat('',''),1 ,22)]
                    END AS data_customer_npwp,
                    CASE
                        WHEN nik_length = 16 and nik != '0000000000000000' then array['TIN', nik, e_nik_name, replace(e_nik_alamat,'&','dan'), repeat('0', 16), 'TIN NIK', substring(concat(nik,'0000000000000'),1 ,22)]
                        WHEN nik_length = 15 then array['TIN', 'Tidak Valid', e_nik_name, replace(e_nik_alamat,'&','dan'), repeat('0', 16), 'TIN NIK', substring(concat('',''),1 ,22)]
                        else array['TIN', '', e_nik_name, replace(e_nik_alamat,'&','dan'), repeat('0', 16), 'TIN NIK', substring(concat('',''),1 ,22)]
                    END AS data_customer_nik,
                    CASE
                        WHEN nik_length = 16 and nik != '0000000000000000' then array['National ID', repeat('0', 16), e_nik_name, replace(e_nik_alamat,'&','dan'), nik, 'National ID', '000000']
                        WHEN nik_length = 15 then array['National ID', 'Tidak Valid', e_nik_name, replace(e_nik_alamat,'&','dan'), 'Tidak Valid', 'National ID', '000000']
                        else array['National ID', repeat('0', 16), e_nik_name, replace(e_nik_alamat,'&','dan'), '', 'National ID', '000000']
                    END AS data_customer_natid,
                    array['Other ID', repeat('0', 16), b.e_customer_name, replace(e_customer_address,'&','dan'), repeat('0', 16), 'Other ID', '000000'] as data_customer_otid
                ) d
                WHERE d_document BETWEEN '$dfrom' AND '$dto' $where_i_nota_id
                AND i_status = '6' AND a.id_company = '$this->id_company'
                group by 1,2,3,4,5,6,7,8,9,10,11,12,13
                ORDER BY a.id
            ) x
            inner join tm_nota_penjualan a on a.id = x.id
            INNER JOIN (
                SELECT DISTINCT a.id_document, b.id_document as id_sj, coalesce(c.i_document_new, c.i_document) AS i_document, c.d_document
                FROM tm_nota_penjualan_item a
                inner join tm_nota_penjualan d ON (d.id = a.id_document)
                inner join tm_sj_item b on b.id = a.id_document_reff
                INNER JOIN tm_sj c ON (c.id = b.id_document)
                WHERE d.d_document BETWEEN '$dfrom' AND '$dto' $where_i_nota_idx
                AND d.i_status = '6' AND c.i_status = '6' AND a.id_company = '$this->id_company' AND a.n_quantity > 0
                ORDER BY 2
            ) b ON
                (b.id_document = a.id)
            /* INNER JOIN tm_sj c ON
                (c.id = b.id_sj) */
            INNER JOIN tr_customer f ON
                (f.id = a.id_customer)
            INNER JOIN tr_area g ON
                (g.id = a.id_area)
            INNER JOIN tm_user_area h ON
                (h.id_area = g.id and h.id_company = a.id_company)
            where a.id_company = '$this->id_company'
                AND h.username = '$this->username'
                $where_i_nota_id
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.i_status = '6'
            group by 1,2,3,4,/* 5,6, */7,8,9,10,11,12,15
        SQL;
        return $this->db->query($sql_new);
    }

    public function get_list_document($id_company, $d_from, $d_to, $cari)
    {
        $i_document_column = 'coalesce(i_document_new, i_document)';
        /* if ($this->id_company == '30') {
            $i_document_column = 'i_document_new';
        } */

        $sql = <<<SQL
            SELECT $i_document_column AS i_document FROM tm_nota_penjualan a
            WHERE a.id_company = '$id_company'
            AND a.d_document::DATE BETWEEN '$d_from' AND '$d_to'
            AND a.i_status <> '5'
            AND $i_document_column ILIKE '%$cari%'
            ORDER BY $i_document_column ASC
        SQL;

        return $this->db->query($sql);
    }

    public function check_nota($i_referensi_nota)
    {
        return $this->db->query("SELECT * FROM tm_nota_penjualan WHERE coalesce(i_document_new,i_document) = '$i_referensi_nota' AND i_status = '6' AND id_company = $this->id_company");
    }

    public function update_nota($i_seri_pajak, $d_seri_pajak, $i_referensi_nota)
    {
        $this->db->query(
            "UPDATE tm_nota_penjualan SET i_pajak = '$i_seri_pajak', d_pajak = '$d_seri_pajak' WHERE id_company = '$this->id_company' AND coalesce(i_document_new, i_document) = '$i_referensi_nota'"
        );
        /* $data = [
            'i_pajak' => $i_seri_pajak,
            'd_pajak'      => $d_seri_pajak
        ];

        $this->db->where('i_document', $i_referensi_nota);
        $this->db->where('id_company', $this->id_company);
        $this->db->update('tm_nota_penjualan', $data); */
    }

}
/* End of file Mmaster.php */
