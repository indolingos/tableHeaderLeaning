<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

  public $idcompany;
  //public $i_menu = '2090609';

  function __construct(){
      parent::__construct();
      $this->idcompany = $this->session->id_company;
  }

  function data($i_menu, $folder, $dfrom, $dto){
      if ($dfrom!='' && $dto!='') {
          $dfrom = date('Y-m-d', strtotime($dfrom));
          $dto   = date('Y-m-d', strtotime($dto));
          $and   = "AND d_document BETWEEN '$dfrom' AND '$dto'";
      }else{
          $and   = "";
      }

      $datatables = new Datatables(new CodeigniterAdapter);
      $sql = <<<SQL
        SELECT
          t.id, t.i_document, to_char(t.d_document, 'DD-MM-YYYY') d_document, c.i_product_base||' - '||c.e_product_basename e_product_basename, d.e_color_name, e.e_size_name, f.e_marker_name,
          t.v_price,
          CASE WHEN rn = 1 THEN 'new' ELSE 'old' END AS status,
          tt.count_harga_kosong AS status_harga,
          t.d_entry
        FROM (
            SELECT *, ROW_NUMBER() OVER (PARTITION BY id_product_wip, id_marker ORDER BY d_entry DESC) AS rn
            FROM tr_hpp_redaksi
            WHERE id_company = $this->id_company
        ) t
        INNER JOIN tr_product_wip b ON b.id = t.id_product_wip
        INNER JOIN tr_product_base c ON c.id = b.id_product_base
        INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
        INNER JOIN tr_size e ON e.id = c.id_size
        INNER JOIN tr_marker f ON f.id = t.id_marker
        LEFT JOIN (
            SELECT a.id, count(b.id_document) AS count_harga_kosong
            FROM tr_hpp_redaksi a
            INNER JOIN tr_hpp_redaksi_item b ON b.id_document = a.id
            WHERE id_company = $this->id_company AND b.v_price::NUMERIC <= 0 
            GROUP BY 1 ORDER BY 1 DESC
        ) tt ON tt.id = t.id
        WHERE b.id_company = $this->id_company $and
        ORDER BY i_product_base, id_marker, d_entry DESC
      SQL;

      $datatables->query($sql);

      $datatables->edit('v_price', function($data) {
        return formatRoundOrInt($data['v_price'], 2) ?? 0;
      });

      $datatables->edit('e_marker_name', function($data) {
        $color = 'danger';
        if (strtolower($data['status']) == 'new') { 
          $color = 'info';
        }
        $html = <<<HTML
          <span class="label label-default text-$color font-weight-bold"><b>{$data['e_marker_name']}</b></span>
        HTML;

        return $html;
      });

      $datatables->edit('status', function($data) {
        $color = 'dark';
        if (strtolower($data['status']) == 'new') { 
          $color = 'success';
        }
        $html = <<<HTML
          <span class="label label-default text-$color font-weight-bold"><b>{$data['status']}</b></span>
        HTML;

        return $html;
      });

      $datatables->edit('status_harga', function($data) {
        if ($data['status_harga'] > 0) {
            $status = 'Harga Kosong : (' . $data['status_harga'] . ')';
            $warna  = 'inverse';
            return '<div class="text-center"><span class="label label-' . $warna . ' label-rouded">' . $status . '</span></div>';
        }
      });

      $datatables->edit('d_entry', function($data) {        
        return date('d-m-Y H:i:s', strtotime($data['d_entry']));
      });
      
      $datatables->add('action', function ($data) use($i_menu, $folder, $dfrom, $dto) {
          $id = $data['id'];

          $action = '';
          if(check_role($i_menu, 11)){
              $action .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye '></i></a>&nbsp;&nbsp;&nbsp;";
              
              $action .= "<a href=\"" . base_url($folder . '/cform/export_excel/' . $id . '/' . $dfrom . '/' . $dto) . "\" title='Export'><i class='ti-download text-success fa-lg mr-3'></i></a>";
          }
          
        return $action;
      });
      
      return $datatables->generate();
  }

  public function get_data_header($id)
  {
    $sql = <<<SQL
      SELECT a.*, c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, f.e_marker_name
      FROM tr_hpp_redaksi a
      INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
      INNER JOIN tr_product_base c ON c.id = b.id_product_base
      INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company
      INNER JOIN tr_size e ON e.id = c.id_size
      INNER JOIN tr_marker f ON f.id = a.id_marker
      WHERE a.id = $id
    SQL;
    
    return $this->db->query($sql);
  }

  public function get_data_item($id)
  {
    $sql = <<<SQL
      SELECT a.*, b.i_material, b.e_material_name, b.i_kode_group_barang, c.e_satuan_name
      FROM tr_hpp_redaksi_item a
      INNER JOIN tr_material b ON b.id = a.id_material
      INNER JOIN tr_satuan c ON c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company
      WHERE a.id_document = $id
    SQL;
    
    return $this->db->query($sql);
  }

  public function export_excel_rekap($id_product_wip=null)
  {
      $where_and = '';
      if ($id_product_wip != null) {
          /*@params array $id_product_wip */
          $id_product_wip = join(',', $id_product_wip);
          $where_and = " AND t.id_product_wip IN ($id_product_wip)";
      }


      $sql = <<<SQL
          SELECT
            t.id, t.i_document, to_char(t.d_document, 'DD-MM-YYYY') d_document, 
            c.i_product_base, c.e_product_basename, d.e_color_name, e.e_size_name, f.e_marker_name,
            t.v_price,
            CASE WHEN rn = 1 THEN 'new' ELSE 'old' END AS status,
            tt.count_harga_kosong AS status_harga,
            t.d_entry
          FROM (
              SELECT *, ROW_NUMBER() OVER (PARTITION BY id_product_wip, id_marker ORDER BY d_entry DESC) AS rn
              FROM tr_hpp_redaksi
          ) t
          INNER JOIN tr_product_wip b ON b.id = t.id_product_wip
          INNER JOIN tr_product_base c ON c.id = b.id_product_base
          INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
          INNER JOIN tr_size e ON e.id = c.id_size
          INNER JOIN tr_marker f ON f.id = t.id_marker
          LEFT JOIN (
              SELECT a.id, count(b.id_document) AS count_harga_kosong
              FROM tr_hpp_redaksi a
              INNER JOIN tr_hpp_redaksi_item b ON b.id_document = a.id
              WHERE id_company = $this->id_company AND b.v_price::NUMERIC <= 0 
              GROUP BY 1 ORDER BY 1 DESC
          ) tt ON tt.id = t.id
          WHERE b.id_company = $this->id_company $where_and
          ORDER BY i_product_base, id_marker, d_entry DESC
      SQL;
      
      return $this->db->query($sql);
  }

  public function get_list_product_wip($q='')
  {
      $sql = <<<SQL
          WITH CTE AS (
              SELECT
                t.id_product_wip, t.i_document, to_char(t.d_document, 'DD-MM-YYYY') d_document, 
                c.i_product_base,
                c.e_product_basename, d.e_color_name, e.e_size_name, f.e_marker_name,
                t.v_price,
                CASE WHEN rn = 1 THEN 'new' ELSE 'old' END AS status,
                t.d_entry, t.id
              FROM (
                  SELECT *, ROW_NUMBER() OVER (PARTITION BY id_product_wip, id_marker ORDER BY d_entry DESC) AS rn
                  FROM tr_hpp_redaksi
              ) t
              INNER JOIN tr_product_wip b ON b.id = t.id_product_wip
              INNER JOIN tr_product_base c ON c.id = b.id_product_base
              INNER JOIN tr_color d ON d.i_color = c.i_color AND d.id_company = c.id_company 
              INNER JOIN tr_size e ON e.id = c.id_size
              INNER JOIN tr_marker f ON f.id = t.id_marker
              WHERE b.id_company = $this->id_company
              ORDER BY i_product_base, id_marker, d_entry DESC
            )
            SELECT
              i_product_base, e_color_name, e_size_name, e_marker_name, string_agg(id::text, ',') AS id
            FROM CTE
            WHERE (
                i_product_base ILIKE '%$q%' OR 
                e_product_basename ILIKE '%$q%' OR
                e_color_name ILIKE '%$q%' OR
                e_marker_name ILIKE '%$q%'
            )
            GROUP BY 1,2,3,4
      SQL;
      
      return $this->db->query($sql);
  }

  public function get_list_product_marker($q='', $id_product_wip='')
  {
    $where_and = '';
    if ($id_product_wip != '') {
      $where_and = "AND id_product_wip IN ($id_product_wip)";
    }
      $sql = <<<SQL
        SELECT DISTINCT id_marker, e_marker_name
        FROM tr_hpp_redaksi a
        INNER JOIN tr_marker b on b.id = a.id_marker
        WHERE e_marker_name ILIKE '%$q%' $where_and
      SQL;
      
      return $this->db->query($sql);
  }

  public function get_list_export_excel_rekap_detail($id_product_wip, $id_marker, $status='all')
  {
      $subsql = <<<SQL
          SELECT
            t.id, t.i_document, t.id_product_wip, t.id_marker,
            CASE WHEN rn = 1 THEN 'new' ELSE 'old' END AS status, 
            t.d_entry
          FROM (
              SELECT *, ROW_NUMBER() OVER (PARTITION BY id_product_wip, id_marker ORDER BY d_entry DESC) AS rn
              FROM tr_hpp_redaksi
              WHERE id_product_wip IN ($id_product_wip) AND id_marker IN ($id_marker)
          ) t
      SQL;

      $where_and = 'TRUE';
      if ($status == 'new') {
          $where_and = "status='new'";
      }

      if ($status == 'old') {
          $where_and = "status='old'";
      }

      $sql = <<<SQL
          SELECT id_product_wip, jsonb_agg(id) array_id
          FROM (
              SELECT * 
              FROM ($subsql) a 
              WHERE $where_and
              ORDER BY a.id_product_wip, id_marker, d_entry DESC
          ) a
          GROUP BY 1
      SQL;
      
      return $this->db->query($sql);
  }

  public function get_list_export_excel_rekap_detail_2($id_product_hpp, $status='all')
  {
      $subsql = <<<SQL
          SELECT
            t.id, t.i_document, t.id_product_wip, t.id_marker,
            CASE WHEN rn = 1 THEN 'new' ELSE 'old' END AS status, 
            t.d_entry
          FROM (
              SELECT *, ROW_NUMBER() OVER (PARTITION BY id_product_wip, id_marker ORDER BY d_entry DESC) AS rn
              FROM tr_hpp_redaksi
              WHERE id IN ($id_product_hpp)
          ) t
      SQL;

      $where_and = 'TRUE';
      if ($status == 'new') {
          $where_and = "status='new'";
      }

      if ($status == 'old') {
          $where_and = "status='old'";
      }

      $sql = <<<SQL
          SELECT id_product_wip, jsonb_agg(id) array_id
          FROM (
              SELECT * 
              FROM ($subsql) a 
              WHERE $where_and
              ORDER BY a.id_product_wip, id_marker, d_entry DESC
          ) a
          GROUP BY 1
      SQL;
      
      return $this->db->query($sql);
  }

  public function get_detail_price($id)
  {
    $sql = <<<SQL
      SELECT * FROM tr_hpp_redaksi_item WHERE id = $id
    SQL;
    
    return $this->db->query($sql);
  }

  public function get_material($id_material)
  {
    $sql = <<<SQL
      SELECT a.*, to_char(a.d_entry,'dd-mm-yyyy') AS d_register, b.e_satuan_name, c.e_type_name, d.e_nama_kelompok, e.e_nama_group_barang, f.e_supplier_name 
      FROM tr_material a
      INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
      INNER JOIN tr_item_type c ON c.i_type_code = a.i_type_code AND c.id_company = a.id_company
      INNER JOIN tr_kelompok_barang d ON d.i_kode_kelompok = a.i_kode_kelompok AND d.id_company = a.id_company
      INNER JOIN tr_group_barang e ON e.i_kode_group_barang = a.i_kode_group_barang AND e.id_company = a.id_company
      LEFT JOIN tr_supplier f ON f.i_supplier = a.i_supplier AND f.id_company = a.id_company
      WHERE a.id = $id_material
    SQL;
    
    return $this->db->query($sql);
  }

  public function get_material_konversi($id_material)
  {
    $sql = <<<SQL
      SELECT a.*, c.e_satuan_name 
      FROM tr_material_konversi a
      INNER JOIN tr_material b ON b.id = a.id_material AND b.id_company = a.id_company
      INNER JOIN tr_satuan c ON c.i_satuan_code = a.i_satuan_code_konversi AND c.id_company = a.id_company
      WHERE a.id_material = $id_material
    SQL;
    
    return $this->db->query($sql);
  }

  public function get_harga_supplier($id)
  {
    $sql = <<<SQL
      SELECT a.*, c.e_satuan_name, b.e_supplier_name, d.i_material, d.e_material_name, 
        to_char(a.d_berlaku, 'dd-MM-YYYY') AS d_berlaku_formatted,
        COALESCE(a.d_akhir::text, '') AS d_akhir_formatted,
        e.e_operator, e.n_faktor
      FROM tr_supplier_materialprice a
      INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND b.id_company = a.id_company
      INNER JOIN tr_satuan c ON c.i_satuan_code = a.i_satuan_konversi AND c.id_company = a.id_company
      INNER JOIN tr_material d ON d.i_material = a.i_material AND d.id_company = a.id_company
      INNER JOIN tr_material_konversi e ON e.id_material = d.id AND e.i_satuan_code_konversi = a.i_satuan_konversi
      WHERE a.id = $id
    SQL;
    
    return $this->db->query($sql);
  }

  public function get_btb($id, $id_material)
  {
    $sql = <<<SQL
        SELECT a.*, to_char(a.d_btb, 'dd-MM-YYYY') AS d_btb_formatted,
          b.e_bagian_name, c.e_supplier_name,
          ab.i_op, to_char(ab.d_op, 'dd-MM-YYYY') AS d_op_formatted,
          ac.i_pp, aa.*,
          e.e_material_name, f.e_satuan_name, f2.e_satuan_name AS e_satuan_name_master,
          COALESCE(aa.v_price, aba.v_price_default) AS v_price_op
        FROM tm_btb a 
        INNER JOIN tm_btb_item aa ON aa.id_btb = a.id
        LEFT JOIN tm_opbb ab ON ab.id = aa.id_op
        LEFT JOIN tm_opbb_item aba ON aba.id_op = ab.id AND aba.i_material = aa.i_material
        LEFT JOIN tm_pp ac ON ac.id = aa.id_pp
        INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
        INNER JOIN tr_supplier c ON c.i_supplier = a.i_supplier AND c.id_company = a.id_company
        INNER JOIN tr_material e ON e.i_material = aa.i_material AND e.id_company = aa.id_company
        INNER JOIN tr_satuan f ON f.i_satuan_code = aa.i_satuan_code AND f.id_company = a.id_company
        INNER JOIN tr_satuan f2 ON f2.i_satuan_code = e.i_satuan_code AND f2.id_company = e.id_company
        WHERE a.id = $id AND e.id = $id_material
    SQL;
    
    return $this->db->query($sql);
  }

  

}
/* End of file Mmaster.php */