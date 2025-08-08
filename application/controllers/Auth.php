<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]
class Auth extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}
	public function index()
	{
		$data['title'] = 'dasboard';
		$this->load->view('templates/auth_header',$data);
		$this->load->view('auth/home');
		$this->load->view('templates/auth_footer');
	}
	public function login()
	{
		$this->form_validation->set_rules('email','Email','required|trim|valid_email',
			['required' => 'Email belum diisi !',
			'valid_email' => 'Email tidak valid !']);

		$this->form_validation->set_rules('password','Password','required|trim',
		['required' => 'Password belum diisi !']);

		if( $this->form_validation->run() == false ){
			$data['title'] = 'Masuk';
			$this->load->view('auth/login', $data);
		}else{
			$this->_login();
		}
	}

	/**
	private function _login(){
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		$user = $this->db->get_where('user',['email' => $email])->row_array();

		if($user){
			if($user['is_active'] == 1){
				if(password_verify($password,$user['password'])){	
					$data = [
						'email' => $user['email'],
						'role' => $user['role_id']
					];
					$this->session->set_userdata($data);
					if($user['role_id'] == 1){
						redirect('admin');
					}else{
						redirect('user/index');
					}
				}else{
					$this->session->set_flashdata('message','<div class="alert alert-danger" role="alert">Password salah !</div>');
					redirect('auth/login');
				}
			}else{
				$this->session->set_flashdata('message','<div class="alert alert-danger" role="alert">Email belum aktivasi !</div>');
				redirect('auth/login');
			}

		}else{
			$this->session->set_flashdata('message','<div class="alert alert-danger" role="alert">Email belum terdaftar !</div>');
			redirect('auth/login');
		}
	}

	 */


	private function _login() {
    $email = $this->input->post('email');
    $password = $this->input->post('password');

    $user = $this->db->get_where('user', ['email' => $email])->row_array();

    if ($user) {
        if ($user['is_active'] == 1) {
            if (password_verify($password, $user['password'])) {
                $data = [
                    'email' => $user['email'],
                    'role' => $user['role_id']
                ];
                $this->session->set_userdata($data);

                // Arahkan sesuai role
                switch ($user['role_id']) {
                    case 1:
                        redirect('admin');      // Role 1: Admin
                        break;
                    case 2:
                        redirect('costumer');   // Role 2: Pengguna Jasa
                        break;
                    case 3:
                        redirect('user');      // Role 3: Kurir
                        break;
                    case 4:
                        redirect('admin/dashboard');    // Role 4: Manager (atau apa pun)
                        break;
                    default:
                        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Role tidak dikenali.</div>');
                        redirect('auth/login');
                }

            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Password salah!</div>');
                redirect('auth/login');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email belum aktivasi!</div>');
            redirect('auth/login');
        }
    } else {
        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email belum terdaftar!</div>');
        redirect('auth/login');
    }
}





	public function registrasi()
	{
		$this->form_validation->set_rules('name','Name','required|trim',['required' => 'Nama belum diisi !']);

		$this->form_validation->set_rules('no_hp','No_Hp','required|trim|is_unique[user.no_hp]',
		['is_unique' => 'No Hp sudah ada !','required' => 'No Hp belum diisi !']);

		$this->form_validation->set_rules('email','Email','required|trim|valid_email|is_unique[user.email]',
		['is_unique' => 'Email sudah ada !','required' => 'Email belum diisi !']);

		$this->form_validation->set_rules('password1','Password','required|trim|min_length[6]|matches[password2]',
		['matches' => 'Password tidak sama !','min_length' => 'Password terlalu pendek !','required' => 'Password belum diisi !']);

		$this->form_validation->set_rules('password2','Password','required|trim|matches[password1]');

		if($this->form_validation->run() == false){
			$data['title'] = 'Daftar Akun';
			$this->load->view('auth/registrasi',$data);
		}else{
			$data = [
				'name'=> htmlspecialchars($this->input->post('name',true)),
				'email'=> htmlspecialchars($this->input->post('email',true)),
				'no_hp'=> htmlspecialchars($this->input->post('no_hp',true)),
				'image'=> 'default.png',
				'password' => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
				'role_id' => 2,
				'is_active' => 1,
				'date_created' => time()
			];
			$this->db->insert('user',$data);
			$this->session->set_flashdata('message','<div class="alert alert-success" role="alert">Akun anda berhasil dibuat, <strong>Silahkan Masuk</strong> !</div>');
			redirect('auth/login');
		}
	}
	public function tracking()
	{
		$data['title'] = 'Lacak Paket';
		$this->load->view('templates/auth_header',$data);
		$this->load->view('auth/tracking');
		$this->load->view('templates/auth_footer');
	}


	
	public function get_tracking_status()
{
    header('Content-Type: application/json');

    $kode = $this->input->post('kode');
    $parts = explode('-', $kode);

    if (count($parts) < 3) {
        echo json_encode(['status' => 'error', 'message' => 'Format kode tidak valid']);
        return;
    }

    $id_order = (int) $parts[2];

    // Ambil data order
    $order = $this->db->get_where('jastip_orders', ['id' => $id_order])->row_array();
    if (!$order) {
        echo json_encode(['status' => 'error', 'message' => 'Order tidak ditemukan']);
        return;
    }

    // Ambil riwayat tracking
    $this->db->from('tracking');
    $this->db->where('id_order', $id_order);
    $this->db->order_by('waktu', 'ASC');
    $riwayat = $this->db->get()->result_array();

    echo json_encode([
        'status' => 'success',
        'data' => [
            'order' => $order,
            'riwayat' => $riwayat
        ]
    ]);
}




	public function about()
	{
		$data['title'] = 'Tentang Kami';
		$this->load->view('templates/auth_header',$data);
		$this->load->view('auth/about');
		$this->load->view('templates/auth_footer');
	}

	public function logout(){
		$this->session->unset_userdata('email');
		$this->session->unset_userdata('role_id');

		$this->session->set_flashdata('message','<div class="alert alert-success" role="alert">Akun anda berhasil keluar !</strong> !</div>');
			redirect('auth/login');
	}

	public function blocked()
	{
		$this->load->view('auth/blocked');
	}
}
