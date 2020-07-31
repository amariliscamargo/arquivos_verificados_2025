<?php 
    $barra_E = "height: ". ((number_format($barraverde_E, 2, ".", "") * 135) / 100)."px;";
    $barra_C = "height: ". ((number_format($barraverde_C, 2, ".", "") * 135) / 100)."px;";
    $barra_P = "height: ". ((number_format($barraverde_P, 2, ".", "") * 135) / 100)."px;";
    $barra_A = "height: ". ((number_format($barraverde_A, 2, ".", "") * 135) / 100)."px;";
?>
<!DOCTYPE HTML>

<html>

<head>
    <title>Tecnologia Solides</title>
    <meta charset="utf-8" />
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1" /> -->
    
    <!-- <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/main.css" /> -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/style.css" />
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/relatorio.css" />
    
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/jasny-bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap-select.min.css" type="text/css">
    <!-- Material CSS -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/material-kit.css" type="text/css">

    <style type="text/css">   

    .center {
        margin: auto;
        width: 50%;
        border: 3px solid green;
        padding: 10px;
    }

    .table-borderless > tbody > tr > td,
    .table-borderless > tbody > tr > th,
    .table-borderless > tfoot > tr > td,
    .table-borderless > tfoot > tr > th,
    .table-borderless > thead > tr > td,
    .table-borderless > thead > tr > th {
        border: none;
    }

    .title{
      font-weight: bold;
    }

    .report-header{
      background-image: url("<?php echo base_url() ?>assets/images/report_head.png");
      height: 300px;
      background-size: cover;
    }

    .table-disc{
      padding: 20px;
    }

  </style>
</head>

<body>

    <!-- Pag. 1 - CAPA -->
    
    <div class="row">
        <img src="<?php echo base_url() ?>assets/img/header_img.png">

    </div>

    <div class="row">
        <!-- <div class="faixa-verde vazia col-xs-11"></div> -->

        <div class="perfil-profissional container">
            <div class="col-xs-12 nome">
                <h2>
                    <?php echo $nome; ?> 
                </h2>
            </div>
            <br>
            <div class="caixa-perfil col-xs-3 ">
                <h4 class="titulo-branco">
                    Perfil
                </h4>
                <h2 class="perfil-comportamental texto-branco">
                    <?php echo $perfil; ?>
                </h2>
            </div>

            <div class="caixa-sexo col-xs-3 ">
                <h4 class="titulo-branco">
                    Sexo
                </h4>
                <h3 class="info texto-branco">
                    <?php echo $sexo ?>
                </h3>
            </div>

            <!-- <div class="caixa-nascimento col-xs-3 ">
                <h4 class="titulo-branco">
                    Nascimento
                </h4>
                <h3 class="info texto-branco">
                    15/12/1985
                </h3>
            </div> -->
            
        </div>
        <br>
        <div class="perfil-profissional container">
            <div class="tempo-processamento col-xs-11">
                <h5>
                    <?php if( is_null( $data ) ) $data = date('Y-m-d')?>
                    PROCESSADO EM: <?=date( 'd/m/Y - H:i:h', strtotime( $data ) )?>
                </h5>
            </div>
        </div>
        
        <div class="perfil-profissional ultimo-item container">
            <div class="tempo-processamento col-xs-11">
                <h5>
                    VALIDAÇÃO DO TESTE: <?php echo $validacao_teste ?>
                </h5>                
            </div>
        </div>

       
    </div>

    <!-- Pag. 2 -->
    <pagebreak>
    <div class="pagina container-fluid">
        <div class="row">
            <div class="faixa-verde col-xs-11">
                <h1 class="titulo-faixa">
                    Entenda os Índices
                </h1>
            </div>
        </div>

        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    EN
                </h3>
                <h4 class="texto-branco">
                    <?php echo $nivelenergia;?>
                    <br> <?php echo number_format($forca_candidato, 2, ",", "."); ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Energia
                </h4>
                <p>
                    Energia indica o "pique" para o trabalho, a capacidade de mudar e a habilidade de absorver o estresse mais facilmente. Se ela estiver Baixa, Muito Baixa ou Extremamente Baixa, observe o IEM abaixo para checar se as exigências do meio externo estão muito grandes, demandando muitas habilidades não naturais do perfil.
                </p>
            </div>
        </div>

        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    IEM
                </h3>
                <h4 class="texto-branco">
                    <?php echo $nivelestress;?>
                    <br> <?php echo $indicestress; ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Índice de Exigência do Meio
                </h4>
                <p>
                    O IEM mede o quão forte é a exigência do meio externo. Além do índice poderemos ver nos gráficos as cobranças do meio externo de maneira comparativa. Temos nosso perfil interno e nossa percepção de como deveríamos ser para ter um desempenho melhor. Esta segunda parte é a cobrança do meio externo.
                </p>
            </div>
        </div>

        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    IA
                </h3>
                <h4 class="texto-branco">
                    <?php echo $ia_nivel; ?>
                    <br> <?php echo number_format($ia, 2, ", ", "."); ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Indice de Aproveitamento
                </h4>
                <p>
                    O Perfil com IA alto indica que a pessoa se encontra num momento em que percebe que suas habilidades estão sendo bem aproveitadas em suas atividades. O IA baixo significa sub aproveitamento, é uma subutilização de suas habilidades, pode ser por fluxo de trabalho muito lento, excesso de pessoal no departamento, paralisações ou interrupções de trabalho muito frequentes.
                </p>
            </div>
        </div>

        
        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    MRL
                </h3>
                <h4 class="texto-branco">
                    <?php echo $moral_nivel; ?>
                    <br> <?php echo number_format($moral, 2, ", ", "."); ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Moral
                </h4>
                <p>
                    Moral indica o nível de auto aprovação da pessoa em termos de seu desempenho profissional e/ou pessoal. Moral alto: Significa que a pessoa tem uma boa auto aprovação profissional, acredita que está caminhando na direção certa de seu desenvolvimento. Moral baixo: Significa que a pessoa sente que muitas mudanças devem ocorrer para que seu desempenho melhore.
                </p>
            </div>
        </div>

        <pagebreak>

         <!-- Pag. 3 -->

        <div class="row">
            <div class="faixa-verde col-xs-11">
                <h1 class="titulo-faixa">
                    Entenda os Índices
                </h1>
            </div>
        </div>



        <div class="indice ultimo-item container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    IP
                </h3>
                <h4 class="texto-branco">
                    <?php echo $nivelip; ?>
                    <br> <?php echo number_format($indice_positivo, 2, ", ", "."); ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Indice de Positividade
                </h4>
                <p>
                    O IP mede a autoestima do individuo. Indica o nível de auto aprovação em termos de seu desempenho principalmente em questões pessoais. É a relação entre as características positivas e as negativas que o indivíduo enxerga em si mesmo em questão de autovalor ou de autocrítica.
                </p>
            </div>
        </div>



       
        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    AMP
                </h3>
                <h4 class="texto-branco">
                    <?php echo $amplitude_nivel; ?>
                    <br> <?php echo number_format($amplitude, 2, ", ", "."); ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Amplitude
                </h4>
                <p>
                    A Amplitude indica o quão forte é a importância do ambiente de trabalho na produtividade do profissional. Uma Amplitude alta significa que o ambiente propício para este perfil aumenta sua produtividade. Também indica o quanto a pessoa impacta em seu ambiente de trabalho. A amplitude alta significa que a pessoa provoca um impacto (positivo e/ou negativo) no grupo onde está inserido.
                </p>
            </div>
        </div>

        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    TR
                </h3>
                <h4 class="texto-branco">
                    <?php echo $niveltempo; ?>
                    <br> <?php echo $tempoconsumido; ?>
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Tempo de Resposta
                </h4>
                <p>
                    TR indica o tempo que o avaliado consumiu para responder ao questionário online. Este índice informa muito sobre o autoconhecimento do avaliado. Pessoas que raramente ou nunca pararam para refletir sobre seu comportamento têm mais dificuldade em identificar seu estilo, fazer uma autocrítica e definir seu perfil. O ideal é encontrarmos tempos que variam de 3 a 11 minutos, valores acima de 11 indicam que a pessoa teve dificuldade em identificar seu perfil, abaixo de 3 indica que ela avaliou muito rapidamente as alternativas.
                </p>
            </div>
        </div>

       
        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    IF
                </h3>
                <h4 class="texto-branco">
                    <?php echo $flexibilidade; ?>
                    <br> <?php echo $flex_nivel; ?> 
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Indice de Flexibilidade
                </h4>
                <p>
                    IF mede o quanto a pessoa pode mudar seu comportamento e com que facilidade pode fazê-lo. Além da atitude aponta com que facilidade o indivíduo aceita e absorve novos conceitos e quebra de paradigmas, quando necessário. O IF varia de acordo com a época em que foi respondido o questionário, pois envolve além do perfil, o estado emocional e profissional para absorção de novos conceitos e desafios naquele momento.
                </p>
            </div>
        </div>

        <pagebreak>
        <div class="row">
            <div class="faixa-verde col-xs-11">
                <h1 class="titulo-faixa">
                    Entenda os Índices
                </h1>
            </div>
        </div>


        <div class="indice container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    ENP
                </h3>
                <h4 class="texto-branco">
                    <?php echo $energperfil; ?>
                    <br> <?php echo $nivel_energperfil; ?> 
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Energia do Perfil
                </h4>
                <p>
                    É a energia natural do perfil da pessoa. Este indicador traduz a energia pelo perfil comportamental, e não pela situação em que a pessoa está passando. Seria como o potencial de energia que ele pode entregar em seu perfil.
                </p>
            </div>
        </div>

        <div class="indice ultimo-item container">
            <div class="caixa-cinza col-xs-2">
                <h3 class="titulo-laranja">
                    INC
                </h3>
                <h4 class="texto-branco">
                    <?php echo $incitabilidade; ?>
                    <br> <?php echo $nivel_incitab; ?> 
                </h4>
            </div>

            <div class="texto-indices col-xs-9">
                <h4 class="titulo-verde">
                    Incitabilidade
                </h4>
                <p>
                    É o potencial de reação a estímulos. É o quanto a pessoa incendeia com uma nova idéia ou desafio.
                </p>
            </div>
        </div>

        <pagebreak>

        <!-- Pag. 4 -->

        <div class="row">
            <div class="faixa-verde col-xs-8">
                <h1 class="titulo-faixa">
                    Gráficos
                </h1>
            </div>

            <div class="legendas col-xs-7">
                <h3>
                    LEGENDAS
                </h3>
                <ul class="bolinhas ">
                    <li>
                        <div class="bolinha-vermelha col-xs-1"></div> Executor/Dominância
                    </li>
                    <li>
                        <div class="bolinha-amarela col-xs-1"></div> Comunicador/Informalidade
                    </li>
                    <li>
                        <div class="bolinha-verde col-xs-1"></div> Planejador/Condescendência
                    </li>
                    <li>
                        <div class="bolinha-azul col-xs-1"></div> Analista/Formalidade
                    </li>
                </ul>
            </div>
        </div>

        <div class="grafico ultimo-item container">
            <div class="img-grafico col-xs-3">
                <img src="<?php echo base_url() ?>assets/images/temp/<?php echo $perfil_isolado_img ?>">
            </div>

            <div class="texto-graficos col-xs-10">
                <p>
                    Este gráfico exibe o Perfil Isolado. A linha azul é como a pessoa é, e a linha vermelha, como o ambiente cobra de ela ser. O primeiro ponto de cada linha é a característica de Executor, o segundo de Comunicador, terceiro Planejador e o último AnalistaEste gráfico mostra o perfil interno e a cobrança do meio externo. O primeiro ponto de cada linha é o perfil Executor, o segundo ponto de cada linha é o Comunicador, terceiro Planejador e quarto Analista. A linha azul indica o perfil interno, como a pessoa realmente é, em sua natureza, e como age em ambientes familiares. A linha vermelha indica como o meio externo está cobrando que ela seja. Observe as diferenças que estão sendo exigidas de mudança de comportamento em cada ponto, e a força destas alterações demandadas. Fortes alterações demandam consumo de energia mas também conduzem a aprendizado. Poucas alterações indicam boa adaptação da pessoa às funções exercidas mas também poucos desafios.
                </p>
            </div>
        </div>

        <pagebreak>        
        <br><br><br>
        <div class="grafico ultimo-item container margem-superior">
            <div class="img-grafico col-xs-3">
                <img src="<?php echo base_url() ?>assets/images/temp/<?php echo $estilo_lideranca_img ?>">
            </div>

            <div class="texto-graficos col-xs-10">
                <p>
                    Este gráfico exibe o Estilo de Liderança. A linha azul é como a pessoa é, e a linha vermelha, como o ambiente cobra de ela ser. O primeiro ponto de cada linha é a característica de DOMINÂNCIA, o segundo de INFORMALIDADE, terceiro CONDESCENDÊNCIA e o último FORMALIDADEO gráfico de Estilo de Liderança, o primeiro ponto é o de Dominância, o segundo de Informalidade, o terceiro Condescendência e o quarto Formalidade. Observe os pontos que estão acima da linha horizontal central para checar os perfis predominantes. Também aqui a linha azul é o perfil interno e a linha vermelha é a cobrança do meio externo. Perceba a intensidade de diferenças entre cada ponto entre as linhas azul e vermelha. Confira nos índices, o nível do IEM para ver a classificação da intensidade das alterações demandadas, e a Energia para observar a força para a pessoa lidar com estas alterações
                </p>
            </div>
        </div>

       <hr class="final-pagina">

        <div class="grafico ultimo-item container">
            <div class="img-grafico col-xs-3">
                <img src="<?php echo base_url() ?>assets/images/temp/<?php echo $lideranca_atual_img ?>">
            </div>

            <div class="texto-graficos col-xs-10">
                <p>
                    Este gráfico exibe a Síntese do Estilo de Liderança, é como a pessoa esta agindo, como ela está se adequando entre o que ela é e a cobrança do meio externo, os pontos na linha são: DOMINÂNCIA, INFORMALIDADE, CONDESCENDÊNCIA e FORMALIDADEO gráfico de Liderança Atual indica como a pessoa está agindo atualmente com relação ao seu estilo de liderança. Verifique o desenho da linha com o que o ambiente externo está exigindo no gráfico anterior para checar se a pessoa está entregando o modelo demandado ou se precisa de ajustes em seu estilo ou na própria demanda
                </p>
            </div>
        </div>

        <pagebreak>

        <!-- Pag. 5 -->

        <div class="row">
            <div class="faixa-verde col-xs-8">
                <h1 class="titulo-faixa">
                    Sobre os Perfis
                </h1>
            </div>

            <div class="legendas col-xs-7">
                <h3>
                    LEGENDAS
                </h3>
                <ul class="bolinhas ">
                    <li>
                        <div class="bolinha-azul col-xs-1"></div> + pontos fortes
                    </li>
                    <li>
                        <div class="bolinha-azul col-xs-1"></div> - pontos a desenvolver
                    </li>                    
                </ul>
            </div>

            <div class="perfil container-b">
                <table>
                <tr>
                    <td class="bolinha-vermelha-grande" ></td>
                    <td><h3>Executor</h3></td>
                    <td class="espaco-tabela"></td>
                    <td></td>
                    <td class="espaco-tabela"></td>
                    <td class="bolinha-amarela-grande"></td>
                    <td><h3>Comunicador</h3></td>
                    <td class="espaco-tabela"></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="graficos" colspan="2">       
                        <table>
                            <tr>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_E; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_vermelha.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_C; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_P; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_A; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                            </tr>
                            <tr>
                                <td><?php echo $nivel_d1pi ?></td>
                                <td><?php echo $nivel_d2pi ?></td>
                                <td><?php echo $nivel_d3pi ?></td>
                                <td><?php echo $nivel_d4pi ?></td>
                            </tr>
                        </table>                                    
                    </td>
                    <td></td>   
                   
                    <td>
                        <table>
                        <tr>
                            <td class="ponto-forte-grande">+</td>
                            <td><h3><?php echo number_format($perc_executor2colp, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-fraco-grande">-</td>
                            <td><h3><?php echo number_format($perc_executor2coln, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-geral">G</td>
                            <td><h3><?php echo number_format($perc_executor, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        </table>
                    </td>
                    <td></td>
                    <td class="graficos" colspan="2">
                        <table>
                            <tr>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_E; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_C; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_amarela.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_P; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_A; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                            </tr>
                            <tr>
                                <td><?php echo $nivel_d1pi ?></td>
                                <td><?php echo $nivel_d2pi ?></td>
                                <td><?php echo $nivel_d3pi ?></td>
                                <td><?php echo $nivel_d4pi ?></td>
                            </tr>
                        </table>       
                    </td>
                    <td></td>
                    
                    <td>
                        <table>
                        <tr>
                            <td class="ponto-forte-grande">+</td>
                            <td><h3><?php echo number_format($perc_comunicador2sanp, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-fraco-grande">-</td>
                            <td><h3><?php echo number_format($perc_comunicador2sann, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-geral">G</td>
                            <td><h3><?php echo number_format($perc_comunicador, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        </table>
                    </td>
                </tr>
                </table>
            </div>    

            <div class="perfil container-b">
                <table>
                <tr>
                    <td class="bolinha-verde-grande" ></td>
                    <td><h3>Planejador</h3></td>
                    <td class="espaco-tabela"></td>
                    <td></td>
                    <td class="espaco-tabela"></td>
                    <td class="bolinha-azul-grande"></td>
                    <td><h3>Analista</h3></td>
                    <td class="espaco-tabela"></td>
                    <td></td>
                </tr>

                <tr>
                    <td class="graficos" colspan="2">
                        <table>
                            <tr>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_E; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_C; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_P; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_verde.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_A; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                            </tr>
                            <tr>
                                <td><?php echo $nivel_d1pi ?></td>
                                <td><?php echo $nivel_d2pi ?></td>
                                <td><?php echo $nivel_d3pi ?></td>
                                <td><?php echo $nivel_d4pi ?></td>
                            </tr>
                        </table>       
                    </td>
                    <td></td>   
                   
                    <td>
                        <table>
                        <tr>
                            <td class="ponto-forte-grande">+</td>
                            <td><h3><?php echo number_format($perc_planejador2flep, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-fraco-grande">-</td>
                            <td><h3><?php echo number_format($perc_planejador2flen, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-geral">G</td>
                            <td><h3><?php echo number_format($perc_planejador, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        </table>
                    </td>
                    <td></td>
                    <td class="graficos" colspan="2">
                        <table>
                            <tr>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_E; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_C; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_P; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_cinza.fw.png" /></td>
                                <td style="vertical-align: bottom;">
                                    <img style="<?php echo $barra_A; ?>" class="coluna" src="<?php echo base_url() ?>assets/img/barra_azul.fw.png" /></td>
                            </tr>
                            <tr>
                                <td><?php echo $nivel_d1pi ?></td>
                                <td><?php echo $nivel_d2pi ?></td>
                                <td><?php echo $nivel_d3pi ?></td>
                                <td><?php echo $nivel_d4pi ?></td>
                            </tr>
                        </table>       
                    </td>
                    <td></td>
                    
                    <td>
                        <table>
                        <tr>
                            <td class="ponto-forte-grande">+</td>
                            <td><h3><?php echo number_format($perc_analista2melp, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-fraco-grande">-</td>
                            <td><h3><?php echo number_format($perc_analista2meln, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        <tr>
                            <td class="ponto-geral">G</td>
                            <td><h3><?php echo number_format($perc_analista, 2, ",", ".") ?>%</h3></td>
                        </tr>
                        </table>
                    </td>
                </tr>
                </table>
            </div>

            <div class="perfil container">
                <div class="linha-executor col-xs-5"></div>
                <div class="linha-comunicador col-xs-5"></div>
                <div class="linha-planejador col-xs-5"></div>
                <div class="linha-analista col-xs-5"></div>
            </div>

            <div class="perfil ultimo-item container">
                <div class="caixa-perfil-executor col-xs-5">
                    <h4 class="titulo-cinza">
                        Executor
                    </h4>
                    <h6 class="texto-cinza">
                        Auto confiante
                        <br><br> Enérgico e Dominante
                        <br><br> Aceita e gosta de desafios
                        <br><br> Competitivo e audacioso
                        <br><br> Destemido e corajoso
                    </h6>
                </div>

                <div class="caixa-perfil-comunicador col-xs-5">
                    <h4 class="titulo-cinza">
                        Comunicador
                    </h4>
                    <h6 class="texto-cinza">
                        Comunicativo
                        <br><br> Persuasivo
                        <br><br> Entusiasmado
                        <br><br> Otimista
                        <br><br> Fácil de relacionar
                    </h6>
                </div>

                <div class="caixa-perfil-planejador col-xs-5">
                    <h4 class="titulo-cinza">
                        Planejador
                    </h4>
                    <h6 class="texto-cinza">
                        Estável
                        <br><br> Paciente
                        <br><br> Calmo
                        <br><br> Tem ritmo constante
                        <br><br> Conservador
                    </h6>
                </div>

                <div class="caixa-perfil-analista col-xs-5">
                    <h4 class="titulo-cinza">
                        Analista
                    </h4>
                    <h6 class="texto-cinza">
                        Preciso
                        <br><br> Atento aos detalhes
                        <br><br> Diligente
                        <br><br> Organizado
                        <br><br> Conservador
                    </h6>
                </div>
            </div>

            <pagebreak>

            <!-- Pag. 6 -->

            <div class="row">
                <div class="row">
                    <div class="faixa-verde col-xs-11">
                        <h1 class="titulo-faixa">
                            Perfil Profissional
                        </h1>
                    </div>
                </div>

                <div class="perfil-profissional ultimo-item container">

                </div>
            </div>

            <div class="container">
                <div class="texto-indices col-xs-9">                    
                    <?php for($i = 0; $i < count($textoperfil); $i++):?>                        
                        <?php if( strlen($textoperfil[$i]) > 5 ): ?>
                            <h3><?php echo $tituloperfil[$i] ?></h3>
                            <p><?php echo str_replace(array('Fulana','Fulano'), $primeironome, $textoperfil[$i]); ?></p>            
                    <?php endif; endfor; ?>
                </div>

            </div>

    <pagebreak>

<div class="container">

<div class="row">
    <div class="col-xs-12">
      <div class="m-b-md">
        <div class="">
          <img src="<?php echo base_url() ?>assets/images/report_head.png" width="100%">
        </div>
      </div>
    </div>
  </div>
<p>&nbsp;</p>
<div class="row">
  <div class="col-xs-12">
    <table class="table table-borderless">
      <tbody>
        <tr>
          <th>Perfil:</th>
          <td><?php echo $perfil; ?></td>
          <th></th>
          <td></td>
        </tr>
        <tr>
          <th>Nome:</th>
          <td>  <?php echo $nome; ?></td>
          <th></th>
          <td></td>
        </tr>
        <tr>
          <th>Data:</th>
          <td><?php echo date("d/m/Y - H:i\h", strtotime($data)) ?></td>
          <th>Email:</th>
          <td><?php echo $email; ?></td>
        </tr>
        <tr>
          <th>Energia:</th>
          <td><?php echo number_format($forca_candidato, 2, ",", "."); ?> (<?php echo $nivelenergia;?>)</td>
          <th>IP:</th>
          <td><?php echo number_format($indice_positivo, 2, ", ", "."); ?> (<?php echo $nivelip; ?>)</td>
        </tr>
        <tr>
          <th>IEM:</th>
          <td><?php echo $indicestress; ?> (<?php echo $nivelestress;?>)</td>
          <th>Amplitude:</th>
          <td><?php echo number_format($amplitude, 2, ",", "."); ?> (<?php echo $amplitude_nivel; ?>)</td>
        </tr>
        <tr>
          <th>IA:</th>
          <td><?php echo number_format($ia, 2, ", ", "."); ?> (<?php echo $ia_nivel; ?>)</td>
          <th>TR:</th>
          <td> <?php echo empty($manual) ? "$tempoconsumido ($niveltempo) " : "Preenchimento Manual"; ?></td>
        </tr>
        <tr>
          <th>Moral:</th>
          <td><?php echo number_format($moral, 2, ",", "."); ?> (<?php echo $moral_nivel; ?>)</td>
          <th>IF:</th>
          <td><?php echo $flexibilidade; ?> (<?php echo $flex_nivel; ?>)</td>
        </tr>
        <tr>
          <th>Energia Perfil:</th>
          <td><?php echo $energperfil; ?> (<?php echo $nivel_energperfil; ?>)</td>
          <th>Incitabilidade:</th>
          <td><?php echo $incitabilidade; ?> (<?php echo $nivel_incitab; ?>)</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>


<div class="row">
  <div class="col-xs-11">
    <table class="table text-center table-disc">
      <thead>
        <tr>
          <th></th>
          <th></th>
          <th class="text-center">Perfil +</th>
          <th class="text-center">Perfil -</th>
          <th class="text-center">Geral</th>
          <th class="text-center">Gráfico do Perfil Geral</th>
          <th></th>
        </tr>
      </thead>
      <tr>
        <td class="text-right">Executor</td>
        <td><b>D</b></td>
        <td><?php echo number_format($perc_executor2colp, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_executor2coln, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_executor, 2, ",", ".") ?> %</div></td>
        <td><progress value="<?php echo $perc_executor ?>" max="100"><?php echo $perc_executor ?>%</meter></td>
        <td class="border-reset"><div class="col-xs-9"><?php echo $nivel_d1pi ?></div></td>
      </tr>
      <tr>
        <td class="text-right">Comunicador</td>
        <td><b>I</b></td>
        <td><?php echo number_format($perc_comunicador2sanp, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_comunicador2sann, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_comunicador, 2, ",", ".") ?> %</div></td>
        <td><progress value="<?php echo $perc_comunicador ?>" max="100"><?php echo $perc_comunicador ?>%</meter></td>
        <td class="border-reset"><div class="col-xs-9"><?php echo $nivel_d2pi ?></div></td>
      </tr>
      <tr>
        <td class="text-right">Planejador</td>
        <td><b>S</b></td>
        <td><?php echo number_format($perc_planejador2flep, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_planejador2flen, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_planejador, 2, ",", ".") ?> %</div></td>
        <td><progress value="<?php echo $perc_planejador ?>" max="100"><?php echo $perc_planejador ?>%</meter></td>
        <td class="border-reset"><div class="col-xs-9"><?php echo $nivel_d3pi ?></div></td>
      </tr>
      <tr>
        <td class="text-right">Analista</td>
        <td><b>C</b></td>
        <td><?php echo number_format($perc_analista2melp, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_analista2meln, 2, ",", ".") ?> %</div></td>
        <td><?php echo number_format($perc_analista, 2, ",", ".") ?> %</div></td>
        <td><progress value="<?php echo $perc_analista ?>" max="100"><?php echo $perc_analista ?>%</meter></td>
        <td class="border-reset"><div class="col-xs-9"><?php echo $nivel_d4pi ?></div></td>
      </tr>
    </table>
  </div>
</div>

<div class="row">
  <div class="col-xs-12">
    <!-- <div class="col-xs-4 col-sm-4"> -->
    <center>
          <img width="210" src="<?php echo base_url() ?>/assets/images/temp/<?php echo $perfil_isolado_img ?>"/>
        <!-- </div>            -->
     
        

    <!-- <div class="col-xs-4 col-sm-4"> -->
        
          <img width="210"  src="<?php echo base_url() ?>/assets/images/temp/<?php echo $estilo_lideranca_img ?>"/>
        <!-- </div> -->
                      

    <!-- <div class="col-xs-4 col-sm-4"> -->
        
          <img width="210"  src="<?php echo base_url() ?>/assets/images/temp/<?php echo $lideranca_atual_img ?>"/>          
        <!-- </div> -->
                      
    </center>

  </div>
</div>

<pagebreak>


<div class="row page-break">
  <div class="row">
        <div class="faixa-verde col-xs-11">
            <h1 class="titulo-faixa">
                Área de talento
            </h1>
        </div>
    </div>
  <div class="col-xs-12 text-center">
      
      <img width="600"  src="<?php echo base_url() ?>/assets/images/info_talentos.png"/>
    
      <?php echo img(array('src' => "http://www.solides.co/system/grafico.php?stroke=api_".strtotime("now")."&graph=5&dx=$dx&dy=$dy&dx2=$dx2&dy2=$dy2&title=area_talento", 'title' => "area_talento", 'style' => 'padding:5px;width:350px;', 'filename' => "api_".strtotime("now").".jpeg", 'usemap' => '#mapaprofissional', 'align'=>'center', 'id'=>'imagemprofissional')); ?>
  </div>
</div>
<pagebreak>
<div class="row page-break">
  <div class="row">
        <div class="faixa-verde col-xs-11">
            <h1 class="titulo-faixa">
                Roda de competências
            </h1>
        </div>
    </div>
  <div class="col-xs-12 text-center">
      
    <img width="600"  src="<?php echo base_url() ?>/assets/images/info_competencias.png"/>
    <div id="radarChart"></div>
      <img src="<?php echo base_url() ?>/assets/images/temp/<?php echo $competencias_img ?>"/> 
  </div>
</div>
<pagebreak>
<div class="row page-break">
  <div class="row">
        <div class="faixa-verde col-xs-11">
            <h1 class="titulo-faixa">
                Preferência Cerebral
            </h1>
        </div>
    </div>
  <div class="col-xs-12 text-center">
  

    <?php echo img(array('src' => "http://www.solides.co/system/grafico.php?graph=10&stroke=api_".strtotime("now")."&cerebro_esq=$cerebro_esq&cerebro_dir=$cerebro_dir&cerebro_fre=$cerebro_fre&cerebro_tra=$cerebro_tra&diag_sup_esq=$diag_sup_esq&diag_inf_esq=$diag_inf_esq&diag_inf_dir=$diag_inf_dir&diag_sup_dir=$diag_sup_dir&title=pref_cerebral", 'title' => "pref_cerebral", 'style' => 'padding:5px;width:500px;', 'filename' => "api_".strtotime("now").".jpeg", 'usemap' => '#mapaprofissional', 'align'=>'center', 'id'=>'imagemprofissional')); ?>
  </div>
  <div class="col-xs-12 text-block container-b" >
    <p>&nbsp;<br /></p>
    <p>A Teoria de Preferências Cerebrais parte de vários estudos na área de Neurologia sob observações e registros de atividades cerebrais medidas por encefalograma. Nestes estudos, observou-se que regiões específicas do cérebro são acionadas em diferentes tipos de problemas e situações. Vários relatos posteriores (alguns incríveis) de lesões no cérebro e consequências, confirmam a teoria. O Profiler identifica claramente estas regiões e exibe graficamente esta distribuição:</p><ul><li>Hemisfério esquerdo: orientado a detalhe, lógico, sequencial, racional, analítico, objetivo</li><li>Hemisfério direito: generalista, aleatório, intuitivo, subjetivo, aventureiro</li><li>Frontal: reservado, racional, objetivo, formal</li><li>Posterior: social, informal, orientado a relacionamentos</li></ul><p>Você pode fazer a leitura de o quanto a pessoa usa de cada área do cerebro, entendendo que:</p><ul><li>Executor: Frontal Direita</li><li>Comunicador: Posterior Direita</li><li>Planejador: Posterior Esquerda</li><li>Analista: Frontal Esquerda</li></ul>
  </div>
</div>
<pagebreak>
  <div class="row page-break">
    <div class="col-xs-12">
      <div class="m-b-md">
        <span class="title">OBSERVAÇÕES</span>
      </div>
    </div>
    <div class="col-xs-12">
      <table class="obs-write-space">
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
          <tr><td>&nbsp;</td></tr>
      </table>
    </div>
  </div>
</div>  

</body>

</html>