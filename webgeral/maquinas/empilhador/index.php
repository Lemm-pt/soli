<?php
// verificar a sessão por segurança impede a entrada através da URL
if(!isset($_SESSION['a'])){
    exit();
}

$gestor = new cl_gestorBD();
$erro = false;
$sucesso = false;
$mensagem = '';
$id_colaborador = $_SESSION['id_colaborador'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $numero = $_POST['numero'];
    $pedido = $_POST['pedido'];
    
    if (isset($_POST['check_maquina'])) {
        $maquina = $_POST['check_maquina'];
    } else {
        $erro = true; 
        $mensagem = '<i class="fas fa-exclamation-triangle me-2"></i>Selecione uma máquina';
    }

    if (isset($_POST['horas'])) {
        $horas = $_POST['horas'];
    } elseif($horas == '') {
        $erro = true; 
        $mensagem = '<i class="fas fa-exclamation-triangle me-2"></i>Selecione uma hora';
    }

    if (isset($_POST['urgente'])) {
        $urgente = 1;
    } else {
        $urgente = 0;
    }
    
    $amarelo = 0;
    $laranja = 0;
    $data = new DateTime();
    $agora = $data->format('H');
    $dia = $data->format('d');
    $diferenca = $horas - $agora;

    if($diferenca == 1 && $dia == $data->format('d')){
        $laranja = 1;
    }

    if($diferenca == 2 && $dia == $data->format('d')){
        $amarelo = 1;
    }
    
    include_once('inc/cl_datas.php');
    
    if(!$erro){
        $parametros = [
            'id_colaborador' => $_SESSION['id_colaborador'],
            ':maquina' => $maquina,
            ':pedido' => $pedido,
            ':horas' => $horas,
            ':urgente' => $urgente,
            ':amarelo' => $amarelo,
            ':laranja' => $laranja,
            ':operador' => '',
            ':pedido_em' => DATAS::DataHoraAtualBD()
        ];

        $gestor->EXE_NON_QUERY('  
            INSERT INTO soli_empilhador
                (id_colaborador, maquina, pedido, horas, urgente, amarelo, laranja, operador, pedido_em)
            VALUES
                (:id_colaborador, :maquina, :pedido, :horas, :urgente, :amarelo, :laranja, :operador, :pedido_em)', $parametros);

        echo '<div class="alert alert-success alert-dismissible fade show text-center">
                <i class="fas fa-check-circle me-2"></i>
                Novo pedido solicitado com sucesso.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
        
        funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' solicitou um pedido ao empilhador: ' .$pedido. '.', $_SESSION['nome_colaborador']);
        funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' solicitou um pedido ao empilhador: ' .$pedido. '.', $_SESSION['nome_colaborador']);
    }
}

if($erro){
    echo '<div class="alert alert-danger alert-dismissible fade show text-center">'.$mensagem.'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card gradient-card">
                <div class="card-body text-center py-4">
                    <h1 class="display-6 fw-bold text-white mb-2">
                        <i class="fas fa-pallet me-3"></i> Solicitar Empilhador
                    </h1>
                    <p class="lead text-white mb-0">Preencha o formulário para solicitar o empilhador</p>
                </div>
            </div>
        </div>
    </div>

    <?php if(!funcoes::VerificarLoginCliente()): ?>
        <!-- Área de Login -->
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-truck-loading fa-4x text-primary mb-4"></i>
                        <h4 class="text-dark mb-3">Acesso ao Sistema</h4>
                        <p class="text-muted mb-4">Para solicitar um pedido ao empilhador, é necessário efetuar login.</p>
                        
                        <div class="d-grid gap-3">
                            <a href="?a=cadeado" class="btn btn-primary btn-lg">
                                <i class="fas fa-lock me-2"></i> Entrar
                            </a>
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Formulário de Pedido -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <form action="?a=empilhador" method="post" id="pedidoForm">
                            
                            <!-- Seleção de Máquina -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary mb-3">
                                        <i class="fas fa-tractor me-2"></i>Selecione a Máquina
                                    </h5>
                                    <div class="row g-3" id="maquinaSelection">
                                        <?php
                                        $maquinas = include('inc/cargos.php');
                                        $id = 0;
                                        
                                        foreach ($maquinas as $maquina) {
                                            if (substr($maquina['maquina'], 0, 2) != 'OU' &&
                                                substr($maquina['maquina'], 0, 2) != 'Em' &&
                                                substr($maquina['maquina'], 0, 2) != 'CL' &&
                                                substr($maquina['maquina'], 0, 2) != 'Te' 
                                            ) {
                                        ?>
                                        <div class="col-md-6 col-lg-4">
                                            <input type="radio" class="btn-check" name="check_maquina" 
                                                   id="maquina<?php echo $id; ?>" 
                                                   value="<?php echo $maquina['maquina'] .'<br>'. $maquina['pavilhao']; ?>"
                                                   <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && $_POST['check_maquina'] == $maquina['maquina'] .'<br>'. $maquina['pavilhao']) echo 'checked'; ?>>
                                            <label class="btn btn-outline-primary w-100 h-100 p-3" for="maquina<?php echo $id; ?>">
                                                <i class="fas fa-machine fa-2x mb-2"></i>
                                                <div class="fw-bold"><?php echo $maquina['maquina']; ?></div>
                                                <small class="text-muted"><?php echo $maquina['pavilhao']; ?></small>
                                            </label>
                                        </div>
                                        <?php 
                                                $id++;
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Urgência e Horário -->
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-0 bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="text-danger mb-3">
                                                <i class="fas fa-exclamation-triangle me-2"></i>Urgente?
                                            </h6>
                                            <div class="form-check form-switch d-inline-block">
                                                <input class="form-check-input" type="checkbox" name="urgente" 
                                                       id="urgente" style="transform: scale(1.5)"
                                                       <?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && isset($_POST['urgente']) == 'on') echo 'checked'; ?>>
                                                <label class="form-check-label fw-bold ms-2" for="urgente">
                                                    PEDIDO URGENTE
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-0 bg-light">
                                        <div class="card-body">
                                            <label class="form-label fw-bold text-primary">
                                                <i class="fas fa-clock me-2"></i>Horário Desejado
                                            </label>
                                            <select class="form-select form-select-lg" name="horas" id="horas">
                                                <option value="">Selecione a hora...</option>
                                                <?php for($h = 0; $h < 24; $h++): ?>
                                                    <option value="<?php echo sprintf('%02d', $h); ?>" 
                                                        <?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && $_POST['horas'] == sprintf('%02d', $h)) echo 'selected'; ?>>
                                                        <?php echo sprintf('%02d:00', $h); ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Descrição do Pedido -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <label class="form-label fw-bold text-primary">
                                                <i class="fas fa-edit me-2"></i>Descrição do Pedido
                                            </label>
                                            <textarea name="pedido" class="form-control form-control-lg" 
                                                      rows="4" placeholder="Descreva detalhadamente o seu pedido..." 
                                                      required><?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $pedido; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botões de Ação -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                        <a href="?a=inicio" class="btn btn-outline-secondary btn-lg px-4 me-md-2">
                                            <i class="fas fa-arrow-left me-2"></i>Voltar
                                        </a>
                                        <button type="submit" class="btn btn-success btn-lg px-4">
                                            <i class="fas fa-paper-plane me-2"></i>Enviar Pedido
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Links Rápidos -->
        <div class="row mt-4">
            <div class="col-md-6 mb-3">
                <a href="?a=empilhador_listar" class="card quick-link-card h-100 text-decoration-none">
                    <div class="card-body text-center">
                        <i class="fas fa-list-alt fa-3x text-warning mb-3"></i>
                        <h5 class="text-dark">Pedidos Isolados</h5>
                        <p class="text-muted mb-0">Ver todos os pedidos individuais</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 mb-3">
                <a href="?a=empilhador_listar_nus" class="card quick-link-card h-100 text-decoration-none">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-3x text-warning mb-3"></i>
                        <h5 class="text-dark">Pedidos Nus</h5>
                        <p class="text-muted mb-0">Visualizar pedidos simplificados</p>
                    </div>
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.gradient-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 20px;
}

.quick-link-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    border-radius: 15px;
    background: #f8f9fa;
}

.quick-link-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.btn-check:checked + .btn-outline-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
}

.card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.form-control, .form-select {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validação do formulário
    const form = document.getElementById('pedidoForm');
    form.addEventListener('submit', function(e) {
        const maquinaSelecionada = document.querySelector('input[name="check_maquina"]:checked');
        const horasSelecionadas = document.getElementById('horas').value;
        
        if (!maquinaSelecionada) {
            e.preventDefault();
            alert('Por favor, selecione uma máquina.');
            return;
        }
        
        if (!horasSelecionadas) {
            e.preventDefault();
            alert('Por favor, selecione um horário.');
            return;
        }
    });
});
</script>