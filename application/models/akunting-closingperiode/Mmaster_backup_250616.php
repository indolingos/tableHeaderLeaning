<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

	function data($i_menu, $folder, $dto){
        $periode = $dto;
        $periodeym = date('Ym', strtotime('01-'.$periode));
		$datatables = new Datatables(new CodeigniterAdapter);
		$datatables->query(
            "WITH closing AS (    
                SELECT b.id_closing AS status_closing, b.id_closing_transaction,
                    a.i_periode, b.f_open_closing AS status_open, b.i_closing_by, b.i_open_closing_by, b.d_closing, b.d_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE i_periode = '$periodeym' and a.id_company = $this->id_company
            )
            SELECT 
                a.id,
                a.i_closing_transaction,
                a.e_closing_transaction_name,
                b.status_closing,
                coalesce(b.status_open, false) status_open,
                case when b.d_closing is not null and b.i_closing_by is not null then
                    b.i_closing_by || ' at ' || to_char(b.d_closing, 'dd-mm-yyyy HH24:MM:SS')
                else '' end as closing_by,
                case when b.d_open_closing is not null and b.i_open_closing_by is not null then
                    b.i_open_closing_by || ' at ' || to_char(b.d_open_closing, 'dd-mm-yyyy HH24:MM:SS')
                else '' end as open_closing_by,
                '$periode' AS dto,
                $i_menu AS i_menu, 
                '$folder' AS folder 
            FROM tr_closing_transaction a
            LEFT JOIN closing b ON (b.id_closing_transaction = a.id)
            WHERE a.f_closing_transaction_status = 't'",
            FALSE);

        $datatables->edit('status_closing', function($data) {
            if ($data['status_closing'] != null) {
                $color  = 'success';
                $status = 'Sudah Closing';
            } else {
                $status = 'Belum Closing';
                $color  = 'danger';
            }
            $data = "<span class='label label-" . $color . "'>" . $status . "</span>";
            return $data;
        });

        $datatables->edit('status_open', function($data) {
            if ($data['status_open'] != 't') {
                $status = 'Tidak';
                $color  = 'danger';
            } else {
                $color  = 'success';
                $status = 'Open';
            }
            $data = "<span class='label label-" . $color . "'>" . $status . "</span>";
            return $data;
        });

        /** Cek Hak Akses, Apakah User Bisa Edit */
        $datatables->add('action', function ($data) {
            $id         = trim($data['id']);
            $kode         = trim($data['i_closing_transaction']);
            $name         = trim($data['e_closing_transaction_name']);
            $status_closing = $data['status_closing'];
            $status_open = $data['status_open'];
            $folder     = $this->global['folder'];
            $id_menu    = $data['i_menu'];
            $dto = $data['dto'];
            $data       = '';
            if($status_closing != null && $status_open == 'f' && check_role($id_menu, 3)) {
                $data      .= "<a href='#' onclick='sweetclosing(\"" . $folder . "\",\"" . $id . "\",\"" . $dto."\",\"open\",\"" . $name . "\");' title='Open Closing Periode $dto'><i class='ti-unlock text-primary fa-lg mr-3'></i></a>";
            } else {
                $data      .= "<a href='#' onclick='sweetclosing(\"" . $folder . "\",\"" . $id . "\",\"" . $dto."\",\"closing\",\"" . $name . "\");' title='Closing Periode $dto'><i class='ti-lock text-primary fa-lg mr-3'></i></a>";
            }
            return $data;
        });
        $datatables->hide('i_closing_transaction');
        $datatables->hide('dto');
        $datatables->hide('folder');
        $datatables->hide('i_menu');
        return $datatables->generate();
	}

    public function closing($id_closing_transaction, $dfrom, $periode)
    {
        /* TODO :
            1. INSERT/UDPATE ke tm_closing dan tm_closing item
            2. DELETE INSERT ke masing-masing module sesuai dengan idnya (utamakan module stock dulu) 
        */
        switch ($id_closing_transaction) {
            /* Pembelian */
            case 1:
                $this->closing_pembelian($id_closing_transaction, $periode);
                break;
            /* Penjualan */
            case 2:
                $this->closing_penjualan($id_closing_transaction, $periode);
                break;
            /* Kas/Bank */
            case 3:
                $this->closing_kasbank($id_closing_transaction, $periode);
                break;
            /* Stock Gudang */
            case 4:
                $this->closing_stock_gudang($id_closing_transaction, $periode);
                break;
            /* AP */
            case 5:
                $this->closing_ap($id_closing_transaction, $periode);
                break;
            /* AR */
            case 6:
                $this->closing_ar($id_closing_transaction, $periode);
                break;
            /* Stock Produksi */
            case 7:
                $this->closing_stock_produksi($id_closing_transaction, $periode);
                break;
            default:
                break;
        }
    }

    private function closing_pembelian($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        for ($i=0; $i < $numBulan; $i++) {
            $x = 1;
            $pawal = $awal;
            $interval = new DateInterval('P'.$x.'M');
            $da->add($interval);
            $pakhir = $da->format( 'Ym' );

            $x     = $pawal . '01';
            $awal  = date('Y-m-d', strtotime($x));
            $akhir = date('Y-m-t', strtotime($x));
            $id_closing = $this->db->query(
                "WITH cte AS(
                    INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                )
                select id from cte;"
            , false)->row()->id;
            
            $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
            $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                            VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                            /* from tr_closing_transaction a
                            order by 1,2; */"
            , false);
            $x++;
            $awal = $pakhir;
        }
    }

    private function closing_penjualan($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        for ($i=0; $i < $numBulan; $i++) {
            $x = 1;
            $pawal = $awal;
            $interval = new DateInterval('P'.$x.'M');
            $da->add($interval);
            $pakhir = $da->format( 'Ym' );

            $x     = $pawal . '01';
            $awal  = date('Y-m-d', strtotime($x));
            $akhir = date('Y-m-t', strtotime($x));
            $id_closing = $this->db->query(
                "WITH cte AS(
                    INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                )
                select id from cte;"
            , false)->row()->id;
            
            $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
            $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                            VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                            /* from tr_closing_transaction a
                            order by 1,2; */"
            , false);
            $x++;
            $awal = $pakhir;
        }
    }

    private function closing_kasbank($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        $bagian = $this->get_bagian_kasbank()->row();
        $coa = $this->get_coa_kasbank();
        
        for ($i=0; $i < $numBulan; $i++) {
            $x = 1;
            $pawal = $awal;
            $interval = new DateInterval('P'.$x.'M');
            $da->add($interval);
            $pakhir = $da->format( 'Ym' );

            $x     = $pawal . '01';
            $awal  = date('Y-m-d', strtotime($x));
            $akhir = date('Y-m-t', strtotime($x));

            if ($coa->num_rows()>0) {
                $id_closing = $this->db->query(
                    "WITH cte AS(
                        INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                    )
                    select id from cte;"
                , false)->row()->id;
                
                $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
                $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                                VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                                /* from tr_closing_transaction a
                                order by 1,2; */"
                , false);
                foreach ($coa->result() as $key) {
                    $this->db->query("DELETE FROM tm_mutasi_saldoawal_coa WHERE e_mutasi_periode = '$pakhir' and id_company = $this->id_company and i_bagian = '$bagian->i_bagian' and i_coa = '$key->i_coa'
                                    ", false);
                    $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_coa (id_company, i_bagian, e_mutasi_periode, i_coa, n_saldo_awal)
                            select $this->id_company, '$bagian->i_bagian', '$pakhir', i_coa, n_saldo_akhir from f_mutasi_coa($this->id_company, '$bagian->i_bagian', '$pawal', '$key->i_coa', '9999-01-01', '9999-12-31', '$awal', '$akhir') ;", false);
                }
            }
            $x++;
            $awal = $pakhir;
        }
    }

    private function closing_stock_gudang($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        $ibagian = $this->db->query("SELECT id, i_bagian, e_bagian_name, i_type FROM tr_bagian WHERE id_company = $this->id_company AND f_status = TRUE AND i_type IN ('01','02','03','04','09','23')");

        if($ibagian->num_rows() > 0) {
            for ($i=0; $i < $numBulan; $i++) {
                $x = 1;
                $pawal = $awal;
                $interval = new DateInterval('P'.$x.'M');
                $da->add($interval);
                $pakhir = $da->format( 'Ym' );
    
                $x     = $pawal . '01';
                $awal  = date('Y-m-d', strtotime($x));
                $akhir = date('Y-m-t', strtotime($x));
    
                $id_closing = $this->db->query(
                    "WITH cte AS(
                        INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                    )
                    select id from cte;"
                , false)->row()->id;
                
                $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
                $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                                VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                                /* from tr_closing_transaction a
                                order by 1,2; */"
                , false);

                
                foreach($ibagian->result() as $row) {
                    if (in_array($row->i_type, ['01','02','03','09','23'])) {
                        /*----------  Mutasi Material  ----------*/
                        $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_material WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                        $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                            SELECT a.id_company, '$row->i_bagian', '$pakhir', b.i_material, a.n_saldo_akhir, a.id_material
                            FROM f_mutasi_material_git ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian', '6', '') a
                            INNER JOIN tr_material b ON (b.id = a.id_material)
                            WHERE a.n_saldo_akhir >= 0
                            ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                        ");
                        if(in_array($row->i_type, ['01','02','03'])) {
                            /*----------  Update Harga Saldo Awal Material  ----------*/
                            $this->db->query("UPDATE tm_mutasi_saldoawal_base_material AS query
                                SET v_price = subquery.v_price
                                FROM (SELECT id_material, v_price
                                    FROM f_mutasi_material_rp_hitung($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') 
                                ) AS subquery
                                WHERE query.id_material = subquery.id_material AND query.e_mutasi_periode = '$pakhir' AND query.i_bagian = '$row->i_bagian' ;
                            ");
                        }
                    } else if($row->i_type == '04') {
                        /*----------  Mutasi Gudang Jadi  ----------*/
                        $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_jadi WHERE id_company = $this->id_company AND e_mutasi_periode = '$pakhir' AND i_bagian='$row->i_bagian'");
                        $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_jadi (id_company, i_bagian, e_mutasi_periode, i_product_base, n_saldo_awal, id_product_base, n_saldo_awal_repair, n_saldo_awal_gradeb)
                            SELECT a.id_company, '$row->i_bagian', '$pakhir', b.i_product_base, a.n_saldo_akhir, a.id_product_base, 0, a.n_saldo_akhir_gradeb 
                            FROM f_mutasi_stock_gudang_jadi_git ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                            INNER JOIN tr_product_base b ON (b.id = a.id_product_base)
                            WHERE a.n_saldo_akhir >= 0
                        ");
                    }
                }
                $x++;
                $awal = $pakhir;
            }
        }
    }

    private function closing_stock_produksi($id_closing_transaction, $dfrom) {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        $ibagian = $this->db->query("SELECT id, i_bagian, e_bagian_name, i_type FROM tr_bagian WHERE id_company = $this->id_company AND f_status = TRUE AND f_stok = 't' and f_stok_gudang = 'f'");

        if($ibagian->num_rows() > 0) {
            for ($i=0; $i < $numBulan; $i++) {
                $x = 1;
                $pawal = $awal;
                $interval = new DateInterval('P'.$x.'M');
                $da->add($interval);
                $pakhir = $da->format( 'Ym' );
    
                $x     = $pawal . '01';
                $awal  = date('Y-m-d', strtotime($x));
                $akhir = date('Y-m-t', strtotime($x));
    
                $id_closing = $this->db->query(
                    "WITH cte AS(
                        INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                    )
                    select id from cte;"
                , false)->row()->id;
                
                $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
                $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                                VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                                /* from tr_closing_transaction a
                                order by 1,2; */"
                , false);
                foreach($ibagian->result() as $row) {
                    /* i_type for closing production : ['07','08','26','09','10','12','23'] */
                    /**
                     * '07' => Cutting (Query upadte stok blm ada),
                     * '08' => Pengesettan,
                     * '09' => Pengadaan,
                     * '10' => Unit Jahit,
                     * '12' => Unit Packing,
                     * '23' => WIP,
                     * '26' => Mesin Warping (Query upadte stok blm ada)
                      */
                    
                    switch ($row->i_type) {
                        case '09':
                            /*----------  Mutasi Pengadaan  ----------*/
                            $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_pengadaan WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_pengadaan (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip)
                                SELECT a.id_company, '$row->i_bagian', '$pakhir', b.i_product_wip, a.n_saldo_akhir, a.id_product_wip
                                FROM f_exp_mutasi_pengadaan ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                                WHERE a.n_saldo_akhir >= 0
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                                "
                            );   
                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                                SELECT a.id_company, '$row->i_bagian', '$pakhir', b.i_material, a.n_saldo_akhir, a.id_material
                                FROM f_mutasi_material_pengadaan ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_material b ON (b.id = a.id_material)
                                WHERE a.n_saldo_akhir >= 0
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                            ");
                            break;
                        case '08':
                            /*----------  Mutasi Pengesettan  ----------*/
                            $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_pengesettan WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                            $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_base_pengesettan
                                (id_company, i_bagian, e_mutasi_periode, i_product_wip, id_panel_item, n_saldo_awal)
                                SELECT DISTINCT ON  (id_company, i_bagian, e_mutasi_periode, id_panel_item, i_product_wip) 
                                a.id_company, '$row->i_bagian' AS i_bagian, '$pakhir' AS e_mutasi_periode, b.i_product_wip, id_panel_item, n_saldo_akhir 
                                FROM f_mutasi_saldoawal_pengesettan($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_product_wip b ON (b.id = a.id_product_wip)
                                WHERE a.n_saldo_akhir >= 0
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_panel_item, i_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal");
                            break;
                        case '10':
                            /*----------  Mutasi Unit Jahit  ----------*/
                            $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_unitjahit WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_unitjahit (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                                SELECT a.id_company, '$row->i_bagian',  '$pakhir',  b.i_product_wip,  a.saldo_akhir, b.id, a.saldo_akhir_repair
                                FROM f_mutasi_unitjahit ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_product_base ab ON (ab.id = a.id_product_base)
                                /* INNER JOIN tr_product_wip b ON (
                                    b.i_product_wip = ab.i_product_wip AND ab.i_color = b.i_color AND b.id_company = ab.id_company AND b.id_size = ab.id_size
                                ) */
                                INNER JOIN tr_product_wip b ON (b.id_product_base = ab.id)
                                WHERE (a.saldo_akhir >= 0 OR a.saldo_akhir_repair >= 0)
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                            ");
                            break;
                        case '23':
                            /*----------  Mutasi WIP  ----------*/
                            $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_wip WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_wip (id_company, i_bagian, e_mutasi_periode, i_product_wip, n_saldo_awal, id_product_wip, n_saldo_awal_repair)
                                SELECT a.id_company, '$row->i_bagian',  '$pakhir',  b.i_product_wip,  a.n_saldo_akhir, b.id,  
                                    CASE 
                                        WHEN a.n_saldo_akhir_repair < 0 THEN 0
                                        ELSE a.n_saldo_akhir_repair
                                    END AS n_saldo_akhir_repair
                                FROM f_mutasi_wip ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_product_base ab ON (ab.id = a.id_product_base)
                                INNER JOIN tr_product_wip b ON (b.id_product_base = ab.id)
                                WHERE (a.n_saldo_akhir >= 0 OR a.n_saldo_akhir_repair >= 0)
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_wip) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                            ");

                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_material (id_company, i_bagian, e_mutasi_periode, i_material, n_saldo_awal, id_material)
                                SELECT a.id_company, '$row->i_bagian', '$pakhir', b.i_material, a.n_saldo_akhir, a.id_material
                                FROM f_mutasi_material_finishing ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian') a
                                INNER JOIN tr_material b ON (b.id = a.id_material)
                                WHERE a.n_saldo_akhir >= 0
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_material) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal
                            ");
                            break;
                        case '12':
                            /*----------  Mutasi Packing  ----------*/
                            $this->db->query("DELETE FROM tm_mutasi_saldoawal_base_unitpacking WHERE id_company = $this->id_company AND i_bagian = '$row->i_bagian' AND e_mutasi_periode = '$pakhir'");
                            $this->db->query("INSERT INTO tm_mutasi_saldoawal_base_unitpacking (id_company, i_bagian, e_mutasi_periode, n_saldo_awal, id_product_base, n_saldo_awal_repair)
                                SELECT id_company, '$row->i_bagian',  '$pakhir',  n_saldo_akhir,  id_product_base, n_saldo_akhir_repair
                                FROM f_mutasi_stock_packing ($this->id_company,'$pawal','9999-12-01','9999-12-31','$awal','$akhir','$row->i_bagian')
                                WHERE (n_saldo_akhir >= 0 OR n_saldo_akhir_repair >= 0) 
                                ON CONFLICT (id_company, i_bagian, e_mutasi_periode, id_product_base) DO UPDATE SET n_saldo_awal = EXCLUDED.n_saldo_awal, n_saldo_awal_repair = EXCLUDED.n_saldo_awal_repair
                            ");
                            break;
                        default:
                            break;
                    }
                }
                $x++;
                $awal = $pakhir;
            }
        }
    }

    private function closing_ap($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        for ($i=0; $i < $numBulan; $i++) {
            $x = 1;
            $pawal = $awal;
            $interval = new DateInterval('P'.$x.'M');
            $da->add($interval);
            $pakhir = $da->format( 'Ym' );

            $x     = $pawal . '01';
            $awal  = date('Y-m-d', strtotime($x));
            $akhir = date('Y-m-t', strtotime($x));

            $id_closing = $this->db->query(
                "WITH cte AS(
                    INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                )
                select id from cte;"
            , false)->row()->id;
            
            $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
            $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                            VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                            /* from tr_closing_transaction a
                            order by 1,2; */"
            , false);
            $this->db->query("DELETE FROM tm_mutasi_saldoawal_hutang WHERE id_company = $this->id_company AND e_mutasi_periode = '$pakhir'");
            $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_hutang (id_company, id_supplier, e_mutasi_periode, v_saldo_awal)
                    select id_company, id_supplier, '$pakhir', v_saldo_akhir from f_mutasi_hutang($this->id_company, '$pawal', '9999-12-01', '9999-12-31', '$awal', '$akhir',0,'6,11,12,13') ;", false);

            $this->db->query("DELETE FROM tm_mutasi_saldoawal_hutang_nota WHERE id_company = $this->id_company AND e_mutasi_periode = '$pakhir'");
            $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_hutang_nota (id_company, id_supplier, id_nota, e_mutasi_periode, v_saldo_awal, table_ref)
                    select id_company, id_supplier, id_nota, '$pakhir', v_saldo_akhir, table_ref from f_mutasi_hutang_nota_closing($this->id_company, '$pawal', '9999-12-01', '9999-12-31', '$awal', '$akhir') ;", false);
            $x++;
            $awal = $pakhir;
        }
    }

    private function closing_ar($id_closing_transaction, $dfrom)
    {
        if (strlen($dfrom) > 0) {
            $newdate = date('Y-m', strtotime($dfrom));
            $da = new DateTime($newdate.'-01');
        }else{
            $da = new DateTime(date('Y-m-01'));
        }
        $dt = new DateTime(date('Y-m-01'));
        $awal = $da->format('Ym');
        $akhir = $dt->format('Ym');

        $date       = date("Y-m-01");
        $timeStart  = strtotime($newdate.'-01');
        $timeEnd    = strtotime("$date");
        /*Menambah bulan ini + semua bulan pada tahun sebelumnya*/
        $numBulan   = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
        /*menghitung selisih bulan*/
        $numBulan   += date("m",$timeEnd)-date("m",$timeStart);
        $numBulan = $numBulan - 1;

        for ($i=0; $i < $numBulan; $i++) {
            $x = 1;
            $pawal = $awal;
            $interval = new DateInterval('P'.$x.'M');
            $da->add($interval);
            $pakhir = $da->format( 'Ym' );

            $x     = $pawal . '01';
            $awal  = date('Y-m-d', strtotime($x));
            $akhir = date('Y-m-t', strtotime($x));

            $id_closing = $this->db->query(
                "WITH cte AS(
                    INSERT INTO tm_closing(id_company, i_periode) VALUES ($this->id_company, '$pawal') on conflict (id_company, i_periode) do update set i_periode = excluded.i_periode RETURNING id
                )
                select id from cte;"
            , false)->row()->id;
            
            $this->db->query("DELETE FROM tm_closing_item where id_closing = $id_closing and id_closing_transaction = $id_closing_transaction");
            $this->db->query("INSERT INTO tm_closing_item(id_closing, id_company, id_closing_transaction, d_closing, i_closing_by, f_open_closing, d_open_closing, f_posting)
                            VALUES($id_closing, $this->id_company, $id_closing_transaction, now(), '$this->username', false, null, false)
                            /* from tr_closing_transaction a
                            order by 1,2; */"
            , false);
            $this->db->query("DELETE FROM tm_mutasi_saldoawal_piutang WHERE id_company = $this->id_company AND e_mutasi_periode = '$pakhir'");
            $this->db->query("INSERT INTO produksi.tm_mutasi_saldoawal_piutang (id_company, id_customer, e_mutasi_periode, v_saldo_awal)
                    select id_company, id_customer, '$pakhir', v_saldo_akhir from f_mutasi_piutang($this->id_company, '$pawal', '9999-12-01', '9999-12-31', '$awal', '$akhir') ;", false);
            $x++;
            $awal = $pakhir;
        }
    }

    public function open_closing($id_closing_transaction, $dfrom)
    {
        $this->db->query("UPDATE tm_closing_item a SET f_open_closing = 't', d_open_closing = now(), i_open_closing_by = '$this->username' FROM (
                select a.id, a.i_periode, b.id_closing_transaction, b.id as id_closing_item
                from tm_closing a
                inner join tm_closing_item b on b.id_closing = a.id
                where a.i_periode = '$dfrom' and b.id_closing_transaction = $id_closing_transaction and b.id_company = $this->id_company
            ) b where a.id = b.id_closing_item"
        , FALSE);
    }

    public function status($id){
        $this->db->select('f_status');
        $this->db->from('public.tr_departement');
        $this->db->where('i_departement', $id);
        $query = $this->db->get();
        if ($query->num_rows()>0) {
            $row    = $query->row();
            $status = $row->f_status;
            if ($status=='t') {
                $stat = 'f';
            }else{
                $stat = 't';
            }
        }
        $data = array(
            'f_status' => $stat 
        );
        $this->db->where('i_departement', $id);
        $this->db->update('public.tr_departement', $data);
    }

	public function cek_data($idept){
        $this->db->select('*');
        $this->db->from('public.tr_departement');
        $this->db->where('i_departement', $idept);

        return $this->db->get();
    }
    
    public function get_user(){
        $this->db->select('*');
        $this->db->from('tm_user');
        return $this->db->get();
    }

    public function insert($idept, $edept){
        $data = array(
            'i_departement'       => $idept,
            'e_departement_name'  => $edept,                  
        );

        $this->db->insert('public.tr_departement', $data);
    }

    public function update($idept, $edept){
        $data = array(
            'i_departement'       => $idept,
            'e_departement_name'  => $edept,
        );

        $this->db->where('i_departement', $idept);
        $this->db->update('public.tr_departement', $data);
    }

    public function get_coa_kasbank()
    {
        return $this->db->query(
            "SELECT b.i_coa
            from public.tr_rv_type a
            inner join tr_coa b on b.i_coa_ledger = a.i_coa_group
            where a.i_company = $this->id_company and a.f_rv_type_active = 't'"
        , false);
    }

    public function get_bagian_kasbank()
    {
        return $this->db->query(
            "SELECT a.i_bagian
            from tr_bagian a
            where a.id_company = $this->id_company and f_status = 't' and i_type = '13'
            limit 1"
        , false);
    }
}
/* End of file Mmaster.php */