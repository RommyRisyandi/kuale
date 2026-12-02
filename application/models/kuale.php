<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kuale extends CI_Model {

	public function select($tabel,$where)
	{
		return $query = $this->db->get_where($tabel, $where);
	}

	public function selectAll($tabel)
	{
		return $query = $this->db->get($tabel);
	}

	public function update($tabel,$where,$id)
	{
		return $query = $this->db->update($tabel, $where, $id);
	}

	public function delete($tabel,$where)
	{
		return $query = $this->db->delete($tabel, $where);
	}
	public function insert($tabel,$data)
	{
		//if (!isset($data['tgl_pesan']))$data['tgl_pesan']=date("Y-m-d");
		$query = $this->db->insert($tabel, $data);
		return $query;
	}

	public function proseslogin($username,$password)
	{
		$this->db->select('username,password,level');
		$this->db->from('user');
		$this->db->where(array('username'=> $username,
							   'password' => SHA1($password)));
		$this->db->limit(1);

		$query = $this->db->get();

		if($query->num_rows()==1){
			return $query->result();
		}else{
			return false;
		}
	}
	
	public function selectLimit($tabel,$data,$limit,$offset)
	{
	return $query = $this->db->order_by('id', 'desc')->get_where($tabel, $data, $limit,$offset);	
	}
	
	public function get_by_role()
	{
		$this->db->select('tb_menu.*,tb_pesanan.id_menu As id_menu,COUNT(jml_porsi) as jml_porsi, tb_menu.nama_menu, tb_menu.harga');
		$this->db->join('tb_pesanan','tb_menu.id_menu = tb_pesanan.id_menu');
		$this->db->group_by('nama_menu');
		$this->db->from('tb_menu');
		$query = $this->db->get();
		return $query->result();
	}
}

/* End of file kuale.php */
/* Location: ./application/models/kuale.php */
