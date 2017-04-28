<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_model extends CI_Model {

	public function __construct()
	{
		$this->load->database();
	}

	public function check_token($token){
	    echo $token;exit;
		$exists = $this->db->get_where("users", array("token" => $token, "active" => 1));

		return ($exists->num_rows() > 0);
	}
	
}