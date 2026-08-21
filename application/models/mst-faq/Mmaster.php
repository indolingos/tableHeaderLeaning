<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use Ozdemir\Datatables\Datatables;
use Ozdemir\Datatables\DB\CodeigniterAdapter;

class Mmaster extends CI_Model {

    function data($i_menu, $folder)
    {
		$datatables = new Datatables(new CodeigniterAdapter);
        $idcompany  = $this->session->userdata('id_company');
        
        $sql = "
            with cte as (
                select id, e_question, e_answer, f_status, array_to_string(e_keyword, ', ') as keyword
                from tr_faq
            ) select 
                a.id,
                case 
                    when length(a.e_question) > 50 
                        then LEFT(a.e_question, 50) || '...'
                    else a.e_question
                end as e_question,
                case 
                    when length(a.e_answer) > 50 
                        then LEFT(a.e_answer, 50) || '...'
                    else a.e_answer
                end as e_answer,
                a.keyword,
                count(b.id) as jml_menu,
                a.f_status,
                '$i_menu' as i_menu, 
                '$folder' as folder
            from cte a
            inner join tr_faq_item b on a.id = b.id_document
            group by 1,2,3,4,6
        ";
            
		$datatables->query($sql, FALSE);

        $datatables->edit('f_status', function ($data) {
            $id         = trim($data['id']);
            $folder     = $data['folder'];
            $id_menu    = $data['i_menu'];
            $f_status   = $data['f_status'];
            
            if ($f_status == 't') {
                $status = 'Aktif';
                $warna = 'success';
            } else {
                $warna = 'danger';
                $status = 'Non Aktif';
            }

            $data    = '';
            if (check_role($id_menu, 3)) {
                $data   .= "<a href=\"#\" title='Update Status' onclick='status(\"$id\",\"$folder\"); return false;'><span class=\"label label-$warna\">$status</span></a>";
            } else {
                $data   .= "<span class=\"label label-$warna\">$status</span>";
            }
            return $data;
        });

        $datatables->add('action', function ($data) {
            $id     = trim($data['id']);
            $i_menu = $data['i_menu'];
            $folder = $data['folder'];

            $data = "<a href=\"#\" onclick='show(\"$folder/cform/view/$id/\",\"#main\"); return false;'><i class='ti-eye text-success fa-lg mr-3'></i></a>";

            if (check_role($i_menu, 3)) {
                $data .= "<a href=\"#\" onclick='show(\"$folder/cform/edit/$id/\",\"#main\"); return false;'><i class='ti-pencil-alt text-info fa-lg mr-3'></i></a>";
            }

            return $data;
        });

        $datatables->hide('i_menu');
        $datatables->hide('folder');

        return $datatables->generate();
    }

    public function listMenu()
    {
        $sql = "
            with cte as (
                select i_menu, e_menu, i_parent, e_folder from tm_menu where f_status is true
            ), cte2 as (
                select i_menu, e_menu, i_parent, e_folder from tm_menu where f_status is true
            )
            select
                a.i_menu,
                case
                    when a.e_folder <> '#' then a.e_menu
                    when b.e_menu is not null and b.e_folder = '#' and (c.e_menu IS NULL OR c.e_folder <> '#') then CONCAT(b.e_menu, ' > ', a.e_menu)
                    when b.e_menu is not null and c.e_menu is not null and b.e_folder = '#' and c.e_folder = '#' then CONCAT(c.e_menu, ' > ', b.e_menu, ' > ', a.e_menu)
                    else a.e_menu
                end as e_menu,
                a.i_parent,
                a.e_folder,
                a.f_faq
            from public.tm_menu a
            left join cte b on a.i_parent = b.i_menu
            left join cte2 c on b.i_parent = c.i_menu
            where a.f_faq is true
            and a.f_status is true
            order by a.i_menu asc, a.i_parent asc
        ";
        return $this->db->query($sql);
    }

    public function insert($e_question, $e_answer, $e_keyword)
    {
        $keywords = explode(",", $e_keyword);
        $array_keyword = '{' . implode(',', $keywords) . '}';
        
        $data = array(
            'e_question' => $e_question,
            'e_answer' => $e_answer,
            'e_keyword' => $array_keyword,
        );
        $this->db->insert('tr_faq', $data);

        return $this->db->insert_id();
    }

    public function update($id, $e_question, $e_answer, $e_keyword)
    {
        $keywords = explode(",", $e_keyword);
        $array_keyword = '{' . implode(',', $keywords) . '}';
        
        $data = array(
            'e_question' => $e_question,
            'e_answer' => $e_answer,
            'e_keyword' => $array_keyword,
        );
        $this->db->where('id', $id);
        $this->db->update('tr_faq', $data);
    }

    public function uploadDocument($tmp_name, $file_original_name, $file_old)
    {
        $id_company = $this->session->userdata("id_company");

        $query = $this->db->query("select i_link, api_key, e_path_write from tr_link_apifile where f_status = true order by 1 desc limit 1")->row();
	
        $ext = pathinfo($file_original_name, PATHINFO_EXTENSION);
	
        $folder = 'FAQ';
        $subfolder = date('Y');
        $subsubfolder = date('m');

        $milliseconds = round(microtime(true) * 1000);
	
        $filename_new = $id_company . '-FAQ-' . $milliseconds . '.' . $ext;
        $filename_path = $folder . '/' . $subfolder . '/' . $subsubfolder . '/' . $filename_new;

        $post_fields = [
            'api_key' => $query->api_key, 
            'folder' => $folder,
            'subfolder' => $subfolder,
            'subsubfolder' => $subsubfolder,
            'file' => new CURLFile($tmp_name, mime_content_type($tmp_name), $filename_new)
        ];

        if ($file_old) {
			$post_fields['remove_old_path'] = $file_old;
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

    public function getData($id)
    {
        $sql = "
            select a.id, a.e_question, a.e_answer, array_to_string(e_keyword, ', ') as keyword,
            jsonb_agg(jsonb_build_object(
                'i_menu', b.i_menu
            )) AS i_menu
            from tr_faq a
            inner join tr_faq_item b on a.id = b.id_document
            where a.id = $id
            group by 1,2,3
        ";

        return $this->db->query($sql);
    }

    public function getFile($id)
    {
        return $this->db->query("
            select a.*,  z.e_path_read_server 
            from tr_faq_file a 
            cross join tr_link_apifile z
            where a.id_document = $id
        ");
    }

    public function status($id)
    {
        $this->db->select('f_status');
        $this->db->from('tr_faq');
        $this->db->where('id', $id);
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
        $this->db->where('id', $id);
        $this->db->update('tr_faq', $data);
    }

}