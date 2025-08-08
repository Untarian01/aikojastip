<?php
defined('BASEPATH') or exit('No direct script access allowed');
#[\AllowDynamicProperties]
class Kurir extends CI_Controller {

   public function __construct()
	{
		parent::__construct();
		is_logged_in();
	}

    public function index()
{
    $data['title'] = 'Daftar Pengantaran';
    
    // Ambil data user dari session
    $data['user'] = $this->db->get_where('user', [
        'email' => $this->session->userdata('email')
    ])->row_array();

    $id_kurir = $data['user']['id']; // ambil id user yang login

    // Query untuk ambil orders + tracking terakhir, berdasarkan id_kurir
    $this->db->select('o.*, t.keterangan');
    $this->db->from('jastip_orders o');
    $this->db->join(
        '(SELECT t1.id_order, t1.keterangan
         FROM tracking t1
         INNER JOIN (
             SELECT id_order, MAX(waktu) AS max_waktu
             FROM tracking
             GROUP BY id_order
         ) t2 ON t1.id_order = t2.id_order AND t1.waktu = t2.max_waktu
        ) t',
        'o.id = t.id_order',
        'left'
    );
    $this->db->where('o.status !=', 'selesai');
    $this->db->where('o.id_kurir', $id_kurir); // Filter berdasarkan kurir
    $data['orders'] = $this->db->get()->result_array();

    // Load views
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('kurir/index', $data);
    $this->load->view('templates/footer');
}


    
    
    
    
    public function get_tracking($order_id)
{
    $data = $this->db->order_by('waktu', 'DESC')
                     ->get_where('tracking', ['id_order' => $order_id])
                     ->result_array();

    echo json_encode($data);
}


public function insert_tracking()
{
    $id_order = $this->input->post('id_order');
    $keterangan = $this->input->post('keterangan');
    
    // Simpan ke tabel tracking
    $this->db->insert('tracking', [
        'id_order' => $id_order,
        'keterangan' => $keterangan,
        'waktu' => date('Y-m-d H:i:s')
    ]);

    $this->session->set_flashdata('message', '<div class="alert alert-success">Tracking berhasil ditambahkan.</div>');
    redirect('kurir');
}



    public function update_status($id, $status)
    {
        
        $this->db->set('status', $status);
        $this->db->where('id', $id);
        $this->db->update('jastip_orders');

        // 2. Insert ke tabel transaksi
    $tracking = [
        'id_order'   => $id,
        'status_pengiriman'  => $status,
        'keterangan'    => 'Segera dikirim oleh Kurir', // opsional
        'waktu'      => date('Y-m-d H:i:s')
    ];
    $this->db->insert('tracking', $tracking);


        $this->session->set_flashdata('message', '<div class="alert alert-success">Status pesanan diperbarui menjadi ' . $status . '.</div>');
        redirect('kurir');
    }

    public function update_status2($id, $status)
    {
        
        $this->db->set('status', $status);
        $this->db->where('id', $id);
        $this->db->update('jastip_orders');

        // 2. Insert ke tabel transaksi
    $tracking = [
        'id_order'   => $id,
        'status_pengiriman'  => $status,
        'keterangan'    => 'diterima', // opsional
        'waktu'      => date('Y-m-d H:i:s')
    ];
    $this->db->insert('tracking', $tracking);

       

        $this->session->set_flashdata('message', '<div class="alert alert-success">Status pesanan diperbarui menjadi ' . $status . '.</div>');
        redirect('kurir');
    }

	public function riwayat_pengantaran()
	{

		$data['title'] = 'Riwayat Pengantaran';
		$data['user'] = $this->db->get_where('user', [
			'email' => $this->session->userdata('email')
		])->row_array();

		// Ambil pesanan yang sudah selesai atau dibatalkan
		$this->db->select('jastip_orders.*, user.name as nama_customer');
		$this->db->from('jastip_orders');
		$this->db->join('user', 'user.id = jastip_orders.id_user');
		$this->db->where_in('jastip_orders.status', ['selesai', 'dibatalkan']);
		$this->db->order_by('jastip_orders.created_at', 'DESC');
		$data['riwayat'] = $this->db->get()->result_array();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('kurir/riwayat_pengantaran', $data);
		$this->load->view('templates/footer');
	}
}
