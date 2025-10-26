<?php

//===========================Login=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
//e verificar se passou pelo index
if(!isset($_SESSION['a'])){
    exit();
}


//----------------------------------------------------------------

//verificar se está com o login ativo se não estiver sai
if(!funcoes::VerificarLoginCliente()){
    exit();
}

$erro = false;
$sucesso = false;
$mensagem = '';






//========================================================================0

//======================================================================================================
if($_SERVER['REQUEST_METHOD'] == 'POST'){

   $p = $_GET['p'];//p variavel dos actions dos forms que será ativadas na URL
   //buscar o id_cliente para usar nos parametros  
   $numero = $_SESSION['numero'];
   $id_colaborador = $_SESSION['id_colaborador'];
   $nome_original = $_SESSION['nome_colaborador'];//para o logs nome antigo 
   $email_antigo = $_SESSION['email'];//para o logs nome antigo 
 
   $gestor = new cl_gestorBD();
   $data = new DateTime(); //para o $data do atualizado_em nos parametros para o novo registo
 
 
//===============================================================================================
   switch($p){
       case 1:  
       $nome = $_POST['text_nome'];//para o logs nome modificado
               // alterar o nome do colaborador
                $parametros = [
                    ':id_colaborador' => $id_colaborador,
                    ':nome'           => $_POST['text_nome']
                   

                ];

                $dados = $gestor->EXE_QUERY('SELECT id_colaborador, nome FROM soli_colaboradores
                                             WHERE id_colaborador <> :id_colaborador
                                             AND nome = :nome ', $parametros);
                if(count($dados) != 0){
                    //foi encontrado outro colaborador com o mesmo nome
                    $erro = true;
                    $mensagem = '<i class="fas fa-exclamation-triangle"></i> Já existe outro colaborador com o mesmo nome.';
                } else {

                    $parametros = [
                        ':id_colaborador'       => $id_colaborador,
                        ':nome'                 => $_POST['text_nome'],
                        ':atualizado_em'        => $data->format('Y-m-d H:i:s')
                    ];

                    $gestor->EXE_NON_QUERY('UPDATE soli_colaboradores SET
                                            nome = :nome,
                                            atualizado_em = :atualizado_em
                                            WHERE id_colaborador = :id_colaborador',$parametros);
                    $sucesso = true;
                    $mensagem = '<i class="fas fa-check"></i> Nome alterado com sucesso.';
                    
                }
        
          // //criar o log
          funcoes::CriarLOG_cliente('Colaborador '. $nome_original. ' Alterou o seu nome para: ' . $nome, 'Colaborador: '. $nome_original);
          funcoes::CriarLOG('Colaborador '. $nome_original. ' Alterou o seu nome para: ' . $nome, 'Colaborador: '. $nome_original);


       break;
  //=========================================================================================00
     
//====================================================================================================================




case 2:  
  $nome = $_POST['text_numero'];//para o logs nome modificado
          // alterar o nome do colaborador
           $parametros = [
               ':id_colaborador' => $id_colaborador,
               ':numero'           => $_POST['text_numero']
              

           ];

           $dados = $gestor->EXE_QUERY('SELECT id_colaborador, numero FROM soli_colaboradores
                                        WHERE id_colaborador <> :id_colaborador
                                        AND numero = :numero ', $parametros);
           if(count($dados) != 0){
               //foi encontrado outro colaborador com o mesmo nome
               $erro = true;
               $mensagem = '<i class="fas fa-exclamation-triangle"></i> Já existe outro colaborador com o mesmo numero.';
           } else {

               $parametros = [
                   ':id_colaborador'       => $id_colaborador,
                   ':numero'               => $_POST['text_numero'],
                   ':atualizado_em'        => $data->format('Y-m-d H:i:s')
               ];

               $gestor->EXE_NON_QUERY('UPDATE soli_colaboradores SET
                                       numero = :numero,
                                       atualizado_em = :atualizado_em
                                       WHERE id_colaborador = :id_colaborador',$parametros);
               $sucesso = true;
               $mensagem = '<i class="fas fa-check"></i> Número alterado com sucesso.';
               
           }
   
     // //criar o log
     funcoes::CriarLOG_cliente('Colaborador '. $nome_original. ' Alterou o seu numero para: ' . $numero, 'Colaborador: '. $nome_original);
     funcoes::CriarLOG('Colaborador '. $nome_original. ' Alterou o seu numero para: ' . $numero, 'Colaborador: '. $nome_original);


  break;
//=========================================================================================00

//====================================================================================================================
       case 3:  
       //alterar email
      $text_email_1 = $_POST['text_email'];
      $text_email_2 = $_POST['text_email_repetir'];
      $email_novo =  $text_email_1 = $_POST['text_email'];//para o log

      //verifica se os emails introduzidos correspondem
       if($text_email_1 != $text_email_2){
         $erro = true;
         $mensagem = '<i class="fas fa-exclamation-triangle"></i> Os emails não correspondem' ;
       }
       
        if(!$erro){
         //verifica se existe outro cliente com o mesmo email
         $parametros = [
                ':id_colaborador'          =>  $id_colaborador,
                ':email'                   =>  $text_email_1
                 ];
          
        $dados = $gestor->EXE_QUERY('
                          SELECT id_colaborador, email FROM soli_colaboradores
                          WHERE id_colaborador <> :id_colaborador
                          AND email = :email
                         ', $parametros);

            if(count($dados) != 0){//hove linha e uma ocorrencia por isso existe um email igual de diferentes id_colaborador
                 $erro = true;
                 $mensagem = '<i class="fas fa-exclamation-triangle"></i> Já existe outro Utilizador com este email' ;
            }
         }
          
         //atualização de email do cliente na base de dados
          if(!$erro){

         $parametros = [
          ':id_colaborador'      =>  $id_colaborador,
          ':email'               =>  $text_email_1,
          ':atualizado_em'       =>  $data->format('Y-m-d H:i:s')
           ];

           $gestor->EXE_NON_QUERY(' UPDATE soli_colaboradores SET
                                    email          = :email,
                                    atualizado_em  = :atualizado_em
                                    WHERE id_colaborador = :id_colaborador
                                 ', $parametros);

            $sucesso = true;
            $mensagem = '<i class="fas fa-check"></i> Email alterado com sucesso' ;

             // //criar o log
funcoes::CriarLOG_cliente( 'Colaborador '. $nome_original. ' Alterou o seu email '.  $email_antigo .' para: ' . $email_novo, 'Colaborador: '. $nome_original);
funcoes::CriarLOG( 'Colaborador '. $nome_original. ' Alterou o seu email '.  $email_antigo .' para: ' . $email_novo, 'Colaborador: '. $nome_original);
         
        }
           break;
//====================================================================================================================


       case 4:  
       //alterar a senha
       $text_senha_atual  = $_POST['text_senha_atual'];
       $text_senha_nova   = $_POST['text_senha_nova'];
       $text_senha_nova_1 = $_POST['text_senha_nova_1'];

       //verificar se a senha atual é a mesma da base de dados
       $parametros = [
        ':id_colaborador'           => $id_colaborador,
        ':palavra_passe'            => md5($text_senha_atual)
       ];

       $dados = $gestor->EXE_QUERY('SELECT id_colaborador, palavra_passe FROM soli_colaboradores
                                     WHERE id_colaborador = :id_colaborador 
                                     AND palavra_passe = :palavra_passe', $parametros);

        if(count($dados) == 0){//Não hove linha nem ocorrencia por isso não existe a senha introduzida na BD
          //existe um erro -  a senha não é igual à que se encontra na BD
        $erro = true;
        $mensagem = '<i class="fas fa-exclamation-triangle"></i> A sua senha atual introduzida não existe' ;
        }

        //verificar se a nova senha e senha repetida são iguais
        if(!$erro){
             if( $text_senha_nova !=  $text_senha_nova_1){
               //as senhas novas não correspondem
              $erro = true;
              $mensagem = '<i class="fas fa-exclamation-triangle"></i> As senhas novas introduzidas não correspondem' ;
             }
        }

        //atualizar nova senha na base de dados
        if(!$erro){
          $parametros = [
            ':id_colaborador'          =>  $id_colaborador,
            ':palavra_passe'       =>  md5($text_senha_nova),
            ':atualizado_em'       =>  $data->format('Y-m-d H:i:s')
             ];
  
             $gestor->EXE_NON_QUERY(' UPDATE soli_colaboradores SET
                                      palavra_passe      = :palavra_passe,
                                      atualizado_em      = :atualizado_em
                                      WHERE id_colaborador   = :id_colaborador
                                   ', $parametros);
  
              $sucesso = true;
              $mensagem = '<i class="fas fa-check"></i> Senha alterada com sucesso' ;

                 // //criar o log
       
          funcoes::CriarLOG('Colaborador '. $nome_original. ' Alterou a sua senha ', 'Colaborador: '. $nome_original);
         }
         break;
    //======================================================================================================










    case 5:  
      
      

        //cargos
        //contar total de cargos em admin permissoes.php e carregar o array
        $total_cargos = (count(include('inc/cargos.php')));
        $cargos = [];//array de cargos //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_cargo'])){
            $cargos = $_POST['check_cargo'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $cargos_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($j=0; $j < 100; $j++) { 
            if($j<$total_cargos){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($j, $cargos)){//se $i existir dentro do array das permissoes
                    $cargos_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $cargos_finais.='0';
                }
            } else {
                $cargos_finais.='1';
            } 
        }   
        //para teste echo $permissoes_finais;//mostra a string com zeros e uns defenidos





              //permissoes
        //contar total de permissoes em admin permissoes.php e carregar o array
        $total_permissoes = (count(include('inc/permissoes_clientes.php')));
        $permissoes = [];//array de permissões //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_permissao'])){
            $permissoes = $_POST['check_permissao'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $permissoes_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($i=0; $i < 100; $i++) { 
            if($i<$total_permissoes){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($i, $permissoes)){//se $i existir dentro do array das permissoes
                    $permissoes_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $permissoes_finais.='0';
                }
            } else {

              //$permissoes_finais = substr($_SESSION['permissoes'], $id, 1);
              $permissoes_finais.='1';
               
              if($cargos_finais[3]  == '1'  || 
                 $cargos_finais[4]  == '1'  ||
                 $cargos_finais[5]  == '1'  ||
                 $cargos_finais[6]  == '1'  ||
                 $cargos_finais[7]  == '1'  ||
                 $cargos_finais[8]  == '1'  ||
                 $cargos_finais[9]  == '1'  ||
                 $cargos_finais[10] == '1'  ||
                 $cargos_finais[11] == '1'  ||
                 $cargos_finais[12] == '1'  ||
                 $cargos_finais[13] == '1'  ||
                 $cargos_finais[14] == '1'  ||
                 $cargos_finais[15] == '1' ) {

                $permissoes_finais[4] = '1';
              }

              if($cargos_finais[16] == '1'  || 
              $cargos_finais[17] == '1'  ||
              $cargos_finais[18] == '1'  ||
              $cargos_finais[19] == '1'  ||
              $cargos_finais[20] == '1'  ||
              $cargos_finais[21] == '1'  ||
              $cargos_finais[22] == '1'  ||
              $cargos_finais[23] == '1'  ||
              $cargos_finais[24] == '1'  ||
              $cargos_finais[25] == '1'  ||
              $cargos_finais[26] == '1'  ||
              $cargos_finais[27] == '1'
              ) {

             $permissoes_finais[5] = '1';
           }


           if($cargos_finais[29] == '1'  || 
           $cargos_finais[30] == '1'  ||
           $cargos_finais[31] == '1'  ||
           $cargos_finais[32] == '1'  ||
           $cargos_finais[33] == '1'
           ) {

          $permissoes_finais[6] = '1';
        }

        if($cargos_finais[34] == '1'  || 
        $cargos_finais[35] == '1'  ||
        $cargos_finais[36] == '1'  ||
        $cargos_finais[37] == '1'  ||
        $cargos_finais[38] == '1'  ||
        $cargos_finais[39] == '1'
        ) {

       $permissoes_finais[7] = '1';
     }

     if($cargos_finais[0] == '1'  || 
        $cargos_finais[1] == '1' 
     ) {

       $permissoes_finais[9] = '1';
      }

            } 
        }   

     //atualizar as permissoes na base de dados
     $parametros = [
                    ':id_colaborador'  => $id_colaborador,
                    ':cargos'          => $cargos_finais,
                    ':permissoes'      => $permissoes_finais,
                    ':atualizado_em'   => DATAS::DataHoraAtualBD()
                   ];
      $gestor->EXE_NON_QUERY('UPDATE soli_colaboradores
                               SET cargos = :cargos,
                                   permissoes = :permissoes,
                                   atualizado_em = :atualizado_em
                               WHERE id_colaborador = :id_colaborador', $parametros);
      //a clasura final where é importante para especificar onde vai modificar senão modificaria todos os utilizadores
    
      //recarregar os dados do utilizador para mostrar o que foi atualizado nas checks permissoes
      $parametros = [':id_colaborador'  => $id_colaborador];
      $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                WHERE id_colaborador = :id_colaborador', $parametros); 
    
       $sucesso = true;
       $mensagem = 'Dados atualizados com sucesso';
 

                // //criar o log
         funcoes::CriarLOG_cliente('Colaborador '. $nome_original. ' Alterou os seus cargos ', 'Colaborador: '. $nome_original);
         funcoes::CriarLOG('Colaborador '. $nome_original. ' Alterou os seus cargos  ', 'Colaborador: '. $nome_original);
    
        break;
   //======================================================================================================






     }//fechamento do switch
 }//fechamento do ($_SERVER['REQUEST_METHOD'] == 'POST')

//======================================================================================================

//buscar os dados do cliente para o formulário das alterações
$parametros = [
       ':id_colaborador'  => $_SESSION['id_colaborador']
];

$gestor = new cl_gestorBD();
//$dados torna se num array associativo para buscar os campos basta  $dados[0]['campo']
$dados = $gestor->EXE_QUERY('
          SELECT * FROM soli_colaboradores
          WHERE id_colaborador = :id_colaborador
          ', $parametros);

//passar os dados todos para um array unico (unidimensional) para poder usar apenas $dados['campo']
$dados_cliente = $dados[0]; 



//=========================================================================================
//para não travar a execução do codigo
?>
<!-- erro -->
<!-- erro -->
<?php if($erro):?>
    <div style="color:red;font-weight:bold" class="alert alert-danger text-center h6">
        <p><?php echo $mensagem ?></p>
    </div>
<?php endif;?>

<!-- sucesso -->
<?php if($sucesso):?>
    <div style="color:green;font-weight:bold" class="alert alert-success text-center h6">
        <p><?php echo $mensagem ?></p>
    </div>
<?php endif;?>

<!-- //============================================================================================== -->
<div class="container-fluid perfil">
   <div class="container pt-5 pb-5">

   

    <div class="text-center">
       <h4 class="text-center" style="text-shadow: 1px 1px 0px black; font-weight: bold; ">
         
          <a  href="?a=home" class="btn btn-primary  btn-size-50 text-center">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> 
         </a> &nbsp &nbsp
         <i class="far fa-address-card h1"></i>  Perfil
</h4>
<!-- //=====================================  Mostrar tipo de permissão  (cargo) ==================================================================0 -->
         <?php
            $permissoes = include('inc/permissoes_clientes.php');
            $id = 0;

            foreach($permissoes as $permissao){
        

             $ptemp = substr($_SESSION['permissoes'], $id, 1)  ;
         
               if($ptemp == 1) {   ?>
                <br><span class="permissao-titulo h5"><?php   echo $permissao['permissao']?> </span> 
            <?php break;  
                    }   ?>
              

       <?php   
           $id++;
           }// fim foreach
         ?> 
     <!-- ================================================================================================ -->

       
       </h4>
      </div>

     <div class="row">
         <?php  // se com isto não ficasse responsivo devia se reforçar com col-12 que seria o mesmo a col-xs-12 ?>
         <?php  //para mais pequeno punha se: col-6 -> 6 ao meio e offset-3 -> 3 para cada lado que faz 12 no total?>
        <div style="word-wrap: break-word;" class="col-sm-6 offset-sm-3 col-12">




<div class="accordion borda sombra" id="accordionExample">

     <!-- ================================================================================================ -->

  <!-- alterar nome de cliente -->
  <div class="card fundo">
    <div class="card-header" id="caixa_nome">
     <div class="text-center">
     <b>  Nome: <i style="color:blue"> <?php echo $dados_cliente['nome']   ?></i></b>
      <h6 class="mb-0">
        <button class="btn btn-link " type="button" data-toggle="collapse" data-target="#t_1" aria-expanded="false" aria-controls="collapseOne">
        <i class="fas fa-tools h3 text-success"></i> &nbsp   Alterar <i class="fas fa-arrows-alt-v"></i>
        </button>
      </h6>
      </div>
    </div>

    <div id="t_1" class="collapse" aria-labelledby="caixa_nome" data-parent="#accordionExample"><?php  //class="collapse show  para mostrar ao abrir ou atualizar" ?>
      <div class="card-body">

      <!-- formulário para alterar o nome de cliente -->
     
      <form action="?a=perfil&p=1" method="post" class="mt-3">
            <div class="form-group">

                <input type="text"
                       class="form-control"
                       name="text_nome" 
                       placeholder="Novo nome"
                       pattern=".{3,40}"
                       title="Digite entre 3 e 40 caracteres"
                       required>

            </div>
            <div class="text-center">
               <input type="submit" value="Confirmar" class="btn btn-primary btn-size-150 sombra">
             </div>
      </form>

    </div>
    </div>
  </div>

     <!-- ================================================================================================ -->

       <!-- alterar numero de cliente -->
  <div class="card fundo">
    <div class="card-header" id="caixa_numero">
     <div class="text-center">
     <b>  Número: <i style="color:blue"> <?php echo $dados_cliente['numero']   ?></i></b>
      <h6 class="mb-0">
        <button class="btn btn-link " type="button" data-toggle="collapse" data-target="#t_2" aria-expanded="false" aria-controls="collapseOne">
        <i class="fas fa-tools h3 text-success"></i> &nbsp   Alterar <i class="fas fa-arrows-alt-v"></i>
        </button>
      </h6>
      </div>
    </div>

    <div id="t_2" class="collapse" aria-labelledby="caixa_numero" data-parent="#accordionExample"><?php  //class="collapse show  para mostrar ao abrir ou atualizar" ?>
      <div class="card-body">

      <!-- formulário para alterar o nome de cliente -->
     
      <form action="?a=perfil&p=2" method="post" class="mt-3">
            <div class="form-group">

                <input type="text"
                       class="form-control"
                       name="text_numero" 
                       placeholder="Novo Número"
                       pattern=".{5}"
                       title="Digite apenas 5 caracteres"
                       required>

            </div>
            <div class="text-center">
               <input type="submit" value="Confirmar" class="btn btn-primary btn-size-150 sombra">
             </div>
      </form>

    </div>
    </div>
  </div>

     <!-- ================================================================================================ -->
  

     <!-- ================================================================================================ -->


  <!-- alterar email -->
  <div class="card fundo">
    <div class="card-header" id="caixa_email">
        <div class="text-center">
        <b><i class="far fa-envelope"></i> Email: <i style="color:blue"> <?php echo $dados_cliente['email']   ?></i></b>
        <h6 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#t_3" aria-expanded="false" aria-controls="collapseThree">
        <i class="fas fa-tools h3 text-success"></i> &nbsp  Alterar <i class="fas fa-arrows-alt-v"></i>
        </button>
        </h6>
        </div>
    </div>
    <div id="t_3" class="collapse" aria-labelledby="caixa_email" data-parent="#accordionExample">
      <div class="card-body">

      <!-- formulário para alterar o email -->

     
      <form action="?a=perfil&p=3" method="post" class="mt-3">
            <div class="form-group">
                 <input type="email"
                       class="form-control"
                       name="text_email" 
                       placeholder="Novo email"
                       pattern=".{5,40}"
                       title="Digite entre 5 e 40 caracteres"
                       required>
            </div>

            <div class="form-group">
                <input type="email"
                      class="form-control"
                      name="text_email_repetir" 
                      placeholder="Repetir novo email"
                      pattern=".{5,40}"
                      title="Digite entre 5 e 40 caracteres"
                      
                      required>
            </div>

            <div class="text-center">
               <input type="submit" value="Confirmar" class="btn btn-primary btn-size-150 sombra">
             </div>
      </form>


      </div>
    </div>
  </div>

     <!-- ================================================================================================ -->

  <!-- alterar senha -->
  <div class="card fundo">
    <div class="card-header" id="caixa_senha">
        <div class="text-center">
        <b><i class="fas fa-unlock-alt"></i> Palavra-passe</b>
        <h6 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#t_4" aria-expanded="false" aria-controls="collapsefour">
        <i class="fas fa-tools h3 text-success"></i> &nbsp   Alterar  <i class="fas fa-arrows-alt-v"></i>
        </button>
        </h6>
        </div> 
    </div>


    <div id="t_4" class="collapse" aria-labelledby="caixa_senha" data-parent="#accordionExample">
      <div class="card-body">

      <!-- formulário para alterar senha -->


     
      <form action="?a=perfil&p=4" method="post" class="mt-3">
            <div class="form-group">
                 <input type="password"
                       class="form-control"
                       name="text_senha_atual" 
                       placeholder="palavra-passe atual"
                       pattern=".{3,40}"
                       title="Digite entre 3 e 40 caracteres"
                       required>
            </div>         
            <div class="form-group">
                 <input type="password"
                       class="form-control"
                       name="text_senha_nova" 
                       placeholder="Nova palavra-passe"
                       pattern=".{3,40}"
                       title="Digite entre 3 e 40 caracteres"
                       required>
            </div>
            <div class="form-group">
                 <input type="password"
                       class="form-control"
                       name="text_senha_nova_1" 
                       placeholder="Repetir nova palavra-passe"
                       pattern=".{3,40}"
                       title="Digite entre 3 e 40 caracteres"
                       required>
           </div>
            <div class="text-center">
               <input type="submit" value="Confirmar" class="btn btn-primary btn-size-150 sombra">
             </div>
     <!-- ================================================================================================ -->


      </form>


    </div>
    </div>






     <!-- ================================================================================================ -->

  <!-- alterar cargo -->
  <div class="card fundo">
    <div class="card-header" id="caixa_senha">
        <div class="text-center">
        <b><i class="fas fa-id-card-alt"></i> Cargos</b>
        <h6 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#t_5" aria-expanded="false" aria-controls="collapsefour">
        <i class="fas fa-tools h3 text-success"></i> &nbsp   Alterar  <i class="fas fa-arrows-alt-v"></i>
        </button>
        </h6>
        </div> 
    </div>






    <div id="t_5" class="collapse" aria-labelledby="caixa_senha" data-parent="#accordionExample">
      <div class="card-body bg-dark">

      <!-- formulário para alterar senha -->


     
      <form action="?a=perfil&p=5&id=<?php echo $id_colaborador  ?>" method="post" class="mt-3">






    <div class="container-fluid text-center">


<div class="caixa_permissoes ">
             <!-- Todas | nenhuma -->
             <div class="mb-3 h5 text-success">

             <a href="#" onclick="checks(false); return false;">  Nenhuma </a>  <br><br>
             
             <hr style="border:solid 1px aqua">

             <a href="#" class="text-success " onclick="checks(true); return false;">   <input type="checkbox" disabled> Superior hierárquico</a> <br>
             <hr style="border:solid 1px aqua">
               
             </div>
             <?php
             //existe apenas 3 tipos de permissão que se destacam no inicio da string
            // neste caso escolhi só a 1ª a de administrador
            //    string: 1001111111111111111111111111111111111111111111111111111111
             $cargos = include('inc/cargos.php');


             $gestor= new cl_gestorBD();//abrir a class de ligação pdo
            //defenir variável para buscar os dados
            //se não existir nenhum erro (problema) pode avançar
            
                 //vamos buscar os dados do utilizador e torná-lo em 1 array associativo com indice 0
                 $parametros = [':id_colaborador'  =>  $_SESSION['id_colaborador']];

                 $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                           WHERE id_colaborador = :id_colaborador', $parametros);
             
                    
            // print_r($dados_colaborador[0]['cargos']);
            // var_dump($dados_colaborador[0]);








             $id = 0;//para contar o indice
//===========================================================================================
foreach($cargos as $cargo){ 



     ?>

         <div class="checkbox">
            <label for="check_cargo<?php echo $id  ?>"><!--check_permissao[] array para defenir as checkboxes-->
            <?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
            <?php
               //vamos buscar o valor da permissão dos dados  do utilizador na bd
               // substr() retorna um
                $ptemp = substr($dados_colaborador[0]['cargos'], $id, 1)  ;//a parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
             //ptemp permissao temporaria
              
            ?>
            
            
            <?php if($ptemp == 1) : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" checked>
            <?php else : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" >
            <?php endif; ?>
            <?php //outra  forma mais simples de verificar os checks ?>        
            <?php // $checked = $ptemp == '1' ? 'checked' : ''; ?> 
            <!-- <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php //echo $id  ?>" <?php echo $checked  ?> > -->
       



           <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
            <span class="permissao-titulo h5"><?php   echo $cargo['maquina'] ?> </span>
            </label>
            <p class="permissao-sumario"><?php   echo $cargo['pavilhao'] ?></p>
            <hr style="border:solid 1px aqua">
          </div>
<?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->
    </div>


    <div class="text-center">
               <input type="submit" value="Confirmar" class="btn btn-primary btn-size-150 sombra">
             </div>

      </form>


    </div>
    </div>




</div>



     </div>
    </div>
   </div>
</div>



