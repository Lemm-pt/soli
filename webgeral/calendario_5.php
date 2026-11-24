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
// Mês atual do servidor
$mes_hoje = date('Y-m');

// Verificar se é navegação interna do calendário
$navegacao_interna = isset($_GET['nav'])
    && $_GET['nav'] === '1';

// Validar o mês recebido
$mes_url = $_GET['mes'] ?? '';

$mes_valido = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes_url);

// Só respeitar o mês da URL na navegação interna
if ($navegacao_interna && $mes_valido) {
    $mes_atual = $mes_url;
} else {
    $mes_atual = $mes_hoje;
}

$data_inserida = $mes_atual . '-01';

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
$url_anterior = "?a=calendario&nav=1&mes=" . $mes_anterior;
$url_seguinte = "?a=calendario&nav=1&mes=" . $mes_seguinte;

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
    const params = new URLSearchParams(window.location.search);

    const mesAtual = params.get('nav') === '1'
        ? params.get('mes')
        : '<?= date("Y-m") ?>';

    const novaURL = new URL(window.location.href);

    novaURL.searchParams.set('a', 'calendario');
    novaURL.searchParams.set('nav', '1');
    novaURL.searchParams.set('mes', mesAtual);
    novaURL.searchParams.set('turno', turnoSelecionado);

    novaURL.hash = 'calendario-foco';

    window.location.href = novaURL.toString();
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
<!-- ========================================== -->
<!-- SEÇÃO: FERIADOS, DOMINGOS E EXCEDENTES     -->
<!-- ========================================== -->

<?php
// ============================================
// 1. FERIADOS DO MÊS (lista simples)
// ============================================
$feriados_do_mes = array_filter($feriados, function($data) use ($mes_atual) {
    return strpos($data, $mes_atual) === 0;
});

// ============================================
// 2. FUNÇÕES PARA CONTAR DOMINGOS COM TARDE
// ============================================

function contar_domingos_tarde($mes, $ano, $turno, $inicios_turnos, $estrutura_ciclo) {
    if (empty($turno)) return ['count' => 0, 'dias' => []];
    
    $count = 0;
    $dias_no_mes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
    $domingos = [];
    
    for ($dia = 1; $dia <= $dias_no_mes; $dia++) {
        $data = sprintf("%04d-%02d-%02d", $ano, $mes, $dia);
        $dia_semana = date('N', strtotime($data));
        
        if ($dia_semana == 7) {
            $status = get_day_status_simplificado($data, $turno, $inicios_turnos, $estrutura_ciclo);
            if ($status['status'] === 'Tarde') {
                $count++;
                $domingos[] = $dia;
            }
        }
    }
    
    return ['count' => $count, 'dias' => $domingos];
}

// ============================================
// 3. FUNÇÕES PARA CÁLCULO DE EXCEDENTES
// ============================================

function contar_dias_trabalho_normal($mes, $ano, $feriados) {
    $dias_trabalho = 0;
    $dias_no_mes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
    
    for ($dia = 1; $dia <= $dias_no_mes; $dia++) {
        $data = sprintf("%04d-%02d-%02d", $ano, $mes, $dia);
        $dia_semana = date('N', strtotime($data));
        
        if ($dia_semana >= 1 && $dia_semana <= 5 && !in_array($data, $feriados)) {
            $dias_trabalho++;
        }
    }
    
    return $dias_trabalho;
}

function contar_dias_trabalho_turnos($mes, $ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados) {
    if (empty($turno)) return 0;
    
    $dias_trabalho = 0;
    $dias_no_mes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
    
    for ($dia = 1; $dia <= $dias_no_mes; $dia++) {
        $data = sprintf("%04d-%02d-%02d", $ano, $mes, $dia);
        $dia_semana = date('N', strtotime($data));
        
        if (in_array($data, $feriados)) {
            continue;
        }
        
        if ($dia_semana == 7) {
            $status = get_day_status_simplificado($data, $turno, $inicios_turnos, $estrutura_ciclo);
            if ($status['status'] === 'Tarde') {
                continue;
            }
        }
        
        $status = get_day_status_simplificado($data, $turno, $inicios_turnos, $estrutura_ciclo);
        if (strpos($status['status'], 'Folga') === false && $status['status'] !== '') {
            $dias_trabalho++;
        }
    }
    
    return $dias_trabalho;
}

function calcular_excedentes_mensais($mes, $ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados) {
    if (empty($turno)) return [
        'excedentes' => 0,
        'dias_normais' => 0,
        'dias_turnos' => 0
    ];
    
    $dias_normais = contar_dias_trabalho_normal($mes, $ano, $feriados);
    $dias_turnos = contar_dias_trabalho_turnos($mes, $ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados);
    $excedentes = $dias_turnos - $dias_normais;
    
    return [
        'excedentes' => $excedentes,
        'dias_normais' => $dias_normais,
        'dias_turnos' => $dias_turnos
    ];
}

function calcular_excedentes_anuais($ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados) {
    if (empty($turno)) return 0;
    
    $total_excedentes = 0;
    for ($mes = 1; $mes <= 12; $mes++) {
        $resultado = calcular_excedentes_mensais($mes, $ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados);
        $total_excedentes += $resultado['excedentes'];
    }
    
    return $total_excedentes;
}

// ============================================
// 4. ESTATÍSTICA DOS 4 TURNOS (2000-2040)
// ============================================

function calcular_estatistica_turnos($ano_inicio, $ano_fim) {
    global $inicios_turnos, $estrutura_ciclo;
    
    $turnos = ['a', 'b', 'c', 'd'];
    $estatisticas = [];
    
    foreach ($turnos as $turno_letra) {
        $total_excedentes = 0;
        for ($ano = $ano_inicio; $ano <= $ano_fim; $ano++) {
            $feriados_ano = get_feriados_portugal($ano);
            $total_excedentes += calcular_excedentes_anuais($ano, $turno_letra, $inicios_turnos, $estrutura_ciclo, $feriados_ano);
        }
        $estatisticas[$turno_letra] = $total_excedentes;
    }
    
    return $estatisticas;
}

// ============================================
// 5. CÁLCULOS PARA O MÊS ATUAL
// ============================================

$ano_atual = (int)substr($mes_atual, 0, 4);
$mes_atual_num = (int)substr($mes_atual, 5, 2);
$feriados_ano = get_feriados_portugal($ano_atual);

$resultado_mes = calcular_excedentes_mensais($mes_atual_num, $ano_atual, $turno, $inicios_turnos, $estrutura_ciclo, $feriados_ano);
$excedentes_mes = $resultado_mes['excedentes'];
$dias_normais_mes = $resultado_mes['dias_normais'];
$dias_turnos_mes = $resultado_mes['dias_turnos'];

$excedentes_ano = 0;
if (!empty($turno)) {
    for ($mes = 1; $mes <= $mes_atual_num; $mes++) {
        $resultado = calcular_excedentes_mensais($mes, $ano_atual, $turno, $inicios_turnos, $estrutura_ciclo, $feriados_ano);
        $excedentes_ano += $resultado['excedentes'];
    }
}

$domingos_info = contar_domingos_tarde($mes_atual_num, $ano_atual, $turno, $inicios_turnos, $estrutura_ciclo);
$domingos_tarde = $domingos_info['count'];
$dias_domingos_tarde = $domingos_info['dias'];

// ============================================
// 6. EXCEDENTES ANUAIS E ESTATÍSTICA
// ============================================

$excedentes_anuais = [];
if (!empty($turno)) {
    for ($ano = 2000; $ano <= 2040; $ano++) {
        $feriados_ano_calc = get_feriados_portugal($ano);
        $excedentes_anuais[$ano] = calcular_excedentes_anuais($ano, $turno, $inicios_turnos, $estrutura_ciclo, $feriados_ano_calc);
    }
}

// Calcular estatística dos 4 turnos
$estatistica_turnos = calcular_estatistica_turnos(2000, 2040);

// Encontrar o melhor turno (menos excedentes)
$melhor_turno = array_keys($estatistica_turnos, min($estatistica_turnos))[0];
$pior_turno = array_keys($estatistica_turnos, max($estatistica_turnos))[0];
?>

<!-- ========================================== -->
<!-- CARD PRINCIPAL                             -->
<!-- ========================================== -->
<div class="card shadow-sm border-0 mx-auto mb-4" style="max-width: 700px;">
    <!-- Cabeçalho Principal -->
    <div class="card-header bg-primary text-white text-center py-3">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-gift me-2"></i> <br> Feriados de <?= $mes_nome ?>
            <?php if (!empty($feriados_do_mes)): ?>
                <span class="badge bg-light text-dark ms-2 align-middle">
                    <?= count($feriados_do_mes) ?> feriados
                </span>
            <?php endif; ?>
        </h5>
    </div>

    <div class="card-body p-4">

        <!-- ========================================== -->
        <!-- 1. LISTA DE FERIADOS                       -->
        <!-- ========================================== -->
        <div class="row g-3 mb-4">
            <?php if (empty($feriados_do_mes)): ?>
                <div class="col-12 text-center text-muted py-3">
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
                    $bg_badge = $tipo_cor[$feriado_info['tipo']] ?? 'secondary';
                    ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 border rounded h-100 bg-white">
                            <span class="badge bg-<?= $bg_badge ?> me-3 fs-6 px-3 py-2">
                                <?= $dia_feriado ?>
                            </span>
                            <div>
                                <div class="fw-bold text-dark"><?= $feriado_info['nome'] ?></div>
                                <small class="text-muted"><?= $feriado_info['tipo'] ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($turno)): ?>
            <!-- ========================================== -->
            <!-- MINI-JOGO BOBINAS: DEMONSTRAÇÃO -->
            <section class="bobinas-game" id="bobinas-jogo" aria-label="Jogo das bobinas">
                <div class="bobinas-heading"><div><h3>🧵 Apanha as Bobinas!</h3><p>Apanha o máximo de bobinas em 20 segundos. Evita as bobinas danificadas! 🎯</p></div><span class="bobinas-tag">MINIJOGO</span></div>
                <div class="bobinas-stats"><span>⏱️ Tempo: <strong id="bobinas-tempo">20</strong>s</span><span>⭐ Pontos: <strong id="bobinas-pontos">0</strong></span></div>
                <div class="bobinas-arena" id="bobinas-arena" aria-label="Área de jogo"><div class="bobinas-instructions" id="bobinas-instrucoes">Toca nas bobinas 🧵 para pontuar.<br>Não toques nas danificadas 💥!</div></div>
                <div class="bobinas-actions"><button type="button" class="bobinas-play" id="bobinas-iniciar">▶ Jogar (20 segundos)</button><span id="bobinas-mensagem" role="status"></span></div>
                <div class="bobinas-save" id="bobinas-guardar" hidden><label for="bobinas-nome">Nome fictício para o ranking</label><div><input id="bobinas-nome" type="text" maxlength="20" placeholder="Ex.: BobinadorX" autocomplete="off"><button type="button" id="bobinas-enviar">Guardar pontuação</button></div><small>Usa apenas um pseudónimo, nunca o teu nome real.</small></div>
                <div class="bobinas-ranking"><h4>🏆 Ranking — Top 10</h4><ol id="bobinas-lista"><li>A carregar...</li></ol><small>Ranking partilhado entre visitantes. Demonstração sem prémios.</small></div>
            </section>
            <style>
            .bobinas-game{background:linear-gradient(145deg,#f4f8ff,#e9f1fc);border:1px solid #c8d9f2;border-radius:18px;padding:17px;margin:0 0 24px;color:#1d3555;box-shadow:0 8px 24px #24486b16}
            .bobinas-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:8px}.bobinas-heading h3{font-size:1.3rem;font-weight:850;margin:3px 0 6px}.bobinas-heading p{font-size:.84rem;margin:0 0 12px;color:#4d6481}.bobinas-kicker{font-size:.65rem;letter-spacing:.13em;font-weight:800;color:#3167ad}.bobinas-tag{background:#d8e7ff;color:#1c559a;padding:5px 8px;border-radius:20px;font-size:.65rem;font-weight:800}
            .bobinas-stats{display:flex;justify-content:space-between;background:white;border-radius:11px;padding:9px 12px;font-size:.87rem;font-weight:650;margin-bottom:10px}
            .bobinas-arena{height:230px;position:relative;overflow:hidden;touch-action:manipulation;border-radius:13px;border:2px solid #b7ccec;background:repeating-linear-gradient(0deg,#e2edfa 0px,#e2edfa 1px,#f4f8ff 1px,#f4f8ff 38px);user-select:none}
            .bobinas-instructions{position:absolute;inset:0;display:grid;place-content:center;text-align:center;color:#49627f;font-size:.91rem;line-height:1.7;padding:15px;pointer-events:none}
            .bobinas-target{position:absolute;width:51px;height:51px;border-radius:50%;border:2px solid #9a622b;background:linear-gradient(145deg,#ffe2a1,#d79746);box-shadow:0 4px 8px #24354a33;font-size:27px;cursor:pointer;display:grid;place-items:center;transition:transform .12s;touch-action:manipulation}.bobinas-target:active{transform:scale(.85)}.bobinas-target.bad{background:linear-gradient(145deg,#ffd3d3,#ee7e7e);border-color:#bc4a4a}
            .bobinas-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:12px 0}.bobinas-play,.bobinas-save button{border:0;border-radius:10px;background:#235fa9;color:#fff;padding:10px 14px;font-weight:750;cursor:pointer}.bobinas-play:disabled,.bobinas-save button:disabled{opacity:.55;cursor:default}#bobinas-mensagem{font-size:.83rem;color:#375b83}
            .bobinas-save{background:#fff;border:1px solid #cddcf0;padding:12px;border-radius:12px;margin-bottom:12px}.bobinas-save label{display:block;font-weight:750;margin-bottom:7px;font-size:.86rem}.bobinas-save>div{display:flex;gap:7px}.bobinas-save input{min-width:0;flex:1;border:1px solid #a9c2e1;border-radius:9px;padding:9px;font-size:16px}.bobinas-save small,.bobinas-ranking small{display:block;color:#63768d;margin-top:7px;font-size:.75rem}
            .bobinas-ranking{background:#fff;border-radius:12px;padding:13px}.bobinas-ranking h4{font-size:1rem;font-weight:800;margin:0 0 9px}.bobinas-ranking ol{padding-left:25px;margin:0}.bobinas-ranking li{padding:5px 0;border-bottom:1px solid #eef2f8;font-size:.85rem}.bobinas-ranking li span{float:right;font-weight:800;color:#205aa0}
            @media(max-width:480px){.bobinas-game{padding:12px}.bobinas-arena{height:210px}.bobinas-heading h3{font-size:1.1rem}.bobinas-tag{display:none}.bobinas-save>div{flex-wrap:wrap}.bobinas-save button{width:100%}}
            </style>
            <script>
            (function(){
              const arena=document.getElementById('bobinas-arena');if(!arena)return;
              const play=document.getElementById('bobinas-iniciar'),timer=document.getElementById('bobinas-tempo'),scoreEl=document.getElementById('bobinas-pontos'),msg=document.getElementById('bobinas-mensagem'),save=document.getElementById('bobinas-guardar'),send=document.getElementById('bobinas-enviar'),name=document.getElementById('bobinas-nome'),list=document.getElementById('bobinas-lista'),instructions=document.getElementById('bobinas-instrucoes');
              const api='bobinas_api.php';let score=0,left=20,running=false,clock=null,spawn=null,finalScore=0;
              function clearTargets(){arena.querySelectorAll('.bobinas-target').forEach(e=>e.remove());}
              function target(){if(!running)return;const el=document.createElement('button');el.type='button';const bad=Math.random()<.22;el.className='bobinas-target'+(bad?' bad':'');el.textContent=bad?'💥':'🧵';el.setAttribute('aria-label',bad?'Bobina danificada':'Apanhar bobina');el.style.left=Math.random()*Math.max(0,arena.clientWidth-54)+'px';el.style.top=Math.random()*Math.max(0,arena.clientHeight-54)+'px';arena.appendChild(el);const lifetime=setTimeout(()=>el.remove(),950);el.addEventListener('click',()=>{if(!running)return;clearTimeout(lifetime);score=Math.max(0,score+(bad?-2:1));scoreEl.textContent=score;el.remove();});}
              function finish(){running=false;clearInterval(clock);clearInterval(spawn);clearTargets();play.disabled=false;play.textContent='↻ Jogar novamente';finalScore=score;msg.textContent='Fim! Fizeste '+score+' pontos.';if(score>0)save.hidden=false;}
              play.addEventListener('click',()=>{clearInterval(clock);clearInterval(spawn);clearTargets();running=true;left=20;score=0;timer.textContent=left;scoreEl.textContent=0;save.hidden=true;play.disabled=true;msg.textContent='Boa sorte!';instructions.style.display='none';target();spawn=setInterval(target,650);clock=setInterval(()=>{left--;timer.textContent=left;if(left<=0)finish();},1000);});
              async function ranking(){try{const r=await fetch(api+'?action=ranking',{cache:'no-store'});if(!r.ok)throw Error();const data=await r.json();list.replaceChildren();if(!data.ranking.length){const li=document.createElement('li');li.textContent='Ainda não há pontuações. Sê o primeiro!';list.appendChild(li);}data.ranking.forEach(item=>{const li=document.createElement('li');li.textContent=item.nome+' ';const sp=document.createElement('span');sp.textContent=item.pontos+' pts';li.appendChild(sp);list.appendChild(li);});}catch(e){list.replaceChildren();const li=document.createElement('li');li.textContent='Ranking indisponível. Confirma a instalação da API.';list.appendChild(li);}}
              send.addEventListener('click',async()=>{const nome=name.value.trim();if(!/^[\p{L}\p{N} _.-]{2,20}$/u.test(nome)){msg.textContent='Escolhe um pseudónimo de 2 a 20 caracteres.';return;}send.disabled=true;try{const r=await fetch(api,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({nome,pontos:finalScore})});const data=await r.json();if(!r.ok||!data.ok)throw Error(data.error||'Não foi possível guardar');save.hidden=true;msg.textContent='Pontuação guardada! 🏆';await ranking();}catch(e){msg.textContent=e.message||'Erro ao guardar.';}finally{send.disabled=false;}});
              ranking();
            })();
            </script>
            </section>

            <!-- 2. EXCEDENTES DO MÊS E ACUMULADO           -->
            <!-- ========================================== -->
            <div class="card border rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-primary text-white text-center py-2">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-balance-scale me-2"></i> <br> Rotativo <span class="text-dark h3"> vs </span>  Normal
                    </h6>
                </div>
                <div class="card-body bg-light p-3">
                    <div class="row g-3 text-center">
                        <!-- Card Excedentes Mês -->
                        <div class="col-6">
                            <div class="p-3 border rounded bg-white h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-calendar-alt me-1"></i> Excedentes neste mês
                                    </small>
                                    <div class="d-flex align-items-center justify-content-center gap-1 my-3">
                                        <strong class="fs-2 <?= $excedentes_mes >= 0 ? 'text-success' : 'text-danger' ?>">
                                            <?= $excedentes_mes ?>
                                        </strong>
                                        <?php if ($excedentes_mes > 0): ?>
                                            <i class="fas fa-plus-circle text-success fs-5" title="Dias a mais"></i>
                                        <?php elseif ($excedentes_mes < 0): ?>
                                            <i class="fas fa-minus-circle text-danger fs-5" title="Dias a menos"></i>
                                        <?php else: ?>
                                            <i class="fas fa-check-circle text-primary fs-5" title="Sem excedentes"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span class="badge bg-success me-1">Normal: <?= $dias_normais_mes ?></span>
                                    <span class="badge bg-primary">Turnos: <?= $dias_turnos_mes ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Acumulado Ano -->
                        <div class="col-6">
                            <div class="p-3 border rounded bg-white h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <small class="text-muted d-block mb-1">
                                        <i class="fas fa-calendar-day me-1"></i> Acumulado em <?= $ano_atual ?>
                                    </small>
                                    <div class="d-flex align-items-center justify-content-center gap-1 my-3">
                                        <strong class="fs-2 <?= $excedentes_ano >= 0 ? 'text-success' : 'text-danger' ?>">
                                            <?= $excedentes_ano ?>
                                        </strong>
                                        <i class="fas fa-arrow-up text-primary fs-5" title="Desde 1 de janeiro"></i>
                                    </div>
                                </div>
                                <div class="mt-2 small text-muted">
                                    Desde 1 de janeiro
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 3. DROPDOWN: EXCEDENTES ANUAIS             -->
            <!-- ========================================== -->
            <div class="mb-5">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-chart-line text-primary"></i>
                        <h6 class="mb-0 fw-bold">Excedentes Anuais</h6>
                    </div>
                    <span class="badge bg-secondary">2000 - 2040</span>
                </div>
                
                <div class="dropdown w-100">
                    <button class="btn btn-outline-primary w-100 dropdown-toggle d-flex align-items-center justify-content-between" 
                            type="button" 
                            id="anoDropdown" 
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span>
                            <i class="fas fa-calendar-alt me-2"></i>
                            <span id="anoSelecionado"><?= $ano_atual ?></span>
                        </span>
                        <span class="badge <?= (($excedentes_anuais[$ano_atual] ?? 0) > 0) ? 'bg-warning text-dark' : ((($excedentes_anuais[$ano_atual] ?? 0) < 0) ? 'bg-danger text-white' : 'bg-success') ?>" id="excedenteAnoSelecionado">
                            <?= $excedentes_anuais[$ano_atual] ?? 0 ?> excedentes
                        </span>
                    </button>
                    
                    <ul class="dropdown-menu w-100 shadow" aria-labelledby="anoDropdown" style="max-height: 250px; overflow-y: auto;">
                        <?php foreach ($excedentes_anuais as $ano => $excedentes): ?>
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center py-2 <?= ($ano == $ano_atual) ? 'active' : '' ?>" 
                                   href="#" 
                                   data-ano="<?= $ano ?>" 
                                   data-excedentes="<?= $excedentes ?>">
                                    <span>
                                        <strong><?= $ano ?></strong>
                                        <?php if ($ano == date('Y')): ?>
                                            <span class="badge bg-info ms-1">Atual</span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="badge <?= $excedentes > 0 ? 'bg-warning text-dark' : ($excedentes < 0 ? 'bg-danger text-white' : 'bg-success') ?>">
                                        <?= $excedentes ?> excedente<?= $excedentes != 1 ? 's' : '' ?>
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
       

<!-- ========================================== -->
<!-- SCRIPT PARA O DROPDOWN       -->
<!-- ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dropdown script carregado!');
    
    // Elementos do dropdown
    const dropdownItems = document.querySelectorAll('.dropdown-item[data-ano]');
    const anoSelecionadoSpan = document.getElementById('anoSelecionado');
    const excedenteAnoSelecionadoSpan = document.getElementById('excedenteAnoSelecionado');
    const dropdownButton = document.querySelector('#anoDropdown');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    console.log('Itens do dropdown:', dropdownItems.length);
    
    // Função para fechar o dropdown
    function fecharDropdown() {
        if (dropdownMenu) {
            dropdownMenu.classList.remove('show');
            dropdownMenu.style.display = 'none';
        }
        if (dropdownButton) {
            dropdownButton.setAttribute('aria-expanded', 'false');
        }
    }
    
    // Função para abrir o dropdown
    function abrirDropdown() {
        if (dropdownMenu) {
            dropdownMenu.classList.add('show');
            dropdownMenu.style.display = 'block';
        }
        if (dropdownButton) {
            dropdownButton.setAttribute('aria-expanded', 'true');
        }
    }
    
    // Toggle do dropdown ao clicar no botão
    if (dropdownButton && dropdownMenu) {
        dropdownButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (dropdownMenu.classList.contains('show')) {
                fecharDropdown();
            } else {
                abrirDropdown();
            }
        });
        
        // Fechar ao clicar fora
        document.addEventListener('click', function(e) {
            if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                fecharDropdown();
            }
        });
        
        // Fechar ao clicar em ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharDropdown();
            }
        });
    }
    
    // Evento de clique nos itens do dropdown
    dropdownItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const ano = this.dataset.ano;
            const excedentes = parseInt(this.dataset.excedentes);
            
            console.log('Ano selecionado:', ano, 'Excedentes:', excedentes);
            
            // Atualizar o botão
            anoSelecionadoSpan.textContent = ano;
            excedenteAnoSelecionadoSpan.textContent = excedentes + ' excedentes';
            
            // Atualizar a cor do badge
            if (excedentes > 0) {
                excedenteAnoSelecionadoSpan.className = 'badge bg-warning text-dark ms-2';
            } else if (excedentes < 0) {
                excedenteAnoSelecionadoSpan.className = 'badge bg-danger text-white ms-2';
            } else {
                excedenteAnoSelecionadoSpan.className = 'badge bg-success ms-2';
            }
            
            // Atualizar a classe active
            dropdownItems.forEach(el => el.classList.remove('active'));
            this.classList.add('active');
            
            // Fechar o dropdown
            fecharDropdown();
        });
    });
    
    // Inicializar com o ano atual visível
    const anoAtual = '<?= $ano_atual ?>';
    const itemAtual = document.querySelector(`.dropdown-item[data-ano="${anoAtual}"]`);
    if (itemAtual) {
        itemAtual.classList.add('active');
    }
});
</script>

<!-- ========================================== -->
<!-- CSS PARA O DROPDOWN                        -->
<!-- ========================================== -->
<style>
.dropdown-menu {
    max-height: 300px;
    overflow-y: auto;
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    z-index: 1000;
    width: 100%;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    padding: 0.5rem 0;
}

.dropdown-menu.show {
    display: block !important;
}

.dropdown-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 1rem;
    color: #212529;
    text-decoration: none;
    cursor: pointer;
}

.dropdown-item:hover {
    background-color: #e9ecef;
}

.dropdown-item.active {
    background-color: #0d6efd;
    color: white;
}

.dropdown-item.active .badge {
    color: white !important;
}

.dropdown-item .badge {
    font-size: 0.75rem;
}

.progress {
    background-color: #e9ecef;
    border-radius: 2px;
}

.progress-bar {
    border-radius: 2px;
    transition: width 0.3s ease;
}
</style>




<!-- ///////////////////////////////////////////////////////////DICAS //////////////////////////////////////////////////////////// ?>
 <!-- ========================================== -->
<!-- CURIOSIDADES SOBRE TRABALHO POR TURNOS      -->
<!-- ========================================== -->
<div class="card shadow-sm border-0 mx-auto mb-4 cal-info-card cal-curiosities" style="max-width: 700px;">
    <div class="card-header bg-secondary text-white text-center">
        <h5 class="mb-0">
            <i class="fas fa-lightbulb me-2"></i>Curiosidades sobre o Trabalho por Turnos na Europa
        </h5>
    </div>
    <div class="card-body p-3">
        <div class="row g-3">
            
            <!-- Curiosidade 1 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">1</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇸🇪 Suécia - Noite Vale Ouro</h6>
                            <p class="small text-muted mb-0">
                                O trabalho noturno na Suécia pode ser compensado com um suplemento de até 
                                <span class="fw-bold text-warning">76%</span> do valor/hora normal. 
                                Um trabalhador que faça noite recebe quase o dobro!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 2 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">2</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇳🇱 Países Baixos - 90-90-100</h6>
                            <p class="small text-muted mb-0">
                                Esquema inovador: trabalhar <span class="fw-bold text-primary">90%</span> do tempo, 
                                receber <span class="fw-bold text-primary">90%</span> do salário, mas manter 
                                <span class="fw-bold text-success">100%</span> da pensão. 
                                Uma forma inteligente de prolongar a carreira!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 3 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">3</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇩🇪 Alemanha - Semana Mais Curta</h6>
                            <p class="small text-muted mb-0">
                                Muitos trabalhadores alemães em regime de turnos têm uma semana de trabalho de 
                                <span class="fw-bold text-primary">35 horas</span>, 
                                significativamente menos que as 40 horas habituais. 
                                Mais tempo para a família e descanso!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 4 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">4</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇳🇴 Noruega - Noites Mais Curtas</h6>
                            <p class="small text-muted mb-0">
                                Os turnos noturnos na Noruega têm entre 
                                <span class="fw-bold text-primary">30 a 33 horas</span> semanais, 
                                contra as 40 horas do horário normal. 
                                Uma proteção contra o desgaste do trabalho noturno.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 5 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">5</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇵🇹 Portugal - Feriado de 24h</h6>
                            <p class="small text-muted mb-0">
                                Em Portugal, um acórdão do Supremo Tribunal de Justiça estabeleceu que 
                                o dia de feriado para trabalhadores por turnos abrange 
                                <span class="fw-bold text-success">0h às 24h</span>, 
                                garantindo o descanso completo.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 6 -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100 bg-light">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-primary rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">6</span>
                        <div>
                            <h6 class="mb-1 fw-bold">🇪🇺 Europa - Subsídio de Férias</h6>
                            <p class="small text-muted mb-0">
                                Nos Países Baixos, é comum receber um subsídio de férias de 
                                <span class="fw-bold text-primary">8%</span> do salário anual, 
                                enquanto em Portugal o subsídio de férias é de 
                                <span class="fw-bold text-primary">100%</span> do salário mensal.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Curiosidade 7 -->
            <div class="col-12">
                <div class="p-3 border rounded bg-primary text-white">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-gem fa-2x me-3"></i>
                        <div>
                            <h6 class="mb-1 fw-bold">💡 Sabia que...?</h6>
                            <p class="small mb-0">
                                O trabalho por turnos é uma realidade para cerca de <strong>20%</strong> dos trabalhadores europeus. 
                                Os países nórdicos e da Europa Central são os que oferecem as melhores condições, 
                                com compensações financeiras generosas e esquemas inovadores que protegem a 
                                <strong>saúde</strong>, a <strong>vida familiar</strong> e a 
                                <strong>sustentabilidade da carreira</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

















<!-- ========================================== -->
<!-- CONSEQUÊNCIAS DO TRABALHO POR TURNOS       -->
<!-- ========================================== -->
<div class="card shadow-sm border-0 mx-auto mb-4" style="max-width: 700px;">
    <div class="card-header bg-danger text-white text-center">
        <h5 class="mb-0">
            <i class="fas fa-heartbeat me-2"></i>Saúde e Trabalho por Turnos: O que diz a Ciência
        </h5>
    </div>
    <div class="card-body p-3">
        
        <!-- Introdução -->
        <div class="alert alert-light border mb-3">
            <p class="mb-0 small">
                <i class="fas fa-info-circle text-info me-1"></i>
                O trabalho por turnos, especialmente noturno, interfere com o 
                <strong>ritmo circadiano</strong> - o "relógio biológico" que regula o sono, 
                a temperatura corporal e a produção de hormonas. Esta perturbação tem 
                consequências significativas para a saúde física e mental.
            </p>
        </div>
        
        <div class="row g-2">
            
            <!-- Consequência 1: Sono -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">1</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">😴 Distúrbios do Sono</h6>
                            <p class="small text-muted mb-0">
                                Os trabalhadores por turnos têm <strong>2 a 3 vezes mais</strong> 
                                probabilidade de sofrer de insónia e outros distúrbios do sono. 
                                O sono diurno é mais curto (cerca de <strong>5-6 horas</strong>) e menos reparador.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Consequência 2: Doenças Cardiovasculares -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">2</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">❤️ Doenças Cardiovasculares</h6>
                            <p class="small text-muted mb-0">
                                O risco de <strong>doenças cardíacas</strong> aumenta em 
                                <span class="fw-bold text-warning">40%</span> e o de 
                                <strong>AVC</strong> em <span class="fw-bold text-warning">30%</span> 
                                nos trabalhadores por turnos noturnos. A pressão arterial e os 
                                níveis de colesterol tendem a aumentar.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Consequência 3: Problemas Digestivos -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">3</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">🍽️ Problemas Digestivos</h6>
                            <p class="small text-muted mb-0">
                                A alteração dos horários das refeições provoca 
                                <strong>azia, gastrite, úlceras</strong> e síndrome do intestino irritável. 
                                A alimentação tende a ser menos saudável e mais rica em gorduras e açúcares.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Consequência 4: Saúde Mental -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">4</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">🧠 Saúde Mental</h6>
                            <p class="small text-muted mb-0">
                                A probabilidade de desenvolver <strong>depressão</strong> é 
                                <span class="fw-bold text-warning">42%</span> maior. 
                                A ansiedade, o isolamento social e a irritabilidade são 
                                sintomas comuns. O "jet lag social" afeta as relações pessoais.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Consequência 5: Risco de Cancro -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">5</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">⚠️ Risco de Cancro</h6>
                            <p class="small text-muted mb-0">
                                A Organização Mundial de Saúde (OMS) classifica o 
                                <strong>trabalho noturno</strong> como "provavelmente cancerígeno" 
                                (Grupo 2A). O risco de <strong>cancro da mama</strong> e 
                                <strong>cancro da próstata</strong> está aumentado.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Consequência 6: Metabolismo -->
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="d-flex align-items-start">
                        <span class="badge bg-danger rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;">6</span>
                        <div>
                            <h6 class="mb-1 fw-bold text-danger">⚖️ Problemas Metabólicos</h6>
                            <p class="small text-muted mb-0">
                                O risco de <strong>diabetes tipo 2</strong> aumenta em 
                                <span class="fw-bold text-warning">30%</span> e o de 
                                <strong>obesidade</strong> em <span class="fw-bold text-warning">25%</span>. 
                                A alteração do metabolismo da glucose e da leptina (hormona da saciedade) 
                                favorece o ganho de peso.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Fatores agravantes -->
        <div class="mt-3 p-3 bg-light rounded border">
            <h6 class="fw-bold mb-2"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Fatores que agravam os riscos:</h6>
            <div class="row g-2 small">
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">⏰</span> 
                    <span class="text-muted">Antiguidade no regime</span>
                </div>
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">🔄</span> 
                    <span class="text-muted">Frequência da rotação</span>
                </div>
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">🌙</span> 
                    <span class="text-muted">Número de noites por mês</span>
                </div>
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">👤</span> 
                    <span class="text-muted">Idade (mais risco > 50 anos)</span>
                </div>
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">💪</span> 
                    <span class="text-muted">Condição física pré-existente</span>
                </div>
                <div class="col-md-4">
                    <span class="badge bg-secondary me-1">🏠</span> 
                    <span class="text-muted">Ambiente doméstico (crianças, ruído)</span>
                </div>
            </div>
        </div>
        
        <!-- Mitigação / Recomendações -->
        <div class="mt-3 p-3 border rounded bg-success text-white">
            <div class="d-flex align-items-start">
                <i class="fas fa-check-circle fa-2x me-3"></i>
                <div>
                    <h6 class="mb-1 fw-bold">💡 Como minimizar os riscos:</h6>
                    <div class="row g-1 small">
                        <div class="col-md-6">
                            <i class="fas fa-moon me-1"></i> Garantir sono de qualidade (quarto escuro e silencioso)
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-utensils me-1"></i> Refeições leves e regulares, evitar cafeína antes de dormir
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-dumbbell me-1"></i> Praticar exercício físico regular (mas não antes de dormir)
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-users me-1"></i> Manter vida social ativa e comunicar com a família
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-stethoscope me-1"></i> Check-ups médicos regulares (pressão, colesterol, glicemia)
                        </div>
                        <div class="col-md-6">
                            <i class="fas fa-calendar-check me-1"></i> Respeitar os dias de folga para recuperação
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Nota final -->
        <div class="mt-2 text-center text-muted small">
            <i class="fas fa-info-circle me-1 text-info"></i>
            Fonte: Estudos da OMS, Agência Europeia para a Segurança e Saúde no Trabalho (EU-OSHA) e 
            Sociedade Europeia do Sono.
        </div>
        
    </div>
</div>
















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

<style>
:root { --cal-ink:#18243a; --cal-muted:#64748b; --cal-border:#e1e7f0; }
.calendar-modern { border:1px solid var(--cal-border); border-radius:20px; box-shadow:0 12px 32px rgba(20,35,60,.12); }
.calendar-header, .calendar-header.bg-gradient-primary { background:linear-gradient(120deg,#1b3765,#3c5f9a) !important; padding:18px 14px !important; }
.calendar-header h4 { font-size:clamp(1.08rem,3.6vw,1.5rem); line-height:1.35; letter-spacing:-.02em; }
.calendar-header .btn { border:1px solid rgba(255,255,255,.35); background:rgba(255,255,255,.14) !important; color:#fff !important; box-shadow:none !important; border-radius:12px !important; min-height:40px; display:inline-flex; align-items:center; justify-content:center; }
.calendar-header .btn:hover { background:rgba(255,255,255,.26) !important; transform:none; }
.calendar-header .badge { border-radius:8px; padding:.3em .55em; vertical-align:middle; }
.calendar-table { border-collapse:separate; border-spacing:2px; background:#fff; table-layout:fixed; }
.calendar-table thead th { border:0 !important; background:#f1f5fa !important; color:#475569; font-weight:750; padding:10px 2px !important; }
.calendar-table td.calendar-day { border:0 !important; border-radius:9px; height:58px; transition:filter .15s ease,box-shadow .15s ease; }
.calendar-table td.calendar-day:hover { transform:none; filter:brightness(.94); box-shadow:inset 0 0 0 2px rgba(20,35,60,.2); }
.calendar-table .day-number { font-size:.98rem; font-weight:800; }
.calendar-table td.day-folga { background:#d7f2e1 !important; color:#146c3a !important; }
.calendar-table td.day-manha { background:#fff0b7 !important; color:#7a4c00 !important; }
.calendar-table td.day-tarde { background:#dceaff !important; color:#174d9a !important; }
.calendar-table td.day-noite { background:#e5e7ee !important; color:#3c465a !important; }
.calendar-table td.day-current { background:#fce4e7 !important; color:#9f1239 !important; box-shadow:inset 0 0 0 2px #e11d48; }
.calendar-table td.calendar-empty { background:#f7f9fc !important; }
.calendar-table td.day-feriado[title*="Nacional"] { background:#ffe2e1 !important; color:#8d2626 !important; }
.calendar-table td.day-feriado[title*="Religioso"] { background:#e0edff !important; color:#234c91 !important; }
.calendar-table td.day-feriado[title*="Municipal"] { background:#d9f2df !important; color:#166534 !important; }
.calendar-table .feriado-icon { color:#d97706; }
.turno-card { border-radius:15px; border:1px solid #e1e7f0; box-shadow:0 3px 12px rgba(20,35,60,.06); padding:10px 4px; min-height:90px; }
.turno-card:hover { transform:translateY(-2px); border-color:#7896c2; box-shadow:0 6px 16px rgba(20,35,60,.12); }
.turno-card.selected { border:2px solid #244b83; box-shadow:0 0 0 3px rgba(36,75,131,.14); color:var(--cal-ink); }
.turno-card.selected.manha { background:#fff0b7; }
.turno-card.selected.tarde { background:#dceaff; }
.turno-card.selected.noite { background:#e5e7ee; }
.turno-card.selected.folga { background:#d7f2e1; }
.turno-card.selected .turno-icon { color:inherit; }
.turno-card .turno-label { color:#203453; font-size:1.75rem; line-height:1.15; }
.turno-card .status-badge { font-size:.62rem; border-radius:7px; padding:3px 6px; }
.turno-card.selected .status-badge { background:rgba(255,255,255,.7) !important; color:#203453 !important; border-color:rgba(32,52,83,.14) !important; }
.legend-item { border-radius:999px; font-size:.78rem; padding:7px 12px !important; margin:2px !important; }
.search-container { gap:8px; }
.date-field { border:1px solid var(--cal-border); border-radius:12px; background:#f8fafc; min-height:46px; padding:9px 12px; }
.date-field:focus-within { border-color:#4775b7; box-shadow:0 0 0 3px rgba(71,117,183,.13); }
.search-btn { border-radius:12px; background:#245aab; min-width:48px; }
.search-btn:hover { background:#1b467f; }
@media(max-width:576px) {
 .calendar-modern { border-radius:16px; }
 .calendar-header,.calendar-header.bg-gradient-primary { padding:12px 8px !important; }
 .calendar-header .btn { padding:8px 10px !important; min-width:40px; }
 .calendar-table { min-width:0; border-spacing:2px; }
 .calendar-table td.calendar-day { height:47px; padding:2px !important; border-radius:6px; }
 .calendar-table .day-number { font-size:.86rem; }
 .turno-card { min-height:82px; padding:9px 2px; }
 .turno-card .turno-label { font-size:1.45rem; }
 .turno-card .status-badge { font-size:.52rem; letter-spacing:0; }
 .legend-item { font-size:.72rem; padding:6px 9px !important; }
}
@media(prefers-reduced-motion:reduce) { .calendar-modern *, .turno-card { transition:none !important; } }
</style>


<style>
/* LE-04: contraste reforçado e apresentação das secções informativas */
.calendar-table td.day-folga { background:#27a65d !important; color:#fff !important; }
.calendar-table td.day-manha { background:#f5bf36 !important; color:#302000 !important; }
.calendar-table td.day-tarde { background:#277bd1 !important; color:#fff !important; }
.calendar-table td.day-noite { background:#596578 !important; color:#fff !important; }
.calendar-table td.day-current { background:#e64659 !important; color:#fff !important; box-shadow:inset 0 0 0 3px #ffd166 !important; }
.calendar-table td.day-feriado[title*="Nacional"] { background:#d9615b !important; color:#fff !important; }
.calendar-table td.day-feriado[title*="Religioso"] { background:#9a72c5 !important; color:#fff !important; }
.calendar-table td.day-feriado[title*="Municipal"] { background:#178e80 !important; color:#fff !important; }
.calendar-table td.day-feriado .feriado-icon { color:#fff !important; text-shadow:0 1px 3px rgba(0,0,0,.5); }
.calendar-table td.day-feriado .feriado-nome { color:inherit !important; font-weight:700; }
.calendar-table td.calendar-empty { background:#edf1f6 !important; }
.calendar-table .day-number { text-shadow:0 1px 1px rgba(0,0,0,.08); }
.turno-card.selected.manha { background:#f5bf36 !important; }
.turno-card.selected.tarde { background:#277bd1 !important; color:#fff !important; }
.turno-card.selected.noite { background:#596578 !important; color:#fff !important; }
.turno-card.selected.folga { background:#27a65d !important; color:#fff !important; }
.turno-card.selected.tarde .turno-label,.turno-card.selected.noite .turno-label,.turno-card.selected.folga .turno-label { color:#fff; }
.turno-card.selected.tarde .turno-icon,.turno-card.selected.noite .turno-icon,.turno-card.selected.folga .turno-icon { color:#fff; }
.turno-card.selected.manha .turno-icon { color:#503600; }
/* Conteúdo abaixo do calendário */
.cal-info-card { border:1px solid #dce5f0 !important; border-radius:18px !important; overflow:hidden; box-shadow:0 8px 24px rgba(20,40,70,.09) !important; }
.cal-info-card > .card-header { background:linear-gradient(115deg,#1d3d6a,#35649c) !important; padding:17px 18px !important; border:0; }
.cal-info-card > .card-header h5 { font-size:1.12rem; font-weight:800; line-height:1.5; letter-spacing:-.015em; }
.cal-info-card > .card-body { padding:20px !important; background:#fff; color:#24334a; }
.cal-info-card .card-body h6 { color:#1c365d; font-size:.98rem; line-height:1.4; }
.cal-info-card .card-body p { font-size:.91rem; line-height:1.7; color:#4c5d72 !important; }
.cal-info-card .card-body small,.cal-info-card .text-muted { color:#526277 !important; line-height:1.55; }
.cal-info-card .card-body .border.rounded,.cal-info-card .card-body .border.rounded-3 { border:1px solid #dce5f0 !important; border-radius:13px !important; box-shadow:0 2px 8px rgba(20,40,70,.035); }
.cal-info-card .card-body .bg-light { background:#f4f7fc !important; }
.cal-info-card .card-body .badge { font-weight:750; letter-spacing:.01em; }
.cal-info-card .card-header .badge { border-radius:9px; padding:6px 9px; }
.cal-info-card .card-body .dropdown-toggle { border-radius:11px; padding:10px 12px; font-weight:650; }
.cal-info-card .card-body .fs-2 { font-weight:850 !important; letter-spacing:-.035em; }
.cal-curiosities .card-body .row > div > .p-3 { background:#f7f9fd !important; border-radius:13px !important; }
.cal-curiosities .card-body .row > div > .p-3:hover { background:#edf3fb !important; }
@media(max-width:576px) {
 .cal-info-card { border-radius:14px !important; }
 .cal-info-card > .card-header { padding:13px 12px !important; }
 .cal-info-card > .card-header h5 { font-size:1rem; }
 .cal-info-card > .card-body { padding:13px !important; }
 .cal-info-card .card-body p { font-size:.87rem; line-height:1.6; }
 .cal-info-card .card-body .p-3 { padding:12px !important; }
}
</style>
