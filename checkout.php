<?php
session_start();
?><!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Carrinho - QUIELSTYLE</title>
</head>
<body>
    <nav>
        <div class="nav-brand" onclick="window.location.href='index.php'">QUIELSTYLE</div>
        <div class="nav-links">
            <p onclick="window.location.href='index.php'">Voltar</p>
        </div>
        <div class="nav-icons">
            <div class="nav-icon user-icon" onclick="window.location.href='login.php'" title="Minha Conta">
                <i class="fas fa-user-circle"></i>
                <span class="user-status">Login</span>
            </div>
        </div>
    </nav>

    <section class="checkout-section">
        <div class="checkout-container">
            <div class="cart-items">
                <h1>Seu Carrinho</h1>
                <p class="cart-subtitle">Revise seus itens antes de finalizar</p>

                <div class="items-list" id="cartItemsList">
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Seu carrinho está vazio</p>
                        <a href="index.php" class="btn-continue">Continuar Comprando</a>
                    </div>
                </div>
            </div>

            <div class="order-summary">
                <h2>Resumo do Pedido</h2>

                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span id="subtotal">R$ 0,00</span>
                </div>

                <div class="summary-item">
                    <span>Frete:</span>
                    <span id="shipping">R$ 0,00</span>
                </div>

                <div class="summary-item">
                    <span>Desconto:</span>
                    <span id="discount" class="discount">R$ 0,00</span>
                </div>

                <div class="summary-item dropship-note">
                    <span>Envio Dropshipping:</span>
                    <span id="dropshipNote">Direto do fornecedor</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-item total">
                    <span>Total:</span>
                    <span id="total">R$ 0,00</span>
                </div>

                <div class="coupon-section">
                    <input type="text" id="couponCode" placeholder="Digite seu código de desconto" class="coupon-input">
                    <button type="button" onclick="applyCoupon()" class="btn-coupon">Aplicar</button>
                </div>

                <button type="button" onclick="proceedCheckout()" class="btn-checkout">
                    <i class="fas fa-lock"></i> Finalizar Compra
                </button>

                <button type="button" onclick="continueShopping()" class="btn-continue-shopping">
                    <i class="fas fa-arrow-left"></i> Continuar Comprando
                </button>

                <div class="payment-methods">
                    <h3>Formas de Pagamento</h3>
                    <div class="method">
                        <i class="fas fa-credit-card"></i>
                        <span>Cartão de Crédito</span>
                    </div>
                    <div class="method">
                        <i class="fas fa-mobile-alt"></i>
                        <span>PIX</span>
                    </div>
                    <div class="method">
                        <i class="fas fa-university"></i>
                        <span>Boleto</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="arte.js"></script>
    <script>
        const sampleCart = [
            {
                id: 1,
                name: 'kit 3 regata americana gringa premium ribana style street trap maromba academia carnaval',
                price: 89.90,
                quantity: 1,
                image: '👕'
            },
            {
                id: 2,
                name: 'Calça Baggy Denim',
                price: 159.90,
                quantity: 1,
                image: '👖'
            }
        ];

        document.addEventListener('DOMContentLoaded', () => {
            loadCart();
            updateSummary();
        });

        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || sampleCart;
            const cartItemsList = document.getElementById('cartItemsList');

            if (cart.length === 0) {
                cartItemsList.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Seu carrinho está vazio</p>
                        <a href="index.php" class="btn-continue">Continuar Comprando</a>
                    </div>
                `;
                updateSummary();
                return;
            }

            cartItemsList.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div class="item-image">${item.image && item.image.includes('.') ? `<img src="${item.image}" alt="${item.name}">` : item.image}</div>
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <p>R$ ${item.price.toFixed(2)}</p>
                        <p class="item-supplier">Fornecedor: ${item.supplier || 'Parceiro Dropship'}</p>
                        <p class="item-eta">Entrega: ${item.eta || '10-20 dias'}</p>
                    </div>
                    <div class="item-quantity">
                        <button onclick="updateQuantity('${item.id}', -1)">-</button>
                        <input type="number" value="${item.quantity}" readonly>
                        <button onclick="updateQuantity('${item.id}', 1)">+</button>
                    </div>
                    <div class="item-total">
                        R$ ${(item.price * item.quantity).toFixed(2)}
                    </div>
                    <button onclick="removeItem('${item.id}')" class="btn-remove">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `).join('');

            updateSummary();
        }

        function updateQuantity(itemId, change) {
            let cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || sampleCart;
            const normalizedId = String(itemId);
            const item = cart.find(i => String(i.id) === normalizedId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    cart = cart.filter(i => String(i.id) !== normalizedId);
                }
                localStorage.setItem('quielstyle_cart', JSON.stringify(cart));
                loadCart();
            }
        }

        function removeItem(itemId) {
            let cart = JSON.parse(localStorage.getItem('quielstyle_cart')) || sampleCart;
            const normalizedId = String(itemId);
            cart = cart.filter(i => String(i.id) !== normalizedId);
            localStorage.setItem('quielstyle_cart', JSON.stringify(cart));
            loadCart();
            showNotification('Produto removido do carrinho', 2000);
        }
    </script>
</body>
</html>
