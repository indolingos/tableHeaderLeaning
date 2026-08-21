<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $idcompany  = $this->session->userdata('id_company');
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "AND d_keluar_qc BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        /* $cek = $this->db->query("
                                    SELECT
                                        i_bagian
                                    FROM
                                        tm_keluar_qc
                                    WHERE
                                        i_status <> '5'
                                        AND id_company = '" . $this->session->userdata('id_company') . "'
                                        $where
                                        AND i_bagian IN (
                                            SELECT
                                                i_bagian
                                            FROM
                                                tr_departement_cover
                                            WHERE
                                                i_departement = '" . $this->session->userdata('i_departement') . "'
                                                AND id_company = '" . $this->session->userdata('id_company') . "'
                                                AND username = '" . $this->session->userdata('username') . "')
                                ", FALSE);
        if ($this->session->userdata('i_departement') == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (SELECT
                            i_bagian
                        FROM
                            tr_departement_cover
                        WHERE
                            i_departement = '" . $this->session->userdata('i_departement') . "'
                            AND id_company = '" . $this->session->userdata('id_company') . "'
                            AND username = '" . $this->session->userdata('username') . "')";
            }
        } */

        $sql = "WITH CTE AS (SELECT DISTINCT
                    0 as no,
                    a.id,
                    a.i_keluar_qc,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as d_keluar_qc,
                    a.i_tujuan,
                    CASE 
                        WHEN b.id_company = $this->id_company THEN CONCAT (ab.e_bagian_name, ' - ', ac.name)
                        ELSE ab.e_bagian_name
                    END AS e_bagian_name,
                    concat (b.e_bagian_name, ' - ', c2.name) e_bagian_tujuan,
                    cc.e_jenis_name,
                    a.e_remark,
                    a.id_company,
                    a.i_status,
                    c.e_status_name,
                    a.i_bagian,
                    c.label_color,
                    f.i_level,
                    l.e_level_name,
                    k.id_closing,
                    b.id_company as id_company_tujuan,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto,
                    '$i_menu' as i_menu,
                    '$folder' AS folder,
                    a.f_printed, a.n_print
                FROM tm_keluar_qc a 
                JOIN tr_bagian b ON (b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_tujuan) 
                JOIN tr_bagian ab ON (ab.i_bagian = a.i_bagian AND ab.id_company = a.id_company AND (ab.i_type IN ('12', '10', '36') /*AND ab.id_company = 22*/)) 
                JOIN public.company ac ON ac.id = ab.id_company
                JOIN tr_status_document c ON (a.i_status = c.i_status)   
                JOIN tr_jenis_barang_keluar cc ON (cc.id = a.id_jenis_barang_keluar)     
                LEFT JOIN public.company c2 ON c2.id = a.id_company_tujuan                    
                LEFT JOIN tr_menu_approve f ON (a.i_approve_urutan = f.n_urut AND f.i_menu = '$i_menu')
                LEFT JOIN public.tr_level l ON (f.i_level = l.i_level)
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                        a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_keluar_qc, 'yyyymm'))
                    WHERE (a.id_company = '$idcompany' OR b.id_company = '$idcompany')
                        AND a.i_status <> '5'
                        /* AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->i_departement'
                        AND username = '$this->username'
                        AND id_company = $this->id_company) */
                    $where
                ORDER BY a.id DESC
            )
            SELECT no, id, i_keluar_qc, d_keluar_qc, i_tujuan, e_bagian_name, e_bagian_tujuan, e_jenis_name,
                e_remark, id_company, i_status, e_status_name, i_bagian, label_color, i_level, e_level_name, id_closing,
                id_company_tujuan, dfrom, dto, i_menu, folder, f_printed, n_print
            FROM CTE 
            ORDER BY CASE WHEN i_status = '2' THEN 0 ELSE 1 END, id DESC
            ";

        $datatables->query($sql, false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_keluar_qc'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $is_sj = (strpos(strtolower($i_document), 'stb') !== false) ? true : false;
                $printed = ($f_printed == 't');
                if ($printed) {
                    $label = 'info';
                    $text  = "Sudah {$n_print}X";
                } else {
                    $label = 'danger';
                    $text  = 'Belum';
                }
                // batal
                if ($i_status == '9' || $i_status == '4') {
                    $label = '';
                    $text = '';
                }
            } else {
                $label = 'inverse';
                $text  = 'Closing';
            }

            return "<span class=\"label label-{$label} label-rouded\">{$text}</span>";
        });

        $datatables->add('action', function ($data) {
            $id           = trim($data['id']);
            $id_company         = $data['id_company'];
            $id_company_tujuan         = $data['id_company_tujuan'];
            $i_status     = trim($data['i_status']);
            $itujuan      = trim($data['i_tujuan']);
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_level      = $data['i_level'];
            $i_bagian = $data['i_bagian'];
            $id_closing = $data['id_closing'];

            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye mr-2 fa-lg text-success'></i></a>";
            }
            if ($id_closing == null && ($id_company == $id_company_tujuan || $this->id_company == $id_company)) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt mr-2 fa-lg'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box mr-2 fa-lg text-primary'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }

                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    //$data .= "<a href=\"#\" title='Print Barcode' onclick='cetak_barcode($id); return false;'><i class='ti-printer text-info mr-3 fa-lg'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
        $datatables->hide('id_company_tujuan');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('i_tujuan');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');

        return $datatables->generate();
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus_20211216($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);
    }

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("SELECT i_bagian, id_jenis_barang_keluar FROM tm_keluar_qc WHERE id = $id")->row();
        $ibagian = $getData->i_bagian;
        $jenis_barang = $getData->id_jenis_barang_keluar;

        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            SELECT a.id_product as id_product_base, a.n_quantity_product, b.i_product_base
            FROM tm_keluar_qc_item a
            INNER JOIN tr_product_base b ON a.id_product =  b.id
            WHERE a.id_keluar_qc = $id")->result();

        foreach ($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT 
                CASE
                    WHEN $jenis_barang = 1 THEN n_saldo_akhir
                    ELSE n_saldo_akhir_repair
                END AS n_saldo_akhir
                FROM produksi.f_mutasi_stock_packing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_product_base = '$product->id_product_base'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->n_quantity_product > $cek_saldo_product->n_saldo_akhir) {
                return $product->i_product_base;
            }
        }

        return true;
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_keluar_qc a
				JOIN tr_menu_approve b on (b.i_menu = '$this->i_menu')
				WHERE a.id = '$id'
				GROUP BY 1,2", FALSE)->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' AND i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );

                    /** UPDATE RFID SESUAI COMPANY TUJUAN */
                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_keluar_qc'")->result();
                    $tujuan = $this->db->query("SELECT a.id_company_tujuan, b.f_rfid
                                                FROM tm_keluar_qc a
                                                LEFT JOIN public.company b ON a.id_company_tujuan = b.id 
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_company_tujuan, $rfid->i_rfid]);
                            }
                        }
                    }
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_qc');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);

        // if($data['i_status'] == '6') {
        /** generate tr_proses */
        // $this->generate_tr_proses($id);
        // }
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
      $this->db->from('tr_bagian a');
      $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
      $this->db->where('i_departement', $this->session->userdata('i_departement'));
      $this->db->where('username', $this->session->userdata('username'));
      $this->db->where('a.id_company', $this->session->userdata('id_company'));
      $this->db->order_by('e_bagian_name');
      return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_qc');
        $this->db->from('tm_keluar_qc');
        $this->db->where('i_keluar_qc', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function jeniskeluar()
    {
        $ids = ['1', '2'];
        $this->db->where_in('id', $ids);
        return $this->db->get("tr_jenis_barang_keluar");
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan)
    {
        //var_dump($thbl);
        $id_company = $this->id_company;
        // $cek = $this->db->query("
        // SELECT 
        //     a.i_bagian,
        //     b.e_no_doc as kode
        // FROM
        //     tr_tujuan_menu a
        // INNER JOIN
        //     tr_kategori_jahit b 
        //     ON (b.id = a.id_kategori)
        // WHERE
        //     id_company = '$id_company'
        //     AND a.i_menu = '$this->i_menu'
        //     AND i_bagian = '$itujuan'
        // ");

        $sql = "SELECT a.i_bagian, b.i_keluar_qc as kode
                FROM tr_tujuan_menu a
                INNER JOIN tm_keluar_qc b ON (b.id = a.id_kategori)
                WHERE id_company = '$id_company'
                    AND a.i_menu = '$this->i_menu'
                    AND i_bagian = '$itujuan'";

        $cek = $this->db->query($sql);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STB';
        }
        $count = strlen($kode);
        $start = $count + 2;
        $sub   = $count + 7;
        $query  = $this->db->query("
            SELECT
                max(substring(i_keluar_qc, $sub, 4)) AS max
            FROM
                tm_keluar_qc
            WHERE to_char (d_keluar_qc, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND i_tujuan = '$itujuan'
            AND id_company = '$id_company'
            AND substring(i_keluar_qc, 1, $count) = '$kode'
            AND substring(i_keluar_qc, $start, 2) = substring('$thbl', 1, 2)
        ", false);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 4) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "0001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc');
        return $this->db->get()->row()->id + 1;
    }

    public function runningiditem()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_qc_item');
        return $this->db->get()->row()->id;
    }

    public function tujuan($i_menu, $idcompany)
    {
        $sql = "SELECT a.*, b.id AS id_bagian, b.e_bagian_name, c.name, c.id AS id_company_tujuan
                FROM tr_tujuan_menu a
                JOIN tr_bagian b ON a.i_bagian = b.i_bagian
                JOIN public.company c ON c.id = b.id_company
                WHERE a.i_menu = '$i_menu'
                    AND a.id_company = '$idcompany'
                    ORDER BY CASE WHEN c.id = $idcompany THEN 0 ELSE 1 END ASC, 
                    a.i_bagian ASC";

        return $this->db->query($sql);
    }

    public function get_list_tujuan($q = '', $i_bagian, $id_company, $i_menu)
    {
        /**
         * kondisi list bagian tujuan,
         * jika pengirim nya punya id type makloon makan tampilkan semua company,
         * jika tidak, maka hanya company nya tersebut.
         */
        // $sql = <<<SQL
        //     SELECT
        //         b.id AS id_bagian,
        //         b.e_bagian_name,
        //         c.name
        //     FROM tr_tujuan_menu a
        //     LEFT JOIN tr_bagian pengirim ON pengirim.i_bagian = '$i_bagian' AND pengirim.id_company = a.id_company
        //     INNER JOIN tr_bagian b ON b.i_type = '04' 
        //         AND b.id_company = (
        //             CASE 
        //                 WHEN pengirim.id_type_makloon IS NOT NULL 
        //                 THEN b.id_company 
        //                 ELSE $id_company 
        //             END
        //         )
        //         AND b.f_status = 't'
        //     JOIN public.company c ON c.id = b.id_company
        //     WHERE
        //         a.i_menu = '$i_menu'
        //         AND a.id_company = $id_company
        //         AND (c.name ILIKE '%$q%' OR b.e_bagian_name ILIKE '%$q%')
        //         /** kondisi CIA, dari packing only allow ke Gudang pusat */
        //         AND (CASE WHEN a.id_company = 27 THEN b.i_lokasi = '00' ELSE TRUE END)
        //     ORDER BY
        //         CASE
        //             WHEN c.id = $id_company THEN 0
        //             ELSE 1
        //         END ASC,
        //         a.i_bagian ASC
        // SQL;

        $sql = <<<SQL
            SELECT a.id AS id_bagian, a.e_bagian_name, b.name
            FROM tr_bagian a
            INNER JOIN public.company b ON (b.id = a.id_company)
            WHERE a.f_status = TRUE AND a.f_pusat = TRUE AND a.i_type = '04' AND b.f_status = TRUE 
            AND (b.name ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
            ORDER BY CASE WHEN b.id = $this->id_company THEN 0 ELSE 1 END ASC, b.short ASC
        SQL;

        return $this->db->query($sql);
    }

    public function dataproduct($cari, $itujuan = null)
    {
        $idcompany  = $this->session->userdata('id_company');

        if ($itujuan != null) {
            $query = $this->get_bagian_by_id($itujuan);
            $idcompany = $query->row()->id_company;
        }

        return $this->db->query("    
                                    SELECT  
                                        a.id,
                                        a.i_product_base,
                                        a.e_product_basename,
                                        a.i_color,
                                        b.e_color_name,
                                        s.e_remark AS e_size_remark
                                    FROM
                                        tr_product_base a
                                    INNER JOIN tr_color b ON b.i_color = a.i_color AND a.id_company = b.id_company
                                    LEFT JOIN tr_size s ON s.id = a.id_size
                                    WHERE a.id_company = '$idcompany' AND a.f_status = 't' AND a.f_hidden = 'f'
                                    AND
                                        (upper(a.i_product_base) LIKE '%$cari%'
                                        OR upper(a.e_product_basename) LIKE '%$cari%') 
                                ", FALSE);
    }

    public function getproduct($eproduct)
    {
        $idcompany  = $this->session->userdata('id_company');

        // return $this->db->query("            
        //                             SELECT 
        //                                 a.id as id_product, 
        //                                 a.i_product_base,
        //                                 a.e_product_basename,
        //                                 b.id as id_color,
        //                                 a.i_color,
        //                                 b.e_color_name
        //                             FROM
        //                                 tr_product_base a
        //                             INNER JOIN tr_color b ON
        //                                 (b.i_color = a.i_color AND a.id_company = b.id_company)
        //                             WHERE
        //                                 a.id_company = '$idcompany'
        //                             AND 
        //                                 a.id = '$eproduct'
        //                         ", FALSE);

        $sql = "SELECT tpb.id AS id_product, tpb.i_product_base, tpb.e_product_basename, tc.id AS id_color, 
                tpb.i_color, tc.e_color_name, s.e_remark AS e_size_remark
                FROM tr_product_base tpb
                INNER JOIN tr_color tc ON tc.i_color = tpb.i_color AND tc.id_company = tpb.id_company
                LEFT JOIN tr_size s ON s.id = tpb.id_size
                WHERE tpb.id = '$eproduct'";

        return $this->db->query($sql);
    }

    public function getproduct_bundling($eproduct, $ibagian)
    {
        $idcompany = $this->session->userdata("id_company");
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        return $this->db->query("SELECT 
                ab.id as id_product, 
                ab.i_product_base,
                ab.e_product_basename,
                b.id as id_color,
                ab.i_color,
                b.e_color_name,
                s.e_remark AS e_size_remark,
                a.n_qty,
                CASE
                    WHEN c.n_saldo_akhir IS NULL THEN 0 
                    WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                END AS saldo_akhir
            FROM
                tr_product_bundling_item a
            INNER JOIN tr_product_bundling aa ON
                (aa.id = a.id_product_bundling)
            INNER JOIN tr_product_base ab on
                (ab.id = a.id_product_base and ab.id_company = $idcompany)
            INNER JOIN tr_color b ON
                (b.i_color = ab.i_color AND ab.id_company = b.id_company)
            LEFT JOIN tr_size s ON s.id = ab.id_size
            LEFT JOIN (
                SELECT * 
                FROM produksi.f_mutasi_stock_packing(
                                            $idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian'
                                            )
            ) c ON (c.id_product_base = a.id_product_base AND c.id_company = '$idcompany')
            WHERE
                aa.id_product_base= '$eproduct';", FALSE);
    }

    // public function getstok($idproduct, $ibagian)
    // {
    //     $idcompany = $this->session->userdata('id_company');
    //     $today = date('Y-m-d');
    //     $jangkaawal = date('Y-m-01');
    //     $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
    //     $periode = date('Ym');

    //     $sql = "SELECT DISTINCT a.id,
    //                 CASE
    //                     WHEN c.n_saldo_akhir IS NULL THEN 0 
    //                     WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
    //                 END AS saldo_akhir
    //             FROM tr_product_base a
    //             INNER JOIN tr_color b ON (
    //                                     a.i_color = b.i_color AND a.id_company = b.id_company
    //                                     )
    //             LEFT JOIN (
    //                         SELECT * 
    //                         FROM produksi.f_mutasi_stock_packing(
    //                                                     $idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian'
    //                                                     )
    //                     ) c ON (c.id_product_base = a.id AND c.id_company = '$idcompany')
    //             WHERE a.id = '$idproduct'
    //                 AND a.id_company = '$idcompany'
    //                 AND a.f_status = 't'
    //                 AND b.f_status = 't'
    //             ORDER BY a.id ASC";

    //     // var_dump($sql); die();

    //     return $this->db->query($sql,FALSE);
    // }

    public function getstok($idproduct, $ibagian, $itujuan = null, $ijenis = 1, $d_document=null)
    {
        $idcompany = $this->session->userdata('id_company');
        // if ($itujuan != null) {
        //     $query = $this->get_bagian_by_id($itujuan);
        //     $idcompany = $query->row()->id_company;
        //     $ibagian = $query->row()->i_bagian;
        // }

        /** default parameter */
        $today = date('Y-m-d');
        $periode = date('Ym');
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $dfrom = date('Y-m-01', strtotime($today));
        $dto = date('Y-m-d', strtotime($today));
        // $jangkaawal = date('Y-m-01');
        // $jangkaakhir = date('Y-m-d', strtotime("-1 days"));

        if ($d_document != null) {
            $d_document = date('Y-m-d', strtotime($d_document));
            $dfrom = date('Y-m-01', strtotime($d_document));
            $dto = date('Y-m-d', strtotime($d_document));
        }

        /* $sql = "SELECT DISTINCT a.id,
                    CASE
                        WHEN c.n_saldo_akhir IS NULL THEN 0 
                        WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                    END AS saldo_akhir
                FROM tr_product_base a
                INNER JOIN tr_color b ON (
                                        a.i_color = b.i_color AND a.id_company = b.id_company
                                        )
                LEFT JOIN (
                            SELECT * 
                            FROM produksi.f_mutasi_stock_packing(
                                                        $idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian'
                                                        )
                        ) c ON (c.id_product_base = a.id AND c.id_company = '$idcompany')
                WHERE a.id = '$idproduct'
                    -- AND a.id_company = '$idcompany'
                    AND a.f_status = 't'
                    AND b.f_status = 't'
                ORDER BY a.id ASC";

        // var_dump($sql); die();

        return $this->db->query($sql,FALSE); */

        $sql = "SELECT DISTINCT a.id,                     
                CASE 
                    WHEN c.n_saldo_akhir IS NULL THEN 0 
                    WHEN c.n_saldo_akhir < 0 THEN 0 
                    ELSE c.n_saldo_akhir 
                END AS n_saldo_akhir,
                CASE 
                    WHEN c.n_saldo_akhir_repair IS NULL THEN 0 
                    WHEN c.n_saldo_akhir_repair < 0 THEN 0 
                    ELSE c.n_saldo_akhir_repair 
                END AS n_saldo_akhir_repair
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                a.i_color = b.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN ( 
                SELECT * FROM produksi.f_mutasi_stock_packing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$dto', '$ibagian')
            ) c ON (c.id_product_base = a.id AND c.id_company = '$idcompany')
            WHERE a.id = '$idproduct'
            AND a.f_status = 't'
            AND b.f_status = 't'
            ORDER BY a.id ASC ";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_company_tujuan = $idcompany;

        if (intval($itujuan) >= 1) {
            $query = $this->get_bagian_by_id($itujuan);
            $itujuan = $query->row()->i_bagian;
            $id_company_tujuan = $query->row()->id_company;
        }

        $data = array(
            'id_company'        => $idcompany,
            'id'                => $id,
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            'i_tujuan'          => $itujuan,
            'e_remark'          => $eremark,
            'd_entry'           => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_company_tujuan' => $id_company_tujuan
        );
        $this->db->insert('tm_keluar_qc', $data);
    }

    public function insertdetail($id, $iproduct, $icolor, $nqtyproduct, $edesc)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc'      => $id,
            'id_product'        => $iproduct,
            'id_color'          => $icolor,
            'n_quantity_product' => $nqtyproduct,
            'n_sisa'            => $nqtyproduct,
            'id_company'        => $idcompany,
            'e_remark'          => $edesc,
        );
        // var_dump($data); die();
        $this->db->insert('tm_keluar_qc_item', $data);
    }

    public function insertbundling($id, $iditem, $iproduct, $nqtyproduct)
    {
        $idcompany  = $this->session->userdata('id_company');
        $data = array(
            'id_keluar_qc' => $id,
            'id_keluar_qc_item'      => $iditem,
            'id_product'        => $iproduct,
            'n_quantity_bundling' => $nqtyproduct,
            'id_company'        => $idcompany,
        );
        $this->db->insert('tm_keluar_qc_bundling', $data);
    }

    public function cek_data($id, $idcompany)
    {
        $sql = "SELECT
                    a.id,
                    a.i_keluar_qc,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as d_keluar_qc,
                    a.i_bagian,
                    tb.i_bagian AS i_tujuan,
                    concat(c.short, ' - ', tb.e_bagian_name) AS e_tujuan_name,
                    a.i_status,
                    a.e_remark,
                    a.id_jenis_barang_keluar,
                    a.e_remark_scan,
                    tb.id AS id_tujuan
                FROM tm_keluar_qc a
                LEFT JOIN tr_bagian tb ON tb.i_bagian = a.i_tujuan AND tb.id_company = a.id_company_tujuan
                LEFT JOIN public.company c ON c.id = a.id_company_tujuan
                WHERE a.id = '$id'
                /* AND a.id_company = '$idcompany' */ ";

        return $this->db->query($sql, FALSE);
    }

    public function cek_data_print($id, $idcompany)
    {
        $sql = "SELECT
                    a.id,
                    a.i_keluar_qc AS i_document,
                    to_char(a.d_keluar_qc, 'dd-mm-yyyy') as date_document,
                    a.i_bagian,
                    b2.id AS i_tujuan,
                    a.i_status,
                    a.e_remark,
                    a.id_jenis_barang_keluar,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c.name AS e_company_receive_name
                FROM tm_keluar_qc a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_company_tujuan
                INNER JOIN public.company c ON c.id = a.id_company_tujuan
                WHERE a.id = '$id'
                /* AND a.id_company = '$idcompany' */ ";

        // var_dump($sql); die();

        return $this->db->query($sql, FALSE);
    }

    public function cek_datadetail($id, $idcompany)
    {
        $ibagian = $this->db->query("SELECT i_bagian FROM tm_keluar_qc WHERE id = $id")->row()->i_bagian;
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = "SELECT DISTINCT
                a.no_urut_unity,
                a.id,
                a.id_keluar_qc,
                a.id_product,
                b.i_product_base,
                b.e_product_basename,
                a.id_color,
                c.i_color,
                c.e_color_name,
                a.n_quantity_product,
                a.e_remark,
                st.e_satuan_name,
                ss.e_remark AS e_size_remark,
                CASE 
                    WHEN d.i_status = '6' THEN (
                        CASE 
                            WHEN s.n_saldo_akhir IS NULL THEN 0 
                            WHEN (s.n_saldo_akhir + a.n_quantity_product) < 0 THEN 0 
                        ELSE (s.n_saldo_akhir + a.n_quantity_product)
                    END) 
                ELSE (
                    CASE
                        WHEN s.n_saldo_akhir IS NULL THEN 0 
                        WHEN s.n_saldo_akhir < 0 THEN 0 ELSE s.n_saldo_akhir
                    END) END AS saldo_akhir,
                CASE WHEN pb.id_product_base IS NULL THEN false ELSE true END as is_product_bundling
            FROM tm_keluar_qc_item a 
                JOIN tm_keluar_qc d ON a.id_keluar_qc = d.id 
                JOIN tr_product_base b ON a.id_product = b.id
                JOIN tr_color c ON c.i_color = b.i_color AND c.id_company = b.id_company
                LEFT JOIN (
                        SELECT * 
                        FROM produksi.f_mutasi_stock_packing($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                        ) s ON (
                            s.id_product_base = a.id_product AND s.id_company = '$idcompany'
                            )
                LEFT JOIN tr_satuan st ON st.i_satuan_code = b.i_satuan_code AND st.id_company = b.id_company
                LEFT JOIN tr_size ss ON ss.id = b.id_size
                LEFT JOIN tr_product_bundling pb ON pb.id_product_base = a.id_product
            WHERE a.id_keluar_qc = '$id' 
                /* AND d.id_company = '$idcompany' */
                ORDER BY no_urut_unity ASC, a.id";

        // var_dump($sql); 

        return $this->db->query($sql);
    }

    public function view_databundling($id, $company, $ibagian)
    {
        $idcompany = $this->session->userdata("id_company");
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = <<<SQL
        SELECT DISTINCT j.*, a.id_product AS id_product_item,  k.i_product_base, k.e_product_basename, l.e_color_name, s.e_remark AS e_size_remark, CASE WHEN pb.id_product_base IS NULL THEN 0 ELSE pb.n_qty END as n_qty_bundling_master,
        CASE
            WHEN c.n_saldo_akhir IS NULL THEN 0 
            WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
        END AS saldo_akhir
        FROM tm_keluar_qc_bundling j
        INNER JOIN tm_keluar_qc_item a ON (a.id = j.id_keluar_qc_item)
        JOIN tr_product_base k ON j.id_product = k.id AND j.id_company = k.id_company
        JOIN tr_color l ON k.i_color = l.i_color AND j.id_company = l.id_company
        LEFT JOIN tr_size s ON s.id = k.id_size
        LEFT JOIN tr_product_bundling_item pb ON pb.id_product_base = j.id_product
        LEFT JOIN (
            SELECT * 
            FROM produksi.f_mutasi_stock_packing(
                                        $idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian'
                                        )
        ) c ON (c.id_product_base = j.id_product AND c.id_company = '$idcompany')
        WHERE
            a.id_keluar_qc = '$id' 
            /* AND j.id_company = '$company' */
        ORDER BY 3, j.id_product
        SQL;

        return $this->db->query($sql);
    }

    public function updateheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $eremark)
    {
        $idcompany  = $this->session->userdata('id_company');
        $id_company_tujuan = $idcompany;

        if (intval($itujuan) >= 1) {
            $query = $this->get_bagian_by_id($itujuan);
            $itujuan = $query->row()->i_bagian;
            $id_company_tujuan = $query->row()->id_company;
        }

        $data = array(
            'i_keluar_qc'       => $ibonk,
            'd_keluar_qc'       => $datebonk,
            'i_bagian'          => $ibagian,
            // 'i_tujuan'          => $itujuan,
            'e_remark'          => $eremark,
            'd_update'          => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'id_company_tujuan' => $id_company_tujuan
        );
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);
    }

    public function deletedetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_item');
    }
    public function deletebundling($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->where('id_keluar_qc', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_keluar_qc_bundling');
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function get_bagian_by_id($id_bagian)
    {
        $this->db->select();
        $this->db->from('tr_bagian');
        $this->db->where('id', $id_bagian);
        return $this->db->get();
    }

    public function get_bagian_by_i_bagian($i_bagian, $id_company)
    {
        $this->db->select();
        $this->db->from('tr_bagian');
        $this->db->where('i_bagian', $i_bagian);
        $this->db->where('id_company', $id_company);
        return $this->db->get();
    }

    public function generate_nomor_dokumen($bagian, $itujuan, $tanggal = null)
    {
        $id_company = $this->id_company;
        $id_company_tujuan = $id_company;

        if (intval($itujuan) >= 1) {
            $query = $this->get_bagian_by_id($itujuan);
            $itujuan = $query->row()->i_bagian;
            $id_company_tujuan = $query->row()->id_company;
        }

        $kode = 'STB';
        $where = "AND id_company_tujuan = '$id_company_tujuan'";

        if ($id_company_tujuan != $id_company) {
            $kode = 'SJ';
            $where = "AND NOT id_company_tujuan = '$id_company'";
        }

        $where_tanggal = " AND to_char(d_keluar_qc, 'yyyy-mm') = to_char(now(), 'yyyy-mm')";
        $periode = date('ym');
        if ($tanggal != null) {
            $e_periode = date('Y-m', strtotime($tanggal));
            $where_tanggal = " AND to_char(d_keluar_qc, 'yyyy-mm') = '$e_periode'";
            $periode = date('ym', strtotime($tanggal));
        }

        $sql = "SELECT count(*) FROM tm_keluar_qc tkq
                    WHERE i_bagian = '$bagian'
                    AND id_company = '$id_company'
                    $where 
                    $where_tanggal 
                    AND i_status <> '5'";

        // var_dump($sql); die();

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%04d', $count);

        return $generated;
    }

    public function get_all_dokumen($periode = null)
    {
        $where = "";
        if ($periode != null) {
            $where = "to_char(d_keluar_qc,'yyyy-mm') = '$periode'";
        }

        $sql = "SELECT * FROM tm_keluar_qc WHERE $where";

        return $this->db->query($sql);
    }

    public function update_dokumen($dokumen, $id)
    {
        $data = [
            'i_keluar_qc' => $dokumen
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_keluar_qc', $data);
    }

    public function session_company()
    {
        $id = $this->session->userdata('id_company');

        $sql = "SELECT * FROM public.company WHERE id='$id'";

        return $this->db->query($sql);
    }

    public function get_kode_lokasi_bagian($i_bagian, $id_company = null)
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

    public function get_item_bundling($id_item)
    {
        $sql = "SELECT tpb.i_product_base, tpb.e_product_basename, tc.e_color_name,  tkqb.*, s.e_satuan_name, ss.e_remark AS e_size_remark
                FROM tm_keluar_qc_bundling tkqb 
                INNER JOIN tr_product_base tpb ON tpb.id = tkqb.id_product 
                INNER JOIN tr_color tc ON tc.i_color = tpb.i_color AND tc.id_company = tpb.id_company
                LEFT JOIN tr_satuan s ON s.i_satuan_code = tpb.i_satuan_code AND s.id_company = tpb.id_company
                LEFT JOIN tr_size ss ON ss.id = tpb.id_size
                WHERE id_keluar_qc_item='$id_item'";

        return $this->db->query($sql);
    }

    private function getProductWIP($id_product_base)
    {
        $sql = "SELECT * FROM tr_product_base b
                INNER JOIN tr_product_wip w ON w.i_product_wip = b.i_product_wip 
                    AND w.i_color = b.i_color_wip 
                    AND w.id_company = b.id_company 
                WHERE b.id = '$id_product_base'";
        return $this->db->query($sql);
    }

    public function generate_tr_proses($id)
    {
        $sql = "SELECT * FROM tm_keluar_qc where id='$id'";
        $query = $this->db->query($sql);
        if ($query->row() == null) {
            return;
        }

        /** get all item */
        $sql = "SELECT * FROM tm_keluar_qc_item WHERE id_keluar_qc='$id'";
        $query = $this->db->query($sql);

        foreach ($query->result() as $row) {

            /** get product base & wip */
            $id_product_base = $row->id_product;

            $productWIP = $this->getProductWIP($id_product_base);
            $id_product_wip = $productWIP->row()->id;

            if ($id_product_wip == null) continue;

            $length = $row->n_quantity_product;
            if ($length <= 0) continue;

            for ($i = 0; $i < $length; $i++) {
                /** insert header */
                $sql = "SELECT MAX(id::NUMERIC) +1 AS id FROM tr_proses";
                $query = $this->db->query($sql);
                $next_id = $query->row()->id;

                $data = [
                    'id' => $next_id,
                    'id_product_base' => $id_product_base,
                    'id_product_wip' => $id_product_wip
                ];
                $this->db->insert('tr_proses', $data);

                /** insert detail */
                $id_document = $id;
                $e_table = 'tm_keluar_qc';
                $e_function = 'my_func()';

                $data = [
                    'id' => $next_id,
                    'id_document' => $id_document,
                    'e_table' => $e_table,
                    'e_function' => $e_function
                ];

                $this->db->insert('tr_proses_detail', $data);
            }
        }
    }

    public function get_data_proses_detail($id)
    {
        $table = 'tm_keluar_qc';

        $sql = "SELECT d.id, w.i_product_wip AS i_product
                FROM tr_proses_detail d 
                INNER JOIN tr_proses p ON p.id = d.id
                INNER JOIN tr_product_wip w ON w.id = p.id_product_wip
                WHERE id_document='$id' AND e_table='$table'";

        return $this->db->query($sql);
    }

    public function running_number($tgl, $i_bagian, $id_bagian_tujuan)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_keluar_qc', 'd_keluar_qc', 'i_keluar_qc', null, $id_bagian_tujuan);
        return $running_number->generate();
    }

    public function is_rfid($id_company = null)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $sql = "SELECT * FROM public.company WHERE id = $id_company";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            return @$query->row()->f_rfid == 't' ? true : false;
        }

        return false;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_qc SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }
}
/* End of file Mmaster.php */