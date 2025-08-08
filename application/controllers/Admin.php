<?php
defined('BASEPATH') or exit('No direct script access allowed');
#[\AllowDynamicProperties]
class Admin extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		is_logged_in();
	}

	public function index()
	{
		$data['title'] = 'Dashboard';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('admin/index', $data);
		$this->load->view('templates/footer');
	}
	public function dashboard()
	{
		$data['title'] = 'Dashboard';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('admin/dashboard', $data);
		$this->load->view('templates/footer');
	}

	public function role()
	{
		$data['title'] = 'Role';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$data['role'] = $this->db->get('user_role')->result_array();

		$this->form_validation->set_rules('role', 'Role', 'required', ['required' => 'Role belum diisi !']);

		if ($this->form_validation->run() == false) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar', $data);
			$this->load->view('templates/topbar', $data);
			$this->load->view('admin/role', $data);
			$this->load->view('templates/footer');
		} else {
			$data = [
				'role' => $this->input->post('role')
			];

			$this->db->insert('user_role', $data);
			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Role ditambahkan !</div>');
			redirect('admin/role');
		}
	}

	public function hapusRole($data)
	{

		$this->load->model('Akun_model');
		$this->load->library('form_validation');

		$this->Akun_model->hapusDataRole($data);
		$this->session->set_flashdata('flash', 'Dihapus');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Role dihapus.</div>');
		redirect('admin/role');
	}

	public function roleAccess($role_id)
	{
		$data['title'] = 'Role Access';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$data['role'] = $this->db->get_where('user_role', ['id' => $role_id])->row_array();

		$this->db->where('id !=', 1);
		$data['menu'] = $this->db->get('user_menu')->result_array();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('admin/role-access', $data);
		$this->load->view('templates/footer');
	}

	public function changeAccess()
	{
		$menu_id = $this->input->post('menuId');
		$role_id = $this->input->post('roleId');

		$data = [
			'role_id' => $role_id,
			'menu_id' => $menu_id
		];

		$result = $this->db->get_where('user_access_menu', $data);

		if ($result->num_rows() < 1) {
			$this->db->insert('user_access_menu', $data);
		} else {
			$this->db->delete('user_access_menu', $data);
		}

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Akses diubah !</div>');
	}

	public function akun()
	{
		$data['title'] = 'Akun';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
		$this->load->model('User_model');
		$this->load->model('User_role_model');

		// Ambil data dari tabel user dan user_role
		$users = $this->User_model->get_users();
		$user_roles = $this->User_role_model->get_user_roles();

		// Lakukan proses penggabungan data
		$merged_data = array();
		foreach ($users as $user) {
			$user_id = $user['id'];
			foreach ($user_roles as $role) {
				if ($role['id'] == $user['role_id']) {
					$user['role'] = $role['role'];
					break;
				}
			}
			$merged_data[] = $user;
		}
		$data['users'] = $merged_data;
		if ($this->input->post('keyword')) {
			$data['users'] = $this->User_model->caridatauser();
		}
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('admin/akun', $data);
		$this->load->view('templates/footer');
	}
	public function registration()
	{

		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email]', [
			'is_unique' => 'Email sudah terdaftar !'
		]);
		$this->form_validation->set_rules('no_hp','No_Hp','required|trim|is_unique[user.no_hp]',
		['is_unique' => 'No Hp sudah ada !','required' => 'No Hp belum diisi !']);
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
		$this->form_validation->set_rules(
			'password1',
			'Password',
			'required|trim|min_length[6]|matches[password2]',
			['matches' => 'Password tidak sama !', 'min_length' => 'Password terlalu pendek !']
		);
		$this->form_validation->set_rules('password2', 'Password', 'required|trim|matches[password1]');

		$data['user_roles'] = $this->db->get('user_role')->result_array();

		if ($this->form_validation->run() == false) {
			$data['title'] = 'User Registration';
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar', $data);
			$this->load->view('templates/topbar', $data);
			$this->load->view('admin/registration');
			$this->load->view('templates/footer');
		} else {
			$data = [
				'name' => htmlspecialchars($this->input->post('name', true)),
				'email' => htmlspecialchars($this->input->post('email', true)),
				'no_hp'=> htmlspecialchars($this->input->post('no_hp',true)),
				'image' => 'default.png',
				'password' => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
				'role_id' => $this->input->post('role', true),
				'is_active' => 1,
				'date_created' => time()
			];

			$this->db->insert('user', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Selamat, Akun anda sudah dibuat.</div>');
			redirect('admin/akun');
		}
	}

	public function hapus($ua)
	{

		$this->load->model('Akun_model');
		$this->load->library('form_validation');

		$this->Akun_model->hapusDataUser($ua);
		$this->session->set_flashdata('flash', 'Dihapus');

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Akun dihapus.</div>');
		redirect('admin/akun');
	}

	public function editakun($m)
	{
		$data['title'] = 'Edit Account';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		// Load model Akun_model
		$this->load->model('Akun_model');
		// Mengambil data akun yang akan diubah berdasarkan ID yang diterima sebagai argumen
		$data['akun'] = $this->Akun_model->editAkun($m);

		$this->form_validation->set_rules('name', 'Name', 'required');

		// Load model User_model dan User_role_model dilakukan di awal saja, karena tidak berkaitan langsung dengan edit akun
		$this->load->model('User_model');
		$this->load->model('User_role_model');

		// Ambil data dari tabel user dan user_role
		$data['users'] = $this->User_model->get_users();
		$data['user_roles'] = $this->User_role_model->get_user_roles();

		if ($this->form_validation->run() == false) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar', $data);
			$this->load->view('templates/topbar', $data);
			$this->load->view('admin/editakun', $data);
			$this->load->view('templates/footer');
		} else {
			// Jika validasi sukses, proses update data akun
			$this->Akun_model->updateAkun($m);
			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Akun diubah.</div>');
			redirect('admin/akun');
		}
	}

	 public function orders()
    {
        $data['title'] = 'Pesanan Masuk';
        $data['user'] = $this->db->get_where('user', [
            'email' => $this->session->userdata('email')
        ])->row_array();

        $data['new_orders'] = $this->db->get_where('jastip_orders', ['status' => 'menunggu'])->result_array();

		$data['kurir'] = $this->db->get_where('user', ['role_id' => 3])->result_array(); // atau pakai model

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/orders', $data);
        $this->load->view('templates/footer');
    }

	public function aksi()
{
    $order_id = $this->input->post('id');
    $kurir_id = $this->input->post('kurir');

	

    // Update status dan kurir
    $this->db->set('status', 'diproses');
    $this->db->set('id_kurir', $kurir_id); // tambahkan ini jika ingin menyimpan ID kurir
    $this->db->set('is_notified_admin', 0);
    $this->db->where('id', $order_id);
    $this->db->update('jastip_orders');

    // Notifikasi sukses
    $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan berhasil diverifikasi.</div>');

    // Redirect kembali
    redirect('admin/orders');
}



    public function verifikasi($id)
    {
        $this->db->set('status', 'diproses');
        $this->db->set('is_notified_admin', 0); // notifikasi ditandai sudah dibaca
        $this->db->where('id', $id);
        $this->db->update('jastip_orders');

        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan telah diverifikasi!</div>');
        redirect('admin/orders');
    }

		public function transaksi()
	{
		$data['title'] = 'Data Transaksi';
		$data['user'] = $this->db->get_where('user', [
			'email' => $this->session->userdata('email')
		])->row_array();

		$this->db->select('jastip_orders.*, user.name AS nama_user');
		$this->db->from('jastip_orders');
		$this->db->join('user', 'jastip_orders.id_user = user.id');
		$this->db->order_by('jastip_orders.created_at', 'DESC');
		$data['transaksi'] = $this->db->get()->result_array();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('admin/transaksi', $data);
		$this->load->view('templates/footer');
	}
}
