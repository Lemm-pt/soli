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
        $dados = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores WHERE email = :email',$parametros);

        //verificar se foi encontrado email
        if(count($dados) == 0){
            $erro = true;
            $mensagem = 'Não foi encontrada conta de colaborador com este email.';
        } else{
        
        //no caso de não haver erro (foi encontrada conta de utilizador com o email indicado)
        //echo 'ok';
            //recuperar a password            
            $nova_password = funcoes::CriarCodigoAlfanumericoSemSinais(10);

            //enviar o email
            $email = new emails();
           // $mensagem_enviada =  $email->EnviarEmail($nova_password);

           // preparação dos dados do email 
           //$temp array que vai com os parametros para a função EnviarEmail da class emails
            $temp = [
                $dados[0]['email'],
                'SOLI APP',
                '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px;"> SOLI APP RECUPERAÇÃO DA PASSWORD</h3>
                <h4 style="color: blue; font-weight: bold; margin-left: 30px;"> Nova palavra-passe: <span style="color: #660033;">' .$nova_password. '</span></h4>
                <h6>Poderá alterar a palavra-passe no seu perfil,
                Embora a aplicação exerce mecanismos de encriptação, 
                recomenda-se que não use as mesmas que usa para os outros sistemas.  </h6>'
            ];

        //     //envio do email
           $mensagem_enviada = $email->EnviarEmailCliente($temp);
           //echo  $nova_password;

            //alterar a senha na bd
            if($mensagem_enviada){
                $id_colaborador = $dados[0]['id_colaborador'];

                $parametros = [
                    ':id_colaborador'    => $id_colaborador,
                    ':palavra_passe'     => md5($nova_password)
                ];

                $gestor->EXE_NON_QUERY(
                    'UPDATE soli_colaboradores
                    SET palavra_passe = :palavra_passe
                    WHERE id_colaborador = :id_colaborador', $parametros);

                //LOG
                funcoes::CriarLOG_cliente('O Colaborador '.$dados[0]['nome'].' solicitou recuperação da password.', $dados[0]['nome']);
                funcoes::CriarLOG('O Colaborador '.$dados[0]['nome'].' solicitou recuperação da password.', $dados[0]['nome']);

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
            <div class="col-md-4 card m-3 p-3 fundo">
            
                <form action="?a=recuperar_password" method="post">                
                    <div class="text-center">
                    <h3 class="text-center text-success">Recuperar Password</h3>
                    <p class="text-center text-dark">Coloque aqui o seu endereço de email para recuperação da password.</p>
                    </div>
                    <div class="form-group">
                        <input type="email" name="text_email" class="form-control sombra" placeholder="email" required>
                    </div>                
                    <div class="form-group text-center">
                        <a href="?a=home" class="btn btn-primary btn-size-150 sombra">Cancelar</a>
                        <button role="submit" class="btn btn-primary m-2 btn-size-150 sombra">Recuperar</button>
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
             <span class="text-danger">(Recomenda-se que depois de entrar altere a sua palavra-passe no perfil das definições  <i class="fa fa-cog"></i> )</span>
            </p>

            <div class="text-center">
            <a href="?a=home" class="btn btn-primary btn-size-150 sombra">Voltar</a>
            </div>

            </div>                    
        </div>
    </div>
<?php endif; ?>