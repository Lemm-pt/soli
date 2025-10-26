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

    //verificar permissão
    //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(funcoes::Permissao(0) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(2) ||
    funcoes::Permissao(3)
     ){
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
     $gestor= new cl_gestorBD();//abrir a class de ligação pdo
     $dados_colaborador = null;//defenir variável para buscar os dados
    //se não existir nenhum erro (problema) pode avançar
     if(!$erro_permissao){
         //vamos buscar os dados do utilizador e torná-lo em 1 array associativo com indice 0
         $parametros = [':id_colaborador'  => $id_colaborador];
         $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                   WHERE id_colaborador = :id_colaborador', $parametros);
     }
    //==============================================================================
     //para modificar as permissões
    if($_SERVER['REQUEST_METHOD'] == 'POST'){


        $total_permissoes = (count(include('inc/permissoes_clientes.php')));
        $permissoes = [];//array de permissões //para testes var_dump($permissoes);
        
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $permissoes_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($i=0; $i < 100; $i++) { 
            if($i<$total_permissoes){//se ainda estiver a analisar dentro do universo das permissões
              if(in_array($i, $permissoes)){//se $i existir dentro do array das permissoes
                $permissoes_finais.='1'; //as permissoes serão igual a 1 na sring     
            } else {
              $permissoes_finais.='0';
            } 
        } else {



        $total_cargos = (count(include('inc/cargos.php')));
        $cargos = [];//array de permissões //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_cargo'])){
            $cargos = $_POST['check_cargo'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $cargos_finais = '';
        for ($i=0; $i < 100; $i++) { 
            if($i<$total_cargos){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($i, $cargos)){//se $i existir dentro do array das permissoes
                    $cargos_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $cargos_finais.='0';
                }
            } else {
              $permissoes_finais.='1';
               
              if($cargos_finais[3]  == '1'  || 
                 $cargos_finais[4]  == '1'  ||
                 $cargos_finais[5]  == '1'  ||
                 $cargos_finais[6]  == '1'  ||
                 $cargos_finais[7]  == '1'  ||
                 $cargos_finais[8]  == '1'  ||
                 $cargos_finais[9]  == '1'  ||
                 $cargos_finais[10] == '1'  ||
                 $cargos_finais[11] == '1'  ||
                 $cargos_finais[12] == '1'  ||
                 $cargos_finais[13] == '1'  ||
                 $cargos_finais[14] == '1'  ||
                 $cargos_finais[15] == '1' ) {

                $permissoes_finais[4] = '1';
              }

              if($cargos_finais[16] == '1'  || 
              $cargos_finais[17] == '1'  ||
              $cargos_finais[18] == '1'  ||
              $cargos_finais[19] == '1'  ||
              $cargos_finais[20] == '1'  ||
              $cargos_finais[21] == '1'  ||
              $cargos_finais[22] == '1'  ||
              $cargos_finais[23] == '1'  ||
              $cargos_finais[24] == '1'  ||
              $cargos_finais[25] == '1'  ||
              $cargos_finais[26] == '1'  ||
              $cargos_finais[27] == '1'
              ) {

             $permissoes_finais[5] = '1';
           }


           if($cargos_finais[29] == '1'  || 
           $cargos_finais[30] == '1'  ||
           $cargos_finais[31] == '1'  ||
           $cargos_finais[32] == '1'  ||
           $cargos_finais[33] == '1'
           ) {

          $permissoes_finais[6] = '1';
        }

        if($cargos_finais[34] == '1'  || 
        $cargos_finais[35] == '1'  ||
        $cargos_finais[36] == '1'  ||
        $cargos_finais[37] == '1'  ||
        $cargos_finais[38] == '1'  ||
        $cargos_finais[39] == '1'
        ) {

       $permissoes_finais[7] = '1';
     }

     if($cargos_finais[0] == '1'  || 
        $cargos_finais[1] == '1' 
     ) {
         $permissoes_finais[9] = '1';
     }

 } 
 }   
 }   
       //atualizar as permissoes na base de dados
       $parametros = [
                      ':id_colaborador'  => $id_colaborador,
                      ':cargos'          => $cargos_finais,
                      ':permissoes'      => $permissoes_finais,
                      ':atualizado_em'   => DATAS::DataHoraAtualBD()
                     ];
        $gestor->EXE_NON_QUERY('UPDATE soli_colaboradores
                                 SET cargos = :cargos,
                                      permissoes = :permissoes,
                                     atualizado_em = :atualizado_em
                                 WHERE id_colaborador = :id_colaborador', $parametros);
        //a clasura final where é importante para especificar onde vai modificar senão modificaria todos os utilizadores
      
        //recarregar os dados do utilizador para mostrar o que foi atualizado nas checks permissoes
        $parametros = [':id_colaborador'  => $id_colaborador];
        $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                  WHERE id_colaborador = :id_colaborador', $parametros); 
      
         $sucesso = true;
         $mensagem = 'Dados atualizados com sucesso';
   
            //LOG
          // 1ª variavel-- o nome do utilizador para a mensagem(1ºparametro da função CriarLog )
          //  2ª variavel o nome do utilizador que foi eliminado para a mensagem(1ºparametro da função CriarLog )
          // 3ª variavel nome de utilizador para o 2º parametro da função CriarLog que fica na coluna utilizador
        
          funcoes::CriarLOG('Colaborador '.$_SESSION['nome_colaborador'].' alterou os cargos do colaborador: '. $dados_colaborador[0]['nome']  , $_SESSION['nome_colaborador']);


 }
 }
?>   
<!-- //=========================================================================-->
<?php // para aparecer o quadro de não permissão se tentar entrar atraves da url diretamente com o link ?>

  <?php if($erro_permissao) :  ?>
  <?php include('inc/sem_permissao.php') ?>
  <?php else :  ?>

   <!-- mensagem de sucesso -->
   <?php if($sucesso) : ?>

    <div class="aleert alert-success text-center p-3 h3 "> <i class="fas fa-smile-wink h1"></i> <br><?php echo $mensagem ?></div>

     <?php elseif(isset($dados_colaborador[0]['nome'])) :  ?>

   


     <?php else:  ?>

     <div class="container">
         <div class="row mt-4 mb-5">
           <div class="col-md-6 offset-md-3 text-center">
            <p class="alert alert-danger">
            <i class="far fa-grin-tongue-squint h1"></i>  <br>Não existe colaborador com estes parametros.</p>
            <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-100">
               <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
               <?php  exit(); ?>
           </div>
         </div>
       </div>

   <?php endif;   ?>
  
   <div class="container">
      <div class="row mt-3 mb-3 p-3">
        <div class="col-10 offset-1  card p-4 fundo borda"><?php // 2+2 = 4  +8 = 12   ?>

       
           <h4 class="text-center text-success">
           
             <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-50 mr-2">
             <i class="fas fa-arrow-left"></i> </a>
           
            Editar Cargos para cada máquina</h4>
           <hr>




           <!-- Dados do utilizador -->

           <p class="text-primary h5"> <i class="fas fa-id-card-alt h1"></i> &nbsp Colaborador: 
            <span class=" h4 text-warning"><b><?php echo $dados_colaborador[0]['nome']  ?></b></span> </p>
           <hr>


             <!-- caixa de permissões -->
<form action="?a=editar_cargos&id=<?php echo $id_colaborador  ?>" method="post">       
    <div class="caixa_permissoes ">
             <!-- Todas | nenhuma -->
             <div class="mb-3">
               <a href="#" onclick="checks(true); return false;">Todas </a> | 
               <a href="#" onclick="checks(false); return false;">Nenhumas </a>  
             </div>
             <?php
             //existe apenas 3 tipos de permissão que se destacam no inicio da string
            // neste caso escolhi só a 1ª a de administrador
            //    string: 1001111111111111111111111111111111111111111111111111111111
             $cargos = include('inc/cargos.php');
             $id = 0;//para contar o indice
//===========================================================================================
foreach($cargos as $cargo){  ?> <!--interrupção do foreach  -->
                       

         <div class="checkbox">
            <label for="check_cargo<?php echo $id  ?>"><!--check_permissao[] array para defenir as checkboxes-->
            <?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
            <?php
               //vamos buscar o valor da permissão dos dados  do utilizador na bd
               // substr() retorna um
                $ptemp = substr($dados_colaborador[0]['cargos'], $id, 1)  ;//a parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
             //ptemp permissao temporaria
              
            ?>
            
            
            <?php if($ptemp == 1) : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" checked>
            <?php else : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" >
            <?php endif; ?>
            <?php //outra  forma mais simples de verificar os checks ?>        
            <?php // $checked = $ptemp == '1' ? 'checked' : ''; ?> 
            <!-- <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php //echo $id  ?>" <?php echo $checked  ?> > -->
       



           <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
            <span class="permissao-titulo h5"><?php   echo $cargo['maquina'] ?> </span>
            </label>
            <p class="permissao-sumario"><?php   echo $cargo['pavilhao'] ?></p>
            <hr>
          </div>
<?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->
    </div>
<!-- //=========================================================================================== -->
    <!-- Botões -->
    <div class="text-center mt-5">
       <a href="?a=utilizadores_gerir" class="btn btn-primary btn-size-150 sombra m-2">
        <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
       <!-- botão de submissão -->
       <button type="submit" class="btn btn-primary btn-size-150 sombra m-2">
       <i class="fa fa-edit"></i> &nbsp Atualizar</button>
    </div>
</form>         
        </div>
      </div>
   </div>
  
  <?php endif;  ?> 

  <?php

}else{

include('inc/sem_permissao.php');
}

?>