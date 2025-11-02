  <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
            --glass-effect: rgba(255, 255, 255, 0.1);
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .logo-container {
            transition: all 0.3s ease;
        }

        .logo-container:hover {
            transform: scale(1.05);
        }

        .logo {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .logo:hover {
            transform: rotate(5deg);
        }

        .brand-text {
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 2rem;
        }

        .menu-card {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
            color: white;
            text-decoration: none;
        }

        .menu-card.success {
            background: var(--success-gradient);
        }

        .welcome-card {
            background: var(--secondary-gradient);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
        }

        .menu-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
            transition: all 0.3s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.2) rotate(10deg);
        }

        .menu-text {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }

        .welcome-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .user-bar-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 0.5rem 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out;
        }

        /* Responsividade melhorada */
        @media (max-width: 768px) {
            .brand-text {
                font-size: 1.5rem;
            }
            
            .logo {
                width: 50px;
                height: 50px;
            }
            
            .welcome-title {
                font-size: 1.4rem;
            }
            
            .menu-text {
                font-size: 1rem;
            }
            
            .menu-card {
                padding: 1rem;
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 576px) {
            .brand-text {
                font-size: 1.3rem;
            }
            
            .logo {
                width: 45px;
                height: 45px;
            }
            
            .welcome-title {
                font-size: 1.2rem;
            }
            
            .menu-icon {
                font-size: 2rem;
            }
        }

        /* Efeito de partículas no fundo */
        .background-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>

    <!-- Partículas de fundo -->
    <div class="background-particles" id="particles"></div>

    <div class="container-fluid py-4">
        <!-- Cabeçalho -->
        <div class="row mb-5 animate-fade-in">
            <div class="col-lg-6 col-md-6 col-12 mb-3 mb-md-0">
                <div class="d-flex align-items-center logo-container">
                    <a href="https://soli.lemm.pt/index.php?a=home" class="d-flex align-items-center text-decoration-none">
                        <img class="logo me-3" src="assets/imagens/logo.png" alt="Soli Logo" title="Soli - Sistema Organizado">
                        <span class="brand-text">Soli</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="user-bar-container text-end">
                    <?php include_once('users/barra_utilizador.php'); ?>
                </div>
            </div>
        </div>

        <!-- Conteúdo Principal -->
        <div class="row justify-content-center animate-fade-in" style="animation-delay: 0.2s;">
            <!-- Card Início APP SOLI -->
            <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-4">
                <a href="https://soli.lemm.pt/index.php?a=home" class="menu-card text-decoration-none">
                    <i class="fas fa-tachometer-alt menu-icon"></i>
                    <p class="menu-text">Início APP SOLI</p>
                    <small class="opacity-75">Acessar o painel principal</small>
                </a>
            </div>

            <!-- Card Bem-vindo -->
            <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-4">
                <div class="welcome-card glass-card">
                    <div class="welcome-title">
                        <i class="fas fa-hands-welcome me-2"></i>Bem-vindo
                    </div>
                    <div class="welcome-subtitle">
                        APP SOLI BACK-END
                    </div>
                    <div class="mt-3">
                        <i class="fas fa-rocket fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>

            <!-- Card Comunicar Problema -->
            <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-4">
                <a href="https://lemm.pt/site2/form/index.html" class="menu-card success text-decoration-none">
                    <i class="fas fa-exclamation-triangle menu-icon"></i>
                    <p class="menu-text">Comunicar Problema</p>
                    <small class="opacity-75">Reportar erros ou issues</small>
                </a>
            </div>
        </div>

        <!-- Cards Adicionais (Opcionais) -->
        <div class="row justify-content-center mt-4 animate-fade-in" style="animation-delay: 0.4s;">
            <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
                <div class="glass-card text-center p-3">
                    <i class="fas fa-chart-line text-primary fa-2x mb-2"></i>
                    <p class="mb-1 fw-bold">Estatísticas</p>
                    <small class="text-muted">Visualizar dados</small>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
                <div class="glass-card text-center p-3">
                    <i class="fas fa-cogs text-info fa-2x mb-2"></i>
                    <p class="mb-1 fw-bold">Configurações</p>
                    <small class="text-muted">Ajustes do sistema</small>
                </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-4 col-6 mb-3">
                <div class="glass-card text-center p-3">
                    <i class="fas fa-question-circle text-warning fa-2x mb-2"></i>
                    <p class="mb-1 fw-bold">Ajuda</p>
                    <small class="text-muted">Suporte e FAQ</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Criar partículas de fundo
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particlesCount = 15;
            
            for (let i = 0; i < particlesCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Posição aleatória
                const left = Math.random() * 100;
                const top = Math.random() * 100;
                const delay = Math.random() * 5;
                const duration = 3 + Math.random() * 4;
                
                particle.style.left = `${left}%`;
                particle.style.top = `${top}%`;
                particle.style.animationDelay = `${delay}s`;
                particle.style.animationDuration = `${duration}s`;
                
                particlesContainer.appendChild(particle);
            }
        }

        // Inicializar quando a página carregar
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Adicionar efeito de digitação no título (opcional)
            const welcomeTitle = document.querySelector('.welcome-title');
            if (welcomeTitle) {
                const text = welcomeTitle.textContent;
                welcomeTitle.textContent = '';
                let i = 0;
                
                function typeWriter() {
                    if (i < text.length) {
                        welcomeTitle.textContent += text.charAt(i);
                        i++;
                        setTimeout(typeWriter, 100);
                    }
                }
                
                // Iniciar efeito de digitação após um delay
                setTimeout(typeWriter, 1000);
            }
        });

        // Efeito de parallax suave no scroll
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const particles = document.querySelectorAll('.particle');
            
            particles.forEach(particle => {
                const speed = particle.style.animationDuration ? 
                    parseFloat(particle.style.animationDuration) * 0.5 : 1;
                const yPos = -(scrolled * speed * 0.01);
                particle.style.transform = `translateY(${yPos}px)`;
            });
        });
    </script>