<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require(APPPATH.'libraries/REST_Controller.php');

class Profiler extends REST_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Profiler_model');
		$this->load->model('User_model');
		

		$this->token_data = get_token_data();
	} 

	//recebe dados de um teste profiler e salva o resultado na base do token correspondente
	public function index_post()
	{		
		set_time_limit(0);
		$request = $this->post();
		$request['nome'] = str_replace("'", "`", $request['nome']);

		$tipo_relatorio = $this->post("tipo_relatorio") ? $this->post("tipo_relatorio") : 1; //1- normal; 2- extendido

		$result_test = test_result($request, $this->token_data->idclifor);		
		$result_test['validacao_teste'] = utf8_decode($result_test['validacao_teste']);

		for( $i = 0; $i < count( $result_test['textoperfil'] ); $i++ ){
			$result_test['textoperfil'][$i] = utf8_decode( $result_test['textoperfil'][$i] );
		}
		for( $i = 0; $i < count( $result_test['tituloperfil'] ); $i++ ){
			$result_test['tituloperfil'][$i] = utf8_decode( $result_test['tituloperfil'][$i] );
		}
		//verificar se marcou 5 opcoes de cada etapa

		$result_test['data'] = empty($result_test['data']) ? date('Y-m-d H:i') : $result_test['data'];

		//salvar dados do resultado e logs
		$profiler_id = $this->Profiler_model->save_test($result_test, $tipo_relatorio, $request, $this->token_data->idclifor, $this->token_data->user_id, self::pdf_result($result_test, $tipo_relatorio));

		if($profiler_id !== FALSE){
		
			//opcao de devolver o PDF e consumir 1 credito	
			if((int)$this->post("devolver_resultado") == 1 &&
				$this->Profiler_model->desbloquear_teste($profiler_id, $this->token_data->user_id, $tipo_relatorio) ){

				$result = array(
					'status'  => TRUE,
					'message' => "Teste salvo com id $profiler_id.",
					'profiler_id' => $profiler_id,
					'perfil' => $this->Profiler_model->get_perfil_geral($profiler_id),
					'pdf' => $this->Profiler_model->get_pdf($profiler_id, $this->token_data->user_id),
					'payload' => array($this->Profiler_model->get_payload($profiler_id))
				);



				if($this->User_model->has_resumo($this->token_data->user_id)){
					$result['resumo'] = $this->Profiler_model->get_perfil_texto($profiler_id)[0];
				}

				if($this->User_model->has_bi($this->token_data->user_id)){
					$result['bi'] = [ $this->Profiler_model->get_json_profiler($profiler_id) ];
				}

				$this->set_response($result, REST_Controller::HTTP_OK);
				return TRUE;
			}		
			else{
				$result = array(
					'status'  => TRUE,
					'message' => "Teste salvo com id $profiler_id. O teste encontra-se bloqueado. Desbloqueie o teste para ter acesso ao resultado.",
					'profiler_id' => $profiler_id,
					'payload' => array($this->Profiler_model->get_payload($profiler_id))
				);

				if($this->User_model->has_resumo($this->token_data->user_id)){
					$result['resumo'] = $this->Profiler_model->get_perfil_texto($profiler_id)[0];
				}

				if($this->User_model->has_bi($this->token_data->user_id)){
					$result['bi'] = [ $this->Profiler_model->get_json_profiler($profiler_id) ];
				}

				$this->set_response($result, REST_Controller::HTTP_OK);
				return TRUE;
			}
			
		}
		
		$this->set_response([
				'status'  => FALSE,
				'message' => NULL,
				'error' => "Falha ao tentar salvar profiler. Motivos: - servidor instável, tente novamente; - JSON com formato inválido; - Cliente não cadastrado no CRM Solides como assinante;",
				'payload' => array($this->Profiler_model->get_payload($profiler_id))
		], REST_Controller::HTTP_OK);
	}

	/**
	
	 */
	public function index_get($profiler_id)
	{
		$dados_profiler = $this->Profiler_model->get_api_result($profiler_id);

		$result = array(
			'status'  => TRUE,
			'message' => "Consulta realizada com sucesso",
			'pdf' => $this->Profiler_model->get_pdf($profiler_id, $this->token_data->user_id),
			'perfil' => $dados_profiler['perfil'],
			'payload' => array($this->Profiler_model->get_payload($profiler_id))
		);

		if($this->User_model->has_resumo($this->token_data->user_id)){
			$result['resumo'] = $this->Profiler_model->get_perfil_texto($profiler_id)[0];
		}

		if($this->User_model->has_bi($this->token_data->user_id)){
			$result['bi'] = [ $this->Profiler_model->get_json_profiler($profiler_id) ];
		}

		$this->set_response($result, REST_Controller::HTTP_OK);
		return TRUE;	
	}

	public function raw_profiler_get($profiler_id)
	{
		$dados_profiler = $this->Profiler_model->get_api_result($profiler_id);
		$this->set_response([
			'status'  => TRUE,
			'message' => "Consulta realizada com sucesso",
			'pdf' => $this->Profiler_model->get_pdf($profiler_id, $this->token_data->user_id, FALSE),
			'perfil' => $dados_profiler['perfil'],
		], REST_Controller::HTTP_OK);
		return TRUE;	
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

	public function unblock_post()
	{
		$profiler_id = $this->post("profiler_id");
		
		if( $this->Profiler_model->desbloquear_teste( $this->post("profiler_id"), $this->token_data->user_id, $this->Profiler_model->get_tipo_profiler($this->post("profiler_id")) )) {

			$dados_profiler = $this->Profiler_model->get_api_result($this->post("profiler_id"));

			$result = array(
				'status'  => TRUE,
				'message' => "Teste desbloqueado.",
				'profiler_id' => $this->post("profiler_id"),
				'perfil' => $dados_profiler['perfil'],
				'pdf' => $this->Profiler_model->get_pdf($this->post("profiler_id"), $this->token_data->user_id),
				'payload' => array($this->Profiler_model->get_payload($profiler_id))
			);

			if($this->User_model->has_resumo($this->token_data->user_id)){
				$result['resumo'] = $this->Profiler_model->get_perfil_texto($this->post("profiler_id"))[0];
			}

			if($this->User_model->has_bi($this->token_data->user_id)){
				$result['bi'] = [ $this->Profiler_model->get_json_profiler($this->post("profiler_id")) ];
			}
		
			$this->set_response($result, REST_Controller::HTTP_OK);
			return TRUE;
		}	

		$this->set_response([
				'status'  => FALSE,
				'message' => NULL,
				'error' => "Falha ao tentar desbloquear um teste profiler. Possíveis motivos: 
					- profiler_id incorreto;
					- Seu usuário não tem permissão para executar essa ação;
					- Teste já estava desbloqueado;",
				'payload' => array($this->Profiler_model->get_payload($profiler_id))
		], REST_Controller::HTTP_OK);

	}


	public function teste_get()
	{
		
		$this->load->view('profiler/relatorio_extendido_append_view', $dados);
		$this->load->view('profiler/relatorio_extendido_view', $dados);
	}





	private function pdf_result($dados, $tipo_relatorio)
	{
		// MONTA IMAGENS DOS GRAFICOS PARA O PDF
		$coordenadas[0] = array($dados['d1pi'], $dados['d2pi'], $dados['d3pi'], $dados['d4pi']);
		$coordenadas[1] = array($dados['d5'], $dados['d6'], $dados['d7'], $dados['d8']);
		$coordenadas[2] = array($dados['d9'], $dados['d10'], $dados['d11'], $dados['d12']);
		$dados['perfil_isolado_img'] = "perfil_isolado_".time().".png";
		file_put_contents("./assets/images/temp/".$dados['perfil_isolado_img'], get_chart_image(get_chart_options("perfil_isolado", $coordenadas)));

		$coordenadas[0] = array($dados['g1_d1'], $dados['g1_d2'], $dados['g1_d3'], $dados['g1_d4']);
		$coordenadas[1] = array($dados['g1_d5'], $dados['g1_d6'], $dados['g1_d7'], $dados['g1_d8']);
		$dados['estilo_lideranca_img'] = "estilo_lideranca_".time().".png";
		file_put_contents("./assets/images/temp/".$dados['estilo_lideranca_img'], get_chart_image(get_chart_options("estilo_lideranca", $coordenadas)));

		$coordenadas[0] = array($dados['g3_d1'], $dados['g3_d2'], $dados['g3_d3'], $dados['g3_d4']);
		$dados['lideranca_atual_img'] = "lideranca_atual_".time().".png";
		file_put_contents("./assets/images/temp/".$dados['lideranca_atual_img'], get_chart_image(get_chart_options("lideranca_atual", $coordenadas)));

		$coordenadas[0] = array($dados['agressividade'], $dados['se_desenvolve_pelo_relacionamento'], $dados['facilidade_em_lidar_com_mudancas'], $dados['extroversao'], $dados['dominancia'], $dados['se_desenvolve_pelo_trabalho'], $dados['formalidade'], $dados['condescendencia'], $dados['concentracao'], $dados['aptidao_para_habilidades_tecnicas'], $dados['exatidao'], $dados['detalhismo'], $dados['hab_artistica'], $dados['paciencia'], $dados['empatia'], $dados['sociabilidade'], $dados['entusiasmo'], $dados['capacidade_de_sonhar'], $dados['automotivacao'], $dados['multi_tarefas'], $dados['independencia']);
		$dados['competencias_img'] = "competencias_".time().".png";
		file_put_contents("./assets/images/temp/".$dados['competencias_img'], get_chart_image(get_chart_options("competencias", $coordenadas)));
				
		$this->load->library('mpdf60/mpdf');
		
		if($tipo_relatorio == 2){
			$this->mpdf = new mPDF('','A4',0,'',0,0,0,0,0,0,'P');  
		}
		else{
			$this->mpdf = new mPDF('',    // mode - default ''
			 '',    // format - A4, for example, default ''
			 0,     // font size - default 0
			 '',    // default font family
			 10,    // margin_left
			 15,    // margin right
			 15,     // margin top
			 30,    // margin bottom
			 10,     // margin header
			 9,     // margin footer
			 'P');
		}
		$this->mpdf->SetDisplayMode('fullpage');

		// INSERE A CAPA
		$this->mpdf->SetImportUse();
		$this->mpdf->SetSourceFile(APPPATH. "third_party/profilers/capas_relatorio/".get_capa_relatorio());		
	    $this->mpdf->UseTemplate( $this->mpdf->ImportPage(1) );			
		$this->mpdf->AddPage();

		if($tipo_relatorio == 2){
			//Relatorio Extendido APPEND
			$path_pdf_append = APPPATH. "third_party/profilers/append_extendido.pdf";
			//$this->mpdf->SetImportUse();
			$pagecount = $this->mpdf->SetSourceFile($path_pdf_append);
			for ($i=1; $i<=($pagecount); $i++) {			    
			    $import_page = $this->mpdf->ImportPage($i);
			    $this->mpdf->UseTemplate($import_page);
			    $this->mpdf->AddPage();
			}
			$html = $this->load->view('profiler/relatorio_extendido_append_view', $dados, TRUE);
			//$html .= $this->load->view('profiler/relatorio_extendido_view', $dados, TRUE);
		}
		elseif($tipo_relatorio == 1){	

			$html = $this->load->view('profiler/relatorio_view', $dados, TRUE);
		}

		$this->mpdf->WriteHTML($html);

		//$this->mpdf->SetImportUse(); 
			


		// //escreve em arquivo
		$filename = APPPATH. "third_party/profilers/" .$this->token_data->user_id ."_".strtotime("now").".pdf";
		$this->mpdf->Output($filename, 'F');

		//apaga imagens
		unlink(FCPATH . "assets/images/temp/".$dados['perfil_isolado_img']);
		unlink(FCPATH . "assets/images/temp/".$dados['estilo_lideranca_img']);
		unlink(FCPATH . "assets/images/temp/".$dados['lideranca_atual_img']);
		unlink(FCPATH . "assets/images/temp/".$dados['competencias_img']);

		return $filename;

		//return $this->mpdf->Output("", "S");
		
		
	}
}