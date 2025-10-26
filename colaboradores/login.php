<?php

//===========================Login=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
//e verificar se passou pelo index
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
$erro = false;
$mensagem = '';
$sucesso = false;

//verificar se os dados de login estão corretos
$senha        = md5($_POST['text_senha']);
$numero       = $_POST['text_numero'];

//prepara a query para o login
$gestor = new cl_gestorBD();
$parametros = [
      ':senha'          =>  $senha,
      ':numero'         =>  $numero
];

//com select *  $dados tranforma se em um array de todas as variáveis dos campos($dados[0]['utilizadores'])
$dados = $gestor->EXE_QUERY(' 
             SELECT * FROM soli_colaboradores
             WHERE   palavra_passe = :senha
             AND   numero       = :numero
          ', $parametros);



//verifica se existe dados
if(count($dados) == 0){
   // não forma encontrado nenhum cliente com os dados indicados
   $erro = true;
   $mensagem = '<i class="fas fa-sad-tear h1"></i><br>
   &nbsp Dados inválidos <br>
   <a href="?a=home" class="button_anime btn-size-150">
   <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
   ';
}else{
    //caso exista um cliente, verifica se a conta está validada
    if($dados[0]['validada'] == 0){
        $erro = true;
         $mensagem = '<i class="fas fa-sad-tear h1"></i><br>
         &nbsp Verifica o seu email, a sua conta de Colaborador ainda não foi validada';
    }

}

if(!$erro){
    //login efectuado com sucesso
  

     //criar log
     $nome = $dados[0]['nome'];
     funcoes::CriarLOG_cliente('Colaborador '. $nome. ' Efectuou Login.', $nome);
     funcoes::CriarLOG('Colaborador '.$nome.' Efectuou Login.', 'Colaborador: '. $nome);


     //Inicia sessão do cliente
     //vai buscar a fução à class funcoes.php
      funcoes::IniciarSessaoCliente($dados);

   


}

?>

<?php if($erro) : ?>
    <div class="alert alert-danger text-center h4 container mt-3">
        <p><?php echo $mensagem ?></p>
    </div>
<?php else : ?>
     

     <div class="container-fluid">
         <div class="row ">
             <div class="col-sm-4 offset-sm-4 mt-5 mb-5 card p-4 text-center fundo sombra h4">
                 <p style="color: blue;">Bem-vindo(a), <br> <b>
                 <i class="far fa-grin-stars h1 mt-1 text-warning"></i> &nbsp <?php echo $dados[0]['nome']  ?></b>.</p>
               <div class="text-center>">
                 <a href="?a=home" class="btn btn-primary btn-size-100 text-center sombra"> ENTRAR </a>

         
              </div>
             </div>
         </div>
     </div>

     <hr class="container" style="border:solid 4px orange">

<?php endif; ?>