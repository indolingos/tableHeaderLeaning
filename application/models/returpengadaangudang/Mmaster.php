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
            $where = "AND d_retur BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }
        $datatables = new Datatables(new CodeigniterAdapter);

        /* $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_retur_keluar_gudang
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
            }
        } */
        $bagian = "AND a.i_bagian IN (SELECT
                i_bagian
            FROM
                tr_departement_cover
            WHERE
                i_departement = '" . $this->session->userdata('i_departement') . "'
                AND id_company = '" . $this->session->userdata('id_company') . "'
                AND username = '" . $this->session->userdata('username') . "')";

        $datatables->query("SELECT
                             0 as no,
                             a.id,
                             a.i_retur,
                             to_char(a.d_retur, 'dd-mm-yyyy') as d_retur,
                             a.i_tujuan,
                             b.e_bagian_name,
                             a.e_remark,
                             a.id_company,
                             a.i_status,
                             c.e_status_name,
                             a.i_bagian,
                             c.label_color as label,
                             f.i_level,
                             l.e_level_name,
                             k.id_closing,
                             '$dfrom' AS dfrom,
                             '$dto' AS dto,
                             '$i_menu' as i_menu,
                             '$folder' AS folder
                          FROM
                             tm_retur_keluar_gudang a 
                             join
                                tr_bagian ab
                                ON (a.i_bagian = ab.i_bagian and a.id_company = ab.id_company)
                             JOIN
                                tr_bagian b 
                                ON (a.i_tujuan = b.i_bagian AND a.id_company = b.id_company) 
                             JOIN
                                tr_status_document c 
                                ON (a.i_status = c.i_status) 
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
                            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_retur, 'yyyymm'))
                            WHERE 
                                a.id_company = '$idcompany' and ab.i_type = '09'
                             AND
                                a.i_status <> '5'
                          $where
                          $bagian
                          ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END,
                             a.i_retur asc", false);

        //   $datatables->edit('e_status_name', function ($data) {
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id           = trim($data['id']);
            $i_status     = trim($data['i_status']);
            $itujuan      = trim($data['i_tujuan']);
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_menu       = $data['i_menu'];
            $i_bagian = $data['i_bagian'];
            $id_closing = $data['id_closing'];

            $data       = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7)) {
                    if ($i_status == '2') {
                        $data .= "<a href=\"#\" onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
    
                if (check_role($i_menu, 5) && ($i_status == '6')) {
                    $data .= "<a href=\"#\" title='Print STB' onclick='cetak(\"$id\",\"$dfrom\",\"$dto\",\"$i_bagian\"); return false;'><i class='ti-printer text-warning fa-lg mr-3'></i></a>";
                }
            }

            return $data;
        });

        $datatables->hide('folder');
        $datatables->hide('i_menu');
        $datatables->hide('label');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_company');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('i_bagian');
        $datatables->hide('i_tujuan');
        $datatables->hide('id_closing');

        return $datatables->generate();
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    /*  public function changestatus($id,$istatus){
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
        $this->db->update('tm_retur_keluar_gudang', $data);
    } */


    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_retur_keluar_gudang a
                inner join tr_menu_approve b on (b.i_menu = '$this->i_menu')
                where a.id = '$id'
                group by 1,2", FALSE)->row();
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
                $this->db->query("DELETE FROM tm_menu_approve WHERE i_menu = '$this->i_menu' AND i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {

                    /** validasi ulang quantity saldo akhir */
                    if (!$this->validasi_saldo($id)) {
                        die('Saldo invalid');
                    }

                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->session->userdata('username'),
                        'd_approve' => date('Y-m-d'),
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_retur_keluar_gudang');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_retur_keluar_gudang', $data);
    }

    public function validasi_saldo($id)
    {
        /** default parameter */
        $id_company = $this->session->userdata('id_company');
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $d_awal = date('Y-m-01');
        $d_akhir = date('Y-m-d');
        $periode = date('Ym', strtotime($d_awal));
        $i_status = '6';

        $sql = <<<SQL
            SELECT b.id, c.id AS id_material, c.i_material, b.n_quantity_retur, x.n_saldo_akhir
            FROM tm_retur_keluar_gudang a
            INNER JOIN tm_retur_keluar_gudang_item b ON b.id_retur_keluar = a.id
            LEFT JOIN f_mutasi_material_pengadaan(
                $id_company, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_awal', '$d_akhir', '', '$i_status'
            ) x ON x.id_company = a.id_company AND x.id_material = b.id_material 
            LEFT JOIN tr_material c ON c.id = b.id_material
            WHERE a.id = $id
        SQL;

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                // jika terdapat satu saja quantity yg melebihi saldo akhir, maka dokumen tidak valid.
                if ((float) $row->n_quantity_retur > (float) $row->n_saldo_akhir) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    public function bagian()
    {
        /* 
    $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
    $this->db->from('tr_bagian a');
    $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
    $this->db->where('i_departement', $this->session->userdata('i_departement'));
    $this->db->where('username', $this->session->userdata('username'));
    $this->db->where('a.id_company', $this->session->userdata('id_company'));
    $this->db->order_by('e_bagian_name');
    return $this->db->get();
    */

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
        $this->db->select('i_retur');
        $this->db->from('tm_retur_keluar_gudang');
        $this->db->where('i_retur', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        //var_dump($thbl);
        $cek = $this->db->query("
            SELECT 
                substring(i_retur, 1, 4) AS kode 
            FROM tm_retur_keluar_gudang 
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata("id_company") . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'STBR';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_retur, 11, 4)) AS max
            FROM
                tm_retur_keluar_gudang
            WHERE to_char (d_retur, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND substring(i_retur, 1, 4) = '$kode'
            AND substring(i_retur, 6, 4) = substring('$thbl',1,4)
            AND id_company = '" . $this->session->userdata("id_company") . "'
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
        $this->db->from('tm_retur_keluar_gudang');
        return $this->db->get()->row()->id + 1;
    }

    /**@info i_type IN ('02','03') ACC PACKING DAN FINISHING */
    public function tujuan($i_menu, $idcompany)
    {
        return $this->db->query("SELECT a.*, b.i_kode_group_barang FROM
                                tr_bagian a
                                inner join tr_type b on b.i_type = a.i_type
                                WHERE a.id_company = '$idcompany' AND a.i_type in ('02','03') ORDER BY a.e_bagian_name");
    }

    public function getstock($dretur, $ibagian, $imaterial)
    {
        $dawal = date('Y-m-01', strtotime($dretur));
        $dakhir = date('Y-m-d', strtotime($dretur));
        $periode = date('Ym', strtotime($dretur));
        return $this->db->query("SELECT round(coalesce(n_saldo_akhir,0)) n_saldo_akhir
                                FROM f_mutasi_material_pengadaan($this->id_company, '$periode', '9999-01-01', '9999-01-31', '$dawal', '$dakhir', '$ibagian') a
                                where a.id_material in ($imaterial)
                                ;",false);
    }

    public function material($cari, $itujuan)
    {
        $idcompany = $this->session->userdata('id_company');

        return $this->db->query("SELECT DISTINCT 
                                      a.id,
                                      a.i_material,
                                      UPPER(a.e_material_name)||' ~ '||s.e_satuan_name AS e_material_name
                                FROM
                                    tr_material a
                                INNER JOIN tr_satuan s ON (s.i_satuan_code = a.i_satuan_code AND a.id_company = s.id_company)
                                WHERE
                                    a.id_company = '$idcompany'
                                    AND a.f_status = 't'
                                    AND (a.i_material ILIKE '%$cari%'
                                        OR a.e_material_name ILIKE '%$cari%')
                                    AND a.i_kode_group_barang = '$itujuan'
                                ORDER BY
                                    a.i_material ASC
                              ", FALSE);
    }

    public function jeniskeluar()
    {
        //return $this->db->get("tr_jenis_barang_keluar");
        return $this->db->query(" select * from tr_jenis_barang_keluar where id in (1,2)");
    }

    function insertheader($id, $iretur, $ibagian, $dateretur, $itujuan, $eremarkh, $ijenis)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->set(
            array(
                'id'                    => $id,
                'id_company'            => $idcompany,
                'i_retur'               => $iretur,
                'd_retur'               => $dateretur,
                'i_bagian'              => $ibagian,
                'i_tujuan'              => $itujuan,
                'e_remark'              => $eremarkh,
                'id_jenis_barang_keluar'=> $ijenis,
                'i_status'              => '1',
                'd_entry'               => current_datetime(),
            )
        );
        $this->db->insert('tm_retur_keluar_gudang');
    }

    function insertdetail($id, $idmaterial, $nquantity)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->set(
            array(
                'id_retur_keluar'           => $id,
                'id_material'               => $idmaterial,
                'n_quantity_retur'          => $nquantity,
                'id_company'                => $idcompany,
                'n_quantity_set_return'     => $nquantity,
                'n_qty_retur'               => $nquantity,
                'n_qty_penyusun'            => $nquantity,
                'n_qty_kekurangan'          => $nquantity
            )
        );
        $this->db->insert('tm_retur_keluar_gudang_item');
    }

    function cek_data($id, $idcompany)
    {
        $this->db->select(" 
                           a.id,
                           a.i_retur,
                           to_char(a.d_retur, 'dd-mm-yyyy') as d_retur,
                           a.i_bagian,
                           a.i_tujuan,
                           a.e_remark,
                           a.i_status,
                           a.id_jenis_barang_keluar
                        FROM
                           tm_retur_keluar_gudang a 
                        WHERE
                           a.id = '$id'
                        AND 
                           a.id_company = '$idcompany' 
                        ORDER BY
                           d_retur asc", false);
        return $this->db->get();
    }

    public function dataviewdetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
                              SELECT
                                 b.id_material,
                                 c.i_material,
                                 c.e_material_name,
                                 b.n_quantity_retur
                              FROM
                                 tm_retur_keluar_gudang a 
                                 JOIN
                                    tm_retur_keluar_gudang_item b 
                                    ON (a.id = b.id_retur_keluar) 
                                 JOIN
                                   tr_material c 
                                    ON (b.id_material = c.id AND a.id_company = c.id_company) 
                              WHERE
                                 a.id = '$id'
                              AND 
                                 a.id_company = '$idcompany'
                          ", FALSE);
    }

    public function dataeditdetail($id)
    {
        $d_jangka_awal = '9999-01-01';
        $d_jangka_akhir = '9999-01-31';
        $d_awal = date('Y-m-01');
        $d_akhir = date('Y-m-d');
        $periode = date('Ym', strtotime($d_awal));
        $i_status = '6';
        $idcompany  = $this->session->userdata('id_company');
        return $this->db->query("
            SELECT a.* ,c.i_material ,c.e_material_name, initcap(s.e_satuan_name) AS e_satuan_name, round(coalesce(x.n_saldo_akhir,0)) n_saldo_akhir
            FROM tm_retur_keluar_gudang_item a
            inner JOIN tm_retur_keluar_gudang b ON (b.id = a.id_retur_keluar AND b.id_company = a.id_company)
            inner join tr_material c ON (a.id_material = c.id AND c.id_company = a.id_company)
            INNER JOIN tr_satuan s ON (s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company)
            left join f_mutasi_material_pengadaan($idcompany, '$periode', '$d_jangka_awal', '$d_jangka_akhir', '$d_awal', '$d_akhir', '', '$i_status') x ON x.id_company = a.id_company AND x.id_material = a.id_material 
            WHERE a.id_retur_keluar = $id AND a.id_company = $idcompany", FALSE);
    }

    function updateheader($id, $iretur, $dateretur, $ibagian, $itujuan, $eremarkh, $ijenis)
    {
        $idcompany  = $this->session->userdata('id_company');
        $dentry = date("Y-m-d");
        $this->db->set(
            array(
                'i_retur'           => $iretur,
                'd_retur'           => $dateretur,
                'i_bagian'          => $ibagian,
                'id_jenis_barang_keluar'=> $ijenis,
                'i_tujuan'          => $itujuan,
                'e_remark'          => $eremarkh,
                'd_update'          => current_datetime(),
            )
        );

        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_retur_keluar_gudang');
    }

    function deletedetail($id)
    {
        $idcompany  = $this->session->userdata('id_company');
        $this->db->query("DELETE FROM tm_retur_keluar_gudang_item WHERE id_retur_keluar='$id' AND id_company = '$idcompany'");
    }

    public function doc($imenu)
    {
        $this->db->select('doc_qe');
        $this->db->from('public.tm_menu');
        $this->db->where('i_menu', $imenu);
        return $this->db->get();
    }

    function cek_data_print($id, $idcompany)
    {
        $sql = "SELECT a.id,
                    a.i_retur AS i_document,
                    to_char(a.d_retur, 'dd-mm-yyyy') as date_document,
                    a.i_bagian,
                    a.i_tujuan,
                    a.e_remark,
                    a.i_status,
                    c.e_jenis_name,
                    b2.e_bagian_name,
                    b3.e_bagian_name AS e_bagian_receive_name
                FROM tm_retur_keluar_gudang a 
                INNER JOIN tr_bagian b2 ON b2.i_bagian = a.i_bagian AND b2.id_company = a.id_company
                INNER JOIN tr_bagian b3 ON b3.i_bagian = a.i_tujuan AND b3.id_company = a.id_company
                INNER JOIN tr_jenis_barang_keluar c on c.id = a.id_jenis_barang_keluar
                WHERE a.id = '$id' AND a.id_company = '$idcompany' 
                ORDER BY d_retur asc";

        return $this->db->query($sql);
    }

    public function dataeditdetail_print($id)
    {
        $idcompany  = $this->session->userdata('id_company');

        $sql = "SELECT a.* ,c.i_material ,c.e_material_name, initcap(s.e_satuan_name) as e_satuan_name
                    FROM tm_retur_keluar_gudang_item a
                    inner JOIN tm_retur_keluar_gudang b ON (b.id = a.id_retur_keluar AND b.id_company = a.id_company)
                    inner join tr_material c ON (a.id_material = c.id AND c.id_company = a.id_company)
                    INNER JOIN tr_satuan s ON (s.i_satuan_code = c.i_satuan_code AND c.id_company = s.id_company)
                    WHERE a.id_retur_keluar = $id AND a.id_company = $idcompany";

        return $this->db->query($sql);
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

    public function running_number($tgl, $i_bagian) {        
        require_once APPPATH . 'libraries/Running_number.php';

        $running_number = new Running_number($i_bagian, null, $tgl, 'tm_retur_keluar_gudang', 'd_retur', 'i_retur', null, null, $is_retur=true);
        return $running_number->generate();
    }

}
/* End of file Mmaster.php */