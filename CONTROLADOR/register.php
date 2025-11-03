<?php
session_start();
include "../MODELO/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $correo   = $_POST['correo'];
    $clave    = $_POST['clave'];
    $numDoc   = $_POST['numDoc'];
    $direccion= $_POST['direccion'];
    $rol      = $_POST['rol'];

    // Insertar en la tabla Usuario
    $sql = "INSERT INTO Usuario (nombreUsuario, apellidoUsuario, telefonoUsuario, correoUsuario, claveUsuario, numDocUsuario, direccionUsuario, clave2Usuario, estadoUsuario, idRol) 
            VALUES ('$nombre', '$apellido', '$telefono', '$correo', '$clave', '$numDoc', '$direccion', '$clave', 'Activo', '$rol')";

    if ($conn->query($sql) === TRUE) {
        $success = "¡Registro exitoso! Redirigiendo al login...";
        header("refresh:2;url=../VISTA/login.php");
    } else {
        $error = "Error al registrar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Sistema de Gestión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="description" content="Crea tu cuenta en el Sistema de Gestión">
    <meta name="theme-color" content="#10b981">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👤</text></svg>">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --primary-light: #34d399;
            --secondary: #f0fdf4;
            --accent: #3b82f6;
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
            --gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
            line-height: 1.6;
        }

        .register-container {
            max-width: 600px;
            margin: 0 auto;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            background: var(--background);
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            padding: 3rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .register-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .register-subtitle {
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 400;
        }

        .message {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            font-weight: 500;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .error-message {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .success-message {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1px solid #bbf7d0;
            color: #16a34a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            transition: transform 0.2s ease;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group:focus-within {
            transform: scale(1.02);
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--surface);
            color: var(--text-primary);
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            background: var(--background);
            transform: translateY(-1px);
        }

        .form-input:hover, .form-select:hover {
            border-color: var(--primary-light);
        }

        .form-input:valid {
            border-color: var(--primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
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
            background: var(--gradient);
            color: white;
            width: 100%;
            margin-bottom: 2rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .login-section {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }

        .login-section p {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .login-section a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-section a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }

        .login-section a:hover::after {
            width: 100%;
        }

        .login-section a:hover {
            color: var(--primary-dark);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .register-card {
                padding: 2rem 1.5rem;
            }
            
            .register-title {
                font-size: 1.875rem;
            }
        }

        /* Indicador de fortaleza de contraseña */
        .password-strength {
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: var(--danger); width: 25%; }
        .strength-fair { background: var(--warning); width: 50%; }
        .strength-good { background: var(--primary-light); width: 75%; }
        .strength-strong { background: var(--primary); width: 100%; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Crear Cuenta</h1>
                <p class="register-subtitle">Únete a nuestro sistema de gestión</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="message error-message">
                    <strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
                <div class="message success-message">
                    <strong>✅ Éxito:</strong> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" id="registerForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="nombre">👤 Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-input" placeholder="Tu nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="apellido">👤 Apellido</label>
                        <input type="text" id="apellido" name="apellido" class="form-input" placeholder="Tu apellido" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="telefono">📱 Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-input" placeholder="+57 300 123 4567">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="numDoc">🆔 Número de Documento</label>
                        <input type="text" id="numDoc" name="numDoc" class="form-input" placeholder="12345678" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="correo">📧 Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" class="form-input" placeholder="ejemplo@empresa.com" required>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="clave">🔒 Contraseña</label>
                        <input type="password" id="clave" name="clave" class="form-input" placeholder="Crea una contraseña segura" required>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="strengthBar"></div>
                        </div>
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="direccion">🏠 Dirección</label>
                        <input type="text" id="direccion" name="direccion" class="form-input" placeholder="Calle 123 #45-67">
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label" for="rol">👥 Tipo de Usuario</label>
                        <select name="rol" id="rol" class="form-select" required>
                            <option value="">Selecciona tu rol</option>
                            <option value="2">🛒 Cliente</option>
                            <option value="3">🚚 Domiciliario</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    ✨ Crear Cuenta
                </button>
            </form>
            
            <div class="login-section">
                <p>
                    ¿Ya tienes cuenta? 
                    <a href="../VISTA/login.php">Inicia sesión aquí</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const submitBtn = document.getElementById('submitBtn');
            const passwordInput = document.getElementById('clave');
            const strengthBar = document.getElementById('strengthBar');
            const inputs = document.querySelectorAll('.form-input, .form-select');
            
            // Validación en tiempo real
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.checkValidity() && this.value.length > 0) {
                        this.style.borderColor = 'var(--primary)';
                    } else {
                        this.style.borderColor = 'var(--border)';
                    }
                });
            });
            
            // Indicador de fortaleza de contraseña
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                strengthBar.className = 'password-strength-bar';
                
                if (strength <= 1) {
                    strengthBar.classList.add('strength-weak');
                } else if (strength <= 2) {
                    strengthBar.classList.add('strength-fair');
                } else if (strength <= 3) {
                    strengthBar.classList.add('strength-good');
                } else {
                    strengthBar.classList.add('strength-strong');
                }
            });
            
            // Prevenir doble envío
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '⏳ Creando cuenta...';
                
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '✨ Crear Cuenta';
                }, 3000);
            });
        });
    </script>
</body>
</html>
