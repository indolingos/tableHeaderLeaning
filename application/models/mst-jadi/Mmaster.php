<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);

        $idcompany = $this->session->userdata('id_company');
        $datatables->query(
            "SELECT 
                0 as no,
                a.id,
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
                case
                    when
                        a.f_status = TRUE 
                    then
                        'Aktif' 
                    else
                        'Tidak Aktif' 
                end
                as status, 
                case
                    when
                        a.f_pareto = TRUE 
                    then
                        'Pareto' 
                    else
                        'Non Pareto' 
                end
                as status_pareto,
                a.f_pareto,
                '$i_menu' as i_menu, 
                '$folder' as folder , a.d_entry, a.d_update
            FROM
                tr_product_base a 
            INNER JOIN
                tr_group_barang b 
                ON a.i_kode_group_barang = b.i_kode_group_barang
                AND a.id_company = b.id_company
            INNER JOIN
                tr_kelompok_barang c 
                ON a.i_kode_kelompok = c.i_kode_kelompok 
                AND a.id_company = c.id_company
            INNER JOIN
                tr_item_type d 
                ON a.i_type_code = d.i_type_code
                AND a.id_company = d.id_company
            inner join tr_color e on (a.i_color = e.i_color AND a.id_company = e.id_company)
            LEFT JOIN tr_size z on z.id = a.id_size
            WHERE 
                a.id_company = '$idcompany' AND (a.i_kode_group_barang = 'GRB0003' OR a.id_material_jual IS NOT NULL)
            ORDER BY a.d_entry desc nulls last, a.d_update desc nulls last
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
                if ($status == 'Aktif') {
                    $warna = 'success';
                } else {
                    $warna = 'danger';
                }
                $data    = '';
                if (check_role($id_menu, 3)) {
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
                } else {
                    $data   .= "<span class=\"label label-$warna\">$status</span>";
                }
                return $data;
            }
        );

        $datatables->edit(
            'status_pareto',
            function ($data) {
                $id         = trim($data['id']);
                $id_menu    = $data['i_menu'];
                $status_pareto     = $data['status_pareto'];
                $f_pareto     = $data['f_pareto'];

                if ($f_pareto == 't') {
                    $warna = 'success';
                } else {
                    $warna = 'danger';
                }

                $data    = '';
                if (check_role($id_menu, 3)) {
                    $data   .= "<a href=\"#\" title='Update Status' onclick='status_pareto(\"$id\"); return false;'><span class=\"label label-$warna\">$status_pareto</span></a>";
                } else {
                    $data   .= "<span class=\"label label-$warna\">$status_pareto</span>";
                }

                return $data;
            }
        );

        $datatables->add('action', function ($data) {
            // $iproductbase  = trim($data['i_product_base']);
            /* iproduct base tidak dipakai juga sewaktu edit*/
            $iproductbase = 'null';
            $id            = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/view/$iproductbase/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$iproductbase/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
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
        $datatables->hide('f_pareto');
        return $datatables->generate();
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_product_base');
        $this->db->where('id', $id);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status == 't') {
                $stat = 'f';
            } else {
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat
        );
        $this->db->where('id', $id);
        $this->db->update('tr_product_base', $data);

        /** update juga ke tr_product_wip */
        $this->db->where('id_product_base', $id);
        $this->db->update('tr_product_wip', $data);
    }

    public function cekkode($kode, $kode_old = null)
    {
        $idcompany = $this->session->userdata('id_company');
        $where_kode_old = '';
        if ($kode_old != null) {
            $where_kode_old = "AND i_product_base <> '$kode_old'";
        }
        return $this->db->query("SELECT i_product_base FROM tr_product_base WHERE i_product_base ='$kode' and id_company=$idcompany $where_kode_old", FALSE);
    }

    public function getdivisi($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT a.id, a.i_kode_divisi, a.e_nama_divisi FROM tr_divisi_new a WHERE (a.i_kode_divisi ilike '%$cari%' OR a.e_nama_divisi ilike '%$cari%') ORDER BY  a.i_kode_divisi ASC", FALSE);
    }

    public function getgroup($cari)
    {
        $idcompany = $this->session->userdata('id_company');
        return $this->db->query("SELECT * FROM tr_group_barang WHERE id_company = '$idcompany' /*AND i_kode_group_barang = 'GRB0003'*/ AND f_status = 't' AND (i_kode_group_barang ilike '%$cari%' OR e_nama_group_barang ilike '%$cari%') ORDER BY i_kode_group_barang", FALSE);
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

    public function getjenis($ikelompok, $q = '')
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

    public function insert_material($ikodebrg, $ijenisbrg, $isatuan, $enamabrg, $edeskripsi, $ikelompok, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $igroupbrg, $ibrand, $istyle, $istatusproduksi, $dateregister, $id_product_base_new, $e_color_name, $e_size_name, $i_color, $i_size)
    {
        $idcompany  = $this->session->userdata('id_company');

        $query = $this->db->query("SELECT max(id)+1 AS id FROM tr_material", TRUE);
        if ($query->num_rows() > 0) {
            $id = $query->row()->id;
            if ($id == null) {
                $id = 1;
            } else {
                $id = $id;
            }
        } else {
            $id = 1;
        }

        $data = array(
            'id'                    => $id,
            'i_material'            => $ikodebrg . $i_color . $i_size,
            'e_material_name'       => $enamabrg . ' ' . $e_color_name . ' ' . $e_size_name,
            'i_type_code'           => $ijenisbrg,
            'i_kode_kelompok'       => $ikelompok,
            'i_satuan_code'         => $isatuan,
            'i_kode_group_barang'   => $igroupbrg,
            'n_panjang'             => $npanjang,
            'n_lebar'               => $nlebar,
            'n_tinggi'              => $ntinggi,
            'n_berat'               => $nberat,
            'i_satuan_berat'        => $isatuanberat,
            'i_satuan_ukuran'       => $isatuanukuran,
            'i_brand'               => $ibrand,
            'i_style'               => $istyle,
            'i_status_produksi'     => $istatusproduksi,
            //   'i_divisi'              => $idivisi,
            'e_remark'              => $edeskripsi,
            'id_company'            => $idcompany,
            'd_entry'               => $dateregister,
            'id_product_base'       => $id_product_base_new,
            //   'f_jual' => null,
            'f_bahan_mentah' => false
        );
        $this->db->insert('tr_material', $data);

        $return_id_material = $data['id'];
        return $return_id_material;
    }

    public function insert($iproductbase, $eproductbasename, /* $i_productwip, $i_product_wip_color, */ $icolor, $isatuancode, $ikodegroupbarang, $ikodekelompok, $itypecode, $ibrand, $istyle, $istatusproduksi, $vhjp, $vgrosir, $esuratpenawaran, $dsuratpenawaran, $npanjang, $nlebar, $ntinggi, $isatuanukuran, $nberat, $isatuanberat, $eremark, $dproductregister, $iclass, $dlaunch, $dstp, $id_product_base, $id_size, $f_beli, $f_jual, $f_pareto = 'f')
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
                'id_size' => $id_size,
                'f_beli' => $f_beli,
                'f_jual' => $f_jual,
                'f_pareto' => $f_pareto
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
                'id_product_base' => $id_product_base,
                'f_beli' => $f_beli,
                'f_jual' => $f_jual,
            );
            $this->db->insert('tr_product_wip', $data);
        }
        return $id_product_base;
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
            concat(a.i_product_base, a.i_color, z.i_size) as kode_gabungan
        FROM
            tr_product_base a
        LEFT JOIN
            tr_satuan b
            ON (b.i_satuan_code = a.i_satuan_code AND b.id_company = a.id_company)
        LEFT JOIN
            tr_color c
            ON (c.i_color = a.i_color AND c.id_company = a.id_company)
        LEFT JOIN 
            tr_group_barang d
            ON (d.i_kode_group_barang = a.i_kode_group_barang AND d.id_company = a.id_company)
        LEFT JOIN
            tr_kelompok_barang e
            ON (e.i_kode_kelompok = a.i_kode_kelompok AND e.id_company = a.id_company)
        LEFT JOIN
            tr_item_type f
            ON (f.i_type_code = a.i_type_code AND f.id_company = a.id_company)
        LEFT JOin 
            tr_brand g
            ON (g.i_brand = a.i_brand AND g.id_company = a.id_company)
        LEFT JOIN 
            tr_style h
            ON (h.i_style = a.i_style AND h.id_company = a.id_company)
        LEFT JOIN 
            tr_status_produksi i
            ON (i.i_status_produksi = a.i_status_produksi)
        LEFT JOIN
            tr_divisi_new j
            ON (j.id = e.id_divisi)
        LEFT JOIN tr_product_base p ON (p.id = a.id_product_base_tambahan)
        LEFT JOIN tr_color q ON (q.i_color = p.i_color AND p.id_company = q.id_company)
        LEFT JOIN tr_size z ON z.id = a.id_size
        WHERE 
            a.id_company = '$idcompany'
            /* AND a.i_product_base = '$iproductbase' */
            AND a.id = '$id'
        ORDER BY    
            a.i_product_base
        ",
            FALSE
        );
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
        $dproductregister = null,
        $iclass,
        $dlaunch,
        $dstp,
        $id_product_base,
        $id_size,
        $id_size_old,
        $f_beli,
        $f_jual
    ) {

        $idcompany = $this->session->userdata('id_company');
        if ($vgrosir == "") {
            $vgrosir == 0;
        }

        $data    = array(
            'i_product_base'      => strtoupper($iproductbase),
            'i_product_wip'       => strtoupper($iproductbase),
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
            'n_panjang'           => $npanjang,
            'n_lebar'             => $nlebar,
            'n_tinggi'            => $ntinggi,
            'i_satuan_ukuran'     => $isatuanukuran,
            'n_berat'             => $nberat,
            'i_satuan_berat'      => $isatuanberat,
            'e_remark'            => $eremark,
            'd_update'            => current_datetime(),
            'id_class_product'    => $iclass,
            'id_product_base_tambahan' => $id_product_base,
            'id_size' => $id_size,
            'i_color_wip' => $icolor,
            'f_beli' => $f_beli,
            'f_jual' => $f_jual,
        );

        if ($dsuratpenawaran != null) {
            $data['d_surat_penawaran'] = $dsuratpenawaran;
        }

        if ($dproductregister != null) {
            $data['d_daftar'] = $dproductregister;
        }

        if ($dlaunch != null) {
            $data['d_launching'] = $dlaunch;
        }

        if ($dstp != null) {
            $data['d_stp'] = $dstp;
        }

        $this->db->where('id', $id);
        $this->db->update('tr_product_base', $data);

        // update or create product wip by id_product_base
        if (!$this->is_product_wip_exists($id)) {
            $sql = <<<SQL
                    INSERT INTO produksi.tr_product_wip (
                        i_product_wip, e_product_wipname, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id_product_base, f_beli, f_jual
                    ) 

                    SELECT i_product_base, e_product_basename, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id, f_beli, f_jual
                    FROM tr_product_base WHERE id = $id
            SQL;
            $this->db->query($sql);
        }

        $data_wip = [
            'i_product_wip' => strtoupper($iproductbase),
            'e_product_wipname' => strtoupper($eproductbasename),
            'i_color' => $icolor,
            'i_satuan_code' => $isatuancode,
            'i_brand' => $ibrand,
            'i_style' => $istyle,
            'id_size' => $id_size,
            'f_beli' => $f_beli,
            'f_jual' => $f_jual,
        ];
        $this->db->where('id_product_base', $id);
        $this->db->update('tr_product_wip', $data_wip);

        $id_material_beli = $this->db->query("SELECT id FROM tr_material WHERE id_product_base = $id");
        if ($id_material_beli->num_rows() <= 0 && $f_beli == 't') {
            $size = $this->db->query("SELECT i_size, e_size_name from tr_size where id = '$id_size' and id_company = $this->id_company and f_status = 't'")->row();
            $color_res = $this->db->query("SELECT i_color, e_color_name from tr_color where i_color = '$icolor' and id_company = $this->id_company and f_status = 't'")->row();
            $id_material = $this->mmaster->insert_material($iproductbase, $itypecode, $isatuancode, $eproductbasename, $eremark, $ikodekelompok, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $ikodegroupbarang, $ibrand, $istyle, $istatusproduksi, $dlaunch, $id, $color_res->e_color_name, $size->e_size_name, $color_res->i_color, $size->i_size);
        } else if ($id_material_beli->num_rows() > 0) {
            /* update f_status berdasarkan f_beli */
            $data_material = [
                'f_status' => $f_beli
            ];
            $this->db->where('id_product_base', $id);
            $this->db->update('tr_material', $data_material);
        }

        /** jika produk status f_beli = true maka update ke material */
        if ($f_beli == 't') {
            $sql = <<<SQL
                UPDATE tr_material SET i_kode_group_barang = '$ikodegroupbarang'
                WHERE id_product_base=$id
            SQL;
            $this->db->query($sql);
        }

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
                s.e_remark AS e_size_remark, p.e_status_produksi,
                b.i_color, s.i_size, concat(a.i_product_base, b.i_color, s.i_size) as kode_gabungan 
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
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            WHERE a.id_company = '$this->id_company' AND (
                i_product_base ilike '%$cari%' 
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            )
            ORDER BY 2
        "
        );
    }

    public function get_sizes($q = '')
    {
        $id_company = $this->session->userdata('id_company');

        $sql = <<<SQL
        SELECT * FROM tr_size WHERE id_company = '$id_company' and e_size_name ilike '%$q%' AND f_status = 't' ORDER BY e_size_name
        SQL;

        return $this->db->query($sql);
    }

    public function is_product_wip_exists($id_product_base)
    {
        $sql = <<<SQL
            SELECT * FROM tr_product_wip WHERE id_product_base = '$id_product_base'
        SQL;

        $query = $this->db->query($sql);
        return $query->num_rows() > 0;
    }

    public function get_list_color($asArray = true)
    {
        $sql = "SELECT i_color, e_color_name FROM tr_color WHERE id_company = $this->id_company AND f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_color;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_divisi($asArray = true)
    {
        $sql = "SELECT i_kode_divisi, e_nama_divisi FROM tr_divisi_new WHERE f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_kode_divisi;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_kategori($asArray = true)
    {
        $sql = <<<SQL
            SELECT i_kode_kelompok, e_nama_kelompok, b.e_nama_divisi  
            FROM tr_kelompok_barang a
            LEFT JOIN tr_divisi_new b ON b.id = a.id_divisi 
            WHERE id_company = $this->id_company AND a.f_status = 't' AND i_kode_group_barang = 'GRB0003'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_kode_kelompok;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_sub_kategori($asArray = true)
    {
        $sql = <<<SQL
                SELECT i_type_code, e_type_name, b.e_nama_kelompok, c.e_nama_divisi  
                FROM tr_item_type a
                INNER JOIN tr_kelompok_barang b ON b.i_kode_kelompok = a.i_kode_kelompok AND b.id_company = a.id_company
                LEFT JOIN tr_divisi_new c ON c.id = b.id_divisi 
                WHERE a.id_company = $this->id_company AND a.f_status = 't' AND a.i_kode_group_barang = 'GRB0003'
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_type_code;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_size($asArray = true)
    {
        $sql = "SELECT id, i_size, e_size_name FROM tr_size WHERE id_company = $this->id_company AND f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_size;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_brand($asArray = true)
    {
        $sql = "SELECT i_brand, e_brand_name FROM tr_brand WHERE id_company = $this->id_company AND f_status = 't'";

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_brand;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_series($asArray = true)
    {
        $sql = <<<SQL
                SELECT a.i_style, a.e_style_name, b.e_brand_name  
                FROM tr_style a
                INNER JOIN tr_brand b ON b.id = a.id_brand
                WHERE a.id_company = $this->id_company AND a.f_status = 't'
            SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_style;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_status_produksi($asArray = true)
    {
        $sql = "SELECT i_status_produksi, e_status_produksi FROM tr_status_produksi;";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->i_status_produksi;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }

    public function get_list_class_product($asArray = true)
    {
        $sql = "SELECT id, trim(REPLACE(e_class_name, id||'.', '')) e_class_name FROM tr_class_product WHERE f_status = 't'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            if ($asArray) {
                $list = [];
                foreach ($query->result() as $row) {
                    $list[] = $row->e_class_name;
                }
                return $list;
            }
            return $query;
        }
        return [];
    }


    public function get_list_product($id_company)
    {
        $sql = <<<SQL
            SELECT a.id, a.i_product_base, a.e_product_basename, b.e_color_name, c.e_size_name,
                f.e_nama_divisi, d.e_nama_kelompok, e.e_type_name,
                g.e_brand_name, h.e_style_name, i.e_status_produksi,
                trim(REPLACE(j.e_class_name, j.id||'.', '')) e_class_name, a.d_daftar, a.d_surat_penawaran, a.d_launching, a.d_stp,
                a.e_surat_penawaran, 
                CASE WHEN a.f_beli = 't' THEN 'Ya' ELSE 'Tidak' END AS f_beli, 
                CASE WHEN a.f_jual = 't' THEN 'Ya' ELSE 'Tidak' END AS f_jual, 
                CASE WHEN a.f_pareto = 't' THEN 'Ya' ELSE 'Tidak' END AS f_pareto, 
                a.v_unitprice, a.v_grosir,
                a.e_remark 
            FROM tr_product_base a
            INNER JOIN tr_color b on b.i_color = a.i_color AND b.id_company = a.id_company AND b.f_status = 't'
            LEFT JOIN tr_size c ON c.id = a.id_size AND c.f_status = 't'
            LEFT JOIN tr_kelompok_barang d ON d.i_kode_kelompok = a.i_kode_kelompok AND d.id_company = a.id_company AND d.f_status = 't'
            LEFT JOIN tr_item_type e ON e.i_kode_kelompok = d.i_kode_kelompok 
                AND e.i_type_code = a.i_type_code
                AND e.id_company = a.id_company 
                AND e.f_status = 't'
            LEFT JOIN tr_divisi_new f ON f.id = d.id_divisi
            LEFT JOIN tr_brand g ON g.i_brand = a.i_brand AND g.id_company = a.id_company 
            LEFT JOIN tr_style h ON h.id_brand = g.id AND h.i_style = a.i_style 
            LEFT JOIN tr_status_produksi i ON i.i_status_produksi = a.i_status_produksi 
            LEFT JOIN tr_class_product j ON j.id = a.id_class_product
            WHERE a.id_company = $id_company AND a.f_status = 't'
        SQL;
        return $this->db->query($sql);
    }

    public function get_duplicate_product_wip($id_company)
    {
        $sql = <<<SQL
            SELECT DISTINCT ON (b.id_product_base) b.id_product_base, b.id AS id_product_wip_old, a.id AS id_product_wip_new
            FROM (
                    SELECT id_product_base, id, i_product_wip, e_product_wipname, d_entry
                    FROM tr_product_wip 
                    WHERE id_company = $id_company AND id_product_base IN (
                        SELECT a.id_product_base
                        FROM tr_product_wip a
                        WHERE a.f_status = 't'
                        GROUP BY 1
                        HAVING count(a.id_product_base) > 1
                    )
                    ORDER BY id_product_base ASC, d_entry DESC 
            ) a
            INNER JOIN (
                    SELECT id_product_base, id, i_product_wip, e_product_wipname, d_entry
                    FROM tr_product_wip
                    WHERE id_company = $id_company AND id_product_base IN (
                        SELECT a.id_product_base
                        FROM tr_product_wip a
                        WHERE a.f_status = 't'
                        GROUP BY 1
                        HAVING count(a.id_product_base) > 1
                    )
                    ORDER BY id_product_base ASC, d_entry ASC
            ) b ON b.id_product_base = a.id_product_base,
            LATERAL (SELECT (a.id - b.id) AS selisih) l1
        SQL;

        return $this->db->query($sql);
    }

    public function remove_older_product_wip($id_product_wip_old, $id_product_wip_new)
    {
        $sql = <<<SQL
            UPDATE tm_mutasi_saldoawal_base_unitjahit SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_mutasi_saldoawal_base_unitjahit WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_mutasi_saldoawal_base_wip SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_mutasi_saldoawal_base_wip WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_fcjahit_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_fcjahit_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_uraianjahit_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_uraianjahit_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_panel SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_panel WHERE id_product_wip = $id_product_wip_old;

            UPDATE tm_panel_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_panel_item WHERE id_product_wip = $id_product_wip_old;

            UPDATE th_polacutting_new SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM th_polacutting_new WHERE id_product_wip = $id_product_wip_old;

            UPDATE tr_polacutting_new SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tr_polacutting_new WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_masuk_retur_wip_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_masuk_retur_wip_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_keluar_pengadaan_item_new SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_keluar_pengadaan_item_new WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_schedule_jahit_item_new SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_schedule_jahit_item_new WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_fccutting_detail SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_fccutting_detail WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_fccutting_detail_new SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_fccutting_detail_new WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_masuk_unitjahit_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_masuk_unitjahit_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_keluar_qcset_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_keluar_qcset_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_masuk_pengadaan_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_masuk_pengadaan_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_stb_material_cutting_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_stb_material_cutting_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_masuk_material_cutting_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_masuk_material_cutting_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_schedule_cutting_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_schedule_cutting_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_memo_permintaan_item SET id_product = $id_product_wip_new WHERE id_product = $id_product_wip_old;
            DELETE FROM tm_memo_permintaan_item WHERE id_product = $id_product_wip_old;

            UPDATE tm_retur_masuk_pengadaan_item SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_retur_masuk_pengadaan_item WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_keluar_pengadaan_material SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tm_keluar_pengadaan_material WHERE id_product_wip = $id_product_wip_old;


            UPDATE tm_retur_masuk_pengadaan_item_detail SET id_product = $id_product_wip_new WHERE id_product = $id_product_wip_old;
            DELETE FROM tm_retur_masuk_pengadaan_item_detail WHERE id_product = $id_product_wip_old;

            UPDATE tr_rfid_mapping SET id_product_wip = $id_product_wip_new WHERE id_product_wip = $id_product_wip_old;
            DELETE FROM tr_rfid_mapping WHERE id_product_wip = $id_product_wip_old;

            UPDATE tm_masuk_retur_wip_item_detail SET id_product = $id_product_wip_new WHERE id_product = $id_product_wip_old;
            DELETE FROM tm_masuk_retur_wip_item_detail WHERE id_product = $id_product_wip_old;

            DELETE FROM tr_product_wip WHERE id = $id_product_wip_old;
        SQL;

        $this->db->query($sql);
    }

    public function insert_conflict(
        $id,
        $e_product_basename,
        $i_product,
        $i_color,
        $null = null,
        $i_satuan_code,
        $i_kode_group_barang,
        $i_kode_kelompok,
        $i_type_code,
        $i_brand,
        $i_style,
        $i_status_produksi,
        $v_unitprice,
        $v_grosir,
        $e_surat_penawaran,
        $dsuratpenawaran,
        $npanjang = 0,
        $nlebar = 0,
        $ntinggi = 0,
        $isatuanukuran = null,
        $nberat = 0,
        $isatuanberat = null,
        $e_remark,
        $d_daftar,
        $id_class_product,
        $d_launching,
        $d_stp,
        $id_product_base = null,
        $id_size,
        $id_size_old = null,
        $f_beli,
        $f_jual,
        $id_company
    ) {
        $d_daftar = (trim($d_daftar) == '') ? 'NULL' : "'$d_daftar'";
        $d_launching = (trim($d_launching) == '') ? 'NULL' : "'$d_launching'";
        $d_stp = (trim($d_stp) == '') ? 'NULL' : "'$d_stp'";

        $sql = <<<SQL
            INSERT INTO tr_product_base (
                "i_product_base", "i_product_wip", "e_product_basename", "i_color", "i_satuan_code", "i_kode_group_barang", "i_kode_kelompok", "i_type_code", "i_brand", "i_style",
                "i_status_produksi", "v_unitprice", "v_grosir", "e_surat_penawaran", "n_panjang", "n_lebar", "n_tinggi", "i_satuan_ukuran", "n_berat", "i_satuan_berat", 
                "e_remark", "d_update", "id_class_product", "id_product_base_tambahan", "id_size", "i_color_wip", "f_beli", "f_jual",
                "d_daftar", "d_launching", "d_stp", "id_company"
            )
            VALUES(
                '$i_product', '$i_product', '$e_product_basename', '$i_color', '$i_satuan_code', '$i_kode_group_barang', '$i_kode_kelompok', '$i_type_code', '$i_brand', '$i_style',
                '$i_status_produksi', '$v_unitprice', '$v_grosir', '$e_surat_penawaran', '$npanjang', '$nlebar', '$ntinggi', '$isatuanukuran', '$nberat', '$isatuanberat',
                '$e_remark', 'NOW()', '$id_class_product', null, '$id_size', '$i_color', '$f_beli', '$f_jual',
                $d_daftar, $d_launching, $d_stp, $id_company
            )
            ON CONFLICT (i_product_base, i_color, id_company, id_size)
            DO NOTHING
        SQL;

        $this->db->query($sql);

        // update or create product wip by id_product_base
        if (!$this->is_product_wip_exists($id)) {
            $sql = <<<SQL
                    INSERT INTO produksi.tr_product_wip (
                        i_product_wip, e_product_wipname, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id_product_base, f_beli, f_jual
                    ) 

                    SELECT i_product_base, e_product_basename, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id, f_beli, f_jual
                    FROM tr_product_base WHERE id = $id
            SQL;
            $this->db->query($sql);
        }

        $data_wip = [
            'i_product_wip' => strtoupper($i_product),
            'e_product_wipname' => strtoupper($e_product_basename),
            'i_color' => $i_color,
            'i_satuan_code' => $i_satuan_code,
            'i_brand' => $i_brand,
            'i_style' => $i_style,
            'id_size' => $id_size,
            'f_beli' => $f_beli,
            'f_jual' => $f_jual,
        ];
        $this->db->where('id_product_base', $id);
        $this->db->update('tr_product_wip', $data_wip);

        $id_material_beli = $this->db->query("SELECT id FROM tr_material WHERE id_product_base = $id");
        if ($id_material_beli->num_rows() <= 0 && $f_beli == 't') {
            $size = $this->db->query("SELECT i_size, e_size_name from tr_size where id = '$id_size' and id_company = $this->id_company and f_status = 't'")->row();
            $color_res = $this->db->query("SELECT i_color, e_color_name from tr_color where i_color = '$i_color' and id_company = $this->id_company and f_status = 't'")->row();
            $id_material = $this->mmaster->insert_material($i_product, $i_type_code, $i_satuan_code, $e_product_basename, $e_remark, $i_kode_kelompok, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $i_kode_group_barang, $i_brand, $i_style, $i_status_produksi, $d_launching, $id, $color_res->e_color_name, $size->e_size_name, $color_res->i_color, $size->i_size);
        } else if ($id_material_beli->num_rows() > 0) {
            /* update f_status berdasarkan f_beli */
            $data_material = [
                'f_status' => $f_beli
            ];
            $this->db->where('id_product_base', $id);
            $this->db->update('tr_material', $data_material);
        }

        /** jika produk status f_beli = true maka update ke material */
        if ($f_beli == 't') {
            $sql = <<<SQL
                UPDATE tr_material SET i_kode_group_barang = '$i_kode_group_barang'
                WHERE id_product_base=$id
            SQL;
            $this->db->query($sql);
        }
    }

    public function update_skip(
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
        $dproductregister = null,
        $iclass,
        $dlaunch,
        $dstp,
        $id_product_base,
        $id_size,
        $id_size_old,
        $f_beli,
        $f_jual,
        $f_pareto
    ) {
        $idcompany = $this->session->userdata('id_company');
        if ($vgrosir == "") {
            $vgrosir == 0;
        }

        /* validasi data yg akan di update sudah ada */
        $sql = "SELECT * FROM tr_product_base WHERE i_product_base='" . strtoupper($iproductbase) . "' AND i_color='" . $icolor . "' AND id_company=" . $idcompany . " AND id_size=" . $id_size . " AND id <> $id;";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            return;
        }

        $data    = array(
            'i_product_base'      => strtoupper($iproductbase),
            'i_product_wip'       => strtoupper($iproductbase),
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
            'n_panjang'           => $npanjang,
            'n_lebar'             => $nlebar,
            'n_tinggi'            => $ntinggi,
            'i_satuan_ukuran'     => $isatuanukuran,
            'n_berat'             => $nberat,
            'i_satuan_berat'      => $isatuanberat,
            'e_remark'            => $eremark,
            'd_update'            => current_datetime(),
            'id_class_product'    => $iclass,
            'id_product_base_tambahan' => $id_product_base,
            'id_size' => $id_size,
            'i_color_wip' => $icolor,
            'f_beli' => $f_beli,
            'f_jual' => $f_jual,
            'f_pareto' => $f_pareto
        );

        if ($dsuratpenawaran != null) {
            $data['d_surat_penawaran'] = $dsuratpenawaran;
        }

        if ($dproductregister != null) {
            $data['d_daftar'] = $dproductregister;
        }

        if ($dlaunch != null) {
            $data['d_launching'] = $dlaunch;
        }

        if ($dstp != null) {
            $data['d_stp'] = $dstp;
        }

        $this->db->where('id', $id);
        $this->db->update('tr_product_base', $data);

        // update or create product wip by id_product_base
        if (!$this->is_product_wip_exists($id)) {
            $sql = <<<SQL
                    INSERT INTO produksi.tr_product_wip (
                        i_product_wip, e_product_wipname, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id_product_base, f_beli, f_jual
                    ) 

                    SELECT i_product_base, e_product_basename, i_supplier, i_type_code, i_kode_group_barang, i_satuan_code, i_kode_kelompok, i_brand, i_style, i_color, i_status_produksi, i_satuan_berat, i_satuan_ukuran, n_panjang, n_lebar, n_tinggi, n_berat, f_status, e_remark, d_entry, d_update, id_company, id_size, id, f_beli, f_jual
                    FROM tr_product_base WHERE id = $id
            SQL;
            $this->db->query($sql);
        }

        $data_wip = [
            'i_product_wip' => strtoupper($iproductbase),
            'e_product_wipname' => strtoupper($eproductbasename),
            'i_color' => $icolor,
            'i_satuan_code' => $isatuancode,
            'i_brand' => $ibrand,
            'i_style' => $istyle,
            'id_size' => $id_size,
            'f_beli' => $f_beli,
            'f_jual' => $f_jual,
        ];
        $this->db->where('id_product_base', $id);
        $this->db->update('tr_product_wip', $data_wip);

        $id_material_beli = $this->db->query("SELECT id FROM tr_material WHERE id_product_base = $id");
        if ($id_material_beli->num_rows() <= 0 && $f_beli == 't') {
            $size = $this->db->query("SELECT i_size, e_size_name from tr_size where id = '$id_size' and id_company = $this->id_company and f_status = 't'")->row();
            $color_res = $this->db->query("SELECT i_color, e_color_name from tr_color where i_color = '$icolor' and id_company = $this->id_company and f_status = 't'")->row();
            $id_material = $this->mmaster->insert_material($iproductbase, $itypecode, $isatuancode, $eproductbasename, $eremark, $ikodekelompok, $npanjang, $nlebar, $ntinggi, $nberat, $isatuanberat, $isatuanukuran, $ikodegroupbarang, $ibrand, $istyle, $istatusproduksi, $dlaunch, $id, $color_res->e_color_name, $size->e_size_name, $color_res->i_color, $size->i_size);
        } else if ($id_material_beli->num_rows() > 0) {
            /* update f_status berdasarkan f_beli */
            $data_material = [
                'f_status' => $f_beli
            ];
            $this->db->where('id_product_base', $id);
            $this->db->update('tr_material', $data_material);
        }

        /** jika produk status f_beli = true maka update ke material */
        if ($f_beli == 't') {
            $sql = <<<SQL
                UPDATE tr_material SET i_kode_group_barang = '$ikodegroupbarang'
                WHERE id_product_base=$id
            SQL;
            $this->db->query($sql);
        }
    }
}

/* End of file Mmaster.php */