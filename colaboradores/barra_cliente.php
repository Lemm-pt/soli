<?php
//===========================barra cliente=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
?>

<div class="container-fluid barra-cliente bg-light">
    <div class="row align-items-center py-2">
        <div class="col-12">
            
            <div class="d-flex justify-content-between align-items-center">

                <!-- Logo -->
                <div class="d-flex align-items-center">
                    <a href="?a=<?php echo funcoes::VerificarLoginCliente() ? 'inicio' : 'calendario'; ?>">
                        <img src="images/logo.png" class="logo" alt="logo" width="57px">
                    </a>
                    <span class="h5 ml-3 d-none d-sm-block" style="color:blue; font-style: italic; font-weight: bold; font-size: 25px; font-family: fantasy, Times, serif;"> 
                        SOLI 
                    </span>
                </div>

                <!-- Menu Desktop -->
                <nav class="d-none d-lg-flex align-items-center">

                    <?php if(funcoes::VerificarLoginCliente()) : ?>
                        
                        <span class="mr-4 text-dark d-flex align-items-center">
                            <i class="fas fa-user fa-lg mr-2"></i> <?php echo $_SESSION['nome_colaborador']; ?>
                        </span>

                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog fa-lg"></i> 
                            </button>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="?a=perfil"><i class="fas fa-user-circle"></i> Perfil</a>
                                
                                <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="?a=utilizadores_gerir"><i class="fas fa-users-cog"></i> Gerir Colaboradores</a>
                                <?php endif; ?> 

                                <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="?a=historico_listagem"><i class="fas fa-history"></i> Histórico</a>
                                <?php endif; ?> 

                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="?a=logout"> <i class="fas fa-sign-out-alt"></i> Sair</a>
                            </div>
                        </div>

                    <?php else : ?>

                        <a href="?a=calendario" class="mr-4 text-primary nav-link d-flex align-items-center">
                            <i class="fas fa-calendar-alt fa-lg mr-2"></i> Calendário
                        </a>

                        <a href="?a=bobines" class="mr-4 text-primary nav-link d-flex align-items-center">
                            <i class="fas fa-calculator fa-lg mr-2"></i> CIs Cálculo Resto Bobinas
                        </a>

                        <a href="?a=metros_Tr_9_10" class="mr-4 text-primary nav-link d-flex align-items-center">
                            <i class="fas fa-ruler-horizontal fa-lg mr-2"></i> TR 9/10 Cálculo Cumprimentos
                        </a>

                        <a href="https://lemm.pt/soli_cobre/" class="mr-4 text-primary nav-link d-flex align-items-center" target="_blank">
                            <i class="fas fa-chart-bar fa-lg mr-2"></i> Parâmetros Cobre
                        </a>
                        
                        <!-- <div class="dropdown">
                            <a href="#" class="text-dark nav-link d-flex align-items-center dropdown-toggle" id="loginDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                                ENTRAR
                            </a> 
                            
                            <div class="dropdown-menu dropdown-menu-right p-3" aria-labelledby="loginDropdown" style="min-width: 280px;">
                                <form action="?a=login" method="post">
                                    <input type="text"
                                        class="form-control mt-1"
                                        name="text_numero"
                                        placeholder="Numero"
                                        required
                                        pattern=".{3,50}"
                                        title="Digite entre 3 e 50 caracteres">
                                        
                                    <div class="input-group mt-3">
                                        <input type="password"
                                            class="form-control"
                                            name="text_senha"
                                            placeholder="Palavra-passe"
                                            required
                                            pattern=".{3,20}"
                                            title="Digite entre 3 e 20 caracteres"
                                            id="text-codigo">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="btn-ver">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                
                                    <div class="text-center mt-2"> 
                                        <a href="?a=recuperar_password" 
                                            class="text-danger small">Esqueceu-se da palavra-passe
                                            <i class="fas fa-key ml-1"></i></a>
                                    </div>
                                    <div class="text-center mt-3"> 
                                        <button class="btn btn-primary btn-lg">
                                            <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div> -->

                    <?php endif; ?>
                </nav>

                <!-- Menu Mobile -->
                <div class="d-lg-none">
                    <button class="btn btn-outline-primary" type="button" data-toggle="collapse" data-target="#mobileMenu" aria-controls="mobileMenu" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Collapse Menu Mobile -->
                    <div class="collapse" id="mobileMenu">
                        <div class="card card-body mt-2">
                            <?php if(funcoes::VerificarLoginCliente()) : ?>
                                
                                <div class="d-flex align-items-center mb-3 p-3 bg-light rounded">
                                    <i class="fas fa-user fa-lg mr-3"></i>
                                    <div>
                                        <strong><?php echo $_SESSION['nome_colaborador']; ?></strong>
                                    </div>
                                </div>

                                <div class="list-group">
                                    <a href="?a=perfil" class="list-group-item list-group-item-action">
                                        <i class="fas fa-user-circle mr-2"></i> Perfil
                                    </a>
                                    
                                    <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
                                        <a href="?a=utilizadores_gerir" class="list-group-item list-group-item-action">
                                            <i class="fas fa-users-cog mr-2"></i> Gerir Colaboradores
                                        </a>
                                    <?php endif; ?> 

                                    <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
                                        <a href="?a=historico_listagem" class="list-group-item list-group-item-action">
                                            <i class="fas fa-history mr-2"></i> Histórico
                                        </a>
                                    <?php endif; ?> 

                                    <a href="?a=logout" class="list-group-item list-group-item-action text-danger">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Sair
                                    </a>
                                </div>

                            <?php else : ?>

                                <div class="list-group">
                                    <a href="?a=calendario" class="list-group-item list-group-item-action">
                                        <i class="fas fa-calendar-alt mr-2"></i> Calendário
                                    </a>

                                    <a href="?a=bobines" class="list-group-item list-group-item-action">
                                        <i class="fas fa-calculator mr-2"></i> CIs Cálculo Resto Bobinas
                                    </a>

                                    <a href="?a=metros_Tr_9_10" class="list-group-item list-group-item-action">
                                        <i class="fas fa-ruler-horizontal mr-2"></i> TR 9/10 Cálculo Cumprimentos
                                    </a>

                                    <a href="https://lemm.pt/soli_cobre/" class="list-group-item list-group-item-action" target="_blank">
                                        <i class="fas fa-chart-bar mr-2"></i> Parâmetros Cobre
                                    </a>
                                </div>

                                <hr class="my-3">

                                <!-- Formulário Login Mobile -->
                                <!-- <div class="p-3 bg-light rounded">
                                    <h6 class="mb-3">Entrar</h6>
                                    <form action="?a=login" method="post">
                                        <input type="text"
                                            class="form-control mb-2"
                                            name="text_numero"
                                            placeholder="Numero"
                                            required>
                                            
                                        <div class="input-group mb-3">
                                            <input type="password"
                                                class="form-control"
                                                name="text_senha"
                                                placeholder="Palavra-passe"
                                                required
                                                id="text-codigo-mobile">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="button" id="btn-ver-mobile">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    
                                        <div class="text-center mb-3"> 
                                            <a href="?a=recuperar_password" class="text-danger small">
                                                Esqueceu-se da palavra-passe
                                            </a>
                                        </div>
                                        
                                        <button class="btn btn-primary btn-block">
                                            <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                                        </button>
                                    </form>
                                </div> -->

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr style="border:solid 2px orange; margin-top: 0;">
</div>

<script>
// Script para mostrar/esconder password
document.addEventListener('DOMContentLoaded', function() {
    // Versão Desktop
    const btnVer = document.getElementById('btn-ver');
    const textCodigo = document.getElementById('text-codigo');
    
    if (btnVer && textCodigo) {
        btnVer.addEventListener('click', function() {
            const type = textCodigo.getAttribute('type') === 'password' ? 'text' : 'password';
            textCodigo.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Versão Mobile
    const btnVerMobile = document.getElementById('btn-ver-mobile');
    const textCodigoMobile = document.getElementById('text-codigo-mobile');
    
    if (btnVerMobile && textCodigoMobile) {
        btnVerMobile.addEventListener('click', function() {
            const type = textCodigoMobile.getAttribute('type') === 'password' ? 'text' : 'password';
            textCodigoMobile.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }

    // Fechar menu mobile ao clicar num link
    const mobileLinks = document.querySelectorAll('#mobileMenu .list-group-item, #mobileMenu .dropdown-item');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu && mobileMenu.classList.contains('show')) {
                $('#mobileMenu').collapse('hide');
            }
        });
    });
});
</script>

<style>
.barra-cliente {
    background-color: #f8f9fa !important;
}

/* Ajustes para mobile */
@media (max-width: 991.98px) {
    .logo {
        width: 45px !important;
    }
    
    .navbar-nav .nav-link {
        padding: 0.5rem 0;
    }
}

/* Melhorias nos dropdowns */
.dropdown-menu {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    border: none;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #dee2e6;
    padding: 0.75rem 1rem;
}

.list-group-item:last-child {
    border-bottom: none;
}

/* Ajustes para o menu mobile */
#mobileMenu .card-body {
    padding: 1rem;
}

/* Garantir que o dropdown não fique cortado em mobile */
@media (max-width: 767.98px) {
    .dropdown-menu {
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 90% !important;
        max-width: 300px !important;
    }
}
</style>