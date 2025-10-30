

<div class="container my-5">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h1 class="h3 mb-0">Calculadora Cumprimentos TR 09/10</h1>
        </div>
        <div class="card-body p-4">

            <div class="row g-3 align-items-end mb-4">
                
                <div class="col-md-6">
                    <label for="caboSelect" class="form-label fw-bold text-secondary">Tipo de Cabo:</label>
                    <select class="form-select form-select-lg border-primary text-primary" id="caboSelect">
                        <option value="240">ARMC 240 fio 2,88</option>
                        <option value="400">ARMC 400 fio 2,85</option>
                        <option value="500">ARMC 500 fio 3,22</option>
                        <option value="630">ARMC 630 fio 2,99</option>
                        <option value="800">ARMC 800 fio 3,40</option>
                        <option value="1000">ARMC 1000 fio 3,20</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="metrosInput" class="form-label fw-bold text-secondary">Metros Pedidos:</label>
                    <input class="form-control form-control-lg border-primary text-primary" 
                           type="number" 
                           id="metrosInput" 
                           placeholder="Insira os metros"
                           min="1">
                </div>
            </div>

            <div class="d-grid gap-2 mb-5">
                <button class="btn btn-success btn-lg shadow-sm" 
                        onclick="calcular_restos_bobinas()">
                    <i class="fas fa-calculator me-2"></i> Calcular
                </button>
            </div>

            <h5 class="text-primary border-bottom pb-2 mb-3">Resultados por Bobina</h5>
            
            <div class="table-responsive">
                <table class="table table-hover table-striped border">
                    <thead class="bg-light">
                        <tr class="text-primary fw-bold">
                            <th scope="col" style="width: 50%;">Bobinas</th>
                            <th scope="col" style="width: 50%;">Metros Estimados</th>
                        </tr>
                    </thead>
                    <tbody id="resultadoTableBody">
                        <tr><td colspan="2" class="text-muted text-center">Insira os valores e clique em Calcular.</td></tr>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>

<script>
    // A função foi renomeada para 'calcular_restos_bobinas' para evitar conflitos
    function calcular_restos_bobinas() {
        const tipoCabo = document.getElementById('caboSelect').value;
        const metrosPedidos = parseFloat(document.getElementById('metrosInput').value);

        const resultados = document.getElementById('resultadoTableBody');
        resultados.innerHTML = ''; // Limpar resultados anteriores

        // Verificação robusta de input
        if (isNaN(metrosPedidos) || metrosPedidos <= 0) {
            resultados.innerHTML = '<tr><td colspan="2" class="text-danger text-center fw-bold">⚠ Por favor, insira uma quantidade válida de metros.</td></tr>';
            return;
        }

        const calculos = {
            '240': [0.925, 0.935, 0.951],
            '400': [0.906, 0.922, 0.944, 0.938],
            '500': [0.941, 0.97, 0.951, 0.941],
            '630': [1, 0.962, 0.966, 0.969, 0.988],
            '800': [1, 0.95, 0.955, 0.957, 0.98],
            '1000': [1, 1, 0.96, 0.967, 0.969, 0.987]
        };

        // Bobinas ajustadas para os tamanhos dos arrays 'calculos' (Versão otimizada e correta)
        const quantidadesBobinas = {
            '240': [7, 12, 18],
            '400': [7, 12, 18, 24],
            '500': [7, 12, 18, 24],
            '630': [7, 12, 18, 24, 29],
            '800': [7, 12, 18, 24, 29],
            '1000': [7, 12, 18, 24, 29, 30] 
        };
        
        const percentuais = calculos[tipoCabo];
        const bobinasDisponiveis = quantidadesBobinas[tipoCabo];

        if (percentuais && bobinasDisponiveis) {
            percentuais.forEach((percentual, index) => {
                const bobinas = bobinasDisponiveis[index];
                let metrosCalculados = (metrosPedidos * percentual) + 150;
                
                const row = resultados.insertRow();
                const cellBobinas = row.insertCell(0);
                const cellMetros = row.insertCell(1);

                cellBobinas.innerHTML = `<span class="fw-bold">${bobinas}</span>`;
                cellMetros.innerHTML = `<span class="badge bg-info text-white fs-6">${metrosCalculados.toFixed(0)} m</span>`;
            });
        } else {
            resultados.innerHTML = '<tr><td colspan="2" class="text-danger text-center fw-bold">⚠ Cálculo não definido para este tipo de cabo.</td></tr>';
        }
    }
</script>