<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model{
	
    public function data($i_menu, $folder, $year=null, $month=null){
        if ($year == null) {
            $year = date('Y');
        }
        if ($month == null) {
            $month = date('m');
        }

        $e_periode = $year.$month;

        $idcompany = $this->session->userdata('id_company');
		$datatables = new Datatables(new CodeigniterAdapter);

        $datatables->query("
            WITH base AS (
                SELECT distinct a.id_salesman, c.i_sales, c.e_sales, a.id_customer, d.e_area
                FROM tr_customer_salesman a 
                JOIN tr_salesman c ON a.id_salesman = c.id 
                JOIN tr_area d ON a.id_area = d.id
                WHERE a.id_company = $idcompany AND a.e_periode = '$e_periode'
            ), agg AS (
                SELECT id_salesman, i_sales, e_sales, COUNT(DISTINCT id_customer) AS total_customer, 
                ARRAY_AGG(DISTINCT e_area ORDER BY e_area) AS areas FROM base
                GROUP BY id_salesman, i_sales, e_sales
            )
            select id_salesman, i_sales, e_sales, total_customer,
                CASE 
                    WHEN array_length(areas,1) > 6 THEN
                        array_to_string(areas[1:6], ', ')
                        || ' dan ' || (array_length(areas,1) - 6) || ' lainnya'
                    ELSE
                        array_to_string(areas, ', ')
                END AS e_area,
                '$i_menu' as i_menu,
                '$folder' as folder
            FROM agg
            ORDER BY i_sales
        ", FALSE);

        
		$datatables->add('action', function ($data) use ($e_periode) {
            $i_menu          = $data['i_menu'];
            $folder          = $data['folder'];
            $id_salesman = $data['id_salesman'];
            $data            = '';
            
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id_salesman/$e_periode\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-2'></i></a>";
            }
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id_salesman/$e_periode\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
            }
            if (check_role($i_menu, 4)) {
                $data .= "<a href=\"#\" title='Batal' onclick='cancelData(\"$id_salesman\",\"$e_periode\"); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
            }
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"" . base_url($folder . '/cform/download/' . $id_salesman . '/' . $e_periode) . "\" title='download'><i class='ti-download fa-lg text-primary'></i></a>";
            }

            return $data;
        });
        
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        return $datatables->generate();
	}

    public function area($cari){
        return $this->db->query("
                                    SELECT
                                        *
                                    FROM
                                        tr_area
                                    WHERE
                                        f_status = 't'
                                        AND (i_area ILIKE '%$cari%'
                                        OR e_area ILIKE '%$cari%')
                                ", FALSE);
    }

    public function customer($cari, $idcompany){
        return $this->db->query("
                                    SELECT a.*, b.i_area, b.e_area
                                    FROM tr_customer a
                                    INNER JOIN tr_area b ON a.id_area = b.id
                                    WHERE a.id_company = '$idcompany'
                                    AND a.f_status = 't'
                                    AND (a.i_customer ILIKE '%$cari%' OR a.e_customer_name ILIKE '%$cari%')
                                ", FALSE);
    }

    public function salesman($cari, $idcompany){
        return $this->db->query("
                                    SELECT
                                        *
                                    FROM
                                        tr_salesman
                                    WHERE
                                        id_company = '$idcompany'
                                    AND
                                        f_status = 't'
                                    AND (i_sales ILIKE '%$cari%'
                                        OR e_sales ILIKE '%$cari%')
                                ", FALSE);
    }

    public function brand($cari, $idcompany){
        return $this->db->query("
                                    SELECT
                                        *
                                    FROM
                                        tr_brand
                                    WHERE
                                        id_company = '$idcompany'
                                    AND
                                        f_status = 't'
                                    AND (i_brand ILIKE '%$cari%'
                                        OR e_brand_name ILIKE '%$cari%')
                                ", FALSE);
    }

    public function runningid(){
        $this->db->select('max(id) AS id');
        $this->db->from('tr_customer_salesman');
        return $this->db->get()->row()->id+1;
    }

	function cek_data(/*$iarea,*/ $icustomer, $isalesman, $ibrand, $iperiode){
		 return $this->db->query("
                                    SELECT
                                        *
                                    FROM
                                        tr_customer_salesman
                                    WHERE
                                        id_customer = '$icustomer'
                                    AND
                                        id_salesman = '$isalesman'
                                    /* AND
                                        id_brand = '$ibrand' */
                                    AND
                                        e_periode = '$iperiode'
                                ", FALSE); 
	}

	public function insert($id, /*$iarea,*/ $icustomer, $isalesman, $ibrand, $iperiode, $idcompany){
        $now = current_datetime();
        
        $iarea = $this->db->query("
            select id_area from tr_customer where id = '$icustomer' and id_company = $idcompany
        ")->row()->id_area;
        
        $this->db->query("
            INSERT INTO tr_customer_salesman (id, id_company, id_customer, id_salesman, id_area, e_periode, d_entry) 
            VALUES ('$id', '$idcompany', '$icustomer', '$isalesman', '$iarea', '$iperiode', now())
            ON CONFLICT (id_company, id_customer, id_salesman, id_area, e_periode, id_area_item) DO UPDATE 
            SET d_update = '$now'
        ");
        /* $data = array(
                        'id' 	      => $id,
                        'id_company'  => $idcompany,
                        'id_customer' => $icustomer,
                        'id_salesman' => $isalesman,
                        'id_area'     => $iarea,
                        'e_periode'   => $iperiode,
                        'd_entry'     => current_datetime(),
        );
    	$this->db->insert('tr_customer_salesman', $data); */
    } 
  
    function get_data($id_salesman, $periode=null){
        $id_company = $this->session->userdata('id_company');

        $sql = "SELECT
                    a.id,
                    a.id_company,
                    a.id_area,
                    d.e_area,
                    a.id_customer,
                    b.e_customer_name,
                    a.id_salesman,
                    c.i_sales,
                    c.e_sales,
                    a.e_periode
                FROM tr_customer_salesman a 
                JOIN tr_customer b ON a.id_customer = b.id 
                JOIN tr_salesman c ON a.id_salesman = c.id 
                JOIN tr_area d ON a.id_area = d.id
                WHERE a.id_salesman = '$id_salesman' 
                    AND a.id_company = '$id_company'
                    AND a.e_periode = '$periode'";

        return $this->db->query($sql, FALSE); 
    }

    public function update($id, $iarea, $icustomer, $isalesman, $ibrand, $iperiode, $idcompany){
        $data = array(
                        'id'          => $id,
                        'id_company'  => $idcompany,
                        'id_customer' => $icustomer,
                        'id_salesman' => $isalesman,
                        'id_area'     => $iarea,
                        /* 'id_brand'    => $ibrand, */
                        'e_periode'   => $iperiode,
                        'd_update'    => current_datetime(),
    );

    $this->db->where('id', $id);
    $this->db->where('id_company', $idcompany);
    $this->db->update('tr_customer_salesman', $data);
    }

    /** delete insert */
    public function update_batch($id=null, /*$iarea,*/ $icustomer, $isalesman, $ibrand, $iperiode, $idcompany, $items){
        
        
        $sql = "DELETE FROM tr_customer_salesman WHERE id_salesman = '$isalesman' AND e_periode='$iperiode'";
        $this->db->query($sql);
        
        foreach ($items as $item) {

            $id_customer = $item['id_customer'];
            
            $iarea = $this->db->query("
                select id_area from tr_customer where id = '$id_customer' and id_company = $idcompany
            ")->row()->id_area;

            $data = [
                'id_company'  => $idcompany,
                'id_customer' => $item['id_customer'],
                'id_salesman' => $isalesman,
                'id_area'     => $iarea,
                'e_periode'   => $iperiode,
            ];
            // $this->db->insert('tr_customer_salesman', $data);
            $this->db->query("INSERT INTO tr_customer_salesman (id_company, id_customer, id_salesman, id_area, e_periode) 
                      VALUES (?, ?, ?, ?, ?) 
                      ON CONFLICT DO NOTHING", $data);
        }
    }

    public function get_all_customer_salesman($id_salesman, $periode)
    {
        $sql = "SELECT tcs.*, 
                tc.i_customer, 
                tc.e_customer_name,
                ta.e_area,
                tc2.e_city_name,
                tc.e_customer_address
                FROM tr_customer_salesman tcs
                INNER JOIN tr_customer tc ON tc.id = tcs.id_customer
                INNER JOIN tr_area ta ON ta.id = tc.id_area
                INNER JOIN tr_city tc2 ON tc2.id = tc.id_city
                WHERE tcs.id_salesman = '$id_salesman' AND tcs.e_periode='$periode'";

        return $this->db->query($sql);
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_customer_salesman');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_customer_salesman', $data);
    }

    public function get_customer_export($id_customer=null, $id_company=null)
    {
        $_id_company = $this->session->userdata('id_company');
        if ($id_company != null) {
            $_id_company = $id_company;
        }

        $where = "WHERE tc.f_status = 't' AND tc.id_company = '$_id_company'";

        if ($id_customer != null) {
            $where .= " AND tc.id_customer = '$id_customer'";
        }

        $sql = "SELECT tc.id, 
                    tc.i_customer, 
                    tc.e_customer_name,
                    ta.e_area,
                    tc2.e_city_name,
                    tc.e_customer_address
                FROM tr_customer tc
                INNER JOIN tr_area ta ON ta.id = tc.id_area
                INNER JOIN tr_city tc2 ON tc2.id = tc.id_city
                $where
                ORDER BY ta.e_area ASC, tc.e_customer_name ASC";

        return $this->db->query($sql);
    }

    public function get_salesman($id_salesman)
    {
        $this->db->where('id', $id_salesman);
        return $this->db->get('tr_salesman');
    }

    public function get_customer_salesman_existing($id_company, $Ym) {
        return $this->db->query("
            SELECT distinct c.i_sales, c.e_sales, b.i_customer, b.e_customer_name, d.e_area from tr_customer_salesman a
            inner join tr_customer b on (a.id_company = b.id_company and a.id_customer = b.id)
            inner join tr_salesman c on (a.id_company = c.id_company and a.id_salesman = c.id)
            inner join tr_area d on (b.id_area = d.id)
            where a.id_company = $id_company and a.f_status = true and a.e_periode = '$Ym'
            order by i_sales, i_customer
        ");
    }

    public function get_master_sales($id_company, $check_status = 't') {
        $where = "id_company = $id_company";
        if ($check_status == 't') {
            $where .= " and f_status = true";
        }
        return $this->db->query("
            SELECT id, i_sales, e_sales from tr_salesman
            where $where
            order by i_sales
        ");
    }

    public function get_master_customer($id_company, $check_status = 't') {
        $where = "a.id_company = $id_company";
        if ($check_status == 't') {
            $where .= " and a.f_status = true";
        }
        return $this->db->query("
            SELECT a.id, i_customer, e_customer_name, b.e_area, a.e_customer_address, c.e_city_name, a.id_area, d.e_supplier_group_name AS e_supplier_group 
            from tr_customer a 
            inner join tr_area b on (a.id_area = b.id)
            left join tr_city c on (a.id_city = c.id)
            left join tr_supplier_group d on (a.i_supplier_group = d.i_supplier_group and a.id_company = d.id_company)
            where $where order by 1 asc
        ");
    }

}