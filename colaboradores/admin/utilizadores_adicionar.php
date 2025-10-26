<?php
    // ========================================
    // gestão de utilizadores - adicionar novo utilizador
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

    //print_r($_SESSION); exit();
    
    //verificar permissão
     //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(funcoes::Permissao(2) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(3) ||
    funcoes::Permissao(0) ){
    
    $gestor = new cl_gestorBD();//class para ter acesso à bd em gestorBD.php
    $erro = false;
    $sucesso = false;
    $mensagem = '';



   // echo $empresa; exit();
    //==================================================================================
    //codigo que é lido quando o post é acionado
        
    //-----------verificar se foi feito um post adicionar utilizadores----------------
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        //vai buscar os valores do formulário
        $nome =             $_POST['text_nome'];
        $password  =        $_POST['text_password'];
        $email =            $_POST['text_email'];
        $numero =           $_POST['text_numero'];
     
        

        //permissoes
        //contar total de permissoes em admin permissoes.php e carregar o array
        $total_permissoes = (count(include('inc/permissoes_clientes.php')));
        $permissoes = [];//array de permissões //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_permissao'])){
            $permissoes = $_POST['check_permissao'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $permissoes_finais = '';//para verificar se as caixas de permissao foram checkadas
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


           //cargos
        //contar total de cargos em admin permissoes.php e carregar o array
        $total_cargos = (count(include('inc/cargos.php')));
        $cargos = [];//array de cargos //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_cargo'])){
            $cargos = $_POST['check_cargo'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $cargos_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($j=0; $j < 100; $j++) { 
            if($j<$total_cargos){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($j, $cargos)){//se $i existir dentro do array das permissoes
                    $cargos_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $cargos_finais.='0';
                }
            } else {
               
                if($cargos_finais[3] == 1  || 
                   $cargos_finais[4] == 1  ||
                   $cargos_finais[5] == 1  ||
                   $cargos_finais[6] == 1  ||
                   $cargos_finais[7] == 1  ||
                   $cargos_finais[8] == 1  ||
                   $cargos_finais[9] == 1  ||
                   $cargos_finais[10] == 1  ||
                   $cargos_finais[11] == 1  ||
                   $cargos_finais[12] == 1  ||
                   $cargos_finais[13] == 1  ||
                   $cargos_finais[14] == 1  ||
                   $cargos_finais[15] == 1 ) {
  
                  $permissoes_finais[4] = 1;
                }
  
                if($cargos_finais[16] == 1  || 
                $cargos_finais[17] == 1  ||
                $cargos_finais[18] == 1  ||
                $cargos_finais[19] == 1  ||
                $cargos_finais[20] == 1  ||
                $cargos_finais[21] == 1  ||
                $cargos_finais[22] == 1  ||
                $cargos_finais[23] == 1  ||
                $cargos_finais[24] == 1  ||
                $cargos_finais[25] == 1  ||
                $cargos_finais[26] == 1  ||
                $cargos_finais[27] == 1
                ) {
  
               $permissoes_finais[5] = 1;
             }
  
  
             if($cargos_finais[29] == 1  || 
             $cargos_finais[30] == 1  ||
             $cargos_finais[31] == 1  ||
             $cargos_finais[32] == 1  ||
             $cargos_finais[33] == 1
             ) {
  
            $permissoes_finais[6] = 1;
          }
  
          if($cargos_finais[34] == 1  || 
          $cargos_finais[35] == 1  ||
          $cargos_finais[36] == 1  ||
          $cargos_finais[37] == 1  ||
          $cargos_finais[38] == 1  ||
          $cargos_finais[39] == 1
          ) {
  
         $permissoes_finais[7] = 1;
       }
  
       if($cargos_finais[0] == 1  || 
          $cargos_finais[1] == 1 
       ) {
  
      $permissoes_finais[9] = 1;
    }
  
              } 
          }  
        //para teste echo $permissoes_finais;//mostra a string com zeros e uns defenidos
    
        
        //$cargo =            $_POST['cargo'];



        //------------------------------------------------------
        // verifica os dados na base de dados

        //------------------------------------------------------
        // verfica se existe utilizador com nome igual
        $parametros = [//defenir os parametros
            ':nome' => $nome
          
        ];

        $dtemp = $gestor->EXE_QUERY('SELECT nome 
                                     FROM soli_colaboradores
                                     WHERE nome = :nome', $parametros);
        if(count($dtemp)!=0){//se existe linhas afectadas se obteu resultados
            $erro = true; //é porque existe um utilizador com o mesmo nome
            $mensagem = '<i class="fas fa-exclamation-triangle h2"></i> &nbsp <span class="h4"> Já existe um Colaborador com este nome.</span>';
        }

        //------------------------------------------------------
        //verifica se existe outro utilizador com o mesmo email
        if(!$erro){//se não hover erros anteriormente
            $parametros = [//defenir os parametros
                ':email' => $email
            ];

            $dtemp = $gestor->EXE_QUERY('SELECT email 
                                         FROM soli_colaboradores
                                         WHERE email = :email', $parametros);
            if(count($dtemp)!=0){//se existe linhas afectadas se obteu resultados
                $erro = true; //é porque existe um utilizador com o mesmo email
                $mensagem = ' <i class="fas fa-exclamation-triangle h2"></i> &nbsp <span class="h4"> Já existe outro Colaborador com este email.</span>';
            }                          
        }
        
        // include_once('inc/cl_datas.php'); foi incluida no index
        //------------------------------------------------------
        //guardar na base de dados
        if(!$erro){
            $parametros = [//defenir os parametros id_utilizador não é preciso porque é auto_encremento
                ':nome'             => $nome,
                ':palavra_passe'    => md5($password),
                ':email'            => $email,
                ':numero'           => $numero,
                ':permissoes'       => $permissoes_finais,
                ':cargos'           => $cargos_finais,
                ':validada'         => 1,
                ':criado_em'        => DATAS::DataHoraAtualBD(),//class em inc cl_datas.php função DataHoraAtualBD()
                ':atualizado_em'    => DATAS::DataHoraAtualBD()
            ];

   // echo DATAS::DataHoraAtualBD();//para testes os dois pontos :: usa se porque é uma função estatica


             //iserir os dados do novo utilizador na bd
            $gestor->EXE_NON_QUERY('  
                INSERT INTO soli_colaboradores
                    (nome, palavra_passe, email, numero, permissoes, cargos, validada, criado_em, atualizado_em)
                VALUES
                    (:nome, :palavra_passe, :email, :numero, :permissoes, :cargos, :validada, :criado_em, :atualizado_em)',$parametros);
            

            //enviar o email para o novo utilizador   

            $config = include('inc/config.php');
            $link = $config['BASE_URL'];


            $mensagem = [
                $email,
                'SOLI APP ',
                '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px; background-color: aqua">
                SOLI APP <br>
                    Criação da sua conta de Colaborador para entrar na APP SOLI.
                 </h3>
              <h4 style="color: blue; font-weight: bold; margin-left: 30px;">
                 Nome: <span style="color: #660033;">' .$nome. '</span> <br> 
                 palavra-passe: <span style="color: #660033;">' .$password. '</span><br>
                 Adicionado por: <span style="color: #660033;">' .$_SESSION['nome_colaborador']. '</span><br>
                 (SE desejar poderá mudar a palavra-passe no seu perfil <i class="fas fa-cog"></i>)<br><br>

                 LINK: &nbsp  ' . $link .'
              </h4>'
            ];
            $mail = new emails();
            $mail->EnviarEmailCliente($mensagem);
            

            //apresentar um alerta de sucesso
            echo '<div class="alert alert-success text-center sombra container mt-3">
                     <i class="fas fa-check h2"></i> 
                      &nbsp <span class="h4"> Novo colaborador adicionado com sucesso.</span>
                

                 <a href="?a=utilizadores_gerir" class="btn btn-danger btn-size-150 m-3 h4 sombra">
                 <i class="fas fa-arrow-alt-circle-left h2"></i> &nbsp Voltar </a>
             </div>'  
         ;
              // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
              funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' adicionou um novo colaborador: ' .$nome. '.', $_SESSION['nome_colaborador']);
              funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' adicionou um novo colaborador: ' .$nome. '.', $_SESSION['nome_colaborador']);
        }
        
    }
   
    //==================================================================================
?>

<!-- apresenta o erro no caso de existir -->
<?php 
    if($erro){
        echo '<div class="alert alert-danger text-center sombra container mt-3">'.$mensagem.'</div>';
    }
?>

<div class="container" style="background-color:aquamarine">
    <div class="row justify-content-center" >
        <div class="col-sm-8 card m-3 p-3 " style="background-color:aqua">
        <h4 class="text-center text-success">ADICIONAR NOVO COLABORADOR</h4>
        <hr>
        
        <!-- formulário para adicionar novo utilizador -->  <!-- action recarrega o mesmo ficheiro -->
        <form action="?a=utilizadores_adicionar" method="post">

             <!-- nome  -->
             <div class="form-group">
                <label>Nome:</label>
                <input type="text"
                       name="text_nome"
                       class="form-control sombra"
                       pattern=".{3,50}"
                       title="Entre 3 e 50 caracteres."
                       required>
            </div>
        
            <!-- password -->
            <div class="form-group">
                <label>Password:</label>

                <div class="row">                    
                    <div class="col">
                        <input type="text"
                            name="text_password"
                            id="text_password"
                            class="form-control sombra"
                            pattern=".{3,30}"
                            title="Entre 3 e 30 caracteres."
                            required>
                    </div>
                    <div class="col">
                        <button type="button" class="btn btn-primary sombra" onclick="gerarPassword(10)">
                        <i class="fas fa-cogs h5"></i>  Gerar password
                        </button>
                    </div>
                </div>
            </div>


            <!-- email -->
            <div class="form-group">
                <label>Email:</label>
                <input type="email"
                       name="text_email"
                       class="form-control sombra"
                       pattern=".{3,50}"
                       title="Entre 3 e 50 caracteres."
                       required>
            </div>


               <!-- email -->
               <div class="form-group">
                <label>Número:</label>
                <input type="text"
                       name="text_numero"
                       class="form-control sombra"
                       pattern=".{5}"
                       title="Digite apenas 5 caracteres."
                       required>
            </div>
       

        <hr>
 
        <div class="text-center m-3">
            
               <button type="button" 
                  class="btn btn-primary btn-size-170 sombra"
                  data-toggle="collapse" 
                  data-target="#caixa_permissoes" ><!--cardinal para direcionar para o id-->              
                  <i class="fas fa-certificate h3"></i> <span class="h4 text-white"> &nbsp Defenir Permissões &nbsp </span>
               <i class="far fa-hand-point-down h2"></i>&nbsp
               <i class="far fa-hand-point-up h2"></i>&nbsp
                  </button>
        </div>


        <div class="text-center m-3">
            
            <button type="button" 
               class="btn btn-warning btn-size-170 sombra"
               data-toggle="collapse" 
               data-target="#caixa_cargos" ><!--cardinal para direcionar para o id-->              
               &nbsp <i class="fas fa-tachometer-alt h3"></i> <span class="h4 text-white"> &nbsp Defenir Cargos &nbsp &nbsp &nbsp</span>
               <i class="far fa-hand-point-down h2"></i>&nbsp
               <i class="far fa-hand-point-up h2"></i>&nbsp
            </button>
     </div>


 



        

     <!-- //--------------------------------------------------------------------------------------------- -->
        <!-- caixa de permissões -->
<div class="collapse " id="caixa_permissoes"><?php //colapse para caixa de abrir e fechar ?>
  <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">
          
  
  <!-- //=================================================================== -->
    <?php
    
    //existe apenas 3 tipos de permissão que se destacam no inicio da string
    // neste caso escolhi só a 1ª a de administrador
    //    string: 1001111111111111111111111111111111111111111111111111111111
       $permissoes = include('inc/permissoes_clientes.php');
        //para testes  var_dump($permissoes);
       $id = 0;//para contar o indice
       foreach($permissoes as $permissao){  ?> <!--interrupção do foreach  -->
               

            <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                  <label for="check_permissao[<?php echo $id ?>]"><!--check_permissao[] array para defenir as checkboxes-->
                  <?php if($id == 0) : ?>
                    <input type="checkbox" name="check_permissao[]" id="check_permissao<?php echo $id  ?>"  value="<?php echo $id  ?>" disabled>
                  <?php else: ?>
                    <input type="checkbox" 
                           name="check_permissao[]" 
                           id="check_permissao[<?php echo $id ?>]" 
                           value="<?php echo $id // value vai escrever o indice do titulo da permissão ?>"
                           checked>
                  <?php endif ?>
                    <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
                         <span class="permissao-titulo"><?php  echo $permissao['permissao'] ?> </span>
                   </label>
                     <p class="permissao-sumario"><?php   echo $permissao['sumario'] ?></p>
                    
           
            </div>

            <?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->

      <!-- Todas | nenhuma -->
        <!-- <div>//return false cancela o submit para quando fôr checkado a página não ir para o topo
            <a href="#" onclick="checksTodas(); return false">Todas </a> | 
            <a href="#" onclick="checksNenhumas(); return false">Nenhumas </a>  
           
        </div> -->

    
  </div>
 </div>



 <!-- ///////////////////////////////////////  defenir cargos  ///////////////////////////////////////////////////////////// -->







          <!-- //--------------------------------------------------------------------------------------------- -->
        <!-- caixa de permissões -->
<div class="collapse " id="caixa_cargos"><?php //colapse para caixa de abrir e fechar ?>
  <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">
          
  
  <!-- //=================================================================== -->
  <!-- //=================================================================== -->
    <?php
    
    //existe apenas 3 tipos de permissão que se destacam no inicio da string
    // neste caso escolhi só a 1ª a de administrador
    //    string: 1001111111111111111111111111111111111111111111111111111111
       $cargos = include('inc/cargos.php');
        //para testes  var_dump($permissoes);
       $id_cargo = 0;//para contar o indice
       foreach($cargos as $cargo){  ?> <!--interrupção do foreach  -->
               

            <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                  <label for="check_cargos[<?php echo $id_cargo ?>]"><!--check_permissao[] array para defenir as checkboxes-->
                    <input type="checkbox" 
                           name="check_cargo[]" 
                           id="check_cargos[<?php echo $id_cargo ?>]" 
                           value="<?php echo $id_cargo // value vai escrever o indice do titulo da permissão ?>"
                           >
                    <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
                         <span class="permissao-titulo"><?php  echo $cargo['maquina'] ?> </span>
                   </label>
                     <p class="permissao-sumario"><?php   echo $cargo['pavilhao'] ?></p>
                    
           
            </div>

            <?php  $id_cargo++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->

      <!-- Todas | nenhuma -->
        <!-- <div>//return false cancela o submit para quando fôr checkado a página não ir para o topo
            <a href="#" onclick="checksTodas(); return false">Todas </a> | 
            <a href="#" onclick="checksNenhumas(); return false">Nenhumas </a>  
           
        </div> -->

    
  </div>
 </div>






 <div class="text-center">
               <a href="?a=utilizadores_gerir" class="btn btn-danger btn-size-150 m-3 sombra">
               <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
               <button class="btn btn-success btn-size-150 m-3 sombra">
               <i class="fa fa-user-plus"></i> &nbsp Criar </button>
 </div>

    </form>
     
             
           
       </div>        
    </div>
</div>




<?php

}else{

    include('inc/sem_permissao.php');
}

?>
