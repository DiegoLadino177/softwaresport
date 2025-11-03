<?php
include "connection.php";

$id = $_GET['id'];
$sql = "SELECT * FROM Usuario WHERE idUsuario=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $estado = $_POST['estado'];

    $sql = "UPDATE Usuario SET 
            nombreUsuario='$nombre', 
            apellidoUsuario='$apellido',
            telefonoUsuario='$telefono',
            correoUsuario='$correo',
            direccionUsuario='$direccion',
            estadoUsuario='$estado'
            WHERE idUsuario=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../VISTA/indexadmin.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <!-- Added Bootstrap 5, Google Fonts, and Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #10b981;
            --secondary-color: #10b981;
            --accent-color: #1e3a8a;
            --text-dark: #2d3748;
            --text-light: #718096;
            --bg-light: #f7fafc;
            --white: #ffffff;
            --shadow: 0 10px 25px rgba(0,0,0,0.1);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            min-height: 100vh;
            line-height: 1.6;
            color: var(--text-primary);
        }

        .container {
            padding: 2rem 0;
        }

        .form-card {
            background: var(--white);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 3rem;
            margin: 2rem auto;
            max-width: 600px;
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-5px);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--text-light);
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--bg-light);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: var(--white);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background: var(--text-light);
            border: none;
            border-radius: 12px;
            padding: 0.5rem 1.5rem;
            color: var(--white);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .btn-secondary:hover {
            background: var(--text-dark);
            color: var(--white);
            transform: translateY(-2px);
        }

        .icon {
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .form-card {
                margin: 1rem;
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <!-- Added back button with modern styling -->
                <a href="../VISTA/indexadmin.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver a la lista
                </a>
                
                <!-- Created modern form card with styling -->
                <div class="form-card">
                    <div class="form-header">
                        <h1><i class="fas fa-user-edit icon"></i> Editar Usuario</h1>
                        <p>Actualiza la información del usuario</p>
                    </div>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user icon"></i>
                                        Nombre
                                    </label>
                                    <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($user['nombreUsuario']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user icon"></i>
                                        Apellido
                                    </label>
                                    <input type="text" name="apellido" class="form-control" value="<?php echo htmlspecialchars($user['apellidoUsuario']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-phone icon"></i>
                                        Teléfono
                                    </label>
                                    <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($user['telefonoUsuario']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-envelope icon"></i>
                                        Correo
                                    </label>
                                    <input type="email" name="correo" class="form-control" value="<?php echo htmlspecialchars($user['correoUsuario']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt icon"></i>
                                Dirección
                            </label>
                            <input type="text" name="direccion" class="form-control" value="<?php echo htmlspecialchars($user['direccionUsuario']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-toggle-on icon"></i>
                                Estado
                            </label>
                            <select name="estado" class="form-control" required>
                                <option value="Activo" <?php echo ($user['estadoUsuario'] == 'Activo') ? 'selected' : ''; ?>>Activo</option>
                                <option value="Inactivo" <?php echo ($user['estadoUsuario'] == 'Inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Actualizar Usuario
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Added Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>