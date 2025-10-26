<?php

// ========================================
    // GESTÃO DE UTILIZADORES editar utilizadores
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

   
  
    //verificar permissão
    //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(funcoes::Permissao(2) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(0) ){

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
    $gestor = new cl_gestorBD();
    $dados_utilizador = null;// defenir variável(array)
    //defenir varáveis para controlar as condicionalidades
    $erro = false;
    $mensagem = "";
    $sucesso = false;

    if(!$erro_permissao){//erro defenido emcima
        //buscar todos os dados de utilizador
        $parametros = [':id_colaborador' => $id_colaborador];
        $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                 WHERE id_colaborador = :id_colaborador', $parametros);
                   
       //verifica se existem dados do utilizador  
       if(count($dados_colaborador) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
           $erro = true;
           $mensagem = ' <br> Não foram encontrados dodos do Colaborador.';
       }          
    }

    //=============================================================================
    //=====  quando existir um POST ============================
    //=============================================================================
   if($_SERVER['REQUEST_METHOD'] == 'POST'){
     
      //buscar os dados das texts
      $nome = $_POST['text_nome'];
      $email = $_POST['text_email'];
      $numero = $_POST['text_numero'];

      //=========================================================================================================0
      //verifica se existe outro utilizador com o mesmo email
      //(se fôr para o mesmo que está a ser editado a base de daos vai garantir manté-lo) 
      $parametros = [
                     ':id_colaborador' => $id_colaborador,
                     ':email'         => $email
                    ];

         $temp = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                               WHERE id_colaborador <> :id_colaborador
                               AND email = :email', $parametros);
    
        if(count($temp) != 0){//se $temp devolver resultados existe um erro
            $erro = true;
            $mensagem = '<br> Já existe um colaborador com o mesmo email';
        }

        //=========================================================================================================


           //=========================================================================================================0
      //verifica se existe outro utilizador com o mesmo nome
      //(se fôr para o mesmo que está a ser editado a base de daos vai garantir manté-lo) 
      $parametros = [
        ':id_colaborador' => $id_colaborador,
        ':nome'         => $nome
       ];

      $temp = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                        WHERE id_colaborador <> :id_colaborador
                        AND nome = :nome
                        ', $parametros);
      
      if(count($temp) != 0){//se $temp devolver resultados existe um erro
      $erro = true;
      $mensagem = '<br> Já existe um colaborador com o mesmo nome';
      }



                 //=========================================================================================================0
      //verifica se existe outro utilizador com o mesmo numero
      //(se fôr para o mesmo que está a ser editado a base de daos vai garantir manté-lo) 
      $parametros = [
        ':id_colaborador' => $id_colaborador,
        ':numero'         => $numero
       ];

      $temp = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                        WHERE id_colaborador <> :id_colaborador
                        AND numero = :numero
                        ', $parametros);
      
      if(count($temp) != 0){//se $temp devolver resultados existe um erro
      $erro = true;
      $mensagem = '<br> Já existe um colaborador com o mesmo numero';
      }
      
//=========================================================================================================

        //atualiza os dados na base de dados
        if(!$erro){
          $parametros = [
            ':id_colaborador' => $id_colaborador,
            ':nome'          => $nome,
            ':email'         => $email,
            ':numero'         => $numero,
            ':atualizado_em' => DATAS::DataHoraAtualBD()
           ];

         $gestor->EXE_NON_QUERY('UPDATE soli_colaboradores SET
                             nome           = :nome,
                             email          = :email,
                             numero         = :numero,
                             atualizado_em  = :atualizado_em
                            WHERE  id_colaborador = :id_colaborador', $parametros);
            //sucesso                
          $sucesso = true;
          $mensagem = 'Dados atualizados com sucesso.';

          //para atualizar os dados da base de dados para aparecer no placeholder já atualizados do form 
          $parametros = [':id_colaborador' => $id_colaborador];
          $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
          WHERE id_colaborador = :id_colaborador', $parametros); 

            //LOG
          // 1ª variavel-- o nome do utilizador para a mensagem(1ºparametro da função CriarLog )
          //  2ª variavel o nome do utilizador que foi eliminado para a mensagem(1ºparametro da função CriarLog )
          // 3ª variavel nome de utilizador para o 2º parametro da função CriarLog que fica na coluna utilizador
         


           funcoes::CriarLOG( 'Colaborador '.$_SESSION['nome_colaborador'].' alterou os seus dados(email, nome, numero): '. $dados_colaborador[0]['nome'] .
           ' para nome: ' . $dados_colaborador[0]['nome'] . ' Email: '. $dados_colaborador[0]['email']  , $_SESSION['nome_colaborador']);

         }

  }
    //=====================================================================
?>  
<!-- //=========================================================================-->



<!-- Não se pode alterar o utilizador poeque ele também será alterado na sessão -->

<?php // para aparecer o quadro de não permissão se tentar entrar atraves da url diretamente com o link ?>
  <?php if($erro_permissao) :  ?>
  <?php include('inc/sem_permissao.php') ?>
  <?php else :  ?> 

    <!-- erro de falta de dados -->
    <?php if($erro) :  ?>
          <div class="container">
            <div class="row mt-5 mb-5 ">
              <div class="col-md-6 offset-md-3 text-center">
                   <p class="alert alert-danger ">
                   <i class="fa fa-exclamation-triangle h1" style="color:red" ></i>
                   <?php echo $mensagem   ?>
                  </p>
               
                <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100 sombra ">
                <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
              </div>
            </div>
          </div>
    <?php else :  ?> 

    <!-- Apresenta uma mensagem de sucesso -->
    <?php if($sucesso) :  ?>
    <div class="alert alert-success text-center container h3">

    <i class="fas fa-smile-wink h1"></i> &nbsp

       <?php echo '<br>' . $mensagem ?>
    </div>
    <?php  endif; ?>


    
      <!-- formulário com os dados para alterações -->
<div class="container ">
  <div class="row card mt-3 mb-3 fundo borda">
     <h4 class="text-center text-success mt-4">EDITAR DADOS DO UTILIZADOR </h4>

        <div class="row ">
          <div class="col-md-6 offset-md-3">
             <div class="mt-3 mb-3">
                <form action="?a=editar_utilizador&id=<?php echo $id_colaborador ?>" method="post" >
                   <div class="form-group">
                    <i class="fas fa-id-card-alt h1 text-warning "></i>
                      <label class="text-warning h5" for=""> &nbsp Colaborador:
                         <span class="text-info"> <strong><?php echo $dados_colaborador[0]['nome'] ?></strong></span>
                      </label>
                      <p class=" h3"></p>

                          <!-- nome completo -->
            <div class="form-group">
                <label>Nome:</label>
                <input type="text"
                       name="text_nome"
                       class="form-control sombra"
                       pattern=".{3,50}"
                       title="Entre 3 e 50 caracteres."
                       placeholder="<?php echo $dados_colaborador[0]['nome'] ?>"
                       required>
            </div>

            <!-- email -->
            <div class="form-group">
                <label>Email:</label>
                <input type="email"
                       name="text_email"
                       class="form-control sombra"
                       pattern=".{3,50}"
                       title="Entre 3 e 50 caracteres."
                       placeholder="<?php echo $dados_colaborador[0]['email'] ?>"
                       required>
            </div>

               <!-- numero -->
               <div class="form-group">
                <label>Numero:</label>
                <input type="text"
                       name="text_numero"
                       class="form-control sombra"
                       pattern=".{5}"
                       title="Entre com 5 caracteres."
                       placeholder="<?php echo $dados_colaborador[0]['numero'] ?>"
                       required>
            </div>

            <div class="text-center">
               <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-150 sombra m-2">
               <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
               <button class="btn btn-primary btn-size-150 sombra m-2">
               <i class="fa fa-edit"></i> &nbsp Atualizar</button>
        </div>
        
                  </div>
                </form>
              </div>
           </div>
        </div>
    </div>
</div>
   

   

    <?php endif;  ?> 
  <?php endif;  ?> 

  <?php 


}else{

    include('inc/sem_permissao.php');
}
?>