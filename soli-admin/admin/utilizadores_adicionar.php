<?php
    // ========================================
    // gestão de utilizadores - adicionar novo utilizador
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }
    
    //verificar permissão
     //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    $erro_permissao = false;
    if(!funcoes::Permissao(1)){
        $erro_permissao = true;
    }
    
    $gestor = new cl_gestorBD();//class para ter acesso à bd em gestorBD.php
    $erro = false;
    $sucesso = false;
    $mensagem = '';


    //==================================================================================
    //codigo que é lido quando o post é acionado
        
    //-----------verificar se foi feito um post adicionar utilizadores----------------
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        //vai buscar os valores do formulário
        $nome =             $_POST['text_nome'];
        $password  =        $_POST['text_password'];
        $email =            $_POST['text_email'];

        //permissoes
        //contar total de permissoes em admin permissoes.php e carregar o array
        $total_permissoes = (count(include('inc/permissoes.php')));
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
                    $permissoes_finais.='1'; //as permissoes serão igual a 1 na string       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $permissoes_finais.='0';
                }
            } else {
                $permissoes_finais.='1';
            } 
        }   
        //para teste echo $permissoes_finais;//mostra a string com zeros e uns defenidos
    
        
        //------------------------------------------------------
        // verifica os dados na base de dados

        //------------------------------------------------------
        // verfica se existe utilizador com nome igual
        $parametros = [//defenir os parametros
            ':nome' => $nome
        ];

        $dtemp = $gestor->EXE_QUERY('SELECT nome 
                                     FROM soli_utilizadores
                                     WHERE nome = :nome', $parametros);
        if(count($dtemp)!=0){//se existe linhas afectadas se obteu resultados
            $erro = true; //é porque existe um utilizador com o mesmo nome
            $mensagem = '<i class="fas fa-exclamation-triangle"></i> Já existe um utilizador com o mesmo nome.';
        }

        //------------------------------------------------------
        //verifica se existe outro utilizador com o mesmo email
        if(!$erro){//se não hover erros anteriormente
            $parametros = [//defenir os parametros
                ':email' => $email
            ];

            $dtemp = $gestor->EXE_QUERY('SELECT email 
                                         FROM soli_utilizadores
                                         WHERE email = :email', $parametros);
            if(count($dtemp)!=0){//se existe linhas afectadas se obteu resultados
                $erro = true; //é porque existe um utilizador com o mesmo email
                $mensagem = ' <i class="fas fa-exclamation-triangle"></i> Já existe outro utilizador com o mesmo email.';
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
                ':permissoes'       => $permissoes_finais,
                ':criado_em'        => DATAS::DataHoraAtualBD(),//class em inc cl_datas.php função DataHoraAtualBD()
                ':atualizado_em'    => DATAS::DataHoraAtualBD()
            ];

   // echo DATAS::DataHoraAtualBD();//para testes os dois pontos :: usa se porque é uma função estatica


             //iserir os dados do novo utilizador na bd
            $gestor->EXE_NON_QUERY('  
                INSERT INTO soli_utilizadores
                    (nome, palavra_passe, email, permissoes, criado_em, atualizado_em)
                VALUES
                    (:nome, :palavra_passe, :email, :permissoes, :criado_em, :atualizado_em)',$parametros);
            

            //enviar o email para o novo utilizador   
            $mensagem = [
                $email,
                'Soli ',
                '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px; background-color: aqua">
                SOLI <br>
                    Criação da sua conta de utilizador para entrar no backend da app
                 </h3>
              <h4 style="color: blue; font-weight: bold; margin-left: 30px;">
                 Nome: <span style="color: #660033;">' .$nome. '</span> <br> 
                 palavra-passe: <span style="color: #660033;">' .$password. '</span><br>
                 (De seguida poderá mudar a palavra-passe no seu perfil)
              </h4>'
            ];
            $mail = new emails();
            $mail->EnviarEmail($mensagem);
            

            //apresentar um alerta de sucesso
            echo '<div class="alert alert-success text-center">Novo utilizador adicionado com sucesso.</div>';

              // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
              funcoes::CriarLOG('O administrador '.$_SESSION['nome'].' adicionou um novo utilizador: ' .$nome. '.', $_SESSION['nome']);
        }
        
    }
   
    //==================================================================================
?>

<!-- apresenta o erro no caso de existir -->
<?php 
    if($erro){
        echo '<div class="alert alert-danger text-center">'.$mensagem.'</div>';
    }
?>

<div class="container" style="background-color:aquamarine">
    <div class="row justify-content-center" >
        <div class="col-sm-8 card m-3 p-3 shadow" style="background-color:aqua">
        <h4 class="text-center text-success">ADICIONAR NOVO UTILIZADOR</h4>
        <hr>
        
        <!-- formulário para adicionar novo utilizador -->  <!-- action recarrega o mesmo ficheiro -->
        <form action="?a=utilizadores_adicionar" method="post">

             <!-- nome  -->
             <div class="form-group">
                <label>Nome:</label>
                <input type="text"
                       name="text_nome"
                       class="form-control"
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
                            class="form-control"
                            pattern=".{3,30}"
                            title="Entre 3 e 30 caracteres."
                            required>
                    </div>
                    <div class="col">
                        <button type="button" class="btn btn-primary" onclick="gerarPassword(10)">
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
                       class="form-control"
                       pattern=".{3,50}"
                       title="Entre 3 e 50 caracteres."
                       required>
            </div>

            <div class="text-center">
               <a href="?a=utilizadores_gerir" class="btn btn-danger btn-size-150 mb-2">
               <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
               <button class="btn btn-success btn-size-150 mb-2">
               <i class="fa fa-user-plus"></i> &nbsp Criar </button>
        </div>

        <hr>
 
        <div class="text-center m-3">
            
               <button type="button" 
                  class="btn btn-primary btn-size-170"
                  data-toggle="collapse" 
                  data-target="#caixa_permissoes" ><!--cardinal para direcionar para o id-->              
                  <i class="fas fa-certificate h3"></i> &nbsp Defenir permissões...</button>
        </div>



        

     <!-- //--------------------------------------------------------------------------------------------- -->
        <!-- caixa de permissões -->
<div class="collapse " id="caixa_permissoes"><?php //colapse para caixa de abrir e fechar ?>
  <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">
          
  
  <!-- //=================================================================== -->

  <div class="text-center h5 text-decoration-none m-2 p-2" style="background-color:#cce6ff"><!--apenas com uma função de javascript-->
         <!-- return false cancela o submit para quando fôr checkado a página não ir para o topo -->
         <a href="#" onclick="checks(true); return false;"> <i class="far fa-check-square"></i> Todas </a>
         &nbsp &nbsp  &nbsp 
         <a href="#" onclick="checks(false); return false;">  <i class="fab fa-sith"></i> Nenhumas </a>  
           
        
       <!-- ================================================================================================= -->
     </div>
  <!-- //=================================================================== -->
    <?php
    
    //existe apenas 3 tipos de permissão que se destacam no inicio da string
    // neste caso escolhi só a 1ª a de administrador
    //    string: 1001111111111111111111111111111111111111111111111111111111
       $permissoes = include('inc/permissoes.php');
        //para testes  var_dump($permissoes);
       $id = 0;//para contar o indice
       foreach($permissoes as $permissao){  ?> <!--interrupção do foreach  -->
               

            <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                  <label for="check_permissao[<?php echo $id ?>]"><!--check_permissao[] array para defenir as checkboxes-->
                    <input type="checkbox" 
                           name="check_permissao[]" 
                           id="check_permissao[<?php echo $id ?>]" 
                           value="<?php echo $id // value vai escrever o indice do titulo da permissão ?>">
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

    </form>
     
             
           
       </div>        
    </div>
</div>
