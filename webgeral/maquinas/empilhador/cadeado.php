
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .lock-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .lock-display {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            border: 3px solid #ecf0f1;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.5);
        }
        
        .code-digit {
            display: inline-block;
            width: 50px;
            height: 70px;
            background: #ecf0f1;
            margin: 0 8px;
            border-radius: 10px;
            font-size: 2rem;
            font-weight: bold;
            line-height: 70px;
            text-align: center;
            color: #2c3e50;
            border: 3px solid #bdc3c7;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .code-digit.active {
            border-color: #3498db;
            background: #3498db;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(52, 152, 219, 0.4);
        }
        
        .number-pad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .number-btn {
            height: 60px;
            border: none;
            border-radius: 15px;
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }
        
        .number-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(52, 152, 219, 0.5);
            background: linear-gradient(135deg, #2980b9, #2471a3);
        }
        
        .number-btn:active {
            transform: translateY(1px);
        }
        
        .action-btn {
            height: 60px;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: bold;
            margin-top: 15px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .status-message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            display: none;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .lock-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #3498db;
        }
    </style>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="lock-container text-center">
                    <div class="lock-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="mb-4 text-dark">Sistema de Acesso</h3>
                    <p class="text-muted mb-4">Insire o teu número</p>
                    
                    <div class="lock-display">
                        <div id="codeDisplay">
                            <span class="code-digit" id="digit1">0</span>
                            <span class="code-digit" id="digit2">0</span>
                            <span class="code-digit" id="digit3">0</span>
                            <span class="code-digit" id="digit4">0</span>
                            <span class="code-digit" id="digit5">0</span>
                        </div>
                    </div>
                    
                    <div class="number-pad">
                        <button class="number-btn" onclick="addNumber(1)">1</button>
                        <button class="number-btn" onclick="addNumber(2)">2</button>
                        <button class="number-btn" onclick="addNumber(3)">3</button>
                        <button class="number-btn" onclick="addNumber(4)">4</button>
                        <button class="number-btn" onclick="addNumber(5)">5</button>
                        <button class="number-btn" onclick="addNumber(6)">6</button>
                        <button class="number-btn" onclick="addNumber(7)">7</button>
                        <button class="number-btn" onclick="addNumber(8)">8</button>
                        <button class="number-btn" onclick="addNumber(9)">9</button>
                        <button class="number-btn" onclick="addNumber(0)">0</button>
                        <button class="btn-reset action-btn" onclick="resetCode()">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                    
                    <button class="btn-submit action-btn w-100" onclick="submitCode()">
                        <i class="fas fa-paper-plane"></i> Validar Código
                    </button>
                    
                    <div id="statusMessage" class="status-message"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
    <script>
        let currentCode = [0, 0, 0, 0, 0];
        let currentPosition = 0;
        
        function updateDisplay() {
            for (let i = 0; i < 5; i++) {
                const digit = document.getElementById(`digit${i + 1}`);
                digit.textContent = currentCode[i];
                
                // Remove active class from all
                digit.classList.remove('active');
            }
            
            // Add active class to current position
            if (currentPosition < 5) {
                document.getElementById(`digit${currentPosition + 1}`).classList.add('active');
            }
        }
        
        function addNumber(num) {
            if (currentPosition < 5) {
                currentCode[currentPosition] = num;
                currentPosition++;
                updateDisplay();
            }
        }
        
        function resetCode() {
            currentCode = [0, 0, 0, 0, 0];
            currentPosition = 0;
            updateDisplay();
            hideMessage();
        }
        
        function submitCode() {
            const code = currentCode.join('');
            hideMessage();
            
            // Enviar código via AJAX para validar
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '?a=login_simplificado', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if (this.status === 200) {
                    const response = JSON.parse(this.responseText);
                    showMessage(response.message, response.success);
                    
                    if (response.success) {
                        setTimeout(() => {
                            window.location.href = '?a=inicio';
                        }, 1500);
                    }
                }
            };
            
            xhr.send('codigo=' + code);
        }
        
        function showMessage(message, isSuccess) {
            const statusDiv = document.getElementById('statusMessage');
            statusDiv.textContent = message;
            statusDiv.className = `status-message ${isSuccess ? 'success' : 'error'}`;
            statusDiv.style.display = 'block';
        }
        
        function hideMessage() {
            document.getElementById('statusMessage').style.display = 'none';
        }
        
        // Initialize
        updateDisplay();
    </script>
