<?php
session_start();
require_once "conexion.php";

$carrito = $_SESSION['carrito'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Tu Selección</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="description" content="Carrito de compras del Sistema de Gestión">
    <meta name="theme-color" content="#1e3a8a 0%">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛒</text></svg>">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e3a8a 0%;
            --primary-dark: #dc2626 100%;
            --primary-light: #1e3a8a 0%
            --secondary: #f1f5f9;
            --accent: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --background: #ffffff;
            --surface: #f8fafc;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #10b981 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            min-height: 100vh;
            line-height: 1.6;
            color: var(--text-primary);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dashboard-header {
            background: var(--gradient);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .dashboard-header > * {
            position: relative;
            z-index: 1;
        }

        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .dashboard-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }

        .dashboard-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .logout-link {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .logout-link:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .cart-container {
            background: var(--background);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .cart-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, var(--surface), var(--background));
        }

        .cart-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .cart-items {
            padding: 2rem;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 1rem;
            background: var(--surface);
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: linear-gradient(135deg, var(--surface), rgba(16, 185, 129, 0.05));
            transform: translateX(5px);
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .item-quantity {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .quantity-badge {
            background: linear-gradient(135deg, var(--accent), #059669);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .checkout-section {
            padding: 2rem;
            border-top: 1px solid var(--border);
            background: linear-gradient(135deg, var(--surface), var(--background));
        }

        .checkout-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
        }

        .form-textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
            transition: all 0.3s ease;
            background: var(--background);
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #059669);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #1e3a8a, #dc2626);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            color: var(--text-muted);
        }

        .empty-state h3 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: var(--text-secondary);
        }

        .empty-state p {
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .dashboard-header {
                padding: 2rem 1.5rem;
            }
            
            .dashboard-title {
                font-size: 2rem;
            }
            
            .cart-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .cart-item {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }
            
            .dashboard-actions {
                flex-direction: column;
                width: 100%;
            }
        }

        /* Animaciones adicionales */
        .cart-item {
            animation: slideInItem 0.3s ease-out;
        }

        @keyframes slideInItem {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">🛒 Tu Carrito</h1>
            <p class="dashboard-subtitle">
                Revisa los productos seleccionados y procede con tu pedido
            </p>
            <div class="dashboard-actions">
                <a href="panelCliente.php" class="logout-link">⬅ Volver a productos</a>
            </div>
        </div>

        <div class="cart-container">
            <div class="cart-header">
                <h2 class="cart-title">📦 Productos en tu carrito</h2>
            </div>

            <?php if (empty($carrito)): ?>
                <div class="empty-state">
                    <h3>🛒 Tu carrito está vacío</h3>
                    <p>No tienes productos en el carrito. Explora nuestros productos y agrega los que necesites.</p>
                    <a href="panelCliente.php" class="btn btn-secondary">
                        🛍️ Explorar productos
                    </a>
                </div>
            <?php else: ?>
                <div class="cart-items">
                    <?php foreach ($carrito as $idProducto => $cantidad): 
                        $idProducto = (int)$idProducto; 
                        $cantidad = (int)$cantidad;

                        if ($idProducto > 0) {
                            $sql = "SELECT nombreProducto FROM Producto WHERE idProducto=$idProducto";
                            $res = $conexion->query($sql);
                            $producto = $res ? $res->fetch_assoc() : null;
                        } else {
                            $producto = null;
                        }
                    ?>
                        <div class="cart-item">
                            <div class="item-info">
                                <?php if ($producto): ?>
                                    <div class="item-name"><?= htmlspecialchars($producto['nombreProducto']) ?></div>
                                    <div class="item-quantity">Producto disponible</div>
                                <?php else: ?>
                                    <div class="item-name">Producto no encontrado</div>
                                    <div class="item-quantity">ID: <?= $idProducto ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="quantity-badge">
                                Cantidad: <?= $cantidad ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="checkout-section">
                    <form method="POST" action="pedidoController.php" class="checkout-form">
                        <div class="form-group">
                            <label for="observaciones" class="form-label">📝 Observaciones (opcional)</label>
                            <textarea 
                                name="observaciones" 
                                id="observaciones"
                                class="form-textarea"
                                placeholder="Agrega cualquier observación especial para tu pedido..."
                            ></textarea>
                        </div>
                        <button type="submit" name="realizarPedido" class="btn btn-primary">
                            ✅ Generar Pedido
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animación de entrada para los elementos del carrito
            const items = document.querySelectorAll('.cart-item');
            items.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Efecto hover mejorado para botones
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Validación y efecto de envío del formulario
            const checkoutForm = document.querySelector('.checkout-form');
            if (checkoutForm) {
                checkoutForm.addEventListener('submit', function(e) {
                    const button = this.querySelector('button[type="submit"]');
                    const originalText = button.innerHTML;
                    
                    // Confirmación del pedido
                    const confirmed = confirm('🛒 ¿Estás seguro de que deseas generar este pedido?\n\nUna vez confirmado, se procesará tu solicitud.');
                    
                    if (confirmed) {
                        // Efecto de carga en el botón
                        button.innerHTML = '⏳ Procesando pedido...';
                        button.style.opacity = '0.8';
                        button.disabled = true;
                        
                        // Permitir que el formulario se envíe
                        setTimeout(() => {
                            // El formulario se enviará normalmente
                        }, 500);
                    } else {
                        e.preventDefault();
                    }
                });
            }

            // Efecto de contador de productos
            const quantityBadges = document.querySelectorAll('.quantity-badge');
            quantityBadges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1)';
                });
                
                badge.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>
