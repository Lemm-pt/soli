<?php
// Linha 1: Início do Script
// Verificar a sessão
if (!isset($_SESSION['a'])) {
    // Note: Mantive esta linha para consistência com o seu código
    // Se a sessão for realmente necessária, deve ser mantida.
    exit();
}

// Configurações e Data de Início do Ciclo (Base: Turno D - Manhã em 2020-07-15)
// Timestamp de referência: 2020-07-15 00:00:00 (Início do Turno D - Manhã)
const BASE_TIMESTAMP = 1594857600; // 2020-07-15 00:00:00
const CYCLE_DAYS = 28; // Ciclo de 4 semanas

$erro = false;
$sucesso = true;
$mensagem = '';
$data_inserida = '';
$turno_selecionado = '';

// Validação dos dados
if (isset($_POST['data']) && $_POST['data'] != '') {
    $data_inserida = $_POST['data'];
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-calendar-times fa-2x mb-3"></i><br><span class="h4">Por favor, selecione uma data.</span>';
}

if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
    $turno_selecionado = strtoupper($_POST['turnos']);
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-clipboard-list fa-2x mb-3"></i><br><span class="h4">Turno não selecionado.</span>';
}

// Lógica de cálculo simplificada
$dia = 0; // Dia dentro da rotação (1 a 28)
$rotacao = '';
$status_turno = ''; // Manhã, Tarde, Noite, Folga
$info_extra = ''; // (ex: dia 1 de Manhã)
$day_index = 0; // Índice da rotação (0 a 27)

// Mapeamento de Turno (Ordem: D, C, B, A no ciclo base)
// Sua lógica mostra que o ciclo é (7 dias D) -> (7 dias C) -> (7 dias B) -> (7 dias A)
$turno_map = ['D' => 0, 'C' => 7, 'B' => 14, 'A' => 21];

// Definição do Ciclo de 28 dias para um Turno (Turno D como base)
// T: Tarde (dias 1-6), M: Manhã (dias 7-12), N: Noite (dias 13-18), F: Folga (dias 19-28) - Correção da sua lógica
// Sua lógica: 6 dias Tarde, 2 Folga | 6 dias Manhã, 2 Folga | 6 dias Noite, 2 Folga
// A lógica 4x4 (3 Turnos + Folga) é 4 dias Trabalho, 2 Folga. Total 6 dias. 4 * 6 = 24 dias.
// O seu ciclo de 28 dias (4 semanas) sugere 7 dias por turno (4 turnos).

// Vamos usar a sua lógica de 6 Tarde, 2 Folga, 6 Manhã, 2 Folga, 6 Noite, 6 Folga (Total 28 dias)
// Sequência do Turno D no ciclo de 28 dias, baseada nos seus 'if's:
// Dias 1-6: Tarde (6 dias)
// Dias 7-8: Folga (2 dias)
// Dias 9-14: Manhã (6 dias)
// Dias 15-16: Folga (2 dias)
// Dias 17-22: Noite (6 dias)
// Dias 23-28: Folga (6 dias)

/**
 * Função simplificada para obter o status de um dia específico (timestamp) para um turno (A, B, C, D).
 * @param int $timestamp_dia Timestamp do dia a verificar.
 * @param string $turno_selecionado Turno (A, B, C, D) a que pertence.
 * @return array Contendo ['dia' => int, 'rotacao' => string, 'status_turno' => string, 'css_class' => string]
 */
function get_day_status($timestamp_dia, $turno_selecionado) {
    // 1. Calcular o número de dias desde a BASE_TIMESTAMP
    $diferenca_segundos = $timestamp_dia - BASE_TIMESTAMP;
    $dias_decorridos = floor($diferenca_segundos / 86400);

    // 2. Calcular o índice do dia (0 a 27) dentro do ciclo de 28 dias
    // O ciclo começa com o Turno D
    $index_no_ciclo = $dias_decorridos % CYCLE_DAYS;
    if ($index_no_ciclo < 0) {
        $index_no_ciclo += CYCLE_DAYS;
    }

    // 3. Aplicar o offset do turno (o seu ciclo D, C, B, A inverte a ordem natural A, B, C, D)
    // D inicia no índice 0
    // C inicia no índice 7
    // B inicia no índice 14
    // A inicia no índice 21
    $offset = 0;
    switch ($turno_selecionado) {
        case 'C': $offset = 7; break;
        case 'B': $offset = 14; break;
        case 'A': $offset = 21; break;
    }

    // 4. Determinar o status real com base no índice e offset
    $status_index = ($index_no_ciclo + $offset) % CYCLE_DAYS;
    $dia_no_status_set = $status_index + 1; // Dia (1 a 28)

    // 5. Mapear o status_index para o status do dia (baseado na sua lógica de 6/2/6/2/6/6)
    $status_turno = '';
    $rotacao = '';
    $css_class = '';
    $dia_relativo = 0; // Dia dentro da rotação (ex: 1º dia de Manhã)

    if ($status_index >= 0 && $status_index <= 5) { // Dias 1-6
        $status_turno = 'Tarde';
        $rotacao = ' Tarde';
        $css_class = 'day-tarde';
        $dia_relativo = $status_index + 1;
    } elseif ($status_index >= 6 && $status_index <= 7) { // Dias 7-8
        $status_turno = 'Folga';
        $rotacao = ' Folga depois de fazer Tarde';
        $css_class = 'day-folga';
        $dia_relativo = $status_index - 6 + 1; // 1º ou 2º dia de folga
    } elseif ($status_index >= 8 && $status_index <= 13) { // Dias 9-14
        $status_turno = 'Manhã';
        $rotacao = ' Manhã';
        $css_class = 'day-manha';
        $dia_relativo = $status_index - 8 + 1;
    } elseif ($status_index >= 14 && $status_index <= 15) { // Dias 15-16
        $status_turno = 'Folga';
        $rotacao = ' Folga depois de fazer Manhã';
        $css_class = 'day-folga';
        $dia_relativo = $status_index - 14 + 1;
    } elseif ($status_index >= 16 && $status_index <= 21) { // Dias 17-22
        $status_turno = 'Noite';
        $rotacao = ' Noite';
        $css_class = 'day-noite';
        $dia_relativo = $status_index - 16 + 1;
    } elseif ($status_index >= 22 && $status_index <= 27) { // Dias 23-28
        $status_turno = 'Folga';
        $rotacao = ' Folga depois de fazer Noite';
        $css_class = 'day-folga';
        $dia_relativo = $status_index - 22 + 1;
    }

    // Corrigir a rotação para folga (se estiver folga, o nome da rotação é o turno anterior)
    if ($status_turno === 'Folga') {
        // Encontra o último status de trabalho (2 dias antes para folga de 2 dias, 6 dias antes para folga de 6 dias)
        // Isso é complexo sem reescrever a lógica, mas podemos simplificar a mensagem
        $rotacao = ($status_index <= 7) ? ' Folga depois de fazer Tarde' :
                   (($status_index <= 15) ? ' Folga depois de fazer Manhã' : ' Folga depois de fazer Noite');
    }

    return [
        'dia_no_ciclo' => $dia_no_status_set,
        'rotacao' => $rotacao,
        'status_turno' => $status_turno,
        'dia_relativo' => $dia_relativo,
        'css_class' => $css_class,
    ];
}

// Lógica de processamento
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$erro) {
    $timestamp = strtotime($data_inserida);
    $resultado_dia_selecionado = get_day_status($timestamp, $turno_selecionado);

    $dia = $resultado_dia_selecionado['dia_relativo'];
    $rotacao = $resultado_dia_selecionado['rotacao'];
    $status_turno = $resultado_dia_selecionado['status_turno'];
}


// Linha ~1047: Início da construção da interface

// Mapeamento do nome do mês (Simplificado)
$mes_num = substr($data_inserida, 5, 2);
$mes_nome = (new DateTime($data_inserida))->format('F');
$mes_nome = strtr($mes_nome, [
    'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
    'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho', 'July' => 'Julho',
    'August' => 'Agosto', 'September' => 'Setembro', 'October' => 'Outubro',
    'November' => 'Novembro', 'December' => 'Dezembro'
]);

$this_year = substr($data_inserida, 0, 4);

// Aplicação de CSS (Mantida, pois já estava correta para a Imagem 2)
?>
<style>
/* ... O seu CSS moderno (linhas 2133 a 2200) permanece inalterado aqui ... */
.calendar-modern {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.calendar-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
}

.calendar-day {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    cursor: default; /* Adicionado para clareza */
}

.calendar-day:hover {
    transform: scale(1.05);
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.day-current {
    background: #dc3545 !important;
    color: white !important;
    font-weight: bold;
    border: 3px solid #ffc107 !important; /* Destaque adicional */
}

.day-folga {
    background: #28a745 !important;
    color: white !important;
}

.day-manha {
    background: #ffc107 !important;
    color: black !important;
}

.day-tarde {
    background: #007bff !important;
    color: white !important;
}

.day-noite {
    background: #6c757d !important;
    color: white !important;
}

.legend-item {
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 500;
}

.result-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    border-radius: 15px;
}

.icon-turno {
    font-size: 3rem;
    margin-bottom: 1rem;
}
</style>

<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow-lg rounded-3 p-4 mx-auto" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php else: ?>
    <div class="card result-card text-white text-center shadow-lg border-0 mb-5 mx-auto" style="max-width: 600px; background-color: #38761d !important;">
        <div class="card-body py-5">
            <?php
            $icones = [
                ' Manhã' => 'fa-sun',
                ' Tarde' => 'fa-cloud-sun',
                ' Noite' => 'fa-moon',
                ' Folga depois de fazer Manhã' => 'fa-umbrella-beach',
                ' Folga depois de fazer Tarde' => 'fa-umbrella-beach',
                ' Folga depois de fazer Noite' => 'fa-umbrella-beach'
            ];
            $icone = $icones[$rotacao] ?? 'fa-calendar-check';
            ?>
            
            <i class="fas <?= $icone ?> icon-turno"></i>
            
            <p class="h3 mb-3 text-white"><?= $data_inserida ?> &nbsp Turno: <span class="badge bg-warning text-dark fs-4"><?= $turno_selecionado ?></span></p>
            <p class="h4 mb-4 text-white">
                Neste dia está no <?= $dia ?>º dia de <?= trim($rotacao) ?>
            </p>
            
            <a href="?a=inicio" class="btn btn-light btn-lg rounded-pill px-4">
                <i class="fas fa-undo-alt me-2"></i>Voltar
            </a>
        </div>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <span class="legend-item bg-danger text-white">Dia Atual</span>
                <span class="legend-item bg-success text-white">Folga</span>
                <span class="legend-item bg-warning text-dark">Manhã</span>
                <span class="legend-item bg-primary text-white">Tarde</span>
                <span class="legend-item bg-secondary text-white">Noite</span>
            </div>
        </div>
    </div>

    <div class="calendar-modern mx-auto mb-5" style="max-width: 800px;">
        <div class="calendar-header text-center">
            <h3 class="mb-0">
                <i class="far fa-calendar-alt me-2"></i>
                <?= $mes_nome ?> <?= $this_year ?>
            </h3>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center p-3">Dom</th>
                        <th class="text-center p-3">Seg</th>
                        <th class="text-center p-3">Ter</th>
                        <th class="text-center p-3">Qua</th>
                        <th class="text-center p-3">Qui</th>
                        <th class="text-center p-3">Sex</th>
                        <th class="text-center p-3">Sab</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $this_month = $mes_num;
                    $first_day = date("w", mktime(0, 0, 0, $this_month, 1, $this_year));
                    $total_days = date("t", mktime(0, 0, 0, $this_month, 1, $this_year));
                    $dia_atual = (int)substr($data_inserida, 8, 2);
                    
                    $day_counter = 1;
                    $week_num = 1;

                    while ($week_num <= 6) {
                        echo '<tr>';
                        
                        for ($i = 0; $i <= 6; $i++) {
                            $display_day = " ";
                            $css_classes = "calendar-day";
                            
                            // Determinar o dia a mostrar
                            if ($week_num == 1 && $i < $first_day) {
                                // Célula vazia antes do 1º dia
                            } elseif ($day_counter <= $total_days) {
                                $display_day = $day_counter;
                                $day_counter++;
                            }
                            
                            // Aplicar estilos (com a nova lógica simplificada)
                            if ($display_day !== " ") {
                                $current_day_timestamp = strtotime("{$this_year}-{$this_month}-{$display_day}");
                                $day_status = get_day_status($current_day_timestamp, $turno_selecionado);
                                
                                $css_classes .= " " . $day_status['css_class'];
                                $feriado = ""; // Lógica de feriado a ser adicionada, se necessário

                                // Destaque para o dia selecionado (Dia Atual)
                                if ((int)$display_day === $dia_atual) {
                                    $css_classes = 'calendar-day day-current'; // Sobrescreve as outras classes
                                }
                                
                                echo "<td class='{$css_classes} text-center align-middle p-3' style='height: 70px;'>";
                                echo "<span class='fw-bold'>{$display_day}</span>";
                                echo $feriado;
                                echo "</td>";

                            } else {
                                // Célula vazia
                                echo "<td class='calendar-day bg-light'></td>";
                            }
                        }
                        
                        echo '</tr>';
                        $week_num++;
                        
                        if ($day_counter > $total_days) {
                            break;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<form action="?a=dias_4_turnos" method="post" class="card shadow-lg border-0 mx-auto mt-5" style="max-width: 400px;">
    <div class="card-body p-4">
        <h4 class="card-title text-center text-primary mb-4">
            <i class="fas fa-calendar-alt me-2"></i>Consulta de Turnos
        </h4>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Turno:</label>
            <select class="form-select" name="turnos" required>
                <option value="">Selecione...</option>
                <option value="A" <?= ($turno_selecionado == 'A') ? 'selected' : '' ?>>Turno A</option>
                <option value="B" <?= ($turno_selecionado == 'B') ? 'selected' : '' ?>>Turno B</option>
                <option value="C" <?= ($turno_selecionado == 'C') ? 'selected' : '' ?>>Turno C</option>
                <option value="D" <?= ($turno_selecionado == 'D') ? 'selected' : '' ?>>Turno D</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold">Data:</label>
            <input type="date" class="form-control" name="data" required value="<?= $data_inserida ?>">
        </div>
        
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-search me-2"></i>Consultar
        </button>
    </div>
</form>