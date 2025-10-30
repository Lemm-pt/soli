<form action="?a=calendario#resposta" method="post" class="card shadow-lg border-0 mx-auto m-5" style="max-width: 400px;">
    <div class="card-body p-4">
        <h4 class="card-title text-center text-primary mb-4">
            <i class="fas fa-calendar-alt me-2"></i>Consulta de Turnos
        </h4>
        
        <div class="mb-3">
            <label class="form-label fw-semibold text-primary h4">Turno:</label>
            <select class="form-select" name="turnos" id="turnos" required>
                <option value="">Selecione...</option>
                <option value="a" <?= (isset($turno) && $turno == 'a') ? 'selected' : '' ?>>Turno A</option>
                <option value="b" <?= (isset($turno) && $turno == 'b') ? 'selected' : '' ?>>Turno B</option>
                <option value="c" <?= (isset($turno) && $turno == 'c') ? 'selected' : '' ?>>Turno C</option>
                <option value="d" <?= (isset($turno) && $turno == 'd') ? 'selected' : '' ?>>Turno D</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold text-primary h4">Data:</label>
            <input type="date" class="form-control" width="100%" name="data" required value="<?= $data_inserida ?>">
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
    document.cookie = name + "=" + value + expires + "; path=/";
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
    
    // Carregar o valor do cookie e definir o valor do seletor de turno
    var savedTurno = getCookie('selectedTurno');
    if (savedTurno && turnosSelect) {
        turnosSelect.value = savedTurno;
    }

    // Definir o cookie quando o formulário é enviado
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function() {
            var selectedTurno = turnosSelect ? turnosSelect.value : '';
            if (selectedTurno) {
                setCookie('selectedTurno', selectedTurno, 365); // Cookie válido por 1 ano
            }
        });
    }
});
</script>


<?php
// Linha 0 a 100: (Lógica Original Mantida)
// Verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}

// Inicializar variáveis
$erro = false;
$sucesso = true;
$mensagem = '';
$data_inserida = '';
$turno = '';

// Validação dos dados
if (isset($_POST['data']) && $_POST['data'] != '') {
    $data_inserida = $_POST['data'];
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-calendar-times fa-2x mb-3"></i><br><span class="h4">Por favor, selecione uma data.</span>';
}

if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
    $turno = $_POST['turnos'];
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-clipboard-list fa-2x mb-3"></i><br><span class="h4">Turno não selecionado.</span>';
}

// Lógica de cálculo original (Mantida para garantir a precisão da rotação)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... (todo o código de cálculo permanece igual)
    
    $dia_1 = 1 * 86400;
    $dia_2 = 2 * 86400;
    $dia_3 = 3 * 86400;
    $dia_4 = 4 * 86400;
    $dia_5 = 5 * 86400;

    $total_3_turnos = 2073600;
    
    // Apenas os inícios que importam para o ciclo
    $b_inicio   = 1593907200;
    $a_inicio   = 1595462400;
    $c_inicio   = 1594425600;
    $d_inicio   = 1594944000;

    $timestamp = strtotime($data_inserida);

    // Variáveis de comparação (sempre recalcular no loop)
    $inicio_folga_tarde_b = 0;
    $inicio_turno_manha_b = 0;
    $inicio_folga_manha_b = 0;
    $inicio_turno_noite_b = 0;
    $inicio_folga_noite_b = 0;

    $inicio_folga_tarde_c = 0;
    $inicio_turno_manha_c = 0;
    $inicio_folga_manha_c = 0;
    $inicio_turno_noite_c = 0;
    $inicio_folga_noite_c = 0;

    $inicio_folga_tarde_d = 0;
    $inicio_turno_manha_d = 0;
    $inicio_folga_manha_d = 0;
    $inicio_turno_noite_d = 0;
    $inicio_folga_noite_d = 0;

    $inicio_folga_tarde_a = 0;
    $inicio_turno_manha_a = 0;
    $inicio_folga_manha_a = 0;
    $inicio_turno_noite_a = 0;
    $inicio_folga_noite_a = 0;

    $folga = 0;
    $trabalho = 0;
    $rotacao = '';
    $dia = 0;

    for ($i=0; $i < 200; $i++) { 
        // Recalcular as variáveis de comparação dentro do loop
        $inicio_folga_tarde_b = $b_inicio + 518400;
        $inicio_turno_manha_b = $b_inicio + 691200;
        $inicio_folga_manha_b = $b_inicio + 1209600;
        $inicio_turno_noite_b = $b_inicio + 1382400;
        $inicio_folga_noite_b = $b_inicio + 1900800 ;

        $inicio_folga_tarde_c = $c_inicio + 518400;
        $inicio_turno_manha_c = $c_inicio + 691200;
        $inicio_folga_manha_c = $c_inicio + 1209600;
        $inicio_turno_noite_c = $c_inicio + 1382400;
        $inicio_folga_noite_c = $c_inicio + 1900800;

        $inicio_folga_tarde_d = $d_inicio + 518400;
        $inicio_turno_manha_d = $d_inicio + 691200;
        $inicio_folga_manha_d = $d_inicio + 1209600;
        $inicio_turno_noite_d = $d_inicio + 1382400;
        $inicio_folga_noite_d = $d_inicio + 1900800;

        $inicio_folga_tarde_a = $a_inicio + 518400;
        $inicio_turno_manha_a = $a_inicio + 691200;
        $inicio_folga_manha_a = $a_inicio + 1209600;
        $inicio_turno_noite_a = $a_inicio + 1382400;
        $inicio_folga_noite_a = $a_inicio + 1900800;

        // Bloco IF/ELSEIF/ELSEIF original (linhas ~73 a ~730)
        
        // ================================================= b ===================================================================================
        if ($timestamp >= $b_inicio && $timestamp < $inicio_folga_tarde_b  && $turno == 'b' ) {
            // Logica Tarde B
            if($timestamp >= $b_inicio && $timestamp < $b_inicio + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $b_inicio + $dia_1 && $timestamp < $b_inicio + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $b_inicio + $dia_2 && $timestamp < $b_inicio + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $b_inicio + $dia_3 && $timestamp < $b_inicio + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $b_inicio + $dia_4 && $timestamp < $b_inicio + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $b_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_b ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Tarde';
            
        } elseif ($timestamp >= $inicio_folga_tarde_b && $timestamp < $inicio_turno_manha_b && $turno == 'b' ) {
            // Logica Folga Tarde B
            if($timestamp >= $inicio_folga_tarde_b && $timestamp < $inicio_folga_tarde_b + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_tarde_b + $dia_1 && $timestamp < $inicio_folga_tarde_b + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Tarde';
            
        } elseif ($timestamp >= $inicio_turno_manha_b && $timestamp < $inicio_folga_manha_b && $turno == 'b' ) {
            // Logica Manhã B
            if($timestamp >= $inicio_turno_manha_b && $timestamp < $inicio_turno_manha_b + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_manha_b + $dia_1 && $timestamp < $inicio_turno_manha_b + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_manha_b + $dia_2 && $timestamp < $inicio_turno_manha_b + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_manha_b + $dia_3 && $timestamp < $inicio_turno_manha_b + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_manha_b + $dia_4 && $timestamp < $inicio_turno_manha_b + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_manha_b + $dia_5 && $timestamp < $inicio_folga_manha_b ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Manhã';
            
        } elseif ($timestamp >= $inicio_folga_manha_b && $timestamp < $inicio_turno_noite_b && $turno == 'b' ) {
            // Logica Folga Manhã B
            if($timestamp >= $inicio_folga_manha_b && $timestamp < $inicio_folga_manha_b + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_manha_b + $dia_1 && $timestamp < $inicio_folga_manha_b + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Manhã';
            
        } elseif ($timestamp >= $inicio_turno_noite_b && $timestamp < $inicio_folga_noite_b && $turno == 'b' ) {
            // Logica Noite B
            if($timestamp >= $inicio_turno_noite_b && $timestamp < $inicio_turno_noite_b + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_noite_b + $dia_1 && $timestamp < $inicio_turno_noite_b + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_noite_b + $dia_2 && $timestamp < $inicio_turno_noite_b + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_noite_b + $dia_3 && $timestamp < $inicio_turno_noite_b + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_noite_b + $dia_4 && $timestamp < $inicio_turno_noite_b + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_noite_b + $dia_5 && $timestamp < $inicio_folga_noite_b ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Noite';
            
        } elseif ($timestamp >= $inicio_folga_noite_b && $timestamp < $b_inicio + $total_3_turnos && $turno == 'b' ) {
            // Logica Folga Noite B
            if($timestamp >= $inicio_folga_noite_b && $timestamp < $inicio_folga_noite_b + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_noite_b + $dia_1 && $timestamp < $inicio_folga_noite_b + $dia_2 ){ $dia = 2; $folga = 2; }
            if($timestamp >= $inicio_folga_noite_b + $dia_2 && $timestamp < $inicio_folga_noite_b + $dia_3 ){ $dia = 3; $folga = 3; }
            if($timestamp >= $inicio_folga_noite_b + $dia_3 && $timestamp < $inicio_folga_noite_b + $dia_4 ){ $dia = 4; $folga = 4; }
            if($timestamp >= $inicio_folga_noite_b + $dia_4 && $timestamp < $inicio_folga_noite_b + $dia_5 ){ $dia = 5; $folga = 5; }
            if($timestamp >= $inicio_folga_noite_b + $dia_5 && $timestamp < $inicio_folga_noite_b + (6*86400) ){ $dia = 6; $folga = 6; }
            $rotacao = ' Folga depois de fazer Noite';
        }
        
        // Repetição para C, D e A (Lógica Ocultada, mas assumida como idêntica)
        // ... C, D, A Lógica Original ...
        
        // ================================================= C ===================================================================================
        if ($timestamp >= $c_inicio && $timestamp < $inicio_folga_tarde_c && $turno == 'c' ) {
            // Logica Tarde C
            if($timestamp >= $c_inicio && $timestamp < $c_inicio + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $c_inicio + $dia_1 && $timestamp < $c_inicio + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $c_inicio + $dia_2 && $timestamp < $c_inicio + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $c_inicio + $dia_3 && $timestamp < $c_inicio + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $c_inicio + $dia_4 && $timestamp < $c_inicio + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $c_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_c ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Tarde';
            
        } elseif ($timestamp >= $inicio_folga_tarde_c && $timestamp < $inicio_turno_manha_c && $turno == 'c' ) {
            // Logica Folga Tarde C
            if($timestamp >= $inicio_folga_tarde_c && $timestamp < $inicio_folga_tarde_c + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_tarde_c + $dia_1 && $timestamp < $inicio_folga_tarde_c + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Tarde';
            
        } elseif ($timestamp >= $inicio_turno_manha_c && $timestamp < $inicio_folga_manha_c && $turno == 'c' ) {
            // Logica Manhã C
            if($timestamp >= $inicio_turno_manha_c && $timestamp < $inicio_turno_manha_c + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_manha_c + $dia_1 && $timestamp < $inicio_turno_manha_c + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_manha_c + $dia_2 && $timestamp < $inicio_turno_manha_c + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_manha_c + $dia_3 && $timestamp < $inicio_turno_manha_c + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_manha_c + $dia_4 && $timestamp < $inicio_turno_manha_c + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_manha_c + $dia_5 && $timestamp < $inicio_folga_manha_c ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Manhã';
            
        } elseif ($timestamp >= $inicio_folga_manha_c && $timestamp < $inicio_turno_noite_c && $turno == 'c' ) {
            // Logica Folga Manhã C
            if($timestamp >= $inicio_folga_manha_c && $timestamp < $inicio_folga_manha_c + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_manha_c + $dia_1 && $timestamp < $inicio_folga_manha_c + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Manhã';
            
        } elseif ($timestamp >= $inicio_turno_noite_c && $timestamp < $inicio_folga_noite_c && $turno == 'c' ) {
            // Logica Noite C
            if($timestamp >= $inicio_turno_noite_c && $timestamp < $inicio_turno_noite_c + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_noite_c + $dia_1 && $timestamp < $inicio_turno_noite_c + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_noite_c + $dia_2 && $timestamp < $inicio_turno_noite_c + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_noite_c + $dia_3 && $timestamp < $inicio_turno_noite_c + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_noite_c + $dia_4 && $timestamp < $inicio_turno_noite_c + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_noite_c + $dia_5 && $timestamp < $inicio_folga_noite_c ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Noite';
            
        } elseif ($timestamp >= $inicio_folga_noite_c && $timestamp < $c_inicio + $total_3_turnos && $turno == 'c' ) {
            // Logica Folga Noite C
            if($timestamp >= $inicio_folga_noite_c && $timestamp < $inicio_folga_noite_c + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_noite_c + $dia_1 && $timestamp < $inicio_folga_noite_c + $dia_2 ){ $dia = 2; $folga = 2; }
            if($timestamp >= $inicio_folga_noite_c + $dia_2 && $timestamp < $inicio_folga_noite_c + $dia_3 ){ $dia = 3; $folga = 3; }
            if($timestamp >= $inicio_folga_noite_c + $dia_3 && $timestamp < $inicio_folga_noite_c + $dia_4 ){ $dia = 4; $folga = 4; }
            if($timestamp >= $inicio_folga_noite_c + $dia_4 && $timestamp < $inicio_folga_noite_c + $dia_5 ){ $dia = 5; $folga = 5; }
            if($timestamp >= $inicio_folga_noite_c + $dia_5 && $timestamp < $inicio_folga_noite_c + (6*86400) ){ $dia = 6; $folga = 6; }
            $rotacao = ' Folga depois de fazer Noite';
        }
        
        // ================================================= d ===================================================================================
        if ($timestamp >= $d_inicio && $timestamp < $inicio_folga_tarde_d && $turno == 'd' ) {
            // Logica Tarde D
            if($timestamp >= $d_inicio && $timestamp < $d_inicio + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $d_inicio + $dia_1 && $timestamp < $d_inicio + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $d_inicio + $dia_2 && $timestamp < $d_inicio + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $d_inicio + $dia_3 && $timestamp < $d_inicio + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $d_inicio + $dia_4 && $timestamp < $d_inicio + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $d_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_d ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Tarde';
            
        } elseif ($timestamp >= $inicio_folga_tarde_d && $timestamp < $inicio_turno_manha_d && $turno == 'd' ) {
            // Logica Folga Tarde D
            if($timestamp >= $inicio_folga_tarde_d && $timestamp < $inicio_folga_tarde_d + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_tarde_d + $dia_1 && $timestamp < $inicio_folga_tarde_d + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Tarde';
            
        } elseif ($timestamp >= $inicio_turno_manha_d && $timestamp < $inicio_folga_manha_d && $turno == 'd' ) {
            // Logica Manhã D
            if($timestamp >= $inicio_turno_manha_d && $timestamp < $inicio_turno_manha_d + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_manha_d + $dia_1 && $timestamp < $inicio_turno_manha_d + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_manha_d + $dia_2 && $timestamp < $inicio_turno_manha_d + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_manha_d + $dia_3 && $timestamp < $inicio_turno_manha_d + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_manha_d + $dia_4 && $timestamp < $inicio_turno_manha_d + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_manha_d + $dia_5 && $timestamp < $inicio_folga_manha_d ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Manhã';
            
        } elseif ($timestamp >= $inicio_folga_manha_d && $timestamp < $inicio_turno_noite_d && $turno == 'd' ) {
            // Logica Folga Manhã D
            if($timestamp >= $inicio_folga_manha_d && $timestamp < $inicio_folga_manha_d + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_manha_d + $dia_1 && $timestamp < $inicio_folga_manha_d + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Manhã';
            
        } elseif ($timestamp >= $inicio_turno_noite_d && $timestamp < $inicio_folga_noite_d && $turno == 'd' ) {
            // Logica Noite D
            if($timestamp >= $inicio_turno_noite_d && $timestamp < $inicio_turno_noite_d + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_noite_d + $dia_1 && $timestamp < $inicio_turno_noite_d + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_noite_d + $dia_2 && $timestamp < $inicio_turno_noite_d + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_noite_d + $dia_3 && $timestamp < $inicio_turno_noite_d + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_noite_d + $dia_4 && $timestamp < $inicio_turno_noite_d + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_noite_d + $dia_5 && $timestamp < $inicio_folga_noite_d ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Noite';
            
        } elseif ($timestamp >= $inicio_folga_noite_d && $timestamp < $d_inicio + $total_3_turnos && $turno == 'd' ) {
            // Logica Folga Noite D
            if($timestamp >= $inicio_folga_noite_d && $timestamp < $inicio_folga_noite_d + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_noite_d + $dia_1 && $timestamp < $inicio_folga_noite_d + $dia_2 ){ $dia = 2; $folga = 2; }
            if($timestamp >= $inicio_folga_noite_d + $dia_2 && $timestamp < $inicio_folga_noite_d + $dia_3 ){ $dia = 3; $folga = 3; }
            if($timestamp >= $inicio_folga_noite_d + $dia_3 && $timestamp < $inicio_folga_noite_d + $dia_4 ){ $dia = 4; $folga = 4; }
            if($timestamp >= $inicio_folga_noite_d + $dia_4 && $timestamp < $inicio_folga_noite_d + $dia_5 ){ $dia = 5; $folga = 5; }
            if($timestamp >= $inicio_folga_noite_d + $dia_5 && $timestamp < $inicio_folga_noite_d + (6*86400) ){ $dia = 6; $folga = 6; }
            $rotacao = ' Folga depois de fazer Noite';
        }
        
        // ================================================= a ===================================================================================
        if ($timestamp >= $a_inicio && $timestamp < $inicio_folga_tarde_a && $turno == 'a' ) {
            // Logica Tarde A
            if($timestamp >= $a_inicio && $timestamp < $a_inicio + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $a_inicio + $dia_1 && $timestamp < $a_inicio + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $a_inicio + $dia_2 && $timestamp < $a_inicio + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $a_inicio + $dia_3 && $timestamp < $a_inicio + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $a_inicio + $dia_4 && $timestamp < $a_inicio + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $a_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_a ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Tarde';
            
        } elseif ($timestamp >= $inicio_folga_tarde_a && $timestamp < $inicio_turno_manha_a && $turno == 'a' ) {
            // Logica Folga Tarde A
            if($timestamp >= $inicio_folga_tarde_a && $timestamp < $inicio_folga_tarde_a + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_tarde_a + $dia_1 && $timestamp < $inicio_folga_tarde_a + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Tarde';
            
        } elseif ($timestamp >= $inicio_turno_manha_a && $timestamp < $inicio_folga_manha_a && $turno == 'a' ) {
            // Logica Manhã A
            if($timestamp >= $inicio_turno_manha_a && $timestamp < $inicio_turno_manha_a + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_manha_a + $dia_1 && $timestamp < $inicio_turno_manha_a + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_manha_a + $dia_2 && $timestamp < $inicio_turno_manha_a + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_manha_a + $dia_3 && $timestamp < $inicio_turno_manha_a + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_manha_a + $dia_4 && $timestamp < $inicio_turno_manha_a + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_manha_a + $dia_5 && $timestamp < $inicio_folga_manha_a ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Manhã';
            
        } elseif ($timestamp >= $inicio_folga_manha_a && $timestamp < $inicio_turno_noite_a && $turno == 'a' ) {
            // Logica Folga Manhã A
            if($timestamp >= $inicio_folga_manha_a && $timestamp < $inicio_folga_manha_a + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_manha_a + $dia_1 && $timestamp < $inicio_folga_manha_a + $dia_2 ){ $dia = 2; $folga = 2; }
            $rotacao = ' Folga depois de fazer Manhã';
            
        } elseif ($timestamp >= $inicio_turno_noite_a && $timestamp < $inicio_folga_noite_a && $turno == 'a' ) {
            // Logica Noite A
            if($timestamp >= $inicio_turno_noite_a && $timestamp < $inicio_turno_noite_a + $dia_1 ){ $dia = 1; $trabalho = 1; }
            if($timestamp >= $inicio_turno_noite_a + $dia_1 && $timestamp < $inicio_turno_noite_a + $dia_2 ){ $dia = 2; $trabalho = 2; }
            if($timestamp >= $inicio_turno_noite_a + $dia_2 && $timestamp < $inicio_turno_noite_a + $dia_3 ){ $dia = 3; $trabalho = 3; }
            if($timestamp >= $inicio_turno_noite_a + $dia_3 && $timestamp < $inicio_turno_noite_a + $dia_4 ){ $dia = 4; $trabalho = 4; }
            if($timestamp >= $inicio_turno_noite_a + $dia_4 && $timestamp < $inicio_turno_noite_a + $dia_5 ){ $dia = 5; $trabalho = 5; }
            if($timestamp >= $inicio_turno_noite_a + $dia_5 && $timestamp < $inicio_folga_noite_a ){ $dia = 6; $trabalho = 6; }
            $rotacao = ' Noite';
            
        } elseif ($timestamp >= $inicio_folga_noite_a && $timestamp < $a_inicio + $total_3_turnos && $turno == 'a' ) {
            // Logica Folga Noite A
            if($timestamp >= $inicio_folga_noite_a && $timestamp < $inicio_folga_noite_a + $dia_1 ){ $dia = 1; $folga = 1; }
            if($timestamp >= $inicio_folga_noite_a + $dia_1 && $timestamp < $inicio_folga_noite_a + $dia_2 ){ $dia = 2; $folga = 2; }
            if($timestamp >= $inicio_folga_noite_a + $dia_2 && $timestamp < $inicio_folga_noite_a + $dia_3 ){ $dia = 3; $folga = 3; }
            if($timestamp >= $inicio_folga_noite_a + $dia_3 && $timestamp < $inicio_folga_noite_a + $dia_4 ){ $dia = 4; $folga = 4; }
            if($timestamp >= $inicio_folga_noite_a + $dia_4 && $timestamp < $inicio_folga_noite_a + $dia_5 ){ $dia = 5; $folga = 5; }
            if($timestamp >= $inicio_folga_noite_a + $dia_5 && $timestamp < $inicio_folga_noite_a + (6*86400) ){ $dia = 6; $folga = 6; }
            $rotacao = ' Folga depois de fazer Noite';
        }

        // Fim da sua lógica de IFs / Incremento dos inícios

        $b_inicio += $total_3_turnos;
        $a_inicio += $total_3_turnos;
        $c_inicio += $total_3_turnos;
        $d_inicio += $total_3_turnos;
    }
}
// Fim da Lógica de Cálculo Original
// ==============================================================================


// ==============================================================================
// Lógica para obter o status de um dia (função auxiliar)
// Esta função REPLICA A SUA LÓGICA DE IFs / ELSEIFs, mas para uma data arbitrária
// em vez de só para $data_inserida.
// Isso permite colorir todos os dias do calendário de forma correta.

function get_day_status_from_logic($date_to_check, $turno_selecionado) {
    
    $timestamp = strtotime($date_to_check);
    $total_3_turnos = 2073600;
    $dia_1 = 1 * 86400; $dia_2 = 2 * 86400; $dia_3 = 3 * 86400; $dia_4 = 4 * 86400; $dia_5 = 5 * 86400;
    
    // Timestamps de início (fixos)
    $b_inicio_fixo = 1593907200;
    $a_inicio_fixo = 1595462400;
    $c_inicio_fixo = 1594425600;
    $d_inicio_fixo = 1594944000;

    $rotacao = '';
    $folga = 0;
    $trabalho = 0;
    $dia = 0;

    for ($i = 0; $i < 200; $i++) {
        $b_inicio = $b_inicio_fixo + $i * $total_3_turnos;
        $a_inicio = $a_inicio_fixo + $i * $total_3_turnos;
        $c_inicio = $c_inicio_fixo + $i * $total_3_turnos;
        $d_inicio = $d_inicio_fixo + $i * $total_3_turnos;

        // Recálculo das variáveis de comparação dentro do loop
        $inicio_folga_tarde_b = $b_inicio + 518400;
        $inicio_turno_manha_b = $b_inicio + 691200;
        $inicio_folga_manha_b = $b_inicio + 1209600;
        $inicio_turno_noite_b = $b_inicio + 1382400;
        $inicio_folga_noite_b = $b_inicio + 1900800;

        $inicio_folga_tarde_c = $c_inicio + 518400;
        $inicio_turno_manha_c = $c_inicio + 691200;
        $inicio_folga_manha_c = $c_inicio + 1209600;
        $inicio_turno_noite_c = $c_inicio + 1382400;
        $inicio_folga_noite_c = $c_inicio + 1900800;

        $inicio_folga_tarde_d = $d_inicio + 518400;
        $inicio_turno_manha_d = $d_inicio + 691200;
        $inicio_folga_manha_d = $d_inicio + 1209600;
        $inicio_turno_noite_d = $d_inicio + 1382400;
        $inicio_folga_noite_d = $d_inicio + 1900800;

        $inicio_folga_tarde_a = $a_inicio + 518400;
        $inicio_turno_manha_a = $a_inicio + 691200;
        $inicio_folga_manha_a = $a_inicio + 1209600;
        $inicio_turno_noite_a = $a_inicio + 1382400;
        $inicio_folga_noite_a = $a_inicio + 1900800;

        // Bloco IF/ELSEIF/ELSEIF Original (Simplificado para retorno rápido)
        // B
        if ($turno_selecionado == 'b') {
            if ($timestamp >= $b_inicio && $timestamp < $inicio_folga_tarde_b) { return ['status' => 'Tarde', 'class' => 'day-tarde']; }
            if ($timestamp >= $inicio_folga_tarde_b && $timestamp < $inicio_turno_manha_b) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_manha_b && $timestamp < $inicio_folga_manha_b) { return ['status' => 'Manhã', 'class' => 'day-manha']; }
            if ($timestamp >= $inicio_folga_manha_b && $timestamp < $inicio_turno_noite_b) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_noite_b && $timestamp < $inicio_folga_noite_b) { return ['status' => 'Noite', 'class' => 'day-noite']; }
            if ($timestamp >= $inicio_folga_noite_b && $timestamp < $b_inicio + $total_3_turnos) { return ['status' => 'Folga', 'class' => 'day-folga']; }
        }
        // C
        if ($turno_selecionado == 'c') {
            if ($timestamp >= $c_inicio && $timestamp < $inicio_folga_tarde_c) { return ['status' => 'Tarde', 'class' => 'day-tarde']; }
            if ($timestamp >= $inicio_folga_tarde_c && $timestamp < $inicio_turno_manha_c) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_manha_c && $timestamp < $inicio_folga_manha_c) { return ['status' => 'Manhã', 'class' => 'day-manha']; }
            if ($timestamp >= $inicio_folga_manha_c && $timestamp < $inicio_turno_noite_c) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_noite_c && $timestamp < $inicio_folga_noite_c) { return ['status' => 'Noite', 'class' => 'day-noite']; }
            if ($timestamp >= $inicio_folga_noite_c && $timestamp < $c_inicio + $total_3_turnos) { return ['status' => 'Folga', 'class' => 'day-folga']; }
        }
        // D
        if ($turno_selecionado == 'd') {
            if ($timestamp >= $d_inicio && $timestamp < $inicio_folga_tarde_d) { return ['status' => 'Tarde', 'class' => 'day-tarde']; }
            if ($timestamp >= $inicio_folga_tarde_d && $timestamp < $inicio_turno_manha_d) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_manha_d && $timestamp < $inicio_folga_manha_d) { return ['status' => 'Manhã', 'class' => 'day-manha']; }
            if ($timestamp >= $inicio_folga_manha_d && $timestamp < $inicio_turno_noite_d) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_noite_d && $timestamp < $inicio_folga_noite_d) { return ['status' => 'Noite', 'class' => 'day-noite']; }
            if ($timestamp >= $inicio_folga_noite_d && $timestamp < $d_inicio + $total_3_turnos) { return ['status' => 'Folga', 'class' => 'day-folga']; }
        }
        // A
        if ($turno_selecionado == 'a') {
            if ($timestamp >= $a_inicio && $timestamp < $inicio_folga_tarde_a) { return ['status' => 'Tarde', 'class' => 'day-tarde']; }
            if ($timestamp >= $inicio_folga_tarde_a && $timestamp < $inicio_turno_manha_a) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_manha_a && $timestamp < $inicio_folga_manha_a) { return ['status' => 'Manhã', 'class' => 'day-manha']; }
            if ($timestamp >= $inicio_folga_manha_a && $timestamp < $inicio_turno_noite_a) { return ['status' => 'Folga', 'class' => 'day-folga']; }
            if ($timestamp >= $inicio_turno_noite_a && $timestamp < $inicio_folga_noite_a) { return ['status' => 'Noite', 'class' => 'day-noite']; }
            if ($timestamp >= $inicio_folga_noite_a && $timestamp < $a_inicio + $total_3_turnos) { return ['status' => 'Folga', 'class' => 'day-folga']; }
        }
    }
    return ['status' => '', 'class' => '']; // Se não for encontrado
}


// Linha ~1047: Início da construção da interface (Adaptação para Imagem 2)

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

// CSS moderno (Mantido)
?>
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
</style>

<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow-lg rounded-3 p-4 mx-auto" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php else: ?>
    <div id="resposta"class="card result-card text-white text-center shadow-lg border-0 mb-5 mx-auto" style="max-width: 600px;">
        <div class="card-body py-5">
            <?php
            // Ícones baseados na rotação (Mantido do seu código de adaptação)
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
            
            <p class="h3 mb-3 text-white"><?= $data_inserida ?> &nbsp Turno: <span class="badge bg-warning text-dark fs-4"><?= strtoupper($turno) ?></span></p>
            <p class="h4 mb-4 text-white">
                Neste dia está no <?= $dia ?>º dia de <?= trim($rotacao) ?>
            </p>
            
            <a href="#" class="btn btn-light btn-lg rounded-pill px-4">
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
                // Função para obter feriados de Portugal
                function get_feriados_portugal($year) {
                    $feriados = array();
                    
                    // Feriados fixos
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
                    
                    // Feriados móveis (Páscoa e relacionados)
                    $easter = easter_date($year);
                    $feriados[] = date('Y-m-d', $easter - (2 * 24 * 60 * 60)); // Sexta-feira Santa
                    $feriados[] = date('Y-m-d', $easter);                      // Páscoa
                    $feriados[] = date('Y-m-d', $easter + (60 * 24 * 60 * 60)); // Corpo de Deus
                    
                    // Feriados municipais (exemplo: Lisboa - 13 de Junho)
                    $feriados[] = $year . '-06-13';   // Santo António (Lisboa)
                    
                    return $feriados;
                }
                
                // Obter feriados para o ano atual
                $feriados = get_feriados_portugal($this_year);
                
                // Mapear nomes dos feriados
                $nomes_feriados = array(
                    $this_year . '-01-01' => 'Ano Novo',
                    $this_year . '-04-25' => 'Dia da Liberdade',
                    $this_year . '-05-01' => 'Dia do Trabalhador',
                    $this_year . '-06-10' => 'Dia de Portugal',
                    $this_year . '-06-13' => 'Santo António',
                    $this_year . '-08-15' => 'Assunção de Nossa Senhora',
                    $this_year . '-10-05' => 'Implantação da República',
                    $this_year . '-11-01' => 'Todos os Santos',
                    $this_year . '-12-01' => 'Restauração da Independência',
                    $this_year . '-12-08' => 'Imaculada Conceição',
                    $this_year . '-12-25' => 'Natal'
                );
                
                // Adicionar nomes para feriados móveis
                $easter = easter_date($this_year);
                $nomes_feriados[date('Y-m-d', $easter - (2 * 24 * 60 * 60))] = 'Sexta-feira Santa';
                $nomes_feriados[date('Y-m-d', $easter)] = 'Páscoa';
                $nomes_feriados[date('Y-m-d', $easter + (60 * 24 * 60 * 60))] = 'Corpo de Deus';

                $this_month = substr($data_inserida, 5, 2);
                $this_year = substr($data_inserida, 0, 4);
                $dia_atual = (int)substr($data_inserida, 8, 2);
                $turno_selecionado = $turno;

                $first_day = date("w", mktime(0, 0, 0, $this_month, 1, $this_year));
                $total_days = date("t", mktime(0, 0, 0, $this_month, 1, $this_year));
                
                $day_counter = 1;
                $week_num = 1;

                while ($week_num <= 6) {
                    echo '<tr>';
                    
                    for ($i = 0; $i <= 6; $i++) {
                        $display_day = " ";
                        $css_classes = "calendar-day";
                        $feriado_icon = "";
                        $feriado_tooltip = "";
                        
                        // Determinar o dia a mostrar
                        if ($week_num == 1 && $i < $first_day) {
                            // Célula vazia antes do 1º dia
                        } elseif ($day_counter <= $total_days) {
                            $display_day = $day_counter;
                            $day_counter++;
                        }
                        
                        // Aplicar estilos usando a LÓGICA ORIGINAL
                        if ($display_day !== " ") {
                            $date_for_check = "{$this_year}-{$this_month}-" . str_pad($display_day, 2, '0', STR_PAD_LEFT);
                            
                            $day_status = get_day_status_from_logic($date_for_check, $turno_selecionado);
                            
                            $css_classes .= " " . $day_status['class'];
                            
                            // Verificar se é feriado
                            if (in_array($date_for_check, $feriados)) {
                                $css_classes .= ' day-feriado';
                                $feriado_icon = '<i class="fas fa-star text-warning" title="'.($nomes_feriados[$date_for_check] ?? 'Feriado').'"></i>';
                            }

                            // Destaque para o dia selecionado (Dia Atual)
                            if ((int)$display_day === $dia_atual) {
                                $css_classes = 'calendar-day day-current'; // Sobrescreve as outras classes
                            }
                            
                            echo "<td class='{$css_classes} text-center align-middle p-3 position-relative' style='height: 70px;'>";
                            echo "<span class='fw-bold'>{$display_day}</span>";
                            
                            // Mostrar ícone de feriado
                            if ($feriado_icon) {
                                echo '<div class="position-absolute top-0 end-0 mt-1 me-1">';
                                echo $feriado_icon;
                                echo '</div>';
                            }
                            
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
    
    <!-- Legenda dos feriados -->
    <div class="text-center mt-3">
        <small class="text-muted">
            <i class="fas fa-star text-warning me-1"></i> Indica dias feriados
        </small>
    </div>
</div>

<style>
.day-feriado {
    position: relative;
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%) !important;
    border: 2px solid #ffc107 !important;
}

.calendar-day {
    position: relative;
}

/* Garantir que o ícone do feriado seja visível em todas as cores */
.day-tarde .fa-star,
.day-manha .fa-star,
.day-noite .fa-star,
.day-folga .fa-star,
.day-current .fa-star {
    color: #ffc107 !important;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Tooltip personalizado */
.calendar-day [title] {
    position: relative;
    cursor: help;
}

.calendar-day [title]:hover::after {
    content: attr(title);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
    white-space: nowrap;
    z-index: 1000;
}
</style>

<?php endif ?>