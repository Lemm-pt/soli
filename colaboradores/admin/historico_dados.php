<?php
//==============Dados de um cliente especifio (via id)=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------


$erro = false;
$mensagem = '';

$id = 1;
if(isset($_GET['id'])){
    $id = $_GET['id'];
}

$gestor = new cl_gestorBD();
$dados = null;

if($id != -1){//será concretamente um id válido

    $parametros = [ 
    ':id_log'     => $id
              ];

    $dados = $gestor->EXE_QUERY('
                        SELECT * FROM soli_logs_colaboradores
                        WHERE id_log = :id_log
                      ', $parametros);

    $log = $dados[0];//transformar em array unidemensional
    
    if(count($dados) == 0){
        $erro = true;
        $mensagem = '<i class="fas fa-exclamation-triangle h1"></i> <br> Aconteceu um erro';
    }
}

?>


   <?php if($erro): ?>
        <div class="alert alert-danger text-center p-2">
            <p><?php echo $mensagem ?></p>
        </div>
        <div class="text-center p-1 mb-2">
            <a href="?a=historico_listagem" class="btn btn-primary sombra">Voltar</a>
         </div>
    <?php endif; ?>


    <div style="color:blue" class="container">

         <?php // print_r($log); exit(); ?>

         <?php if($id != -1) :  ?>
         
         <!-- Apresenta os dados do cliente -->

         
         <h4 class="p-1 m-2 text-center"><?php echo $log['colaborador']  ?></h4>
      
         <h5 class="p-1 m-2 text-center">Processado em: <br> 
              <i style="color:green"><strong> <?php echo $log['data_hora']  ?></strong></i>
         </h5>
         <h5 class="p-1 m-2 text-center">Processo: <br>
            <i style="color:green"><strong><?php echo $log['mensagem']  ?></strong></i>
         </h5>

         <div class="text-center p-1 mb-2">
            <a href="?a=historico_listagem" class="btn btn-primary">Voltar</a>
         </div>
         
         <?php else :   ?>
         <!-- erro -->
         <div class="alert alert-danger text-center">
            <p class="p-1"><i class="fas fa-exclamation-triangle"></i> Não existe o processo no histórico</p>
         </div>
         <div class="text-center p-1 mb-2">
            <a href="?a=historico_listagem" class="btn btn-primary sombra">Voltar</a>
         </div>

         <?php endif;   ?>
    </div>

