<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    function data($folder, $i_menu, $dfrom, $dto)
    {
        $idcompany = $this->session->userdata('id_company');
        /* $cek = $this->db->query("SELECT
                i_bagian
            FROM
                tm_keluar_pengadaan
            WHERE
                i_status <> '5'
                and d_keluar_pengadaan between to_date('$dfrom','dd-mm-yyyy') and to_date('$dto','dd-mm-yyyy') and  id_company = '$idcompany'
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND username = '" . $this->session->userdata('username') . "'
                        AND id_company = '$idcompany')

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
                        AND username = '" . $this->session->userdata('username') . "'
                        AND id_company = '$idcompany')";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                0 as no,
                a.id,
                a.i_keluar_pengadaan,
                to_char(a.d_keluar_pengadaan, 'dd-mm-yyyy') as d_keluar_pengadaan,
                a.i_tujuan,
                (SELECT e_bagian_name FROM tr_bagian WHERE i_bagian = a.i_bagian AND id_company = a.id_company) as e_bagian_name,
                (SELECT e_bagian_name||' - '||xx.name as e_bagian_name FROM tr_bagian x, public.company xx WHERE x.id_company = xx.id AND i_bagian = a.i_tujuan AND id_company = a.id_company_bagian) as e_tujuan_name,
                to_char(a.d_receive_jahit, 'dd-mm-yyyy') as d_receive_jahit,
                m.e_jenis_name,
                a.e_remark,
                a.id_company,
                a.i_status,
                c.e_status_name,
                a.i_bagian,
                c.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder,
                m.id as id_jenis,
                CASE 
                    WHEN mm.id IS NOT NULL THEN TRUE
                    ELSE FALSE
                END AS is_om_valid,
                a.f_printed, a.n_print
            FROM
                tm_keluar_pengadaan a 
            LEFT JOIN tr_bagian b 
                ON (a.i_tujuan = b.i_bagian AND a.id_company = b.id_company) 
            JOIN tr_status_document c 
                ON (a.i_status = c.i_status) 
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            LEFT JOIN tr_jenis_barang_keluar m ON
                (m.id = a.id_jenis_barang_keluar)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_keluar_pengadaan, 'yyyymm'))
            LEFT JOIN tm_order_makloon_barang_jadi mm ON mm.id_document_ref = a.id AND 'tm_keluar_pengadaan' = mm.table_name AND mm.i_status = '6'
            WHERE 
                a.id_company = '$idcompany' AND
                a.i_status <> '5'AND
                a.d_keluar_pengadaan BETWEEN to_date('$dfrom','dd-mm-yyyy') AND to_date('$dto','dd-mm-yyyy')
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND username = '" . $this->session->userdata('username') . "'
                        AND id_company = '$idcompany')
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END,
                a.id DESC
        ", false);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('e_status_cetak', function ($data) {
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $id_closing = $data['id_closing'];
            $f_printed = $data['f_printed'];
            $n_print = $data['n_print'];
            $i_document = $data['i_keluar_pengadaan'];
            $i_status = $data['i_status'];

            $label = '';
            $text  = '';

            if ($id_closing === null) {
                $is_sj = (strpos(strtolower($i_document), 'sj') !== false) ? true : false;
                $printed = ($f_printed === 't');

                if ($is_sj) {
                    if ($is_om_valid) {
                        $label = 'danger';
                        $text  = 'Belum';
                        if ($printed) {
                            $label = 'info';
                            $text  = "Sudah {$n_print}X";
                        }
                    } else {
                        $label = 'primary';
                        $text  = 'Menunggu OM Final Approve';
                    }
                } else {
                    if ($printed) {
                        $label = 'info';
                        $text  = "Sudah {$n_print}X";
                    } else {
                        $label = 'danger';
                        $text  = 'Belum';
                    }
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
            $id         = trim($data['id']);
            $i_menu     = $data['i_menu'];
            $folder     = $data['folder'];
            $i_status   = $data['i_status'];
            $ibagian   = $data['i_bagian'];
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $i_level = $data['i_level'];
            $id_jenis = $data['id_jenis'];
            $i_bagian = $data['i_bagian'];
            $i_document = $data['i_keluar_pengadaan'];
            $id_closing = $data['id_closing'];
            $is_om_valid = ($data['is_om_valid'] == 't') ? true : false;
            $data       = '';

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-eye text-success mr-3 fa-lg'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15' || $i_status == '17') {
                        $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/$ibagian\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                    }
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger mr-3 fa-lg'></i></a>";
                }

                /** cetak format 1 */
                /** allow semua status document untuk bisa print */
                /** tambahan kondisi untuk cetak, jika merupakan dokumen SJ makan cek dulu status dokumen OM nya */

                if (check_role($i_menu, 5)) {

                    $jenis = (strpos(strtolower($i_document), "stb") !== false) ? 'STB' : 'SJ';
                    /** only if approve */
                    if ($i_status == '6') {
                        if ($jenis == 'SJ') {
                            if ($is_om_valid) {
                                $data .= "<a href=\"" . base_url($folder . '/cform/cetak/' . encrypt_url($id)) . "\" title='Print Chechlist Sheet' target='_blank'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
                                $data .= "<a href=\"#\" title='Print $jenis' onclick='cetak_v2(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-danger fa-lg mr-3'></i></a>";
                            }
                        } else {
                            $data .= "<a href=\"" . base_url($folder . '/cform/cetak/' . encrypt_url($id)) . "\" title='Print Chechlist Sheet' target='_blank'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
                            $data .= "<a href=\"#\" title='Print $jenis' onclick='cetak_v2(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-danger fa-lg mr-3'></i></a>";
                        }
                    }

                    if (($i_status == '6' or $i_status == '4')) {
                        // $data .= "<a href=\"#\" title='Print' target='_blank' onclick='cetak($id); return false;'><i class='ti-printer text-warning mr-3 fa-lg'></i></a>";
                        if ($id_jenis == '1') {
                            //$data .= "<a href=\"".base_url($folder.'/cform/cetak2/'.encrypt_url($id))."\" title='Print Barcode' target='_blank'><i class='ti-printer text-info mr-3 fa-lg'></i></a>";
                            if ($jenis == 'SJ') {
                                if ($is_om_valid) {
                                    $data .= "<a href=\"" . base_url($folder . '/cform/cetak3/' . encrypt_url($id)) . "\" title='Print QR Code' target='_blank'><i class='ti-printer text-success mr-3 fa-lg'></i></a>";
                                }
                            } else {
                                $data .= "<a href=\"" . base_url($folder . '/cform/cetak3/' . encrypt_url($id)) . "\" title='Print QR Code' target='_blank'><i class='ti-printer text-success mr-3 fa-lg'></i></a>";
                            }
                        }
                    }
                }


                /** cetak format excel */
                /*            
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                    if($id_jenis == '1') {
                        $data .= "<a href=\"".base_url($folder.'/cform/cetak2/'.encrypt_url($id))."\" title='Print Barcode' target='_blank'><i class='ti-printer text-info mr-3 fa-lg'></i></a>";
                        $data .= "<a href=\"".base_url($folder.'/cform/cetak3/'.encrypt_url($id))."\" title='Print QR Code' target='_blank'><i class='ti-printer text-success mr-3 fa-lg'></i></a>";
                    }
                }
                */
            }
            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label_color');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_tujuan');
        $datatables->hide('i_bagian');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_jenis');
        $datatables->hide('id_closing');
        $datatables->hide('is_om_valid');
        $datatables->hide('f_printed');
        $datatables->hide('n_print');
        return $datatables->generate();
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('i_departement', $this->session->userdata('i_departement'));
        $this->db->where('username', $this->session->userdata('username'));
        $this->db->where('b.id_company', $this->session->userdata('id_company'));
        $this->db->where('a.id_company', $this->session->userdata('id_company'));
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement, aa.short, a.i_type, a.id_type_makloon
            FROM tr_bagian a 
            INNER JOIN public.company aa ON aa.id = a.id_company
			INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
			LEFT JOIN tr_type c on (a.i_type = c.i_type)
			LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
			WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
            AND a.i_type IN ('$this->I_TYPE_PENGADAAN')
			ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    // public function tujuan($i_menu, $idcompany)
    // {
    //     /* return $this->db->query("SELECT 
    //             a.*,
    //             b.e_bagian_name 
    //         FROM 
    //             tr_tujuan_menu a
    //         JOIN tr_bagian b 
    //         ON a.i_bagian = b.i_bagian AND a.id_company = b.id_company
    //         WHERE
    //             a.i_menu = '$i_menu'
    //             AND a.id_company = '$idcompany'
    //         ORDER BY 
    //             b.e_bagian_name"); */
    //     return $this->db->query(
    //         "SELECT b.name, a.id, a.i_bagian, a.id_company, a.e_bagian_name 
    //         FROM tr_bagian a
    //         INNER JOIN public.company b ON (b.id = a.id_company)
    //         WHERE a.f_status = 't' AND a.i_type = '10' AND b.f_status = 't' AND b.i_apps = '2'
    //         AND (
    //                 SELECT array_agg(id) FROM tr_type_makloon 
    //                 WHERE e_type_makloon_name ILIKE '%MAKLOON JAHIT%'
    //             ) && a.id_type_makloon
    //         ORDER BY 1,5");
    // }

    public function tujuan($i_menu = null, $idcompany = null, $operator = null, $asSql = false, $q = '')
    {
        $where_and = '';

        if ($idcompany != null) {
            $_operator = $operator ?? '=';
            $where_and = " AND a.id_company $_operator '$idcompany'";
        }

        if (@$operator == '<>') {
            $where_and .= " AND (
                                SELECT array_agg(id) FROM tr_type_makloon 
                                WHERE f_jahit = 't'
                            ) @> a.id_type_makloon";
        }

        if ($q != '') {
            $where_and .= " AND (a.e_bagian_name ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%')";
        }

        $sql = "SELECT b.name, a.id, a.i_bagian, a.id_company, a.e_bagian_name, b.short 
                    FROM tr_bagian a
                    INNER JOIN public.company b ON (b.id = a.id_company)
                    WHERE a.f_status = 't' AND a.i_type = '10' AND b.f_status = 't' AND a.f_hidden = 'f' AND b.i_apps = '2'                    
                    $where_and";

        if ($asSql) {
            return $sql;
        }

        return $this->db->query($sql);
    }

    private function isBagianTypeMakloon($ibagian)
    {
        $id_company = $this->session->userdata('id_company');

        $sql = "SELECT id_type_makloon FROM tr_bagian WHERE i_bagian='$ibagian' AND id_company='$id_company'";

        $result = $this->db->query($sql)->row()->id_type_makloon;

        return  $result != null and $result != '';
    }

    public function tujuan_by_bagian($ibagian, $q)
    {
        // $isBagianTypeMakloon = $this->isBagianTypeMakloon(($ibagian));  

        $id_company = $this->session->userdata('id_company');
        // if (!$isBagianTypeMakloon) {
        //     return $this->tujuan(null, $id_company, null);
        // }

        $sql_internal = $this->tujuan(null, $id_company, null, true, $q);

        $sql_external = $this->tujuan(null, $id_company, '<>', true, $q);

        $sql = "$sql_internal UNION ALL $sql_external ORDER BY e_bagian_name ASC";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function tujuan_by_jasa($i_bagian, $q = '')
    {
        $sql = <<<SQL
            WITH CTE AS (
                SELECT b.name, a.id, a.i_bagian, a.id_company, a.e_bagian_name 
                FROM tr_bagian a
                INNER JOIN public.company b ON b.id = a.id_company
                WHERE a.f_status = 't' AND a.i_type = '$this->I_TYPE_JAHIT' AND b.f_status = 't' AND a.f_hidden = 'f' AND b.i_apps = '2'
                    AND a.id_company = $this->id_company
                    AND (b.name ILIKE '%$q%' OR b.short ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
                UNION ALL
                SELECT b.name, a.id, a.i_bagian, a.id_company, CONCAT(a.e_bagian_name, ' (', UPPER(b.short), ')') AS e_bagian_name
                FROM tr_bagian a
                INNER JOIN public.company b ON b.id = a.id_company
                WHERE a.f_status = 't' AND a.i_type IN ('$this->I_TYPE_GUDANG_JASA','$this->I_TYPE_JAHIT') AND b.f_status = 't' AND a.f_hidden = 'f' AND b.i_apps = '2'
                    AND a.id_company <> $this->id_company
                    AND (b.name ILIKE '%$q%' OR b.short ILIKE '%$q%' OR a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')
            )
            SELECT * FROM CTE a ORDER BY CASE WHEN id_company = $this->id_company THEN 0 ELSE 1 END, i_bagian ASC
        SQL;

        return $this->db->query($sql);
    }

    public function jeniskeluar()
    {
        //return $this->db->get("tr_jenis_barang_keluar");
        return $this->db->query(" select * from tr_jenis_barang_keluar where id in (1,2)");
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian, $itujuan, $id)
    {
        $id_company = $this->session->userdata('id_company');
        $split = explode("|", $itujuan);
        $id_company_tujuan = $split[0];
        $itujuan = $split[1];
        $cek = $this->db->query("SELECT 
            b.e_no_doc as kode
        FROM
            tr_bagian a
        INNER JOIN
            tr_kategori_jahit b 
            ON (b.id = a.id_kategori_jahit)
        WHERE
            a.i_bagian = '$itujuan'
            AND a.id_company = '$id_company_tujuan'
        ");

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'SJ';
        }
        $count = strlen($kode);
        $start = $count + 2;
        $sub = $start + 7;

        if (strlen($id) > 0) {
            $query  = $this->db->query(
                "SELECT
                    max(substring(i_keluar_pengadaan, $sub, 4)) AS max
                FROM
                    tm_keluar_pengadaan
                WHERE to_char (d_keluar_pengadaan, 'yyyy') = '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id <> $id
                /* AND i_tujuan = '$itujuan' */
                AND id_company = '$id_company'
                AND substring(i_keluar_pengadaan, 1, $count) = '$kode'
                AND substring(i_keluar_pengadaan, $start, 2) = substring('$thbl', 1, 2)
            ",
                false
            );
        } else {
            $query  = $this->db->query(
                "SELECT
                    max(substring(i_keluar_pengadaan, $sub, 4)) AS max
                FROM
                    tm_keluar_pengadaan
                WHERE to_char (d_keluar_pengadaan, 'yyyy') = '$tahun'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                /* AND i_tujuan = '$itujuan' */
                AND id_company = '$id_company'
                AND substring(i_keluar_pengadaan, 1, $count) = '$kode'
                AND substring(i_keluar_pengadaan, $start, 2) = substring('$thbl', 1, 2)
            ",
                false
            );
        }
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

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_keluar_pengadaan');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function cek_kodeedit($kode, $kodeold, $ibagian)
    {
        $this->db->select('i_keluar_pengadaan');
        $this->db->from('tm_keluar_pengadaan');
        $this->db->where('i_keluar_pengadaan', $kode);
        $this->db->where('i_keluar_pengadaan <>', $kodeold);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata('id_company'));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    /*----------  CARI BARANG  ----------*/

    public function product($cari, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        if ($today = $jangkaawal) {
            $jangkaawal = date('9999-01-01');
            $jangkaakhir = date('9999-12-31');
        }
        $periode = date('Ym');
        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                b.id as id_color,
                b.e_color_name,
                c.n_saldo_akhir AS saldo_akhir,
                s.e_size_name,
                s.e_remark
            FROM tr_product_wip a
            INNER JOIN tr_product_base aa ON aa.id = a.id_product_base
            INNER JOIN tr_color b ON (aa.i_color = b.i_color AND aa.id_company = b.id_company)
            LEFT JOIN (
                    SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                ) c ON (c.id_product_wip = a.id AND c.id_company = '$idcompany')
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE
                a.id_company = '$idcompany' AND aa.f_hidden = 'f'
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND (a.i_product_wip ILIKE '%$cari%'
                    OR a.e_product_wipname ILIKE '%$cari%'
                    OR s.e_size_name ILIKE '%$cari%'
                    OR s.e_remark ILIKE '%$cari%')
            ORDER BY
                a.i_product_wip ASC
                                ", FALSE);
    }

    public function product_tujuan($cari, $ibagian, $itujuan)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        if ($today = $jangkaawal) {
            $jangkaawal = date('9999-01-01');
            $jangkaakhir = date('9999-12-31');
        }
        $periode = date('Ym');
        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                b.id as id_color,
                b.e_color_name,
                c.n_saldo_akhir AS saldo_akhir
            FROM
                tr_product_wip a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
                LEFT JOIN (SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')) c ON
                (c.id_product_wip = a.id AND c.id_company = '$idcompany')
            WHERE
                a.id_company = '$idcompany'
                AND a.f_status = 't'
                AND b.f_status = 't'
                AND (a.i_product_wip ILIKE '%$cari%'
                OR a.e_product_wipname ILIKE '%$cari%')
            ORDER BY
                a.i_product_wip ASC
                                ", FALSE);
    }

    /*----------  DETAIL BARANG  ----------*/

    public function detailproduct($id, $color)
    {
        $id_company = $this->session->userdata('id_company');
        $sql = <<<SQL
            SELECT DISTINCT
                a.id AS id_product_wip,
                a.i_product_wip,
                UPPER(a.e_product_wipname) AS e_product_wipname,
                d.id AS id_color,
                d.e_color_name
            FROM tr_product_wip a
            INNER JOIN tr_color d ON a.i_color = d.i_color AND a.id_company = d.id_company
            WHERE a.f_status = 't' AND a.id = '$id' AND a.id_company = $id_company
            ORDER BY a.i_product_wip
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function detailmaterial($eproduct, $ibagian, $f_plus_packing)
    {
        $product = explode('-', $eproduct);
        $produk = $product[0];
        $color = $product[1];
        $today = date('Y-m-d');
        $dfrom = date('Y-m-01');
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $periode = date('Ym');
        $packing = '';
        if ($f_plus_packing == 't') {
            $packing = " OR d.f_packing = 't'";
        }    

        // if ($this->id_company == '12' or $this->id_company == '6') {
        //     $bagian = 'PL001';
        // } else {
        //     $bagian = 'AKP001';
        // }  

        /** ambil semua stok dari bagian ber-tipe aksesoris packing (03) */
        /* $allBagianAksPacking = $this->get_all_bagian_by_type($this->id_company, '09');

        $templates = [];
        foreach ($allBagianAksPacking->result() as $aksPacking) {
            $templates[] = <<<SQL
            SELECT
                e.id,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                round(1 / d.v_set * d.v_gelar,4) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                    AND a.id_company = b.id_company)
            INNER JOIN tr_product_wip c ON
                (c.i_product_wip = a.i_product_wip
                    AND a.i_color = c.i_color
                    AND c.id_company = a.id_company)
            INNER JOIN tr_polacutting_new d ON
                (d.id_product_wip = c.id)
            INNER JOIN tr_material e ON
                (e.id = d.id_material)
            INNER JOIN tr_satuan f ON
                (f.i_satuan_code = e.i_satuan_code
                    AND e.id_company = f.id_company)
            LEFT JOIN (
                SELECT id_material, n_saldo_akhir FROM f_mutasi_material_pengadaan
                ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$today', '$ibagian') 
            ) s ON (s.id_material = e.id)
            WHERE
                c.id_company = '$this->id_company'
                AND ( e.i_kode_group_barang = 'GRB0005' OR (d.f_jahit = 't'))
                AND c.id = '$produk' and d.f_marker_utama = 't'
            SQL;
        }

        $join_template = join(" UNION ALL ", $templates);  */

        $sql = <<<SQL
        WITH CTE AS (
            SELECT
                e.id,
                e.i_material,
                e.e_material_name,
                f.e_satuan_name,
                round(1 / d.v_set * d.v_gelar,5) AS n_kebutuhan,
                coalesce(s.n_saldo_akhir,0) AS n_stock
            FROM tr_product_base a
            INNER JOIN tr_color b ON b.i_color = a.i_color AND a.id_company = b.id_company
            INNER JOIN tr_product_wip c ON c.id_product_base = a.id AND c.f_status = 't'
            INNER JOIN tr_polacutting_new d ON d.id_product_wip = c.id
            INNER JOIN tr_material e ON e.id = d.id_material
            INNER JOIN tr_satuan f ON f.i_satuan_code = e.i_satuan_code AND e.id_company = f.id_company
            LEFT JOIN (
                    SELECT id_material, n_saldo_akhir 
                    FROM f_mutasi_material_pengadaan
                    ($this->id_company, '$periode', '$jangkaawal', '$jangkaakhir', '$dfrom', '$today', '$ibagian') 
            ) s ON (s.id_material = e.id)
            WHERE
                c.id_company = '$this->id_company'
                AND (d.f_jahit = 't' $packing)
                AND c.id = '$produk' and d.f_marker_utama = 't'
        )
        SELECT id, i_material, e_material_name, e_satuan_name, n_kebutuhan, sum(n_stock) AS n_stock
        FROM CTE
        GROUP BY 1, 2, 3, 4, 5
        ORDER BY 2 DESC
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function get_all_bagian_by_type($id_company = null, $i_type)
    {
        if ($id_company == null) {
            $id_company  = $this->session->userdata('id_company');
        }

        $sql = <<<SQL
        SELECT * FROM tr_bagian WHERE id_company = '$id_company' AND i_type = '$i_type' AND f_status = 't'
        SQL;

        return $this->db->query($sql);
    }

    public function getstok($idproduct, $ibagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        }

        /** override parameter fungsi, kalo pake -1 days tidak sama dengan laporan mutasi */
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $d_from = date('Y-m-01', strtotime($today));
        $d_to = date('Y-m-d', strtotime($today));

        return $this->db->query("            
            SELECT DISTINCT 
                a.id,
                a.i_product_wip,
                CASE
                 WHEN c.n_saldo_akhir IS NULL THEN 0
                 WHEN c.n_saldo_akhir < 0 THEN 0 ELSE c.n_saldo_akhir
                END AS saldo_akhir
            FROM
                tr_product_wip a
            INNER JOIN tr_color b ON
                (a.i_color = b.i_color
                AND a.id_company = b.id_company)
            LEFT JOIN (SELECT * FROM produksi.f_exp_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$d_from', '$d_to', '$ibagian')) c ON
                (a.id = c.id_product_wip AND c.id_company = '$idcompany')
            WHERE
                a.id = '$idproduct'
                AND a.id_company = '$idcompany'
                AND a.f_status = 't'
                /* AND b.f_status = 't' */
            ORDER BY
                a.i_product_wip ASC
                                ", FALSE);
    }


    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_keluar_pengadaan');
        return $this->db->get()->row()->id + 1;
    }

    public function insertheader($id, $ibonk, $ibagian, $datebonk, $itujuan, $ijenis, $f_plus_packing, $eremarkh, $id_type_makloon = null)
    {
        $split = explode("|", $itujuan);
        $id_company_tujuan = $split[0];
        $itujuan = $split[1];
        $data = array(
            'id'                  => $id,
            'id_company'          => $this->session->userdata('id_company'),
            'i_keluar_pengadaan'  => $ibonk,
            'd_keluar_pengadaan'  => $datebonk,
            'i_bagian'            => $ibagian,
            'i_tujuan'            => $itujuan,
            'id_company_bagian'   => $id_company_tujuan,
            'e_remark'            => $eremarkh,
            'i_status'            => '1',
            'd_entry'             => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'f_plus_packing'      => $f_plus_packing,
        );

        if ((int) $id_type_makloon > 0) {
            $data['id_type_makloon'] = (int) $id_type_makloon;
        }

        $this->db->insert('tm_keluar_pengadaan', $data);
    }

    public function insertdetail($id, $idproductwip, $color, $nquantitywip, $nquantitymat, $eremark, $i_periode, $kode_jasa = null)
    {
        $data = array(
            'id_company'                => $this->session->userdata('id_company'),
            'id_keluar_pengadaan'       => $id,
            'id_product_wip'            => $idproductwip,
            'id_color_wip'              => $color,
            'n_quantity_product_wip'    => $nquantitywip,
            'n_sisa_wip'                => $nquantitywip,
            'e_remark'                  => $eremark,
            'i_periode'                 => $i_periode
        );

        if ($kode_jasa != null) {
            $data['i_kode_jasa'] = $kode_jasa;
        }

        $this->db->insert('tm_keluar_pengadaan_item_new', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("SELECT DISTINCT
                a.*,
                to_char(a.d_keluar_pengadaan, 'dd-mm-yyyy') as d_keluar_pengadaan,
                t.e_bagian_name AS bagian_tujuan,
                c2.name AS company_tujuan, c2.short AS bagian_tujuan_short
            FROM
                tm_keluar_pengadaan a 
            INNER JOIN tr_bagian t ON (t.i_bagian = a.i_tujuan AND a.id_company_bagian = t.id_company)
            INNER JOIN public.company c2 ON c2.id = t.id_company
            WHERE
                a.id = '$id'
            AND 
                a.id_company = '$idcompany' 
            ORDER BY
                a.d_keluar_pengadaan asc", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    // public function dataeditdetail($id, $bagian)
    // {
    //     $idcompany = $this->session->userdata('id_company');
    //     $today = date('Y-m-d');
    //     $jangkaawal = date('Y-m-01');
    //     $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
    //     $periode = date('Ym');
    //     /* if ($this->id_company == '12' or $this->id_company == '6') {
    //         $bagian = 'PL001';
    //     } else {
    //         $bagian = 'AKP001';
    //     }    */
    //     return $this->db->query(
    //         "SELECT
    //             b.id_product_wip,
    //             c.i_product_wip,
    //             c.e_product_wipname,
    //             d.id,
    //             c.i_color,
    //             d.e_color_name,
    //             b.n_quantity_product_wip as n_quantity_wip, 
    //             b.e_remark,
    //             e.n_saldo_akhir AS saldo_akhir,
    //             to_char(b.i_periode, 'FMMonth YYYY') periode,
    //             to_char(b.i_periode, 'YYYY-MM') i_periode,
    //             s.e_remark AS e_size_remark,
    //             h.id id_material,
    //             i_material,
    //             e_material_name,
    //             e_satuan_name,
    //             round(1 / v_set * v_gelar,4) AS n_kebutuhan,
    //             COALESCE (j.n_saldo_akhir,0) n_saldo_akhir,
    //             n_quantity_product_wip * (1 / v_set * v_gelar) AS n_kebutuhan_material
    //         FROM tm_keluar_pengadaan a 
    //         INNER JOIN tm_keluar_pengadaan_item_new b ON (a.id = b.id_keluar_pengadaan) 
    //         INNER JOIN tr_product_wip c  ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
    //         INNER JOIN tr_color d  ON (c.i_color = d.i_color AND a.id_company = d.id_company)
    //         INNER JOIN tr_polacutting_new g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.f_marker_utama = 't')
    //         INNER JOIN tr_material h ON (h.id = g.id_material)
    //         INNER JOIN tr_satuan i ON i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
    //         LEFT JOIN f_mutasi_material_pengadaan('$this->id_company', '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$bagian') j ON (j.id_material = h.id)
    //         LEFT JOIN (
    //                     SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$bagian')
    //                     ) e ON (e.id_product_wip = b.id_product_wip AND e.id_company = '$idcompany')
    //         LEFT JOIN tr_size s ON s.id = c.id_size
    //         WHERE a.id = '$id' 
    //             AND a.id_company = '$idcompany'
    //             AND g.f_jahit = 't'
    //             /* AND g.f_marker_utama = 't'*/
    //         ORDER BY 2 ASC, i_material asc
    //     ", FALSE);
    // }

    public function dataeditdetail($id, $bagian)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');
        /* if ($this->id_company == '12' or $this->id_company == '6') {
            $bagian = 'PL001';
        } else {
            $bagian = 'AKP001';
        }    */

        $cek_plus_packing_and_status = $this->db->query("SELECT f_plus_packing, i_status FROM tm_keluar_pengadaan WHERE id = $id")->row();

        $packing = '';
        if ($cek_plus_packing_and_status->f_plus_packing == 't') {
            $packing = " OR g.f_packing = 't'";
        }

        $left_join = "";
        $n_kebutuhan = "";
        $n_kebutuhan_material = "";
        if ($cek_plus_packing_and_status->i_status == '6') {
            $n_kebutuhan = <<<SQL
                case when n_quantity_product_wip = 0 then 0 else g.n_qty / n_quantity_product_wip end
            SQL;
            $n_kebutuhan_material = <<<SQL
                g.n_qty
            SQL;
            $left_join = <<<SQL
                LEFT JOIN tm_keluar_pengadaan_material g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.id_keluar_pengadaan = a.id)
            SQL;
        } else {
            $n_kebutuhan = <<<SQL
                round(1 / v_set * v_gelar,5)
            SQL;
            $n_kebutuhan_material = <<<SQL
                n_quantity_product_wip * (1 / v_set * v_gelar)
            SQL;
            $left_join = <<<SQL
                LEFT JOIN tr_polacutting_new g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.f_marker_utama = 't' AND (g.f_jahit = 't' $packing))
            SQL;
        }

        return $this->db->query(
            "SELECT
                b.id_product_wip,
                c.i_product_wip,
                c.e_product_wipname,
                d.id,
                c.i_color,
                concat(d.e_color_name,' ~ ',s.e_remark) AS e_color_name,
                b.n_quantity_product_wip as n_quantity_wip, 
                b.e_remark,
                e.n_saldo_akhir AS saldo_akhir,
                to_char(b.i_periode, 'FMMonth YYYY') periode,
                to_char(b.i_periode, 'YYYY-MM') i_periode,
                s.e_remark AS e_size_remark,
                h.id id_material,
                i_material,
                e_material_name,
                e_satuan_name,
                $n_kebutuhan AS n_kebutuhan,
                COALESCE (j.n_saldo_akhir,0) n_saldo_akhir,
                $n_kebutuhan_material AS n_kebutuhan_material,
                b.i_kode_jasa, x.elem->>'e_nama_jasa' AS e_nama_jasa
            FROM tm_keluar_pengadaan a 
            INNER JOIN tm_keluar_pengadaan_item_new b ON (a.id = b.id_keluar_pengadaan) 
            INNER JOIN tr_product_wip c  ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
            INNER JOIN tr_color d  ON (c.i_color = d.i_color AND a.id_company = d.id_company)
            $left_join
            LEFT JOIN tr_material h ON (h.id = g.id_material)
            LEFT JOIN tr_satuan i ON i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
            LEFT JOIN f_mutasi_material_pengadaan('$this->id_company', '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$bagian') j ON (j.id_material = h.id)
            LEFT JOIN (
                        SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$bagian')
                        ) e ON (e.id_product_wip = b.id_product_wip AND e.id_company = '$idcompany')
            LEFT JOIN tr_size s ON s.id = c.id_size
            LEFT JOIN tr_bagian t ON t.i_bagian = a.i_tujuan AND t.id_company = a.id_company_bagian
            LEFT JOIN tr_type_makloon u ON u.id = t.id_type_makloon_jasa
            LEFT JOIN LATERAL jsonb_array_elements(u.b_tipe_jasa) AS x (elem) ON TRUE AND x.elem->>'i_kode_jasa' = b.i_kode_jasa
            WHERE a.id = '$id'
            AND  a.id_company = '$idcompany'            
            /*AND ( h.i_kode_group_barang = 'GRB0005' OR (g.f_jahit = 't'))*/
            order by 1,2,5 asc
        ",
            FALSE
        );
    }


    public function updateheader($id, $ibonk, $datebonk, $ibagian, $itujuan, $ijenis, $f_plus_packing, $eremarkh)
    {
        $split = explode("|", $itujuan);
        $id_company_tujuan = $split[0];
        $itujuan = $split[1];
        $data = array(
            'i_keluar_pengadaan' => $ibonk,
            'd_keluar_pengadaan' => $datebonk,
            'i_bagian'           => $ibagian,
            'i_tujuan'           => $itujuan,
            'id_company_bagian'  => $id_company_tujuan,
            'e_remark'           => $eremarkh,
            'd_update'           => current_datetime(),
            'id_jenis_barang_keluar' => $ijenis,
            'f_plus_packing'     => $f_plus_packing,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_pengadaan', $data);
    }

    public function deletedetail($id)
    {
        $this->db->query("DELETE FROM tm_keluar_pengadaan_item_new WHERE id_keluar_pengadaan='$id'", false);
    }

    public function getpengadaanitembyidkeluar($id)
    {
        return $this->db->query("SELECT
            a.id_product_wip,
            c.id AS id_product_base,
            a.id_keluar_pengadaan,
            a.n_quantity_product_wip
        FROM
            tm_keluar_pengadaan_item_new a
        INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip AND b.id_company = a.id_company)
        INNER JOIN tr_product_base c ON (c.id = b.id_product_base)
        WHERE a.id_keluar_pengadaan = '$id';");
    }

    public function getmaxidtrproses()
    {
        return $this->db->query("SELECT MAX(id::numeric) as id FROM tr_proses");
    }

    public function inserttrproses($data)
    {
        // $this->db->insert_batch('tr_proses',$data);
    }

    public function changestatus($id, $istatus)
    {
        $idcompany = $this->session->userdata('id_company');

        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, 
                    a.i_approve_urutan, 
                    coalesce(max(b.n_urut),1) as n_urut 
				FROM tm_keluar_pengadaan a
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

                    /** INSERT KE TM PENGADAAN MATERIAL */
                    $cek_plus_packing = $this->db->query("SELECT f_plus_packing FROM tm_keluar_pengadaan WHERE id = $id")->row()->f_plus_packing;

                    $packing = '';
                    if ($cek_plus_packing == 't') {
                        $packing = " OR g.f_packing = 't'";
                    }

                    $this->db->query("DELETE FROM produksi.tm_keluar_pengadaan_material WHERE id_keluar_pengadaan = '$id'");

                    $this->db->query("
                        INSERT INTO produksi.tm_keluar_pengadaan_material(id_company,id_keluar_pengadaan,id_product_wip,id_material,id_satuan,n_qty)
                        SELECT
                            '$idcompany' AS id_company,
                            a.id AS id_keluar_pengadaan,
                            b.id_product_wip,
                            h.id AS id_material,
                            i.id AS id_satuan,
                            n_quantity_product_wip * (1 / v_set * v_gelar) AS n_kebutuhan_material
                        FROM tm_keluar_pengadaan a 
                        INNER JOIN tm_keluar_pengadaan_item_new b ON (a.id = b.id_keluar_pengadaan) 
                        INNER JOIN tr_product_wip c  ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
                        INNER JOIN tr_color d  ON (c.i_color = d.i_color AND a.id_company = d.id_company)
                        INNER JOIN tr_polacutting_new g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.f_marker_utama = 't')
                        INNER JOIN tr_material h ON (h.id = g.id_material)
                        INNER JOIN tr_satuan i ON i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
                        WHERE a.id = '$id'
                        AND a.id_company = '$idcompany'
                        AND (g.f_jahit = 't' $packing)
                        order by 2,5 asc
                    ");

                    /** UPDATE RFID SESUAI COMPANY TUJUAN */
                    $getRfid = $this->db->query("SELECT * FROM tm_document_rfid WHERE id_document = $id AND e_table = 'tm_keluar_pengadaan'")->result();
                    $tujuan = $this->db->query("SELECT a.id_company_bagian, b.f_rfid
                                                FROM tm_keluar_pengadaan a
                                                LEFT JOIN public.company b ON a.id_company_bagian = b.id 
                                                WHERE a.id = $id")->row();

                    if ($getRfid && $tujuan) {
                        if ($tujuan->f_rfid == 't') {
                            foreach ($getRfid as $rfid) {
                                $this->db->query("UPDATE tr_rfid_mapping_item SET id_company_produksi = ? WHERE i_rfid = ?", [$tujuan->id_company_bagian, $rfid->i_rfid]);
                            }
                        }
                    }

                    /** otomatis membuat order makloon untuk tujuan eksternal */
                    if ($this->is_tujuan_external($id)) {
                        require_once APPPATH . 'libraries/Generator_order_makloon.php';
                        $generator = new Generator_order_makloon($this->id_company, null, null, $this->global['folder']);
                        $generator->generate_ref($id);

                        if ($this->is_revisi_document($id)) {
                            $generator->update_act_revisi($id);
                        }
                    }
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_keluar_pengadaan');", FALSE);

                // CEK APAKAH TUJUANNYA MERUPAKAN PERUSAHAAN YANG SAMA
                $cek_tujuan = $this->db->query("SELECT id_company_bagian FROM tm_keluar_pengadaan WHERE id = $id")->row()->id_company_bagian;
                if ($cek_tujuan != $idcompany) {
                    $this->generate_penerimaan_jahit($id);
                }
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_pengadaan', $data);
    }

    public function changestatus_20211213($id, $istatus)
    {
        if ($istatus == '6') {
            $data = array(
                'i_status'  => $istatus,
                'e_approve' => $this->session->userdata('username'),
                'd_approve' => date('Y-m-d'),
            );
        } else {
            $data = array(
                'i_status' => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_keluar_pengadaan', $data);
    }

    public function cekStokProductMaterial($id)
    {
        $getData = $this->db->query("SELECT i_bagian, d_keluar_pengadaan AS d_document FROM tm_keluar_pengadaan WHERE id = $id")->row();
        $ibagian = $getData->i_bagian;
        $d_document = $getData->d_document;

        $idcompany = $this->session->userdata('id_company');
        $today = $d_document;
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        /* if ($jangkaawal == $today) {
            $jangkaawal = '9999-01-01';
            $jangkaakhir = '9999-01-31';
        } */

        /** override parameter fungsi, kalo pake -1 days tidak sama dengan laporan mutasi */
        $jangkaawal = '9999-01-01';
        $jangkaakhir = '9999-01-31';
        $d_from = date('Y-m-01', strtotime($today));
        $d_to = date('Y-m-d', strtotime($today));

        /** CEK SALDO PRODUCT */
        $list_product = $this->db->query("
            with cte as (
                SELECT id_company, i_keluar_pengadaan, d_keluar_pengadaan, i_bagian, 
                        to_char(d_keluar_pengadaan, 'YYYYMM') AS periode,
                        to_char(d_keluar_pengadaan, 'YYYY-MM-01')::date AS d_from,
                        d_keluar_pengadaan AS d_to
                FROM tm_keluar_pengadaan WHERE id = $id
            )
            ,cau as (
                SELECT a.id_product_wip, a.n_quantity_product_wip, b.i_product_wip, b.e_product_wipname, n_saldo_akhir AS n_saldo_akhir_total
                FROM tm_keluar_pengadaan_item_new a
                INNER JOIN tm_keluar_pengadaan aa on aa.id = a.id_keluar_pengadaan
                INNER JOIN tr_product_wip b ON a.id_product_wip =  b.id
                LEFT JOIN produksi.f_exp_mutasi_pengadaan(
                    $idcompany, 
                    (SELECT periode FROM cte), '$jangkaawal', '$jangkaakhir', 
                    (SELECT d_from FROM cte), 
                    (SELECT d_to FROM cte), 
                    (SELECT i_bagian FROM cte)
                ) c ON (c.id_product_wip = a.id_product_wip)
                WHERE a.id_keluar_pengadaan = $id
            )
            select string_agg(i_product_wip, ',') as i_product_wip from cau a
            where a.n_quantity_product_wip > n_saldo_akhir_total");

        /** JIKA QTY PRODUK JADI LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_product->num_rows() > 0 && $list_product->row()->i_product_wip != null) {
            return $list_product->row()->i_product_wip;
        }

        /** CEK SALDO MATERIAL*/
        $list_material = $this->db->query("
            with cte as (
                SELECT id_company, i_keluar_pengadaan, d_keluar_pengadaan, i_bagian, 
                        to_char(d_keluar_pengadaan, 'YYYYMM') AS periode,
                        to_char(d_keluar_pengadaan, 'YYYY-MM-01')::date AS d_from,
                        d_keluar_pengadaan AS d_to
                FROM tm_keluar_pengadaan WHERE id = $id
            )
            ,cau_material as (
                SELECT
                    h.id AS id_material,
                    sum(n_quantity_product_wip * (1 / v_set * v_gelar)) AS n_kebutuhan_material,
                    h.i_material,
                    coalesce(n_saldo_akhir, 0) n_saldo_akhir
                FROM tm_keluar_pengadaan a 
                INNER JOIN tm_keluar_pengadaan_item_new b ON (a.id = b.id_keluar_pengadaan) 
                INNER JOIN tr_product_wip c  ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
                INNER JOIN tr_color d  ON (c.i_color = d.i_color AND a.id_company = d.id_company)
                INNER JOIN tr_polacutting_new g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.f_marker_utama = 't')
                INNER JOIN tr_material h ON (h.id = g.id_material)
                INNER JOIN tr_satuan i ON i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
                LEFT JOIN f_mutasi_material_pengadaan(
                    $idcompany, 
                    (SELECT periode FROM cte), '$jangkaawal', '$jangkaakhir', 
                    (SELECT d_from FROM cte), 
                    (SELECT d_to FROM cte), 
                    (SELECT i_bagian FROM cte)
                ) j ON (j.id_material = h.id)
                WHERE a.id = '$id'
                AND a.id_company = '$idcompany'
                AND (g.f_jahit = 't' OR (g.f_packing = 't' AND a.f_plus_packing = TRUE))
                GROUP BY 1,3,4
            )
            select string_agg(i_material, ',') as i_material from cau_material a
            where a.n_kebutuhan_material > n_saldo_akhir
        ");

        /** JIKA QTY MATERIAL LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
        if ($list_material->num_rows() > 0 && $list_material->row()->i_material != null) {
            return $list_material->row()->i_material;
        }

        return true;
    }

    public function cekStokProductMaterial_20250624($id)
    {
        $ibagian = $this->db->query("SELECT i_bagian FROM tm_keluar_pengadaan WHERE id = $id")->row()->i_bagian;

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
            SELECT a.id_product_wip, a.n_quantity_product_wip, b.e_product_wipname
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tr_product_wip b ON a.id_product_wip =  b.id
            WHERE a.id_keluar_pengadaan = $id")->result();

        foreach ($list_product as $product) {

            /** AMBIL SALDO AKHIR PRODUCT */
            $cek_saldo_product = $this->db->query("
                SELECT n_saldo_akhir FROM produksi.f_exp_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_product_wip = '$product->id_product_wip'
            ")->row();

            /** JIKA QTY PRODUCT LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($product->n_quantity_product_wip > $cek_saldo_product->n_saldo_akhir) {
                return $product->e_product_wipname;
            }
        }

        /** CEK SALDO MATERIAL*/
        $list_material = $this->db->query("
            SELECT
                h.id AS id_material,
                sum(n_quantity_product_wip * (1 / v_set * v_gelar)) AS n_kebutuhan_material,
                h.i_material
            FROM tm_keluar_pengadaan a 
            INNER JOIN tm_keluar_pengadaan_item_new b ON (a.id = b.id_keluar_pengadaan) 
            INNER JOIN tr_product_wip c  ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
            INNER JOIN tr_color d  ON (c.i_color = d.i_color AND a.id_company = d.id_company)
            INNER JOIN tr_polacutting_new g ON (g.id_product_wip = c.id and g.id_company = c.id_company and g.id_company = a.id_company and g.f_marker_utama = 't')
            INNER JOIN tr_material h ON (h.id = g.id_material)
            INNER JOIN tr_satuan i ON i.i_satuan_code = h.i_satuan_code AND h.id_company = i.id_company
            WHERE a.id = '$id'
            AND a.id_company = '$idcompany'
            AND (g.f_jahit = 't' OR (g.f_packing = 't' AND a.f_plus_packing = TRUE))
            GROUP BY 1,3
        ")->result();

        foreach ($list_material as $material) {
            $cek_saldo_material = $this->db->query("
                SELECT n_saldo_akhir FROM produksi.f_mutasi_material_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', '$ibagian')
                WHERE id_material = '$material->id_material'
            ")->row();

            /** JIKA QTY MATERIAL LEBIH BESAR DARI SALDO AKHIR MAKA TIDAK DAPAT DI APPROVE (FALSE) */
            if ($material->n_kebutuhan_material > $cek_saldo_material->n_saldo_akhir) {
                return $material->i_material;
            }
        }

        return true;
    }

    public function get_print($id)
    {
        $query_baru = "SELECT DISTINCT  a.id_product_wip AS id, b.i_product_wip, b.e_product_wipname, c.e_color_name, e.n_quantity_product_wip,
            d.i_keluar_pengadaan, f.e_bagian_name, g.i_material, g.e_material_name, upper(trim(g.e_bagian)) bagian,
            round(1 / g.v_set * g.v_gelar,4) AS n_qty_penyusun, d.d_keluar_pengadaan, 'polacutting' AS grup, g.e_satuan_name,
            a.id_company, a.id_keluar_pengadaan
            FROM tm_keluar_pengadaan_material a
            INNER JOIN tr_product_wip b ON a.id_product_wip = b.id
            INNER JOIN tr_color c ON (b.i_color = c.i_color AND b.id_company = c.id_company)
            INNER JOIN tm_keluar_pengadaan d ON a.id_keluar_pengadaan = d.id
            INNER JOIN tm_keluar_pengadaan_item_new e ON (a.id_product_wip = e.id_product_wip AND a.id_keluar_pengadaan = e.id_keluar_pengadaan)
            INNER JOIN tr_bagian f ON (d.i_bagian = f.i_bagian AND d.id_company = f.id_company)
            LEFT JOIN LATERAL (
                SELECT id_product_wip, b.i_material, b.e_material_name, a.e_bagian, a.v_gelar, a.v_set, a.id_company, b.i_satuan_code, c.e_satuan_name
                FROM tr_polacutting_new a
                INNER JOIN tr_material b ON (b.id = a.id_material)
                INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company)
                WHERE a.f_jahit = 't'
            ) g ON (g.id_product_wip = a.id_product_wip AND g.id_company = a.id_company)
            WHERE a.id_keluar_pengadaan = $id
            ORDER BY 1,2,9,11";


        $sql = "SELECT DISTINCT *, jml FROM (
            SELECT c.id, c.i_product_wip, upper(trim(c.e_product_wipname)) e_product_wipname,
                upper(trim(d.e_color_name)) e_color_name, a.n_quantity_product_wip, b.i_keluar_pengadaan,
                ab.e_bagian_name, f.i_material, upper(trim(f.e_material_name)) e_material_name, upper(trim(f.bagian)) bagian, f.n_qty_penyusun, b.d_keluar_pengadaan,
                'panel_item' AS grup, NULL AS e_satuan_name, b.id_company, a.id_keluar_pengadaan
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tm_keluar_pengadaan b ON (b.id = a.id_keluar_pengadaan)
            INNER JOIN tr_bagian ab ON (ab.i_bagian = b.i_tujuan AND b.id_company_bagian = ab.id_company)
            INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
            INNER JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
            LEFT JOIN (
                SELECT b.id_company, a.id_product_wip, b.i_material, b.e_material_name, a.bagian, a.n_qty_penyusun FROM tm_panel_item a
                INNER JOIN tr_material b ON (b.id = a.id_material)
                WHERE a.f_status = 't'
            ) f ON (f.id_product_wip = a.id_product_wip)
            WHERE a.id_keluar_pengadaan = '$id'
            UNION ALL
            $query_baru
            /*SELECT DISTINCT  c.id, c.i_product_wip, upper(trim(c.e_product_wipname)) e_product_wipname,
                upper(trim(d.e_color_name)) e_color_name, a.n_quantity_product_wip, b.i_keluar_pengadaan,
                ab.e_bagian_name, f.i_material, upper(trim(f.e_material_name)) e_material_name, upper(trim(f.e_bagian)) bagian, round(1 / f.v_set * f.v_gelar,4) AS n_qty_penyusun, b.d_keluar_pengadaan, 'polacutting' AS grup, f.e_satuan_name, b.id_company, a.id_keluar_pengadaan
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tm_keluar_pengadaan b ON (b.id = a.id_keluar_pengadaan)
            INNER JOIN tr_bagian ab ON (ab.i_bagian = b.i_tujuan AND b.id_company_bagian = ab.id_company)
            INNER JOIN tr_product_wip c ON (c.id = a.id_product_wip)
            INNER JOIN tr_color d ON (d.i_color = c.i_color AND c.id_company = d.id_company)
            LEFT JOIN (
                SELECT id_product_wip, b.i_material, b.e_material_name, a.e_bagian, a.v_gelar, a.v_set, a.id_company, b.i_satuan_code, c.e_satuan_name FROM tr_polacutting_new a
                INNER JOIN tr_material b ON (b.id = a.id_material)
                INNER JOIN tr_satuan c ON (c.i_satuan_code = b.i_satuan_code AND c.id_company = b.id_company)
                WHERE b.i_kode_group_barang = 'GRB0005'
            ) f ON (f.id_product_wip = a.id_product_wip AND f.id_company = a.id_company)
            WHERE a.id_keluar_pengadaan = '$id'
            ORDER BY 1,2,9,11*/
        ) AS x
        INNER JOIN (
            SELECT sum(jml) AS jml, id_product_wip FROM (
                SELECT count(id_material) jml, id_product_wip FROM (SELECT DISTINCT id_material, id_product_wip FROM tm_panel_item) a GROUP BY id_product_wip
                UNION ALL
                SELECT count(id_material) jml, id_product_wip FROM (SELECT id_material, id_product_wip FROM tr_polacutting_new a INNER JOIN tr_material b ON (b.id = a.id_material) WHERE a.f_jahit = 't') a GROUP BY id_product_wip
            ) x GROUP BY x.id_product_wip
        ) e ON (e.id_product_wip = x.id)
        WHERE x.id_keluar_pengadaan = '$id'";


        return $this->db->query($sql);
    }

    public function get_print_header($id)
    {
        return $this->db->query("SELECT
                a.i_keluar_pengadaan,
                d_keluar_pengadaan,
                b.e_bagian_name AS bagian,
                c.e_bagian_name AS tujuan,
                d.e_status_name,
                a.d_approve,
                e.e_jenis_name
            FROM
                tm_keluar_pengadaan a
            INNER JOIN tr_bagian b ON
                (b.i_bagian = a.i_bagian
                    AND b.id_company = a.id_company)
            INNER JOIN tr_bagian c ON
                (c.i_bagian = a.i_tujuan
                    AND c.id_company = a.id_company)
            INNER JOIN tr_status_document d ON
                (d.i_status = a.i_status)
            INNER JOIN tr_jenis_barang_keluar e ON
                (e.id = a.id_jenis_barang_keluar)
            WHERE
                a.id = '$id';");
    }

    public function get_print_product($id)
    {
        return $this->db->query(
            "SELECT
                a.id_product_wip,
                c.id AS id_product_base,
                a.id_keluar_pengadaan,
                c.i_product_base,
                c.e_product_basename,
                d.e_color_name,
                a.n_quantity_product_wip
            FROM
                tm_keluar_pengadaan_item_new a
            INNER JOIN tr_product_wip b ON
                (b.id = a.id_product_wip
                    AND b.id_company = a.id_company)
            INNER JOIN tr_product_base c ON
                (c.i_product_wip = b.i_product_wip
                    AND c.id_company = b.id_company
                    AND c.i_color = b.i_color)
            INNER JOIN tr_color d ON
                (d.id = a.id_color_wip
                    AND d.id_company = a.id_company)
            WHERE
                a.id_keluar_pengadaan = '$id';
            "
        );
    }

    public function get_print_barcode($id)
    {
        return $this->db->query("SELECT
                a.id,
                c.id AS id_product_base,
                a.id_product_wip,
                c.i_product_base,
                c.e_product_basename,
                b.d_keluar_pengadaan,
                b.i_tujuan,
                d.e_color_name
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tm_keluar_pengadaan b ON b.id = a.id_keluar_pengadaan
            INNER JOIN tr_product_wip e ON e.id = a.id_product_wip
            INNER JOIN tr_product_base c ON c.id = e.id_product_base
            INNER JOIN tr_color d ON d.i_color = c.i_color and d.id_company = c.id_company
            WHERE a.id_keluar_pengadaan = '$id'
                AND b.id_jenis_barang_keluar = '1'
            ");
    }

    public function generate_nomor_dokumen($tgl, $i_bagian, $tujuan)
    {
        $e_periode = date('Y-m', strtotime($tgl));

        $array_tujuan = explode('|', $tujuan);
        $id_company_tujuan = $array_tujuan[0];
        $itujuan = $array_tujuan[1];

        $session_company = $this->id_company;

        // $query1 = $this->db->query("SELECT * FROM tr_bagian a 
        //                     INNER JOIN tr_kategori_jahit b ON (b.id = a.id_kategori_jahit) 
        //                     WHERE a.id_company = '$session_company' AND a.i_bagian = '$itujuan'");

        // if($query1->num_rows() > 0) {
        //     $kode = $query1->row()->e_no_doc;
        // } else {
        //     $kode = 'STB';
        //     if ($id_company_tujuan != $session_company) {
        //         $kode = 'SJ';
        //     }
        // }

        $kode = 'STB';

        $bagian_tujuan = $this->get_bagian($itujuan, $id_company_tujuan);
        if ($session_company != $id_company_tujuan or $bagian_tujuan->id_kategori_jahit != 1) {
            $kode = 'SJ';
        }

        $sql = <<<SQL
        SELECT MAX(CAST(SUBSTRING(i_keluar_pengadaan FROM '-([0-9]+)$') AS integer)) AS max
        FROM tm_keluar_pengadaan tkp
        WHERE i_bagian = '$i_bagian' 
            AND id_company = $session_company
            AND to_char(d_keluar_pengadaan, 'yyyy-mm') = '$e_periode'
            AND i_status <> '5'
            AND i_keluar_pengadaan ILIKE '%$kode%'
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->max;
        $count = intval($result) + 1;
        $generated = $kode . '-' . date('ym', strtotime($tgl)) . '-' . sprintf('%04d', $count);

        return $generated;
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

    public function dataedit_print($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "SELECT DISTINCT a.*, i_keluar_pengadaan AS i_document,
                    to_char(a.d_keluar_pengadaan, 'dd-mm-yyyy') as date_document,
                    b.e_bagian_name,
                    b2.e_bagian_name AS e_bagian_receive_name,
                    c.name AS e_company_receive_name,
                    c.e_company_address AS e_company_receive_address,
                    d.i_document AS i_document_om
                FROM tm_keluar_pengadaan a 
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_tujuan AND b2.id_company = a.id_company_bagian
                INNER JOIN public.company c ON c.id = b2.id_company
                LEFT JOIN tm_order_makloon_barang_jadi d ON d.id_document_ref = a.id AND d.table_name = 'tm_keluar_pengadaan'
                WHERE a.id = '$id'
                AND a.id_company = '$idcompany' 
                ORDER BY a.d_keluar_pengadaan asc";

        return $this->db->query($sql, FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail_print($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $today = date('Y-m-d');
        $jangkaawal = date('Y-m-01');
        $jangkaakhir = date('Y-m-d', strtotime("-1 days"));
        $periode = date('Ym');

        $sql = "SELECT DISTINCT
                b.id_product_wip,
                c.i_product_wip,
                c.e_product_wipname,
                d.id,
                c.i_color,
                d.e_color_name,
                b.n_quantity_product_wip as n_quantity_wip, 
                b.e_remark,
                e.n_saldo_akhir AS saldo_akhir,
                to_char(b.i_periode, 'FMMonth YYYY') periode,
                to_char(b.i_periode, 'YYYY-MM') i_periode,
                s.e_satuan_name,
                ss.e_remark AS e_size_remark
            FROM tm_keluar_pengadaan a 
            JOIN tm_keluar_pengadaan_item_new b  ON (a.id = b.id_keluar_pengadaan) 
            JOIN tr_product_wip c ON (b.id_product_wip = c.id AND a.id_company = c.id_company) 
            JOIN tr_color d ON (c.i_color = d.i_color AND a.id_company = d.id_company) 
            LEFT JOIN (
                    SELECT * FROM produksi.f_mutasi_pengadaan($idcompany, '$periode', '$jangkaawal', '$jangkaakhir', '$today', '$today', 'PGD05')) e ON
                (e.id_product_wip = b.id_product_wip AND e.id_company = '$idcompany')
            LEFT JOIN tr_satuan s ON s.i_satuan_code = c.i_satuan_code AND s.id_company = c.id_company
            LEFT JOIN tr_size ss ON ss.id = c.id_size
            WHERE a.id = '$id'
            AND a.id_company = '$idcompany'";

        return $this->db->query($sql, FALSE);
    }

    public function get_bagian($i_bagian, $id_company)
    {
        $sql = "SELECT * FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'";
        return $this->db->query($sql)->row();
    }

    public function running_number($tgl, $i_bagian, $tujuan)
    {
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, $tujuan, $tgl, 'tm_keluar_pengadaan', 'd_keluar_pengadaan', 'i_keluar_pengadaan');
        return $running_number->generate();
    }

    public function runningnumber_penerimaan_jahit($thbl, $tahun, $ibagian, $id_company_tujuan)
    {
        $cek = $this->db->query(
            "SELECT substring(i_document, 1, 3) AS kode 
                FROM tm_masuk_unitjahit
                WHERE i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$id_company_tujuan'
            ORDER BY id DESC"
        );
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = "BBM";
        }
        $query = $this->db->query(
            "SELECT max(substring(i_document, 10, 4)) AS max
            FROM tm_masuk_unitjahit
            WHERE to_char (d_document, 'yymm') = '$thbl'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND i_document ILIKE '%$kode%'
            AND id_company = '$id_company_tujuan'"
        );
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
            $nomer = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }

    private function generate_penerimaan_jahit($id)
    {
        $restart_id = $this->db->query("SELECT max(id)+1 AS restart_id FROM tm_masuk_unitjahit")->row()->restart_id;
        $sql = $this->db->query("SELECT to_char(d_keluar_pengadaan, 'yymm') AS thbl, to_char(d_keluar_pengadaan, 'yyyy') AS tahun, i_tujuan, id_company_bagian FROM tm_keluar_pengadaan WHERE id = '$id'")->row();

        $no_dokumen = $this->runningnumber_penerimaan_jahit($sql->thbl, $sql->tahun, $sql->i_tujuan, $sql->id_company_bagian);
        $this->db->query(
            "ALTER SEQUENCE tm_masuk_unitjahit_id_seq RESTART $restart_id;
            INSERT INTO produksi.tm_masuk_unitjahit
            (id_company, i_document, d_document, i_bagian, i_bagian_pengirim, id_reff, i_status, i_approve, d_approve, d_entry, e_remark, i_approve_urutan, id_jenis_barang_keluar)
            SELECT id_company_bagian, '$no_dokumen' AS i_document,
            d_keluar_pengadaan, i_tujuan, i_bagian, id, '6' AS i_status, e_approve, d_approve, now() AS d_entry, 'Generate Dari STB Pengadaan' AS e_remark, i_approve_urutan, id_jenis_barang_keluar
            FROM tm_keluar_pengadaan WHERE id = $id AND id_company <> id_company_bagian;
            INSERT INTO produksi.tm_masuk_unitjahit_item
            (id_company, id_document, id_reff, id_product_wip, n_quantity_wip, n_quantity_wip_sisa, e_remark, id_referensi_item)
            SELECT b.id_company, b.id, b.id_reff, a.id_product_wip, a.n_quantity_product_wip, n_sisa_wip, a.e_remark, a.id  
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tm_masuk_unitjahit b ON (b.id_reff = a.id_keluar_pengadaan) 
            WHERE a.id_keluar_pengadaan = $id;
        "
        );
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

    public function is_stok_valid($id_product, $qty_kirim = 0, $i_bagian = '')
    {
        $stok = 0;

        $sql = <<<SQL
            SELECT n_saldo_akhir
            FROM f_exp_mutasi_pengadaan($this->id_company)
            WHERE id_product_wip = $id_product AND i_bagian = '$i_bagian'
        SQL;

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $stok = $query->row()->n_saldo_akhir ?? 0;
        }

        return ($stok >= $qty_kirim) ? true : false;
    }

    public function is_stok_document_valid($id)
    {
        $is_valid = true;

        /** get all item */
        $sql = <<<SQL
            SELECT a.id_product_wip, a.n_quantity_product_wip, b.i_bagian 
            FROM tm_keluar_pengadaan_item_new a
            INNER JOIN tm_keluar_pengadaan b ON b.id = a.id_keluar_pengadaan
            WHERE a.id_keluar_pengadaan = $id
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() <= 0) {
            return false;
        }

        foreach ($query->result() as $row) {
            if ($this->is_stok_valid($row->id_product_wip, $row->n_quantity_product_wip, $row->i_bagian) == false) {
                var_dump($row->id_product_wip, $row->n_quantity_product_wip);
                $is_valid = false;
                break;
            }
        }

        return $is_valid;
    }

    public function get_list_kode_jasa($id_company_tujuan, $i_bagian_tujuan, $id_product_wip = null, $q = '')
    {
        // $sql = <<<SQL
        //         SELECT a.id, a.i_kode_jasa, a.e_jasa_name
        //         FROM tr_product_mapping_jasa a
        //         INNER JOIN tr_product_base b ON b.id = a.id_product
        //         INNER JOIN tr_bagian c ON c.id = a.id_bagian
        //         INNER JOIN tr_product_wip d ON d.id_product_base = b.id
        //         WHERE c.i_bagian = '$i_bagian_tujuan' AND c.id_company = $id_company_tujuan
        //             AND a.id_company = $this->id_company 
        //             AND d.id = $id_product_wip
        //             AND (a.i_kode_jasa ILIKE '%$q%' OR a.e_jasa_name ILIKE '%$q%')
        // SQL;

        $sql = <<<SQL
                SELECT 
                    x.e_nama_jasa, x.i_Kode_jasa
                FROM tr_type_makloon a
                INNER JOIN tr_bagian b ON b.id_type_makloon_jasa = a.id,
                    jsonb_to_recordset(a.b_tipe_jasa) AS x (e_nama_jasa text, i_kode_jasa text)
                WHERE b.id_company = $id_company_tujuan AND b.i_bagian = '$i_bagian_tujuan'
                    AND (e_nama_jasa::TEXT ILIKE '%$q%' OR i_kode_jasa::TEXT ILIKE '%$q%')
        SQL;

        return $this->db->query($sql);
    }

    /** tujuan external yaitu, tujuan beda company atau sesama company dengan kategori jahit sebagai eksternal */
    public function is_tujuan_external($id)
    {
        $sql = <<<SQL
            SELECT a.id, a.id_company, a.id_company_bagian, b.id_kategori_jahit, c.e_nama_kategori
            FROM tm_keluar_pengadaan a
            INNER JOIN tr_bagian b ON b.i_bagian = a.i_tujuan AND b.id_company = a.id_company_bagian 
            LEFT JOIN tr_kategori_jahit c ON c.id = b.id_kategori_jahit
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $result = $query->row();

            if ($result->id_kategori_jahit == 2) {
                return true;
            }

            if ($result->id_company != $result->id_company_bagian) {
                return true;
            }
        }

        return false;
    }

    public function updateprint($id)
    {
        $this->db->query(
            "UPDATE tm_keluar_pengadaan SET n_print = n_print + 1, f_printed = TRUE WHERE id = $id"
        );
    }

    public function get_list_bagian_id_type_makloon($q = '')
    {
        $sql = <<<SQL
            SELECT a.id, a.i_bagian, a.e_bagian_name, a.id_type_makloon
            FROM tr_bagian a
            WHERE a.id_company = $this->id_company 
                AND a.f_status = 't'
                AND (a.i_bagian ILIKE '%$q%' OR a.e_bagian_name ILIKE '%$q%')                 
                AND a.i_type IN ('$this->I_TYPE_PENGADAAN')
            ORDER BY a.e_bagian_name
        SQL;
        return $this->db->query($sql);
    }

    private function is_revisi_document($id)
    {
        $sql = "SELECT n_revisi FROM tm_keluar_pengadaan WHERE id = $id";
        $query = $this->db->query($sql);
        if ((int) @$query->row()->n_revisi > 0) {
            return true;
        }
        return false;
    }
}
/* End of file Mmaster.php */