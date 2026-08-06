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
            <h1>Bem-vindo a QUIELSTYLE</h1>
            <p class="subtitle">A sua nova virtual de moda street</p>
            <p class="description">Qualidade, estilo e conforto para todos os estilos de vida e pessoas</p>
            <button class="cta-button">Explorar Coleção</button>
        </div>
    </section>

    <section class="mannequin-showcase reveal-on-scroll" id="mannequinShowcase">
        <div class="showcase-copy">
            <span class="showcase-badge">Experiência QuielStyle</span>
            <h2>Veja cada peça ganhar vida no manequim</h2>
            <p>Escolha a cor do manequim, altere a cor da roupa e experimente os looks da coleção antes de comprar.</p>

            <div class="showcase-controls">
                <label>
                    Cor do manequim
                    <input id="skinColor" type="color" value="#f2c8a2">
                </label>
                <label>
                    Cor da roupa
                    <input id="garmentColor" type="color" value="#4f46e5">
                </label>
            </div>

            <div class="outfit-gallery" id="outfitGallery">
                <button class="outfit-tile active" data-look="camisa" data-title="Camisa Oversized" data-price="R$ 149" data-desc="Modelagem ampla e confortável, perfeita para looks urbanos." data-image="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80" alt="Camisa Oversized">
                    <span>Camisa</span>
                </button>
                <button class="outfit-tile" data-look="jaqueta" data-title="Jaqueta Premium" data-price="R$ 289" data-desc="Estilo urbano com acabamento sofisticado e estrutura impecável." data-image="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Jaqueta Premium">
                    <span>Jaqueta</span>
                </button>
                <button class="outfit-tile" data-look="vestido" data-title="Vestido Midi" data-price="R$ 229" data-desc="Elegância leve para quem quer um visual refinado e moderno." data-image="https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80" alt="Vestido Midi">
                    <span>Vestido</span>
                </button>
                <button class="outfit-tile" data-look="calca" data-title="Calça Slim" data-price="R$ 179" data-desc="Silhueta elegante e versátil para o seu dia a dia." data-image="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80" alt="Calça Slim">
                    <span>Calça</span>
                </button>
                <button class="outfit-tile" data-look="tenis" data-title="Tênis Street" data-price="R$ 199" data-desc="Conforto e presença visual para completar qualquer look." data-image="https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=800&q=80">
                    <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=800&q=80" alt="Tênis Street">
                    <span>Tênis</span>
                </button>
            </div>

            <div class="look-preview-card">
                <img id="previewImage" src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80" alt="Peça selecionada">
                <div class="preview-info">
                    <h3 id="previewTitle">Camisa Oversized</h3>
                    <p id="previewDesc">Modelagem ampla e confortável, perfeita para looks urbanos.</p>
                    <div class="preview-meta">
                        <span id="previewPrice">R$ 149</span>
                        <button class="btn-cart-inline" id="addToCartBtn">Adicionar ao carrinho</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="showcase-visual">
            <div class="mannequin-shell">
                <div class="mannequin-3d" id="mannequin">
                    <div class="shadow"></div>
                    <div class="head"></div>
                    <div class="body"></div>
                    <div class="arm arm-left"></div>
                    <div class="arm arm-right"></div>
                    <div class="leg leg-left"></div>
                    <div class="leg leg-right"></div>
                    <div class="foot foot-left"></div>
                    <div class="foot foot-right"></div>

                    <div class="garment garment-top"></div>
                    <div class="garment garment-bottom"></div>
                    <div class="garment garment-dress-top"></div>
                    <div class="garment garment-dress-bottom"></div>
                    <div class="garment garment-shoe garment-shoe-left"></div>
                    <div class="garment garment-shoe garment-shoe-right"></div>
                </div>
            </div>
        </div>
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
        <h2>Entre em Contato</h2>
        <p>Tem dúvidas? Fale conosco!</p>
        <ul>
            <li><a href="mailto:contato@quielstyle.com">contato@quielstyle.com</a></li>
        </ul>
    </section>

    <script src="arte.js"></script>
</body>
</html>
