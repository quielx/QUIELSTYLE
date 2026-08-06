// ===== QUIELSTYLE - Catálogo Premium =====

let currentCategory = 'all';
let currentSearch = '';
let currentSort = 'relevancia';

const catalogConfigs = {
    masculina: {
        label: 'Masculina',
        pieces: ['Camiseta', 'Jaqueta', 'Calça', 'Bermuda', 'Camisa', 'Moletom', 'Polo', 'Short', 'Casaco', 'Tênis'],
        adjectives: ['Street', 'Minimal', 'Essencial', 'Premium', 'Urban', 'Reto', 'Oversized', 'Modern', 'Clean', 'Atemporal']
    },
    feminina: {
        label: 'Feminina',
        pieces: ['Blusa', 'Vestido', 'Saia', 'Calça', 'Casaco', 'Camisa', 'Croptop', 'Conjunto', 'Jaqueta', 'Bolsinha'],
        adjectives: ['Chic', 'Elegante', 'Feminino', 'Soft', 'Trendy', 'Vibrante', 'Glow', 'Studio', 'Luxe', 'Boho']
    },
    acessorios: {
        label: 'Acessórios',
        pieces: ['Óculos', 'Bolsa', 'Cinto', 'Relógio', 'Brinco', 'Carteira', 'Lenço', 'Pulseira', 'Boné', 'Mochila'],
        adjectives: ['Essencial', 'Refinado', 'Premium', 'Minimal', 'Y2K', 'Fashion', 'Modern', 'Bold', 'Glow', 'Street']
    },
    infantil: {
        label: 'Infantil',
        pieces: ['Conjunto', 'Camisa', 'Short', 'Vestido', 'Jaqueta', 'Pijama', 'Calça', 'Body', 'Blusinha', 'Macacão'],
        adjectives: ['Colorido', 'Confortável', 'Cute', 'Fun', 'Fresh', 'Playful', 'Duo', 'Bright', 'Sweet', 'Adorable']
    }
};

let products = [];

// Inicializar ao carregamento da página
document.addEventListener('DOMContentLoaded', async () => {
    initializeNavigation();
    initializeButtons();
    initializeScrollAnimations();
    initializeRevealSections();
    initializeSmoothScroll();
    initializeUserStatus();
    initializeCartIcon();
    initializeCatalogControls();
    initializeMannequinSection();
    await loadProducts();
    renderProducts();
});

async function loadProducts() {
    try {
        const response = await fetch('api/produtos.php');
        const data = await response.json();
        products = Array.isArray(data.produtos) ? data.produtos : [];
        if (products.length === 0) {
            products = generateProductCatalog();
        }
    } catch (error) {
        products = generateProductCatalog();
    }
}

function generateProductCatalog() {
    const generated = [];

    Object.entries(catalogConfigs).forEach(([category, config], categoryIndex) => {
        for (let i = 1; i <= 100; i += 1) {
            const price = Number((39 + categoryIndex * 8 + (i % 12) * 7 + (i % 5) * 3).toFixed(2));
            const discount = [10, 15, 20, 25, 30][(i + categoryIndex) % 5];
            const rating = (4 + ((i + categoryIndex) % 6) / 10).toFixed(1);
            const piece = config.pieces[(i + categoryIndex) % config.pieces.length];
            const adjective = config.adjectives[(i + categoryIndex) % config.adjectives.length];
            const title = `${adjective} ${piece}`;
            const description = `${config.label} com acabamento premium, caimento moderno e visual impecável para o dia a dia.`;
            const image = `https://picsum.photos/seed/${category}-${i}/900/1200`;

            generated.push({
                id: generated.length + 1,
                name: `${title} ${i}`,
                category,
                price,
                image,
                supplier: `${config.label} Studio`,
                eta: '15-30 dias',
                discount,
                rating,
                description,
                badge: i % 3 === 0 ? 'Novo' : 'Trending'
            });
        }
    });

    return generated;
}

function initializeCatalogControls() {
    const searchInput = document.getElementById('searchInput');
    const chips = document.querySelectorAll('.chip');
    const sortSelect = document.getElementById('sortSelect');

    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            currentSearch = event.target.value.trim().toLowerCase();
            renderProducts();
        });
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            chips.forEach(item => item.classList.remove('active'));
            chip.classList.add('active');
            currentCategory = chip.getAttribute('data-category') || 'all';
            renderProducts();
        });
    });

    if (sortSelect) {
        sortSelect.addEventListener('change', (event) => {
            currentSort = event.target.value;
            renderProducts();
        });
    }
}

// ===== INICIALIZAÇÃO DO USUÁRIO =====
function initializeUserStatus() {
    const userIcon = document.querySelector('.user-status');
    const user = JSON.parse(localStorage.getItem('quielstyle_user'));

    if (userIcon) {
        if (user) {
            userIcon.textContent = user.name.split(' ')[0];
            userIcon.classList.add('logged-in');
        } else {
            userIcon.textContent = 'Login';
        }

        const userIconContainer = document.querySelector('.user-icon');
        if (userIconContainer) {
            userIconContainer.addEventListener('click', () => {
                if (user) {
                    handleUserMenuClick(user);
                } else {
                    window.location.href = 'login.php';
                }
            });
        }
    }
}

function getProductById(productId) {
    return products.find(prod => prod.id === productId);
}

function renderProducts() {
    const productGrid = document.getElementById('productGrid');
    const stats = document.getElementById('catalogStats');
    if (!productGrid) return;

    let filtered = [...products];

    if (currentCategory !== 'all' && currentCategory !== 'destaques') {
        filtered = filtered.filter(product => product.category === currentCategory);
    }

    if (currentCategory === 'destaques') {
        filtered = filtered.slice(0, 24);
    }

    if (currentSearch) {
        filtered = filtered.filter(product =>
            product.name.toLowerCase().includes(currentSearch) ||
            product.description.toLowerCase().includes(currentSearch) ||
            product.category.toLowerCase().includes(currentSearch)
        );
    }

    if (currentSort === 'preco-asc') {
        filtered.sort((a, b) => a.price - b.price);
    } else if (currentSort === 'preco-desc') {
        filtered.sort((a, b) => b.price - a.price);
    } else if (currentSort === 'novidade') {
        filtered.sort((a, b) => b.id - a.id);
    }

    if (stats) {
        stats.innerHTML = `Mostrando <strong>${filtered.length}</strong> peças de um catálogo com <strong>${products.length}</strong> itens.`;
    }

    if (filtered.length === 0) {
        productGrid.innerHTML = '<p class="no-products">Nenhuma peça encontrada com esses filtros.</p>';
        return;
    }

    productGrid.innerHTML = filtered.map(product => {
        const oldPrice = (product.price / (1 - product.discount / 100)).toFixed(2);
        return `
            <article class="product-card">
                <div class="product-image">
                    <span class="product-tag">-${product.discount}%</span>
                    <img src="${product.image}" alt="${product.name}" loading="lazy">
                </div>
                <div class="product-details">
                    <div class="product-meta">
                        <span class="product-badge">${catalogConfigs[product.category].label}</span>
                        <span class="product-rating"><i class="fas fa-star"></i> ${product.rating}</span>
                    </div>
                    <h3>${product.name}</h3>
                    <p class="product-description">${product.description}</p>
                    <div class="product-footer">
                        <div class="price-block">
                            <span class="price">R$ ${product.price.toFixed(2)}</span>
                            <span class="price-old">R$ ${oldPrice}</span>
                        </div>
                        <button class="btn-product" onclick="addToCart(${product.id})">Adicionar</button>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

function addToCart(product) {
    const selectedProduct = typeof product === 'number' ? getProductById(product) : product;
    if (!selectedProduct) return;

    let cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || [];
    const existingItem = cart.find(item => item.id === selectedProduct.id);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ ...selectedProduct, quantity: 1 });
    }

    localStorage.setItem('quielstyle_cart', JSON.stringify(cart));
    updateCartBadge();
    showNotification(`✓ ${selectedProduct.name} adicionado ao carrinho!`, 2000);
}

// Menu de usuário
function handleUserMenuClick(user) {
    const action = confirm(`Bem-vindo, ${user.name}!\n\nDeseja fazer logout?`);
    if (action) {
        localStorage.removeItem('quielstyle_user');
        localStorage.removeItem('quielstyle_token');
        showNotification('✓ Logout realizado com sucesso!', 2000);
        setTimeout(() => {
            location.reload();
        }, 1500);
    }
}

// ===== GERENCIAMENTO DO CARRINHO =====
function initializeCartIcon() {
    const cartIcon = document.querySelector('.cart-icon');
    updateCartBadge();

    if (cartIcon) {
        cartIcon.addEventListener('click', () => {
            window.location.href = 'checkout.php';
        });
    }
}

function updateCartBadge() {
    const cartBadge = document.querySelector('.cart-badge');
    if (!cartBadge) return;

    const cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

    cartBadge.textContent = totalItems;
    if (totalItems > 0) {
        cartBadge.style.display = 'flex';
    } else {
        cartBadge.style.display = 'none';
    }
}

// ===== NAVEGAÇÃO =====
function initializeNavigation() {
    const navLinks = document.querySelectorAll('.nav-links p');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            handleNavClick(link);
        });

        link.addEventListener('mouseenter', () => {
            link.style.color = '#000';
        });

        link.addEventListener('mouseleave', () => {
            link.style.color = '#111';
        });
    });

    window.addEventListener('scroll', updateNavbarStyle);
}

function updateNavbarStyle() {
    const nav = document.querySelector('nav');
    if (window.scrollY > 10) {
        nav.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
    } else {
        nav.style.boxShadow = 'none';
    }
}

function handleNavClick(element) {
    const clickedText = element.innerText.toLowerCase();

    element.style.opacity = '0.6';
    setTimeout(() => {
        element.style.opacity = '1';
    }, 200);

    switch (clickedText) {
        case 'masculina':
            handleCategoryClick('masculina');
            break;
        case 'feminina':
            handleCategoryClick('feminina');
            break;
        case 'infantil':
            handleCategoryClick('infantil');
            break;
        case 'acessorios':
            handleCategoryClick('acessorios');
            break;
        case 'ofertas':
            handleCategoryClick('all');
            break;
        case 'destaques':
            handleCategoryClick('destaques');
            break;
        case 'voltar':
            window.location.href = 'index.php';
            break;
    }
}

function handleCategoryClick(category) {
    currentCategory = category;
    currentSearch = '';
    if (document.getElementById('searchInput')) {
        document.getElementById('searchInput').value = '';
    }
    renderProducts();
    const label = category === 'all' ? 'todos os produtos' : category === 'destaques' ? 'destaques' : category;
    showNotification(`Mostrando ${label}`);
}

// ===== BOTÕES =====
function initializeButtons() {
    const ctaButton = document.querySelector('.cta-button');

    if (ctaButton) {
        ctaButton.addEventListener('click', handleCTAClick);
        ctaButton.addEventListener('mousedown', () => {
            ctaButton.style.transform = 'scale(0.98)';
        });
        ctaButton.addEventListener('mouseup', () => {
            ctaButton.style.transform = 'scale(1)';
        });
    }
}

function handleCTAClick() {
    const target = document.getElementById('produtos');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    showNotification('Explorando catálogo premium...', 2000);
}

// ===== SCROLL ANIMATIONS =====
function initializeScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    const contactSection = document.querySelector('.contact');
    if (contactSection) {
        contactSection.style.opacity = '0';
        contactSection.style.transform = 'translateY(30px)';
        contactSection.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        observer.observe(contactSection);
    }
}

function initializeRevealSections() {
    const sections = document.querySelectorAll('.reveal-on-scroll');
    if (!sections.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.18,
        rootMargin: '0px 0px -40px 0px'
    });

    sections.forEach(section => observer.observe(section));
}

function initializeMannequinSection() {
    const skinColor = document.getElementById('skinColor');
    const garmentColor = document.getElementById('garmentColor');
    const mannequin = document.getElementById('mannequin');
    const outfitGallery = document.getElementById('outfitGallery');
    const previewImage = document.getElementById('previewImage');
    const previewTitle = document.getElementById('previewTitle');
    const previewDesc = document.getElementById('previewDesc');
    const previewPrice = document.getElementById('previewPrice');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const mannequinShell = document.querySelector('.mannequin-shell');

    if (!skinColor || !garmentColor || !mannequin || !outfitGallery) return;

    const lookOptions = [
        { look: 'camisa', title: 'Camisa Oversized', desc: 'Modelagem ampla e confortável, perfeita para looks urbanos.', price: 'R$ 149', priceValue: 149, color: '#4f46e5', image: 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80' },
        { look: 'jaqueta', title: 'Jaqueta Premium', desc: 'Estilo urbano com acabamento sofisticado e estrutura impecável.', price: 'R$ 289', priceValue: 289, color: '#1f2937', image: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80' },
        { look: 'vestido', title: 'Vestido Midi', desc: 'Elegância leve para quem quer um visual refinado e moderno.', price: 'R$ 229', priceValue: 229, color: '#ec4899', image: 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80' },
        { look: 'calca', title: 'Calça Slim', desc: 'Silhueta elegante e versátil para o seu dia a dia.', price: 'R$ 179', priceValue: 179, color: '#2563eb', image: 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80' },
        { look: 'tenis', title: 'Tênis Street', desc: 'Conforto e presença visual para completar qualquer look.', price: 'R$ 199', priceValue: 199, color: '#0f766e', image: 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=800&q=80' }
    ];

    let selectedLook = lookOptions[0];

    function updatePreviewCard() {
        if (!previewImage || !previewTitle || !previewDesc || !previewPrice) return;
        previewImage.src = selectedLook.image;
        previewImage.alt = selectedLook.title;
        previewTitle.textContent = selectedLook.title;
        previewDesc.textContent = selectedLook.desc;
        previewPrice.textContent = selectedLook.price;
    }

    function updateMannequin() {
        mannequin.style.setProperty('--skin', skinColor.value);
        mannequin.style.setProperty('--garment', garmentColor.value || selectedLook.color);
        mannequin.setAttribute('data-look', selectedLook.look);
        updatePreviewCard();
    }

    [skinColor, garmentColor].forEach(input => {
        input.addEventListener('input', updateMannequin);
        input.addEventListener('change', updateMannequin);
    });

    outfitGallery.addEventListener('click', (event) => {
        const tile = event.target.closest('.outfit-tile');
        if (!tile) return;

        const buttons = outfitGallery.querySelectorAll('.outfit-tile');
        buttons.forEach(item => item.classList.remove('active'));
        tile.classList.add('active');

        const found = lookOptions.find(option => option.look === tile.getAttribute('data-look'));
        if (found) {
            selectedLook = found;
            updateMannequin();
        }
    });

    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', () => {
            addToCart({
                id: `look-${selectedLook.look}`,
                name: selectedLook.title,
                price: selectedLook.priceValue,
                description: selectedLook.desc,
                category: 'mannequin',
                image: selectedLook.image,
                supplier: 'QuielStyle',
                eta: 'Pronto para vestir',
                discount: 0,
                rating: '4.9',
                badge: 'Novo'
            });
            showNotification(`✓ ${selectedLook.title} adicionado ao carrinho!`);
        });
    }

    if (mannequinShell) {
        mannequinShell.addEventListener('mousemove', (event) => {
            const rect = mannequinShell.getBoundingClientRect();
            const offsetX = (event.clientX - rect.left) / rect.width - 0.5;
            const offsetY = (event.clientY - rect.top) / rect.height - 0.5;
            mannequinShell.style.setProperty('--rotate-y', `${(offsetX * 12).toFixed(1)}deg`);
            mannequinShell.style.setProperty('--rotate-x', `${(-offsetY * 10).toFixed(1)}deg`);
        });

        mannequinShell.addEventListener('mouseleave', () => {
            mannequinShell.style.setProperty('--rotate-y', '0deg');
            mannequinShell.style.setProperty('--rotate-x', '0deg');
        });
    }

    updateMannequin();
}

// ===== SMOOTH SCROLL =====
function initializeSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ===== NOTIFICAÇÕES =====
function showNotification(message, duration = 3000) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 30px;
        right: 30px;
        background-color: #111;
        color: white;
        padding: 15px 25px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        animation: slideInRight 0.3s ease-out;
    `;

    if (!document.querySelector('style[data-notification]')) {
        const style = document.createElement('style');
        style.setAttribute('data-notification', 'true');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(400px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(400px);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, duration);
}

// ===== UTILITÁRIOS =====

// Log de performance
function logPerformance() {
    if (performance && performance.timing) {
        const perfData = performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`Tempo de carregamento: ${pageLoadTime}ms`);
    }
}

// Inicializar ao carregar
window.addEventListener('load', () => {
    logPerformance();
    console.log('✓ QUIELSTYLE carregado com sucesso!');
});

// ===== FUNCTIONS DO LOGIN E CHECKOUT =====

// Alternar entre Login e Cadastro
function toggleForms(e) {
    if (e) e.preventDefault();
    document.getElementById('loginForm').style.display = 
        document.getElementById('loginForm').style.display === 'none' ? 'block' : 'none';
    document.getElementById('registerForm').style.display = 
        document.getElementById('registerForm').style.display === 'none' ? 'block' : 'none';
}

// Aplicar cupom de desconto
function applyCoupon() {
    const couponInput = document.getElementById('couponCode');
    if (!couponInput) return;

    const couponCode = couponInput.value.trim().toUpperCase();
    const validCoupons = {
        'PROMO10': 0.10,
        'PROMO20': 0.20,
        'WELCOME': 0.15
    };

    if (validCoupons[couponCode]) {
        const cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || [];
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discount = subtotal * validCoupons[couponCode];

        localStorage.setItem('quielstyle_discount', discount);
        couponInput.value = '';
        showNotification(`✓ Cupom aplicado! Desconto de R$ ${discount.toFixed(2)}`, 3000);
        updateSummary();
    } else {
        showNotification('✗ Cupom inválido', 2000);
    }
}

// Atualizar resumo do pedido
function updateSummary() {
    const cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || [];
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const shipping = subtotal > 200 ? 0 : 15.00;
    const discount = JSON.parse(localStorage.getItem('quielstyle_discount')) || 0;
    const total = subtotal + shipping - discount;

    if (document.getElementById('subtotal')) {
        document.getElementById('subtotal').textContent = `R$ ${subtotal.toFixed(2)}`;
        document.getElementById('shipping').textContent = `R$ ${shipping.toFixed(2)}`;
        document.getElementById('discount').textContent = `R$ ${discount.toFixed(2)}`;
        document.getElementById('total').textContent = `R$ ${total.toFixed(2)}`;
        document.getElementById('dropshipNote').textContent = shipping === 0
            ? 'Frete grátis pelos fornecedores parceiros'
            : 'Envio direto do fornecedor';
    }
}

// Prosseguir para checkout
function proceedCheckout() {
    const cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || [];
    const user = JSON.parse(localStorage.getItem('quielstyle_user'));

    if (cart.length === 0) {
        showNotification('Seu carrinho está vazio', 2000);
        return;
    }

    if (!user) {
        showNotification('Por favor, faça login para continuar', 2000);
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1500);
        return;
    }

    showNotification('✓ Processando pagamento...', 2000);
    setTimeout(() => {
        localStorage.removeItem('quielstyle_cart');
        localStorage.removeItem('quielstyle_discount');
        showNotification('✓ Compra realizada com sucesso!', 3000);
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 2000);
    }, 2000);
}

// Continuar comprando
function continueShopping() {
    window.location.href = 'index.php';
}

// ===== EASTER EGG =====
// Segredo da Nike: digitar "nike" para ver uma mensagem
const secretCode = [];
const konamiCode = ['n', 'i', 'k', 'e'];

document.addEventListener('keydown', (e) => {
    secretCode.push(e.key.toLowerCase());
    if (secretCode.length > konamiCode.length) {
        secretCode.splice(0, secretCode.length - konamiCode.length);
    }
    
    if (secretCode.join('').includes(konamiCode.join(''))) {
        showNotification('🏃‍♂️ Just Do It!', 4000);
        secretCode.length = 0;
    }
});

