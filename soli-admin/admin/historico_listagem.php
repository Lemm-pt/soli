<?php
//===========================clientes_listagem=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------

$erro_permissao = false;
//verificar permissão
//Permissao(0) permissão que está associada ao administrador
//se não tem permissão existe erro
if(!funcoes::Permissao(4)){
    $erro_permissao = true;
}

 if($erro_permissao) {
    include('../inc/sem_permissao.php'); 
}else{

//verifica se foi defenido o clear botão de resetar a caixa de pesquisa
   if(isset($_GET['clear'])){
       if(isset($_SESSION['texto_pesquisa'])){
            unset($_SESSION['texto_pesquisa']);
       }
   }


//verifica se existiu um post
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    //se se escreveu alguma coisa na caixa de pesquisa
    if($_POST['text_pesquisa'] != ''){//criar variavel para a sessão para gerir e armanezar
        $_SESSION['texto_pesquisa'] = $_POST['text_pesquisa']; 
    }
}
//carregar os dados dos clientes
$gestor = new cl_gestorBD();

$logs = null;
$erro = false;
$sucesso = false;

//==========================================================================================0

    //paginação
    $total_logs = 0;
    
    $itens_por_pagina = 25;
    $pagina = 1;
    if(isset($_GET['p'])){
        $pagina = $_GET['p'];
    }
    $item_inicial = ( $pagina * $itens_por_pagina) - $itens_por_pagina;

//============================================================================================

   if(isset($_SESSION['texto_pesquisa'])){

    //pesquisa com filtros
        $texto = $_SESSION['texto_pesquisa'];
//     //não é possivel colocar as wildcarts (%) dentro da query com a variavel por isso coloca se aqui nos parametros
       $parametros = [':pesquisa'    => "%".$texto."%"];

       $logs = $gestor->EXE_QUERY('SELECT * FROM soli_logs
                                         WHERE utilizador LIKE :pesquisa
                                         OR mensagem LIKE :pesquisa
                                         ORDER BY data_hora DESC
                                         LIMIT ' .$item_inicial . ',' . $itens_por_pagina, $parametros);
      if(count($logs) == 0){
        $erro = true;
        $mensagem = '<i class="fas fa-exclamation-triangle"></i> Nenhum valor encontrado';
    }

         $total_logs = count($gestor->EXE_QUERY('SELECT * FROM soli_logs
                                             WHERE utilizador LIKE :pesquisa
                                             OR mensagem LIKE :pesquisa
                                             ORDER BY data_hora ASC ', $parametros));

    }else{
           //pesquisa sem filtros
           $logs = $gestor->EXE_QUERY('SELECT * FROM soli_logs
                                        ORDER BY data_hora DESC
                                        LIMIT ' .$item_inicial . ',' . $itens_por_pagina );

           $total_logs = count($gestor->EXE_QUERY('SELECT * FROM soli_logs'));
        }

  ?>


<?php if($erro) :  ?>
              <div class="alert alert-danger text-center">
                  <p style="font-weight: bold"> </i> <?php  echo $mensagem  ?></p>
              </div>
              <div class="text-center mb-2">
                  <a href="?a=historico_listagem&clear=true" class="btn btn-primary">Voltar</a>
              </div>

          
    <?php endif;  ?>


<div class="container">

<div class="row">
       <div class="col-sm-2 col-12 mt-3">
          <a  href="?a=inicio" class="btn btn-primary ml-3 text-center">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>
         </a>
      </div>
      <div class="col-sm-6 col-12 ">
         <h4 class="p-2 ">Listagem do histórico</h4>
      </div>
      <div class="col-sm-4 col-12 align-self-center"><?php //para alinhar ao fundo align-self-end  ?>
        
             <form action="?a=historico_listagem" method="post">
                 <div class="form-inline "><?php //com form-group fica o input maior  ?>

                     <input type="text" 
                            name="text_pesquisa" 
                            class="form-control" 
                            placeholder="Pesquisa"
                            value="<?php echo isset($_SESSION['texto_pesquisa']) ? $_SESSION['texto_pesquisa'] : ''; ?>">

                     <button class="btn btn-primary ml-3 text-center">
                        <i class="fa fa-search" aria-hidden="true"></i>
                     </button>

                     <a href="?a=historico_listagem&clear=true" class="btn btn-primary ml-3 text-center">
                        <i class="fa fa-times" aria-hidden="true"></i>
                     </a>

                    

                 </div>
             </form>
      </div>
</div>
           

  <!-- inserir o mecanismo de paginação       -->
  <?php  funcoes::Paginacao('?a=historico_listagem', $pagina, $itens_por_pagina, $total_logs ); ?>

    <!-- inicio da tabela table-striped intercalar-->
   <table class="table table-striped">
      <!-- cabeçalho da tabela -->
      <thead class="thead-dark">
        <th scope="col">data_hora</th>
        <th scope="col">Utilizador</th>
        <th scope="col">mensagem</th>

        <th scope="col">
            <a href="?a=historico_eliminar_tudo">
            <i class="fas fa-trash-alt"></i> Tudo
            </a>
        </th>
        
      </thead>


    <?php foreach($logs as $log ) : //$logs array que foi criado acima ?>

        <tr>
               <!-- coluna nome -->
              <td>
                  <a href="?a=historico_dados&id=<?php echo $log['id_log'] ?>">
                  <?php echo $log['data_hora'] ?>
                  </a>
              </td>
              <!-- coluna email -->
              <td>
                    
                   <?php echo $log['utilizador'] ?>
                  
              </td>
              
              <!-- coluna utilizador -->
              <td>
                  <a href="?a=historico_dados&id=<?php echo $log['id_log'] ?>">
                      <?php echo $log['mensagem'] ?>
                  </a>
              </td>
              <!-- definições -->
              <td>
                 <div class="text-right">
                    <a href="?a=historico_eliminar&id=<?php echo $log['id_log'] ?>">
                        <i class="fas fa-trash-alt"></i>
                    </a>
                 </div>
              </td>

        </tr>
      
      
    
        <?php endforeach;  ?>
    </table>
</div>

<?php  } ?>