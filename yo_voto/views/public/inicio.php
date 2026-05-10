<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error_login = $_SESSION['error_login'] ?? null;
unset($_SESSION['error_login']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yo Voto - Sistema Electoral Bolivia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #003399, #1a5bc4, #f5c518); min-height: 100vh; }
        
        /* Header */
        .header { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background: rgba(0,0,0,0.2); }
        .logo { color: white; font-size: 28px; font-weight: bold; }
        .logo span { color: #f5c518; }
        .menu a { color: white; text-decoration: none; margin-left: 25px; font-weight: bold; transition: 0.3s; }
        .menu a:hover { color: #f5c518; }
        
        /* Hero */
        .hero { text-align: center; padding: 80px 20px; color: white; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; }
        .hero p { font-size: 20px; margin-bottom: 30px; }
        .btn-principal { background: #f5c518; color: #003399; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: bold; font-size: 18px; display: inline-block; margin: 0 10px; }
        .btn-secundario { background: transparent; border: 2px solid white; color: white; padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: bold; font-size: 18px; display: inline-block; margin: 0 10px; }
        
        /* Contenedor principal */
        .contenedor-principal { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 1000px; margin: 60px auto; padding: 0 20px; }
        .boton-menu { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); color: white; height: 180px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-decoration: none; border-radius: 20px; font-size: 22px; font-weight: bold; transition: 0.3s; border: 1px solid rgba(255,255,255,0.2); }
        .boton-menu:hover { background: rgba(255,255,255,0.2); transform: scale(1.05); }
        .boton-menu .icono { font-size: 50px; margin-bottom: 15px; }
        
        /* Sección de candidatos */
        .section-candidatos { background: white; border-radius: 30px; padding: 40px; margin: 40px auto; max-width: 1200px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .section-title { color: #003399; font-size: 28px; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 3px solid #f5c518; text-align: center; }
        .candidatos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .candidato-card { background: linear-gradient(135deg, #f8f5ff, #e8e0ff); border-radius: 20px; overflow: hidden; transition: 0.3s; cursor: pointer; border: 1px solid #003399; text-align: center; }
        .candidato-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,51,153,0.3); border-color: #f5c518; }
        .candidato-img { width: 100%; height: 200px; object-fit: cover; }
        .candidato-info { padding: 20px; }
        .candidato-nombre { font-size: 18px; font-weight: bold; color: #003399; margin-bottom: 5px; }
        .candidato-partido { color: #1a5bc4; font-size: 14px; margin-bottom: 5px; }
        .candidato-cargo { color: #666; font-size: 12px; margin-bottom: 15px; }
        .btn-ver { background: #003399; color: white; border: none; padding: 8px 20px; border-radius: 25px; cursor: pointer; transition: 0.3s; }
        .btn-ver:hover { background: #f5c518; color: #003399; }
        
        /* Modal */
        .modal-custom { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 2000; overflow-y: auto; }
        .modal-content-custom { background: white; max-width: 500px; margin: 80px auto; border-radius: 30px; overflow: hidden; animation: modalFade 0.3s; }
        .modal-content-large { max-width: 800px; }
        @keyframes modalFade { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        .modal-header-custom { background: linear-gradient(135deg, #003399, #1a5bc4); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .modal-header-custom h2 { margin: 0; font-size: 24px; }
        .close-modal { background: none; border: none; color: white; font-size: 28px; cursor: pointer; }
        .modal-body-custom { padding: 30px; }
        
        /* Formulario login */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #003399; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 16px; }
        .form-group input:focus { outline: none; border-color: #f5c518; }
        .captcha-box { background: #e8e0ff; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px; }
        .captcha-pregunta { font-size: 20px; font-weight: bold; color: #003399; margin-bottom: 10px; }
        .captcha-input input { width: 120px; text-align: center; font-size: 18px; padding: 10px; }
        .btn-login-submit { width: 100%; padding: 14px; background: linear-gradient(135deg, #003399, #1a5bc4); color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .alert-error { background: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .admin-link-container { margin-top: 25px; text-align: center; }
        .separator { border: none; height: 1px; background: linear-gradient(90deg, transparent, #003399, #f5c518, #003399, transparent); margin: 20px 0; }
        .btn-admin-login { display: inline-flex; align-items: center; justify-content: center; gap: 10px; background: linear-gradient(135deg, #003399, #1a5bc4); color: white; padding: 12px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; font-size: 14px; border: 2px solid #f5c518; width: 100%; }
        
        /* Modal candidato */
        .modal-candidato-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px; display: block; border: 4px solid #f5c518; }
        .equipo-arbol { background: #e8e0ff; border-radius: 15px; padding: 20px; margin-top: 20px; }
        .nivel-equipo { margin-bottom: 20px; text-align: center; }
        .nivel-titulo { background: #003399; color: white; display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 12px; }
        .integrantes-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; }
        .integrante-card { background: white; padding: 10px 15px; border-radius: 10px; text-align: center; min-width: 120px; border-left: 3px solid #f5c518; }
        .integrante-nombre { font-weight: bold; color: #003399; }
        .propuesta-item { background: #e8e0ff; padding: 15px; border-radius: 10px; margin-bottom: 10px; border-left: 4px solid #f5c518; }
        .propuesta-titulo { font-weight: bold; color: #003399; }
        .loading { text-align: center; padding: 50px; color: #003399; }
        
        footer { text-align: center; padding: 30px; color: white; background: rgba(0,51,153,0.9); margin-top: 40px; }
        
        @media (max-width: 768px) {
            .header { flex-direction: column; gap: 15px; }
            .contenedor-principal { grid-template-columns: 1fr; }
            .hero h1 { font-size: 32px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">🗳️ Yo <span>Voto</span></div>
        <nav class="menu">
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['rol'] == 'usuario'): ?>
                <span style="color: #f5c518;">👤 <?= htmlspecialchars($_SESSION['user']['nombres']) ?></span>
                <a href="/yo_voto/mi-perfil">Mi Perfil</a>
                <?php if ($_SESSION['user']['ya_voto'] == 0): ?>
                    <a href="/yo_voto/votar">Votar</a>
                <?php endif; ?>
                <a href="/yo_voto/logout-votante">Cerrar Sesión</a>
            <?php else: ?>
                <a href="#" onclick="mostrarModalLogin()">Iniciar Sesión</a>
                <a href="/yo_voto/login">Admin</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="hero">
        <h1>¡Tu Voto es tu Voz!</h1>
        <p>Participa en las elecciones Bolivia 2026</p>
        <?php if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'usuario'): ?>
            <a href="#" onclick="mostrarModalLogin()" class="btn-principal">🗳️ Votar Ahora</a>
        <?php elseif ($_SESSION['user']['ya_voto'] == 0): ?>
            <a href="/yo_voto/votar" class="btn-principal">🗳️ Votar Ahora</a>
        <?php endif; ?>
        <a href="/yo_voto/login" class="btn-secundario">🔐 Panel Admin</a>
    </div>

    <div class="contenedor-principal">
        <a href="#" onclick="mostrarModalLogin()" class="boton-menu"><div class="icono">🗳️</div>Votar</a>
        <a href="/yo_voto/resultados" class="boton-menu"><div class="icono">📊</div>Resultados</a>
        <a href="#" class="boton-menu" onclick="document.getElementById('seccion-candidatos').scrollIntoView({behavior: 'smooth'})"><div class="icono">👥</div>Candidatos</a>
    </div>

    <!-- Sección de Candidatos -->
    <div id="seccion-candidatos" class="section-candidatos">
        <h2 class="section-title"><i class="fas fa-users"></i> Candidatos a la Presidencia</h2>
        <div class="candidatos-grid" id="candidatos-grid">
            <div class="loading"><i class="fas fa-spinner fa-spin"></i> Cargando candidatos...</div>
        </div>
    </div>

    <!-- Modal de Login -->
    <div id="modalLogin" class="modal-custom">
        <div class="modal-content-custom">
            <div class="modal-header-custom">
                <h2><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</h2>
                <button class="close-modal" onclick="cerrarModalLogin()">&times;</button>
            </div>
            <div class="modal-body-custom">
                <div id="login-error-message" class="alert-error" style="display: none;"></div>
                <form id="loginFormulario" method="POST" action="/yo_voto/login-votante">
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> Número de Carnet</label>
                        <input type="text" name="carnet" id="login-carnet" placeholder="Ej: 12345678" required maxlength="8">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Contraseña</label>
                        <input type="password" name="password" id="login-password" placeholder="Ingrese su contraseña" required>
                    </div>
                    <div class="captcha-box">
                        <div class="captcha-pregunta" id="captcha-pregunta">Cargando...</div>
                        <div class="captcha-input">
                            <input type="text" name="captcha" id="login-captcha" placeholder="Ingrese el resultado" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-login-submit"><i class="fas fa-vote-yea"></i> Ingresar a Votar</button>
                </form>
                <div class="admin-link-container">
                    <hr class="separator">
                    <a href="/yo_voto/login" class="btn-admin-login"><i class="fas fa-user-shield"></i> ¿Eres Administrador? Haz clic aquí</a>
                </div>
                <div class="text-center mt-4"><small><i class="fas fa-info-circle"></i> ¿No tienes cuenta? Contacta con el administrador electoral.</small></div>
            </div>
        </div>
    </div>

    <!-- Modal de Candidato -->
    <div id="modalCandidato" class="modal-custom">
        <div class="modal-content-custom modal-content-large">
            <div class="modal-header-custom">
                <h2 id="modal-titulo">Candidato</h2>
                <button class="close-modal" onclick="cerrarModal()">&times;</button>
            </div>
            <div class="modal-body-custom" id="modal-body"><div class="loading">Cargando...</div></div>
        </div>
    </div>

    <footer>
        <p>Yo Voto - Sistema Electoral Bolivia 2026 | Democracia y Transparencia</p>
    </footer>

    <script>
        async function cargarCandidatos() {
            const grid = document.getElementById('candidatos-grid');
            grid.innerHTML = '<div class="loading"><i class="fas fa-spinner fa-spin"></i> Cargando candidatos...</div>';
            try {
                const response = await fetch('/yo_voto/api/candidatos');
                if (!response.ok) throw new Error('Error HTTP: ' + response.status);
                const candidatos = await response.json();
                if (!candidatos || candidatos.length === 0) {
                    grid.innerHTML = '<p style="text-align: center;">No hay candidatos registrados.</p>';
                    return;
                }
                grid.innerHTML = candidatos.map(c => `
                    <div class="candidato-card" onclick="verCandidato(${c.id_candidato})">
                        <img src="/yo_voto/${c.foto_url}" class="candidato-img" onerror="this.src='/yo_voto/uploads/img/sin_foto.jpg'">
                        <div class="candidato-info">
                            <div class="candidato-nombre">${escapeHtml(c.nombre)}</div>
                            <div class="candidato-partido">${escapeHtml(c.partido)}</div>
                            <div class="candidato-cargo">Candidato a ${escapeHtml(c.cargo)}</div>
                            <button class="btn-ver"><i class="fas fa-eye"></i> Ver más</button>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                grid.innerHTML = '<p style="text-align: center; color: red;">Error al cargar candidatos</p>';
            }
        }

        async function verCandidato(id) {
            try {
                const [candidatoRes, equipoRes, propuestasRes] = await Promise.all([
                    fetch(`/yo_voto/api/candidato/${id}`),
                    fetch(`/yo_voto/api/equipo/${id}`),
                    fetch(`/yo_voto/api/propuestas/${id}`)
                ]);
                const c = await candidatoRes.json();
                const equipo = await equipoRes.json();
                const propuestas = await propuestasRes.json();
                document.getElementById('modal-titulo').innerHTML = c.nombre;
                document.getElementById('modal-body').innerHTML = `
                    <img src="/yo_voto/${c.foto_url}" class="modal-candidato-img" onerror="this.src='/yo_voto/uploads/img/sin_foto.jpg'">
                    <div style="text-align: center;">
                        <h3>${escapeHtml(c.nombre)}</h3>
                        <p><strong>${escapeHtml(c.partido)}</strong> | Candidato a ${escapeHtml(c.cargo)}</p>
                        <p>${escapeHtml(c.biografia || 'Sin biografía disponible')}</p>
                        <p><strong>📅 Fecha de postulación:</strong> ${c.fecha_postulacion}</p>
                    </div>
                    <h4><i class="fas fa-users"></i> Equipo de Campaña</h4>
                    <div class="equipo-arbol" id="equipo-container"></div>
                    <h4><i class="fas fa-list-check"></i> Propuestas</h4>
                    <div id="propuestas-candidato"></div>
                `;
                const equipoContainer = document.getElementById('equipo-container');
                if (!equipo || Object.keys(equipo).length === 0) {
                    equipoContainer.innerHTML = '<p style="text-align: center;">No hay integrantes registrados.</p>';
                } else {
                    equipoContainer.innerHTML = Object.entries(equipo).map(([nivel, integrantes]) => `
                        <div class="nivel-equipo">
                            <div class="nivel-titulo">Nivel ${nivel}</div>
                            <div class="integrantes-grid">${integrantes.map(i => `<div class="integrante-card"><div class="integrante-nombre">${escapeHtml(i.nombre)}</div><div class="integrante-cargo">${escapeHtml(i.cargo)}</div></div>`).join('')}</div>
                        </div>
                    `).join('');
                }
                const propContainer = document.getElementById('propuestas-candidato');
                if (!propuestas || propuestas.length === 0) {
                    propContainer.innerHTML = '<p>Este candidato no tiene propuestas registradas.</p>';
                } else {
                    propContainer.innerHTML = propuestas.map(p => `<div class="propuesta-item"><div class="propuesta-titulo">${escapeHtml(p.titulo)}</div><p>${escapeHtml(p.descripcion)}</p></div>`).join('');
                }
                document.getElementById('modalCandidato').style.display = 'block';
            } catch (error) {
                alert('Error al cargar los datos');
            }
        }

        function cargarCaptcha() {
            fetch('/yo_voto/api/captcha').then(r => r.json()).then(data => { document.getElementById('captcha-pregunta').innerHTML = '🧮 ' + data.pregunta; });
        }

        function mostrarModalLogin() { document.getElementById('modalLogin').style.display = 'block'; cargarCaptcha(); }
        function cerrarModalLogin() { document.getElementById('modalLogin').style.display = 'none'; }
        function cerrarModal() { document.getElementById('modalCandidato').style.display = 'none'; }
        function escapeHtml(text) { if (!text) return ''; const div = document.createElement('div'); div.textContent = text; return div.innerHTML; }

        document.addEventListener('DOMContentLoaded', () => cargarCandidatos());
        window.onclick = function(e) { if (e.target === document.getElementById('modalCandidato')) cerrarModal(); if (e.target === document.getElementById('modalLogin')) cerrarModalLogin(); }
        
        <?php if ($error_login): ?>
        document.addEventListener('DOMContentLoaded', function() { mostrarModalLogin(); document.getElementById('login-error-message').innerHTML = '<?= $error_login ?>'; document.getElementById('login-error-message').style.display = 'block'; });
        <?php endif; ?>
    </script>
</body>
</html>