<?php
//===========================clientes eliminar=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
$erro = false;
$mensagem = '';
$sucesso = false;
//verifica se tem permissão para aceder ao seu perfil
if(!funcoes::Permissao(6)){
    $erro = true;
    $mensagem = '<i class="fas fa-exclamation-triangle"></i> Não tem permissão para eliminar todo o histórico';
   echo'
    <div class="alert alert-danger text-center">
    <p style="font-weight: bold"> </i> <?php ' . $mensagem. '</p>
   </div>
   <div class="text-center mb-2">
       <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
   </div>
   ';
}





 if(!$erro && $eliminar = true ){
    if(isset($_GET['eliminar'])){//variavel elinar que foi adicionada na hiperligação do botão sim embaixo
        $eliminar = $_GET['eliminar'];
       $gestor = new cl_gestorBD();

       $gestor->EXE_NON_QUERY('TRUNCATE TABLE soli_logs ');
       

       $mensagem = '<i class="fas fa-check"></i> Histórico eliminado com sucesso.';

       
     // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
        funcoes::CriarLOG('O utilizador '.$_SESSION['nome'].' Eliminou todo o histórico', $_SESSION['nome']);

       echo '
       
       <div class="alert alert-success text-center">
       <p style="font-weight: bold"> </i> ' .$mensagem. '</p>
       </div>
       <div class="text-center mb-2">
           <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
       </div>
       ';
    exit();
    }
  }

?>
   
<!-- //========================================================================================================== -->
     <?php if(!$erro && !$sucesso):  ?>
    
    <!-- // apresentar quadro que questiona a eliminação -->
    <div class="alert alert-danger text-center">
        <p class=" text-center mt-2">
           <i class="fas fa-exclamation-triangle"></i>
          Tem a ceteza que pretende eliminar todo o histórico?
        </p>
   </div>

<div class="container">
  <div class="row mt-5 mb-5">
    <div class="col-sm-4 offset-sm-4 text-center">
        

         <?php //retorna para a mesma página e busca o id de cliente para fazer a outra volta(ciclo) do script 
         //e validar a variavel eliminar = true ou false para assim o poder eliminar definitivamente)  ?>
         <a href="?a=historico_eliminar_tudo&eliminar=true"
             class="btn btn-primary">Sim</a>
         <a href="?a=historico_listagem" class="btn btn-primary">Não</a>


         </div>
   </div>
 </div>

     <?php endif; //endif do erro ?>
    <?php if($erro && $eliminar = false) : ?>


              <div class="alert alert-danger text-center">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2">
                  <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
              </div>

          

     <?php endif; //endif do erro 
 


     ?>
 <!-- ========================================================================================================================================= -->


             






