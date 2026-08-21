<?php
use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Api extends REST_Controller
{

    public function __construct()
    {
        // Construct the parent class
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        date_default_timezone_set('Asia/Jakarta');
        $this->api_key = 'c3bb2d80-0bd4-4e0a-9f7d-54e3e07f15e1';
        /* $this->load->library('upload');
        $this->load->database('rest_database_group', TRUE); */
        $this->api_key = 'c3bb2d80-0bd4-4e0a-9f7d-54e3e07f15e1';
    }

    public function index_get()
    {
        echo 'HAI API';
    }

    public function trace_post()
    {
        $id = str_replace("'", "", htmlspecialchars(strtoupper($this->post('keyword')), ENT_QUOTES));

        $query = array();
        $key = 0;

        $head = $this->db->query("
            with cte as (
                select array[UPPER(e.name) , a.id , b.i_product_base, b.e_product_basename, c.e_color_name, d.e_brand_name] as datas from tr_proses a
                inner join tr_product_base b on (a.id_product_base = b.id) 
                inner join tr_color c on (b.i_color = c.i_color and b.id_company = c.id_company)
                inner join tr_brand d on (b.i_brand = d.i_brand and b.id_company = d.id_company)
                inner join public.company e on (b.id_company = e.id)
                where a.id = '$id'
            )
            SELECT un1.val::text as labels, un2.val::text as datas
            FROM unnest(ARRAY['Perusahaan', 'ID Barcode', 'Kode Produk', 'Nama Produk', 'Warna', 'Brand']) WITH ORDINALITY un1 (val, ord)
            INNER JOIN unnest((select datas from cte)) WITH ORDINALITY un2 (val, ord) ON un2.ord = un1.ord;
        ");
        if ($head->num_rows() > 0 ) {
            foreach ($head->result() as $row) {
               $query['head'][$key]['labels'] = $row->labels;
               $query['head'][$key]['datas'] = $row->datas;
               $key++;
            }
        }

        $key=0;
        $pengadaanA = $this->db->query("
            with cte as (
                select array[coalesce(b.d_update, b.d_entry)::text, b.i_keluar_pengadaan , to_char(b.d_keluar_pengadaan,'DD FMMonth YYYY') , 
                c.e_bagian_name, b.e_approve, to_char(b.d_approve,'DD FMMonth YYYY')] as datas from tr_proses a 
                inner join tm_keluar_pengadaan b on (a.id_keluar_pengadaan  = b.id)
                inner join tr_bagian c on (b.i_tujuan = c.i_bagian and b.id_company = c.id_company)
                where a.id = '$id'
            )
            SELECT un1.val::text as labels, un2.val::text as datas
            FROM unnest(ARRAY['Date Created', 'No. Dokumen', 'Tgl. Dokumen', 'Tujuan', 'Approve', 'Tgl. Approve']) WITH ORDINALITY un1 (val, ord)
            INNER JOIN unnest((select datas from cte)) WITH ORDINALITY un2 (val, ord) ON un2.ord = un1.ord;
        ");
        if ($pengadaanA->num_rows() > 0 ) {
            foreach ($pengadaanA->result() as $row) {
               $query['pgdA'][$key]['labels'] = $row->labels;
               $query['pgdA'][$key]['datas'] = $row->datas;
               $key++;
            }
        }







        if (sizeof($query) > 0) {
            $this->response([
                'status' => true,
                'message' => 'Data Ditemukan',
                'data' => $query,
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Data Tidak Ditemukan',
                'data' => [],
            ], REST_Controller::HTTP_OK);
        }
    }



    public function imove_old_post()
    {
        $id = str_replace("'", "", htmlspecialchars(strtoupper($this->post('keyword')), ENT_QUOTES));
        $i_nik = str_replace("'", "", htmlspecialchars(strtoupper($this->post('nik')), ENT_QUOTES));
        // $id = '13'; //BCL
        // $i_nik = '180709001';
        //$id = '227'; //Support

        $event = $this->load->database('event', TRUE);
        $query = $event->query("
            select id, e_participant_name, idcabang , f_support, e_participant_company from tr_participant where id = '$id'
        ");

        if ($query->num_rows() > 0) {

            $idevent = $event->query(" select id from tm_event where current_date between d_event_start and d_event_finish and f_event_cancel = false limit 1
            ")->row();

            if ($idevent) {
                $idcabang = $query->row()->idcabang;
                $f_support = $query->row()->f_support;
                $id_participant = $query->row()->id;
                $e_participant_company = $query->row()->e_participant_company;
                $idevent = $idevent->id;

                $cte = "
                    with karyawan as (
                         select 
                            case when a.support = true and cb.idcabang <> 40 then NULL
                            else cb.idcabang 
                            end as idcabang
                         ,cb.nama as pt, a.support, a.iduser, 
                         a.nama, a.i_nik from karyawan a
                         inner join public.user b on (a.iduser = b.iduser)
                         inner join public.level c on (b.idlevel = c.idlevel)
                         inner join cabang cb on (c.idcabang = cb.idcabang)
                         where resign = 'false' and cb.idcabang <> 1
                         order by 1,2,5
                    )
                ";

                $where = '';
                if ($idcabang != null) {
                    $where = " And idcabang = '$idcabang' ";
                } else {
                    $where = " And idcabang is null ";
                    $idcabang = 'NULL';
                }

                $datanik = $event->query(" 
                    $cte
                    select initcap(nama) as nama, support from karyawan where i_nik = '$i_nik' $where

                ")->row();

                if ($datanik) {

                    $nama = $datanik->nama;
                    $support = $datanik->support;

                    $cekbarcodenik = $event->query(" 
                        select * from tm_event_checkin where id_event = '$idevent' and id_participant = '$id_participant'
                    ")->row();

                    // $event->query("
                    //         INSERT INTO public.tm_event_checkin_log (id_event, id_participant, idcabang, f_support, i_nik, d_checkin)
                    //         VALUES($idevent, $id_participant, $idcabang, '$support', '$i_nik', now() at time zone 'Asia/Jakarta');
                    //     ");

                    if ($cekbarcodenik) {
                        $old_i_nik = $cekbarcodenik->i_nik;

                        if ($i_nik == $old_i_nik) {
                            $this->response([
                                'status' => false,
                                'message' => 'Anda Sudah Melakukan Scan, Silahkan Masuk ',
                            ], REST_Controller::HTTP_OK);
                        } else {

                            $cekbarcodenik = $event->query(" 
                                select * from tm_event_checkin_log where id_event = '$idevent' and i_nik = '$i_nik' $where limit 1
                            ")->row();

                            if ($cekbarcodenik) {
                                $this->response([
                                    'status' => false,
                                    'message' => 'Anda Sudah Melakukan Scan, Silahkan Masuk aja',
                                ], REST_Controller::HTTP_OK);
                            } else {
                                // echo $idcabang;
                                $where = '';
                                if ($idcabang == null || $idcabang == 'NULL' || $idcabang == NULL) {
                                    $where = " And a.idcabang is null ";
                                } else {
                                    $where = " And a.idcabang = '$idcabang' ";
                                }

                                $datakuota = $event->query("
                                    WITH cte as (
                                        select distinct idcabang, e_participant_company, n_kuota from tr_participant order by 1,2
                                    )
                                    select a.*, coalesce(b.total,0) + 1 as total from cte a
                                    left join (
                                        select idcabang, count(i_nik) as total from (
                                            select distinct idcabang, i_nik from tm_event_checkin_log where id_event = 1 
                                        ) as x
                                        group by 1
                                    ) as b on (a.idcabang = b.idcabang OR (a.idcabang IS NULL AND b.idcabang IS NULL))
                                    where e_participant_company = e_participant_company $where
                                ")->row();

                                if ($datakuota->total > $datakuota->n_kuota) {
                                    $this->response([
                                        'status' => false,
                                        'message' => 'Kuota '.$datakuota->e_participant_company.' Sudah Penuh ',
                                    ], REST_Controller::HTTP_OK);
                                } else {
                                    $event->query("
                                        INSERT INTO public.tm_event_checkin_log (id_event, id_participant, idcabang, f_support, i_nik, d_checkin)
                                        VALUES($idevent, $id_participant, $idcabang, '$support', '$i_nik', now() at time zone 'Asia/Jakarta');
                                    ");
                                    $this->response([
                                        'status' => true,
                                        //'message' => 'Anda Peserta Ke '. $datakuota->total . ', Silahkan Masuk',
                                        'message' => 'Akses Diterima, '.$nama ,
                                    ], REST_Controller::HTTP_OK);
                                }


                            }

                            // $sudahada = $event->query(" 
                            //     $cte
                            //     select nama from karyawan where i_nik = '$old_i_nik'
                            // ")->row();

                            // if ($sudahada) {
                            //     $sudahada = $sudahada->nama;
                            // } else {
                            //     $sudahada = '';
                            // }

                            // $this->response([
                            //     'status' => false,
                            //     'message' => 'Tiket Anda Sudah Tidak Berlaku , pernah di gunakan '.$sudahada,
                            // ], REST_Controller::HTTP_OK);
                        }

                    } else {
                        $event->query("
                            INSERT INTO public.tm_event_checkin (id_event, id_participant, idcabang, f_support, i_nik, d_checkin)
                            VALUES($idevent, $id_participant, $idcabang, '$support', '$i_nik', now() at time zone 'Asia/Jakarta') on conflict(id_event, id_participant) do nothing;
                        ");
                        $event->query("
                            INSERT INTO public.tm_event_checkin_log (id_event, id_participant, idcabang, f_support, i_nik, d_checkin)
                            VALUES($idevent, $id_participant, $idcabang, '$support', '$i_nik', now() at time zone 'Asia/Jakarta');
                        ");
                        $this->response([
                            'status' => true,
                            'message' => 'Akses Diterima, '.$nama ,
                        ], REST_Controller::HTTP_OK);
                    }

                } else {
                    $this->response([
                        'status' => false,
                        'message' => 'NIK Tidak Ditemukan Di '.$e_participant_company ,
                    ], REST_Controller::HTTP_OK);
                }

                // $event->query("
                //     INSERT INTO public.tm_event_checkin (id_event, id_participant, d_checkin) VALUES($idevent, $id_participant, now() at time zone 'Asia/Jakarta') on conflict(id_event, id_participant) do nothing;
                // ");

                // $event->query("
                //     INSERT INTO public.tm_event_checkin_log (id_event, id_participant, d_checkin) VALUES($idevent, $id_participant, now() at time zone 'Asia/Jakarta');
                // ");
                // // echo "". $id_participant . $idevent;
                // $this->response([
                //     'status' => true,
                //     'message' => $query->row()->e_participant_name,
                // ], REST_Controller::HTTP_OK);

                var_dump($datanik);

            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Event Tidak Ditemukan',
                ], REST_Controller::HTTP_OK);
            }
            
        } else {
            $this->response([
                'status' => false,
                'message' => 'Barcode Tidak Ditemukan',
            ], REST_Controller::HTTP_OK);
        }
    }


    public function imove_post()
    {
        $id = str_replace("'", "", htmlspecialchars(strtoupper($this->post('keyword')), ENT_QUOTES));

        //$id = '210802001165';
        $event = $this->load->database('event', TRUE);
        $query = $event->query("
            select id, e_company, e_name, e_ruangan from tr_participant_new where id = '$id'
        ");

        if ($query->num_rows() > 0) {

            $idevent = $event->query(" select id from tm_event where current_date between d_event_start and d_event_finish and f_event_cancel = false limit 1
            ")->row();

            if ($idevent) {
                $id_participant = $query->row()->id;
                $e_company = $query->row()->e_company;
                $e_name = $query->row()->e_name;
                $e_ruangan = $query->row()->e_ruangan;
                $idevent = $idevent->id;

                $event->query("
                    INSERT INTO public.tm_event_checkin_new (id_event, id_participant, d_checkin) VALUES($idevent, $id_participant, now()) on conflict(id_event, id_participant) do nothing;
                ");

                $this->response([
                    'status' => true,
                    'message' => 'Akses Diterima, '.$e_name .'. Silahkan Masuk Ke Ruangan '. $e_ruangan ,
                ], REST_Controller::HTTP_OK);

            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Event Tidak Ditemukan',
                ], REST_Controller::HTTP_OK);
            }
            
        } else {
            $this->response([
                'status' => false,
                'message' => 'QR Code Tidak Ditemukan, Silahkan tanyakan kepada panitia',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function getDataBy_Barcode_post()
    {
        $id_barcode = str_replace("'", "", htmlspecialchars(strtoupper($this->post('id_barcode')), ENT_QUOTES));
        $api_key = $this->post('api_key');
        $key = $this->db->query("select id from public.company where api_key = '$api_key';");

        if ($key->num_rows() > 0 ) {
            $data = $this->db->query("
                SELECT b.i_product_base as i_product, b.e_product_basename as e_product_name, c.e_color_name, c.i_color from produksi.tr_proses a 
                inner join produksi.tr_product_base b on (a.id_product_base = b.id)
                inner join produksi.tr_color c on (b.i_color = c.i_color and b.id_company = c.id_company)
                where a.id = '$id_barcode'
            ");

            if ($data->num_rows() > 0 ) {
                $this->response([
                    'status' => true,
                    'message' => 'Data Ditemukan',
                    'data' => $data->result_array(),
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Barcode Tidak Ditemukan',
                ], REST_Controller::HTTP_OK);
            }
        } else {
             $this->response([
                'status' => false,
                'message' => 'API Key Tidak Valid',
            ], REST_Controller::HTTP_OK);
        }
    }

    public function getDataBy_Barcode_get()
    {
        $id_barcode = str_replace("'", "", htmlspecialchars(strtoupper($this->get('id_barcode')), ENT_QUOTES));
        $api_key = $this->get('api_key');
        $key = $this->db->query("select id from public.company where api_key = '$api_key';");

        if ($key->num_rows() > 0 ) {
            $data = $this->db->query("
                SELECT b.i_product_base as i_product, b.e_product_basename as e_product_name, c.e_color_name, c.i_color from produksi.tr_proses a 
                inner join produksi.tr_product_base b on (a.id_product_base = b.id)
                inner join produksi.tr_color c on (b.i_color = c.i_color and b.id_company = c.id_company)
                where a.id = '$id_barcode'
            ");

            if ($data->num_rows() > 0 ) {
                $this->response([
                    'status' => true,
                    'message' => 'Data Ditemukan',
                    'data' => $data->result_array(),
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'Barcode Tidak Ditemukan',
                ], REST_Controller::HTTP_OK);
            }
        } else {
             $this->response([
                'status' => false,
                'message' => 'API Key Tidak Valid',
            ], REST_Controller::HTTP_OK);
        }
    }


    public function revisi_order_makloon_post()
    {
        $api_key = $this->post('api_key');
        $i_document_om = $this->post('i_document_om');
        $table_name = $this->post('table_name');
        $i_company = $this->post('i_company');
        $i_company_customer = $this->post('i_company_customer');
        $f_batal = $this->post('f_batal');

        if($api_key != '' && $api_key != null) {
            if($api_key == $this->api_key) {
                if($i_document_om != '' && $table_name != '' && $i_company != '' && $i_company_customer != '' && $f_batal != '') {
                    $res_db_link = $this->db->query("SELECT * FROM produksi.tr_link_db WHERE id_company_from = '$i_company_customer' AND id_company_unity = '$i_company'");
                    if($res_db_link->num_rows() > 0) {
                        $id_company = $res_db_link->row()->id_company_tujuan;
                        $sql = <<<SQL
                            SELECT id, id_company, i_document, id_document_ref, table_name FROM produksi.$table_name
                            WHERE i_document = '$i_document_om'
                            AND id_company = '$id_company'
                            AND i_status = '6'
                        SQL;
                        $res_dok_om = $this->db->query($sql);
                        if($res_dok_om->num_rows() > 0) {
                            $id_om = $res_dok_om->row()->id;
                            $id_document_ref = $res_dok_om->row()->id_document_ref;
                            $table_name_ref = $res_dok_om->row()->table_name;
                            $this->db->trans_begin();
                            $this->execute_update_dokumen_om_sj_keluar($table_name, $table_name_ref, $id_om, $id_document_ref, $f_batal);
                            if ($this->db->trans_status() === FALSE) {
                                $this->db->trans_rollback();
                                $this->response([
                                    'status' => false,
                                    'message' => 'Update status dokumen OM dan SJ Keluar Makloon gagal',
                                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
                            } else {
                                $this->db->trans_commit();
                                $this->Logger->write('Update status dokumen OM dan SJ : ' . $i_document_om . ' Id Company : '.$id_company);
                                $this->response([
                                    'status' => true,
                                    'message' => 'Update status dokumen OM dan SJ Keluar Makloon berhasil',
                                ], REST_Controller::HTTP_OK);
                            }
                        } else {
                            $this->response([
                                'status' => false,
                                'message' => "Dokumen OM $i_document_om tidak ditemukan, pastikan nomor dokumen yang dikirimkan benar",
                            ], REST_Controller::HTTP_OK);
                        }
                    } else {
                        $this->response([
                            'status' => false,
                            'message' => 'Link database tidak ditemukan, harap periksa terlebih dahulu',
                        ], REST_Controller::HTTP_OK);
                    }
                } else {
                    $this->response([
                        'status' => false,
                        'message' => 'Inputan Tidak Valid, [api_key, i_document_om, table_name, i_company, i_company_customer, f_batal] harus diisi!',
                    ], REST_Controller::HTTP_BAD_REQUEST);
                }
            } else {
                $this->response([
                    'status' => false,
                    'message' => 'API Key Tidak Valid',
                ], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response([
                'status' => false,
                'message' => 'API Key harus diisi',
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    private function execute_update_dokumen_om_sj_keluar($table_name, $table_name_ref, $id_om, $id_document_ref, $f_batal)
    {
        $sql_update = <<<SQL
            with update_dok_om as (
                UPDATE produksi.$table_name SET i_status = case when '$f_batal' = 't' then '9' else '17' end, i_approve_urutan = '1' WHERE id IN ($id_om)
            )
            UPDATE produksi.$table_name_ref SET i_status = case when '$f_batal' = 't' then '9' else '17' end, i_approve_urutan = '1' WHERE id IN ($id_document_ref)
        SQL;
        $this->db->query($sql_update);
    }

}
