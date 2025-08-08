<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]
class Costumer extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
        is_logged_in();
	}
	public function index()
	{
		$data['title'] = 'Home';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();


        $this->load->view('templates/user_header', $data);
        $this->load->view('user/home', $data);
        $this->load->view('templates/user_footer');
	}

	 public function profildata()
    {
        $data['title'] = 'Profil';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        
        $id_user = $data['user']['id'];
        
        
        /**        
         * Tampil Data Pengguna Jasa Controller
        $id_user = $data['user']['id'];
        $data['penggunajasa'] = $this->db->get_where('tabel_penggunajasa', ['id_user' => $id_user])->row_array();
        */

        $this->load->view('templates/user_header', $data);
        $this->load->view('user/profile', $data);
        $this->load->view('templates/user_footer');
    }

	public function edit()
	{
		$data['title'] = 'Ubah Profile';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$this->form_validation->set_rules('name', 'Full Name', 'required|trim');

		if ($this->form_validation->run() == false) {
			$this->load->view('templates/user_header', $data);
			$this->load->view('user/editprofil', $data);
			$this->load->view('templates/user_footer');
		} else {
			$name = $this->input->post('name');
			$email = $this->input->post('email');

			// Cek jika ada gambar yang diupload
			$upload_image = $_FILES['image']['name'];

			if ($upload_image) {
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = '12288';
				$config['upload_path'] = './assets/img/profile/';

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('image')) {
					$old_image = $data['user']['image'];
					if ($old_image != 'default.jpg') {
						unlink(FCPATH . 'assets/img/profile/' . $old_image);
					}

					$new_image = $this->upload->data('file_name');
					$this->db->set('image', $new_image);
				} else {
					echo $this->upload->display_errors();
				}
			}

			$this->db->set('name', $name);
			$this->db->where('email', $email);
			$this->db->update('user');

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Profil telah diubah ! </div>');
			redirect('costumer/profildata');
		}
	}

	public function changePassword()
	{
		$data['title'] = 'Ganti Password';
		$data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

		$this->form_validation->set_rules('current_password', 'Current Password', 'required|trim');
		$this->form_validation->set_rules('new_password1', 'New Password', 'required|trim|min_length[6]|matches[new_password2]');
		$this->form_validation->set_rules('new_password2', 'Confirm New Password', 'required|trim|min_length[6]|matches[new_password1]');

		if ($this->form_validation->run() == false) {
			$this->load->view('templates/user_header', $data);
			$this->load->view('user/gantipassword', $data);
			$this->load->view('templates/user_footer');
		} else {
			$current_password = $this->input->post('current_password');
			$new_password = $this->input->post('new_password1');
			if (!password_verify($current_password, $data['user']['password'])) {
				$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Password salah !</div>');
				redirect('costumer/changepassword');
			} else {
				if ($current_password == $new_password) {
					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Password tidak sama !</div>');
					redirect('costumer/changepassword');
				} else {
					//password sudah ok
					$password_hash = password_hash($new_password, PASSWORD_DEFAULT);

					$this->db->set('password', $password_hash);
					$this->db->where('email', $this->session->userdata('email'));
					$this->db->update('user');

					$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Password diubah !</div>');
					redirect('costumer/profildata');
				}
			}
		}
	}

	public function orders()
{
    $data['title'] = 'Pesanan Saya';
    $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

    $this->load->model('Customer_model');
    $data['orders'] = $this->Customer_model->get_orders_by_user($data['user']['id']);

    $this->load->view('templates/user_header', $data);
    $this->load->view('user/order', $data); // Buat view ini
    $this->load->view('templates/user_footer');
}

/** 
public function tambah_order()
{
    $data['title'] = 'Buat Pesanan Jastip';
    $data['user'] = $this->db->get_where('user', [
        'email' => $this->session->userdata('email')
    ])->row_array();

    $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
    $this->form_validation->set_rules('lokasi_penitipan', 'Lokasi Titipan', 'required|trim');
    $this->form_validation->set_rules('lokasi_pengantaran', 'Lokasi Pengantaran', 'required|trim');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim');
    $this->form_validation->set_rules('berat', 'Berat', 'required|numeric');

    if ($this->form_validation->run() == false) {
        $this->load->view('templates/user_header', $data);
        $this->load->view('user/tambah_orders', $data);
        $this->load->view('templates/user_footer');
    } else {
        $id_user = $data['user']['id'];
        $nama_barang = htmlspecialchars($this->input->post('nama_barang'));
        $deskripsi = htmlspecialchars($this->input->post('deskripsi'));
        $lokasi_penitipan = htmlspecialchars($this->input->post('lokasi_penitipan'));
        $lokasi_pengantaran = htmlspecialchars($this->input->post('lokasi_pengantaran'));
        $berat = floatval($this->input->post('berat'));
		$ongkir = ($berat <= 3) ? ($berat * 10000) : 10000;
		$total_harga = $ongkir;

        // Generate no resi otomatis
        $no_resi = 'AIKO-' . date('Ymd') . '-' . sprintf('%04d', rand(0, 9999));
		$is_notified_admin = 1; // beri tanda notifikasi ke admin

        $orderData = [
            'id_user' => $id_user,
            'nama_barang' => $nama_barang,
            'deskripsi' => $deskripsi,
			'berat' => $berat,
            'lokasi_penitipan' => $lokasi_penitipan,
            'lokasi_pengantaran' => $lokasi_pengantaran,
            'status' => 'menunggu',
            'no_resi' => $no_resi,
            'ongkir' => $ongkir,
            'total_harga' => $total_harga,
			'is_notified_admin' => $is_notified_admin,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('jastip_orders', $orderData);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan berhasil dibuat! Nomor resi: ' . $no_resi . '</div>');
        redirect('costumer/orders');
    }
}
	*/




	public function tambah_order()
{
    $data['title'] = 'Buat Pesanan Jastip';
    $data['user'] = $this->db->get_where('user', [
        'email' => $this->session->userdata('email')
    ])->row_array();

    $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
    $this->form_validation->set_rules('lokasi_penitipan', 'Lokasi Titipan', 'required|trim');
    $this->form_validation->set_rules('lokasi_pengantaran', 'Lokasi Pengantaran', 'required|trim');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim');
    $this->form_validation->set_rules('berat', 'Berat', 'required|numeric');
    $this->form_validation->set_rules('metode_pembayaran', 'Metode Pembayaran', 'required');

    if ($this->form_validation->run() == false) {
        $this->load->view('templates/user_header', $data);
        $this->load->view('user/tambah_orders', $data);
        $this->load->view('templates/user_footer');
    } else {
        $id_user = $data['user']['id'];
        $nama_barang = htmlspecialchars($this->input->post('nama_barang'));
        $deskripsi = htmlspecialchars($this->input->post('deskripsi'));
        $lokasi_penitipan = htmlspecialchars($this->input->post('lokasi_penitipan'));
        $lokasi_pengantaran = htmlspecialchars($this->input->post('lokasi_pengantaran'));
        $berat = floatval($this->input->post('berat'));
        $metode_pembayaran = $this->input->post('metode_pembayaran');

        $ongkir = ($berat <= 3) ? ($berat * 10000) : 10000;
        $total_harga = $ongkir;

        // Handle upload bukti bayar
        //$bukti_bayar = '';

        if(empty($_FILES['bukti_bayar']['name'])){
            $this->session->set_flashdata('error','Bukti Wajib di Upload');
            redirect('costumer/tambah_order');
            return;
        }


        elseif (!empty($_FILES['bukti_bayar']['name'])) {
            $config['upload_path'] = './assets/bukti_bayar/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = 'bukti_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('bukti_bayar')) {
                $uploadData = $this->upload->data();
                $bukti_bayar = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Upload bukti bayar gagal: ' . $this->upload->display_errors() . '</div>');
                redirect('costumer/tambah_order');
                return;
            }
        }

        $no_resi = 'AIKO-' . date('Ymd') . '-' . sprintf('%04d', rand(0, 9999));
        $is_notified_admin = 1;

        $orderData = [
            'id_user' => $id_user,
            'nama_barang' => $nama_barang,
            'deskripsi' => $deskripsi,
            'berat' => $berat,
            'lokasi_penitipan' => $lokasi_penitipan,
            'lokasi_pengantaran' => $lokasi_pengantaran,
            'status' => 'menunggu',
            'no_resi' => $no_resi,
            'ongkir' => $ongkir,
            'total_harga' => $total_harga,
            'metode_pembayaran' => $metode_pembayaran,
            'bukti_bayar' => $bukti_bayar,
            'is_notified_admin' => $is_notified_admin,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('jastip_orders', $orderData);

        // 2. Ambil ID yang baru saja dibuat
        $id_order = $this->db->insert_id();

        // 3. Buat no_resi berdasarkan id_order
        $no_resi = 'AIKO-' . date('Ymd') . '-' . sprintf('%04d', $id_order);
        
        // 4. Update data no_resi ke order yang baru saja dibuat
        $this->db->where('id', $id_order);
        $this->db->update('jastip_orders', ['no_resi' => $no_resi]);

        // Jika validasi sukses & data ditambahkan
$this->session->set_flashdata('message', 'Pesanan berhasil dibuat! Nomor resi: <br>' . $no_resi . '. <br> Mohon menunggu konfirmasi.');
redirect('costumer/tambah_order');

    }
}


public function tracking()
	{
		$data['title'] = 'Lacak Paket';
		$this->load->view('templates/user_header',$data);
		$this->load->view('user/tracking');
		$this->load->view('templates/user_footer');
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




}