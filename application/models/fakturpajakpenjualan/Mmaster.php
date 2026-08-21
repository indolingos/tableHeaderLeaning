<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model{
    
    public function bagian(){
        $this->db->select('a.id, a.i_bagian, e_bagian_name');
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    public function get_all_seri_pajak($id_company)
    {
      $sql = <<<SQL
        /* SELECT a.*, COALESCE (terpakai,0) AS terpakai, c.jumlah, c.jumlah - COALESCE (terpakai,0) AS sisa
        FROM tr_seri_pajak a
        LEFT JOIN (
          SELECT REPLACE (substring(i_pajak,0,15),'.','') AS i_pajak, count(i_pajak) AS terpakai FROM tm_nota_penjualan WHERE id_company = '$id_company' AND i_pajak NOTNULL
          GROUP BY 1
        ) b ON (b.i_pajak = REPLACE(a.e_kode_awal||a.n_year||substring(LPAD(a.n_urut_awal::TEXT, 8, '0')::varchar,0,4),'.','')),
        LATERAL (SELECT (n_urut_akhir - n_urut_awal + 1) AS jumlah) c
        WHERE a.id_company = '$id_company'
        ORDER BY a.id */
        SELECT a.*,c.jumlah, count(i_pajak) AS terpakai, c.jumlah - count(i_pajak) AS sisa
        FROM tr_seri_pajak a
        LEFT JOIN (
          SELECT i_pajak 
          FROM tm_nota_penjualan WHERE id_company = '$id_company' AND i_pajak NOTNULL
        ) b ON (b.i_pajak BETWEEN 
          e_kode_awal||n_year||LPAD(n_urut_awal::TEXT, 8, '0')
          AND 
          e_kode_awal||n_year||LPAD((n_urut_akhir + 1)::TEXT, 8, '0')
          ),
        LATERAL (SELECT (n_urut_akhir - n_urut_awal + 1) AS jumlah) c
        WHERE a.id_company = '$id_company'
        GROUP BY 1,c.jumlah
        ORDER BY a.id;
      SQL;

      return $this->db->query($sql);
    }

    public function get_seri_pajak($id)
    {
      $sql = "SELECT * FROM tr_seri_pajak WHERE id = '$id'";
      return $this->db->query($sql);
    }


    public function insert_seri_pajak($idcompany, $e_kode_awal, $n_urut_awal, $n_urut_akhir, $n_tahun)
    {
        $this->db->query("UPDATE tr_seri_pajak SET f_current = FALSE WHERE id_company = '$idcompany' ");
        $data = [
          'id_company' => $idcompany,
          'e_kode_awal' => $e_kode_awal,
          'n_urut_awal' => $n_urut_awal,
          'n_urut_akhir' => $n_urut_akhir,
          'n_year' => $n_tahun,
          'f_current' => 't'
        ];
        return $this->db->insert('tr_seri_pajak', $data);
    }

    public function update_seri_pajak($id, $idcompany, $e_kode_awal, $n_urut_awal, $n_urut_akhir, $n_tahun)
    {
        $data = [
          'id_company' => $idcompany,
          'e_kode_awal' => $e_kode_awal,
          'n_urut_awal' => $n_urut_awal,
          'n_urut_akhir' => $n_urut_akhir,
          'n_year' => $n_tahun,
        ];
        $this->db->where('id', $id);
        return $this->db->update('tr_seri_pajak', $data);
    }

    // public function generate_faktur_komersial($id_company=null)
    // {
    //     /** result format FK-2402-04857, FK-2403-05394 */
    //     if ($id_company == null) {
    //       $id_company = $this->session->userdata('id_company');
    //     }
        
    //     $prefix = 'FK';
    //     $periode = date('Y');
    //     $sequence = 0;

    //     $sql = <<<SQL
    //         SELECT max(SPLIT_PART(i_faktur_komersial, '-', 3))::INT AS max
    //         FROM tm_nota a
    //         AND id_company = '$id_company'
    //         AND to_char(d_document, 'YYYY') = '$periode'
    //         AND i_status <> '5'
    //     SQL;

    //     $query = $this->db->query($sql);
    //     $max = $query->row()->max;
    //     if ($max != null) {
    //       $sequence = $max;
    //     }

    //     $sequence = sprintf('%05d', $sequence);

    //     return "$prefix-$periode-$sequence";
    // }



}
/* End of file Mmaster.php */