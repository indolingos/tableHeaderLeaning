<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{
    function data($i_menu, $folder, $dfrom, $dto)
    {
        /* $cek = $this->db->query("
            SELECT
                i_bagian
            FROM
                tm_forecast_produksi
            WHERE
                i_status <> '5'
                AND to_date(periode,'YYYYmm') between to_date('$dfrom','01-mm-yyyy') 
                AND to_date('$dto','01-mm-yyyy') 
                AND id_company = '$this->company'
                AND i_bagian IN (
                    SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')

        ", FALSE);
        if ($this->departement == '1') {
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
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                0 AS NO, a.id, a.i_document,
                bulan(to_date(a.periode, 'YYYYmm')) || ' ' || substring(a.periode, 1, 4) AS periode,
                substring(a.periode, 1, 4) AS tahun, substring(a.periode, 5, 6) AS bulan,
                case when a.f_over_budget = TRUE then 'Ya' else 'Tidak' end as over_budget,
                c.e_bagian_name,
                (
                    SELECT sum(greatest(n_fc_berjalan,qty_do) + n_fc_next + n_quantity_fc) FROM produksi.tm_forecast_produksi_item 
                    WHERE id_company = '$this->company' AND id_forecast = a.id
                ) as totalqty_prod,
                (
                    SELECT sum(n_quantity) FROM produksi.tm_forecast_produksi_item 
                    WHERE id_company = '$this->company' AND id_forecast = a.id
                ) as totalqty,
                e_remark_supplier, to_char(coalesce(a.d_update,a.d_entry),'YYYY-MM-DD HH24:MI') AS d_entry, a.i_status, e_status_name, label_color,
                a.i_bagian, l.i_level, l.e_level_name, k.id_closing,
                '$i_menu' AS i_menu, '$folder' AS folder, '$dfrom' AS dfrom,'$dto' AS dto
            FROM
                tm_forecast_produksi a
            INNER JOIN tr_bagian c ON (a.i_bagian = c.i_bagian AND a.id_company = c.id_company)
            INNER JOIN tr_status_document d ON (d.i_status = a.i_status)
            LEFT JOIN public.tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l on (e.i_level = l.i_level)
            LEFT JOIN public.tm_menu g ON
                (g.i_menu = '$i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->id_company and b.f_open_closing = 'f'
            ) k ON (g.id_closing_transaction = k.id_closing_transaction and k.i_periode = a.periode)
            WHERE
                to_date(a.periode, 'YYYYmm') BETWEEN to_date('$dfrom', '01-mm-yyyy') AND to_date('$dto', '01-mm-yyyy')
                AND a.i_status <> '5'
                AND a.id_company = '$this->company' 
                AND a.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '$this->departement'
                        AND username = '$this->username'
                        AND id_company = '$this->company')
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC 
        ",
            FALSE
        );

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rounded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id           = $data['id'];
            $i_menu       = $data['i_menu'];
            $i_status     = $data['i_status'];
            $folder       = $data['folder'];
            $dfrom        = $data['dfrom'];
            $dto          = $data['dto'];
            $i_bagian     = $data['i_bagian'];
            $totalqty     = $data['totalqty'];
            $tahun        = $data['tahun'];
            $bulan        = $data['bulan'];
            $i_level      = $data['i_level'];
            $id_closing   = $data['id_closing'];
            $data         = '';

            if (check_role($i_menu, 6)) {
                $data     .= "<a href=\"" . base_url($folder . '/cform/export_excel/' . $i_bagian . '/' . $tahun . '/' . $bulan . '/' . $dfrom . '/' . $dto . '/' . $id) . "\" title='Export'><i class='ti-download fa-lg mr-3 text-success'></i></a>";
            }

            if (check_role($i_menu, 2)) {
                $data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$i_bagian/$tahun/$bulan/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-eye fa-lg mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) { //&& ($tahun.$bulan) > date('Ym')
                    if (($i_status == '1' || $i_status == '2' || $i_status == '3')) {
                        $data    .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt text-success fa-lg mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 7) && $i_status == '2') {
                    if ($i_level == $this->session->userdata('i_level') || 1 == $this->session->userdata('i_level')) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$i_bagian/$tahun/$bulan/$dfrom/$dto/$id/\",\"#main\"); return false;'><i class='ti-check-box text-primary fa-lg -mr-3'></i></a>";
                    }
                }
                if (check_role($i_menu, 4) && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
                }

                if ($i_status == '6') {
                    $data .= "<a href=\"#\" title='Print Barcode' onclick='cetak_barcode($id); return false;'><i class='ti-printer text-info mr-3 fa-lg'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_status');
        $datatables->hide('label_color');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('i_bagian');
        $datatables->hide('tahun');
        $datatables->hide('bulan');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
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

    public function changestatus($id, $istatus)
    {
        $now = date('Y-m-d');
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_forecast_produksi a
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
                $this->db->query("delete from tm_menu_approve where i_menu = '$this->i_menu' and i_level = '$this->i_level' and i_document = '$id' ", FALSE);
            } else if ($istatus == '6') {
                if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
                    /** generate barcode */
                    // $generated = $this->generate_tr_proses($id);
                    // if ($generated) {
                    //     $data = array(
                    //         'i_status'  => $istatus,
                    //         'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    //     );
                    // }
                    $data = array(
                        'i_status'  => $istatus,
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_forecast_produksi');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_forecast_produksi', $data);

        // if(@$data['i_status'] == '6') {
        //     /** generate tr_proses */
        //     $this->generate_tr_proses($id);
        // }
    }

    public function generate_tr_proses($id)
    {
        require_once APPPATH . 'libraries/Konverter.php';

        $success = true;

        $array_sequence = Konverter::buildSequence();

        /** restart sequence */
        $sql = "ALTER SEQUENCE produksi.tr_proses_id_seq RESTART WITH 1";
        $this->db->query($sql);

        $sql = <<<SQL
        SELECT setval('produksi."tr_proses_id_seq"',
            (SELECT MAX(id) FROM produksi.tr_proses)
        ) AS last_id;
        SQL;
        $query = $this->db->query($sql);

        /** get last id */
        $last_id = $query->row()->last_id;

        /** empty table */
        if ($last_id == null) {
            $last_id = 0;
        }

        $values = [];
        /** get all item */
        $sql = "SELECT a.id_product, a.n_quantity FROM tm_forecast_produksi_item a WHERE a.id_forecast='$id'";
        $query = $this->db->query($sql);

        /** generate values */
        foreach ($query->result() as $row) {

            $length = $row->n_quantity;
            if ($length <= 0) continue;

            for ($i = 0; $i < $length; $i++) {
                $next_id = intval($last_id) + ($i + 1);

                $id_barcode = Konverter::konvertIdBarcode($next_id, $seq = $array_sequence);

                /** build query insert */
                $insert_values = "('$id_barcode', $row->id_product, $id)";
                $values[] = $insert_values;
            }

            $last_id = $next_id;
        }

        $insert_command = "INSERT INTO tr_proses (id_barcode, id_product_base, id_forecast) VALUES ";

        $splited_values = array_chunk($values, 1000);

        foreach ($splited_values as $splited) {
            $merge_values = join(',', $splited);

            $sql = <<<SQL
            BEGIN WORK;
            LOCK TABLE tr_proses IN EXCLUSIVE MODE;
            $insert_command
            $merge_values;
            COMMIT WORK;
            SQL;

            // var_dump($sql); die();

            /** start transaction */
            $this->db->trans_begin();
            $this->db->query($sql);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $success = false;
                break;
            }
            $this->db->trans_commit();
        }

        return $success;
    }

    // private function getProductWIP($id_product_base)
    // {
    //     $sql = "SELECT * FROM tr_product_base b
    //             INNER JOIN tr_product_wip w ON w.i_product_wip = b.i_product_wip 
    //                 AND w.i_color = b.i_color_wip 
    //                 AND w.id_company = b.id_company 
    //             WHERE b.id = '$id_product_base'";
    //     return $this->db->query($sql);
    // }

    function cek_datadet($idcompany)
    {
        return $this->db->query(
            "SELECT
                c.id AS id_product_base,
                i_product_base,
                e_product_basename,
                c.v_unitprice AS v_harga,
                0 AS n_quantity,
                0 AS n_quantity_sisa,
                '' AS e_remark,
                d.e_color_name
            FROM
                tr_product_base c
            INNER JOIN tr_color d ON
                (c.i_color = d.i_color
                AND c.id_company = d.id_company)
            WHERE
                c.id_company = '$idcompany'
            ORDER BY
                c.e_product_basename
        ",
            FALSE
        );
    }

    public function simpan($values)
    {
        $this->db->query("INSERT INTO tm_forecast_produksi(id, id_company, i_bagian, periode, e_remark_supplier, i_document, f_over_budget, i_kategori_produksi, id_referensi) 
            VALUES $values
            ON CONFLICT (id) DO UPDATE 
                SET i_bagian = excluded.i_bagian, 
                    d_entry = excluded.d_entry, 
                    i_document = excluded.i_document;
            ", false);
    }

    public function update($id, $idcompany, $ibagian, $eremarkh)
    {
        $this->db->query("UPDATE tm_forecast_produksi set i_bagian = '$ibagian', e_remark_supplier = '$eremarkh', d_update = now(), i_status = '1' where id = '$id'", false);
    }

    public function simpandetail(
        $idcompany,
        $id,
        $id_product,
        $persen_up,
        $qty,
        $e_remark,
        $qty_fc,
        $qty_stock,
        $n_fc_berjalan,
        $n_fc_berjalan_sisa,
        $estimasi,
        $n_fc_next,
        $nquantity_stock_wip,
        $nquantity_stock_jahit,
        $nquantity_stock_pengadaan,
        $nquantity_stock_packing,
        $nquantity_tmp,
        $id_forecast
    ) {
        $data = array(
            'id_company'      => $idcompany,
            'id_forecast'     => $id,
            'id_product'      => $id_product,
            'persen_up'       => $persen_up,
            'n_quantity'      => $qty,
            'n_quantity_sisa' => $qty,
            'n_quantity_fc'   => $qty_fc,
            'n_quantity_stock' => $qty_stock,
            'e_remark'        => $e_remark,
            'n_quantity_wip'    => $nquantity_stock_wip,
            'n_quantity_unitjahit'  => $nquantity_stock_jahit,
            'n_quantity_pengadaan'  => $nquantity_stock_pengadaan,
            'n_quantity_packing'  => $nquantity_stock_packing,
            'qty_do'    => $estimasi,
            'n_fc_berjalan' => $n_fc_berjalan,
            'n_fc_berjalan_sisa' => $n_fc_berjalan_sisa,
            'n_fc_next' => $n_fc_next,
            'id_referensi' => $id_forecast
        );

        $this->db->insert('tm_forecast_produksi_item', $data);
    }

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian AND a.id_company = b.id_company','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get(); */
        $and_where = '';
        if ($this->I_TYPE_CODE != null) {
            $and_where = "AND c.i_type = '$this->I_TYPE_CODE'";
        }

        return $this->db->query("
				SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->departement' AND username = '$this->username' AND a.id_company = '$this->company' 
                $and_where
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
    }

    public function get_bagian($ibagian, $idcompany)
    {
        $this->db->select(" i_bagian, e_bagian_name from tr_bagian where i_bagian = '$ibagian' and id_company = '$idcompany' ", false);
        return $this->db->get();
    }

    public function cek_produk($idproduct)
    {
        return $this->db->query("select id from tr_product_base where id = '$idproduct' and id_company = '$this->company' ", FALSE);
    }

    public function dataheader($idcompany, $periode, $i_bagian = null)
    {
        $where_and = '';

        if ($i_bagian != null) {
            $where_and = " AND i_bagian='$i_bagian'";
        }

        $sql = <<<SQL
            SELECT id, e_remark_supplier, coalesce(i_status,'1') AS i_status 
            FROM tm_forecast_produksi 
            WHERE id_company = '$idcompany' 
                AND periode = '$periode' 
                $where_and
        SQL;

        return $this->db->query($sql);
    }

    public function datadetail($idcompany = null, $periode, $id = null, $i_bagian = null, $id_referensi = [])
    {
        $i_periode = $periode;
        $i_periode_now = date('Ym');

        $dfrom = substr($i_periode_now, 0, 4) . '-' . substr($i_periode_now, 4, 2) . '-01';
        $dto   = date('Y-m-t', strtotime($dfrom));
        $i_periode_last = date('Ym', strtotime('-1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));
        $i_periode_next = date('Ym', strtotime('+1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));
        // var_dump($dfrom);
        // var_dump($dto);
        // var_dump($dfrom, $dto, $i_periode_last, $i_periode, $i_periode_next); die;
        // string(10) "2023-05-01" string(10) "2023-05-31" string(6) "202301" string(6) "202302" string(6) "202303" 
        // var_dump(expression)

        /** kondisi immanuel, periksa apakah fashion atau toys */
        /** kondisi KKN, periksa apakah OMILAND atau OTTIELAND */
        $where_bagian_mkt = '';
        $where_bagian_ppic = '';
        if (($idcompany == '9' or $idcompany == '12') and $i_bagian != null) {
            $query = $this->get_bagian_match_jenis_bagian($i_bagian, $idcompany, $i_type = 21);

            if ($query->num_rows() >= 1) {
                $i_bagian = $query->row()->i_bagian;
                $where_bagian_mkt = " AND i_bagian='$i_bagian'";
            }

            // jenis bagian PPIC
            $query = $this->get_bagian_match_jenis_bagian($i_bagian, $idcompany, $i_type = 22);
            if ($query->num_rows() >= 1) {
                $i_bagian = $query->row()->i_bagian;
                $where_bagian_ppic = " AND i_bagian='$i_bagian'";
            }
        }

        /** periode mengikuti n_fc_berjalan 
         *  quantity dibudgetkan - quantity stb pengadaan
         * */
        $sql_sisa_fc_berjalan = <<<SQL
            SELECT a.id_product, a.n_keluar_pengadaan, bd.n_dibudgetkan 
            FROM (
                SELECT s.id AS id_product, sum(b.n_quantity_product_wip) AS n_keluar_pengadaan
                FROM tm_keluar_pengadaan a 
                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                INNER JOIN tr_product_wip w ON w.id = b.id_product_wip 
                INNER JOIN tr_product_base s ON s.i_product_wip = w.i_product_wip 
                    AND s.i_color_wip = w.i_color AND s.id_company = w.id_company 
                WHERE a.id_company = '$this->id_company'
                    AND a.i_status = '6'
                    AND to_char(b.i_periode, 'YYYYMM') = '$i_periode_last'
                    AND s.f_hidden = 'f'
                GROUP BY 1
            ) a
            LEFT JOIN (
                SELECT b.id_product, b.n_quantity AS n_dibudgetkan
                FROM tm_forecast_produksi a
                INNER JOIN tm_forecast_produksi_item b ON b.id_forecast = a.id
                WHERE a.id_company = '$this->id_company'
                    AND a.i_status = '6'
                    AND a.periode = '$i_periode_last'
                    AND a.f_over_budget = 'f'
                    $where_bagian_ppic
            ) bd ON bd.id_product = a.id_product
        SQL;

        $sql = <<<SQL
            WITH cte AS (
                SELECT
                    c.id_company ,
                    c.id AS id_product_base,
                    c.i_product_base,
                    e_product_basename,
                    d.e_color_name ,
                    e.e_class_name,
                    i.e_type_name AS sub_kategori,
                    g.e_brand_name AS brand,
                    h.e_style_name AS STYLE,
                    s.e_remark AS e_size_remark,
                    t.f_stock_gudang_jadi
                FROM tr_product_base c
                INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                INNER JOIN (
                            SELECT DISTINCT id_product 
                            FROM tm_forecast_distributor a
                            INNER JOIN tm_forecast_distributor_item b ON b.id_forecast = a.id
                            WHERE periode IN ('$i_periode_last', '$i_periode', '$i_periode_next')
                                AND a.id_company = '$this->id_company' 
                                AND a.i_status = '6' AND a.f_over_budget = 'f' 
                                AND a.i_kategori_produksi IS NULL $where_bagian_mkt
                            ) AS f ON c.id = f.id_product
                LEFT JOIN tr_class_product e ON (c.id_class_product = e.id)
                LEFT JOIN tr_item_type i ON (c.i_type_code = i.i_type_code AND c.id_company = i.id_company)
                LEFT JOIN tr_brand g ON (c.i_brand = g.i_brand AND c.id_company = g.id_company)
                LEFT JOIN tr_style h ON (c.i_style = h.i_style AND c.id_company = h.id_company)
                LEFT JOIN tr_size s ON s.id = c.id_size
                INNER JOIN public.company t ON t.id = c.id_company
                WHERE c.id_company = '$this->id_company' AND c.f_hidden = 'f'
            )   
            SELECT DISTINCT
                a.id_company,
                a.id_product_base,
                a.i_product_base,
                a.e_product_basename,
                a.e_color_name,
                a.e_remark,
                COALESCE(cc.n_quantity, 0) AS n_quantity_fc,
                COALESCE(cc.n_quantity_sisa, 0) AS n_quantity_sisa,
                a.kategori,
                GREATEST(a.n_quantity_stock,0) as n_quantity_stock,
                GREATEST(a.n_quantity_wip,0) as n_quantity_wip,
                GREATEST(a.n_quantity_unitjahit,0) as n_quantity_unitjahit,
                GREATEST(a.n_quantity_pengadaan,0) as n_quantity_pengadaan,
                GREATEST(a.n_packing,0) as n_packing,
                a.v_harga,
                COALESCE(e.n_persen_up, 0) AS persen_up,
                COALESCE(b.qty_do, 0) AS qty_do,
                COALESCE(c.n_fc_berjalan, 0) AS n_fc_berjalan,
                COALESCE(d.n_fc_next, 0) AS n_fc_next,
                GREATEST ( 
                (COALESCE(cc.n_quantity, 0) + GREATEST(COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan, 0)) + COALESCE(d.n_fc_next, 0)) - 
                    GREATEST( (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan + n_packing), 0),
                0) AS n_quantity_sebelumnya,
                GREATEST (
                (GREATEST(COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan, 0)) + COALESCE(cc.n_quantity, 0) + COALESCE(d.n_fc_next, 0)) -
                (GREATEST(n_quantity_stock,0) + GREATEST(n_quantity_wip,0) +  GREATEST(n_quantity_unitjahit,0) +  GREATEST(n_quantity_pengadaan,0) +  GREATEST(n_packing,0)), 
                0) AS n_quantity,
                a.kategori,
                sub_kategori,
                brand ,
                STYLE,
                pg.n_keluar_pengadaan,
                pg.n_dibudgetkan,
                e.n_sisa_fc_produksi_bln_berjalan,
                a.e_size_remark
            FROM
                (
                SELECT
                    a.id_company ,
                    a.id_product_base,
                    a.i_product_base,
                    a.e_product_basename,
                    a.e_color_name,
                    '' AS e_remark,
                    a.e_class_name AS kategori,
                    sub_kategori,
                    brand ,
                    STYLE,
                    a.e_size_remark,
                    COALESCE(sum(e.n_saldo_akhir), 0) AS n_quantity_stock,
                    COALESCE(sum(f.n_saldo_akhir), 0) AS n_quantity_wip,
                    COALESCE(sum(g.saldo_akhir), 0) AS n_quantity_unitjahit,
                    COALESCE (sum(h.n_saldo_akhir), 0) AS n_quantity_pengadaan,
                    COALESCE (sum(i.n_saldo_akhir), 0) AS n_packing, 
                    0 AS v_harga,
                    0 AS persen_up
                FROM
                    cte a
                LEFT JOIN ( 
                    SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir FROM f_mutasi_stock_gudang_jadi_git ('$this->id_company','$i_periode_now','9999-01-01','9999-01-31','$dfrom','$dto','') GROUP BY 1,2
                ) e ON (e.id_product_base = a.id_product_base AND a.id_company = e.id_company AND a.f_stock_gudang_jadi = 't' /** company punya stok/gudang sendiri */)
                LEFT JOIN (
                    SELECT id_product_base, id_company, sum(n_saldo_akhir) AS n_saldo_akhir  FROM f_mutasi_wip ('$this->id_company','$i_periode_now','9999-01-01','9999-01-31','$dfrom','$dto','') GROUP BY 1,2
                ) f ON (f.id_product_base = a.id_product_base AND a.id_company = f.id_company)
                /** hitung stok jahit internal + eksternal */
                /*
                LEFT JOIN (
                    SELECT
                        id_company ,
                        id_product_base,
                        sum(saldo_akhir) AS saldo_akhir
                    FROM f_mutasi_unitjahit(
                            '$this->id_company', '$i_periode_now', '9999-01-01', '9999-01-31', '$dfrom', '$dto', ''
                        )                        
                    GROUP BY 1, 2
                  ) g ON (g.id_product_base = a.id_product_base AND a.id_company = g.id_company)
                */
                LEFT JOIN (
                    SELECT id_product_base, sum(saldo_akhir) AS saldo_akhir
                    FROM f_mutasi_unitjahit_baca_external(
                            '$this->id_company', '$i_periode_now', '9999-01-01', '9999-01-31', '$dfrom', '$dto', ''
                        )                        
                    GROUP BY 1
                ) g ON (g.id_product_base = a.id_product_base)
                /* end stok jahit */
                LEFT JOIN (
                    SELECT a.id_company, c.id id_product_base, sum(a.n_saldo_akhir) AS  n_saldo_akhir
                    FROM f_exp_mutasi_pengadaan ('$this->id_company', '$i_periode_now','9999-01-01','9999-01-31', '$dfrom', '$dto', '') a
                    INNER JOIN tr_product_wip b ON
                        (b.id = a.id_product_wip)
                    INNER JOIN tr_product_base c ON
                        (c.i_product_wip = b.i_product_wip
                            AND b.i_color = c.i_color
                            AND c.id_company = b.id_company)
                    GROUP BY 1,2) h ON
                    (h.id_product_base = a.id_product_base AND a.id_company = h.id_company)
                LEFT JOIN (
                    SELECT a.* FROM f_mutasi_stock_packing ('$this->id_company','$i_periode_now','9999-01-01','9999-01-31','$dfrom','$dto','') a
                    INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                    WHERE b.i_type = '12'
                ) i ON (i.id_product_base = a.id_product_base AND a.id_company = i.id_company)
                GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11
            ) AS a
            LEFT JOIN (
                SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do
                FROM tm_sj a
                INNER JOIN tm_sj_item b ON b.id_document = a.id
                WHERE a.i_status = '6' AND a.id_company = '$this->id_company' 
                    AND to_char(a.d_document, 'YYYYMM') = '$i_periode_last'
                GROUP BY 1, 2
            ) b ON b.id_product = a.id_product_base AND a.id_company = b.id_company
            LEFT JOIN (
                SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_berjalan
                FROM (
                        SELECT DISTINCT ON (id_customer) a.id
                        FROM tm_forecast_distributor a
                        WHERE a.id_company = '$this->id_company' AND a.periode = '$i_periode_last' AND i_status = '6' AND a.f_over_budget = 'f' 
                            $where_bagian_mkt
                        ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
                ) AS a
                INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                GROUP BY 1, 2
            ) c ON (c.id_product = a.id_product_base AND a.id_company = c.id_company)
            LEFT JOIN (
                SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_quantity, sum(b.n_quantity_sisa) AS n_quantity_sisa
                FROM (
                        SELECT DISTINCT ON (id_customer) a.id
                        FROM tm_forecast_distributor a
                        WHERE a.id_company = '$this->id_company'
                            AND a.periode = '$i_periode' AND i_status = '6' AND a.f_over_budget = 'f' 
                            $where_bagian_mkt
                        ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
                    ) AS a
                INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                GROUP BY 1, 2
            ) cc ON (cc.id_product = a.id_product_base AND a.id_company = cc.id_company)
            LEFT JOIN (
                SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_next
                FROM
                    (
                        SELECT DISTINCT ON (id_customer) a.id
                        FROM tm_forecast_distributor a
                        WHERE a.id_company = '$this->id_company' AND a.periode = '$i_periode_next' AND i_status = '6' AND a.f_over_budget = 'f' 
                        ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
                    ) AS a
                INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                GROUP BY 1, 2
            ) d ON d.id_product = a.id_product_base AND a.id_company = d.id_company
            LEFT JOIN tm_forecast_produksi_item_tmp e ON e.id_product_base = a.id_product_base
            LEFT JOIN ($sql_sisa_fc_berjalan) pg ON pg.id_product = a.id_product_base
            ORDER BY kategori, i_product_base
        SQL;

        return $this->db->query($sql);

        // TERBARU : 12-10-2022
        // return $this->db->query("
        //     WITH cte as (
        //       select c.id_company , c.id as id_product_base, c.i_product_base, e_product_basename, d.e_color_name , e.e_class_name,
        //       i.e_type_name as sub_kategori,  g.e_brand_name as brand , h.e_style_name as style
        //       from tr_product_base c 
        //       INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
        //       INNER JOIN (
        //          select distinct b.id_product from (
        //               SELECT distinct on (periode, id_customer) id from tm_forecast_distributor
        //               where periode IN ('$i_periode_last','$i_periode','$i_periode_next') AND id_company = '$idcompany' AND i_status = '6'
        //               ORDER BY periode, id_customer, CASE WHEN d_update NOTNULL THEN d_update ELSE d_entry END DESC NULLS last
        //          ) as a
        //          inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //       ) as f on (c.id = f.id_product)
        //       left join tr_class_product e on (c.id_class_product = e.id)
        //       left join tr_item_type i on (c.i_type_code = i.i_type_code and c.id_company = i.id_company)
        //       left join tr_brand g on (c.i_brand = g.i_brand and c.id_company = g.id_company)
        //       left join tr_style h on (c.i_style = h.i_style and c.id_company = h.id_company)
        //       WHERE c.id_company = '$idcompany'   
        //     )   
        //       select a.id_company, a.id_product_base, a.i_product_base, a.e_product_basename, a.e_color_name, a.e_remark, COALESCE(cc.n_quantity,0) as n_quantity_fc, COALESCE(cc.n_quantity_sisa,0) as n_quantity_sisa,
        //       a.kategori,  a.n_quantity_stock, a.n_quantity_wip, a.n_quantity_unitjahit, a.n_quantity_pengadaan, a.v_harga, coalesce(e.n_persen_up,0) as persen_up,
        //       COALESCE(b.qty_do,0) AS qty_do,  COALESCE(c.n_fc_berjalan,0) AS n_fc_berjalan,  COALESCE(d.n_fc_next,0) AS n_fc_next,
        //       GREATEST ( 
        //         (COALESCE(cc.n_quantity,0) + GREATEST(COALESCE(b.qty_do,0), COALESCE(c.n_fc_berjalan,0)) + COALESCE(d.n_fc_next,0)) - 
        //          GREATEST( (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan),0)
        //       ,0) as n_quantity, a.kategori, sub_kategori, brand , style
        //       from (
        //           select a.id_company ,a.id_product_base, a.i_product_base, a.e_product_basename, a.e_color_name, '' as e_remark,
        //           a.e_class_name as kategori, sub_kategori, brand , style, 
        //           coalesce(sum(e.n_saldo_akhir),0) AS n_quantity_stock, 
        //           COALESCE(sum(f.n_saldo_akhir),0) AS n_quantity_wip, 
        //           COALESCE(sum(g.saldo_akhir),0) AS n_quantity_unitjahit, 
        //           COALESCE (sum(h.n_saldo_akhir),0) AS n_quantity_pengadaan,
        //           0 AS v_harga, 0 AS persen_up 
        //           from cte a 
        //           LEFT JOIN f_mutasi_gudang_jadi ('$idcompany','$i_periode_last','9999-01-01','9999-01-31','$dfrom','$dto','') e ON (e.id_product_base = a.id_product_base AND a.id_company = e.id_company) 
        //           LEFT JOIN f_mutasi_wip ('$idcompany','$i_periode_last','9999-01-01','9999-01-31','$dfrom','$dto','') f ON (f.id_product_base = a.id_product_base AND a.id_company = f.id_company) 
        //           LEFT JOIN (
        //             select id_company , id_product_base, sum(saldo_akhir) as saldo_akhir from f_mutasi_unitjahit('$idcompany','$i_periode_last','9999-01-01','9999-01-31','$dfrom','$dto','') group by 1,2
        //           ) g ON (g.id_product_base =a.id_product_base AND a.id_company = g.id_company)
        //           LEFT JOIN (SELECT a.*, c.id id_product_base FROM f_mutasi_pengadaan ('$idcompany','$i_periode_last','9999-01-01','9999-01-31','$dfrom','$dto','') a INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip) INNER JOIN tr_product_base c ON (c.i_product_wip = b.i_product_wip AND b.i_color = c.i_color AND c.id_company = b.id_company)) h ON (h.id_product_base =a.id_product_base AND a.id_company = h.id_company) 
        //           GROUP BY 1,2,3,4,5,6,7,8,9,10 
        //       ) as a 
        //       LEFT JOIN (
        //           SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do FROM tm_sj a
        //           INNER JOIN tm_sj_item b ON (b.id_document = a.id) 
        //           WHERE a.i_status = '6' AND a.id_company = '$idcompany'
        //           AND to_char(a.d_document,'YYYYMM') = '$i_periode_last' 
        //           GROUP BY 1,2
        //       ) b ON (b.id_product = a.id_product_base AND a.id_company = b.id_company)
        //       LEFT JOIN (
        //           select b.id_company, b.id_product, sum(b.n_quantity) as n_fc_berjalan from (
        //                select DISTINCT ON (id_customer) a.id from tm_forecast_distributor a
        //                where a.id_company = '$idcompany' and a.periode = '$i_periode_last' and i_status = '6'
        //                ORDER  BY id_customer, coalesce(d_update,d_entry) DESC
        //           ) as a
        //           inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //           group by 1,2
        //       ) c on (c.id_product = a.id_product_base AND a.id_company = c.id_company)
        //       LEFT JOIN (
        //           select b.id_company, b.id_product, sum(b.n_quantity) as n_quantity,  sum(b.n_quantity_sisa) as n_quantity_sisa from (
        //                select DISTINCT ON (id_customer) a.id from tm_forecast_distributor a
        //                where a.id_company = '$idcompany' and a.periode = '$i_periode' and i_status = '6'
        //                ORDER  BY id_customer, coalesce(d_update,d_entry) DESC
        //           ) as a
        //           inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //           group by 1,2
        //       ) cc on (cc.id_product = a.id_product_base AND a.id_company = cc.id_company)
        //       LEFT JOIN (
        //           select b.id_company, b.id_product, sum(b.n_quantity) as n_fc_next from (
        //                select DISTINCT ON (id_customer) a.id from tm_forecast_distributor a
        //                where a.id_company = '$idcompany' and a.periode = '$i_periode_next' and i_status = '6'
        //                ORDER  BY id_customer, coalesce(d_update,d_entry) DESC
        //           ) as a
        //           inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //           group by 1,2
        //       ) d on (d.id_product = a.id_product_base AND a.id_company = d.id_company)
        //       left join tm_forecast_produksi_item_tmp e on (e.id_product_base = a.id_product_base)
        //       ORDER BY kategori, i_product_base
        // ", FALSE);



        // return $this->db->query("SELECT DISTINCT a.id_company,a.id AS id_product_base,a.i_product_base,a.e_product_basename,b.e_color_name,'' AS e_remark,
        //         ab.e_class_name AS kategori, COALESCE(e.saldo_akhir, 0) AS n_quantity_stock, COALESCE(f.saldo_akhir, 0) AS n_quantity_wip, COALESCE(g.saldo_akhir, 0) AS n_quantity_unitjahit,
        //         COALESCE(h.saldo_akhir,0) AS n_quantity_pengadaan,0 AS v_harga, 0 AS persen_up,COALESCE(l.n_quantity, 0) AS qty_do,
        //         COALESCE(i.n_quantity,0) AS n_fc_berjalan,COALESCE(j.n_quantity,0) AS n_quantity_fc,COALESCE(k.n_quantity,0) AS n_fc_next,
        //         (COALESCE(j.n_quantity,0) + GREATEST(COALESCE(l.n_quantity, 0), COALESCE(i.n_quantity, 0)) + COALESCE(k.n_quantity, 0)) - GREATEST( (e.saldo_akhir + f.saldo_akhir + g.saldo_akhir + h.saldo_akhir), 0) AS n_quantity
        //     FROM
        //         tr_product_base a
        //     INNER JOIN tr_color b ON
        //         (b.i_color = a.i_color
        //             AND a.id_company = b.id_company)
        //     INNER JOIN tr_class_product ab ON 
        //         (ab.id = a.id_class_product)
        //     INNER JOIN (SELECT id_product FROM tm_forecast_distributor_item WHERE id_forecast IN ( SELECT id FROM tm_forecast_distributor WHERE i_status = '6' AND id_company = '$idcompany' AND periode IN ('$i_periode_last', '$periode', '$i_periode_next'))) c ON
        //         (c.id_product = a.id) 
        //     LEFT JOIN f_mutasi_saldoawal_gdjadi_new ('$idcompany','$periode','9999-01-01','9999-01-31','$dfrom','$dto','') e ON
        //         (e.id_product_base = a.id AND a.id_company = e.id_company)
        //     LEFT JOIN f_mutasi_saldoawal_wip_new ('$idcompany','$periode','9999-01-01','9999-01-31','$dfrom','$dto','') f ON
        //         (f.id_product_base = a.id AND a.id_company = f.id_company)
        //     LEFT JOIN f_mutasi_saldoawal_unitjahit_new ('$idcompany','$periode','9999-01-01','9999-01-31','$dfrom','$dto','') g ON
        //         (g.id_product_base = a.id AND a.id_company = g.id_company)
        //     LEFT JOIN f_mutasi_pengadaan ('$idcompany','$periode','9999-01-01','9999-01-31','$dfrom','$dto','') h ON
        //         (h.id_product_base = a.id AND a.id_company = h.id_company)
        //     LEFT JOIN (SELECT id_product, n_quantity FROM tm_forecast_distributor_item WHERE id_forecast IN ( SELECT id FROM tm_forecast_distributor WHERE i_status = '6' AND id_company = '$idcompany' AND periode = '$i_periode_last')) i ON
        //         (i.id_product = a.id)
        //     LEFT JOIN (SELECT id_product, n_quantity FROM tm_forecast_distributor_item WHERE id_forecast IN ( SELECT id FROM tm_forecast_distributor WHERE i_status = '6' AND id_company = '$idcompany' AND periode = '$periode')) j ON
        //         (j.id_product = a.id)
        //     LEFT JOIN (SELECT id_product, n_quantity FROM tm_forecast_distributor_item WHERE id_forecast IN ( SELECT id FROM tm_forecast_distributor WHERE i_status = '6' AND id_company = '$idcompany' AND periode = '$i_periode_next')) k ON
        //         (k.id_product = a.id)
        //     LEFT JOIN (SELECT id_product, n_quantity FROM tm_sj_item WHERE id_document IN ( SELECT id FROM tm_sj WHERE i_status = '6' AND id_company = '$idcompany' AND to_char(d_document,'YYYYMM') = '$i_periode_last')) l ON
        //         (l.id_product = a.id)
        //     ORDER BY 7,3
        // ");

        /** BACKUP 2022-04-14 */

        //  return $this->db->query("
        //     WITH cte as (
        //          select a.id_company , a.id_product AS id_product_base, c.i_product_base, e_product_basename, d.e_color_name , e.e_class_name,
        //          sum(a.n_quantity) AS n_quantity_fc, sum(a.n_quantity_sisa) AS n_quantity_sisa
        //          FROM 
        //          tm_forecast_distributor_item a 
        //          INNER JOIN (SELECT id, id_company,
        //                 i_status,
        //                 periode,
        //                 d_entry,
        //                 d_approve
        //             FROM
        //                 tm_forecast_distributor
        //             WHERE
        //                 periode IN ('$i_periode')
        //                 AND id_company = '$idcompany'
        //                 AND i_status = '6'
        //             ORDER BY CASE WHEN d_update NOTNULL THEN d_update ELSE d_entry END DESC NULLS LAST) b ON (b.id = a.id_forecast) 
        //          INNER JOIN tr_product_base c ON (c.id = a.id_product) 
        //          INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
        //          left join tr_class_product e on (c.id_class_product = e.id)
        //          WHERE b.i_status = '6' and b.id_company = '$idcompany' AND b.periode = '$periode'
        //          group by 1,2,3,4,5,6
        //     )

        //         select a.id_company, a.id_product_base, a.i_product_base, a.e_product_basename, a.e_color_name, a.e_remark, a.n_quantity_fc, a.n_quantity_sisa,
        //         a.kategori,  a.n_quantity_stock, a.n_quantity_wip, a.n_quantity_unitjahit, a.n_quantity_pengadaan, a.v_harga, a.persen_up,
        //         COALESCE(b.qty_do,0) AS qty_do,  COALESCE(c.n_fc_berjalan,0) AS n_fc_berjalan,  COALESCE(d.n_fc_next,0) AS n_fc_next,
        //         (a.n_quantity_fc+ GREATEST(COALESCE(b.qty_do,0), COALESCE(c.n_fc_berjalan,0)) + COALESCE(d.n_fc_next,0)) - 
        //         GREATEST( (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan),0) as n_quantity
        //         from (
        //             select a.id_company ,a.id_product_base, a.i_product_base, a.e_product_basename, a.e_color_name, '' as e_remark, a.n_quantity_fc, a.n_quantity_sisa,
        //             a.e_class_name as kategori,
        //             coalesce(sum(e.saldo_akhir),0) AS n_quantity_stock, 
        //             COALESCE(sum(f.saldo_akhir),0) AS n_quantity_wip, 
        //             COALESCE(sum(g.saldo_akhir),0) AS n_quantity_unitjahit, 
        //             COALESCE (sum(h.saldo_akhir),0) AS n_quantity_pengadaan,
        //             0 AS v_harga, 0 AS persen_up 
        //             from cte a 
        //             LEFT JOIN f_mutasi_saldoawal_gdjadi_new ('$idcompany','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') e ON (e.id_product_base = a.id_product_base AND a.id_company = e.id_company) 
        //             LEFT JOIN f_mutasi_saldoawal_wip_new ('$idcompany','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') f ON (f.id_product_base = a.id_product_base AND a.id_company = f.id_company) 
        //             LEFT JOIN f_mutasi_saldoawal_unitjahit_new ('$idcompany','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') g ON (g.id_product_base =a.id_product_base AND a.id_company = g.id_company) 
        //             LEFT JOIN f_mutasi_pengadaan ('$idcompany','$i_periode','9999-01-01','9999-01-31','$dfrom','$dto','') h ON (h.id_product_base =a.id_product_base AND a.id_company = h.id_company) 
        //             GROUP BY 1,2,3,4,5,6,7,8,9
        //         ) as a 
        //         LEFT JOIN (
        //             SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do FROM tm_sj a
        //             INNER JOIN tm_sj_item b ON (b.id_document = a.id) 
        //             WHERE a.i_status = '6' AND a.id_company = '$this->id_company'
        //             AND to_char(a.d_document,'YYYYMM') = '$i_periode_last' 
        //             GROUP BY 1,2
        //         ) b ON (b.id_product = a.id_product_base AND a.id_company = b.id_company)
        //         LEFT JOIN (
        //             select b.id_company, b.id_product, sum(b.n_quantity) as n_fc_berjalan from (
        //                  select DISTINCT ON (id_customer) a.id from tm_forecast_distributor a
        //                  where a.id_company = '$this->id_company' and a.periode = '$i_periode_last' and i_status = '6'
        //                  ORDER  BY id_customer, coalesce(d_update,d_entry) DESC
        //             ) as a
        //             inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //             group by 1,2
        //         ) c on (c.id_product = a.id_product_base AND a.id_company = c.id_company)
        //         LEFT JOIN (
        //             select b.id_company, b.id_product, sum(b.n_quantity) as n_fc_next from (
        //                  select DISTINCT ON (id_customer) a.id from tm_forecast_distributor a
        //                  where a.id_company = '$this->id_company' and a.periode = '$i_periode_next' and i_status = '6'
        //                  ORDER  BY id_customer, coalesce(d_update,d_entry) DESC
        //             ) as a
        //             inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
        //             group by 1,2
        //         ) d on (d.id_product = a.id_product_base AND a.id_company = d.id_company)
        //     ORDER BY kategori, i_product_base
        // "); 

        // $query = $this->db->query("SELECT periode FROM tm_forecast_produksi WHERE periode = '$periode' AND id_company = '$idcompany' AND i_status IN ('1', '3')", FALSE);
        // if($query->num_rows()>0){
        //     return $this->db->query("SELECT
        //             b.id_product AS id_product_base,
        //             c.i_product_base,
        //             e_product_basename,
        //             c.id_class_product,
        //             (SELECT e_class_name FROM tr_class_product WHERE id = c.id_class_product) as kategori,
        //             b.v_harga,
        //             b.persen_up,
        //             b.n_quantity_fc,
        //             /* b.n_quantity_stock, */
        //             COALESCE (e.saldo_akhir,0) AS n_quantity_stock, 
        //             COALESCE (f.saldo_akhir,0) AS n_quantity_wip,
        //             COALESCE (g.saldo_akhir,0) AS n_quantity_unitjahit,
        //             COALESCE (h.saldo_akhir,0) AS n_quantity_pengadaan,
        //             b.n_quantity,
        //             b.n_quantity_sisa,
        //             b.e_remark,
        //             d.e_color_name,
        //             COALESCE (dd.qty_do,0) AS qty_do
        //         FROM
        //             tm_forecast_produksi a
        //         INNER JOIN tm_forecast_produksi_item b ON
        //             (a.id = b.id_forecast)
        //         INNER JOIN tr_product_base c ON
        //             (b.id_product = c .id)
        //         INNER JOIN tr_color d ON
        //             (c.i_color = d.i_color
        //             AND c.id_company = d.id_company)
        //         LEFT JOIN f_mutasi_saldoawal_gdjadi_new ('$idcompany',
        //             '$periode',
        //             '9999-01-01',
        //             '9999-01-31',
        //             '$dfrom',
        //             '$dto',
        //             '') e ON
        //             (e.id_product_base = c.id
        //                 AND c.id_company = e.id_company)
        //         LEFT JOIN f_mutasi_saldoawal_wip_new ('$idcompany',
        //             '$periode',
        //             '9999-01-01',
        //             '9999-01-31',
        //             '$dfrom',
        //             '$dto',
        //             '') f ON
        //             (f.id_product_base = c.id
        //                 AND c.id_company = f.id_company)
        //         LEFT JOIN f_mutasi_saldoawal_unitjahit_new ('$idcompany',
        //             '$periode',
        //             '9999-01-01',
        //             '9999-01-31',
        //             '$dfrom',
        //             '$dto',
        //             '') g ON
        //             (g.id_product_base = c.id
        //                 AND c.id_company = g.id_company)
        //         LEFT JOIN f_mutasi_pengadaan ('$idcompany',
        //             '$periode',
        //             '9999-01-01',
        //             '9999-01-31',
        //             '$dfrom',
        //             '$dto',
        //             '') h ON
        //             (h.id_product_base = c.id
        //                 AND c.id_company = h.id_company)
        //         LEFT JOIN (SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do FROM tm_sj a
        //             INNER JOIN tm_sj_item b ON (b.id_document = a.id) 
        //             WHERE a.i_status = '6' AND a.id_company = '$this->id_company'
        //             AND to_char(a.d_document,'YYYYMM') = '$i_periode' 
        //             GROUP BY 1,2) dd ON (dd.id_product = b.id_product AND b.id_company = dd.id_company)
        //         WHERE
        //             a.id_company = '$idcompany'
        //             AND a.periode = '$periode'
        //             /* AND a.id = '$id' */
        //         ORDER BY
        //             kategori
        //             ", FALSE);
        // }else{

        // }
    }


    public function dataheader_edit($id)
    {
        $this->db->select("id, i_bagian, i_status, substring(periode,5,2) as  bulan, substring(periode,1,4) as tahun, e_remark_supplier from tm_forecast_produksi where id = '$id' ", false);
        return $this->db->get();
    }

    public function datadetail_edit($id)
    {
        $sql = "SELECT a.id_company, b.id AS id_product_base, b.i_product_base, b.e_product_basename, c.e_color_name, a.e_remark, a.n_quantity_fc, a.n_quantity_sisa,
                d.e_class_name AS kategori, e.e_type_name AS sub_kategori, e_brand_name AS brand, e_style_name AS style, a.n_quantity_stock , a.n_quantity_wip , a.n_quantity_unitjahit, a.n_quantity_pengadaan, a.n_quantity_packing, v_harga, a.persen_up,
                a.qty_do , n_fc_berjalan, n_fc_berjalan_sisa, n_fc_next , n_quantity , s.e_remark AS e_size_remark,
                GREATEST ( 
                (COALESCE(a.n_quantity_fc,0) + GREATEST(COALESCE(qty_do,0), COALESCE(n_fc_berjalan,0)) + COALESCE(n_fc_next,0)) - 
                    GREATEST( (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan + n_quantity_packing),0)
                ,0) AS n_quantity_tmp
                FROM tm_forecast_produksi_item a
                INNER JOIN tr_product_base b ON (a.id_product = b.id)
                INNER JOIN tr_color c ON (b.i_color = c.i_color AND  b.id_company = c.id_company)
                INNER JOIN tr_class_product d ON (b.id_class_product = d.id)
                INNER JOIN tr_item_type e ON (b.i_type_code = e.i_type_code AND e.id_company = b.id_company)
                INNER JOIN tr_brand f ON (f.i_brand = b.i_brand AND f.id_company = b.id_company)
                LEFT JOIN tr_style g ON (g.i_style = b.i_style AND g.id_company = b.id_company)
                LEFT JOIN tr_size s ON s.id = b.id_size
                WHERE id_forecast = '$id'
                ORDER BY d.e_class_name, b.i_product_base,c.e_color_name ASC";

        // var_dump($sql);

        return $this->db->query($sql);
    }

    /*----------  CARI BARANG  ----------*/

    public function product($cari)
    {
        return $this->db->query("            
            SELECT
                a.id,
                i_product_base,
                e_product_basename,
                e_color_name,
                id_class_product,
                (SELECT e_class_name FROM tr_class_product WHERE id = a.id_class_product) as kategori
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                AND a.id_company = b.id_company)
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = '" . $this->company . "'
            ORDER BY
                2 ASC
        ", FALSE);
    }

    public function getclassproduct($id)
    {
        return $this->db->query("            
        SELECT 
        id_class_product,
        (SELECT e_class_name FROM tr_class_product WHERE id = a.id_class_product) as kategori
        FROM 
        tr_product_base a
        WHERE id = " . $id, FALSE);
        return $this->db->get();
    }

    public function barang($cari, $ibagian, $ddocument)
    {

        $id_company     = $this->id_company;

        return $this->db->query(" SELECT 
            a.id,
            a.i_product_base i_product_wip,
            a.e_product_basename e_product_wipname,
            a.i_color , 
            c.e_color_name ,
            a.id_company,
            a.i_satuan_code,
            b.e_satuan_name,
            s.e_size_name,
            s.e_remark
        FROM tr_product_base a
        INNER JOIN tr_satuan b ON a.id_company = b.id_company AND a.i_satuan_code = b.i_satuan_code
        INNER JOIN tr_color c ON a.id_company = c.id_company AND a.i_color = c.i_color
        LEFT JOIN tr_size s ON s.id = a.id_size
        WHERE a.id_company = '$id_company' 
            AND a.f_status = TRUE
            AND a.i_kode_group_barang = 'GRB0003' AND a.f_hidden = 'f'
            AND (a.i_product_base ILIKE '%$cari%' 
                OR a.e_product_basename ILIKE '%$cari%' 
                OR c.e_color_name ILIKE '%$cari%' 
                OR s.e_size_name ILIKE '%$cari%' OR s.e_remark ILIKE '%$cari%')
        ORDER BY 3 asc
        ", FALSE);
    }

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_forecast_produksi');
        return $this->db->get()->row()->id + 1;
    }

    public function runningnumber($thbl, $periode, $ibagian)
    {
        $cek = $this->db->query("SELECT substring(i_document, 1, 2) AS kode
            FROM tm_forecast_produksi
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'FP';
        }
        $query  = $this->db->query("SELECT
                max(substring(i_document, 10, 4)) AS max
            FROM
                tm_forecast_produksi
            WHERE i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND i_document ILIKE '%$kode%'
                AND periode = '$periode'
            ", FALSE);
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

    public function hapusdetail($idcompany, $id)
    {
        return $this->db->query(" 
        delete from tm_forecast_produksi_item where id_forecast = '$id'
        ", FALSE);
    }

    public function get_list_barang_template_overbudget($i_bagian, $periode, $i_kategori_produksi, $_id_referensi)
    {
        $id_company = $this->session->userdata('id_company');

        $sql = "SELECT tpb.id as id_product, tpb.i_product_base i_product_wip, tpb.e_product_basename e_product_wipname,
                        tpb.i_color, tc.e_color_name, tpb.id_company, tpb.i_satuan_code, ts.e_satuan_name, s.e_remark AS e_size_remark, tpb.i_product_base||' - '||tpb.e_product_basename||' ('||tc.e_color_name||')' || ' ' || s.e_remark as text, sum(tfdi.n_quantity) as qty, string_agg(tfdi.id_forecast::text, ', ') as id_forecast, string_agg(tfdi.e_remark::text, ', ') as keterangan
                FROM tr_product_base tpb
                INNER JOIN tr_satuan ts ON tpb.i_satuan_code = ts.i_satuan_code AND tpb.id_company = ts.id_company
                INNER JOIN tr_color tc ON tpb.i_color = tc.i_color AND tpb.id_company = tc.id_company
                INNER JOIN tm_forecast_distributor_item tfdi ON tfdi.id_product = tpb.id
                LEFT JOIN tr_size s ON s.id = tpb.id_size                
                WHERE tpb.id_company = '$id_company' AND tpb.f_status = true AND tpb.i_kode_group_barang = 'GRB0003' AND tpb.f_hidden = 'f'
                and tfdi.id_forecast IN ($_id_referensi)
                /* AND tpb.id IN (
                    SELECT DISTINCT b.id_product 
                    FROM tm_forecast_distributor a
                    INNER JOIN tm_forecast_distributor_item b ON b.id_forecast = a.id
                    WHERE a.id IN ($_id_referensi)
                ) */
                GROUP BY 1,2,3,4,5,6,7,8,9,10
                ORDER BY 3 asc";

        return $this->db->query($sql, false);
    }

    public function get_data_proses($id, $list_id = [])
    {
        $where_and = '';

        if (!empty($list_id)) {
            $id_products = join("','", $list_id);
            $where_and = " AND id_product_base IN ('$id_products')";
        }

        $sql = "SELECT d.id_barcode AS id, d.id_product_base, b.i_product_base AS i_product, e_color_name
                FROM tr_proses d 
                INNER JOIN tr_product_base b ON b.id = d.id_product_base
                INNER JOIN tr_color c on c.i_color = b.i_color AND c.id_company = b.id_company
                WHERE id_forecast='$id'
                $where_and";

        return $this->db->query($sql);
    }

    public function get_data_proses_summary($id)
    {
        $sql = <<<SQL
        SELECT a.id_product, i_product_base, bb.e_product_basename, c.e_color_name, a.n_quantity, a.f_cetak, s.e_remark AS e_size_remark
        FROM tm_forecast_produksi_item a
        INNER JOIN tm_forecast_produksi b ON b.id = a.id_forecast
        INNER JOIN tr_product_base bb ON bb.id = a.id_product
        INNER JOIN tr_color c on c.i_color = bb.i_color AND c.id_company = bb.id_company
        LEFT JOIN tr_size s on s.id = bb.id_size
        WHERE b.id = '$id'
        SQL;

        return $this->db->query($sql);
    }

    public function update_status_cetak($id, $list_id)
    {
        $_list_id = join("', '", $list_id);

        $sql = <<<SQL
        UPDATE tm_forecast_produksi_item SET f_cetak = true WHERE id_forecast = '$id' AND id_product IN ('$_list_id');
        SQL;

        return $this->db->query($sql);
    }

    public function get_bagian_match_jenis_bagian($i_bagian, $id_company, $i_type = '21')
    {
        /** IMMA ambil bagian pasangan PPIC fashion ke MKT fashion, PPIC toys ke MKT toys */
        /** KKN ambil bagian pasangan PPIC omiland ke MKT omiland, PPIC ottieland ke MKT ottieland */
        /** tipe 21 = marketing */
        $sql = <<<SQL
            SELECT i_bagian, e_jenis_bagian 
            FROM tr_bagian 
            WHERE id_company = $id_company
                AND e_jenis_bagian = (
                    SELECT e_jenis_bagian FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = '$id_company'
                )
                AND i_bagian <> '$i_bagian' AND i_type = '$i_type';
        SQL;

        return $this->db->query($sql);
    }

    public function checkfcproduksi($periode, $id_company, $i_bagian = null, $i_kategori_produksi = null)
    {
        $where_and = '';
        if ($i_bagian != null) {
            $where_and .= " AND i_bagian='$i_bagian'";
        }

        if ($i_kategori_produksi != null) {
            $where_and .= " AND i_kategori_produksi=$i_kategori_produksi";
        }

        $sql = <<<SQL
            SELECT periode 
            FROM tm_forecast_produksi 
            WHERE periode = '$periode' 
                AND f_over_budget = 'f' 
                AND id_company = '$id_company' 
                AND i_status IN ('1', '2', '3', '6')
                $where_and
        SQL;

        return $this->db->query($sql);
    }

    public function get_stock_over($id_product)
    {
        $id_company = $this->id_company;
        $i_periode = date('Ym');
        $d_from_jangka = '9999-01-01';
        $d_to_jangka = '9999-12-31';
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        return $this->db->query(
            "WITH stok AS (
                SELECT n_saldo_akhir AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan
                FROM f_mutasi_stock_gudang_jadi('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                WHERE id_product_base = '$id_product'
                UNION ALL 
                SELECT 0 AS n_saldo_gudang_jadi, n_saldo_akhir + n_saldo_akhir_repair AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan
                FROM f_mutasi_stock_packing('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                WHERE b.i_type = '12' AND id_product_base = '$id_product'
                UNION ALL
                SELECT 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, n_saldo_akhir + n_saldo_akhir_repair AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan 
                FROM f_mutasi_wip('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '')
                WHERE id_product_base = '$id_product'
                UNION ALL 
                SELECT 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, saldo_akhir AS n_saldo_jahit, 0 AS n_saldo_pengadaan 
                FROM f_mutasi_unitjahit_baca_external ('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '')
                WHERE id_product_base = '$id_product'
                UNION ALL 
                SELECT 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, n_saldo_akhir AS n_saldo_pengadaan 
                FROM f_exp_mutasi_pengadaan('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                WHERE b.id_product_base = '$id_product'
            )   
            SELECT sum(n_saldo_gudang_jadi) AS n_saldo_gudang_jadi, sum(n_saldo_packing) AS n_saldo_packing, sum(n_saldo_finishing) AS n_saldo_finishing, sum(n_saldo_jahit) AS n_saldo_jahit, sum(n_saldo_pengadaan) AS n_saldo_pengadaan
            FROM stok"
        );
    }

    public function get_list_referensi($q = '', $i_kategori_produksi = null, $id_company = null, $periode)
    {
        if ($id_company == null) {
            $id_company = $this->session->userdata('id_company');
        }

        $where_and = "AND a.f_over_budget = 'f'";
        if ($i_kategori_produksi != null && $i_kategori_produksi != '') {
            $where_and = "AND a.f_over_budget = 't' AND a.i_kategori_produksi = $i_kategori_produksi";
        }

        if ($periode != '') {
            $periode = str_replace("-", "", $periode);
            $where_and .= " AND a.periode = '$periode' ";
        }

        // var_dump($where_and);

        $sql = <<<SQL
                SELECT a.id, b.e_customer_name,
                    to_char(TO_DATE(a.periode, 'YYYYMM'), 'Mon YYYY') AS periode,                        
                    a.e_remark
                FROM tm_forecast_distributor a
                INNER JOIN tr_customer b ON b.id = a.id_customer
                WHERE a.id_company = $id_company AND a.i_status = '6'                        
                    AND (b.e_customer_name ILIKE '%$q%' OR a.e_remark ILIKE '%$q%' )
                    AND a.id NOT IN (
                                SELECT UNNEST (id_referensi) 
                                FROM tm_forecast_produksi 
                                WHERE i_status NOT IN ('4', '5', '9')
                    )
                    $where_and
                    ORDER BY a.periode DESC, a.id DESC
        SQL;

        return $this->db->query($sql);
    }

    /** fungsi lama, 20241220 */
    // public function datadetail_ref_old($idcompany=null, $periode, $id=null, $i_bagian=null, $id_referensi=[])
    // {
    //     $i_periode = $periode;
    //     $i_periode_now = date('Ym');

    //     $dfrom = substr($i_periode_now, 0, 4) . '-' . substr($i_periode_now, 4, 2) . '-01';
    //     $dto   = date('Y-m-t', strtotime($dfrom));
    //     $i_periode_last = date('Ym', strtotime('-1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));
    //     $i_periode_next = date('Ym', strtotime('+1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));

    //     $where_bagian_mkt = '';
    //     $where_bagian_ppic = '';
    //     if (($idcompany == '9' or $idcompany == '12') and $i_bagian != null) {
    //         $query = $this->get_bagian_match_jenis_bagian($i_bagian, $idcompany, $i_type=21);

    //         if ($query->num_rows() >= 1) {
    //             $i_bagian = $query->row()->i_bagian;
    //             $where_bagian_mkt = " AND i_bagian='$i_bagian'";
    //         }

    //         // jenis bagian PPIC
    //         $query = $this->get_bagian_match_jenis_bagian($i_bagian, $idcompany, $i_type=22);
    //         if ($query->num_rows() >= 1) {
    //             $i_bagian = $query->row()->i_bagian;
    //             $where_bagian_ppic = " AND i_bagian='$i_bagian'";
    //         }
    //     }

    //     /** periode mengikuti n_fc_berjalan 
    //      *  quantity dibudgetkan - quantity stb pengadaan
    //      * */        
    //     $sql_sisa_fc_berjalan = <<<SQL
    //         SELECT a.id_product, a.n_keluar_pengadaan, bd.n_dibudgetkan 
    //         FROM (
    //             SELECT s.id AS id_product, sum(b.n_quantity_product_wip) AS n_keluar_pengadaan
    //             FROM tm_keluar_pengadaan a 
    //             INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
    //             INNER JOIN tr_product_wip w ON w.id = b.id_product_wip 
    //             INNER JOIN tr_product_base s ON s.i_product_wip = w.i_product_wip 
    //                 AND s.i_color_wip = w.i_color AND s.id_company = w.id_company 
    //             WHERE a.id_company = '$this->id_company'
    //                 AND a.i_status = '6'
    //                 AND to_char(b.i_periode, 'YYYYMM') = '$i_periode_last'
    //                 AND s.f_hidden = 'f'
    //             GROUP BY 1
    //         ) a
    //         LEFT JOIN (
    //             SELECT b.id_product, b.n_quantity AS n_dibudgetkan
    //             FROM tm_forecast_produksi a
    //             INNER JOIN tm_forecast_produksi_item b ON b.id_forecast = a.id
    //             WHERE a.id_company = '$this->id_company'
    //                 AND a.i_status = '6'
    //                 AND a.periode = '$i_periode_last'
    //                 AND a.f_over_budget = 'f'
    //                 $where_bagian_ppic
    //         ) bd ON bd.id_product = a.id_product
    //     SQL;

    //     $sql = <<<SQL
    //         WITH cte AS (
    //             SELECT
    //                 c.id_company ,
    //                 c.id AS id_product_base,
    //                 c.i_product_base,
    //                 e_product_basename,
    //                 d.e_color_name ,
    //                 e.e_class_name,
    //                 i.e_type_name AS sub_kategori,
    //                 g.e_brand_name AS brand,
    //                 h.e_style_name AS STYLE,
    //                 s.e_remark AS e_size_remark
    //             FROM tr_product_base c
    //             INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
    //             INNER JOIN (
    //                         SELECT DISTINCT b.id_product
    //                         FROM (
    //                                 SELECT DISTINCT ON (periode, id_customer) id
    //                                 FROM
    //                                     tm_forecast_distributor
    //                                 WHERE periode IN ('$i_periode_last', '$i_periode', '$i_periode_next')
    //                                     AND id_company = '$this->id_company'
    //                                     AND i_status = '6'
    //                                     $where_bagian_mkt
    //                                 ORDER BY periode, id_customer, 
    //                                     CASE WHEN d_update NOTNULL THEN d_update
    //                                         ELSE d_entry
    //                                     END DESC NULLS LAST
    //                             ) AS a
    //                         INNER JOIN tm_forecast_distributor_item b ON (a.id = b.id_forecast)
    //                         ) AS f ON c.id = f.id_product
    //             LEFT JOIN tr_class_product e ON (c.id_class_product = e.id)
    //             LEFT JOIN tr_item_type i ON (c.i_type_code = i.i_type_code AND c.id_company = i.id_company)
    //             LEFT JOIN tr_brand g ON (c.i_brand = g.i_brand AND c.id_company = g.id_company)
    //             LEFT JOIN tr_style h ON (c.i_style = h.i_style AND c.id_company = h.id_company)
    //             LEFT JOIN tr_size s ON s.id = c.id_size
    //             WHERE c.id_company = '$this->id_company' AND c.f_hidden = 'f'
    //         )   
    //         SELECT DISTINCT
    //             a.id_company,
    //             a.id_product_base,
    //             a.i_product_base,
    //             a.e_product_basename,
    //             a.e_color_name,
    //             a.e_remark,
    //             COALESCE(cc.n_quantity, 0) AS n_quantity_fc,
    //             COALESCE(cc.n_quantity_sisa, 0) AS n_quantity_sisa,
    //             a.kategori,
    //             GREATEST(a.n_quantity_stock,0) as n_quantity_stock,
    //             GREATEST(a.n_quantity_wip,0) as n_quantity_wip,
    //             GREATEST(a.n_quantity_unitjahit,0) as n_quantity_unitjahit,
    //             GREATEST(a.n_quantity_pengadaan,0) as n_quantity_pengadaan,
    //             GREATEST(a.n_packing,0) as n_packing,
    //             a.v_harga,
    //             COALESCE(e.n_persen_up, 0) AS persen_up,
    //             COALESCE(b.qty_do, 0) AS qty_do,
    //             COALESCE(c.n_fc_berjalan, 0) AS n_fc_berjalan,
    //             COALESCE(d.n_fc_next, 0) AS n_fc_next,
    //             GREATEST ( 
    //             (COALESCE(cc.n_quantity, 0) + GREATEST(COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan, 0)) + COALESCE(d.n_fc_next, 0)) - 
    //                 GREATEST( (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan + n_packing), 0),
    //             0) AS n_quantity_sebelumnya,
    //             GREATEST (
    //             (GREATEST(COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan, 0)) + COALESCE(cc.n_quantity, 0) + COALESCE(d.n_fc_next, 0)) -
    //             (GREATEST(n_quantity_stock,0) + GREATEST(n_quantity_wip,0) +  GREATEST(n_quantity_unitjahit,0) +  GREATEST(n_quantity_pengadaan,0) +  GREATEST(n_packing,0)), 
    //             0) AS n_quantity,
    //             a.kategori,
    //             sub_kategori,
    //             brand ,
    //             STYLE,
    //             pg.n_keluar_pengadaan,
    //             pg.n_dibudgetkan,
    //             e.n_sisa_fc_produksi_bln_berjalan,
    //             a.e_size_remark
    //         FROM
    //             (
    //             SELECT
    //                 a.id_company ,
    //                 a.id_product_base,
    //                 a.i_product_base,
    //                 a.e_product_basename,
    //                 a.e_color_name,
    //                 '' AS e_remark,
    //                 a.e_class_name AS kategori,
    //                 sub_kategori,
    //                 brand ,
    //                 STYLE,
    //                 a.e_size_remark,
    //                 COALESCE(sum(e.n_saldo_akhir), 0) AS n_quantity_stock,
    //                 COALESCE(sum(f.n_saldo_akhir), 0) AS n_quantity_wip,
    //                 COALESCE(sum(g.saldo_akhir), 0) AS n_quantity_unitjahit,
    //                 COALESCE (sum(h.n_saldo_akhir), 0) AS n_quantity_pengadaan,
    //                 COALESCE (sum(i.n_saldo_akhir), 0) AS n_packing, 
    //                 0 AS v_harga,
    //                 0 AS persen_up
    //             FROM
    //                 cte a
    //             LEFT JOIN f_mutasi_stock_gudang_jadi_git ('$this->id_company',
    //                 '$i_periode_now',
    //                 '9999-01-01',
    //                 '9999-01-31',
    //                 '$dfrom',
    //                 '$dto',
    //                 '') e ON
    //                 (e.id_product_base = a.id_product_base
    //                     AND a.id_company = e.id_company)
    //             LEFT JOIN f_mutasi_wip ('$this->id_company',
    //                 '$i_periode_now',
    //                 '9999-01-01',
    //                 '9999-01-31',
    //                 '$dfrom',
    //                 '$dto',
    //                 '') f ON
    //                 (f.id_product_base = a.id_product_base
    //                     AND a.id_company = f.id_company)
    //             LEFT JOIN (
    //                 SELECT id_product_base, sum(saldo_akhir) AS saldo_akhir
    //                 FROM f_mutasi_unitjahit_baca_external(
    //                         '$this->id_company', '$i_periode_now', '9999-01-01', '9999-01-31', '$dfrom', '$dto', ''
    //                     )                        
    //                 GROUP BY 1
    //               ) g ON (g.id_product_base = a.id_product_base)
    //             /* end stok jahit */
    //             LEFT JOIN (
    //                 SELECT
    //                     a.*,
    //                     c.id id_product_base
    //                 FROM
    //                     f_mutasi_pengadaan ('$this->id_company',
    //                     '$i_periode_now',
    //                     '9999-01-01',
    //                     '9999-01-31',
    //                     '$dfrom',
    //                     '$dto',
    //                     '$i_bagian') a
    //                 INNER JOIN tr_product_wip b ON
    //                     (b.id = a.id_product_wip)
    //                 INNER JOIN tr_product_base c ON
    //                     (c.i_product_wip = b.i_product_wip
    //                         AND b.i_color = c.i_color
    //                         AND c.id_company = b.id_company)) h ON
    //                 (h.id_product_base = a.id_product_base AND a.id_company = h.id_company)
    //             LEFT JOIN f_mutasi_stock_packing ('$this->id_company',
    //                 '$i_periode_now',
    //                 '9999-01-01',
    //                 '9999-01-31',
    //                 '$dfrom',
    //                 '$dto',
    //                 '') i ON (i.id_product_base = a.id_product_base AND a.id_company = i.id_company)
    //             GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11
    //           ) AS a
    //         LEFT JOIN (
    //             SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do
    //             FROM tm_sj a
    //             INNER JOIN tm_sj_item b ON b.id_document = a.id
    //             WHERE a.i_status = '6' AND a.id_company = '$this->id_company' 
    //                 AND to_char(a.d_document, 'YYYYMM') = '$i_periode_last'
    //             GROUP BY 1, 2
    //           ) b ON b.id_product = a.id_product_base AND a.id_company = b.id_company
    //         LEFT JOIN (
    //             SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_berjalan
    //             FROM (
    //                     SELECT DISTINCT ON (id_customer) a.id
    //                     FROM tm_forecast_distributor a
    //                     WHERE a.id_company = '$this->id_company' AND a.periode = '$i_periode_last' AND i_status = '6'
    //                         $where_bagian_mkt
    //                     ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
    //               ) AS a
    //             INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
    //             GROUP BY 1, 2
    //           ) c ON (c.id_product = a.id_product_base AND a.id_company = c.id_company)
    //         LEFT JOIN (
    //             SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_quantity, sum(b.n_quantity_sisa) AS n_quantity_sisa
    //             FROM (
    //                     SELECT DISTINCT ON (id_customer) a.id
    //                     FROM tm_forecast_distributor a
    //                     WHERE a.id_company = '$this->id_company'
    //                         AND a.periode = '$i_periode' AND i_status = '6'
    //                         $where_bagian_mkt
    //                     ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
    //                 ) AS a
    //             INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
    //             GROUP BY 1, 2
    //           ) cc ON (cc.id_product = a.id_product_base AND a.id_company = cc.id_company)
    //         LEFT JOIN (
    //             SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_next
    //             FROM
    //                 (
    //                     SELECT DISTINCT ON (id_customer) a.id
    //                     FROM tm_forecast_distributor a
    //                     WHERE a.id_company = '$this->id_company' AND a.periode = '$i_periode_next' AND i_status = '6'
    //                     ORDER BY id_customer, COALESCE(d_update, d_entry) DESC
    //                 ) AS a
    //             INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
    //             GROUP BY 1, 2
    //           ) d ON d.id_product = a.id_product_base AND a.id_company = d.id_company
    //         LEFT JOIN tm_forecast_produksi_item_tmp e ON e.id_product_base = a.id_product_base
    //         LEFT JOIN ($sql_sisa_fc_berjalan) pg ON pg.id_product = a.id_product_base
    //         ORDER BY kategori, i_product_base
    //     SQL;

    //     var_dump($sql); die();

    //     return $this->db->query($sql);
    // }

    public function datadetail_ref($idcompany = null, $periode, $id = null, $i_bagian = null, $id_referensi = [])
    {
        $i_periode = $periode;
        $i_periode_now = date('Ym');

        $dfrom = substr($i_periode_now, 0, 4) . '-' . substr($i_periode_now, 4, 2) . '-01';
        $dto   = date('Y-m-t', strtotime($dfrom));
        $i_periode_last = date('Ym', strtotime('-1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));
        $i_periode_next = date('Ym', strtotime('+1 month', strtotime(substr($periode, 0, 4) . '-' . substr($periode, 4, 2))));


        $sql = <<<SQL
            WITH CTE AS (
                            /** ambil semua produk yang dijadikan forecast di bulan ini, bulan lalu, dan bulan depan*/
                            SELECT
                                c.id_company ,
                                c.id AS id_product_base,
                                c.i_product_base,
                                e_product_basename,
                                d.e_color_name ,
                                e.e_class_name,
                                i.e_type_name AS sub_kategori,
                                g.e_brand_name AS brand,
                                h.e_style_name AS STYLE,
                                s.e_remark AS e_size_remark
                            FROM tr_product_base c
                            INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                            INNER JOIN (
                                        SELECT DISTINCT id_product
                                        FROM tm_forecast_distributor a
                                        INNER JOIN tm_forecast_distributor_item b ON b.id_forecast = a.id
                                        WHERE periode IN ('202411', '202412', '202501')
                            ) AS f ON c.id = f.id_product
                            LEFT JOIN tr_class_product e ON (c.id_class_product = e.id)
                            LEFT JOIN tr_item_type i ON (c.i_type_code = i.i_type_code AND c.id_company = i.id_company)
                            LEFT JOIN tr_brand g ON (c.i_brand = g.i_brand AND c.id_company = g.id_company)
                            LEFT JOIN tr_style h ON (c.i_style = h.i_style AND c.id_company = h.id_company)
                            LEFT JOIN tr_size s ON s.id = c.id_size
                            WHERE c.id_company = '27' AND c.f_hidden = 'f' AND e.id IN (2,3,4)
            ), CTB AS (	
                        /* hitung stok saat ini */
                        SELECT
                            a.id_company ,
                            a.id_product_base,
                            a.i_product_base,
                            a.e_product_basename,
                            a.e_color_name,
                            '' AS e_remark,
                            a.e_class_name AS kategori,
                            sub_kategori,
                            brand,
                            STYLE,
                            a.e_size_remark,
                            COALESCE(sum(e.n_saldo_akhir), 0) AS n_quantity_stock,
                            COALESCE(sum(f.n_saldo_akhir), 0) AS n_quantity_wip,
                            COALESCE(sum(g.saldo_akhir), 0) AS n_quantity_unitjahit,
                            COALESCE (sum(h.n_saldo_akhir), 0) AS n_quantity_pengadaan,
                            COALESCE (sum(i.n_saldo_akhir), 0) AS n_packing,
                            0 AS v_harga,
                            0 AS persen_up
                        FROM CTE a
                        LEFT JOIN f_mutasi_stock_gudang_jadi_git (
                            '27', '202412', '9999-01-01','9999-01-31', '2024-12-01', '2024-12-31', ''
                        ) e ON e.id_product_base = a.id_product_base AND a.id_company = e.id_company
                        LEFT JOIN f_mutasi_wip (
                            '27', '202412', '9999-01-01', '9999-01-31', '2024-12-01', '2024-12-31', ''
                        ) f ON f.id_product_base = a.id_product_base AND a.id_company = f.id_company
                        LEFT JOIN (
                                    SELECT id_product_base, sum(saldo_akhir) AS saldo_akhir
                                    FROM f_mutasi_unitjahit_baca_external( 
                                        '27', '202412', '9999-01-01', '9999-01-31', '2024-12-01', '2024-12-31', '' 
                                    )
                                    GROUP BY 1 
                                ) g ON g.id_product_base = a.id_product_base
                        LEFT JOIN (
                                    SELECT a.*, c.id id_product_base
                                    FROM f_mutasi_pengadaan (
                                        '27', '202412', '9999-01-01', '9999-01-31', '2024-12-01', '2024-12-31', '') a
                                    INNER JOIN tr_product_wip b ON b.id = a.id_product_wip
                                    INNER JOIN tr_product_base c ON c.i_product_wip = b.i_product_wip
                                                            AND b.i_color = c.i_color
                                                            AND c.id_company = b.id_company
                                    ) h ON (h.id_product_base = a.id_product_base AND a.id_company = h.id_company)
                        LEFT JOIN f_mutasi_stock_packing (
                                        '27', '202412', '9999-01-01', '9999-01-31', '2024-12-01', '2024-12-31', ''
                                    ) i ON i.id_product_base = a.id_product_base AND a.id_company = i.id_company
                        GROUP BY 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11 
            ), SJ_PREV AS (
                        SELECT b.id_product, b.id_company, sum(b.n_quantity) AS qty_do
                        FROM tm_sj a
                        INNER JOIN tm_sj_item b ON b.id_document = a.id
                        WHERE a.i_status = '6' AND a.id_company = '27'
                            AND to_char(a.d_document, 'YYYYMM') = '202411'
                        GROUP BY 1, 2 
            ), FC_PREV AS (
                        SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_berjalan
                        FROM (
                                SELECT DISTINCT ON (id_customer) a.id
                                FROM tm_forecast_distributor a
                                WHERE a.id_company = '27' AND a.periode = '202411'
                                    AND i_status = '6'
                            ) AS a
                        INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                        GROUP BY 1, 2 
            ), FC_NOW AS (
                        SELECT 
                            b.id_company, b.id_product, 
                            sum(b.n_quantity) AS n_quantity, sum(b.n_quantity_sisa) AS n_quantity_sisa
                        FROM (
                                SELECT DISTINCT ON (id_customer) a.id
                                FROM tm_forecast_distributor a
                                WHERE a.id_company = '27' AND a.periode = '202412'
                                    AND i_status = '6'
                                    AND a.id IN (632, 647)
                        ) AS a
                        INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                        GROUP BY 1, 2 
            ), FC_NEXT AS (
                        SELECT b.id_company, b.id_product, sum(b.n_quantity) AS n_fc_next
                        FROM (
                                SELECT DISTINCT ON (id_customer) a.id
                                FROM tm_forecast_distributor a
                                WHERE a.id_company = '27'
                                    AND a.periode = '202501'
                                    AND i_status = '6'
                        ) AS a
                        INNER JOIN tm_forecast_distributor_item b ON a.id = b.id_forecast
                        GROUP BY 1, 2 
            ), FC_NOW_SISA AS (
                        SELECT a.id_product, a.n_keluar_pengadaan,  bd.n_dibudgetkan
                        FROM (
                                SELECT s.id AS id_product, sum(b.n_quantity_product_wip) AS n_keluar_pengadaan
                                FROM tm_keluar_pengadaan a
                                INNER JOIN tm_keluar_pengadaan_item_new b ON b.id_keluar_pengadaan = a.id
                                INNER JOIN tr_product_wip w ON w.id = b.id_product_wip
                                INNER JOIN tr_product_base s ON s.id = w.id_product_base 
                                WHERE a.id_company = '27'
                                    AND a.i_status = '6'
                                    AND to_char(b.i_periode, 'YYYYMM') = '202411' AND s.f_hidden = 'f'
                                GROUP BY 1
                        ) a
                        LEFT JOIN (
                                SELECT b.id_product, b.n_quantity AS n_dibudgetkan
                                FROM tm_forecast_produksi a
                                INNER JOIN tm_forecast_produksi_item b ON b.id_forecast = a.id
                                WHERE a.id_company = '27'
                                    AND a.i_status = '6'
                                    AND a.periode = '202411'
                                    AND a.f_over_budget = 'f' 
                        ) bd ON bd.id_product = a.id_product
            )
            SELECT DISTINCT 
                a.id_company, a.id_product_base, a.i_product_base, a.e_product_basename, a.e_color_name, a.e_remark,
                COALESCE(cc.n_quantity, 0) AS n_quantity_fc,
                COALESCE(cc.n_quantity_sisa, 0) AS n_quantity_sisa,
                a.kategori,	
                GREATEST(a.n_quantity_stock, 0) AS n_quantity_stock,
                GREATEST(a.n_quantity_wip, 0) AS n_quantity_wip,
                GREATEST(a.n_quantity_unitjahit, 0) AS n_quantity_unitjahit,
                GREATEST(a.n_quantity_pengadaan, 0) AS n_quantity_pengadaan,
                GREATEST(a.n_packing, 0) AS n_packing,
                a.v_harga,
                COALESCE(e.n_persen_up, 0) AS persen_up,
                COALESCE(b.qty_do, 0) AS qty_do,
                COALESCE(c.n_fc_berjalan, 0) AS n_fc_berjalan,
                COALESCE(d.n_fc_next, 0) AS n_fc_next,
                GREATEST (
                    (COALESCE(cc.n_quantity, 0) 
                    + GREATEST(
                                COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan, 0)
                        ) 
                    + COALESCE(d.n_fc_next,	0)
                        )
                    - GREATEST(
                            (n_quantity_stock + n_quantity_wip + n_quantity_unitjahit + n_quantity_pengadaan + n_packing),  0
                        )
                , 0) AS n_quantity_sebelumnya,
                GREATEST (
                        (GREATEST(COALESCE(b.qty_do, 0), COALESCE(c.n_fc_berjalan , 0)) 
                            + COALESCE(cc.n_quantity, 0)
                            + COALESCE(d.n_fc_next, 0)
                        ) 
                        - (
                            GREATEST(n_quantity_stock, 0) 
                            + GREATEST(n_quantity_wip, 0) 
                            + GREATEST(n_quantity_unitjahit, 0) 
                            + GREATEST(n_quantity_pengadaan, 0) 
                            + GREATEST(n_packing, 0)
                            )
                , 0) AS n_quantity,
                a.kategori,
                a.sub_kategori,
                a.brand ,
                a.style,
                pg.n_keluar_pengadaan,
                pg.n_dibudgetkan,
                e.n_sisa_fc_produksi_bln_berjalan,
                a.e_size_remark
            FROM CTB a
            LEFT JOIN SJ_PREV b ON b.id_product = a.id_product_base AND a.id_company = b.id_company
            LEFT JOIN FC_PREV c ON c.id_product = a.id_product_base AND a.id_company = c.id_company
            LEFT JOIN FC_NOW cc ON cc.id_product = a.id_product_base AND a.id_company = cc.id_company
            LEFT JOIN FC_NEXT d ON d.id_product = a.id_product_base AND a.id_company = d.id_company
            LEFT JOIN tm_forecast_produksi_item_tmp e ON e.id_product_base = a.id_product_base
            LEFT JOIN FC_NOW_SISA pg ON pg.id_product = a.id_product_base
            ORDER BY kategori, i_product_base
        SQL;

        var_dump($sql);
        die();

        return $this->db->query($sql);
    }

    public function simpandetail_new($cte_values)
    {
        $id_company = $this->id_company;
        $i_periode = date('Ym');
        $d_from_jangka = '9999-01-01';
        $d_to_jangka = '9999-12-31';
        $d_from = date('Y-m-01');
        $d_to = date('Y-m-d');
        $sql = <<<SQL
            with cte_values(id_company,id_forecast,id_product,persen_up,n_quantity,n_quantity_sisa,n_quantity_fc,n_quantity_stock,e_remark,n_quantity_wip,n_quantity_unitjahit,n_quantity_pengadaan,n_quantity_packing,qty_do,n_fc_berjalan,n_fc_berjalan_sisa,n_fc_next, id_forecast_dist, f_over_budget) as (
                $cte_values
            ), stok AS (
                SELECT id_product, coalesce(n_saldo_akhir,0) AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan
                FROM f_mutasi_stock_gudang_jadi('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN cte_values b on b.id_product = a.id_product_base and b.id_company = a.id_company 
                UNION ALL 
                SELECT id_product, 0 AS n_saldo_gudang_jadi, coalesce(n_saldo_akhir,0) + coalesce(n_saldo_akhir_repair,0) AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan
                FROM f_mutasi_stock_packing('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN tr_bagian b ON (b.i_bagian = a.i_bagian AND a.id_company = b.id_company)
                INNER JOIN cte_values c on c.id_product = a.id_product_base and c.id_company = a.id_company 
                WHERE b.i_type = '12'
                UNION ALL
                SELECT id_product, 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, coalesce(n_saldo_akhir,0) + coalesce(n_saldo_akhir_repair,0) AS n_saldo_finishing, 0 AS n_saldo_jahit, 0 AS n_saldo_pengadaan 
                FROM f_mutasi_wip('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN cte_values b on b.id_product = a.id_product_base and b.id_company = a.id_company 
                UNION ALL 
                SELECT id_product, 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, coalesce(saldo_akhir,0) AS n_saldo_jahit, 0 AS n_saldo_pengadaan 
                FROM f_mutasi_unitjahit_baca_external ('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN cte_values b on b.id_product = a.id_product_base and b.id_company = a.id_company 
                UNION ALL 
                SELECT id_product, 0 AS n_saldo_gudang_jadi, 0 AS n_saldo_packing, 0 AS n_saldo_finishing, 0 AS n_saldo_jahit, coalesce(n_saldo_akhir,0) AS n_saldo_pengadaan 
                FROM f_exp_mutasi_pengadaan('$id_company', '$i_periode', '$d_from_jangka', '$d_to_jangka', '$d_from', '$d_to', '') a
                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                LEFT JOIN cte_values c on c.id_product = b.id_product_base and c.id_company = b.id_company 
            )   
            INSERT INTO tm_forecast_produksi_item(
                id_company, id_forecast, id_product, persen_up, n_quantity, n_quantity_sisa, n_quantity_fc, n_quantity_stock, e_remark, n_quantity_wip, n_quantity_unitjahit, n_quantity_pengadaan, n_quantity_packing, qty_do, n_fc_berjalan, n_fc_berjalan_sisa, n_fc_next, id_referensi)
            SELECT id_company, id_forecast, a.id_product, persen_up, n_quantity, n_quantity_sisa, case when f_over_budget::boolean is true then n_quantity else n_quantity_fc end as n_quantity_fc, case when f_over_budget::boolean is true then sum(coalesce(n_saldo_gudang_jadi,0)) else n_quantity_stock end as n_saldo_gudang_jadi, e_remark, case when f_over_budget::boolean is true then sum(coalesce(n_saldo_finishing,0)) else n_quantity_wip end AS n_saldo_finishing, case when f_over_budget::boolean is true then sum(coalesce(n_saldo_jahit,0)) else n_quantity_unitjahit end AS n_saldo_jahit, case when f_over_budget::boolean is true then sum(coalesce(n_saldo_pengadaan,0)) else n_quantity_pengadaan end AS n_saldo_pengadaan, case when f_over_budget::boolean is true then sum(coalesce(n_saldo_packing,0)) else n_quantity_packing end AS n_saldo_packing, qty_do, n_fc_berjalan, n_fc_berjalan_sisa, n_fc_next, id_forecast_dist::int4[]
            FROM cte_values a
            LEFT JOIN stok b on b.id_product = a.id_product  
            group by 1,2,3,4,5,6,7,9,14,15,16,17,18,f_over_budget,n_quantity_stock,n_quantity_wip,n_quantity_unitjahit,n_quantity_pengadaan,n_quantity_packing
        SQL;

        $this->db->query($sql);
    }

    public function get_i_type_code($e_type_name = 'PPIC')
    {
        $sql = "SELECT i_type FROM tr_type WHERE e_type_name = '$e_type_name'";
        return $this->db->query($sql);
    }
}
/* End of file Mmaster.php */