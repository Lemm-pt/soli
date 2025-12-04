<?php
// Verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}

// CONTADOR DE VISITAS
$arquivo_contador = 'contador_visitas.txt';
$contador = 1;
if (file_exists($arquivo_contador)) {
    $contador = (int)file_get_contents($arquivo_contador);
    $contador++;
}
file_put_contents($arquivo_contador, $contador);
$total_visitas = $contador;

// INICIALIZAR VARIÁVEIS
$erro = false;
$mensagem = '';
$data_inserida = date('Y-m-d');
$turno = '';
$mostrar_resultado = false;

// DETERMINAR MÊS ATUAL
$mes_atual = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
$data_inserida = $mes_atual . '-01';

// VERIFICAR TURNO SELECIONADO
if (isset($_GET['turno']) && $_GET['turno'] != '') {
    $turno = $_GET['turno'];
    setcookie('selectedTurno', $turno, time() + (365 * 24 * 60 * 60), "/");
} elseif (isset($_COOKIE['selectedTurno']) && $_COOKIE['selectedTurno'] != '') {
    $turno = $_COOKIE['selectedTurno'];
}

// PROCESSAR FORMULÁRIO
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validar dados
    if (isset($_POST['data']) && $_POST['data'] != '') {
        $data_inserida = $_POST['data'];
        $mes_atual = substr($data_inserida, 0, 7);
    } else {
        $erro = true;
        $mensagem = '<i class="fas fa-calendar-times fa-2x mb-3"></i><br><span class="h4">Por favor, selecione uma data.</span>';
    }

    if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
        $turno = $_POST['turnos'];
        setcookie('selectedTurno', $turno, time() + (365 * 24 * 60 * 60), "/");
    } else {
        $erro = true;
        $mensagem = '<i class="fas fa-clipboard-list fa-2x mb-3"></i><br><span class="h4">Turno não selecionado.</span>';
    }

    // Calcular turno se não houver erro
    if (!$erro) {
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
}

// NAVEGAÇÃO ENTRE MESES
$mes_anterior = date('Y-m', strtotime($mes_atual . '-01 -1 month'));
$mes_seguinte = date('Y-m', strtotime($mes_atual . '-01 +1 month'));

$url_anterior = "?a=calendario&mes=" . $mes_anterior;
$url_seguinte = "?a=calendario&mes=" . $mes_seguinte;
if ($turno) {
    $url_anterior .= "&turno=" . $turno;
    $url_seguinte .= "&turno=" . $turno;
}

// CONSTANTES E CONFIGURAÇÕES
define('SEGUNDOS_POR_DIA', 86400);
define('CICLO_COMPLETO', 2073600);

$inicios_turnos = [
    'b' => 1593907200, // 2020-07-05
    'a' => 1595462400, // 2020-07-23
    'c' => 1594425600, // 2020-07-11
    'd' => 1594944000  // 2020-07-17
];

$estrutura_ciclo = [
    'tarde' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_tarde' => ['dias' => 2, 'duracao' => 2 * SEGUNDOS_POR_DIA],
    'manha' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_manha' => ['dias' => 2, 'duracao' => 2 * SEGUNDOS_POR_DIA],
    'noite' => ['dias' => 6, 'duracao' => 6 * SEGUNDOS_POR_DIA],
    'folga_noite' => ['dias' => 4, 'duracao' => 4 * SEGUNDOS_POR_DIA]
];

// FUNÇÕES
function get_feriados_portugal($year) {
    $feriados = array();
    
    // Feriados fixos
    $feriados[] = $year . '-01-01';
    $feriados[] = $year . '-04-25';
    $feriados[] = $year . '-05-01';
    $feriados[] = $year . '-06-10';
    $feriados[] = $year . '-08-15';
    $feriados[] = $year . '-10-05';
    $feriados[] = $year . '-11-01';
    $feriados[] = $year . '-12-01';
    $feriados[] = $year . '-12-08';
    $feriados[] = $year . '-12-25';
    $feriados[] = $year . '-08-19'; // Esposende
    
    // Feriados móveis
    $easter = easter_date($year);
    $feriados[] = date('Y-m-d', $easter - (1 * 24 * 60 * 60));
    $feriados[] = date('Y-m-d', $easter + (1 * 24 * 60 * 60));
    $feriados[] = date('Y-m-d', $easter + (61 * 24 * 60 * 60));
    $feriados[] = date('Y-m-d', $easter - (46 * 24 * 60 * 60));
    
    return $feriados;
}

function get_nomes_feriados($year) {
    $nomes = array(
        $year . '-01-01' => ['nome' => 'Ano Novo', 'tipo' => 'Nacional'],
        $year . '-04-25' => ['nome' => 'Dia da Liberdade', 'tipo' => 'Nacional'],
        $year . '-05-01' => ['nome' => 'Dia do Trabalhador', 'tipo' => 'Nacional'],
        $year . '-06-10' => ['nome' => 'Dia de Portugal', 'tipo' => 'Nacional'],
        $year . '-08-15' => ['nome' => 'Assunção de Nossa Senhora', 'tipo' => 'Religioso'],
        $year . '-08-19' => ['nome' => 'Feriado Municipal - Esposende', 'tipo' => 'Municipal'],
        $year . '-10-05' => ['nome' => 'Implantação da República', 'tipo' => 'Nacional'],
        $year . '-11-01' => ['nome' => 'Todos os Santos', 'tipo' => 'Religioso'],
        $year . '-12-01' => ['nome' => 'Restauração da Independência', 'tipo' => 'Nacional'],
        $year . '-12-08' => ['nome' => 'Imaculada Conceição', 'tipo' => 'Religioso'],
        $year . '-12-25' => ['nome' => 'Natal', 'tipo' => 'Religioso']
    );
    
    $easter = easter_date($year);
    $nomes[date('Y-m-d', $easter - (1 * 24 * 60 * 60))] = ['nome' => 'Sexta-feira Santa', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter + (1 * 24 * 60 * 60))] = ['nome' => 'Páscoa', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter + (61 * 24 * 60 * 60))] = ['nome' => 'Corpo de Deus', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter - (46 * 24 * 60 * 60))] = ['nome' => 'Carnaval', 'tipo' => 'Nacional'];
    
    return $nomes;
}

function calcular_turno_simplificado($timestamp, $turno_selecionado, $inicios_turnos, $estrutura_ciclo) {
    if (!$turno_selecionado) return null;
    
    $inicio_turno = $inicios_turnos[$turno_selecionado];
    $diferenca = $timestamp - $inicio_turno;
    $ciclos_completos = floor($diferenca / CICLO_COMPLETO);
    $tempo_no_ciclo_atual = $diferenca - ($ciclos_completos * CICLO_COMPLETO);
    
    $tempo_acumulado = 0;
    
    foreach ($estrutura_ciclo as $fase => $dados) {
        $inicio_fase = $tempo_acumulado;
        $fim_fase = $tempo_acumulado + $dados['duracao'];
        
        if ($tempo_no_ciclo_atual >= $inicio_fase && $tempo_no_ciclo_atual < $fim_fase) {
            $dias_na_fase = floor(($tempo_no_ciclo_atual - $inicio_fase) / SEGUNDOS_POR_DIA) + 1;
            
            $nomes_fases = [
                'tarde' => ['rotacao' => 'Tarde', 'tipo' => 'trabalho'],
                'manha' => ['rotacao' => 'Manhã', 'tipo' => 'trabalho'],
                'noite' => ['rotacao' => 'Noite', 'tipo' => 'trabalho'],
                'folga_tarde' => ['rotacao' => 'Folga', 'tipo' => 'folga'],
                'folga_manha' => ['rotacao' => 'Folga', 'tipo' => 'folga'],
                'folga_noite' => ['rotacao' => 'Folga', 'tipo' => 'folga']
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

function get_day_status_simplificado($date_to_check, $turno_selecionado, $inicios_turnos, $estrutura_ciclo) {
    if (!$turno_selecionado || $turno_selecionado == '') {
        return ['status' => '', 'class' => ''];
    }
    
    $timestamp = strtotime($date_to_check);
    $resultado = calcular_turno_simplificado($timestamp, $turno_selecionado, $inicios_turnos, $estrutura_ciclo);
    
    if ($resultado) {
        $classes = [
            'Tarde' => 'day-tarde',
            'Manhã' => 'day-manha',
            'Noite' => 'day-noite',
            'Folga' => 'day-folga'
        ];
        
        return [
            'status' => $resultado['rotacao'],
            'class' => $classes[$resultado['rotacao']] ?? ''
        ];
    }
    
    return ['status' => '', 'class' => ''];
}

function get_turno_actual($turno_letra) {
    $data_atual = date('Y-m-d');
    $timestamp = strtotime($data_atual);
    
    $inicios_turnos = [
        'a' => strtotime('2020-07-23'),
        'b' => strtotime('2020-07-05'), 
        'c' => strtotime('2020-07-11'),
        'd' => strtotime('2020-07-17')
    ];
    
    $estrutura_ciclo = [
        'tarde' => ['dias' => 6, 'duracao' => 6 * 86400],
        'folga_tarde' => ['dias' => 2, 'duracao' => 2 * 86400],
        'manha' => ['dias' => 6, 'duracao' => 6 * 86400],
        'folga_manha' => ['dias' => 2, 'duracao' => 2 * 86400],
        'noite' => ['dias' => 6, 'duracao' => 6 * 86400],
        'folga_noite' => ['dias' => 4, 'duracao' => 4 * 86400]
    ];
    
    $CICLO_COMPLETO = 24 * 86400;
    
    if (!isset($inicios_turnos[$turno_letra])) return 'Indefinido';
    
    $inicio_turno = $inicios_turnos[$turno_letra];
    $diferenca = $timestamp - $inicio_turno;
    $ciclos_completos = floor($diferenca / $CICLO_COMPLETO);
    $tempo_no_ciclo_atual = $diferenca - ($ciclos_completos * $CICLO_COMPLETO);
    
    $tempo_acumulado = 0;
    
    foreach ($estrutura_ciclo as $fase => $dados) {
        $inicio_fase = $tempo_acumulado;
        $fim_fase = $tempo_acumulado + $dados['duracao'];
        
        if ($tempo_no_ciclo_atual >= $inicio_fase && $tempo_no_ciclo_atual < $fim_fase) {
            $nomes_fases = [
                'tarde' => 'Tarde',
                'manha' => 'Manhã', 
                'noite' => 'Noite',
                'folga_tarde' => 'Folga',
                'folga_manha' => 'Folga',
                'folga_noite' => 'Folga'
            ];
            return $nomes_fases[$fase] ?? 'Indefinido';
        }
        $tempo_acumulado = $fim_fase;
    }
    
    return 'Indefinido';
}

// ENDPOINT AJAX PARA ATUALIZAR CALENDÁRIO
if (isset($_GET['ajax']) && $_GET['ajax'] == 'true') {
    $turno_ajax = isset($_GET['turno']) ? $_GET['turno'] : '';
    $mes_ajax = isset($_GET['mes']) ? $_GET['mes'] : $mes_atual;
    
    if ($turno_ajax) {
        $turno = $turno_ajax;
        $mes_atual = $mes_ajax;
        
        // Atualizar cookie
        setcookie('selectedTurno', $turno, time() + (365 * 24 * 60 * 60), "/");
        
        // Renderizar apenas o calendário
        render_calendario($mes_atual, $turno, $inicios_turnos, $estrutura_ciclo);
        exit();
    }
}

function render_calendario($mes_atual, $turno, $inicios_turnos, $estrutura_ciclo) {
    $mes_nome = date('F Y', strtotime($mes_atual . '-01'));
    $mes_nome = strtr($mes_nome, [
        'January' => 'Janeiro', 'February' => 'Fevereiro', 'March' => 'Março',
        'April' => 'Abril', 'May' => 'Maio', 'June' => 'Junho', 'July' => 'Julho',
        'August' => 'Agosto', 'September' => 'Setembro', 'October' => 'Outubro',
        'November' => 'Novembro', 'December' => 'Dezembro'
    ]);

    $this_year = substr($mes_atual, 0, 4);
    $this_month = substr($mes_atual, 5, 2);
    $feriados = get_feriados_portugal($this_year);
    $nomes_feriados = get_nomes_feriados($this_year);
    ?>
    
    <div class="calendar-modern mx-auto mb-4">
        <div class="calendar-header text-center">
            <h3 class="mb-0">
                <i class="far fa-calendar-alt me-2"></i>
                <?= $mes_nome ?>
            </h3>
            <?php if($turno): ?>
                <p class="mb-0 mt-2">Turno <?= strtoupper($turno) ?> selecionado</p>
            <?php else: ?>
                <p class="mb-0 mt-2">Selecione um turno para ver os horários</p>
            <?php endif; ?>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered mb-0 calendar-table">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Dom</th>
                        <th class="text-center">Seg</th>
                        <th class="text-center">Ter</th>
                        <th class="text-center">Qua</th>
                        <th class="text-center">Qui</th>
                        <th class="text-center">Sex</th>
                        <th class="text-center">Sab</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $first_day = date("w", strtotime($mes_atual . '-01'));
                    $total_days = date("t", strtotime($mes_atual . '-01'));
                    $day_counter = 1;

                    for ($week = 1; $week <= 6; $week++) {
                        echo '<tr>';
                        for ($i = 0; $i < 7; $i++) {
                            if ($week == 1 && $i < $first_day) {
                                echo "<td class='calendar-empty'></td>";
                            } elseif ($day_counter <= $total_days) {
                                $display_day = $day_counter;
                                $date_for_check = "{$this_year}-{$this_month}-" . str_pad($display_day, 2, '0', STR_PAD_LEFT);
                                
                                $css_classes = "calendar-day";
                                $is_feriado = in_array($date_for_check, $feriados);
                                
                                if ($is_feriado) {
                                    $css_classes .= " day-feriado";
                                }
                                
                                $day_status = get_day_status_simplificado($date_for_check, $turno, $inicios_turnos, $estrutura_ciclo);
                                
                                if ($turno && !$is_feriado) {
                                    $css_classes .= " " . $day_status['class'];
                                }
                                
                                echo "<td class='{$css_classes}' title='{$day_status['status']}'>";
                                echo "<span class='day-number'>{$display_day}</span>";
                                
                                if ($is_feriado) {
                                    $feriado_info = $nomes_feriados[$date_for_check] ?? ['nome' => 'Feriado', 'tipo' => 'Desconhecido'];
                                    echo '<i class="fas fa-star feriado-icon" title="' . $feriado_info['nome'] . '"></i>';
                                }
                                
                                echo "</td>";
                                $day_counter++;
                            } else {
                                echo "<td class='calendar-empty'></td>";
                            }
                        }
                        echo '</tr>';
                        if ($day_counter > $total_days) break;
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- Legenda -->
        <div class="text-center mt-2 pb-2">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <span class="legend-item bg-success text-white px-2 py-1">Folga</span>
                <span class="legend-item bg-warning text-dark px-2 py-1">Manhã</span>
                <span class="legend-item bg-primary text-white px-2 py-1">Tarde</span>
                <span class="legend-item bg-dark text-white px-2 py-1">Noite</span>
            </div>
        </div>
    </div>
    <?php
}
?>

<!-- FORMULÁRIO PRINCIPAL -->
<form action="?a=calendario" method="post" class="card shadow-lg border-0 mx-auto my-4" style="max-width: 500px;">
    <div class="card-body p-3">
        <h4 class="card-title text-center text-primary mb-3">
            <i class="fas fa-calendar-alt me-2"></i> Consulta de Turnos
        </h4>



        <!-- SELEÇÃO DE TURNO -->
        <div class="mb-4">
            <label class="form-label fw-semibold text-primary h5 mb-3 d-block">
                <i class="fas fa-users-clock me-2"></i>Selecionar Turno:
            </label>
            
            <div class="row g-3">
                <?php
                $turno_a_rotacao = get_turno_actual('a');
                $turno_b_rotacao = get_turno_actual('b');
                $turno_c_rotacao = get_turno_actual('c');
                $turno_d_rotacao = get_turno_actual('d');

                function get_turno_icon($rotacao) {
                    if (!$rotacao) return 'fa-clock';
                    if (strpos($rotacao, 'Manhã') !== false) return 'fa-sun';
                    if (strpos($rotacao, 'Tarde') !== false) return 'fa-cloud-sun';
                    if (strpos($rotacao, 'Noite') !== false) return 'fa-moon';
                    if (strpos($rotacao, 'Folga') !== false) return 'fa-umbrella-beach';
                    return 'fa-clock';
                }
                
                function get_turno_status_class($rotacao) {
                    if (!$rotacao) return 'bg-secondary';
                    if (strpos($rotacao, 'Manhã') !== false) return 'bg-warning text-dark';
                    if (strpos($rotacao, 'Tarde') !== false) return 'bg-primary text-white';
                    if (strpos($rotacao, 'Noite') !== false) return 'bg-dark text-white';
                    if (strpos($rotacao, 'Folga') !== false) return 'bg-success text-white';
                    return 'bg-secondary';
                }
                ?>
                
                <!-- Turno A -->
                <div class="col-6 col-md-3">
                    <div class="turno-card <?= ($turno == 'a') ? 'selected' : '' ?>" data-turno="a">
                        <div class="turno-icon">
                            <i class="fas <?= get_turno_icon($turno_a_rotacao) ?>"></i>
                        </div>
                        <div class="turno-text">
                            <span class="turno-label">Turno A</span>
                            <small class="turno-desc">Alpha</small>
                            <div class="turno-status">
                                <span class="status-badge badge <?= get_turno_status_class($turno_a_rotacao) ?>">
                                    <?= $turno_a_rotacao ?>
                                </span>
                            </div>
                        </div>
                        <input type="radio" name="turnos" value="a" <?= ($turno == 'a') ? 'checked' : '' ?> class="turno-input">
                    </div>
                </div>
                
                <!-- Turno B -->
                <div class="col-6 col-md-3">
                    <div class="turno-card <?= ($turno == 'b') ? 'selected' : '' ?>" data-turno="b">
                        <div class="turno-icon">
                            <i class="fas <?= get_turno_icon($turno_b_rotacao) ?>"></i>
                        </div>
                        <div class="turno-text">
                            <span class="turno-label">Turno B</span>
                            <small class="turno-desc">Beta</small>
                            <div class="turno-status">
                                <span class="status-badge badge <?= get_turno_status_class($turno_b_rotacao) ?>">
                                    <?= $turno_b_rotacao ?>
                                </span>
                            </div>
                        </div>
                        <input type="radio" name="turnos" value="b" <?= ($turno == 'b') ? 'checked' : '' ?> class="turno-input">
                    </div>
                </div>
                
                <!-- Turno C -->
                <div class="col-6 col-md-3">
                    <div class="turno-card <?= ($turno == 'c') ? 'selected' : '' ?>" data-turno="c">
                        <div class="turno-icon">
                            <i class="fas <?= get_turno_icon($turno_c_rotacao) ?>"></i>
                        </div>
                        <div class="turno-text">
                            <span class="turno-label">Turno C</span>
                            <small class="turno-desc">Charlie</small>
                            <div class="turno-status">
                                <span class="status-badge badge <?= get_turno_status_class($turno_c_rotacao) ?>">
                                    <?= $turno_c_rotacao ?>
                                </span>
                            </div>
                        </div>
                        <input type="radio" name="turnos" value="c" <?= ($turno == 'c') ? 'checked' : '' ?> class="turno-input">
                    </div>
                </div>
                
                <!-- Turno D -->
                <div class="col-6 col-md-3">
                    <div class="turno-card <?= ($turno == 'd') ? 'selected' : '' ?>" data-turno="d">
                        <div class="turno-icon">
                            <i class="fas <?= get_turno_icon($turno_d_rotacao) ?>"></i>
                        </div>
                        <div class="turno-text">
                            <span class="turno-label">Turno D</span>
                            <small class="turno-desc">Delta</small>
                            <div class="turno-status">
                                <span class="status-badge badge <?= get_turno_status_class($turno_d_rotacao) ?>">
                                    <?= $turno_d_rotacao ?>
                                </span>
                            </div>
                        </div>
                        <input type="radio" name="turnos" value="d" <?= ($turno == 'd') ? 'checked' : '' ?> class="turno-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- DATA PARA CONSULTA -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm bg-light" style="cursor: pointer;" onclick="focusDateInput()">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="bg-primary rounded-circle p-3 text-white">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                        <div class="col">
                            <label class="form-label fw-bold text-primary h5 mb-2">
                                📅 Data para Consulta
                            </label>
                            <input type="date" 
                                   class="form-control form-control-lg border-0 bg-transparent" 
                                   name="data" 
                                   id="dataInput"
                                   required 
                                   value="<?= $data_inserida ?>"
                                   style="font-size: 1.1rem; font-weight: 600;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-3 btn-lg shadow">
            <i class="fas fa-search me-2"></i> Consultar Turno
        </button>
    </div>
</form>

<!-- MENSAGEM DE ERRO -->
<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow rounded-3 p-3 mx-auto mb-4" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php endif; ?>

<!-- RESULTADO DA CONSULTA -->
<?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
    <div id="resposta" class="card bg-success text-white text-center shadow border-0 mb-4 mx-auto" style="max-width: 500px;">
        <div class="card-body py-4">
            <?php
            $icones = [
                'Manhã' => 'fa-sun',
                'Tarde' => 'fa-cloud-sun',
                'Noite' => 'fa-moon',
                'Folga' => 'fa-umbrella-beach'
            ];
            $icone = $icones[$rotacao] ?? 'fa-calendar-check';
            ?>
            
            <i class="fas <?= $icone ?> fa-3x mb-3"></i>
            <h4 class="mb-2"><?= date('d/m/Y', strtotime($data_inserida)) ?></h4>
            <p class="h5 mb-1">Turno <?= strtoupper($turno) ?></p>
            <p class="h4 mb-0"><?= $rotacao ?> (Dia <?= $dia ?>)</p>
        </div>
    </div>
<?php endif; ?>

<!-- CALENDÁRIO (ÁREA QUE SERÁ ATUALIZADA VIA AJAX) -->
<div id="calendario-container">
    <?php render_calendario($mes_atual, $turno, $inicios_turnos, $estrutura_ciclo); ?>
</div>

<!-- LEGENDA -->
<div class="text-center mb-4">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
        <span class="legend-item bg-success text-white px-3 py-2">Folga</span>
        <span class="legend-item bg-warning text-dark px-3 py-2">Manhã</span>
        <span class="legend-item bg-primary text-white px-3 py-2">Tarde</span>
        <span class="legend-item bg-dark text-white px-3 py-2">Noite</span>
        <?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
            <span class="legend-item bg-danger text-white px-3 py-2">Dia Consultado</span>
        <?php endif; ?>
    </div>
</div>

        <!-- NAVEGAÇÃO ENTRE MESES -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient-primary">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?= $url_anterior ?>" class="btn btn-light btn-sm px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-chevron-left me-1"></i>
                                <span class="d-none d-sm-inline">Anterior</span>
                            </a>
                            
                            <div class="text-center">
                                <h4 class="text-white mb-0 fw-bold">
                                    <i class="far fa-calendar me-2"></i>
                                    <?= date('F Y', strtotime($mes_atual . '-01')) ?>
                                </h4>
                                <small class="text-light h6">Navegação entre meses</small>
                            </div>
                            
                            <a href="<?= $url_seguinte ?>" class="btn btn-light btn-sm px-3 py-2 rounded-pill shadow-sm">
                                <span class="d-none d-sm-inline">Próximo</span>
                                <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<!-- CONTADOR DE VISITAS -->
<div class="text-center mt-4 mb-3">
    <small class="text-muted">
        <i class="fas fa-eye me-1"></i>
        <?= number_format($total_visitas, 0, '', '.') ?> visitas
    </small>
</div>

<!-- STYLES -->
<style>
.bg-gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }

.turno-card {
    background: white; border: 2px solid #e9ecef; border-radius: 15px; padding: 15px; 
    text-align: center; cursor: pointer; transition: all 0.3s ease; min-height: 140px;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.turno-card:hover { transform: translateY(-3px); border-color: #007bff; box-shadow: 0 8px 20px rgba(0,123,255,0.15); }
.turno-card.selected { border-color: #007bff; background: #007bff; color: white; }
.turno-icon { font-size: 1.8rem; margin-bottom: 8px; }
.turno-input { position: absolute; opacity: 0; }

.calendar-modern { background: white; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); overflow: hidden; max-width: 100%; margin: 0 auto; }
.calendar-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; }
.calendar-table { width: 100%; }
.calendar-table th { padding: 10px !important; font-weight: 600; }
.calendar-table td { padding: 8px !important; height: 60px; text-align: center; vertical-align: middle; border: 1px solid #dee2e6; }
.calendar-day:hover { transform: scale(1.05); }
.day-current { background: #dc3545 !important; color: white !important; font-weight: bold; }
.day-folga { background: #28a745 !important; color: white !important; }
.day-manha { background: #ffc107 !important; color: black !important; }
.day-tarde { background: #007bff !important; color: white !important; }
.day-noite { background: #343a40 !important; color: white !important; }
.day-feriado { background: #fff3cd !important; border: 2px solid #ffc107 !important; }
.calendar-empty { background: #f8f9fa !important; }
.feriado-icon { color: #dc3545; font-size: 0.7rem; }
.legend-item { border-radius: 8px; font-weight: 500; font-size: 0.85rem; }

@media (max-width: 576px) {
    .turno-card { padding: 10px; min-height: 120px; }
    .calendar-table td { padding: 4px !important; height: 50px; }
    .legend-item { font-size: 0.75rem; padding: 6px 12px !important; }
}
</style>

<!-- JAVASCRIPT COM JQUERY AJAX -->
<script>
$(document).ready(function() {
    // Seleção de turnos com AJAX
    $('.turno-card').on('click', function() {
        // Remover seleção de todos
        $('.turno-card').removeClass('selected');
        
        // Adicionar seleção ao card clicado
        $(this).addClass('selected');
        
        // Marcar o radio button correspondente
        const radio = $(this).find('.turno-input');
        radio.prop('checked', true);
        
        // Atualizar calendário via AJAX
        const turnoSelecionado = $(this).data('turno');
        atualizarCalendarioAJAX(turnoSelecionado);
    });

    // Foco no input de data
    window.focusDateInput = function() {
        $('#dataInput').focus();
        if ($('#dataInput')[0].showPicker) {
            $('#dataInput')[0].showPicker();
        }
    };

    // Scroll para resultado se existir
    <?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
        setTimeout(() => {
            const resposta = document.getElementById('resposta');
            if (resposta) {
                resposta.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 100);
    <?php endif; ?>
});

// Função para atualizar calendário via AJAX com jQuery
function atualizarCalendarioAJAX(turno) {
    console.log('Atualizando calendário para turno:', turno);
    
    // Mostrar loading
    $('#calendario-container').html(
        '<div class="text-center py-4">' +
        '<div class="spinner-border text-primary" role="status">' +
        '<span class="visually-hidden">A carregar...</span>' +
        '</div>' +
        '<p class="mt-2">A carregar calendário...</p>' +
        '</div>'
    );
    
    // Fazer pedido AJAX com jQuery
    $.ajax({
        url: '?a=calendario&ajax=true&turno=' + turno + '&mes=<?= $mes_atual ?>',
        type: 'GET',
        dataType: 'html',
        success: function(data) {
            $('#calendario-container').html(data);
            
            // Atualizar links de navegação com o turno selecionado
            atualizarLinksNavegacao(turno);
            
            // Scroll suave para o calendário
            $('html, body').animate({
                scrollTop: $('#calendario-container').offset().top - 50
            }, 500);
        },
        error: function() {
            $('#calendario-container').html('<div class="alert alert-danger text-center">Erro ao carregar calendário</div>');
        }
    });
}

// Atualizar links de navegação com o turno selecionado
function atualizarLinksNavegacao(turno) {
    $('a[href*="?a=calendario&mes="]').each(function() {
        let href = $(this).attr('href');
        // Remover parâmetro turno existente
        href = href.replace(/&turno=[^&]*/, '');
        // Adicionar novo turno
        href += '&turno=' + turno;
        $(this).attr('href', href);
    });
}

// Cookies para persistência
function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = name + "=" + value + "; expires=" + date.toUTCString() + "; path=/";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}
</script>