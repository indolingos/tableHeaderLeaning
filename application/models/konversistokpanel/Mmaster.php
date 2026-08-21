<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    protected $table_header = 'tm_konversi_panel';
    protected $table_item = 'tm_konversi_panel_item';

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
            SELECT DISTINCT
                a.id, a.i_document, 
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                c.e_bagian_name,
                CONCAT(b.i_product_base, ' - ', d.e_color_name, ' - ' , e.e_size_name) AS e_product, ac.bagian,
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
            FROM $this->table_header a
            INNER JOIN tr_product_wip ab ON ab.id = a.id_product_wip
            INNER JOIN tm_panel_item ac ON ac.id_product_wip = ab.id AND ac.i_panel = a.i_panel AND ac.id_marker = a.id_marker
            INNER JOIN tr_product_base b ON b.id = ab.id_product_base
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
        $datatables->hide('e_remark');
        return $datatables->generate();
    }

    public function bagian()
    {
        return $this->db->query(
            "SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement 
            FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' AND a.i_type IN ('08')
            ORDER BY 4, 3 ASC NULLS LAST"
        );
    }

    public function get_list_product_wip($cari='')
    {
        $sql = <<<SQL
            SELECT a.id, a.i_product_wip, a.e_product_wipname, b.e_color_name, c.e_size_name
            FROM tr_product_wip a
            INNER JOIN tr_product_base ab ON ab.id = a.id_product_base
            INNER JOIN tr_color b ON b.i_color = a.i_color AND b.id_company = a.id_company
            INNER JOIN tr_size c ON c.id = a.id_size
            WHERE ab.f_status = 't' 
                AND ab.id_company = '$this->id_company'
                AND (ab.i_product_base ILIKE '%$cari%' OR ab.e_product_basename ILIKE '%$cari%')
            ORDER BY i_product_wip
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_material($id_product_wip='0', $cari='')
    {
        $sql = <<<SQL
            SELECT distinct a.id, a.i_material, a.e_material_name
            FROM tr_material a
            INNER JOIN tm_panel_item b on b.id_material = a.id AND b.id_product_wip = $id_product_wip
            WHERE a.f_status = 't' 
                AND a.id_company = $this->id_company
                AND (a.i_material ILIKE '%$cari%' OR a.e_material_name ILIKE '%$cari%')
            ORDER BY i_material
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_marker($id_product_wip, $id_material, $bagian, $cari='')
    {
        $sql = <<<SQL
            SELECT distinct c.id, replace(c.e_marker_name, 'Marker', '') e_marker_name
            FROM tr_material a
            INNER JOIN tm_panel_item b on b.id_material = a.id AND b.id_product_wip = $id_product_wip and b.id_material = $id_material
            inner join tr_marker c on c.id = b.id_marker
            WHERE a.f_status = 't' 
                AND a.id_company = $this->id_company
                and b.bagian ilike '%$bagian%'
                AND (c.e_marker_name ilike '%$cari%')
        SQL;
        return $this->db->query($sql);
    }

    public function get_list_bagian_panel($id_product_wip, $id_material, $d_document, $i_bagian, $cari='')
    {
        $i_periode = date('Ym', strtotime($d_document));
        $dfrom = date('Y-m-01', strtotime($d_document));
        $dto = date('Y-m-d', strtotime($d_document));

        $sql = <<<SQL
            SELECT a.i_panel, trim(a.bagian) as bagian, coalesce(b.n_saldo_akhir, 0) n_saldo_akhir
            FROM (
                select distinct on (id_product_wip, i_panel) id_product_wip, i_panel, bagian
                from tm_panel_item a
                inner join tr_product_wip b on b.id = a.id_product_wip and b.id_company = $this->id_company
                where a.f_status = 't'
                    and a.id_product_wip = $id_product_wip
                    and a.id_material = $id_material
                    and (a.bagian ilike '%$cari%')
            ) a
            LEFT JOIN f_mutasi_saldoawal_pengesettan_panel($this->id_company, '$i_periode', '9999-01-01', '9999-01-31', '$dfrom', '$dto', '$i_bagian', '6') b ON b.id_product_wip = a.id_product_wip AND b.i_panel = a.i_panel
            ORDER BY 2
        SQL;
        return $this->db->query($sql);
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

    public function insert_header($i_bagian, $i_document, $d_document, $id_product_wip, $i_panel, $n_quantity, $e_remark, $file_name, $id_marker)
    {
        $data = [
            'i_bagian' => $i_bagian,
            'd_document' => $d_document,
            'i_document' => $i_document,
            'id_product_wip' => $id_product_wip,
            'i_panel' => $i_panel,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark,
            'id_company' => $this->id_company,
            'e_file_path' => $file_name,
            'id_marker' => $id_marker,
            'username_create' => $this->username
        ];

        $this->db->insert($this->table_header, $data);
    }

    public function update_header($id, $i_bagian, $i_document, $d_document, $id_product_wip, $i_panel, $n_quantity, $e_remark, $file_name)
    {
        $data = [
            'i_bagian' => $i_bagian,
            'd_document' => $d_document,
            'i_document' => $i_document,
            'id_product_wip' => $id_product_wip,
            'i_panel' => $i_panel,
            'n_quantity' => $n_quantity,
            'e_remark' => $e_remark,
            'id_company' => $this->id_company,
            'e_file_path' => $file_name,
        ];

        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function insert_item($id_document, $id_product_wip, $i_panel, $n_quantity, $id_marker)
    {
        $data = [
            'id_document' => $id_document,
            'id_product_wip' => $id_product_wip,
            'i_panel' => $i_panel,
            'n_quantity' => $n_quantity,
            'id_marker' => $id_marker,
        ];

        $this->db->insert($this->table_item, $data);
    }

    public function delete_detail($id_document)
    {
        $this->db->where('id_document', $id_document);
        $this->db->delete($this->table_item);
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from $this->table_header a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','$this->table_header');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
                'i_approve_urutan'  => 1,
            );
        }
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function get_product_base($id_product_base)
    {
        $sql = "SELECT string_agg(i_product_base, ', ') as i_product_base FROM tr_product_base WHERE id IN ($id_product_base)";

        return $this->db->query($sql);
    }

    public function get_data_header($id)
    {
        $query = $this->db->query("SELECT * FROM tm_konversi_panel WHERE id = $id")->row();
        $ibagian = $query->i_bagian;
        $d_document = $query->d_document;
        $i_periode = date('Ym', strtotime($d_document));
        $dfrom = date('Y-m', strtotime($d_document)) . '-01';
        $dto = date('Y-m-t', strtotime($d_document));
        $sql = <<<SQL
            WITH CTE AS (
                SELECT DISTINCT
                    a.*, aa.e_bagian_name, ab.i_product_wip, ab.e_product_wipname, d.e_color_name, e.i_size, e.e_size_name,
                    ac.id_material, ad.i_material, ad.e_material_name,
                    ac.bagian,
                    to_char(a.d_document, 'YYYYMM') AS i_periode, 
                    to_char(a.d_document, 'YYYY-MM-01') AS d_from,
                    a.id_marker, REPLACE(f.e_marker_name, 'Marker', '') e_marker_name
                FROM $this->table_header a
                INNER JOIN tr_bagian aa on aa.i_bagian = a.i_bagian and aa.id_company = a.id_company
                INNER JOIN tr_product_wip ab ON ab.id = a.id_product_wip
                INNER JOIN tm_panel_item ac ON ac.id_product_wip = ab.id AND ac.i_panel = a.i_panel and ac.id_marker = a.id_marker
                INNER JOIN tr_material ad ON ad.id = ac.id_material
                INNER JOIN tr_product_base b ON b.id = ab.id_product_base
                INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
                INNER JOIN tr_size e ON e.id = b.id_size
                LEFT JOIN tr_marker f ON f.id = a.id_marker
                WHERE a.id = '$id'
            )
            SELECT a.*, f.n_saldo_akhir
            FROM CTE a
            LEFT JOIN produksi.f_mutasi_saldoawal_pengesettan_panel(
                '$this->id_company', 
                (SELECT i_periode FROM CTE), 
                '9999-01-01'::date, 
                '9999-12-31'::date, 
                (SELECT d_from FROM CTE)::date,
                (SELECT d_document FROM CTE)::date, 
                (SELECT i_bagian FROM CTE), 
                '6'
            ) f ON f.id_product_wip = a.id_product_wip AND f.i_panel = a.i_panel
        SQL;

        return $this->db->query($sql);
    }

    public function get_data_detail($id_document)
    {
        $sql = <<<SQL
            SELECT DISTINCT
                a.*, ab.i_product_wip, ab.e_product_wipname, d.e_color_name, e.e_size_name,
                ac.id_material, ad.i_material, ad.e_material_name,
                ac.bagian,
                replace(f.e_marker_name, 'Marker', '') e_marker_name
            FROM $this->table_item a
            INNER JOIN tr_product_wip ab ON ab.id = a.id_product_wip
            INNER JOIN tm_panel_item ac ON ac.id_product_wip = ab.id AND ac.i_panel = a.i_panel AND ac.id_marker = a.id_marker
            INNER JOIN tr_material ad ON ad.id = ac.id_material
            INNER JOIN tr_product_base b ON b.id = ab.id_product_base
            INNER JOIN tr_color d ON d.i_color = b.i_color AND d.id_company = b.id_company 
            INNER JOIN tr_size e ON e.id = b.id_size
            LEFT JOIN tr_marker f ON f.id = a.id_marker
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

    public function running_number($tgl, $i_bagian) {
        $thbl = date('ym', strtotime($tgl));
        $tahun = date('Y', strtotime($tgl));
        return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, null, null);
    }
}

/* End of file Mmaster.php */