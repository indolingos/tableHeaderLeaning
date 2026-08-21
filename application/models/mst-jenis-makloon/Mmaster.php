<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

/** 
 * update 2025-09-13, kode jenis makloon di buat global. 
 * untuk sementara masa transisi, jika ada insert dari global maka insert juga ke tr_type_makloon di setiap company
 * 
 */

class Mmaster extends CI_Model {

    function data($i_menu, $folder){
        $datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
            SELECT DISTINCT ON (a.id) a.id AS no, a.id, a.i_type_makloon, a.e_type_makloon_name, a.i_kode_jasa,
                b.i_type_makloon AS i_type_makloon_old, a.f_status
            FROM tr_type_makloon_base a
            RIGHT JOIN (
                SELECT DISTINCT b.i_type_makloon, b.e_type_makloon_name, x.i_kode_jasa
                FROM tr_type_makloon b,
                jsonb_to_recordset(b.b_tipe_jasa) AS x (e_nama_jasa TEXT, i_kode_jasa TEXT)
                WHERE b.id_company = $this->id_company
            ) b ON b.i_kode_jasa = a.i_kode_jasa
            WHERE a.f_status = 't'
            ORDER BY a.id DESC
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('f_status',  function ($data) use($i_menu, $folder) {
                    $id         = trim($data['id']);
                    $status     = $data['f_status'];

                    $text = 'Tidak Aktif';
                    $warna = 'danger';
                    if ($status=='t') {
                        $text = 'Aktif';
                        $warna = 'success';
                    }

                    $data    = '';
                    if(check_role($i_menu, 3)){
                        $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$text</span></a>";
                    }else{
                        $data   .= "<span class=\"label label-$warna\">$text</span>";
                    }
                    return $data;
                }
        );
        
        $datatables->add('action', function ($data) use ($i_menu, $folder) {
            $id = trim($data['id']);

            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;";
            }
            if(check_role($i_menu, 3)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt'></i></a>";
            }
            
            return $data;
        });
        
        $datatables->hide('id');

        return $datatables->generate();
    }

    public function status($id){
            $this->db->select('f_status');
            $this->db->from('tr_type_makloon');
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
            $this->db->update('tr_type_makloon', $data);
    }

    function cek_data($id, $idcompany){
        $this->db->select('*');
        $this->db->from('tr_type_makloon_base');
        $this->db->where('id', $id);
        return $this->db->get();
    }

    function cek_data_edit($oldid, $id){
        $idcompany  = $this->session->userdata('id_company');
        $this->db->select('*');
        $this->db->from('tr_type_makloon');
        $this->db->where('i_type_makloon <>', $oldid);
        $this->db->where('i_type_makloon', $id);
        $this->db->where('id_company', $idcompany);
        return $this->db->get();
    }
    public function insert($itype, $etype, $i_kode_jasa, $e_nama_jasa){ 
        $data = array(
            'i_type_makloon'          => $itype,
            'e_type_makloon_name'     => $etype,
            'i_kode_jasa'     => $i_kode_jasa,
            'e_nama_jasa'     => $e_nama_jasa,
            'd_entry'                 => current_datetime(),     
        );
    
        $this->db->insert('tr_type_makloon_base', $data);
    }

    public function update($id, $itype, $etype, $i_kode_jasa, $e_nama_jasa, $i_coa=null) {
        
        $data = array(
             'i_type_makloon'           => $itype,
             'e_type_makloon_name'      => $etype,
             'i_kode_jasa' => $i_kode_jasa,
             'e_nama_jasa' => $e_nama_jasa,
             'd_update' => current_datetime(),   
        );

        if ($i_coa != null) {
            $data['i_coa'] = $i_coa;
        }

        $this->db->where('id', $id);
        $this->db->update('tr_type_makloon_base', $data);

        /* udpate ke tr_type_makloon */
        if ($i_coa == null) {
            $i_coa = 'null';
        }
        $sql = <<<SQL
            UPDATE tr_type_makloon 
            SET i_type_makloon='$itype',
            e_type_makloon_name='$etype',
            d_update=NOW(),
            b_tipe_jasa='[{"e_nama_jasa": "$e_nama_jasa", "i_kode_jasa": "$i_kode_jasa"}]'::jsonb,
            i_coa=$i_coa
            WHERE id_type_makloon_base=$id
        SQL;
        $this->db->query($sql);
    }

    public function next_i_type_makloon()
    {
        $prefix = 'MKSE';
        $order = '000';

        $sql = <<<SQL
            SELECT max(REPLACE(i_type_makloon, 'MKSE', '')::int) +1 AS next_order
            FROM tr_type_makloon_base
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $order = sprintf("%03d", $query->row()->next_order);
        }

        return "$prefix$order";
    }

    public function insert_update_tr_type_makloon($id_base_makloon)
    {
        $sql = <<<SQL
            INSERT INTO produksi.tr_type_makloon (
                i_type_makloon, e_type_makloon_name, 
                f_status, d_entry, id_company, 
                b_tipe_jasa, 
                i_coa, id_type_makloon_base
            )
            SELECT 
                i_type_makloon, e_type_makloon_name, 
                't',  now(), b.id,
                concat('[{"e_nama_jasa": "', e_nama_jasa, '", "i_kode_jasa": "', i_kode_jasa, '"}]')::jsonb,
                i_coa, $id_base_makloon
            FROM tr_type_makloon_base a
            CROSS JOIN public.company b
            WHERE a.id = $id_base_makloon AND b.i_apps = '2' AND b.f_status = 't' AND b.id NOT IN (0)
            ON CONFLICT (i_type_makloon, id_company) DO UPDATE  SET 	
            i_type_makloon=EXCLUDED.i_type_makloon,
            e_type_makloon_name=EXCLUDED.e_type_makloon_name,
            f_status=EXCLUDED.f_status,
            d_update=NOW(),
            b_tipe_jasa=EXCLUDED.b_tipe_jasa,
            i_coa=EXCLUDED.i_coa,
            id_type_makloon_base=$id_base_makloon
        SQL;
        $this->db->query($sql);
    }

}
/* End of file Mmaster.php */