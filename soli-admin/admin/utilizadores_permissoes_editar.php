<?php

// ========================================
    // GESTÃO DE UTILIZADORES editar permissões utilizadores
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

   //defenição das variáveis de sucesso ou erro 
   $sucesso = false;
   $mensagem = '';


    $erro_permissao = false;
    //verificar permissão
    //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(!funcoes::Permissao(1)){
        $erro_permissao = true;
   }
   //verifica se o id_utilizador está defenido para evitar entradas atraves da url como muudar 
    // o id exemplo: ?a=gerir_utilizadores&id=1
    $id_utilizador = -1;//-1 não é possível existir
    if(isset($_GET['id'])){//se o id está defenido
        $id_utilizador = $_GET['id'];
    }else{
        $erro_permissao = true;
    }

    //verifica se pode avançar (id_utilizador != 1(do admin) e != do da sessão) para poder edita-lo
    if($id_utilizador == 1 || $id_utilizador == $_SESSION['id_utilizador']){
        $erro_permissao = true;
    }

    //==============================================================================================
     $gestor= new cl_gestorBD();//abrir a class de ligação pdo
     $dados_utilizador = null;//defenir variável para buscar os dados
    //se não existir nenhum erro (problema) pode avançar
     if(!$erro_permissao){
         //vamos buscar os dados do utilizador e torná-lo em 1 array associativo com indice 0
         $parametros = [':id_utilizador'  => $id_utilizador];
         $dados_utilizador = $gestor->EXE_QUERY('SELECT * FROM soli_utilizadores
                                   WHERE id_utilizador = :id_utilizador', $parametros);
     }
    //==============================================================================
     //para modificar as permissões
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
       //echo $id_utilizador; //buscar o id do utilizador que fica defenido na url se necesário 
       //permissoes
        //contar total de permissoes em admin permissoes.php e carregar o array
        $total_permissoes = (count(include('inc/permissoes.php')));
        $permissoes = [];//array de permissões //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_permissao'])){
            $permissoes = $_POST['check_permissao'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $permissoes_finais = '';
        for ($i=0; $i < 100; $i++) { 
            if($i<$total_permissoes){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($i, $permissoes)){//se $i existir dentro do array das permissoes
                    $permissoes_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $permissoes_finais.='0';
                }
            } else {
                $permissoes_finais.='1';
            } 
        } 
       //atualizar as permissoes na base de dados
       $parametros = [
                      ':id_utilizador'  => $id_utilizador,
                      ':permissoes'     => $permissoes_finais,
                      ':atualizado_em'  => DATAS::DataHoraAtualBD()
                     ];
        $gestor->EXE_NON_QUERY('UPDATE soli_utilizadores
                                 SET permissoes = :permissoes,
                                     atualizado_em = :atualizado_em
                                 WHERE id_utilizador = :id_utilizador', $parametros);
        //a clasura final where é importante para especificar onde vai modificar senão modificaria todos os utilizadores
      
        //recarregar os dados do utilizador para mostrar o que foi atualizado nas checks permissoes
        $parametros = [':id_utilizador'  => $id_utilizador];
        $dados_utilizador = $gestor->EXE_QUERY('SELECT * FROM soli_utilizadores
                                  WHERE id_utilizador = :id_utilizador', $parametros); 
      
         $sucesso = true;
         $mensagem = 'Dados atualizados com sucesso';
   
            //LOG
          // 1ª variavel-- o nome do utilizador para a mensagem(1ºparametro da função CriarLog )
          //  2ª variavel o nome do utilizador que foi eliminado para a mensagem(1ºparametro da função CriarLog )
          // 3ª variavel nome de utilizador para o 2º parametro da função CriarLog que fica na coluna utilizador
          funcoes::CriarLOG('Utilizador '.$_SESSION['nome'].' alterou as permissões do utilizador: '. $dados_utilizador[0]['nome']  , $_SESSION['nome']);


 }
?>   
<!-- //=========================================================================-->
<?php // para aparecer o quadro de não permissão se tentar entrar atraves da url diretamente com o link ?>

  <?php if($erro_permissao) :  ?>
  <?php include('inc/sem_permissao.php') ?>
  <?php else :  ?>

   <!-- mensagem de sucesso -->
   <?php if($sucesso) : ?>

    <div class="aleert alert-success text-center p-3"> <?php echo $mensagem ?></div>

     <?php elseif(isset($dados_utilizador[0]['nome'])) :  ?>

   


     <?php else:  ?>

     <div class="container">
         <div class="row mt-4 mb-5">
           <div class="col-md-6 offset-md-3 text-center">
            <p class="alert alert-danger">
            <i class="far fa-grin-tongue-squint h1"></i>  <br>Não existe utilizador com estes parametros.</p>
            <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100">
               <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
               <?php  exit(); ?>
           </div>
         </div>
       </div>

   <?php endif;   ?>
  
   <div class="container">
      <div class="row mt-3 mb-3 p-3">
        <div class="col-8 offset-2  card p-4"><?php // 2+2 = 4  +8 = 12   ?>

       
           <h4 class="text-center">
           
             <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-50 mr-2">
             <i class="fas fa-arrow-left"></i> </a>
           
            Editar Permissões</h4>
           <hr>




           <!-- Dados do utilizador -->

           <p>Utilizador: <b><?php echo $dados_utilizador[0]['nome']  ?></b> </p>
           <hr>


             <!-- caixa de permissões -->
<form action="?a=editar_permissoes&id=<?php echo $id_utilizador  ?>" method="post">       
    <div class="caixa_permissoes">
             <!-- Todas | nenhuma -->
             <div class="mb-3">
               <a href="#" onclick="checks(true); return false;">Todas </a> | 
               <a href="#" onclick="checks(false); return false;">Nenhumas </a>  
             </div>
             <?php
             //existe apenas 3 tipos de permissão que se destacam no inicio da string
            // neste caso escolhi só a 1ª a de administrador
            //    string: 1001111111111111111111111111111111111111111111111111111111
             $permissoes = include('inc/permissoes.php');
             $id = 0;//para contar o indice
//===========================================================================================
foreach($permissoes as $permissao){  ?> <!--interrupção do foreach  -->
                       

         <div class="checkbox">
            <label for="check_permissao"><!--check_permissao[] array para defenir as checkboxes-->
            <?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
            <?php
               //vamos buscar o valor da permissão dos dados  do utilizador na bd
               // substr() retorna uma parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
               $ptemp = substr($dados_utilizador[0]['permissoes'], $id, 1);//ptemp permissao temporaria
              
            ?>
            
            
            <?php if($ptemp == 1) : ?>
            <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php echo $id  ?>" checked>
            <?php else : ?>
            <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php echo $id  ?>" >
            <?php endif; ?>
            <?php //outra  forma mais simples de verificar os checks ?>        
            <?php // $checked = $ptemp == '1' ? 'checked' : ''; ?> 
            <!-- <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php //echo $id  ?>" <?php echo $checked  ?> > -->
       



           <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
            <span class="permissao-titulo"><?php   echo $permissao['permissao'] ?> </span>
            </label>
            <p class="permissao-sumario"><?php   echo $permissao['sumario'] ?></p>
          </div>
<?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->
    </div>
<!-- //=========================================================================================== -->
    <!-- Botões -->
    <div class="text-center mt-5">
       <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-150">
        <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
       <!-- botão de submissão -->
       <button type="submit" class="btn btn-primary btn-size-150">
       <i class="fa fa-edit"></i> &nbsp Atualizar</button>
    </div>
</form>         
        </div>
      </div>
   </div>
  
  <?php endif;  ?> 