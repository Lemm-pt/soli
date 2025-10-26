<?php 
    // ========================================
    // barra do utilizador
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    $nome_utilizador = 'Nenhum utilizador ativo.';
    $classe = 'barra_utilizador_inativo';

    //verifica se existe sessão
    if(funcoes::VerificarLogin()){
        $nome_utilizador = $_SESSION['nome'];
        $classe = 'barra_utilizador_ativo';
    }

?>
<div class="barra_utilizadores">
    
    <?php if(funcoes::VerificarLogin()): ?>
        
    <!-- dropdown -->
    <div class="dropdown">
        <!-- mr margin right  de 1 a 5-->
      
        <button class="btn btn-warning dropdown-toggle shadow" type="button" id="d1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-cog"></i> 
        </button>
        <div class="dropdown-menu" aria-labelledby="d1">
            <a class="dropdown-item" href="?a=perfil"><i class="fas fa-user"></i> Acesso ao perfil</a>
            <a class="dropdown-item" href="?a=perfil_alterar_password"> <i class="fas fa-key"></i> Alterar Password</a>
            <a class="dropdown-item" href="?a=perfil_alterar_email"><i class="fas fa-at"></i> Alterar Email</a>
            <div class="dropdown-divider"></div>
            
            <!-- opções disponíveis apenas para admin -->
            <?php if(funcoes::Permissao(1)): ?>
                <a class="dropdown-item" href="?a=utilizadores_gerir"><i class="fas fa-users-cog"></i> Gerir utilizadores</a>
                <div class="dropdown-divider"></div>
                <?php endif; ?> 

                <?php if(funcoes::Permissao(1)): ?>
                <a class="dropdown-item" href="?a=historico_listagem"><i class="fas fa-history"></i> Histórico</a>
                <div class="dropdown-divider"></div>
                <?php endif; ?> 
            
            
            <a class="dropdown-item" href="?a=logout"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </div>

        <span class="mr-1 ml-3 h5 "><i class="fa fa-user mr-1"></i><?php echo $nome_utilizador ?></span>

    </div>

    <?php else : ?>
        <span class="<?php echo $classe ?>"><i class="fa fa-user"></i> <?php echo $nome_utilizador ?></span>            
    <?php endif; ?>
</div>