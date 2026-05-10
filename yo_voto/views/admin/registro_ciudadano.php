<?php
// views/admin/registro_ciudadano.php - Versión con N° Registro
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'admin') {
    header("Location: /yo_voto/login");
    exit();
}

$mensaje = $_SESSION['mensaje'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['mensaje']);
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Ciudadano - Yo Voto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #003399, #1a5bc4, #f5c518); min-height: 100vh; }
        .sidebar { position: fixed; left: 0; top: 0; width: 280px; height: 100%; background: #003399; color: white; z-index: 1000; }
        .sidebar-header { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(245,197,24,0.3); }
        .sidebar-header h3 { color: #f5c518; }
        .sidebar-menu-item { padding: 12px 25px; display: flex; align-items: center; gap: 15px; color: white; text-decoration: none; transition: 0.3s; }
        .sidebar-menu-item:hover, .sidebar-menu-item.active { background: rgba(245,197,24,0.2); border-left: 4px solid #f5c518; }
        .main-content { margin-left: 280px; padding: 20px; }
        .top-bar { background: white; border-radius: 15px; padding: 15px 25px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .page-title { color: #003399; font-size: 24px; font-weight: bold; }
        .btn-back { background: #003399; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; }
        .form-container { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-section { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f5c518; }
        .form-section h3 { color: #003399; margin-bottom: 20px; font-size: 18px; }
        .form-label { font-weight: bold; color: #003399; }
        .biometric-area { background: linear-gradient(135deg, #e8e0ff, #f8f5ff); border-radius: 15px; padding: 25px; text-align: center; border: 2px dashed #003399; }
        .btn-huella { background: #003399; color: white; padding: 12px 25px; border-radius: 10px; border: none; margin-top: 15px; transition: 0.3s; }
        .btn-huella:hover { background: #1a5bc4; transform: scale(1.02); }
        .hash-display { background: #f0f0f0; padding: 10px; border-radius: 8px; font-family: monospace; margin-top: 10px; word-break: break-all; }
        .btn-registrar { background: linear-gradient(135deg, #003399, #1a5bc4); color: white; padding: 12px 30px; border: none; border-radius: 10px; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-registrar:hover { background: linear-gradient(135deg, #1a5bc4, #003399); transform: translateY(-2px); }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #dc3545; }
        .tabla-registros { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tabla-registros th { background: #003399; color: white; padding: 12px; text-align: left; }
        .tabla-registros td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
        .tabla-registros tr:hover { background: #f8f5ff; }
        .badge-si { background: #4caf50; color: white; padding: 3px 10px; border-radius: 15px; font-size: 11px; }
        .badge-no { background: #dc2626; color: white; padding: 3px 10px; border-radius: 15px; font-size: 11px; }
        footer { text-align: center; padding: 20px; color: white; margin-top: 30px; }
        @media (max-width: 768px) { .sidebar { left: -280px; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-vote-yea"></i> Yo Voto</h3>
            <p>Sistema Electoral Bolivia</p>
        </div>
        <a href="/yo_voto/admin/dashboard" class="sidebar-menu-item">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="/yo_voto/admin/registro" class="sidebar-menu-item active">
            <i class="fas fa-user-plus"></i> Registro Ciudadano
        </a>
        <a href="/yo_voto/candidatos" class="sidebar-menu-item">
            <i class="fas fa-users"></i> Candidatos
        </a>
        <a href="/yo_voto/jurados" class="sidebar-menu-item">
            <i class="fas fa-gavel"></i> Jurados
        </a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <i class="fas fa-user-plus"></i> Módulo de Registro de Usuarios
            </div>
            <a href="/yo_voto/admin/dashboard" class="btn-back">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>

        <div class="form-container">
            <?php if ($mensaje): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> <?= $mensaje ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="/yo_voto/admin/registro">
                <!-- DATOS PERSONALES -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> DATOS PERSONALES</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombres *</label>
                            <input type="text" name="nombres" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellidos *</label>
                            <input type="text" name="apellidos" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Carnet de Identidad *</label>
                            <input type="text" name="carnet" class="form-control" maxlength="8" placeholder="8 dígitos" required>
                            <small class="text-muted">Ej: 12345678</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" name="fecha_nac" class="form-control" required>
                            <small class="text-muted">Debe ser mayor de 18 años</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Ej: 77712345">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="opcional@ejemplo.com">
                            <small class="text-muted">Dejar vacío para generar automático</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" class="form-control" placeholder="Calle, número, zona">
                        </div>
                    </div>
                </div>

                <!-- REGISTRO BIOMÉTRICO -->
                <div class="form-section">
                    <h3><i class="fas fa-fingerprint"></i> REGISTRO BIOMÉTRICO (HUELLA DIGITAL)</h3>
                    <div class="biometric-area">
                        <i class="fas fa-hand-peace" style="font-size: 50px; color: #003399;"></i>
                        <p class="mt-2">Presione el botón para activar el lector biométrico</p>
                        <div id="hash-display" class="hash-display">
                            <i class="fas fa-info-circle"></i> Hash de la huella aparecerá aquí
                        </div>
                        <input type="hidden" id="huella_input" name="huella">
                        <button type="button" class="btn-huella" onclick="escanearHuella()">
                            <i class="fas fa-fingerprint"></i> INICIAR ESCANEO DE HUELLA
                        </button>
                        <p id="status-huella" style="margin-top: 10px; font-size: 12px; color: #666;"></p>
                    </div>
                </div>

                <!-- HABILITACIONES -->
                <div class="form-section">
                    <h3><i class="fas fa-toggle-on"></i> HABILITACIONES Y ACTIVACIÓN</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="habilitar_voto" value="1" id="hab_voto" class="form-check-input" checked>
                                <label class="form-check-label" for="hab_voto">
                                    <i class="fas fa-vote-yea text-success"></i> Activar Habilitación de Voto
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input type="checkbox" name="es_jurado" value="1" id="es_jurado" class="form-check-input">
                                <label class="form-check-label" for="es_jurado">
                                    <i class="fas fa-gavel text-warning"></i> Activar Habilitación de Jurado
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-registrar">
                    <i class="fas fa-save"></i> Registrar Ciudadano
                </button>
            </form>
        </div>
        
        <!-- TABLA DE ÚLTIMOS REGISTROS - CON N° REGISTRO EN VEZ DE ID -->
        <div class="form-container mt-4">
            <h3 style="color: #003399; margin-bottom: 20px;"><i class="fas fa-history"></i> Últimos Ciudadanos Registrados</h3>
            <div class="table-responsive">
                <table class="tabla-registros">
                    <thead>
                        <tr>
                            <th><i class="fas fa-qrcode"></i> N° Registro</th>
                            <th><i class="fas fa-user"></i> Nombre Completo</th>
                            <th><i class="fas fa-id-card"></i> Carnet</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-check-circle"></i> Voto Habilitado</th>
                            <th><i class="fas fa-calendar"></i> Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $db = new Database();
                        $conn = $db->getConnection();
                        $result = $conn->query("SELECT numero_registro, nombres, apellidos, carnet, email, habilitado_voto, fecha_registro FROM usuarios WHERE rol = 'usuario' ORDER BY id DESC LIMIT 10");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><strong style="color: #003399; font-family: monospace;"><?= htmlspecialchars($row['numero_registro'] ?? 'Pendiente') ?></strong></td>
                            <td><?= htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']) ?></td>
                            <td><?= $row['carnet'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['habilitado_voto'] ? '<span class="badge-si"><i class="fas fa-check"></i> Sí</span>' : '<span class="badge-no"><i class="fas fa-times"></i> No</span>' ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($row['fecha_registro'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        <p>Yo Voto - Sistema Electoral Bolivia 2026 | Democracia y Transparencia</p>
    </footer>

    <script>
        function escanearHuella() {
            const status = document.getElementById('status-huella');
            const inputHuella = document.getElementById('huella_input');
            const hashDisplay = document.getElementById('hash-display');
            
            status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Escaneando huella... Coloque su dedo en el lector';
            status.style.color = "#003399";
            hashDisplay.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando huella...';
            
            setTimeout(() => {
                const hashGenerado = "HASH_" + Date.now() + "_" + Math.random().toString(36).substring(2, 10).toUpperCase();
                inputHuella.value = hashGenerado;
                hashDisplay.innerHTML = '<i class="fas fa-check-circle" style="color: green;"></i> ' + hashGenerado;
                status.innerHTML = '<i class="fas fa-check-circle"></i> ¡Huella capturada con éxito!';
                status.style.color = "green";
            }, 2000);
        }
    </script>
</body>
</html>