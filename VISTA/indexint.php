<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Santa Rita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/128/6012/6012354.png">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --accent-color: #f39c12;
            --text-color: #2c3e50;
            --light-bg: #ecf0f1;
            --white: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --border-radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--light-bg);
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            box-shadow: var(--shadow);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--white) !important;
        }

        .navbar-nav .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--accent-color) !important;
            transform: translateY(-2px);
        }

        .btn {
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #c0392b 100%);
            color: var(--white);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #c0392b 0%, var(--secondary-color) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(231, 76, 60, 0.3);
        }

        .btn-light {
            background-color: var(--white);
            color: var(--primary-color);
            border: 2px solid transparent;
        }

        .btn-light:hover {
            background-color: var(--light-bg);
            border-color: var(--accent-color);
            transform: translateY(-2px);
        }

        .icon-hover {
            transition: all 0.3s ease;
        }

        .icon-hover:hover {
            transform: scale(1.1);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 50%, var(--secondary-color) 100%);
            color: var(--white);
            padding: 4rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="white" opacity="0.1"/><circle cx="10" cy="90" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .section-title {
            color: var(--primary-color);
            font-weight: bold;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
            border-radius: 2px;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-title {
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }

        .cart-badge {
            background: var(--secondary-color);
            color: var(--white);
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.8rem;
            position: absolute;
            top: -8px;
            right: -8px;
            min-width: 20px;
            text-align: center;
        }

        .cart-item {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: var(--border-radius);
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-title {
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.25rem;
        }

        .cart-item-price {
            color: var(--secondary-color);
            font-weight: 500;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-btn {
            background: var(--light-bg);
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quantity-btn:hover {
            background: var(--accent-color);
            color: var(--white);
        }

        .cart-total {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            text-align: center;
            margin-top: 1rem;
        }

        .footer {
            background: var(--primary-color);
            color: var(--white);
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }

        .footer h5 {
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .footer a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: var(--accent-color);
        }

        .social-icons a {
            display: inline-block;
            margin: 0 0.5rem;
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .social-icons a:hover {
            transform: scale(1.2);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bounce-in {
            animation: bounceIn 0.8s ease-out;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Notification Styles */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            z-index: 1050;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.error {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #c0392b 100%);
        }

        /* Cart Animation */
        .cart-animation {
            animation: cartBounce 0.3s ease;
        }

        @keyframes cartBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Product hover effects */
        .product-card {
            position: relative;
            overflow: hidden;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .product-card:hover::before {
            left: 100%;
        }

        /* Responsive improvements */
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .product-info {
                padding: 1rem;
            }
            
            .cart-item {
                padding: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-store me-2"></i>Tienda Santa Rita
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#productos">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <!-- Removed login button completely -->
                    <button id="cart-button" class="btn btn-light position-relative icon-hover">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count" class="cart-badge">0</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title fade-in">Bienvenido a la Tienda Santa Rita</h1>
                <p class="hero-subtitle slide-up">Todo lo que necesitas, lo encuentras aquí</p>
                <a href="#productos" class="btn btn-primary btn-lg bounce-in">
                    <i class="fas fa-shopping-bag me-2"></i>Ver Productos
                </a>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="productos" class="py-5">
        <div class="container">
            <h2 class="section-title">Nuestros Productos</h2>
            <div class="row" id="products-container">
                <!-- Products will be loaded here by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title">Contacto</h2>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i>Dirección</h5>
                                    <p>Calle Principal 123<br>Ciudad, País</p>
                                    
                                    <h5><i class="fas fa-phone me-2 text-primary"></i>Teléfono</h5>
                                    <p>+1 234 567 8900</p>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-envelope me-2 text-primary"></i>Email</h5>
                                    <p>info@santarita.com</p>
                                    
                                    <h5><i class="fas fa-clock me-2 text-primary"></i>Horarios</h5>
                                    <p>Lun - Vie: 9:00 AM - 6:00 PM<br>Sáb: 9:00 AM - 2:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Santa Rita</h5>
                    <p>Todo lo que necesitas, lo encuentras aquí</p>
                </div>
                <div class="col-md-4">
                    <h5>Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#productos">Productos</a></li>
                        <li><a href="#contacto">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Síguenos</h5>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 Santa Rita. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">
                        <i class="fas fa-shopping-cart me-2"></i>Carrito de Compras
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="cart-items">
                        <!-- Cart items will be loaded here -->
                    </div>
                    <div id="cart-total" class="cart-total d-none">
                        <h4>Total: $<span id="total-amount">0.00</span></h4>
                        <button class="btn btn-primary btn-lg w-100 mt-3">
                            <i class="fas fa-credit-card me-2"></i>Proceder al Pago
                        </button>
                    </div>
                    <div id="empty-cart" class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Tu carrito está vacío</h5>
                        <p class="text-muted">Agrega algunos productos para comenzar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sample products data
        const products = [
            {
                id: 1,
                name: "Galletas",
                price: 29.99,
                image: "https://unidrogas.vtexassets.com/arquivos/ids/380538/7702025182190.jpg?v=638417139514800000",
                description: "Descripción del producto premium de alta calidad."
            },
            {
                id: 2,
                name: "Gaseosas",
                price: 39.99,
                image: "https://cdn.inoutdelivery.com/cinecolombia.inoutdelivery.com/sm/1588184270759-gaseosas-300.jpg",
                description: "Producto especial con características únicas."
            },
            {
                id: 3,
                name: "Huevos",
                price: 49.99,
                image: "data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxMSEhUTExMWFRUVGBgVGRYYFxcWFhcSFRUWFhcVFRUZHSggGB0lHRYVIjEhJSkrLi4uGB8zODMtNygtLisBCgoKDg0OGxAQGy0lHyUtLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIAOEA4QMBEQACEQEDEQH/xAAbAAEAAgMBAQAAAAAAAAAAAAAABQYDBAcCAf/EAEAQAAEDAgQDBQUDCwMFAAAAAAEAAhEDBAUSITEGQVETMmFxgSKRobHBYtHhBxQjQlJygpLS8PEVJMIWM1Oisv/EABoBAQADAQEBAAAAAAAAAAAAAAACAwQBBQb/xAAqEQEAAgIBBAMBAAICAgMAAAAAAQIDESEEEhMxQVFhInGxgcEUIyQykf/aAAwDAQACEQMRAD8A7igICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICASgICAgICAgICAgICAgICAgicbxQ0/YZ3jqT0H3rJ1PUdn819tfTdP3/wBW9KvcYtWaZFR0+Zj3bLzv/IyRPt6UdPjmNahY+G8eFwC10Co3Ujk4ftD6r0+nzxkjU+3mdT084p3HpsYzinZANbq8/AdVzqeo8fEezpun8nM+lYu8VrAz2jh6/RebbqMkTvb06dPjmNaSnDfEnau7KpGf9V22aOR8Vu6XqvJ/NvbD1XSeOO6vpO3dzk0G5WjNl7OI9suPH3f4RVxd1N8xWK2a/vbXXFT6esLxrM/s6m57p6noVfg6juntsrzdN2x3VSGI3wpDq47D6lW580Y4/VOHDOSfxA3OKVd85HuXn26nJ72316fH602cD4h7R/ZVIDj3XbZo5EdVq6fqu+e23tR1PSdkd1fSVxG87MfaO33q3Pm8cce2fDi75/EFdPc4ZiZXm2ta3MvQpEV4hoWuOOt3jMSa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",
                description: "Producto exclusivo de edición limitada."
            },
            {
                id: 4,
                name: "Leche",
                price: 59.99,
                image: "https://supermercadocomunal.com/verbenal/6097-large_default/leche-santo-domingo-entera-1000-ml.jpg",
                description: "Producto deluxe con acabados premium."
            },
            {
                id: 5,
                name: "Arroz",
                price: 69.99,
                image: "https://mercadomadrid.com.co/9403-superlarge_default_2x/arroz-diana-500gr.jpg",
                description: "Producto elite para clientes exigentes."
            },
            {
                id: 6,
                name: "Cepillos de Dientes",
                price: 79.99,
                image: "https://acdn.mitiendanube.com/stores/002/197/755/products/vn00822a1-4d994a244d31dacceb16600552278880-1024-1024.png",
                description: "Producto master con tecnología avanzada."
            }
        ];

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // DOM elements
        const productsContainer = document.getElementById('products-container');
        const cartButton = document.getElementById('cart-button');
        const cartCount = document.getElementById('cart-count');
        const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const emptyCart = document.getElementById('empty-cart');
        const totalAmount = document.getElementById('total-amount');

        // Load products
        function loadProducts() {
            productsContainer.innerHTML = '';
            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'col-md-4 mb-4';
                productCard.innerHTML = `
                    <div class="product-card fade-in">
                        <img src="${product.image}" alt="${product.name}" class="product-image">
                        <div class="product-info">
                            <h5 class="product-title">${product.name}</h5>
                            <p class="text-muted">${product.description}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">$${product.price}</span>
                                <button class="btn btn-primary" onclick="addToCart(${product.id})">
                                    <i class="fas fa-cart-plus me-1"></i>Agregar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                productsContainer.appendChild(productCard);
            });
        }

        // Add to cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ ...product, quantity: 1 });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI();
            showNotification('Producto agregado al carrito', 'success');
            
            // Add animation to cart button
            cartButton.classList.add('cart-animation');
            setTimeout(() => cartButton.classList.remove('cart-animation'), 300);
        }

        // Remove from cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartUI();
            updateCartModal();
            showNotification('Producto eliminado del carrito', 'error');
        }

        // Update quantity
        function updateQuantity(productId, change) {
            const item = cart.find(item => item.id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                    return;
                }
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartUI();
                updateCartModal();
            }
        }

        // Update cart UI
        function updateCartUI() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;
            cartCount.style.display = totalItems > 0 ? 'block' : 'none';
        }

        // Update cart modal
        function updateCartModal() {
            if (cart.length === 0) {
                cartItems.innerHTML = '';
                cartTotal.classList.add('d-none');
                emptyCart.classList.remove('d-none');
                return;
            }

            emptyCart.classList.add('d-none');
            cartTotal.classList.remove('d-none');

            cartItems.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                total += item.price * item.quantity;
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.name}</div>
                        <div class="cart-item-price">$${item.price}</div>
                    </div>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="mx-2">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button class="btn btn-outline-danger btn-sm" onclick="removeFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                cartItems.appendChild(cartItem);
            });

            totalAmount.textContent = total.toFixed(2);
        }

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                ${message}
            `;
            document.body.appendChild(notification);

            setTimeout(() => notification.classList.add('show'), 100);
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => document.body.removeChild(notification), 300);
            }, 3000);
        }

        // Event listeners
        cartButton.addEventListener('click', () => {
            updateCartModal();
            cartModal.show();
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            loadProducts();
            updateCartUI();
        });

        // Smooth scrolling for navigation links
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
    </script>
</body>
</html>
