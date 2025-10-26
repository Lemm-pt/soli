
<?php



// verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }


   
    if(funcoes::Permissao(2) ||
        funcoes::Permissao(1) ||
        funcoes::Permissao(3) ||
        funcoes::Permissao(5) ||
        funcoes::Permissao(0) ){

          
        $gestor = new cl_gestorBD();
        $erro_cableadoras = false;
        $sucesso_cableadoras = false;
        $mensagem_cableadoras = '';
        $numero =  $_SESSION['numero'];
        $id_colaborador =  $_SESSION['id_colaborador'];

  
    
    
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
     
     
        



            $produto_cn = '';

            if (isset($_POST['text_produto_cn'])) {
                $produto_cn = $_POST['text_produto_cn'];
             }else{
              $erro_cableadoras = true; 
                  $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Produto.</span>';
             }

            $maquina_cn  = '';

            if (isset($_POST['check_maquina_cn'])) {
                $maquina_cn =     $_POST['check_maquina_cn'];
            }else{
                $erro_cableadoras = true; 
                $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em máquina .</span>';
            }

            $destino_cn = '';

            if (isset($_POST['check_destino_cn'])) {
                $destino_cn =     $_POST['check_destino_cn'];
            }else{
                $erro_cableadoras = true; 
                $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em Destino .</span>';
            }


            $diametro_cn  = 0;

            if (isset($_POST['text_diametro_cn'])) {
                $diametro_cn =    $_POST['text_diametro_cn'];
             }else{
                  $diametro_cn = 0;
             }

             $diametro_fio_cn  = 0;

             if (isset($_POST['diametro_fio_cn'])) {
                 $diametro_fio_cn =    $_POST['diametro_fio_cn'];
              }else{
                   $diametro_fio_cn = 0;
              }

             $diametro_largura  = 0;

             if (isset($_POST['diametro_largura'])) {
                 $diametro_largura =    $_POST['diametro_largura'];
              }else{
                   $diametro_largura = 0;
              }

              $diametro_altura  = 0;

              if (isset($_POST['diametro_altura'])) {
                  $diametro_altura =    $_POST['diametro_altura'];
               }else{
                    $diametro_altura = 0;
               }



            $metros_pedidos_cn  = 0;
            if (isset($_POST['text_metros_pedidos_cn'])) {
                $metros_pedidos_cn =     $_POST['text_metros_pedidos_cn'];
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
                if($material_cn == ''){
                $erro_cableadoras = true; 
                $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em material .</span>';
                }
            }


           

      

           
                /////////////////////////////////////////////////////////////
                //////            camada 1     //////////////////////////////

                if (isset($_POST['fios_camada_1'])) {
                    $fios_camada_1 =     $_POST['fios_camada_1'];
                } else {
                    $fios_camada_1 = 0;
                }

                if (isset($_POST['paso_min_camada_1'])) {
                    $paso_min_camada_1 =     $_POST['paso_min_camada_1'];
                } else {
                    $paso_min_camada_1 = 0;
                }

                if (isset($_POST['paso_max_camada_1'])) {
                    $paso_max_camada_1 =     $_POST['paso_max_camada_1'];
                } else {
                    $paso_max_camada_1 = 0;
                }

                if (isset($_POST['diametro_min_camada_1'])) {
                    $diametro_min_camada_1 =     $_POST['diametro_min_camada_1'];
                } else {
                    $diametro_min_camada_1 = 0;
                }

                if (isset($_POST['diametro_max_camada_1'])) {
                    $diametro_max_camada_1 =     $_POST['diametro_max_camada_1'];
                } else {
                    $diametro_max_camada_1 = 0;
                }

                if (isset($_POST['sentido_camada_1'])) {
                    $sentido_camada_1 =     $_POST['sentido_camada_1'];
                } else {
                    $sentido_camada_1 = '';
                }

                if (isset($_POST['tensao_camada_1'])) {
                    $tensao_camada_1 =     $_POST['tensao_camada_1'];
                } else {
                    $tensao_camada_1 = 0;
                }
                

                if (isset($_POST['fieira_formato_camada_1'])) {
                    $fieira_formato_camada_1 =     $_POST['fieira_formato_camada_1'];
                } else {
                    $fieira_formato_camada_1 = 0;
                }

                if (isset($_POST['fieira_compacto_camada_1'])) {
                    $fieira_compacto_camada_1 =     $_POST['fieira_compacto_camada_1'];
                } else {
                    $fieira_compacto_camada_1 = 0;
                }





                  /////////////////////////////////////////////////////////////
                //////            camada 2     //////////////////////////////

                if (isset($_POST['fios_camada_2'])) {
                    $fios_camada_2 =     $_POST['fios_camada_2'];
                } else {
                    $fios_camada_2 = 0;
                }

                if (isset($_POST['paso_min_camada_2'])) {
                    $paso_min_camada_2 =     $_POST['paso_min_camada_2'];
                } else {
                    $paso_min_camada_2 = 0;
                }

                if (isset($_POST['paso_max_camada_2'])) {
                    $paso_max_camada_2 =     $_POST['paso_max_camada_2'];
                } else {
                    $paso_max_camada_2 = 0;
                }

                if (isset($_POST['diametro_min_camada_2'])) {
                    $diametro_min_camada_2 =     $_POST['diametro_min_camada_2'];
                } else {
                    $diametro_min_camada_2 = 0;
                }

                if (isset($_POST['diametro_max_camada_2'])) {
                    $diametro_max_camada_2 =     $_POST['diametro_max_camada_2'];
                } else {
                    $diametro_max_camada_2 = 0;
                }

                if (isset($_POST['sentido_camada_2'])) {
                    $sentido_camada_2 =     $_POST['sentido_camada_2'];
                } else {
                    $sentido_camada_2 = '';
                }

                if (isset($_POST['tensao_camada_2'])) {
                    $tensao_camada_2 =     $_POST['tensao_camada_2'];
                } else {
                    $tensao_camada_2 = 0;
                }

                if (isset($_POST['fieira_formato_camada_2'])) {
                    $fieira_formato_camada_2 =     $_POST['fieira_formato_camada_2'];
                } else {
                    $fieira_formato_camada_2 = 0;
                }

                if (isset($_POST['fieira_compacto_camada_2'])) {
                    $fieira_compacto_camada_2 =     $_POST['fieira_compacto_camada_2'];
                } else {
                    $fieira_compacto_camada_2 = 0;
                }





                  /////////////////////////////////////////////////////////////
                //////            camada 3     //////////////////////////////

                if (isset($_POST['fios_camada_3'])) {
                    $fios_camada_3 =     $_POST['fios_camada_3'];
                } else {
                    $fios_camada_3 = 0;
                }

                if (isset($_POST['paso_min_camada_3'])) {
                    $paso_min_camada_3 =     $_POST['paso_min_camada_3'];
                } else {
                    $paso_min_camada_3 = 0;
                }

                if (isset($_POST['paso_max_camada_3'])) {
                    $paso_max_camada_3 =     $_POST['paso_max_camada_3'];
                } else {
                    $paso_max_camada_3 = 0;
                }

                if (isset($_POST['diametro_min_camada_3'])) {
                    $diametro_min_camada_3 =     $_POST['diametro_min_camada_3'];
                } else {
                    $diametro_min_camada_3 = 0;
                }

                if (isset($_POST['diametro_max_camada_3'])) {
                    $diametro_max_camada_3 =     $_POST['diametro_max_camada_3'];
                } else {
                    $diametro_max_camada_3 = 0;
                }

                if (isset($_POST['sentido_camada_3'])) {
                    $sentido_camada_3 =     $_POST['sentido_camada_3'];
                } else {
                    $sentido_camada_3 = '';
                }

                if (isset($_POST['tensao_camada_3'])) {
                    $tensao_camada_3 =     $_POST['tensao_camada_3'];
                } else {
                    $tensao_camada_3 = 0;
                }

                if (isset($_POST['fieira_formato_camada_3'])) {
                    $fieira_formato_camada_3 =     $_POST['fieira_formato_camada_3'];
                } else {
                    $fieira_formato_camada_3 = 0;
                }

                if (isset($_POST['fieira_compacto_camada_3'])) {
                    $fieira_compacto_camada_3 =     $_POST['fieira_compacto_camada_3'];
                } else {
                    $fieira_compacto_camada_3 = 0;
                }





                  /////////////////////////////////////////////////////////////
                //////            camada 4     //////////////////////////////

                if (isset($_POST['fios_camada_4'])) {
                    $fios_camada_4 =     $_POST['fios_camada_4'];
                } else {
                    $fios_camada_4 = 0;
                }

                if (isset($_POST['paso_min_camada_4'])) {
                    $paso_min_camada_4 =     $_POST['paso_min_camada_4'];
                } else {
                    $paso_min_camada_4 = 0;
                }

                if (isset($_POST['paso_max_camada_4'])) {
                    $paso_max_camada_4 =     $_POST['paso_max_camada_4'];
                } else {
                    $paso_max_camada_4 = 0;
                }

                if (isset($_POST['diametro_min_camada_4'])) {
                    $diametro_min_camada_4 =     $_POST['diametro_min_camada_4'];
                } else {
                    $diametro_min_camada_4 = 0;
                }

                if (isset($_POST['diametro_max_camada_4'])) {
                    $diametro_max_camada_4 =     $_POST['diametro_max_camada_4'];
                } else {
                    $diametro_max_camada_4 = 0;
                }

                if (isset($_POST['sentido_camada_4'])) {
                    $sentido_camada_4 =     $_POST['sentido_camada_4'];
                } else {
                    $sentido_camada_4 = '';
                }

                if (isset($_POST['tensao_camada_4'])) {
                    $tensao_camada_4 =     $_POST['tensao_camada_4'];
                } else {
                    $tensao_camada_4 = 0;
                }

                if (isset($_POST['fieira_formato_camada_4'])) {
                    $fieira_formato_camada_4 =     $_POST['fieira_formato_camada_4'];
                } else {
                    $fieira_formato_camada_4 = 0;
                }

                if (isset($_POST['fieira_compacto_camada_4'])) {
                    $fieira_compacto_camada_4 =     $_POST['fieira_compacto_camada_4'];
                } else {
                    $fieira_compacto_camada_4 = 0;
                }

///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////


if (isset($_POST['tempo_carga'])) {
    $tempo_carga =     $_POST['tempo_carga'];
} else {
    $tempo_carga = 0;
}

if (isset($_POST['tempo_recolha'])) {
    $tempo_recolha =     $_POST['tempo_recolha'];
} else {
    $tempo_recolha = 0;
}

if (isset($_POST['massa_linear_max'])) {
    $massa_linear_max =     $_POST['massa_linear_max'];
} else {
    $massa_linear_max = 0;
}

if (isset($_POST['massa_linear_min'])) {
    $massa_linear_min =     $_POST['massa_linear_min'];
} else {
    $massa_linear_min = 0;
}




if (isset($_POST['velocidade_cn'])) {
    $velocidade_cn =     $_POST['velocidade_cn'];
} else {
    $velocidade_cn = 0;
}

if (isset($_POST['bobine_recolha_cn'])) {
    $bobine_recolha_cn =     $_POST['bobine_recolha_cn'];
} else {
    $bobine_recolha_cn = '';
}

if (isset($_POST['passo_bobinador'])) {
    $passo_bobinador =     $_POST['passo_bobinador'];
} else {
    $passo_bobinador = 0;
}

if (isset($_POST['cabeca'])) {
    $cabeca =     $_POST['cabeca'];
} else {
    $cabeca = '';
}

if (isset($_POST['lubrificacao'])) {
    $lubrificacao =     $_POST['lubrificacao'];
} else {
    $lubrificacao = '';
}


if (isset($_POST['outros_parametros_cn'])) {
    $outros_parametros_cn =     $_POST['outros_parametros_cn'];
} else {
    $outros_parametros_cn = '';
}

if (isset($_POST['observacoes_cn'])) {
    $observacoes_cn =     $_POST['observacoes_cn'];
} else {
    $observacoes_cn = '';
}





 $total_bobines_alimentacao_cn  =  $fios_camada_1+  $fios_camada_2 +  $fios_camada_3 +  $fios_camada_4;

             
                
  $tempo_minutos_cn  =    ($metros_pedidos_cn / $velocidade_cn) + $tempo_carga + $tempo_recolha;





      //  verificar  condicionalidades do numero de bobines e respectivas máquinas

      if($total_bobines_alimentacao_cn > 7 && $maquina_cn == "CN 1 Bema" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 1 Bema suporta apenas 7 Bobines';
     }

     if($total_bobines_alimentacao_cn > 61 && $maquina_cn == "CN 5 Liga" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 5 Liga suporta apenas 61 Bobines';
     }

     if($total_bobines_alimentacao_cn > 61 && $maquina_cn == "CN 7 Liga" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 7 Liga suporta apenas 61 Bobines';
     }

     if($total_bobines_alimentacao_cn > 37 && $maquina_cn == "CN 6" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 6 suporta apenas 37 Bobines';
     }

     if($total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 4 Caballé"
      ||$total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 2 Caballé"
     || $total_bobines_alimentacao_cn > 19 && $maquina_cn == "CN 3 Caballé" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp  Caballé Suporta apenas 19 Bobines';
     }

     if($total_bobines_alimentacao_cn > 54 && $maquina_cn == "CN 8 Portier" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 8 Portier suporta apenas 54 Bobines';
     }

     if($total_bobines_alimentacao_cn > 7 && $maquina_cn == "CN 9 Aluminio e Cobre" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 9 Aluminio e Cobre suporta apenas 7 canecos';
     }
     

     if($total_bobines_alimentacao_cn > 91 && $maquina_cn == "CN 14 Flynca" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 14 Flynca suporta apenas 91 Bobines';
     }
     

    

     if($total_bobines_alimentacao_cn > 80 && $maquina_cn == "CI 3 Queeins" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 3 Queeins suporta apenas 80 Bobines';
     }
     
     if($total_bobines_alimentacao_cn > 72 && $maquina_cn == "CI 4 Flynca Isolados" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 4 Flynca Isolados suporta apenas 36 Bobines e 72 fios';
     }
     

     if($total_bobines_alimentacao_cn > 36 && $maquina_cn == "CI 5 Brondel" ){
        $erro_cableadoras = true; 
        $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 5 Brondel suporta apenas 36 Bobines';
     }
     
     

    



    
               
  

        //     $parametros = [//defenir os parametros
        //         ':produto_cn' => $produto_cn,
        //         ':diametro_cn' => $diametro_cn,
        //         ':material_cn' => $material_cn,
        //         ':metros_pedidos_cn' => $metros_pedidos_cn,
        //         ':maquina_cn' => $maquina_cn
        //     ];
    
        //     $dtemp = $gestor->EXE_QUERY('SELECT  produto_cn, diametro_cn, material_cn, metros_pedidos_cn, maquina_cn
        //                                  FROM soli_cn
        //                                  WHERE produto_cn = :produto_cn AND diametro_cn = :diametro_cn AND material_cn = :material_cn
        //                                  AND metros_pedidos_cn = :metros_pedidos_cn AND maquina_cn = :maquina_cn', $parametros);
        //     if(count($dtemp)!=0){
        //         $erro_cableadoras = true; 
        //         $mensagem_cableadoras = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Já existe um registo com estes parâmetros. </span>
        //            ';
        //           //  <div class="text-center mt-3 mb-3">
        //           //  <a href="?a=produtos_adicionar_index" class="btn btn-primary btn-size-100 sombra">Voltar</a>
        //           //  </div>
                
        //    }



 
            //guardar na base de dados
            if(!$erro_cableadoras){
                $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
                  
                   
                    ':id_colaborador'                => $_SESSION['id_colaborador'],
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
                    ':atualizado_em'            => DATAS::DataHoraAtualBD(),
                    ':efectuado_em'             => DATAS::DataHoraAtualBD()

                ];

                // print_r($parametros);
                // exit();
    
    
                 //iserir os dados do novo utilizador na bd
                $gestor->EXE_NON_QUERY('  
                    INSERT INTO soli_cn
                        (id_colaborador, produto_cn, maquina_cn, destino_cn, diametro_fio_cn, diametro_cn, diametro_largura, diametro_altura, 
                        metros_pedidos_cn,
                        material_cn, duro_cn, bloqueado,
                        fios_camada_1, paso_min_camada_1, paso_max_camada_1, diametro_min_camada_1,
                        diametro_max_camada_1, sentido_camada_1, tensao_camada_1, fieira_formato_camada_1,
                        fieira_compacto_camada_1, fios_camada_2, paso_min_camada_2, paso_max_camada_2,
                        diametro_min_camada_2, diametro_max_camada_2, sentido_camada_2,
                        tensao_camada_2, fieira_formato_camada_2, fieira_compacto_camada_2, fios_camada_3,
                        paso_min_camada_3, paso_max_camada_3, diametro_min_camada_3, diametro_max_camada_3, sentido_camada_3,
                        tensao_camada_3, fieira_formato_camada_3, fieira_compacto_camada_3, fios_camada_4,
                        paso_min_camada_4, paso_max_camada_4, diametro_min_camada_4, diametro_max_camada_4, sentido_camada_4,
                        tensao_camada_4, fieira_formato_camada_4, fieira_compacto_camada_4, massa_linear_max, massa_linear_min, 
                        tempo_carga, tempo_recolha,
                        velocidade_cn, bobine_recolha_cn, passo_bobinador, cabeca,
                        lubrificacao, total_bobines_alimentacao_cn, tempo_minutos_cn, outros_parametros_cn,
                        observacoes_cn, atualizado_em, efectuado_em)
                    VALUES
                        (:id_colaborador, :produto_cn, :maquina_cn, :destino_cn, :diametro_fio_cn, :diametro_cn, :diametro_largura, :diametro_altura, 
                         :metros_pedidos_cn,
                         :material_cn, :duro_cn, :bloqueado,
                        :fios_camada_1, :paso_min_camada_1, :paso_max_camada_1, :diametro_min_camada_1,
                        :diametro_max_camada_1, :sentido_camada_1, :tensao_camada_1, :fieira_formato_camada_1,
                        :fieira_compacto_camada_1, :fios_camada_2, :paso_min_camada_2, :paso_max_camada_2,
                        :diametro_min_camada_2, :diametro_max_camada_2, :sentido_camada_2,
                        :tensao_camada_2, :fieira_formato_camada_2, :fieira_compacto_camada_2, :fios_camada_3,
                        :paso_min_camada_3, :paso_max_camada_3, :diametro_min_camada_3, :diametro_max_camada_3, :sentido_camada_3,
                        :tensao_camada_3, :fieira_formato_camada_3, :fieira_compacto_camada_3, :fios_camada_4,
                        :paso_min_camada_4, :paso_max_camada_4, :diametro_min_camada_4, :diametro_max_camada_4, :sentido_camada_4,
                        :tensao_camada_4, :fieira_formato_camada_4, :fieira_compacto_camada_4, :massa_linear_max, :massa_linear_min,
                         :tempo_carga, :tempo_recolha,
                        :velocidade_cn, :bobine_recolha_cn, :passo_bobinador, :cabeca,
                        :lubrificacao, :total_bobines_alimentacao_cn, :tempo_minutos_cn, :outros_parametros_cn,
                        :observacoes_cn, :atualizado_em, :efectuado_em)
                    ',$parametros);
                
    

                   
    
                  // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
                  funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_cn. ' em '.$material_cn.', da máquina, '  .$maquina_cn. '.', $_SESSION['nome_colaborador']);
                  funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_cn. ' em '.$material_cn.', da máquina, '  .$maquina_cn. '.', $_SESSION['nome_colaborador']);
                  
                  $sucesso = true;

                 

                    //apresentar um alerta de sucesso
                 echo '<div class="alert alert-success text-center sombra">
                 <i class="fas fa-smile-wink h1"> </i>
                  &nbsp <span class="h4"> Nova ordem adicionado com sucesso.</span><br>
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



               if ($erro_cableadoras) {
                   echo '<div class="container">
                   <div class="row justify-content-center">
                       <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
                          <div class="text-center">  
                             <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
                             <p class="text-center text-danger h5">
                               '. $mensagem_cableadoras .'</p> 
                              <a href="?a=inicio&area_expandida2=show" class="btn btn-primary btn-size-150 shadow">
                              <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                           </div>
                       
                       </div>        
                   </div>
               </div> ';
                  return false;
               }
         
         
      

   
     
            
        }// fim request method









            //==============================================================================================
        } else{
    include('inc/sem_permissao.php');
     }// fim permissão



        ?>