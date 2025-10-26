<?php

    // ========================================
    // formulário de login
    // ========================================    
    
    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    $erro = true;    
    $mensagem = '';
    
    //verificar se foi feito um POST    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        //echo 'aqui'; die();
        
        //verificar se os dados do login estão corretos
        $gestor = new cl_gestorBD();

        //preparação dos parâmetros
        $parametros = [
            ':nome'       => $_POST['text_utilizador'],
            ':palavra_passe'    => md5($_POST['text_password'])
        ];

        //procurar o utilizador na base de dados
        $dados = $gestor->EXE_QUERY(
            'SELECT * FROM soli_utilizadores
             WHERE nome = :nome
             AND palavra_passe = :palavra_passe',$parametros);
        
        if(count($dados) == 0){
            //login inválido
            $erro = true;
            $mensagem = 'Dados de login inválidos.';
        } else {
            //login válido
            $erro = false;
            //inicia a sessão
            funcoes::IniciarSessao($dados);

            //LOG
            funcoes::CriarLOG('Utilizador '.$_SESSION['nome'].' fez login.', $_SESSION['nome']);
        }
    }
?>

<?php if($erro) : // =============================?>

<?php 
        if($mensagem!=''){
            echo '<div class="alert alert-danger text-center ml-5 mr-5 ">
            <i class="fas fa-frown h3 text-warning"></i> '.$mensagem.'</div>';
        }
    ?>


<div class="container-fluid style=" style="background-color:aquamarine">
    <div class="row justify-content-center">
        <div class="col-md-4 card m-3 p-3" style="background-color:aqua">

            <form action="?a=login" method="post">
                <div class="form-group">
                    <i class="fas fa-user text-success h1 shadow"></i>
                    <input type="text" name="text_utilizador" class="form-control" placeholder="Nome"
                        title="No mínimo 3 e no máximo 50 caracteres." pattern=".{3,50}" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-key text-success h1 shadow"></i>
                    <input type="password" name="text_password" class="form-control" placeholder="Palavra-passe"
                        title="No mínimo 3 e no máximo 20 caracteres." pattern=".{3,20}" required>

                </div>
                <div class="form-group text-center">
                    <button role="submit" class="btn btn-success btn-size-150">Entrar</button>
                </div>
            </form>

            <div class="text-center ">
                <a class="text-danger font-weight-bold" href="?a=recuperar_password">
                    <i class="fab fa-keycdn h3"></i> Recuperar password</a>
            </div>

        </div>

        <div class="container-fluid  text-center">

            <a href="?a=setup" class="btn btn-primary p-2 btn-300">setup</a>

        </div>
    </div>
</div>

<?php else : // ==================================?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-4 card m-3 p-3 text-center shadow">
            <p class="h5 text-success">Bem-vindo, <strong><?php echo $dados[0]['nome'] ?></strong></p>
            <a href="?a=inicio" class="btn btn-primary h4 p-1">Avançar</a>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- <p class=" text-center "><a href="?a=setup" class="text-decoration-none text-white"> Setup</a></p> -->