     <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->



                        <!-- // A logica encontra_se no index da web geral junto aos formulários -->



        <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->





    <?php  
        
    



        // verificar a sessão por segurança impede a entrada através da URL
            if(!isset($_SESSION['a'])){
                exit();
            }
        
        
        
        
        
        // Zona do script do form -->

        $gestor = new cl_gestorBD();
        $erro = false;
        $sucesso = false;
        $mensagem = '';
        $numero =  $_SESSION['numero'];
        $id_colaborador =  $_SESSION['id_colaborador'];

  
    
    
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
     
        
    
            //fazer switch com os varios diametros

            $metro_peso = 0;


            $produto = '';
            $maquina  = '';
            $diametro  = 0;
            $metros_pedidos  = 0;
            $duro  = '';
            $metros_nucleo  = 0;
            $nucleo  = 0;
            $total_bobines  =  0;
            $total_metros   =  0;
            $total_quilos  = 0;
            $tempo_segundos  = 0;
            $fieira_final  = 0;
            $metros_1 = 0;
            $camada_1 = 0;
            $metros_2 = 0;
            $camada_2 = 0;
            $metros_3 = 0;
            $camada_3 = 0;
            $metros_4 = 0;
            $camada_4 = 0;
            $metros_5 = 0;
            $camada_5 = 0;

            $fieira_1  = 0;
            $fieira_2  = 0;
            $fieira_3  = 0;
            $fieira_4  = 0;
            $fieira_5  = 0;
            $fieira_6  = 0;
            $fieira_7  = 0;
            $fieira_8  = 0;
            $fieira_9  = 0;
            $fieira_10  = 0;
            $fieira_11 = 0;
            $fieira_12 = 0;
            $fieira_13 = 0;
            $fieira_14 = 0;
            $fieira_15  = 0;
            $total_fieiras  = 0;
            $metros_paragem  = 0;
            $outros_parametros  = '';
            $observacoes  = '';

            if (isset($_POST['text_produto'])) {
              $produto = $_POST['text_produto'];
           }else{
            $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Produto.</span>';
           }

            if (isset($_POST['text_duro'])) {
                $duro = $_POST['text_duro'];
            }else{
              $duro = 'no';
            }

        
            if (isset($_POST['text_diametro'])) {
              $diametro =    $_POST['text_diametro'];
           }else{
               if( $diametro == 0){
            $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Preencha o campo Diametro.</span>';
            }
           }

           
              if (isset($_POST['fieira_final'])) {
                $fieira_final =    $_POST['fieira_final'];
             }else{
                if( $fieira_final == 0){
             $erro = true; 
                 $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Preencha o campo da fieira final.</span>';
             }
            }


          
            if (isset($_POST['destino'])) {
                $destino =     $_POST['destino'];
            }else{
               
                $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em destino .</span>';
            
            }
        


        
          if (isset($_POST['check_maquina'])) {
              $maquina =     $_POST['check_maquina'];
          }else{
              $erro = true; 
              $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em máquina .</span>';
          }


          if (isset($_POST['text_material'])) {
            $material =     $_POST['text_material'];
        }elseif($material == ''){
            $erro = true; 
            $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em material .</span>';
        }
       

           

      

           
           



            if (isset($_POST['velocidade'])) {
                $velocidade =     $_POST['velocidade'];
            }

           


            if (isset($_POST['text_metros_pedidos'])) {
              $metros_pedidos =     $_POST['text_metros_pedidos'];
            }
           
            

               
             



                /////////////////////////////////////////////////////////////
                //////            camadas       //////////////////////////////

                if (isset($_POST['bobines_nucleo'])) {
                    $nucleo =     $_POST['bobines_nucleo'];
                } else {
                    $nucleo = 0;
                }

                if (isset($_POST['nucleo_metros'])) {
                    $metros_nucleo =     $_POST['nucleo_metros'];
                } else {
                    $metros_nucleo = 0;
                }



                if (isset($_POST['bobines_camada_1'])) {
                    $camada_1 =     $_POST['bobines_camada_1'];
                } else {
                    $camada_1 = 0;
                }

                if (isset($_POST['bobines_camada_2'])) {
                    $camada_2 =     $_POST['bobines_camada_2'];
                } else {
                    $camada_2 = 0;
                }

                if (isset($_POST['bobines_camada_3'])) {
                    $camada_3 =     $_POST['bobines_camada_3'];
                } else {
                    $camada_3 = 0;
                }

                if (isset($_POST['bobines_camada_4'])) {
                    $camada_4 =     $_POST['bobines_camada_4'];
                } else {
                    $camada_4 = 0;
                }

                if (isset($_POST['bobines_camada_5'])) {
                    $camada_5 =     $_POST['bobines_camada_5'];
                } else {
                    $camada_5 = 0;
                }
          
                if (isset($_POST['camada_metros_1'])) {
                    $metros_1 =     $_POST['camada_metros_1'];
                } else {
                    $metros_1 = 0;
                }

                if (isset($_POST['camada_metros_2'])) {
                    $metros_2 =     $_POST['camada_metros_2'];
                } else {
                    $metros_2 = 0;
                }


                if (isset($_POST['camada_metros_3'])) {
                    $metros_3 =     $_POST['camada_metros_3'];
                } else {
                    $metros_3 = 0;
                }

                if (isset($_POST['camada_metros_4'])) {
                    $metros_4 =     $_POST['camada_metros_4'];
                } else {
                    $metros_4 = 0;
                }

                if (isset($_POST['camada_metros_5'])) {
                    $metros_5 =     $_POST['camada_metros_5'];
                } else {
                    $metros_5 = 0;
                }


                /////////////////////////////////////////////////////////////
                //////             fieiras    //////////////////////////////


                if (isset($_POST['fieira_1'])) {
                    $fieira_1 =     $_POST['fieira_1'];
                  if($fieira_1 >0)
                    $total_fieiras++;
                } else {
                    $fieira_1 = 0;
                }

          
                if (isset($_POST['fieira_2'])) {
                    $fieira_2 =     $_POST['fieira_2'];
                    if($fieira_2 >0)
                    $total_fieiras++;
                } else {
                    $fieira_2 = 0;
                }

          
                if (isset($_POST['fieira_3'])) {
                    $fieira_3 =     $_POST['fieira_3'];
                    if($fieira_3 >0)
                    $total_fieiras++;
                } else {
                    $fieira_3 = 0;
                }

          
                if (isset($_POST['fieira_4'])) {
                    $fieira_4 =     $_POST['fieira_4'];
                    if($fieira_4 >0)
                    $total_fieiras++;
                } else {
                    $fieira_4 = 0;
                }

          
                if (isset($_POST['fieira_5'])) {
                    $fieira_5 =     $_POST['fieira_5'];
                    if($fieira_5 >0)
                    $total_fieiras++;
                } else {
                    $fieira_5 = 0;
                }

          
                if (isset($_POST['fieira_6'])) {
                    $fieira_6 =     $_POST['fieira_6'];
                    if($fieira_6 >0)
                    $total_fieiras++;
                } else {
                    $fieira_6 = 0;
                }

          
                if (isset($_POST['fieira_7'])) {
                    $fieira_7 =     $_POST['fieira_7'];
                    if($fieira_7 >0)
                    $total_fieiras++;
                } else {
                    $fieira_7 = 0;
                }

          
                if (isset($_POST['fieira_8'])) {
                    $fieira_8 =     $_POST['fieira_8'];
                    if($fieira_8 >0)
                    $total_fieiras++;
                } else {
                    $fieira_8 = 0;
                }

          
                if (isset($_POST['fieira_9'])) {
                    $fieira_9 =     $_POST['fieira_9'];
                    if($fieira_9 >0)
                    $total_fieiras++;
                } else {
                    $fieira_9 = 0;
                }

          
                if (isset($_POST['fieira_10'])) {
                    $fieira_10 =     $_POST['fieira_10'];
                    if($fieira_10 >0)
                    $total_fieiras++;
                } else {
                    $fieira_10 = 0;
                }

          
                if (isset($_POST['fieira_11'])) {
                    $fieira_11 =     $_POST['fieira_11'];
                    if($fieira_11 >0)
                    $total_fieiras++;
                } else {
                    $fieira_11 = 0;
                }

          
                if (isset($_POST['fieira_12'])) {
                    $fieira_12 =     $_POST['fieira_12'];
                    if($fieira_12 >0)
                    $total_fieiras++;
                } else {
                    $fieira_12 = 0;
                }

          
                if (isset($_POST['fieira_13'])) {
                    $fieira_13 =     $_POST['fieira_13'];
                    if($fieira_13 >0)
                    $total_fieiras++;
                } else {
                    $fieira_13 = 0;
                }

          
                if (isset($_POST['fieira_14'])) {
                    $fieira_14 =     $_POST['fieira_14'];
                    if($fieira_14 >0)
                    $total_fieiras++;
                } else {
                    $fieira_14 = 0;
                }

          
                if (isset($_POST['fieira_15'])) {
                    $fieira_15 =     $_POST['fieira_15'];
                    if($fieira_15 >0)
                    $total_fieiras++;
                } else {
                    $fieira_15 = 0;
                }

                //////////////////////////////////////////////////////
                //////////////////////////////////////////////////////

                if (isset($_POST['metros_paragem'])) {
                    $metros_paragem =     $_POST['metros_paragem'];
                } else {
                    $metros_paragem = 0;
                }


                if (isset($_POST['outros_parametros'])) {
                    $outros_parametros =     $_POST['outros_parametros'];
                } else {
                    $outros_parametros = '';
                }

                if (isset($_POST['text_observacoes'])) {
                    $observacoes =     $_POST['text_observacoes'];
                } else {
                    $observacoes = '';
                }



                $total_bobines  =  $nucleo + $camada_1+  $camada_2 +  $camada_3 +  $camada_4 +  $camada_5;

                $total_metros   =  ($metros_nucleo * $nucleo) + 
                                        ($metros_1 * $camada_1) +  
                                        ($metros_2 * $camada_2) +  
                                        ($metros_3 * $camada_3) +  
                                        ($metros_4 * $camada_4) +  
                                        ($metros_5 * $camada_5) ; 




                //  verificar  condicionalidades do numero de bobines e respectivas máquinas

                if($total_bobines > 7 && $destino == "CN 1 Bema" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 1 Bema suporta apenas 7 Bobines';
                 }

                 if($total_bobines > 36 && $destino == "CI 4 Flynca Isolados" ){
                    $erro = true; 
                    $mensagem = ' <i class="fas fa-sad-tear h1"></i> &nbsp CI 4 Flynca isolados suporta apenas 36 Bobines';
                 }

                 if($total_bobines > 37 && $destino == "CN 5 Liga" ){
                    $erro = true; 
                    $mensagem = 'CN 5 Liga suporta apenas 37 Bobines';
                 }

                 if($total_bobines > 37 && $destino == "CN 6" ){
                    $erro = true; 
                    $mensagem = ' <i class="fas fa-sad-tear h1"></i> &nbsp CN 6 suporta apenas 37 Bobines';
                 }
                 if($total_bobines > 37 && $destino == "CN 4 Caballé" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 4 Caballé suporta apenas 37 Bobines';
                 }

                 if($total_bobines > 37 && $destino == "CN 8 Portier" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 8 Portier suporta apenas 37 Bobines';
                 }

                 if($total_bobines > 7 && $destino == "CN 9 Aluminio e Cobre" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 9 Aluminio e Cobre suporta apenas 7 Bobines';
                 }

                 if($total_bobines > 91 && $destino == "CN 14 Flynca" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 14 Flynca suporta apenas 91 Bobines';
                 }

                 if($total_bobines > 80 && $destino == "CI 3 Queeins" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 3 Queeins suporta apenas 80 Bobines';
                 }

                 if($total_bobines > 32 && $destino == "CI 5 Brondel" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 5 Brondel suporta apenas 32 Bobines';
                 }




                 if($maquina == 'TR 1 DMC' && $material == "cobre" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 1 DMC não trefila cobre';
                 }

                 if($maquina == 'TR 2 Samps' && $material == "cobre" || $maquina == 'TR 2 Samps' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 2 Samps só trefila Alumínio';
                 }
                 if($maquina == 'TR 3 Samps' && $material == "cobre" || $maquina == 'TR 3 Samps' &&  $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 3 Samps só trefila Alumínio';
                 }
                 if($maquina == 'TR 4 Samps' && $material == "cobre" || $maquina == 'TR 4 Samps' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 4 Samps só trefila Alumínio';
                 }
                 if($maquina == 'TR 5 Liga' && $material == "cobre" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 5 Liga não trefila cobre';
                 }
                 if($maquina == 'TR 8 Liga' && $material == "cobre" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 8 Liga não trefila cobre';
                 }
                 if($maquina == 'TR 9 Aluminio' && $material == "cobre" || $maquina == 'TR 9 Aluminio' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 9 Aluminio só trefila Alumínio';
                 }
                 if($maquina == 'TR 10 Aluminio' && $material == "cobre" || $maquina == 'TR 10 Aluminio' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 10 Aluminio só trefila Alumínio';
                 }
                 if($maquina == 'TR 12 Liga' && $material == "cobre" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 12 Liga não trefila cobre';
                 }







                 if($maquina == 'TR 6 Cobre' && $material == "aluminio" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 6 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 7 Cobre' && $material == "aluminio" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 7 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 11 Cobre' && $material == "aluminio" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 11 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 13 Cobre' && $material == "aluminio" ){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 13 Cobre só trefila cobre';
                 }


                 if($maquina == 'TR 6 Cobre' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 6 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 7 Cobre' &&  $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 7 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 11 Cobre' && $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 11 Cobre só trefila cobre';
                 }

                 if($maquina == 'TR 13 Cobre' &&  $material == "liga"){
                    $erro = true; 
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 13 Cobre só trefila cobre';
                 }







                if ($material == 'cobre') {
                    $total_quilos  =  funcoes::calculaKilosMetrosCobre($diametro, $total_metros);

                    if ($maquina == 'TR 13 Cobre') {
                        $total_quilos * 2;
                    }
                }

                

                if ($material == 'aluminio') {
                    $total_quilos  =  funcoes::calculaKilosMetrosAluminio($diametro, $total_metros);
                }

                if ($material == 'liga') {
                    $total_quilos  =  funcoes::calculaKilosMetrosLiga($diametro, $total_metros);
                }
                
                $tempo_segundos  =    $total_metros / $velocidade;



        
    
            //------------------------------------------------------
            // verifica os dados na base de dados
    
            //------------------------------------------------------
            // verfica se existe utilizador com nome igual
            $parametros = [//defenir os parametros
                ':produto' => $produto,
                ':diametro' => $diametro,
                ':material' => $material,
                ':metros_pedidos' => $metros_pedidos,
                ':maquina' => $maquina
            ];
    
            $dtemp = $gestor->EXE_QUERY('SELECT  produto, diametro, material, metros_pedidos, maquina
                                         FROM soli_tr
                                         WHERE produto = :produto AND diametro = :diametro AND maquina = :maquina
                                         AND material = :material AND metros_pedidos = :metros_pedidos', $parametros);
            if(count($dtemp)!=0){
                $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Já existe um registo com estes parâmetros. </span>
                   ';
                  //  <div class="text-center mt-3 mb-3">
                  //  <a href="?a=produtos_adicionar_index" class="btn btn-primary btn-size-100 sombra">Voltar</a>
                  //  </div>
                
            }



 
            //guardar na base de dados
            if(!$erro){
                $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
                  
                   
                    ':id_colaborador'          => $_SESSION['id_colaborador'],
                    ':produto'                 => $produto,
                    ':diametro'                => $diametro,
                    ':metros_pedidos'          => $metros_pedidos,
                    ':maquina'                 => $maquina,
                    ':duro'                    => $duro,
                    ':material'                => $material,
                    ':metros_nucleo'           => $metros_nucleo,
                    ':nucleo'                  => $nucleo,
                    ':camada_1'                => $camada_1,
                    ':metros_1'                => $metros_1,
                    ':camada_2'                => $camada_2,
                    ':metros_2'                => $metros_2,
                    ':camada_3'                => $camada_3,
                    ':metros_3'                => $metros_3,
                    ':camada_4'                => $camada_4,
                    ':metros_4'                => $metros_4,
                    ':camada_5'                => $camada_5,
                    ':metros_5'                => $metros_5,
                    ':total_bobines'           => $total_bobines,
                    ':tempo_segundos'          => $tempo_segundos,
                    ':total_quilos'            => $total_quilos,
                    ':fieira_final'            => $fieira_final,
                    ':fieira_1'                => $fieira_1,
                    ':fieira_2'                => $fieira_2,
                    ':fieira_3'                => $fieira_3,
                    ':fieira_4'                => $fieira_4,
                    ':fieira_5'                => $fieira_5,
                    ':fieira_6'                => $fieira_6,
                    ':fieira_7'                => $fieira_7,
                    ':fieira_8'                => $fieira_8,
                    ':fieira_9'                => $fieira_9,
                    ':fieira_10'               => $fieira_10,
                    ':fieira_11'               => $fieira_11,
                    ':fieira_12'               => $fieira_12,
                    ':fieira_13'               => $fieira_13,
                    ':fieira_14'               => $fieira_14,
                    ':fieira_15'               => $fieira_15,
                    ':total_fieiras'           => $total_fieiras,
                    ':metros_paragem'          => $metros_paragem,
                    ':velocidade'              => $velocidade,
                    ':destino'                 => $destino,
                    ':outros_parametros'       => $outros_parametros,
                    ':observacoes'             => $observacoes,
                    'atualizado_em'            => DATAS::DataHoraAtualBD(),
                    'efectuado_em'             => DATAS::DataHoraAtualBD()

                ];

                // print_r($parametros);
                // exit();
    
    
                 //iserir os dados do novo utilizador na bd
                $gestor->EXE_NON_QUERY('  
                    INSERT INTO soli_tr
                        (id_colaborador, produto, diametro, metros_pedidos, maquina, duro, material, 
                        metros_nucleo, nucleo, camada_1, metros_1,
                        camada_2, metros_2, camada_3, metros_3,
                        camada_4, metros_4, camada_5, metros_5,
                        total_bobines, tempo_segundos, total_quilos,
                        fieira_final, fieira1, fieira2, fieira3,
                        fieira4, fieira5, fieira6, fieira7, fieira8,
                        fieira9, fieira10, fieira11, fieira12,
                        fieira13, fieira14, fieira15, total_fieiras, metros_paragem,
                        velocidade, destino, outros_parametros, observacoes,
                        atualizado_em, efectuado_em)
                    VALUES
                        (:id_colaborador, :produto, :diametro, :metros_pedidos, :maquina, :duro, :material, 
                        :metros_nucleo, :nucleo, :camada_1, :metros_1,
                        :camada_2, :metros_2, :camada_3, :metros_3,
                        :camada_4, :metros_4, :camada_5, :metros_5,
                        :total_bobines, :tempo_segundos, :total_quilos,
                        :fieira_final, :fieira_1, :fieira_2, :fieira_3,
                        :fieira_4, :fieira_5, :fieira_6, :fieira_7, :fieira_8,
                        :fieira_9, :fieira_10, :fieira_11, :fieira_12,
                        :fieira_13, :fieira_14, :fieira_15, :total_fieiras, :metros_paragem,
                        :velocidade, :destino, :outros_parametros, :observacoes,
                        :atualizado_em, :efectuado_em)
                    ',$parametros);
                
    

                   
    
                  // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
                  funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$diametro. ' de '  .$material. '.', $_SESSION['nome_colaborador']);
                  
                  $sucesso = true;

                 
                
               }// fim de if !erro

             
     
            
        }// fim request method

     

?>










