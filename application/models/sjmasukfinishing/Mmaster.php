<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;
use Ozdemir\Datatables\DB\SQLite;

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

        /* $cek = $this->db->query("SELECT i_bagian FROM tm_masuk_makloon_packing a WHERE i_status <> '5' AND id_company = '$this->id_company' $and AND i_bagian IN (
            SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')", FALSE);
        if ($this->i_departement == '1') {
            $bagian = "";
        } else {
            if ($cek->num_rows() > 0) {
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            } else {
                $bagian = "AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username')";
            }
        } */

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query("SELECT
                ROW_NUMBER() OVER() AS NO,
                a.id,
                a.i_document,
                to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                b.e_supplier_name,
                array_agg(distinct(dt.i_document)) AS i_reff,
                a.e_remark,
                e_status_name,
                label_color,
                a.i_status,
                f.i_level,
			    l.e_level_name,
                k.id_closing,
                '$i_menu' AS i_menu,
                '$folder' AS folder,
                '$dfrom' AS dfrom,
                '$dto' AS dto
            FROM
                tm_masuk_makloon_packing a
            INNER JOIN tr_bagian bb ON (bb.i_bagian = a.i_bagian AND a.id_company = bb.id_company)
            INNER JOIN
                tm_masuk_makloon_packing_item ai
                ON (a.id = ai.id_document AND a.id_company = ai.id_company)
            INNER JOIN
                tm_keluar_makloon_packing dt
                ON (dt.id = ai.id_document_reff AND a.id_company = dt.id_company)
            INNER JOIN
                tr_supplier b
                ON (b.id = a.id_supplier AND a.id_company = b.id_company)
            INNER JOIN
                tr_status_document d
                ON (d.i_status = a.i_status)
            INNER JOIN tr_bagian ab ON
                (ab.i_bagian = a.i_bagian AND ab.id_company = $this->id_company AND ab.i_type = '23')
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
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
                a.i_status <> '5'
                AND bb.i_type = '23'
                AND a.id_company = '$this->id_company'
                AND a.i_bagian IN (
                    SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->i_departement' AND id_company = '$this->id_company' AND username = '$this->username'
                )
                $and
            GROUP BY
                a.id,
                a.i_document,
                a.d_document,
                b.e_supplier_name,
                e_status_name,
                label_color,
                a.i_status,
                f.i_level,
			    l.e_level_name,
                k.id_closing
            ORDER BY CASE WHEN a.i_status = '2' THEN 0 ELSE 1 END, a.id DESC
        ", FALSE);

        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
            /* return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>'; */
        });

        $datatables->edit('i_reff', function ($data) {
            return '<span>' . str_replace("}", "", str_replace("{", "", str_replace(",", "<br>", $data['i_reff']))) . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['id']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $i_status = $data['i_status'];
            $i_level  = $data['i_level'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $data     = '';

            if (check_role($i_menu, 2)) {
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }

            if ($id_closing == null) {
                /* if (check_role($i_menu, 3)) { */
                if (check_role($i_menu, 3) && $i_status != '5' && $i_status != '6' && $i_status != '9' && $i_status != '16') {
                    $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                }
                /* } */

                if (check_role($i_menu, 7) && ($i_status == '2' || $i_status == '16')) {
                    if (($i_level == $this->i_level || $this->i_level == 1)) {
                        $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto/\",\"#main\"); return false;'><i class='ti-check-box fa-lg text-primary mr-3'></i></a>";
                    }
                }

                if (check_role($i_menu, 4) && ($i_status != '4' && $i_status != '6' && $i_status != '9' && $i_status != '2' && $i_status != '16')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close fa-lg text-danger'></i></a>";
                }
            }

            return $data;
        });
        $datatables->hide('id');
        $datatables->hide('i_menu');
        $datatables->hide('i_status');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('label_color');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DATA BAGIAN PEMBUAT DOKUMENT  ----------*/

    public function bagian()
    {
        /* $this->db->select('a.id, a.i_bagian, e_bagian_name')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian AND a.id_company = b.id_company', 'inner');
        $this->db->where('a.f_status', 't');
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
        $this->db->select('i_document');
        $this->db->from('tm_masuk_makloon_packing');
        $this->db->where('i_document', $kode);
        $this->db->where('i_bagian', $ibagian);
        $this->db->where('id_company', $this->session->userdata("id_company"));
        $this->db->where_not_in('i_status', '5');
        return $this->db->get();
    }

    public function runningnumber($thbl, $tahun, $ibagian)
    {
        $cek = $this->db->query("
            SELECT
                substring(i_document, 1, 3) AS kode
            FROM tm_masuk_makloon_packing
            WHERE i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY id DESC");
        if ($cek->num_rows() > 0) {
            $kode = $cek->row()->kode;
        } else {
            $kode = 'BBM';
        }
        $query  = $this->db->query("
            SELECT
                max(substring(i_document, 10, 6)) AS max
            FROM
                tm_masuk_makloon_packing
            WHERE to_char (d_document, 'yyyy') >= '$tahun'
            AND i_status <> '5'
            AND i_bagian = '$ibagian'
            AND id_company = '" . $this->session->userdata('id_company') . "'
            AND substring(i_document, 1, 3) = '$kode'
            AND substring(i_document, 5, 2) = substring('$thbl',1,2)
        ", false);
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

    /*----------  BACA PARTNER (SUPPLIER)  ----------*/

    public function partner($cari)
    {
        return $this->db->query("
                                  SELECT
                                      DISTINCT b.id,
                                      b.e_supplier_name
                                  FROM
                                      tr_supplier_makloon a
                                  INNER JOIN tr_supplier b ON
                                      (b.i_supplier = a.i_supplier
                                      AND a.id_company = b.id_company)
                                  INNER JOIN tr_type_makloon c ON
                                      (c.i_type_makloon = a.i_type_makloon
                                      AND a.id_company = c.id_company)
                                  INNER JOIN tm_keluar_makloon_packing d ON
                                      (b.id = d.id_supplier
                                      AND a.id_company = d.id_company)
                                  INNER JOIN tm_keluar_makloon_packing_item e ON
                                      (d.id = e.id_document
                                      AND a.id_company = e.id_company)
                                  WHERE
                                      b.f_status = 't'
                                      AND
                                      d.i_status = '6'
                                      AND e.n_quantity_sisa <> 0
                                      AND (e_supplier_name ILIKE '%$cari%')
                                      AND a.id_company = '" . $this->session->userdata('id_company') . "'
                                  ORDER BY
                                      b.e_supplier_name
                              ", FALSE);
    }

    /*----------  SIMPAN DATA  ----------*/

    public function runningid()
    {
        $this->db->select('max(id) AS id');
        $this->db->from('tm_masuk_makloon_packing');
        return $this->db->get()->row()->id + 1;
    }

    public function simpan($id, $idocument, $ddocument, $ibagian, $ipartner, $idocumentsup, $eremarkh)
    {
        $data = array(
            'id'                  => $id,
            'id_company'          => $this->session->userdata('id_company'),
            'i_document'          => $idocument,
            'd_document'          => $ddocument,
            'i_bagian'            => $ibagian,
            'id_supplier'         => $ipartner,
            'i_document_supplier' => $idocumentsup,
            'e_remark'            => $eremarkh,
            'd_entry'             => current_datetime(),
        );
        $this->db->insert('tm_masuk_makloon_packing', $data);
    }

    public function simpandetail($id, $id_document_reff, $id_product, $nquantity, $eremark, $i_document_om = null, $i_document_sj_kirim = null, $n_quantity_sj_kirim = null)
    {
        $data = array(
            'id_company'        => $this->session->userdata('id_company'),
            'id_document'       => $id,
            'id_document_reff'  => $id_document_reff,
            'id_product'        => $id_product,
            'n_quantity'        => $nquantity,
            'n_quantity_sisa'   => $nquantity,
            'e_remark'          => $eremark,
        );

        if ($i_document_om != null) {
            $data['i_document_om'] = $i_document_om;
        }

        if ($i_document_sj_kirim != null) {
            $data['i_document_sj_kirim'] = $i_document_sj_kirim;
        }

        if ($n_quantity_sj_kirim != null) {
            $data['n_quantity_sj_kirim'] = $n_quantity_sj_kirim;
        }

        $this->db->insert('tm_masuk_makloon_packing_item', $data);
    }

    public function changestatus($id, $istatus)
    {
        /* if ($istatus == '6') {
            // $query = $this->db->query("
            //     SELECT id_document, id_product, n_quantity, id_document_reff
            //     FROM tm_masuk_makloon_qc_item
            //     WHERE id_document = '$id' ", FALSE);
            // if ($query->num_rows()>0) {
            //     foreach ($query->result() as $key) {
            //         $this->db->query("
            //             UPDATE
            //                 tm_keluar_makloonqc_item
            //             SET
            //                 n_sisa = n_sisa - $key->n_quantity
            //             WHERE
            //                 id_document = '$key->id_document_reff'
            //                 AND id_product_base = '$key->id_product'
            //                 AND id_company = '".$this->session->userdata('id_company')."'
            //         ", FALSE);
            //     }
            // }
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
        $this->db->update('tm_masuk_makloon_packing', $data); */
        if ($istatus == '3' || $istatus == '6') {
            $awal = $this->db->query("SELECT b.i_menu, a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut
				from tm_masuk_makloon_packing a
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
                    $query = $this->db->query("SELECT id_document_reff, id_product, n_quantity FROM tm_masuk_makloon_packing_item WHERE id_document = '$id' ");
                    if ($query->num_rows() > 0) {
                        foreach ($query->result() as $key) {
                            $this->updatekeluar($key->id_document_reff, $key->id_product, $key->n_quantity);
                        }
                    }
                    $data = array(
                        'i_status' => $istatus,
                        'i_approve_urutan' => $awal->i_approve_urutan + 1,
                        'e_approve' => $this->username,
                        'd_approve' => date('Y-m-d'),
                    );

                    /** jika termasuk dokumen transfer maka update sisa quantity di OM */
                    if ($this->is_document_transfer($id)) {
                        $this->update_sisa_by_document_om($id, $this->id_company);
                    }
                } else {
                    $data = array(
                        'i_approve_urutan'  => $awal->i_approve_urutan + 1,
                    );
                }
                $now = date('Y-m-d');
                $this->db->query("INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_masuk_makloon_packing');", FALSE);
            }
        } else {
            $data = array(
                'i_status'  => $istatus,
            );
        }
        $this->db->where('id', $id);
        $this->db->update('tm_masuk_makloon_packing', $data);
    }

    /*----------  DATA EDIT HEADER  ----------*/

    public function dataedit($id)
    {
        return $this->db->query("
                                  SELECT
                                     a.id,
                                     a.i_document,
                                     to_char(a.d_document, 'dd-mm-yyyy') AS d_document,
                                     a.i_bagian,
                                     a.id_supplier,
                                     b.e_supplier_name,
                                     a.i_document_supplier,
                                     a.i_status,
                                     a.e_remark,
                                     e.e_bagian_name,
                                     a.e_remark_scan
                                  FROM
                                     tm_masuk_makloon_packing a
                                     INNER JOIN
                                        tr_supplier b
                                        ON (b.id = a.id_supplier AND a.id_company = b.id_company)
                                     INNER JOIN
                                        tr_status_document d
                                        ON (d.i_status = a.i_status)
                                     INNER JOIN
                                        tr_bagian e
                                        ON (e.i_bagian = a.i_bagian
                                        AND a.id_company = e.id_company)
                                  WHERE
                                     a.id = '$id'
                                ", FALSE);
    }

    /*----------  DATA EDIT DETAIL  ----------*/

    public function dataeditdetail($id)
    {
        return $this->db->query("
                                    SELECT
                                       a.id,
                                       b.id_document_reff,
                                       k.i_document,
                                       b.id_product,
                                       c.i_product_base,
                                       c.e_product_basename,
                                       d.e_color_name,
                                       ki.n_quantity as keluarfull,
                                       ki.n_quantity_sisa as keluar,
                                       COALESCE(b.n_quantity, 0) as masuk,
                                       b.e_remark,
                                       s.e_remark AS e_size_remark,
                                       COALESCE(b.i_document_om, '') AS i_document_om,
                                       COALESCE(b.i_document_sj_kirim, '') AS i_document_sj_kirim,
                                       COALESCE(b.n_quantity_sj_kirim, 0) AS n_quantity_sj_kirim
                                    FROM
                                       tm_masuk_makloon_packing a
                                       INNER JOIN
                                          tm_masuk_makloon_packing_item b
                                          ON (a.id = b.id_document
                                          AND a.id_company = b.id_company)
                                       INNER JOIN
                                          tm_keluar_makloon_packing k
                                          ON (k.id = b.id_document_reff
                                          AND a.id_company = k.id_company)
                                       INNER JOIN
                                          tm_keluar_makloon_packing_item ki
                                          ON (k.id = ki.id_document
                                          AND b.id_product = ki.id_product_base
                                          AND a.id_company = ki.id_company)
                                       inner join
                                          tr_product_base c
                                          on (b.id_product = c.id
                                          AND a.id_company = c.id_company)
                                       INNER JOIN
                                          tr_color d
                                          ON (c.i_color = d.i_color
                                          AND c.id_company = d.id_company)
                                        LEFT JOIN tr_size s ON s.id=c.id_size
                                    WHERE
                                       a.id = '$id'
                                    ORDER BY
                                       b.i_document_om, i_product_base
                                ", FALSE);
    }

    public function datareferensi($id = null)
    {
        return $this->db->query("SELECT
                DISTINCT id_document_reff id,
                b.i_document
            FROM
                tm_masuk_makloon_packing_item a
            INNER JOIN tm_keluar_makloon_packing b ON
                b.id = a.id_document_reff
            WHERE
                a.id_document = '$id'");
    }

    public function update($id, $idocument, $ddocument, $ibagian, $ipartner, $idocumentsup, $eremarkh)
    {
        $idcompany = $this->session->userdata('id_company');
        $data = array(
            'i_document'          => $idocument,
            'd_document'          => $ddocument,
            'i_bagian'            => $ibagian,
            'id_supplier'         => $ipartner,
            'i_document_supplier' => $idocumentsup,
            'e_remark'            => $eremarkh,
            'd_update'            => current_datetime(),
        );
        $this->db->where('id', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->update('tm_masuk_makloon_packing', $data);
    }

    /*----------  DELETE DETAIL BEFORE INSERT (ON UPDATE)  ----------*/

    public function delete($id)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->where('id_document', $id);
        $this->db->where('id_company', $idcompany);
        $this->db->delete('tm_masuk_makloon_packing_item');
    }


    public function referensieks($cari, $partner)
    {
        $cari = str_replace("'", "", $cari);
        return $this->db->query("
                                  SELECT DISTINCT
                                     a.i_document,
                                     a.id,
                                     to_char(d_document, 'dd-mm-yyyy') as d_document
                                  FROM
                                     tm_keluar_makloon_packing a
                                     INNER JOIN
                                        tm_keluar_makloon_packing_item b
                                        ON (a.id = b.id_document AND a.id_company = b.id_company)
                                     INNER JOIN
                                        tr_product_base c
                                        on (b.id_product_base = c.id AND b.id_company = c.id_company)
                                     INNER JOIN
                                        tr_color d
                                        ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                                    INNER JOIN
                                        tr_bagian ab
                                        ON (ab.i_bagian = a.i_bagian AND ab.id_company = $this->id_company AND ab.i_type = '23')
                                  WHERE
                                     a.i_status = '6'
                                     AND COALESCE(b.n_quantity_sisa, 0) > 0
                                     AND a.id_supplier = '$partner'
                                     AND
                                     (
                                        TRIM(a.i_document) ILIKE '$cari%'
                                     )
                                ", FALSE);
    }

    public function getdetailrefeks($id)
    {
        $in_str = "'" . implode("', '", $id) . "'";
        $and   = "AND a.id IN (" . $in_str . ")";
        return $this->db->query("
                                  SELECT
                                     a.i_document,
                                     a.id,
                                     b.id_product_base,
                                     c.i_product_base,
                                     c.e_product_basename,
                                     d.e_color_name,
                                     b.n_quantity,
                                     b.n_quantity_sisa,
                                     s.e_remark AS e_size_remark,
                                     m.i_document AS i_document_om
                                  FROM
                                     tm_keluar_makloon_packing a
                                     INNER JOIN
                                        tm_keluar_makloon_packing_item b
                                        ON (a.id = b.id_document AND a.id_company = b.id_company)
                                     INNER JOIN
                                        tr_product_base c
                                        ON (b.id_product_base = c.id AND b.id_company = c.id_company)
                                     INNER JOIN
                                        tr_color d
                                        ON (c.i_color = d.i_color AND c.id_company = d.id_company)
                                    LEFT JOIN tr_size s ON s.id = c.id_size
                                    LEFT JOIN tm_order_makloon_barang_jadi m ON m.id_document_ref = a.id AND m.table_name = 'tm_keluar_makloon_packing'
                                  WHERE
                                     COALESCE (b.n_quantity_sisa, 0) > 0  $and
                                  ORDER BY
                                     a.i_document,
                                     c.e_product_basename ASC
                                ", FALSE);
    }

    public function updatekeluar($id_document_reff, $id_product, $nquantity)
    {
        $idcompany = $this->session->userdata('id_company');
        $this->db->query("
                          UPDATE
                            tm_keluar_makloon_packing_item
                          SET
                            n_quantity_sisa = n_quantity_sisa - $nquantity
                          WHERE
                            id_document = '$id_document_reff'
                            AND  id_product_base = '$id_product'
                            AND id_company = '$idcompany'
                        ", FALSE);
    }

    public function running_number($tgl, $i_bagian)
    {
        $tanggal = date('Y-m-d', strtotime($tgl));
        $periode = date('ym', strtotime($tanggal));

        /** tentukan prefix berdasarkan bagian yang dituju */
        // $kode = 'SJ';

        /** update 20250714 penerimaan yang berkaitan dengan Order Makloon menggunakan kode BTM */
        $kode = "BTM";

        $sql = <<<SQL
                WITH CTE AS (
                    SELECT i_type FROM tr_bagian WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
                )
                SELECT MAX(CAST(SUBSTRING(i_document FROM '-([0-9]+)$') AS integer)) AS count
                FROM tm_masuk_makloon_packing a
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                    WHERE b.i_type = (SELECT i_type FROM CTE)
                    AND a.id_company = $this->id_company
                    AND to_char(d_document, 'yymm') = '$periode'
                    AND i_status <> '5'
                    AND i_document LIKE '%$kode%';
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->count;
        $count = intval($result) + 1;

        /** kode lokasi */
        // $kode_lokasi = $this->session->userdata('short');
        $sql = <<<SQL
            SELECT b.e_kode_lokasi
            FROM tr_bagian a
            INNER JOIN tr_type b ON b.i_type = a.i_type
            WHERE i_bagian = '$i_bagian' AND id_company = $this->id_company
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $kode_lokasi = $query->row()->e_kode_lokasi;
        } else {
            $kode_lokasi = '000';
        }

        $generated = $kode . '-' . $kode_lokasi . '-' . $periode . '-' . sprintf('%06d', $count);

        return $generated;
    }

    public function data_referensi($id_company, $dfrom, $dto, $i_menu)
    {
        // $sql_joined = null;
        // $query = $this->db->get_where("produksi.tr_link_db", ['f_status' => 'true', 'id_company_tujuan' => $id_company]);

        // if ($query->num_rows() > 0) {
        //     $all_sql = [];
        //     foreach ($query->result() as $key) {
        //         $sql = <<<SQL
        //             SELECT *
        //             FROM produksi.dblink(
        //                 'host=$key->url_db port=$key->db_port user=$key->user_postgre password=$key->password_postgre dbname=$key->db_name',
        //                 $$
        //                 select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , LEFT(c.i_product_supplier,7) as i_product, replace(b.e_product_name, 'JASA PENGISIAN ', '') as e_product_name,
        //                 replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
        //                 from tm_sj a
        //                 inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
        //                 LEFT JOIN tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
        //                 LEFT JOIN tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true)
        //                 LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
        //                 WHERE a.d_sj BETWEEN '$dfrom' AND '$dto'
        //                     AND a.i_sj_type = '02' and a.i_customer_id = '$key->id_company_from'
        //                     AND a.i_company = '$key->id_company_unity'
        //                     AND (b.i_product like '%PE' OR b.i_product like '%PD')
        //                     AND a.f_sj_cancel = FALSE AND b.n_deliver > 0
        //                     AND e.i_spb_po IS NOT NULL
        //                 ORDER by a.d_sj DESC, n_item_no asc
        //                 $$
        //             ) AS get_data (
        //                 i_company int,
        //                 i_store varchar(10),
        //                 i_customer_id int,
        //                 i_sj varchar(50),
        //                 d_sj date,
        //                 i_product varchar(50),
        //                 e_product_name text,
        //                 e_product_motifname varchar(30),
        //                 d_sj_entry timestamp,
        //                 n_deliver NUMERIC,
        //                 n_item_no int,
        //                 i_spb_po varchar
        //             )
        //         SQL;

        //         $all_sql[] = $sql;
        //     }

        //     $sql_joined = join(" UNION ALL ", $all_sql);
        // }

        // if ($sql_joined == null) {
        //     return null;
        // }

        $link_db = null;
        $sql = <<<SQL
            SELECT
                url_db, db_port, user_postgre, password_postgre, db_name,
                string_agg(DISTINCT id_company_unity::text, ',') AS id_company_unity,
                string_agg(DISTINCT id_company_from::text, ',') AS id_company_from
            FROM "produksi"."tr_link_db" WHERE "f_status" = 'true'
                AND "id_company_tujuan" = $id_company
                AND db_name = '$this->DB_UNITY'
            GROUP BY 1,2,3,4,5
        SQL;
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {
            $link_db = $query->row();
        }

        if ($link_db == null) {
            return null;
        }

        $sql_joined = <<<SQL
                SELECT *
                FROM produksi.dblink(
                    'host=$link_db->url_db port=$link_db->db_port user=$link_db->user_postgre password=$link_db->password_postgre dbname=$link_db->db_name',
                    $$
                    select a.i_company, a.i_store, a.i_customer_id, a.i_sj, a.d_sj , LEFT(c.i_product_supplier,7) as i_product, replace(b.e_product_name, 'JASA PENGISIAN ', '') as e_product_name,
                    replace(d.e_product_motifname, 'STD', 'TIDAK ADA') AS e_product_motifname, s.e_size_name, a.d_sj_entry, b.n_deliver, b.n_item_no, e.i_spb_po
                    from tm_sj a
                    inner join tm_sj_item b on (a.i_sj = b.i_sj and a.i_store = b.i_store and a.i_company = b.i_company)
                    LEFT JOIN tr_product_company c on (b.i_product = c.i_product and b.i_company = c.i_company)
                    LEFT JOIN tr_product_motif d on (c.i_product = d.i_product and b.i_product_motif = d.i_product_motif and d.f_product_motifaktif = true and d.i_size = b.i_size)
                    LEFT JOIN tr_size s ON (s.i_size = d.i_size)
                    LEFT JOIN tm_sj e ON e.i_sj = a.i_spb AND e.i_company = a.i_company
                    WHERE a.d_sj BETWEEN '$dfrom' AND '$dto'
                        AND a.i_sj_type = '02'
                        AND a.i_customer_id IN ($link_db->id_company_from)
                        AND a.i_company IN ($link_db->id_company_unity)
                        AND (b.i_product like '%PE' OR b.i_product like '%PD' OR b.i_product LIKE '%PK' OR b.i_product like '%BR' OR b.i_product LIKE '%PT' OR b.i_product LIKE '%MLK01' OR b.i_product LIKE '%LK')
                        AND a.f_sj_cancel = FALSE AND b.n_deliver > 0
                        AND e.i_spb_po IS NOT NULL
                    ORDER by a.d_sj DESC, n_item_no asc
                    $$
                ) AS get_data (
                    i_company int,
                    i_store varchar(10),
                    i_customer_id int,
                    i_sj varchar(50),
                    d_sj date,
                    i_product varchar(50),
                    e_product_name text,
                    e_product_motifname varchar(30),
                    e_size_name varchar(30),
                    d_sj_entry timestamp,
                    n_deliver NUMERIC,
                    n_item_no int,
                    i_spb_po varchar
                )
        SQL;

        $sql = <<<SQL
            WITH CTE AS ($sql_joined),
                CTB AS (
                SELECT a.*,
                    c.i_document, d.e_supplier_name, b.id AS id_om, c.id AS id_document_ref,
                    c.i_document AS i_document_ref, c.id_supplier,
                    cc.id_product_base,
                    e.i_product_base AS i_product_erp,
                    e.e_product_basename AS e_product_name_erp,
                    f.e_color_name /* g.e_size_name */
                FROM CTE a
                INNER JOIN tm_order_makloon_barang_jadi b ON b.i_document = a.i_spb_po AND b.table_name = 'tm_keluar_makloon_packing'
                INNER JOIN tm_order_makloon_barang_jadi_item bb ON bb.id_document = b.id
                INNER JOIN tm_keluar_makloon_packing c ON c.id = b.id_document_ref AND c.id_company = b.id_company
                INNER JOIN tm_keluar_makloon_packing_item cc ON cc.id_document = c.id AND cc.id_product_base = bb.id_product_base
                INNER JOIN tr_supplier d ON d.id = c.id_supplier
                INNER JOIN tr_product_base e ON e.id = cc.id_product_base AND trim(e.i_product_base) = trim(a.i_product)
                INNER JOIN tr_color f ON f.i_color = e.i_color AND f.id_company = e.id_company AND trim(f.e_color_name) = trim(a.e_product_motifname)
                INNER JOIN tr_size g ON g.id = e.id_size AND upper(trim(g.e_size_name)) = upper(trim(a.e_size_name))
                LEFT JOIN (
                            SELECT a.id, a.i_document_sj_kirim, a.i_document_om, a.id_product, b.i_status
                            FROM tm_masuk_makloon_packing_item a
                            INNER JOIN tm_masuk_makloon_packing b ON b.id = a.id_document
                            WHERE b.i_status NOT IN ('5', '9')
                            AND b.id_company = $this->id_company
                            ORDER BY 1 DESC
                ) h ON h.i_document_sj_kirim = a.i_sj AND h.i_document_om = a.i_spb_po AND h.id_product = bb.id_product_base
                WHERE b.i_status = '6'
                    AND b.id_company = $this->id_company
                    AND bb.n_quantity_sisa > 0 /** cek masih ada sisa OM */
                    AND h.id IS NULL /** cek dokumen sudah diterima */
            ), spj_filtered AS (
                SELECT a.id, i_document, i_referensi_om, id_referensi_makloon
                FROM tm_spj a
                INNER JOIN tr_customer b ON (b.id = a.id_customer)
                WHERE a.i_status = '6' AND b.id_company_customer = $this->id_company  AND i_referensi_om ILIKE '%WIP%'   -- 🔥 filter awal
            ),
            packing_filtered AS (
                SELECT a.i_document_sj_kirim, a.i_document_om, a.id_product
                FROM tm_masuk_makloon_packing_item a
                JOIN tm_masuk_makloon_packing b ON b.id = a.id_document
                WHERE b.i_status NOT IN ('5','9')
                AND b.id_company = $this->id_company
            ), CTC AS (
                SELECT
                    i_company, i_store, i_customer_id, i_sj, d_sj,
                    i_product, e_product_name, e_product_motifname,
                    d_sj_entry, n_deliver, n_item_no,
                    i_spb_po, i_document, e_supplier_name,
                    id_om, id_document_ref, i_document_ref,
                    id_supplier, id_product_base, i_product_erp, e_product_name_erp, e_color_name, e_size_name
                FROM CTB
                UNION ALL
                /*SELECT
                    a.id_company AS i_company, NULL AS i_store, NULL AS i_customer_id, a.i_document AS i_sj, a.d_document AS d_sj,
                    aa.i_product_jasa AS i_product, aa.e_product_jasa_name AS  e_product_name, e.e_color_name AS e_product_motifname,
                    a.d_entry AS d_sj_entry, aa.n_quantity AS n_deliver, aa.id AS n_item_no,
                    c.i_referensi_om AS i_spb_po, c.i_document, bd.e_supplier_name,
                    c.id_referensi_makloon AS id_om, cc.id_document_ref, cc.i_document_sj,
                    bd.id AS id_supplier, aa.id_product AS id_product_base, d.i_product_base AS i_product_erp, d.e_product_basename AS e_product_name_erp, e.e_color_name, f.e_size_name
                FROM tm_sj a
                INNER JOIN tm_sj_item aa ON aa.id_document = a.id AND a.f_jasa = 't' AND a.e_table_name = 'tm_spj'
                /* INNER JOIN tr_bagian b ON b.id = a.id_bagian_realisasi */
                INNER JOIN tr_bagian b ON b.i_bagian = a.i_bagian AND b.id_company = a.id_company
                INNER JOIN public.company bb ON bb.id = b.id_company
                INNER JOIN tr_supplier bd ON bd.id_company = $this->id_company AND bd.id_company_erp = a.id_company
                INNER JOIN tm_spj c ON c.id = a.id_document_reff AND a.e_table_name = 'tm_spj'
                INNER JOIN tm_order_makloon_barang_jadi cc ON cc.id = c.id_referensi_makloon
                INNER JOIN tm_order_makloon_barang_jadi_item dd on dd.id_document = cc.id and dd.id_product_base = aa.id_product
                INNER JOIN tr_product_base d ON d.id = aa.id_product AND aa.e_table_name = 'tr_product_base'
                INNER JOIN tr_color e ON e.i_color = d.i_color AND e.id_company = d.id_company
                INNER JOIN tr_size f ON f.id = d.id_size
                INNER JOIN tr_customer g ON g.id = a.id_customer AND g.id_company_customer = $this->id_company
                LEFT JOIN (
                    SELECT a.id, a.i_document_sj_kirim, a.i_document_om, a.id_product, b.i_status
                    FROM tm_masuk_makloon_packing_item a
                    INNER JOIN tm_masuk_makloon_packing b ON b.id = a.id_document
                    WHERE b.i_status NOT IN ('5', '9')
                    AND b.id_company = $this->id_company
                    ORDER BY 1 DESC
                ) h ON h.i_document_sj_kirim = a.i_document AND h.i_document_om = c.i_referensi_om AND h.id_product = d.id
                WHERE a.i_status = '6'
                    AND (
                            (aa.i_product_jasa LIKE '%PE' OR aa.i_product_jasa LIKE '%PD' OR aa.i_product_jasa LIKE '%PK' OR aa.i_product_jasa LIKE '%PT' OR aa.i_product_jasa LIKE '%BR')
                            AND (c.i_referensi_om ILIKE '%WIP%')
                        )
                    AND dd.n_quantity_sisa > 0 /** cek masih ada sisa OM */
                    AND h.id IS NULL*/ /** cek dokumen sudah diterima */
                SELECT
                    a.id_company AS i_company,
                    NULL AS i_store,
                    NULL AS i_customer_id,
                    a.i_document AS i_sj,
                    a.d_document AS d_sj,
                    aa.i_product_jasa AS i_product,
                    aa.e_product_jasa_name AS e_product_name,
                    e.e_color_name AS e_product_motifname,
                    a.d_entry AS d_sj_entry,
                    aa.n_quantity AS n_deliver,
                    aa.id AS n_item_no,
                    c.i_referensi_om AS i_spb_po,
                    c.i_document,
                    bd.e_supplier_name,
                    c.id_referensi_makloon AS id_om,
                    cc.id_document_ref,
                    cc.i_document_sj,
                    bd.id AS id_supplier,
                    aa.id_product AS id_product_base,
                    d.i_product_base AS i_product_erp,
                    d.e_product_basename AS e_product_name_erp,
                    e.e_color_name,
                    f.e_size_name
                --	*
                FROM tm_sj a
                JOIN tm_sj_item aa
                    ON aa.id_document = a.id
                AND a.f_jasa = 't'
                AND a.e_table_name = 'tm_spj'
                JOIN spj_filtered c   -- 🔥 sudah difilter
                    ON c.id = a.id_document_reff
                JOIN tm_order_makloon_barang_jadi cc
                    ON cc.id = c.id_referensi_makloon
                JOIN tm_order_makloon_barang_jadi_item dd
                    ON dd.id_document = cc.id
                AND dd.id_product_base = aa.id_product
                AND dd.n_quantity_sisa > 0   -- 🔥 push filter ke join
                JOIN tr_product_base d
                    ON d.id = aa.id_product
                AND aa.e_table_name = 'tr_product_base'
                JOIN tr_color e
                    ON e.i_color = d.i_color
                AND e.id_company = d.id_company
                JOIN tr_size f
                    ON f.id = d.id_size
                JOIN tr_bagian b
                    ON b.i_bagian = a.i_bagian
                AND b.id_company = a.id_company
                JOIN company bb
                    ON bb.id = b.id_company
                JOIN tr_supplier bd
                    ON bd.id_company = $this->id_company
                AND bd.id_company_erp = a.id_company
                JOIN tr_customer g
                    ON g.id = a.id_customer
                AND g.id_company_customer = $this->id_company
                -- 🔥 GANTI LEFT JOIN jadi NOT EXISTS (lebih cepat)
                WHERE a.i_status = '6'
                AND aa.i_product_jasa SIMILAR TO '%(PE|PD|PK|PT|BR|LK)'  -- 🔥 replace OR
                AND NOT EXISTS (
                    SELECT 1
                    FROM packing_filtered h
                    WHERE h.i_document_sj_kirim = a.i_document
                    AND h.i_document_om = c.i_referensi_om
                    AND h.id_product = d.id
                )
                ORDER BY 1 DESC
            )
            SELECT
                ROW_NUMBER() OVER() AS no, i_sj, d_sj, i_spb_po, i_document, e_supplier_name, id_om, id_document_ref,
                i_document_ref, id_supplier, json_agg(a) AS data_json
            FROM CTC a
            GROUP BY 2,3,4,5,6,7,8,9,10
        SQL;

        // var_dump($sql); die();

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query($sql);

        $datatables->add('action', function ($data) use ($dfrom, $dto) {
            $no = $data['no'];
            $id_supplier = $data['id_supplier'];
            $id_document_ref = $data['id_document_ref'];
            $i_document_ref = $data['i_document_ref'];
            $json = $data['data_json'];
            $json_value = htmlspecialchars($json, ENT_QUOTES, 'UTF-8');
            $action = <<<HTML
                <label class="custom-control custom-checkbox">
                        <input type="checkbox" id="chk_$no" name="items[$no][chk]" class="custom-control-input">
                        <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                        <input type="hidden" id="dfrom_$no" name="items[$no][dfrom]" value="$dfrom">
                        <input type="hidden" id="dto_$no" name="items[$no][dto]" value="$dto">
                        <input type="hidden" id="id_supplier_$no" name="items[$no][id_supplier]" value="$id_supplier">
                        <input type="hidden" id="id_document_ref_$no" name="items[$no][id_document_ref]" value="$id_document_ref">
                        <input type="hidden" id="i_document_ref_$no" name="items[$no][i_document_ref]" value="$i_document_ref">
                        <input type="hidden" id="data_json_$no" name="items[$no][data_json]" value='$json_value'>
                </label>
            HTML;
            return $action;
        });

        $datatables->hide('id_om');
        $datatables->hide('id_document_ref');
        $datatables->hide('i_document_ref');
        $datatables->hide('id_supplier');
        $datatables->hide('data_json');
        return $datatables->generate();
    }


    public function get_supplier($id)
    {
        $sql = "SELECT * FROM tr_supplier WHERE id = $id";
        return $this->db->query($sql);
    }

    public function is_document_transfer($id)
    {
        $sql = <<<SQL
                SELECT count(DISTINCT i_document_om) AS count
                FROM tm_masuk_makloon_packing_item WHERE id_document = $id;
        SQL;

        $query = $this->db->query($sql);

        return (int) @$query->row()->count >= 1;
    }

    public function update_sisa_by_document_om($id, $id_company)
    {
        /** cek dokumen OM */
        $sql = <<<SQL
            SELECT c.id, a.id_company, a.i_document_om, a.id_product, c.n_quantity_sisa,  a.n_quantity
            FROM tm_masuk_makloon_packing_item a
            INNER JOIN tm_order_makloon_barang_jadi b ON b.i_document = a.i_document_om AND b.id_company = a.id_company AND b.table_name = 'tm_keluar_makloon_packing'
            INNER JOIN tm_order_makloon_barang_jadi_item c ON c.id_document = b.id AND c.id_product_base = a.id_product
            WHERE a.id_document = $id AND b.i_status = '6';
        SQL;
        $query = $this->db->query($sql);

        if ($query->num_rows() >= 1) {
            foreach ($query->result() as $row) {
                if ($row->i_document_om != '') {
                    if (
                        ((int) $row->n_quantity_sisa - (int) $row->n_quantity) < 0
                    ) {
                        // break the process
                        $data = [
                            'error' => [
                                'message' => 'Sisa OM kurang dari quantity pemenuhan (Minus)!'
                            ]
                        ];
                        echo json_encode($data);
                        die();
                    }
                }
            }

            foreach ($query->result() as $row) {
                if ($row->i_document_om != '') {
                    $sql = <<<SQL
                        UPDATE tm_order_makloon_barang_jadi_item SET n_quantity_sisa = n_quantity_sisa - $row->n_quantity WHERE id = $row->id;
                    SQL;
                    $this->db->query($sql);
                }
            }
        }
    }
}
/* End of file Mmaster.php */
