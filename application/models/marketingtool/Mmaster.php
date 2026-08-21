<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function mkt_jenis()
    {
        return $this->db->query("SELECT * FROM tr_marketing_tools_jenis", FALSE);
    }

    public function mkt_jenis_promo()
    {
        return $this->db->query("SELECT * FROM tr_marketing_tools_promo_type", FALSE);
    }

    public function get_mkt_type($cari)
    {
        return $this->db->query("SELECT * FROM tr_marketing_tools_type", FALSE);
    }

    public function get_loyalitas_type($cari)
    {
        return $this->db->query("SELECT * FROM tr_marketing_tools_loyal_type", FALSE);
    }

    public function get_promo_type_evidence($cari)
    {
        return $this->db->query("SELECT * FROM tr_marketing_tools_promo_type_evidence", FALSE);
    }

    public function kodecustomer()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_customer, concat(a.i_customer,' ~ ',a.e_customer_name) AS e_customer_name  FROM tr_customer a WHERE f_status = TRUE AND a.id_company = '$this->id_company' ORDER BY 3;
        ", false);
    }

    public function runningid(){
        $this->db->select('max(id) AS id');
        $this->db->from('tm_marketing_tool');
        return $this->db->get()->row()->id+1;
    }
      
    public function insertheader($header){
        $this->db->insert('tm_marketing_tool', $header);
    }

    public function updateheader($id, $header){
        $this->db->where('id', $id);
        $this->db->update('tm_marketing_tool', $header);
    }

    public function delete_insert_menu_approve($id, $mkt_jenis, $id_mkt_type, $n_mkt_condition)
    {
        $sql = <<<SQL
            with delete_menu_approve_mkt_tool_by_id_doc as (
                DELETE FROM tm_menu_approve a WHERE i_document = $id and i_menu = '$this->i_menu' and e_database = 'tm_marketing_tool'
            )
            INSERT INTO tm_menu_approve(i_menu, i_level, i_document, e_approve, d_approve, e_database, i_departement, n_urut)
            select i_menu, i_level, i_document, e_approve, d_approve, e_database, i_departement, n_urut from (
                SELECT '$this->i_menu' i_menu, b.i_level, $id i_document, null e_approve, null::date d_approve, 'tm_marketing_tool' e_database, b.i_departement, ROW_NUMBER() over() as n_urut
                FROM tr_menu_approve_mkt_tool a
                INNER JOIN public.tr_menu_approve b on (b.n_urut = ANY(a.n_urut) and b.i_menu = '$this->i_menu')
                WHERE a.id_mkt_jenis = $mkt_jenis and a.id_mkt_item_type = $id_mkt_type and case when a.f_mkt_condition is true then eval_operator($n_mkt_condition, a.e_mkt_operator, a.n_mkt_condition) else true end
            ) a
            order by n_urut asc
        SQL;
        $this->db->query($sql);
    }

    public function cek_data($id){
        return $this->db->query("
            select
                a.*,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document_dmy,
                h.e_bagian_name as bagian_name,
                b.e_customer_name as e_customer_name,
                c.e_sales as e_salesman_name,
                d.e_mkt_name,
                e.e_mkt_name as e_mkt_loyal_type,
                f.e_mkt_name as e_mkt_promo_type,
                concat(g.e_mkt_name, ' - (', g.e_remark, ')') as e_mkt_evidence_type,
                i.e_mkt_name as e_mkt_tools_type,
                coalesce(concat(a.i_promo, ' - ', j.e_promo_name, ' - (', k.e_promo_type_name, ')'), a.i_promo) as e_promo_name
            from
                tm_marketing_tool a
            inner join tr_customer b on
                b.id = a.id_customer
            inner join tr_salesman c on
                c.id = a.id_sales
            inner join tr_marketing_tools_jenis d on
                d.id = a.id_mkt_jenis
            inner join tr_bagian h on
                h.id = a.id_bagian
            left join tr_marketing_tools_loyal_type e on
                e.id = a.id_loyalitas_type
            left join tr_marketing_tools_promo_type f on
                f.id = a.id_promo_type
            left join tr_marketing_tools_promo_type_evidence g on
                g.id = a.id_promo_type_evidence
            left join tr_marketing_tools_type i on
                i.id = a.id_mkt_type
            left join tm_promo j on
                j.i_promo_code = a.i_promo and j.id_company = a.id_company
            left join tr_promo_type k on 
                k.id_promo_type = j.id_promo_type
            where
                a.id = $id
            order by
                a.id desc", FALSE);
    }

    public function kodesalesman()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_sales, a.e_sales, c.id AS id_upline, c.i_sales AS i_sales_upline, c.e_sales AS e_sales_upline FROM tr_salesman a INNER JOIN public.tm_user_salesman b ON (b.id_salesman = a.id) LEFT JOIN tr_salesman c ON (c.id = a.id_salesman_upline) WHERE a.f_status = TRUE AND b.username = '$this->username' AND b.id_company = '$this->id_company';
        ", false);
    }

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
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_marketing_tool a
				inner join tm_menu_approve b on (b.i_menu = '$this->i_menu' and b.i_document = $id)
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
                $this->db->query("update tm_menu_approve set e_approve = null, d_approve = null where i_menu = '$this->i_menu' and n_urut = $awal->i_approve_urutan /* and i_level = '$this->i_level' */ and e_database = 'tm_marketing_tool' /* and case when i_departement is not null then i_departement = '$this->i_departement' else true end */ and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("
            		update tm_menu_approve set e_approve = '$this->username', d_approve = '$now' where i_menu = '$this->i_menu' and n_urut = $awal->i_approve_urutan /* and i_level = '$this->i_level' */ and e_database = 'tm_marketing_tool' /* and case when i_departement is not null then i_departement = '$this->i_departement' else true end */ and i_document = '$id';", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_marketing_tool', $data);
    }

    public function runningnumber($thbl,$tahun,$ibagian)
    {
        $cek = $this->db->query("SELECT 
                substring(i_document, 1, 3) AS kode 
            FROM tm_marketing_tool 
            WHERE i_status <> '5'
            AND id_bagian = '$ibagian'
            AND id_company = '".$this->session->userdata('id_company')."'
            ORDER BY id DESC");
        if ($cek->num_rows()>0) {
            $kode = $cek->row()->kode;
        }else{
            $kode = 'MKT';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_marketing_tool
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND id_bagian = '$ibagian'
            AND id_company = '".$this->session->userdata('id_company')."'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 4) = substring('$thbl',1,4)
        ", false);
        if ($query->num_rows() > 0){          
            foreach($query->result() as $row){
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number,"string");
            $n = strlen($number);        
            while($n < 6){            
                $number = "0".$number;
                $n = strlen($number);
            }
            $number = $kode."-".$thbl."-".$number;
            return $number;    
        }else{      
            $number = "000001";
            $nomer  = $kode."-".$thbl."-".$number;
            return $nomer;
        }
    }

	public function data($i_menu,$folder,$dfrom,$dto){
        $idcompany  = $this->session->userdata('id_company');
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("select
                a.id as id,
                row_number() over(order by a.id desc) as no,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document_dmy,
                h.i_bagian||' - '||h.e_bagian_name as bagian_name,
                b.i_customer || ' - ' || b.e_customer_name as e_customer_name,
                c.i_sales || ' - ' || c.e_sales as e_salesman_name,
                d.e_mkt_name,
                v_biaya_eta,
                a.id_company,
                a.i_status,
                e_status_name,
                label_color,
                ff.i_level,
                l.e_level_name,
                ff.i_departement,
                dep.e_departement_name,
                k.id_closing,
                a.d_realisasi,
                '$i_menu' as i_menu,
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            from
                tm_marketing_tool a
            inner join tr_status_document aa on aa.i_status = a.i_status
            inner join tr_customer b on
                b.id = a.id_customer
            inner join tr_salesman c on
                c.id = a.id_sales
            inner join tr_marketing_tools_jenis d on
                d.id = a.id_mkt_jenis
            inner join tr_bagian h on h.id = a.id_bagian
            left join tr_marketing_tools_loyal_type e on
                e.id = a.id_loyalitas_type
            left join tr_marketing_tools_promo_type f on
                f.id = a.id_promo_type
            left join tr_marketing_tools_promo_type_evidence g on
                g.id = a.id_promo_type_evidence
            left join tr_marketing_tools_type i on
                i.id = a.id_mkt_type
            LEFT JOIN tm_menu_approve ff ON (a.i_approve_urutan = ff.n_urut AND ff.i_menu = '$i_menu' and ff.i_document = a.id and e_database = 'tm_marketing_tool')
            LEFT JOIN public.tr_level l ON (ff.i_level = l.i_level)
            LEFT JOIN public.tr_departement dep ON (dep.i_departement = ff.i_departement)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5'
            AND 
                a.id_company = '$idcompany'
                AND a.d_document BETWEEN '$dfrom' AND '$dto'
                AND a.id_bagian IN (SELECT
                        b.id
                    FROM
                        tr_departement_cover a 
                    inner join tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                    WHERE
                        a.i_departement = '$this->i_departement'
                        AND a.id_company = '$this->id_company'
                        AND a.username = '$this->username')
            ORDER BY
                a.id DESC 
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name']. ' '. $data['e_level_name'] . ' ' . $data['e_departement_name'] ;
            }
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        });

        $datatables->edit('v_biaya_eta', function ($data) {
            $v_biaya_eta = number_format($data['v_biaya_eta']);
            return $v_biaya_eta;
        });
        
        $datatables->add('action', function ($data) {
            $id      = trim($data['id']);
            $i_menu  = $data['i_menu'];
            $i_status= $data['i_status'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $folder  = $data['folder'];
            $dfrom   = $data['dfrom'];
            $dto     = $data['dto'];
            $id_closing     = $data['id_closing'];
            $d_realisasi     = $data['d_realisasi'];
            $data    = '';
            $hasDept = !empty($i_departement);
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    $button_approve = "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                    if($hasDept) {
                        if (($i_level == $this->i_level || $this->i_level == 1) && ($this->i_departement == $i_departement || $this->i_departement == 1)) {
                            $data .= $button_approve;
                        }
                    } else {
                        if (($i_level == $this->i_level || $this->i_level == 1)) {
                            $data .= $button_approve;
                        }
                    }
                }
                if (check_role($i_menu, 5)) {
                    // if ($i_status == '6') {
                        $data .= "<a href=\"#\" title='Print' onclick='cetak($id); return false;'><i class='ti-printer'></i></a>&nbsp;&nbsp;&nbsp;";
                    // }
                }
                if (check_role($i_menu, 4) && ($i_status=='1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>&nbsp;&nbsp;&nbsp;";
                }
                if (check_role($i_menu, 3) && ($i_status=='6') && ($d_realisasi == null)) {
                    $data .= "<a href=\"#\" title='Realisasi' onclick='show(\"$folder/cform/realisasi/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-bookmark-alt text-warning'></i></a>&nbsp;&nbsp;&nbsp;";
                }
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
		$datatables->hide('i_departement');
		$datatables->hide('e_departement_name');
		$datatables->hide('id_closing');
		$datatables->hide('d_realisasi');
        
        return $datatables->generate();
    }


    /* bagian print */

	public function bacaprint($id){
		$query = $this->db->select("a.*, b.e_sales e_salesman_name, c.i_customer, c.e_customer_name, g.i_area||' - '||g.e_area i_area, c.e_customer_address,
			d.e_city_name, e.e_type_industry_name e_customer_classname, c.n_customer_toplength, f.i_harga i_price_group,
			coalesce(v_customer_discount, 0) as n_customer_discount1,
			coalesce(v_customer_discount2, 0) as n_customer_discount2,
			coalesce(v_customer_discount3, 0) as n_customer_discount3
			from tm_marketing_tool a
			inner join tr_salesman b on (a.id_sales=b.id)
			inner join tr_customer c on (a.id_customer=c.id)
			inner join tr_city d on (c.id_city=d.id)
			inner join tr_type_industry e on (c.i_type_industry=e.i_type_industry and c.id_company=e.id_company)
            inner join tr_harga_kode f ON (f.id = c.id_harga_kode)
            inner join tr_area g ON (g.id = c.id_area)
			where a.id = $id", false)
		->get();

		return ($query->num_rows() > 0) ? $query->row() : 'zero';
	}

	public function getyear($id){
		$query = $this->db->query("select date_part('year', d_document) - 2 as year1, date_part('year', d_document) - 1 as year2, date_part('year', d_document) as year3
			from tm_marketing_tool
			where id = '$id'");
		return ($query->num_rows() > 0) ? $query->row() : 'zero';
	}

	public function nettolast3y($id){
		$query = $this->db->query("
            select
                n_month,
                sum(v_netto_first) as v_netto_first,
                sum(v_netto_mid) as v_netto_mid,
                sum(v_netto_last) as v_netto_last,
                sum(v_netto_last) - sum(v_netto_mid) as v_growth
			from (
                with mkt as (select id_customer, d_document from tm_marketing_tool where id = $id)
                select
                    date_part('year', aa.d_document) as n_year,
                    to_char(aa.d_document, 'mm') as n_month,
                    b.i_customer as i_customer,
                    sum(aa.v_bersih) as v_netto_first,
                    0 as v_netto_mid,
                    0 as v_netto_last
                from mkt a
                inner join tm_nota_penjualan aa ON 
                    (a.id_customer = a.id_customer)
                inner join tr_customer b on 
                    (aa.id_customer = b.id and a.id_customer = b.id)
                where 
                    date_part('year', aa.d_document) = date_part('year', a.d_document) - 2
                    and aa.i_status not in ('5','9')
                    group by 1, 2, 3
                union all
                select
                    date_part('year', aa.d_document) as n_year,
                    to_char(aa.d_document, 'mm') as n_month,
                    b.i_customer as i_customer,
                    0 as v_netto_first,
                    sum(aa.v_bersih) as v_netto_mid,
                    0 as v_netto_last
                from mkt a
                inner join tm_nota_penjualan aa ON 
                    (a.id_customer = a.id_customer)
                inner join tr_customer b on 
                    (aa.id_customer = b.id and a.id_customer = b.id)
                where 
                    date_part('year', aa.d_document) = date_part('year', a.d_document) - 1
                    and aa.i_status not in ('5','9')
                    group by 1, 2, 3
                union all
                select
                    date_part('year', aa.d_document) as n_year,
                    to_char(aa.d_document, 'mm') as n_month,
                    b.i_customer as i_customer,
                    0 as v_netto_first,
                    0 as v_netto_mid,
                    sum(aa.v_bersih) as v_netto_last
                from mkt a
                inner join tm_nota_penjualan aa ON 
                    (a.id_customer = a.id_customer)
                inner join tr_customer b on 
                    (aa.id_customer = b.id and a.id_customer = b.id)
                where
                    date_part('year', aa.d_document) = date_part('year', a.d_document)
                    and aa.i_status not in ('5','9')
                    group by 1, 2, 3
                union all
                select
                    date_part('year', aa.d_document) as n_year,
                    to_char(aa.d_document, 'mm') as n_month,
                    b.i_customer as i_customer,
                    0 as v_netto_first,
                    0 as v_netto_mid,
                    sum(aa.v_netto - aa.v_discount) as v_netto_last
                from mkt a
                inner join tm_spb aa ON 
                    (a.id_customer = a.id_customer)
                inner join tr_customer b on 
                    (aa.id_customer = b.id and a.id_customer = b.id)
                where
                    date_part('year', aa.d_document) = date_part('year', a.d_document) - 0
                    and aa.id not in (select id_document_reff from tm_sj)
                    and aa.i_status not in ('5','9')
                    group by 1, 2, 3
                union all
                select 
                    date_part('year', a.d_document) n_year, 
                    to_char(DATE '1000-01-01' + (interval '1' month * generate_series(0, 11)), 'MM') as n_month,
                    b.i_customer,
                    0 as v_netto_first,
                    0 as v_netto_mid,
                    0 as v_netto_last
                from mkt a
                inner join tr_customer b on 
                    (a.id_customer = b.id)
			) x1
			group by 1
			order by 1");
		return ($query->num_rows() > 0) ? $query->result() : 'zero';
	}

	public function targetlast3y($id){
		$query = $this->db->query("
            select x1.id_customer, json_agg(x1.n_year order by x1.n_year) as n_year_arr, json_agg(v_target order by x1.n_year) as v_target_arr from (
                select a.*, sum(coalesce(0)) v_target from (
                    select a.id_customer, y.n_year
                    from tm_marketing_tool a
                    cross join(
                        with t as (
                            select to_char(d_document - interval '2 years', 'yyyymm') as year1, to_char(d_document,'yyyymm') as year2
                            from tm_marketing_tool
                            where id = $id
                        )
                        select to_char(a,'yyyy') as n_year
                        from t, generate_series(to_date(t.year1, 'yyyymm'), to_date(t.year2, 'yyyymm'), interval '1 year') as a
                    ) as y
                    where a.id = $id
                ) a
                group by 1, 2
            ) x1
            group by 1");
		return ($query->num_rows() > 0) ? json_decode($query->row()->v_target_arr) : json_decode('[0,0,0]');
	}

	public function biayath($id){
		$query = $this->db->query("
            select n_month, sum(v_biaya) as v_biaya, sum(v_biaya_realisasi) as v_biaya_realisasi from (
                with mkt as (select i_document, id_customer, d_document from tm_marketing_tool where id= $id)
                select
                    to_char(a.d_document,'mm') n_month,
                    a.v_biaya_eta as v_biaya,
                    0 as v_biaya_realisasi
                from mkt aa
                inner join tm_marketing_tool a ON
                    (a.id_customer = aa.id_customer)
                where
                    split_part(a.i_document,'-',2) = split_part(aa.i_document,'-',2)
                    and a.id_mkt_jenis != 2
                    and a.i_status not in ('5','9')
                union
                select
                    to_char(a.d_document, 'mm') as n_month,
                    0 as v_biaya,
                    sum(a.v_discount) as v_biaya_realisasi
                from mkt aa
                inner join tm_spb a on
                    (a.id_customer = aa.id_customer)
                where 
                    date_part('year',a.d_document) = date_part('year',aa.d_document)
                    and (a.v_discount) > 0
                    and a.i_status not in ('5','9')
                    and i_promo is not null
                group by 1
                order by 1
            ) as x1
            group by 1");
		
		return ($query->num_rows() > 0) ? $query->result() : 'zero';
	}

	public function targetmlast3y($id){
		$query = $this->db->query("
            select x1.id_customer, json_agg(x1.n_year order by x1.n_year) as n_year_arr, json_agg(v_target order by x1.n_year) as v_target_arr from (
                select a.*, sum(coalesce(0)) v_target from (
                    select a.id_customer, y.n_year
                    from tm_marketing_tool a
                    cross join(
                        with t as (
                            select to_char(d_document - interval '2 years', 'yyyymm') as year1, to_char(d_document,'yyyymm') as year2
                            from tm_marketing_tool
                            where id = $id
                        )
                        select to_char(a,'yyyymm') as n_year
                        from t, generate_series(to_date(t.year1, 'yyyymm'), to_date(t.year2, 'yyyymm'), interval '1 year') as a
                    ) as y
                    where a.id = $id
                ) a
                group by 1, 2
            ) x1
            group by 1");
		return ($query->num_rows() > 0) ? json_decode($query->row()->v_target_arr) : json_decode('[0,0,0]');
	}

	public function history($id){
		$query = $this->db->query("
            with mkt as (select i_document, id_customer, d_document from tm_marketing_tool where id='$id')
			select 
                a.d_document,
                a.id as i_ref, 
                b.i_customer, a.e_remark, to_char(a.d_document,'mm') n_month,
                coalesce(a.v_biaya_eta,0) as v_biaya
			from mkt aa
            inner join tm_marketing_tool a on
                (a.id_customer = aa.id_customer)
            inner join tr_customer b on
                (b.id = a.id_customer)
			where
                split_part(a.i_document,'-',2) = split_part(aa.i_document,'-',2)
                and ((a.id_mkt_jenis = 2 and a.id_promo_type = 2) or (a.id_mkt_jenis != 2))
                and a.i_status not in ('5','9')
			union
			select
                a.d_document,
                a.id,
                b.i_customer,
                concat(a.i_document, ' - ', substring(split_part(c.e_promo_name, '||', 1), 0, 50)) as e_remark,
                to_char(a.d_document, 'mm') as n_month,
                sum(a.v_discount) as v_biaya
			from mkt aa
            inner join tm_spb a on
                (a.id_customer = aa.id_customer)
            inner join tr_customer b on
                (b.id = a.id_customer)
            inner join tm_promo c on
                (c.id_promo = a.i_promo)
			where 
                date_part('year',a.d_document) = date_part('year',aa.d_document)
                and (a.v_discount) > 0
                and a.i_status not in ('5','9')
			group by 1, 2, 3, 4
			order by 1, 2");
		return ($query->num_rows() > 0) ? $query->result() : 'zero';
	}

    public function get_promo_master($q)
    {
        $sql = <<<SQL
            SELECT a.id_company, a.id_promo, a.i_promo_code, a.id_promo_type, a.e_promo_name, b.e_promo_type_name
            FROM tm_promo a
            INNER JOIN tr_promo_type b on b.id_promo_type = a.id_promo_type
            WHERE a.id_company = $this->id_company and a.f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

    public function get_realisasi_nota_by_id_promo($id_promo)
    {
        $sql = <<<SQL
            select distinct coalesce(cc.v_bersih,0) as v_nota_netto from tm_spb a
            inner join tm_sj b on b.id_document_reff = a.id
            inner join tm_sj_item bb on bb.id_document = b.id
            inner join tm_nota_penjualan_item c on c.id_document_reff = bb.id
            inner join tm_nota_penjualan cc on cc.id = c.id_document
            where a.id_company = $this->id_company and a.i_status = '6' and cc.i_status = '6' and a.i_promo is not null and i_promo = $id_promo
        SQL;
        $res = $this->db->query($sql);
        return $res->num_rows() > 0 ? $res->row()->v_nota_netto : 0;
    }

    public function updaterealisasi($id, $header){
        $this->db->where('id', $id);
        $this->db->update('tm_marketing_tool', $header);
    }
}

/* End of file Mmaster.php */