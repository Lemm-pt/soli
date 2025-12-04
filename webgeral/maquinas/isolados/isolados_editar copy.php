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
        funcoes::Permissao(7) ||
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
                      SELECT * FROM soli_le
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
  $dados_ordem = $gestor->EXE_QUERY('SELECT * FROM soli_le
                           WHERE id_ordem = :id_ordem', $parametros);
             
 //verifica se existem dados do produto  
 if(count($dados_ordem) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
     $erro = true;
     $mensagem = ' <br> Não foram encontrados produtos com estes parâmetros.';
 }          
}
   

$ordem = $dados_ordem[0];




  if($_SERVER['REQUEST_METHOD'] == 'POST'){

 


  
    $produto_le = '';

    if (isset($_POST['text_produto_le'])) {
        $produto_le = $_POST['text_produto_le'];
     }else{
        $produto_le = $ordem['produto_le'];
     }

    $maquina_le  = '';

    if (isset($_POST['check_maquina_le'])) {
        $maquina_le =     $_POST['check_maquina_le'];
    }else{
        $maquina_le = $ordem['maquina_le'];
    }

    $destino_le = '';

    if (isset($_POST['check_destino_le'])) {
        $destino_le =     $_POST['check_destino_le'];
    }else{
        $destino_le = $ordem['destino_le'];
    }



    $metros_pedidos_le = 0;
    if (isset($_POST['text_metros_pedidos_le'])) {
        $metros_pedidos_le =     $_POST['text_metros_pedidos_le'];
      }else{
        $metros_pedidos_le = $ordem['metros_pedidos_le'];
      }


      if (isset($_POST['arrastador_entrada'])) {
        $arrastador_entrada =     $_POST['arrastador_entrada'];
    } else {
        $arrastador_entrada = $ordem['arrastador_entrada'];
    }

    if (isset($_POST['arrastador_saida'])) {
        $arrastador_saida =     $_POST['arrastador_saida'];
    } else {
        $arrastador_saida = $ordem['arrastador_saida'];
    }

    if (isset($_POST['diametro_bainha'])) {
        $diametro_bainha =     $_POST['diametro_bainha'];
    } else {
        $diametro_bainha = $ordem['diametro_bainha'];
    }



    if (isset($_POST['diametro_isolamento'])) {
        $diametro_isolamento =     $_POST['diametro_isolamento'];
    } else {
        $diametro_isolamento = $ordem['diametro_isolamento'];
    }

    if (isset($_POST['diametro_cone'])) {
        $diametro_cone =     $_POST['diametro_cone'];
    } else {
        $diametro_cone = $ordem['diametro_cone'];
    }

    if (isset($_POST['diametro_fieira_a'])) {
        $diametro_fieira_a =     $_POST['diametro_fieira_a'];
    } else {
        $diametro_fieira_a = $ordem['diametro_fieira_a'];
    }



    if (isset($_POST['diametro_fieira_b'])) {
        $diametro_fieira_b =     $_POST['diametro_fieira_b'];
    } else {
        $diametro_fieira_b = $ordem['diametro_fieira_b'];
    }



    ///////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
                //  extrusora principal


    if (isset($_POST['ext_principal_material'])) {
        $ext_principal_material =     $_POST['ext_principal_material'];
    } else {
        $ext_principal_material = $ordem['ext_principal_material'];
    }

    if (isset($_POST['temperatura_adaptador'])) {
        $temperatura_adaptador =     $_POST['temperatura_adaptador'];
    } else {
        $temperatura_adaptador = $ordem['temperatura_adaptador'];
    }

    if (isset($_POST['temperatura_fuso'])) {
        $temperatura_fuso =     $_POST['temperatura_fuso'];
    } else {
        $temperatura_fuso = $ordem['temperatura_fuso'];
    }

    if (isset($_POST['temperatura_zona_1'])) {
        $temperatura_zona_1 =     $_POST['temperatura_zona_1'];
    } else {
        $temperatura_zona_1 = $ordem['temperatura_zona_1'];
    }

    if (isset($_POST['temperatura_zona_2'])) {
        $temperatura_zona_2 =     $_POST['temperatura_zona_2'];
    } else {
        $temperatura_zona_2 = $ordem['temperatura_zona_2'];
    }

    if (isset($_POST['temperatura_zona_3'])) {
        $temperatura_zona_3 =     $_POST['temperatura_zona_3'];
    } else {
        $temperatura_zona_3 = $ordem['temperatura_zona_3'];
    }

    if (isset($_POST['temperatura_zona_4'])) {
        $temperatura_zona_4 =     $_POST['temperatura_zona_4'];
    } else {
        $temperatura_zona_4 = $ordem['temperatura_zona_4'];
    }

    if (isset($_POST['temperatura_zona_5'])) {
        $temperatura_zona_5 =     $_POST['temperatura_zona_5'];
    } else {
        $temperatura_zona_5 = $ordem['temperatura_zona_5'];
    }


    if (isset($_POST['temperatura_grampo_principal'])) {
        $temperatura_grampo_principal =     $_POST['temperatura_grampo_principal'];
    } else {
        $temperatura_grampo_principal = $ordem['temperatura_grampo_principal'];
    }

    if (isset($_POST['temperatura_colar_principal'])) {
        $temperatura_colar_principal =     $_POST['temperatura_colar_principal'];
    } else {
        $temperatura_colar_principal = $ordem['temperatura_colar_principal'];
    }

    if (isset($_POST['temperatura_cabeca_principal'])) {
        $temperatura_cabeca_principal =     $_POST['temperatura_cabeca_principal'];
    } else {
        $temperatura_cabeca_principal = $ordem['temperatura_cabeca_principal'];
    }

    if (isset($_POST['temperatura_matriz_principal'])) {
        $temperatura_matriz_principal =     $_POST['temperatura_matriz_principal'];
    } else {
        $temperatura_matriz_principal = $ordem['temperatura_matriz_principal'];
    }


    ///////////     fin   extrusora principal    //////////////////





            ///////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
                //  extrusora auxiliar 1


    if (isset($_POST['ext_auxiliar_1_material'])) {
        $ext_auxiliar_1_material =     $_POST['ext_auxiliar_1_material'];
    } else {
        $ext_auxiliar_1_material = $ordem['ext_auxiliar_1_material'];
    }

    if (isset($_POST['temperatura_adaptador_aux_1'])) {
        $temperatura_adaptador_aux_1 =     $_POST['temperatura_adaptador_aux_1'];
    } else {
        $temperatura_adaptador_aux_1 = $ordem['temperatura_adaptador_aux_1'];
    }

    if (isset($_POST['temperatura_fuso_aux_1'])) {
        $temperatura_fuso_aux_1 =     $_POST['temperatura_fuso_aux_1'];
    } else {
        $temperatura_fuso_aux_1 = $ordem['temperatura_fuso_aux_1'];
    }

    if (isset($_POST['temperatura_zona_1_aux_1'])) {
        $temperatura_zona_1_aux_1 =     $_POST['temperatura_zona_1_aux_1'];
    } else {
        $temperatura_zona_1_aux_1 = $ordem['temperatura_zona_1_aux_1'];
    }

    if (isset($_POST['temperatura_zona_2_aux_1'])) {
        $temperatura_zona_2_aux_1 =     $_POST['temperatura_zona_2_aux_1'];
    } else {
        $temperatura_zona_2_aux_1 = $ordem['temperatura_zona_2_aux_1'];
    }

    if (isset($_POST['temperatura_zona_3_aux_1'])) {
        $temperatura_zona_3_aux_1 =     $_POST['temperatura_zona_3_aux_1'];
    } else {
        $temperatura_zona_3_aux_1 = $ordem['temperatura_zona_3_aux_1'];
    }

    if (isset($_POST['temperatura_zona_4_aux_1'])) {
        $temperatura_zona_4_aux_1 =     $_POST['temperatura_zona_4_aux_1'];
    } else {
        $temperatura_zona_4_aux_1 = $ordem['temperatura_zona_4_aux_1'];    }

    if (isset($_POST['temperatura_zona_5_aux_1'])) {
        $temperatura_zona_5_aux_1 =     $_POST['temperatura_zona_5_aux_1'];
    } else {
        $temperatura_zona_5_aux_1 = $ordem['temperatura_zona_5_aux_1'];    }


    if (isset($_POST['temperatura_grampo_aux_1'])) {
        $temperatura_grampo_aux_1 =     $_POST['temperatura_grampo_aux_1'];
    } else {
        $temperatura_grampo_aux_1 = $ordem['temperatura_grampo_aux_1'];
    }

    if (isset($_POST['temperatura_colar_aux_1'])) {
        $temperatura_colar_aux_1 =     $_POST['temperatura_colar_aux_1'];
    } else {
        $temperatura_colar_aux_1 = $ordem['temperatura_colar_aux_1'];
    }

    if (isset($_POST['temperatura_cabeca_aux_1'])) {
        $temperatura_cabeca_aux_1 =     $_POST['temperatura_cabeca_aux_1'];
    } else {
        $temperatura_cabeca_aux_1 = $ordem['temperatura_cabeca_aux_1'];
    }

    if (isset($_POST['temperatura_matriz_aux_1'])) {
        $temperatura_matriz_aux_1 =     $_POST['temperatura_matriz_aux_1'];
    } else {
        $temperatura_matriz_aux_1 = $ordem['temperatura_matriz_aux_1'];
    }


    ///////////     fin   extrusora auxiliar 1    ///////////////





///////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////////////////////////////
                //  extrusora auxiliar 2


                if (isset($_POST['material_aux_2'])) {
                  $material_aux_2 =     $_POST['material_aux_2'];
              } else {
                $material_aux_2 = $ordem['material_aux_2'];
              }

              if (isset($_POST['temperatura_adaptador_aux_2'])) {
                  $temperatura_adaptador_aux_2 =     $_POST['temperatura_adaptador_aux_2'];
              } else {
                $temperatura_adaptador_aux_2 = $ordem['temperatura_adaptador_aux_2'];
              }

              if (isset($_POST['temperatura_fuso_aux_2'])) {
                  $temperatura_fuso_aux_2 =     $_POST['temperatura_fuso_aux_2'];
              } else {
                $temperatura_fuso_aux_2 = $ordem['temperatura_fuso_aux_2'];
              }

              if (isset($_POST['temperatura_zona_1_aux_2'])) {
                  $temperatura_zona_1_aux_2 =     $_POST['temperatura_zona_1_aux_2'];
              } else {
                $temperatura_zona_1_aux_2 = $ordem['temperatura_zona_1_aux_2'];
              }

              if (isset($_POST['temperatura_zona_2_aux_2'])) {
                  $temperatura_zona_2_aux_2 =     $_POST['temperatura_zona_2_aux_2'];
              } else {
                $temperatura_zona_2_aux_2 = $ordem['temperatura_zona_2_aux_2'];
              }

              if (isset($_POST['temperatura_zona_3_aux_2'])) {
                  $temperatura_zona_3_aux_2 =     $_POST['temperatura_zona_3_aux_2'];
              } else {
                $temperatura_zona_3_aux_2 = $ordem['temperatura_zona_3_aux_2'];
              }

              if (isset($_POST['temperatura_zona_4_aux_2'])) {
                  $temperatura_zona_4_aux_2 =     $_POST['temperatura_zona_4_aux_2'];
              } else {
                $temperatura_zona_4_aux_2 = $ordem['temperatura_zona_4_aux_2'];
              }

              if (isset($_POST['temperatura_zona_5_aux_2'])) {
                  $temperatura_zona_5_aux_2 =     $_POST['temperatura_zona_5_aux_2'];
              } else {
                $temperatura_zona_5_aux_2 = $ordem['temperatura_zona_5_aux_2'];
              }
       

              if (isset($_POST['temperatura_grampo_aux_2'])) {
                  $temperatura_grampo_aux_2 =     $_POST['temperatura_grampo_aux_2'];
              } else {
                $temperatura_grampo_aux_2 = $ordem['temperatura_grampo_aux_2'];
              }

              if (isset($_POST['temperatura_colar_aux_2'])) {
                  $temperatura_colar_aux_2 =     $_POST['temperatura_colar_aux_2'];
              } else {
                $temperatura_colar_aux_2 = $ordem['temperatura_colar_aux_2'];
              }

              if (isset($_POST['temperatura_cabeca_aux_2'])) {
                  $temperatura_cabeca_aux_2 =     $_POST['temperatura_cabeca_aux_2'];
              } else {
                $temperatura_cabeca_aux_2 = $ordem['temperatura_cabeca_aux_2'];
              }

              if (isset($_POST['temperatura_matriz_aux_2'])) {
                  $temperatura_matriz_aux_2 =     $_POST['temperatura_matriz_aux_2'];
              } else {
                $temperatura_matriz_aux_2 = $ordem['temperatura_matriz_aux_2'];
              }


              ///////////     fin   extrusora auxiliar 2   ///////////////




///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////


if (isset($_POST['tensao_acumulador'])) {
$tensao_acumulador =     $_POST['tensao_acumulador'];
} else {
    $tensao_acumulador = $ordem['tensao_acumulador'];
}


if (isset($_POST['tensao_arrastador_entrada'])) {
$tensao_arrastador_entrada =     $_POST['tensao_arrastador_entrada'];
} else {
    $tensao_arrastador_entrada = $ordem['tensao_arrastador_entrada'];
}

if (isset($_POST['tensao_arrastador_saida'])) {
$tensao_arrastador_saida =     $_POST['tensao_arrastador_saida'];
} else {
    $tensao_arrastador_saida = $ordem['tensao_arrastador_saida'];
}

if (isset($_POST['tensao_arrastador_outro'])) {
$tensao_arrastador_outro =     $_POST['tensao_arrastador_outro'];
} else {
    $tensao_arrastador_outro = $ordem['tensao_arrastador_outro'];
}

///////7      bobinador 1

if (isset($_POST['bobinador_1_caixa'])) {
$bobinador_1_caixa =     $_POST['bobinador_1_caixa'];
} else {
    $temperatura_matriz_aux_2 = $ordem['temperatura_matriz_aux_2'];
}

if (isset($_POST['passo_bobinador_1'])) {
$passo_bobinador_1 =     $_POST['passo_bobinador_1'];
} else {
    $bobinador_1_caixa = $ordem['bobinador_1_caixa'];
}

if (isset($_POST['tensao_bobinador_1'])) {
$tensao_bobinador_1 =     $_POST['tensao_bobinador_1'];
} else {
    $tensao_bobinador_1 = $ordem['tensao_bobinador_1'];
}

///////////////////////////////////////////////////////////////////////



///////7      bobinador 2

if (isset($_POST['bobinador_2_caixa'])) {
$bobinador_2_caixa =     $_POST['bobinador_2_caixa'];
} else {
    $bobinador_2_caixa = $ordem['bobinador_2_caixa'];
}

if (isset($_POST['passo_bobinador_2'])) {
$passo_bobinador_2 =     $_POST['passo_bobinador_2'];
} else {
    $passo_bobinador_2 = $ordem['passo_bobinador_2'];
}

if (isset($_POST['tensao_bobinador_2'])) {
$tensao_bobinador_2 =     $_POST['tensao_bobinador_2'];
} else {
    $tensao_bobinador_2 = $ordem['tensao_bobinador_2'];
}

///////////////////////////////////////////////////////////////////////



///////7      bobinador 3

if (isset($_POST['bobinador_3_caixa'])) {
$bobinador_3_caixa =     $_POST['bobinador_3_caixa'];
} else {
    $bobinador_3_caixa = $ordem['bobinador_3_caixa'];
}

if (isset($_POST['passo_bobinador_3'])) {
$passo_bobinador_3 =     $_POST['passo_bobinador_3'];
} else {
    $passo_bobinador_3 = $ordem['passo_bobinador_3'];
}

if (isset($_POST['tensao_bobinador_3'])) {
$tensao_bobinador_3 =     $_POST['tensao_bobinador_3'];
} else {
    $passo_bobinador_3 = $ordem['passo_bobinador_3'];
}

///////////////////////////////////////////////////////////////////////



if (isset($_POST['tempo_carga_le'])) {
$tempo_carga_le =     $_POST['tempo_carga_le'];
} else {
    $tempo_carga_le = $ordem['tempo_carga_le'];
}

if (isset($_POST['velocidade_le'])) {
$velocidade_le =     $_POST['velocidade_le'];
} else {
    $velocidade_le = $ordem['velocidade_le'];
}

if (isset($_POST['bobine_alimentacao_le'])) {
$bobine_alimentacao_le =     $_POST['bobine_alimentacao_le'];
} else {
    $bobine_alimentacao_le = $ordem['bobine_alimentacao_le'];
}

if (isset($_POST['bobine_recolha_le'])) {
$bobine_recolha_le =     $_POST['bobine_recolha_le'];
} else {
    $bobine_recolha_le = $ordem['bobine_recolha_le'];
}


if (isset($_POST['outros_parametros_le'])) {
$outros_parametros_le =     $_POST['outros_parametros_le'];
} else {
    $outros_parametros_le = $ordem['outros_parametros_le'];
}

if (isset($_POST['observacoes_le'])) {
$observacoes_le =     $_POST['observacoes_le'];
} else {
    $observacoes_le = $ordem['observacoes_le'];
}

 
    
$tempo_minutos_le  =    ($metros_pedidos_le / $velocidade_le) + $tempo_carga_;






    //guardar na base de dados
    if(!$erro){
        $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento

            ':id_ordem'                      => $id,
            ':id_colaborador'                => $ordem['id_colaborador'],
            ':produto_le'                    => $produto_le,
                       
            ':maquina_le'                    => $maquina_le,
                       
            ':destino_le'                    => $destino_le,
                       
            ':metros_pedidos_le'             => $metros_pedidos_le,
                
            ':arrastador_entrada'            => $arrastador_entrada,
               
            ':arrastador_saida'              => $arrastador_saida,
                 
            ':diametro_bainha'               => $diametro_bainha,
                  
            ':diametro_isolamento'           => $diametro_isolamento,
              
            ':diametro_cone'                 => $diametro_cone,
                    
            ':diametro_fieira_a'             => $diametro_fieira_a,
                
            ':diametro_fieira_b'             => $diametro_fieira_b,
                
            ':ext_principal_material'        => $ext_principal_material,
           
            ':temperatura_adaptador'         => $temperatura_adaptador,
            
            ':temperatura_fuso'              => $temperatura_fuso,
                 
            ':temperatura_zona_1'            => $temperatura_zona_1,
               
            ':temperatura_zona_2'            => $temperatura_zona_2,
               
            ':temperatura_zona_3'            => $temperatura_zona_3,
               
            ':temperatura_zona_4'            => $temperatura_zona_4,
               
            ':temperatura_zona_5'            => $temperatura_zona_5,
               
            ':temperatura_grampo_principal'  => $temperatura_grampo_principal,
            ':temperatura_colar_principal'   => $temperatura_colar_princippal,
            ':temperatura_cabeca_principal'  => $temperatura_cabeca_principal,
            ':temperatura_matriz_principal'  => $temperatura_matriz_principal,
            ':ext_auxiliar_1_material'       => $ext_auxiliar_1_material,
          
            ':temperatura_adaptador_aux_1'   => $temperatura_adaptador_aux_1,
            ':temperatura_fuso_aux_1'        => $temperatura_fuso_aux_1,
           
            ':temperatura_zona_1_aux_1'      => $temperatura_zona_1_aux_1,
            ':temperatura_zona_2_aux_1'      => $temperatura_zona_2_aux_1,
            ':temperatura_zona_3_aux_1'      => $temperatura_zona_3_aux_1,
            ':temperatura_zona_4_aux_1'      => $temperatura_zona_4_aux_1,
            ':temperatura_zona_5_aux_1'      => $temperatura_zona_5_aux_1,
            ':temperatura_grampo_aux_1'      => $temperatura_grampo_aux_1,
            ':temperatura_colar_aux_1'       => $temperatura_colar_aux_1,
          
            ':temperatura_cabeca_aux_1'      => $temperatura_cabeca_aux_1,
            ':temperatura_matriz_aux_1'      => $temperatura_matriz_aux_1,
            ':material_aux_2'                => $material_aux_2,
                   
            ':temperatura_adaptador_aux_2'   => $temperatura_adaptador_aux_2,
            ':temperatura_fuso_aux_2'        => $temperatura_fuso_aux_2,
           
            ':temperatura_zona_1_aux_2'      => $temperatura_zona_1_aux_2,
            ':temperatura_zona_2_aux_2'      => $temperatura_zona_2_aux_2,
            ':temperatura_zona_3_aux_2'      => $temperatura_zona_3_aux_2,
            ':temperatura_zona_4_aux_2'      => $temperatura_zona_4_aux_2,
            ':temperatura_zona_5_aux_2'      => $temperatura_zona_5_aux_2,
            ':temperatura_grampo_aux_2'      => $temperatura_grampo_aux_2,
            ':temperatura_colar_aux_2'       => $temperatura_colar_aux_2,
          
            ':temperatura_cabeca_aux_2'      => $temperatura_cabeca_aux_2,
            ':temperatura_matriz_aux_2'      => $temperatura_matriz_aux_2,
            ':tensao_acumulador'             => $tensao_acumulador,
                
            ':tensao_arrastador_entrada'     => $tensao_arrastador_entrada,
            ':tensao_arrastador_saida'       => $tensao_arrastador_saida,
          
            ':tensao_arrastador_outro'       => $tensao_arrastador_outro,
          
            ':bobinador_1_caixa'             => $bobinador_1_caixa,   
             
            ':passo_bobinador_1'             => $passo_bobinador_1,
                
            ':tensao_bobinador_1'            => $tensao_bobinador_1,
               
            ':bobinador_2_caixa'             => $bobinador_2_caixa,
                
            ':passo_bobinador_2'             => $passo_bobinador_2,
                
            ':tensao_bobinador_2'            => $tensao_bobinador_2,
               
            ':bobinador_3_caixa'             => $bobinador_3_caixa,
                
            ':passo_bobinador_3'             => $passo_bobinador_3,
                
            ':tensao_bobinador_3'            => $tensao_bobinador_3,
               
            ':tempo_carga_le'                => $tempo_carga_le,
                   
            ':velocidade_le'                 => $velocidade_le,
                    
            ':bobine_alimentacao_le'         => $bobine_alimentacao_le,
            
            ':bobine_recolha_le'             => $bobine_recolha_le,
                
            ':tempo_minutos_le'              => $tempo_minutos_le,
            ':outros_parametros_le'          => $outros_parametros_le,
             
            ':observacoes_le'                => $observacoes_le,
                   
            ':atualizado_em'                  => DATAS::DataHoraAtualBD()
           
          
           

        ];

        // print_r($parametros);
        // exit();


         //iserir os dados do novo utilizador na bd
        $gestor->EXE_NON_QUERY('  
        UPDATE soli_le SET 

      id_colaborador             =  :id_colaborador,        
      produto_le                 =  :produto_le,             
      maquina_le                 =  :maquina_le,             
      destino_le                 =  :destino_le,                       
      metros_pedidos_le          =  :metros_pedidos_le,            
      arrastador_entrada         =  :arrastador_entrada,      
      arrastador_saida           =  :arrastador_saida,         
      diametro_bainha            =  :diametro_bainha,     
      diametro_isolamento        =  :diametro_isolamento,     
      diametro_cone              =  :diametro_cone,     
      diametro_fieira_a          =  :diametro_fieira_a,       
      diametro_fieira_b          =  :diametro_fieira_b,        
      ext_principal_material     =  :ext_principal_material,         
      temperatura_adaptador      =  :temperatura_adaptador, 
      temperatura_fuso           =  :temperatura_fuso,
      temperatura_zona_1         =  :temperatura_zona_1, 
      temperatura_zona_2         =  :temperatura_zona_2, 
      temperatura_zona_3         =  :temperatura_zona_3,  
      temperatura_zona_4         =  :temperatura_zona_4,   
      temperatura_zona_5         =  :temperatura_zona_5,   
      temperatura_grampo_principal =  :temperatura_grampo_principal,   
      temperatura_colar_principal  =  :temperatura_colar_principal,  
      temperatura_cabeca_principal =  :temperatura_cabeca_principal,
      temperatura_matriz_principal =  :temperatura_matriz_principal,
      ext_auxiliar_1_material      =  :ext_auxiliar_1_material,
      temperatura_adaptador_aux_1  =  :temperatura_adaptador_aux_1,  
      temperatura_fuso_aux_1       =  :temperatura_fuso_aux_1,
      temperatura_zona_1_aux_1     =  :temperatura_zona_1_aux_1,
      temperatura_zona_2_aux_1     =  :temperatura_zona_2_aux_1,
      temperatura_zona_3_aux_1     =  :temperatura_zona_3_aux_1,
      temperatura_zona_4_aux_1     =  :temperatura_zona_4_aux_1,
      temperatura_zona_5_aux_1     =  :temperatura_zona_5_aux_1,
      temperatura_grampo_aux_1    =  :temperatura_grampo_aux_1,
      temperatura_colar_aux_1     =  :temperatura_colar_aux_1,         
      temperatura_cabeca_aux_1    =  :temperatura_cabeca_aux_1,         
      temperatura_matriz_aux_1    =  :temperatura_matriz_aux_1,         
      material_aux_2              =  :material_aux_2,          
      temperatura_adaptador_aux_2 =  :temperatura_adaptador_aux_2,  
      temperatura_fuso_aux_2      =  :temperatura_fuso_aux_2,      
      temperatura_zona_1_aux_2    =  :temperatura_zona_1_aux_2,      
      temperatura_zona_2_aux_2    =  :temperatura_zona_2_aux_2,      
      temperatura_zona_3_aux_2    =  :temperatura_zona_3_aux_2,      
      temperatura_zona_4_aux_2    =  :temperatura_zona_4_aux_2,      
      temperatura_zona_5_aux_2    =  :temperatura_zona_5_aux_2,      
      temperatura_grampo_aux_2    =  :temperatura_grampo_aux_2,      
      temperatura_colar_aux_2     =  :temperatura_colar_aux_2,  
      temperatura_cabeca_aux_2    =  :temperatura_cabeca_aux_2,         
      temperatura_matriz_aux_2    =  :temperatura_matriz_aux_2,
      tensao_acumulador           =  :tensao_acumulador,
      tensao_arrastador_entrada   =  :tensao_arrastador_entrada,
      tensao_arrastador_saida     =  :tensao_arrastador_saida,
      tensao_arrastador_outro     =  :tensao_arrastador_outro,
      bobinador_1_caixa           =  :bobinador_1_caixa,
      passo_bobinador_1           =  :passo_bobinador_1,
      tensao_bobinador_1          =  :tensao_bobinador_1,
      bobinador_2_caixa           =  :bobinador_2_caixa,
      passo_bobinador_2           =  :passo_bobinador_2,
      tensao_bobinador_2          =  :tensao_bobinador_2,
      bobinador_3_caixa           =  :bobinador_3_caixa,
      passo_bobinador_3           =  :passo_bobinador_3,
      tensao_bobinador_3          =  :tensao_bobinador_3,
      tempo_carga_le              =  :tempo_carga_le,
      velocidade_le               =  :velocidade_le,
      bobine_alimentacao_le       =  :bobine_alimentacao_le,
      bobine_recolha_le           =  :bobine_recolha_le,
      tempo_minutos_le            =  :tempo_minutos_le,
      outros_parametros_le        =  :outros_parametros_le,
      observacoes_le              =  :observacoes_le,
      atualizado_em               =  :atualizado_em                 
               
        WHERE id_ordem = :id_ordem ',$parametros);
        

      // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
      funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_le. ' da máquina '  .$maquina_le. '.', $_SESSION['nome_colaborador']);
      funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_le. ' da máquina '  .$maquina_le. '.', $_SESSION['nome_colaborador']);
              
      $sucesso = true;


      
                    //apresentar um alerta de sucesso
                    echo '<div class="alert alert-success text-center sombra">
                    <i class="fas fa-smile-wink h1"> </i>
                     &nbsp <span class="h4"> Ordem atualizada com sucesso.</span><br>
                     <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mt-2">
                     <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
   
                     <hr>
   
                     <a href="?a=isolados_listar"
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
                                 <a href="?a=isolados_editar&id=' . $id . '" class="btn btn-primary btn-size-150 shadow">
                                 <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                              </div>
                          
                          </div>        
                      </div>
                  </div> ';
                  }
            

     


   include('webgeral/maquinas/isolados/isolados_ver.php'); 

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
        EDITAR ORDEM DE FABRICO<br> DO PRODUTO<br> <span class="text-primary"><?php  echo $ordem['produto_le'] ?> </span>

        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->



        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->

    </h4>

    <div class="row mt-2">


<div class="col-md-6 col-sm-12 col-xs-12 text-left" style="text-decoration:none;">
<a href="?a=isolados_listar#tabela" class="text-danger h5   ">
<i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>
</div> 

<div class="col-md-6 col-sm-12 col-xs-12  text-right" style="text-decoration:none;">
<a href="?a=isolados_ver&id=<?php echo $ordem['id_ordem'] ?>"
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




                      <form action="" method="post" name="form_le" id="form_le"
                                        style="color:#9900cc" class="h6 text-info font-weight-bold">




                                        <div class="form-group">
                                        <p class="mt-2 h5">Produto</p>
                                            <input type="text" name="text_produto_ci" id="text_produto_ci"
                                                class="form-control sombra" pattern=".{3,50}"
                                                title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                value="<?php echo $ordem['produto_le']; ?>"
                                                >
                                        </div>


                                
                                        <div class="row">

                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                <div class="text-center p-3">

                                                    <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_le">
                                                        <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                </div>





                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_le">
                                                    <?php //colapse para caixa de abrir e fechar ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">

                                                        <!-- //=================================================================== -->
                                                        <?php
 
  $maquinas_LE = include('inc/cargos.php');

  
  
      $id_le = 0;

      foreach ($maquinas_LE as $maquina_le) {
          if (substr($maquina_le['maquina'], 0, 2) == 'LE'
           || substr($maquina_le['maquina'], 0, 2) == 'CV') {
              ?>
                                                        <!--interrupção do foreach  -->


                                                        <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                            <label for="check_maquina_le[<?php echo $id_le ?>]">


                                                                <input type="radio" name="check_maquina_le"
                                                                    id="check_maquina_le[<?php echo $id_le ?>]" 
                                                                    value="<?php echo $maquina_le['maquina'] ?>" 
                                                           <?php  if($ordem['maquina_le'] == $maquina_le['maquina']){
                                                                     echo 'checked' ;
                                                                }  ?>>

                                                                <span class="permissao-titulo">
                                                                    <?php   echo $maquina_le['maquina']; ?>

                                                                </span>
                                                            </label>
                                                        </div>
                                                        <?php $id_le++;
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
                                                    <input type="number" name="text_metros_pedidos_le" id="text_metros_pedidos_le"
                                                        class="form-control sombra mt-3" pattern=".{1,20}"
                                                        title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                        placeholder="Metros pedidos" step="10" 
                                                        value="<?php echo $ordem['metros_pedidos_le']; ?>">
                                                </div>


                                          </div>
                                 </div>
                                 <hr style="border:solid 2px blueviolet">
                           

    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->



    <div class="input-group mb-2">
      <div class="input-group-prepend size-input-proprend_destino">
          <span class="input-group-text bg-info text-white h6">
         Arrastador  <br> Entrada
          </span>
      </div>
      <input type="text" name="arrastador_entrada" id="arrastador_entrada" title="Arrastador entrada"
          aria-label="Last name" class="form-control" placeholder="Arrastador entrada"
         
          value="<?php echo $ordem['arrastador_entrada']; ?>">
     </div>


     <div class="input-group mb-2">
      <div class="input-group-prepend size-input-proprend_destino">
          <span class="input-group-text bg-info text-white h6">
          Arrastador <br>  Saída
          </span>
      </div>
      <input type="text" name="arrastador_saida" id="arrastador_saida" title="Arrastador Saída"
          aria-label="Last name" class="form-control" placeholder="Arrastador saída" 
          
          value="<?php echo $ordem['arrastador_saida']; ?>">
     </div>







    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
        </div>
</div>




<hr style="border:solid 3px blueviolet">


           






            
         

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
   
    <i class="fas fa-unlink h1"></i><br>
     Diâmetros
    </p>
</div>



<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_diametro_le" role="button" aria-expanded="false"
        aria-controls="collapseExample_diametro_le">
        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Inserir Diâmetro
    </a>
</p>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_diametro_le">
    <div class="container-fluid">
    

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Diametro     ///////////////////////////////////////////////////////////////// -->

  


    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Bainha &nbsp &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="diametro_bainha" id="diametro_bainha"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro bainha" step="0.01" min="0" title="Diâmetro bainha"
              
                value="<?php echo $ordem['diametro_bainha']; ?>">

          
        </div>


     
        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Isolamento &nbsp  
                </span>
            </div>
            <input type="number" name="diametro_isolamento" id="diametro_isolamento"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro isolamento" step="0.01" min="0" title="Diâmetro isolamento"
              
                value="<?php echo $ordem['diametro_isolamento']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Cone &nbsp  &nbsp &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="diametro_cone" id="diametro_cone"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro cone" step="0.01" min="0" title="Diâmetro cone"
              
                value="<?php echo $ordem['diametro_cone']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Fieira A &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="diametro_fieira_a" id="diametro_fieira_a"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro fieira A" step="0.01" min="0" title="Diâmetro Fieira A"
              
                value="<?php echo $ordem['diametro_fieira_a']; ?>">

          
        </div>

      
        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Fieira B &nbsp  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="diametro_fieira_b" id="diametro_fieira_b"
                aria-label="First name" class="form-control sombra"
                placeholder="Diâmetro fieira B" step="0.01" min="0" title="Diâmetro Fieira B"
              
                value="<?php echo $ordem['diametro_fieira_b']; ?>">

          
        </div>


     

    </div>  
    </div>  
    
               
  
        


<!-- //////////////////////////////////    fim diametro  //////////////////////////////////////////////////////////////////////////// -->
                                     
                          <hr style="border:solid 3px blueviolet">


           






            
         

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
    <i class="fas fa-american-sign-language-interpreting h1 text-warning"></i>
     Extrusoras
    </p>
</div>






<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Extrusora principal     ///////////////////////////////////////////////////////////////// -->


<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_le" role="button" aria-expanded="false"
        aria-controls="collapseExample_le">
         &nbsp  Extrusora principal
    </a>
</p>

<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_ex_1" role="button" aria-expanded="false"
        aria-controls="collapseExample_ex_1">
         &nbsp  Extrusora auxiliar 1
    </a>
</p>

<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_ex_2" role="button" aria-expanded="false"
        aria-controls="collapseExample_ex_2">
         &nbsp  Extrusora auxiliar 2
    </a>
</p>


<!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////// -->

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_le">
    <div class="container-fluid" style="border: 4px solid #cc00ff; padding: 13px">

    <p class="text-center text-primary h3">Extrusora principal</p>
    
    <div class="form-group mt-5">
       <p class="h4 text-success text-center">Matéria-prima</p>
       <input type="text" name="ext_principal_material" id="ext_principal_material"
           class="form-control sombra" pattern=".{1,50}"
           title="Insira a matéria-prima da extrusora principal." placeholder="Matéria-prima" 
           value="<?php echo $ordem['ext_principal_material']; ?>">
         
    </div>

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
    <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
     Temperatura
    </p>
</div>


    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Adaptador
                </span>
            </div>
            <input type="number" name="temperatura_adaptador" id="temperatura_adaptador"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador"
              
                value="<?php echo $ordem['temperatura_adaptador']; ?>">

          
        </div>


     
        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_fuso" id="temperatura_fuso"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"
              
                value="<?php echo $ordem['temperatura_fuso']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 1  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_1" id="temperatura_zona_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"
              
                value="<?php echo $ordem['temperatura_zona_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 2  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_2" id="temperatura_zona_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"
              
                value="<?php echo $ordem['temperatura_zona_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 3  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_3" id="temperatura_zona_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"
              
                value="<?php echo $ordem['temperatura_zona_3']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 4  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_4" id="temperatura_zona_4"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"
              
                value="<?php echo $ordem['temperatura_zona_4']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 5  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_5" id="temperatura_zona_5"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"
              
                value="<?php echo $ordem['temperatura_zona_5']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Grampo  &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_grampo_principal" id="temperatura_grampo_principal"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora principal"
              
                value="<?php echo $ordem['temperatura_grampo_principal']; ?>">


          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Colar  &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_colar_principal" id="temperatura_colar_principal"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora principal"
              
                value="<?php echo $ordem['temperatura_colar_principal']; ?>">


          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Cabeça  &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_cabeca_principal" id="temperatura_cabeca_principal"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora principal"
              
                value="<?php echo $ordem['temperatura_cabeca_principal']; ?>">


          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Matriz  &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_matriz_principal" id="temperatura_matriz_principal"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora principal"
              
                value="<?php echo $ordem['temperatura_matriz_principal']; ?>">

          
        </div>


      
    
               
  
        


<!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->


      







<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
    </div>
    <hr style="border:solid 3px blueviolet">
</div>



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////  fim  Extrusora principal     ///////////////////////////////////////////////////////////////// -->








         





<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Extrusora auxiliar 1     ///////////////////////////////////////////////////////////////// -->




<!-- abertura do collapse -->
<div  class="collapse" id="collapseExample_ex_1">
    <div style="border: 4px solid #cc00ff; padding: 13px" class="container-fluid">

    <p class="text-center text-primary h3">Extrusora auxiliar 1</p>
    
    <div class="form-group mt-5">
       <p class="h4 text-success text-center">Matéria-prima</p>
       <input type="text" name="ext_auxiliar_1_material" id="ext_auxiliar_1_material"
           class="form-control sombra" pattern=".{1,50}"
           title="Insira a matéria-prima da extrusora auxiliar 1." placeholder="Matéria-prima" 
           value="<?php echo $ordem['ext_auxiliar_1_material']; ?>">
           
    </div>

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
    <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
     Temperatura
    </p>
</div>


    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Adaptador
                </span>
            </div>
            <input type="number" name="temperatura_adaptador_aux_1" id="temperatura_adaptador_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador "
              
                value="<?php echo $ordem['temperatura_adaptador_aux_1']; ?>">

          
        </div>


     
        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_fuso_aux_1" id="temperatura_fuso_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"
              
                value="<?php echo $ordem['temperatura_fuso_aux_1']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 1  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_1_aux_1" id="temperatura_zona_1_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"
              
                value="<?php echo $ordem['temperatura_zona_1_aux_1']; ?>">
          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 2  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_2_aux_1" id="temperatura_zona_2_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"
              
                value="<?php echo $ordem['temperatura_zona_2_aux_1']; ?>">
          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 3  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_3_aux_1" id="temperatura_zona_3_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"
              
                value="<?php echo $ordem['temperatura_zona_3_aux_1']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 4  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_4_aux_1" id="temperatura_zona_4_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"
              
                value="<?php echo $ordem['temperatura_zona_4_aux_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 5  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_5_aux_1" id="temperatura_zona_5_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"
              
                value="<?php echo $ordem['temperatura_zona_5_aux_1']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Grampo  &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_grampo_aux_1" id="temperatura_grampo_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora auxiliar 1"
              
                value="<?php echo $ordem['temperatura_grampo_aux_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Colar  &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_colar_aux_1" id="temperatura_colar_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora auxiliar 1"
              
                value="<?php echo $ordem['temperatura_colar_aux_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Cabeça  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_cabeca_aux_1" id="temperatura_cabeca_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora auxiliar 1"
              
                value="<?php echo $ordem['temperatura_cabeca_aux_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Matriz  &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_matriz_aux_1" id="temperatura_matriz_aux_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora auxiliar 1"
              
                value="<?php echo $ordem['temperatura_matriz_aux_1']; ?>">

          
        </div>


      
    
               
  
        


<!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->


      







<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
    </div>
    <hr style="border:solid 3px blueviolet">
</div>



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////  fim  Extrusora auxiliar 1     ///////////////////////////////////////////////////////////////// -->








<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Extrusora auxiliar 2     ///////////////////////////////////////////////////////////////// -->




<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_ex_2">
    <div class="container-fluid" style="border: 4px solid #cc00ff; padding: 13px">

    <p class="text-center text-primary h3">Extrusora auxiliar 2</p>
    
    <div class="form-group mt-5">
       <p class="h4 text-success text-center">Matéria-prima</p>
       <input type="text" name="material_aux_2" id="material_aux_2"
           class="form-control sombra" pattern=".{1,50}"
           title="Insira a matéria-prima da extrusora principal." placeholder="Matéria-prima" 
           value="<?php echo $ordem['material_aux_2']; ?>">
    </div>

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
    <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
     Temperatura
    </p>
</div>


    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Adaptador
                </span>
            </div>
            <input type="number" name="temperatura_adaptador_aux_2" id="temperatura_adaptador_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador"
              
                value="<?php echo $ordem['temperatura_adaptador_aux_2']; ?>">

          
        </div>


     
        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_fuso_aux_2" id="temperatura_fuso_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"
              
                value="<?php echo $ordem['temperatura_fuso_aux_2']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 1  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_1_aux_2" id="temperatura_zona_1_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"
              
                value="<?php echo $ordem['temperatura_zona_1_aux_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 2  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_2_aux_2" id="temperatura_zona_2_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"
              
                value="<?php echo $ordem['temperatura_zona_2_aux_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 3  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_3_aux_2" id="temperatura_zona_3_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"
              
                value="<?php echo $ordem['temperatura_zona_3_aux_2']; ?>">

          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 4  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_4_aux_2" id="temperatura_zona_4_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"
              
                value="<?php echo $ordem['temperatura_zona_4_aux_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Zona 5  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_zona_5_aux_2" id="temperatura_zona_5_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"
              
                value="<?php echo $ordem['temperatura_zona_2_aux_2']; ?>">
          
        </div>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Grampo   &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_grampo_aux_2" id="temperatura_grampo_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora auxiliar 2"
              
                value="<?php echo $ordem['temperatura_zona_2_aux_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Colar  &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="temperatura_colar_aux_2" id="temperatura_colar_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora auxiliar 2"
              
                value="<?php echo $ordem['temperatura_colar_aux_2']; ?>">
          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Cabeça  &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_cabeca_aux_2" id="temperatura_cabeca_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora auxiliar 2"
              
                value="<?php echo $ordem['temperatura_cabeca_aux_2']; ?>">
          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Matriz  &nbsp &nbsp &nbsp &nbsp
                </span>
            </div>
            <input type="number" name="temperatura_matriz_aux_2" id="temperatura_matriz_aux_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora auxiliar 2"
              
                value="<?php echo $ordem['temperatura_matriz_aux_2']; ?>">
          

          
        </div>

      
    
               
  
        


<!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->


      







<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


        <!-- fechamento do collapse -->
    </div>

    <hr style="border:solid 3px blueviolet">
</div>



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////  fim  Extrusora auxiliar 2    ///////////////////////////////////////////////////////////////// -->








            
         

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
   
    <i class="fas fa-bezier-curve h1 text-warning"></i><br>
     Tensão
    </p>
</div>



<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_tensao_le" role="button" aria-expanded="false"
        aria-controls="collapseExample_tensao_le">
        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Inserir Tensão
    </a>
</p>

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_tensao_le">
    <div class="container-fluid">
    

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   Tensão     ///////////////////////////////////////////////////////////////// -->

  
<p class="text-center text-primary h4"> Tensão de Acumulador</p>

    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">Acumulador &nbsp 
                </span>
            </div>
            <input type="number" name="tensao_acumulador" id="tensao_acumulador"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão Acumulador" step="0.01" min="0" title="Tensão Acumulador"
              
                value="<?php echo $ordem['tensao_acumulador']; ?>">

          
        </div>


           <p class="text-center text-primary h4"> Tensão de Arrastadores</p>


        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Entrada &nbsp  &nbsp 
                </span>
            </div>
            <input type="number" name="tensao_arrastador_entrada" id="tensao_arrastador_entrada"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão Arrastador" step="0.01" min="0" title="Tensão Arrastador Entrada"
              
                value="<?php echo $ordem['tensao_arrastador_entrada']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Saída &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="tensao_arrastador_saida" id="tensao_arrastador_saida"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão Arrastador" step="0.01" min="0" title="Tensão Arrastador Saída"
              
                value="<?php echo $ordem['tensao_arrastador_saida']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> Outro &nbsp &nbsp &nbsp &nbsp 
                </span>
            </div>
            <input type="number" name="tensao_arrastador_outro" id="tensao_arrastador_outro"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão Arrastador" step="0.01" min="0" title="Tensão Arrastador Outro"
              
                value="<?php echo $ordem['tensao_arrastador_outro']; ?>">

          
        </div>


     

    </div> 
    
    <hr style="border:solid 3px blueviolet">
    </div>  
    
               
  
        


<!-- //////////////////////////////////    fim Tensão  //////////////////////////////////////////////////////////////////////////// -->






<!-- //////////////////////////////////   bobinadores //////////////////////////////////////////////////////////////////////////// -->










            
         

<div class="">
    <p class="font-weight-bold text-success text-center mt-2 h4">
   
    <i class="fas fa-bezier-curve h1 text-warning"></i><br>
     Bobinadores
    </p>
</div>



<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_bobinador_1" role="button" aria-expanded="false"
        aria-controls="collapseExample_bobinador_1">
        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Bobinador 1
    </a>
</p>


<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_bobinador_2" role="button" aria-expanded="false"
        aria-controls="collapseExample_bobinador_2">
        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Bobinador 2
    </a>
</p>

<p class="text-center">
    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
        href="#collapseExample_bobinador_3" role="button" aria-expanded="false"
        aria-controls="collapseExample_bobinador_3">
        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp  Bobinador 3
    </a>
</p>




<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   bobinador 1     ///////////////////////////////////////////////////////////////// -->

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_bobinador_1">
    <div class="container-fluid">
    
    <p class="text-center text-primary h5">Bobinador 1</p>

    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                </span>
            </div>
            <input type="text" name="bobinador_1_caixa" id="bobinador_1_caixa"
                aria-label="First name" class="form-control sombra"
                placeholder="caixa" title="Caixa bobinador 1"
              
                value="<?php echo $ordem['bobinador_1_caixa']; ?>">

          
        </div>



        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> &nbsp passo  &nbsp 
                </span>
            </div>
            <input type="number" name="passo_bobinador_1" id="passo_bobinador_1"
                aria-label="First name" class="form-control sombra"
                placeholder="passo" step="0.01" min="0" title="Passo do bobinador 1"
              
                value="<?php echo $ordem['passo_bobinador_1']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">  &nbsp Tensão 
                </span>
            </div>
            <input type="number" name="tensao_bobinador_1" id="tensao_bobinador_1"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 1"
              
                value="<?php echo $ordem['tensao_bobinador_1']; ?>">

          
        </div>


     

    </div>  
    <hr style="border:solid 2px orange">
    </div>  
    <!-- ////////////////////////////////// fim   bobinador 1 //////////////////////////////////////////////////////////////////////////// -->

   



    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   bobinador 2     ///////////////////////////////////////////////////////////////// -->

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_bobinador_2">
    <div class="container-fluid">
    
    <p class="text-center text-primary h5">Bobinador 2</p>

    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                </span>
            </div>
            <input type="text" name="bobinador_2_caixa" id="bobinador_2_caixa"
                aria-label="First name" class="form-control sombra"
                placeholder="caixa" title="Caixa bobinador 2"
              
                value="<?php echo $ordem['bobinador_2_caixa']; ?>">

          
        </div>



        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> &nbsp passo  &nbsp 
                </span>
            </div>
            <input type="number" name="passo_bobinador_2" id="passo_bobinador_2"
                aria-label="First name" class="form-control sombra"
                placeholder="passo" step="0.01" min="0" title="Passo do bobinador 2"
              
                value="<?php echo $ordem['passo_bobinador_2']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">  &nbsp Tensão 
                </span>
            </div>
            <input type="number" name="tensao_bobinador_2" id="tensao_bobinador_2"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 2"
              
                value="<?php echo $ordem['tensao_bobinador_2']; ?>">

          
        </div>


     

    </div> 
    <hr style="border:solid 2px orange"> 
    </div>  
    <!-- ////////////////////////////////// fim   bobinador 2 //////////////////////////////////////////////////////////////////////////// -->

   



    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////   bobinador 3    ///////////////////////////////////////////////////////////////// -->

<!-- abertura do collapse -->
<div class="collapse" id="collapseExample_bobinador_3">
    <div class="container-fluid">
    
    <p class="text-center text-primary h5">Bobinador 3</p>

    <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                </span>
            </div>
            <input type="text" name="bobinador_3_caixa" id="bobinador_3_caixa"
                aria-label="First name" class="form-control sombra"
                placeholder="caixa" title="Caixa bobinador 3"
              
                value="<?php echo $ordem['bobinador_3_caixa']; ?>">

          
        </div>



        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6"> &nbsp passo  &nbsp 
                </span>
            </div>
            <input type="number" name="passo_bobinador_3" id="passo_bobinador_3"
                aria-label="First name" class="form-control sombra"
                placeholder="passo" step="0.01" min="0" title="Passo do bobinador 3"
              
                value="<?php echo $ordem['passo_bobinador_3']; ?>">

          
        </div>

        <div class="input-group mb-2">
            <div class="input-group-prepend ">
                <span class="input-group-text bg-info text-white h6">  &nbsp Tensão 
                </span>
            </div>
            <input type="number" name="tensao_bobinador_3" id="tensao_bobinador_3"
                aria-label="First name" class="form-control sombra"
                placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 3"
              
                value="<?php echo $ordem['tensao_bobinador_3']; ?>">
          
        </div>


     

    </div>  

   
    </div>  
    <!-- ////////////////////////////////// fim   bobinador 3 //////////////////////////////////////////////////////////////////////////// -->
    <hr style="border:solid 4px orange">

   
               
  
<!-- ////////////////////////////////// fim   bobinadores //////////////////////////////////////////////////////////////////////////// -->







<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                  <div class="input-group mb-2 mt-5">
                
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                         <i class="fas fa-hourglass-start h5"></i> &nbsp Tempo carga <br> em minutos
                         </span>
                     </div>
                     <input type="number" name="tempo_carga_le" id="tempo_carga_le" title="tempo estimado da demora de arranque, mudança de recolha e alimentação em minutos"
                         aria-label="Last name" class="form-control" placeholder="" min="0"
                         step="1"
                         value="<?php echo $ordem['tempo_carga_le']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fas fa-tachometer-alt h5"></i>&nbsp 
                             Velocidade<br>Mts/minuto
                         </span>
                     </div><br>
                     <input type="number" name="velocidade_le" id="velocidade_le" title="Velocidade média em metros por minuto"
                         aria-label="Last name" class="form-control" placeholder="0.00" min="0" 
                         step="0.01" required 
                         value="<?php echo $ordem['velocidade_le']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fab fa-creative-commons-sa h5"></i>&nbsp 
                             Bobine &nbsp<br>Alimentação &nbsp
                         </span>
                     </div><br>
                     <input type="text" name="bobine_alimentacao_le" id="bobine_alimentacao_le" title="Bobine de Alimentação"
                         aria-label="Last name" class="form-control" placeholder="" 
                         required 
                         value="<?php echo $ordem['bobine_alimentacao_le']; ?>">
                 </div>

                 <div class="input-group mb-2">
                     <div class="input-group-prepend size-input-proprend_destino">
                         <span class="input-group-text bg-info text-white h6">
                             &nbsp 
                             <i class="fab fa-creative-commons-sa h5"></i>&nbsp 
                             Bobine <br> &nbsp recolha &nbsp &nbsp &nbsp 
                         </span>
                     </div><br>
                     <input type="text" name="bobine_recolha_le" id="bobine_recolha_le" title="Bobine de recolha"
                         aria-label="Last name" class="form-control" placeholder="" 
                         required 
                         value="<?php echo $ordem['bobine_recolha_le']; ?>">

                         <hr style="border:solid 2px orange">
                 </div>



             



               

            <!-- ///////////////////////////////////////////////////////////////////////////// -->
            <!-- /////////////////////   Destino/////////////////////////////// -->



            <div class="">
           <div class="text-center p-3">
               <button type="button" class="btn btn-primary btn-size-170 sombra"
                   data-toggle="collapse" data-target="#caixa_permissoes_destino_le">
                   <i class="fas fa-plane-departure h2"></i> &nbsp 
                   <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
           </div>
           <!-- //--------------------------------------------------------------------------------------------- -->
           <!-- caixa de catedorias -->
           <div class="collapse " id="caixa_permissoes_destino_le">
               <?php //colapse para caixa de abrir e fechar ?>
               <div class="card p-3 caixa_permissoes"
                   style="background-color:#ff00ff">
                   <!-- //=================================================================== -->
                   <?php
 
  $destinos_le = include('inc/cargos.php');

  
  
      $id_destino_le = 0;

      foreach ($destinos_le as $destino_le) {
          if (substr($destino_le['maquina'], 0, 2) == 'CI'
           || substr($destino_le['maquina'], 0, 2) == 'LT' 
           || substr($destino_le['maquina'], 0, 2) == 'LA' 
           || substr($destino_le['maquina'], 0, 2) == 'CL' 
           || substr($destino_le['maquina'], 0, 2) == 'OU' ) {
              ?>
                                                        <!--interrupção do foreach  -->


                   <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                       <label for="check_destino_le[<?php echo $id_destino_le ?>]">
                           <input type="radio" name="check_destino_le" title="Selecione o destino do núcleo"
                               id="check_destino_le[<?php echo $id_destino_le ?>]" 
                               value="<?php echo $destino_le['maquina']; ?>"
                               <?php if( $ordem['destino_le'] == $destino_le['maquina']){
                               echo 'checked' ; }?>>
                           <span class="permissao-titulo">
                               <?php   echo $destino_le['maquina']; ?>
                           </span>
                       </label>
                   </div>
                   <?php $id_destino_le++;
          } //fim de foreach
      }//fim do if substr
      ?>


                                                    </div>
                                                </div>




                                            </div>






            <!-- /////////////////////   fim   Destino/////////////////////////////// -->
            <!-- /////////////////////   /////////////////////////////// -->









        <!-- outros parametros -->
        <div class="form-group mt-2 text-success text-center">
            <label class="h5 text-center">Outros parâmetros:</label>
            <textarea name="outros_parametros_le" class="form-control sombra" rows="7" cols="50"
              > <?php if($dados_ordem[0]['outros_parametros_le']) echo ltrim($dados_ordem[0]['outros_parametros_le']) ; ?> </textarea>
        </div>
        <!-- Observaçãoes -->
        <div class="form-group text-success text-center">
            <label class="h5 text-center">Observações:</label>
            <textarea name="observacoes_le" class="form-control sombra" rows="7" cols="50"
               > <?php if($dados_ordem[0]['observacoes_le']) echo ltrim($dados_ordem[0]['observacoes_le']) ; ?></textarea>
        </div>
        <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
        <hr>
        <div class="text-center">
        <a href="?a=trefiladoras_listar" class="btn btn-danger btn-size-250 ml-3 bg-danger m-2 button_anime">
                            <i class="fa fa-window-close h1"></i> &nbsp Cancelar</a>
            <button class="btn btn-success btn-size-250 ml-3 mb-5 button_anime"
                onclick="return validarFormAdicionarIsolados()">
                <i class="fas fa-check h1"></i> &nbsp Atualizar</button>
        </div>

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->





            </div> <!-- fim col -->




        </div> <!-- fim da row -->


    </div>
    </div>
    </div>
    </div>
    </div>
 
    <?php   }
 else{

    include('inc/sem_permissao.php');
}?>



<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
<!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




