<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        
        $id_company = $this->session->userdata("id_company");

        $sql = "select distinct
                    a.id, a.i_customer_sps_id, a.e_customer_sps_name, a.e_customer_sps_owner, a.e_customer_sps_address,
                    CASE 
                        WHEN b.e_sp_name IS NOT NULL THEN b.e_sp_name
                        ELSE '-'
                    END AS riwayat_sp,
                    case
                        when a.f_customer_sps_status = true then 'Aktif'
                        else 'Non Aktif'
                    end as status, a.f_customer_sps_status,
                    e_customer_sps_latitude, e_customer_sps_longitude, e_customer_sps_email,
                    '$i_menu' as i_menu, 
                    '$folder' as folder
                from tr_customer_sps a
                LEFT JOIN (
                    SELECT b.id_customer_sps, b.id_sp, c.e_sp_name, c.n_sp_urut, c.f_sp_status,
                    ROW_NUMBER() OVER (PARTITION BY b.id_customer_sps ORDER BY c.n_sp_urut DESC) as rn
                    FROM tr_customer_sps_sp b
                    LEFT JOIN tr_sp c ON (b.id_sp = c.id AND b.d_customer_sps_sp_remove IS NULL AND b.f_customer_sps_sp_status = TRUE)
                    WHERE c.f_sp_status = TRUE
                    AND $this->id_company = c.id_company
                ) b ON b.id_customer_sps = a.id AND b.rn = 1
                inner join tm_customer_sps_license c on c.id_customer_sps = a.id
                where c.id_company = $id_company";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_customer_sps_status', function ($data) {
            $f_status   = $data['f_customer_sps_status'];
            $status = $data['status'];
            
            if ($f_status == 't') {
                $warna = 'success';
            } else {
                $warna = 'danger';
            }

            return "<span class=\"label label-$warna\">$status</span>";
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];
            $name       = $data['e_customer_sps_name'];
            $email      = $data['e_customer_sps_email'];
            $latitude = $data['e_customer_sps_latitude'];
            $longitude = $data['e_customer_sps_longitude'];
            $riwayat_sp = $data['riwayat_sp'];

            $data = "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";

            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt fa-lg'></i></a>";
            }

            // EMAIL
            // $data .= "<span onclick='showEmail(\"" . $id . "\",\"" . $name . "\",\"" . $email . "\")' title='Email' style='cursor: pointer;'>
            //             <i class='ti-email text-danger ml-2 fa-lg'></i>
            //         </span>";

            // LISENSI
            $data .= "<span onclick='showLisensi(\"" . $id . "\", \"" . 'lisensi' . "\")' title='Lisensi' style='cursor: pointer;'>
                            <i class='ti-id-badge text-primary ml-2 fa-lg'></i>
                    </span>";
            
            // COPY LINK
            $data .= "<span onclick='showLisensi(\"" . $id . "\", \"" . 'copylink' . "\")' title='Copy Link' style='cursor: pointer;'>
                        <i class='ti-clipboard text-warning ml-2 fa-lg'></i>
                    </span>";

            // LOKASI
            $data .= "<a href='https://www.google.com/maps/search/?api=1&query={$latitude},{$longitude}' target='_blank' title='Lihat di Google Maps'><i class='ti-location-pin text-info ml-2 fa-lg'></i></a>";

            if ($riwayat_sp != '-') {
                $data .= "<span onclick='showPrintSP(\"" . $id . "\")' title='Cetak Surat Peringatan' style='cursor: pointer;'>
                            <i class='ti-printer text-danger ml-2 fa-lg'></i>
                        </span>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');
        $datatables->hide('e_customer_sps_latitude');
        $datatables->hide('e_customer_sps_longitude');
        $datatables->hide('e_customer_sps_email');
        $datatables->hide('status');

        return $datatables->generate();
    }

    public function getData($id)
    {
        $sql = "SELECT * FROM tr_customer_sps WHERE id = $id";

        return $this->db->query($sql);
    }

    public function getDataMarketplace($id)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT
                    a.id, b.id as id_marketplace, b.e_marketplace_name, a.e_customer_sps_marketplace_name,
                    e_lisensi_customer_sps_name, b.e_marketplace_url, b.e_marketplace_icon, d_verifikasi,
                    TO_JSON(ARRAY_AGG(CONCAT(c.id, '|', c.e_brand_name))) AS id_brand
                FROM tm_customer_sps_license a
                LEFT JOIN tr_marketplace b ON a.id_marketplace = b.id
                LEFT JOIN tr_brand c ON c.id = ANY(a.id_brand::int[]) 
                WHERE a.id_customer_sps = $id AND a.id_company = $id_company
                group by 1,2,3,4,5,6";

        return $this->db->query($sql);
    }

    public function getDataSP($id, $param)
    {
        $id_company = $this->session->userdata("id_company");

        $where = '';
        if ($param) {
            $where = " AND a.f_customer_sps_sp_status = TRUE";
        }

        $sql = "SELECT a.id_customer_sps, a.id, a.d_customer_sps_sp,
                a.e_customer_sps_sp_no, a.e_customer_sps_sp_remark, a.id_sp, b.e_sp_name, b.e_sp_note,
                CASE 
                    WHEN b.f_sp_order = TRUE THEN 'Masih Dapat Melakukan Order'
                    ELSE 'Tidak Dapat Melakukan Order'
                END AS status_order,
                a.d_customer_sps_sp_remove, a.e_customer_sps_sp_remark_remove, f_customer_sps_sp_status, a.e_bukti, z.e_path_read_server,
                a.id_brand, a.id_customer_sps_license, a.link_etalase, d.e_marketplace_icon, e.e_brand_name, c.e_customer_sps_marketplace_name  
                FROM tr_customer_sps_sp a 
                LEFT JOIN tr_sp b ON a.id_sp = b.id
                INNER JOIN tm_customer_sps_license c ON a.id_customer_sps_license = c.id 
                LEFT JOIN tr_marketplace d ON c.id_marketplace = d.id
                LEFT JOIN tr_brand e ON a.id_brand = e.id 
                CROSS JOIN tr_link_apifile z
                WHERE a.id_customer_sps = $id
                AND c.id_company = $id_company
                $where
                ORDER BY b.n_sp_urut ASC";
        
        return $this->db->query($sql);
    }

    public function get_customer_sps($cari)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT * FROM tr_customer_sps
                WHERE (e_customer_sps_name ILIKE '%$cari%' OR i_customer_sps_id ILIKE '%$cari%')
                AND id NOT IN (
                    SELECT id_customer_sps FROM tm_customer_sps_license
                    WHERE id_company = $id_company
                    AND f_status = TRUE
                    AND f_verifikasi = TRUE
                )";

        return $this->db->query($sql);
    }
    
    public function get_marketplace($cari)
    {
        $sql = "SELECT * FROM tr_marketplace WHERE f_marketplace_status = TRUE AND e_marketplace_name ILIKE '%$cari%'";

        return $this->db->query($sql);
    }

    public function get_brand($cari)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT * FROM tr_brand WHERE id_company = $id_company AND e_brand_name ILIKE '%$cari%'";
        
        return $this->db->query($sql);
    }

    public function get_brand_id($id, $cari)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT DISTINCT a.* FROM tr_brand a
                LEFT JOIN tm_customer_sps_license b ON a.id = any(b.id_brand)
                WHERE a.e_brand_name ILIKE '%$cari%'
                AND a.id_company = $id_company
                AND b.id_customer_sps = $id";

        return $this->db->query($sql);
    }

    public function get_marketplace_by_brand($id, $id_brand, $cari)
    {
        $sql = "SELECT a.*, b.e_marketplace_icon FROM tm_customer_sps_license a
                LEFT JOIN tr_marketplace b ON a.id_marketplace = b.id
                WHERE a.id_customer_sps = $id
                AND $id_brand = any(a.id_brand)
                AND a.e_customer_sps_marketplace_name ILIKE '%$cari%'";

        return $this->db->query($sql);
    }

    public function get_sp($cari)
    {
        $id_company = $this->session->userdata("id_company");

        $sql = "SELECT * FROM tr_sp WHERE f_sp_status = TRUE AND id_company = $id_company AND e_sp_name ILIKE '%$cari%' ORDER BY 1 ASC";

        return $this->db->query($sql);
    }

    public function get_lisensi($cari, $id, $id_brand)
    {
        $sql = "SELECT * FROM tm_customer_sps_license WHERE id_customer_sps = $id AND $id_brand = ANY(id_brand) AND e_lisensi_customer_sps_name ILIKE '%$cari%'";

        return $this->db->query($sql);
    }

    public function get_data_sp_by_id($id, $id_customer_sps)
    {
        $sql = "SELECT b.e_icon, b.e_brand_name, a.e_customer_sps_sp_no AS no_sp, c.e_customer_sps_name,
        d.e_sp_name AS jenis_sp, a.e_customer_sps_sp_remark, d.e_sp_note AS catatan_sp,
        CASE 
            WHEN d.f_sp_order = TRUE THEN 'Dapat Melakukan Order'
            ELSE 'Tidak Dapat Melakukan Order'
        END AS status_order,
        f.e_marketplace_name AS platform,
        concat(f.e_marketplace_url, e.e_customer_sps_marketplace_name) AS link_toko, a.e_bukti,
        a.link_etalase, a.e_customer_sps_sp_remark AS pelanggaran_het, a.d_customer_sps_sp AS tanggal_sp,
        b.e_phone, b.e_email, b.e_website, b.e_instagram, b.e_whatsapp, z.e_path_read_server
        FROM tr_customer_sps_sp a
        LEFT JOIN tr_brand b ON a.id_brand = b.id
        LEFT JOIN tr_customer_sps c ON a.id_customer_sps = c.id
        LEFT JOIN tr_sp d ON a.id_sp = d.id
        LEFT JOIN tm_customer_sps_license e ON a.id_customer_sps_license = e.id 
        LEFT JOIN tr_marketplace f ON e.id_marketplace = f.id
        CROSS JOIN tr_link_apifile z
        WHERE a.id = '$id' AND a.id_customer_sps = '$id_customer_sps'";

        return $this->db->query($sql);
    }

    public function uploadDocument($key, $path_file)
    {
        $id_company = $this->session->userdata("id_company");

        $query = $this->db->query("select i_link, api_key, e_path_write from tr_link_apifile where f_status = true order by 1 desc limit 1")->row();
	
        $file_tmp = $_FILES["sp_file"]["tmp_name"][$key];
        $file_original_name = $_FILES["sp_file"]["name"][$key];
        $ext = pathinfo($file_original_name, PATHINFO_EXTENSION);
        
        $folder = 'SPHET';
        $subfolder = date('Y');
        $subsubfolder = date('m');

        $milliseconds = round(microtime(true) * 1000);
	
        $filename_new = $id_company . '-SP-' . $milliseconds . '.' . $ext;
        $filename_path = $folder . '/' . $subfolder . '/' . $subsubfolder . '/' . $filename_new;

        $post_fields = [
            'api_key' => $query->api_key, 
            'folder' => $folder,
            'subfolder' => $subfolder,
            'subsubfolder' => $subsubfolder,
            'file' => new CURLFile($file_tmp, mime_content_type($file_tmp), $filename_new)
        ];

        if ($path_file) {
			$post_fields['remove_old_path'] = $path_file;
		}

        $url_server_b = $query->e_path_write;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url_server_b);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $response = [
                'status' => true,
                'filename' => $filename_path
            ];
        } else {
            $response = [
                'status' => false,
                'filename' => null
            ];
        }

        return $response;
    }

    public function generateNomorSP($id_brand)
	{
		$shortname_brand = $this->db->query("SELECT e_brand_shortname FROM tr_brand WHERE id = $id_brand")->row()->e_brand_shortname;
		$bulan_sekarang = date('m');
    	$tahun_sekarang = date('Y');
		$bulan_romawi = $this->konversiKeRomawi($bulan_sekarang);
		
		$this->db->select('MAX(id) as last_sp');
		$this->db->where('id_brand', $id_brand);
		$this->db->where('EXTRACT(MONTH FROM d_customer_sps_sp) =', $bulan_sekarang);
		$this->db->where('EXTRACT(YEAR FROM d_customer_sps_sp) =', $tahun_sekarang);
		$last_sp = $this->db->get('tr_customer_sps_sp')->row()->last_sp;

		if ($last_sp) {
			$next_sp = str_pad($last_sp + 1, 3, '0', STR_PAD_LEFT);
		} else {
			$next_sp = '001';
		}

		$kode_sp = $shortname_brand . '/HET/' . $next_sp . '/' . $bulan_romawi . '/' . $tahun_sekarang;

		return $kode_sp;
	}

	public function konversiKeRomawi($angka)
    {
        $romawi = '';
        $angkaRomawi = [
            'X'  => 10,
            'IX' => 9,
            'V'  => 5,
            'IV' => 4,
            'I'  => 1,
        ];

        foreach ($angkaRomawi as $romawiDigit => $nilai) {
            while ($angka >= $nilai) {
                $romawi .= $romawiDigit;
                $angka -= $nilai;
            }
        }
        return $romawi;
    }

}