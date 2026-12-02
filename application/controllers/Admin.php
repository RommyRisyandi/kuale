<?php
defined('BASEPATH') OR exit ('No direct script access allowed');

/**
* 
*/
class Admin extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->model('kuale');
		$this->load->library(array('session','upload','form_validation'));

		if($this->session->userdata('level')!="admin" && $this->session->userdata('level')!="dapur") {
			redirect('user/login');
		}
	}

	// Halaman Menu
	public function index()
	{
		
		$data['title'] = "Data Produk | Kuale Foodcourt Singkawang";
		$data['data'] = $this->kuale->selectAll('tb_menu')-> 
		result_object();
		
		$this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/data', $data);
		$this->load->view('admin/layout/footer2');
		
		}
		
	// Halaman Tambah Menu
	public function upload()
	{
		if($this->input->post()) {
			$this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
			$this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
			$this->form_validation->set_rules('kategori', 'Kategori', 'required');
			$this->form_validation->set_rules('stok', 'Stok', 'required');

			if($this->form_validation->run() == FALSE) {

				$this->session->set_flashdata('error', validation_errors());
				redirect('admin/upload');
			}

				$config['upload_path'] 	 = './img/';
				$config['allowed_types'] = 'gif|jpg|png';
				$config['encrypt_name']  = TRUE;
				$config['max_size']  	 = '2048';

				$this->upload->initialize($config);

				if(!$this->upload->do_upload('userfile')) {

					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect('admin/index','refresh');
				}

			$upload = $this->upload->data();

			$data = array(
						'nama_menu' => htmlspecialchars($this->input->post('nama_menu', TRUE)),
						'harga' 	=> $this->input->post('harga', TRUE),
						'kategori' 	=> $this->input->post('kategori', TRUE),
						'stok' 		=> $this->input->post('stok', TRUE),
						'foto' 		=> $upload['file_name']);
			
			$this->kuale->insert('tb_menu',$data);
			$this->session->set_flashdata('success', 'Menu berhasil ditambahkan');
			redirect('admin','refresh');
				
			}

		$data['title'] = "Tambah Menu | Kuale Foodcourt Singkawang";

		$this->load->view('admin/layout/head', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/upload');
		$this->load->view('admin/layout/footer');
	}

	// Halaman Edit Menu
	public function edit($id_menu)
	{
		$menu = $this->kuale->select('tb_menu', array('id_menu' => $id_menu))->row();

		if(!$menu){
			show_404();
		}

		if($this->input->post()) {
			$this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
			$this->form_validation->set_rules('harga', 'Harga', 'required|numeric');
			$this->form_validation->set_rules('kategori', 'Kategori', 'required');
			$this->form_validation->set_rules('stok', 'Stok', 'required');

			if($this->form_validation->run() == FALSE){

				$this->session->set_flashdata('error', validation_errors());
				redirect('admin/edit/'.$id_menu);
			}

			$data = array(
						'nama_menu' => htmlspecialchars($this->input->post('nama_menu', TRUE)),
						'harga' 	=> $this->input->post('harga', TRUE),
						'kategori' 	=> $this->input->post('kategori', TRUE),
						'stok' 		=> $this->input->post('stok', TRUE));

			if(!empty($_FILES['userfile']['name'])) {

				$config['upload_path'] 		= './img/';
				$config['allowed_types'] 	= 'gif|jpg|png';
				$config['encrypt_name'] 	= TRUE;
				$config['max_size']  		= '2048';
				
				$this->upload->initialize($config);

				if($this->upload->do_upload('userfile')) {

				$upload = $this->upload->data();

				$data['foto'] = $upload['file_name'];

				if($menu->foto != '' && file_exists('./img/'.$menu->foto)) {
					unlink('./img/'.$menu->foto);
				}
			}else{

				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('admin/edit/'.$id_menu);
			}
		}
				$this->kuale->update('tb_menu', $data, array('id_menu' => $id_menu));
				$this->session->set_flashdata('succes', 'Menu berhasil diupdate');
				redirect('admin');
		}
		$data['title'] = "Edit Menu | Kuale Foodcourt Singkawang";
		$data['r'] = $menu;

		$this->load->view('admin/layout/head', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/edit', $data);
		$this->load->view('admin/layout/footer');

	}

	// Hapus Menu
	public function hapus($id_menu)
	{
		$menu = $this->kuale->select('tb_menu', array('id_menu' => $id_menu))->row();
		if(!$menu){
			show_404();
		}

		if($menu->foto != '' && file_exists('./img/'.$menu->foto)) {
			unlink('./img/'.$menu->foto);
		}

		
		$this->kuale->delete('tb_menu',array('id_menu' => $id_menu));
		$this->session->set_flashdata('success', 'Menu berhasil dihapus');
		redirect('admin');
	}
	// End Halaman Menu

	// Halaman Stok
	public function stok()
	{
		$data['title'] = "Stok Produk | Kuale Foodcourt Singkawang";
		$data['tb_menu'] = $this->kuale->selectAll('tb_menu')->result_object();

		$this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/stok', $data);
		$this->load->view('admin/layout/footer2');

	}

	public function habis($id_menu='')
	{
		$query = $this->kuale->update('tb_menu', array('stok' => 'Habis') , array( 'id_menu' => $id_menu));
		redirect('admin/stok','refresh');
	}
	public function ada($id_menu='')
	{
		$query = $this->kuale->update('tb_menu', array('stok' => 'Ada') , array( 'id_menu' => $id_menu));
		redirect('admin/stok','refresh');
	}
	// End Halaman Stok

	public function panduan()
	{
		$data['title'] = "Panduan Sebagai Admin Utama | Kuale Foodcourt Singkawang";
		
		$this->load->view('admin/layout/head3', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/panduan');
		$this->load->view('admin/layout/footer3');
	}
	
	// Halaman Karyawan
	public function karyawan()
	{
		$data['title'] = "Data Karyawan | Kuale Foodcourt Singkawang";
		$data['data'] = $this->kuale->selectAll('user')->result_object();

		$this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/data2', $data);
		$this->load->view('admin/layout/footer2');
	}

	// Tambah Karyawan
	public function tambah()
	{
		if($this->input->post()) {

			$this->form_validation->set_rules('nama', 'Nama', 'required');
			$this->form_validation->set_rules('username', 'Username', 'required|is_unique[user.username]');
			$this->form_validation->set_rules('password', 'Password', 'required');
			$this->form_validation->set_rules('level', 'Level', 'required');


			if($this->form_validation->run() == FALSE) {

				$this->session->set_flashdata('error', validation_errors());
				redirect('admin/tambah');
			}
			
			$data = array(
			'nama' 	   => htmlspecialchars($this->input->post('nama', TRUE)),
			'username' => htmlspecialchars($this->input->post('username', TRUE)),
			'password' => SHA1($this->input->post('password')),
			'level'    => $this->input->post('level', TRUE));
			
			$this->kuale->insert('user', $data);
			
			$this->session->set_flashdata('success', 'Karyawan berhasil ditambahkan');
			
			redirect('admin/karyawan','refresh');
			
		}
		
		$data['title'] = "Tambah Karyawan | Kuale Foodcourt Singkawang";
		
		$this->load->view('admin/layout/head', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/tambah');
		$this->load->view('admin/layout/footer');

	}

	public function edit2($id_user)
	{
		$user = $this->kuale->select('user', array('id_user' => $id_user))->row();

		if(!$user){
			show_404();
		}

		if($this->input->post()) {

			$this->form_validation->set_rules('nama', 'Nama', 'required');
			$this->form_validation->set_rules('username', 'Username', 'required|is_unique[user.username]');
			$this->form_validation->set_rules('level', 'Level', 'required');

			if($this->form_validation->run() == FALSE){

				$this->session->set_flashdata('error', validation_errors());
				redirect('admin/edit2/'.$id_user);
			}
			
			$data = array(
				'nama' 	   => htmlspecialchars($this->input->post('nama', TRUE)),
				'username' => htmlspecialchars($this->input->post('username', TRUE)),
				'level'    => $this->input->post('level', TRUE));
			if($this->input->post('password') != '') {

				$data['password'] = SHA1($this->input->post('password'));
			
				}

				$this->kuale->update('user', $data, array('id_user' => $id_user));
				$this->session->set_flashdata('success', 'Karyawan berhasil diupdate');
				redirect('admin/karyawan');
		}
		$data['title'] = "Edit Karyawan | Kuale Foodcourt Singkawang";
		$data['r'] = $user;
		
		
		$this->load->view('admin/layout/head', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/edit2', $data);
		$this->load->view('admin/layout/footer');
	}
	// Hapus Karyawan
	public function hapus2($id_user)
	{
		$this->kuale->delete('user',array('id_user' => $id_user));
		$this->session->set_flashdata('success','Karyawan berhasil dihapus');
		redirect('admin/karyawan','refresh');
	}
	// End Karyawan
	public function laporan()
	{
		
		$data['title'] = "Laporan Penjualan Produk | Kuale Foodcourt Singkawang";
		date_default_timezone_set("Asia/Bangkok");
		$waktu = date("d/m/Y");
		$data['waktu'] =  $waktu;
		$data['data'] = $this->kuale->get_by_role();
		
		$this->load->view('admin/layout/head2', $data);
		$this->load->view('admin/layout/header');
		$this->load->view('admin/layout/sidenav');
		$this->load->view('admin/laporan', $data);
		$this->load->view('admin/layout/footer2');

	}
	public function c_delete()
	{
		$this->db->empty_table('tb_pesanan');
		redirect('admin/laporan');

	}


	public function logout()
	{
		$this->session->set_userdata('username', FALSE);
		$this->session->sess_destroy();
		redirect('user/index');
	}
	
}

/* End of file Admin.php */
/* Location: ./application/controllers/Admin.php */