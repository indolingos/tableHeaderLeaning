<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	 public function data($i_menu, $folder){
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');

        $sql = <<<SQL
                SELECT 0 AS NO, a.id, 
                        b.i_material, b.e_material_name, c.e_satuan_name,
                        a.f_status, a.e_remark
                FROM tr_material_tekstil a
                INNER JOIN tr_material b ON b.id = a.id_material
                INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
                WHERE a.id_company = '$idcompany' AND b.i_kode_group_barang = 'GRB0008'
                ORDER BY a.id ASC
        SQL;

		$datatables->query($sql);

        $datatables->edit('f_status', function ($data) use ($folder, $i_menu) {
                    $id = trim($data['id']);
                    $status = $data['f_status'];
                    
                    $label = 'Non aktif';
                    $warna = 'danger';
                    if ($status == 't') {
                        $warna = 'success';
                        $label = 'Aktif';
                    }

                    $data    = '';
                    if(check_role($i_menu, 3)){
                        $data .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$label</span></a>";
                    }else{
                        $data .= "<span class=\"label label-$warna\">$label</span>";
                    }
                    return $data;
                }
        );

		$datatables->add('action', function ($data) use ($folder, $i_menu) {
            $id = trim($data['id']);
            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye'></i></a>&nbsp;&nbsp;&nbsp;&nbsp;";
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
        $this->db->from('tr_material');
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
        $this->db->update('tr_material', $data);
    }

    /*public function getkelompokbarang($typecode){
        return $this->db->query("
                                SELECT 
                                    a.i_type_code,
                                    a.e_type_name,
                                    a.i_kode_kelompok,
                                    b.e_nama_kelompok AS e_kategori,
                                    a.i_kode_group_barang,
                                    c.e_nama_group_barang
                                FROM 
                                    tr_item_type a
                                    LEFT JOIN tr_kelompok_barang b 
                                    ON (a.i_kode_kelompok = b.i_kode_kelompok)
                                    LEFT JOIN tr_group_barang c 
                                    ON (a.i_kode_group_barang = c.i_kode_group_barang)
                                WHERE
                                    a.i_type_code = '$typecode'
                                ORDER BY
                                    e_nama_kelompok
                                ", FALSE);
    }  

    /*public function getjenisbarang(){
        $idcompany      = $this->session->userdata('id_company');
        $idepartement   = $this->session->userdata('i_departement');
        return $this->db->query("SELECT DISTINCT
                                    a.i_departement,
                                    b.i_bagian,
                                    c.i_kode_kelompok,
                                    d.e_nama_kelompok,
                                    d.i_kode_group_barang,
                                    e.e_nama_group_barang,
                                    f.i_type_code,
                                    f.e_type_name
                                FROM
                                    tr_type a
                                    LEFT JOIN 
                                        tr_bagian b
                                        ON (a.i_type = b.i_type and a.id_company=b.id_company)
                                    LEFT JOIN 
                                        tr_bagian_kelompokbarang c
                                        ON (b.i_bagian = c.i_bagian and a.id_company=c.id_company)
                                    LEFT JOIN 
                                        tr_kelompok_barang d
                                        ON (c.i_kode_kelompok = d.i_kode_kelompok and a.id_company=d.id_company)
                                    LEFT JOIN 
                                        tr_group_barang e
                                        ON (d.i_kode_group_barang = e.i_kode_group_barang and a.id_company=e.id_company)
                                    LEFT JOIN 
                                        tr_item_type f
                                        ON (d.i_kode_kelompok = f.i_kode_kelompok AND d.i_kode_group_barang = f.i_kode_group_barang AND e.i_kode_group_barang = f.i_kode_group_barang and a.id_company=f.id_company)
                                WHERE
                                    a.i_departement = '$idepartement' and a.id_company='$idcompany'", FALSE);
        return $this->db->query("SELECT * FROM tr_item_type WHERE  id_company= '$idcompany' or i_kode_group_barang='GRB0001' or i_kode_group_barang='GRB0004' or i_kode_group_barang='GRB0005' ORDER BY e_type_name", FALSE)->result();
    }*/

     public function getgroup($cari, $idcompany){
        $cari = strtoupper($this->input->get('q'));
        return $this->db->query("
            SELECT
                DISTINCT i_kode_group_barang,
                e_nama_group_barang
            FROM
                tr_group_barang
            WHERE
                i_kode_group_barang in ('GRB0008') 
                AND id_company = '$idcompany'
                AND f_status = 't'
                AND (i_kode_group_barang ILIKE '%$cari%'
                OR e_nama_group_barang ILIKE '%$cari%')
        ", FALSE);
    }

    public function getkategori($cari, $igroup, $idcompany){
        return $this->db->query("
            SELECT
                i_kode_kelompok,
                e_nama_kelompok
            FROM
                tr_kelompok_barang
            WHERE
                f_status = 't'
                AND i_kode_group_barang = '$igroup'
                AND id_company = '$idcompany'
                AND (i_kode_kelompok ILIKE '%$cari%'
                OR e_nama_kelompok ILIKE '%$cari%')
            ORDER BY
                e_nama_kelompok
        ", FALSE);
    }

    public function getjenis($cari, $ikategori, $idcompany){
        return $this->db->query("
            SELECT
                i_type_code,
                e_type_name
            FROM
                tr_item_type
            WHERE
            f_status = 't' and
                i_kode_kelompok = '$ikategori'
                AND id_company = '$idcompany'
                AND (i_type_code ILIKE '%$cari%'
                OR e_type_name ILIKE '%$cari%')
            ORDER BY
                e_type_name
        ", FALSE);
    }

    public function style($cari, $idcompany){
        return $this->db->query("SELECT i_style, e_style_name FROM tr_style WHERE f_status = 't' AND id_company = '$idcompany' AND (i_style like '%$cari%' or e_style_name like '%$cari%') ORDER BY e_style_name", FALSE);
    }

    public function brand($cari, $idcompany){
        return $this->db->query("SELECT i_brand, e_brand_name FROM tr_brand WHERE f_status = 't' AND id_company = '$idcompany' AND (i_brand like '%$cari%' or e_brand_name like '%$cari%') ORDER BY e_brand_name", FALSE);
    }

    public function satuan($cari, $idcompany){
        return $this->db->query("SELECT i_satuan_code, initcap(e_satuan_name) AS e_satuan_name FROM tr_satuan WHERE f_status = 't' AND id_company = '$idcompany' AND (i_satuan_code ILIKE '%$cari%' or e_satuan_name ILIKE '%$cari%') ORDER BY e_satuan_name", FALSE);
    }

    public function get_satuan_konversi($cari, $idcompany){
        return $this->db->query("SELECT i_satuan_code, initcap(e_satuan_name) AS e_satuan_name FROM tr_satuan WHERE f_status = 't' AND id_company = '$idcompany' AND (i_satuan_code ILIKE '%$cari%' or e_satuan_name ILIKE '%$cari%') ORDER BY e_satuan_name", FALSE);
    }

    public function statusproduksi($cari){
        return $this->db->query("SELECT i_status_produksi, e_status_produksi FROM tr_status_produksi WHERE (i_status_produksi like '%$cari%' or e_status_produksi like '%$cari%') ORDER BY e_status_produksi", FALSE);
    }

    public function supplier($cari, $idcompany){
        return $this->db->query("
                                SELECT distinct 
                                    i_supplier, 
                                    e_supplier_name
                                FROM 
                                    tr_supplier
                                WHERE 
                                    f_status = 't' 
                                AND
                                    id_company = '$idcompany'
                                AND
                                    (i_supplier ilike '%$cari%' or e_supplier_name ilike '%$cari%')
                                ORDER BY e_supplier_name"
                                , FALSE);
        return $this->db->get();
    }

    public function divisi($cari, $idcompany){
        return $this->db->query("SELECT id, i_kode_divisi, e_nama_divisi FROM tr_divisi WHERE id_company = '$idcompany' AND (i_kode_divisi like '%$cari%' or e_nama_divisi like '%$cari%') ORDER BY e_nama_divisi", FALSE);
    }

    public function cekgudang($username, $idcompany){
        return $this->db->query("SELECT i_bagian, e_bagian_name FROM tr_bagian WHERE f_status = 't'", FALSE)->resutl();
    }

    public function get_databarang(){
        return $this->db->query("SELECT * FROM tr_material WHERE f_status = 't'", FALSE)->result();
    }

    public function cek_data($id, $idcompany){
        $sql = <<<SQL
            SELECT 	
                a.*, b.i_material, b.e_material_name
            FROM tr_material_tekstil a
            INNER JOIN tr_material b ON b.id = a.id_material
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function cek_data_detail($id){
        $sql = <<<SQL
            SELECT 	
                c.id_material, d.i_material, d.e_material_name, c.n_persen, c.e_remark
            FROM tr_material_tekstil a
            INNER JOIN tr_material b ON b.id = a.id_material
            INNER JOIN tr_material_tekstil_item c ON c.id_material_tekstil = a.id
            INNER JOIN tr_material d ON d.id = c.id_material
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function cek_data_detail_bisbisan($id, $idcompany){
        return $this->db->query("
            SELECT a.id, a.id_jenis_potong, a.id_material, a.e_material_name, 
            a.n_bisbisan , a.v_lebar_kain_awal, b.n_hilang_lebar, v_lebar_kain_akhir , v_jumlah_roll, 
            b.n_tambah_panjang , n_panjang_bis, v_panjang_bis , b.e_jenis_potong
            from tr_material_bisbisan a 
            inner join tr_jenis_potong b on (a.id_jenis_potong = b.id)
            where a.id_material  = '$id' and a.f_status = 't' and a.id_company = '$idcompany'
        ", FALSE);
    }

    public function cekkode($kode, $idcompany){
        return $this->db->query("SELECT i_material FROM tr_material WHERE i_material ='$kode' AND id_company = '$idcompany'", FALSE);
    }

    public function getkode($ijenisbrg){
         $this->db->select(" 
                                  max(i_material) AS i_material  
                                FROM 
                                  tr_material 
                                WHERE 
                                  i_type_code = '$ijenisbrg'
                                AND
                                  id_company = '".$this->session->userdata('id_company')."'
                                ORDER BY i_material 
                                DESC LIMIT 1
                            ", FALSE);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $kuy   = $query->row();
            $i_material = $kuy->i_material; 
        }else{
            $i_material = '';
        }
        return $i_material;
    }

	public function insert($id_material, $e_remark, $id_company){
        $data = [
            'id_material' => $id_material,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
        ];
        $this->db->insert('tr_material_tekstil', $data);
    }

    public function update($id, $id_material, $e_remark, $id_company){
        $data = [
            'id_material' => $id_material,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
        ];
        $this->db->where('id', $id);
        $this->db->update('tr_material_tekstil', $data);
    }

    public function insert_item($id_material_tekstil, $id_material, $n_persen, $e_remark){
        $data = [
            'id_material_tekstil' => $id_material_tekstil,
            'id_material' => $id_material,
            'n_persen' => $n_persen,
            'e_remark' => $e_remark,
        ];
        $this->db->insert('tr_material_tekstil_item', $data);
    }

    public function delete_item($id)
    {
        $this->db->where('id_material_tekstil', $id);
        $this->db->delete('tr_material_tekstil_item');
    }

    public function get_dataheader(){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
        a.id,
        a.i_material,
        a.e_material_name,
        a.i_satuan_code,
        c.e_satuan_name,
        a.i_type_code,
        b.e_type_name,
        a.i_kode_kelompok,
        e.e_nama_kelompok,
        a.i_kode_group_barang,
        g.e_nama_group_barang,
        a.i_supplier,
        f.e_supplier_name,
        to_char(a.d_entry,'dd-mm-yyyy') AS d_register,
        a.id_company
      FROM
        tr_material a
      JOIN tr_item_type b ON
        a.i_type_code = b.i_type_code AND a.id_company = b.id_company
      JOIN tr_satuan c ON
        a.i_satuan_code = c.i_satuan_code AND a.id_company = c.id_company
      JOIN tr_kelompok_barang e ON
        a.i_kode_kelompok = e.i_kode_kelompok AND a.id_company = e.id_company
      LEFT JOIN tr_supplier f ON
        a.i_supplier = f.i_supplier AND a.id_company = f.id_company
      JOIN tr_group_barang g ON
        a.i_kode_group_barang = g.i_kode_group_barang AND a.id_company = g.id_company
      WHERE
        a.f_status = 't' AND
        a.id_company = '$idcompany'
      order by a.d_entry desc nulls last, a.d_update desc nulls last, a.i_material, a.e_material_name");
    }

    public function get_datadetail($id){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.*,
                c.i_material,
                c.e_material_name,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material_konversi a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code_konversi
                    AND a.id_company = b.id_company)
            LEFT JOIN tr_material c ON
                (c.id = a.id_material)
            WHERE
                a.id_material IN ('$id')
            ORDER BY
                c.i_material, c.e_material_name", FALSE);
    }

    public function get_datamaterial($id){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT
                a.i_material,
                a.e_material_name,
                c.e_operator,
                c.n_faktor,
                initcap(c.e_satuan_name) AS e_satuan_name_konversi,
                c.f_default,
                initcap(b.e_satuan_name) AS e_satuan_name
            FROM
                tr_material a
            INNER JOIN tr_satuan b ON
                (b.i_satuan_code = a.i_satuan_code
                    AND a.id_company = b.id_company)
            LEFT JOIN (SELECT 
                a.id_material,
                a.e_operator,
                a.n_faktor,
                a.i_satuan_code_konversi,
                a.f_default,
                b.e_satuan_name 
                FROM tr_material_konversi a
                LEFT JOIN tr_satuan b 
                ON (a.i_satuan_code_konversi = i_satuan_code)) C 
            ON (c.id_material = a.id)
            WHERE
                a.id IN ('$id')
                AND c.e_operator IS NOT NULL
            ORDER BY
                a.i_material, a.e_material_name", FALSE);
    }


    public function get_material_benang($q, $id_company)
    {
        //TODO ganti @var $not_kode_kelompok agar lebih dinamis, KTGG01 = grey
        $kode_kelompok = 'KTGG01'; 

        $sql = <<<SQL
                SELECT a.* 
                FROM tr_material a
                WHERE a.f_status = 't' AND i_kode_group_barang = 'GRB0008'
                    AND a.i_kode_kelompok != '$kode_kelompok'
                    AND a.id_company = '$id_company'
                    AND (a.i_material ILIKE '%$q%' OR a.e_material_name ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function insert_grey($id_material_grey, $id_material_benang, $n_persen, $e_remark, $id_company)
    {
        $data = [
            'id_material_grey' => $id_material_grey,
            'id_material_benang' => $id_material_benang,
            'n_persen' => $n_persen,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
        ];

        $this->db->insert('tr_material_grey', $data);
    }

    public function get_material($q, $id_company, $id_material=null)
    {
        $group_tekstil = 'GRB0008';
        $kelompok_grey = 'KTGG01';

        $where_and = "AND i_kode_kelompok = '$kelompok_grey'";
        if ($id_material != null) {
            $where_and = " AND i_kode_kelompok != '$kelompok_grey'";
        }

        $sql = <<<SQL
            SELECT * FROM tr_material WHERE id_company = '$id_company' AND i_kode_group_barang = '$group_tekstil'
                AND (i_material ILIKE '%$q%' OR e_material_name ILIKE '%$q%') $where_and;
        SQL;

        return $this->db->query($sql);
    }

    public function is_exist($id_material, $id_company)
    {
        $sql = <<<SQL
            SELECT * FROM tr_material_tekstil WHERE id_material = '$id_material' AND id_company = '$id_company'
        SQL;

        $query = $this->db->query($sql);

        return $query->num_rows() >= 1;
    }

}
/* End of file Mmaster.php */