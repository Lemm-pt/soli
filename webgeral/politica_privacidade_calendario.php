<?php
if(!isset($_SESSION['a'])){
    exit();
}
?>

<?php
// Verificar se já aceitou a política
if (!isset($_COOKIE['politica_aceite']) && !isset($_COOKIE['privacidade_ok'])) {
    // Se não aceitou, mostrar a política
    if ($_GET['a'] != 'politica_privacidade') {
        header('Location: ?a=politica_privacidade');
        exit();
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Política de Privacidade
                    </h4>
                </div>
                
                <div class="card-body">
                    <!-- Versão Muito Simples -->
                    <div class="text-center mb-4">
                        <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                        <h5 class="text-primary">A sua privacidade é importante para nós</h5>
                    </div>

                    <div class="simple-privacy-content">
                        <!-- O que guardamos -->
                        <div class="privacy-item mb-4 p-3 border rounded bg-light">
                            <h6 class="text-success">
                                <i class="fas fa-check-circle me-2"></i>
                                O que guardamos:
                            </h6>
                            <ul class="list-unstyled mb-0 small">
                                <li>• Turno que seleciona (para lembrar)</li>
                                <li>• Número de visitas (sem saber quem é)</li>
                            </ul>
                        </div>

                        <!-- O que NÃO guardamos -->
                        <div class="privacy-item mb-4 p-3 border rounded bg-light">
                            <h6 class="text-danger">
                                <i class="fas fa-times-circle me-2"></i>
                                O que NÃO guardamos:
                            </h6>
                            <ul class="list-unstyled mb-0 small">
                                <li>• Seu nome ou email</li>
                                <li>• Localização</li>
                                <li>• Dados pessoais</li>
                            </ul>
                        </div>

                        <!-- Para que usamos -->
                        <div class="privacy-item mb-4 p-3 border rounded bg-light">
                            <h6 class="text-primary">
                                <i class="fas fa-info-circle me-2"></i>
                                Para que usamos esta informação:
                            </h6>
                            <ul class="list-unstyled mb-0 small">
                                <li>• Lembrar o seu turno preferido</li>
                                <li>• A aplicação funcionar melhor</li>
                                <li>• Saber quantas pessoas usam a app</li>
                            </ul>
                        </div>

                        <!-- Garantias -->
                        <div class="privacy-item p-3 border rounded bg-success text-white">
                            <h6 class="mb-2">
                                <i class="fas fa-lock me-2"></i>
                                Garantimos:
                            </h6>
                            <p class="mb-0 small">
                                Não vendemos nem partilhamos os seus dados com ninguém. 
                                Tudo fica guardado apenas no seu navegador.
                            </p>
                        </div>
                    </div>

                    <!-- Aceitação -->
                    <div class="text-center mt-4 p-3 bg-light rounded">
                        <p class="mb-3 small">
                            Ao usar esta aplicação, concorda com esta política.
                        </p>
                        <button class="btn btn-success me-2" onclick="aceitarPolitica()">
                            <i class="fas fa-check me-1"></i>Entendi e Aceito
                        </button>
                        <button class="btn btn-outline-secondary" onclick="window.history.back()">
                            <i class="fas fa-arrow-left me-1"></i>Voltar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.simple-privacy-content {
    font-size: 0.9rem;
}

.privacy-item {
    border-left: 4px solid #007bff;
}

.privacy-item.bg-success {
    border-left-color: #28a745;
}
</style>

<script>
function aceitarPolitica() {
    // Guardar que aceitou por 1 ano
    document.cookie = "politica_aceite=sim; max-age=31536000; path=/";
    
    // Mensagem simples
    alert('Obrigado! Pode usar a aplicação normalmente.');
    
    // Voltar para onde estava
    window.history.back();
}

// Ver se já aceitou antes
if (document.cookie.includes('politica_aceite=sim')) {
    console.log('Já aceitou a política');
}
</script>