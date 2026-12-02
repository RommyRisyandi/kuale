<?php
defined('BASEPATH') OR exit ('No direct script access allowed');

/**
* 
*/
class Pelayan extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->model('kuale');
		$this->load->library('session');

		if($this->session->userdata('level')!="pelayan" && $this->session->userdata('level')!="kasir") {
			redirect('user/login');
		}
	}

	public function panduan()
	{
		$data['title'] = "Panduan Sebagai Pelayan | Kuale Foodcourt Singkawang";
		$this->load->view('pelayan/layout/head3', $data);
		$this->load->view('pelayan/layout/header');
		$this->load->view('pelayan/layout/sidenav');
		$this->load->view('pelayan/panduan');
		$this->load->view('pelayan/layout/footer3');
	}

	public function pesan()
	{
		$data['title'] = "Halaman Input Pesanan | Kuale Foodcourt Singkawang";
		$data['waktu'] = $this->input->post('waktu');
		$data['makanan'] = $this->kuale->select('tb_menu',array('kategori' => 'makanan'))->result_object();
		$data['minuman'] = $this->kuale->select('tb_menu',array('kategori' => 'minuman'))->result_object();
		
		$this->load->view('pelayan/layout/head2', $data);
		$this->load->view('pelayan/layout/header');
		$this->load->view('pelayan/layout/sidenav');
		$this->load->view('pelayan/tpesan', $data);
		$this->load->view('pelayan/layout/footer2');

	}
	
	public function apesan()
	{

		date_default_timezone_set("Asia/Bangkok");
		$id_menu = $this->input->post('id_menu');
		$jml_porsi = $this->input->post('jml_porsi');
		
		$tb_pesanan = array();
		$total = 0;
		$waktu = date("d/m/Y H:i:s");

		for ($i=0; $i < count($id_menu) ; $i++) { 

			if ($jml_porsi[$i] > 0) {
			$this->kuale->insert('tb_pesanan',array('no_meja' => $this->input->post('no_meja'),'id_menu' => $id_menu[$i] , 'jml_porsi' => $jml_porsi[$i]));
			$cek = $this->kuale->select('tb_menu', array('id_menu' => $id_menu[$i]))->row();
			$total += $cek->harga * $jml_porsi[$i];
			array_push($tb_pesanan, array('nama_menu' => $cek->nama_menu, 'harga' => $cek->harga, 'jml_porsi' => $jml_porsi[$i]));

		}
		}
		$data['title'] = "Struk Pesanan | Kuale Foodcourt Singkawang";
		$data['tb_pesanan'] = $tb_pesanan;
		$data['total'] = $total;
		$data['waktu'] =  $waktu;
		$data['no_meja'] = $this->input->post('no_meja');		
		$data['session'] = $this->session->userdata('pelogin');
		$this->load->view('pelayan/layout/head2', $data);
		$this->load->view('pelayan/layout/header');
		$this->load->view('pelayan/layout/sidenav');
		$this->load->view('pelayan/opesan', $data);
		$this->load->view('pelayan/layout/footer2');
	
	}

	public function kelola_meja()
	{
		
		$data['meja1'] = $this->kuale->select('tb_pesanan',array('no_meja' => '1', 'status' => '0'))->result_object();
		$data['meja2'] = $this->kuale->select('tb_pesanan',array('no_meja' => '2', 'status' => '0'))->result_object();
		$data['meja3'] = $this->kuale->select('tb_pesanan',array('no_meja' => '3', 'status' => '0'))->result_object();
		$data['meja4'] = $this->kuale->select('tb_pesanan',array('no_meja' => '4', 'status' => '0'))->result_object();
		$data['meja5'] = $this->kuale->select('tb_pesanan',array('no_meja' => '5', 'status' => '0'))->result_object();
		$data['meja6'] = $this->kuale->select('tb_pesanan',array('no_meja' => '6', 'status' => '0'))->result_object();
		$data['meja7'] = $this->kuale->select('tb_pesanan',array('no_meja' => '7', 'status' => '0'))->result_object();
		$data['meja8'] = $this->kuale->select('tb_pesanan',array('no_meja' => '8', 'status' => '0'))->result_object();
		$data['meja9'] = $this->kuale->select('tb_pesanan',array('no_meja' => '9', 'status' => '0'))->result_object();
		$data['meja10'] = $this->kuale->select('tb_pesanan',array('no_meja' => '10', 'status' => '0'))->result_object();
		$data['title'] = "Kelola Meja | Kuale Foodcourt Singkawang";
		$this->load->view('pelayan/layout/head2', $data);
		$this->load->view('pelayan/layout/header');
		$this->load->view('pelayan/layout/sidenav');
		$this->load->view('pelayan/kelola_meja', $data);
		$this->load->view('pelayan/layout/footer2');
	}

	public function selesai2($id_menu='')
	{
		$query = $this->kuale->update('tb_pesanan', array('status' => '1') , array( 'no_meja' => $id_menu));
		redirect('pelayan/kelola_meja','refresh');
	}

	public function logout()
	{
		$this->session->set_userdata('username', FALSE);
		$this->session->sess_destroy();
		redirect('user/index');
	}
}
