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
    <div class="store-announcement">
        <a href="https://maps.google.com/?q=Rua+Guajajaras+486+São+José+Dores+do+Indaiá+MG" target="_blank" rel="noopener">
            <i class="fas fa-location-dot"></i>
            Rua Guajajaras, 486 - São José - Dores do Indaiá/MG
        </a>
        <span><i class="fas fa-store"></i> Atendimento presencial</span>
    </div>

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
            <div class="nav-icon admin-icon" title="Painel administrativo" onclick="window.location.href='api/admin.php'">
                <i class="fas fa-tools"></i>
            </div>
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
            <span class="hero-eyebrow">NOVA COLEÇÃO • ENCONTRE O SEU ESTILO</span>
            <h1>Moda com identidade.<br>Preço com propósito.</h1>
            <p class="subtitle">Peças selecionadas para quem gosta de se vestir com personalidade.</p>
            <p class="description">Masculino, feminino e acessórios reunidos em uma curadoria moderna, com atendimento próximo de você.</p>
            <div class="hero-actions">
                <button class="cta-button"><span>Explorar coleção</span><i class="fas fa-arrow-right"></i></button>
                <a class="store-location" href="https://maps.google.com/?q=Rua+Guajajaras+486+São+José+Dores+do+Indaiá+MG" target="_blank" rel="noopener">
                    <i class="fas fa-location-dot"></i>
                    <span><strong>Visite nossa loja</strong><small>Rua Guajajaras, 486 - Dores do Indaiá/MG</small></span>
                </a>
            </div>
        </div>
    </section>

    <section class="benefit-bar" aria-label="Benefícios da loja">
        <article><i class="fas fa-shirt"></i><div><strong>Curadoria exclusiva</strong><span>Peças escolhidas a mão</span></div></article>
        <article><i class="fas fa-tags"></i><div><strong>Preços especiais</strong><span>Ofertas novas toda semana</span></div></article>
        <article><i class="fas fa-store"></i><div><strong>Loja em Dores do Indaiá</strong><span>Atendimento presencial</span></div></article>
        <article><i class="fas fa-bag-shopping"></i><div><strong>Compra fácil</strong><span>Catálogo direto e rápido</span></div></article>
    </section>

    <section class="product-section" id="produtos">
        <div class="section-header">
            <h2>Catálogo Premium</h2>
            <p>Mais de 400 peças organizadas por categoria, com visual moderno, imagens atrativas e preços competitivos.</p>
        </div>

        <div class="catalog-toolbar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input id="searchInput" type="text" placeholder="Buscar por peça, estilo ou cor">
            </div>
            <div class="category-chips" id="categoryChips">
                <button class="chip active" data-category="all">Todos</button>
                <button class="chip" data-category="masculina">Masculina</button>
                <button class="chip" data-category="feminina">Feminina</button>
                <button class="chip" data-category="acessorios">Acessórios</button>
                <button class="chip" data-category="infantil">Infantil</button>
                <button class="chip" data-category="destaques">Destaques</button>
            </div>
            <div class="sort-box">
                <label for="sortSelect">Ordenar por</label>
                <select id="sortSelect">
                    <option value="relevancia">Relevância</option>
                    <option value="preco-asc">Menor preço</option>
                    <option value="preco-desc">Maior preço</option>
                    <option value="novidade">Mais recentes</option>
                </select>
            </div>
        </div>

        <div class="catalog-stats" id="catalogStats"></div>
        <div class="product-grid" id="productGrid"></div>
    </section>

    <section class="contact">
        <div class="contact-copy">
            <span class="contact-eyebrow">VENHA NOS CONHECER</span>
            <h2>Sua próxima peça está aqui</h2>
            <p>Visite a QUIELSTYLE e encontre estilo, qualidade e atendimento próximo em Dores do Indaiá.</p>
        </div>
        <div class="contact-actions">
            <a class="contact-location" href="https://maps.google.com/?q=Rua+Guajajaras+486+São+José+Dores+do+Indaiá+MG" target="_blank" rel="noopener">
                <i class="fas fa-location-dot"></i>
                <span><strong>Rua Guajajaras, 486</strong><small>São José - Dores do Indaiá/MG</small></span>
                <i class="fas fa-arrow-up-right-from-square"></i>
            </a>
            <a class="contact-email" href="mailto:contato@quielstyle.com">
                <i class="fas fa-envelope"></i> contato@quielstyle.com
            </a>
        </div>
    </section>

    <script>
        window.quielstyleUser = <?php echo json_encode($_SESSION['usuario'] ?? null, JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="arte.js"></script>
</body>
</html>
