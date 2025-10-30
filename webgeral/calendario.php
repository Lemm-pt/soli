<?php
// Verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}

// Inicializar variáveis
$erro = false;
$sucesso = true;
$mensagem = '';
$data_inserida = date('Y-m-d');
$turno = '';

// Determinar mês atual para navegação
$mes_atual = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
$data_inserida = $mes_atual . '-01'; // Usar primeiro dia do mês para navegação

// VERIFICAR COOKIE PRIMEIRO - ANTES de qualquer processamento
if (isset($_COOKIE['selectedTurno']) && $_COOKIE['selectedTurno'] != '') {
    $turno = $_COOKIE['selectedTurno'];
}

// Validação dos dados do formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['data']) && $_POST['data'] != '') {
        $data_inserida = $_POST['data'];
        $mes_atual = substr($data_inserida, 0, 7); // YYYY-MM
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-calendar-times fa-2x mb-3"></i><br><span class="h4">Por favor, selecione uma data.</span>';
    }

    if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
        $turno = $_POST['turnos'];
        // ATUALIZAR COOKIE quando o formulário é submetido
        setcookie('selectedTurno', $turno, time() + (365 * 24 * 60 * 60), "/");
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-clipboard-list fa-2x mb-3"></i><br><span class="h4">Turno não selecionado.</span>';
    }
}

// Navegação entre meses - MANTER O TURNO NA URL
$mes_anterior = date('Y-m', strtotime($mes_atual . '-01 -1 month'));
$mes_seguinte = date('Y-m', strtotime($mes_atual . '-01 +1 month'));

// Adicionar o turno aos links de navegação se estiver disponível
$url_anterior = "?a=calendario&mes=" . $mes_anterior;
$url_seguinte = "?a=calendario&mes=" . $mes_seguinte;
if ($turno) {
    $url_anterior .= "&turno=" . $turno;
    $url_seguinte .= "&turno=" . $turno;
}

// LÓGICA SIMPLIFICADA PARA CÁLCULO DE TURNOS

// Constantes
define('SEGUNDOS_POR_DIA', 86400);
define('CICLO_COMPLETO', 2073600); // 24 dias

// Datas de início dos turnos
$inicios_turnos = [
    'b' => 1593907200, // 2020-07-05
    'a' => 1595462400, // 2020-07-23
    'c' => 1594425600, // 2020-07-11
    'd' => 1594944000  // 2020-07-17
];

// Estrutura do ciclo de 24 dias
$estrutura_ciclo = [
    'tarde' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_tarde' => ['dias' => 2, 'duracao' => 2 * SEGUNDOS_POR_DIA],
    'manha' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_manha' => ['dias' => 2, 'duracao' => 2 * SEGUNDOS_POR_DIA],
    'noite' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_noite' => ['dias' => 4, 'duracao' => 4 * SEGUNDOS_POR_DIA]
];

// Função para obter feriados de Portugal incluindo Esposende
function get_feriados_portugal($year) {
    $feriados = array();
    
    // Feriados fixos nacionais
    $feriados[] = $year . '-01-01';   // Ano Novo
    $feriados[] = $year . '-04-25';   // Dia da Liberdade
    $feriados[] = $year . '-05-01';   // Dia do Trabalhador
    $feriados[] = $year . '-06-10';   // Dia de Portugal
    $feriados[] = $year . '-08-15';   // Assunção de Nossa Senhora
    $feriados[] = $year . '-10-05';   // Implantação da República
    $feriados[] = $year . '-11-01';   // Todos os Santos
    $feriados[] = $year . '-12-01';   // Restauração da Independência
    $feriados[] = $year . '-12-08';   // Imaculada Conceição
    $feriados[] = $year . '-12-25';   // Natal
    
    // Feriado Municipal de Esposende - 19 de Agosto
    $feriados[] = $year . '-08-19';   // Feriado Municipal de Esposende
    
    // Feriados móveis (Páscoa e relacionados)
    $easter = easter_date($year);
    $feriados[] = date('Y-m-d', $easter - (2 * 24 * 60 * 60)); // Sexta-feira Santa
    $feriados[] = date('Y-m-d', $easter);                      // Páscoa
    $feriados[] = date('Y-m-d', $easter + (60 * 24 * 60 * 60)); // Corpo de Deus
    
    return $feriados;
}

// Função para obter nomes dos feriados
function get_nomes_feriados($year) {
    $nomes = array(
        $year . '-01-01' => 'Ano Novo',
        $year . '-04-25' => 'Dia da Liberdade',
        $year . '-05-01' => 'Dia do Trabalhador',
        $year . '-06-10' => 'Dia de Portugal',
        $year . '-08-15' => 'Assunção de Nossa Senhora',
        $year . '-08-19' => 'Feriado Municipal - Esposende',
        $year . '-10-05' => 'Implantação da República',
        $year . '-11-01' => 'Todos os Santos',
        $year . '-12-01' => 'Restauração da Independência',
        $year . '-12-08' => 'Imaculada Conceição',
        $year . '-12-25' => 'Natal'
    );
    
    // Adicionar nomes para feriados móveis
    $easter = easter_date($year);
    $nomes[date('Y-m-d', $easter - (2 * 24 * 60 * 60))] = 'Sexta-feira Santa';
    $nomes[date('Y-m-d', $easter)] = 'Páscoa';
    $nomes[date('Y-m-d', $easter + (60 * 24 * 60 * 60))] = 'Corpo de Deus';
    
    return $nomes;
}

// Função simplificada para calcular o turno
function calcular_turno_simplificado($timestamp, $turno_selecionado, $inicios_turnos, $estrutura_ciclo) {
    if (!$turno_selecionado) return null;
    
    $inicio_turno = $inicios_turnos[$turno_selecionado];
    
    // Encontrar em qual ciclo estamos
    $diferenca = $timestamp - $inicio_turno;
    $ciclos_completos = floor($diferenca / CICLO_COMPLETO);
    $tempo_no_ciclo_atual = $diferenca - ($ciclos_completos * CICLO_COMPLETO);
    
    // Determinar a fase atual no ciclo
    $tempo_acumulado = 0;
    
    foreach ($estrutura_ciclo as $fase => $dados) {
        $inicio_fase = $tempo_acumulado;
        $fim_fase = $tempo_acumulado + $dados['duracao'];
        
        if ($tempo_no_ciclo_atual >= $inicio_fase && $tempo_no_ciclo_atual < $fim_fase) {
            $dias_na_fase = floor(($tempo_no_ciclo_atual - $inicio_fase) / SEGUNDOS_POR_DIA) + 1;
            
            // Mapear fases para nomes amigáveis
            $nomes_fases = [
                'tarde' => ['rotacao' => 'Tarde', 'tipo' => 'trabalho'],
                'manha' => ['rotacao' => 'Manhã', 'tipo' => 'trabalho'],
                'noite' => ['rotacao' => 'Noite', 'tipo' => 'trabalho'],
                'folga_tarde' => ['rotacao' => 'Folga depois de fazer Tarde', 'tipo' => 'folga'],
                'folga_manha' => ['rotacao' => 'Folga depois de fazer Manhã', 'tipo' => 'folga'],
                'folga_noite' => ['rotacao' => 'Folga depois de fazer Noite', 'tipo' => 'folga']
            ];
            
            return [
                'dia' => $dias_na_fase,
                'rotacao' => $nomes_fases[$fase]['rotacao'],
                'tipo' => $nomes_fases[$fase]['tipo'],
                'total_dias_fase' => $dados['dias']
            ];
        }
        
        $tempo_acumulado = $fim_fase;
    }
    
    return null;
}

// Função para obter status do dia (para calendário)
function get_day_status_simplificado($date_to_check, $turno_selecionado, $inicios_turnos, $estrutura_ciclo) {
    if (!$turno_selecionado) return ['status' => '', 'class' => ''];
    
    $timestamp = strtotime($date_to_check);
    $resultado = calcular_turno_simplificado($timestamp, $turno_selecionado, $inicios_turnos, $estrutura_ciclo);
    
    if ($resultado) {
        $classes = [
            'Tarde' => 'day-tarde',
            'Manhã' => 'day-manha',
            'Noite' => 'day-noite',
            'Folga depois de fazer Tarde' => 'day-folga',
            'Folga depois de fazer Manhã' => 'day-folga',
            'Folga depois de fazer Noite' => 'day-folga'
        ];
        
        return [
            'status' => $resultado['rotacao'],
            'class' => $classes[$resultado['rotacao']] ?? ''
        ];
    }
    
    return ['status' => '', 'class' => ''];
}

// Processar cálculo quando houver submissão
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$erro) {
    $timestamp = strtotime($data_inserida);
    $resultado = calcular_turno_simplificado($timestamp, $turno, $inicios_turnos, $estrutura_ciclo);
    
    if ($resultado) {
        $dia = $resultado['dia'];
        $rotacao = $resultado['rotacao'];
        $tipo = $resultado['tipo'];
        $mostrar_resultado = true;
    } else {
        $erro = true;
        $mensagem = 'Não foi possível calcular o turno para esta data.';
    }
}
?>

<!-- FORMULÁRIO COM NAVEGAÇÃO ENTRE MESES -->
<form action="?a=calendario#resposta" method="post" class="card shadow-lg border-0 mx-auto m-5" style="max-width: 500px;">
    <div class="card-body p-4">
        <h4 class="card-title text-center text-primary mb-4">
            <i class="fas fa-calendar-alt me-2"></i>Consulta de Turnos
        </h4>
        
        <!-- Navegação entre meses -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?= $url_anterior ?>" class="btn btn-outline-primary">
                        <i class="fas fa-chevron-left"></i> Mês Anterior
                    </a>
                    
                    <h5 class="text-primary mb-0 fw-bold">
                        <?= date('F Y', strtotime($mes_atual . '-01')) ?>
                    </h5>
                    
                    <a href="<?= $url_seguinte ?>" class="btn btn-outline-primary">
                        Próximo Mês <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-semibold text-primary h5">Turno:</label>
            <select class="form-select" name="turnos" id="turnos" required>
                <option value="">Selecione...</option>
                <option value="a" <?= ($turno == 'a') ? 'selected' : '' ?>>Turno A</option>
                <option value="b" <?= ($turno == 'b') ? 'selected' : '' ?>>Turno B</option>
                <option value="c" <?= ($turno == 'c') ? 'selected' : '' ?>>Turno C</option>
                <option value="d" <?= ($turno == 'd') ? 'selected' : '' ?>>Turno D</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold text-primary h5">Data específica:</label>
            <input type="date" class="form-control" name="data" required value="<?= $data_inserida ?>">
        </div>
        
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-search me-2"></i>Consultar
        </button>
    </div>
</form>

<script>
// Função para definir um cookie
function setCookie(name, value, days) {
    var expires = "";
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "") + expires + "; path=/";
}

// Função para obter o valor do cookie
function getCookie(name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

// Quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    var turnosSelect = document.getElementById('turnos');
    
    // Tentar obter o turno da URL primeiro
    var urlParams = new URLSearchParams(window.location.search);
    var turnoUrl = urlParams.get('turno');
    
    // Carregar o valor do cookie ou da URL
    var savedTurno = turnoUrl || getCookie('selectedTurno');
    if (savedTurno && turnosSelect) {
        turnosSelect.value = savedTurno;
        
        // Atualizar o cookie se veio da URL
        if (turnoUrl) {
            setCookie('selectedTurno', turnoUrl, 365);
        }
    }

    // Definir o cookie quando o formulário é enviado
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function() {
            var selectedTurno = turnosSelect ? turnosSelect.value : '';
            if (selectedTurno) {
                setCookie('selectedTurno', selectedTurno, 365);
            }
        });
    }
    
    // Atualizar links de navegação com o turno atual
    function updateNavigationLinks() {
        var currentTurno = turnosSelect ? turnosSelect.value : '';
        var prevLinks = document.querySelectorAll('a[href*="?a=calendario&mes="]');
        
        if (currentTurno) {
            // Atualizar links existentes
            prevLinks.forEach(function(link) {
                var href = link.getAttribute('href');
                if (href && !href.includes('turno=')) {
                    var separator = href.includes('?') ? '&' : '?';
                    link.setAttribute('href', href + separator + 'turno=' + currentTurno);
                }
            });
        }
    }
    
    // Atualizar links quando o turno mudar
    if (turnosSelect) {
        turnosSelect.addEventListener('change', function() {
            setCookie('selectedTurno', this.value, 365);
            updateNavigationLinks();
        });
    }
    
    updateNavigationLinks();
});
</script>

<style>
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
    height: 80px;
    vertical-align: middle;
    position: relative;
}

.calendar-day:hover {
    transform: scale(1.05);
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.day-current {
    background: #dc3545 !important;
    color: white !important;
    font-weight: bold;
    border: 3px solid #ffc107 !important;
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

.day-feriado {
    position: relative;
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%) !important;
    border: 2px solid #ffc107 !important;
}

.calendar-empty {
    background: #f8f9fa !important;
    color: #6c757d !important;
}

.feriado-icon {
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 0.7rem;
    color: #dc3545;
}

.day-number {
    font-weight: bold;
    font-size: 1.1rem;
}
</style>

<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow-lg rounded-3 p-4 mx-auto" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php endif; ?>

<?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
    <!-- RESULTADO DA CONSULTA -->
    <div id="resposta" class="card result-card text-white text-center shadow-lg border-0 mb-5 mx-auto" style="max-width: 600px;">
        <div class="card-body py-5">
            <?php
            $icones = [
                'Manhã' => 'fa-sun',
                'Tarde' => 'fa-cloud-sun',
                'Noite' => 'fa-moon',
                'Folga depois de fazer Manhã' => 'fa-umbrella-beach',
                'Folga depois de fazer Tarde' => 'fa-umbrella-beach',
                'Folga depois de fazer Noite' => 'fa-umbrella-beach'
            ];
            $icone = $icones[$rotacao] ?? 'fa-calendar-check';
            ?>
            
            <i class="fas <?= $icone ?> icon-turno"></i>
            
            <p class="h3 mb-3 text-white"><?= $data_inserida ?> &nbsp; Turno: <span class="badge bg-warning text-dark fs-4"><?= strtoupper($turno) ?></span></p>
            <p class="h4 mb-4 text-white">
                Neste dia está no <?= $dia ?>º dia de <?= $rotacao ?>
            </p>
        </div>
    </div>
<?php endif; ?>

<!-- LEGENDA E CALENDÁRIO (SEMPRE VISÍVEL) -->
<div class="row justify-content-center mb-4">
    <div class="col-12">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
                <span class="legend-item bg-danger text-white">Dia Consultado</span>
            <?php endif; ?>
            <span class="legend-item bg-success text-white">Folga</span>
            <span class="legend-item bg-warning text-dark">Manhã</span>
            <span class="legend-item bg-primary text-white">Tarde</span>
            <span class="legend-item bg-secondary text-white">Noite</span>
            <span class="legend-item" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); color: #856404; border: 1px solid #ffc107;">Feriado</span>
        </div>
    </div>
</div>

<!-- CALENDÁRIO COMPLETO DO MÊS (SEMPRE VISÍVEL) -->
<?php
$mes_nome = date('F Y', strtotime($mes_atual . '-01'));
$mes_nome = strtr($mes_nome, [
    'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
    'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho', 'July' => 'Julho',
    'August' => 'Agosto', 'September' => 'Setembro', 'October' => 'Outubro',
    'November' => 'Novembro', 'December' => 'Dezembro'
]);

$this_year = substr($mes_atual, 0, 4);
$this_month = substr($mes_atual, 5, 2);
$dia_atual_consulta = (int)substr($data_inserida, 8, 2);

// Obter feriados para o ano atual
$feriados = get_feriados_portugal($this_year);
$nomes_feriados = get_nomes_feriados($this_year);
?>

<div class="calendar-modern mx-auto mb-5" style="max-width: 800px;">
    <div class="calendar-header text-center">
        <h3 class="mb-0">
            <i class="far fa-calendar-alt me-2"></i>
            <?= $mes_nome ?>
        </h3>
        <?php if($turno): ?>
            <p class="mb-0 mt-2 opacity-75">Turno <?= strtoupper($turno) ?> selecionado</p>
        <?php else: ?>
            <p class="mb-0 mt-2 opacity-75">Selecione um turno para ver os horários</p>
        <?php endif; ?>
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
                $first_day = date("w", strtotime($mes_atual . '-01'));
                $total_days = date("t", strtotime($mes_atual . '-01'));
                
                $day_counter = 1;
                $week_num = 1;

                while ($week_num <= 6) {
                    echo '<tr>';
                    
                    for ($i = 0; $i <= 6; $i++) {
                        $display_day = " ";
                        $css_classes = "calendar-day text-center align-middle p-3";
                        $is_feriado = false;
                        $feriado_nome = '';
                        
                        if ($week_num == 1 && $i < $first_day) {
                            // Célula vazia antes do primeiro dia
                            echo "<td class='calendar-empty calendar-day'></td>";
                        } elseif ($day_counter <= $total_days) {
                            $display_day = $day_counter;
                            $date_for_check = "{$this_year}-{$this_month}-" . str_pad($display_day, 2, '0', STR_PAD_LEFT);
                            
                            // Verificar se é feriado
                            if (in_array($date_for_check, $feriados)) {
                                $is_feriado = true;
                                $feriado_nome = $nomes_feriados[$date_for_check] ?? 'Feriado';
                                $css_classes .= " day-feriado";
                            }
                            
                            // Obter status do dia usando a lógica simplificada
                            $day_status = get_day_status_simplificado($date_for_check, $turno, $inicios_turnos, $estrutura_ciclo);
                            
                            if ($turno && !$is_feriado) {
                                $css_classes .= " " . $day_status['class'];
                            }
                            
                            // Destacar o dia que foi consultado (se houver consulta)
                            if (isset($mostrar_resultado) && $mostrar_resultado && (int)$display_day === $dia_atual_consulta) {
                                $css_classes = 'calendar-day text-center align-middle p-3 day-current';
                            }
                            
                            echo "<td class='{$css_classes}' title='" . ($is_feriado ? $feriado_nome : $day_status['status']) . "'>";
                            
                            // Número do dia
                            echo "<span class='day-number'>{$display_day}</span>";
                            
                            // Ícone de feriado
                            if ($is_feriado) {
                                echo '<div class="feriado-icon" title="' . $feriado_nome . '">';
                                echo '<i class="fas fa-star"></i>';
                                echo '</div>';
                            }
                            
                            echo "</td>";
                            
                            $day_counter++;
                        } else {
                            // Célula vazia depois do último dia
                            echo "<td class='calendar-empty calendar-day'></td>";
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
    
    <!-- Legenda -->
    <div class="text-center mt-3 pb-3">
        <small class="text-muted">
            <i class="fas fa-star text-danger me-1"></i> Indica dias feriados
            <?php if($turno): ?>
                &nbsp; • &nbsp; As cores mostram o turno para cada dia
            <?php endif; ?>
        </small>
    </div>
</div>