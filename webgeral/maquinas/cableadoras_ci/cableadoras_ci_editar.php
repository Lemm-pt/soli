<?php


// ========================================
    // GESTÃO DE Produtos editar produtos
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

   
    if(funcoes::Permissao(2) ||
        funcoes::Permissao(1) ||
        funcoes::Permissao(3) ||
        funcoes::Permissao(6) ||
        funcoes::Permissao(0) ){
    


          $id = 1;
if(isset($_GET['id'])){
    $id = $_GET['id'];
}



$gestor = new cl_gestorBD();
$erro = false;
$sucesso = false;
$mensagem = '';
$numero =  $_SESSION['numero'];
$id_colaborador =  $_SESSION['id_colaborador'];


if($id != -1){//será concretamente um id válido

  $parametros = [ 
  ':id_ordem'     => $id
            ];

  $dados = $gestor->EXE_QUERY('
                      SELECT * FROM soli_ci
                      WHERE id_ordem = :id_ordem
                    ', $parametros);

  $ordem = $dados[0];//transformar em array unidemensional
  
  if(count($dados) == 0){
      $erro = true;
      $mensagem = '<i class=" far fa-grin-tongue h1"></i> <br> Parâmetros inválidos';
  }         
}


if(!$erro){//erro defenido emcima
  //buscar todos os dados de utilizador
  $parametros = [':id_ordem' => $ordem['id_ordem']];
  $dados_ordem = $gestor->EXE_QUERY('SELECT * FROM soli_ci
                           WHERE id_ordem = :id_ordem', $parametros);
             
 //verifica se existem dados do produto  
 if(count($dados_ordem) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
     $erro = true;
     $mensagem = ' <br> Não foram encontrados produtos com estes parâmetros.';
 }          
}
   

$ordem = $dados_ordem[0];




  if($_SERVER['REQUEST_METHOD'] == 'POST'){

 


  
    $produto_ci = '';

    if (isset($_POST['text_produto_ci'])) {
        $produto_ci = $_POST['text_produto_ci'];
     }else{
        $produto_ci = $ordem['produto_ci'];
     }

    $maquina_ci  = '';

    if (isset($_POST['check_maquina_ci'])) {
        $maquina_ci =     $_POST['check_maquina_ci'];
    }else{
        $maquina_ci = $ordem['maquina_ci'];
    }

    $destino_ci = '';

    if (isset($_POST['check_destino_ci'])) {
        $destino_ci =     $_POST['check_destino_ci'];
    }else{
        $destino_ci = $ordem['destino_ci'];
    }


    $diametro_ci  = 0;

    if (isset($_POST['text_diametro_ci'])) {
        $diametro_ci =    $_POST['text_diametro_ci'];
     }else{
        $diametro_ci = $ordem['diametro_ci'];
     }

    $metros_pedidos_ci = 0;
    if (isset($_POST['text_metros_pedidos_ci'])) {
        $metros_pedidos_ci =     $_POST['text_metros_pedidos_ci'];
      }else{
        $metros_pedidos_ci = $ordem['metros_pedidos_ci'];
      }


    $material_fios_ci = '';
    if (isset($_POST['text_material_fios_ci'])) {
        $material_fios_ci =     $_POST['text_material_fios_ci'];
    }else{
        $material_fios_ci = $ordem['material_fios_ci'];
    }

    $fios_camada_ci = '';
    if (isset($_POST['fios_camada_ci'])) {
        $fios_camada_ci =     $_POST['fios_camada_ci'];
    }else{
        $fios_camada_ci = $ordem['fios_camada_ci'];
    }

    $paso_min_camada_ci = '';
    if (isset($_POST['paso_min_camada_ci'])) {
        $paso_min_camada_ci =     $_POST['paso_min_camada_ci'];
    }else{
        $paso_min_camada_ci = $ordem['paso_min_camada_ci'];
    }



    $paso_max_camada_ci = '';
    if (isset($_POST['paso_max_camada_ci'])) {
        $paso_max_camada_ci =     $_POST['paso_max_camada_ci'];
    }else{
        $paso_max_camada_ci = $ordem['paso_max_camada_ci'];
    }


    $diametro_fios_ci = '';
    if (isset($_POST['diametro_fios_ci'])) {
        $diametro_fios_ci =     $_POST['diametro_fios_ci'];
    }else{
        $diametro_fios_ci = $ordem['diametro_fios_ci'];
    }


    $sentido_fios_ci = '';
    if (isset($_POST['sentido_fios_ci'])) {
        $sentido_fios_ci =     $_POST['sentido_fios_ci'];
    }else{
        $sentido_fios_ci = $ordem['sentido_fios_ci'];
    }

    $tensao_fios_ci = '';
    if (isset($_POST['tensao_fios_ci'])) {
        $tensao_fios_ci =     $_POST['tensao_fios_ci'];
    }else{
        $tensao_fios_ci = $ordem['tensao_fios_ci'];
    }


    $fieira_ci = '';
    if (isset($_POST['fieira_ci'])) {
        $fieira_ci =     $_POST['fieira_ci'];
    }else{
        $fieira_ci = $ordem['fieira_ci'];
    }


   
        /////////////////////////////////////////////////////////////
        //////            fitas   //////////////////////////////

        if (isset($_POST['material_fita_sobre_ci'])) {
            $material_fita_sobre_ci =     $_POST['material_fita_sobre_ci'];
        } else {
            $material_fita_sobre_ci = $ordem['material_fita_sobre_ci'];
        }

        if (isset($_POST['paso_min_fita_sobre_ci'])) {
            $paso_min_fita_sobre_ci =     $_POST['paso_min_fita_sobre_ci'];
        } else {
            $paso_min_fita_sobre_ci = $ordem['paso_min_fita_sobre_ci'];
        }

        if (isset($_POST['paso_max_fita_sobre_ci'])) {
            $paso_max_fita_sobre_ci =     $_POST['paso_max_fita_sobre_ci'];
        } else {
            $paso_max_fita_sobre_ci = $ordem['paso_max_fita_sobre_ci'];
        }

        if (isset($_POST['sentido_fita_sobre_ci'])) {
            $sentido_fita_sobre_ci =     $_POST['sentido_fita_sobre_ci'];
        } else {
            $sentido_fita_sobre_ci = $ordem['sentido_fita_sobre_ci'];
        }

        if (isset($_POST['material_fita_sub_ci'])) {
            $material_fita_sub_ci =     $_POST['material_fita_sub_ci'];
        } else {
            $material_fita_sub_ci = $ordem['material_fita_sub_ci'];
        }

        if (isset($_POST['paso_min_fita_sub_ci'])) {
            $paso_min_fita_sub_ci =     $_POST['paso_min_fita_sub_ci'];
        } else {
            $paso_min_fita_sub_ci = $ordem['paso_min_fita_sub_ci'];
        }

        if (isset($_POST['paso_max_fita_sub_ci'])) {
            $paso_max_fita_sub_ci =     $_POST['paso_max_fita_sub_ci'];
        } else {
            $paso_max_fita_sub_ci = $ordem['paso_max_fita_sub_ci'];
        }

        if (isset($_POST['sentido_fita_sub_ci'])) {
            $sentido_fita_sub_ci =     $_POST['sentido_fita_sub_ci'];
        } else {
            $sentido_fita_sub_ci = $ordem['sentido_fita_sub_ci'];
        }

        if (isset($_POST['material_fita_outra_1'])) {
            $material_fita_outra_1 =     $_POST['material_fita_outra_1'];
        } else {
            $material_fita_outra_1 = $ordem['material_fita_outra_1'];
        }


        if (isset($_POST['paso_min_fita_outra_1_ci'])) {
            $paso_min_fita_outra_1_ci =     $_POST['paso_min_fita_outra_1_ci'];
        } else {
            $paso_min_fita_outra_1_ci = $ordem['paso_min_fita_outra_1_ci'];
        }

        if (isset($_POST['paso_max_fita_outra_1_ci'])) {
            $paso_max_fita_outra_1_ci =     $_POST['paso_max_fita_outra_1_ci'];
        } else {
            $paso_max_fita_outra_1_ci = $ordem['paso_max_fita_outra_1_ci'];
        }

        if (isset($_POST['sentido_fita_outra_1_ci'])) {
            $sentido_fita_outra_1_ci =     $_POST['sentido_fita_outra_1_ci'];
        } else {
            $sentido_fita_outra_1_ci = $ordem['sentido_fita_outra_1_ci'];
        }

        if (isset($_POST['material_fita_outra_2'])) {
            $material_fita_outra_2 =     $_POST['material_fita_outra_2'];
        } else {
            $material_fita_outra_2 = $ordem['material_fita_outra_2'];
        }

        if (isset($_POST['paso_min_fita_outra_2_ci'])) {
            $paso_min_fita_outra_2_ci =     $_POST['paso_min_fita_outra_2_ci'];
        } else {
            $paso_min_fita_outra_2_ci = $ordem['paso_min_fita_outra_2_ci'];
        }

        if (isset($_POST['paso_max_fita_outra_2_ci'])) {
            $paso_max_fita_outra_2_ci =     $_POST['paso_max_fita_outra_2_ci'];
        } else {
            $paso_max_fita_outra_2_ci = $ordem['paso_max_fita_outra_2_ci'];
        }

        if (isset($_POST['sentido_fita_outra_2_ci'])) {
            $sentido_fita_outra_2_ci =     $_POST['sentido_fita_outra_2_ci'];
        } else {
            $sentido_fita_outra_2_ci = $ordem['sentido_fita_outra_2_ci'];
        }



///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////


if (isset($_POST['tempo_carga_ci'])) {
$tempo_carga_ci =     $_POST['tempo_carga_ci'];
} else {
    $tempo_carga_ci = $ordem['tempo_carga_ci'];
}

if (isset($_POST['tempo_alimentacao_ci'])) {
    $tempo_alimentacao_ci =     $_POST['tempo_alimentacao_ci'];
    } else {
        $tempo_alimentacao_ci = $ordem['tempo_alimentacao_ci'];
    }

    if (isset($_POST['tempo_recolha_ci'])) {
        $tempo_recolha_ci =     $_POST['tempo_recolha_ci'];
        } else {
            $tempo_recolha_ci = $ordem['tempo_recolha_ci'];
        }


if (isset($_POST['velocidade_ci'])) {
$velocidade_ci =     $_POST['velocidade_ci'];
} else {
    $velocidade_ci = $ordem['velocidade_ci'];
}

if (isset($_POST['bobine_alimentacao_ci'])) {
$bobine_alimentacao_ci =     $_POST['bobine_alimentacao_ci'];
} else {
    $bobine_alimentacao_ci = $ordem['bobine_alimentacao_ci'];
}

if (isset($_POST['bobine_recolha_ci'])) {
    $bobine_recolha_ci =     $_POST['bobine_recolha_ci'];
    } else {
        $bobine_recolha_ci = $ordem['bobine_recolha_ci'];
    }

if (isset($_POST['passo_bobinador_ci'])) {
$passo_bobinador_ci =     $_POST['passo_bobinador_ci'];
} else {
    $passo_bobinador_ci = $ordem['passo_bobinador_ci'];
}



if (isset($_POST['outros_parametros_ci'])) {
$outros_parametros_ci =     $_POST['outros_parametros_ci'];
} else {
    $outros_parametros_ci = $ordem['outros_parametros_ci'];
}

if (isset($_POST['observacoes_ci'])) {
$observacoes_ci =     $_POST['observacoes_ci'];
} else {
    $observacoes_ci = $ordem['observacoes_ci'];
}


     
        
$tempo_minutos_ci  =    ($metros_pedidos_ci / $velocidade_ci) + $tempo_carga_ci + $tempo_recolha_ci + $tempo_alimentacao_ci;





  //  verificar  condicionalidades do numero de bobines e respectivas máquinas

  if($fios_camada_ci > 36 && $maquina_ci == "CI 5 Brondel" ){
    $erro = true; 
    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 5 Brondel suporta apenas 36 Bobines';
 }

 if($fios_camada_ci > 80 && $maquina_ci == "CI 3 Queeins" ){
    $erro = true; 
    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 3 Queeins suporta apenas 80 Bobines';
 }

 if($fios_camada_ci > 72 && $maquina_ci == "CI 4 Flynca Isolados" ){
    $erro = true; 
    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 4 Flynca Isolados suporta apenas 36 Bobines ou 72 fios';
 }


    //guardar na base de dados
    if(!$erro){
        $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
          
            ':id_ordem'                      => $id,
            ':id_colaborador'                => $ordem['id_colaborador'],
            ':produto_ci'                    => $produto_ci,
            ':maquina_ci'                    => $maquina_ci,
            ':destino_ci'                    => $destino_ci,
            ':diametro_ci'                   => $diametro_ci,
            ':metros_pedidos_ci'             => $metros_pedidos_ci,
            ':material_fios_ci'              => $material_fios_ci,
            ':fios_camada_ci'                => $fios_camada_ci,
            ':paso_min_camada_ci'            => $paso_min_camada_ci,
            ':paso_max_camada_ci'            => $paso_max_camada_ci,
            ':diametro_fios_ci'              => $diametro_fios_ci,
            ':sentido_fios_ci'               => $sentido_fios_ci,
            ':tensao_fios_ci'                => $tensao_fios_ci,
            ':fieira_ci'                     => $fieira_ci,
            ':material_fita_sobre_ci'        => $material_fita_sobre_ci,
            ':paso_min_fita_sobre_ci'        => $paso_min_fita_sobre_ci,
            ':paso_max_fita_sobre_ci'        => $paso_max_fita_sobre_ci,
            ':sentido_fita_sobre_ci'         => $sentido_fita_sobre_ci,
            ':material_fita_sub_ci'          => $material_fita_sub_ci,
            ':paso_min_fita_sub_ci'          => $paso_min_fita_sub_ci,
            ':paso_max_fita_sub_ci'          => $paso_max_fita_sub_ci,
            ':sentido_fita_sub_ci'           => $sentido_fita_sub_ci,
            ':material_fita_outra_1'         => $material_fita_outra_1,
            ':paso_min_fita_outra_1_ci'      => $paso_min_fita_outra_1_ci,
            ':paso_max_fita_outra_1_ci'      => $paso_max_fita_outra_1_ci,
            ':sentido_fita_outra_1_ci'       => $sentido_fita_outra_1_ci,
            ':material_fita_outra_2'         => $material_fita_outra_2,
            ':paso_min_fita_outra_2_ci'      => $paso_min_fita_outra_2_ci,
            ':paso_max_fita_outra_2_ci'      => $paso_max_fita_outra_2_ci,
            ':sentido_fita_outra_2_ci'       => $sentido_fita_outra_2_ci,
            ':tempo_carga_ci'                => $tempo_carga_ci,
            ':tempo_recolha_ci'              => $tempo_recolha_ci,
            ':tempo_alimentacao_ci'          => $tempo_alimentacao_ci,
            ':velocidade_ci'                 => $velocidade_ci,
            ':bobine_alimentacao_ci'         => $bobine_alimentacao_ci,
            ':bobine_recolha_ci'             => $bobine_recolha_ci,
            ':passo_bobinador_ci'            => $passo_bobinador_ci,
            ':tempo_minutos_ci'              => $tempo_minutos_ci,
            ':outros_parametros_ci'          => $outros_parametros_ci,
            ':observacoes_ci'                => $observacoes_ci,
            ':atualizado_em'                 => DATAS::DataHoraAtualBD()
           

        ];

        // print_r($parametros);
        // exit();


         //iserir os dados do novo utilizador na bd
        $gestor->EXE_NON_QUERY('  
        UPDATE soli_ci SET                           
      id_colaborador             =  :id_colaborador,        
      produto_ci                 =  :produto_ci,             
      maquina_ci                 =  :maquina_ci,             
      destino_ci                 =  :destino_ci,             
      diametro_ci                =  :diametro_ci,            
      metros_pedidos_ci          =  :metros_pedidos_ci,            
      material_fios_ci           =  :material_fios_ci,      
      fios_camada_ci             =  :fios_camada_ci,         
      paso_min_camada_ci         =  :paso_min_camada_ci,     
      paso_max_camada_ci         =  :paso_max_camada_ci,     
      diametro_fios_ci           =  :diametro_fios_ci,     
      sentido_fios_ci            =  :sentido_fios_ci,       
      tensao_fios_ci             =  :tensao_fios_ci,        
      fieira_ci                  =  :fieira_ci,         
      material_fita_sobre_ci     =  :material_fita_sobre_ci, 
      paso_min_fita_sobre_ci     =  :paso_min_fita_sobre_ci,
      paso_max_fita_sobre_ci     =  :paso_max_fita_sobre_ci, 
      sentido_fita_sobre_ci      =  :sentido_fita_sobre_ci, 
      material_fita_sub_ci       =  :material_fita_sub_ci,  
      paso_min_fita_sub_ci       =  :paso_min_fita_sub_ci,   
      paso_max_fita_sub_ci       =  :paso_max_fita_sub_ci,   
      sentido_fita_sub_ci        =  :sentido_fita_sub_ci,   
      material_fita_outra_1      =  :material_fita_outra_1,  
      paso_min_fita_outra_1_ci   =  :paso_min_fita_outra_1_ci,
      paso_max_fita_outra_1_ci   =  :paso_max_fita_outra_1_ci,
      sentido_fita_outra_1_ci    =  :sentido_fita_outra_1_ci,
      material_fita_outra_2      =  :material_fita_outra_2,  
      paso_min_fita_outra_2_ci   =  :paso_min_fita_outra_2_ci,
      paso_max_fita_outra_2_ci   =  :paso_max_fita_outra_2_ci,
      sentido_fita_outra_2_ci    =  :sentido_fita_outra_2_ci,
      tempo_carga_ci             =  :tempo_carga_ci,         
      tempo_recolha_ci           =  :tempo_recolha_ci,         
      tempo_alimentacao_ci       =  :tempo_alimentacao_ci,         
      velocidade_ci              =  :velocidade_ci,          
      bobine_alimentacao_ci      =  :bobine_alimentacao_ci,  
      bobine_recolha_ci          =  :bobine_recolha_ci,      
      passo_bobinador_ci         =  :passo_bobinador_ci,      
      tempo_minutos_ci           =  :tempo_minutos_ci,      
      outros_parametros_ci       =  :outros_parametros_ci,  
      observacoes_ci             =  :observacoes_ci,         
      atualizado_em              =  :atualizado_em                 
               
        WHERE id_ordem = :id_ordem ',$parametros);
        

      // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
      funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_ci. ' da máquina '  .$maquina_ci. '.', $_SESSION['nome_colaborador']);
      funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_ci. ' da máquina '  .$maquina_ci. '.', $_SESSION['nome_colaborador']);
              
      $sucesso = true;


      
                    //apresentar um alerta de sucesso
                    echo '<div class="alert alert-success text-center sombra">
                    <i class="fas fa-smile-wink h1"> </i>
                     &nbsp <span class="h4"> Ordem atualizada com sucesso.</span><br>
                     <a href="?a=cableadoras_ci_ver&id= '. $ordem['id_ordem'] .'" class="btn btn-primary btn-size-150 shadow mt-2">
                     <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
   
                     <hr>
   
                     <a href="?a=cableadoras_ci_listar"
                     class="text-warning h5  ">
                     <i class="fas fa-search h3 "></i> Ver tabela
                    </a>
   
                 </div>
               ' ;
                   
     }// fim de if !erro
   
   
   
                  if ($erro) {
                      echo '<div class="container">
                      <div class="row justify-content-center">
                          <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
                             <div class="text-center">  
                                <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
                                <p class="text-center text-danger h5">
                                  '. $mensagem .'</p> 
                                 <a href="?a=cableadoras_ci_editar&id=' . $id . '" class="btn btn-primary btn-size-150 shadow">
                                 <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                              </div>
                          
                          </div>        
                      </div>
                  </div> ';
                  }
            

     


   include('webgeral/maquinas/cableadoras_ci/cableadoras_ci_ver.php'); 

   exit();


}// fim request method



?>


















































<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->










<!-- //================================================================================== -->


<div class="container" style="background-color:aquamarine">




<div class="row justify-content-center">
<div class="col-sm-12 card p-3 " style="background-color:aqua">
    <h4 class="text-center text-success">
        EDITAR ORDEM DE FABRICO<br> DO PRODUTO<br> <span class="text-primary"><?php  echo $ordem['produto_ci'] ?></span>

        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->



        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->

    </h4>

    <div class="row mt-2">


<div class="col-md-6 col-sm-12 col-xs-12 text-left" style="text-decoration:none;">
<a href="?a=cableadoras_ci_listar#tabela" class="text-danger h5   ">
<i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>
</div> 

<div class="col-md-6 col-sm-12 col-xs-12  text-right" style="text-decoration:none;">
<a href="?a=cableadoras_ci_ver&id=<?php echo $ordem['id_ordem'] ?>"
    class="text-warning h5  ">
    <i class="fas fa-search h3 "></i> Consultar
</a>


</div>
</div>



    <?php
if($erro && $_SERVER['REQUEST_METHOD'] == 'POST' && !$sucesso){
echo '<div class="alert alert-danger text-center h6 sombra">'.$mensagem.'</div>  ';


}elseif(!$erro && $_SERVER['REQUEST_METHOD'] == 'POST' && $sucesso ){

//apresentar um alerta de sucesso
echo '<div class="alert alert-success text-center sombra">
<i class="fas fa-smile-wink h1"> </i>
&nbsp <span class="h6"> Ordem Atualzada com sucesso.</span>
</div>
' ;



}


?>


        <hr>




    <form action="" method="post" name="form_ci" id="form_ci"
                                        style="color:#9900cc" class="h6 text-info font-weight-bold">




                                        <div class="form-group">
                                        <p class="mt-2 h5">Produto</p>
                                            <input type="text" name="text_produto_ci" id="text_produto_ci"
                                                class="form-control sombra" pattern=".{3,50}"
                                                title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                value="<?php echo $ordem['produto_ci']; ?>"
                                                >
                                        </div>


                                        <div class="row">

                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                <div class="text-center p-3">

                                                    <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_ci">
                                                        <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                </div>





                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_ci">
                                                    <?php //colapse para caixa de abrir e fechar ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">

                                                        <!-- //=================================================================== -->
                                                        <?php
 
  $maquinas_CI = include('inc/cargos.php');

  
  
      $id_cI = 0;

      foreach ($maquinas_CI as $maquina_ci) {
          if (substr($maquina_ci['maquina'], 0, 2) == 'CI' ||
          substr($maquina_ci['maquina'], 0, 2) == 'LA') {
              ?>
                                                        <!--interrupção do foreach  -->


                                                        <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                            <label for="check_maquina_ci[<?php echo $id_cI ?>]">


                                                                <input type="radio" name="check_maquina_ci"
                                                                    id="check_maquina_ci[<?php echo $id_cI ?>]" 
                                                                    value="<?php echo $maquina_ci['maquina'] ?>" 
                                                           <?php  if($ordem['maquina_ci'] == $maquina_ci['maquina']){
                                                                     echo 'checked' ;
                                                                }  ?>>
                                                                <span class="permissao-titulo">
                                                                    <?php   echo $maquina_ci['maquina']; ?>

                                                                </span>
                                                            </label>
                                                        </div>
                                                        <?php $id_cI++;
          } //fim de foreach
      }//fim do if substr
      ?>


                                                    </div>
                                                </div>




                                            </div>
                                            <div class="col-md-6 col-sm-12 col-xs-12 ">



                                                <!-- diametro  -->
                                                <div class="form-group ">
                                                <p class="mt-2 h5">Diâmetro cabo</p>
                                                    <input type="number" name="text_diametro_ci" id="text_diametro_ci"
                                                        class="form-control sombra mt-3" pattern=".{3,10}"
                                                        title="Insira o diâmetro do cabo da alimentação" step="0.01" min="0"
                                                        placeholder="Diâmetro ex. 7,55" required
                                                        value="<?php echo $ordem['diametro_ci'];?>">
                                                </div>

                                                <!-- metros pedidos  -->

                                                <div class="form-group ">
                                                <p class="mt-2 h5">Metros pedidos</p>
                                                    <input type="number" name="text_metros_pedidos_ci" id="text_metros_pedidos_ci"
                                                        class="form-control sombra mt-3" pattern=".{1,10}"
                                                        title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                        placeholder="Metros pedidos" step="10" required
                                                        value="<?php echo $ordem['metros_pedidos_ci'];?>">
                                                </div>


                                            </div>
                                        </div>


                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                                
                                     


           








             


<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


             



             <hr style="border:solid 3px orange">
           


<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">

        <i class="fas fa-bullseye h1 " style="color:blueviolet"></i><br>
       Camada do Ecrã
    </p>
</div>



<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_ci" role="button" aria-expanded="false"
        aria-controls="collapseExample_ci">
        <i class="fas fa-plus h3"></i>  Atualizar Parâmetros
    </a>
</p>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_ci">
    <div class="container-fluid">
    

      

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////    ecrâ      ///////////////////////////////////////////////////////////////// -->

    <div class="row font-weight-bold text-success mt-2 h4">

    <div class="col text-center">
       Fios
       </div>
    </div>


   

    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

    <div class="col-md-12 col-sm-12 col-xs-12 ">


                                                
<!-- Material -->
<label>Material:</label>
<select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
    name="text_material_fios_ci"  id="text_material_fios_ci"  >
    <option class="h6 text-info font-weight-bold"
    value="<?php echo $ordem['material_fios_ci'];?>"
        selected>
        <?php echo $ordem['material_fios_ci'];  ?>
    </option>
    <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
    <option class="h6 text-info font-weight-bold" value="cobre">Cobre</option>

</select>

 <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

</div>
     
        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Nº de fios
                </span>
            </div>
            <input type="number" name="fios_camada_ci" id="fios_camada_ci"
                aria-label="First name" class="form-control sombra"
                placeholder="Nº fios" step="1" min="0" 
                value="<?php echo $ordem['fios_camada_ci'];?>">

          
        </div>

        <div class="row">
        <div class="col text-center ml-2">
                
            </div>
            <div class="col text-center ">
                MIN
            </div>
            <div class="col text-right ">
                MAX
            </div>
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp  Passo  &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="paso_min_camada_ci" id="paso_min_camada_ci"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="1" min="0"
                value="<?php echo $ordem['paso_min_camada_ci'];?>">

                <input type="number" name="paso_max_camada_ci" id="paso_max_camada_ci"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="1" min="0" 
                value="<?php echo $ordem['paso_max_camada_ci'];?>">

          
        </div>



        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Diâmetro 
                </span>
            </div>
            <input type="number" name="diametro_fios_ci" id="diametro_fios_ci"
                aria-label="First name" class="form-control sombra" 
                placeholder="Diâmetro dos fios" step="0.01" min="0" title="Diâmetro dos fios"
                value="<?php echo $ordem['diametro_fios_ci'];?>">

        

          
        </div>




        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                </span>
            </div>
                                                     

  <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido dos fios"
    name="sentido_fios_ci"  id="sentido_fios_ci" aria-label="First name" class="form-control" >
    <option class="h6 text-info font-weight-bold"
    value="<?php echo $ordem['sentido_fios_ci'];?>"
        selected>
        <?php echo $ordem['sentido_fios_ci'];?>
    </option>
    <option class="h6 text-info font-weight-bold" value="s"> S </option>
    <option class="h6 text-info font-weight-bold" value="z"> Z
    </option>
   

</select>



</div>




<div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">&nbsp  Tensâo &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="tensao_fios_ci" id="tensao_fios_ci"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="0.1" min="0" title="Tensão usada para os fios"
                value="<?php echo $ordem['tensao_fios_ci'];?>">

          
        </div>



        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">  Fieira guia
                </span>
            </div>
            <input type="number" name="fieira_ci" id="fieira_ci"
                aria-label="First name" class="form-control sombra"
                placeholder="Fieira guia" step="0.01" min="0" title="Fieira guia ou formatação"
                value="<?php echo $ordem['fieira_ci'];?>">

          
        </div>

               
  
        


<!-- //////////////////////////////////    fim ecrã fios //////////////////////////////////////////////////////////////////////////// -->



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////     Fita Sobre ecrã    ///////////////////////////////////////////////////////////////// -->

 

   <div class="row font-weight-bold text-success mt-2 h4">

<div class="col text-center">
  Fita Sobre ecrã
   </div>
</div>




<!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

<div class="form-group">
        <p class="mt-2 h5">Tipo de fita</p>
            <input type="text" name="material_fita_sobre_ci" id="material_fita_sobre_ci"
                class="form-control sombra" pattern=".{3,100}"
                title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                value="<?php echo $ordem['material_fita_sobre_ci'];?>">
                
</div>
 

    <div class="row">
    <div class="col text-center ml-2">
            
        </div>
        <div class="col text-center ">
            MIN
        </div>
        <div class="col text-right ">
            MAX
        </div>
    </div>

    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp  Passo  &nbsp &nbsp
            </span>
        </div>
        <input type="number" name="paso_min_fita_sobre_ci" id="paso_min_fita_sobre_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MIN" step="1" min="0" 
            value="<?php echo $ordem['paso_min_fita_sobre_ci'];?>">

            <input type="number" name="paso_max_fita_sobre_ci" id="paso_max_fita_sobre_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MAX" step="1" min="0" 
            value="<?php echo $ordem['paso_max_fita_sobre_ci'];?>">

      
    </div>




    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
            </span>
        </div>
                                                 

<select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
name="sentido_fita_sobre_ci"  id="sentido_fita_sobre_ci" aria-label="First name" class="form-control" >
<option class="h6 text-info font-weight-bold"
value="<?php echo $ordem['sentido_fita_sobre_ci'];?>"
    selected>
    <?php echo $ordem['sentido_fita_sobre_ci'];?>
</option>
<option class="h6 text-info font-weight-bold" value="s"> S </option>
<option class="h6 text-info font-weight-bold" value="z"> Z
</option>


</select>



</div>


<!-- /////////////////////////////////////////          fim  Fita Sobre ecrã ////////////////////////////////////////////////////////////////// -->



<hr style="border:solid 2px orange">

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////     Fita Sub ecrã    ///////////////////////////////////////////////////////////////// -->

 

<div class="row font-weight-bold text-success mt-2 h4">

<div class="col text-center">
  Fita Sub ecrã
   </div>
</div>




<!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

<div class="form-group">
        <p class="mt-2 h5">Tipo de fita</p>
            <input type="text" name="material_fita_sub_ci" id="material_fita_sub_ci"
                class="form-control sombra" pattern=".{3,100}"
                title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                value="<?php echo $ordem['material_fita_sub_ci'];?>"
                >
</div>
 

    <div class="row">
    <div class="col text-center ml-2">
            
        </div>
        <div class="col text-center ">
            MIN
        </div>
        <div class="col text-right ">
            MAX
        </div>
    </div>

    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp  Passo  &nbsp &nbsp
            </span>
        </div>
        <input type="number" name="paso_min_fita_sub_ci" id="paso_min_fita_sub_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MIN" step="1" min="0" 
            value="<?php echo $ordem['paso_min_fita_sub_ci'];?>">

            <input type="number" name="paso_max_fita_sub_ci" id="paso_max_fita_sub_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MAX" step="1" min="0" 
            value="<?php echo $ordem['paso_max_fita_sub_ci'];?>">

      
    </div>




    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
            </span>
        </div>
                                                 

<select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
name="sentido_fita_sub_ci"  id="sentido_fita_sub_ci" aria-label="First name" class="form-control" >
<option class="h6 text-info font-weight-bold"
value="<?php echo $ordem['sentido_fita_sub_ci'];?>"
    selected>
    <?php echo $ordem['sentido_fita_sub_ci'];?>
</option>
<option class="h6 text-info font-weight-bold" value="s"> S </option>
<option class="h6 text-info font-weight-bold" value="z"> Z
</option>


</select>



</div>


<!-- /////////////////////////////////////////          fim  Fita sub ecrã ////////////////////////////////////////////////////////////////// -->

<hr style="border:solid 2px orange">

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////     Fita outra 1   ///////////////////////////////////////////////////////////////// -->

 

<div class="row font-weight-bold text-success mt-2 h4">

<div class="col text-center">
 Outra Fita 
   </div>
</div>




<!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

<div class="form-group">
        <p class="mt-2 h5">Tipo de fita</p>
            <input type="text" name="material_fita_outra_1" id="material_fita_outra_1"
                class="form-control sombra" pattern=".{3,100}"
                title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                value="<?php echo $ordem['material_fita_outra_1'];?>"
                >
</div>
 

    <div class="row">
    <div class="col text-center ml-2">
            
        </div>
        <div class="col text-center ">
            MIN
        </div>
        <div class="col text-right ">
            MAX
        </div>
    </div>

    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp  Passo  &nbsp &nbsp
            </span>
        </div>
        <input type="number" name="paso_min_fita_outra_1_ci" id="paso_min_fita_outra_1_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MIN" step="1" min="0" 
            value="<?php echo $ordem['paso_min_fita_outra_1_ci'];?>">

            <input type="number" name="paso_max_fita_outra_1_ci" id="paso_max_fita_outra_1_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MAX" step="1" min="0" 
            value="<?php echo $ordem['paso_max_fita_outra_1_ci'];?>">

      
    </div>




    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
            </span>
        </div>
                                                 

<select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
name="sentido_fita_outra_1_ci"  id="sentido_fita_outra_1_ci" aria-label="First name" class="form-control" >
<option class="h6 text-info font-weight-bold"
value="<?php echo $ordem['sentido_fita_outra_1_ci'];?>"
    selected>
    <?php echo $ordem['sentido_fita_outra_1_ci'];?>
</option>
<option class="h6 text-info font-weight-bold" value="s"> S </option>
<option class="h6 text-info font-weight-bold" value="z"> Z
</option>


</select>



</div>


<!-- /////////////////////////////////////////          fim  Fita outra 1 ////////////////////////////////////////////////////////////////// -->

<hr style="border:solid 2px orange">

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////     Fita outra 2   ///////////////////////////////////////////////////////////////// -->

 

<div class="row font-weight-bold text-success mt-2 h4">

<div class="col text-center">
 Outra Fita 
   </div>
</div>




<!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

<div class="form-group">
        <p class="mt-2 h5">Tipo de fita</p>
            <input type="text" name="material_fita_outra_2" id="material_fita_outra_2"
                class="form-control sombra" pattern=".{3,100}"
                title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                value="<?php echo $ordem['material_fita_outra_2'];?>"
                >
</div>
 

    <div class="row">
    <div class="col text-center ml-2">
            
        </div>
        <div class="col text-center ">
            MIN
        </div>
        <div class="col text-right ">
            MAX
        </div>
    </div>

    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp  Passo  &nbsp &nbsp
            </span>
        </div>
        <input type="number" name="C" id="paso_min_fita_outra_2_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MIN" step="1" min="0" 
            value="<?php echo $ordem['paso_min_fita_outra_2_ci'];?>">

            <input type="number" name="paso_max_fita_outra_2_ci" id="paso_max_fita_outra_2_ci"
            aria-label="First name" class="form-control sombra"
            placeholder="MAX" step="1" min="0" 
            value="<?php echo $ordem['paso_max_fita_outra_2_ci'];?>">

      
    </div>




    <div class="input-group mb-2">
        <div class="input-group-prepend size-input-proprend">
            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
            </span>
        </div>
                                                 

<select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
name="sentido_fita_outra_2_ci"  id="sentido_fita_outra_2_ci" aria-label="First name" class="form-control" >
<option class="h6 text-info font-weight-bold"
value="<?php echo $ordem['sentido_fita_outra_2_ci'];?>"
    selected>
    <?php echo $ordem['sentido_fita_outra_2_ci'];?>
</option>
<option class="h6 text-info font-weight-bold" value="s"> S </option>
<option class="h6 text-info font-weight-bold" value="z"> Z
</option>


</select>



</div>


<!-- /////////////////////////////////////////          fim  Fita outra  ////////////////////////////////////////////////////////////////// -->



<hr style="border:solid 5px orange">































<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
    </div>
</div>

<!-- Valores -->

<!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

<!-- preco -->





<hr style="border:solid 2px orange">


<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->



                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fas fa-tachometer-alt h5"></i>&nbsp 
                             Velocidade<br> Mts/Minuto
                         </span>
                     </div><br>
                     <input type="number" name="velocidade_ci" id="velocidade_ci" title="Velocidade média de metros por minuto"
                         aria-label="Last name" class="form-control" placeholder="0.00" min="0" 
                         step="0.01" required 
                         value="<?php echo $ordem['velocidade_ci'];?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fab fa-creative-commons-sa h5"></i>&nbsp 
                             Bobine &nbsp<br>Alimentação &nbsp
                         </span>
                     </div><br>
                     <input type="text" name="bobine_alimentacao_ci" id="bobine_alimentacao_ci" title="Bobine de Alimentação"
                         aria-label="Last name" class="form-control" placeholder="" 
                         required 
                         value="<?php echo $ordem['bobine_alimentacao_ci'];?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fab fa-creative-commons-sa h5"></i>&nbsp 
                             Bobine <br> &nbsp recolha &nbsp &nbsp &nbsp 
                         </span>
                     </div><br>
                     <input type="text" name="bobine_recolha_ci" id="bobine_recolha_ci" title="Bobine de recolha"
                         aria-label="Last name" class="form-control" placeholder="" 
                         required 
                         value="<?php echo $ordem['bobine_recolha_ci'];?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fas fa-history h5"></i> 
                             Passo &nbsp  <br> bobinador &nbsp &nbsp &nbsp
                         </span>
                     </div><br>
                     <input type="number" name="passo_bobinador_ci" id="passo_bobinador_ci" title="Passo do bobinador"
                         aria-label="Last name" class="form-control" placeholder="0" min="0" 
                          
                         value="<?php echo $ordem['passo_bobinador_ci'];?>">
                 </div>


                 <hr style="border:solid 2px orange">

<div class="text-center text-success">
     <i class="fas fa-hourglass-start h1 text-warning">
     <h2>Tempos</h2></i>
     <p>Tempos médios de carga, alimentação e recolha em minutos</p>
 </div>
     <div class="input-group mb-2">
         <div class="input-group-prepend size-input-proprend_destino">
             <span class="input-group-text bg-info text-white h6">
            Tempo Carga  <br> &nbsp &nbsp Bobines &nbsp &nbsp &nbsp 
             </span>
         </div>
         <input type="number" name="tempo_carga_ci" id="tempo_carga_ci" title="tempo estimado da demora de carga em minutos"
             aria-label="Last name" class="form-control" placeholder="" min="0"
             step="1"
             value="<?php echo $ordem['tempo_carga_ci'];?>">
     </div>

     <div class="input-group mb-2">
         <div class="input-group-prepend size-input-proprend_destino">
             <span class="input-group-text bg-info text-white h6">
            Tempo Bobine<br> Alimentação &nbsp &nbsp
             </span>
         </div>
         <input type="number" name="tempo_alimentacao_ci" id="tempo_alimentacao_ci" title="tempo estimado da demora de bobine de alimentação em minutos"
             aria-label="Last name" class="form-control" placeholder="" min="0"
             step="1"
             value="<?php echo $ordem['tempo_alimentacao_ci'];?>">
     </div>

     <div class="input-group mb-2">
         <div class="input-group-prepend size-input-proprend_destino">
             <span class="input-group-text bg-info text-white h6">
             Tempo Bobine<br> &nbsp &nbsp &nbsp Recolha &nbsp &nbsp &nbsp
             </span>
         </div>
         <input type="number" name="tempo_recolha_ci" id="tempo_recolha_ci" title="tempo estimado da demora de bobine de recolha em minutos"
             aria-label="Last name" class="form-control" placeholder="" min="0"
             step="1"
             value="<?php echo $ordem['tempo_recolha_ci'];?>">
     </div>

             



                 <hr style="border:solid 2px orange">

            <!-- ///////////////////////////////////////////////////////////////////////////// -->
            <!-- /////////////////////   Destino/////////////////////////////// -->



            <div class="">
           <div class="text-center p-3">
               <button type="button" class="btn btn-primary btn-size-170 sombra"
                   data-toggle="collapse" data-target="#caixa_permissoes_destino_ci">
                   <i class="fas fa-plane-departure h2"></i> &nbsp 
                   <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
           </div>
           <!-- //--------------------------------------------------------------------------------------------- -->
           <!-- caixa de catedorias -->
           <div class="collapse " id="caixa_permissoes_destino_ci">
               <?php //colapse para caixa de abrir e fechar ?>
               <div class="card p-3 caixa_permissoes"
                   style="background-color:#ff00ff">
                   <!-- //=================================================================== -->
                   <?php
 
  $destinos_ci = include('inc/cargos.php');

  
  
      $id_destino_ci = 0;

      foreach ($destinos_ci as $destino_ci) {
          if (substr($destino_ci['maquina'], 0, 2) == 'LE'
           || substr($destino_ci['maquina'], 0, 2) == 'CV'
           || substr($destino_ci['maquina'], 0, 2) == 'OU' ) {
              ?>
                                                        <!--interrupção do foreach  -->


                   <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                       <label for="check_destino_ci[<?php echo $id_destino_ci ?>]">
                           <input type="radio" name="check_destino_ci" title="Selecione o destino do Cabo"
                               id="check_destino_ci[<?php echo $id_destino_ci ?>]" 
                               value="<?php echo $destino_ci['maquina']; ?>"
                               <?php if( $ordem['destino_ci'] == $destino_ci['maquina']){
                               echo 'checked' ; }?>>
                           <span class="permissao-titulo">
                               <?php   echo $destino_ci['maquina']; ?>
                           </span>
                       </label>
                   </div>
                   <?php $id_destino_ci++;
          } //fim de foreach
      }//fim do if substr
      ?>


                                                    </div>
                                                </div>




                                            </div>






            <!-- /////////////////////   fim   Destino/////////////////////////////// -->
            <!-- /////////////////////   /////////////////////////////// -->









        <!-- outros parametros -->
        <div class="form-group mt-2">
            <label class="h5 text-center">Outros parâmetros:</label>
            <textarea name="outros_parametros_ci" class="form-control sombra" rows="7" cols="50"
               ><?php if($dados_ordem[0]['outros_parametros_ci']) echo ltrim($dados_ordem[0]['outros_parametros_ci']) ; ?></textarea>
        </div>
        <!-- Observaçãoes -->
        <div class="form-group">
            <label class="h5 text-center">Observações:</label>
            <textarea name="observacoes_ci" class="form-control sombra" rows="7" cols="50"
              ><?php if($dados_ordem[0]['observacoes_ci']) echo ltrim($dados_ordem[0]['observacoes_ci']) ; ?></textarea>
        </div>
        <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
        <hr>
        <div class="text-center">
        <a href="?a=trefiladoras_listar" class="btn btn-danger btn-size-250 ml-3 bg-danger m-2 button_anime">
                            <i class="fa fa-window-close h1"></i> &nbsp Cancelar</a>
            <button class="btn btn-success btn-size-250 ml-3 button_anime"
                onclick="return validarFormAdicionar_CI()">
                <i class="fas fa-check h1"></i> &nbsp Atualizar</button>
        </div>


    </form>

        </div>
     </div>
 </div>






    <?php

}
 else{

    include('inc/sem_permissao.php');
}

?>