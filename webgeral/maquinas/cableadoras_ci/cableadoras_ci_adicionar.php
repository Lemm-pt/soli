
<?php



// verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }
   
    if(funcoes::Permissao(2) ||
        funcoes::Permissao(1) ||
        funcoes::Permissao(3) ||
        funcoes::Permissao(6) ||
        funcoes::Permissao(0) ){

          
        $gestor = new cl_gestorBD();
        $erro_cableadoras_ci = false;
        $sucesso_cableadoras_ci = false;
        $mensagem_cableadoras_ci = '';
        $numero =  $_SESSION['numero'];
        $id_colaborador =  $_SESSION['id_colaborador'];

  
    
    
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
     
     
        



            $produto_ci = '';

            if (isset($_POST['text_produto_ci'])) {
                $produto_ci = $_POST['text_produto_ci'];
             }else{
              $erro_cableadoras_ci = true; 
                  $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Produto.</span>';
             }

            $maquina_ci  = '';

            if (isset($_POST['check_maquina_ci'])) {
                $maquina_ci =     $_POST['check_maquina_ci'];
            }else{
                $erro_cableadoras_ci = true; 
                $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em máquina .</span>';
            }

            $destino_ci = '';

            if (isset($_POST['check_destino_ci'])) {
                $destino_ci =     $_POST['check_destino_ci'];
            }else{
                $erro_cableadoras_ci = true; 
                $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em Destino .</span>';
            }


            $diametro_ci  = 0;

            if (isset($_POST['text_diametro_ci'])) {
                $diametro_ci =    $_POST['text_diametro_ci'];
             }else{
                 if( $diametro_cn == 0){
              $erro_cableadoras_ci = true; 
                  $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Diametro.</span>';
              }
             }

            $metros_pedidos_ci  = 0;
            if (isset($_POST['text_metros_pedidos_ci'])) {
                $metros_pedidos_ci =     $_POST['text_metros_pedidos_ci'];
              }

          

                 /////////////////////////////////////////////////////////////
                //////            camada ecrã     //////////////////////////////


            $material_fios_ci = '';
            if (isset($_POST['text_material_fios_ci'])) {
                $material_fios_ci =     $_POST['text_material_fios_ci'];
            }else{
                if($material_fios_ci == ''){
                $erro_cableadoras_ci = true; 
                $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em material dos fios de ecrã .</span>';
                }
            }

                if (isset($_POST['fios_camada_ci'])) {
                    $fios_camada_ci =     $_POST['fios_camada_ci'];
                } else {
                    $fios_camada_ci = 0;
                }

                if (isset($_POST['paso_min_camada_ci'])) {
                    $paso_min_camada_ci =     $_POST['paso_min_camada_ci'];
                } else {
                    $paso_min_camada_ci = 0;
                }

                if (isset($_POST['paso_max_camada_ci'])) {
                    $paso_max_camada_ci =     $_POST['paso_max_camada_ci'];
                } else {
                    $paso_max_camada_ci = 0;
                }

                if (isset($_POST['diametro_fios_ci'])) {
                    $diametro_fios_ci =     $_POST['diametro_fios_ci'];
                } else {
                    $diametro_fios_ci = 0;
                }



                if (isset($_POST['sentido_fios_ci'])) {
                    $sentido_fios_ci =     $_POST['sentido_fios_ci'];
                } else {
                    $sentido_fios_ci = '';
                }

                if (isset($_POST['tensao_fios_ci'])) {
                    $tensao_fios_ci =     $_POST['tensao_fios_ci'];
                } else {
                    $tensao_fios_ci = 0;
                }

                if (isset($_POST['fieira_ci'])) {
                    $fieira_ci =     $_POST['fieira_ci'];
                } else {
                    $fieira_ci = 0;
                }


                /////////////////////////////////////////////////////////////////
                                      //  fitas 

                if (isset($_POST['material_fita_sobre_ci'])) {
                    $material_fita_sobre_ci =     $_POST['material_fita_sobre_ci'];
                } else {
                    $material_fita_sobre_ci = '';
                }

            

                if (isset($_POST['paso_min_fita_sobre_ci'])) {
                    $paso_min_fita_sobre_ci =     $_POST['paso_min_fita_sobre_ci'];
                } else {
                    $paso_min_fita_sobre_ci = 0;
                }

                if (isset($_POST['paso_max_fita_sobre_ci'])) {
                    $paso_max_fita_sobre_ci =     $_POST['paso_max_fita_sobre_ci'];
                } else {
                    $paso_max_fita_sobre_ci = 0;
                }

                if (isset($_POST['sentido_fita_sobre_ci'])) {
                    $sentido_fita_sobre_ci =     $_POST['sentido_fita_sobre_ci'];
                } else {
                    $sentido_fita_sobre_ci = '';
                }

                if (isset($_POST['material_fita_sub_ci'])) {
                    $material_fita_sub_ci =     $_POST['material_fita_sub_ci'];
                } else {
                    $material_fita_sub_ci = '';
                }

                if (isset($_POST['paso_min_fita_sub_ci'])) {
                    $paso_min_fita_sub_ci =     $_POST['paso_min_fita_sub_ci'];
                } else {
                    $paso_min_fita_sub_ci = 0;
                }

                if (isset($_POST['paso_max_fita_sub_ci'])) {
                    $paso_max_fita_sub_ci =     $_POST['paso_max_fita_sub_ci'];
                } else {
                    $paso_max_fita_sub_ci = 0;
                }

                if (isset($_POST['sentido_fita_sub_ci'])) {
                    $sentido_fita_sub_ci =     $_POST['sentido_fita_sub_ci'];
                } else {
                    $sentido_fita_sub_ci = '';
                }

                if (isset($_POST['material_fita_outra_1'])) {
                    $material_fita_outra_1 =     $_POST['material_fita_outra_1'];
                } else {
                    $material_fita_outra_1 = '';
                }
         

                if (isset($_POST['paso_min_fita_outra_1_ci'])) {
                    $paso_min_fita_outra_1_ci =     $_POST['paso_min_fita_outra_1_ci'];
                } else {
                    $paso_min_fita_outra_1_ci = 0;
                }

                if (isset($_POST['paso_max_fita_outra_1_ci'])) {
                    $paso_max_fita_outra_1_ci =     $_POST['paso_max_fita_outra_1_ci'];
                } else {
                    $paso_max_fita_outra_1_ci = 0;
                }

                if (isset($_POST['sentido_fita_outra_1_ci'])) {
                    $sentido_fita_outra_1_ci =     $_POST['sentido_fita_outra_1_ci'];
                } else {
                    $sentido_fita_outra_1_ci = '';
                }

                if (isset($_POST['material_fita_outra_2'])) {
                    $material_fita_outra_2 =     $_POST['material_fita_outra_2'];
                } else {
                    $material_fita_outra_2 = '';
                }

                if (isset($_POST['paso_min_fita_outra_2_ci'])) {
                    $paso_min_fita_outra_2_ci =     $_POST['paso_min_fita_outra_2_ci'];
                } else {
                    $paso_min_fita_outra_2_ci = 0;
                }

                if (isset($_POST['paso_max_fita_outra_2_ci'])) {
                    $paso_max_fita_outra_2_ci =     $_POST['paso_max_fita_outra_2_ci'];
                } else {
                    $paso_max_fita_outra_2_ci = 0;
                }

                if (isset($_POST['sentido_fita_outra_2_ci'])) {
                    $sentido_fita_outra_2_ci =     $_POST['sentido_fita_outra_2_ci'];
                } else {
                    $sentido_fita_outra_2_ci = '';
                }





            

///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////


if (isset($_POST['tempo_carga_ci'])) {
    $tempo_carga_ci =     $_POST['tempo_carga_ci'];
} else {
    $tempo_carga_ci = 0;
}

if (isset($_POST['tempo_alimentacao_ci'])) {
    $tempo_alimentacao_ci =     $_POST['tempo_alimentacao_ci'];
} else {
    $tempo_alimentacao_ci = 0;
}

if (isset($_POST['tempo_recolha_ci'])) {
    $tempo_recolha_ci =     $_POST['tempo_recolha_ci'];
} else {
    $tempo_recolha_ci = 0;
}


if (isset($_POST['velocidade_ci'])) {
    $velocidade_ci =     $_POST['velocidade_ci'];
} else {
    $velocidade_ci = 0;
}

if (isset($_POST['bobine_alimentacao_ci'])) {
    $bobine_alimentacao_ci =     $_POST['bobine_alimentacao_ci'];
} else {
    $bobine_alimentacao_ci = '';
}
if (isset($_POST['bobine_recolha_ci'])) {
    $bobine_recolha_ci =     $_POST['bobine_recolha_ci'];
} else {
    $bobine_recolha_ci = '';
}

if (isset($_POST['passo_bobinador_ci'])) {
    $passo_bobinador_ci =     $_POST['passo_bobinador_ci'];
} else {
    $passo_bobinador_ci = 0;
}



if (isset($_POST['outros_parametros_ci'])) {
    $outros_parametros_ci =     $_POST['outros_parametros_ci'];
} else {
    $outros_parametros_ci = '';
}

if (isset($_POST['observacoes_ci'])) {
    $observacoes_ci =     $_POST['observacoes_ci'];
} else {
    $observacoes_ci = '';
}

             
                
$tempo_minutos_ci  =    ($metros_pedidos_ci / $velocidade_ci) + $tempo_carga_ci + $tempo_recolha_ci + $tempo_alimentacao_ci;





      //  verificar  condicionalidades do numero de bobines e respectivas máquinas

      if($fios_camada_ci > 36 && $maquina_ci == "CI 5 Brondel" ){
        $erro_cableadoras_ci = true; 
        $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 5 Brondel suporta apenas 36 Bobines';
     }

     if($fios_camada_ci > 80 && $maquina_ci == "CI 3 Queeins" ){
        $erro_cableadoras_ci = true; 
        $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 3 Queeins suporta apenas 80 Bobines';
     }

     if($fios_camada_ci > 72 && $maquina_ci == "CI 4 Flynca Isolados" ){
        $erro_cableadoras_ci = true; 
        $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 4 Flynca Isolados suporta apenas 36 Bobines';
     }

     
            
  

            $parametros = [//defenir os parametros
                ':produto_ci' => $produto_ci,
                ':diametro_ci' => $diametro_ci,
                ':material_fios_ci' => $material_fios_ci,
                ':metros_pedidos_ci' => $metros_pedidos_ci,
                ':maquina_ci' => $maquina_ci
            ];
    
            $dtemp = $gestor->EXE_QUERY('SELECT  produto_ci, diametro_ci, material_fios_ci, metros_pedidos_ci, maquina_ci
                                         FROM soli_ci
                                         WHERE produto_ci = :produto_ci AND diametro_ci = :diametro_ci AND material_fios_ci = :material_fios_ci
                                         AND metros_pedidos_ci = :metros_pedidos_ci AND maquina_ci = :maquina_ci', $parametros);
            if(count($dtemp)!=0){
                $erro_cableadoras_ci = true; 
                $mensagem_cableadoras_ci = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Já existe um registo com estes parâmetros. </span>
                   ';
                 
                
           }



 
            //guardar na base de dados
            if(!$erro_cableadoras_ci){
                $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
                  
                   
                    ':id_colaborador'                => $_SESSION['id_colaborador'],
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
                    ':atualizado_em'                  => DATAS::DataHoraAtualBD(),
                    ':efectuado_em'                   => DATAS::DataHoraAtualBD()

                ];

                // print_r($parametros);
                // exit();
    
    
                 //iserir os dados do novo utilizador na bd
                $gestor->EXE_NON_QUERY('  
                    INSERT INTO soli_ci
                        (id_colaborador, produto_ci, maquina_ci, destino_ci, diametro_ci, metros_pedidos_ci,
                        material_fios_ci, 
                        fios_camada_ci, paso_min_camada_ci, paso_max_camada_ci, diametro_fios_ci,
                        sentido_fios_ci, tensao_fios_ci, fieira_ci, material_fita_sobre_ci,
                        paso_min_fita_sobre_ci, paso_max_fita_sobre_ci, sentido_fita_sobre_ci, material_fita_sub_ci,
                        paso_min_fita_sub_ci, paso_max_fita_sub_ci, sentido_fita_sub_ci,
                        material_fita_outra_1, paso_min_fita_outra_1_ci, paso_max_fita_outra_1_ci, sentido_fita_outra_1_ci,
                        material_fita_outra_2, paso_min_fita_outra_2_ci, paso_max_fita_outra_2_ci, sentido_fita_outra_2_ci,
                         tempo_carga_ci, tempo_recolha_ci, tempo_alimentacao_ci,
                        velocidade_ci, bobine_alimentacao_ci, bobine_recolha_ci, passo_bobinador_ci,
                        tempo_minutos_ci, outros_parametros_ci, observacoes_ci, 
                        atualizado_em, efectuado_em)
                    VALUES
                        (:id_colaborador, :produto_ci, :maquina_ci, :destino_ci, :diametro_ci, :metros_pedidos_ci,
                         :material_fios_ci, 
                        :fios_camada_ci, :paso_min_camada_ci, :paso_max_camada_ci, :diametro_fios_ci,
                        :sentido_fios_ci, :tensao_fios_ci, :fieira_ci, :material_fita_sobre_ci,
                        :paso_min_fita_sobre_ci, :paso_max_fita_sobre_ci, :sentido_fita_sobre_ci, :material_fita_sub_ci,
                        :paso_min_fita_sub_ci, :paso_max_fita_sub_ci, :sentido_fita_sub_ci,
                        :material_fita_outra_1, :paso_min_fita_outra_1_ci, :paso_max_fita_outra_1_ci, :sentido_fita_outra_1_ci,
                        :material_fita_outra_2, :paso_min_fita_outra_2_ci, :paso_max_fita_outra_2_ci, :sentido_fita_outra_2_ci, 
                        :tempo_carga_ci, :tempo_recolha_ci, :tempo_alimentacao_ci,
                        :velocidade_ci, :bobine_alimentacao_ci, :bobine_recolha_ci, :passo_bobinador_ci,
                        :tempo_minutos_ci, :outros_parametros_ci, :observacoes_ci, 
                        :atualizado_em, :efectuado_em)
                    ',$parametros);
                
    

                   
    
                  // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
                  funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_ci. ' em '.$material_fios_ci.', da máquina, '  .$maquina_ci. '.', $_SESSION['nome_colaborador']);
                  funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_ci. ' em '.$material_fios_ci.', da máquina, '  .$maquina_ci. '.', $_SESSION['nome_colaborador']);
                  
                  $sucesso = true;

                 

                    //apresentar um alerta de sucesso
                 echo '<div class="alert alert-success text-center sombra">
                 <i class="fas fa-smile-wink h1"> </i>
                  &nbsp <span class="h4"> Nova ordem adicionado com sucesso.</span><br>
                  <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mt-2">
                  <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>

                  <hr>
                  
                  <a href="?a=cableadoras_ci_listar"
                  class="text-warning h5  ">
                  <i class="fas fa-search h3 "></i> Ver tabela
                 </a>

              </div>
            ' ;
                
               }// fim de if !erro



               if ($erro_cableadoras_ci) {
                   echo '<div class="container">
                   <div class="row justify-content-center">
                       <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
                          <div class="text-center">  
                             <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
                             <p class="text-center text-danger h5">
                               '. $mensagem_cableadoras_ci .'</p> 
                              <a href="?a=inicio#accordionExample" class="btn btn-primary btn-size-150 shadow">
                              <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                           </div>
                       
                       </div>        
                   </div>
               </div> ';
               }
         
         
      

   
     
            
        }// fim request method









            //==============================================================================================
        } else{
    include('inc/sem_permissao.php');
     }// fim permissão



        ?>