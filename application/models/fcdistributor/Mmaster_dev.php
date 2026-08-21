<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
	public $CLASS_PRODUCT_REGULER = 1;
	public $CLASS_PRODUCT_NEW = 2;
	public $CLASS_PRODUCT_STP = 3;

	public $LIST_KATEGORI_PRODUKSI = [
		1 => 'Reguler',
		2 => 'New',
		3 => 'STP'
	];

	function data($i_menu, $folder, $dfrom, $dto)
	{
		$id_company = $this->session->userdata('id_company');
		// $cek = $this->db->query("
		//     SELECT
		//         i_bagian
		//     FROM
		//         tm_forecast_distributor
		//     WHERE
		//         i_status <> '5'
		//         and to_date(periode,'YYYYmm') between to_date('$dfrom','01-mm-yyyy') and to_date('$dto','01-mm-yyyy') and  id_company = '$id_company'
		//         AND i_bagian IN (
		//             SELECT
		//                 i_bagian
		//             FROM
		//                 tr_departement_cover
		//             WHERE
		//                 i_departement = '" . $this->session->userdata('i_departement') . "'
		//                 /*AND i_level = '" . $this->session->userdata('i_level') . "'*/
		//                 AND username = '" . $this->session->userdata('username') . "'
		//                 AND id_company = '$id_company')

		// ", FALSE);
		// if ($this->session->userdata('i_departement') == '1') {
		// 	$bagian = "";
		// } else {
		// 	if ($cek->num_rows() > 0) {
		// 		$i_bagian = $cek->row()->i_bagian;
		// 		$bagian = "AND a.i_bagian = '$i_bagian' ";
		// 	} else {
		// 		$bagian = "AND a.i_bagian IN (SELECT
		//                 i_bagian
		//             FROM
		//                 tr_departement_cover
		//             WHERE
		//                 i_departement = '" . $this->session->userdata('i_departement') . "'
		//                 /*AND i_level = '" . $this->session->userdata('i_level') . "'*/
		//                 AND username = '" . $this->session->userdata('username') . "'
		//                 AND id_company = '$id_company')";
		// 	}
		// }

		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query(
			"WITH cte AS (
				SELECT 0 AS NO, 
				a.id, a.id_customer, c.e_bagian_name, b.e_customer_name, bulan(to_date(a.periode, 'YYYYmm')) || ' ' || substring(a.periode,1,4) as periode, a.i_kategori_produksi, cl.e_class_group, a.f_over_budget,
				substring(a.periode,1,4) as tahun, substring(a.periode,5,6) as bulan,a.i_status, e_status_name, label_color,  a.i_bagian, '$i_menu' as i_menu, '$folder' as folder, '$dfrom' AS dfrom, '$dto' AS dto, e.i_level, l.e_level_name, to_char(a.d_entry, 'YYYY-MM-DD HH24:MI:SS') AS d_entry, to_char(a.d_update, 'YYYY-MM-DD HH24:MI:SS') AS d_update
				from
				tm_forecast_distributor a
				inner join tr_customer b on (a.id_customer = b.id)
				inner join tr_bagian c on (a.i_bagian = c.i_bagian and a.id_company = c.id_company)
				inner join tr_status_document d on (a.i_status = d.i_status)
				left join tr_menu_approve e on (a.i_approve_urutan = e.n_urut and e.i_menu = '$i_menu')
				left join public.tr_level l on (e.i_level = l.i_level)
				LEFT JOIN (
					SELECT DISTINCT i_class_group, e_class_group FROM tr_class_product a WHERE a.f_status = 't' ORDER BY 2 ASC
				) cl on (cl.i_class_group = a.i_kategori_produksi)
				where to_date(a.periode,'YYYYmm') between to_date('$dfrom','01-mm-yyyy') and to_date('$dto','01-mm-yyyy') and a.i_status <> '5' and a.id_company = '$id_company' 
				AND a.i_bagian IN (SELECT
					i_bagian
				FROM
					tr_departement_cover
				WHERE
					i_departement = '" . $this->session->userdata('i_departement') . "'
					AND i_level = '" . $this->session->userdata('i_level') . "'
					AND username = '" . $this->session->userdata('username') . "'
					AND id_company = '$id_company')
			)
			select NO, id, id_customer, e_bagian_name, e_customer_name, periode, f_over_budget, i_kategori_produksi, e_class_group, tahun, bulan, coalesce(total, 0) as total, d_entry, d_update, i_status, e_status_name, label_color, i_bagian, i_menu, folder, dfrom, dto, i_level, e_level_name from cte
			left join (
				select id_forecast, sum(n_quantity) as total from tm_forecast_distributor_item where id_company = '$id_company' and id_forecast in (select id from cte) group by 1
			) a on (cte.id = a.id_forecast)
			order by CASE WHEN i_status = '2' THEN 0 ELSE 1 END, d_entry desc, d_update desc NULLS LAST, a.total desc NULLS LAST
        ", FALSE);

		$datatables->edit('e_status_name', function ($data) {
			$i_status = $data['i_status'];
			if ($i_status == '2') {
				$data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
			}
			return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
		});

		$datatables->edit('d_entry', function ($data) {
			if ($data['d_entry'] != null) {
				return date('Y-m-d H:i', strtotime($data['d_entry']));
			}

			return '';
		});

		$datatables->edit('d_update', function ($data) {
			if ($data['d_update'] != null) {
				return date('Y-m-d H:i', strtotime($data['d_update']));
			}

			return '';
		});

		// $datatables->edit('i_reff', function ($data) {
		//     return '<span>'.str_replace("}", "", str_replace("{", "", str_replace(",", "<br>", $data['i_reff']))).'</span>';
		// });

		/* $datatables->edit('i_kategori_produksi', function ($data) {
			if ((int) $data['i_kategori_produksi'] > 0) {
				$text = $this->LIST_KATEGORI_PRODUKSI[(int) $data['i_kategori_produksi']];
				return ucwords($text);
			}

			return '';
		}); */

		/* $datatables->edit('f_over_budget', function ($data) {
		    return $data['f_over_budget'] == 't' ? 'Ya' : 'Tidak';
		}); */

		$datatables->edit('f_over_budget', function ($data) {
            $f_over_budget = $data['f_over_budget'];
            if ($f_over_budget == 'f') {
                $label_color = 'success';
                $label_name = 'Budget';
            } else {
				$label_color = 'red';
                $label_name = 'Over Budget';
            }
            return '<span class="label label-' . $label_color . ' label-rouded">' . $label_name . '</span>';
        });

		$datatables->add('action', function ($data) {
			$id       = $data['id'];
			$i_menu   = $data['i_menu'];
			$folder   = $data['folder'];
			$dfrom    = $data['dfrom'];
			$dto      = $data['dto'];
			$i_status = $data['i_status'];
			$i_bagian     = $data['i_bagian'];
			$id_customer  = $data['id_customer'];
			$tahun        = $data['tahun'];
			$bulan        = $data['bulan'];
			$periode = "$tahun-$bulan";
			$i_level      = $data['i_level'];
			$i_kategori_produksi = $data['i_kategori_produksi'];
			$data     = '';

			if (check_role($i_menu, 2)) {
				$data     .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$i_bagian/$id_customer/$periode/$dfrom/$dto/$id/$i_kategori_produksi\",\"#main\"); return false;'><i class='ti-eye text-success mr-3'></i></a>";
			}

			if (check_role($i_menu, 3) /*&& ($tahun . $bulan) > date('Ym')*/) {
				if (($i_status == '1' || $i_status == '2' || $i_status == '3' || $i_status == '7')) {
					$data         .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$i_bagian/$id_customer/$periode/$dfrom/$dto/$id/$i_kategori_produksi\",\"#main\"); return false;'><i class='ti-pencil-alt mr-3'></i></a>";
				}
			}

			if (check_role($i_menu, 2)) {
				$data .= "<a href=\"" . base_url($folder . '/cform/export_data/' . $i_bagian . '/' . $id_customer . '/' . $periode . '/' . $dfrom . '/' . $dto . '/' . $id) . "\" title='Export'><i class='ti-download text-success'></i></a>&nbsp;&nbsp;";
			}

			if (check_role($i_menu, 7) && $i_status == '2') {
				if (($i_level == $this->i_level || $this->i_level == 1)) {
					$data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$i_bagian/$id_customer/$periode/$dfrom/$dto/$id/$i_kategori_produksi\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3'></i></a>";
				}
			}

			if (check_role($i_menu, 4) && ($i_status == '1')) {
				$data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",\"$i_kategori_produksi\"); return false;'><i class='ti-close text-danger'></i></a>";
			}

			return $data;
		});
		$datatables->hide('id');
		$datatables->hide('i_menu');
		$datatables->hide('folder');
		$datatables->hide('dfrom');
		$datatables->hide('dto');
		$datatables->hide('id_customer');
		$datatables->hide('i_bagian');
		$datatables->hide('tahun');
		$datatables->hide('bulan');
		$datatables->hide('i_status');
		$datatables->hide('label_color');
		$datatables->hide('i_level');
		$datatables->hide('e_level_name');
		$datatables->hide('i_kategori_produksi');
		return $datatables->generate();
	}

	function datafcoptransfer($i_menu, $folder, $dfrom, $dto, $fwarna)
    {
        if ($dfrom != '' && $dto != '') {
            $dfrom = date('Y-m-d', strtotime($dfrom));
            $dto   = date('Y-m-d', strtotime($dto));
            $where = "and a.d_document BETWEEN '$dfrom' AND '$dto'";
        } else {
            $where = "";
        }

        $where_warna = "";
        if($fwarna == 't') {
            $where_warna = "AND g.f_warna = 't'";
        } else {
            $where_warna = "AND g.f_warna = 'f'";
        }

        /** filter user cover */
        $where_bagian_cover = "AND g.i_bagian IN (SELECT
                        i_bagian
                    FROM
                        tr_departement_cover
                    WHERE
                        i_departement = '" . $this->session->userdata('i_departement') . "'
                        AND i_level = '" . $this->session->userdata('i_level') . "'
                        AND id_company = '" . $this->session->userdata('id_company') . "'
                        AND username = '" . $this->session->userdata('username') . "')";

        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "WITH cte AS (
				SELECT 
					a.id, 
					a.periode,
					a.f_over_budget,
					a.id_supplier,
					c.name as e_customer, 
					a.e_remark,
					d.i_product_base,
					g.id_company_from,
					g.id_company,
					g.id_customer,
					SUM(b.n_quantity * b.v_harga) AS v_fc,
					SUM(b.n_quantity * COALESCE(vv.v_price,0)) AS v_order,
					SUM(b.n_quantity) AS n_order,
					'Reguler' AS type_fc
				FROM produksi.tm_forecast_op a
				INNER JOIN produksi.tm_forecast_op_item b ON a.id = b.id_forecast
				INNER JOIN public.company c ON a.id_company = c.id
				INNER JOIN produksi.tr_product_base d ON b.id_product = d.id
				inner join produksi.tr_supplier f on f.id = a.id_supplier
				inner join produksi.tr_customer_transfer g on g.id_company = $this->id_company and g.id_customer_from = a.id_supplier::TEXT
				INNER JOIN tr_customer cc ON (cc.id = g.id_customer)
				LEFT JOIN (
					SELECT DISTINCT b.i_product_base, a.v_price,a.id_harga_kode
					FROM produksi.tr_harga_jualbrgjd a
					INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
					WHERE b.id_company = $this->id_company AND a.d_akhir ISNULL /* AND a.i_status = '6' */ and b.f_status = 't'
				) vv ON (vv.i_product_base = d.i_product_base AND cc.id_harga_kode = vv.id_harga_kode)
				WHERE g.id_company = $this->id_company $where_warna
				AND a.periode BETWEEN to_char('$dfrom'::date, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
				AND a.i_status = '6' AND a.f_over_budget = FALSE
				GROUP BY 1,2,3,4,5,6,7,8,9,10
				UNION ALL
				SELECT 
					a.id, 
					a.periode,
					a.f_over_budget,
					a.id_supplier,
					c.name as e_customer, 
					a.e_remark,
					d.i_product_base,
					g.id_company_from,
					g.id_company,
					g.id_customer,
					SUM(b.n_quantity * b.v_harga) AS v_fc,
					SUM(b.n_quantity * COALESCE(vv.v_price,0)) AS v_order,
					SUM(b.n_quantity) AS n_order,
					bs.e_class_name AS type_fc
				FROM produksi.tm_forecast_op a
				INNER JOIN produksi.tm_forecast_op_item b ON a.id = b.id_forecast
				INNER JOIN public.company c ON a.id_company = c.id
				INNER JOIN produksi.tr_product_base d ON b.id_product = d.id
				inner join produksi.tr_supplier f on f.id = a.id_supplier
				inner join produksi.tr_customer_transfer g on g.id_company = $this->id_company and g.id_customer_from = a.id_supplier::TEXT
				INNER JOIN tr_customer cc ON (cc.id = g.id_customer)
				LEFT JOIN (
					SELECT DISTINCT b.i_product_base, a.v_price,a.id_harga_kode, b.id_class_product
					FROM produksi.tr_harga_jualbrgjd a
					INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
					WHERE b.id_company = $this->id_company AND a.d_akhir ISNULL /* AND a.i_status = '6' */ and b.f_status = 't'
				) vv ON (vv.i_product_base = d.i_product_base AND cc.id_harga_kode = vv.id_harga_kode)
				LEFT JOIN tr_class_product bs ON bs.id = vv.id_class_product
				WHERE g.id_company = $this->id_company $where_warna
				AND a.periode BETWEEN to_char('$dfrom'::date, 'YYYYMM') AND to_char('$dto'::date, 'YYYYMM')
				AND a.i_status = '6' AND a.f_over_budget = TRUE
				GROUP BY 1,2,3,4,5,6,7,8,9,10,bs.e_class_name
			)
			SELECT ROW_NUMBER() OVER (ORDER BY id) AS number, x.id, x.periode, x.id_supplier, x.id_customer, x.e_customer, x.f_over_budget, x.type_fc, x.e_remark, k.id_closing, x.n_order, 
			CASE WHEN x.v_fc <> x.v_order THEN 'Harga Tidak Sesuai' ELSE 'Harga Sesuai' END AS status
			FROM cte x 
			LEFT JOIN public.tm_menu gg ON (gg.i_menu = '$this->i_menu')
			LEFT JOIN (
				SELECT
					b.id_closing,
					id_closing_transaction,
					a.i_periode,
					b.f_open_closing
				FROM tm_closing a
				INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
				WHERE a.id_company = $this->id_company AND b.f_open_closing = 'f' 
			) k ON (gg.id_closing_transaction = k.id_closing_transaction AND k.i_periode = x.periode)
			LEFT JOIN (
				SELECT DISTINCT periode, id_forecast_op, id_customer, f_over_budget
				FROM produksi.tm_forecast_distributor
				WHERE id_company = $this->id_company
				AND i_status IN ('1','2','3','6')
			) l ON (/* x.id = l.id_forecast_op */x.periode = l.periode AND x.id_customer = l.id_customer AND x.f_over_budget = l.f_over_budget)
			WHERE l.periode IS NULL
			ORDER BY id, periode, f_over_budget
        ", FALSE);

		$datatables->edit('f_over_budget', function ($data) {
            $f_over_budget = $data['f_over_budget'];
            if ($f_over_budget == 'f') {
                $label_color = 'success';
                $label_name = 'Budget';
            } else {
				$label_color = 'red';
                $label_name = 'Over Budget';
            }
            return '<span class="label label-' . $label_color . ' label-rouded">' . $label_name . '</span>';
        });

		$datatables->edit('status', function ($data) {
            $status = $data['status'];
            if ($status == 'Harga Sesuai') {
                $warna  = 'success';
            } else {
                $warna  = 'danger';
            }
            return '<span class="label label-' . $warna . ' label-rouded">' . $status . '</span>';
        });

        $datatables->add('action', function ($data) use($folder, $dfrom, $dto, $fwarna) {
            $id              = trim($data['id']);
            $id_supplier     = trim($data['id_supplier']);
            $id_customer     = trim($data['id_customer']);
            $n_order         = $data['n_order'];
            $id_closing      = $data['id_closing'];
            $periode      = $data['periode'];
            $e_customer      = $data['e_customer'];
            $status = $data['status'];
            $f_over_budget = $data['f_over_budget'];
			$type_fc = $data['type_fc'];
			$number = $data['number'];
            // buat wrapper div
            $html  = "<div class='action-cell'>";
            $html .= "<a href=\"#\" title='Detail' onclick='showModal(\"$folder\",$id,$id_supplier,\"$fwarna\",\"$type_fc\"); return false;'>
                        <i class='fa-lg ti-eye text-success mr-2'></i>
                    </a>";

            if (check_role($this->i_menu, 1) && $id_closing == null) {
                if ($n_order > 0 && $status == 'Harga Sesuai') {
                    $html .= <<<HTML
                    <label class="custom-control custom-checkbox mb-0 mr-0">
                        <input type="checkbox" name="items[$number][chk]" id="chk$number" data-id="$number" data-id_supplier="$id_supplier" 
                            class="custom-control-input cekbok">
                        <span class="custom-control-indicator"></span><span class="custom-control-description"></span>
                        <input name="items[$number][id_fcop]" value="$id" type="hidden">
                        <input name="items[$number][id_supplier]" value="$id_supplier" type="hidden">
                        <input name="items[$number][id_customer]" value="$id_customer" type="hidden">
                        <input name="items[$number][f_warna]" value="$fwarna" type="hidden">
                        <input name="items[$number][f_over_budget]" value="$f_over_budget" type="hidden">
                        <input name="items[$number][periode]" value="$periode" type="hidden">
                        <input name="items[$number][e_customer]" value="$e_customer" type="hidden">
                        <input name="items[$number][type_fc]" value="$type_fc" type="hidden">
                        <input name="items[$number][number]" value="$number" type="hidden">
                    </label>
                    </div>
                    HTML;
                }
            }

            $html .= "</div>";
            return $html;
        });
        $datatables->hide('id');
        $datatables->hide('id_closing');
        $datatables->hide('id_supplier');
        $datatables->hide('id_customer');

        return $datatables->generate();
    }

	public function get_data_fcop($id, $id_customer)
    {
        $sql = "SELECT d.i_bagian || ' - ' || d.e_bagian_name as e_bagian_name, a.id, a.periode, e.i_supplier || ' - ' || e.e_supplier_name as e_supplier_name, c.name AS customer, a.e_remark, a.f_over_budget -- VIEW FC OP
                FROM produksi.tm_forecast_op a
                INNER JOIN public.company c ON a.id_company = c.id
                INNER JOIN tr_bagian d ON d.i_bagian = a.i_bagian and d.id_company = a.id_company
				INNER JOIN tr_supplier e on e.id = a.id_supplier
                LEFT JOIN produksi.tm_forecast_distributor bb ON (a.id = bb.id_forecast_op AND bb.id_company = $this->id_company AND bb.i_status IN ('1','2','3','6'))
                WHERE a.id IN ($id);
                ";
        return $this->db->query($sql);
    }

    public function get_data_fcop_detail($id, $id_customer, $f_warna, $type_fc)
    {
        $where_e_color= '';
        $where_warna= '';
        if($f_warna == 't') {
            $where_e_color = "AND cf.e_color_name = c.e_color_name";
            $where_warna = "AND g.f_warna = 't'";
        } else {
            $where_warna = "AND g.f_warna = 'f'";
        }
        $sql = 
			"WITH data AS (
				SELECT ab.id as id_fcop, g.id_company_from, g.id_company, g.f_warna, ce.i_product_base, ce.e_product_basename, a.v_harga, ce.id as id_product_fcop, cf.e_color_name, a.e_remark, cg.e_remark as e_size_remark, ch.e_class_name, ab.f_over_budget, coalesce(hh.v_price,0) as v_harga_jual,
				a.n_quantity AS total_qty,
				ROW_NUMBER() OVER (ORDER BY ce.id) AS rn,
				COUNT(*) OVER () AS total_row,
				'Reguler' AS type_fc
				FROM produksi.tm_forecast_op_item a
				inner join produksi.tm_forecast_op ab on ab.id = a.id_forecast
				inner join produksi.tr_supplier f on f.id = ab.id_supplier
				INNER JOIN produksi.tr_product_base b ON a.id_product = b.id
				INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
				INNER JOIN produksi.tr_size d ON (d.id = b.id_size)
				inner join produksi.tr_customer_transfer g on g.id_company = $this->id_company and g.id_customer_from = ab.id_supplier::text
				inner join produksi.tr_product_base ce on ce.i_product_base = b.i_product_base and ce.id_company = g.id_company and ce.f_status = 't'
				INNER JOIN produksi.tr_color cf ON (cf.i_color = ce.i_color and ce.id_company = cf.id_company $where_e_color)
				INNER JOIN produksi.tr_size cg ON (cg.id = ce.id_size and cg.i_size = d.i_size)
				INNER JOIN produksi.tr_class_product ch ON (ch.id = ce.id_class_product)
				INNER JOIN produksi.tr_customer h ON (h.id = g.id_customer)
				LEFT JOIN produksi.tr_harga_jualbrgjd hh ON (hh.id_product_base = ce.id AND hh.id_company = ce.id_company /* and hh.i_status = '6' */ and hh.d_akhir is null and hh.f_status = 't' and hh.id_harga_kode = h.id_harga_kode)
				WHERE a.n_quantity > 0 AND a.id_forecast = $id $where_warna AND ab.f_over_budget = FALSE
				UNION ALL
				SELECT ab.id as id_fcop, g.id_company_from, g.id_company, g.f_warna, ce.i_product_base, ce.e_product_basename, a.v_harga, ce.id as id_product_fcop, cf.e_color_name, a.e_remark, cg.e_remark as e_size_remark, ch.e_class_name, ab.f_over_budget, coalesce(hh.v_price,0) as v_harga_jual,
				a.n_quantity AS total_qty,
				ROW_NUMBER() OVER (ORDER BY ce.id) AS rn,
				COUNT(*) OVER () AS total_row,
				ch.e_class_name AS type_fc
				FROM produksi.tm_forecast_op_item a
				inner join produksi.tm_forecast_op ab on ab.id = a.id_forecast
				inner join produksi.tr_supplier f on f.id = ab.id_supplier
				INNER JOIN produksi.tr_product_base b ON a.id_product = b.id
				INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
				INNER JOIN produksi.tr_size d ON (d.id = b.id_size)
				inner join produksi.tr_customer_transfer g on g.id_company = $this->id_company and g.id_customer_from = ab.id_supplier::text
				inner join produksi.tr_product_base ce on ce.i_product_base = b.i_product_base and ce.id_company = g.id_company and ce.f_status = 't'
				INNER JOIN produksi.tr_color cf ON (cf.i_color = ce.i_color and ce.id_company = cf.id_company $where_e_color)
				INNER JOIN produksi.tr_size cg ON (cg.id = ce.id_size and cg.i_size = d.i_size)
				INNER JOIN produksi.tr_class_product ch ON (ch.id = ce.id_class_product)
				INNER JOIN produksi.tr_customer h ON (h.id = g.id_customer)
				LEFT JOIN produksi.tr_harga_jualbrgjd hh ON (hh.id_product_base = ce.id AND hh.id_company = ce.id_company /* and hh.i_status = '6' */ and hh.d_akhir is null and hh.f_status = 't' and hh.id_harga_kode = h.id_harga_kode)
				WHERE a.n_quantity > 0 AND a.id_forecast = $id $where_warna AND ab.f_over_budget = TRUE AND ch.e_class_name = '$type_fc'
			)
			SELECT
				*,
				CASE WHEN f_warna = 'f' THEN
					CASE
						WHEN rn < total_row THEN FLOOR(total_qty / total_row)
						ELSE FLOOR((total_qty / total_row) + (total_qty % total_row))
					END
				ELSE 
					total_qty
				END AS n_quantity
			FROM data;";

        return $this->db->query($sql);
    }

	public function cek_kode_fcdist($id_fcop, $periode, $id_customer, $f_over_budget)
    {
		$sql = <<<SQL
			SELECT a.id, a.id_forecast_op 
			FROM tm_forecast_distributor a
			WHERE a.id_forecast_op = $id_fcop
			AND a.id_company = $this->id_company
			AND a.i_status IN ('1','2','3','6')
			UNION
			SELECT a.id, a.id_forecast_op
			FROM tm_forecast_distributor a
			WHERE a.id_company = $this->id_company
			AND a.periode = '$periode'
			and a.id_customer = $id_customer
			and a.f_over_budget = 'f'
			AND a.i_status IN ('1','2','3','6')
		SQL;
        return $this->db->query($sql);
    }

	public function get_kategori_produksi_by_type_fc($type_fc)
	{
		$sql = <<<SQL
			SELECT * FROM tr_class_product 
			WHERE e_class_name = '$type_fc' AND f_status = 't'
		SQL;

		return $this->db->query($sql)->row()->i_class_group;
	}

	public function getkategoriproduksi($i_class_group = null)
	{
		$where = '';
		if($i_class_group != null) {
			$where = "AND i_class_group = '$i_class_group'";
		}
		$this->db->select("distinct i_class_group, e_class_group from tr_class_product where f_status = 't' $where order by e_class_group", false);
		return $this->db->get();
	}

	public function getpartner()
	{
		$this->db->select("i_unit_jahit, e_unitjahit_name from tr_unit_jahit order by e_unitjahit_name", false);
		return $this->db->get()->result();
	}

	public function cek_produk($idproduct, $i_product, $i_kategori_produksi = null)
	{
		$id_company = $this->session->userdata('id_company');

		$where_kategori_produksi = '';
		if ($i_kategori_produksi != null) {

			switch ((int) $i_kategori_produksi) {

				case $this->CLASS_PRODUCT_REGULER: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_reguler_product_id($id_company) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_NEW: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_new_product_id($id_company) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_STP: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_stp_product_id($id_company) . ")";
						break;
					}

				default:
					$where_kategori_produksi = "AND c.id = c.id";
					break;
			}
		}

		$sql = <<<SQL
			select id 
			from tr_product_base a
			where a.id = '$idproduct' 
			and a.i_product_base = '$i_product' 
			and a.id_company = $id_company $where_kategori_produksi
		SQL;

		return $this->db->query($sql);
	}

	public function cek_produk_warna($i_product, $i_kategori_produksi = null)
	{
		$id_company = $this->session->userdata('id_company');
		$where_kategori_produksi = '';
		if ($i_kategori_produksi != null) {

			switch ((int) $i_kategori_produksi) {

				case $this->CLASS_PRODUCT_REGULER: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_reguler_product_id($id_company) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_NEW: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_new_product_id($id_company) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_STP: {
						$where_kategori_produksi = "AND a.id IN (" . $this->get_sql_class_stp_product_id($id_company) . ")";
						break;
					}

				default:
					$where_kategori_produksi = "AND c.id = c.id";
					break;
			}
		}


		$sql = <<<SQL
			SELECT DISTINCT 
				i_product_base, 
				e_product_basename, 
				b.e_color_name, 
				a.id, 
				s.e_remark AS e_size_remark
			FROM tr_product_base a
			INNER JOIN tr_color b 
				ON (b.i_color = a.i_color AND b.id_company = a.id_company)
			INNER JOIN tr_size s 
				ON (a.id_size = s.id)
			WHERE 
				i_product_base = '$i_product' 
				AND a.id_company = '$id_company' 
				AND a.f_status = 't' 
				AND b.f_status = 't' 
				$where_kategori_produksi
			ORDER BY e_color_name ASC
		SQL;

		return $this->db->query($sql);
	}

	public function getpartnerbyid($partner)
	{
		$this->db->select("i_unit_jahit, e_unitjahit_name from tr_unit_jahit where i_unit_jahit = '$partner'", false);
		return $this->db->get()->row();
	}

	public function getbarang($ikodemaster)
	{
		$this->db->select("a.i_material, a.e_material_name
                        from tr_material a
                        join tm_kelompok_barang b on a.i_kode_kelompok = b.i_kode_kelompok
                        where 
                        a.i_kode_kelompok='KTB0004' or a.i_kode_kelompok='KTB0005'
                        order by a.i_material", false);
		return $this->db->get();
	}

	function cek_datadet($idcompany, $year, $month, $i_kategori_produksi = null, $id_customer = null)
	{
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 2 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 3 Bulan */

		$where_kategori_produksi = '';
		if ($i_kategori_produksi != null) {

			switch ((int) $i_kategori_produksi) {

				case $this->CLASS_PRODUCT_REGULER: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_reguler_product_id($idcompany) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_NEW: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_new_product_id($idcompany) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_STP: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_stp_product_id($idcompany) . ")";
						break;
					}

				default:
					$where_kategori_produksi = "AND c.id = c.id";
					break;
			}
		}

		$id_kode_harga_default = $this->get_kode_harga_default($id_customer);


		$sql = <<<SQL
					WITH cte AS (
							SELECT
								id_product,
								sum(n_quantity) AS n_quantity,
								round(sum(n_quantity) / sum(count_op),2) AS n_rata2
							FROM
								(
								SELECT id_product, sum(n_quantity) AS n_quantity,
									CASE
										WHEN sum(n_quantity) > 0 THEN 1
										ELSE 0
									END AS count_op
								FROM tm_spb_distributor_item a
								INNER JOIN tm_spb_distributor b ON (b.id = a.id_document)
								WHERE b.i_status = '6' 
									AND to_char(d_document, 'YYYYMM') = '$i_periode1'
									AND b.id_company = '$this->id_company '
								GROUP BY 1
							UNION ALL
								SELECT id_product, sum(n_quantity) AS n_quantity,
									CASE
										WHEN sum(n_quantity) > 0 THEN 1
										ELSE 0
									END AS count_op
								FROM tm_spb_distributor_item a
								INNER JOIN tm_spb_distributor b ON (b.id = a.id_document)
								WHERE b.i_status = '6'
									AND to_char(d_document, 'YYYYMM') = '$i_periode2'
									AND b.id_company = '$this->id_company '
								GROUP BY 1
							UNION ALL
								SELECT id_product, sum(n_quantity) AS n_quantity,
										CASE
											WHEN sum(n_quantity) > 0 THEN 1
											ELSE 0
										END AS count_op
								FROM tm_spb_distributor_item a
								INNER JOIN tm_spb_distributor b ON (b.id = a.id_document)
								WHERE b.i_status = '6'
									AND to_char(d_document, 'YYYYMM') = '$i_periode3'
									AND b.id_company = '$this->id_company '
								GROUP BY 1
								) AS x
							GROUP BY 1
						)
						SELECT DISTINCT
							c.id AS id_product_base,
							i_product_base,
							e_product_basename,
							d.e_color_name,
							e.e_nama_kelompok,
							f.e_type_name ,
							COALESCE(t.v_price, 0) AS v_price,
							0 AS n_quantity,
							0 AS n_quantity_sisa,
							'' AS e_remark,
							g.e_class_name,
							coalesce(n_rata2,0) AS n_rata2,
							bb.e_brand_name,
							cc.e_style_name,
							c.id_class_product,
							h.e_nama_divisi,
							s.e_size_name,
							s.e_remark AS e_size_remark
						FROM tr_product_base c
						INNER JOIN tr_color d ON (c.i_color = d.i_color AND c.id_company = d.id_company)
						INNER JOIN tr_kelompok_barang e ON (e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company)
						INNER JOIN tr_class_product g ON (g.id = c.id_class_product)
						INNER JOIN tr_brand bb ON (c.i_brand = bb.i_brand AND bb.id_company = c.id_company)
						INNER JOIN tr_style cc ON (cc.i_style = c.i_style AND c.id_company = cc.id_company)
						LEFT JOIN tr_item_type f ON (f.i_type_code = c.i_type_code AND c.id_company = f.id_company)
						LEFT JOIN cte k ON (k.id_product = c.id)
						LEFT JOIN tr_divisi_new h ON (h.id = e.id_divisi)
						LEFT JOIN tr_size s ON s.id = c.id_size
						LEFT JOIN tr_harga_jualbrgjd t ON t.id_product_base = c.id AND t.id_harga_kode = $id_kode_harga_default AND current_date BETWEEN d_berlaku AND coalesce(d_akhir, current_date)
						WHERE c.id_company = '$idcompany' and c. f_status = true AND c.i_kode_group_barang = 'GRB0003' AND c.f_hidden = 'f' $where_kategori_produksi
						ORDER BY c.id_class_product asc
		SQL;

		return $this->db->query($sql, FALSE);
	}

	function cek_datadetail_warna($idcompany, $year, $month)
	{
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 2 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 3 Bulan */
		return $this->db->query("WITH cte AS (
			SELECT
				i_product_base,
				y.id_company,
				sum(n_quantity) AS n_quantity,
				coalesce(round(sum(n_quantity) / nullif(sum(count_op),0),2),0) AS n_rata2
			FROM
				(
				SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode1'
						AND b.id_company = '$this->id_company' 
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode2' 
						AND b.id_company = '$this->id_company '
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode3' 
						AND b.id_company = '$this->id_company '
					GROUP BY
						1 ) AS x
			INNER JOIN tr_product_base y ON (y.id = x.id_product)
			GROUP BY
				1,2 ) 
			SELECT
				DISTINCT c.i_product_base,
				e_product_basename,
				e.e_nama_kelompok,
				f.e_type_name ,
				'' AS v_harga,
				0 AS n_quantity,
				0 AS n_quantity_sisa,
				'' AS e_remark,
				g.e_class_name,
				COALESCE(n_rata2, 0) AS n_rata2,
				bb.e_brand_name,
				cc.e_style_name,
				c.id_class_product,
				h.e_nama_divisi,
                s.e_size_name,
                s.e_remark AS e_size_remark
			FROM
				tr_product_base c
			INNER JOIN tr_color d ON
				(c.i_color = d.i_color
					AND c.id_company = d.id_company)
			INNER JOIN tr_kelompok_barang e ON
				(e.i_kode_kelompok = c.i_kode_kelompok
					AND c.id_company = e.id_company)
			INNER JOIN tr_class_product g ON
				(g.id = c.id_class_product)
			INNER JOIN tr_brand bb ON
				(c.i_brand = bb.i_brand
					AND bb.id_company = c.id_company)
			INNER JOIN tr_style cc ON
				(cc.i_style = c.i_style
					AND c.id_company = cc.id_company)
			LEFT JOIN tr_item_type f ON
				(f.i_type_code = c.i_type_code
					AND c.id_company = f.id_company)
			LEFT JOIN cte k ON
				(k.i_product_base = c.i_product_base AND c.id_company = k.id_company)
			LEFT JOIN tr_divisi_new h ON
				(h.id = e.id_divisi)
            LEFT JOIN tr_size s ON s.id = c.id_size
			WHERE
				c.id_company = '$idcompany'
				AND c. f_status = TRUE
			ORDER BY
				c.id_class_product ASC
        ");
	}

	function dataexport($idcompany, $idcustomer, $periode, $id, $iclass)
	{
		$periode = str_replace("-", "", $periode);
		$year  = substr($periode, 0, 4);
		$month = substr($periode, 4, 2);
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$and = ($id != '' || $id != null) ? "and a.id = '$id'" : "";
		$or = ($iclass != 'all') ? "and c.id_class_product = '$iclass'" : "";
		return $this->db->query(
			"WITH cte as (
				SELECT
					id_product,
					sum(n_quantity) AS n_quantity,
					coalesce(round(sum(n_quantity) / nullif(sum(count_op),0),2),0) AS n_rata2
				FROM
					(
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode1'
						AND b.id_company = '$this->id_company' AND b.id_customer = '$idcustomer'
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode2' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company '
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode3' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company '
					GROUP BY
						1
					) AS x
				GROUP BY
					1
			)
			select b.id_product as id_product_base, i_product_base, e_product_basename, b.v_harga, e_class_name,
			b.n_quantity, coalesce(g.n_rata2,0) AS n_rata2, b.n_quantity_sisa, b.e_remark, d.e_color_name, j.e_nama_kelompok, k.e_type_name, l.e_nama_divisi, 
            s.e_size_name, s.e_remark AS e_size_remark
            from tm_forecast_distributor a
			inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
			right join tr_product_base c on (b.id_product = c .id)
			right join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
            LEFT JOIN tr_size s ON s.id = c.id_size
			INNER JOIN tr_class_product e ON
			(e.id = c.id_class_product)	
			LEFT JOIN cte g ON (g.id_product = b.id_product)
			LEFT JOIN tr_kelompok_barang j ON (j.i_kode_kelompok = c.i_kode_kelompok AND j.id_company = '$this->id_company')
			LEFT JOIN tr_item_type k ON (k.i_type_code = c.i_type_code AND k.id_company = '$this->id_company')
			LEFT JOIN tr_divisi_new l ON (l.id = j.id_divisi)
			where a.id_company = '$idcompany' and a.id_customer = '$idcustomer' and a.periode = '$periode' $and $or 
			order by c.id_class_product, i_product_base , d.e_color_name asc
        ",
			FALSE
		);
	}

	function data_export_all($dfrom, $dto)
	{
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($dfrom)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($dfrom)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($dfrom)));
		$periode_from = formatYm($dfrom);
		$periode_to = formatYm($dto);
		return $this->db->query(
			"WITH cte as (
				SELECT
					id_product,
					id_customer,
					sum(n_quantity) AS n_quantity,
					coalesce(round(sum(n_quantity) / nullif(sum(count_op),0),2),0) AS n_rata2
				FROM
					(
					SELECT id_product, id_customer,
						sum(n_quantity) AS n_quantity,
						CASE WHEN sum(n_quantity) > 0 THEN 1 ELSE 0 END AS count_op
					FROM tm_spb_item a
					INNER JOIN tm_spb b ON (b.id = a.id_document)
					WHERE b.i_status = '6' AND to_char(d_document, 'YYYYMM') = '$i_periode1' AND b.id_company = '$this->id_company'
					GROUP BY 1,2
				UNION ALL
					SELECT id_product, id_customer,
						sum(n_quantity) AS n_quantity,
						CASE WHEN sum(n_quantity) > 0 THEN 1 ELSE 0 END AS count_op
					FROM tm_spb_item a
					INNER JOIN tm_spb b ON (b.id = a.id_document)
					WHERE b.i_status = '6' AND to_char(d_document, 'YYYYMM') = '$i_periode2' AND b.id_company = '$this->id_company'
					GROUP BY 1,2
				UNION ALL
					SELECT id_product, id_customer,
						sum(n_quantity) AS n_quantity,
						CASE WHEN sum(n_quantity) > 0 THEN 1 ELSE 0 END AS count_op
					FROM tm_spb_item a
					INNER JOIN tm_spb b ON (b.id = a.id_document)
					WHERE b.i_status = '6' AND to_char(d_document, 'YYYYMM') = '$i_periode3' AND b.id_company = '$this->id_company'
					GROUP BY 1,2
					) AS x
				GROUP BY
					1,2
			)
			SELECT e_customer_name,id_product_base,i_product_base,e_product_basename,v_harga,e_class_name,n_rata2,e_color_name,e_nama_kelompok,e_type_name,e_nama_divisi,e_size_name,e_size_remark,sum(n_quantity) AS n_quantity,
			string_agg(n_quantity::varchar||' '||CASE WHEN f_over_budget = TRUE THEN 'Over Budget' ELSE 'Reguler' END,', ') AS e_remark
			FROM (
				select cc.e_customer_name, b.id_product as id_product_base, i_product_base, e_product_basename, b.v_harga, e_class_name,
				coalesce(g.n_rata2,0) AS n_rata2, d.e_color_name, j.e_nama_kelompok, k.e_type_name, l.e_nama_divisi, 
				s.e_size_name, s.e_remark AS e_size_remark, a.f_over_budget, sum(b.n_quantity) AS n_quantity/*,
				string_agg(b.n_quantity::varchar||' '||CASE WHEN a.f_over_budget = TRUE THEN 'Over Budget' ELSE 'Reguler' END,', ') AS e_remark*/
				from tm_forecast_distributor a
				inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
				INNER JOIN tr_customer cc ON (cc.id = a.id_customer)
				right join tr_product_base c on (b.id_product = c .id)
				right join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
				LEFT JOIN tr_size s ON s.id = c.id_size
				INNER JOIN tr_class_product e ON (e.id = c.id_class_product)	
				LEFT JOIN cte g ON (g.id_product = b.id_product AND a.id_customer = g.id_customer)
				LEFT JOIN tr_kelompok_barang j ON (j.i_kode_kelompok = c.i_kode_kelompok AND j.id_company = '$this->id_company')
				LEFT JOIN tr_item_type k ON (k.i_type_code = c.i_type_code AND k.id_company = '$this->id_company')
				LEFT JOIN tr_divisi_new l ON (l.id = j.id_divisi)
				WHERE a.id_company = '$this->id_company' AND a.periode BETWEEN '$periode_from' AND '$periode_to'
				GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14
			) alias
			GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13
			ORDER BY 1, 6, 3, 8"
		);
	}

	function runningnumber($yearmonth, $partner, $lokasi)
	{
		$bl = substr($yearmonth, 4, 2);
		$th = substr($yearmonth, 0, 4);
		$thn = substr($yearmonth, 2, 2);
		$area = 'MJ';
		// var_dump($bl);
		//var_dump($area);
		//$asal=$yearmonth;
		$asal = substr($yearmonth, 0, 4);
		$yearmonth = substr($yearmonth, 0, 4);
		//$yearmonth=substr($yearmonth,2,2).substr($yearmonth,4,2);
		// var_dump($yearmonth);
		// die;
		$this->db->select(" n_modul_no as max from tm_dgu_no 
                            where i_modul='SO'
                            and i_area='$area'
                            and e_periode='$asal' 
                            and substring(e_periode,1,4)='$th' for update", false);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$terakhir = $row->max;
			}
			$nopp  = $terakhir + 1;
			$this->db->query("update tm_dgu_no 
                            set n_modul_no=$nopp
                            where i_modul='SO'
                            and e_periode='$asal' 
                            and i_area='$area'
                            and substring(e_periode,1,4)='$th'", false);
			settype($nopp, "string");
			$a = strlen($nopp);

			//u/ 0
			while ($a < 5) {
				$nopp = "0" . $nopp;
				$a = strlen($nopp);
			}
			$nopp  = "SO-" . $lokasi . "-" . $thn . $bl . "-" . $nopp;
			return $nopp;
		} else {
			$nopp  = "00001";
			$nopp  = "SO-" . $lokasi . "-" . $thn . $bl . "-" . $nopp;
			$this->db->query(" insert into tm_dgu_no(i_modul, i_area, e_periode, n_modul_no) 
                             values ('SO','$area','$asal',1)");
			return $nopp;
		}
	}

	function cek_datadet_upload($dso, $kodewip, $icolor, $partner)
	{
		$interval = new DateInterval('P1M');

		$dateTime = new DateTime($dso);
		$bulan = $dateTime->format('m');
		$tahun = $dateTime->format('Y');
		$bulanlalu = $dateTime->sub($interval)->format('m');
		$tahunlalu = $dateTime->sub($interval)->format('Y');

		$datefrom = "01-" . $bulan . "-" . $tahun;
		$dateto = new DateTime($dso);
		$dateto = $dateto->format('t-m-Y');

		$dawal = $datefrom;
		$dakhir = $datefrom;
		$partner2 = 'xx';

		//var_dump($bulanlalu,$tahunlalu,$datefrom,$dateto,$bulan,$tahun,$partner, $dawal, $dakhir, $partner2);
		//die();

		$query = $this->db->query("
          select saldoawal, saldoakhir from f_mutasi_makloonjahit('$bulanlalu','$tahunlalu','$datefrom','$dateto','$bulan','$tahun','$partner', '$dawal', '$dakhir', '$partner2') 
          where kodewip='$kodewip' and icolor = '$icolor' order by kodewip, icolor;
        ", false);

		return $query;
	}
	
	public function simpan($id, $idcompany, $ibagian, $icustomer, $periode, $i_kategori_produksi=null, $f_over_budget='f', $e_remark='', $id_forecast_op=null)
	{
		$dentry = current_datetime();
		$i_kategori_produksi = ($i_kategori_produksi != null) ? $i_kategori_produksi : null;
		$e_remark = (strlen($e_remark) > 0) ? $e_remark : '';
		$data = array(
			'id'           => $id,
			'id_company'   => $idcompany,
			'i_bagian'     => $ibagian,
			'id_customer'  => $icustomer,
			'periode'      => $periode,
			'd_entry'      => $dentry,
			'f_over_budget' => $f_over_budget,
			'e_remark' => $e_remark,
			'id_forecast_op' => $id_forecast_op,
			'i_kategori_produksi' => $i_kategori_produksi,
			/* 'e_remark' => $e_remark */
		);

		/* if ($i_kategori_produksi != null) {
			$data['i_kategori_produksi'] = $i_kategori_produksi;
		} */

		$this->db->insert('tm_forecast_distributor', $data);

		/* $query = $this->db->query("
          insert into tm_forecast_distributor(id, id_company, i_bagian, id_customer, periode, d_entry) 
          VALUES ('$id', '$idcompany', '$ibagian', '$icustomer', '$periode', '$dentry')
          ON CONFLICT (id) DO UPDATE 
            SET i_bagian = excluded.i_bagian, 
                d_entry = excluded.d_entry;
        ", false); */
	}

	public function simpandetail($idcompany, $id, $id_product, $v_harga, $qty, $e_remark, $rata)
	{
		$v_harga = (strlen($v_harga) > 0) ? $v_harga : 0;
		$rata = (strlen($rata) > 0) ? $rata : 0;
		$data = array(
			'id_company'      => $idcompany,
			'id_forecast'     => $id,
			'id_product'      => $id_product,
			'v_harga'         => $v_harga,
			'n_quantity'      => $qty,
			'n_quantity_sisa' => $qty,
			'e_remark'        => $e_remark,
			'rata2'           => $rata,
		);
		$this->db->insert('tm_forecast_distributor_item', $data);
	}

	public function deletedatadetail($id)
	{
		$this->db->query("DELETE FROM tm_forecast_distributor_item WHERE id_forecast = '$id'");
	}

	public function deletedetail($istokopname)
	{
		$this->db->query("DELETE FROM tt_stok_opname_makloonjahit_detail WHERE i_stok_opname_makloonjahit='$istokopname'");
	}

	public function insertdetail($istokopname, $iwip, $icolor, $saldoawal, $saldoakhir, $stokopname, $nitemno, $partner)
	{
		$data = array(
			'i_stok_opname_makloonjahit' => $istokopname,
			'i_product'           => $iwip,
			'i_color'             => $icolor,
			'grade'               => 'A',
			'v_stok_opname'       => $stokopname,
			'v_stok_awal'         => $saldoawal,
			'v_saldo_akhir'       => $saldoakhir,
			'f_status_approve'    => 'f',
			'n_item_no'           => $nitemno,
			'partner'             => $partner,
		);
		$this->db->insert('tt_stok_opname_makloonjahit_detail', $data);
	}

	public function updatedataheader($id, $ibagian, $icustomer, $periode, $e_remark)
	{
		$dupdate = current_datetime();
		$data = array(
			'i_bagian' 		=> $ibagian,
			'id_customer'	=> $icustomer,
			'periode' 		=> $periode,
			'd_update'		=> $dupdate,
			'i_status'		=> '1',
			'e_remark' => $e_remark
		);
		$this->db->where('id', $id);
		$this->db->update('tm_forecast_distributor', $data);
	}

	public function updatedatadetail($idproduct, $vprice, $nqty, $eremark, $id)
	{
		$data = array(
			'v_harga'			=> $vprice,
			'n_quantity'		=> $nqty,
			'n_quantity_sisa'	=> $nqty,
			'e_remark' 			=> $eremark,
		);
		$this->db->where('id_company', $this->id_company);
		$this->db->where('id_forecast', $id);
		$this->db->where('id_product', $idproduct);
		$this->db->update('tm_forecast_distributor_item', $data);
	}

	public function updateheader($ikodeso, $periode, $partner)
	{

		$data = array(
			'f_status_approve' => 't',
		);
		$this->db->where('i_stok_opname_makloonjahit', $ikodeso);
		$this->db->where('i_periode', $periode);
		$this->db->where('partner', $partner);
		$this->db->update('tt_stok_opname_makloonjahit', $data);
	}

	public function updatedetail($ikodeso, $partner)
	{

		$data = array(
			'f_status_approve'                 => 't',
		);
		$this->db->where('i_stok_opname_makloonjahit', $ikodeso);
		$this->db->where('partner', $partner);
		$this->db->update('tt_stok_opname_makloonjahit_detail', $data);
	}




	public function cek_datadetail($iso, $partner)
	{
		$this->db->select("b.i_product as kodewip, wi.e_namabrg as barangwip, co.e_color_name as ecolor,
    b.i_color as icolor, b.v_stok_awal as saldoawal, b.v_saldo_akhir as saldoakhir, b.v_stok_opname as so
    from tt_stok_opname_makloonjahit a
    JOIN tt_stok_opname_makloonjahit_detail b ON a.i_stok_opname_makloonjahit = b.i_stok_opname_makloonjahit   
    JOIN tm_barang_wip wi ON b.i_product = wi.i_kodebrg
    JOIN tr_color co ON b.i_color = co.i_color
    where a.i_stok_opname_makloonjahit = '$iso' and a.partner = '$partner'", false);
		return $this->db->get();
	}





	public function bagian()
	{
		// $this->db->select('aa.id, a.i_bagian, e_bagian_name')->distinct();
		// $this->db->from('tr_bagian a');
		// $this->db->join('tr_departement_cover b', 'b.i_bagian = a.i_bagian AND a.id_company = b.id_company', 'inner');
		// $this->db->where('a.f_status', 't');
		// $this->db->where('i_departement', $this->session->userdata('i_departement'));
		// //$this->db->where('i_level', $this->session->userdata('i_level'));
		// $this->db->where('username', $this->session->userdata('username'));
		// $this->db->where('a.id_company', $this->session->userdata('id_company'));
		// //$this->db->where('a.i_type', '17');    
		// $this->db->order_by('e_bagian_name');
		// return $this->db->get();

		$and_where = '';
		if ($this->I_TYPE_CODE != null) {
			$and_where = "AND c.i_type = '$this->I_TYPE_CODE'";
		}

		return $this->db->query("
				SELECT DISTINCT a.id, a.i_bagian, e_bagian_name, d.i_departement FROM tr_bagian a 
				INNER JOIN tr_departement_cover b ON b.i_bagian = a.i_bagian AND a.id_company = b.id_company 
				left join tr_type c on (a.i_type = c.i_type)
				left join public.tm_menu d on (d.i_menu = '$this->i_menu' and c.i_departement  = d.i_departement)
				WHERE a.f_status = 't' AND b.i_departement = '$this->i_departement' AND username = '$this->username' AND a.id_company = '$this->id_company'
				$and_where
				ORDER BY 4, 3 ASC NULLS LAST
        ", false);
	}

	public function customer($idcompany)
	{
		// $this->db->select(" id, e_customer_name from tr_customer where i_type_industry||id_company IN (
		//     select b.i_type_industry||b.id_company from tr_type_spb a
		//     inner join tr_type_industry b on (b.id = a.id_type_industry)
		//     where a.e_type_name = 'Distributor' and a.id_company = '$idcompany' ) AND id_company = '$idcompany' order by e_customer_name", false);
		// return $this->db->get();
		return $this->db->query("
				SELECT id, e_customer_name from tr_customer a where i_supplier_group = 'KTG04' and id_company = '$idcompany' and f_status = 't'
        ", false);
	}

	public function get_bagian($ibagian, $idcompany)
	{
		$this->db->select(" i_bagian, e_bagian_name from tr_bagian where i_bagian = '$ibagian' and id_company = '$idcompany' ", false);
		return $this->db->get();
	}

	public function get_customer($idcustomer, $idcompany, $periode = null)
	{
		$tahun = date('Y');
		$bulan = date('m');
		if ($periode != null) {
			$_periode = explode('-', $periode);
			$tahun = $_periode[0];
			$bulan = $_periode[1];
		}

		$this->db->select("id, e_customer_name , '$tahun' as tahun, '$bulan' as ibulan, bulan( ('$tahun'||'-'||'$bulan'||'-01')::date) as bulan from tr_customer where id = '$idcustomer'", false);
		return $this->db->get();
	}

	public function dataheader($id)
	{
		return $this->db->query(
			"SELECT * 
			FROM tm_forecast_distributor a 
			LEFT JOIN (
				SELECT DISTINCT i_class_group, e_class_group FROM tr_class_product a WHERE a.f_status = 't' ORDER BY 2 ASC
			) b ON (a.i_kategori_produksi = b.i_class_group)
			where a.id = '$id'"
		, false);
	}

	public function datadetail($idcompany, $idcustomer, $periode, $id, $iclass)
	{
		$periode = str_replace("-", "", $periode);
		$year  = substr($periode, 0, 4);
		$month = substr($periode, 4, 2);
		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$and = ($id != '' || $id != null) ? "and a.id = '$id'" : "";
		$or = ($iclass != 'all') ? "and c.id_class_product = '$iclass'" : "";
		return $this->db->query(
			"WITH cte as (
				SELECT
					id_product,
					sum(n_quantity) AS n_quantity,
					coalesce(round(sum(n_quantity) / nullif(sum(count_op),0),2),0) AS n_rata2
				FROM
					(
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode1'
						AND b.id_company = '$this->id_company' AND b.id_customer = '$idcustomer'
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode2' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company '
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode3' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company '
					GROUP BY
						1
					) AS x
				GROUP BY
					1
			)
			select b.id_product as id_product_base, i_product_base, e_product_basename, b.v_harga, e_class_name,
			b.n_quantity, a.id_forecast_op, z.n_quantity as n_quantity_fcop, z.f_warna, coalesce(g.n_rata2,0) AS n_rata2, b.n_quantity_sisa, b.e_remark, d.e_color_name, s.e_size_name, s.e_remark AS e_size_remark
            from tm_forecast_distributor a
			inner join tm_forecast_distributor_item b on (a.id = b.id_forecast)
			right join tr_product_base c on (b.id_product = c .id)
            LEFT JOIN tr_size s ON s.id = c.id_size
			right join tr_color d on (c.i_color = d.i_color and c.id_company = d.id_company)
			INNER JOIN tr_class_product e ON
			(e.id = c.id_class_product)	
			LEFT JOIN cte g ON (g.id_product = b.id_product)
			LEFT JOIN (
				SELECT id_forecast, ce.id as id_product, a.n_quantity, g.f_warna
				FROM tm_forecast_op_item a
				INNER JOIN tm_forecast_op ab ON (a.id_forecast = ab.id)
				INNER JOIN produksi.tr_product_base b ON a.id_product = b.id
				INNER JOIN produksi.tr_color c ON (c.i_color = b.i_color AND b.id_company = c.id_company)
				INNER JOIN produksi.tr_size d ON (d.id = b.id_size)
				inner join produksi.tr_customer_transfer g on g.id_company = $this->id_company and g.id_customer_from = ab.id_supplier::text
				inner join produksi.tr_product_base ce on ce.i_product_base = b.i_product_base and ce.id_company = g.id_company and ce.f_status = 't'
				INNER JOIN produksi.tr_color cf ON (cf.i_color = ce.i_color and ce.id_company = cf.id_company AND case when g.f_warna = 't' then cf.e_color_name = c.e_color_name else true end)
				INNER JOIN produksi.tr_size cg ON (cg.id = ce.id_size and cg.i_size = d.i_size)
				WHERE ab.i_status = '6'
			) z on (z.id_forecast = a.id_forecast_op and z.id_product = b.id_product)
			where a.id_company = '$idcompany' and a.id_customer = '$idcustomer' and a.periode = '$periode' $and $or 
			order by c.id_class_product
        ",
			FALSE
		);
	}

	/*----------  CARI BARANG  ----------*/

	public function product($cari)
	{
		return $this->db->query("            
            SELECT
                a.id,
                i_product_base,
                e_product_basename,
                e_color_name
            FROM
                tr_product_base a
            INNER JOIN tr_color b ON
                (b.i_color = a.i_color
                AND a.id_company = b.id_company)
            WHERE
                a.f_status = 't'
                AND (i_product_base ILIKE '%$cari%' 
                OR e_product_basename ILIKE '%$cari%')
                AND a.id_company = '" . $this->session->userdata('id_company') . "'
            ORDER BY
                2 ASC
        ", FALSE);
	}

	public function runningid()
	{
		$this->db->select('max(id) AS id');
		$this->db->from('tm_forecast_distributor');
		return $this->db->get()->row()->id + 1;
	}

	public function hapusdetail($idcompany, $id)
	{
		return $this->db->query(" 
          delete from tm_forecast_distributor_item where id_forecast = '$id'
        ", FALSE);
	}


	public function changestatus($id, $istatus)
	{
		$now = date('Y-m-d');
		if ($istatus == '3' || $istatus == '6') {
			$awal = $this->db->query("
            	SELECT b.i_menu , a.i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut from tm_forecast_distributor a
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
				/** 
				 * kondisi forecast overbudget & normal 
				 * Jika overbudget, approval sampai direksi
				 * Jika normal, approval sampai GM
				 * */
				if ($awal->i_approve_urutan + 1 > $awal->n_urut) {
					$data = array(
						'i_status'  => $istatus,
						'i_approve_urutan'  => $awal->i_approve_urutan + 1,
					);
				} else {
					$data = array(
						'i_approve_urutan'  => $awal->i_approve_urutan + 1,
					);
				}
				$this->db->query("
            		INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
					 ('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_forecast_distributor');", FALSE);

				/** kondisi normal dan sudah approve GM, maka auto approve direksi */
				$is_document_approved_GM = false;
				if ($awal->i_approve_urutan + 1 == $awal->n_urut) {
					$is_document_approved_GM = true;
				}

				if ($is_document_approved_GM && !$this->is_document_overbudget($id)) {
					$data = array(
						'i_status'  => $istatus,
						'i_approve_urutan'  => $awal->i_approve_urutan + 1,
					);
					$this->db->query("
						INSERT INTO tm_menu_approve (i_menu,i_level,i_document,e_approve,d_approve,e_database) VALUES
						('$this->i_menu','$this->i_level','$id','$this->username','$now','tm_forecast_distributor');", FALSE);
				}
				/** end kondisi */
			}
		} else {
			$data = array(
				'i_status'  => $istatus,
			);
		}
		$this->db->where('id', $id);
		$this->db->update('tm_forecast_distributor', $data);
	}

	public function estatus($istatus)
	{
		$this->db->select('e_status_name');
		$this->db->from('tr_status_document');
		$this->db->where('i_status', $istatus);
		return $this->db->get()->row()->e_status_name;
	}

	function get_data_export($idcompany, $periode = null, $i_kategori_produksi = null, $idcustomer = null)
	{
		$year = date('Y');
		$month = date('m');
		if ($periode != null && $periode != '') {
			$_periode = explode('-', $periode);
			$year = $_periode[0];
			$month = $_periode[1];
		}

		$i_periode1 = date('Ym', strtotime('-1 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 1 Bulan */
		$i_periode2 = date('Ym', strtotime('-2 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 2 Bulan */
		$i_periode3 = date('Ym', strtotime('-3 month', strtotime($year . '-' . $month)));
		/** Penambahan Bulan Sebanyak 3 Bulan */

		$where_kategori_produksi = '';
		if ($i_kategori_produksi != null) {

			switch ((int) $i_kategori_produksi) {

				case $this->CLASS_PRODUCT_REGULER: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_reguler_product_id($idcompany) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_NEW: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_new_product_id($idcompany) . ")";
						break;
					}

				case $this->CLASS_PRODUCT_STP: {
						$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_stp_product_id($idcompany) . ")";
						break;
					}

				default:
					$where_kategori_produksi = "AND c.id = c.id";
					break;
			}
		}

		/** ambil kode harga default */
		$id_kode_harga_default = $this->get_kode_harga_default($idcustomer);

		$sql =
			"WITH cte AS (
				SELECT i_product_base, y.id_company, sum(n_quantity) AS n_quantity, coalesce(round(sum(n_quantity) / nullif(sum(count_op),0),2),0) AS n_rata2
				FROM (
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode1'
						AND b.id_company = '$this->id_company' AND b.id_customer = '$idcustomer'
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode2' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company'
					GROUP BY
						1
				UNION ALL
					SELECT
						id_product,
						sum(n_quantity) AS n_quantity,
						CASE
							WHEN sum(n_quantity) > 0 THEN 1
							ELSE 0
						END AS count_op
					FROM
						tm_spb_item a
					INNER JOIN tm_spb b ON
						(b.id = a.id_document)
					WHERE
						b.i_status = '6'
						AND to_char(d_document, 'YYYYMM') = '$i_periode3' AND b.id_customer = '$idcustomer'
						AND b.id_company = '$this->id_company'
					GROUP BY
						1
				) AS x
				INNER JOIN tr_product_base y ON (y.id = x.id_product)
				GROUP BY 1,2 
			)
		SELECT
            DISTINCT c.i_product_base,
            e_product_basename,
            e.e_nama_kelompok,
            f.e_type_name ,
            0 AS n_quantity,
            0 AS n_quantity_sisa,
            '' AS e_remark,
            g.e_class_name,
            COALESCE(n_rata2, 0) AS n_rata2,
            bb.e_brand_name,
            cc.e_style_name,
            g.e_class_name,
            h.e_nama_divisi,
			COALESCE(i.v_price, 0) AS v_price
        FROM tr_product_base c 
        INNER JOIN tr_color d ON c.i_color = d.i_color AND c.id_company = d.id_company
        INNER JOIN tr_kelompok_barang e ON e.i_kode_kelompok = c.i_kode_kelompok AND c.id_company = e.id_company
        LEFT JOIN tr_class_product g ON g.id = c.id_class_product
        INNER JOIN tr_brand bb ON c.i_brand = bb.i_brand AND bb.id_company = c.id_company
        INNER JOIN tr_style cc ON cc.i_style = c.i_style AND c.id_company = cc.id_company
        LEFT JOIN tr_item_type f ON f.i_type_code = c.i_type_code AND c.id_company = f.id_company
        LEFT JOIN cte k ON k.i_product_base = c.i_product_base AND c.id_company = k.id_company
        LEFT JOIN tr_divisi_new h ON h.id = e.id_divisi
		LEFT JOIN tr_harga_jualbrgjd i ON i.id_product_base = c.id AND i.id_harga_kode = $id_kode_harga_default AND current_date BETWEEN d_berlaku AND coalesce(d_akhir, current_date)
        WHERE c.id_company = '$idcompany' AND c. f_status = TRUE AND c.i_kode_group_barang = 'GRB0003' AND c.f_hidden = 'f' $where_kategori_produksi ORDER BY 1 ASC";

		return $this->db->query($sql);
	}

	public function get_list_product_kategori_produksi($id_company, $i_kategori_produksi = null, $q = '')
	{
		$where_kategori_produksi = '';
		switch ((int) $i_kategori_produksi) {
			case $this->CLASS_PRODUCT_REGULER: {
					$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_reguler_product_id($id_company) . ")";
					break;
				}

			case $this->CLASS_PRODUCT_NEW: {
					$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_new_product_id($id_company) . ")";
					break;
				}

			case $this->CLASS_PRODUCT_STP: {
					$where_kategori_produksi = "AND c.id IN (" . $this->get_sql_class_stp_product_id($id_company) . ")";
					break;
				}

			/** default tampilkan semua */
			default:
				$where_kategori_produksi = "AND c.id = c.id";
				break;
		}

		$sql = <<<SQL
			SELECT 
				c.id, c.i_product_base, c.e_product_basename, e.e_color_name, f.e_size_name, f.e_remark
			FROM tr_product_base c
			INNER JOIN tr_product_wip d ON d.id_product_base = c.id
			INNER JOIN tr_color e ON e.i_color = c.i_color AND e.id_company = c.id_company
			LEFT JOIN tr_size f ON f.id = c.id_size
			WHERE c.id_company = '$id_company' 
			AND c.i_kode_group_barang = 'GRB0003' AND c.f_hidden = 'f' $where_kategori_produksi 
			AND (
				c.i_product_base ILIKE '%$q%' 
				OR c.e_product_basename ILIKE '%$q%'
				OR e.e_color_name ILIKE '%$q%'
				OR f.e_size_name ILIKE '%$q%'
				OR f.e_remark ILIKE '%$q%'
			)
			ORDER BY 3 ASC
		SQL;

		return $this->db->query($sql);
	}

	/** ketentuan validasi tambah forecast:
	 * FC utama 1x dibulan yg sama
	 * 
	 * forecast overbudget:
	 * FC Reguler 1x di bulan yg sama
	 * FC New Berkali-kali dibulan yg sama
	 * FC STP Berkali-kali
	 */
	public function validasi_tambah_forecast($id_customer, $periode, $i_kategori_produksi = null, $f_over_budget = null, $i_bagian = null)
	{
		/** forecast utama */
		if ($f_over_budget == null && $i_kategori_produksi == null || $i_kategori_produksi == '') {
			$and_where = '';
			if ($i_bagian != null) {
				$and_where = "AND i_bagian = '$i_bagian'";
			}
			$sql = <<<SQL
				SELECT * FROM tm_forecast_distributor 
				WHERE id_customer = $id_customer 
				AND periode = '$periode' 
				AND i_kategori_produksi IS NULL
				AND i_status IN ('1', '2', '3', '6') $and_where
			SQL;

			$query = $this->db->query($sql);
			return $query->num_rows() == 0;
		}

		/** forecast overbudget reguler 1x dibulan yg sama */
		/* if ((int) $i_kategori_produksi == $this->CLASS_PRODUCT_REGULER) {
			$sql = <<<SQL
				SELECT * FROM tm_forecast_distributor 
				WHERE id_customer = $id_customer 
				AND periode = '$periode' 
				AND i_kategori_produksi = $i_kategori_produksi
				AND i_status IN ('1', '2', '3', '6')
			SQL;
	
			$query = $this->db->query($sql);
			return $query->num_rows() == 0;
		} */

		/** forecast overbudget New berkali-kali dibulan yg sama */
		/** forecast overbudget STP berkali-kali */

		return true;
	}

	public function get_all_id_product_by_class($id_company = null, $i_kategori_produksi = 1, $asArray = false)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		if ((int) $i_kategori_produksi == 1) {
			$sql = $this->get_sql_class_reguler_product_id($id_company);
		}

		if ((int) $i_kategori_produksi == 2) {
			$sql = $this->get_sql_class_new_product_id($id_company);
		}

		if ((int) $i_kategori_produksi == 3) {
			$sql = $this->get_sql_class_stp_product_id($id_company);
		}

		$query = $this->db->query($sql);

		if ($asArray) {
			$result = [];
			foreach ($query->result() as $row) {
				$result[] = $row->id;
			}
			return $result;
		}

		return $query;
	}


	/** product reguler, atau class product 1 yg lebih dari 6 bulan / 180 hari */
	public function get_sql_class_reguler_product_id($id_company = null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		// return <<<SQL
		// 		SELECT DISTINCT id
		// 		FROM (
		// 			SELECT id FROM tr_product_base 
		// 			WHERE id_company = $id_company 
		// 			AND f_status = 't' AND id_class_product IN (2,3,4)
		// 			UNION ALL 
		// 			SELECT id
		// 			FROM tr_product_base WHERE id_company = $id_company
		// 			AND id_class_product = 1
		// 			AND (
		// 				ABS(	
		// 					to_char(d_daftar, 'YYYY-MM-DD')::date - to_char(now(), 'YYYY-MM-DD')::date
		// 				) > 180
		// 			)
		// 		) a
		// SQL;

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (2,3,4)
		SQL;
	}

	/** product new, dan tanggal daftar dalam rentang 6 bulan */
	public function get_sql_class_new_product_id($id_company = null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		// return <<<SQL
		// 		SELECT id 
		// 		FROM tr_product_base WHERE id_company = $id_company 
		// 		AND id_class_product = 1
		// 		AND (
		// 			to_char(now(), 'YYYY-MM-DD')::date BETWEEN 
		// 				to_char(d_daftar, 'YYYY-MM-DD')::date AND to_char(d_daftar, 'YYYY-MM-DD')::date + INTERVAL '6 Months' 
		// 		)
		// SQL;

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (1)
		SQL;
	}

	public function get_sql_class_stp_product_id($id_company = null)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		// return <<<SQL
		// 		SELECT id 
		// 		FROM tr_product_base WHERE id_company = $id_company 
		// 		AND id_class_product IN (5)
		// SQL;

		/* referensi dari tr_class_product */
		return <<<SQL
			SELECT DISTINCT id
			FROM tr_product_base 
			WHERE f_status = 't'
				AND id_company = $id_company
				AND id_class_product IN (5)
		SQL;
	}

	public function get_list_barang_template_overbudget($id_company = null, $i_kategori_produksi)
	{
		if ($id_company == null) {
			$id_company = $this->session->userdata('id_company');
		}

		$where_and = '';
		switch ($i_kategori_produksi) {
			case $this->CLASS_PRODUCT_REGULER: {
					$where_and = "AND a.id_class_product IN (2,3,4)";
					break;
				}

			case $this->CLASS_PRODUCT_NEW: {
					$where_and = "AND a.id_class_product IN (1)";
					break;
				}

			case $this->CLASS_PRODUCT_STP: {
					$where_and = "AND a.id_class_product IN (5)";
					break;
				}

			default:
				break;
		}

		$sql = <<<SQL
			SELECT a.id, a.i_product_base, a.e_product_basename,
					a.i_color, c.e_color_name, a.id_company, a.i_satuan_code, b.e_satuan_name, s.e_size_name AS e_size_remark
			FROM tr_product_base a
			LEFT JOIN tr_satuan b ON a.i_satuan_code = b.i_satuan_code AND a.id_company = b.id_company
			LEFT JOIN tr_color c ON a.i_color = c.i_color AND a.id_company = c.id_company
			LEFT JOIN tr_size s ON s.id = a.id_size
			WHERE a.id_company = '$id_company' AND a.f_status = true AND a.i_kode_group_barang = 'GRB0003' AND a.f_hidden = 'f' $where_and
			ORDER BY 3 asc
		SQL;

		return $this->db->query($sql, false);
	}

	public function is_document_overbudget_reguler($id)
	{
		$sql = "SELECT * FROM tm_forecast_distributor WHERE id = $id AND f_over_budget = 't' AND i_kategori_produksi IN ($this->CLASS_PRODUCT_REGULER, $this->CLASS_PRODUCT_NEW)";
		$query = $this->db->query($sql);

		if ($query->num_rows() >= 1) {
			return true;
		}

		return false;
	}

	public function is_document_overbudget($id)
	{
		$sql = "SELECT * FROM tm_forecast_distributor WHERE id = $id AND f_over_budget = 't'";
		$query = $this->db->query($sql);

		if ($query->num_rows() >= 1) {
			return true;
		}

		return false;
	}

	public function get_kode_harga_default($id_customer)
	{
		$sql = <<<SQL
			SELECT id_harga_kode
			FROM tr_customer WHERE id = $id_customer
		SQL;
		$query = $this->db->query($sql);

		if ($query->num_rows() >= 1) {
			return $query->row()->id_harga_kode;
		}

		return 0;
	}

	public function get_i_type_code($e_type_name = 'MARKETING')
	{
		$sql = "SELECT i_type FROM tr_type WHERE e_type_name = '$e_type_name'";
		return $this->db->query($sql);
	}
}
/* End of file Mmaster.php */
