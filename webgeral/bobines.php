<?php

// =====================================================================================
// 1. INÍCIO DA ESTRUTURA E VERIFICAÇÃO DE SESSÃO
// Para que o código funcione de forma isolada, esta verificação deve ser revista
// ou removida se não estiver num ambiente com sessões definidas.
// A linha original era: if (!isset($_SESSION['a'])) { exit(); }
// Para fins de demonstração, vou mantê-la como comentário, mas se estiver a usar
// o ficheiro isoladamente, poderá precisar de a remover ou definir a sessão.
// =====================================================================================
// if (!isset($_SESSION['a'])) { exit(); } 
// $link_voltar = '?a=inicio'; // Assumindo este é o link de voltar do ambiente original

// 2. TABELA DE PESQUISA CENTRALIZADA (Dados da Bobine)
// Estrutura: [Diametro] => [Bobine] => [Perimetro Mínimo (inclusive)] => Metros
// Esta estrutura substitui todos os 'if/else' e 'switch' complexos do código original.
$tabela_bobines = [

    // ======================================== 0.64 ========================================
    '0.64' => [
        'flynca'  => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
        'brondel' => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
        'verdes'  => [
            'vazio'  => 51.5,
            'maximo' => 69.0,
            52.5 => 550, 53.0 => 750, 54.0 => 1000, 55.0 => 1500,
            56.0 => 2000, 57.0 => 2500, 58.0 => 3000, 59.0 => 3400,
            60.0 => 3900, 61.0 => 4600, 62.0 => 5000, 63.0 => 5500,
            64.0 => 6000, 65.0 => 6800, 66.0 => 7000, 67.0 => 7200,
            68.0 => 7500,
        ],
        'redondas' => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
        'finas'    => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
        'estrela'  => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
    ],

    // ======================================== 0.80 ========================================
    '0.80' => [
        'flynca'  => ['mensagem' => 'Ainda não existem dados com este diâmetro.'],
        'brondel' => [
            'vazio'  => 57.0,
            'maximo' => 106.0,
            59.0 => 550, 59.5 => 750, 60.0 => 900, 60.5 => 1000, 61.0 => 1200, 61.5 => 1350,
            62.0 => 1500, 62.5 => 1800, 64.0 => 2000, 64.5 => 2200, 65.0 => 2300, 65.5 => 2500,
            66.0 => 2800, 67.0 => 3000, 68.0 => 3400, 69.0 => 3500, 70.0 => 3800, 72.0 => 4200,
            74.0 => 4600, 76.0 => 4900, 78.0 => 5200, 80.0 => 5500, 82.0 => 6000, 84.0 => 6200,
            86.0 => 7200, 88.0 => 8200, 92.0 => 9500, 94.0 => 11000, 96.0 => 12000,
            98.0 => 13000, 100.0 => 14000, 102.0 => 15200, 105.0 => 16800,
        ],
        'verdes' => [
            'vazio'  => 51.5,
            'maximo' => 78.0,
            52.5 => 550, 53.0 => 750, 54.0 => 1000, 55.0 => 1200, 56.0 => 1300, 57.0 => 1600,
            58.0 => 1800, 59.0 => 2200, 60.0 => 2500, 61.0 => 3000, 62.0 => 3300, 63.0 => 3600,
            64.0 => 3900, 65.0 => 4100, 66.0 => 4400, 67.0 => 4800, 68.0 => 5300, 69.0 => 6000,
            70.0 => 6400, 71.0 => 6600, 72.0 => 6800, 73.0 => 7000, 74.0 => 7200, 75.0 => 7400,
            76.0 => 7700, 77.0 => 8000,
        ],
        'redondas' => [
            'vazio'  => 49.0,
            'maximo' => 72.0,
            51.5 => 500, 52.5 => 800, 53.0 => 1400, 54.0 => 1800, 55.0 => 2000, 56.0 => 2300,
            57.0 => 2400, 58.0 => 2700, 59.0 => 3000, 60.0 => 3300, 61.0 => 3700, 62.0 => 4000,
            63.0 => 4300, 64.0 => 4700, 65.0 => 5000, 66.0 => 5300, 67.0 => 5600, 68.0 => 6000,
            69.0 => 6400, 70.0 => 6800, 71.0 => 7200,
        ],
        'finas' => [
            'vazio'  => 49.0,
            'maximo' => 72.0,
            51.5 => 1000, 52.5 => 1200, 53.0 => 1400, 54.0 => 1600, 55.0 => 1900, 56.0 => 2200,
            57.0 => 2500, 58.0 => 2800, 59.0 => 3000, 60.0 => 3300, 61.0 => 3700, 62.0 => 4100,
            63.0 => 4600, 64.0 => 4800, 65.0 => 5000, 66.0 => 5300, 67.0 => 5600, 68.0 => 6000,
            69.0 => 6400, 70.0 => 6800, 71.0 => 7200,
        ],
        'estrela' => [
            'vazio'  => 62.0,
            'maximo' => 85.0,
            64.0 => 500, 65.5 => 800, 66.0 => 1100, 67.0 => 1600, 68.0 => 1800, 69.0 => 2100,
            70.0 => 2300, 71.0 => 2400, 72.0 => 2900, 73.0 => 3400, 74.0 => 3700, 75.0 => 4000,
            76.0 => 4300, 77.0 => 4600, 78.0 => 4900, 79.0 => 5400, 80.0 => 5900, 81.0 => 6400,
            82.0 => 6900, 83.0 => 7400, 84.0 => 8000,
        ],
    ],

    // ======================================== 1.13 ========================================
    '1.13' => [
        'flynca' => [
            'vazio'  => 79.5,
            'maximo' => 95.0,
            79.5 => 300, 81.0 => 750, 82.0 => 900, 82.5 => 1100, 83.0 => 1200, 83.5 => 1400,
            84.0 => 1600, 85.0 => 1900, 85.5 => 2100, 86.0 => 2400, 87.0 => 2800, 88.0 => 3100,
            89.0 => 3600, 90.0 => 4100, 91.0 => 4500, 92.0 => 5100, 93.0 => 5700, 94.0 => 6300,
        ],
        'brondel' => [
            'vazio'  => 57.0,
            'maximo' => 74.0,
            60.0 => 100, 60.5 => 300, 61.0 => 400, 61.5 => 450, 62.0 => 600, 62.5 => 800,
            64.0 => 1000, 64.5 => 1050, 65.0 => 1100, 65.5 => 1200, 66.0 => 1300, 67.0 => 1500,
            68.0 => 1650, 69.0 => 1800, 70.0 => 2100, 72.0 => 2500,
        ],
        'verdes' => [
            'vazio'  => 51.5,
            'maximo' => 87.5, // 86.0 no original, ajustado para 87.5 para incluir o último ponto
            52.5 => 200, 53.0 => 400, 54.0 => 500, 55.0 => 600, 56.0 => 700, 57.0 => 800,
            58.0 => 1100, 59.0 => 1300, 60.0 => 1500, 61.0 => 1650, 62.0 => 1750, 63.0 => 1900,
            64.0 => 2100, 65.0 => 2300, 66.0 => 2500, 67.0 => 2750, 68.0 => 3000, 69.0 => 3150,
            70.0 => 3300, 71.0 => 3450, 72.0 => 3600, 73.0 => 3750, 74.0 => 3850, 75.0 => 4000,
            76.0 => 4250, 77.0 => 4500, 78.0 => 4750, 79.0 => 5000, 82.0 => 5300, 84.5 => 5600,
            87.5 => 6500, 86.0 => 6800, // Há uma inconsistência nos últimos 3, mantidos como no original.
        ],
        'redondas' => [
            'vazio'  => 49.0,
            'maximo' => 77.0,
            51.5 => 500, 52.5 => 600, 53.0 => 700, 54.0 => 800, 55.0 => 900, 56.0 => 1100,
            57.0 => 1300, 58.0 => 1500, 59.0 => 1700, 60.0 => 1900, 61.0 => 2100, 62.0 => 2200,
            63.0 => 2350, 64.0 => 2500, 65.0 => 2650, 66.0 => 2800, 67.0 => 3000, 68.0 => 3250,
            69.0 => 3500, 70.0 => 3800, 71.0 => 4200, 72.0 => 4350, 73.0 => 4500, 74.0 => 4650,
            75.0 => 4800, 76.0 => 5000,
        ],
        'finas' => [
            'vazio'  => 49.0,
            'maximo' => 77.0,
            51.5 => 400, 52.5 => 500, 53.0 => 600, 54.0 => 750, 55.0 => 900, 56.0 => 1050,
            57.0 => 1200, 58.0 => 1350, 59.0 => 1500, 60.0 => 1650, 61.0 => 1900, 62.0 => 2000,
            63.0 => 2200, 64.0 => 2400, 65.0 => 2600, 66.0 => 2800, 67.0 => 3000, 68.0 => 3250,
            69.0 => 3500, 70.0 => 3650, 71.0 => 3900, 72.0 => 4050, 73.0 => 4200, 74.0 => 4350,
            75.0 => 4500, 76.0 => 4600,
        ],
        'estrela' => [
            'vazio'  => 62.0,
            'maximo' => 85.0,
            64.0 => 100, 65.5 => 200, 66.0 => 600, 67.0 => 800, 68.0 => 1000, 69.0 => 1100,
            70.0 => 1300, 71.0 => 1450, 72.0 => 1600, 73.0 => 1800, 74.0 => 2000, 75.0 => 2200,
            76.0 => 2300, 77.0 => 2500, 78.0 => 2800, 79.0 => 3000, 80.0 => 3200, 81.0 => 3400,
            82.0 => 3600, 83.0 => 3800, 84.0 => 4000,
        ],
    ],
    // '1.23' está no switch original mas sem dados. Foi omitido aqui.
];

// 3. FUNÇÃO DEDICADA PARA CÁLCULO (Lógica Limpa)
/**
 * Calcula a metragem aproximada do fio na bobine com base nos parâmetros.
 *
 * @param string $bobine Tipo de bobine (ex: 'verdes').
 * @param string $diametro Diâmetro do fio (ex: '0.64').
 * @param float $perimetro Perímetro medido.
 * @param array $tabela_bobines Tabela de pesquisa de dados.
 * @return array [metros, mensagem, sucesso]
 */
function calcular_metros(string $bobine, string $diametro, float $perimetro, array $tabela_bobines): array
{
    // 1. Verificar se o diâmetro e bobine existem na tabela
    if (!isset($tabela_bobines[$diametro])) {
        return [0, 'Ainda não existem dados com este diâmetro.', false];
    }
    if (!isset($tabela_bobines[$diametro][$bobine])) {
        return [0, 'Bobine inválida para o diâmetro selecionado.', false];
    }

    $dados_bobine = $tabela_bobines[$diametro][$bobine];

    // Se a bobine tiver uma mensagem, não tem dados
    if (isset($dados_bobine['mensagem'])) {
        return [0, $dados_bobine['mensagem'], false];
    }

    $perimetro_vazio = $dados_bobine['vazio'] ?? 0;
    $perimetro_maximo = $dados_bobine['maximo'] ?? INF;

    // 2. Validação de limites
    if ($perimetro < $perimetro_vazio) {
        return [0, 'Medida de perímetro (' . number_format($perimetro, 1) . ' cm) inferior ao da bobine vazia (' . number_format($perimetro_vazio, 1) . ' cm).', false];
    }
    if ($perimetro > $perimetro_maximo) {
        return [0, 'O perímetro (' . number_format($perimetro, 1) . ' cm) excede o máximo esperado (' . number_format($perimetro_maximo, 1) . ' cm). A bobine deve estar cheia.', false];
    }

    // 3. Pesquisa na tabela (encontrar o maior perímetro <= ao valor inserido)
    $metros_encontrados = 0;
    $keys = array_keys($dados_bobine);
    // Remove as chaves de validação para pesquisar apenas os dados de perímetro
    $keys = array_diff($keys, ['vazio', 'maximo']);

    // Ordenar as chaves (perímetros) para garantir a pesquisa correta
    sort($keys, SORT_NUMERIC);

    foreach ($keys as $min_perimetro) {
        // Encontrar o maior perímetro na tabela que é menor ou igual ao inserido
        if ($perimetro >= $min_perimetro) {
            $metros_encontrados = $dados_bobine[$min_perimetro];
        } else {
            // Se o perímetro inserido for menor que o atual, paramos a pesquisa
            break;
        }
    }

    // Se encontrou metros, sucesso
    if ($metros_encontrados > 0) {
        return [$metros_encontrados, '', true];
    }

    // Se chegou aqui, é um perímetro dentro dos limites mas sem correspondência exata.
    // Retorna a medição mais próxima inferior ou erro se não houver dados.
    return [0, 'Perímetro válido mas sem correspondência exata. Utilize a medição mais próxima.', false];
}

// 4. PROCESSAMENTO DO FORMULÁRIO E INICIALIZAÇÃO DE VARIÁVEIS
$erro = false;
$sucesso = false;
$mensagem_output = '';
$metros_resultado = 0;

// Inputs inicializados a vazio para preencher o formulário após POST
$bobine_input = '';
$diametro_input = '';
$perimetro_input = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Uso de filter_input para sanitização e validação segura
    $bobine_input = filter_input(INPUT_POST, 'bobine', FILTER_SANITIZE_STRING) ?? '';
    $diametro_input = filter_input(INPUT_POST, 'diametro', FILTER_SANITIZE_STRING) ?? '';
    // A validação de float retorna false se não for um número ou string vazia
    $perimetro_input = filter_input(INPUT_POST, 'perimetro', FILTER_VALIDATE_FLOAT);

    // Validação inicial
    if (empty($bobine_input)) {
        $erro = true;
        $mensagem_output = 'Por favor, selecione o tipo de bobine.';
    } elseif (empty($diametro_input)) {
        $erro = true;
        $mensagem_output = 'Por favor, selecione o diâmetro do fio.';
    } elseif ($perimetro_input === false || $perimetro_input < 0) {
        $erro = true;
        $mensagem_output = 'Por favor, insira um perímetro válido em centímetros.';
    } else {
        // Se a validação inicial passar, executa a lógica de cálculo
        list($metros_resultado, $mensagem_calc, $sucesso) = calcular_metros(
            $bobine_input,
            $diametro_input,
            $perimetro_input,
            $tabela_bobines
        );

        $erro = !$sucesso;
        if (!empty($mensagem_calc)) {
            $mensagem_output = $mensagem_calc;
        }
    }

    // Gerar mensagem de output final (melhorado com classes Bootstrap 5)
    if ($sucesso) {
        $mensagem_html = '<div class="container alert alert-success text-center shadow-sm p-4 my-4 border-success rounded-3">
            <i class="fas fa-check-circle h1 text-success mb-3"></i>
            <p class="h4 text-success mb-1">
                Resultado para Bobine: ' . htmlspecialchars(ucfirst($bobine_input)) . ' (Diâmetro: ' . htmlspecialchars($diametro_input) . ' mm)
            </p>
            <hr class="my-3">
            <span class="h2 text-dark fw-bold">
                Metros Aproximados: <span class="text-primary">' . $metros_resultado . ' metros</span>
            </span>
            <p class="text-muted mt-2">
                (Com o perímetro de ' . number_format($perimetro_input, 1) . ' centímetros)
            </p>
            <a href="?a=bobines" class="btn btn-outline-success mt-3">Voltar</a>
        </div>';
    } else {
        $mensagem_html = '<div class="container alert alert-danger text-center shadow-sm p-4 my-4 border-danger rounded-3">
            <i class="fas fa-exclamation-triangle h1 text-danger mb-3"></i>
            <span class="h4">' . htmlspecialchars($mensagem_output) . '</span>
            <hr class="my-3">
            <p class="text-muted">Por favor, corrija os dados e tente novamente.</p>
        </div>';
    }

    echo $mensagem_html;
}
?>

<div class="container my-5">
    <form action="?a=bobines" method="post" class="p-5 border rounded-3 shadow-lg bg-white">

        <div class="text-center mb-5">
            <h2 class="text-primary fw-bold display-6">Calculadora de Fio de Cobre</h2>
            <p class="text-muted">Estime os metros restantes numa bobine a partir do perímetro.</p>
            <i class="fas fa-industry text-success my-3" style="font-size: 4rem;"></i>
        </div>

        <div class="row g-4">
            
            <div class="col-md-4">
                <label for="bobine" class="form-label text-dark fw-semibold">Tipo de Bobine:</label>
                <select class="form-select form-select-lg border-primary" name="bobine" id="bobine" required>
                    <option value="" disabled selected>Escolha o tipo...</option>
                    <option value="flynca" <?php if ($bobine_input === 'flynca') echo 'selected'; ?>>Flynca</option>
                    <option value="brondel" <?php if ($bobine_input === 'brondel') echo 'selected'; ?>>Brondel</option>
                    <option value="verdes" <?php if ($bobine_input === 'verdes') echo 'selected'; ?>>Verdes (Queeins)</option>
                    <option value="redondas" <?php if ($bobine_input === 'redondas') echo 'selected'; ?>>Borda Redonda (Queeins)</option>
                    <option value="finas" <?php if ($bobine_input === 'finas') echo 'selected'; ?>>Pretas Finas (Queeins)</option>
                    <option value="estrela" <?php if ($bobine_input === 'estrela') echo 'selected'; ?>>Estrela (Queeins)</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="diametro" class="form-label text-dark fw-semibold">Diâmetro do Fio (mm):</label>
                <select class="form-select form-select-lg border-primary" name="diametro" id="diametro" required>
                    <option value="" disabled selected>Escolha o diâmetro...</option>
                    <option value="0.64" <?php if ($diametro_input === '0.64') echo 'selected'; ?>>0.64</option>
                    <option value="0.80" <?php if ($diametro_input === '0.80') echo 'selected'; ?>>0.80</option>
                    <option value="1.13" <?php if ($diametro_input === '1.13') echo 'selected'; ?>>1.13</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="perimetro" class="form-label text-dark fw-semibold">Perímetro Medido (cm):</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-primary text-white">
                        <i class="fas fa-ruler-horizontal me-2"></i>
                    </span>
                    <input type="number" name="perimetro" id="perimetro" title="Perimetro em centímetros"
                           class="form-control border-primary" placeholder="Ex: 55.5" min="0" step="0.1" required
                           value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo htmlspecialchars($perimetro_input); ?>">
                </div>
                <div class="form-text">Insira o valor em centímetros (ex: 55.5)</div>
            </div>

        </div>

        <hr class="my-5">

        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm">
                <i class="fas fa-calculator me-2"></i> Calcular Metros
            </button>
            <a href="?a=bobines" class="btn btn-outline-secondary btn-lg px-5">
                <i class="fas fa-times-circle me-2"></i> Cancelar
            </a>
        </div>

    </form>
</div>