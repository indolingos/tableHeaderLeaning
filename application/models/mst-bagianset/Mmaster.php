<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {
    public function bagian($cari)
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */

        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				LEFT JOIN tr_type c on (a.i_type = c.i_type)
				LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.e_bagian_name ilike '%$cari%' and c.i_type in ('04', '12', '23')
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }
    public function cek_kode_zona($ikodezona)
    {
        $sql = <<<SQL
            SELECT 
                i_zona,
                alphabet_part,
                numeric_part
            from tr_bagian_zona a,
            lateral (select (regexp_matches(i_zona, '^[A-Za-z]+'))[1] as alphabet_part, (regexp_matches(i_zona, '[0-9]+$'))[1]::numeric as numeric_part) b
            where id_company = $this->company and b.alphabet_part = '$ikodezona'
            order by 3 desc
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return ($res->num_rows() > 0) ? $res->row()->numeric_part : 0;
    }
    public function cek_kode_lorong($ikodelorong)
    {
        $sql = <<<SQL
            SELECT 
                i_lorong,
                alphabet_part,
                numeric_part
            from tr_bagian_lorong a,
            lateral (select (regexp_matches(i_lorong, '^[A-Za-z]+'))[1] as alphabet_part, (regexp_matches(i_lorong, '[0-9]+$'))[1]::numeric as numeric_part) b
            where id_company = $this->company and b.alphabet_part = '$ikodelorong'
            order by 3 desc
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return ($res->num_rows() > 0) ? $res->row()->numeric_part : 0;
    }
    public function cek_kode_rak($ikoderak)
    {
        $sql = <<<SQL
            SELECT 
                i_rak,
                alphabet_part,
                numeric_part
            from tr_bagian_rak a,
            lateral (select (regexp_matches(i_rak, '^[A-Za-z]+'))[1] as alphabet_part, (regexp_matches(i_rak, '[0-9]+$'))[1]::numeric as numeric_part) b
            where id_company = $this->company and b.alphabet_part = '$ikoderak'
            order by 3 desc
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return ($res->num_rows() > 0) ? $res->row()->numeric_part : 0;
    }
    public function cek_kode_tingkat_rak($ikodetingkatrak)
    {
        $sql = <<<SQL
            SELECT 
                i_tingkat_rak,
                alphabet_part,
                numeric_part
            from tr_bagian_tingkat_rak a,
            lateral (select (regexp_matches(i_tingkat_rak, '^[A-Za-z]+'))[1] as alphabet_part, (regexp_matches(i_tingkat_rak, '[0-9]+$'))[1]::numeric as numeric_part) b
            where id_company = $this->company and b.alphabet_part = '$ikodetingkatrak'
            order by 3 desc
            limit 1
        SQL;
        $res = $this->db->query($sql);
        return ($res->num_rows() > 0) ? $res->row()->numeric_part : 0;
    }
    public function insertzona($ikode,$enama,$ibagian){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_bagian'      => $ibagian,
            'i_zona'      => $ikode,
            'e_zona_name' => $enama,
            'id_company'    => $idcompany,
        );
        $this->db->insert('tr_bagian_zona', $data);
        return $this->db->insert_id();
    }
    public function insertlorong($ikode,$enama,$izona){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_zona'      => $izona,
            'i_lorong'      => $ikode,
            'e_lorong_name' => $enama,
            'id_company'    => $idcompany,
        );
        $this->db->insert('tr_bagian_lorong', $data);
        return $this->db->insert_id();
    }
    public function insertrak($ikode,$enama,$ilorong){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_lorong'      => $ilorong,
            'i_rak'      => $ikode,
            'e_rak_name' => $enama,
            'id_company'    => $idcompany,
        );
        $this->db->insert('tr_bagian_rak', $data);
        return $this->db->insert_id();
    }
    public function inserttingkatrak($ikode,$enama,$irak){
        $idcompany  = $this->session->userdata('id_company');

        $data = array(
            'id_rak'      => $irak,
            'i_tingkat_rak'      => $ikode,
            'e_tingkat_rak_name' => $enama,
            'id_company'    => $idcompany,
        );
        $this->db->insert('tr_bagian_tingkat_rak', $data);
        return $this->db->insert_id();
    }
    public function ceknamazona($kode){
        $this->db->select('*');
        $this->db->from('tr_bagian_zona a');
        $this->db->join('tr_bagian b', 'b.id = a.id_bagian');
        $this->db->where('e_zona_name', $kode);
        $this->db->where('a.id_company', $this->session->userdata("id_company"));
        $this->db->order_by('e_zona_name');
        return $this->db->get();
    }
}

/* End of file Mmaster.php */