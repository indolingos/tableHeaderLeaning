<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model{

    protected $table_header = 'tm_faktur_makloon_panel';
    protected $table_item = 'tm_faktur_makloon_panel_item';
    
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
                SELECT ROW_NUMBER() OVER() AS no, id, i_document, d_document, d_terima_faktur, i_supplier, e_supplier_name, string_agg(i_document_supplier, ', ') AS i_document_supplier,
                    i_pajak, i_faktur_supplier, v_total_netto,
                    e_remark, i_status, id_company, e_status_name, label_color, i_level, e_level_name, id_closing,
                    '$i_menu' i_menu, 
                    '$folder' folder, 
                    '$dfrom' dfrom, 
                    '$dto' dto
                FROM (
                        SELECT DISTINCT a.id, a.i_document, a.d_document, a.d_terima_faktur, b2.i_supplier, b2.e_supplier_name,
                                a.i_pajak, a.i_faktur_supplier, a.v_total_netto, a.e_remark, a.i_status, a.id_company,
                                d.e_status_name, d.label_color, l.i_level, l.e_level_name, f.i_menu, k.id_closing,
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
                        LEFT JOIN tm_masuk_makloonqcset g ON g.id = b.id_document_ref
                        WHERE a.i_status <> '5'
                            AND a.id_company = '$idcompany'
                            AND e.i_departement = '$this->i_departement'
                            AND e.i_level = '$this->i_level'
                            AND username = '$this->username'
                            $where
                ) as a
                GROUP BY a.id, a.i_document, a.d_document, a.d_terima_faktur, a.i_supplier, a.e_supplier_name,
                    a.i_pajak, a.i_faktur_supplier, a.v_total_netto, a.e_remark, a.i_status, a.id_company,
                    a.e_status_name, a.label_color, a.i_level, a.e_level_name, a.id_closing
                order by case i_status when '2' then 1 else 2 end, d_document asc
        SQL;

        $datatables->query($sql,false);

        $datatables->edit('v_total_netto', function ($data) {
            return number_format($data['v_total_netto'],2);
        });

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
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
                        if ($i_status == '11' || $i_status == '12' || $i_status == '13') {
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

    public function list_referensi_data($id_company, $d_from, $d_to)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            SELECT 
                ROW_NUMBER() OVER() AS NO, i_document, d_document, jenis_makloon, i_document_ref, d_document_ref, i_document_supplier, concat(e_bagian_name, ' | ', supplier_name) AS partner,  e_remark, id, id_supplier, id_closing, table_name, id_type_makloon
            FROM (
                    /** Penerimaan makloon pengsetan */
                    SELECT DISTINCT
                        a.i_document, a.d_document, 
                        COALESCE(
                                REPLACE(m.e_type_makloon_name, 'MAKLOON ', '')
                            , 'PENGESETAN') AS jenis_makloon,
                        c.i_document AS i_document_ref, coalesce(a.d_supplier,c.d_document) AS d_document_ref, a.i_document_supplier, d.i_supplier AS e_bagian_name, d.e_supplier_name AS supplier_name, a.e_remark,
                        a.id, d.id AS id_supplier, a.id_type_makloon, k.id_closing, 'tm_masuk_makloonqcset' AS table_name
                    FROM tm_masuk_makloonqcset a
                    INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                    INNER JOIN tm_keluar_makloon_qcset_new c ON c.id = b.id_document_reff 
                    INNER JOIN tr_supplier d ON d.id = a.id_supplier 
                    LEFT JOIN public.tm_menu gg ON
                        (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    LEFT JOIN tr_type_makloon m ON m.id_company = c.id_type_makloon
                    WHERE a.i_status = '6' AND b.id_company = $id_company AND a.id_company = $id_company
                        AND a.id||'tm_masuk_makloonqcset' NOT IN (
                            SELECT a.id_document_ref||a.table_name
                            FROM $this->table_item a
                            INNER JOIN $this->table_header b ON b.id = a.id_document 
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9') /*IN ('6', '11')*/
                        )
                        AND a.d_document BETWEEN '$d_from' AND '$d_to'
                    /** ini masuk ke faktur makloon barang jadi */
                    UNION ALL
                    /** penerimaan pengesetan, contoh case dari JKN ke PKN */
                    SELECT DISTINCT
                            a.i_document, a.d_document, 
                            COALESCE(
                                REPLACE(m.e_type_makloon_name, 'MAKLOON ', '')
                            , 'PENGESETAN') AS jenis_makloon,
                            c.i_document AS i_document_ref, c.d_document AS d_document_ref,
                            '' AS i_document_supplier, d.i_supplier, d.e_supplier_name AS supplier_name, 
                            a.e_remark, a.id, d.id AS id_supplier, COALESCE(m.id, 0) AS id_type_makloon,
                            k.id_closing, 'tm_masuk_qcset_new2' AS table_name
                    FROM tm_masuk_qcset_new2 a
                    INNER JOIN tm_masuk_qcset_item_new2 b ON b.id_document = a.id        
                    INNER JOIN tm_stb_cutting_new c ON c.id = a.id_document_reff
                    INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                    INNER JOIN tr_bagian_supplier c3 ON c3.id_bagian = c2.id AND c3.id_company = $id_company
                    INNER JOIN tr_supplier d ON d.id = c3.id_supplier
                    LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                    ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    LEFT JOIN tr_type_makloon m ON m.id = c2.id_type_makloon_jasa
                    WHERE a.i_status = '6' AND a.id_company = $id_company
                        AND a.id||'tm_masuk_qcset_new2' NOT IN (
                            SELECT a.id_document_ref||a.table_name
                            FROM tm_faktur_makloon_panel_item a
                            INNER JOIN tm_faktur_makloon_panel b ON b.id = a.id_document 
                            WHERE b.id_company = $id_company AND b.i_status NOT IN ('5', '9')
                        )
                        AND c.i_document ILIKE 'SJ%'
                        AND a.d_document BETWEEN '$d_from' AND '$d_to'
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
            $table_name = $row['table_name'];
            $id_type_makloon = $row['id_type_makloon'];
            $data = '';
            if($id_closing == null) {
                $data = <<<HTML
                    <label class="custom-control custom-checkbox">
                    <input type="checkbox" id="cb_$no" name="items[$no][chk]" class="custom-control-input">
                    <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                    <input name="items[$no][id_document_ref]" value="$id_document_ref" type="hidden">
                    <input name="items[$no][id_supplier]" id="id_supplier_$no" value="$id_supplier" type="hidden">
                    <input name="items[$no][table_name]" id="table_name_$no" value="$table_name" type="hidden">
                    <input name="items[$no][id_type_makloon]" id="id_type_makloon_$no" value="$id_type_makloon" type="hidden">
                HTML;                
            }

            return $data;
        });

        $datatables->hide('id');
        $datatables->hide('id_supplier');
        $datatables->hide('id_closing');
        $datatables->hide('table_name');
        $datatables->hide('id_type_makloon');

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
     */
    public function get_data_ref($params=array())
    { 
        $all_id_ref = [];
        $table_name = '';
        foreach ($params as $param) {
            $all_id_ref[] = $param['id_document_ref'];

            /** override table_name */
            $table_name = $param['table_name'];

            /** override id_type_makloon */
            $id_type_makloon = $param['id_type_makloon'];

        };
        
        $all_id_ref = join("', '", $all_id_ref);
     
        if ($table_name == 'tm_masuk_makloonqcset') {
            $sql = <<<SQL
                SELECT 
                    b.id_panel_item, b.n_quantity_sisa, b.e_remark, b.id_marker,
                    a.i_document, a.d_document, c.i_document AS i_document_ref, a.i_document_supplier, d.e_supplier_name, a.e_remark,
                    a.id AS id_document_ref, d.id AS id_supplier,
                    e.i_panel, e.bagian,
                    COALESCE(w.v_price, 0) v_price,
                    CASE 
                        WHEN d.f_pkp = 't' THEN t.n_tax
                        ELSE 0
                    END AS n_tax,
                    c.id_type_makloon, p.e_color_name,
                    '$table_name' AS table_name,
                    sum(b.n_quantity) AS n_quantity
                FROM tm_masuk_makloonqcset a
                INNER JOIN tm_masuk_makloonqcset_item b ON b.id_document = a.id
                INNER JOIN tm_keluar_makloon_qcset_new c ON c.id = b.id_document_reff 
                INNER JOIN tr_supplier d ON d.id = c.id_supplier 
                INNER JOIN tm_panel_item e ON e.id = b.id_panel_item
                LEFT JOIN tr_tax_amount t ON t.d_start <= c.d_document AND t.d_finish >= c.d_document
                LEFT JOIN (
                            SELECT DISTINCT ON (id_supplier, id_type_makloon, id_panel_item) id_supplier, id_type_makloon, id_panel_item, v_price, d_berlaku, d_entry 
                            FROM tr_makloon_panel
                            WHERE i_status = '6'
                            ORDER BY id_supplier, id_type_makloon, id_panel_item, d_entry DESC 
                ) w ON w.id_supplier = d.id AND w.id_panel_item = b.id_panel_item AND w.id_type_makloon = c.id_type_makloon
                LEFT JOIN (
                            SELECT a.id AS id_product_base, b.id AS id_product_wip, c.e_color_name
                            FROM tr_product_base a 
                            INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                            INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                            WHERE a.id_company = $this->id_company
                ) p ON p.id_product_wip = e.id_product_wip
                WHERE a.id IN ('$all_id_ref')
                GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19
            SQL;
        }
        
        if ($table_name == 'tm_masuk_qcset_new2') {            
            /** ganti id tipe makloon dengan id tipe makloon di perusahaan penerima */
            $id_type_makloon = $this->get_lawan_id_type_makloon($id_type_makloon, $this->id_company);

            $sql = <<<SQL
                SELECT 
                    b.id_panel_item,
                    b.n_quantity,
                    b.e_remark,
                    1 AS id_marker,
                    a.i_document,
                    a.d_document,
                    c.i_document AS i_document_ref,
                    c.i_document AS i_document_supplier,
                    d.e_supplier_name,
                    a.e_remark,
                    a.id AS id_document_ref,
                    d.id AS id_supplier,
                    e.i_panel,
                    e.bagian,
                    COALESCE(w.v_price, 0) v_price,
                    CASE
                        WHEN d.f_pkp = 't' THEN t.n_tax
                        ELSE 0
                    END AS n_tax,
                    $id_type_makloon AS id_type_makloon,
                    p.e_color_name,'$table_name' AS table_name,
                    sum(b.n_quantity) AS n_quantity
                FROM tm_masuk_qcset_new2 a
                INNER JOIN tm_masuk_qcset_item_new2 b ON b.id_document = a.id
                INNER JOIN tm_stb_cutting_new c ON c.id = a.id_document_reff
                INNER JOIN tr_bagian c2 ON c2.i_bagian = c.i_bagian AND c2.id_company = c.id_company
                INNER JOIN tr_bagian_supplier c3 ON c3.id_bagian = c2.id AND c3.id_company = $this->id_company
                INNER JOIN tr_supplier d ON d.id = c3.id_supplier
                INNER JOIN tm_panel_item e ON e.id = b.id_panel_item
                LEFT JOIN tr_tax_amount t ON t.d_start <= c.d_document AND t.d_finish >= c.d_document
                LEFT JOIN (
                            SELECT DISTINCT ON (id_supplier, id_type_makloon, id_panel_item) 
                                id_supplier, id_type_makloon, id_panel_item, v_price, d_berlaku, d_entry
                            FROM tr_makloon_panel
                            WHERE i_status = '6'
                            ORDER BY id_supplier, id_type_makloon, id_panel_item, d_entry DESC 
                    ) w ON w.id_supplier = d.id
                        AND w.id_panel_item = b.id_panel_item
                        AND w.id_type_makloon = $id_type_makloon
                LEFT JOIN (
                        SELECT
                            a.id AS id_product_base,
                            b.id AS id_product_wip,
                            c.e_color_name
                        FROM tr_product_base a
                        INNER JOIN tr_product_wip b ON b.id_product_base = a.id
                        INNER JOIN tr_color c ON c.i_color = a.i_color AND c.id_company = a.id_company
                        WHERE a.id_company = $this->id_company
                    ) p ON p.id_product_wip = e.id_product_wip
                WHERE a.id IN ('$all_id_ref')
                    AND b.n_quantity > 0
                GROUP BY  1, 2,	3,	4,	5,	6,	7,	8,	9,	10,	11,	12,	13,	14,	15,	16,	17,	18, 19
            SQL;
        }
        // var_dump($sql);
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
        $id_company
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
            'id_company' => $id_company
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header(
        $id, $i_bagian, $i_document, $d_document, $id_supplier, $i_pajak, $d_pajak, $i_faktur_supplier, $d_faktur_supplier, $d_terima_faktur, $d_jatuh_tempo, $e_remark,
        $v_total_dpp=0, $v_total_ppn=0, $v_total_bruto=0, $v_total_diskon=0, $v_total_netto=0,
        $id_company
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
            'i_status' => '1'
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
        $insert_id, $id_document_ref, $id_document_ref_item, $id_panel_item, $n_quantity, 
        $v_price_makloon=0, $v_price_manual=0, $v_dpp=0, $v_ppn=0, $n_diskon=0, $v_diskon=0, $v_total=0, $v_pembulatan=0, 
        $e_remark, $n_tax=0, $id_type_makloon, $table_name
    ) {      

        $data = [
            'id_document' => $insert_id,
            'id_document_ref' => $id_document_ref,
            'id_document_ref_item' => $id_document_ref_item,
            'id_panel_item' => $id_panel_item,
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
            'table_name' => $table_name,
        ];

        $this->db->insert($this->table_item, $data);

    }

    public function data_header($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_supplier, b.e_supplier_name, b.f_pkp, b.n_supplier_toplength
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
                c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name,
                p.i_panel
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_document = a.id
            LEFT JOIN tm_masuk_makloonqcset j1 ON j1.id = b.id_document_ref
            LEFT JOIN tm_masuk_makloonqcset_item j2 ON j2.id_document = j1.id
            INNER JOIN tm_panel_item p ON p.id = b.id_panel_item
            INNER JOIN tr_product_wip c2 ON	c2.id = p.id_product_wip
            INNER JOIN tr_product_base c ON	c.id = c2.id_product_base
            INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
            INNER JOIN tr_size e ON e.id = c.id_size
            INNER JOIN tr_material m ON m.id = p.id_material
            WHERE a.id = $id
        SQL;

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
            $id_panel_item = $row->id_panel_item;
            $v_price = $row->v_price_manual;

            // insert baru 
            $this->insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_panel_item, $v_price);

            // update harga sebelumnya
            $d_berlaku = date('Y-m-d');
            $this->update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_panel_item, $d_berlaku);
        }

    }

    public function insert_harga_makloon_wip($id_supplier, $id_type_makloon, $id_panel_item, $v_price)
    {
        $sql = <<<SQL
            INSERT INTO tr_makloon_panel (id_supplier, id_type_makloon, id_panel_item, v_price, n_qty, d_berlaku, e_remark, i_status, d_entry, d_approve, i_approve_urutan)
            VALUES ($id_supplier, $id_type_makloon, $id_panel_item, $v_price, 1, 'NOW()', 'System', '6', 'NOW()', 'NOW()', '2' )
            ON CONFLICT (id_supplier, id_type_makloon, id_panel_item, d_berlaku) DO UPDATE SET v_price = EXCLUDED.v_price;  
        SQL;

        return $this->db->query($sql);
    }

    public function update_tanggal_berlaku_harga_lama($id_supplier, $id_type_makloon, $id_panel_item, $d_berlaku)
    {
        $sql = <<<SQL
            SELECT * FROM tr_makloon_panel
            WHERE id_supplier = $id_supplier AND id_type_makloon = $id_type_makloon AND id_panel_item = $id_panel_item AND d_berlaku < '$d_berlaku'
            ORDER BY d_berlaku DESC ;
        SQL;

        $all_harga_lama = $this->db->query($sql);

        $d_akhir = $d_berlaku;
        foreach ($all_harga_lama->result() as $row) {

            // update tanggal berkahir
            $sql = <<<SQL
                UPDATE tr_makloon_panel SET d_akhir = '$d_akhir' WHERE id = $row->id;
            SQL;            
            $this->db->query($sql);

            $d_akhir = $row->d_berlaku;
        }
    }

    public function get_lawan_id_type_makloon($id, $id_company)
    {
        $sql = <<<SQL
            SELECT b.id 
            FROM tr_type_makloon a
            INNER JOIN tr_type_makloon b ON b.e_type_makloon_name = a.e_type_makloon_name AND b.id_company = $id_company
            WHERE a.id = $id ;
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1) {
            return $query->row()->id;
        }

        return $id;
    }

}

/* End of file Mmaster.php */


