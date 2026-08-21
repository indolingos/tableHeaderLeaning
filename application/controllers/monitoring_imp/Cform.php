<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cform extends CI_Controller
{

    public $global = array();
    public $i_menu = '2010912';

    public function __construct()
    {
        parent::__construct();
        cek_session();

        $data = check_role($this->i_menu, 2);
        if (!$data) {
            redirect(base_url(), 'refresh');
        }

        $this->global['folder'] = $data[0]['e_folder'];
        $this->e_database = $data[0]['e_database'];
        $this->id_primary = $data[0]['id_primary'];
        $this->i_approve_urutan = $data[0]['i_approve_urutan'];
        $this->global['title']  = $data[0]['e_menu'];
        $this->i_level = $this->session->userdata('i_level');
        $this->i_departement = $this->session->userdata('i_departement');
        $this->username = $this->session->userdata('username');
        $this->id_company = $this->session->userdata('id_company');


        $this->load->model($this->global['folder'] . '/mmaster');
    }

    public function index()
    {
        $data = array(
            'folder'    => $this->global['folder'],
            'title'     => $this->global['title'],
        );

        $this->Logger->write('Membuka Menu ' . $this->global['title']);

        $this->load->view($this->global['folder'] . '/index', $data);
    }

    public function get_data()
    {
        $dfrom  = $this->input->post('dfrom');
        $dto    = $this->input->post('dto');

        $user  = $this->db->query("SELECT username FROM public.tm_user WHERE id_company = '$this->id_company' AND f_status = TRUE");
        $query = $this->mmaster->data($dfrom, $dto)->row();
        $table = $this->mmaster->data_table($dfrom, $dto);
        $table_data = [];
        if ($table->num_rows() > 0) {
            $data_table = $table->result();
            foreach ($data_table as $row) {
                if ($row->total > 0) {
                    $status = 'Aktif';
                } else {
                    $status = 'Tidak Aktif';
                }
                $table_data[] = [
                    'modul' => $row->e_module,
                    'transaksi' => $row->e_menu,
                    'document' => $row->total,
                    'last_input' => format_waktu($row->last_input),
                    'status' => $status
                ];
            }
        }

        $data = [

            'kpi' => [

                'total_modul' => $query->all_module,
                'used' => $query->use_module,
                'unused' => $query->unused_module,
                'doc_today' => $query->total_document,
                'user_active' => $user->num_rows(),

            ],

            'table' => $table_data,

            'chart' => [

                'line' => [
                    'labels' => [
                        'Sen',
                        'Sel',
                        'Rab',
                        'Kam',
                        'Jum'
                    ],

                    'data' => [
                        1200,
                        1800,
                        1600,
                        2400,
                        3000
                    ]
                ],

                'pie' => [

                    'data' => [
                        $query->all_module,
                        $query->use_module,
                        $query->unused_module
                    ]

                ]

            ]

        ];

        echo json_encode($data);
    }
}

/* End of file Cform.php */
