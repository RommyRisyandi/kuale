<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->model('kuale');
	}
	
	public function index()
	{
		$data['title'] = 'Kuale Foodcourt Singkawang';
		$this->data['kuale'] = $this->db->get('tb_menu')->result_array();
		$this->load->view('user/layout/header', $data);
		$this->load->view('user/home',$this->data);
		$this->load->view('user/layout/footer');
	}
	public function about()
	{
		$data['title'] = 'Profil | Kuale Foodcourt Singkawang';
		$this->load->view('user/layout/header', $data);
		$this->load->view('user/about');
		$this->load->view('user/layout/footer');
	}
	public function menu()
	{
		$data['title'] = 'Daftar Menu | Kuale Foodcourt Singkawang';
		$this->data['kuale'] = $this->db->get('tb_menu')->result_array();
		$this->load->view('user/layout/header', $data);
		$this->load->view('user/menu',$this->data);
		$this->load->view('user/layout/footer');
	}
	public function gallery()
	{
		$data['title'] = 'Galeri | Kuale Foodcourt Singkawang';
		$this->load->view('user/layout/header', $data);
		$this->load->view('user/gallery');
		$this->load->view('user/layout/footer');
	}
	public function login()
	{
		$data['title'] = "Login | Kuale Foodcourt Singkawang";
		$this->load->view('user/login', $data);
		
	}

	public function test()
	{
		$this->load->view('user/test');
	}
}

/* End of file User.php */
/* Location: ./application/controllers/User.php */