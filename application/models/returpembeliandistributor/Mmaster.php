<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    protected $table_header = 'tm_retur_pembelian_distributor';
    protected $table_item = 'tm_retur_pembelian_distributor_item';
    

    function data($i_menu,$folder,$dfrom,$dto){
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom!='' && $dto!='') {
              $dfrom = date('Y-m-d', strtotime($dfrom));
              $dto   = date('Y-m-d', strtotime($dto));
              $where = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        }else{
                $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);
          
        $cek = $this->db->query(
            "SELECT
                i_bagian
            FROM
                $this->table_header a
            WHERE
                i_status <> '5'
                AND id_company = '".$this->session->userdata('id_company')."'
                $where
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '".$this->session->userdata('i_departement')."'
                        AND id_company = '".$this->session->userdata('id_company')."'
                        AND username = '".$this->session->userdata('username')."')
            ", FALSE);
            if ($this->session->userdata('i_departement')=='1') {
                $bagian = "";
            }else{
                if ($cek->num_rows() == 1) {                
                    $i_bagian = $cek->row()->i_bagian;
                    $bagian = "AND a.i_bagian = '$i_bagian' ";
                }else{
                    $bagian = "AND a.i_bagian IN (SELECT
                            i_bagian
                        FROM
                            tr_departement_cover
                        WHERE
                            i_departement = '".$this->session->userdata('i_departement')."'
                            AND id_company = '".$this->session->userdata('id_company')."'
                            AND username = '".$this->session->userdata('username')."')";
                }
            }
        
        $sql = <<<SQL
            SELECT 
                id, e_bagian, d_document, i_document, d_document_ref, i_document_ref, e_supplier, i_status, e_status_name,
                label_color, i_level, e_level_name, id_closing
            FROM (
                    SELECT DISTINCT
                        a.id,
                        CONCAT(a.i_bagian, ' - ', b.e_bagian_name) e_bagian,
                        to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                        a.i_document,
                        to_char(aa.d_document, 'dd-mm-yyyy') AS d_document_ref,
                        aa.i_document AS i_document_ref,
                        CONCAT(bc.i_supplier, ' - ', bc.e_supplier_name) e_supplier,
                        a.i_status,
                        c.e_status_name,
                        c.label_color,
                        f.i_level,
                        l.e_level_name,
                        k.id_closing
                    FROM $this->table_header a 
                    INNER JOIN tm_faktur_pembelian_barang_jadi aa ON aa.id = a.id_document_ref
                    INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    INNER JOIN tr_supplier bc ON bc.id = a.id_supplier
                    INNER JOIN public.company bb ON bb.id = b.id_company
                    LEFT JOIN tr_status_document c ON a.i_status = c.i_status
                    INNER JOIN tr_departement_cover e ON e.i_bagian = a.i_bagian AND a.id_company = e.id_company
                    LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                    LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                    LEFT JOIN public.tm_menu g ON g.i_menu = '$i_menu'
                    LEFT JOIN (
                        SELECT b.id_closing, id_closing_transaction,
                            a.i_periode, b.f_open_closing
                        FROM tm_closing a
                        INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                        WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                    ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
                    WHERE a.id_company = '$idcompany' AND a.i_status <> '5'
                    $where $bagian
            ) x
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, d_document DESC, id DESC
        SQL;

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name']. ' '. $data['e_level_name']  ;
            }
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        });

        $datatables->add('action', function ($data) use ($dfrom, $dto, $i_menu, $folder) {
            $id = trim($data['id']);
            $i_status = trim($data['i_status']);
            $i_level = $data['i_level'];
            $id_closing = $data['id_closing'];
            
            $data = '';
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }  
    
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->i_level || $this->i_level == 1) ) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 5)) {
                    if ($i_status != '5' && $i_status != '1' && $i_status != '9' && $i_status != '3') {
                        $data .= "<a href=\"#\" title='Print Retur Pembelian' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
            }
                     
            return $data;
        });
      
        $datatables->hide('label_color');
        $datatables->hide('i_status');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function estatus($istatus){
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status',$istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus=='3' || $istatus== '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM $this->table_header a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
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
            	$this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6'){
            	if ($awal->i_approve_urutan + 1 > $awal->n_urut ) {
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

    public function changestatus_20211213($id,$istatus){
        if ($istatus=='6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        }else{
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function bagian(){
        $sql = <<<SQL
            SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement
            FROM tr_bagian a
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' 
                AND b.i_departement = '$this->i_departement' 
                AND username = '$this->username' 
                AND a.id_company = '$this->id_company'
                AND c.i_type IN ('$this->TIPE_GUDANG_JADI')
            ORDER BY 4, 3 ASC NULLS LAST
        SQL;

        return $this->db->query($sql, false);
    }

    public function bagian_cari($cari)
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' AND lower(a.e_bagian_name) ILIKE lower('%$cari%')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode,$ibagian){
        $this->db->select('i_document');
        $this->db->from($this->table_header);
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /**
     * @param $date format dd-mm-yyyy
     */
    public function generate_nomor_dokumen($date, $i_bagian) 
    {
        $prefix = $this->KODE_DOKUMEN;

        /** reformat tanggal */
        $date = date('Y-m-d', strtotime($date));
        $e_periode = date('Y-m', strtotime($date));
        $where_tanggal = " AND to_char(a.d_document, 'yyyy-mm') = '$e_periode'";
        $ym = date('ym', strtotime($date));
        $y = date('Y', strtotime($date));
        if($ym >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $ym, $y, $i_bagian);
        }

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
        
        /** kode lokasi */
        $sql = <<<SQL
            SELECT b.e_kode_lokasi 
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type 
            WHERE i_bagian = '$i_bagian' AND id_company = '$this->id_company'
        SQL;
        
        $query = $this->db->query($sql);
        $kode_lokasi = $query->row()->e_kode_lokasi;

        $generated = "$prefix-$kode_lokasi-$ym-$max";

        return $generated;
    }

    

    public function runningid(){
        $this->db->select('max(id) AS id');
        $this->db->from($this->table_header);
        return $this->db->get()->row()->id+1;
    }

    public function bagian_tujuan($id_company, $q)
    {           
        $sql = <<<SQL
            SELECT b.name, a.id, a.i_bagian, a.e_bagian_name, a.i_type
            FROM tr_bagian a
            INNER JOIN public.company b ON b.id = a.id_company 
            WHERE a.i_type IN ('$this->TIPE_GUDANG_BAHAN_BAKU') 
                AND b.f_status = 't'
                AND (b.name ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                AND a.id_company = $id_company
        SQL;
                // ORDER BY 
                //     CASE WHEN b.id = $id_company THEN 0
                //         ELSE 1
                //     END,
                //     a.e_bagian_name ASC

        return $this->db->query($sql);
    }

    public function dataproduct($cari){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM tr_product_base a
                                    INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE a.id_company = '$idcompany' AND a.f_hidden = 'f'
                                    AND (upper(a.i_product_base) LIKE '%$cari%'
                                        OR upper(a.e_product_basename) LIKE '%$cari%') ", FALSE);
    }

    public function data_material($i_bagian, $cari=''){
        $id_company  = $this->session->userdata('id_company');
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        $periode = date('Ym');

        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_material,
                                        a.e_material_name,
                                        a.i_satuan_code,
                                        b.e_satuan_name,
                                        COALESCE(x.n_saldo_akhir, 0) n_saldo_akhir
                                    FROM tr_material a
                                    INNER JOIN tr_satuan b ON b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company
                                    LEFT JOIN f_mutasi_grey(
                                            $id_company, '$periode', '9999-01-01', '9999-01-31', '$d_from', '$d_to', '$i_bagian'
                                        ) x ON x.id_material = a.id
                                    WHERE a.id_company = '$id_company' AND a.i_kode_group_barang = 'GRB0008' AND a.f_bahan_mentah = 'f'
                                    AND (upper(a.i_material) LIKE '%$cari%' OR upper(a.e_material_name) LIKE '%$cari%') ", FALSE);
    }

    public function alasanrepair($cari=''){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT  
                id,
                e_alasan_name,
                e_group, e_remark
            FROM
                tr_alasan_retur_repair where f_status = true and e_alasan_name ilike '%$cari%'", FALSE);
    }

    public function getproduct($eproduct){
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("            
                                    SELECT 
                                        a.id as id_product, 
                                        a.i_product_base,
                                        a.e_product_basename,
                                        b.id as id_color,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM
                                        tr_product_base a
                                    INNER JOIN tr_color b ON
                                        (b.i_color = a.i_color AND a.id_company = b.id_company)
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE
                                        a.id_company = '$idcompany'
                                    AND 
                                        a.id = '$eproduct'
        ", FALSE);
    }

    public function getstok($idproduct,$ibagian){
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d',strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                /* CASE
                 WHEN c.saldo_akhir IS NULL THEN 0 
                 WHEN c.saldo_akhir < 0 THEN 0 ELSE c.saldo_akhir
                END AS saldo_akhir, */
                CASE
                 WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) IS NULL THEN 0 
                 WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) < 0 THEN 0 ELSE (c.n_saldo_akhir_repair + c.n_saldo_akhir)
                END AS saldo_akhir
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
                LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                (c.id_product_base = a.id AND c.id_company = '$idcompany')
            WHERE
                a.id = '$idproduct'
                AND a.id_company = '$idcompany'
                AND a.f_status = 't'
                AND b.f_status = 't'
            ORDER BY
                a.id ASC
        ", FALSE);
    }
      
    public function insert_header($id_company, $i_document, $d_document, $i_bagian, $id_supplier, $id_document_ref, $e_remark)
    {
        $data = [
            'id_company' => $id_company, 
            'i_document' => $i_document, 
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_supplier' => $id_supplier,
            'id_document_ref' => $id_document_ref,
            'e_remark' => $e_remark
        ];
        
        $this->db->insert($this->table_header, $data);
    }

    public function insert_detail($id_document, $id_product_base, $n_quantity, $e_remark)
    {
        $data = [
            'id_document' => $id_document,
            'id_product_base' => $id_product_base,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark
        ];
    	$this->db->insert($this->table_item, $data);
    } 
    
    public function update_header($id, $id_company, $i_document, $d_document, $i_bagian, $id_supplier, $id_document_ref, $e_remark)
    {
        $data = [
            'id_company' => $id_company, 
            'i_document' => $i_document, 
            'd_document' => $d_document,
            'i_bagian' => $i_bagian,
            'id_supplier' => $id_supplier,
            'id_document_ref' => $id_document_ref,
            'e_remark' => $e_remark,
            'd_update' => 'NOW()'
        ];
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function get_header($id){
        $sql = <<<SQL
            SELECT DISTINCT 
                a.*,                
                b.e_bagian_name,
                c.i_supplier, c.e_supplier_name,
                d.i_document AS i_document_ref,
                d.d_document AS d_document_ref,
                f.i_document AS i_document_btb,
                f.d_document AS d_document_btb
            FROM $this->table_header a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN tr_supplier c ON c.id = a.id_supplier
            INNER JOIN tm_faktur_pembelian_barang_jadi d ON d.id = a.id_document_ref
            INNER JOIN tm_faktur_pembelian_barang_jadi_item e ON e.id_document = d.id
            INNER JOIN tm_btb_distributor f ON f.id = e.id_btb_distributor
            WHERE a.id = '$id' 
        SQL;
        
        return $this->db->query($sql, FALSE);
    }

    public function get_detail($id)
    {
        $sql = <<<SQL
            SELECT
                a.*, b.i_product_base, b.e_product_basename, c.e_color_name, d.e_size_name, ac.v_price_manual, ac.n_quantity AS n_quantity_ref
            FROM $this->table_item a
            INNER JOIN $this->table_header aa ON aa.id = a.id_document
            INNER JOIN tm_faktur_pembelian_barang_jadi ab ON ab.id = aa.id_document_ref
            INNER JOIN tm_faktur_pembelian_barang_jadi_item ac ON ac.id_document = ab.id 
                AND ac.id_product = a.id_product_base
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
            LEFT JOIN tr_size d ON d.id = b.id_size
            WHERE a.id_document = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function cek_datadetail($id, $idcompany, $ibagian){
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d',strtotime("-1 days"));
        $periode = date('Ym');
        return $this->db->query(
            "SELECT
                a.id_document,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                c.id as id_color,
                c.i_color,
                c.e_color_name,
                coalesce(f.saldo_akhir,0) saldo_akhir,
                a.n_quantity as n_quantity_product,
                a.e_remark,
                a.id_alasan_retur_repair,
                e.e_alasan_name,
                s.e_remark AS e_size_remark
            FROM
                $this->table_item a  
                JOIN $this->table_header d ON a.id_document = d.id 
                JOIN tr_product_base b ON a.id_product = b.id AND d.id_company = b.id_company 
                JOIN tr_color c ON b.i_color = c.i_color AND d.id_company = c.id_company 
                LEFT JOIN tr_alasan_retur_repair e ON e.id = a.id_alasan_retur_repair
                JOIN (
                    SELECT DISTINCT  a.id,
                        CASE
                        WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) IS NULL THEN 0 
                        WHEN (c.n_saldo_akhir_repair + c.n_saldo_akhir) < 0 THEN 0 ELSE (c.n_saldo_akhir_repair + c.n_saldo_akhir)
                        END AS saldo_akhir
                    FROM
                        tr_product_base a
                    INNER JOIN tr_color b ON
                        (a.i_color = b.i_color
                        AND a.id_company = b.id_company)
                        LEFT JOIN (SELECT * FROM produksi.f_mutasi_wip($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                        (c.id_product_base = a.id AND c.id_company = '$idcompany')
                    WHERE
                        a.id_company = '$idcompany'
                        AND a.f_status = 't'
                        AND b.f_status = 't'
                    ) f ON f.id = a.id_product
                LEFT JOIN tr_size s ON s.id = b.id_size
            WHERE a.id_document = '$id' AND d.id_company = '$idcompany'
            ", FALSE);
    }

    public function view_datadetail($id){
        $sql = <<<SQL
            SELECT
                a.id_document,
                a.id_material,
                e.i_material,
                e.e_material_name,
                a.n_quantity,
                a.e_remark
            FROM
                $this->table_item a  
                INNER JOIN $this->table_header d ON a.id_document = d.id 
                INNER JOIN tr_material e ON e.id = a.id_material
            WHERE
                a.id_document = '$id'
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function delete_detail($id){
        $this->db->where('id_document',$id);
        $this->db->delete($this->table_item);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company=null) 
    {
        if ($id_company == null) {
            $id_company = $this->session->id_company;
        }

        $sql = "SELECT e_kode_lokasi
                FROM tr_bagian tb
                INNER JOIN tr_type tt ON tt.i_type = tb.i_type AND tb.id_company = '$id_company'
                AND tb.i_bagian = '$i_bagian'";

        return $this->db->query($sql);
    }

    public function cek_data_print($id, $idcompany=null){
        $sql = "SELECT
                    a.*,
                    to_char(a.d_document, 'dd-mm-yyyy') as date_document,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c2.name AS e_company_receive_name
                FROM $this->table_header a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND b.id_company = a.id_company)
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_bagian_company
                INNER JOIN public.company c2 ON c2.id = b2.id_company
                WHERE a.id = '$id'";

        return $this->db->query($sql);
    }

    public function view_datadetail_print($id, $idcompany){
        
            $sql = "SELECT
                a.id_document,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                c.id as id_color,
                c.i_color,
                c.e_color_name,
                a.n_quantity,
                a.e_remark,
                a.id_alasan_retur_repair,
                e.e_alasan_name,
                s.e_satuan_name,
                ss.e_remark AS e_size_remark
            FROM
                $this->table_item a  
                JOIN $this->table_header d ON a.id_document = d.id 
                JOIN tr_product_base b ON a.id_product = b.id AND d.id_company = b.id_company 
                JOIN tr_color c ON b.i_color = c.i_color AND d.id_company = c.id_company 
                LEFT JOIN tr_alasan_retur_repair e ON e.id = a.id_alasan_retur_repair
                LEFT JOIN tr_satuan s ON s.i_satuan_code = b.i_satuan_code AND s.id_company = b.id_company
                LEFT JOIN tr_size ss ON ss.id = b.id_size
            WHERE
                a.id_document = '$id' 
                AND d.id_company = '$idcompany'";

        return $this->db->query($sql);
    }

    private function update_generated_nomor_dokumen_by_group($id_company, $i_bagian, $i_tujuan, $id_company_tujuan)
    {
        /** group by periode */
        $sql = "SELECT to_char(d_document, 'YYYYmm') AS periode
                FROM $this->table_header 
                WHERE id_company = '$id_company' 
                    AND i_bagian = '$i_bagian' 
                    AND i_tujuan = '$i_tujuan' 
                    AND id_bagian_company = '$id_company_tujuan' 
                GROUP BY periode
                ORDER BY periode ASC";

        $query_periode = $this->db->query($sql);

        foreach ($query_periode->result() as $periode) {   

            $current_periode = $periode->periode;

            $sql = "SELECT * 
                    FROM $this->table_header
                    WHERE id_company = '$id_company' 
                        AND i_bagian = '$i_bagian' 
                        AND i_tujuan = '$i_tujuan' 
                        AND id_bagian_company = '$id_company_tujuan'
                        AND TO_CHAR(d_document, 'YYYYmm') = '$current_periode'
                    ORDER BY id ASC";                     

            $query = $this->db->query($sql);
            $count = 1; //sprintf('%04d', $count);
            foreach ($query->result() as $row) {
                $id = $row->id;
                $i_document_old = $row->i_document;
                $suffix = substr($i_document_old, -4);
                $i_document = str_replace($suffix, sprintf('%04d', $count), $i_document_old);
                $sql = "UPDATE $this->table_header SET i_document = '$i_document' WHERE id = $id";
                // var_dump($sql, '<br>');
                $this->db->query($sql);
                $count++;
            }

        }
    }

    public function get_company($id)
    {
        $sql = "SELECT * FROM public.company WHERE id='$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function updateprint($id)
    {
        $sql = <<<SQL
            UPDATE $this->table_header SET f_print = TRUE, n_print=n_print +1 WHERE id=$id
        SQL;
        $this->db->query($sql);
    }

    public function cetak_ulang($id)
    {
        $sql = "UPDATE $this->table_header SET f_print = FALSE WHERE id=$id";
        $this->db->query($sql);
    }

    public function list_document_ref($id_company, $q='', $i_bagian, $id_bagian_tujuan)
    {
        /** get type */
        $type = $this->get_bagian_type($id_bagian_tujuan);

        if ($type == $this->TIPE_KNITTING) {
            /** ref warping */
            $sql = <<<SQL
                SELECT a.id, a.i_document, a.d_document, a.e_remark
                FROM tm_stb_knitting a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                INNER JOIN tr_bagian b2 ON b2.id = a.id_bagian_tujuan 
                WHERE a.id_company = $id_company
                    AND i_status = '6' 
                    AND b.id = $id_bagian_tujuan
                    AND b2.i_bagian = '$i_bagian' and b2.id_company = $id_company
                    AND a.id NOT IN (
                        SELECT id_document_ref FROM tm_masuk_grey WHERE id_company = $id_company AND i_status NOT IN ('4', '5', '9')
                    )
                    AND (a.i_document ILIKE '%$q%' OR a.e_remark ILIKE '%$q%')
            SQL;
    
            return $this->db->query($sql);
        }

        /** ref gudang benang */
        $sql = <<<SQL
            SELECT a.id, a.i_document, a.d_document, a.e_remark
            FROM tm_stb_gudang_benang a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
            INNER JOIN tr_bagian b2 ON b2.id = a.id_bagian_tujuan 
            WHERE a.id_company = $id_company
                AND i_status = '6' 
                AND b.id = $id_bagian_tujuan
                AND b2.i_bagian = '$i_bagian' and b2.id_company = $id_company
                AND a.id NOT IN (
                    SELECT id_document_ref_gudang_benang FROM tm_masuk_knitting WHERE id_company = $id_company AND i_status NOT IN ('4', '5', '9')
                        AND id_document_ref_gudang_benang IS NOT NULL
                )
                AND (a.i_document ILIKE '%$q%' OR a.e_remark ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    public function get_document_ref($id, $id_bagian_tujuan)
    {
        /** ref knitting */
        $sql = <<<SQL
            SELECT a.*, c.i_material, c.e_material_name, d.i_satuan_code, d.e_satuan_name
            FROM tm_stb_knitting_item a
            INNER JOIN tm_stb_knitting b ON b.id = a.id_document 
            INNER JOIN tr_material c ON c.id = a.id_material
            INNER JOIN tr_satuan d on d.i_satuan_code = c.i_satuan_code AND d.id_company = c.id_company
            INNER JOIN tr_bagian e ON e.i_bagian = b.i_bagian AND e.id_company = b.id_company
            WHERE id_document = $id
                AND e.id = $id_bagian_tujuan
        SQL;

        return $this->db->query($sql);
    }

    public function get_bagian_type($id)
    {
        $sql = "SELECT i_type FROM tr_bagian WHERE id=$id";

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $result = $query->row();
            return $result->i_type;
        }

        return 0;
    }

    public function data_referensi($dfrom, $dto, $id_supplier='ALL')
    {
        $folder = $this->global['folder'];
        $datatables = new Datatables(new CodeigniterAdapter);

        $where_and = " AND a.d_document BETWEEN '$dfrom' AND '$dto'";

        if ($id_supplier != null && $id_supplier != 'ALL') {
            $where_and = " AND a.id_supplier=$id_supplier";
        }

        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT 
                    a.id,
                    a.id_supplier,
                    d.id AS id_btb,
                    a.i_document, 
                    to_char(a.d_document, 'dd-mm-YYYY') AS d_document,
                    CONCAT(c.i_supplier, ' - ', c.e_supplier_name) AS e_supplier, 
                    d.i_sj_supplier, 
                    d.i_document AS i_document_ref, 
                    to_char(d.d_document, 'dd-mm-YYYY') AS d_document_ref
                FROM tm_faktur_pembelian_barang_jadi a
                INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
                INNER JOIN tr_supplier c ON c.id = a.id_supplier
                INNER JOIN tm_btb_distributor d ON d.id = b.id_btb_distributor 
                WHERE a.i_status IN ('6', '11')
                    AND a.id_company = $this->id_company
                    $where_and
            )
            SELECT 
                row_number() over() AS NO,
                a.id, a.id_supplier, a.id_btb, a.i_document, a.d_document, a.e_supplier, a.i_sj_supplier, a.i_document_ref, a.d_document_ref
            FROM CTE a
            LEFT JOIN $this->table_header b ON b.id_document_ref = a.id AND b.i_status NOT IN ('5', '9')
            WHERE b.id IS NULL
            ORDER BY 1
        SQL;
        
        $datatables->query($sql);
        $datatables->add('action', function ($row) use ($folder, $dfrom, $dto) {
            $id = $row['id'];

            $action = <<<HTML
                <a href="javascript:void(0)" onclick="show('{$folder}/cform/data_referensi_proses/{$id}/{$dfrom}/{$dto}', '#main'); return false;">
                    <i class="fa-lg ti-new-window"></i>
                </a>
            HTML;

            return $action;
        });
        
        $datatables->hide('id');
        $datatables->hide('id_supplier');
        $datatables->hide('id_btb');
        return $datatables->generate();
    }

    public function get_list_supplier()
    {
        $sql = <<<SQL
            SELECT id, i_supplier, e_supplier_name
            FROM tr_supplier
            WHERE id_company = $this->id_company AND f_status = 't' 
            ORDER BY 2, 3
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_ref_header($id)
    {
        $sql = <<<SQL
            SELECT DISTINCT 
                a.id,
                a.id_supplier,
                d.id AS id_btb,
                a.i_document, 
                to_char(a.d_document, 'dd-mm-YYYY') AS d_document,
                CONCAT(c.i_supplier, ' - ', c.e_supplier_name) AS e_supplier, 
                d.i_sj_supplier, 
                d.i_document AS i_document_ref, 
                to_char(d.d_document, 'dd-mm-YYYY') AS d_document_ref,
                d.i_bagian, e.e_bagian_name
            FROM tm_faktur_pembelian_barang_jadi a
            INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
            INNER JOIN tr_supplier c ON c.id = a.id_supplier
            INNER JOIN tm_btb_distributor d ON d.id = b.id_btb_distributor 
            INNER JOIN tr_bagian e ON e.i_bagian = d.i_bagian AND e.id_company = d.id_company
            WHERE a.id = $id
        SQL;
        
        return $this->db->query($sql);
    }

    public function get_ref_detail($id)
    {
        $sql = <<<SQL
            SELECT
                b.*,
                e.i_product_base, e.e_product_basename, f.e_color_name, g.e_size_name 
            FROM tm_faktur_pembelian_barang_jadi a
            INNER JOIN tm_faktur_pembelian_barang_jadi_item b ON b.id_document = a.id
            INNER JOIN tr_supplier c ON	c.id = a.id_supplier
            INNER JOIN tm_btb_distributor d ON d.id = b.id_btb_distributor
            INNER JOIN tr_product_base e ON e.id = b.id_product
            INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company
            LEFT JOIN tr_size g ON g.id = e.id_size
            WHERE b.id_document = $id
        SQL;
        
        return $this->db->query($sql);
    }

}
/* End of file Mmaster.php */