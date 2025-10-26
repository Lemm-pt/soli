<?php
//===========================clientes eliminar=========================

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
if(!funcoes::Permissao(6)){
    $erro = true;
    $mensagem = '<i class="fas fa-exclamation-triangle"></i> Não tem permissão para eliminar este processo do histórico';
}

if(isset($_GET['id'])){
    $id_log = $_GET['id'];//mudar o id_cliente de -1 defenido acima para o id_cliente que vem da URL
}


//carregar os dados do cliente
$gestor = new cl_gestorBD();

$parametros = [
        ':id_log'     =>   $id_log
];

$dados = $gestor->EXE_QUERY('SELECT * FROM soli_logs 
                             WHERE  id_log = :id_log', $parametros);
$log = $dados[0];

//verifica se o cliente existe
if(count($dados) == 0){
    $erro = true;
    $mensagem = '<i class="fas fa-exclamation-triangle"></i> Histórico não encontrado';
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
        if($eliminar == true){//where é necessáio senão apagaria todos os clientes
            $gestor->EXE_NON_QUERY('DELETE  FROM soli_logs 
                             WHERE  id_log = :id_log', $parametros);
       
       $sucesso = true;
       $mensagem = '<i class="fas fa-check"></i> Histórico eliminado com sucesso.';

        }

    }
  }




?>


<?php if($erro) :  ?>
              <div class="alert alert-danger text-center">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2">
                  <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
              </div>

          
<?php else :  ?>

<?php if($sucesso) :  ?>

              <div class="alert alert-success text-center">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2">
                  <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
              </div>

<?php else :  ?>
    
    <!-- // apresentar quadro que questiona a eliminação -->
    <div class="alert alert-danger text-center">
        <p class=" text-center mt-2">
           <i class="fas fa-exclamation-triangle"></i>
           Pretende eliminar o histórico do utilizador: <strong><?php  echo $log['utilizador'] ?> </strong> !? 
        </p>
   </div>

<div class="container">
  <div class="row mt-5 mb-5">
    <div class="col-sm-4 offset-sm-4 text-center">
        

         <?php //retorna para a mesma página e busca o id de cliente para fazer a outra volta(ciclo) do script 
         //e validar a variavel eliminar = true ou false para assim o poder eliminar definitivamente)  ?>
         <a href="?a=historico_eliminar&id=<?php echo $id_log ?>&eliminar=true"
             class="btn btn-primary">Sim</a>
         <a href="?a=historico_listagem" class="btn btn-primary">Não</a>


<?php endif; //endif do sucesso  ?>
<?php endif; //endif do erro ?>
     </div>
   </div>
 </div>








