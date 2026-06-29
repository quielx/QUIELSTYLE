<?php
session_start();
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>QUIELSTYLE</title>
</head>
<body>
    <nav>
        <div class="nav-brand" onclick="window.location.href='index.php'">QUIELSTYLE</div>
        <div class="nav-links">
            <p>Masculina</p>
            <p>Feminina</p>
            <p>Acessórios</p>
            <p>Infantil</p>
            <p>Ofertas</p>
            <p>Destaques</p>
        </div>
        <div class="nav-icons">
            <div class="nav-icon cart-icon" title="Carrinho de Compras">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-badge">0</span>
            </div>
            <div class="nav-icon user-icon" title="Minha Conta">
                <i class="fas fa-user-circle"></i>
                <span class="user-status">Login</span>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Bem-vindo a QUIELSTYLE</h1>
            <p class="subtitle">A sua nova virtual de moda street</p>
            <p class="description">Qualidade, estilo e conforto para todos os estilos de vida e pessoas</p>
            <button class="cta-button">Explorar Coleção</button>
        </div>
    </section>

    <section class="product-section" id="produtos">
        <div class="section-header">
            <h2>Conheça nossos Produtos</h2>
            <p>Selecione itens enviados diretamente do fornecedor ao cliente.</p>
        </div>
        <div class="product-grid" id="productGrid"></div>
    </section>

    <section class="contact">
        <h2>Entre em Contato</h2>
        <p>Tem dúvidas? Fale conosco!</p>
        <ul>
            <li><a href="mailto:contato@quielstyle.com">contato@quielstyle.com</a></li>
        </ul>
    </section>

    <script src="arte.js"></script>
</body>
</html>
