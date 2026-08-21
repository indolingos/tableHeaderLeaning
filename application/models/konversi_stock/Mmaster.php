<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    public function data($i_menu, $folder, $dfrom, $dto)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $and   = "AND a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $and   = "";
        }

        $datatables = new Datatables(new CodeigniterAdapter);

        $id_company = $this->session->userdata('id_company');
        $sql = <<<SQL
            SELECT 
                a.id, a.i_document, 
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                c.e_bagian_name,
                aa.e_jenis_name,
                a.e_remark,
                e_status_name,
                label_color,
                l.i_level,
                l.e_level_name,
                td.i_departement,
                td.e_departement_name,
                a.i_status,
                k.id_closing,
                '$i_menu' as i_menu, 
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                a.d_entry
            FROM tm_konversi_stock a
            INNER JOIN tr_jenis_konversi aa on aa.id = a.id_jenis_konversi
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_bagian c on c.i_bagian = a.i_bagian and c.id_company = a.id_company
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size 
            INNER JOIN tr_status_document f ON (f.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve g on (a.i_approve_urutan = g.n_urut and g.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (g.i_level = l.i_level)
            LEFT JOIN public.tr_departement td on (g.i_departement = td.i_departement)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            LEFT JOIN tr_departement p ON p.i_departement = case when '$this->i_departement' = g.i_departement then g.i_departement when '$this->i_departement' = g.i_departement_jasa then g.i_departement_jasa else g.i_departement end
            WHERE b.id_company = '$id_company'
            AND a.i_status <> '5'
            $and
            AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = $this->company)
            ORDER BY a.i_document DESC
        SQL;
        $datatables->query($sql, FALSE);
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $departemen = ($data['e_departement_name'] == null) ? $data['e_bagian_name'] : $data['e_departement_name'];
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'] . ' ' . $departemen;
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $i_status = $data['i_status'];
            $dfrom = $data['dfrom'];
            $dto = $data['dto'];
            $i_level = $data['i_level'];
            $i_departement = $data['i_departement'];
            $id_closing   = $data['id_closing'];
            $data = '';
            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='View' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";
            }
            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7' || $i_status == '15')) {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if (($i_level == $this->level && $i_departement == $this->departement) || 1 == $this->level) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\"); return false;'><i class='ti-close text-danger fa-lg mr-3'></i></a>";
                }
            }
            return $data;
        });
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('d_entry');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('e_departement_name');
        $datatables->hide('i_departement');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $ibagian)
    {
        $kode = 'KVR';
        if (strlen($kode) == 4) {
            $sql = $this->db->query("SELECT max(substring(i_document, 11, 4)) AS max 
                FROM tm_konversi_stock
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 3) {
            $sql = $this->db->query("SELECT max(substring(i_document, 10, 4)) AS max
                FROM tm_konversi_stock
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        } elseif (strlen($kode) == 2) {
            $sql = $this->db->query("SELECT max(substring(i_document, 9, 4)) AS max 
                FROM tm_konversi_stock
                WHERE to_char (d_document, 'yymm') = '$thbl'
                AND i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = '$this->id_company'
                AND i_document ILIKE '$kode%'
            ", false);
        }
        if ($sql->num_rows() > 0) {
            foreach ($sql->result() as $row) {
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

    public function bagian()
    {
        return $this->db->query(
            "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement 
            FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND a.f_pusat = TRUE AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
            ORDER BY 4, 3 ASC NULLS LAST"
        );
    }

    public function get_product($cari, $products)
    {
        $where = '';
        if ($products != '') {
            $where = "AND a.id not in ($products)";
        }
        return $this->db->query(
            "SELECT a.id, i_product_base||' - '||e_product_basename||' '||e_color_name||' ('||i_size||')' as text
            FROM tr_product_base a
            INNER JOIN tr_color b ON (
                b.i_color = a.i_color AND a.id_company = b.id_company
            )
            LEFT JOIN tr_size s ON s.id = a.id_size
            WHERE a.id_company = '$this->id_company' AND (
                i_product_base ilike '%$cari%' 
                OR e_product_basename ilike '%$cari%'
                OR e_color_name ilike '%$cari%'
            )
            $where
            ORDER BY 2
        "
        );
    }

    public function get_jenis($cari)
    {
        $sql = <<<SQL
            select id, e_jenis_name as text, f_plus from tr_jenis_konversi where e_jenis_name ilike '%$cari%'
        SQL;
        return $this->db->query($sql);
    }

    public function get_stock($id_product, $ibagian, $d_document)
    {
        if ($d_document != null || $d_document != '') {
            $i_periode = date('Ym', strtotime($d_document));
            $dfromjangka = '9999-01-01';
            $dtojangka = '9999-12-31';
            $dfrom = date('Y-m', strtotime($d_document)) . '-01';
            $dto = date('Y-m-d', strtotime($d_document));
        } else {
            $i_periode = date('Ym');
            $dfromjangka = '9999-01-01';
            $dtojangka = '9999-12-31';
            $dfrom = date('Y-m-01');
            $dto = date('Y-m-t');
        }


        $sql = <<<SQL
            SELECT x.*
            from produksi.f_mutasi_stock_gudang_jadi_git('$this->id_company', '$i_periode', '$dfromjangka', '$dtojangka', '$dfrom', '$dto', '$ibagian') x
            where x.id_product_base = $id_product
        SQL;

        return $this->db->query($sql);
    }

    public function insert_header($id_product_base, $id_jenis_konversi, $i_document, $d_document, $ibagian, $n_qty, $e_remark = '', $id_company)
    {
        $data = [
            'id_product_base' => $id_product_base,
            'i_bagian' => $ibagian,
            'd_document' => $d_document,
            'i_document' => $i_document,
            'id_jenis_konversi' => $id_jenis_konversi,
            'n_quantity' => $n_qty,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
            'username_create' => $this->username
        ];

        $this->db->insert('tm_konversi_stock', $data);
    }

    public function update_header($id, $id_product_base, $id_jenis_konversi, $i_document, $d_document, $ibagian, $n_qty, $e_remark = '', $id_company)
    {
        $data = [
            'id_product_base' => $id_product_base,
            'i_bagian' => $ibagian,
            'd_document' => $d_document,
            'i_document' => $i_document,
            'id_jenis_konversi' => $id_jenis_konversi,
            'n_quantity' => $n_qty,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
            'username_create' => $this->username
        ];

        $this->db->where('id', $id);
        $this->db->update('tm_konversi_stock', $data);
    }

    public function insert_item($id_document, $id_product_base, $n_qty, $e_remark = '')
    {
        $data = [
            'id_document' => $id_document,
            'id_product_base_item' => $id_product_base,
            'n_quantity' => $n_qty,
            'e_remark' => $e_remark
        ];

        $this->db->insert('tm_konversi_stock_item', $data);
    }

    public function delete_detail($id_document)
    {
        $this->db->where('id_document', $id_document);
        $this->db->delete('tm_konversi_stock_item');
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_konversi_stock a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_konversi_stock');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
                'i_approve_urutan'  => 1,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_konversi_stock', $data);
    }

    public function get_product_base($id_product_base)
    {
        $sql = "SELECT string_agg(i_product_base, ', ') as i_product_base FROM tr_product_base WHERE id IN ($id_product_base)";

        return $this->db->query($sql);
    }

    public function get_data_header($id)
    {
        $query = $this->db->query("SELECT * FROM tm_konversi_stock WHERE id = $id")->row();
        $ibagian = $query->i_bagian;
        $d_document = $query->d_document;
        $i_periode = date('Ym', strtotime($d_document));
        $dfrom = date('Y-m', strtotime($d_document)) . '-01';
        $dto = date('Y-m-t', strtotime($d_document));
        $sql = <<<SQL
            SELECT 
                a.*, aa.e_bagian_name, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size, f.n_saldo_akhir, ab.e_jenis_name
            FROM tm_konversi_stock a
            INNER JOIN tr_bagian aa on aa.i_bagian = a.i_bagian and aa.id_company = a.id_company
            INNER JOIN tr_jenis_konversi ab on ab.id = a.id_jenis_konversi
            INNER JOIN tr_product_base b ON b.id = a.id_product_base
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size 
            LEFT JOIN produksi.f_mutasi_stock_gudang_jadi('$this->id_company', '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto', '$ibagian', '') f ON f.id_product_base = a.id_product_base
            WHERE a.id = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id_document)
    {
        $query = $this->db->query("SELECT * FROM tm_konversi_stock WHERE id = $id_document")->row();
        $ibagian = $query->i_bagian;
        $d_document = $query->d_document;
        $i_periode = date('Ym', strtotime($d_document));
        $dfrom = date('Y-m', strtotime($d_document)) . '-01';
        $dto = date('Y-m-t', strtotime($d_document));
        $sql = <<<SQL
            SELECT 
                a.*, b.i_product_base, b.e_product_basename, d.e_color_name, e.i_size, f.n_saldo_akhir
            FROM tm_konversi_stock_item a
            INNER JOIN tm_konversi_stock aa on aa.id = a.id_document
            INNER JOIN tr_product_base b ON b.id = a.id_product_base_item                
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size 
            LEFT JOIN produksi.f_mutasi_stock_gudang_jadi('$this->id_company', '$i_periode', '9999-01-01', '9999-12-31', '$dfrom', '$dto', '$ibagian', '') f ON f.id_product_base = a.id_product_base_item
            WHERE a.id_document = '$id_document'
        SQL;

        return $this->db->query($sql);
    }

    public function validate_bundling_product($id_product_base)
    {
        $sql = "SELECT a.*, b.i_product_base, b.e_product_basename
                FROM tr_product_bundling a
                INNER JOIN tr_product_base b on b.id = a.id_product_base
                WHERE a.id_product_base = '$id_product_base' AND a.f_status = 't'";

        return $this->db->query($sql);
    }
}

/* End of file Mmaster.php */