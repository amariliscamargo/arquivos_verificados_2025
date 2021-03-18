<?php
class Cron extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Profiler_model');

	}
	
	public function teste()
	{
		error_reporting(E_ALL);
		ini_set('display_errors', 0);
		$this->load->database();
		$banco = $this->load->database('producao', TRUE);

		$baco->select("request");
		$query = $banco->get("profilers")->result_array();

		foreach ($query as $lead) {
			$dados = json_decode($lead['request'], 1);
			echo $dados['nome'].";".$dados['email'].";".$dados['perfil'].";".$dados['cargo']."<br>";
		}
	}

	public function create_token_post()
	{
		$token = create_token(array(
			"name" => $this->post("nome"),
			"id" => $this->post("id"),
			"email" => $this->post("email"),
			"idclifor" => $this->post("idclifor")
		));

		$this->set_response([
					'status'  => TRUE,
					'message' => $token,
			], REST_Controller::HTTP_OK);
	}

}