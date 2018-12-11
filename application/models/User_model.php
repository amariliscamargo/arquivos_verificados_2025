<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_model extends CI_Model {

	public function __construct()
	{
		$this->load->database();
	}

	public function check_token($token)
	{
		$exists = $this->db->get_where("users", array("token" => $token, "active" => 1));

		return ($exists->num_rows() > 0);
	}

	public function has_resumo($user_id)
	{
		$exists = $this->db->get_where("users", array("user_id" => $user_id, "tem_resumo" => 1));

		return ($exists->num_rows() > 0);
	}

	public function has_bi($user_id)
	{
		$exists = $this->db->get_where("users", array("user_id" => $user_id, "tem_bi" => 1));

		return ($exists->num_rows() > 0);
	}
	
}
