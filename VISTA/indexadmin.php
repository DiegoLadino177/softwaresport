<?php
session_start();
if (!isset($_SESSION['idUsuario']) || $_SESSION['rol'] != 1) {
    // Si no está logueado o no es administrador, volver al login
    header("Location: login.php");
    exit();
}

include "../MODELO/connection.php";

$sql = "SELECT idUsuario, nombreUsuario, apellidoUsuario, correoUsuario 
        FROM Usuario";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Gestión de Usuarios</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="description" content="Panel de administración del Sistema de Gestión">
    <meta name="theme-color" content="#1e3a8a 0%">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'></text></svg>">
    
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

        .table-container {
            background: var(--background);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .table-container:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem;
            border-bottom: 1px solid var(--border);
            background: linear-gradient(135deg, var(--surface), var(--background));
        }

        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Agregando estilos para el grupo de botones de acciones */
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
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

        .btn-secondary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
        }

        /* Agregando estilos para el botón de PDF */
        .btn-pdf {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
        }

        .btn-pdf:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(239, 68, 68, 0.3);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        .data-table thead {
            background: linear-gradient(135deg, var(--surface), #10b981);
        }

        .data-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--text-primary);
            border-bottom: 2px solid var(--border);
            position: relative;
        }

        .data-table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .data-table th:hover::after {
            width: 100%;
        }

        .data-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .data-table tbody tr {
            transition: all 0.3s ease;
        }

        .data-table tbody tr:hover {
            background: linear-gradient(135deg, var(--surface), rgba(99, 102, 241, 0.05));
            transform: scale(1.01);
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            align-items: center;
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

        .user-id {
            font-weight: 600;
            color: var(--primary);
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(99, 102, 241, 0.05));
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .user-email {
            color: var(--text-muted);
            font-size: 0.9rem;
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
            
            .table-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            /* Responsive para los botones de acción */
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .data-table {
                font-size: 0.85rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        /* Animaciones adicionales */
        .data-table tbody tr {
            animation: slideInRow 0.3s ease-out;
        }

        @keyframes slideInRow {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">📊 Panel de Administración</h1>
            <p class="dashboard-subtitle">
                Bienvenido, <strong><?php echo $_SESSION['nombre'] . ' ' . $_SESSION['apellido']; ?></strong>
            </p>
           <div class="dashboard-actions">
    <a href="../CONTROLADOR/logout.php" class="logout-link">🚪 Cerrar Sesión</a>
    <a href="../CRUD_DOMICILIARIO-DOMICILIO/index.php" class="logout-link">Gestionar Domicilio-Domiciliario</a>
    <a href="../CRUD_PEDIDO-PRODUCTO/index.php" class="logout-link">Gestionar Pedido-Producto</a>
    <a href="../CRUD_ROL/index.php" class="logout-link">Gestionar Roles</a>
    <a href="../CRUD_PRODUCTO/index.php" class="logout-link">Gestionar Productos</a>
    <a href="../CRUD_PEDIDO/index.php" class="logout-link">Gestionar Pedidos</a>
    <a href="../CRUD_DOMICILIO/index.php" class="logout-link">Gestionar Domicilios</a>  
</div>


        </div>
        <div class="table-container">
            <div class="table-header">
                <h2 class="table-title">👥 Gestión de Usuarios</h2>
                <!-- Agregando botón para generar reporte PDF -->
                <div class="header-actions">
                    <a href="generate_pdf_report.php" class="btn btn-pdf" target="_blank">
                        📄 Generar Reporte PDF
                    </a>
                    <a href="../MODELO/insert_user.php" class="btn btn-secondary">
                        ➕ Agregar Usuario
                    </a>
                </div>
            </div>
            
            <?php if ($result->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo Electrónico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <span class="user-id">
                                #<?php echo $row['idUsuario']; ?>
                            </span>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['nombreUsuario']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($row['apellidoUsuario']); ?></td>
                        <td>
                            <span class="user-email">
                                <?php echo htmlspecialchars($row['correoUsuario']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a 
                                    href="../MODELO/edit_user.php?id=<?php echo $row['idUsuario']; ?>" 
                                    class="btn btn-outline btn-sm"
                                >
                                    ✏️ Editar
                                </a>
                                <a 
                                    href="../MODELO/delete_user.php?id=<?php echo $row['idUsuario']; ?>" 
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?')"
                                >
                                    🗑️ Eliminar
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <h3>📭 No hay usuarios registrados</h3>
                <p>Comienza agregando el primer usuario al sistema.</p>
                <a href="../MODELO/insert_user.php" class="btn btn-secondary" style="margin-top: 1.5rem;">
                    ➕ Agregar Primer Usuario
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animación de entrada para las filas de la tabla
            const rows = document.querySelectorAll('.data-table tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Confirmación mejorada para eliminar
            const deleteButtons = document.querySelectorAll('.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const userName = this.closest('tr').querySelector('td:nth-child(2)').textContent.trim();
                    const confirmed = confirm(`⚠️ ¿Estás seguro de que deseas eliminar al usuario "${userName}"?\n\nEsta acción no se puede deshacer.`);
                    
                    if (confirmed) {
                        // Agregar efecto de carga
                        this.innerHTML = '⏳ Eliminando...';
                        this.style.opacity = '0.6';
                        this.style.pointerEvents = 'none';
                        
                        // Redirigir después de un breve delay
                        setTimeout(() => {
                            window.location.href = this.href;
                        }, 500);
                    }
                });
            });
            
            const pdfButton = document.querySelector('.btn-pdf');
            if (pdfButton) {
                pdfButton.addEventListener('click', function(e) {
                    // Agregar efecto de carga
                    const originalText = this.innerHTML;
                    this.innerHTML = '⏳ Generando PDF...';
                    this.style.opacity = '0.8';
                    
                    // Restaurar el texto después de un delay
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.opacity = '1';
                    }, 2000);
                });
            }
            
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
        });
    </script>
</body>
</html>
