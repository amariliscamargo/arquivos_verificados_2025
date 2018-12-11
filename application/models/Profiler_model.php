<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Profiler_model extends CI_Model {

	public function __construct()
	{
		$this->load->database();
		$this->solides_master_db = $this->load->database('solides_master_db', TRUE); 
	}

	public function save_test($result, $tipo_relatorio, $dados, $idclifor, $user_id, $pdf){
		// verificar se cliente não está cancelado na ASSINATURAS
		$cliente = $this->solides_master_db->query("
			SELECT * from ASSINATURAS
			WHERE IDCLIFOR = $idclifor
			and DATA_CANCELAMENTO is null
		");		

		if($cliente->num_rows() > 0){
			$idpass = $this->solides_master_db->query("
				SELECT max(IDPASS) as IDPASS from PSENDPASS
				where IDCLIFOR = $idclifor
				and IDEMP = 1
			")->row_array()['IDPASS'] + 1;

			$this->solides_master_db->insert("PSENDPASS",
				array(
					"IDPASS" => $idpass,
					"IDEMP" => 1,
					"IDCLIFOR" => $idclifor,
					"TIPO" => "C",
					"NOME" => $dados['nome'],
					"EMAIL" => $dados['email'],
					"DATAENVIO" => date("Y-m-d H:i:s"),
					"DATARESP" => date("Y-m-d H:i:s"),
				)
			);

			if($this->solides_master_db->affected_rows() > 0){
				$this->solides_master_db->insert("PPERFIL",
					array(
						"IDPASS" => $idpass,
						"IDEMP" => 1,
						"IDCLIFOR" => $idclifor,
						"TIPO" => "C",
						"NOMERESP" => $dados['nome'],
						"EMAIL" => $dados['email'],
						"SEXO" => $dados['sexo'],
						"HORAINICIO" => $dados['horainicio'],
						"HORAFIM" => $dados['horafinal'],
						"PERFILGERAL" => $result['perfil'],
						"ANALISTA" => $result['analista'],
						"EXECUTOR" => $result['executor'],
						"PLANEJADOR" => $result['planejador'],
						"COMUNICADOR" => $result['comunicador'],
						"ANALISTAN" => $result['analistan'],
						"EXECUTORN" => $result['executorn'],
						"PLANEJADORN" => $result['planejadorn'],
						"COMUNICADORN" => $result['comunicadorn'],
						"ANALISTAP" => $result['analistap'],
						"EXECUTORP" => $result['executorp'],
						"PLANEJADORP" => $result['planejadorp'],
						"COMUNICADORP" => $result['comunicadorp'],
						"QTDERESP1" => $result['itens_marcados2'], 
						"ANALISTA2" => $result['analista2'],
						"EXECUTOR2" => $result['executor2'],
						"PLANEJADOR2" => $result['planejador2'],
						"COMUNICADOR2" => $result['comunicador2'],
						"ANALISTAN2" => $result['analistan2'],
						"EXECUTORN2" => $result['executorn2'],
						"PLANEJADORN2" => $result['planejadorn2'],
						"COMUNICADORN2" => $result['comunicadorn2'],
						"ANALISTAP2" => $result['analistap2'],
						"EXECUTORP2" => $result['executorp2'],
						"PLANEJADORP2" => $result['planejadorp2'],
						"COMUNICADORP2" => $result['comunicadorp2'],
						"QTDERESP2" => $result['itens_marcados2'], 
						"ANALISTATOTAL" => $result['nivel_analista'],
						"EXECUTORTOTAL" => $result['nivel_executor'],
						"PLANEJADORTOTAL" => $result['nivel_planejador'],
						"COMUNICADORTOTAL" => $result['nivel_comunicador'],
						"BLOQUEADO" => 1,
						"TELEFONE" => isset($dados['telefone']) ? $dados['telefone'] : NULL,
						"CELULAR" => isset($dados['celular']) ? $dados['celular'] : NULL,
						"CARGO" => isset($dados['cargo']) ? $dados['cargo'] : NULL,
						"UF" => isset($dados['uf']) ? $dados['uf'] : NULL,
						"CPF" => isset($dados['cpf']) ? $dados['cpf'] : NULL,
						"BROWSERVERSION" => "gravado via profiler-api",
					)
				);

				if($this->solides_master_db->affected_rows() > 0){
					$this->db->insert("profilers",
						array(
							"request" => json_encode($dados),
							"api_result" => json_encode($result),
							"user_id" => $user_id,
							"created_at" => date("Y-m-d H:i:s"),
							"pdf" => $pdf,
							"idpass" => $idpass,
							"tipo" => $tipo_relatorio,
							"sexo" => isset($dados['sexo']) ? $dados['sexo'] : "",
							"resultado_arquivo" => 1
						)
					);
					$profiler_id = $this->db->insert_id();

					if($this->solides_master_db->affected_rows() > 0){
						return $profiler_id;
					}
				}
			}
		}

		return FALSE;
	}

	public function get_pdf($profiler_id, $user_id, $base_64 = TRUE)
	{
		$query = $this->db->get_where("profilers", array("profiler_id" => $profiler_id, "blocked" => 0, "user_id" => $user_id));

		if($query->num_rows() > 0){
			if($query->row_array()['resultado_arquivo'] == 0){
				return base64_encode($query->row_array()['pdf']);
			}
			else{
				$pdf = file_get_contents($query->row_array()['pdf']);
				return base64_encode($pdf);
			}
						
		}
		else{
			return "Profiler Bloqueado ou Usuário não tem permissão para acessar.";
		}
		
	}

	public function desbloquear_teste($profiler_id, $user_id, $tipo_teste)
	{
		// $qtde_creditos_debitados = ($tipo_teste == 2) ? 2 : 1;
		$qtde_creditos_debitados = 1;
		$log_tipo_id = ($tipo_teste == 1) ? 1 : 3;

		$this->db->join("profilers p", "p.user_id = u.user_id");
		$this->db->where("p.profiler_id", $profiler_id);
		$this->db->where("p.user_id", $user_id);
		$query = $this->db->get("users u");

		if($query->num_rows() > 0){
			$dados = $query->row_array();

			//verifica se usuario ja extrapolou seu limite de creditos mensais
			if(check_plan_overflow($user_id)){
				//verifica se o user é plano pre-pago ou pos-pago
				if($dados['pos_pago'] == 1){
					$log_tipo_id = ($tipo_teste == 1) ? 2 : 4;
				}
				else{
					return FALSE;
				}
			}
			//desbloquear
			$this->solides_master_db->update("PPERFIL",
				array("BLOQUEADO" => 0),
				array(
					"IDEMP" => 1,
					"IDCLIFOR" => $dados['idclifor'],
					"IDPASS" => $dados['idpass']
				)
			);

			if($this->solides_master_db->affected_rows() > 0){
				new_log($log_tipo_id, $user_id, $qtde_creditos_debitados);
				$this->db->update("profilers",
					array("blocked" => 0),
					array("profiler_id" => $profiler_id)
				);		
			// tirar 1 crédito
				$this->solides_master_db->query("
					UPDATE PCREDITO SET
					CREDITOS = CREDITOS - $qtde_creditos_debitados
					WHERE IDEMP = 1
					AND IDCLIFOR = {$dados['idclifor']}
				");

				if($this->solides_master_db->affected_rows() > 0){
					$idmovimento = $this->solides_master_db->query("
						SELECT max(IDMOVIMENTO) as IDMOVIMENTO from PMOVIMENTOS
						where IDCLIFOR = {$dados['idclifor']}
						and IDEMP = 1
					")->row_array()['IDMOVIMENTO'] + 1;

					$this->solides_master_db->insert("PMOVIMENTOS",
						array(
							"IDEMP" => 1,
							"IDCLIFOR" => $dados['idclifor'],
							"IDMOVIMENTO" => $idmovimento,
							"IDRESPONSAVEL" => 1,
							"DATA" => date("Y-m-d H:i:s"),
							"QTDE" => -$qtde_creditos_debitados,
							"TIPOMOV" => "CONSUMO VIA API",
						)
					);							

					
				}
				return TRUE;
			}
		}

		return FALSE;
	}

	public function can_user_access_profiler($profiler_id, $user_id)
	{
		$query = $this->db->get_where("profilers", array("profiler_id" => $profiler_id, "user_id" => $user_id));

		if($query->num_rows() > 0){
			return TRUE;
		}
		else{
			return FALSE;
		}
	}

	public function get_api_result($profiler_id)
	{
		$profiler = $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array();

		$dados = json_decode($profiler['api_result'], 1);
		$dados['data'] = $profiler['created_at'];
		$dados['sexo'] = $profiler['sexo'];

		if($profiler['blocked'] == 1){
			$dados['perfil'] = "Bloqueado";
		}
		return $dados;
	}

	public function get_tipo_profiler($profiler_id)
	{
		return $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array()['tipo'];
	}

	public function get_perfil_geral($profiler_id)
	{
		$json = $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array()['api_result'];

		return json_decode($json, 1)['perfil'];
	}

	public function get_payload($profiler_id)
	{
		$json = $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array()['request'];

		return json_decode($json, 1);
	}

	public function get_perfil_texto($profiler_id)
	{
		$json = $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array()['api_result'];

		return json_decode($json, 1)["textoperfil"];
	}

	public function get_json_profiler($profiler_id)
	{
		$json = $this->db->get_where("profilers", array("profiler_id" => $profiler_id))->row_array()['api_result'];
		return json_decode($json, 1);
	}
	
}



