<?php

foreach ($_GET as $k => $v) {
    $$k = $v;
}

if (!isset($stroke))
    $stroke = '';
else {
    $nome = explode('_', $stroke);
    if (!is_dir('./tmp'))
        mkdir('./tmp', 0777);
    if (!is_dir('./tmp/' . $nome[0]))
        mkdir('./tmp/' . $nome[0], 0777);
    $stroke = './tmp/' . $nome[0] . '/' . $stroke . '.jpeg';
    if (is_file($stroke))
        unlink($stroke);
}

if ($graph == 1) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_line.php");
    include ("graph/jpgraph_error.php");

    $datay = array($d1, $d2, $d3, $d4);
    $ydata2 = array($d5, $d6, $d7, $d8);

    $graph = new Graph(210, 160, "auto");
    $graph->img->SetMargin(8, 15, 15, 15);
    $graph->img->SetAntiAliasing();
    $graph->SetScale("textlin");
    $graph->SetShadow();
    $graph->title->Set("");
    $graph->title->SetFont(FF_FONT1, FS_BOLD);

    if (($min != "") or ($min != " "))
        $graph->yscale->SetAutoMin($min);

    // usa uma margem para a linha não esbarrar no limite do grafico
    $graph->yscale->SetGrace(20);

    $p1 = new LinePlot($datay);
    $p1->mark->SetType(MARK_FILLEDCIRCLE);
    $p1->mark->SetFillColor("blue");
    $p1->mark->SetWidth(4);
    $p1->value->Show();
    $p1->SetColor("blue");
    $p1->SetCenter();
    $graph->Add($p1);

    $p2 = new LinePlot($ydata2);
    $p2->mark->SetType(MARK_FILLEDCIRCLE);
    $p2->mark->SetFillColor("red");
    $p2->mark->SetWidth(4);
    $p2->value->Show();
    $p2->SetColor("red");
    $p2->SetCenter();
    $graph->Add($p2);
    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
}



else if ($graph == 2) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_scatter.php");

    $datay = array($d1, $d2, $d3, $d4);
    $graph = new Graph(300, 200, "auto");
    $graph->img->SetMargin(40, 40, 40, 40);
    $graph->SetScale("textlin");
    $graph->SetShadow();
    $graph->title->Set("Example 2 of impuls scatter plot");
    $graph->title->SetFont(FF_FONT1, FS_BOLD);
    $graph->xaxis->title->Set("Impuls respons");
    $graph->xaxis->title->SetFont(FF_FONT1, FS_BOLD);

    $sp1 = new ScatterPlot($datay); //,$datax);
    $sp1->mark->SetType(MARK_FILLEDCIRCLE);
    $sp1->mark->SetFillColor("red");
    $sp1->SetImpuls();
    $sp1->SetColor("blue");
    $sp1->SetWeight(3);
    $sp1->mark->SetWidth(4);

    $graph->Add($sp1);

    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
} else if ($graph == 3) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_bar.php");

    $datay = array($d1, $d2, $d3, $d4);

    $graph = new Graph(310, 200, "auto");
    $graph->img->SetMargin(40, 30, 20, 40);
    $graph->SetScale("textlin");
    $graph->SetShadow();
    $graph->yscale->SetGrace(15);

    $bplot = new BarPlot($datay);
    $bplot->SetFillColor("orange");
    $graph->Add($bplot);

    $graph->title->Set("Example 19");
    $graph->xaxis->title->Set("X-title");
    $graph->yaxis->title->Set("Y-title");

    $graph->title->SetFont(FF_FONT1, FS_BOLD);
    $graph->yaxis->title->SetFont(FF_FONT1, FS_BOLD);
    $graph->xaxis->title->SetFont(FF_FONT1, FS_BOLD);

    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
} else if ($graph == 4) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_line.php");
    include ("graph/jpgraph_error.php");

    $datay = array($d1, $d2, $d3, $d4);
    $ydata2 = array(20);
    $ydata3 = array(-20);

    $graph = new Graph(190, 250, "auto");
    $graph->img->SetMargin(20, 15, 15, 15);
    $graph->img->SetAntiAliasing();
    $graph->SetScale("textlin");
    $graph->SetShadow();
    //$graph->title->Set("");
	$graph->xaxis->SetTickLabels(array('Dom','Inf','Con','For'));
    $graph->title->Set($_GET['title']);
    $graph->title->SetFont(FF_USERFONT1, FS_NORMAL);
    $graph->yscale->SetAutoMin(-20);
    $graph->yscale->SetAutoMax(20);

    // usa uma margem para a linha não esbarrar no limite do grafico
    $graph->yscale->SetGrace(20);

    $p1 = new LinePlot($datay);
    $p1->mark->SetType(MARK_FILLEDCIRCLE);
    $p1->mark->SetFillColor("blue");
    $p1->mark->SetWidth(4);
    //$p1->value->Show();
    $p1->SetColor("blue");
    $p1->SetCenter();
    $graph->Add($p1);

    $p2 = new LinePlot($ydata2);
    $p2->mark->SetType(MARK_FILLEDCIRCLE);
    $p2->mark->SetFillColor("red");
    $p2->mark->SetWidth(1);
    $p2->SetColor("red");
    $p2->SetCenter();
    $graph->Add($p2);

    $p3 = new LinePlot($ydata3);
    $p3->mark->SetType(MARK_FILLEDCIRCLE);
    $p3->mark->SetFillColor("red");
    $p3->mark->SetWidth(1);
    $p3->SetColor("red");
    $p3->SetCenter();
    $graph->Add($p3);

    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
} else if ($graph == 5) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_scatter.php");

    $datax = array($dx);
    $datay = array($dy);

    $datax2 = array($dx2);
    $datay2 = array($dy2);

    $datax3 = array(50, 50, -50, -50, -50);
    $datay3 = array(30, -30, 30, -30, -30);

    $graph = new Graph(210, 180, "auto");
    $graph->img->SetMargin(15, 15, 15, 15);
    $graph->SetScale("linlin");
    $graph->SetShadow();
    $graph->title->Set($_GET['title']);
    $graph->title->SetFont(FF_USERFONT1, FS_NORMAL);
    $graph->ygrid->Show(false, true);
    $graph->xgrid->Show(false, true);
    $graph->SetMarginColor("#FFFFFF");
    $graph->SetBackgroundImage("img/biaxfundo.jpg", BGIMG_CENTER);

    $sp2 = new ScatterPlot($datay2, $datax2);
    $sp2->mark->SetType(MARK_SQUARE);
    $sp2->mark->SetFillColor("red");
    $sp2->mark->SetWidth(3);
    $graph->Add($sp2);

    $sp1 = new ScatterPlot($datay, $datax);
    $sp1->mark->SetType(MARK_FILLEDCIRCLE);
    $sp1->mark->SetFillColor("blue");
    $sp1->mark->SetWidth(3);
    $graph->Add($sp1);

    $sp3 = new ScatterPlot($datay3, $datax3);
    $sp3->mark->SetType(MARK_FILLEDCIRCLE);
    $sp3->mark->SetFillColor("gray");
    $sp3->mark->SetWidth(1);
    $graph->Add($sp3);

    $sp4 = new ScatterPlot($datay, $datax);
    $sp4->mark->SetType(MARK_CIRCLE);
    $sp4->mark->SetFillColor("blue");
    $sp4->mark->SetWidth(28);
    $graph->Add($sp4);


    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
} else if ($graph == 6) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_line.php");
    include ("graph/jpgraph_error.php");

    $datay = array($d1, $d2, $d3, $d4);
    $ydata2 = array($d5, $d6, $d7, $d8);
    $ydata3 = array(20);
    $ydata4 = array(-20);

    $graph = new Graph(190, 250, "auto");
    $graph->img->SetMargin(20, 15, 15, 15);
    $graph->img->SetAntiAliasing();
    $graph->SetScale("textlin");
    $graph->SetShadow();
    //$graph->title->Set("");
    $graph->title->Set($_GET['title']);
    $graph->title->SetFont(FF_USERFONT1, FS_NORMAL);
    $graph->yscale->SetAutoMin(-20);
    $graph->yscale->SetAutoMax(20);
	$graph->xaxis->SetTickLabels(array('Dom','Inf','Con','For'));
    //tira a borda cinza (fica borda branca)
    //$graph->SetFrame(false);
    //imagem de fundo
    //$graph->SetBackgroundImage("tiger_bkg.png",BGIMG_FILLFRAME);
    // usa uma margem para a linha não esbarrar no limite do grafico
    $graph->yscale->SetGrace(20);

    $p1 = new LinePlot($datay);
    $p1->mark->SetType(MARK_FILLEDCIRCLE);
    $p1->mark->SetFillColor("blue");
    $p1->mark->SetWidth(4);
    $p1->value->Show();
    $p1->SetColor("blue");
    $p1->SetCenter();
    $graph->Add($p1);

    $p2 = new LinePlot($ydata2);
    $p2->mark->SetType(MARK_SQUARE);
    $p2->mark->SetFillColor("red");
    $p2->mark->SetWidth(4);
    $p2->value->Show();
    $p2->SetColor("red");
    $p2->SetCenter();
    $graph->Add($p2);

    $p3 = new LinePlot($ydata3);
    $p3->mark->SetType(MARK_FILLEDCIRCLE);
    $p3->mark->SetFillColor("red");
    $p3->mark->SetWidth(1);
    $p3->SetColor("red");
    $p3->SetCenter();
    $graph->Add($p3);

    $p4 = new LinePlot($ydata4);
    $p4->mark->SetType(MARK_FILLEDCIRCLE);
    $p4->mark->SetFillColor("red");
    $p4->mark->SetWidth(1);
    $p4->SetColor("red");
    $p4->SetCenter();
    $graph->Add($p4);


    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
} else if ($graph == 7) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_line.php");
    include ("graph/jpgraph_error.php");

    $datay = array($d1pi, $d2pi, $d3pi, $d4pi);
    $ydata2 = array($d5, $d6, $d7, $d8);
    $ydata5 = array($d9, $d10, $d11, $d12);
    $ydata3 = array(20);
    $ydata4 = array(-20);

    $graph = new Graph(200, 250, "auto");
    $graph->img->SetMargin(20, 15, 15, 15);
    $graph->img->SetAntiAliasing();
    $graph->SetScale("textlin");
    $graph->SetShadow();
	$graph->xaxis->SetTickLabels(array('Exec','Com','Plan','Ana'));
    //$graph->title->Set("");
    $graph->title->Set($_GET['title']);
    $graph->title->SetFont(FF_USERFONT1, FS_NORMAL);
    $graph->yscale->SetAutoMin(-15);
    $graph->SetMarginColor("#DBF8DA");

    // usa uma margem para a linha não esbarrar no limite do grafico
    $graph->yscale->SetGrace(20);

    $graph->yaxis->scale->SetGrace(5, 5);

    $p1 = new LinePlot($datay);
    $p1->mark->SetType(MARK_FILLEDCIRCLE);
    $p1->mark->SetFillColor("blue");
    $p1->mark->SetWidth(4);
    $p1->value->Show();
    $p1->SetColor("blue");
    $p1->SetCenter();
    $graph->Add($p1);

    $p2 = new LinePlot($ydata2);
    $p2->mark->SetType(MARK_SQUARE);
    $p2->mark->SetFillColor("red");
    $p2->mark->SetWidth(4);
    $p2->value->Show();
    $p2->SetColor("red");
    $p2->SetCenter();
    $graph->Add($p2);

    $p3 = new LinePlot($ydata3);
    $p3->mark->SetType(MARK_FILLEDCIRCLE);
    $p3->mark->SetFillColor("red");
    $p3->mark->SetWidth(1);
    $p3->SetColor("red");
    $p3->SetCenter();
    $graph->Add($p3);

    $p4 = new LinePlot($ydata4);
    $p4->mark->SetType(MARK_FILLEDCIRCLE);
    $p4->mark->SetFillColor("red");
    $p4->mark->SetWidth(1);
    $p4->SetColor("red");
    $p4->SetCenter();
    $graph->Add($p4);

    $p5 = new LinePlot($ydata5);
    $p5->mark->SetType(MARK_X);
    $p5->mark->SetFillColor("gray");
    $p5->mark->SetWidth(4);
    //$p5->value->Show();
    $p5->SetColor("gray");
    $p5->SetCenter();
    $graph->Add($p5);

    $graph->Stroke($stroke);
    if ($stroke != '')
        $graph->Stroke();
}

//Grafico pequeno na listagem dos perfis
else if ($graph == 8) {

    include ("graph/jpgraph.php");
    include ("graph/jpgraph_line.php");
    include ("graph/jpgraph_error.php");

    $datay = array($d1pi, $d2pi, $d3pi, $d4pi);
    $datax = array("", "", "", "");

    $graph = new Graph(40, 40);
    //$graph->SetWidth(1.0);
    $graph->SetMarginColor('white');
    $graph->img->SetMargin(0, 0, 0, 0);
    $graph->img->SetAntiAliasing();

    $graph->SetScale("textlin");

    $graph->yaxis->scale->SetGrace(10, 10);

    // Adjust the X-axis
    $graph->xaxis->SetPos("max");
    $graph->xaxis->SetLabelSide(SIDE_UP);
    $graph->xaxis->SetTickSide(SIDE_DOWN);

    //$graph->Box(true);
    $graph->SetMarginColor('gray');
    //$graph->SetShadow();
    //$graph->title->Set("");
    //$graph->title->Set("PERFIL ISOLADO");
    //$graph->title->SetFont(FF_FONT1,FS_BOLD);
    //$graph->yscale->SetAutoMin(-15);
    //$graph ->y2grid->Show( true,true)
    $graph->SetFrame(false);
    //$graph->Set90AndMargin(-0.1,-0.1,-5,-5);
    $graph->SetMargin(-0.1, -0.1, -5, -5);

    $graph->yaxis->Hide(); // We don't want to display Y-axis
    // usa uma margem para a linha não esbarrar no limite do grafico
    //$graph->yscale->SetGrace(20);

    $p1 = new LinePlot($datay);
    $p1->mark->SetType(MARK_FILLEDCIRCLE);
    $p1->mark->SetFillColor("blue");
    $p1->mark->SetWidth(2);
    //$sp1->SetLinkPoints();
    //$p1->value->Show();
    $p1->SetColor("blue");
    $p1->SetCenter();
    $graph->Add($p1);
    $graph->xaxis->SetTickLabels($datax);
    $graph->xaxis->SetTextTickInterval(10);
    $graph->Stroke($stroke);
    if ($stroke != ''){
		$datay = array($d1pi, $d2pi, $d3pi, $d4pi);
		$datax = array("", "", "", "");

		$graph = new Graph(40, 40);
		//$graph->SetWidth(1.0);
		$graph->SetMarginColor('white');
		$graph->img->SetMargin(0, 0, 0, 0);
		$graph->img->SetAntiAliasing();

		$graph->SetScale("textlin");

		$graph->yaxis->scale->SetGrace(10, 10);

		// Adjust the X-axis
		$graph->xaxis->SetPos("max");
		$graph->xaxis->SetLabelSide(SIDE_UP);
		$graph->xaxis->SetTickSide(SIDE_DOWN);

		//$graph->Box(true);
		$graph->SetMarginColor('gray');
		//$graph->SetShadow();
		//$graph->title->Set("");
		//$graph->title->Set("PERFIL ISOLADO");
		//$graph->title->SetFont(FF_FONT1,FS_BOLD);
		//$graph->yscale->SetAutoMin(-15);
		//$graph ->y2grid->Show( true,true)
		$graph->SetFrame(false);
		//$graph->Set90AndMargin(-0.1,-0.1,-5,-5);
		$graph->SetMargin(-0.1, -0.1, -5, -5);

		$graph->yaxis->Hide(); // We don't want to display Y-axis
		// usa uma margem para a linha não esbarrar no limite do grafico
		//$graph->yscale->SetGrace(20);

		$p1 = new LinePlot($datay);
		$p1->mark->SetType(MARK_FILLEDCIRCLE);
		$p1->mark->SetFillColor("blue");
		$p1->mark->SetWidth(2);
		//$sp1->SetLinkPoints();
		//$p1->value->Show();
		$p1->SetColor("blue");
		$p1->SetCenter();
		$graph->Add($p1);
		$graph->xaxis->SetTickLabels($datax);
		$graph->xaxis->SetTextTickInterval(10);
        $graph->Stroke();
	}
}

//Grafico de RADAR
else if ($graph == 9) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_radar.php");

    // Create the basic rtadar graph
    $graph = new RadarGraph(800, 600, "auto");

    // Set background color and shadow
    $graph->SetColor("white");
    $graph->SetShadow();

    // Position the graph
    $graph->SetCenter(0.45, 0.55);

    // Setup the axis formatting 	
    $graph->axis->SetFont(FF_USERFONT1, FS_NORMAL);
    $graph->axis->SetWeight(2);

    // Setup the grid lines
    $graph->grid->SetLineStyle("longdashed");
    $graph->grid->SetColor("navy");
    $graph->grid->Show();
    $graph->HideTickMarks();

    // Setup graph titles
    $graph->title->Set($_GET['title']);
    $graph->title->SetFont(FF_USERFONT1, FS_NORMAL, 20);
    $graph->SetTitles(array($_GET['text_1'], $_GET['text_2'], $_GET['text_3'], $_GET['text_4'], $_GET['text_5'], $_GET['text_6'], $_GET['text_7'], $_GET['text_8'], $_GET['text_9'], $_GET['text_10'], $_GET['text_11'], $_GET['text_12'], $_GET['text_13'], $_GET['text_14'], $_GET['text_15'], $_GET['text_16'], $_GET['text_17'], $_GET['text_18'], $_GET['text_19'], $_GET['text_20'], $_GET['text_21']));
    // Create the first radar plot		
    $plot = new RadarPlot(array($agressividade, $independencia, $multi_tarefas, $automotivacao, $capacidade_de_sonhar, $entusiasmo, $sociabilidade, $empatia, $paciencia, $hab_artistica, $detalhismo, $exatidao, $aptidao_para_habilidades_tecnicas, $concentracao, $condescendencia, $formalidade, $se_desenvolve_pelo_trabalho, $dominancia, $extroversao, $facilidade_em_lidar_com_mudancas, $se_desenvolve_pelo_relacionamento));
    //$plot->SetLegend("Competências");
    $plot->SetColor("red", "lightred");
    $plot->SetFill(true);
    $plot->SetLineWeight(4);

    $graph->Add($plot);

    // And output the graph
    $graph->Stroke($stroke);
    if ($stroke != ''){
		// Create the basic rtadar graph
		$graph = new RadarGraph(800, 600, "auto");

		// Set background color and shadow
		$graph->SetColor("white");
		$graph->SetShadow();

		// Position the graph
		$graph->SetCenter(0.45, 0.55);

		// Setup the axis formatting 	
		$graph->axis->SetFont(FF_USERFONT1, FS_NORMAL);
		$graph->axis->SetWeight(2);

		// Setup the grid lines
		$graph->grid->SetLineStyle("longdashed");
		$graph->grid->SetColor("navy");
		$graph->grid->Show();
		$graph->HideTickMarks();

		// Setup graph titles
		$graph->title->Set($_GET['title']);
		$graph->title->SetFont(FF_USERFONT1, FS_NORMAL, 20);
		$graph->SetTitles(array($_GET['text_1'], $_GET['text_2'], $_GET['text_3'], $_GET['text_4'], $_GET['text_5'], $_GET['text_6'], $_GET['text_7'], $_GET['text_8'], $_GET['text_9'], $_GET['text_10'], $_GET['text_11'], $_GET['text_12'], $_GET['text_13'], $_GET['text_14'], $_GET['text_15'], $_GET['text_16'], $_GET['text_17'], $_GET['text_18'], $_GET['text_19'], $_GET['text_20'], $_GET['text_21']));
		// Create the first radar plot		
		$plot = new RadarPlot(array($agressividade, $independencia, $multi_tarefas, $automotivacao, $capacidade_de_sonhar, $entusiasmo, $sociabilidade, $empatia, $paciencia, $hab_artistica, $detalhismo, $exatidao, $aptidao_para_habilidades_tecnicas, $concentracao, $condescendencia, $formalidade, $se_desenvolve_pelo_trabalho, $dominancia, $extroversao, $facilidade_em_lidar_com_mudancas, $se_desenvolve_pelo_relacionamento));
		//$plot->SetLegend("Competências");
		$plot->SetColor("red", "lightred");
		$plot->SetFill(true);
		$plot->SetLineWeight(4);

		$graph->Add($plot);

		// And output the graph
        $graph->Stroke();
	}
} else if ($graph == 10) {
    include ("graph/jpgraph.php");
    include ("graph/jpgraph_pie.php");
    include ("graph/jpgraph_pie3d.php");

    // Some data
    //$data = $array_agrupado_ordenado;
    $data = array($d1, $d2, $d3, $d4);
    $array_nome_grupo = array($tit1, $tit2, $tit3, $tit4);

    // Create the Pie Graph.
    $graph = new PieGraph(450, 400, "auto");
    $graph->SetShadow();

	$theme_class= new VividTheme;
	$graph->SetTheme($theme_class);
	
    // Set A title for the plot
    $graph->title->Set("Perfil do Grupo de Trabalho");
    //$graph->title->SetFont(FF_VERDANA,FS_BOLD,18); 
    $graph->title->SetColor("darkblue");
    $graph->legend->Pos(0.1, 0.1, 'left', 'top');

    // Create pie plot
    $p1 = new PiePlot3d($data);
    //$p1->SetTheme("sa");
    $p1->SetCenter(0.1);
    $p1->SetAngle(90);
    //$p1->value->SetFont(FF_ARIAL,FS_NORMAL,12);
    //$p1->SetLegends(array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct"));
    $p1->SetLegends($array_nome_grupo);

    $graph->Add($p1);
    $graph->Stroke($stroke);
    if ($stroke != ''){
		// Some data
		//$data = $array_agrupado_ordenado;
		$data = array($d1, $d2, $d3, $d4);
		$array_nome_grupo = array($tit1, $tit2, $tit3, $tit4);

		// Create the Pie Graph.
		$graph = new PieGraph(450, 400, "auto");
		$graph->SetShadow();

		$theme_class= new VividTheme;
		$graph->SetTheme($theme_class);
		
		// Set A title for the plot
		$graph->title->Set("Perfil do Grupo de Trabalho");
		//$graph->title->SetFont(FF_VERDANA,FS_BOLD,18); 
		$graph->title->SetColor("darkblue");
		$graph->legend->Pos(0.1, 0.1, 'left', 'top');

		// Create pie plot
		$p1 = new PiePlot3d($data);
		//$p1->SetTheme("sa");
		$p1->SetCenter(0.52);
		$p1->SetAngle(30);
		//$p1->value->SetFont(FF_ARIAL,FS_NORMAL,12);
		//$p1->SetLegends(array("Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct"));
		$p1->SetLegends($array_nome_grupo);

		$graph->Add($p1);
        $graph->Stroke();
	}
}
?>