<?php
//====================================================
//validar conta de  cliente
//====================================================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}


 
//----------------------------------------------------------------
 
/*
  pre-situação

1. cliente novo que se registra (conta) recebe o email.

email > link

clica no link -> site -> validar a conta(validada = a o para validada = 1)

2. e se ele clicar novamente no link de email
3. o cliente altera  o codigo de validação manualmente
*/ 

$erro = false;
$sucesso = false;
$mensagem = '';

//verifica se o valor (v) está defenido na URL
if(!isset($_GET['v'])){
   $erro = true;
   $mensagem = '<i class="fas fa-sad-tear h1"></i><br>
    &nbsp Não está defenido o código de ativação';
}
//se (v) está defenido avança no processo
if(!$erro){

    //vai se buscar o codigo de ativação
    $codigo_validacao = $_GET['v'];

    //pergunta à BD se existe um cliente com este codigo de ativação
    $gestor = new cl_gestorBD();

    $parametros = [
                   ':codigo_validacao'   =>  $codigo_validacao
    ];

    $dados = $gestor->EXE_QUERY('   
             SELECT * FROM soli_colaboradores WHERE 
             codigo_validacao = :codigo_validacao     
              ', $parametros);

    //verificar se foi encontrado um cliente com o código de ativação
    if(count($dados) == 0){
      //não foi encontrado nenhum cliente com o código indicado
      $erro = true;
      $mensagem = '<i class="fas fa-sad-tear h1"></i><br>
       &nbsp Não  existe nenhum colaborador com este código de ativação';

    }

    //verificar se validada já estava com valor 1(se o cliente tenta clicar mais uma vez no link do email)
    if(!$erro){//$dados['0'] proveniente da query acima select * vai vuscar todos os campos
       if($dados['0']['validada'] == 1){
         $erro = true;
         $mensagem = '<i class="fas fa-sad-tear h1"></i><br>
         &nbsp Esta conta já está validada';

        }
    }

    //finalmente (ultrapassados os erros possiveis) > validar a conta
    if(!$erro){
 

    $parametros = [//$dados['0'] proveniente da query acima select * vai vuscar todos os campos
          ':id_colaborador'   =>  $dados['0']['id_colaborador']
        ];

        $gestor->EXE_NON_QUERY('   
             UPDATE soli_colaboradores SET validada = 1
             WHERE id_colaborador = :id_colaborador
              ', $parametros);
      //informar o cliente que a sua conta foi ativada
      $sucesso = true;
      $mensagem = '<i class="fas fa-smile-wink h1"></i><br>
                    &nbsp Conta validada com sucesso.';

        funcoes::IniciarSessaoCliente($dados);

              echo'
                    <div class="container-fluid fundo sombra">
                    <div class="row ">
                        <div class="col-sm-4 offset-sm-4 mt-5 mb-5 card p-4 text-center sombra h4"
                        style="background-color:aquamarine">
                            <p style="color: blue">Bem-vindo(a), <b>' . $dados[0]['nome'] .'</b>.</p>
                            <p style="color: green">Faça login para entrar e editar registos.</p>
                          <div class="text-center>">
                            <a href="?a=home" class="btn btn-primary btn-size-100 text-center sombra"> OK </a>
                         </div>
                        </div>
                    </div>
                </div>
           ';

        

       
     //criar log
     $nome = $dados['0']['nome'];
     $email = $dados['0']['email'];
     $numero = $dados['0']['numero'];

     
     funcoes::CriarLOG_cliente( 'Colaborador '. $nome. ' ativou a sua conta com sucesso.', 'Colaborador: '. $nome);
     funcoes::CriarLOG('Colaborador ativou a sua conta com sucesso..', 'Colaborador: '. $nome);


    }
}

?>

<?php  if($erro) :  ?>
   <div class="alert alert-danger text-center sombra"><?php echo $mensagem ?></div> 


   <?php
//========================================================
      //========================================================
      // envio de email para o admin com erro
      $email_para_admin = new emails();

      //criar o link de ativação
     // $config = include('inc/config.php');

     // // preparação dos dados do email
     // //$temp array que vai com os parametros para a função EnviarEmail da class emails
      $temp_para_admin = [
        'lemm.pt@gmail.com',
       'SOLI APP',
       '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px;"> 
       SOLI APP Activação da conta de Colaborador
       </h3>


       <h4 style="color: blue; font-weight: bold; margin-left: 30px;">
       Novo registo de novo Colaborador que não conseguiu validar a conta com sucesso.<br>
       Ou tentou registar a segunda vez <br>

       Nome:  '.$nome .'<br>
       Com o numero:  '.$numero .'<br>
       Email:  '.$email .'<br>
       
       </h4>'
   ];

      $mensagem_enviada_para_admin = $email_para_admin->EnviarEmailCliente($temp_para_admin);

      ?>
  

<?php  else :  ?>

    <div class="alert alert-success text-center sombra"><?php echo $mensagem ?> </div>
   



<?php
//========================================================
      //========================================================
      // envio de email para o admin com sucesso
      $email_para_admin = new emails();

      //criar o link de ativação
     // $config = include('inc/config.php');

     // // preparação dos dados do email
     // //$temp array que vai com os parametros para a função EnviarEmail da class emails
      $temp_para_admin = [
        'lemm.pt@gmail.com',
       'SOLI APP',
       '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px;"> 
       SOLI APP Activação da conta de colaborador
       </h3>


       <h4 style="color: blue; font-weight: bold; margin-left: 30px;">
       Novo registo de novo colaborador que validou a conta com sucesso : <br>
       Nome:  '.$nome .'<br>
       Com o numero:  '.$numero .'<br>
       Email:  '.$email .'<br>
       
       </h4>'
   ];

      $mensagem_enviada_para_admin = $email_para_admin->EnviarEmailCliente($temp_para_admin);

      ?>

<?php  endif;  ?>