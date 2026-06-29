// ===== QUIELSTYLE - JavaScript Premium =====

// Inicializar ao carregamento da página
document.addEventListener('DOMContentLoaded', () => {
    initializeNavigation();
    initializeButtons();
    initializeScrollAnimations();
    initializeSmoothScroll();
    initializeUserStatus();
    initializeCartIcon();
    renderProducts();
});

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

// ===== PRODUTOS =====
const products = [
    {
        id: 1,
        name: 'kit 3 regata americana gringa premium ribana style street trap maromba academia carnaval',
        category: 'masculina',
        price: 89.90,
        image: "camisa.webp",
        supplier: 'Moda Global',
        eta: '15-30 dias'
    },
    {
        id: 2,
        name: 'Calça Baggy Denim',
        category: 'masculina',
        price: 159.90,
        image: "calçaBag.webp", 
        supplier: 'Denim Dropship',
        eta: '15-30 dias'
    },
    {
        id: 3,
        name: 'Calça Jeans Masculina Balão Reto Baggy Premium Streetwear Oversized Rapper Ganga Estilo Skatista Folgadas',
        category: 'masculina',
        price: 75.00,
        image: "calçaJeans.webp",
        supplier: 'Beleza da Estação',
        eta: '15-30 dias'
    },
    {
        id: 4,
        name: 'Calça Jeans Masculina Balão Reto Baggy Premium Streetwear Oversized Rapper Ganga Estilo Skatista Folgadas',
        category: 'feminina',
        price: 160.00,
        image: 'calçaFeminina.webp',
        supplier: 'Estilo Dropship',
        eta: '15-30 dias'
    },
    {
        id: 5,
        name: '2 peças/Conjunto Óculos de Ciclismo Futurísticos Y2K, Óculos Esportivos Unissex Punk Hip Hop Adequados para Dirigir, Passeios Diários, Corrida, Caminhada e Atividades na Praia',
        category: 'acessorios',
        price: 79.90,
        image: 'oculos.webp',
        supplier: 'acessorios',
        eta: '15-30 dias'
    },
    {
        id: 6,
        name: 'Calças Retas Casuais Vintage Coin de Ajuste Relaxado de Alta Qualidade para Homens',
        category: 'masculina',
        price: 199.90,
        image: 'calcaSocial.webp',
        supplier: 'Dropship Masculino',
        eta: '15-30 dias'
    }
];

function getProductById(productId) {
    return products.find(prod => prod.id === productId);
}

function renderProducts(category = 'all') {
    const productGrid = document.getElementById('productGrid');
    if (!productGrid) return;

    const filtered = category === 'all'
        ? products
        : category === 'destaques'
            ? products.slice(0, 4)
            : products.filter(product => product.category === category);

    if (filtered.length === 0) {
        productGrid.innerHTML = '<p class="no-products">Nenhum produto encontrado para essa categoria.</p>';
        return;
    }

    productGrid.innerHTML = filtered.map(product => `
        <article class="product-card">
            <div class="product-image">
                <img src="${product.image}" alt="${product.name}" loading="lazy">
            </div>
            <div class="product-details">
                <div class="product-meta">
                    <span class="product-badge">${product.category}</span>
                    <span class="product-supplier">${product.supplier}</span>
                </div>
                <h3>${product.name}</h3>
                <p class="product-eta">Entrega estimada: ${product.eta}</p>
                <div class="product-footer">
                    <span class="price">R$ ${product.price.toFixed(2)}</span>
                    <button class="btn-product" onclick="addToCart(${product.id})">Adicionar ao carrinho</button>
                </div>
            </div>
        </article>
    `).join('');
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
    const cartBadge = document.querySelector('.cart-badge');

    // Atualizar badge do carrinho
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
    
    // Adicionar scroll listener para efeito navbar
    window.addEventListener('scroll', updateNavbarStyle);
}

// Atualizar estilo da navbar ao scroll
function updateNavbarStyle() {
    const nav = document.querySelector('nav');
    if (window.scrollY > 10) {
        nav.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
    } else {
        nav.style.boxShadow = 'none';
    }
}

// Manipular clique na navegação
function handleNavClick(element) {
    const clickedText = element.innerText.toLowerCase();
    console.log(`Navegando para: ${clickedText}`);
    
    // Efeito visual de clique
    element.style.opacity = '0.6';
    setTimeout(() => {
        element.style.opacity = '1';
    }, 200);
    
    // Aqui você pode adicionar redirecionamento ou filtros
    switch(clickedText) {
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
            window.location.href = 'index.html';
            break;
    }
}

// Manipular clique de categoria
function handleCategoryClick(category) {
    console.log(`Categoria selecionada: ${category}`);
    renderProducts(category);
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

// Manipular clique no botão CTA
function handleCTAClick() {
    const target = document.getElementById('produtos');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    showNotification('Explorando coleção dropshipping...', 2000);
}

// ===== SCROLL ANIMATIONS =====
function initializeScrollAnimations() {
    // Observer para animar elementos ao scrollar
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
    
    // Observar seção de contato
    const contactSection = document.querySelector('.contact');
    if (contactSection) {
        contactSection.style.opacity = '0';
        contactSection.style.transform = 'translateY(30px)';
        contactSection.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        observer.observe(contactSection);
    }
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
    // Criar elemento de notificação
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
    
    // Adicionar animação ao documento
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
    
    // Remover notificação após duração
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
            window.location.href = 'index.html';
        }, 2000);
    }, 2000);
}

// Continuar comprando
function continueShopping() {
    window.location.href = 'index.html';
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

