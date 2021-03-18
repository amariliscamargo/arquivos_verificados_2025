<?php
if ( !defined( 'BASEPATH' ) ) exit( 'No direct script access allowed' );

class SessionHook {
	private $CI;
	private $header;

	function __construct(){
        $this->CI =& get_instance();	
        $this->header = getallheaders();
		$this->CI->load->model('User_model');
		$this->CI->load->helper('jwt');		
		
		//trata header authorization minusculo
		if(array_key_exists('authorization', $this->header)){
			$this->header['Authorization'] = $this->header['authorization'];
		}
		elseif (array_key_exists('REDIRECT_HTTP_AUTHORIZATION', $_SERVER)) {
			$this->header['Authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
		}
    }

	public function check_login() {		
		
		
		if( isset($this->header['Authorization'])  
				&& $this->CI->router->fetch_method() != "docs"
				&& $this->CI->router->fetch_method() != "teste"
				&& $this->CI->router->fetch_method() != "create_token"
				&& $this->CI->router->fetch_class() != "cron"){
		
			$token_header = explode(" ", $this->header['Authorization'])[1];
			$token = token_validate( $token_header );
			
			if(!$token){
				//header("HTTP/1.1 401 Unauthorized");
				header('Content-Type: application/json; charset=UTF8');
				echo json_encode(array(
						"status" => "Access token is unknown or invalid",
						"error" => "not_authorized"
				));			
	    		exit;	
			}
			elseif ($token->exp < strtotime('now')){
				//header("HTTP/1.1 401 Unauthorized");
				header('Content-Type: application/json; charset=UTF8');
				echo json_encode(array(
						"status" => "Token has expired",
						"error" => "not_authorized"
				));
				exit;
			}

			elseif(!$this->CI->User_model->check_token($token_header)){
				header('Content-Type: application/json; charset=UTF8');
				echo json_encode(array(
						"status" => "Incorrect token or inactive user",
						"error" => "not_authorized"
				));
				exit;
			}
		}
		elseif (!isset($this->header['Authorization']) 
				&& $this->CI->router->fetch_method() != "docs"
				&& $this->CI->router->fetch_method() != "teste"
				&& $this->CI->router->fetch_method() != "create_token"
				&& $this->CI->router->fetch_class() != "cron"){
			//header("HTTP/1.1 401 Unauthorized");
			header('Content-Type: application/json; charset=UTF8');
			echo json_encode(array(
					"status" => "Access token is unknown or invalid",
					"error" => "not_authorized"
			));			
    		exit;
		}
		
	}

}