<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{

    function data($i_menu, $folder, $dfrom, $dto)
    {
        $id_company = $this->id_company;
        $cek = $this->db->query("SELECT
                id_bagian_supplier
            FROM
                tm_stockopname_jasa
            WHERE
                i_status <> '5'
                AND d_document BETWEEN to_date('$dfrom','01-mm-yyyy') AND to_date('$dto','01-mm-yyyy') AND id_company = '$id_company'
                /* AND id_bagian_supplier IN (
                    SELECT
                        b.id
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                    WHERE
                        i_departement = '$this->i_departement'
                        AND username = '$this->username'
                        AND a.id_company = '$id_company') */
        ", FALSE);
        if ($this->session->userdata('i_departement') == '1') {
            $bagian = "";
        } else {
            /* if ($cek->num_rows() > 0) {
                $id_bagian_supplier = $cek->row()->id_bagian_supplier;
                $bagian = "AND a.id_bagian_supplier = '$id_bagian_supplier' ";
            } else {
                $bagian = "AND a.id_bagian_supplier IN (SELECT
                          b.id
                      FROM
                          tr_departement_cover a
                      INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                      WHERE
                          i_departement = '$this->i_departement'
                          AND username = '$this->username'
                          AND a.id_company = '$id_company')";
            } */
            /* $bagian = ''; */
            $bagian = "AND a.id_bagian_supplier IN (SELECT
                          b.id
                      FROM
                          tr_departement_cover a
                      INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                      WHERE
                          i_departement = '$this->i_departement'
                          AND username = '$this->username'
                          AND a.id_company = '$id_company')";
        }

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                a.id as no,
                a.id,
                a.id_company,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.id_bagian_supplier,
                coalesce(d.e_bagian_name, dd.e_supplier_name) as e_bagian_supplier_name,
                cc.e_type_makloon_name,
                a.i_status,
                a.e_remark,
                a.id_kategori_jahit,
                b.e_nama_kategori,
                c.e_status_name,
                c.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$i_menu' as i_menu,
                '$folder' as folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto 
            FROM
                tm_stockopname_jasa a 
            INNER JOIN
                tr_status_document c 
                ON (c.i_status = a.i_status) 
            INNER JOIN tr_type_makloon_base cc 
                on (cc.id = a.id_type_makloon)
            INNER JOIN tr_kategori_jahit b on b.id = a.id_kategori_jahit
            LEFT JOIN
                tr_bagian d 
                ON (a.id_bagian_supplier = d.id AND a.e_table_name = 'tr_bagian') 
            LEFT JOIN
                tr_supplier dd 
                ON (a.id_bagian_supplier = dd.id AND a.e_table_name = 'tr_supplier')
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
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_document, 'yyyymm'))
            WHERE
                a.d_document between to_date('$dfrom', 'dd-mm-yyyy') AND to_date('$dto', 'dd-mm-yyyy') 
                AND a.id_company = '$id_company'
                AND a.i_status <> '5' 
                AND CASE WHEN a.e_table_name = 'tr_bagian' THEN a.id_bagian_supplier IN (
                    SELECT
                        b.id
                    FROM
                        tr_departement_cover a
                    INNER JOIN tr_bagian b on b.i_bagian = a.i_bagian and b.id_company = a.id_company
                    WHERE
                        i_departement = '$this->i_departement'
                        AND username = '$this->username'
                        AND a.id_company = '$id_company'
                ) ELSE TRUE END
            ORDER BY
                d_document DESC,
                a.i_document DESC
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('e_nama_kategori', function ($data) {
            $id_kategori_jahit = $data['id_kategori_jahit'];
            $e_nama_kategori = $data['e_nama_kategori'];
            if ($id_kategori_jahit == 1) {
                $color = 'success';
            } else {
                $color = 'danger';
            }
            return '<span class="label label-' . $color . ' label-rouded">' . $e_nama_kategori . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id        = trim($data['id']);
            $i_menu    = $data['i_menu'];
            $folder    = $data['folder'];
            $i_status  = $data['i_status'];
            $dfrom     = $data['dfrom'];
            $dto       = $data['dto'];
            $id_closing       = $data['id_closing'];
            $data      = '';

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye text-success'></i></a>&nbsp;&nbsp;&nbsp;";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt '></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 7)) {
                    if ($i_status == '2') {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary'></i></a>&nbsp;&nbsp;&nbsp;";
                    }
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('id_company');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_bagian_supplier');
        $datatables->hide('id_kategori_jahit');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_stockopname_jasa');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $tahun, $ibagian, $etablename)
    {
        $kode = 'SO';

        if ($etablename == 'tr_bagian') {
            $sql = <<<SQL
                WITH CTE AS (
                    SELECT i_type FROM tr_bagian WHERE id = $ibagian
                )
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_stockopname_jasa a
                INNER JOIN tr_bagian b ON b.id = a.id_bagian_supplier
                WHERE b.i_type IN (SELECT i_type FROM CTE)
                    AND a.id_company = $this->id_company
                    AND a.e_table_name = '$etablename'
                    AND to_char(d_document, 'yymm') = '$thbl'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
            SQL;
            $kode_gudang = $this->get_kode_gudang($ibagian) . '-';
        } else {
            $sql = <<<SQL
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_stockopname_jasa a
                WHERE a.id_company = $this->id_company
                    AND a.e_table_name = '$etablename'
                    AND to_char(d_document, 'yymm') = '$thbl'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
            SQL;
            $kode_gudang = '';
        }

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        return $kode . '-' . $kode_gudang . $thbl . '-' . sprintf('%06d', $count);
    }

    public function get_kode_gudang($id_bagian_supplier)
    {
        $text = '';

        $sql = <<<SQL
            SELECT e_kode_lokasi 
            FROM tr_type a
            INNER JOIN tr_bagian b ON b.i_type = a.i_type
            WHERE b.id = $id_bagian_supplier
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $text = $query->row()->e_kode_lokasi;
        } else {
            $text = '';
        }

        return $text;
    }

    public function kategorijahit($id)
    {
        return $this->db->query("SELECT id, e_nama_kategori
        FROM tr_kategori_jahit
        WHERE f_status = 't' and id = $id
        ", false);
    }

    public function typemakloon()
    {
        return $this->db->query("SELECT id, i_type_makloon, e_type_makloon_name
        FROM tr_type_makloon_base
        WHERE f_status = 't'
        ", false);
    }

    public function supplier()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_supplier as i_bagian_supplier, e_supplier_name as e_bagian_supplier_name, 'tr_supplier' as etablename
            FROM tr_supplier a 
            WHERE a.f_status = 't' AND a.id_company = '$this->id_company' 
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function bagian()
    {
        return $this->db->query("SELECT DISTINCT a.id, a.i_bagian as i_bagian_supplier, e_bagian_name as e_bagian_supplier_name, d.i_departement, 'tr_bagian' as etablename
            FROM tr_bagian a 
            INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
            LEFT JOIN tr_type c on (a.i_type = c.i_type)
            LEFT JOIN public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
            WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company' 
            ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function cek_kode($kode, $ibagian)
    {
        $this->db->select('i_document');
        $this->db->from('tm_stockopname_jasa');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->id_company);
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function get_typemakloon($itypemakloon)
    {
        return $this->db->query("SELECT id, e_type_makloon_name FROM tr_type_makloon_base WHERE id = '$itypemakloon'", FALSE);
    }

    public function get_supplier($isupplier, $idcompany)
    {
        return $this->db->query("SELECT id, e_supplier_name as e_bagiansupplier_name, 'tr_supplier' as e_table_name FROM tr_supplier WHERE id = '$isupplier' AND id_company = '$idcompany'", FALSE);
    }

    public function get_bagian($ibagian, $idcompany)
    {
        return $this->db->query("SELECT id, e_bagian_name as e_bagiansupplier_name, 'tr_bagian' as e_table_name FROM tr_bagian WHERE id = '$ibagian' AND id_company = '$idcompany'", FALSE);
    }

    /*----------  CARI BARANG  ----------*/
    public function barang($cari, $ibagian, $ddocument, $itypemakloon, $ikategorijahit)
    {
        if ($ikategorijahit == 1) {
            $sql = <<<SQL
                WITH sisa AS (
                    SELECT 
                        b.id, g.id_product, g.e_table_name, sum(g.n_quantity) AS n_quantity
                    FROM tm_penerimaan_order_item a
                    INNER JOIN tm_penerimaan_order b ON b.id = a.id_document
                    INNER JOIN tr_satuan c ON c.id = a.id_satuan
                    INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name
                    INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name 
                    INNER JOIN tm_sj f ON f.id_document_reff = d.id AND f.e_table_name = 'tm_spj' AND f.i_status IN ('1','2','3','6') 
                    INNER JOIN tm_sj_item g ON g.id_document = f.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name 
                    WHERE b.id_type_makloon = $itypemakloon
                    GROUP BY 1,2,3 ORDER BY 1,2
                )
                SELECT DISTINCT a.id_product, a.i_product_jasa, a.e_product_jasa_name, e.e_color_name, f.e_size_name, a.id_satuan, c.e_satuan_name, a.e_table_name, a.n_quantity - coalesce(g.n_quantity, 0) as n_quantity, '' as e_remark
                FROM tm_penerimaan_order_item a
                INNER JOIN tm_penerimaan_order b on b.id = a.id_document
                INNER JOIN tr_satuan c on c.id = a.id_satuan
                left join tr_product_base d on d.id = a.id_product
                left join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                left join tr_size f on f.id = d.id_size
                LEFT JOIN sisa g ON g.id = b.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE b.i_status = '6' and b.id_company = $this->id_company and b.id_type_makloon = $itypemakloon --and a.n_quantity - coalesce(g.n_quantity, 0) > 0
            SQL;
        } else {
            $sql = <<<SQL
                WITH sisa AS (
                    SELECT a.id_document_reff, b.id_product, b.e_table_name, sum(b.n_quantity) as n_quantity FROM tm_sj_masuk_makloon_jasa a
                    INNER JOIN tm_sj_masuk_makloon_jasa_item b on b.id_document = a.id
                    WHERE a.id_company = $this->id_company and a.i_status in ('1','2','3','6') and a.id_type_makloon = $itypemakloon
                    group by 1,2,3
                )
                SELECT DISTINCT a.id_product, a.i_product_jasa, a.e_product_jasa_name, e.e_color_name, f.e_size_name, a.id_satuan, c.e_satuan_name, a.e_table_name, a.n_quantity - coalesce(g.n_quantity, 0) as n_quantity, '' as e_remark
                FROM tm_sj_keluar_makloon_jasa_item a
                INNER JOIN tm_sj_keluar_makloon_jasa b on b.id = a.id_document
                INNER JOIN tr_satuan c on c.id = a.id_satuan
                left join tr_product_base d on d.id = a.id_product
                left join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                left join tr_size f on f.id = d.id_size
                LEFT JOIN sisa g ON g.id_document_reff = b.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE b.i_status = '6' and b.id_company = $this->id_company and b.id_type_makloon = $itypemakloon --and a.n_quantity - coalesce(g.n_quantity, 0) > 0
            SQL;
        }
        return $this->db->query($sql);
    }

    public function simpan($id, $idcompany, $ibagian, $idocument, $ddocument, $eremarkh, $itypemakloon, $ikategorijahit, $etablename)
    {
        $dentry = current_datetime();
        $data = array(
            'id'            => $id,
            'id_company'   => $idcompany,
            'i_document'   => $idocument,
            'd_document'   => $ddocument,
            'id_bagian_supplier'     => $ibagian,
            'id_type_makloon'     => $itypemakloon,
            'id_kategori_jahit'     => $ikategorijahit,
            'e_table_name'     => $etablename,
            'e_remark'     => $eremarkh,
        );
        $this->db->insert('tm_stockopname_jasa', $data);
        // return $this->db->insert_id();
    }

    public function simpandetail($idcompany, $id, $idproduct, $qty, $eremark, $i_product_jasa, $e_product_jasa_name, $id_satuan, $e_table_name)
    {
        $data = array(
            'id_document'       => $id,
            'id_product'        => $idproduct,
            'i_product_jasa'        => $i_product_jasa,
            'e_product_jasa_name'        => $e_product_jasa_name,
            'id_satuan'        => $id_satuan,
            'e_table_name'        => $e_table_name,
            'n_quantity'        => $qty,
            'e_remark'          => $eremark,
        );
        $this->db->insert('tm_stockopname_jasa_item', $data);
    }

    public function estatus($istatus)
    {
        $this->db->select('e_status_name');
        $this->db->from('tr_status_document');
        $this->db->where('i_status', $istatus);
        return $this->db->get()->row()->e_status_name;
    }

    public function changestatus($id, $istatus)
    {
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
                from tm_stockopname_jasa a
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
                    ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_stockopname_jasa');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_stockopname_jasa', $data);
    }


    public function dataheader_edit($id)
    {
        return $this->db->query("SELECT
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') as d_document,
                a.e_remark,
                a.i_status,
                a.id_bagian_supplier,
                a.id_type_makloon,
                aa.e_type_makloon_name,
                a.id_kategori_jahit,
                ab.e_nama_kategori,
                a.e_table_name,
                coalesce(b.i_bagian, bb.i_supplier) as i_bagian_supplier,
                coalesce(b.e_bagian_name, bb.e_supplier_name) as e_bagian_supplier_name,
                a.e_remark
            FROM
                tm_stockopname_jasa a
            INNER JOIN tr_type_makloon_base aa on aa.id = a.id_type_makloon
            INNER JOIN tr_kategori_jahit ab on ab.id = a.id_kategori_jahit
            LEFT JOIN tr_bagian b ON (a.id_bagian_supplier = b.id AND a.e_table_name = 'tr_bagian')
            LEFT JOIN tr_supplier bb ON (a.id_bagian_supplier = bb.id AND a.e_table_name = 'tr_supplier')
            WHERE
                a.id = '$id'
        ", FALSE);
    }

    public function datadetail_edit($id)
    {
        return $this->db->query(" SELECT 
                a.id_product,
                a.id_document,
                a.i_product_jasa,
                a.e_product_jasa_name,
                a.id_satuan,
                b.e_satuan_name,
                a.n_quantity,
                a.e_table_name,
                a.e_remark,
                e.e_color_name, f.e_size_name
            FROM tm_stockopname_jasa_item a
            INNER JOIN tr_satuan b on b.id = a.id_satuan
            left join tr_product_base d on d.id = a.id_product
            left join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
            left join tr_size f on f.id = d.id_size
            WHERE a.id_document = '$id' 
            ORDER BY 3 ASC
        ", FALSE);
    }

    public function updateheader($id, $eremarkh)
    {
        $data = array(
            'e_remark' => $eremarkh,
        );
        $this->db->where('id', $id);
        $this->db->update('tm_stockopname_jasa', $data);
    }

    public function hapusdetail($id)
    {
        $this->db->where("id_document", $id);
        $this->db->delete("tm_stockopname_jasa_item");
    }

    public function get_export_so($id_type_makloon, $id_kategori_jahit)
    {
        if ($id_kategori_jahit == 1) {
            $sql = <<<SQL
                WITH sisa AS (
                    SELECT 
                        b.id, g.id_product, g.e_table_name, sum(g.n_quantity) AS n_quantity
                    FROM tm_penerimaan_order_item a
                    INNER JOIN tm_penerimaan_order b ON b.id = a.id_document
                    INNER JOIN tr_satuan c ON c.id = a.id_satuan
                    INNER JOIN tm_spj d ON d.id_referensi_makloon = b.id_document_om AND d.e_table_name = b.e_table_name
                    INNER JOIN tm_spj_item e ON e.id_document = d.id AND e.id_product = a.id_product AND e.e_table_name = a.e_table_name 
                    INNER JOIN tm_sj f ON f.id_document_reff = d.id AND f.e_table_name = 'tm_spj' AND f.i_status IN ('1','2','3','6') 
                    INNER JOIN tm_sj_item g ON g.id_document = f.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name 
                    WHERE b.id_type_makloon = $id_type_makloon
                    GROUP BY 1,2,3 ORDER BY 1,2
                )
                SELECT DISTINCT a.id_product, a.i_product_jasa, a.e_product_jasa_name, e.e_color_name, f.e_size_name, a.id_satuan, c.e_satuan_name, a.e_table_name, 0 /* a.n_quantity - coalesce(g.n_quantity, 0) */ as n_quantity, '' as e_remark
                FROM tm_penerimaan_order_item a
                INNER JOIN tm_penerimaan_order b on b.id = a.id_document
                INNER JOIN tr_satuan c on c.id = a.id_satuan
                left join tr_product_base d on d.id = a.id_product
                left join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                left join tr_size f on f.id = d.id_size
                LEFT JOIN sisa g ON g.id = b.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE b.i_status = '6' and b.id_company = $this->id_company and b.id_type_makloon = $id_type_makloon --and a.n_quantity - coalesce(g.n_quantity, 0) > 0
                group by 1,2,3,4,5,6,7,8
                ORDER BY 2,3,4
            SQL;
        } else {
            $sql = <<<SQL
                WITH sisa AS (
                    SELECT a.id_document_reff, b.id_product, b.e_table_name, sum(b.n_quantity) as n_quantity FROM tm_sj_masuk_makloon_jasa a
                    INNER JOIN tm_sj_masuk_makloon_jasa_item b on b.id_document = a.id
                    WHERE a.id_company = $this->id_company and a.i_status in ('1','2','3','6') and a.id_type_makloon = $id_type_makloon
                    group by 1,2,3
                )
                SELECT DISTINCT a.id_product, a.i_product_jasa, a.e_product_jasa_name, e.e_color_name, f.e_size_name, a.id_satuan, c.e_satuan_name, a.e_table_name, sum(a.n_quantity - coalesce(g.n_quantity, 0)) as n_quantity, '' as e_remark
                FROM tm_sj_keluar_makloon_jasa_item a
                INNER JOIN tm_sj_keluar_makloon_jasa b on b.id = a.id_document
                INNER JOIN tr_satuan c on c.id = a.id_satuan
                left join tr_product_base d on d.id = a.id_product
                left join tr_color e on e.i_color = d.i_color and e.id_company = d.id_company
                left join tr_size f on f.id = d.id_size
                LEFT JOIN sisa g ON g.id_document_reff = b.id AND g.id_product = a.id_product AND g.e_table_name = a.e_table_name
                WHERE b.i_status = '6' and b.id_company = $this->id_company and b.id_type_makloon = $id_type_makloon --and a.n_quantity - coalesce(g.n_quantity, 0) > 0
                group by 1,2,3,4,5,6,7,8
                ORDER BY 2,3,4
            SQL;
        }
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */