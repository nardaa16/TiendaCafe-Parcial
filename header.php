<?php
// Iniciar sesión solo si no está ya activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$esLoginPage = basename($_SERVER['PHP_SELF']) === 'login.php';
?>
<header>
    <div class="container">
        <div class="logo">
            <h1>TIENDA DE CAFÉ</h1>
        </div>
        <?php if (!$esLoginPage): ?>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="#productos">Productos</a></li>
                <li><a href="#contacto">Contacto</a></li>
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="mis_pedidos.php">Mis Pedidos</a></li>
                    <?php if ($_SESSION['rol'] === 'admin'): ?>
                        <li><a href="admin/index.php">Panel Admin</a></li>
                    <?php endif; ?>
                    <li class="user-menu">
                        <span>Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
                    </li>
                <?php else: ?>
                    <li><a href="login.php" class="btn-login">Iniciar Sesión</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</header>

<style>
header {
    background-color: #2c1810;
    padding: 15px 0;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.logo h1 {
    color: #f5f5f5;
    font-size: 24px;
}

nav ul {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
}

nav li {
    margin-left: 20px;
    position: relative;
}

nav a {
    color: #f5f5f5;
    text-decoration: none;
    font-weight: 500;
    padding: 5px 0;
    transition: color 0.3s;
}

nav a:hover {
    color: #d4a76a;
}

.btn-login, .btn-logout {
    background-color: #6f4e37;
    color: white !important;
    padding: 8px 15px !important;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.btn-login:hover, .btn-logout:hover {
    background-color: #5a3e2c;
    color: white;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-menu span {
    color: #f5f5f5;
}
</style>
