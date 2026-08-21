<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $dfrom = formatYmd($dfrom);
        $dto = formatYmd($dto);

        $datatables = new Datatables(new CodeigniterAdapter);

        $idcompany = $this->session->userdata('id_company');
        $datatables->query(
            "SELECT 
                0 as no,
                f.id,
                a.i_product_base,
                a.e_product_basename,
                e.e_color_name,
                z.e_size_name,
                a.i_kode_group_barang,
                b.e_nama_group_barang,
                a.i_kode_kelompok,
                c.e_nama_kelompok,
                a.i_type_code,
                d.e_type_name,
                f.username,
                f.e_remark,
                TO_CHAR(f.d_entry, 'DD-MM-YYYY HH24:MI') AS entrys,
                count(i.*) AS quantity,
                CASE
                    WHEN f.f_print = TRUE THEN 'Sudah Dicetak'
                    ELSE 'Belum Dicetak'
                END AS status_print,
                case
                    when f.f_status = TRUE AND h.count_f_status <> 0 then 'Aktif'
                    else 'Tidak Aktif' 
                end
                as status, 
                '$i_menu' as i_menu, 
                '$folder' as folder , a.d_entry, a.d_update, f.f_print,
                g.count_f_use
            FROM tr_product_base a 
            INNER JOIN tr_group_barang b ON a.i_kode_group_barang = b.i_kode_group_barang AND a.id_company = b.id_company
            INNER JOIN tr_kelompok_barang c ON a.i_kode_kelompok = c.i_kode_kelompok AND a.id_company = c.id_company
            INNER JOIN tr_item_type d ON a.i_type_code = d.i_type_code AND a.id_company = d.id_company
            INNER JOIN tr_color e on (a.i_color = e.i_color AND a.id_company = e.id_company)
            INNER JOIN tr_rfid_mapping f ON f.id_product_base = a.id
            INNER JOIN (
                SELECT id_rfid_mapping, COUNT(CASE WHEN f_use = TRUE THEN 1 END) count_f_use FROM tr_rfid_mapping_item GROUP BY 1
            ) g ON g.id_rfid_mapping = f.id
            INNER JOIN (
                SELECT id_rfid_mapping, COUNT(CASE WHEN f_status = TRUE THEN 1 END) count_f_status FROM tr_rfid_mapping_item GROUP BY 1
            ) h ON h.id_rfid_mapping = f.id
            INNER JOIN tr_rfid_mapping_item i ON f.id = i.id_rfid_mapping
            INNER JOIN tr_size z on z.id = a.id_size
            WHERE a.id_company = '$idcompany' AND a.i_kode_group_barang = 'GRB0003'
            AND f.d_entry::date BETWEEN '$dfrom' AND '$dto'
            GROUP BY 2,3,4,5,6,7,8,9,10,11,12,18,21,22,24
            ORDER BY f.f_print ASC, f.d_entry ASC
            ",
            FALSE
        );
        $datatables->edit(
            'status',
            function ($data) {
                $id         = trim($data['id']);
                $folder     = $data['folder'];
                $id_menu    = $data['i_menu'];
                $status     = $data['status'];
                $count_f_use = $data['count_f_use'];
                if ($status == 'Aktif') {
                    $warna = 'success';
                } else {
                    $warna = 'danger';
                }
                $data    = '';
                /*if (check_role($id_menu, 3) && $count_f_use == 0) {
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                } else {
                    $data   .= "<span class=\"label label-danger\">$status</span>";
                }*/
                $data   .= "<span class=\"label label-$warna\">$status</span>";
                return $data;
            }
        );

        $datatables->add('action', function ($data) {
            $iproductbase  = trim($data['i_product_base']);
            $id            = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $status     = $data['status'];
            $f_print = $data['f_print'];

            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$iproductbase/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            // if (check_role($i_menu, 3) && $status == 'Aktif') {
            //     $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$iproductbase/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            // }
            if (check_role($i_menu, 3) && $status == 'Aktif') {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/perbarui/$iproductbase/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }
            if (check_role($i_menu, 5) && $f_print == 'f') {
                $data .= "&nbsp;&nbsp;<a href=\"#\" onclick='status(\"$id\",\"$folder\"); return false;'><i class='ti-printer text-warning fa-lg'></i></a>";
            }
            // if(check_role($i_menu, 4)){
            //     $data .= "&nbsp;&nbsp;<a href=\"#\" onclick='hapus(\"$iproductbase\"); return false;'><i class='fa fa-trash'></i></a>";
            // }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('i_kode_group_barang');
        $datatables->hide('i_kode_kelompok');
        $datatables->hide('i_type_code');
        $datatables->hide('id');
        $datatables->hide('d_entry');
        $datatables->hide('d_update');
        $datatables->hide('f_print');
        $datatables->hide('e_nama_group_barang');
        $datatables->hide('e_nama_kelompok');
        $datatables->hide('e_type_name');
        $datatables->hide('count_f_use');
        $datatables->hide('username');
        return $datatables->generate();
    }

    public function getHeader($id)
    {
        $sql = "SELECT a.id, a.id_product_base, a.e_remark,
                c.i_product_base||' - '||c.e_product_basename||' '||d.e_color_name as product,
                count(b.*) AS item
                FROM tr_rfid_mapping a
                INNER JOIN tr_rfid_mapping_item b ON a.id = b.id_rfid_mapping
                INNER JOIN tr_product_base c ON a.id_product_base = c.id
                INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                WHERE a.id = $id
                GROUP BY 1,2,3,4";
        return $this->db->query($sql);
    }

    public function statusPrint($id)
    {
        $this->db->select('f_print');
        $this->db->from('tr_rfid_mapping');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = @$row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_print' => $stat 
        );
        $this->db->where('id', $id);
        $this->db->update('tr_rfid_mapping', $data);
    }

    public function status($id)
    { 
        $new_status = null;

        /** get current status */
        $sql = <<<SQL
            SELECT f_status FROM tr_rfid_mapping WHERE id = $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            if ($query->row()->f_status == 't') {
                $new_status = 'f';
            } else {
                $new_status = 't';
            }
        }


        /** update status from header, jika ada item yg f_use nya true maka semua item tidak bisa update status */
        $sql = <<<SQL
            SELECT count(f_use) AS count_f_use FROM tr_rfid_mapping_item WHERE id_rfid_mapping = $id            
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0 && $query->row()->count_f_use == 0) {
            /** update status all item */
            $sql = <<<SQL
                UPDATE tr_rfid_mapping_item SET f_status = '$new_status' WHERE id_rfid_mapping = $id
            SQL;

            $this->db->query($sql);
        }
    }

    public function cekkode($kode)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT i_product_base FROM tr_product_base WHERE i_product_base ='$kode' and id_company=$idcompany", FALSE);
    }

    public function getdivisi($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT a.id, a.i_kode_divisi, a.e_nama_divisi FROM tr_divisi_new a WHERE (a.i_kode_divisi ilike '%$cari%' OR a.e_nama_divisi ilike '%$cari%') ORDER BY  a.i_kode_divisi ASC", FALSE);
    }

    public function getgroup($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_group_barang WHERE id_company = '$idcompany' AND i_kode_group_barang = 'GRB0003' AND f_status = 't' AND (i_kode_group_barang ilike '%$cari%' OR e_nama_group_barang ilike '%$cari%') ORDER BY i_kode_group_barang", FALSE);
    }

    public function getkelompok($igroupbrg, $idivisi)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_kelompok_barang WHERE id_company = '$idcompany' AND i_kode_group_barang='$igroupbrg' AND f_status = 't' AND id_divisi = '$idivisi' ORDER BY i_kode_kelompok", FALSE);
    }

    public function getkelompokedit($cari, $igroupbrg, $idivisi)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_kelompok_barang WHERE e_nama_kelompok ilike '%$cari%' AND id_company = '$idcompany' AND i_kode_group_barang='$igroupbrg' AND f_status = 't' AND id_divisi = '$idivisi' ORDER BY i_kode_kelompok", FALSE);
    }

    public function getjenis($ikelompok, $q='')
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_item_type WHERE id_company='$idcompany' AND i_kode_kelompok = '$ikelompok' AND f_status = 't' AND e_type_name ILIKE '%$q%' ORDER BY i_type_code", FALSE);
    }

    public function getbrand($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_brand WHERE id_company='$idcompany' AND (i_brand ilike '%$cari%' OR e_brand_name ilike '%$cari%') AND f_status = 't' ORDER BY i_brand", FALSE);
    }


    public function getstyle($cari, $i_brand)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT * FROM tr_style WHERE id_company='$idcompany' 
            AND id_brand  IN (SELECT id FROM tr_brand WHERE id_company = '$this->id_company' AND i_brand = '$i_brand')
            AND (i_style ilike '%$cari%' OR e_style_name ilike '%$cari%') AND f_status = 't' ORDER BY i_style",
            FALSE
        );
    }

    public function getbarangwip($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT ON (i_product_wip) i_product_wip, i_color, e_product_wipname FROM tr_product_wip WHERE id_company='$idcompany' AND f_status = 't' AND (i_product_wip ilike '%$cari%' OR e_product_wipname ilike '%$cari%') ORDER BY i_product_wip", FALSE);
    }

    public function getwarnamotif($cari, $i_product_base)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM  tr_color WHERE id_company='$idcompany' AND f_status = 't' AND (i_color ilike '%$cari%' OR e_color_name ilike '%$cari%') AND i_color NOT IN (SELECT i_color FROM tr_product_base a WHERE a.i_product_base = '$i_product_base') ORDER BY i_color", FALSE);
    }

    public function getwarnamotif_edit($cari, $i_product_base, $id_size)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM  tr_color WHERE id_company='$idcompany' AND f_status = 't' AND (i_color ilike '%$cari%' OR e_color_name ilike '%$cari%') AND i_color NOT IN (SELECT i_color FROM tr_product_base a WHERE a.i_product_base = '$i_product_base' AND a.id_size = '$id_size') ORDER BY i_color", FALSE);
    }

    public function getsatuanbarang($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_satuan WHERE id_company='$idcompany' AND f_status = 't' AND (i_satuan_code ilike '%$cari%' OR e_satuan_name ilike '%$cari%') ORDER BY i_satuan_code", FALSE);
    }

    public function getstatusproduksi($cari)
    {
        return $this->db->query("SELECT * FROM tr_status_produksi WHERE (i_status_produksi ilike '%$cari%' OR e_status_produksi ilike '%$cari%') ORDER BY i_status_produksi", FALSE);
    }

    public function getkodebarang($i_productwip)
    {
        $iperiode = $this->session->userdata('id_company');
        return $this->db->query("
                                SELECT 
                                	a.i_product_wip, 
                                	a.e_product_wipname,
                                	a.i_kode_group_barang,
                                	b.e_nama_group_barang,
                                	a.i_kode_kelompok, 
                                	c.e_nama_kelompok,
                                	a.i_type_code,
                                	d.e_type_name,
                                	a.i_satuan_code,
                                	e.e_satuan_name,
                                	a.i_status_produksi,
                                	f.e_status_produksi,
                                	a.i_color,
                                	g.e_color_name,
                                	a.i_style,
                                	h.e_style_name,
                                	a.i_brand,
                                    i.e_brand_name,
                                    a.n_panjang,
                                    a.n_lebar,
                                    a.n_tinggi,
                                    a.n_berat
                                FROM 
                                	tr_product_wip a
                                	INNER JOIN
                                		tr_group_barang b
                                		ON (a.i_kode_group_barang = b.i_kode_group_barang
                                		AND a.id_company = b.id_company)
                                	INNER JOIN 
                                		tr_kelompok_barang c
                                		ON (a.i_kode_kelompok = c.i_kode_kelompok 
                                		AND a.id_company = c.id_company) 
                                	INNER JOIN 
                                		tr_item_type d
                                		ON (a.i_type_code = d.i_type_code
                                		AND a.id_company = d.id_company)
                                	INNER JOIN 
                                		tr_satuan e
                                		ON (a.i_satuan_code = e.i_satuan_code
                                		AND a.id_company = e.id_company)
                                	INNER JOIN 
                                		tr_status_produksi f
                                		ON (a.i_status_produksi = f.i_status_produksi)
                                	INNER JOIN 
                                		tr_color g
                                		ON (a.i_color = g.i_color 
                                		AND a.id_company = g.id_company)
                                	INNER JOIN 
                                		tr_style h 
                                		ON (a.i_style = h.i_style
                                		AND a.id_company = h.id_company)
                                	INNER JOIN 
                                		tr_brand i
                                		ON (a.i_brand = i.i_brand
                                		AND a.id_company = i.id_company)
                                WHERE 
                                	a.i_product_wip='$i_productwip'
                                	AND a.id_company = '$iperiode'", FALSE);
    }

    public function insert($iproductbase, $eproductbasename, /* $i_productwip, $i_product_wip_color, */ $icolor, $isatuancode, $ikodegroupbarang, $ikodekelompok, $itypecode, $ibrand, $istyle, $istatusproduksi, $vhjp, $vgrosir, $esuratpenawaran, $dsuratpenawaran, $npanjang, $nlebar, $ntinggi, $isatuanukuran, $nberat, $isatuanberat, $eremark, $dproductregister, $iclass, $dlaunch, $dstp, $id_product_base, $id_size)
    {
        // $iproductwip = explode('|', $this->input->post('iproductwip'));
        // $i_productwip = $iproductwip[0];
        // $i_product_wip_color = $iproductwip[1];

        // if($vgrosir == "" || $vgrosir == null){
        //     $vgrosir = 0;
        // }
        // if($vhjp == "" || $vhjp == null){
        //     $vhjp = 0;
        // }
        // $iproductbasenew = '';
        // if($iproductbase == "" || $iproductbase ==  null ){
        //     $wip = strlen($i_productwip);
        //     if($wip == '7'){
        //         $qwarna = $this->db->query("SELECT i_product_base FROM tr_product_base where i_product_wip='$i_productwip' ORDER BY i_product_base DESC LIMIT 1");
        //         if ($qwarna->num_rows() > 0) {
        //             $row_warna = $qwarna->row();
        //             $iproductbase2= $row_warna->i_product_base;
        //             $imotif= substr($iproductbase2, 8, 1);
        //             $imotif2= substr($iproductbase2, 0, 8);
        //             $ikodemotif=$imotif+1;
        //             $iproductbasenew =$imotif2.$ikodemotif;
        //         } else{
        //             $iproductbasenew = $i_productwip.'00';
        //         }
        //     }else{
        //        $iproductbasenew = $i_productwip; 
        //     }
        // }else{
        //     $iproductbasenew = $iproductbase;
        // }

        $idcompany = $this->session->userdata('id_company');
        $query = $this->db->get_where("tr_product_base", [
            "id_company" => $this->id_company,
            "upper(i_product_base)" => strtoupper($iproductbase),
            "i_color" => $icolor,
            "id_size" => $id_size,
        ]);

        if ($query->num_rows() <= 0) {

            $data = array(
                'i_product_base'      => strtoupper($iproductbase),
                'e_product_basename'  => strtoupper($eproductbasename),
                'i_product_wip'       => strtoupper($iproductbase),
                'i_color'             => $icolor,
                'i_satuan_code'       => $isatuancode,
                'i_kode_group_barang' => $ikodegroupbarang,
                'i_kode_kelompok'     => $ikodekelompok,
                'i_type_code'         => $itypecode,
                'i_brand'             => $ibrand,
                'i_style'             => $istyle,
                'i_status_produksi'   => $istatusproduksi,
                'v_unitprice'         => $vhjp,
                'v_grosir'            => $vgrosir,
                'e_surat_penawaran'   => $esuratpenawaran,
                'd_surat_penawaran'   => $dsuratpenawaran,
                'n_panjang'           => $npanjang,
                'n_lebar'             => $nlebar,
                'n_tinggi'            => $ntinggi,
                'i_satuan_ukuran'     => $isatuanukuran,
                'n_berat'             => $nberat,
                'i_satuan_berat'      => $isatuanberat,
                'i_color_wip'         => $icolor,
                'e_remark'            => $eremark,
                'd_entry'             => current_datetime(),
                'id_company'          => $idcompany,
                'd_daftar'            => $dproductregister,
                'id_class_product'    => $iclass,
                'd_launching'         => $dlaunch,
                'd_stp'               => $dstp,
                'id_product_base_tambahan' => $id_product_base,
                'id_size' => $id_size
            );

            $this->db->insert('tr_product_base', $data);

            $id_product_base = $this->db->insert_id();

            $data = array(
                'i_product_wip'       => strtoupper($iproductbase),
                'e_product_wipname'   => strtoupper($eproductbasename),
                'i_kode_kelompok'     => $ikodekelompok,
                'i_type_code'         => $itypecode,
                'i_kode_group_barang' => 'GRB0002',
                'i_brand'             => $ibrand,
                'i_style'             => $istyle,
                'i_color'             => $icolor,
                'i_status_produksi'   => $istatusproduksi,
                'i_satuan_code'       => $isatuancode,
                'n_panjang'           => $npanjang,
                'n_lebar'             => $nlebar,
                'n_tinggi'            => $ntinggi,
                'i_satuan_ukuran'     => $isatuanukuran,
                'n_berat'             => $nberat,
                'i_satuan_berat'      => $isatuanberat,
                'i_supplier'          => null,
                'e_remark'            => $eremark,
                'id_company'          => $idcompany,
                'd_entry'             => current_datetime(),
                'id_size' => $id_size,
                'id_product_base' => $id_product_base
            );
            $this->db->insert('tr_product_wip', $data);
        }
    }

    public function cek_data($iproductbase, $id)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query(
            "SELECT DISTINCT
            a.*,
            to_char(a.d_daftar, 'dd-mm-yyyy') as d_daftar,
            to_char(a.d_surat_penawaran, 'dd-mm-yyyy') as d_surat_penawaran,
            to_char(a.d_launching, 'dd-mm-yyyy') as d_launch,
            to_char(a.d_stp, 'dd-mm-yyyy') as d_stps,
            b.e_satuan_name,
            c.e_color_name,
            d.e_nama_group_barang,
            e.e_nama_kelompok,
            f.e_type_name,
            g.e_brand_name,
            h.e_style_name,
            i.e_status_produksi,
            e.id_divisi,
            j.e_nama_divisi,
            p.i_product_base ||' - '||p.e_product_basename||' '||q.e_color_name e_product_tambahan,
            z.i_size,
            z.e_size_name,
            x.e_remark as e_remark_scan,
            x.id AS id_rfid_mapping
        FROM tr_product_base a
        INNER JOIN tr_rfid_mapping x ON x.id_product_base = a.id
        LEFT JOIN tr_satuan b ON (b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company)
        LEFT JOIN tr_color c ON (c.i_color = a.i_color AND c.id_company = a.id_company)
        LEFT JOIN tr_group_barang d ON (d.i_kode_group_barang = a.i_kode_group_barang AND d.id_company = a.id_company)
        LEFT JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = a.i_kode_kelompok AND e.id_company = a.id_company)
        LEFT JOIN tr_item_type f ON (f.i_type_code = a.i_type_code AND f.id_company = a.id_company)
        LEFT JOin tr_brand g ON (g.i_brand = a.i_brand AND g.id_company = a.id_company)
        LEFT JOIN tr_style h ON (h.i_style = a.i_style AND h.id_company = a.id_company)
        LEFT JOIN tr_status_produksi i ON (i.i_status_produksi = a.i_status_produksi)
        LEFT JOIN tr_divisi_new j ON (j.id = e.id_divisi)
        LEFT JOIN tr_product_base p ON (p.id = a.id_product_base_tambahan)
        LEFT JOIN tr_color q ON (q.i_color = p.i_color AND p.id_company = q.id_company)
        LEFT JOIN tr_size z ON z.id = a.id_size
        WHERE a.id_company = '$idcompany'
            AND a.i_product_base = '$iproductbase'
            AND x.id = '$id'
        ORDER BY a.i_product_base
        ", FALSE);
    }

    public function update(
        $id,
        $eproductbasename,
        $iproductbase,
        $icolor,
        $icolor_old,
        $isatuancode,
        $ikodegroupbarang,
        $ikodekelompok,
        $itypecode,
        $ibrand,
        $istyle,
        $istatusproduksi,
        $vhjp,
        $vgrosir,
        $esuratpenawaran,
        $dsuratpenawaran,
        $npanjang,
        $nlebar,
        $ntinggi,
        $isatuanukuran,
        $nberat,
        $isatuanberat,
        $eremark,
        $dproductregister,
        $iclass,
        $dlaunch,
        $dstp,
        $id_product_base,
        $id_size,
        $id_size_old
    ) {

        $idcompany = $this->session->userdata('id_company');
        if ($vgrosir == "") {
            $vgrosir == 0;
        }

        $data    = array(
            'i_product_base'      => strtoupper($iproductbase),
            'e_product_basename'  => strtoupper($eproductbasename),
            'i_color'             => $icolor,
            'i_satuan_code'       => $isatuancode,
            'i_kode_group_barang' => $ikodegroupbarang,
            'i_kode_kelompok'     => $ikodekelompok,
            'i_type_code'         => $itypecode,
            'i_brand'             => $ibrand,
            'i_style'             => $istyle,
            'i_status_produksi'   => $istatusproduksi,
            'v_unitprice'         => $vhjp,
            'v_grosir'            => $vgrosir,
            'e_surat_penawaran'   => $esuratpenawaran,
            'd_surat_penawaran'   => $dsuratpenawaran,
            'n_panjang'           => $npanjang,
            'n_lebar'             => $nlebar,
            'n_tinggi'            => $ntinggi,
            'i_satuan_ukuran'     => $isatuanukuran,
            'n_berat'             => $nberat,
            'i_satuan_berat'      => $isatuanberat,
            'e_remark'            => $eremark,
            'd_daftar'            => $dproductregister,
            'd_update'            => current_datetime(),
            'id_class_product'    => $iclass,
            'd_launching'         => $dlaunch,
            'd_stp'               => $dstp,
            'id_product_base_tambahan' => $id_product_base,
            'id_size' => $id_size,
            'i_color_wip' => $icolor,
        );

        $this->db->where('id', $id);
        $this->db->update('tr_product_base', $data);

        // update product wip by id_product_base
        $data_wip = [
            'i_product_wip' => strtoupper($iproductbase),
            'e_product_wipname' => strtoupper($eproductbasename),
            'i_color' => $icolor,
            'i_satuan_code' => $isatuancode,
            'i_brand' => $ibrand,
            'i_style' => $istyle,
            'id_size' => $id_size
        ];
        $this->db->where('id_product_base', $id);
        $this->db->update('tr_product_wip', $data_wip);

        /*
        $product_wip = $this->db->query("SELECT * FROM tr_product_wip WHERE id_company = '$idcompany' AND i_product_wip = '$iproductbase' AND i_color='$icolor_old' AND id_size='$id_size_old'")->row();

        if($product_wip != NULL) {
            $this->db->where('id', $id);
            $this->db->where('i_product_base', strtoupper($iproductbase));
            $this->db->where('id_company', $idcompany);
            $this->db->update('tr_product_base', $data);

            // $this->db->set('i_color', $icolor);
            // $this->db->where('i_product_wip', strtoupper($iproductbase));
            // $this->db->where('id_company', $idcompany);
            // $this->db->where('i_color', $icolor_old);
            // $this->db->update('tr_product_wip');
            $data_wip = [
                'e_product_wipname' => strtoupper($eproductbasename),
                'i_color' => $icolor,
                'i_satuan_code' => $isatuancode,
                'i_brand' => $ibrand,
                'i_style' => $istyle,
                'id_size' => $id_size
            ];
            
            // $this->db->where('i_product_wip', strtoupper($iproductbase));
            // $this->db->where('id_company', $idcompany);
            // $this->db->where('i_color', $icolor_old);

            $id_product_wip = $product_wip->id;
            $this->db->where('id', $id_product_wip);
            $this->db->update('tr_product_wip', $data_wip);
        }
        */
    }

    public function data_export()
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT
                a.id,
                upper(trim(i_product_base)) AS i_product_base,
                a.e_product_basename,
                b.e_color_name,
                f.e_nama_divisi,
                c.e_nama_kelompok,
                d.e_type_name,
                e.e_class_name,
                id_class_product,
                (select s.e_style_name from tr_style s where s.i_style = a.i_style and s.id_company = a.id_company)as series,
                (select b.e_brand_name from tr_brand b where b.i_brand = a.i_brand and b.id_company = a.id_company)as brand,
                s.e_remark AS e_size_remark, p.e_status_produksi 
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_kelompok_barang c ON
                (c.i_kode_kelompok = a.i_kode_kelompok
                    AND a.id_company = c.id_company)
            INNER JOIN tr_item_type d ON
                (d.i_type_code = a.i_type_code
                    AND a.id_company = d.id_company)
            LEFT JOIN tr_class_product e ON
                (e.id = a.id_class_product)
            LEFT JOIN tr_divisi_new f ON
                (f.id = c.id_divisi)
            LEFT JOIN tr_size s ON s.id = a.id_size
            LEFT JOIN tr_status_produksi p ON p.i_status_produksi = a.i_status_produksi
            WHERE 
                a.f_status = 't'
                AND a.id_company = '$idcompany'
            ORDER BY
                a.i_product_base,
                a.e_product_basename ASC
        ", FALSE);
    }

    public function get_kategori_penjualan($name)
    {
        return $this->db->query("SELECT id FROM tr_class_product WHERE e_class_name ilike '%$name%'", FALSE);
    }

    public function update_product($id_product, $id_class_product)
    {
        $this->db->query("UPDATE tr_product_base SET id_class_product = '$id_class_product' WHERE id = '$id_product' ", FALSE);
    }

    public function get_product($cari)
    {
        return $this->db->query(
            "SELECT a.id, i_product_base||' - '||e_product_basename||' '||e_color_name as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (b.i_color = a.i_color AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON (a.id = c.id_product_base)
            WHERE a.id_company = '$this->id_company' 
            AND a.f_status = TRUE
            AND (
                i_product_base ilike '%$cari%' 
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            )
            ORDER BY 2
        "
        );
    }

    public function get_sizes($q='')
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT * FROM tr_size WHERE id_company = '$id_company' and e_size_name ilike '%$q%'
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id)
    {
        $sql = <<<SQL
            SELECT b.*
            FROM tr_rfid_mapping_item b
            INNER JOIN tr_rfid_mapping a ON a.id = b.id_rfid_mapping
            WHERE a.id = $id
            ORDER BY 3 ASC
        SQL;

        return $this->db->query($sql);
    }

    public function update_status_rfid($i_rfid, $new_status, $id)
    {
        $sql = "UPDATE tr_rfid_mapping_item SET f_status = '$new_status' WHERE i_rfid = '$i_rfid' AND id_rfid_mapping = $id";

        $this->db->query($sql);
    }

    public function cek_rfid($i_rfid, $id)
    {
        $sql = "SELECT * FROM tr_rfid_mapping_item WHERE i_rfid = '$i_rfid' AND f_status = TRUE AND id_rfid_mapping != $id";

        return $this->db->query($sql);
    }

    
}

/* End of file Mmaster.php */