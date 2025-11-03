<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Pedido - Sistema de Gestión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="description" content="Crear nuevo pedido en el Sistema de Gestión">
    <meta name="theme-color" content="#1e3a8a">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📦</text></svg>">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e3a8a;
            --primary-dark: #dc2626;
            --primary-light: #1e3a8a;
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
            --gradient: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            min-height: 100vh;
            line-height: 1.6;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .form-container {
            background: var(--background);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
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

        .form-header {
            background: var(--gradient);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .form-header > * {
            position: relative;
            z-index: 1;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .form-body {
            padding: 2rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--background);
            color: var(--text-primary);
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
            transform: translateY(-1px);
        }

        .form-select {
            cursor: pointer;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            width: 100%;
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
            background: var(--gradient);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30, 58, 138, 0.3);
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            margin-top: 1rem;
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .form-header {
                padding: 1.5rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
            
            .form-body {
                padding: 1.5rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1 class="form-title">📦 Nuevo Pedido</h1>
            <p class="form-subtitle">Crear un nuevo pedido en el sistema</p>
        </div>
        
        <div class="form-body">
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="cantidad">📊 Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" class="form-input" required min="1" placeholder="Ingrese la cantidad">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="domicilio">🚚 Pedido a Domicilio</label>
                        <select id="domicilio" name="domicilio" class="form-select">
                            <option value="S">Sí</option>
                            <option value="N">No</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="estado">📋 Estado</label>
                        <select id="estado" name="estado" class="form-select">
                            <option value="Pendiente">Pendiente</option>
                            <option value="En proceso">En proceso</option>
                            <option value="Cancelado">Cancelado</option>
                            <option value="Entregado">Entregado</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="idProducto">🛍️ Producto</label>
                        <select id="idProducto" name="idProducto" class="form-select">
                            <?php
                            $productos = $conn->query("SELECT * FROM Producto");
                            while($p = $productos->fetch_assoc()){
                                echo "<option value='{$p['idProducto']}'>{$p['nombreProducto']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="idUsuario">👤 Cliente</label>
                        <select id="idUsuario" name="idUsuario" class="form-select">
                            <?php
                            $clientes = $conn->query("SELECT u.idUsuario, u.nombreUsuario 
                                                      FROM Usuario u JOIN Cliente c ON u.idUsuario=c.idUsuario");
                            while($c = $clientes->fetch_assoc()){
                                echo "<option value='{$c['idUsuario']}'>{$c['nombreUsuario']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="observaciones">📝 Observaciones</label>
                        <input type="text" id="observaciones" name="observaciones" class="form-input" placeholder="Observaciones adicionales (opcional)">
                    </div>
                </div>
                
                <button type="submit" name="guardar" class="btn btn-primary">
                    💾 Guardar Pedido
                </button>
                
                <a href="index.php" class="btn btn-secondary">
                    ← Volver a la Lista
                </a>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animación de entrada para los campos del formulario
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                group.style.animation = `slideInUp 0.6s ease-out ${index * 0.1}s forwards`;
            });
            
            // Efecto de focus mejorado
            const inputs = document.querySelectorAll('.form-input, .form-select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });

        @keyframes slideInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </script>
</body>
</html>

<?php
if(isset($_POST['guardar'])){
    $cantidad = $_POST['cantidad'];
    $obs = $_POST['observaciones'];
    $domicilio = $_POST['domicilio'];
    $estado = $_POST['estado'];
    $idProducto = $_POST['idProducto'];
    $idUsuario = $_POST['idUsuario'];
    
    $valor = 5000 * $cantidad; // valor referencial, puedes mejorarlo con lógica real
    
    $sql = "INSERT INTO Pedido(fechaPedido,horaPedido,cantidadPedido,observacionesPedido,
            valorTotalPedido,totalPedido,pedidoDomicilio,estadoPedido,idProducto,idUsuario)
            VALUES (NOW(), HOUR(NOW()), '$cantidad', '$obs', '$valor', '$valor',
            '$domicilio','$estado','$idProducto','$idUsuario')";
    
    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
