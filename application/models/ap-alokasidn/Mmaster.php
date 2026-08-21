<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

class Mmaster extends CI_Model
{

    /*----------  DAFTAR DATA SPB  ----------*/

    public function data($folder, $i_menu, $dfrom, $dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $id_company = $this->session->userdata('id_company');
        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT id,no,d_alokasi,i_alokasi_id,e_supplier_name,n_supplier_toplength,e_area,id_dn,v_jumlah,v_lebih,i_status,e_status_name,label_color,i_level,e_level_name,id_closing,i_menu,folder,dfrom,dto FROM (
                SELECT DISTINCT tap.i_alokasi AS id,
                    tap.i_alokasi AS NO,
                    tap.d_alokasi,
                    tap.i_alokasi_id,
                    ts.e_supplier_name,
                    ts.n_supplier_toplength,
                    ta.e_area,
                    tap.id_dn,
                    tap.v_jumlah,
                    tap.v_lebih,
                    tap.i_status,
                    tsd.e_status_name,
                    tsd.label_color,
                    tma.i_level,
                    tl.e_level_name,
                    k.id_closing,
                    '$i_menu' AS i_menu,
                    '$folder' AS folder,
                    '$dfrom' AS dfrom,
                    '$dto' AS dto
                FROM tm_alokasi_dn tap
                INNER JOIN tm_alokasi_dn_item tapi ON tapi.i_alokasi = tap.i_alokasi
                INNER JOIN tr_status_document tsd ON tsd.i_status = tap.i_status
                LEFT JOIN tr_menu_approve tma ON (tma.n_urut = tap.i_approve_urutan AND tma.i_menu = '$i_menu')
                LEFT JOIN public.tr_level tl ON tl.i_level = tma.i_level
                LEFT JOIN tr_supplier ts ON ts.id = tap.id_supplier
                LEFT JOIN tr_area ta ON ta.id = tap.id_area
                LEFT JOIN tm_dn_ap_retur_beli tp ON tp.id = tap.id_dn
                LEFT JOIN public.tm_menu gg ON
                    (gg.i_menu = '$i_menu')
                LEFT JOIN (
                    SELECT b.id_closing, id_closing_transaction,
                    a.i_periode, b.f_open_closing
                    FROM tm_closing a
                    INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                    WHERE a.id_company = $id_company and b.f_open_closing = 'f'
                ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tap.d_alokasi, 'yyyymm'))
                WHERE
                    tap.id_company = '$this->id_company'
                    AND tap.i_status <> '5'
                    AND tap.d_alokasi BETWEEN '$dfrom' AND '$dto'
                    AND tap.id_bagian IN (
                        SELECT b.id
                        FROM tr_departement_cover a
                        INNER JOIN tr_bagian b ON (a.i_bagian = b.i_bagian AND a.id_company = b.id_company)
                        WHERE a.i_departement = '$this->i_departement' AND a.username = '$this->username' AND a.id_company = '$this->id_company'
                    )
                ORDER BY tap.i_alokasi DESC
            ) cangs
            ORDER BY CASE WHEN cangs.i_status = '2' THEN 0 ELSE 1 END
        SQL;

        $datatables->query($sql, FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->edit('v_jumlah', function ($data) {
            return "Rp. " . number_format($data['v_jumlah'], 2, ",", ".");
        });

        $datatables->edit('v_lebih', function ($data) {
            return "Rp. " . number_format($data['v_lebih'], 2, ",", ".");
        });

        $datatables->add('action', function ($data) {
            $id          = trim($data['id']);
            $i_menu      = $data['i_menu'];
            $folder      = $data['folder'];
            $i_status    = $data['i_status'];
            $dfrom       = $data['dfrom'];
            $dto         = $data['dto'];
            $id_closing  = $data['id_closing'];
            $data        = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-2x text-success mr-3'></i></a>";
            }

            if ($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-2x mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 7) && ($i_status == '2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box fa-2x text-primary mr-3'></i></a>";
                }

                if (check_role($i_menu, 4)  && ($i_status == '1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-2x text-danger'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('id_dn');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('v_lebih');
        $datatables->hide('e_area');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    public function get_data_referensi($dfrom, $dto, $folder, $id_menu)
    {
        $id_company = $this->session->userdata('id_company');
        $dfrom  = date('Y-m-d', strtotime($dfrom));
        $dto    = date('Y-m-d', strtotime($dto));

        $datatables = new Datatables(new CodeigniterAdapter);

        $sql = <<<SQL
            SELECT
                tpi.id AS NO,
                tpi.id AS id,
                tpi.d_document,
                tpi.i_document AS i_dn,
                e.e_supplier_name,
                to_char(tpi.d_document,'YYYYMM') AS i_periode,
                tpi.v_netto AS jumlah,
                tpi.v_sisa AS sisa,
                tpi.e_remark,
                k.id_closing,
                '$id_menu' AS id_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM tm_nota_retur_beli tpi
            LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $id_company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(tpi.d_document, 'yyyymm'))
            INNER JOIN tr_supplier e ON (tpi.id_supplier = e.id)
            WHERE tpi.id_company = $id_company
                AND tpi.i_status = '6'
                AND tpi.v_sisa > 0
            ORDER BY tpi.i_document
        SQL;

        // var_dump($sql); die();

        $datatables->query($sql, FALSE);

        $datatables->edit('jumlah', function ($data) {
            return "Rp." . number_format($data['jumlah'], 0, ",", ".");
        });

        $datatables->edit('sisa', function ($data) {
            return "Rp." . number_format($data['sisa'], 0, ",", ".");
        });

        $datatables->edit('e_remark', function ($data) {
            $str = $data['e_remark'];
            return wordwrap($str, 35, "<br>\n", true);
        });

        /** Cek Hak Akses, Apakah User Bisa Edit */
        $datatables->add('action', function ($data) {
            $id         = trim($data['id']);
            $dfrom      = $data['dfrom'];
            $dto        = $data['dto'];
            $folder     = $data['folder'];
            $id_menu    = $data['id_menu'];
            $id_closing = $data['id_closing'];
            $data       = '';

            if (check_role($id_menu, 1) && ($id_closing == null)) {
                $onclick = "show('$folder/cform/tambah/$id/$dfrom/$dto','#main'); return false;";
                $data .= "<a href='#' onclick=$onclick title='Tambah Data'><i class='ti-new-window fa-2x'></i></a>";
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_periode');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_menu');
        $datatables->hide('folder');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/

    public function bagian()
    {
        $this->db->select('a.id, a.i_bagian, e_bagian_name, i_type')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian', 'inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->id_company);
        $this->db->where('a.i_type', '15');
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    /*----------  RUNNING NOMOR DOKUMEN  ----------*/

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        if ($thbl >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $thbl, $tahun, $ibagian);
        }
        $cek = $this->db->query("
            SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_alokasi_kas_bank
            WHERE
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
            ORDER BY id DESC LIMIT 1
            ", FALSE);

        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'ADN';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 11, 6)) AS max
            FROM
                tm_alokasi_kas_bank
            WHERE
                i_status <> '5'
                AND i_bagian = '$ibagian'
                AND id_company = $this->company
                AND substring(i_document, 1, 3) = '$kode'
                AND substring(i_document, 5, 2) = substring('$thbl',1,2)
                AND to_char (d_document, 'yyyy') >= '$tahun'
            ", FALSE);
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $row) {
                $no = $row->max;
            }
            $number = $no + 1;
            settype($number, "string");
            $n = strlen($number);
            while ($n < 6) {
                $number = "0" . $number;
                $n = strlen($number);
            }
            $number = $kode . "-" . $thbl . "-" . $number;
            return $number;
        } else {
            $number = "000001";
            $nomer  = $kode . "-" . $thbl . "-" . $number;
            return $nomer;
        }
    }


    public function insert_alokasi_hutang($i_alokasi_id, $id_dn, $d_alokasi, $v_jumlah, $v_lebih, $id_supplier, $id_bagian)
    {
        $id_company = $this->session->userdata('id_company');

        $data = [
            'i_alokasi_id' => $i_alokasi_id,
            'id_dn' => $id_dn,
            'd_alokasi' => $d_alokasi,
            'v_jumlah' => $v_jumlah,
            'v_lebih' => $v_lebih,
            'id_company' => $id_company,
            'id_supplier' => $id_supplier,
            'id_bagian' => $id_bagian,
        ];

        $this->db->insert('tm_alokasi_dn', $data);
    }

    /** untuk detail update keterangan saja */
    public function update_alokasi_hutang_item($id, $e_remark)
    {
        $data = [
            'e_remark' => $e_remark
        ];

        $this->db->where('i_alokasi_item', $id);
        $this->db->update('tm_alokasi_dn_item', $data);
    }

    public function insert_alokasi_hutang_item(
        $i_alokasi,
        $id_dn,
        $id_nota,
        $d_nota,
        $v_jumlah,
        $v_sisa,
        $n_item_no,
        $e_remark,
        $table_name = null
    ) {
        $id_company = $this->session->userdata('id_company');

        $data = [
            'i_alokasi' => $i_alokasi,
            'id_nota' => $id_nota,
            'd_nota' => $d_nota,
            'v_jumlah' => $v_jumlah,
            'v_sisa' => $v_sisa,
            'n_item_no' => $n_item_no,
            'e_remark' => $e_remark,
            'id_company' => $id_company,
            'table_name' => $table_name
        ];

        if ($table_name != null) {
            $data['table_name'] = $table_name;
        }
        $this->db->insert('tm_alokasi_dn_item', $data);

        /* $sql = <<<SQL
            UPDATE tm_notabtb set v_sisa=v_sisa- $v_jumlah WHERE id = '$id_nota'
        SQL;

        if ($table_name != 'tm_notabtb') {
            $sql = <<<SQL
                UPDATE $table_name set v_sisa = v_sisa - $v_jumlah
                WHERE id = '$id_nota'
            SQL;
        } */

        $sql = <<<SQL
            UPDATE $table_name set v_sisa = v_sisa - $v_jumlah WHERE id = '$id_nota'
        SQL;

        $this->db->query($sql, FALSE);

        $this->db->query("UPDATE tm_nota_retur_beli set v_sisa = v_sisa - $v_jumlah where id = $id_dn AND v_sisa >= $v_jumlah", FALSE);
    }

    /*----------  GET VIEW, EDIT & APPROVE HEADER  ----------*/

    public function data_header($id)
    {
        $sql = "SELECT tap.*,
                tr.id id_dn,
                tr.i_document i_dn,
                tr.d_document d_dn,
                tb.e_bagian_name,
                ts.e_supplier_name,
                tap.v_jumlah
            FROM tm_alokasi_dn tap
            INNER JOIN tm_alokasi_dn_item tapi ON tapi.i_alokasi = tap.i_alokasi
            INNER JOIN tm_nota_retur_beli tr ON tr.id = tap.id_dn
            INNER JOIN tr_bagian tb ON tb.id = tap.id_bagian
            INNER JOIN tr_supplier ts ON ts.id = tap.id_supplier
            WHERE tap.i_alokasi = '$id'";

        // var_dump($sql); die();

        return $this->db->query($sql);
    }

    public function data_detail($id)
    {
        $sql = <<<SQL
            SELECT tapi.*, tap.id_dn,
            tap.v_lebih,
            COALESCE (tn.i_nota, r1.i_document, r2.i_document, r3.i_document, r5.i_document, r4.i_ap_cn) AS i_nota,
            COALESCE (tn.d_nota, r1.d_document, r2.d_document, r3.d_document, r5.d_document, r4.d_ap_cn) AS d_nota,
            COALESCE (tn.i_faktur_supplier, r1.i_faktur_supplier, r2.i_faktur_supplier, r3.i_faktur_supplier, r5.i_nota_supplier, 'Kredit Nota') AS i_faktur_supplier,
            CASE
                WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa
                WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa
                WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa
                WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa
                WHEN tapi.table_name = 'tm_ap_cn' THEN r4.v_sisa
            END  AS v_nilai,
            CASE
                WHEN (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb') THEN tn.v_sisa + tapi.v_jumlah
                WHEN tapi.table_name = 'tm_faktur_makloon_barang_jadi' THEN r1.v_sisa + tapi.v_jumlah
                WHEN tapi.table_name = 'tm_faktur_makloon_material' THEN r2.v_sisa + tapi.v_jumlah
                WHEN tapi.table_name = 'tm_faktur_makloon_panel' THEN r3.v_sisa + tapi.v_jumlah
                WHEN tapi.table_name = 'tm_ap_cn' THEN r4.v_sisa + tapi.v_jumlah
                WHEN tapi.table_name = 'tm_faktur_pembelian_barang_jadi' THEN r5.v_sisa + tapi.v_jumlah
            END AS v_nota
            FROM tm_alokasi_dn_item tapi
            INNER JOIN tm_alokasi_dn tap ON tap.i_alokasi = tapi.i_alokasi
            LEFT JOIN tm_notabtb tn ON tn.id = tapi.id_nota AND (tapi.table_name IS NULL OR tapi.table_name = 'tm_notabtb')
            LEFT JOIN tm_faktur_makloon_barang_jadi r1 ON r1.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_barang_jadi'
            LEFT JOIN tm_faktur_makloon_material r2 ON r2.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_material'
            LEFT JOIN tm_faktur_makloon_panel r3 ON r3.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_makloon_panel'
            LEFT JOIN tm_ap_cn r4 ON r4.id = tapi.id_nota AND tapi.table_name = 'tm_ap_cn'
            LEFT JOIN tm_faktur_pembelian_barang_jadi r5 ON r5.id = tapi.id_nota AND tapi.table_name = 'tm_faktur_pembelian_barang_jadi'
            WHERE tapi.i_alokasi = $id
        SQL;

        return $this->db->query($sql);
    }


    public function update_header($id, $d_alokasi)
    {
        $data = [
            'd_alokasi' => $d_alokasi
        ];

        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_dn', $data);
    }


    public function update_header_jumlah_bayar($id, $v_jumlah)
    {
        $data = [
            'v_jumlah' => $v_jumlah
        ];

        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_dn', $data);
    }

    private function change_status_insert_menu_approve($id, $i_menu, $i_level, $username)
    {
        $now = date('Y-m-d');

        $sql = "INSERT INTO tm_menu_approve
                    (i_menu, i_level, i_document, e_approve, d_approve, e_database)
                VALUES
                    ('$i_menu','$i_level','$id','$username','$now','tm_alokasi_dn')";

        $this->db->query($sql, FALSE);
    }

    private function change_status_get_status_approval($id, $i_menu)
    {
        $sql = "SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
            FROM tm_alokasi_dn a
            JOIN tr_menu_approve b on (b.i_menu = '$i_menu')
            WHERE a.i_alokasi = '$id'
            GROUP BY 1,2";

        return $this->db->query($sql, FALSE);
    }

    private function change_status_delete_approval($id, $i_menu, $i_level)
    {
        $sql = "DELETE FROM tm_menu_approve
                WHERE i_menu = '$i_menu' AND i_level = '$i_level' AND i_document = '$id'";

        $this->db->query($sql, FALSE);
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
        $approval = $this->change_status_get_status_approval($id, $this->i_menu)->row();

        $data = [
            'i_status' => $istatus
        ];

        /** change request */
        if ($istatus == '3') {
            if ($approval->i_approve_urutan - 1 != 0) {
                $data = [
                    'i_approve_urutan' => $approval->i_approve_urutan - 1
                ];
            }
            $this->change_status_delete_approval($id, $this->i_menu, $this->i_level);
        }

        /** approve */
        if ($istatus == '6') {
            $data = [
                'i_approve_urutan' => $approval->i_approve_urutan + 1,
            ];

            if ($approval->i_approve_urutan + 1 > $approval->n_urut) {
                $data = [
                    'i_status' => $istatus,
                    'i_approve_urutan' => $approval->i_approve_urutan + 1,
                    'e_approve' => $this->username,
                    'd_approve' => date('Y-m-d'),
                ];

                /** update nota dan voucher */
                // $this->update_action_approve($id);
            }

            $this->change_status_insert_menu_approve($id, $this->i_menu, $this->i_level, $this->username);
        }
        $this->db->where('i_alokasi', $id);
        $this->db->update('tm_alokasi_dn', $data);

        if ($istatus == '5' || $istatus == '4' || $istatus == '9') {
            $this->restore_alokasi($id);
        }
    }

    /*----------  END RUBAH STATUS  ----------*/

    public function get_data_dn($id)
    {
        /* $sql = "SELECT
                a.id id_dn,
                a.i_dn_ap_retur_beli i_dn,
                a.d_dn_ap_retur_beli d_dn,
                a.i_supplier,
                e.id id_supplier,
                e.e_supplier_name,
                a.v_total,
                a.v_sisa,
                a.e_remark
            FROM tm_dn_ap_retur_beli a
            INNER JOIN tr_supplier e ON (a.i_supplier = e.i_supplier AND a.id_company = e.id_company)
            WHERE a.id = '$id'"; */

        $sql = "SELECT
                a.id id_dn,
                a.i_document AS i_dn,
                a.d_document AS d_dn,
                e.i_supplier,
                a.id_supplier,
                e.e_supplier_name,
                a.v_netto AS v_total,
                a.v_sisa,
                a.e_remark
            FROM tm_nota_retur_beli a
            INNER JOIN tr_supplier e ON (a.id_supplier = e.id)
            WHERE a.id = '$id'";

        return $this->db->query($sql, FALSE);
    }

    public function generate_nomor_dokumen($id_bagian, $tanggal)
    {

        $kode = 'ADN';

        $_tanggal = date('Y-m-d', strtotime($tanggal));

        $id_company = $this->session->userdata('id_company');

        $e_periode = date('Y-m', strtotime($_tanggal));
        $where_tanggal = " AND to_char(d_alokasi, 'yyyy-mm') = '$e_periode'";
        $periode = date('ym', strtotime($tanggal));
        $tahun = date('Y', strtotime($tanggal));
        if ($periode >= get_date_cutoff_running_number()) {
            return $this->M_custom->running_number($this->i_menu, $periode, $tahun, $id_bagian);
        }

        $sql = <<<SQL
            SELECT MAX(CAST(SUBSTRING(i_alokasi_id FROM '-([0-9]+)$') AS integer)) AS count
            FROM tm_alokasi_dn a
            WHERE id_bagian = '$id_bagian'
                AND id_company = '$id_company'
                $where_tanggal
                AND i_status <> '5';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;
        $generated = $kode . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function get_nota($search = '', $id_supplier, $id_company)
    {
        $sql = <<<SQL
                SELECT * FROM (
                    SELECT a.id, a.i_nota AS i_document, a.i_faktur_supplier, a.v_total_net v_total_netto , a.v_sisa , 'tm_notabtb' AS table_name
                    FROM tm_notabtb a
                    INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier  AND b.id_company = a.id_company
                    WHERE a.i_status = '6'
                        AND b.id = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_nota ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                        AND a.v_sisa > 0
                    UNION ALL
                    SELECT a.id, a.i_document AS i_document, a.i_nota_supplier AS i_faktur_supplier, a.v_netto AS v_total_netto , a.v_sisa , 'tm_faktur_pembelian_barang_jadi' AS table_name
                    FROM tm_faktur_pembelian_barang_jadi a
                    WHERE a.i_status = '6'
                        AND a.id_supplier = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_document ILIKE '%$search%' OR a.i_nota_supplier ILIKE '%$search%')
                        AND a.v_sisa > 0
                    UNION ALL
                    SELECT a.id, a.i_document, a.i_faktur_supplier, a.v_total_netto , a.v_sisa , 'tm_faktur_makloon_barang_jadi' AS table_name
                    FROM tm_faktur_makloon_barang_jadi a
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    WHERE a.i_status = '6'
                        AND b.id = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                        AND a.v_sisa > 0
                    UNION ALL
                    SELECT a.id, a.i_document, a.i_faktur_supplier, a.v_total_netto , a.v_sisa , 'tm_faktur_makloon_material' AS table_name
                    FROM tm_faktur_makloon_material a
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    WHERE a.i_status = '6'
                        AND b.id = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                        AND a.v_sisa > 0
                    UNION ALL
                    SELECT a.id, a.i_document, a.i_faktur_supplier, a.v_total_netto , a.v_sisa , 'tm_faktur_makloon_panel' AS table_name
                    FROM tm_faktur_makloon_panel a
                    INNER JOIN tr_supplier b ON b.id = a.id_supplier
                    WHERE a.i_status = '6'
                        AND b.id = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_document ILIKE '%$search%' OR a.i_faktur_supplier ILIKE '%$search%')
                        AND a.v_sisa > 0
                    UNION ALL
                    SELECT a.id, a.i_ap_cn, 'Kredit Nota' AS i_faktur_supplier, a.v_total AS v_total_netto , a.v_sisa , 'tm_ap_cn' AS table_name
                    FROM tm_ap_cn a
                    INNER JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND a.id_company = b.id_company
                    WHERE a.i_status = '6'
                        AND b.id = $id_supplier
                        AND a.id_company = $id_company
                        AND (a.i_ap_cn ILIKE '%$search%')
                        AND a.v_sisa > 0
                ) dt
                order by dt.i_document
        SQL;

        return $this->db->query($sql, FALSE);
    }

    public function get_detail_nota($id_nota, $table_name)
    {
        // default ambil data ke tm_notabtb
        $sql = <<<SQL
            SELECT d_nota, v_sisa, 0 v_pph FROM tm_notabtb WHERE id = '$id_nota'
        SQL;


        if ($table_name != 'tm_notabtb' && $table_name != 'tm_ap_cn') {
            $sql = <<<SQL
                SELECT d_document AS d_nota, v_sisa, 0 /* round(v_sisa/tta.n_dpp*b.v_tarif_pph) */ as v_pph
                FROM $table_name a
                JOIN tr_supplier b ON b.id = a.id_supplier
                JOIN tr_tax_amount tta ON (tta.d_start<= a.d_document AND tta.d_finish>=a.d_document)
                WHERE a.id = '$id_nota' and a.v_sisa > 0
            SQL;
        }

        if ($table_name == 'tm_ap_cn') {
            $sql = <<<SQL
                SELECT d_ap_cn AS d_nota, v_sisa, 0 as v_pph
                FROM $table_name a
                JOIN tr_supplier b ON b.i_supplier = a.i_supplier AND a.id_company = b.id_company
                JOIN tr_tax_amount tta ON (a.d_ap_cn BETWEEN tta.d_start AND tta.d_finish)
                WHERE a.id = '$id_nota' and a.v_sisa > 0
            SQL;
        }

        return $this->db->query($sql, FALSE);
    }

    public function get_bagian($id_bagian)
    {
        $sql = <<<SQL
            SELECT * FROM tr_bagian WHERE id = '$id_bagian'
        SQL;

        return $this->db->query($sql);
    }

    public function restore_alokasi($id)
    {
        $all_item = $this->data_detail($id);

        foreach ($all_item->result() as $item) {
            $id_dn   = $item->id_dn;
            $id_nota = $item->id_nota;
            $v_jumlah = $item->v_jumlah;
            $e_remark = $item->e_remark;

            if ($item->table_name == null || $item->table_name == '' || $item->table_name == 'tm_notabtb') {
                /** update sisa faktur pembelian */
                $sql = <<<SQL
                    UPDATE tm_notabtb
                        SET v_sisa = v_sisa + '$v_jumlah',
                        e_remark = '$e_remark',
                        i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '12' ELSE i_status END
                        WHERE id = '$id_nota'
                SQL;
            }elseif ($item->table_name == 'tm_ap_cn') {
                /** update sisa faktur makloon barang jadi */
                $sql = <<<SQL
                    UPDATE $item->table_name SET v_sisa = v_sisa + '$v_jumlah' WHERE id = '$id_nota'
                SQL;
            } else {
                /** update sisa faktur makloon barang jadi / material / panel */
                $table_name = $item->table_name;
                $sql = <<<SQL
                    UPDATE $table_name SET v_sisa = v_sisa + '$v_jumlah',
                        e_remark = '$e_remark',
                        i_status = CASE WHEN (v_sisa - '$v_jumlah') <= 0 THEN '12' ELSE i_status END
                        WHERE id = '$id_nota'
                SQL;
            }
            $this->db->query($sql);

            /** update sisa referensi */
            $id_dn = $item->id_dn;
            $sql = <<<SQL
                UPDATE tm_nota_retur_beli SET v_sisa = v_sisa + $v_jumlah WHERE id = '$id_dn'
            SQL;
            $this->db->query($sql, FALSE);
        }
    }
}
/* End of file Mmaster.php */
