<?php
//===========================colaboradores eliminar=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
$id_log = -1;
$erro = false;
$sucesso = false;
$mensagem = '';

//verifica se tem permissão para aceder ao seu perfil
if(funcoes::Permissao(0) ||
    funcoes::Permissao(1)  ){

if(isset($_GET['id'])){
    $id_log = $_GET['id'];//mudar o id_cliente de -1 defenido acima para o id_cliente que vem da URL
}


//carregar os dados do cliente
$gestor = new cl_gestorBD();

$parametros = [
        ':id_log'     =>   $id_log
       
];

$dados = $gestor->EXE_QUERY('SELECT * FROM soli_logs_colaboradores 
                             WHERE  id_log = :id_log
                              ', $parametros);
$log = $dados[0];     

//verifica se o cliente existe
if(count($dados) == 0){
    $erro = true;
    $mensagem = '<i class="fas fa-exclamation-triangle h3"></i> &nbsp <span class="h6"> Histórico não encontrado</span>';
}

//======================================================================================
//falta fazer
//para permissoes de apagar

// ir à base de dados procurar a string permissoes na tabela utilizadores

 // if(substr($utilizador['permissoes'], 0, 1) == 1) :  
    //arranjar o quadro das  permissoes
//======================================================================================

// eliminação do cliente que ocorre na segunda volta(ciclo) do script 
//primeiro precisa de perguntar se tem a certeza codigo embaixo
  if(!$erro ){
    if(isset($_GET['eliminar'])){//variavel elinar que foi adicionada na hiperligação do botão sim embaixo
       $eliminar = $_GET['eliminar'];
        if($eliminar == true){//where é necessáio senão apagaria todos os colaboradores
            $gestor->EXE_NON_QUERY('DELETE  FROM soli_logs_colaboradores 
                             WHERE  id_log = :id_log'
                             , $parametros);
       
       $sucesso = true;
       $mensagem = '<i class="fas fa-check h3"></i> &nbsp <span class="h5"> Histórico eliminado com sucesso.</span>';

     
       funcoes::CriarLOG('O Colaborador '.$_SESSION['nome_colaborador'].' Eliminou o histórico de ' . $log['colaborador'] , $_SESSION['nome_colaborador']);

       

        }

    }
  }




?>


<?php if($erro) :  ?>
              <div class="alert alert-danger text-center">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2 ">
                  <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
              </div>

          
<?php else :  ?>

<?php if($sucesso) :  ?>

              <div class="container alert alert-success text-center mt-3">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2 ">
                  <a href="?a=historico_listagem" class="btn btn-primary mr-2">Voltar ao histórico</a>
                  <a href="?a=home" class="btn btn-primary">Voltar ao início</a>
              </div>

<?php else :  ?>
    
    <!-- // apresentar quadro que questiona a eliminação -->
    <div class="container alert alert-danger text-center mt-3">
        <p class=" text-center ">
           <i class="fas fa-exclamation-triangle h3"></i> &nbsp
           <span class="h5"> Pretende eliminar o histórico do colaborador: <strong><?php  echo $log['colaborador'] ?> </strong> !? </span>
        </p>
   </div>

<div class="container">
  <div class="row mt-3 mb-5">
    <div class="col-sm-4 offset-sm-4 text-center">
        

         <?php //retorna para a mesma página e busca o id de cliente para fazer a outra volta(ciclo) do script 
         //e validar a variavel eliminar = true ou false para assim o poder eliminar definitivamente)  ?>
         <a href="?a=historico_eliminar&id=<?php echo $id_log ?>&eliminar=true"
             class="btn btn-primary mr-4 ">Sim</a>
         <a href="?a=historico_listagem" class="btn btn-primary ">Não</a>


<?php endif; //endif do sucesso  ?>
<?php endif; //endif do erro ?>
     </div>
   </div>

   <hr style="border:solid 4px orange">
 </div>


<?php

}else{

include('inc/sem_permissao.php');
}

?>




