<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model{

    protected $table_header = 'tm_faktur_makloon_material';
    protected $table_item = 'tm_faktur_makloon_material_item';

    function data($i_menu, $folder, $dfrom, $dto, $search_product='')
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
        $sql = <<<SQL
                SELECT ROW_NUMBER() OVER() AS no, id, i_faktur_supplier, d_faktur_supplier, d_terima_faktur, i_supplier, e_supplier_name, string_agg(i_document_supplier, ', ') AS i_document_supplier,
                    i_pajak, v_total_netto,
                    e_remark, i_status, id_company, e_status_name, label_color, i_level, e_level_name, v_sisa, id_closing,
                    '$i_menu' i_menu,
                    '$folder' folder,
                    '$dfrom' dfrom,
                    '$dto' dto
                FROM (
                        SELECT DISTINCT a.id, a.i_faktur_supplier, to_char(a.d_faktur_supplier, 'DD-MM-YYYY') d_faktur_supplier, to_char(a.d_terima_faktur, 'DD-MM-YYYY') d_terima_faktur, b2.i_supplier, b2.e_supplier_name,
                                a.i_pajak, a.v_total_netto, a.e_remark, a.i_status, a.id_company,
                                d.e_status_name, d.label_color, l.i_level, l.e_level_name, a.v_sisa, f.i_menu, k.id_closing,
                                g.i_document_supplier
                        FROM $this->table_header a
                        INNER JOIN $this->table_item b ON b.id_document = a.id
                        INNER JOIN tr_supplier b2 ON b2.id = a.id_supplier
                        JOIN tr_status_document d ON (a.i_status = d.i_status)
                        JOIN tr_departement_cover e ON (e.i_bagian = a.i_bagian AND a.id_company = e.id_company)
                        LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                        LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                        LEFT JOIN public.tm_menu gg ON
                            (gg.i_menu = '$i_menu')
                        LEFT JOIN (
                            SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                            FROM tm_closing a
                            INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                            WHERE a.id_company = $idcompany and b.f_open_closing = 'f'
                        ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                        LEFT JOIN tm_masuk_makloon g ON g.id = b.id_document_ref
                        WHERE a.i_status <> '5'
                            AND a.id_company = '$idcompany'
                            AND e.i_departement = '$this->i_departement'
                            AND e.i_level = '$this->i_level'
                            AND username = '$this->username'
                            $where
                ) as a
                GROUP BY a.id, a.i_faktur_supplier, a.d_faktur_supplier, a.d_terima_faktur, a.i_supplier, a.e_supplier_name,
                    a.i_pajak, a.v_total_netto, a.e_remark, a.i_status, a.id_company,
                    a.e_status_name, a.label_color, a.i_level, a.e_level_name, a.v_sisa, a.id_closing
                order by case i_status when '2' then 1 else 2 end, d_faktur_supplier asc
        SQL;

        $datatables->query($sql,false);

        $datatables->edit('v_total_netto', function ($data) {
            $total = formatRoundOrInt($data['v_total_netto'], 2);
            $html = <<<HTML
                <div class="text-right">$total</div>
            HTML;
            return $html;
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_sisa', function ($data) {
            if ($data['i_status'] == '6') {
                if ((float) $data['v_sisa'] > 0) {
                    return '<span class="label label-primary label-rouded">Nunggu Bayar</span>';
                }
                return '<span class="label label-success label-rouded">Lunas</span>';
            }
            return '-';
        });

        $datatables->add(
            'action',
            function ($data) use ($search_product) {
                $id      = trim($data['id']);
                $i_menu  = $data['i_menu'];
                $i_status = $data['i_status'];
                $i_level = $data['i_level'];
                $isupplier = $data['i_supplier'];
                $folder  = $data['folder'];
                $dfrom   = $data['dfrom'];
                $dto     = $data['dto'];
                $id_closing     = $data['id_closing'];
                $data    = '';

                if (check_role($i_menu, 2)) {
                    $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;";
                }
                if($id_closing == null) {
                    if (check_role($i_menu, 3)) {
                        if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                            $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 3)) {
                        if ($i_status == '6' || $i_status == '12' || $i_status == '13') {
                            $data .= "<a href=\"#\" title='Edit No Pajak' onclick='show(\"$folder/cform/editpajak/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-pencil fa-lg'></i></a>&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 7) && $i_status == '2') {
                        if (($i_level == $this->session->userdata('i_level') || $this->session->userdata('i_level') == 1)) {
                            $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$isupplier/$dfrom/$dto/$search_product\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                        }
                    }
                    if (check_role($i_menu, 4) && ($i_status == '1')) {
                        $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$search_product\"); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                    }
                }
                return $data;
            }
        );
        $datatables->hide('id');
        $datatables->hide('i_supplier');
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


    public function bagian()
    {
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
            ORDER BY 4, 3 ASC NULLS LAST
        SQL;
        return $this->db->query($sql, false);
    }

    public function list_referensi_data($id_company, $d_from, $_dto)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            SELECT
                ROW_NUMBER() OVER() AS NO, i_document, d_document, jenis_makloon, i_document_ref, d_document_ref, i_document_supplier, i_document_om, concat(e_bagian_name, ' | ', supplier_name) AS partner,  e_remark, id, id_supplier , id_closing
            FROM (
                    /** Penerimaan makloon pengsetan */
                    SELECT DISTINCT
                        a.i_document, a.d_document, e_type_makloon_name AS jenis_makloon, a.i_document_supplier AS i_document_ref, a.d_supplier AS d_document_ref, d.i_supplier AS e_bagian_name, d.e_supplier_name AS supplier_name, a.e_remark,
                        a.id, d.id AS id_supplier, a.id_type_makloon, k.id_closing, a.i_document_supplier, o.i_document AS i_document_om
                    FROM tm_masuk_makloon a
                    INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
                    INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_reff
                    INNER JOIN tr_type_makloon m ON (m.id = a.id_type_makloon)
                    INNER JOIN tr_supplier d ON d.id = c.id_supplier
                    LEFT JOIN tm_order_makloon_material o ON o.id_document_ref = c.id AND o.table_name = 'tm_keluar_makloon' AND o.i_status = '6'
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE a.i_status = '6' AND a.id_company = $id_company
                        AND a.id NOT IN (
                            SELECT a.id_document_ref
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document
                            WHERE b.id_company = $id_company AND a.id_document_ref IS NOT NULL AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
            ) x
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_document', function($row) {
            return date('d-m-Y', strtotime($row['d_document']));
        });

        $datatables->edit('d_document_ref', function($row) {
            return date('d-m-Y', strtotime($row['d_document_ref']));
        });

        $datatables->add('action', function ($row) {
            $no = $row['no'];
            $id_supplier = $row['id_supplier'];
            $id_document_ref = $row['id'];
            $id_closing = $row['id_closing'];
            $data = '';
            if($id_closing == null) {
                $data = <<<HTML
                    <label class="custom-control custom-checkbox">
                    <input type="checkbox" id="cb_$no" name="items[$no][chk]" class="custom-control-input">
                    <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                    <input name="items[$no][id_document_ref]" value="$id_document_ref" type="hidden">
                    <input name="items[$no][id_supplier]" id="id_supplier_$no" value="$id_supplier" type="hidden">
                HTML;
            }

            return $data;
        });

        $datatables->hide('id');
        $datatables->hide('id_supplier');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function list_referensi_data_transfer($id_company, $d_from, $_dto)
    {
        $link_db = null;
        $i_menu = $this->i_menu;
        $folder = $this->global['folder'];
        $sql = <<<SQL
            SELECT
                url_db, db_port, user_postgre, password_postgre, db_name,
                string_agg(DISTINCT id_company_tujuan::text, ',') AS id_company_tujuan,
                string_agg(DISTINCT id_company::text, ',') AS id_company,
                string_agg(DISTINCT id_company_unity::text, ',') AS id_company_unity,
                string_agg(DISTINCT id_company_from::text, ',') AS id_company_from
            FROM "produksi"."tr_link_db" WHERE "f_status" = 'true'
                AND "id_company_tujuan" = $id_company
                AND db_name = '$this->DB_UNITY'
            GROUP BY 1,2,3,4,5
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $link_db = $query->row();
        }

        if ($link_db == null) {
            return null;
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            SELECT
                ROW_NUMBER() OVER() AS NO, i_document, d_document, i_pajak, d_pajak, d_receive, e_supplier_name, items, i_btm, i_sj, k.id_closing,
                (
                    d_document::date BETWEEN now()::date - INTERVAL '2 months' AND now()::date
                ) AS is_max_range_sj
            FROM (
                    /* UNITY  */
                    with db_link as (
                        select
                            *
                        from
                        produksi.dblink( 'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
                        $$
                            select a.i_nota, a.d_nota, a.i_seri_pajak, d_pajak, d_sj_receive, a.i_customer_id, a.i_company, a.i_spb_po, a.i_sj, a.d_sj
                            from tm_sj a
                            where a.i_spb_po is not null
                                and a.f_nota_cancel = 'f'
                                and a.f_sj_cancel = 'f'
                                and a.i_nota is not null
                                AND a.i_customer_id IN ($link_db->id_company_from)
                                AND a.i_company IN ($link_db->id_company_unity)
                        $$ ) as get_data (
                            i_nota varchar(50),
                            d_nota date,
                            i_seri_pajak varchar(70),
                            d_pajak date,
                            d_sj_receive date,
                            i_customer int,
                            i_company int,
                            i_spb_po varchar(50),
                            i_sj varchar(50),
                            d_sj date
                        )
                    )
                    select distinct a.i_nota as i_document, a.d_nota as d_document, a.i_seri_pajak as i_pajak, a.d_pajak, coalesce(a.d_sj_receive, a.d_nota) as d_receive, c.name as e_supplier_name, jsonb_agg(distinct jsonb_build_object('id_supplier', k.id_supplier, 'id_document_ref', k.id, 'table_name', k.table_name)) as items, string_agg(distinct concat(k.i_document, ' - ', k.d_document), ', ') as i_btm, string_agg(distinct concat(a.i_sj, ' - ', a.d_sj, ' (', a.i_spb_po, ')'), ', ') as i_sj from db_link a
                    inner join tr_link_db b on (b.id_company_from = a.i_customer and b.id_company_unity = a.i_company)
                    inner join public.company c on c.id = b.id_company
                    left join (
                        select id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloon' as table_name
                        FROM tm_masuk_makloon
                        WHERE id_company = $id_company and i_status = '6'
                        AND id NOT IN (
                            SELECT a.id_document_ref
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
                        order by i_document_supplier, i_document_om asc
                    ) k on (k.i_document_supplier = a.i_sj and k.i_document_om = a.i_spb_po)
                    where b.id_company_tujuan = $id_company and k.id is not null and a.d_nota between '$d_from' and '$_dto'
                    group by 1,2,3,4,5,6
                    /* UNITY  */
                    union
                    /* ERP PRODUKSI */
                    SELECT distinct a.i_document, a.d_document, a.i_pajak, a.d_pajak, coalesce(d.d_receive, a.d_document) as d_receive, dd."name" as e_supplier_name, jsonb_agg(distinct jsonb_build_object('id_supplier', k.id_supplier, 'id_document_ref', k.id, 'table_name', k.table_name)) as items, string_agg(distinct concat(k.i_document, ' - ', k.d_document), ', ') as i_btm, string_agg(distinct concat(d.i_document, ' - ', d.d_document, ' (', e.i_referensi, ')'), ', ') as i_sj from tm_nota_penjualan a
                    inner join tm_nota_penjualan_item b on b.id_document = a.id
                    inner JOIN tr_product_base bs ON (bs.id = b.id_product and bs.id_company = b.id_company)
                    inner join tm_sj_item c on c.id = b.id_document_reff and c.id_product = b.id_product
                    inner join tm_sj d on d.id = c.id_document
                    inner join tm_spb e on e.id = d.id_document_reff
                    inner join tm_spb_item f on f.id_document = e.id and c.id_product = f.id_product
                    inner JOIN tr_customer bb ON (bb.id = a.id_customer)
                    inner JOIN public.company dd ON (dd.id = a.id_company)
                    left join (
                        select id, i_document, d_document, i_document_supplier, i_document_om, id_supplier, 'tm_masuk_makloon' as table_name
                        FROM tm_masuk_makloon
                        WHERE id_company = $id_company and i_status = '6'
                        AND id NOT IN (
                            SELECT a.id_document_ref
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
                        order by i_document_supplier, i_document_om asc
                    ) k on (k.i_document_supplier = d.i_document and k.i_document_om = e.i_referensi)
                    where a.i_status = '6' and d.i_status = '6' and k.id is not null and e.i_status = '6' AND e.f_jasa = true and a.d_document between '$d_from' and '$_dto' AND bb.id_company_customer = $id_company
                    group by 1,2,3,4,5,6
                    /* ERP PRODUKSI */
            ) x
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(x.d_document, 'yyyymm'))
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('d_document', function($row) {
            return date('d-m-Y', strtotime($row['d_document']));
        });

        $datatables->add('action', function ($row) use($i_menu, $folder, $d_from, $_dto) {
            $no = $row['no'];
            $items = $row['items'];
            $i_document = $row['i_document'];
            $d_document = $row['d_document'];
            $i_pajak = $row['i_pajak'];
            $d_pajak = $row['d_pajak'];
            $d_receive = $row['d_receive'];
            $data_nota = [
                'i_document' => $i_document,
                'd_document' => $d_document,
                'i_pajak' => $i_pajak,
                'd_pajak' => $d_pajak,
                'd_receive' => $d_receive,
            ];
            $items = $row['items'];
            $id_closing = $row['id_closing'];
            $is_max_range_sj = $row['is_max_range_sj'];
            $data    = '';
            if (check_role($i_menu, 1) /* && $id_closing == null */) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/proses_transfer/".encrypt_url($items)."/".encrypt_url(json_encode($data_nota))."/$d_from/$_dto\",\"#main\"); return false;'><i class='fa-lg ti-new-window'></i></a>";
            }
            return $data;
        });

        $datatables->hide('items');
        $datatables->hide('i_pajak');
        $datatables->hide('d_pajak');
        $datatables->hide('d_receive');
        $datatables->hide('id_closing');
        $datatables->hide('is_max_range_sj');

        return $datatables->generate();
    }

    public function get_supplier($id_supplier)
    {
        $sql = "SELECT * FROM tr_supplier WHERE id=$id_supplier";
        return $this->db->query($sql);
    }

    /**@params Array
     * [
     *  id_document_ref integer,
     *  table_name string,
     * ]
     *
     * ketentuan harga cones untuk kondisi bis-bisan
     * jika material masuk merupakan bis-bisan maka harga cones ambil dari material keluar-nya
     * jika material masuk bukan bis-bisan maka harga cones ambil dari material masuk-nya
     */
    public function get_data_ref($params=array())
    {
        $all_id_ref = [];
        foreach ($params as $param) {
            $all_id_ref[] = $param['id_document_ref'];
        };

        $all_id_ref = join("', '", $all_id_ref);

        $sql = <<<SQL
            SELECT
                b.id_material, b.e_remark,
                a.i_document, a.d_document,
                a.i_document AS i_document_ref,
                a.i_document_supplier,
                o.i_document AS i_document_om,
                o.id AS id_om,
                d.e_supplier_name, a.e_remark,
                a.id AS id_document_ref,
                d.id AS id_supplier,
                e.i_material, e.e_material_name, f.e_satuan_name,
                COALESCE(p.v_price, w.v_price,	0) v_price,
                CASE
                    WHEN d.f_pkp = 't' THEN t.n_tax
                    ELSE 0
                END AS n_tax,
                c.id_type_makloon,
                w.f_cones AS f_cones_material_in,
                w.n_min_cones_order AS n_min_cones_order_material_in,
                w.v_cones_price AS v_cones_price_material_in,
                x.f_cones AS f_cones_material_out,
                x.n_min_cones_order AS n_min_cones_order_material_out,
                x.v_cones_price AS v_cones_price_material_out,
                COALESCE (y.f_bis_bisan, false) AS f_bis_bisan,
                /* sum( */ COALESCE(b.n_quantity_masuk_keuangan, b.n_quantity) /* ) */ AS n_quantity
                /* w.f_cones, w.n_min_cones_order, w.v_cones_price,*/
                /* sum(b.n_quantity) AS n_quantity*/
                /* sum(b.n_quantity_masuk_keuangan) AS <n_quantity></n_quantity>*/
            FROM tm_masuk_makloon a
            INNER JOIN tm_masuk_makloon_item b ON b.id_document = a.id
            INNER JOIN tm_keluar_makloon c ON c.id = b.id_document_reff
            INNER JOIN tm_sj_makloon_keluar_masuk_item cc ON cc.id_document = c.id AND cc.id = b.id_document_reff_item
            INNER JOIN tr_supplier d ON d.id = a.id_supplier
            INNER JOIN tr_material e ON	e.id = b.id_material
            INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND f.id_company = e.id_company
            LEFT JOIN tr_tax_amount t ON t.d_start <= c.d_document AND t.d_finish >= c.d_document
            LEFT JOIN (
                    SELECT DISTINCT ON (id_supplier, id_type_makloon, id_material)
                        id_supplier, id_type_makloon, id_material, v_price, d_berlaku, d_entry, f_cones, n_min_cones_order, v_cones_price
                    FROM tr_makloon_material
                    ORDER BY id_supplier, id_type_makloon, id_material, d_entry DESC
            ) w ON w.id_supplier = d.id AND w.id_material = b.id_material AND w.id_type_makloon = c.id_type_makloon
            LEFT JOIN (
                    SELECT
                        DISTINCT ON (id_supplier, id_type_makloon, id_material)
                        id_supplier, id_type_makloon, id_material, v_price, d_berlaku, d_entry, f_cones, n_min_cones_order, v_cones_price
                    FROM tr_makloon_material
                    ORDER BY id_supplier, id_type_makloon, id_material, d_entry DESC
                    ) x ON x.id_supplier = d.id AND x.id_material = cc.id_material_keluar AND x.id_type_makloon = c.id_type_makloon
            LEFT JOIN tr_type_makloon y ON y.id = c.id_type_makloon
            LEFT JOIN tm_order_makloon_material o ON o.id_document_ref = c.id AND o.table_name = 'tm_keluar_makloon' AND o.i_status = '6'
            LEFT JOIN tm_order_makloon_material_item p ON p.id_document = o.id AND p.id_material = b.id_material
            WHERE a.id IN ('$all_id_ref')
            -- GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25
        SQL;

        return $this->db->query($sql);
    }

    public function generate_nomor_dokumen($date, $i_bagian)
    {
        $prefix = 'FP';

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
        $result = (int) $query->row()->cnt +1;
        $max = sprintf('%06d', $result);

        return "$prefix-$ym-$max";
    }

    public function insert_header(
        $i_bagian, $i_document, $d_document, $id_supplier, $i_pajak, $d_pajak, $i_faktur_supplier, $d_faktur_supplier, $d_terima_faktur, $d_jatuh_tempo, $e_remark,
        $v_total_dpp=0, $v_total_ppn=0, $v_total_bruto=0, $v_total_diskon=0, $v_total_netto=0,
        $id_company, $n_digit_pembulatan=2
    )
    {
        $data = [
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_supplier' => $id_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
            'd_faktur_supplier' => $d_faktur_supplier,
            'd_terima_faktur' => $d_terima_faktur,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'e_remark' => $e_remark,
            'v_total_dpp' => $v_total_dpp,
            'v_total_ppn' => $v_total_ppn,
            'v_total_bruto' => $v_total_bruto,
            'v_total_diskon' => $v_total_diskon,
            'v_total_netto' => $v_total_netto,
            'v_sisa' => $v_total_netto,
            'id_company' => $id_company,
            'n_digit_pembulatan' => $n_digit_pembulatan,
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header(
        $id, $i_bagian, $i_document, $d_document, $id_supplier, $i_pajak, $d_pajak, $i_faktur_supplier, $d_faktur_supplier, $d_terima_faktur, $d_jatuh_tempo, $e_remark,
        $v_total_dpp=0, $v_total_ppn=0, $v_total_bruto=0, $v_total_diskon=0, $v_total_netto=0,
        $id_company, $n_digit_pembulatan=2
    )
    {
        $data = [
            'i_bagian' => $i_bagian,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'id_supplier' => $id_supplier,
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
            'd_faktur_supplier' => $d_faktur_supplier,
            'd_terima_faktur' => $d_terima_faktur,
            'd_jatuh_tempo' => $d_jatuh_tempo,
            'e_remark' => $e_remark,
            'v_total_dpp' => $v_total_dpp,
            'v_total_ppn' => $v_total_ppn,
            'v_total_bruto' => $v_total_bruto,
            'v_total_diskon' => $v_total_diskon,
            'v_total_netto' => $v_total_netto,
            'v_sisa' => $v_total_netto,
            'id_company' => $id_company,
            'd_update' => date("Y-m-d H:i:s"),
            'n_digit_pembulatan' => $n_digit_pembulatan
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function delete_detail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_item);
    }

    public function insert_detail(
        $insert_id,
        $id_document_ref,
        $id_document_ref_item,
        $id_material,
        $n_quantity,
        $v_price_makloon = 0,
        $v_price_manual = 0,
        $v_dpp = 0,
        $v_ppn = 0,
        $n_diskon = 0,
        $v_diskon = 0,
        $v_total = 0,
        $v_pembulatan = 0,
        $e_remark, $n_tax=0, $id_type_makloon, $v_cones_price=0, $v_cones_price_default=0, $n_min_cones_order_default=0, $id_om=null
    ) {

        $data = [
            'id_document' => $insert_id,
            'id_document_ref' => $id_document_ref,
            'id_document_ref_item' => $id_document_ref_item,
            'id_material' => $id_material,
            'n_quantity' => $n_quantity,
            'v_price_makloon' => $v_price_makloon,
            'v_price_manual' => $v_price_manual,
            'v_dpp' => $v_dpp,
            'v_ppn' => $v_ppn,
            'n_diskon' => $n_diskon,
            'v_diskon' => $v_diskon,
            'v_total' => $v_total,
            'v_pembulatan' => $v_pembulatan,
            'e_remark' => $e_remark,
            'n_tax' => $n_tax,
            'id_type_makloon' => $id_type_makloon,
            'v_cones_price' => $v_cones_price,
            'v_cones_price_default' => $v_cones_price_default,
            'n_min_cones_order_default' => $n_min_cones_order_default,
        ];

        if ($id_om != null && (int) $id_om > 0) {
            $data['id_om'] = $id_om;
        }

        $this->db->insert($this->table_item, $data);

    }

    public function data_header($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_supplier, b.e_supplier_name
            FROM $this->table_header a
            INNER JOIN tr_supplier b on b.id = a.id_supplier
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function data_detail($id)
    {
        $sql = <<<SQL
            SELECT DISTINCT b.*, j1.i_document AS i_document_ref,
                m.i_material, m.e_material_name, s.e_satuan_name,
                j1.i_document_supplier,
                o.i_document AS i_document_om
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            LEFT JOIN tm_masuk_makloon j1 ON j1.id = b.id_document_ref
            LEFT JOIN tm_masuk_makloon_item j2 ON j2.id_document = j1.id
            INNER JOIN tr_material m ON m.id = b.id_material
            INNER JOIN tr_satuan s ON s.i_satuan_code = m.i_satuan_code AND s.id_company = m.id_company
            LEFT JOIN tm_order_makloon_Material o ON o.id = b.id_om
            WHERE a.id = $id
        SQL;
        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '9' || $istatus == '5') {
            // action batal atau hapus
            $this->db->where('id', $id);
            $this->db->update($this->table_header, ['i_status' => $istatus]);
        } else {
            if ($istatus == '3' || $istatus == '11') {
                $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from $this->table_header a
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
                } else if ($istatus == '11') {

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
    					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_notabtb');", FALSE);
                }
            } else {
                $data = array(
                    'i_status'  => $istatus,
                );
            }
            $this->db->where('id', $id);
            $this->db->update($this->table_header, $data);

            // last status = nunggu bayar
            if (@$data['i_status'] == '11') {
                $this->check_update_harga_panel_supplier($id);
            }
        }
    }

    public function update_pajak($id, $i_pajak, $d_pajak, $i_faktur_supplier)
    {
        $data = [
            'i_pajak' => $i_pajak,
            'd_pajak' => $d_pajak,
            'i_faktur_supplier' => $i_faktur_supplier,
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    // tambah harga makloon panel jika kosong,
    // jika ada tambah dan update tgl berlaku
    public function check_update_harga_panel_supplier($id)
    {
        //get all product price in document
        $sql = <<<SQL
            SELECT a.id_supplier, b.*
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            WHERE a.id = $id
        SQL;

        $all_item = $this->db->query($sql);

        foreach (@$all_item->result() as $row) {

            $harga_makloon = (float) $row->v_price_makloon;
            $harga_manual = (float) $row->v_price_manual;

            if ($harga_makloon == $harga_manual) {
                continue;
            }

            $id_supplier = $row->id_supplier;
            $id_type_makloon = $row->id_type_makloon;
            $id_material = $row->id_material;
            $v_price = $row->v_price_manual;

            // insert baru
            $this->insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_material, $v_price);

            // update harga sebelumnya
            $d_berlaku = date('Y-m-d');
            $this->update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_material, $d_berlaku);
        }

    }

    public function insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_material, $v_price)
    {
        $sql = <<<SQL
            INSERT INTO tr_makloon_material (id_supplier, id_type_makloon, id_material, v_price, n_qty, d_berlaku, e_remark, i_status, d_entry, d_approve, i_approve_urutan)
            VALUES ($id_supplier, $id_type_makloon, $id_material, $v_price, 1, 'NOW()', 'System', '6', 'NOW()', 'NOW()', '2' )
            ON CONFLICT (id_supplier, id_type_makloon, id_material, d_berlaku) DO UPDATE SET v_price = EXCLUDED.v_price;
        SQL;

        return $this->db->query($sql);
    }

    public function update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_material, $d_berlaku)
    {
        $sql = <<<SQL
            SELECT * FROM tr_makloon_material
            WHERE id_supplier = $id_supplier AND id_type_makloon = $id_type_makloon AND id_material = $id_material AND d_berlaku < '$d_berlaku'
            ORDER BY d_berlaku DESC ;
        SQL;

        $all_harga_lama = $this->db->query($sql);

        $d_akhir = $d_berlaku;
        foreach ($all_harga_lama->result() as $row) {

            // update tanggal berkahir
            $sql = <<<SQL
                UPDATE tr_makloon_material SET d_akhir = '$d_akhir' WHERE id = $row->id;
            SQL;
            $this->db->query($sql);

            $d_akhir = $row->d_berlaku;
        }
    }

    public function get_list_harga_makloon_aktif($id_supplier, $id_type_makloon, $id_material, $d_document)
    {
        $sql = <<<SQL
            SELECT DISTINCT ON (v_price)
                v_price, d_berlaku, d_akhir, id_supplier, id_type_makloon, id_material, n_qty, e_remark, i_product_supplier, '' AS e_table_name, id_product_price_makloon
            FROM tr_makloon_material
            WHERE id_supplier = $id_supplier AND id_type_makloon=$id_type_makloon
            AND id_material = $id_material
            AND d_berlaku >= '$d_document'
            AND i_status = '6'
            ORDER BY v_price, d_berlaku DESC
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_supplier()
    {
        $sql = <<<SQL
                SELECT a.i_supplier, a.e_supplier_name, a.f_pkp, a.i_type_pajak, a.n_supplier_toplength, a.jenis_pembelian, b.e_supplier_group_name
                FROM tr_supplier a
                INNER JOIN tr_supplier_group b ON b.i_supplier_group = a.i_supplier_group AND b.id_company = a.id_company
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_material()
    {
        $where_and = '';
        if (!$this->is_company_jasa()) {
            $where_and = " AND a.id_company = $this->id_company ";
        }

        $sql = <<<SQL
                SELECT i_material, e_material_name, a.i_satuan_code, e_satuan_name
                FROM tr_material a
                INNER JOIN tr_satuan d on d.i_satuan_code = a.i_satuan_code AND d.id_company = a.id_company
                WHERE a.f_status = 't'
                    AND a.i_kode_group_barang IN ('GRB0001', 'GRB0004', 'GRB0005') $where_and
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_produksi()
    {
        $sql = <<<SQL
                SELECT i_bagian, e_bagian_name, c.e_type_name, b.e_lokasi_name
                FROM tr_bagian a
                LEFT JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
                LEFT JOIN tr_type c ON c.i_type = a.i_type
                LEFT JOIN public.company d ON d.id = a.id_company
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
                    AND c.i_type IN (
                        '$this->I_TYPE_PENGESETAN', '$this->I_TYPE_PENGADAAN', '$this->I_TYPE_FINISHING', '$this->I_TYPE_PACKING',
                        (CASE WHEN d.e_jenis_company = '$this->COMPANY_JASA' THEN '$this->I_TYPE_GUDANG_JASA' ELSE '' END)
                    )
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_gudang()
    {
        $sql = <<<SQL
                SELECT i_bagian, e_bagian_name, c.e_type_name, b.e_lokasi_name
                FROM tr_bagian a
                LEFT JOIN tr_lokasi b ON b.i_lokasi = a.i_lokasi AND b.id_company = a.id_company
                LEFT JOIN tr_type c ON c.i_type = a.i_type
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
                    AND c.i_kode_group_barang IN ('GRB0001', 'GRB0004', 'GRB0005', 'GRB0006', 'GRB0007')
                ORDER BY 1, 2 ASC
        SQL;
        return $this->db->query($sql);
    }

    public function default_i_bagian_upload()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function default_i_bagian_ap()
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE i_type = '$this->I_TYPE_AP' AND id_company = $this->id_company AND f_status = 't' ORDER BY 1 DESC LIMIT 1
        SQL;

        return $this->db->query($sql);
    }

    public function get_list_makloon()
    {
        $sql = <<<SQL
            SELECT replace(upper(a.e_type_makloon_name), 'MAKLOON ', '') e_type_makloon_name,
                upper(b.e_nama_jasa) e_nama_jasa, a.id AS id_type_makloon
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon_base b ON b.id = a.id_type_makloon_base
            WHERE a.id_company = $this->id_company
                AND a.f_status = 't'
            ORDER BY 1, 2
        SQL;

        return $this->db->query($sql);
    }

    public function is_company_jasa()
    {
        $sql = <<<SQL
            SELECT e_jenis_company FROM public.company WHERE id = $this->id_company
        SQL;

        $query = $this->db->query($sql);
        if (@$query->num_rows() >= 1 && $query->row()->e_jenis_company == $this->COMPANY_JASA) {
            return true;
        }
        return false;
    }

    public function data_duplicate_check($params=[])
    {
        $_data_upload = [];
        foreach ($params as $param) {
            $string_json = json_encode($param);
            $_sql = "('{$param['i_faktur_supplier']}', '{$param['i_sj_supplier']}', '{$param['i_bagian_produksi']}', '{$param['i_supplier']}','{$param['i_product_base']}', '{$string_json}')";
            $_data_upload[] = $_sql;
        }
        $_data_upload = join(",", $_data_upload);

        $sql = <<<SQL
            WITH CTE (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier, i_material, string_json)
            AS (
                VALUES $_data_upload
            )
            , QUERY AS (
            SELECT DISTINCT a.i_faktur_supplier, c.i_material, a.id
            FROM tm_faktur_makloon_material a
            INNER JOIN tm_faktur_makloon_material_item b ON b.id_document = a.id
            INNER JOIN tr_material c ON c.id = b.id_material
            WHERE a.i_status NOT IN ('5', '9') AND a.id_company = $this->id_company
            ORDER BY a.i_faktur_supplier, c.i_material DESC
        )
        SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier, i_material)
            a.*, b.id
        FROM CTE a
        LEFT JOIN QUERY b ON b.i_faktur_supplier = a.i_faktur_supplier
            AND b.i_material = a.i_material
        SQL;
        return $this->db->query($sql);
    }

    public function simpan_upload($params=[])
    {
        $keys_data_upload = array_keys($params[0]);
        $keys_data_upload = join(",", $keys_data_upload);

        $values_data_upload = [];
        foreach ($params as $key => $param) {
            $__value = "('". join("','", array_values($param)) ."')";
            $values_data_upload[] = $__value;
        }
        $values_data_upload = join(",", $values_data_upload);

        $sql_alter_sequence = <<<SQL
            SELECT setval('produksi.tm_faktur_makloon_material_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tm_faktur_makloon_material), 1), false);
        SQL;
        $this->db->query($sql_alter_sequence);

        $where_and = "AND a.id_company = $this->id_company";
        if ($this->is_company_jasa()) {
            $where_and = "";
        }
        /* INSERT QUERY */
        $sql = <<<SQL
            WITH DATA_UPLOAD ($keys_data_upload) AS (VALUES $values_data_upload)
            , INSERT_HEADER AS (
                INSERT INTO produksi.tm_faktur_makloon_material (
                    i_document,  d_document, i_pajak, d_pajak, i_bagian, id_supplier,
                    i_status, e_approve, d_approve, i_faktur_supplier, d_faktur_supplier, d_terima_faktur, d_jatuh_tempo,
                    v_total_dpp, v_total_ppn, v_total_diskon, v_total_bruto, v_total_netto, v_sisa, e_remark,
                    f_status_lunas, i_approve_urutan, d_entry, id_company, n_digit_pembulatan
                )
                SELECT
                    concat(
                            l1.updated,
                            LPAD(
                                (ROW_NUMBER() OVER(PARTITION BY to_char(d_sj_supplier::date, 'YYYY-MM') ORDER BY d_sj_supplier) + l0.max)::TEXT
                                , 6, '0'
                            )
                    ) AS i_document, d_sj_supplier::date AS d_document, NULL AS i_pajak, NULL AS d_pajak, i_bagian_ap AS i_bagian, b.id AS id_supplier,
                    '6' AS i_status, 'migrasi' AS e_approve, now() AS d_approve, i_faktur_supplier AS i_faktur_supplier, d_sj_supplier::date AS d_faktur_supplier,
                    d_sj_supplier::date AS d_terima_faktur, d_sj_supplier::date + INTERVAL '30 days' d_jatuh_tempo,
                    0 AS v_total_dpp, 0 AS v_total_ppn, 0 AS v_total_diskon, 0 AS v_total_bruto, 0as v_total_netto, 0 AS v_sisa,
                    concat (a.i_faktur_supplier, a.i_sj_supplier, a.i_bagian_produksi, a.i_supplier) AS e_remark,
                    FALSE AS f_status_lunas, 1 AS i_approve_urutan, now() AS d_entry, $this->id_company AS id_company, 0 AS n_digit_pembulatan
                FROM (
                    SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier) *
                    FROM DATA_UPLOAD
                ) a
                LEFT JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = $this->id_company,
                LATERAL (
                        SELECT COALESCE(max(substring(i_document, 9, 6))::int4, 1)::int4 AS max
                        FROM tm_faktur_makloon_barang_jadi
                        WHERE to_char (d_document, 'YYMM') >= to_char(a.d_sj_supplier::date, 'YYMM')
                        AND i_status <> '5'
                        AND id_company = $this->id_company
                        AND i_bagian = ''
                        AND substring(i_document, 1, 2) = 'FP'
                ) AS l0,
                LATERAL (
                        SELECT (
                            concat('FP-', to_char(d_sj_supplier::date, 'YYMM'), '-')
                        ) updated
                ) AS l1
                ORDER BY i_faktur_supplier, i_sj_supplier, i_bagian_produksi, a.i_supplier ASC
                RETURNING *
        )
        , INSERT_ITEM AS (
            INSERT INTO produksi.tm_faktur_makloon_material_item (
                id_document, id_document_ref, id_document_ref_item, id_material,
                n_quantity, v_price_makloon, v_price_manual,
                v_dpp, v_ppn, n_diskon, v_diskon, v_total, v_pembulatan, n_tax,
                e_remark, id_type_makloon, id_om
            )
            SELECT
                d.id AS id_document, NULL AS id_document_ref, NULL AS id_document_ref_item,
                b.id AS id_product_base,
                a.n_quantity::numeric AS n_quantity, v_price_exclude::numeric v_price_makloon, v_price_exclude::numeric AS v_price_manual,
                v_dpp::numeric, v_ppn::numeric AS v_ppn, 0 AS n_diskon, v_discount::numeric AS v_diskon, v_total::numeric, 0 as v_pembulatan, 11 AS n_tax,
                'generated' AS e_remark, c.id_type_makloon AS id_type_makloon, c.id AS id_om
            FROM (
                SELECT DISTINCT ON (i_faktur_supplier, i_sj_supplier, i_bagian_produksi, i_supplier, i_product_base) *
                FROM DATA_UPLOAD
            ) a
            LEFT JOIN (
                SELECT DISTINCT ON (i_material)
                    i_material,  a.id
                FROM tr_material a
                WHERE a.f_status = 't' $where_and
            ) b ON b.i_material = a.i_product_base
            LEFT JOIN tm_order_makloon_material c ON c.id_company = $this->id_company AND c.i_document = a.i_document_om AND c.i_status = '6'
            INNER JOIN INSERT_HEADER d ON d.e_remark = concat(a.i_faktur_supplier, a.i_sj_supplier, a.i_bagian_produksi, a.i_supplier)
            RETURNING *
        )
        SELECT *
        FROM INSERT_ITEM;
        SQL;
        return $this->db->query($sql);
    }

}

/* End of file Mmaster.php */


