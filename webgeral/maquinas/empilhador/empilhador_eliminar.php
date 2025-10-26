
<?php //===========================clientes eliminar========================= //
//Verificar a sessão questões de segurança para evitar entrada directa através da url 


if(!isset($_SESSION['a'])){ 
  exit();
 } 
//----------------------------------------------------------------
 $id_pedido = -1;
 $erro = false; 
 $sucesso = false; 
 $mensagem = '';
 $colaborador = $_SESSION['nome']; 
 //verifica se tem permissão para aceder ao seu perfil
 
 if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) || funcoes::Permissao(9) ){ 
 
 if(isset($_GET['id'])){ 
 $id_pedido = $_GET['id'];
} 
 //mudar o id_cliente de -1 defenido acima para o id_cliente que vem da URL } 
 if(isset($_GET['n'])){ 
 $ordem_url = $_GET['n'];
 //mudar o id_cliente de -1 defenido acima para o id_cliente que vem da URL 
 
 }
 
  //carregar os dados do cliente
  
 $gestor = new cl_gestorBD(); 
 
 $parametros = [ 
 ':id_pedido' => $id_pedido]; 
 
 $dados = $gestor->EXE_QUERY('
    SELECT * FROM soli_empilhador
    WHERE id_pedido = :id_pedido', $parametros); 

  $pedido = $dados[0]; 
  //verifica se o produto
 if(count($pedido) == 0){ 
   $erro = true; 
   $mensagem = '
 <i class="fas fa-exclamation-triangle h3"></i> 
 &nbsp <span class="h6"> Pedido não encontrada</span>';

} 
 
 
 //====================================================================================== 
 // eliminação do cliente que ocorre na segunda volta(ciclo) do script 
 //primeiro precisa de perguntar se tem a certeza codigo embaixo 
if(!$erro){
  if(isset($_GET['eliminar']))
  {//variavel elinar que foi adicionada na hiperligação do botão sim embaixo 
  $eliminar = $_GET['eliminar'];   
   if($eliminar == true){
  //where é necessáio senão apagaria todos os clientes
   $gestor->EXE_NON_QUERY('
   DELETE FROM soli_empilhador
    WHERE id_pedido = :id_pedido', $parametros); 
    //verifica se o produto existe
     if(count($gestor) == 0){
      $erro = true; 
      $mensagem = '<i class="fas fa-exclamation-triangle h3"></i> &nbsp <span class="h6"> Pedido não encontrado</span>';
      } 
      
      $sucesso = true; 
      $mensagem = '<i class="fas fa-check h3"></i> &nbsp <span class="h5"> Pedido eliminado com sucesso.</span>';

       funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Removeu um novo pedido de empilhador: ' .
       $pedido['pedido']. '.', $_SESSION['nome_colaborador']); 

       funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Removeu um novo pedido de empilhador: ' .
       $pedido['pedido']. '.', $_SESSION['nome_colaborador']); 
      
     } 
    } 
    } 
     
   
   
    if($erro) : ?>

   <div class="container alert alert-danger text-center h5 mt-3">
    <p style="font-weight: bold"> 
       <?php echo $mensagem ?>
   </p> 
   
   </div> <div class="text-center mb-2 "> 
 <a href="?a=empilhador" class="btn btn-primary ">
 Voltar
 </a> 
 </div>
  <?php else : ?> 
  <?php if($sucesso) : ?> 
  <div class="container alert alert-success text-center h5 mt-3">
   <p style="font-weight: bold"> 
   <?php echo $mensagem ?>
   </p> 
  </div> 
  <div class="text-center mb-2 "> 
  <a href="?a=empilhador" class="btn btn-primary ">Voltar</a>
  
  
  </div> <?php else : ?> 
  
  <!-- // apresentar quadro que questiona a eliminação --> 
  
<div class="container alert alert-danger text-center mt-3"> 

<p class=" text-center mt-2"> 
<i class="fas fa-exclamation-triangle h3">
</i> &nbsp 
<span class="h5"> Pretende eliminar o pedido da máquina: 
<strong>
<?php echo $pedido['maquina'] ?>
 </strong> !? </span> 
 </p> 
 </div> 
 
 <div class="container"> 
 
 <div 
 class="row mt-3 mb-5"> 
 
 <div 
 class="col-sm-4 offset-sm-4   text-center"> 
 
 
 <a 
 href="?a=empilhador_eliminar&id=<?php echo $id_pedido?>&eliminar=true" 
 class="btn btn-primary mr-4 ">
 Sim
 </a> 
 
 <a href="?a=empilhador" class="btn btn-primary ">
 Não
 </a> 
 
 <?php endif; //endif do sucesso ?> <?php endif; //endif do erro ?>
  </div> 
 </div> 
 
 <hr style="border:solid 4px orange"> 
 
 </div> 
 
 <?php }else{
  include('inc/sem_permissao.php'); 
  } ?> 
