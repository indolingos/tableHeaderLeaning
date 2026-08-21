<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model
{
    public $table_header = 'tr_penyetor';
    public $table_item = 'tr_penyetor_item';

    function data($i_menu, $folder)
    {
        $datatables = new Datatables(new CodeigniterAdapter);
        $sql = <<<SQL
            SELECT 
                ROW_NUMBER() OVER() AS NO,
                a.id,                 
                c.i_customer, 
                c.e_customer_name,
                d.e_area,
                a.e_penyetor_name,
                a.i_penyetor,
                a.f_status
            FROM tr_penyetor a
            INNER JOIN tr_penyetor_item b ON b.id_penyetor = a.id
            INNER JOIN tr_customer c ON c.id = b.id_customer
            INNER JOIN tr_area d ON d.id = c.id_area
            ORDER BY a.i_penyetor, a.e_penyetor_name, c.e_customer_name
        SQL;

        $datatables->query($sql);  
        
        $datatables->edit('e_penyetor_name', function ($data) use($folder) {
            $id = trim($data['id']);

            $status = 'Tidak Aktif';
            $color  = 'danger';
            if ($data['f_status'] == 't') {
                $status = 'Aktif';
                $color  = 'success';
            }

            $e_penyetor_name = trim($data['e_penyetor_name']);
            $i_penyetor = trim($data['i_penyetor']);
            $row_start = <<<HTML
                <div class="d-flex justify-content-between">
                    <div class="col">
                        <strong>{$i_penyetor} - {$e_penyetor_name}</strong>
                    </div>
                    <div class="col d-flex justify-content-end" style="padding-right: unset;">
                        <a href="#" class="px-2">
                            <span class='px-4 text-white bg-{$color}'
                                onclick="changestatus_aktif('{$folder}','{$id}');">{$status}</span>
                        </a>
                        <a href="#" class="px-2" onclick="show('{$folder}/cform/view/{$id}/','#main'); return false;">
                            <i class='fa-lg ti-eye text-success'></i>
                        </a>
            HTML;

            if (check_role($this->i_menu, 3)) {
                $row_start .= "<a href=\"#\" class=\"px-2\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg mr-2'></i></a>";
            }

            $row_end = <<<HTML
                    </div>
                </div>
            HTML;

            $data = $row_start . $row_end;            
            return $data;
        });

        $datatables->hide('id');
        $datatables->hide('i_penyetor');
        $datatables->hide('f_status');
        return $datatables->generate();
    }

    public function get_data($id)
    {
        $sql = <<<SQL
            SELECT a.* 
            FROM $this->table_header a
            WHERE a.id = $id
        SQL;

        return $this->db->query($sql);
    }

    public function get_detail($id)
    {
        $sql = <<<SQL
            SELECT b.*, c.i_customer, c.e_customer_name, d.i_area, d.e_area
            FROM $this->table_header a
            INNER JOIN $this->table_item b ON b.id_penyetor = a.id
            INNER JOIN tr_customer c ON c.id = b.id_customer
            INNER JOIN tr_area d ON d.id = c.id_area
            WHERE b.id_penyetor = $id
        SQL;

        return $this->db->query($sql);
    }
    

    public function get_list_customer($q='')
    {
        $sql = <<<SQL
            SELECT b.e_area, a.* FROM tr_customer a
            INNER JOIN tr_area b ON b.id = a.id_area
            WHERE a.id_company = $this->id_company 
                AND a.f_status = 't'
                AND (a.i_customer ILIKE '%$q%' OR a.e_customer_NAME ILIKE '%$q%')
                ORDER BY a.e_customer_name, a.i_customer
                LIMIT 200
        SQL;

        return $this->db->query($sql);
    }

    public function statuschange($id, $i_status)
    {
        if ($i_status == '1') {
            $data = array(
                'e_approve' => $this->username,
                'd_approve' => date('Y-m-d'),
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        } else {
            $data = array(
                'f_customer_new' => 'f'
            );
            $this->db->where('id', $id);
            $this->db->update('tr_customer', $data);
        }
    }

    public function running_number($e_penyetor_name)
    {
        $kode = strtoupper(substr($e_penyetor_name, 0, 1));
        $sql = <<<SQL
            SELECT COALESCE(
                max(substring(i_penyetor, 2, 4)::int),
                0
            ) +1 AS next_number
            FROM tr_penyetor
            WHERE f_status = 't'
            AND LEFT(i_penyetor, 1) = '$kode'
        SQL;

        $query = $this->db->query($sql);
        $result = $query->row()->next_number ?? 1;
        return $kode . sprintf('%04d', $result);
    }

    public function insert_header($i_penyetor, $e_penyetor_name, $n_telepon_penyetor, $n_rekening_penyetor, $e_alamat_penyetor, $f_unknown_pelanggan)
    {
        $data = [
            'id_company' => $this->id_company,
            'i_penyetor' => $i_penyetor,
            'e_penyetor_name' => $e_penyetor_name,
            'n_telepon_penyetor' => $n_telepon_penyetor,
            'n_rekening_penyetor' => $n_rekening_penyetor,
            'e_alamat_penyetor' => $e_alamat_penyetor,
            'f_unknown_pelanggan' => $f_unknown_pelanggan  
        ];
        $this->db->insert($this->table_header, $data);
    }

    public function update_header($id, $i_penyetor=null, $e_penyetor_name, $n_telepon_penyetor, $n_rekening_penyetor, $e_alamat_penyetor, $f_unknown_pelanggan)
    {
        $data = [
            'id_company' => $this->id_company,            
            'e_penyetor_name' => $e_penyetor_name,
            'n_telepon_penyetor' => $n_telepon_penyetor,
            'n_rekening_penyetor' => $n_rekening_penyetor,
            'e_alamat_penyetor' => $e_alamat_penyetor,
            'f_unknown_pelanggan' => $f_unknown_pelanggan  
        ];
        $this->db->where('id', $id);
        $this->db->update($this->table_header, $data);
    }

    public function insert_item($id_penyetor, $id_customer)
    {
        $data = [
            'id_penyetor' => $id_penyetor,
            'id_customer' => $id_customer,
        ];
        $this->db->insert($this->table_item, $data);
    }

    public function list_company_erp()
    {
        $sql = "SELECT id, short, name FROM public.company WHERE f_status = 't' AND i_apps = '2' AND id NOT IN ($this->id_company, 0)";
        return $this->db->query($sql);
    }

    public function delete_detail($id)
    {
        $sql = <<<SQL
            DELETE FROM $this->table_item WHERE id_penyetor = $id
        SQL;
        
        return $this->db->query($sql);
    }

    public function statuschange_aktif($id)
    {
        $sql = <<<SQL
            UPDATE $this->table_header SET f_status = NOT f_status WHERE id = $id
        SQL;
        
        return $this->db->query($sql);
    }

    public function data_download()
    {
        $sql = <<<SQL
            SELECT 
                ROW_NUMBER() OVER() AS NO,
                a.id,                 
                c.i_customer, 
                c.e_customer_name,
                d.e_area,
                a.i_penyetor,
                a.e_penyetor_name,
                a.n_telepon_penyetor,
                a.e_alamat_penyetor,
                a.n_rekening_penyetor,
                a.f_status,
                a.f_unknown_pelanggan
            FROM tr_penyetor a
            INNER JOIN tr_penyetor_item b ON b.id_penyetor = a.id
            INNER JOIN tr_customer c ON c.id = b.id_customer
            INNER JOIN tr_area d ON d.id = c.id_area
            ORDER BY a.i_penyetor, a.e_penyetor_name, c.e_customer_name
        SQL;
        
        return $this->db->query($sql);
    }

    public function check_dummy_customer_xx()
    {
        $sql = <<<SQL
            SELECT setval('produksi.tr_customer_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tr_customer), 1), false);
            INSERT INTO tr_customer (
                i_customer,  e_customer_name,  e_customer_address,  e_customer_phone,  e_customer_fax,  e_customer_postalcode,  f_pkp,  i_customer_npwp,  e_customer_npwp,  i_customer_npwp_address, 
                n_customer_toplength,  i_supplier_group,  f_customer_konsinyasi,  e_customer_contact,  i_group_code,  i_type_industry,  i_level,  i_bank,
                i_no_rekening,  e_nama_rekening,  v_customer_discount,  i_kepala_pusat,  d_entry,  d_update,  f_status,  id_company,  id_area,  
                v_customer_discount2,  v_customer_discount3,  id_city,  id_harga_kode,  d_join,  e_customer_address_receive,  e_shipping_address,  e_billing_address,  
                f_customer_new,  e_approve,  d_approve,  f_pareto,  i_sps_code,  f_meterai,  i_nik,  e_nik_name,  e_nik_alamat,  v_plafon,  
                n_customer_toleransi,  d_survey,  f_include_print,  id_area_item,  id_company_distributor,  id_customer_idtku,  n_top_print,  i_kode_group_bayar,
                id_brand,  id_company_customer,  id_periode_kunjungan,  id_provinsi,  id_kota,  id_kecamatan,  id_kelurahan,  i_latitude,  i_longitude,  
                e_penanda_toko,  n_building_m2,  d_tanggal,  d_start,  id_status_customer,  e_tempat_lahir_owner,  e_tanggal_lahir_owner,  
                e_jenis_kelamin_owner,  id_agama,  e_email,  n_umur,  e_nama_pasangan_pemilik,  e_tempat_lahir_pasangan_owner,  d_birth_pasangan_owner,  
                n_umur_pasangan,  e_alamat_rumah,  id_accessible_by,  f_biaya_parkir,  f_biaya_kuli,  e_pic_name,  e_pic_phone,  i_bank2,  i_no_rekening2,  
                e_nama_rekening2,  i_bank3,  i_no_rekening3,  e_nama_rekening3,  e_kompetitor1,  e_kompetitor2,  e_kompetitor3,  e_ekspedisi_pelanggan,  
                e_ekspedisi_bayar,  id_customer_status,  id_customer_payment,  id_status_pernikahan,  f_ppn,
                f_diskon_fleksibel,	f_kontra_bon
            )
            VALUES(
                'XX','XX', 'XX', '0', '', '41211', TRUE, '3603185608960001', 'XX', 'XX', 30, 'KTG04', FALSE, '', NULL, 'TYP002', 'PLV02', 'BCA01', '',
                '', 0, NULL, 'NOW', NULL, FALSE, $this->id_company, 5, 0, 0, 357, NULL, '2025-01-01', NULL, '', 'XX', TRUE, NULL, NULL, FALSE, NULL, TRUE, '-', '-', '-', 0, 0,
                '2025-01-01', FALSE, NULL, NULL, '36', 0, '02', '{}', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 
                NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL,
                NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, FALSE, FALSE, FALSE
            )
            ON CONFLICT (id_company, i_customer) DO UPDATE SET d_update = 'NOW()'
            RETURNING id
        SQL;
        
        return $this->db->query($sql)->row()->id;
    }

    public function check_dummy_salesman_xx()
    {
        $sql = <<<SQL
            SELECT setval('produksi.tr_salesman_id_seq', COALESCE((SELECT MAX(id)+1 FROM produksi.tr_salesman), 1), false);
            WITH CTE AS (
                SELECT id_area FROM tr_customer WHERE i_customer = 'XX' AND id_company = $this->id_company ORDER BY id DESC LIMIT 1
            )
            INSERT INTO tr_salesman (
                id_company, i_sales, e_sales, id_area, e_kota, e_telepon, e_alamat, e_kodepos, f_status, 
                d_entry, d_update, id_salesman_upline, i_role, f_default, id_area_item
            ) VALUES(
                $this->id_company, 'XX', 'TIDAK ADA SALES', (SELECT id_area FROM CTE), 'LAIN-LAIN', '0', '-', '0', false, 
                'NOW()', NULL, NULL, 5, FALSE, NULL
            )            
            ON CONFLICT (id_company, i_sales) DO UPDATE SET d_update = 'NOW()'
            RETURNING id
        SQL;
        
        return $this->db->query($sql)->row()->id;
    }

}
/* End of file Mmaster.php */