<?php
defined('BASEPATH') OR exit ('No direct access allowed');

class Login extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->model('kuale');
	}
	public function proseslogin()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$ceklogin = $this->kuale->proseslogin($username,$password);

		if($ceklogin){
			foreach ($ceklogin as $row) {
				$this->session->set_userdata('username', $row->username);
				$this->session->set_userdata('level', $row->level);

				if($this->session->userdata('level')=="admin"){
					redirect('admin/index');
				}elseif($this->session->userdata('level')=="pelayan"){
					redirect('pelayan/pesan');
				}elseif($this->session->userdata('level')=="dapur"){
					redirect('admin/index');
				}elseif($this->session->userdata('level')=="kasir"){
					redirect('pelayan/pesan');
				}
			}
		}else{
			$data['pesan']="Maaf, Username atau Password anda Salah!!!";
			$this->load->view('user/login',$data);
		}
	} 
}
		
		
