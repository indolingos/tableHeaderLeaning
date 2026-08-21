<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function bacaarea()
    {
        return $this->db->order_by('i_area', 'ASC')->get('tr_area')->result();
    }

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

    public function getidbagian()
    {
        return $this->db->query("SELECT
        i_bagian
    FROM
        tr_departement_cover
    WHERE
        i_departement = '" . $this->session->userdata('i_departement') . "'
        AND id_company = '" . $this->session->userdata('id_company') . "'
        AND username = '" . $this->session->userdata('username') . "'", false);
    }

    public function kodearea()
    {
        return $this->db->query("SELECT DISTINCT id, i_area, e_area FROM tr_area WHERE f_status = true
        ", false);
    }

    public function insert_header($id_company, $i_bagian, $e_periode, $id_area, $v_total)
    {
        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'e_periode' => $e_periode,
            'id_area' => $id_area,
            'v_total' => $v_total
        ];
        $this->db->insert('tm_target_penjualan', $data);
    }

    public function update_header($id, $id_company, $i_bagian, $e_periode, $id_area, $v_total)
    {
        $data = [
            'id_company' => $id_company,
            'i_bagian' => $i_bagian,
            'e_periode' => $e_periode,
            'id_area' => $id_area,
            'v_total' => $v_total
        ];
        $this->db->where('id', $id);
        $this->db->update('tm_target_penjualan', $data);
    }

    public function delete_item($id)
    {
        $this->db->where('id_target', $id);
        $this->db->delete('tm_target_penjualan_item');
    }

    public function insert_item($id_target, $id_city, $id_salesman, $v_target)
    {
        $data = [
            'id_target' => $id_target,
            'id_city' => $id_city,
            'id_salesman' => $id_salesman,
            'v_target' => $v_target
        ];
        $this->db->insert('tm_target_penjualan_item', $data);
    }

    public function delete($periode, $area)
    {
        $this->db->query("DELETE FROM tm_target_penjualan WHERE i_periode = '" . $periode . "' AND id_area = " . $area, FALSE);
    }

    public function cek_data($periode, $area, $imenu)
    {
        return $this->db->query("SELECT
        0 AS no,
        b.e_bagian_name,
        a.i_periode,
        c.e_area,
        d.e_sales,
        g.e_city_name,
        a.v_target,
        a.i_status,
        f.e_status_name,
        e.i_level,
        l.e_level_name,
        a.id_company
    FROM
        tr_target_penjualan a
    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
    INNER JOIN tr_area c ON (c.id = a.id_area)
    INNER JOIN tr_salesman d ON (d.id = a.id_salesman AND a.id_company = d.id_company)
    INNER JOIN tr_city g ON (g.id = a.id_city)
    LEFT JOIN public.tr_menu_approve e ON (e.i_menu = '" . $imenu . "' AND e.n_urut = a.i_approve_urutan)
    LEFT JOIN tr_status_document f ON (f.i_status = a.i_status)
    LEFT JOIN public.tr_level l ON (e.i_level = l.i_level)
    WHERE a.i_status <> '5'
    AND
        (a.id_company = '" . $this->session->userdata('id_company') . "'
        AND i_periode = '" . $periode . "'
        AND e_area LIKE '" . $area . "')
        AND (a.i_bagian IN (SELECT
                i_bagian
            FROM
                tr_departement_cover
            WHERE
                i_departement = '" . $this->i_departement . "'
                AND id_company = '" . $this->id_company . "'
                AND username = '" . $this->username . "'))", FALSE);
    }

    public function kodecity($idarea)
    {
        return $this->db->query("SELECT DISTINCT id, i_city, e_city_name FROM tr_city WHERE f_status = true AND id_area = " . $idarea, false);
    }

    public function kodesalesman($idarea)
    {
        return $this->db->query("SELECT DISTINCT id, i_sales, e_sales FROM tr_salesman WHERE f_status = true AND id_company = '$this->id_company' AND id_area = " . $idarea, false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_keluar_cutting');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function data($i_menu, $folder, $periode)
    {
        $id_company  = $this->session->userdata('id_company');
        if ($periode != '') {
            $xperiode = formatYm("01-" . $periode);
            $where = "AND e_periode = '$xperiode'";
        } else {
            $where = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                    ROW_NUMBER() OVER() AS NO,
                    a.id,
                    a.e_periode,
                    c.e_area,
                    a.v_total,
                    k.id_closing
                FROM tm_target_penjualan a
                INNER JOIN tr_area c ON	c.id = a.id_area
                LEFT JOIN public.tm_menu g ON
                    (g.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = a.e_periode)
                WHERE a.f_status = 't'
                    AND a.id_company = '$id_company'	$where AND a.i_bagian IN
                    (SELECT i_bagian FROM tr_departement_cover WHERE
                i_departement = '" . $this->session->userdata('i_departement') . "'
                AND id_company = '$id_company'
                AND username = '" . $this->session->userdata('username') . "')",
            FALSE
        );

        $datatables->edit('v_total', function ($data) {
            return number_format($data['v_total'], 0, ".", ",");
        });


        $datatables->add('action', function ($data) use ($i_menu, $folder, $periode) {
            $id = trim($data['id']);
            $closing       = $data['id_closing'];
            $data    = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$periode\",\"#main\"); return false;'><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }
            if ($closing == null) {
                if (check_role($i_menu, 3)) {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$periode\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>&nbsp;&nbsp;&nbsp;";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function get_data_header($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.e_area, c.i_bagian, c.e_bagian_name
            FROM tm_target_penjualan a
            INNER JOIN tr_area b ON b.id = a.id_area
            INNER JOIN tr_bagian c ON c.i_bagian = a.i_bagian AND c.id_company = a.id_company
            WHERE a.id = $id
        SQL;
        return $this->db->query($sql);
    }

    public function get_data_detail($id)
    {
        $sql = <<<SQL
            SELECT a.*, b.i_sales, b.e_sales, c.i_city, c.e_city_name
            FROM tm_target_penjualan_item a
            INNER JOIN tr_salesman b ON b.id = a.id_salesman
            INNER JOIN tr_city c ON c.id = a.id_city
            WHERE a.id_target = $id
        SQL;

        return $this->db->query($sql);
    }

    public function getsalesman($id_area, $q = '')
    {
        $q = str_replace("'", "", $q);
        $sql = <<<SQL
            SELECT
                id,
                i_sales,
                e_sales
            FROM tr_salesman
            WHERE f_status = 't' AND (e_sales ILIKE '%$q%' OR i_sales ILIKE '%$q%') AND id_company = '$this->id_company'
            ORDER BY 3 ASC
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function getarea($id_company, $q = '')
    {
        $q = str_replace("'", "", $q);
        $sql = <<<SQL
                    SELECT id, e_area
                    FROM tr_area
                    WHERE f_status = 't'
                        AND (e_area ILIKE '%$q%' OR i_area ILIKE '%$q%')
                        AND $id_company = ANY(id_company)
                    ORDER BY 2 ASC
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function getcity($cari, $iarea)
    {
        $cari = str_replace("'", "", $cari);
        return $this->db->query(
            "
            SELECT
                id,
                i_city,
                e_city_name
            FROM
                tr_city
            WHERE
                id_area = '$iarea'
                AND (UPPER(e_city_name) LIKE '%$cari%'
                OR UPPER(i_city) LIKE '%$cari%')
            ORDER BY
                e_city_name",
            FALSE
        );
    }

    public function cekdata($periode, $area)
    {
        $this->db->select('*');
        $this->db->from('tr_target_penjualan');
        $this->db->where('i_periode', $periode);
        $this->db->where('kode_area', $area);
        return $this->db->get();
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tr_target_penjualan a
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
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $query = $this->db->query("SELECT f_budgeting, d_pp FROM tm_pp WHERE id = '$id' ", FALSE);
                    if ($query->num_rows() > 0) {
                        $budgeting = $query->row()->f_budgeting;
                        $iperiode  = date('Ym', strtotime($query->row()->d_pp));
                        if ($budgeting == 't') {
                            $getitem = $this->db->query("SELECT i_material, n_quantity FROM tm_pp_item WHERE id_pp = '$id' ", FALSE);
                            if ($getitem->num_rows() > 0) {
                                foreach ($getitem->result() as $key) {
                                    $this->db->query("UPDATE
                                        tm_budgeting_item_material x
                                    SET
                                        n_budgeting_sisa = n_budgeting_sisa - $key->n_quantity
                                    FROM
                                        tm_budgeting y,
                                        tr_material z
                                    WHERE
                                        y.id = x.id_document
                                        AND x.id_material = z.id
                                        AND to_char(y.d_document, 'YYYYmm') = '$iperiode'
                                        AND z.i_material = '$key->i_material' ", FALSE);
                                }
                            }
                        }
                    }
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_pp');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tr_target_penjualan', $data);
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tr_target_penjualan');
        return $this->db->get()->row()->id + 1;
    }

    public function is_data_exists($id_company, $id_area, $e_periode)
    {
        $sql = "SELECT * FROM tm_target_penjualan WHERE id_company = $id_company AND id_area = $id_area AND e_periode = '$e_periode'";
        $query = $this->db->query($sql);
        return $query->num_rows() >= 1;
    }

    public function get_customer($q = '', $id_customer = [])
    {
        $this->db->select('a.id, a.i_customer, a.e_customer_name');
        $this->db->from('tr_customer a');
        $this->db->where('a.id_company', $this->id_company);
        $this->db->where('a.f_status', TRUE);
        if (!empty($id_customer)) {
            $this->db->where_not_in('a.id', $id_customer);
        }
        if ($q) {
            $this->db->group_start();
            $this->db->like('a.i_customer', $q);
            $this->db->or_like('a.e_customer_name', $q);
            $this->db->group_end();
        }
        $this->db->order_by(2);
        $this->db->order_by(3);
        return $this->db->get();
    }

    public function get_data_eksisting($periode)
    {
        $sql = <<<SQL
            SELECT a.id, a.id_customer, b.i_customer, b.e_customer_name, a.v_target, a.n_target
            FROM tm_target_customer a
            INNER JOIN tr_customer b ON (b.id = a.id_customer)
            WHERE a.e_periode = '$periode' AND a.id_company = '$this->id_company'
            ORDER BY b.e_customer_name
        SQL;
        return $this->db->query($sql);
    }

    /**
     * Update target customer berdasarkan ID
     */
    public function update_customer($id, $data)
    {
        return $this->db->where('id', $id)->update('tm_target_customer', $data);
    }

    /**
     * Delete target customer berdasarkan ID
     */
    public function delete_customer($id)
    {
        return $this->db->where('id', $id)->delete('tm_target_customer');
    }

    public function delete_target($periode)
    {
        $sql = <<<SQL
            DELETE FROM tm_target_customer
            WHERE e_periode = '$periode' AND id_company = '$this->id_company'
        SQL;
        return $this->db->query($sql);
    }

    /**
     * Cek apakah customer sudah ada di periode tertentu
     */
    public function cek_customer($id_customer, $periode)
    {
        return $this->db->where('id_customer', $id_customer)->where('e_periode', $periode)->count_all_results('tm_target_customer') > 0;
    }

    public function insert_target($periode, $id_customer, $v_target, $n_target)
    {
        $sql = <<<SQL
            INSERT INTO tm_target_customer (id_company, e_periode, id_customer, v_target, n_target)
            VALUES ('$this->id_company', '$periode', $id_customer, $v_target, $n_target)
        SQL;
        $this->db->query($sql);
        return $this->db->insert_id();
    }
}

/* End of file Mmaster.php */
