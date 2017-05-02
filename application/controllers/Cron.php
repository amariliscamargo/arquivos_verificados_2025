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
		ini_set('display_errors', 1);
		$this->load->helper('html');

		

		$request = $this->Profiler_model->get_api_result(41);
		
		$coordenadas[0] = array($request['d1pi'], $request['d2pi'], $request['d3pi'], $request['d4pi']);
		$coordenadas[1] = array($request['d5'], $request['d6'], $request['d7'], $request['d8']);
		$coordenadas[2] = array($request['d9'], $request['d10'], $request['d11'], $request['d12']);
		file_put_contents("./assets/images/temp/perfil_isolado.png", get_chart_image(get_chart_options("perfil_isolado", $coordenadas)));

		$coordenadas[0] = array($request['g1_d1'], $request['g1_d2'], $request['g1_d3'], $request['g1_d4']);
		$coordenadas[1] = array($request['g1_d5'], $request['g1_d6'], $request['g1_d7'], $request['g1_d8']);
		file_put_contents("./assets/images/temp/estilo_lideranca.png", get_chart_image(get_chart_options("estilo_lideranca", $coordenadas)));

		$coordenadas[0] = array($request['g3_d1'], $request['g3_d2'], $request['g3_d3'], $request['g3_d4']);
		file_put_contents("./assets/images/temp/lideranca_atual.png", get_chart_image(get_chart_options("lideranca_atual", $coordenadas)));

		$coordenadas[0] = array($request['agressividade'], $request['se_desenvolve_pelo_relacionamento'], $request['facilidade_em_lidar_com_mudancas'], $request['extroversao'], $request['dominancia'], $request['se_desenvolve_pelo_trabalho'], $request['formalidade'], $request['condescendencia'], $request['concentracao'], $request['aptidao_para_habilidades_tecnicas'], $request['exatidao'], $request['detalhismo'], $request['hab_artistica'], $request['paciencia'], $request['empatia'], $request['sociabilidade'], $request['entusiasmo'], $request['capacidade_de_sonhar'], $request['automotivacao'], $request['multi_tarefas'], $request['independencia']);
		file_put_contents("./assets/images/temp/competencias.png", get_chart_image(get_chart_options("competencias", $coordenadas)));

			

		$this->load->view('profiler/relatorio', $request);
	}

}