<?php
session_start();
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Login - QUIELSTYLE</title>
</head>
<body>
    <nav>
        <div class="nav-brand" onclick="window.location.href='index.php'">QUIELSTYLE</div>
        <div class="nav-links">
            <p onclick="window.location.href='index.php'">Voltar</p>
        </div>
        <div class="nav-icons">
            <div class="nav-icon cart-icon" onclick="window.location.href='checkout.php'" title="Carrinho de Compras">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-badge">0</span>
            </div>
        </div>
    </nav>

    <section class="login-section">
        <div class="login-container">
            <div class="login-form" id="loginForm">
                <h1>Entrar na Sua Conta</h1>
                <p class="form-subtitle">Acesse sua conta QUIELSTYLE</p>

                <div id="feedbackMessage" class="form-feedback" aria-live="polite"></div>

                <form id="formLogin" action="autenticar.php" method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox"> Lembrar-me
                        </label>
                        <a href="#" class="forgot-password">Esqueceu a senha?</a>
                    </div>

                    <button type="submit" name="submit" class="btn-submit">Entrar</button>
                </form>

                <div class="divider">
                    <span>ou</span>
                </div>

                <button type="button" class="btn-social google-btn">
                    <i class="fab fa-google"></i> Entrar com Google
                </button>
                <button type="button" class="btn-social facebook-btn">
                    <i class="fab fa-facebook"></i> Entrar com Facebook
                </button>

                <p class="toggle-form">
                    Não tem conta? <a href="#" onclick="toggleForms(event)">Cadastre-se aqui</a>
                </p>
            </div>

            <div class="register-form" id="registerForm" style="display: none;">
                <h1>Criar Nova Conta</h1>
                <p class="form-subtitle">Junte-se à comunidade QUIELSTYLE</p>

                <form id="formRegister" action="cadastro.php" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="emailRegister">Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="emailRegister" name="email" placeholder="seu@email.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="senhaRegister">Senha</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="senhaRegister" name="senha" placeholder="Crie uma senha forte" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="senhaConfirmar">Confirmar Senha</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="senhaConfirmar" name="senha_confirmar" placeholder="Confirme sua senha" required>
                        </div>
                    </div>

                    <div class="form-options">
                        <label>
                            <input type="checkbox" required> Aceito os termos e condições
                        </label>
                    </div>

                    <button type="submit" name="submit" class="btn-submit">Cadastrar</button>
                </form>

                <p class="toggle-form">
                    Já tem conta? <a href="#" onclick="toggleForms(event)">Faça login aqui</a>
                </p>
            </div>
        </div>
    </section>

    <script>
        window.quielstyleUser = <?php echo json_encode($_SESSION['usuario'] ?? null, JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="arte.js"></script>
    <script>
        const feedbackMessage = document.getElementById('feedbackMessage');
        const params = new URLSearchParams(window.location.search);

        if (feedbackMessage) {
            if (params.get('erro') === '1') {
                feedbackMessage.textContent = 'Email ou senha incorretos.';
                feedbackMessage.className = 'form-feedback error';
            } else if (params.get('cadastro') === 'sucesso') {
                feedbackMessage.textContent = 'Cadastro realizado com sucesso! Faça login.';
                feedbackMessage.className = 'form-feedback success';
            } else if (params.get('cadastro') === 'erro') {
                feedbackMessage.textContent = 'Não foi possível concluir o cadastro. Verifique os dados.';
                feedbackMessage.className = 'form-feedback error';
            }
        }
    </script>
</body>
</html>
