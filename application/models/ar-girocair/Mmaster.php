<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    /*----------  DAFTAR DATA SPB  ----------*/    

    public function data($folder,$i_menu,$dfrom,$dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $id_company = $this->session->userdata('id_company');
        $sql_in_bagian = "SELECT i_bagian FROM tr_departement_cover WHERE i_departement = '$this->departement' AND username = '$this->username' AND id_company = $id_company";
        $cek = $this->db->query(
            "SELECT tb.i_bagian FROM tm_alokasi_kas a INNER JOIN tr_bagian tb ON tb.id = a.id_bagian WHERE i_status <> '5' AND a.id_company = $id_company
            AND i_bagian IN (
                $sql_in_bagian
            )"
        , FALSE);
        if ($this->departement=='1') {
            $bagian = "";
        }else{
            if ($cek->num_rows()>0) {                
                $i_bagian = $cek->row()->i_bagian;
                $bagian = "AND a.i_bagian = '$i_bagian' ";
            }else{
                $bagian = "AND a.i_bagian IN ($sql_in_bagian) ";
            }
        }

        $datatables = new Datatables(new CodeigniterAdapter);        
        $datatables->query(
            "SELECT
                a.d_giro as tgl,
                a.i_giro AS id,
                a.d_giro,
                a.i_giro_id,
                b.e_area AS e_area_name,
                c.i_customer || ' ~ ' || c.e_customer_name AS e_customer,  
                a.v_jumlah AS v_jumlah,
                w.i_rv_id as f_referensi,
                case when a.d_giro_cair notnull then 'Cair' when a.d_giro_tolak notnull then coalesce(x.e_alasan_tolak,'Tolak') else '' end as note,
                a.i_status_cair as i_status,
                e.e_status_name,
                e.label_color,
                f.i_level,
                l.e_level_name,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' as i_menu,
                '$folder' AS folder
            FROM
                tm_giro_masuk a
            INNER JOIN tr_area b ON
                (b.id = a.i_area)
            INNER JOIN tr_customer c ON
                (c.id = a.i_customer)
            INNER JOIN public.tm_user_area d ON
                (d.id_area = a.i_area
                    AND d.username = '$this->username' AND d.id_company = a.i_company)            
            INNER JOIN tr_status_document e
                ON (a.i_status_cair = e.i_status) 
            LEFT JOIN tr_menu_approve f ON
                (a.i_approve_urutan_cair = f.n_urut
                AND f.i_menu = '$i_menu')
            LEFT JOIN public.tr_level l ON
                (f.i_level = l.i_level)
            left join (
                SELECT
                    y.i_company,
                    y.e_rv_refference_type_name,
                    z.i_rv,
                    z.i_rv_id,
                    i_rv_refference
                from
                    tm_rv_item t
                    inner join tr_rv_refference_type y on (y.i_rv_refference_type = t.i_rv_refference_type)
                    inner join tm_rv z on (z.i_rv=t.i_rv)
                    WHERE z.i_company = '$this->company' AND y.f_giro = 't'
            ) w on (w.i_rv_refference=a.i_giro)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(coalesce(a.d_giro_cair,a.d_giro), 'yyyymm'))
            LEFT JOIN tr_alasan_tolak x ON (x.id = a.id_alasan_tolak)
            WHERE
                a.i_company = '$this->company'
                AND a.d_giro BETWEEN '$dfrom' AND '$dto'
                AND (a.d_giro_cair NOTNULL OR a.d_giro_tolak NOTNULL)
                AND a.i_bagian IN (
                    SELECT a.i_bagian
                        FROM tr_departement_cover a
                        WHERE i_departement = '$this->departement'
                            AND username = '$this->username'
                            AND a.id_company = '$this->company'
                )
            ORDER BY
                1 DESC"
        , FALSE);

        $datatables->edit('v_jumlah', function ($data) {
            return 'Rp.' . number_format($data['v_jumlah']);
        });

        /* $datatables->edit('e_status_name', function ($data) {
            return '<span class="label label-'.$data['label_color'].' label-rouded">'.$data['e_status_name'].'</span>';
        }); */
        $datatables->edit('e_status_name', function ($data) {
            $i_status = $data['i_status'];
            if ($i_status == '2') {
                $data['e_status_name'] = $data['e_status_name'] . ' ' . $data['e_level_name'];
            }
            return '<span class="label label-' . $data['label_color'] . ' label-rouded">' . $data['e_status_name'] . '</span>';
        });

        $datatables->add('action', function ($data) {
            $id          = trim($data['id']);
            // $idjenis     = trim($data['id_jenis_alokasi']);
            $i_menu      = $data['i_menu'];
            $folder      = $data['folder'];
            $i_status    = $data['i_status'];
            $dfrom       = $data['dfrom'];
            $dto         = $data['dto'];
            $id_closing  = $data['id_closing'];
            $data        = '';
            
            if(check_role($i_menu, 2)){
                $data .= "<a href=\"#\" title='Detail' onclick='show(\"$folder/cform/view/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-eye fa-lg text-success mr-3'></i></a>";
            }
            
            if($id_closing == null) {
                if (check_role($i_menu, 3)) {
                    if ($i_status == '1'|| $i_status == '2' || $i_status == '3' || $i_status == '7') {
                        $data .= "<a href=\"#\" title='Edit' onclick='show(\"$folder/cform/edit/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-3'></i></a>";
                    }
                }
    
                if (check_role($i_menu, 7) && ($i_status=='2')) {
                    $data .= "<a href=\"#\" title='Approve' onclick='show(\"$folder/cform/approval/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-check-box text-primary mr-3 fa-lg'></i></a>";
                }   
    
                if (check_role($i_menu, 4)  && ($i_status=='1')) {
                    $data .= "<a href=\"#\" title='Batal' onclick='statuschange(\"$folder\",\"$id\",\"9\",\"$dfrom\",\"$dto\",); return false;'><i class='ti-close text-danger fa-lg'></i></a>";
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
        $datatables->hide('i_status');
        $datatables->hide('i_level');
        $datatables->hide('e_level_name');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DAFTAR DATA GIRO  ----------*/    

    public function datareferensi($folder,$i_menu,$dfrom,$dto)
    {
        $dfrom = date('Y-m-d', strtotime($dfrom));
        $dto   = date('Y-m-d', strtotime($dto));
        $datatables = new Datatables(new CodeigniterAdapter);
        $datatables->query(
            "SELECT
                a.d_giro,
                a.i_giro,
                to_char(a.d_giro,
                'YYYYMM') AS i_periode,
                a.i_giro_id,
                b.e_area AS e_area_name,
                '[' || c.i_customer || '] - ' || c.e_customer_name AS e_customer,
                a.v_jumlah AS v_jumlah,
                k.id_closing,
                '$dfrom' AS dfrom,
                '$dto' AS dto,
                '$i_menu' AS i_menu,
                '$folder' AS folder
            FROM
                produksi.tm_giro_masuk a
            INNER JOIN produksi.tr_area b ON
                (b.id = a.i_area)
            INNER JOIN produksi.tr_customer c ON
                (c.id = a.i_customer)
            INNER JOIN public.tm_user_area d ON
                (d.id_area = a.i_area
                    AND a.i_company = d.id_company)
            LEFT JOIN public.tm_menu gg ON
                (gg.i_menu = '$this->i_menu')
            LEFT JOIN (
                SELECT b.id_closing, id_closing_transaction,
                a.i_periode, b.f_open_closing
                FROM tm_closing a
                INNER JOIN tm_closing_item b ON (b.id_closing = a.id)
                WHERE a.id_company = $this->company and b.f_open_closing = 'f'
            ) k ON (gg.id_closing_transaction = k.id_closing_transaction and k.i_periode = to_char(a.d_giro, 'yyyymm'))
            WHERE
                d.username = '$this->username'
                AND a.d_giro BETWEEN '$dfrom' AND '$dto'
                AND a.i_company = '$this->company'
                AND a.f_giro_batal = FALSE
                AND ((a.d_giro_cair ISNULL AND a.i_status_cair NOT IN ('2','6'))
                    OR (a.d_giro_tolak ISNULL 
                    AND a.i_status_cair NOT IN ('2','6')))
                AND a.i_status = '6'
            ORDER BY
                1 DESC"
        );

        $datatables->edit('v_jumlah', function ($data) {
            return 'Rp.' . number_format($data['v_jumlah']);
        });

        $datatables->add('action', function ($data) {
            $id       = trim($data['i_giro']);
            $i_menu   = $data['i_menu'];
            $folder   = $data['folder'];
            $dfrom    = $data['dfrom'];
            $dto      = $data['dto'];
            $id_closing      = $data['id_closing'];
            $data     = '';
            
            if(check_role($i_menu, 1) /* && $id_closing == null */){
                $data .= "<a href=\"#\" title='Tambah Giro Cair' onclick='show(\"$folder/cform/tambah/$id/$dfrom/$dto\",\"#main\"); return false;'><i class='ti-new-window'></i></a>";
            }

            return $data;
        });
        $datatables->hide('i_giro');
        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('dfrom');
        $datatables->hide('dto');
        $datatables->hide('id_closing');
        return $datatables->generate();
    }

    /*----------  DATA GIRO  ----------*/    
    public function getdataref($id)
    {
        return $this->db->query(
            "SELECT 
                a.*,
                b.id as id_area,
                b.i_area,
                b.e_area,
                c.i_customer,
                c.e_customer_name,
                d.i_dt_id,
                to_char(d.d_dt, 'DD FMMonth YYYY') AS d_dt
            FROM 
                tm_giro_masuk a
            INNER JOIN tr_area b ON 
                (b.id = a.i_area)
            INNER JOIN tr_customer c ON 
                (c.id = a.i_customer)
            LEFT JOIN tm_dt d ON 
                (d.i_dt = a.i_dt)
            WHERE i_giro = '$id'"
        );
    }

    /*----------  BAGIAN PEMBUAT SESUAI SESSION  ----------*/    

    public function bagian()
    {
        $this->db->select('a.id, a.i_bagian, e_bagian_name, i_type')->distinct();
        $this->db->from('tr_bagian a');
        $this->db->join('tr_departement_cover b','b.i_bagian = a.i_bagian','inner');
        $this->db->where('a.f_status', 't');
        $this->db->where('i_departement', $this->departement);
        $this->db->where('username', $this->username);
        $this->db->where('a.id_company', $this->company);
        $this->db->order_by('e_bagian_name');
        return $this->db->get();
    }

    /*----------  SIMPAN DATA HEADER ----------*/

    public function save()
    {
        $id             = $this->input->post('i_giro');
        $d_giro_terima  = formatYmd($this->input->post('d_giro_terima'));
        $d_giro_duedate = formatYmd($this->input->post('d_giro_duedate'));
        $f_giro_tolak   = $this->input->post('f_giro_tolak');
        $d_giro_cair    = $this->input->post('d_giro_cair');
        $itolak         = $this->input->post('itolak');
        $d_giro_cair    = ($d_giro_cair == '' || $d_giro_cair == null) ? null : formatYmd($d_giro_cair);
        $f_cair         = ($d_giro_cair == '' || $d_giro_cair == null) ? FALSE : TRUE;
        $d_giro_tolak   = ($f_giro_tolak == 'on') ? formatYmd($this->input->post('d_giro_tolak')) : null;
        $f_tolak        = ($f_giro_tolak == 'on') ? TRUE : FALSE;
        $i_tolak        = ($f_giro_tolak == 'on') ? $itolak : null;
        $d_giro_cair    = ($f_giro_tolak == 'on') ? null : $d_giro_cair;
        $table = array(
            'd_giro_terima'     => $d_giro_terima,
            'd_giro_duedate'    => $d_giro_duedate,
            'd_giro_cair'       => $d_giro_cair,
            'd_giro_tolak'      => $d_giro_tolak,
            'f_giro_tolak'      => $f_tolak,
            'f_giro_cair'       => $f_cair,
            'd_entry_cair'      => current_datetime(),
            'i_status_cair'     => 1,
            'id_alasan_tolak'   => $i_tolak,
        );
        $this->db->where('i_giro', $id);
        $this->db->update('tm_giro_masuk', $table);
    }

    /** Get Data Untuk Edit */
    public function get_data($id)
    {
        return $this->db->query("SELECT 
                a.*,
                b.i_area_id,
                b.e_area_name,
                c.i_customer_id,
                c.e_customer_name,
                d.i_dt_id,
                to_char(d.d_dt, 'DD')||' '||trim(to_char(d.d_dt, 'Month'))||' '||to_char(d.d_dt, 'YYYY') AS d_dt
            FROM 
                tm_giro_masuk a
            INNER JOIN tr_area b ON 
                (b.i_area = a.i_area)
            INNER JOIN tr_customer c ON 
                (c.i_customer = a.i_customer)
            LEFT JOIN tm_dt d ON 
                (d.i_dt = a.i_dt)
            WHERE i_giro = '$id'
        ", FALSE);
    }

    private function change_status_insert_menu_approve($id, $i_menu, $i_level, $username)
    {
        $now = date('Y-m-d');

        $sql = "INSERT INTO tm_menu_approve 
                    (i_menu, i_level, i_document, e_approve, d_approve, e_database) 
                VALUES
                    ('$i_menu','$i_level','$id','$username','$now','tm_giro_masuk')";

        $this->db->query($sql, FALSE);
    }

    private function change_status_get_status_approval($id, $i_menu)
    {
        $sql = "SELECT b.i_menu, a.i_approve_urutan_cair as i_approve_urutan, coalesce(max(b.n_urut),1) as n_urut 
            FROM tm_giro_masuk a
            JOIN tr_menu_approve b on (b.i_menu = '$i_menu')
            WHERE a.i_giro = '$id'
            GROUP BY 1,2";

        return $this->db->query($sql, FALSE);
    }

    private function change_status_delete_approval($id, $i_menu, $i_level)
    {
        $sql = "DELETE FROM tm_menu_approve
                WHERE i_menu = '$i_menu' AND i_level = '$i_level' AND i_document = '$id'";

        $this->db->query($sql, FALSE);
    }

    public function changestatus($id, $istatus)
    {
        $approval = $this->change_status_get_status_approval($id, $this->i_menu)->row();

        $data = [
            'i_status_cair' => $istatus
        ];        
            
        /** change request */
        if ($istatus == '3') {
            if ($approval->i_approve_urutan - 1 != 0) {
                $data = [
                    'i_approve_urutan_cair' => $approval->i_approve_urutan - 1
                ];
            } 
            $this->change_status_delete_approval($id, $this->i_menu, $this->i_level);
        }
        
        /** approve */
        if ($istatus == '6') {
            $data = [
                'i_approve_urutan_cair' => $approval->i_approve_urutan + 1,
            ];

            if ($approval->i_approve_urutan + 1 > $approval->n_urut) {
                $data = [
                    'i_status_cair' => $istatus,
                    'i_approve_urutan_cair' => $approval->i_approve_urutan + 1,
                    'e_approve_cair' => $this->username,
                    'd_approve_cair' => date('Y-m-d'),
                ];

                /** update nota dan voucher */
                // $this->update_action_approve($id);
            } 

            $this->change_status_insert_menu_approve($id, $this->i_menu, $this->i_level, $this->username);
        }        

        $this->db->where('i_giro', $id);
        $this->db->update('tm_giro_masuk', $data);
    }

    private function update_action_approve($id)
    {
        $all_item = $this->data_detail($id);

        foreach($all_item->result() as $item) {
            $id_nota = $item->id_nota;
            $v_jumlah = $item->v_jumlah;
            $e_remark = $item->e_remark;
            $this->db->query("UPDATE tm_nota_penjualan SET v_sisa = v_sisa - '$v_jumlah', e_remark = '$e_remark' WHERE id = '$id_nota' ", FALSE);

            $i_rv_item = $item->i_rv_item;
            $this->db->query("UPDATE tm_rv_item SET v_rv_saldo = v_rv_saldo - '$v_jumlah' WHERE i_rv_item = '$i_rv_item' ", FALSE);
        }
    }

    private function runningnumber_rv($thbl, $tahun, $i_bagian, $i_area, $i_rv_type, $i_coa, $id)
    {
        if (strlen($i_bagian) > 0 && strlen($i_area) > 0 && strlen($i_rv_type) > 0 && strlen($i_coa) > 0) {
            $cek = $this->db->query(
                "SELECT substring(i_rv_id, 1, 2) AS kode 
            FROM tm_rv WHERE i_status <> '5' 
            AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
            AND i_area = '$i_area' AND i_rv_type = '$i_rv_type' AND i_coa = '$i_coa' ORDER BY i_rv DESC LIMIT 1"
            );

            if ($cek->num_rows() > 0) {
                $kode = $cek->row()->kode;
            } else {
                $kode = 'RV';
            }
            if (strlen($id) > 0) {
                $query = $this->db->query(
                    "SELECT max(substring(i_rv_id, 9, 4)) AS max FROM tm_rv WHERE to_char (d_rv, 'yymm') = '$thbl' 
                AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
                AND i_area = '$i_area' AND i_rv_type = '$i_rv_type' AND i_coa = '$i_coa' AND i_rv_id ILIKE '%$kode%' AND i_rv <> '$id' "
                );
            } else {
                $query = $this->db->query(
                    "SELECT max(substring(i_rv_id, 9, 4)) AS max FROM tm_rv WHERE to_char (d_rv, 'yymm') = '$thbl' 
                AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
                AND i_area = '$i_area' AND i_rv_type = '$i_rv_type' AND i_coa = '$i_coa' AND i_rv_id ILIKE '%$kode%'"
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
                $number = $kode . "-" . $thbl . "-" . $number;
                return $number;
            }
        } else {
            return "RV-$thbl-0001";
        }
    }

    public function runningnumber_pv($thbl, $tahun, $i_bagian, $i_area, $i_pv_type, $i_coa, $id)
    {
        if (strlen($i_bagian) > 0 && strlen($i_area) > 0 && strlen($i_pv_type) > 0 && strlen($i_coa) > 0) {
            $cek = $this->db->query(
                "SELECT substring(i_pv_id, 1, 2) AS kode 
            FROM tm_pv WHERE i_status <> '5' 
            AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
            AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' ORDER BY i_pv DESC LIMIT 1"
            );

            if ($cek->num_rows() > 0) {
                $kode = $cek->row()->kode;
            } else {
                $kode = 'PV';
            }
            if (strlen($id) > 0) {
                $query = $this->db->query(
                    "SELECT max(substring(i_pv_id, 9, 4)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl' 
                AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
                AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%' AND i_pv <> '$id' "
                );
            } else {
                $query = $this->db->query(
                    "SELECT max(substring(i_pv_id, 9, 4)) AS max FROM tm_pv WHERE to_char (d_pv, 'yymm') = '$thbl' 
                AND i_status <> '5' AND i_bagian = '$i_bagian' AND i_company = '$this->company' 
                AND i_area = '$i_area' AND i_pv_type = '$i_pv_type' AND i_coa = '$i_coa' AND i_pv_id ILIKE '%$kode%'"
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
                $number = $kode . "-" . $thbl . "-" . $number;
                return $number;
            }
        } else {
            return "PV-$thbl-0001";
        }
    }

    public function create_bank() {
        $i_bagian = $this->db->query("SELECT i_bagian FROM tr_bagian WHERE id_company = '$this->company' AND f_status = TRUE AND i_type = '06';")->row()->i_bagian;
        $i_rv_type = $this->db->query("SELECT i_rv_type FROM public.tr_rv_type WHERE i_company = '$this->company' AND f_kas_bank = TRUE;")->row()->i_rv_type;
        $i_rv_refference_type = $this->db->query("SELECT i_rv_refference_type FROM public.tr_rv_refference_type WHERE i_company = '$this->company' AND f_giro = TRUE;")->row()->i_rv_refference_type;
        $i_giro = $this->input->post('i_giro');
        $i_coa_bank = $this->input->post('i_coa_bank');
        $i_coa_item = $this->input->post('i_coa_item');
        $coa = $this->db->query("SELECT id, e_coa_name FROM tr_coa WHERE i_coa = '$i_coa_item'")->row();
        $i_area = $this->input->post('i_area');
        $v_value = $this->input->post('v_rv');
        $d_document = formatYmd($this->input->post('d_document'));
        $i_rv_id = $this->runningnumber_rv(date('ym'), date('Y'), $i_bagian, $i_area, $i_rv_type, $i_coa_bank, $id='');

        /* MASUK BANK */
        $this->db->query(
            "WITH id AS (
                SELECT COALESCE (max(i_rv),0)+1 AS i_rv
                FROM tm_rv 
            ), rv AS (
                INSERT INTO produksi.tm_rv
                (i_rv, i_company, i_bagian, i_rv_id, i_rv_type, i_area, i_coa, d_rv, v_rv, e_remark, i_status, e_approve, d_approve)
                VALUES
                ((SELECT i_rv FROM id),'$this->company','$i_bagian', '$i_rv_id', '$i_rv_type','$i_area','$i_coa_bank', current_date,'$v_value','Giro Tidak Ada Saldo','6','system',current_date)
            )
            INSERT INTO produksi.tm_rv_item
            (i_rv, i_area, i_coa, d_bukti, e_coa_name, v_rv, v_rv_saldo, e_remark, n_item_no, i_rv_refference_type, i_rv_refference)
            VALUES
            ((SELECT i_rv FROM id), '$i_area', '$coa->id', '$d_document', '$coa->e_coa_name', '$v_value', '$v_value', 'Giro', 1, '$i_rv_refference_type', '$i_giro');
            "
        );

        $i_pv_type = $this->db->query("SELECT i_pv_type FROM public.tr_pv_type WHERE i_company = '$this->company' AND f_kas_bank = TRUE;")->row()->i_pv_type;
        $i_pv_id = $this->runningnumber_pv(date('ym'), date('Y'), $i_bagian, $i_area, $i_pv_type, $i_coa_bank, $id='');
        // $i_pv_refference_type = $this->db->query("SELECT i_pv_refference_type FROM public.tr_pv_refference_type WHERE i_company = '$this->company' AND f_giro = TRUE;")->row()->i_pv_refference_type;
        /* KELUAR BANK */
        $this->db->query(
            "WITH id AS (
                SELECT COALESCE (max(i_pv),0)+1 AS i_pv
                FROM tm_pv 
            ), pv AS (
                INSERT INTO produksi.tm_pv
                (i_pv, i_company, i_bagian, i_pv_id, i_pv_type, i_area, i_coa, d_pv, v_pv, e_remark, i_status, e_approve, d_approve)
                VALUES
                ((SELECT i_pv FROM id),'$this->company','$i_bagian', '$i_pv_id', '$i_pv_type','$i_area','$i_coa_bank', current_date,'$v_value','Giro Tidak Ada Saldo','6','system',current_date)
            )
            INSERT INTO produksi.tm_pv_item
            (i_pv, i_area, i_coa, d_bukti, e_coa_name, v_pv, v_pv_saldo, e_remark, n_item_no)
            VALUES
            ((SELECT i_pv FROM id), '$i_area', '$coa->id', '$d_document', '$coa->e_coa_name', '$v_value', '$v_value', 'Giro', 1);
            "
        );

        
        return $i_rv_id;
    }
}
/* End of file Mmaster.php */