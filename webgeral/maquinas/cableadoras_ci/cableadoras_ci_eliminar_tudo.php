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
if(funcoes::Permissao(0)   ){

 


 if (!$erro && $eliminar = true) {
     $gestor = new cl_gestorBD();

     if (isset($_GET['eliminar'])) {//variavel elinar que foi adicionada na hiperligação do botão sim embaixo
         $eliminar = $_GET['eliminar'];
   

       

         $gestor->EXE_NON_QUERY('DELETE  FROM soli_ci');
       

         $mensagem = '<i class="fas fa-check h3"></i> <span class="h5">Ordens removidas com sucesso.</span>';

       
         // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
         funcoes::CriarLOG_cliente( 'O colaborador  '.$_SESSION['nome_colaborador'].' Eliminou todas as ordens ', $_SESSION['nome_colaborador']);
         funcoes::CriarLOG( 'O colaborador  '.$_SESSION['nome_colaborador'].' Eliminou todas as ordens ', $_SESSION['nome_colaborador']);

         echo '
       
       <div class=" container mt-3 alert alert-success text-center h5">
       <p style="font-weight: bold">  ' .$mensagem. '</p>
       </div>
       <div class="text-center mb-2">
           <a href="?a=cableadoras_ci_listar" class="btn btn-primary">Voltar</a>
       </div>
       ';
         exit();
     }
 }
?>
   
<!-- //========================================================================================================== -->
     <?php if(!$erro && !$sucesso):  ?>
    
    <!-- // apresentar quadro que questiona a eliminação -->
    <div class="container mt-3 alert alert-danger text-center">
        <p class=" text-center mt-2">
        <i class="fas fa-angry h1 text-danger"></i> &nbsp
           <span class="h5">  Tem a ceteza que pretende eliminar todas as ordens? </span>
        </p>
   </div>

<div class="container">
  <div class="row mt-5 mb-5">
    <div class="col-sm-4 offset-sm-4 text-center">
        

         <?php //retorna para a mesma página e busca o id de cliente para fazer a outra volta(ciclo) do script 
         //e validar a variavel eliminar = true ou false para assim o poder eliminar definitivamente)  ?>
         <a href="?a=cableadoras_ci_eliminar_tudo&eliminar=true"
             class="btn btn-primary mr-4">Sim</a>
         <a href="?a=cableadoras_ci_listar" class="btn btn-primary">Não</a>


         </div>
   </div>

   <hr style="border:solid 4px orange">  
 </div>

     <?php endif; //endif do erro ?>
    <?php if($erro && $eliminar = false) : ?>


              <div class="alert alert-danger text-center ">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2">
                  <a href="?a=cableadoras_ci_listar" class="btn btn-primary">Voltar</a>
              </div>

     

     <?php endif; //endif do erro 
 


     ?>

<?php

}else{

include('inc/sem_permissao.php');
}

?>
 <!-- ========================================================================================================================================= -->


             






