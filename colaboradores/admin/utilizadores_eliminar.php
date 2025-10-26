<?php

// ========================================
    // GESTÃO DE UTILIZADORES eliminar utilizadores
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

    //verificar permissão
    //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(funcoes::Permissao(0) ||
    funcoes::Permissao(1)  ){


     //verifica se o id_utilizador está defenido para evitar entradas atraves da url como muudar 
    // o id exemplo: ?a=gerir_utilizadores&id=1
    $id_colaborador = -1;//-1 não é possível existir
    if(isset($_GET['id'])){//se o id está defenido
        $id_colaborador = $_GET['id'];
    }else{
        $erro_permissao = true;
    }

    //verifica se pode avançar (id_utilizador != 1(do admin) e != do da sessão) para poder edita-lo
    if($id_colaborador == 1 || $id_colaborador == $_SESSION['id_colaborador']){
        $erro_permissao = true;
    }

    //==============================================================================================
    $dados_colaborador = null;
    $gestor = new cl_gestorBD();
    if(!$erro_permissao){
        //buscar os dados de utilizador
        $parametros = [':id_colaborador' => $id_colaborador];
        $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                 WHERE id_colaborador = :id_colaborador', $parametros);
    }
//============================================================================================
//verifica se foi dada resposta afirmativa para eliminação se foi clicado sim no quadro de eliminar utilizador
 

//==========================================================================================
//==========================================================================================
  //impede que seja adicionado um id alcalhas através da url
  
//==========================================================================================
//==========================================================================================

  $sucesso = false;//para mensagem de sucesso bem concretizado
  if(isset($_GET['r'])){// r de resposta que está no link de action do botao sim ou não
        if($_GET['r'] == 1){ // 1 verdadeiro



             //LOG
          // 1ª variavel-- o nome do utilizador para a mensagem(1ºparametro da função CriarLog )
          //  2ª variavel o nome do utilizador que foi eliminado para a mensagem(1ºparametro da função CriarLog )
          // 3ª variavel nome de utilizador para o 2º parametro da função CriarLog que fica na coluna utilizador
          funcoes::CriarLOG_cliente('Colaborador '.$_SESSION['nome_colaborador'].' eliminou o Colaborador: '. $dados_colaborador[0]['nome'], $_SESSION['nome_colaborador']);
          funcoes::CriarLOG('Colaborador '.$_SESSION['nome_colaborador'].' eliminou o Colaborador: '. $dados_colaborador[0]['nome'], $_SESSION['nome_colaborador']);
          
          //remover o utilizador da base de dados
          //assim também está correto mas às vezes criam problemas com a concatenação de variáveis alfanuméricos
         //$gestor->EXE_NON_QUERY('DELETE FROM utilizadores WHERE id_utilizador = ' .$id_utilizador);

          //assim é mais seguro
           $parametros = [':id_colaborador'   => $id_colaborador];
           $gestor->EXE_NON_QUERY('DELETE FROM soli_colaboradores WHERE id_colaborador = :id_colaborador', $parametros);
        //  //informa o sistema que a remoção aconteceu com sucesso
         $sucesso = true;//valida o sucesso

        
      }
  }

?> 

<!-- //=========================================================================-->
 <!-- sem permissão -->
  <?php // para aparecer o quadro de não permissão se tentar entrar atraves da url diretamente com o link ?>
  <?php if($erro_permissao) :  ?>
  <?php include('inc/sem_permissao.php'); //aparece o quadro html de sem permissão ?>
  <?php else :  ?>

     <!-- eliminaçaõ com sucesso --> 
     <?php if($sucesso) :  ?>
       <div class="container">
         <div class="row mt-4 mb-5">
           <div class="col-md-6 offset-md-3 text-center">
            <p class="alert alert-success h3">Colaborador removido com sucesso. <i class="fas fa-check"></i> </p>
            <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100">
               <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
           </div>
         </div>
       </div>
     <?php elseif(isset($dados_colaborador[0]['nome'])) :  ?>

<!-- Apresentação dos dados do utilizador a remover -->
<div class="container">
  <div class=" mt-3 mb-3 p-3 ">
    <h4 class="text-center text-success"> REMOVER COLOBORADOR</h4>

               <!-- dados do utilizador -->
     <div class="row ">
        <div class="col-md-8 offset-md-2 card mt-3 mb-3 p-3 fundo borda">

          <?php //buscar os dados do utilizador que estão defenidos acima   ?>
          <p class="text-center text-danger h5">Tem a certeza que pretende eliminar o colaborador: <br>
          <strong><?php echo $dados_colaborador[0]['nome']; ?></strong>
         , cujo email é <strong><?php echo $dados_colaborador[0]['email']; ?></strong> ? </p>

          <?php // botoes não e sim ?>
            <div class="text-center mt-3 mb-3">
              <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100 sombra">NÃO</a>
              <a href="?a=eliminar_utilizador&id=<?php echo $id_colaborador ?>&r=1" class="btn btn-primary btn-size-100 sombra">SIM</a>
            </div>
              
        </div>
     </div>

  </div>
</div>
  
         <?php else : // ELSE DO ELSEIF ?>

       <div class="container">
         <div class="row mt-4 mb-5">
           <div class="col-md-6 offset-md-3 text-center">
            <p class="alert alert-danger">
            <i class="far fa-grin-tongue-squint h1"></i>  <br>Não existe Colaborador com estes parametros.</p>
            <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100">
               <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
           </div>
         </div>
       </div>

    <?php endif; // endif do eliminado com sucesso ?>
  <?php endif; // endif do erro de permissão ?> 
  
<?php 


}else{

    include('inc/sem_permissao.php');
}
?>