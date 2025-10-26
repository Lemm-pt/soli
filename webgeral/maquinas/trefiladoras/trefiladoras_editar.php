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
        funcoes::Permissao(4) ||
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
                      SELECT * FROM soli_tr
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
  $dados_ordem = $gestor->EXE_QUERY('SELECT * FROM soli_tr
                           WHERE id_ordem = :id_ordem', $parametros);
             
 //verifica se existem dados do produto  
 if(count($dados_ordem) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
     $erro = true;
     $mensagem = ' <br> Não foram encontrados produtos com estes parâmetros.';
 }          
}
   

  





  if($_SERVER['REQUEST_METHOD'] == 'POST'){

 


        $produto = '';
        $maquina  = '';
        $diametro  = 0;
        $metros_pedidos  = 0;
        $duro  = '';
        $metros_nucleo  = 0;
        $nucleo  = 0;
        $total_bobines  =  0;
        $total_metros   =  0;
      
        $tempo_segundos  = 0;
        $tempo_carga_tr  = 0;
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
        $bailarina  = 0;
        $outros_parametros  = '';
        $observacoes  = '';

        if (isset($_POST['text_produto'])) {
          $produto = $_POST['text_produto'];
       }else{
        $produto = $dados_ordem[0]['produto'];
       }

        if (isset($_POST['text_duro'])) {
            $duro = $_POST['text_duro'];
        }else{
          $duro = 'no';
        }

    
        if (isset($_POST['text_diametro'])) {
          $diametro =    $_POST['text_diametro'];
       }else{
          $diametro = $dados_ordem[0]['diametro'];
      
       }

       
          if (isset($_POST['fieira_final'])) {
            $fieira_final =    $_POST['fieira_final'];
         }else{
          $fieira_final = $dados_ordem[0]['fieira_final'];
        
        }


      
        if (isset($_POST['destino'])) {
            $destino =     $_POST['destino'];
        }else{
           
          $destino = $dados_ordem[0]['destino'];
        
        }
    


    
      if (isset($_POST['check_maquina'])) {
          $maquina =     $_POST['check_maquina'];
      }else{
        $maquina = $dados_ordem[0]['maquina'];
      }


      if (isset($_POST['text_material'])) {
        $material =     $_POST['text_material'];
    }else{
      $material = $dados_ordem[0]['material'];
    
    }
   

       

  

       
       



        if (isset($_POST['velocidade'])) {
            $velocidade =     $_POST['velocidade'];
        }else{
          $velocidade = $dados_ordem[0]['velocidade'];
        
        }

       


        if (isset($_POST['text_metros_pedidos'])) {
          $metros_pedidos =     $_POST['text_metros_pedidos'];
        }else{
          $metros_pedidos = $dados_ordem[0]['metros_pedidos'];
        
        }

        if (isset($_POST['bailarina'])) {
            $bailarina =     $_POST['bailarina'];
          }else{
            $bailarina = $dados_ordem[0]['bailarina'];
          
          }
       
        

           
         



            /////////////////////////////////////////////////////////////
            //////            camadas       //////////////////////////////

            if (isset($_POST['bobines_nucleo'])) {
                $nucleo =     $_POST['bobines_nucleo'];
            } else {
                $nucleo = $dados_ordem[0]['nucleo'];
            }

            if (isset($_POST['nucleo_metros'])) {
                $metros_nucleo =     $_POST['nucleo_metros'];
            } else {
                $metros_nucleo = $dados_ordem[0]['metros_nucleo'];
            }



            if (isset($_POST['bobines_camada_1'])) {
                $camada_1 =     $_POST['bobines_camada_1'];
            } else {
                $camada_1 = $dados_ordem[0]['camada_1'];
            }

            if (isset($_POST['bobines_camada_2'])) {
                $camada_2 =     $_POST['bobines_camada_2'];
            } else {
                $camada_2 = $dados_ordem[0]['camada_2'];
            }

            if (isset($_POST['bobines_camada_3'])) {
                $camada_3 =     $_POST['bobines_camada_3'];
            } else {
                $camada_3 = $dados_ordem[0]['camada_3'];
            }

            if (isset($_POST['bobines_camada_4'])) {
                $camada_4 =     $_POST['bobines_camada_4'];
            } else {
                $camada_4 = $dados_ordem[0]['camada_4'];
            }

            if (isset($_POST['bobines_camada_5'])) {
                $camada_5 =     $_POST['bobines_camada_5'];
            } else {
                $camada_5 = $dados_ordem[0]['camada_5'];
            }
      
            if (isset($_POST['camada_metros_1'])) {
                $metros_1 =     $_POST['camada_metros_1'];
            } else {
                $metros_1 = $dados_ordem[0]['metros_1'];
            }

            if (isset($_POST['camada_metros_2'])) {
                $metros_2 =     $_POST['camada_metros_2'];
            } else {
                $metros_2 = $dados_ordem[0]['metros_2'];
            }


            if (isset($_POST['camada_metros_3'])) {
                $metros_3 =     $_POST['camada_metros_3'];
            } else {
                $metros_3 = $dados_ordem[0]['metros_3'];
            }

            if (isset($_POST['camada_metros_4'])) {
                $metros_4 =     $_POST['camada_metros_4'];
            } else {
                $metros_4 = $dados_ordem[0]['metros_4'];
            }

            if (isset($_POST['camada_metros_5'])) {
                $metros_5 =     $_POST['camada_metros_5'];
            } else {
                $metros_5 = $dados_ordem[0]['metros_5'];
            }


            /////////////////////////////////////////////////////////////
            //////             fieiras    //////////////////////////////


            if (isset($_POST['fieira_1'])) {
                $fieira_1 =     $_POST['fieira_1'];
              if($fieira_1 >0)
                $total_fieiras++;
            } else {
                $fieira_1 = $dados_ordem[0]['fieira1'];
            }

      
            if (isset($_POST['fieira_2'])) {
                $fieira_2 =     $_POST['fieira_2'];
                if($fieira_2 >0)
                $total_fieiras++;
            } else {
                $fieira_2 = $dados_ordem[0]['fieira2'];
            }

      
            if (isset($_POST['fieira_3'])) {
                $fieira_3 =     $_POST['fieira_3'];
                if($fieira_3 >0)
                $total_fieiras++;
            } else {
                $fieira_3 = $dados_ordem[0]['fieira3'];
            }

      
            if (isset($_POST['fieira_4'])) {
                $fieira_4 =     $_POST['fieira_4'];
                if($fieira_4 >0)
                $total_fieiras++;
            } else {
                $fieira_4 = $dados_ordem[0]['fieira4'];
            }

      
            if (isset($_POST['fieira_5'])) {
                $fieira_5 =     $_POST['fieira_5'];
                if($fieira_5 >0)
                $total_fieiras++;
            } else {
                $fieira_5 = $dados_ordem[0]['fieira5'];
            }

      
            if (isset($_POST['fieira_6'])) {
                $fieira_6 =     $_POST['fieira_6'];
                if($fieira_6 >0)
                $total_fieiras++;
            } else {
                $fieira_6 = $dados_ordem[0]['fieira6'];
            }

      
            if (isset($_POST['fieira_7'])) {
                $fieira_7 =     $_POST['fieira_7'];
                if($fieira_7 >0)
                $total_fieiras++;
            } else {
                $fieira_7 = $dados_ordem[0]['fieira7'];
            }

      
            if (isset($_POST['fieira_8'])) {
                $fieira_8 =     $_POST['fieira_8'];
                if($fieira_8 >0)
                $total_fieiras++;
            } else {
                $fieira_8 = $dados_ordem[0]['fieira8'];
            }

      
            if (isset($_POST['fieira_9'])) {
                $fieira_9 =     $_POST['fieira_9'];
                if($fieira_9 >0)
                $total_fieiras++;
            } else {
                $fieira_9 = $dados_ordem[0]['fieira9'];
            }

      
            if (isset($_POST['fieira_10'])) {
                $fieira_10 =     $_POST['fieira_10'];
                if($fieira_10 >0)
                $total_fieiras++;
            } else {
                $fieira_10 = $dados_ordem[0]['fieira10'];
            }

      
            if (isset($_POST['fieira_11'])) {
                $fieira_11 =     $_POST['fieira_11'];
                if($fieira_11 >0)
                $total_fieiras++;
            } else {
                $fieira_11 = $dados_ordem[0]['fieira11'];
            }

      
            if (isset($_POST['fieira_12'])) {
                $fieira_12 =     $_POST['fieira_12'];
                if($fieira_12 >0)
                $total_fieiras++;
            } else {
                $fieira_12 = $dados_ordem[0]['fieira12'];
            }

      
            if (isset($_POST['fieira_13'])) {
                $fieira_13 =     $_POST['fieira_13'];
                if($fieira_13 >0)
                $total_fieiras++;
            } else {
                $fieira_13 = $dados_ordem[0]['fieira13'];
            }

      
            if (isset($_POST['fieira_14'])) {
                $fieira_14 =     $_POST['fieira_14'];
                if($fieira_14 >0)
                $total_fieiras++;
            } else {
                $fieira_14 = $dados_ordem[0]['fieira14'];
            }

      
            if (isset($_POST['fieira_15'])) {
                $fieira_15 =     $_POST['fieira_15'];
                if($fieira_15 >0)
                $total_fieiras++;
            } else {
                $fieira_15 = $dados_ordem[0]['fieira15'];
            }

            //////////////////////////////////////////////////////
            //////////////////////////////////////////////////////

            if (isset($_POST['metros_paragem'])) {
                $metros_paragem =     $_POST['metros_paragem'];
            } else {
                $metros_paragem = $dados_ordem[0]['metros_paragem'];
            }


                if (isset($_POST['tempo_carga_tr'])) {
                    $tempo_carga_tr =     $_POST['tempo_carga_tr'];
                } else {
                    $tempo_carga_tr = $dados_ordem[0]['tempo_carga_tr'];;
                }
            


            if (isset($_POST['outros_parametros'])) {
                $outros_parametros =     $_POST['outros_parametros'];
            } else {
                $outros_parametros = $dados_ordem[0]['outros_parametros'];
            }

            if (isset($_POST['text_observacoes'])) {
                $observacoes =     $_POST['text_observacoes'];
            } else {
                $observacoes = $dados_ordem[0]['observacoes'];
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
             if($total_bobines > 19 && $destino == "CN 4 Caballé" ){
                $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 4 Caballé suporta apenas 19 Bobines';
             }

             if($total_bobines > 54 && $destino == "CN 8 Portier" ){
                $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 8 Portier suporta apenas 54 Bobines';
             }

             if($total_bobines > 7 && $destino == "CN 9 Aluminio e Cobre" ){
                $erro = true; 
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 9 Aluminio e Cobre suporta apenas 7 canecos';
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
            
            $tempo_segundos  =    ($total_metros / $velocidade) + ($tempo_carga_tr*60) + ($total_bobines*60);



    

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

        // $dtemp = $gestor->EXE_QUERY('SELECT  produto, diametro, material, metros_pedidos, maquina
        //                              FROM soli_tr
        //                              WHERE produto = :produto AND diametro = :diametro AND maquina = :maquina
        //                              AND material = :material AND metros_pedidos = :metros_pedidos', $parametros);
        // if(count($dtemp)!=0){
        //     $erro = true; 
        //     $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Já existe um registo com estes parâmetros. </span>
        //        ';
              //  <div class="text-center mt-3 mb-3">
              //  <a href="?a=produtos_adicionar_index" class="btn btn-primary btn-size-100 sombra">Voltar</a>
              //  </div>
            
       // }




        //guardar na base de dados
        if(!$erro){
            $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
              
                ':id_ordem'                => $id,
                ':id_colaborador'          => $dados_ordem[0]['id_colaborador'],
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
                ':tempo_carga_tr'          => $tempo_carga_tr,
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
                ':bailarina'               => $bailarina,
                ':destino'                 => $destino,
                ':outros_parametros'       => $outros_parametros,
                ':observacoes'             => $observacoes,
                ':atualizado_em'            => DATAS::DataHoraAtualBD()
               
            ];

            // print_r($parametros);
            // exit();


             //iserir os dados do novo utilizador na bd
            $gestor->EXE_NON_QUERY('  
            UPDATE soli_tr SET
          id_colaborador     =    :id_colaborador,      
          produto            =    :produto,         
          diametro           =    :diametro,        
          metros_pedidos     =    :metros_pedidos, 
          maquina            =    :maquina,        
          duro               =    :duro,            
          material           =    :material,        
          metros_nucleo      =    :metros_nucleo,   
          nucleo             =    :nucleo,          
          camada_1           =    :camada_1,        
          metros_1           =    :metros_1,        
          camada_2           =    :camada_2,        
          metros_2           =    :metros_2,        
          camada_3           =    :camada_3,        
          metros_3           =    :metros_3,        
          camada_4           =    :camada_4,        
          metros_4           =    :metros_4,        
          camada_5           =    :camada_5,        
          metros_5           =    :metros_5,        
          total_bobines      =    :total_bobines,   
          tempo_segundos     =    :tempo_segundos,  
          tempo_carga_tr     =    :tempo_carga_tr,  
          total_quilos       =    :total_quilos,    
          fieira_final       =    :fieira_final,    
          fieira1           =    :fieira_1,        
          fieira2           =    :fieira_2,        
          fieira3           =    :fieira_3,       
          fieira4           =    :fieira_4,       
          fieira5           =    :fieira_5,        
          fieira6           =    :fieira_6,       
          fieira7           =    :fieira_7,        
          fieira8           =    :fieira_8,       
          fieira9           =    :fieira_9,        
          fieira10          =    :fieira_10,      
          fieira11          =    :fieira_11,       
          fieira12          =    :fieira_12,       
          fieira13          =    :fieira_13,       
          fieira14          =    :fieira_14,      
          fieira15          =    :fieira_15,       
          total_fieiras      =    :total_fieiras,   
          metros_paragem     =    :metros_paragem,  
          velocidade         =    :velocidade,     
          bailarina         =     :bailarina,     
          destino            =    :destino,         
          outros_parametros  =    :outros_parametros,
          observacoes        =    :observacoes,     
          atualizado_em       =    :atualizado_em    
                 
            
          WHERE id_ordem = :id_ordem ',$parametros);
            


               

              // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
              funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$diametro. ' de '  .$material. '.', $_SESSION['nome_colaborador']);
              funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$diametro. ' de '  .$material. '.', $_SESSION['nome_colaborador']);
              
              $sucesso = true;

             
            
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

           include('webgeral/maquinas/trefiladoras/trefiladoras_ver.php'); 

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
                EDITAR ORDEM DE FABRICO<br> DO PRODUTO: <span class="text-primary"><?php  echo $dados_ordem[0]['produto'] ?> </span>

                <!-- =============================================================================================================== -->
                <!-- =============================================================================================================== -->



                <!-- =============================================================================================================== -->
                <!-- =============================================================================================================== -->

            </h4>

            <div class="row mt-2">


<div class="col-md-6 col-sm-12 col-xs-12 text-left" style="text-decoration:none;">
    <a href="?a=trefiladoras_listar#tabela" class="text-danger h5   ">
        <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>
 </div> 

    <div class="col-md-6 col-sm-12 col-xs-12  text-right" style="text-decoration:none;">
        <a href="?a=trefiladoras_ver&id=<?php echo $ordem['id_ordem'] ?>"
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

                <!-- formulário para adicionar nova ordem -->
                <!-- action recarrega o mesmo ficheiro -->
                <form action="#collapseOne" method="post" name="form_adicionar" id="form_adicionar"
                    style="color:#9900cc" class="h6 text-info font-weight-bold"
                    onsubmit="return validarFormAdicionar()">



                    <!-- designação  -->
                    <div class="form-group">
                        <p class="mt-2 h5">Produto</p>
                        <input type="text" name="text_produto" id="text_produto" class="form-control sombra"
                            pattern=".{3,50}" title="Insira o produto da ordem de fabrico." placeholder="Produto"
                            required value="<?php  echo $dados_ordem[0]['produto'] ?>" required>
                    </div>


                    <div class="row">

                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="text-center p-3">

                                <button type="button" class="btn btn-primary btn-size-200 sombra" data-toggle="collapse"
                                    data-target="#caixa_permissoes">
                                    <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                    <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a
                                        Máquina</span></button>
                            </div>





                            <!-- //--------------------------------------------------------------------------------------------- -->
                            <!-- caixa de catedorias -->
                            <div class="collapse " id="caixa_permissoes">
                                <?php //colapse para caixa de abrir e fechar ?>
                                <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">

                                    <!-- //=================================================================== -->
                                    <?php

                                               $maquinas_TR = include('inc/cargos.php');
                                               
                                               
                                               
                                                 $id = 0;
                                               
                                                 foreach ($maquinas_TR as $maquina) {
                                                     if (substr($maquina['maquina'], 0, 2) == 'TR') {
                                                         ?>
                                    <!--interrupção do foreach  -->


                                    <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                        <label for="check_maquina[<?php echo $id ?>]">


                                            <input type="radio" name="check_maquina"
                                                id="check_maquina[<?php echo $id ?>]"
                                                value="<?php echo $maquina['maquina']; ?>" <?php
                                                                    if( $dados_ordem[0]['maquina'] == $maquina['maquina']){
                                                                     echo 'checked' ;
                                                                }  ?>>


                                            <span class="permissao-titulo">
                                                <?php   echo $maquina['maquina']; ?>

                                            </span>
                                        </label>
                                    </div>
                                    <?php $id++;
      } //fim de foreach
  }//fim do if substr
  ?>


                                </div>
                            </div>




                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12 ">



                            <!-- diametro  -->
                            <div class="form-group ">
                                <p class="mt-2 h5">Diâmetro fio</p>
                                <input type="number" name="text_diametro" id="text_diametro"
                                    class="form-control sombra mt-3" pattern=".{3,10}"
                                    title="Insira o diâmetro da ordem de fabrico" step="0.01" min="0"
                                    placeholder="Diâmetro ex. 2,55" required
                                    value="<?php echo $dados_ordem[0]['diametro'];?>">
                            </div>

                            <!-- metros pedidos  -->

                            <div class="form-group ">
                                <p class="mt-2 h5">Metros pedidos</p>
                                <input type="number" name="text_metros_pedidos" id="text_metros_pedidos"
                                    class="form-control sombra mt-3" pattern=".{1,10}"
                                    title="Insira os metros pedidos da ordem de fabrico" min="0"
                                    placeholder="Metros pedidos" step="10" required
                                    value="<?php echo $dados_ordem[0]['metros_pedidos']; ?>">
                            </div>


                        </div>
                    </div>


                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->

                    <hr style="border:solid 1px blueviolet">










                    <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12 ">
                            <div class="input-group mb-2">
                                <div class="input-group-prepend sombra">
                                    <?php //  $armazem = ' ';
                                            // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);?>
                                    <label class="input-group-text bg-info text-white " for="text_duro">Duro
                                        <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                </div>
                                <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                <input type="checkbox" name="text_duro" aria-label="First name"
                                    class="form-control mt-2 " id="text_duro"
                                    style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                                 <?php if( $dados_ordem[0]['duro'] == 'on') echo 'checked';?>>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 col-xs-12 ">



                            <!-- Material -->
                            <label>Material:</label>
                            <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                                name="text_material" id="text_material" required>
                                <option class="h6 text-info font-weight-bold"
                                    value="<?php echo $dados_ordem[0]['material'];?>" selected>
                                    <?php echo $dados_ordem[0]['material']; ?>
                                </option>
                                <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
                                <option class="h6 text-info font-weight-bold" value="cobre">Cobre
                                </option>
                                <option class="h6 text-info font-weight-bold" value="liga">Liga
                                </option>

                            </select>



                        </div>
                    </div>











                    <hr style="border:solid 1px orange">


                    <div class="">
                        <p class="font-weight-bold text-success text-center mt-2 h6">

                            <i class="fas fa-text-width h2 " style="color:blueviolet"></i> &nbsp
                            Cumprimento:
                        </p>
                    </div>



                    <p class="text-center">
                        <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse" href="#collapseExample"
                            role="button" aria-expanded="false" aria-controls="collapseExample">
                            <i class="fas fa-plus h3"></i> &nbsp Nº de camadas e metros
                        </a>
                    </p>

                    <!-- abertura do collapse -->
                    <div class="collapse" id="collapseExample">
                        <div class="container-fluid">
                            <p class="text-danger h5">
                                <i class="fas fa-info h3 text-primary"></i> &nbsp Insira em ecrã <br>ou em núcleo e
                                respectivas camadas
                            </p>

                            <hr style="border:solid 2px orange">


                            <p class="h3 mt-3">Ecrâ</p>


                            <div class="row font-weight-bold text-success mt-2 h6">



                                <div class="col text-left">
                                    Nº Bobines
                                </div>
                                <div class="col text-right">
                                    Metros
                                </div>
                            </div>










                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Ecrâ
                                    </span>
                                </div>
                                <input type="number" name="bobines_nucleo" id="bobines_nucleo" aria-label="First name"
                                    class="form-control" placeholder="Nº bobines" step="1" min="0"
                                    value="<?php  echo  $dados_ordem[0]['nucleo']; ?>">

                                <input type="number" name="nucleo_metros" id="nucleo_metros" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php  echo  $dados_ordem[0]['metros_nucleo'];?>">
                            </div>

                            <hr style="border:solid 1px orange">


                            <p class="h3 mt-3">Núcleo</p>


                            <div class="row font-weight-bold text-success mt-2 h4">

                                <div class="col text-center">
                                    Camadas
                                </div>
                            </div>


                            <div class="row font-weight-bold text-success mt-1 h6">



                                <div class="col text-left">
                                    Nº Bobines
                                </div>
                                <div class="col text-right">
                                    Metros
                                </div>
                            </div>



                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">1ª
                                    </span>
                                </div>
                                <input type="number" name="bobines_camada_1" id="bobines_camada_1"
                                    aria-label="First name" class="form-control" placeholder="Nº bobines" step="1"
                                    min="0" value="<?php  echo $dados_ordem[0]['camada_1']; ?>">

                                <input type="number" name="camada_metros_1" id="camada_metros_1" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php  echo $dados_ordem[0]['metros_1']; ?>">
                            </div>




                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">
                                        2ª</span>
                                </div>

                                <input type="number" name="bobines_camada_2" id="bobines_camada_2"
                                    aria-label="First name" class="form-control" placeholder="Nº bobines" step="1"
                                    min="0" value="<?php  echo $dados_ordem[0]['camada_2']; ?>">

                                <input type="number" name="camada_metros_2" id="camada_metros_2" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php  echo $dados_ordem[0]['metros_2'];?>">
                            </div>


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">
                                        3ª</span>
                                </div>

                                <input type="number" name="bobines_camada_3" id="bobines_camada_3"
                                    aria-label="First name" class="form-control" placeholder="Nº bobines" step="1"
                                    min="0" value="<?php echo $dados_ordem[0]['camada_3']; ?>">
                                <input type="number" name="camada_metros_3" id="camada_metros_3" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php  echo $dados_ordem[0]['metros_3']; ?>">
                            </div>


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">
                                        4ª</span>
                                </div>

                                <input type="number" name="bobines_camada_4" id="bobines_camada_4"
                                    aria-label="First name" class="form-control" placeholder="Nº bobines" step="1"
                                    min="0" value="<?php echo $dados_ordem[0]['camada_4']; ?>">
                                <input type="number" name="camada_metros_4" id="camada_metros_4" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php  echo $dados_ordem[0]['metros_4']; ?>">
                            </div>




                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">
                                        5ª</span>
                                </div>

                                <input type="number" name="bobines_camada_5" id="bobines_camada_5"
                                    aria-label="First name" class="form-control" placeholder="Nº bobines" step="1"
                                    min="0" value="<?php  echo $dados_ordem[0]['camada_5']; ?>">

                                <input type="number" name="camada_metros_5" id="camada_metros_5" aria-label="Last name"
                                    class="form-control" placeholder="0" min="0" step="10"
                                    value="<?php echo $dados_ordem[0]['metros_5']; ?>">
                            </div>











                            <!-- fechamento do collapse -->
                        </div>
                    </div>





                    <hr style="border:solid 2px orange">



                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->


                    <!-- fieiras -->
                    <div class="input-group mb-2">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-info text-white h6">Fieira
                                final
                            </span>
                        </div>

                        <input type="number" name="fieira_final" id="fieira_final" aria-label="Last name"
                            class="form-control" placeholder="0.00" step="0.01" min="0" step="0.01" required
                            value="<?php  echo $dados_ordem[0]['fieira_final']; ?>">
                    </div>



                    <p class="text-center">
                        <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse" href="#collapse_fieiras"
                            role="button" aria-expanded="false" aria-controls="collapse_fieiras">
                            <i class="fas fa-plus h3"></i> &nbsp Jogo de fieiras
                        </a>
                    </p>

                    <!-- abertura do collapse -->
                    <div class="collapse" id="collapse_fieiras">
                        <div class="container-fluid">

                            <hr style="border:solid 1px orange">








                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 1
                                    </span>
                                </div>
                                <input type="number" name="fieira_1" id="fieira_1" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira1']; ?>">

                            </div>




                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 2
                                    </span>
                                </div>
                                <input type="number" name="fieira_2" id="fieira_2" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira2']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 3
                                    </span>
                                </div>
                                <input type="number" name="fieira_3" id="fieira_3" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira3']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 4
                                    </span>
                                </div>
                                <input type="number" name="fieira_4" id="fieira_4" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira4']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 5
                                    </span>
                                </div>
                                <input type="number" name="fieira_5" id="fieira_5" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira5']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 6
                                    </span>
                                </div>
                                <input type="number" name="fieira_6" id="fieira_6" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira6']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 7
                                    </span>
                                </div>
                                <input type="number" name="fieira_7" id="fieira_7" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira7']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 8
                                    </span>
                                </div>
                                <input type="number" name="fieira_8" id="fieira_8" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira8']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 9
                                    </span>
                                </div>
                                <input type="number" name="fieira_9" id="fieira_9" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira9']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 10
                                    </span>
                                </div>
                                <input type="number" name="fieira_10" id="fieira_10" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira10']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 11
                                    </span>
                                </div>
                                <input type="number" name="fieira_11" id="fieira_11" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira11']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 12
                                    </span>
                                </div>
                                <input type="number" name="fieira_12" id="fieira_12" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira12']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 13
                                    </span>
                                </div>
                                <input type="number" name="fieira_13" id="fieira_13" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php  echo $dados_ordem[0]['fieira13']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 14
                                    </span>
                                </div>
                                <input type="number" name="fieira_14" id="fieira_14" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira14']; ?>">

                            </div>

                            <hr style="border:solid 2px orange">


                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white h6">Fieira 15
                                    </span>
                                </div>
                                <input type="number" name="fieira_15" id="fieira_15" aria-label="First name"
                                    class="form-control" placeholder="0.00" step="0.001" min="0"
                                    value="<?php echo $dados_ordem[0]['fieira15']; ?>">

                            </div>









                            <!-- fechamento do collapse -->
                        </div>
                    </div>





                    <hr style="border:solid 4px orange">






                    <div class="input-group mb-2 mt-5">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-info text-white h6">
                                                &nbsp
                                                <i class="fas fa-stopwatch h3"></i> &nbsp
                                                Tempo <br>carga minutos &nbsp 
                                                </span>
                                            </div>

                                            <input type="number" name="tempo_carga_tr" id="tempo_carga_tr"  title="Tempo médio de muda de alimentação em minutos"
                                                aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                step="1" 
                                                value="<?php echo $dados_ordem[0]['tempo_carga_tr']; ?>">
                                        </div>


                                        <div class="input-group mb-2 ">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-info text-white h6">
                                               
                                                <i class="fas fa-exchange-alt h3"></i> 
                                                    Metros <br> paragem/muda  
                                                </span>
                                            </div>

                                            <input type="number" name="metros_paragem" id="metros_paragem"  title="Metros de paragem ou muda(quando esta é automática) "
                                                aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                step="10"
                                                value="<?php echo $dados_ordem[0]['metros_paragem']; ?>">
                                        </div>



                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-info text-white h6">
                                                    &nbsp 
                                                    <i class="fas fa-tachometer-alt h3"></i>&nbsp
                                                    Velocidade <br>média M/s &nbsp &nbsp &nbsp
                                                </span>
                                            </div>

                                            <input type="number" name="velocidade" id="velocidade" title="velocidade média de metros por segundo"
                                                aria-label="Last name" class="form-control" placeholder="0.00" min="0" 
                                                step="0.01" required 
                                                value="<?php echo $dados_ordem[0]['velocidade']; ?>">
                                        </div>


                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-info text-white h6">
                                                    &nbsp  
                                                    <i class="fab fa-stumbleupon-circle h3"></i>  &nbsp 
                                                    Tensão <br>bailarina  &nbsp  &nbsp  &nbsp &nbsp &nbsp
                                            </div>

                                            <input type="number" name="bailarina" id="bailarina" title="Tensão da bailarina"
                                                aria-label="Last name" class="form-control" placeholder="0.00" min="0" 
                                                step="0.01"  
                                                value="<?php echo $dados_ordem[0]['bailarina']; ?>">
                                        </div>


            





                    <hr style="border:solid 2px orange">




                    <!-- ///////////////////////////////////////////////////////////////////////////// -->
                    <!-- /////////////////////   Destino/////////////////////////////// -->



                    <div class="">
                        <div class="text-center p-3">
                            <button type="button" class="btn btn-primary btn-size-170 sombra" data-toggle="collapse"
                                data-target="#caixa_permissoes_destino">
                                <i class="fas fa-plane-departure h2"></i> &nbsp
                                <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o
                                    Destino</span></button>
                        </div>
                        <!-- //--------------------------------------------------------------------------------------------- -->
                        <!-- caixa de catedorias -->
                        <div class="collapse " id="caixa_permissoes_destino">
                            <?php //colapse para caixa de abrir e fechar ?>
                            <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">
                                <!-- //=================================================================== -->
                                <?php

$destinos = include('inc/cargos.php');



  $id_destino = 0;

  foreach ($destinos as $destino) {
      if (substr($destino['maquina'], 0, 2) == 'CN' || substr($destino['maquina'], 0, 2) == 'CI' || substr($destino['maquina'], 0, 2) == 'LE' ) {
          ?>
                                <!--interrupção do foreach  -->


                                <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                    <label for="check_destino[<?php echo $id_destino ?>]">
                                        <input type="radio" name="destino" id="check_destino[<?php echo $id_destino ?>]"
                                            value="<?php echo  $destino['maquina']; ?>" 
                                            <?php if( $dados_ordem[0]['destino'] == $destino['maquina']){
                               echo 'checked' ;
                          }  ?>>

                                        <span class="permissao-titulo">
                                            <?php   echo  $destino['maquina']; ?>
                                        </span>
                                    </label>
                                </div>
                                <?php $id_destino++;
      } //fim de foreach
  }//fim do if substr
  ?>


                            </div>
                        </div>




                    </div>






                    <!-- /////////////////////   fim   Destino/////////////////////////////// -->
                    <!-- /////////////////////   /////////////////////////////// -->









                    <!-- outros parametros -->
                    <div class="form-group">
                        <label class="h5">Outros parâmetros:</label>
                        <textarea name="outros_parametros" id="outros_parametros" class="form-control sombra" rows="7" cols="50"
                           > <?php if($dados_ordem[0]['outros_parametros']) echo ltrim($dados_ordem[0]['outros_parametros']);?></textarea>
                    </div>






                    <!-- Observaçãoes -->
                    <div class="form-group">
                        <label class="h5">Observações:</label>
                        <textarea name="text_observacoes" class="form-control sombra" rows="7" cols="50"
                        > <?php  if($dados_ordem[0]['observacoes']) echo ltrim($dados_ordem[0]['observacoes']) ; ?></textarea>
                    </div>

                    <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




                    <hr>




                    <div class="text-center">
                    <a href="?a=trefiladoras_listar" class="btn btn-danger btn-size-250 ml-3 bg-danger m-2 button_anime">
                            <i class="fa fa-window-close h1"></i> &nbsp Cancelar</a>
                        <button class="btn btn-success btn-size-250 ml-3 button_anime m-2">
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