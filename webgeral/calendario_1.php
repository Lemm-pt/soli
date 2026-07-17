<?php
// Verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}


// CONTADOR DE VISITAS COM PREVENÇÃO DE DUPLICADOS
$arquivo_contador = 'contador.txt';
$contador_inicial = 4770;

// ID único para esta visita (evita dupla contagem por refresh)
$visita_id = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT'] . date('Y-m-d'));

// Só conta se for uma "nova visita" nesta sessão
if (!isset($_SESSION['ultima_visita_id']) || $_SESSION['ultima_visita_id'] !== $visita_id) {
    
    // Bloqueio para evitar condições de corrida
    if ($handle = fopen($arquivo_contador, 'c+')) {
        if (flock($handle, LOCK_EX)) {
            
            // Verifica se ficheiro existe e tem conteúdo
            $tamanho = filesize($arquivo_contador);
            
            if ($tamanho > 0) {
                $conteudo = fread($handle, $tamanho);
                $contador = (int)$conteudo;
                
                // Garante valor mínimo
                if ($contador < $contador_inicial) {
                    $contador = $contador_inicial;
                }
            } else {
                $contador = $contador_inicial;
            }
            
            // Incrementa
            $contador++;
            
            // Escreve de volta
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $contador);
            
            // Liberta bloqueio
            flock($handle, LOCK_UN);
            
            // Guarda na sessão
            $_SESSION['ultima_contagem'] = $contador;
            $_SESSION['ultima_visita_id'] = $visita_id;
            
        } else {
            // Fallback se não conseguir bloquear
            $contador = $contador_inicial;
        }
        
        fclose($handle);
        
    } else {
        // Erro ao abrir ficheiro
        $contador = $contador_inicial;
        error_log("Erro ao abrir: " . $arquivo_contador);
    }
    
} else {
    // Já contou esta visita - usa valor da sessão
    $contador = isset($_SESSION['ultima_contagem']) ? 
                $_SESSION['ultima_contagem'] : 
                $contador_inicial;
}

$total_visitas = $contador;



// Inicializar variáveis
$erro = false;
$sucesso = true;
$mensagem = '';
$data_inserida = date('Y-m-d');
$turno = '';

// Determinar mês atual para navegação
$mes_atual = isset($_GET['mes']) ? $_GET['mes'] : date('Y-m');
$data_inserida = $mes_atual . '-01'; // Usar primeiro dia do mês para navegação

// VERIFICAR PRIORIDADE: 1. Parâmetro URL, 2. Cookie, 3. POST
$turno = '';

// 1. Primeiro verifica se há turno na URL (navegação entre meses)
if (isset($_GET['turno']) && $_GET['turno'] != '') {
    $turno = $_GET['turno'];
    // Atualizar cookie quando vem da URL
    setcookie('selectedTurno', $turno, time() + (365 * 24 * 60 * 60), "/");
}
// 2. Se não há na URL, verifica o cookie
elseif (isset($_COOKIE['selectedTurno']) && $_COOKIE['selectedTurno'] != '') {
    $turno = $_COOKIE['selectedTurno'];
}

// 3. O POST tem prioridade máxima (quando o formulário é submetido)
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
    // 1. Adicione o turno primeiro como um parâmetro de query
    $url_anterior .= "&turno=" . $turno . '#resposta'; 
    $url_seguinte .= "&turno=" . $turno . '#resposta';
}
echo $url_anterior;

// O link final será: ?a=calendario&mes=2025-10&turno=a#calendario-foco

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
    $feriados[] = date('Y-m-d', $easter - (1 * 24 * 60 * 60)); // Sexta-feira Santa
    $feriados[] = date('Y-m-d', $easter + (1 * 24 * 60 * 60));                      // Páscoa
    $feriados[] = date('Y-m-d', $easter + (61 * 24 * 60 * 60)); // Corpo de Deus
    $feriados[] = date('Y-m-d', $easter - (46 * 24 * 60 * 60)); // Carnaval
    
    return $feriados;
}

// Função para obter nomes dos feriados
// Função para obter nomes e tipos dos feriados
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
    
    // Adicionar nomes para feriados móveis
    $easter = easter_date($year);
    $nomes[date('Y-m-d', $easter - (1 * 24 * 60 * 60))] = ['nome' => 'Sexta-feira Santa', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter + (1 * 24 * 60 * 60))] = ['nome' => 'Páscoa', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter + (61 * 24 * 60 * 60))] = ['nome' => 'Corpo de Deus', 'tipo' => 'Religioso'];
    $nomes[date('Y-m-d', $easter - (46 * 24 * 60 * 60))] = ['nome' => 'Carnaval', 'tipo' => 'Nacional'];
    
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
<form action="?a=calendario#resposta" method="post" class="card shadow-lg border-0 mx-auto my-1" style="max-width: 500px;">
    <div class="card-body p-2">



<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
</style>

<style>
.hover-scale {
    transition: all 0.3s ease;
}

.hover-scale:hover {
    transform: scale(1.1);
}
</style>

<style>

/* Animações suaves */
.nav-meses {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Efeitos de hover melhorados */
.btn-nav:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

/* Gradientes modernos */
.gradient-blue {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.gradient-light {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

</style>

<div class="mb-2">
    
    <div class="row g-1 mb-2">
        <?php
        // CALCULAR TURNOS PARA A DATA ATUAL - VERSÃO CORRIGIDA
        $data_atual = date('Y-m-d');
        $timestamp_atual = strtotime($data_atual);

        // Usar a mesma lógica que o calendário usa
        function get_turno_actual($turno_letra) {
            $data_atual = date('Y-m-d');
            $timestamp = strtotime($data_atual);
            
            // DATAS DE INÍCIO DOS TURNOS (mesmas do calendário)
            $inicios_turnos = [
                'a' => strtotime('2020-07-23'),
                'b' => strtotime('2020-07-05'), 
                'c' => strtotime('2020-07-11'),
                'd' => strtotime('2020-07-17')
            ];
            
            // ESTRUTURA DO CICLO (mesma do calendário)
            $estrutura_ciclo = [
                'tarde' => ['dias' => 6, 'duracao' => 6 * 86400],
                'folga_tarde' => ['dias' => 2, 'duracao' => 2 * 86400],
                'manha' => ['dias' => 6, 'duracao' => 6 * 86400],
                'folga_manha' => ['dias' => 2, 'duracao' => 2 * 86400],
                'noite' => ['dias' => 6, 'duracao' => 6 * 86400],
                'folga_noite' => ['dias' => 4, 'duracao' => 4 * 86400]
            ];
            
            $CICLO_COMPLETO = 24 * 86400; // 24 dias em segundos
            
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

        // Calcular cada turno usando a nova função
        $turno_a_rotacao = get_turno_actual('a');
        $turno_b_rotacao = get_turno_actual('b');
        $turno_c_rotacao = get_turno_actual('c');
        $turno_d_rotacao = get_turno_actual('d');

        // DEBUG
        error_log("=== NOVO CÁLCULO ===");
        error_log("TURNO A: " . $turno_a_rotacao);
        error_log("TURNO B: " . $turno_b_rotacao);
        error_log("TURNO C: " . $turno_c_rotacao);
        error_log("TURNO D: " . $turno_d_rotacao);

        // Função para obter ícone baseado no turno
        function get_turno_icon($rotacao) {
            if (!$rotacao) return 'fa-clock';
            if (strpos($rotacao, 'Manhã') !== false) return 'fa-sun';
            if (strpos($rotacao, 'Tarde') !== false) return 'fa-cloud-sun';
            if (strpos($rotacao, 'Noite') !== false) return 'fa-moon';
            if (strpos($rotacao, 'Folga') !== false) return 'fa-umbrella-beach';
            return 'fa-clock';
        }
        
        // Função para obter classe CSS baseado no turno (cores do calendário)
        function get_turno_status_class($rotacao) {
            if (!$rotacao) return 'bg-danger text-white';
            if (strpos($rotacao, 'Manhã') !== false) return 'bg-warning text-dark';
            if (strpos($rotacao, 'Tarde') !== false) return 'bg-primary text-white';
            if (strpos($rotacao, 'Noite') !== false) return 'bg-secondary text-white';
            if (strpos($rotacao, 'Folga') !== false) return 'bg-success text-white';
            return 'bg-danger text-white';
        }
        
        // Função para obter classe de cor do ícone baseado no turno
        function get_turno_icon_class($rotacao) {
            if (!$rotacao) return '';
            if (strpos($rotacao, 'Manhã') !== false) return 'manha';
            if (strpos($rotacao, 'Tarde') !== false) return 'tarde';
            if (strpos($rotacao, 'Noite') !== false) return 'noite';
            if (strpos($rotacao, 'Folga') !== false) return 'folga';
            return '';
        }
        
        // Função para obter texto resumido do turno
        function get_turno_resumo($rotacao) {
            if (!$rotacao) return 'Indefinido';
            if (strpos($rotacao, 'Manhã') !== false) return 'Manhã';
            if (strpos($rotacao, 'Tarde') !== false) return 'Tarde';
            if (strpos($rotacao, 'Noite') !== false) return 'Noite';
            if (strpos($rotacao, 'Folga') !== false) return 'Folga';
            return 'Indefinido';
        }
        ?>
        
               <!-- Turno A - Alpha -->
        <div class="col-3 col-md-3">
            <div class="turno-card <?= ($turno == 'a') ? 'selected' : '' ?> <?= get_turno_icon_class($turno_a_rotacao) ?>" data-turno="a" onclick="selecionarTurno('a')">
                <div class="turno-icon <?= get_turno_icon_class($turno_a_rotacao) ?>">
                    <i class="fas <?= get_turno_icon($turno_a_rotacao) ?>"></i>
                </div>
                <div class="turno-text">
                    <span class="turno-label">A</span>
                    <div class="turno-status">
                        <span class="status-badge badge <?= get_turno_status_class($turno_a_rotacao) ?>">
                            <?= get_turno_resumo($turno_a_rotacao) ?>
                        </span>
                    </div>
                </div>
                <input type="radio" name="turnos" value="a" <?= ($turno == 'a') ? 'checked' : '' ?> class="turno-input">
            </div>
        </div>
        
        <!-- Turno B - Beta -->
        <div class="col-3 col-md-3">
            <div class="turno-card <?= ($turno == 'b') ? 'selected' : '' ?> <?= get_turno_icon_class($turno_b_rotacao) ?>" data-turno="b" onclick="selecionarTurno('b')">
                <div class="turno-icon <?= get_turno_icon_class($turno_b_rotacao) ?>">
                    <i class="fas <?= get_turno_icon($turno_b_rotacao) ?>"></i>
                </div>
                <div class="turno-text">
                    <span class="turno-label">B</span>
                    <div class="turno-status">
                        <span class="status-badge badge <?= get_turno_status_class($turno_b_rotacao) ?>">
                            <?= get_turno_resumo($turno_b_rotacao) ?>
                        </span>
                    </div>
                </div>
                <input type="radio" name="turnos" value="b" <?= ($turno == 'b') ? 'checked' : '' ?> class="turno-input">
            </div>
        </div>
        
        <!-- Turno C - Charlie -->
        <div class="col-3 col-md-3">
            <div class="turno-card <?= ($turno == 'c') ? 'selected' : '' ?> <?= get_turno_icon_class($turno_c_rotacao) ?>" data-turno="c" onclick="selecionarTurno('c')">
                <div class="turno-icon <?= get_turno_icon_class($turno_c_rotacao) ?>">
                    <i class="fas <?= get_turno_icon($turno_c_rotacao) ?>"></i>
                </div>
                <div class="turno-text">
                    <span class="turno-label">C</span>
                    <div class="turno-status">
                        <span class="status-badge badge <?= get_turno_status_class($turno_c_rotacao) ?>">
                            <?= get_turno_resumo($turno_c_rotacao) ?>
                        </span>
                    </div>
                </div>
                <input type="radio" name="turnos" value="c" <?= ($turno == 'c') ? 'checked' : '' ?> class="turno-input">
            </div>
        </div>
        
        <!-- Turno D - Delta -->
        <div class="col-3 col-md-3">
            <div class="turno-card <?= ($turno == 'd') ? 'selected' : '' ?> <?= get_turno_icon_class($turno_d_rotacao) ?>" data-turno="d" onclick="selecionarTurno('d')">
                <div class="turno-icon <?= get_turno_icon_class($turno_d_rotacao) ?>">
                    <i class="fas <?= get_turno_icon($turno_d_rotacao) ?>"></i>
                </div>
                <div class="turno-text">
                    <span class="turno-label h1">D</span>
                    <div class="turno-status">
                        <span class="status-badge badge <?= get_turno_status_class($turno_d_rotacao) ?>">
                            <?= get_turno_resumo($turno_d_rotacao) ?>
                        </span>
                    </div>
                </div>
                <input type="radio" name="turnos" value="d" <?= ($turno == 'd') ? 'checked' : '' ?> class="turno-input">
            </div>
        </div>
        </div>
    

<style>
.turno-card {
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 5px 2px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 70px;
}

.turno-card:hover {
    transform: translateY(-3px);
    border-color: #007bff;
    box-shadow: 0 8px 20px rgba(0, 123, 255, 0.15);
}

.turno-card.selected {
    border-color: #007bff;
    color: white;
    box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
}

/* CORES DINÂMICAS PARA CARDS SELECIONADOS */
.turno-card.selected.manha { 
    background: linear-gradient(135deg, #dfcc94ff 0%, #efe19cff 100%); 
}
.turno-card.selected.tarde { 
    background: linear-gradient(135deg, #6f6b9bff 0%, #9089ddff 100%); 
}
.turno-card.selected.noite { 
    background: linear-gradient(135deg, #b2a8c3ff 0%, #a296b3ff 100%); 
}
.turno-card.selected.folga { 
    background: linear-gradient(135deg, #c3ead0ff 0%, #87bc95ff 100%); 
}

.turno-icon {
    font-size: 1.5rem;
    margin-bottom: 1px;
    transition: all 0.3s ease;
}

.turno-card.selected .turno-icon {
    transform: scale(1.1);
    color: white;
}

.turno-label {
    color: red;
    font-weight: 900;
    font-size: 2rem;
    display: block;
}

.turno-desc {
    opacity: 0.8;
    font-size: 0.75rem;
    margin-bottom: 6px;
    min-height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.turno-card.selected .turno-desc {
    opacity: 0.9;
}

.turno-status {
    margin-top: 2px;
}

.status-badge {
    padding: 2px 4px;
    border-radius: 5px;
    font-size: 0.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid transparent;
}

/* Quando selecionado, os badges ficam com estilo mais suave */
.turno-card.selected .status-badge {
    background: rgba(255, 255, 255, 0.3) !important;
    color: white !important;
    border: 1px solid rgba(255, 255, 255, 0.5) !important;
    backdrop-filter: blur(5px);
}

.turno-input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

/* CORES DINÂMICAS DOS ÍCONES */
.turno-icon.manha { color: #e2c56fff; }
.turno-icon.tarde { color: #554ad1ff; }
.turno-icon.noite { color: #837c90; }
.turno-icon.folga { color: #11c61aff; }

/* REMOVER AS CORES FIXAS POR TURNO */
/* .turno-card.selected[data-turno="a"] { background: linear-gradient(135deg, #dfcc94ff 0%, #efe19cff 100%); } */
/* .turno-card.selected[data-turno="b"] { background: linear-gradient(135deg, #6f6b9bff 0%, #9089ddff 100%); } */
/* .turno-card.selected[data-turno="c"] { background: linear-gradient(135deg, #b2a8c3ff 0%, #a296b3ff 100%); } */
/* .turno-card.selected[data-turno="d"] { background: linear-gradient(135deg, #c3ead0ff 0%, #87bc95ff 100%); } */

/* Responsividade */
@media (max-width: 576px) {
    .turno-card {
        padding: 12px 8px;
        min-height: 100px;
    }
    
    .turno-icon {
        font-size: 1.1rem;
    }
    
    .turno-label {
        font-size: 1.4rem;
    }
    
    .turno-desc {
        font-size: 0.7rem;
        min-height: 18px;
    }
    
    .status-badge {
        font-size: 0.45rem;
        padding: 1px 4px;
    }
}
</style>

<script>
function selecionarTurno(turnoSelecionado) {
    // Obter o mês atual da URL
    const urlParams = new URLSearchParams(window.location.search);
    const mesAtual = urlParams.get('mes') || '<?= date("Y-m") ?>';
    
    // Construir nova URL com turno e mês
    const novaURL = `?a=calendario&mes=${mesAtual}&turno=${turnoSelecionado}#calendario-foco`;
    
    // Redirecionar para a mesma página com o turno selecionado
    window.location.href = novaURL;
}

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

document.addEventListener('DOMContentLoaded', function() {
    const turnoCards = document.querySelectorAll('.turno-card');
    
    // Selecionar o card correto baseado no turno atual
    const urlParams = new URLSearchParams(window.location.search);
    const turnoUrl = urlParams.get('turno');
    
    if (turnoUrl) {
        turnoCards.forEach(card => {
            if (card.getAttribute('data-turno') === turnoUrl) {
                card.classList.add('selected');
                const radio = card.querySelector('.turno-input');
                if (radio) radio.checked = true;
                
                // Atualizar cookie
                setCookie('selectedTurno', turnoUrl, 365);
            } else {
                card.classList.remove('selected');
            }
        });
    }
    
    // Atualizar links de navegação
    function updateNavigationLinks() {
        const currentTurno = document.querySelector('.turno-card.selected')?.getAttribute('data-turno');
        if (currentTurno) {
            const navLinks = document.querySelectorAll('a[href*="?a=calendario&mes="]');
            
            navLinks.forEach(link => {
                let href = link.href.split('#')[0];
                // Remover turno existente
                href = href.replace(/&turno=[^&]*/, '');
                // Adicionar novo turno
                const separator = href.includes('?') ? '&' : '?';
                link.href = href + separator + 'turno=' + currentTurno + '#calendario-foco';
            });
        }
    }
    
    // Atualizar links inicialmente
    updateNavigationLinks();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const turnoCards = document.querySelectorAll('.turno-card');
    
    turnoCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remover seleção de todos
            turnoCards.forEach(c => c.classList.remove('selected'));
            
            // Adicionar seleção ao card clicado
            this.classList.add('selected');
            
            // Marcar o radio button correspondente
            const radio = this.querySelector('.turno-input');
            radio.checked = true;
            
            // Disparar evento change para qualquer script que dependa dele
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
});


// Forçar atualização dos turnos quando a página carrega
window.addEventListener('load', function() {
    console.log("Página carregada - verificando estado dos turnos...");
    
    // Fazer uma requisição para a mesma página com um parâmetro de cache busting
    fetch(window.location.href + '&cache_bust=' + new Date().getTime())
        .then(response => response.text())
        .then(html => {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            const novosTurnos = tempDiv.querySelectorAll('.turno-card');
            const turnosAtuais = document.querySelectorAll('.turno-card');
            
            novosTurnos.forEach((novoTurno, index) => {
                if (index < turnosAtuais.length) {
                    const turnoAtual = turnosAtuais[index];
                    
                    // Atualizar ícone
                    const novoIcone = novoTurno.querySelector('.turno-icon i');
                    const iconeAtual = turnoAtual.querySelector('.turno-icon i');
                    if (novoIcone && iconeAtual) {
                        iconeAtual.className = novoIcone.className;
                    }
                    
                    // Atualizar badge
                    const novoBadge = novoTurno.querySelector('.status-badge');
                    const badgeAtual = turnoAtual.querySelector('.status-badge');
                    if (novoBadge && badgeAtual) {
                        badgeAtual.className = novoBadge.className;
                        badgeAtual.textContent = novoBadge.textContent;
                    }
                }
            });
        })
        .catch(error => console.error('Erro ao atualizar turnos:', error));
});
</script>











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
    // DEBUG: Verificar o que está carregado
    console.log("=== INICIALIZAÇÃO ===");
    
    // Tentar obter o turno da URL primeiro
    var urlParams = new URLSearchParams(window.location.search);
    var turnoUrl = urlParams.get('turno');
    var savedTurno = getCookie('selectedTurno');
    
    console.log("Turno da URL:", turnoUrl);
    console.log("Turno do Cookie:", savedTurno);
    
    // PRIORIDADE: URL > Cookie
    var currentTurno = turnoUrl || savedTurno;
    
    console.log("Turno selecionado:", currentTurno);
    
    // Selecionar o card correto baseado no turno atual
    if (currentTurno) {
        const turnoCards = document.querySelectorAll('.turno-card');
        turnoCards.forEach(card => {
            if (card.getAttribute('data-turno') === currentTurno) {
                card.classList.add('selected');
                const radio = card.querySelector('.turno-input');
                if (radio) radio.checked = true;
            } else {
                card.classList.remove('selected');
            }
        });
        
        // Atualizar cookie se veio da URL
        if (turnoUrl && turnoUrl !== savedTurno) {
            setCookie('selectedTurno', turnoUrl, 365);
            console.log("Cookie atualizado para:", turnoUrl);
        }
    }

    // Atualizar links de navegação com o turno atual
    function updateNavigationLinks() {
        const currentTurno = getCurrentSelectedTurno();
        console.log("Atualizando links com turno:", currentTurno);
        
        const navLinks = document.querySelectorAll('a[href*="?a=calendario&mes="]');
        
        navLinks.forEach(link => {
            let href = link.getAttribute('href');
            if (href && currentTurno) {
                // Remover parâmetro turno existente se houver
                href = href.replace(/&turno=[^&]*/, '');
                
                // Adicionar o turno atual
                const separator = href.includes('?') ? '&' : '?';
                link.setAttribute('href', href + separator + 'turno=' + currentTurno);
                
                console.log("Link atualizado:", link.getAttribute('href'));
            }
        });
    }
    
    // Função para obter o turno atualmente selecionado
    function getCurrentSelectedTurno() {
        const selectedCard = document.querySelector('.turno-card.selected');
        if (selectedCard) {
            return selectedCard.getAttribute('data-turno');
        }
        
        // Fallback: verificar radios checked
        const checkedRadio = document.querySelector('.turno-input:checked');
        if (checkedRadio) {
            return checkedRadio.value;
        }
        
        return getCookie('selectedTurno') || '';
    }
    
    // Atualizar links quando um turno é selecionado
    const turnoCards = document.querySelectorAll('.turno-card');
    turnoCards.forEach(card => {
        card.addEventListener('click', function() {
            const selectedTurno = this.getAttribute('data-turno');
            console.log("Turno clicado:", selectedTurno);
            
            // Remover seleção de todos
            turnoCards.forEach(c => c.classList.remove('selected'));
            
            // Adicionar seleção ao card clicado
            this.classList.add('selected');
            
            // Marcar o radio button correspondente
            const radio = this.querySelector('.turno-input');
            radio.checked = true;
            
            // Atualizar cookie
            setCookie('selectedTurno', selectedTurno, 365);
            console.log("Cookie definido para:", selectedTurno);
            
            // Atualizar links de navegação
            updateNavigationLinks();
            
            // Disparar evento change
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
    
    // Atualizar links inicialmente
    updateNavigationLinks();
    
    // Debug final
    console.log("=== INICIALIZAÇÃO COMPLETA ===");
    console.log("Turno final:", getCurrentSelectedTurno());
});


</script>
<style>
.calendar-modern {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    max-width: 100%;
    margin: 0 auto;
}

.calendar-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 10px;
}

.calendar-header h3 {
    font-size: 1.3rem;
    margin-bottom: 5px;
}

.calendar-header p {
    font-size: 0.9rem;
    margin-bottom: 0;
}

/* TABELA MAIS RESPONSIVA */
.calendar-table {
    width: 100%;
    min-width: 300px;
}

.calendar-table th {
    font-size: 0.75rem;
    padding: 8px 4px !important;
    font-weight: 600;
}

.calendar-table td {
    padding: 4px !important;
    height: 60px;
    position: relative;
}

/* AJUSTES PARA DISPOSITIVOS MÓVEIS */
@media (max-width: 576px) {
    .calendar-table td {
        height: 50px;
    }
    
    .calendar-header {
        padding: 12px 8px;
    }
    
    .calendar-header h3 {
        font-size: 1.1rem;
    }
    
    .day-number {
        font-size: 0.9rem;
    }
}

@media (max-width: 400px) {
    .calendar-table td {
        height: 45px;
    }
    
    .calendar-table th {
        font-size: 0.7rem;
        padding: 6px 2px !important;
    }
    
    .day-number {
        font-size: 0.8rem;
    }
}

.calendar-day {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    vertical-align: middle;
    position: relative;
    width: 14.28%; /* 100% / 7 dias */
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
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.8rem;
}

/* LEGENDA RESPONSIVA */
.legend-container {
    gap: 8px;
    padding: 0 10px;
}

@media (max-width: 768px) {
    .legend-container {
        gap: 5px;
    }
    
    .legend-item {
        padding: 4px 8px;
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .legend-container {
        flex-direction: column;
        align-items: center;
    }
    
    .legend-item {
        width: auto;
        margin-bottom: 5px;
    }
}

.result-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    border-radius: 15px;
    max-width: 95%;
}

.icon-turno {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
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
    font-size: 0.6rem;
    color: #dc3545;
}

.day-number {
    font-weight: bold;
    font-size: 1rem;
}

/* GARANTIR QUE A TABELA NÃO FAÇA SCROLL HORIZONTAL */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* EM DISPOSITIVOS MUITO PEQUENOS, AJUSTAR MAIS */
@media (max-width: 360px) {
    .calendar-table td {
        height: 40px;
        padding: 2px !important;
    }
    
    .calendar-table th {
        font-size: 0.65rem;
        padding: 4px 1px !important;
    }
    
    .day-number {
        font-size: 0.75rem;
    }
    
    .feriado-icon {
        font-size: 0.5rem;
        top: 1px;
        right: 1px;
    }
}

/* MELHORAR VISUALIZAÇÃO EM TABLETS */
@media (min-width: 768px) and (max-width: 1024px) {
    .calendar-table td {
        height: 70px;
    }
    
    .calendar-header {
        padding: 18px;
    }
}

/* FORMULÁRIO RESPONSIVO */
@media (max-width: 576px) {
    .card {
        margin: 1px !important;
    }
    
    .card-body {
        padding: 5px !important;
    }
}
</style>

<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow-lg rounded-3 p-3 mx-2" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php endif; ?>

<?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
    <!-- RESULTADO DA CONSULTA -->
    <div id="resposta" class="card result-card text-white text-center shadow-lg border-0 mb-4 mx-auto">
        <div class="card-body py-2">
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
            
            <p class="h4 mb-2 text-white"><?= $data_inserida ?> &nbsp; Turno: <span class="badge bg-warning text-dark fs-6"><?= strtoupper($turno) ?></span></p>
            <p class="h5 mb-3 text-white">
                Neste dia está no <?= $dia ?>º dia de <?= $rotacao ?>
            </p>
        </div>
    </div>
<?php endif; ?>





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

<div class="calendar-modern mx-auto mb-4" id="calendario-foco">
    
    <div class="calendar-header bg-gradient-primary rounded-top p-3 d-flex flex-column align-items-center">
        
        <div class="d-flex justify-content-between align-items-center w-100 mb-2">
            
            <a href="<?= $url_anterior ?>" class="btn btn-light btn-sm px-3 py-2 rounded-pill shadow-sm hover-lift me-2">
                <i class="fas fa-chevron-left me-1"></i>
                <span class="d-none d-sm-inline">Anterior</span>
            </a>
            
            <div class="text-center flex-grow-1">
                <h4 class="text-white mb-0 fw-bold">
                   <div class="text-center">
                      <?php if($turno): ?>
                        
                        <span class="badge bg-danger text-light"><?= strtoupper($turno) ?></span> 
                   
              
                      <?php else: ?>
                <p class="mb-0 mt-2 opacity-75 text-white">Selecione um turno para ver os horários</p>
            <?php endif; ?>
        </div>
                    <?= $mes_nome ?> 
                </h4>
            </div>
            
            <a href="<?= $url_seguinte ?>" class="btn btn-light btn-sm px-3 py-2 rounded-pill shadow-sm hover-lift ms-2">
                <span class="d-none d-sm-inline">Próximo</span>
                <i class="fas fa-chevron-right ms-1"></i>
            </a>
            
        </div>
        
       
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
                $week_num = 1;

                while ($week_num <= 6) {
                    echo '<tr>';
                    
                    for ($i = 0; $i <= 6; $i++) {
                        $display_day = " ";
                        $css_classes = "calendar-day text-center align-middle";
                        $is_feriado = false;
                        $feriado_nome = '';
                        $feriado_tipo = '';
                        
                        if ($week_num == 1 && $i < $first_day) {
                            echo "<td class='calendar-empty calendar-day'></td>";
                        } elseif ($day_counter <= $total_days) {
                            $display_day = $day_counter;
                            $date_for_check = "{$this_year}-{$this_month}-" . str_pad($display_day, 2, '0', STR_PAD_LEFT);
                            
                            if (in_array($date_for_check, $feriados)) {
                                $is_feriado = true;
                                $feriado_info = $nomes_feriados[$date_for_check] ?? ['nome' => 'Feriado', 'tipo' => 'Desconhecido'];
                                $feriado_nome = $feriado_info['nome'];
                                $feriado_tipo = $feriado_info['tipo'];
                                $css_classes .= " day-feriado";
                            }
                            
                            $day_status = get_day_status_simplificado($date_for_check, $turno, $inicios_turnos, $estrutura_ciclo);
                            
                            if ($turno && !$is_feriado) {
                                $css_classes .= " " . $day_status['class'];
                            }
                            
                            if (isset($mostrar_resultado) && $mostrar_resultado && (int)$display_day === $dia_atual_consulta) {
                                $css_classes = 'calendar-day text-center align-middle day-current';
                            }
                            
                            $title = $is_feriado ? $feriado_nome . ' (' . $feriado_tipo . ')' : $day_status['status'];
                            
                            echo "<td class='{$css_classes}' title='{$title}'>";
                            
                            echo "<span class='day-number'>{$display_day}</span>";
                            
                            if ($is_feriado) {
                                echo '<div class="feriado-info">';
                                echo '<div class="feriado-icon" title="' . $feriado_nome . ' - ' . $feriado_tipo . '">';
                                echo '<i class="fas fa-star"></i>';
                                echo '</div>';
                                echo '<div class="feriado-nome d-none d-md-block" style="font-size: 0.6rem; margin-top: 2px;">';
                                echo substr($feriado_nome, 0, 12) . (strlen($feriado_nome) > 12 ? '...' : '');
                                echo '</div>';
                                echo '</div>';
                            }
                            
                            echo "</td>";
                            
                            $day_counter++;
                        } else {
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
    
</div>

<!-- Legenda Completa -->
<div class="row justify-content-center  mb-1">
    <div class="col-12">
        
        <!-- Itens da legenda -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-1">
            <span class="legend-item bg-success text-white m-1 px-3 py-2">Folga</span>
            <span class="legend-item bg-warning text-dark m-1 px-3 py-2">Manhã</span>
            <span class="legend-item bg-primary text-white m-1 px-3 py-2">Tarde</span>
            <span class="legend-item bg-secondary text-white m-1 px-3 py-2">Noite</span>
            
            <?php if(isset($mostrar_resultado) && $mostrar_resultado): ?>
            <span class="legend-item bg-danger text-white m-1 px-3 py-2">Dia Consultado</span>
            <?php endif; ?>
        </div>
        
       
    </div>
</div>


<style>
.legend-item {
    border-radius: 8px;
    font-weight: 500;
    font-size: 0.85rem;
    white-space: nowrap;
}

@media (max-width: 576px) {
    .legend-item {
        font-size: 0.75rem;
        padding: 6px 12px !important;
    }
}

.feriado-info {
    position: relative;
    margin-top: 2px;
}

.feriado-icon {
    position: absolute;
    top: -15px;
    right: 2px;
    font-size: 0.6rem;
    color: #dc3545;
}

.feriado-nome {
    color: #856404;
    font-weight: 500;
    line-height: 1;
}

/* Melhorar a visualização em mobile */
@media (max-width: 768px) {
    .feriado-nome {
        font-size: 0.55rem !important;
    }
}

/* Cores diferentes para tipos de feriados */
.day-feriado[title*="Nacional"] {
    background: linear-gradient(135deg, #ff9999 0%, #ff6666 100%) !important;
    border: 2px solid #dc3545 !important;
}

.day-feriado[title*="Religioso"] {
    background: linear-gradient(135deg, #99ccff 0%, #6699ff 100%) !important;
    border: 2px solid #007bff !important;
}

.day-feriado[title*="Municipal"] {
    background: linear-gradient(135deg, #99ff99 0%, #66cc66 100%) !important;
    border: 2px solid #28a745 !important;
}
</style>




<div class="search-container">
    <div class="date-field" onclick="focusDateInput()">
        <i class="fas fa-calendar"></i>
        <input type="date" name="data" id="dataInput" required value="<?= $data_inserida ?>">
    </div>
    <button type="submit" class="search-btn">
        <i class="fas fa-search"></i>
    </button>
</div>

<style>
.search-container {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.date-field {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    cursor: pointer;
}

.date-field i {
    color: #6c757d;
    font-size: 0.9rem;
}

.date-field input {
    border: none;
    background: transparent;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    flex: 1;
}

.date-field input:focus {
    outline: none;
}

.search-btn {
    background: #007bff;
    color: white;
    border: none;
    border-radius: 0.375rem;
    padding: 0.5rem 1rem;
    cursor: pointer;
    transition: background 0.2s;
}

.search-btn:hover {
    background: #0056b3;
}
</style>
<script>
function focusDateInput() {
    const dataInput = document.getElementById('dataInput');
    dataInput.focus();
    
    // Tentar abrir o date picker nativo
    if (dataInput.showPicker) {
        dataInput.showPicker();
    }
}

// Adicionar efeito de clique no card
document.addEventListener('DOMContentLoaded', function() {
    const card = document.querySelector('.hover-card');
    const dataInput = document.getElementById('dataInput');
    
    card.addEventListener('click', function(e) {
        if (e.target !== dataInput) {
            focusDateInput();
        }
    });
    
    // Feedback visual quando o input está focado
    dataInput.addEventListener('focus', function() {
        card.style.borderColor = '#007bff';
        card.style.boxShadow = '0 0 0 3px rgba(0, 123, 255, 0.1)';
    });
    
    dataInput.addEventListener('blur', function() {
        card.style.borderColor = 'transparent';
        card.style.boxShadow = '';
    });
});
</script>


    
  <!-- LISTA DE FERIADOS DO MÊS -->
<!-- LISTA DE FERIADOS DO MÊS COM EXCEDENTES -->
<?php
$feriados_do_mes = array_filter($feriados, function($data) use ($mes_atual) {
    return strpos($data, $mes_atual) === 0;
});

// Função para contar dias de trabalho no mês (segunda a sexta, exceto feriados)
function contar_dias_trabalho_normal($mes, $ano, $feriados) {
    $dias_trabalho = 0;
    $dias_no_mes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
    
    for ($dia = 1; $dia <= $dias_no_mes; $dia++) {
        $data = sprintf("%04d-%02d-%02d", $ano, $mes, $dia);
        $dia_semana = date('N', strtotime($data));
        
        // Segunda a sexta (1 a 5) e não é feriado
        if ($dia_semana >= 1 && $dia_semana <= 5 && !in_array($data, $feriados)) {
            $dias_trabalho++;
        }
    }
    
    return $dias_trabalho;
}

// Função para calcular dias excedentes em feriados para um período específico
function calcular_excedentes_periodo($ano_inicio, $mes_inicio = null, $dia_inicio = null, $ano_fim = null, $mes_fim = null, $dia_fim = null, $turno, $inicios_turnos, $estrutura_ciclo) {
    // Se não houver turno, retorna 0
    if (empty($turno)) return 0;
    
    // Definir datas de início e fim
    if ($ano_fim === null) {
        $ano_fim = $ano_inicio;
    }
    
    if ($mes_inicio === null) {
        $mes_inicio = 1;
    }
    if ($dia_inicio === null) {
        $dia_inicio = 1;
    }
    if ($mes_fim === null) {
        $mes_fim = 12;
    }
    if ($dia_fim === null) {
        $dia_fim = 31;
    }
    
    $data_inicio = sprintf("%04d-%02d-%02d", $ano_inicio, $mes_inicio, $dia_inicio);
    $data_fim = sprintf("%04d-%02d-%02d", $ano_fim, $mes_fim, $dia_fim);
    
    // Gerar todas as datas do período
    $inicio_timestamp = strtotime($data_inicio);
    $fim_timestamp = strtotime($data_fim);
    $excedentes = 0;
    
    // Obter feriados para o período
    $feriados_periodo = [];
    for ($ano = $ano_inicio; $ano <= $ano_fim; $ano++) {
        $feriados_ano = get_feriados_portugal($ano);
        foreach ($feriados_ano as $feriado) {
            $timestamp_feriado = strtotime($feriado);
            if ($timestamp_feriado >= $inicio_timestamp && $timestamp_feriado <= $fim_timestamp) {
                $feriados_periodo[] = $feriado;
            }
        }
    }
    
    // Verificar quais feriados são dias de trabalho
    foreach ($feriados_periodo as $feriado) {
        $status = get_day_status_simplificado($feriado, $turno, $inicios_turnos, $estrutura_ciclo);
        // Se não for folga, é dia trabalhado (excedente)
        if (strpos($status['status'], 'Folga') === false && $status['status'] !== '') {
            $excedentes++;
        }
    }
    
    return $excedentes;
}

// Calcular excedentes do mês atual
$excedentes_mes = 0;
if (!empty($turno)) {
    $ano_atual = (int)substr($mes_atual, 0, 4);
    $mes_atual_num = (int)substr($mes_atual, 5, 2);
    $excedentes_mes = calcular_excedentes_periodo($ano_atual, $mes_atual_num, 1, $ano_atual, $mes_atual_num, cal_days_in_month(CAL_GREGORIAN, $mes_atual_num, $ano_atual), $turno, $inicios_turnos, $estrutura_ciclo);
}

// Calcular excedentes desde 1 de janeiro do ano corrente
$excedentes_ano = 0;
if (!empty($turno)) {
    $ano_corrente = (int)substr($mes_atual, 0, 4);
    $excedentes_ano = calcular_excedentes_periodo($ano_corrente, 1, 1, $ano_corrente, 12, 31, $turno, $inicios_turnos, $estrutura_ciclo);
}

// Calcular excedentes anuais para 2000-2030
$excedentes_anuais = [];
if (!empty($turno)) {
    for ($ano = 2000; $ano <= 2030; $ano++) {
        $excedentes_anuais[$ano] = calcular_excedentes_periodo($ano, 1, 1, $ano, 12, 31, $turno, $inicios_turnos, $estrutura_ciclo);
    }
}
?>

<?php if (!empty($feriados_do_mes) || !empty($turno)): ?>
<div class="card shadow-sm border-0 mx-auto mb-4" style="max-width: 650px;">
    <div class="card-header bg-primary text-white text-center">
        <h5 class="mb-0">
            <i class="fas fa-gift me-2"></i>Feriados de <?= $mes_nome ?>
        </h5>
    </div>
    <div class="card-body p-3">
        
        <!-- Indicadores de Excedentes -->
        <?php if (!empty($turno)): ?>
        <div class="row g-2 mb-3">
            <div class="col-6">
                <div class="p-3 border rounded text-center bg-light h-100">
                    <small class="text-muted d-block">Excedentes no Mês</small>
                    <strong class="fs-2 <?= $excedentes_mes > 0 ? 'text-warning' : 'text-success' ?>">
                        <?= $excedentes_mes ?>
                    </strong>
                    <?php if ($excedentes_mes > 0): ?>
                        <i class="fas fa-exclamation-triangle text-warning ms-1" title="Dias de feriado trabalhados"></i>
                    <?php else: ?>
                        <i class="fas fa-check-circle text-success ms-1" title="Sem excedentes"></i>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 border rounded text-center bg-light h-100">
                    <small class="text-muted d-block">Acumulado <?= date('Y', strtotime($mes_atual)) ?></small>
                    <strong class="fs-2 <?= $excedentes_ano > 0 ? 'text-warning' : 'text-success' ?>">
                        <?= $excedentes_ano ?>
                    </strong>
                    <i class="fas fa-calendar-alt ms-1 text-primary" title="Total desde 1 de janeiro"></i>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Lista de feriados do mês -->
        <div class="row g-2">
            <?php if (empty($feriados_do_mes)): ?>
                <div class="col-12 text-center text-muted py-2">
                    <i class="fas fa-calendar-times me-1"></i>
                    Nenhum feriado neste mês
                </div>
            <?php else: ?>
                <?php foreach ($feriados_do_mes as $feriado): ?>
                    <?php 
                    $feriado_info = $nomes_feriados[$feriado] ?? ['nome' => 'Feriado', 'tipo' => 'Desconhecido'];
                    $dia_feriado = date('d', strtotime($feriado));
                    $tipo_cor = [
                        'Nacional' => 'danger',
                        'Religioso' => 'primary', 
                        'Municipal' => 'success'
                    ];
                    
                    // Determinar se é dia trabalhado (excedente)
                    $is_excedente = false;
                    if (!empty($turno)) {
                        $status = get_day_status_simplificado($feriado, $turno, $inicios_turnos, $estrutura_ciclo);
                        $is_excedente = (strpos($status['status'], 'Folga') === false && $status['status'] !== '');
                    }
                    ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-2 border rounded <?= $is_excedente ? 'border-warning' : '' ?>">
                            <span class="badge bg-<?= $tipo_cor[$feriado_info['tipo']] ?? 'secondary' ?> me-2">
                                <?= $dia_feriado ?>
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-bold">
                                    <?= $feriado_info['nome'] ?>
                                    <?php if ($is_excedente): ?>
                                        <span class="badge bg-warning text-dark ms-1">
                                            <i class="fas fa-clock"></i> Excedente
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted"><?= $feriado_info['tipo'] ?></small>
                            </div>
                            <?php if ($is_excedente): ?>
                                <i class="fas fa-exclamation-circle text-warning" title="Dia excedente"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- HISTÓRICO DE EXCEDENTES ANUAIS -->
<?php if (!empty($turno)): ?>
<div class="card shadow-sm border-0 mx-auto mb-4" style="max-width: 650px;">
    <div class="card-header bg-secondary text-white text-center">
        <h5 class="mb-0">
            <i class="fas fa-chart-bar me-2"></i>Excedentes Anuais (2000-2030)
        </h5>
    </div>
    <div class="card-body p-2">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Ano</th>
                        <th class="text-center">Excedentes</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $ano_corrente = (int)date('Y');
                    $ano_selecionado = (int)substr($mes_atual, 0, 4);
                    
                    // Encontrar o valor máximo para destacar
                    $max_excedentes = max($excedentes_anuais);
                    $min_excedentes = min($excedentes_anuais);
                    ?>
                    
                    <?php foreach ($excedentes_anuais as $ano => $excedentes): ?>
                        <?php 
                        $is_current_year = ($ano == $ano_corrente);
                        $is_selected_year = ($ano == $ano_selecionado);
                        
                        // Definir classes de destaque
                        $row_class = '';
                        if ($is_selected_year) {
                            $row_class = 'table-primary';
                        } elseif ($is_current_year) {
                            $row_class = 'table-warning';
                        }
                        
                        // Definir badge de status
                        $badge_class = 'bg-secondary';
                        $badge_text = 'Normal';
                        if ($excedentes == $max_excedentes && $max_excedentes > 0) {
                            $badge_class = 'bg-danger';
                            $badge_text = 'Máximo';
                        } elseif ($excedentes == $min_excedentes && $min_excedentes > 0) {
                            $badge_class = 'bg-success';
                            $badge_text = 'Mínimo';
                        } elseif ($excedentes == 0) {
                            $badge_class = 'bg-success';
                            $badge_text = 'Nenhum';
                        } elseif ($excedentes > 0) {
                            $badge_class = 'bg-warning text-dark';
                            $badge_text = $excedentes . ' dia' . ($excedentes > 1 ? 's' : '');
                        }
                        ?>
                        <tr class="<?= $row_class ?>">
                            <td class="text-center fw-bold">
                                <?= $ano ?>
                                <?php if ($is_current_year): ?>
                                    <span class="badge bg-info text-white ms-1">Atual</span>
                                <?php endif; ?>
                                <?php if ($is_selected_year && !$is_current_year): ?>
                                    <span class="badge bg-primary text-white ms-1">Selecionado</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $badge_class ?> fs-6 px-3 py-2">
                                    <?= $excedentes ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($excedentes > 0): ?>
                                    <span class="text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        <?= $excedentes ?> excedente<?= $excedentes > 1 ? 's' : '' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Sem excedentes
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td class="text-center fw-bold">Total</td>
                        <td class="text-center">
                            <span class="badge bg-primary fs-6 px-3 py-2">
                                <?= array_sum($excedentes_anuais) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted">
                                <i class="fas fa-calculator me-1"></i>
                                Média: <?= number_format(array_sum($excedentes_anuais) / count($excedentes_anuais), 1) ?>
                            </span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Legenda da tabela -->
        <div class="mt-2 d-flex flex-wrap justify-content-center gap-2 small">
            <span class="badge bg-primary">Selecionado</span>
            <span class="badge bg-warning text-dark">Ano Atual</span>
            <span class="badge bg-danger">Máximo</span>
            <span class="badge bg-success">Mínimo / Nenhum</span>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>


<!-- RODAPÉ MODERNO E DINÂMICO -->
<footer class="footer-moderno mt-5 pt-3 pb-2">
    <div class="container">
        <div class="row align-items-center">
            
            <!-- Coluna Esquerda: Copyright com ano dinâmico -->
            <div class="col-md-12 text-center text-md-start mb-2 mb-md-0">
                <small class="text-muted">
                    <i class="fas fa-calendar-alt me-1 text-primary"></i>
                    Calendário 4 Turnos (v5.0.0)
                    <br class="d-md-none">
                  
                    <i class="far fa-copyright me-1"></i> <?= date('Y') ?>
                </small>
            </div>
            
            <!-- Coluna Central: Logo e Desenvolvimento -->
            <!-- <div class="col-md-6 text-center mb-2 mb-md-0">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <img src="images/logo_lemm.png" 
                         alt="Logo LEMM.PT" 
                         style="width: 28px; height: 28px;"
                         class="logo-lemm">
                    <span class="text-muted small">Desenvolvido por</span>
                    <a href="https://lemm.pt" 
                       target="_blank" 
                       class="text-decoration-none fw-bold"
                       style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                              -webkit-background-clip: text;
                              -webkit-text-fill-color: transparent;
                              background-clip: text;">
                        LEMM:PT
                    </a>
                </div>
            </div> -->
            
            
        </div>
        
        <!-- Linha de separação decorativa -->
        <div class="row mt-2">
            <div class="col text-center">
                <div class="separator-moderno">
                    <span class="separator-dot"></span>
                    <span class="separator-dot"></span>
                    <span class="separator-dot"></span>
                </div>
            </div>
        </div>
        
        <!-- Contador de visitas (mantido do original) -->
        <div class="row mt-2">
            <div class="col text-center">
                <small class="text-muted" style="font-size: 0.7rem; opacity: 0.5;">
                    <i class="fas fa-eye me-1"></i>
                    <?= number_format($total_visitas, 0, '', '.') ?> visitas
                </small>
            </div>
        </div>
    </div>
</footer>

<!-- ESTILOS DO RODAPÉ MODERNO -->
<style>
.footer-moderno {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-top: 1px solid rgba(102, 126, 234, 0.2);
    position: relative;
    width: 100%;
    bottom: 0;
}

.footer-moderno::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
}

.logo-lemm {
    transition: transform 0.3s ease, filter 0.3s ease;
    border-radius: 50%;
    object-fit: contain;
}

.logo-lemm:hover {
    transform: scale(1.1) rotate(5deg);
    filter: drop-shadow(0 2px 8px rgba(102, 126, 234, 0.4));
}

.privacy-link {
    color: #6c757d;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.privacy-link:hover {
    color: #f5576c;
    transform: translateY(-2px);
}

.privacy-link i {
    transition: transform 0.2s ease;
}

.privacy-link:hover i {
    transform: scale(1.1);
}

/* Separador decorativo */
.separator-moderno {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.separator-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    opacity: 0.5;
    animation: pulse 2s ease-in-out infinite;
}

.separator-dot:nth-child(2) {
    animation-delay: 0.3s;
    opacity: 0.7;
}

.separator-dot:nth-child(3) {
    animation-delay: 0.6s;
    opacity: 0.9;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(0.8);
        opacity: 0.4;
    }
    50% {
        transform: scale(1.2);
        opacity: 1;
    }
}

/* Responsividade */
@media (max-width: 768px) {
    .footer-moderno {
        padding: 0.75rem 0.5rem !important;
    }
    
    .separator-dot {
        width: 4px;
        height: 4px;
    }
}

/* Efeito de brilho ao passar o mouse */
.footer-moderno:hover .separator-dot {
    animation-duration: 1s;
}
</style>