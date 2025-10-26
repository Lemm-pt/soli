<?php 
    // ========================================
    // perfil - alterar email
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    //define o erro
    $erro = false;
    $sucesso = false;
    $mensagem = '';

    //verifica se foi feito post
    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        //busca o valor inserido no input
        $novo_email = $_POST['text_novo_email'];
        
        $gestor = new cl_gestorBD();

        // -----------------------------------
        //verificações

        // verifica se o novo email está a ser usado por outro utilizador
        $parametros = [
            ':id_utilizador'    => $_SESSION['id_utilizador'],
            ':email'            => $novo_email
        ];

        //se tem um email igual e id_utilizador diferente
     //outro utilizador com o mesmo email, neste caso o email está a ser usado por outro utilizador

        $dados = $gestor->EXE_QUERY(
            'SELECT id_utilizador, email FROM soli_utilizadores
             WHERE id_utilizador <> :id_utilizador
             AND email = :email',$parametros);

        if(count($dados) != 0){//se tiver valores se existiu uma linha na BD
            //existe um utilizador com o mesmo email
            $erro = true;
            $mensagem = '<i class="fas fa-exclamation-triangle"></i> Já existe outro utilizador com o mesmo email.';
        }

        // atualizar o email na bd        
        if(!$erro){//se não aconteceu nenhum erro atualiza na base de dados
            
            $data_atualizacao = new DateTime();

            $parametros = [
                ':id_utilizador'    => $_SESSION['id_utilizador'],
                ':email'            => $novo_email,
                ':atualizado_em'    => $data_atualizacao->format('Y-m-d H:i:s')
            ];

            $gestor->EXE_NON_QUERY(
                'UPDATE soli_utilizadores SET
                 email = :email,
                 atualizado_em = :atualizado_em 
                 WHERE id_utilizador = :id_utilizador          
                ',$parametros);
            
            $sucesso = true;
            $mensagem = 'Email atualizado com sucesso.';

            //atualiza o email na sessão
            $_SESSION['email'] = $novo_email;

            //LOG
            funcoes::CriarLOG('Utilizador '.$_SESSION['nome'].' alterou o seu email.',$_SESSION['nome']);
        }
    }
// ==========================================================================
?>

<?php if($erro) : ?>
    <div class="alert alert-danger text-center shadow">
        <?php echo $mensagem ?>
    </div>
<?php endif; ?>

<?php if($sucesso) : ?>
    <div class="alert alert-success text-center shadow">
        <?php echo $mensagem ?>
    </div>
<?php endif; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col card m-3 p-3">
            <h4 class="text-center text-success">ALTERAR EMAIL</h4>
            <hr>

            <!-- apresenta o email atual -->
            <div class="text-center">
            <i class="fa fa-envelope text-info h4"></i> Email atual: <strong><?php echo $_SESSION['email'] ?></strong>
            </div>

            <hr>

            <!-- formulário -->
            <form action="?a=perfil_alterar_email" method="post">

                <div class="col-sm-4 offset-sm-4 justify-content-center">
                    <div class="form-group">
                        <label> <i class="fa fa-envelope text-info h4"></i> Novo email:</label>
                        <input type="email" 
                               class="form-control" 
                               name="text_novo_email"
                               required 
                               title="No mínimo 5 e no máximo 50 caracteres."
                               pattern=".{5,50}"
                               >
                    </div>
                </div>

                <div class="text-center">
                    <a href="?a=perfil" class="btn btn-primary btn-size-150 shadow">
                    <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                    <button role="submit" class="btn btn-primary btn-size-150 shadow">Alterar</button>                    
                </div>

            </form>

        </div>        
    </div>
</div>