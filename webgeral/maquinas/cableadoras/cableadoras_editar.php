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
        funcoes::Permissao(5) ||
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
                      SELECT * FROM soli_cn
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
  $dados_ordem = $gestor->EXE_QUERY('SELECT * FROM soli_cn
                           WHERE id_ordem = :id_ordem', $parametros);
             
 //verifica se existem dados do produto  
 if(count($dados_ordem) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
     $erro = true;
     $mensagem = ' <br> Não foram encontrados produtos com estes parâmetros.';
 }          
}
   

$ordem = $dados_ordem[0];




// para aparecer em editar porque não consta na BD
$tempo_recolha_temporario = 0;
$tempo_recolha_temporario = $ordem['tempo_minutos_cn'] - (($ordem['metros_pedidos_cn'] / $ordem['velocidade_cn']) + $ordem['tempo_carga']);




  if($_SERVER['REQUEST_METHOD'] == 'POST'){

 


  
    $produto_cn = '';

    if (isset($_POST['text_produto_cn'])) {
        $produto_cn = $_POST['text_produto_cn'];
     }else{
        $produto_cn = $ordem['produto_cn'];
     }

    $maquina_cn  = '';

    if (isset($_POST['check_maquina_cn'])) {
        $maquina_cn =     $_POST['check_maquina_cn'];
    }else{
        $maquina_cn = $ordem['maquina_cn'];
    }

    $destino_cn = '';

    if (isset($_POST['check_destino_cn'])) {
        $destino_cn =     $_POST['check_destino_cn'];
    }else{
        $destino_cn = $ordem['destino_cn'];
    }


    $diametro_cn  = 0;

    if (isset($_POST['text_diametro_cn'])) {
        $diametro_cn =    $_POST['text_diametro_cn'];
     }else{
        $diametro_cn = $ordem['diametro_cn'];
     }

     $diametro_fio_cn  = 0;

     if (isset($_POST['diametro_fio_cn'])) {
         $diametro_fio_cn =    $_POST['diametro_fio_cn'];
      }else{
         $diametro_fio_cn = $ordem['diametro_fio_cn'];
      }

     $diametro_largura  = 0;

     if (isset($_POST['diametro_largura'])) {
         $diametro_largura =    $_POST['diametro_largura'];
      }else{
        $diametro_largura = $ordem['diametro_largura'];
      }

      $diametro_altura  = 0;

      if (isset($_POST['diametro_altura'])) {
          $diametro_altura =    $_POST['diametro_altura'];
       }else{
        $diametro_altura = $ordem['diametro_altura'];
       }

    $metros_pedidos_cn  = 0;
    if (isset($_POST['text_metros_pedidos_cn'])) {
        $metros_pedidos_cn =     $_POST['text_metros_pedidos_cn'];
      }else{
        $metros_pedidos_cn = $ordem['metros_pedidos_cn'];
      }

    if (isset($_POST['text_duro_cn'])) {
        $duro_cn = $_POST['text_duro_cn'];
    }else{
      $duro_cn = 'no';
    }
    if (isset($_POST['bloqueado'])) {
        $bloqueado = $_POST['bloqueado'];
    }else{
      $bloqueado = 'no';
    }


    $material_cn = '';
    if (isset($_POST['text_material_cn'])) {
        $material_cn =     $_POST['text_material_cn'];
    }else{
        $material_cn = $ordem['material_cn'];
    }


   



   
        /////////////////////////////////////////////////////////////
        //////            camada 1     //////////////////////////////

        if (isset($_POST['fios_camada_1'])) {
            $fios_camada_1 =     $_POST['fios_camada_1'];
        } else {
            $fios_camada_1 = $ordem['fios_camada_1'];
        }

        if (isset($_POST['paso_min_camada_1'])) {
            $paso_min_camada_1 =     $_POST['paso_min_camada_1'];
        } else {
            $paso_min_camada_1 = $ordem['paso_min_camada_1'];
        }

        if (isset($_POST['paso_max_camada_1'])) {
            $paso_max_camada_1 =     $_POST['paso_max_camada_1'];
        } else {
            $paso_max_camada_1 = $ordem['paso_max_camada_1'];
        }

        if (isset($_POST['diametro_min_camada_1'])) {
            $diametro_min_camada_1 =     $_POST['diametro_min_camada_1'];
        } else {
            $diametro_min_camada_1 = $ordem['diametro_min_camada_1'];
        }

        if (isset($_POST['diametro_max_camada_1'])) {
            $diametro_max_camada_1 =     $_POST['diametro_max_camada_1'];
        } else {
            $diametro_max_camada_1 = $ordem['diametro_max_camada_1'];
        }

        if (isset($_POST['sentido_camada_1'])) {
            $sentido_camada_1 =     $_POST['sentido_camada_1'];
        } else {
            $sentido_camada_1 = $ordem['sentido_camada_1'];
        }

        if (isset($_POST['tensao_camada_1'])) {
            $tensao_camada_1 =     $_POST['tensao_camada_1'];
        } else {
            $tensao_camada_1 = $ordem['tensao_camada_1'];
        }

        if (isset($_POST['fieira_formato_camada_1'])) {
            $fieira_formato_camada_1 =     $_POST['fieira_formato_camada_1'];
        } else {
            $fieira_formato_camada_1 = $ordem['fieira_formato_camada_1'];
        }

        if (isset($_POST['fieira_compacto_camada_1'])) {
            $fieira_compacto_camada_1 =     $_POST['fieira_compacto_camada_1'];
        } else {
            $fieira_compacto_camada_1 = $ordem['fieira_compacto_camada_1'];
        }





          /////////////////////////////////////////////////////////////
        //////            camada 2     //////////////////////////////

        if (isset($_POST['fios_camada_2'])) {
            $fios_camada_2 =     $_POST['fios_camada_2'];
        } else {
            $fios_camada_2 = $ordem['fios_camada_2'];
        }

        if (isset($_POST['paso_min_camada_2'])) {
            $paso_min_camada_2 =     $_POST['paso_min_camada_2'];
        } else {
            $paso_min_camada_2 = $ordem['paso_min_camada_2'];
        }

        if (isset($_POST['paso_max_camada_2'])) {
            $paso_max_camada_2 =     $_POST['paso_max_camada_2'];
        } else {
            $paso_max_camada_2 = $ordem['paso_max_camada_2'];
        }

        if (isset($_POST['diametro_min_camada_2'])) {
            $diametro_min_camada_2 =     $_POST['diametro_min_camada_2'];
        } else {
            $diametro_min_camada_2 = $ordem['diametro_min_camada_2'];
        }

        if (isset($_POST['diametro_max_camada_2'])) {
            $diametro_max_camada_2 =     $_POST['diametro_max_camada_2'];
        } else {
            $diametro_max_camada_2 = $ordem['diametro_max_camada_2'];
        }

        if (isset($_POST['sentido_camada_2'])) {
            $sentido_camada_2 =     $_POST['sentido_camada_2'];
        } else {
            $sentido_camada_2 = $ordem['sentido_camada_2'];
        }

        if (isset($_POST['tensao_camada_2'])) {
            $tensao_camada_2 =     $_POST['tensao_camada_2'];
        } else {
            $tensao_camada_2 = $ordem['tensao_camada_2'];
        }

        if (isset($_POST['fieira_formato_camada_2'])) {
            $fieira_formato_camada_2 =     $_POST['fieira_formato_camada_2'];
        } else {
            $fieira_formato_camada_2 = $ordem['fieira_formato_camada_2'];
        }

        if (isset($_POST['fieira_compacto_camada_2'])) {
            $fieira_compacto_camada_2 =     $_POST['fieira_compacto_camada_2'];
        } else {
            $fieira_compacto_camada_2 = $ordem['fieira_compacto_camada_2'];
        }





          /////////////////////////////////////////////////////////////
        //////            camada 3     //////////////////////////////

        if (isset($_POST['fios_camada_3'])) {
            $fios_camada_3 =     $_POST['fios_camada_3'];
        } else {
            $fios_camada_3 = $ordem['fios_camada_3'];
        }

        if (isset($_POST['paso_min_camada_3'])) {
            $paso_min_camada_3 =     $_POST['paso_min_camada_3'];
        } else {
            $paso_min_camada_3 = $ordem['paso_min_camada_3'];
        }

        if (isset($_POST['paso_max_camada_3'])) {
            $paso_max_camada_3 =     $_POST['paso_max_camada_3'];
        } else {
            $paso_max_camada_3 = $ordem['paso_max_camada_3'];
        }

        if (isset($_POST['diametro_min_camada_3'])) {
            $diametro_min_camada_3 =     $_POST['diametro_min_camada_3'];
        } else {
            $diametro_min_camada_3 = $ordem['diametro_min_camada_3'];
        }

        if (isset($_POST['diametro_max_camada_3'])) {
            $diametro_max_camada_3 =     $_POST['diametro_max_camada_3'];
        } else {
            $diametro_max_camada_3 = $ordem['diametro_max_camada_3'];
        }

        if (isset($_POST['sentido_camada_3'])) {
            $sentido_camada_3 =     $_POST['sentido_camada_3'];
        } else {
            $sentido_camada_3 = $ordem['sentido_camada_3'];
        }

        if (isset($_POST['tensao_camada_3'])) {
            $tensao_camada_3 =     $_POST['tensao_camada_3'];
        } else {
            $tensao_camada_3 = $ordem['tensao_camada_3'];
        }

        if (isset($_POST['fieira_formato_camada_3'])) {
            $fieira_formato_camada_3 =     $_POST['fieira_formato_camada_3'];
        } else {
            $fieira_formato_camada_3 = $ordem['fieira_formato_camada_3'];
        }

        if (isset($_POST['fieira_compacto_camada_3'])) {
            $fieira_compacto_camada_3 =     $_POST['fieira_compacto_camada_3'];
        } else {
            $fieira_compacto_camada_3 = $ordem['fieira_compacto_camada_3'];
        }





          /////////////////////////////////////////////////////////////
        //////            camada 4     //////////////////////////////

        if (isset($_POST['fios_camada_4'])) {
            $fios_camada_4 =     $_POST['fios_camada_4'];
        } else {
            $fios_camada_4 = $ordem['fios_camada_4'];
        }

        if (isset($_POST['paso_min_camada_4'])) {
            $paso_min_camada_4 =     $_POST['paso_min_camada_4'];
        } else {
            $paso_min_camada_4 = $ordem['paso_min_camada_4'];
        }

        if (isset($_POST['paso_max_camada_4'])) {
            $paso_max_camada_4 =     $_POST['paso_max_camada_4'];
        } else {
            $paso_max_camada_4 = $ordem['paso_max_camada_4'];
        }

        if (isset($_POST['diametro_min_camada_4'])) {
            $diametro_min_camada_4 =     $_POST['diametro_min_camada_4'];
        } else {
            $diametro_min_camada_4 = $ordem['diametro_min_camada_4'];
        }

        if (isset($_POST['diametro_max_camada_4'])) {
            $diametro_max_camada_4 =     $_POST['diametro_max_camada_4'];
        } else {
            $diametro_max_camada_4 = $ordem['diametro_max_camada_4'];
        }

        if (isset($_POST['sentido_camada_4'])) {
            $sentido_camada_4 =     $_POST['sentido_camada_4'];
        } else {
            $sentido_camada_4 = $ordem['sentido_camada_4'];
        }

        if (isset($_POST['tensao_camada_4'])) {
            $tensao_camada_4 =     $_POST['tensao_camada_4'];
        } else {
            $tensao_camada_4 = $ordem['tensao_camada_4'];
        }

        if (isset($_POST['fieira_formato_camada_4'])) {
            $fieira_formato_camada_4 =     $_POST['fieira_formato_camada_4'];
        } else {
            $fieira_formato_camada_4 = $ordem['fieira_formato_camada_4'];
        }

        if (isset($_POST['fieira_compacto_camada_4'])) {
            $fieira_compacto_camada_4 =     $_POST['fieira_compacto_camada_4'];
        } else {
            $fieira_compacto_camada_4 = $ordem['fieira_compacto_camada_4'];
        }

///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////


if (isset($_POST['massa_linear_max'])) {
$massa_linear_max =     $_POST['massa_linear_max'];
} else {
    $massa_linear_max = $ordem['massa_linear_max'];
}

if (isset($_POST['massa_linear_min'])) {
    $massa_linear_min =     $_POST['massa_linear_min'];
    } else {
        $massa_linear_min = $ordem['massa_linear_min'];
    }

    if (isset($_POST['tempo_carga'])) {
        $tempo_carga =     $_POST['tempo_carga'];
        } else {
            $tempo_carga = $ordem['tempo_carga'];
        }

        if (isset($_POST['tempo_recolha'])) {
            $tempo_recolha =     $_POST['tempo_recolha'];
            } else {
                $tempo_recolha = $ordem['tempo_recolha'];
            }


if (isset($_POST['velocidade_cn'])) {
$velocidade_cn =     $_POST['velocidade_cn'];
} else {
    $velocidade_cn = $ordem['velocidade_cn'];
}

if (isset($_POST['bobine_recolha_cn'])) {
$bobine_recolha_cn =     $_POST['bobine_recolha_cn'];
} else {
    $bobine_recolha_cn = $ordem['bobine_recolha_cn'];
}

if (isset($_POST['passo_bobinador'])) {
$passo_bobinador =     $_POST['passo_bobinador'];
} else {
    $passo_bobinador = $ordem['passo_bobinador'];
}

if (isset($_POST['cabeca'])) {
$cabeca =     $_POST['cabeca'];
} else {
    $cabeca = $ordem['cabeca'];
}

if (isset($_POST['lubrificacao'])) {
$lubrificacao =     $_POST['lubrificacao'];
} else {
    $lubrificacao = $ordem['lubrificacao'];
}


if (isset($_POST['outros_parametros_cn'])) {
$outros_parametros_cn =     $_POST['outros_parametros_cn'];
} else {
    $outros_parametros_cn = $ordem['outros_parametros_cn'];
}

if (isset($_POST['observacoes_cn'])) {
$observacoes_cn =     $_POST['observacoes_cn'];
} else {
    $observacoes_cn = $ordem['observacoes_cn'];
}





$total_bobines_alimentacao_cn  =  $fios_camada_1+  $fios_camada_2 +  $fios_camada_3 +  $fios_camada_4;

     
        
$tempo_minutos_cn  =    ($metros_pedidos_cn / $velocidade_cn) + $tempo_carga + $tempo_recolha;




//  verificar  condicionalidades do numero de bobines e respectivas máquinas

if($total_bobines_alimentacao_cn > 7 && $maquina_cn == "CN 1 Bema" || 
   $total_bobines_alimentacao_cn > 7 && $destino_cn == "CN 1 Bema" ){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 1 Bema suporta apenas 7 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 61 && $maquina_cn == "CN 5 Liga" || 
    $total_bobines_alimentacao_cn > 61 && $destino_cn == "CN 5 Liga" ){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 5 Liga suporta apenas 61 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 61 && $maquina_cn == "CN 7 Liga" || 
    $total_bobines_alimentacao_cn > 61 && $destino_cn == "CN 7 Liga" ){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 7 Liga suporta apenas 61 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 37 && $maquina_cn == "CN 6" || 
   $total_bobines_alimentacao_cn > 37 && $destino_cn == "CN 6" ){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 6 suporta apenas 37 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 4 Caballé" ||
   $total_bobines_alimentacao_cn > 19 && $destino_cn == "CN 4 Caballé"
 ||$total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 2 Caballé"  || 
   $total_bobines_alimentacao_cn > 19 && $destino_cn == "CN 2 Caballé"
|| $total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 3 Caballé" ||
   $total_bobines_alimentacao_cn > 19 && $destino_cn == "CN 3 Caballé"){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp  Caballé Suporta apenas 19 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 54 && $maquina_cn == "CN 8 Portier" || 
   $total_bobines_alimentacao_cn > 54 &&$destino_cn == "CN 8 Portier"){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 8 Portier suporta apenas 54 Bobines em máquina ou destino';
}

if($total_bobines_alimentacao_cn > 7 && $maquina_cn == "CN 9 Aluminio e Cobre" ||
   $total_bobines_alimentacao_cn > 7 && $destino_cn == "CN 9 Aluminio e Cobre"){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 9 Aluminio e Cobre suporta apenas 7 Bobines em máquina ou destino';
}


if($total_bobines_alimentacao_cn > 91 && $maquina_cn == "CN 14 Flynca" || 
   $total_bobines_alimentacao_cn > 91 && $destino_cn == "CN 14 Flynca"){
$erro = true; 
$mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 14 Flynca suporta apenas 91 Bobines em máquina ou destino';
}






    //guardar na base de dados
    if(!$erro){
        $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
          
            ':id_ordem'                      => $id,
            ':id_colaborador'                => $ordem['id_colaborador'],
            ':produto_cn'                    => $produto_cn,
            ':maquina_cn'                    => $maquina_cn,
            ':destino_cn'                    => $destino_cn,
            ':diametro_fio_cn'               => $diametro_fio_cn,
            ':diametro_cn'                   => $diametro_cn,
            ':diametro_largura'              => $diametro_largura,
            ':diametro_altura'               => $diametro_altura,
            ':metros_pedidos_cn'             => $metros_pedidos_cn,
            ':material_cn'                   => $material_cn,
            ':duro_cn'                       => $duro_cn,
            ':bloqueado'                     => $bloqueado,
            ':fios_camada_1'                 => $fios_camada_1,
            ':paso_min_camada_1'             => $paso_min_camada_1,
            ':paso_max_camada_1'             => $paso_max_camada_1,
            ':diametro_min_camada_1'         => $diametro_min_camada_1,
            ':diametro_max_camada_1'         => $diametro_max_camada_1,
            ':sentido_camada_1'              => $sentido_camada_1,
            ':tensao_camada_1'               => $tensao_camada_1,
            ':fieira_formato_camada_1'       => $fieira_formato_camada_1,
            ':fieira_compacto_camada_1'      => $fieira_compacto_camada_1,
            ':fios_camada_2'                 => $fios_camada_2,
            ':paso_min_camada_2'             => $paso_min_camada_2,
            ':paso_max_camada_2'             => $paso_max_camada_2,
            ':diametro_min_camada_2'         => $diametro_min_camada_2,
            ':diametro_max_camada_2'         => $diametro_max_camada_2,
            ':sentido_camada_2'              => $sentido_camada_2,
            ':tensao_camada_2'               => $tensao_camada_2,
            ':fieira_formato_camada_2'       => $fieira_formato_camada_2,
            ':fieira_compacto_camada_2'      => $fieira_compacto_camada_2,
            ':fios_camada_3'                 => $fios_camada_3,
            ':paso_min_camada_3'             => $paso_min_camada_3,
            ':paso_max_camada_3'             => $paso_max_camada_3,
            ':diametro_min_camada_3'         => $diametro_min_camada_3,
            ':diametro_max_camada_3'         => $diametro_max_camada_3,
            ':sentido_camada_3'              => $sentido_camada_3,
            ':tensao_camada_3'               => $tensao_camada_3,
            ':fieira_formato_camada_3'       => $fieira_formato_camada_3,
            ':fieira_compacto_camada_3'      => $fieira_compacto_camada_3,
            ':fios_camada_4'                 => $fios_camada_4,
            ':paso_min_camada_4'             => $paso_min_camada_4,
            ':paso_max_camada_4'             => $paso_max_camada_4,
            ':diametro_min_camada_4'         => $diametro_min_camada_4,
            ':diametro_max_camada_4'         => $diametro_max_camada_4,
            ':sentido_camada_4'              => $sentido_camada_4,
            ':tensao_camada_4'               => $tensao_camada_4,
            ':fieira_formato_camada_4'       => $fieira_formato_camada_4,
            ':fieira_compacto_camada_4'      => $fieira_compacto_camada_4,
            ':massa_linear_max'              => $massa_linear_max,
            ':massa_linear_min'              => $massa_linear_min,
            ':tempo_carga'                   => $tempo_carga,
            ':tempo_recolha'                 => $tempo_recolha,
            ':velocidade_cn'                 => $velocidade_cn,
            ':bobine_recolha_cn'             => $bobine_recolha_cn,
            ':passo_bobinador'               => $passo_bobinador,
            ':cabeca'                        => $cabeca,
            ':lubrificacao'                  => $lubrificacao,
            ':total_bobines_alimentacao_cn'  => $total_bobines_alimentacao_cn,
            ':tempo_minutos_cn'              => $tempo_minutos_cn,
            ':outros_parametros_cn'          => $outros_parametros_cn,
            ':observacoes_cn'                => $observacoes_cn,
            ':atualizado_em'                 => DATAS::DataHoraAtualBD()
           

        ];

        // print_r($parametros);
        // exit();


         //iserir os dados do novo utilizador na bd
        $gestor->EXE_NON_QUERY('  
        UPDATE soli_cn SET

                        
        id_colaborador                = :id_colaborador,              
        produto_cn                    = :produto_cn,                  
        maquina_cn                    = :maquina_cn,                  
        destino_cn                    = :destino_cn, 
        diametro_fio_cn               = :diametro_fio_cn, 
        diametro_cn                   = :diametro_cn,                   
        diametro_largura              = :diametro_largura,                
        diametro_altura               = :diametro_altura,                
        metros_pedidos_cn             = :metros_pedidos_cn,          
        material_cn                   = :material_cn,                
        duro_cn                       = :duro_cn,                     
        bloqueado                     = :bloqueado,                     
        fios_camada_1                 = :fios_camada_1,                        
        paso_min_camada_1             = :paso_min_camada_1,           
        paso_max_camada_1             = :paso_max_camada_1,           
        diametro_min_camada_1         = :diametro_min_camada_1,      
        diametro_max_camada_1         = :diametro_max_camada_1,       
        sentido_camada_1              = :sentido_camada_1,           
        tensao_camada_1               = :tensao_camada_1,             
        fieira_formato_camada_1       = :fieira_formato_camada_1,     
        fieira_compacto_camada_1      = :fieira_compacto_camada_1,   
        fios_camada_2                 = :fios_camada_2,              
        paso_min_camada_2             = :paso_min_camada_2,          
        paso_max_camada_2             = :paso_max_camada_2,          
        diametro_min_camada_2         = :diametro_min_camada_2,      
        diametro_max_camada_2         = :diametro_max_camada_2,       
        sentido_camada_2              = :sentido_camada_2,            
        tensao_camada_2               = :tensao_camada_2,            
        fieira_formato_camada_2       = :fieira_formato_camada_2,     
        fieira_compacto_camada_2      = :fieira_compacto_camada_2,    
        fios_camada_3                 = :fios_camada_3,               
        paso_min_camada_3             = :paso_min_camada_3,          
        paso_max_camada_3             = :paso_max_camada_3,           
        diametro_min_camada_3         = :diametro_min_camada_3,       
        diametro_max_camada_3         = :diametro_max_camada_3,       
        sentido_camada_3              = :sentido_camada_3,            
        tensao_camada_3               = :tensao_camada_3,            
        fieira_formato_camada_3       = :fieira_formato_camada_3,     
        fieira_compacto_camada_3      = :fieira_compacto_camada_3,    
        fios_camada_4                 = :fios_camada_4,     
        paso_min_camada_4             = :paso_min_camada_4,           
        paso_max_camada_4             = :paso_max_camada_4,           
        diametro_min_camada_4         = :diametro_min_camada_4,       
        diametro_max_camada_4         = :diametro_max_camada_4,       
        sentido_camada_4              = :sentido_camada_4,            
        tensao_camada_4               = :tensao_camada_4,            
        fieira_formato_camada_4       = :fieira_formato_camada_4,     
        fieira_compacto_camada_4      = :fieira_compacto_camada_4,   
        massa_linear_max              = :massa_linear_max,   
        massa_linear_min              = :massa_linear_min,   
        tempo_carga                   = :tempo_carga,                
        tempo_recolha                 = :tempo_recolha,                               
        velocidade_cn                 = :velocidade_cn,               
        bobine_recolha_cn             = :bobine_recolha_cn,           
        passo_bobinador               = :passo_bobinador,             
        cabeca                        = :cabeca,                      
        lubrificacao                  = :lubrificacao,                
        total_bobines_alimentacao_cn  = :total_bobines_alimentacao_cn,
        tempo_minutos_cn              = :tempo_minutos_cn,           
        outros_parametros_cn          = :outros_parametros_cn,        
        observacoes_cn                = :observacoes_cn,              
        atualizado_em                 = :atualizado_em              
                        
               
        WHERE id_ordem = :id_ordem ',$parametros);
        

      // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
      funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_cn. ' de '  .$material_cn. '.', $_SESSION['nome_colaborador']);
      funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_cn. ' de '  .$material_cn. '.', $_SESSION['nome_colaborador']);
              
      $sucesso = true;


      
                    //apresentar um alerta de sucesso
                    echo '<div class="alert alert-success text-center sombra">
                    <i class="fas fa-smile-wink h1"> </i>
                     &nbsp <span class="h4"> Ordem atualizada com sucesso.</span><br>
                     <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mt-2">
                     <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
   
                     <hr>
   
                     <a href="?a=cableadoras_listar"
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
                                 <a href="?a=cableadoras_editar&id=' . $id . '" class="btn btn-primary btn-size-150 shadow">
                                 <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                              </div>
                          
                          </div>        
                      </div>
                  </div> ';
                  }
            

     


   include('webgeral/maquinas/cableadoras/cableadoras_ver.php'); 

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
        EDITAR ORDEM DE FABRICO<br> DO PRODUTO: <span class="text-primary"><?php  echo $ordem['produto_cn'] ?></span>

        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->



        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->

    </h4>

    <div class="row mt-2">


<div class="col-md-6 col-sm-12 col-xs-12 text-left" style="text-decoration:none;">
<a href="?a=cableadoras_listar#tabela" class="text-danger h5   ">
<i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>
</div> 

<div class="col-md-6 col-sm-12 col-xs-12  text-right" style="text-decoration:none;">
<a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>"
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





                                   <form action="#collapseTwo" method="post" name="form_cn" id="form_cn"
                                        style="color:#9900cc" class="h6 text-info font-weight-bold">

                                        <!-- onsubmit="return validarFormCableadoras() -->


                                        <div class="form-group">
                                        <p class="mt-2 h5">Produto</p>
                                            <input type="text" name="text_produto_cn" id="text_produto_cn"
                                                class="form-control sombra" pattern=".{3,50}"
                                                title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                value="<?php echo $ordem['produto_cn'] ?>"
                                                required>
                                        </div>


                                        <div class="row">

                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                <div class="text-center p-3">

                                                    <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_cn">
                                                        <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                </div>





                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_cn">
                                                    <?php //colapse para caixa de abrir e fechar ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">

                                                        <!-- //=================================================================== -->
                                                        <?php
 
  $maquinas_CN = include('inc/cargos.php');

  
  
      $id__cn = 0;

      foreach ($maquinas_CN as $maquina_cn) {
          if (substr($maquina_cn['maquina'], 0, 2) == 'CN') {
              ?>
                                                        <!--interrupção do foreach  -->


                                                        <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                            <label for="check_maquina_cn[<?php echo $id__cn ?>]">


                                                                <input type="radio" name="check_maquina_cn"
                                                                    id="check_maquina_cn[<?php echo $id__cn ?>]" 
                                                                    value="<?php echo $maquina_cn['maquina'] ?>" 
                                                           <?php  if($ordem['maquina_cn'] == $maquina_cn['maquina']){
                                                                     echo 'checked' ;
                                                                }  ?>>

                                                                <span class="permissao-titulo">
                                                                    <?php   echo $maquina_cn['maquina']; ?>

                                                                </span>
                                                            </label>
                                                        </div>
                                                        <?php $id__cn++;
          } //fim de foreach
      }//fim do if substr
      ?>


                                                    </div>
                                                </div>




                                            </div>
                                            <div class="col-md-6 col-sm-12 col-xs-12 ">



                                

                                                <!-- metros pedidos  -->

                                                <div class="form-group ">
                                                <p class="mt-2 h5">Metros pedidos</p>
                                                    <input type="number" name="text_metros_pedidos_cn" id="text_metros_pedidos_cn"
                                                        class="form-control sombra mt-3" pattern=".{1,10}"
                                                        title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                        placeholder="Metros pedidos" step="10" required
                                                        value="<?php echo $ordem['metros_pedidos_cn'];?>">
                                                </div>


                                            </div>
                                        </div>


                                       
                                        <hr style="border:solid 3px blueviolet">



<div class="">
  <p class="font-weight-bold text-success text-center mt-2 h4">
 
  <i class="fas fa-unlink h1"></i><br>
   Diâmetros
  </p>
</div>

<div class="input-group mb-5">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Diâmetro de fio
                </span>
            </div>
            <input type="number" name="diametro_fio_cn" id="diametro_fio_cn"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro fio" step="0.01" min="0" title="Diâmetro de fio da alimentação "
              
                value="<?php echo $ordem['diametro_fio_cn'];?>">

          
        </div>



<p class="text-center">
  <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
      href="#collapseExample_diametro_tr" role="button" aria-expanded="false"
      aria-controls="collapseExample_diametro_tr">
      <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Diâmetro normal &nbsp &nbsp
  </a>
</p>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_diametro_tr">
  <div class="container-fluid">
  

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Diametro     ///////////////////////////////////////////////////////////////// -->




 

    
      <div class="input-group mb-2">
          <div class="input-group-prepend ">
              <span class="input-group-text bg-info text-white h6"> Diâmetro final
              </span>
          </div>
          <input type="number" name="text_diametro_cn" id="text_diametro_cn"
              aria-label="First name" class="form-control sombra"
              placeholder="Diâmetro núcleo final" step="0.01" min="0" title="Diâmetro de núcleo final"
            
              value="<?php echo $ordem['diametro_cn'];?>">

        
      </div>


   

  </div>  
  </div>  
  
             

      


<!-- //////////////////////////////////    fim diametro  //////////////////////////////////////////////////////////////////////////// -->
            


<p class="text-center">
  <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
      href="#collapseExample_diametro_tri_tr" role="button" aria-expanded="false"
      aria-controls="collapseExample_diametro_tri_tr">
      <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Diâmetro Triangular
  </a>
</p>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_diametro_tri_tr">
  <div class="container-fluid">
  

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Diametro     ///////////////////////////////////////////////////////////////// -->




 

    
      <div class="input-group mb-2">
          <div class="input-group-prepend ">
              <span class="input-group-text bg-info text-white h6"> Largura
              </span>
          </div>
          <input type="number" name="diametro_largura" id="diametro_largura"
              aria-label="First name" class="form-control sombra"
              placeholder="largura" step="0.01" min="0" title="Diâmetro triangular largura"
            
              value="<?php echo $ordem['diametro_largura'];?>">
        
      </div>


      <div class="input-group mb-2">
          <div class="input-group-prepend ">
              <span class="input-group-text bg-info text-white h6"> Altura &nbsp 
              </span>
          </div>
          <input type="number" name="diametro_altura" id="diametro_altura"
              aria-label="First name" class="form-control sombra"
              placeholder="altura" step="0.01" min="0" title="Diâmetro triangular Altura"
            
              value="<?php echo $ordem['diametro_altura'];?>">

        
      </div>


   

  </div>  
  </div>  
  
             

      


<!-- //////////////////////////////////    fim diametro  //////////////////////////////////////////////////////////////////////////// -->




           






            
             <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12 ">


                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend sombra">
                                            <?php //  $armazem = ' ';
                                                // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);?>
                                            <label class="input-group-text bg-info text-white " for="text_duro_cn"> &nbsp &nbsp  Duro &nbsp  &nbsp &nbsp
                                                <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                        </div>
                                        <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                        <input type="checkbox" name="text_duro_cn" aria-label="First name"
                                            class="form-control mt-2 " id="text_duro_cn"
                                            style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                                           
                                            <?php if( $ordem['duro_cn'] == 'on') echo 'checked';?>>
                                    </div>

                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend sombra">
                                            <?php //  $armazem = ' ';
                                                // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);?>
                                            <label class="input-group-text bg-info text-white " for="bloqueado">Bloqueado
                                                <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                        </div>
                                        <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                        <input type="checkbox" name="bloqueado" aria-label="First name"
                                            class="form-control mt-2 " id="bloqueado"
                                            style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"

                                           <?php if( $ordem['bloqueado'] == 'on') echo 'checked';?>>
                                    </div>


                    </div>
           
             <div class="col-md-6 col-sm-12 col-xs-12 ">


                                                
                                        <!-- Material -->
                                        <label>Material:</label>
                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                                            name="text_material_cn"  id="text_material_cn"  required>
                                            <option class="h6 text-info font-weight-bold"
                                                value="  <?php echo $ordem['material_cn'];?>"
                                                selected>
                                                <?php echo $ordem['material_cn'];  ?>
                                            </option>
                                            <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
                                            <option class="h6 text-info font-weight-bold" value="cobre">Cobre
                                            </option>
                                            <option class="h6 text-info font-weight-bold" value="liga">Liga
                                            </option>
                                            <option class="h6 text-info font-weight-bold" value="aco">Aço
                                            </option>

                                        </select>



                     </div>
             </div>





             



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->



             



             <hr style="border:solid 3px orange">
           


<div class="text-center">
    <p class="font-weight-bold text-success text-center mt-2 h4">

        <i class="fas fa-bullseye h1 " style="color:blueviolet"></i><br>
       Camadas do Núcleo
    </p>

    <p class="text-center text-danger"><i class="fas fa-hand-point-up h3"></i> &nbsp
  <a  href="#collapseExample_cn" role="button" aria-expanded="false" data-toggle="collapse"
        aria-controls="collapseExample_cn"> Clique para atualizar dados das camadas </a></p>

    </div>

    <div class="text-center">
<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6 text-center" data-toggle="collapse"
        href="#collapseExample_cn" role="button" aria-expanded="false"
        aria-controls="collapseExample_cn">
        <i class="fas fa-plus h3"></i>  Atualizar Parâmetros
    </a>
</p>

</div>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_cn">
    <div class="container-fluid">
    

        <hr style="border:solid 2px orange">

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////    Camada 1      ///////////////////////////////////////////////////////////////// -->

    <div class="row font-weight-bold text-success mt-2 h4">

    <div class="col text-center">
         Camada 1
       </div>
    </div>
     
        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Nº de fios
                </span>
            </div>
            <input type="number" name="fios_camada_1" id="fios_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Nº fios" step="1" min="0"
                value="<?php  echo $ordem['fios_camada_1']; ?>">

          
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
                <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                </span>
            </div>
            <input type="number" name="paso_min_camada_1" id="paso_min_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="1" min="0"
                value="<?php echo $ordem['paso_min_camada_1'];?>">

                <input type="number" name="paso_max_camada_1" id="paso_max_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="1" min="0"
                value="<?php echo $ordem['paso_max_camada_1'];?>">

          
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


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada 
                </span>
            </div>
            <input type="number" name="diametro_min_camada_1" id="diametro_min_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="0.01" min="0"
                value="<?php echo $ordem['diametro_min_camada_1']; ?>">

                <input type="number" name="diametro_max_camada_1" id="diametro_max_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="0.01" min="0"
                value="<?php echo $ordem['diametro_max_camada_1']; ?>">

          
        </div>




        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                </span>
            </div>
                                                     

  <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
    name="sentido_camada_1"  id="sentido_camada_1" aria-label="First name" class="form-control">
    <option class="h6 text-info font-weight-bold"
        value="<?php echo $ordem['sentido_camada_1']; ?>"
        selected>
        <?php echo $ordem['sentido_camada_1']; ?>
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
            <input type="number" name="tensao_camada_1" id="tensao_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                value="<?php echo $ordem['tensao_camada_1']; ?>">

          
        </div>



        <div class="row">
        <div class="col text-center ml-2">
                
            </div>
            <div class="col text-center ">
            Teórico
            </div>
            <div class="col text-right ">
                COMP.
            </div>
        </div>


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Fieiras &nbsp
                </span>
            </div>
            <input type="number" name="fieira_formato_camada_1" id="fieira_formato_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Formatação" step="0.01" min="0" title="Fieira teórico"
                value="<?php echo $ordem['fieira_formato_camada_1']; ?>">

                <input type="number" name="fieira_compacto_camada_1" id="fieira_compacto_camada_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                value="<?php echo $ordem['fieira_compacto_camada_1']; ?>">

          
        </div>

               
  
        


<!-- //////////////////////////////////    fim camada 1  //////////////////////////////////////////////////////////////////////////// -->


      



<hr style="border:solid 2px orange">

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////    Camada 2      ///////////////////////////////////////////////////////////////// -->

    <div class="row font-weight-bold text-success mt-2 h4">

    <div class="col text-center">
         Camada 2
       </div>
    </div>
     
        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Nº de fios
                </span>
            </div>
            <input type="number" name="fios_camada_2" id="fios_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Nº fios" step="1" min="0"
                value="<?php echo $ordem['fios_camada_2']; ?>">

          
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
                <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                </span>
            </div>
            <input type="number" name="paso_min_camada_2" id="paso_min_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="1" min="0"
                value="<?php echo $ordem['paso_min_camada_2']; ?>">

                <input type="number" name="paso_max_camada_2" id="paso_max_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="1" min="0"
                value="<?php echo $ordem['paso_max_camada_2']; ?>">

          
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


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                </span>
            </div>
            <input type="number" name="diametro_min_camada_2" id="diametro_min_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="0.01" min="0"
                value="<?php echo $ordem['diametro_min_camada_2']; ?>">

                <input type="number" name="diametro_max_camada_2" id="diametro_max_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="0.01" min="0"
                value="<?php echo $ordem['diametro_max_camada_2']; ?>">

          
        </div>




        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                </span>
            </div>
                                                     

  <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
    name="sentido_camada_2"  id="sentido_camada_2" aria-label="First name" class="form-control">
    <option class="h6 text-info font-weight-bold"
    value="<?php echo $ordem['sentido_camada_2']; ?>"
        selected>
        <?php echo $ordem['sentido_camada_2']; ?>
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
            <input type="number" name="tensao_camada_2" id="tensao_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                value="<?php echo $ordem['tensao_camada_2']; ?>">

          
        </div>



        <div class="row">
        <div class="col text-center ml-2">
                
            </div>
            <div class="col text-center ">
            Teórico
            </div>
            <div class="col text-right ">
                COMP.
            </div>
        </div>


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Fieiras &nbsp
                </span>
            </div>
            <input type="number" name="fieira_formato_camada_2" id="fieira_formato_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Formatação" step="0.01" min="0" title="Fieira teórico"
                value="<?php echo $ordem['fieira_formato_camada_2']; ?>">

                <input type="number" name="fieira_compacto_camada_2" id="fieira_compacto_camada_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                value="<?php echo $ordem['fieira_compacto_camada_2']; ?>">

          
        </div>

               
        <hr style="border:solid 2px orange">
        


<!-- /////////////////////////////////////////          fim camada 2 ////////////////////////////////////////////////////////////////// -->




<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////    Camada 3      ///////////////////////////////////////////////////////////////// -->

    <div class="row font-weight-bold text-success mt-2 h4">

    <div class="col text-center">
         Camada 3
       </div>
    </div>
     
        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Nº de fios
                </span>
            </div>
            <input type="number" name="fios_camada_3" id="fios_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Nº fios" step="1" min="0"
                value="<?php echo $ordem['fios_camada_3']; ?>">

          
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
                <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                </span>
            </div>
            <input type="number" name="paso_min_camada_3" id="paso_min_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="1" min="0"
                value="<?php echo $ordem['paso_min_camada_3']; ?>">

                <input type="number" name="paso_max_camada_3" id="paso_max_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="1" min="0"
                value="<?php echo $ordem['paso_max_camada_3']; ?>">

          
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


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                </span>
            </div>
            <input type="number" name="diametro_min_camada_3" id="diametro_min_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="0.01" min="0"
                value="<?php echo $ordem['diametro_min_camada_3']; ?>">

                <input type="number" name="diametro_max_camada_3" id="diametro_max_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="0.01" min="0"
                value="<?php echo $ordem['diametro_max_camada_3']; ?>">

          
        </div>




        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                </span>
            </div>
                                                     

  <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
    name="sentido_camada_3"  id="sentido_camada_3" aria-label="First name" class="form-control">
    <option class="h6 text-info font-weight-bold"
    value="<?php echo $ordem['sentido_camada_3']; ?>"
        selected>
        <?php echo $ordem['sentido_camada_3']; ?>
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
            <input type="number" name="tensao_camada_3" id="tensao_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                value="<?php echo $ordem['tensao_camada_3']; ?>">

          
        </div>



        <div class="row">
        <div class="col text-center ml-2">
                
            </div>
            <div class="col text-center ">
            Teóric0
            </div>
            <div class="col text-right ">
                COMP.
            </div>
        </div>


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Fieiras &nbsp
                </span>
            </div>
            <input type="number" name="fieira_formato_camada_3" id="fieira_formato_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Formatação" step="0.01" min="0" title="Fieira teórico"
                value="<?php echo $ordem['fieira_formato_camada_3']; ?>">

                <input type="number" name="fieira_compacto_camada_3" id="fieira_compacto_camada_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                value="<?php echo $ordem['fieira_compacto_camada_3']; ?>">

          
        </div>

               
        <hr style="border:solid 2px orange">
        


<!-- /////////////////////////////////////////          fim camada 3 ////////////////////////////////////////////////////////////////// -->




<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////    Camada 4     ///////////////////////////////////////////////////////////////// -->

    <div class="row font-weight-bold text-success mt-2 h4">

    <div class="col text-center">
         Camada 4
       </div>
    </div>
     
        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6">Nº de fios
                </span>
            </div>
            <input type="number" name="fios_camada_4" id="fios_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="Nº fios" step="1" min="0"
                onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                value="<?php echo $ordem['fios_camada_4']; ?>">

          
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
                <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                </span>
            </div>
            <input type="number" name="paso_min_camada_4" id="paso_min_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="1" min="0"
                value="<?php echo $ordem['paso_min_camada_4']; ?>">

                <input type="number" name="paso_max_camada_4" id="paso_max_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="1" min="0"
                value="<?php echo $ordem['paso_max_camada_4']; ?>">

          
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


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                </span>
            </div>
            <input type="number" name="diametro_min_camada_4" id="diametro_min_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="MIN" step="0.01" min="0"
                value="<?php echo $ordem['diametro_min_camada_4']; ?>">

                <input type="number" name="diametro_max_camada_4" id="diametro_max_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="MAX" step="0.01" min="0"
                value="<?php echo $ordem['diametro_max_camada_4']; ?>">

          
        </div>




        <div class="input-group mb-2">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                </span>
            </div>
                                                     

  <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
    name="sentido_camada_4"  id="sentido_camada_4" aria-label="First name" class="form-control">
    <option class="h6 text-info font-weight-bold"
    value="<?php echo $ordem['diametro_max_camada_4']; ?>"
        selected>
        <?php echo $ordem['diametro_max_camada_4']; ?>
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
            <input type="number" name="tensao_camada_4" id="tensao_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                value="<?php echo $ordem['tensao_camada_4']; ?>">

          
        </div>



        <div class="row">
        <div class="col text-center ml-2">
                
            </div>
            <div class="col text-center ">
            Teórico
            </div>
            <div class="col text-right ">
                COMP.
            </div>
        </div>


        <div class="input-group mb-4">
            <div class="input-group-prepend size-input-proprend">
                <span class="input-group-text bg-info text-white h6"> &nbsp Fieiras &nbsp
                </span>
            </div>
            <input type="number" name="fieira_formato_camada_4" id="fieira_formato_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="Formatação" step="0.01" min="0" title="Fieira teórico"
                value="<?php echo $ordem['fieira_formato_camada_4']; ?>">

                <input type="number" name="fieira_compacto_camada_4" id="fieira_compacto_camada_4"
                aria-label="First name" class="form-control sombra"
                placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                value="<?php echo $ordem['fieira_compacto_camada_4']; ?>">

          
        </div>

               
        <hr style="border:solid 4px orange">
        


<!-- /////////////////////////////////////////          fim camada 4  ////////////////////////////////////////////////////////////////// -->







<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
    </div>
</div>





<hr style="border:solid 2px orange">


<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


<div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                         <i class="fas fa-weight h6"></i> &nbsp  Massa linear   <br> máximo
                         </span>
                     </div>
                     <input type="number" name="massa_linear_max" id="massa_linear_max" title="Massa linear máximo"
                         aria-label="Last name" class="form-control" placeholder="0" min="0"
                         step="0.01" 
                         value="<?php echo $ordem['massa_linear_max']; ?>">
                 </div>


                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                         <i class="fas fa-weight h6"></i></i> &nbsp  Massa linear   <br> mínimo
                         </span>
                     </div>
                     <input type="number" name="massa_linear_min" id="massa_linear_min" title="Massa linear mínimo"
                         aria-label="Last name" class="form-control" placeholder="0" min="0"
                         step="0.01" 
                         value="<?php echo $ordem['massa_linear_min']; ?>">
                 </div>


                  <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                         <i class="fas fa-hourglass-start h6"></i> &nbsp Tempo carga   <br> em minutos
                         </span>
                     </div>
                     <input type="number" name="tempo_carga" id="tempo_carga" title="tempo estimado da demora de carga em minutos"
                         aria-label="Last name" class="form-control" placeholder="" min="0"
                         step="1" required
                         value="<?php echo $ordem['tempo_carga']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                         <i class="fas fa-hourglass-start h6"></i> Tempo recolha <br> em minutos
                         </span>
                     </div>
                     <input type="number" name="tempo_recolha" id="tempo_recolha" title="tempo estimado da demora de bobine de recolha em minutos"
                         aria-label="Last name" class="form-control" placeholder="" min="0"
                         step="1" required
                         value="<?php echo intval($tempo_recolha_temporario) ?>">
                 </div>

                

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                           
                             <i class="fas fa-tachometer-alt h5"></i>&nbsp
                             Velocidade<br>M/Minuto
                         </span>
                     </div><br>
                     <input type="number" name="velocidade_cn" id="velocidade_cn" title="Velocidade média metros por minuto"
                         aria-label="Last name" class="form-control" placeholder="0.00" min="0" 
                         step="0.01" required 
                         value="<?php echo $ordem['velocidade_cn']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                           
                             <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                             Bobine &nbsp &nbsp &nbsp<br>recolha &nbsp &nbsp
                         </span>
                     </div><br>
                     <input type="text" name="bobine_recolha_cn" id="bobine_recolha_cn" title="Bobine de recolha"
                         aria-label="Last name" class="form-control" placeholder="" 
                         required 
                         value="<?php echo $ordem['bobine_recolha_cn']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                            
                             <i class="fas fa-history h5"></i> &nbsp
                             Passo &nbsp <br> bobinador &nbsp
                         </span>
                     </div><br>
                     <input type="number" name="passo_bobinador" id="passo_bobinador" title="Passo do bobinador"
                         aria-label="Last name" class="form-control" placeholder="0" min="0" 
                          
                         value="<?php echo $ordem['passo_bobinador']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                           
                             <i class="fab fa-centos h5"></i> 
                             Caixa &nbsp <br>velocidades  &nbsp &nbsp
                         </span>
                     </div><br>
                     <input type="text" name="cabeca" id="cabeca"
                         aria-label="Last name" class="form-control" placeholder="Caixa velocidades" title="Velocidade usada na caixa"
                          
                         value="<?php echo $ordem['cabeca']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                           
                             <i class="fas fa-oil-can h5"></i> 
                            Lubrificação &nbsp &nbsp &nbsp
                         </span>
                     </div><br>
                     <input type="text" name="lubrificacao" id="lubrificacao"
                         aria-label="Last name" class="form-control" placeholder="Lubrificação" title="Tipo de Lubrificação a usar"
                          
                         value="<?php echo $ordem['lubrificacao']; ?>">
                 </div>


        
                 <hr style="border:solid 2px orange">

            <!-- ///////////////////////////////////////////////////////////////////////////// -->
            <!-- /////////////////////   Destino/////////////////////////////// -->



            <div class="">
           <div class="text-center p-3">
               <button type="button" class="btn btn-primary btn-size-170 sombra"
                   data-toggle="collapse" data-target="#caixa_permissoes_destino_cn">
                   <i class="fas fa-plane-departure h2"></i> &nbsp 
                   <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
           </div>
           <!-- //--------------------------------------------------------------------------------------------- -->
           <!-- caixa de catedorias -->
           <div class="collapse " id="caixa_permissoes_destino_cn">
               <?php //colapse para caixa de abrir e fechar ?>
               <div class="card p-3 caixa_permissoes"
                   style="background-color:#ff00ff">
                   <!-- //=================================================================== -->
                   <?php
 
  $destinos_cn = include('inc/cargos.php');

  
  
      $id_destino_cn = 0;

      foreach ($destinos_cn as $destino_cn) {
          if (substr($destino_cn['maquina'], 0, 2) == 'CN'
           || substr($destino_cn['maquina'], 0, 2) == 'CI'
           || substr($destino_cn['maquina'], 0, 2) == 'LE' 
           || substr($destino_cn['maquina'], 0, 2) == 'LT'
           || substr($destino_cn['maquina'], 0, 2) == 'LA'
           || substr($destino_cn['maquina'], 0, 2) == 'CV'
           || substr($destino_cn['maquina'], 0, 2) == 'OU' ) {
              ?>
                                                        <!--interrupção do foreach  -->


                   <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                       <label for="check_destino_cn[<?php echo $id_destino_cn ?>]">
                           <input type="radio" name="check_destino_cn" title="Selecione o destino do núcleo"
                               id="check_destino_cn[<?php echo $id_destino_cn ?>]" 
                               value="<?php echo $destino_cn['maquina']; ?>"
                               <?php if( $ordem['destino_cn'] == $destino_cn['maquina']){
                               echo 'checked' ; }?>>
                           <span class="permissao-titulo">
                               <?php   echo $destino_cn['maquina']; ?>
                           </span>
                       </label>
                   </div>
                   <?php $id_destino_cn++;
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
            <label class="h5">Outros parâmetros:</label>
            <textarea name="outros_parametros_cn" class="form-control sombra" rows="7" cols="50"
              ><?php if($dados_ordem[0]['outros_parametros_cn']) echo ltrim($dados_ordem[0]['outros_parametros_cn']) ;?></textarea>
        </div>
        <!-- Observaçãoes -->
        <div class="form-group">
            <label class="h5">Observações:</label>
            <textarea name="observacoes_cn" class="form-control sombra" rows="7" cols="50"
               ><?php if($dados_ordem[0]['observacoes_cn']) echo ltrim($dados_ordem[0]['observacoes_cn']) ;?></textarea>
        </div>
        <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
        <hr>
        <div class="text-center">
        <a href="?a=cableadoras_listar" class="btn btn-danger btn-size-250 ml-3 bg-danger m-2 button_anime">
                            <i class="fa fa-window-close h1"></i> &nbsp Cancelar</a>
            <button class="btn btn-success btn-size-250 ml-3 button_anime m-2" onclick="return validarFormAdicionar_CN()">
                <i class="fas fa-check h1"></i> &nbsp Atualizar</button>
        </div>

        <!-- onclick="return validarFormAdicionar_CN()" -->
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