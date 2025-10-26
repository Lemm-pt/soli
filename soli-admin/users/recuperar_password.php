<?php

    // ========================================
    // formulário de login
    // ========================================    
    
    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    $erro = false;
    $mensagem = '';
    $mensagem_enviada = false;


    // verificar se existe um POST
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $text_email = $_POST['text_email'];

        //criar o objeto da base de dados
        $gestor = new cl_gestorBD();

        //parametros
        $parametros = [
            ':email' => $text_email
        ];

        //pesquisar na bd para verificar se existe conta de utilizador com este email
        $dados = $gestor->EXE_QUERY('SELECT * FROM soli_utilizadores WHERE email = :email',$parametros);

        //verificar se foi encontrado email
        if(count($dados) == 0){
            $erro = true;
            $mensagem = 'Não foi encontrada conta de utilizador com este email.';
        } else{
        
        //no caso de não haver erro (foi encontrada conta de utilizador com o email indicado)
        //echo 'ok';
            //recuperar a password            
            $nova_password = funcoes::CriarCodigoAlfanumerico(15);

            //enviar o email
            $email = new emails();
           // $mensagem_enviada =  $email->EnviarEmail($nova_password);

           // preparação dos dados do email 
           //$temp array que vai com os parametros para a função EnviarEmail da class emails
            $temp = [
                $dados[0]['email'],
                'SOLI',
                '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px;"> SOLI RECUPERAÇÃO DA PASSWORD</h3>
                <h5 style="color: blue; font-weight: bold; margin-left: 30px;"> Nova palavra-passe: <span style="color: #660033;">' .$nova_password. '</span></h5>'
            ];

        //     //envio do email
           $mensagem_enviada = $email->EnviarEmail($temp);
           //echo  $nova_password;

            //alterar a senha na bd
            if($mensagem_enviada){
                $id_utilizador = $dados[0]['id_utilizador'];

                $parametros = [
                    ':id_utilizador'    => $id_utilizador,
                    ':palavra_passe'    => md5($nova_password)
                ];

                $gestor->EXE_NON_QUERY(
                    'UPDATE soli_utilizadores
                    SET palavra_passe = :palavra_passe
                    WHERE id_utilizador = :id_utilizador', $parametros);

                //LOG
                funcoes::CriarLOG('O utilizador '.$dados[0]['nome'].' solicitou recuperação da password.', $dados[0]['nome']);

            } else {
                //aconteceu um erro
                $erro = true;
                $mensagem = 'ATENÇÃO: O email de recuperação não foi enviado com sucesso. Tente novamente.';
            }
        }// fim else
    }// fim request
?>

<?php if($mensagem_enviada == false) : ?>

    <!-- apresentação de erro -->
    <?php if($erro): ?>
        <div class="alert alert-danger text-center">
            <?php echo $mensagem ?>
        </div>
    <?php endif; ?>

    <!-- apresentação do formulário -->
    <div class="container-fluid">    
        <div class="row justify-content-center">
            <div class="col-md-4 card m-3 p-3">
            
                <form action="?a=recuperar_password" method="post">                
                    <div class="text-center">
                    <h3 class="text-center text-success">Recuperar Password</h3>
                    <p class="text-center text-info">Coloque aqui o seu endereço de email para recuperação da password.</p>
                    </div>
                    <div class="form-group">
                        <input type="email" name="text_email" class="form-control" placeholder="email" required>
                    </div>                
                    <div class="form-group text-center">
                        <a href="?a=inicio" class="btn btn-primary btn-size-150">Cancelar</a>
                        <button role="submit" class="btn btn-primary m-2 btn-size-150">Recuperar</button>
                    </div>
                </form>            
            </div>        
        </div>
    </div>

<?php else :?>
    <!-- apresentação da mensagem de sucesso na recuperação da password -->
    <div class="container-fluid">    
        <div class="row justify-content-center">
            <div class="col-md-4 card m-3 p-3 text-center">
            
            <h2 class="text-center text-success">RECUPERAÇÃO COM SUCESSO</h2>
            <p class="text-center text-info h6">A recuperação da password foi efetuada com sucesso.<br>Consulte a sua caixa de entrada do email para conhecer a nova password.<br>
             <span class="text-danger">(Recomenda-se que depois de entrar altere a sua palavra-passe nas definições  <i class="fa fa-cog"></i> )</span>
            </p>

            <div class="text-center">
            <a href="?a=inicio" class="btn btn-primary btn-size-150">Voltar</a>
            </div>

            </div>                    
        </div>
    </div>
<?php endif; ?>