<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    protected $table_header = 'tm_makloon_masuk_grey';
    protected $table_detail = 'tm_makloon_masuk_grey_item';

    public $TIPE_GREY = '34';

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $cek = $this->db->query("SELECT i_bagian 
            FROM $this->table_header a 
            WHERE i_status <> '5' 
            AND id_company = '$this->id_company' $and
            AND i_bagian IN (
                SELECT i_bagian 
                FROM tr_departement_cover 
                WHERE i_departement = '$this->i_departement' 
                AND id_company = '$this->id_company' 
                AND username = '$this->username'
            )", FALSE);

        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() OVER() AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                b.e_supplier_name,
                array_agg(distinct(dt.i_document)) AS i_document_ref,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_status,
                f.i_level,
			    l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto 
            FROM $this->table_header a
            INNER JOIN $this->table_detail ai ON a.id = ai.id_document
            INNER JOIN tm_makloon_keluar_grey dt ON dt.id = ai.id_document_ref
            INNER JOIN tr_supplier b ON (b.id = a.id_supplier AND a.id_company = b.id_company) 
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status) 
            INNER JOIN tr_bagian ab ON (ab.i_bagian = a.i_bagian AND ab.id_company = $this->id_company AND ab.i_type = '$this->TIPE_GREY')
            LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
            LEFT JOIN public.tm_menu g ON
                (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE a.i_status <> '5' AND a.id_company = '$this->id_company' $bagian $and
            GROUP BY a.id, a.i_document, a.d_document, b.e_supplier_name, e_status_name, label_color, a.i_status, f.i_level, l.e_level_name, k.id_closing
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('i_document_ref', function ($data) {
            return '<span>' . str_replace("}", "", str_replace("{", "", str_replace(",", "<br>", $data['i_document_ref']))) . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $i_level  = $data['i_level'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success mr-3'></i></a>";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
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
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
                AND c.i_type = '$this->TIPE_GREY'
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }


    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_masuk_makloon_packing');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $kode = 'BBM';
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_masuk_makloon_packing
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 2) = substring('$thbl',1,2)
        ", false);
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

    /*----------  BACA PARTNER (SUPPLIER)  ----------*/

    public function partner($cari, $id_company)
    {
        $sql = <<<SQL
            SELECT DISTINCT b.id, b.e_supplier_name
            FROM tr_supplier_makloon a
            INNER JOIN tr_supplier b ON (b.i_supplier = a.i_supplier AND a.id_company = b.id_company)
            INNER JOIN tr_type_makloon c ON	(c.i_type_makloon = a.i_type_makloon AND a.id_company = c.id_company)
            INNER JOIN tm_makloon_keluar_grey d ON (b.id = d.id_supplier AND a.id_company = d.id_company)
            INNER JOIN tm_makloon_keluar_grey_item e ON (d.id = e.id_document)
            WHERE b.f_status = 't'
                AND d.i_status = '6'
                AND (e_supplier_name ILIKE '%$cari%')
                AND a.id_company = '$id_company'
            ORDER BY
                b.e_supplier_name
        SQL;
        return $this->db->query($sql, FALSE);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_makloon_packing');
        return $this->db->get()->row()->id + 1;
    }

    public function insert_header($id_company, $i_document, $d_document, $i_bagian, $id_supplier, $i_document_supplier, $e_remark)
    {
        $data = [
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_supplier' => $id_supplier,
            'i_document_supplier' => $i_document_supplier,
            'e_remark' => $e_remark,
        ];
            
        $this->db->insert($this->table_header, $data);
    }

    public function update_header($id, $id_company, $i_document, $d_document, $i_bagian, $id_supplier, $i_document_supplier, $e_remark) 
    {
        $data = [
            'id_company' => $id_company,
            'i_document' => $i_document,
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_supplier' => $id_supplier,
            'i_document_supplier' => $i_document_supplier,
            'e_remark' => $e_remark,
        ];
            
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function delete_detail($id)
    {
        $this->db->where('id_document', $id);
        $this->db->delete($this->table_detail);
    }
    
    public function insert_detail($id_document, $id_document_ref, $id_material_in, $n_quantity, $e_remark, $n_quantity_roll=0)
    {
        $data = array(
            'id_document' => $id_document,
            'id_document_ref' => $id_document_ref,
            'id_material_in' => $id_material_in,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark,
            'n_quantity_roll' => $n_quantity_roll,
        );
        $this->db->insert($this->table_detail, $data);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
				FROM $this->table_header a
				INNER JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
            if ($istatus == '3') {
            	if ($awal->i_approve_urutan - 1 == 0 ) {
            		$data = array(
	                    'i_status'  => $istatus,
                    );
            	} else {
            		$data = array(
	                    'i_approve_urutan'  => $awal->i_approve_urutan - 1,
                    );
            	}
            	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
            	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
                    $query = $this->db->query("SELECT id_document_ref, id_material_in, n_quantity FROM $this->table_detail WHERE id_document = '$id' ");

                    if ($query->num_rows()>0) {
                        foreach ($query->result() as $key) {
                            $this->update_keluar($key->id_document_ref, $key->id_material_in, $key->n_quantity);
                        }
                    }
            		$data = array(
	                    'i_status' => $istatus,
	                    'i_approve_urutan' => $awal->i_approve_urutan + 1,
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
					('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table_header');", FALSE);
            }
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function data_edit($id)
    {
        $sql = <<<SQL
                SELECT
                    a.id,
                    a.i_document,
                    to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                    a.i_bagian,
                    a.id_supplier,
                    b.e_supplier_name,
                    a.i_document_supplier,
                    a.i_status,
                    a.e_remark,
                    e.e_bagian_name 
                FROM $this->table_header a 
                INNER JOIN tr_supplier b ON b.id = a.id_supplier
                INNER JOIN tr_status_document d  ON (d.i_status = a.i_status) 
                INNER JOIN tr_bagian e  ON (e.i_bagian = a.i_bagian  AND a.id_company = e.id_company) 
                WHERE a.id = '$id'
        SQL;

        return $this->db->query($sql, FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function data_edit_detail($id)
    {
        $sql = <<<SQL
                SELECT
                    b.*,
                    k.i_document AS i_document_ref, k.d_document AS d_document_ref,
                    ki.n_quantity_out, ki.n_quantity_out_roll,
                    c1.id AS id_material_in, c1.i_material AS i_material_in, c1.e_material_name AS e_material_name_in, d1.i_satuan_code AS i_satuan_code_in, d1.e_satuan_name AS e_satuan_name_in,
                    c2.id AS id_material_out, c2.i_material AS i_material_out, c2.e_material_name AS e_material_name_out, d2.i_satuan_code AS i_satuan_code_out, d2.e_satuan_name AS e_satuan_name_out,
                    ki.n_quantity_in_sisa,
                    ki.n_quantity_in_roll
                FROM $this->table_header a 
                INNER JOIN $this->table_detail b ON a.id = b.id_document
                INNER JOIN tm_makloon_keluar_grey k ON k.id = b.id_document_ref
                INNER JOIN tm_makloon_keluar_grey_item ki ON k.id = ki.id_document AND ki.id_material_in = b.id_material_in
                INNER JOIN tr_material c1 ON c1.id = ki.id_material_in
                INNER JOIN tr_satuan d1 ON d1.i_satuan_code = ki.i_satuan_code_in AND d1.id_company = k.id_company
                INNER JOIN tr_material c2 ON c2.id = ki.id_material_out
                INNER JOIN tr_satuan d2 ON d2.i_satuan_code = ki.i_satuan_code_out AND d2.id_company = k.id_company
                WHERE a.id = '$id' 
        SQL;
        // var_dump($sql);
        return $this->db->query($sql, FALSE);
    }

    public function datareferensi($id = null)
    {
        return $this->db->query("SELECT
                DISTINCT id_document_reff id,
                b.i_document
            FROM
                tm_masuk_makloon_packing_item a
            INNER JOIN tm_keluar_makloon_packing b ON
                b.id = a.id_document_reff
            WHERE
                a.id_document = '$id'");
    }

    public function update($id, $idocument, $ddocument, $ibagian, $ipartner, $idocumentsup, $eremarkh)
    {
        $idcompany = $this->session->userdata('id_company');
        $data = array(
            'i_document'          => $idocument,
            'd_document'          => $ddocument,
            'i_bagian'            => $ibagian,
            'id_supplier'         => $ipartner,
            'i_document_supplier' => $idocumentsup,
            'e_remark'            => $eremarkh,
            'd_update'            => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_masuk_makloon_packing', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->where('id_document', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_masuk_makloon_packing_item');
    }


    public function referensieks($cari, $partner, $id_company)
    {
        $cari = str_replace("'", "", $cari);
        $sql = <<<SQL
            SELECT DISTINCT a.i_document, a.id, to_char(d_document, 'dd-mm-yyyy') AS d_document
            FROM tm_makloon_keluar_grey a
            INNER JOIN tm_makloon_keluar_grey_item b ON a.id = b.id_document 
            INNER JOIN tr_material c ON	c.id = b.id_material_in 
            INNER JOIN tr_satuan d ON d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company 
            INNER JOIN tr_bagian ab ON ab.i_bagian = a.i_bagian AND ab.id_company = '$id_company' AND ab.i_type = '$this->TIPE_GREY'
            WHERE a.i_status = '6'
                AND a.id_supplier = '$partner' 
                AND a.i_document ILIKE '$cari%'
                AND b.n_quantity_in_sisa > 0
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function getdetailrefeks($id)
    {
        $sql = <<<SQL
                SELECT a.i_document, b.*, 
                    c1.i_material AS i_material_in, c1.e_material_name AS e_material_name_in, d1.e_satuan_name AS e_satuan_name_in,
                    c2.i_material AS i_material_out, c2.e_material_name AS e_material_name_out, d2.e_satuan_name AS e_satuan_name_out
                FROM tm_makloon_keluar_grey a
                INNER JOIN tm_makloon_keluar_grey_item b ON a.id = b.id_document 
                INNER JOIN tr_material c1 ON c1.id = b.id_material_in 
                INNER JOIN tr_satuan d1 ON d1.i_satuan_code = b.i_satuan_code_in AND d1.id_company = a.id_company 
                INNER JOIN tr_material c2 ON c2.id = b.id_material_out
                INNER JOIN tr_satuan d2 ON d2.i_satuan_code = b.i_satuan_code_out AND d2.id_company = a.id_company
                WHERE a.i_status = '6'
                    AND a.id = '$id'
                    AND b.n_quantity_in_sisa > 0
        SQL;
        return $this->db->query($sql, FALSE);
    }

    public function update_keluar($id_document_ref, $id_material_in, $n_quantity)
    {
        $sql = <<<SQL
                    UPDATE tm_makloon_keluar_grey_item SET n_quantity_in_sisa = n_quantity_in_sisa - $n_quantity 
                    WHERE id_document = '$id_document_ref' AND id_material_in = '$id_material_in'
        SQL;
        $this->db->query($sql, FALSE);
    }
}
/* End of file Mmaster.php */