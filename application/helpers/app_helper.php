<?php
function debug($exit = TRUE)
{
	$ci =& get_instance();
	$data = array(
		'query' => $ci->db->last_query(),
		'error' => $ci->db->error(),
	);

	print_r($data);
	if($exit){
		exit;
	}
}

function date_to_mysql_format($date)
{
	return date('Y-m-d', strtotime(str_replace('/', '-', $date)));
}

function american_date_to_mysql_format($date)
{
	$data = explode("/", $date);
	return $data[2] . "-" . $data[0] . "-" . $data[1];
}

function validate_date($date)
{
    if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date)){
        return true;
    }
    else{
        return false;
    }
}

function getDataByDiasUteis($startdate, $businessdays, $dateformat, $holidays = array()){  
    $i=1;  
    $dayx = strtotime($startdate);  

    while($i <= $businessdays){  
        $day = date('N',$dayx);  
        $date = date('Y-m-d',$dayx);  
        if($day < 6 && !in_array($date,$holidays))$i++;  
        $dayx = strtotime($date.' +1 day');  
    }  
    return date($dateformat,strtotime(date('Y-m-d', $dayx) . ' -1 day'));
}

function workdays_in_month($yr, $mo, $day = false)
{
    $day = $day ? $day : date("t");
    $dt = new DateTime($yr . $mo . '01');
    $dias = array();
    for ($d = 0; $d < $dt->format('t'); $d++, $dt->modify('next day')) {
        if($dt->format('N') < 6 && $dt->format('d') <= $day)
            $dias[] = (int) $dt->format('d');
    }
    return $dias;
}  

function check_plan_overflow($user_id)
{
    $CI =& get_instance();
    $CI->load->database();

    $user = $CI->db->get_where("users", array("user_id" => $user_id))->row_array();
    $data = date("Y-m-").$user['dia_vencimento'];
    $intervalo = "'".date("Y-m-d", strtotime($data))."' and '".date("Y-m-d", strtotime($data." +1 month"))."'";

    $logs = $CI->db->query("
        SELECT sum(qtde_creditos) as creditos_consumidos FROM logs
        where user_id = $user_id
        and data between $intervalo
    ")->row_array()['creditos_consumidos'];

    if($logs >= (int) $user['creditos_mensais']){
        return TRUE; //usuario já estrapolou o seu limite mensal de créditos
    }

    return FALSE; //usuário ainda possui creditos da assinatura mensal

}

function new_log($tipo_id, $user_id, $qtde_creditos = 1)
{
    $CI =& get_instance();
    $CI->load->database();

    $CI->db->insert("logs", array(
        "data" => date("Y-m-d H:i:s"),
        "tipo_log_id" => $tipo_id,
        "user_id" => $user_id,
        "qtde_creditos" => $qtde_creditos,
    ));
}

function get_capa_relatorio()
{
    $CI =& get_instance();
    $CI->load->database();

    $query = $CI->db->get_where("users", array("user_id" => get_token_data()->user_id));

    return $query->row_array()['capa_relatorio'];
}





