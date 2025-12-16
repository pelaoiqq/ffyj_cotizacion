<?php
session_start();
var_dump($_SESSION);
exit();

// Tiempo máximo de inactividad en segundos (10 minutos)
$tiempo_maximo_inactividad = 1800;

// Verifica si existe el tiempo de la última actividad
if (isset($_SESSION['ultimo_acceso'])) {
    $tiempo_transcurrido = time() - $_SESSION['ultimo_acceso'];

    // Si el tiempo transcurrido excede el límite, cierra la sesión
    if ($tiempo_transcurrido > $tiempo_maximo_inactividad) {
        session_unset(); // Elimina todas las variables de sesión
        session_destroy(); // Destruye la sesión actual
        header("Location: login.php?timeout=1"); // Redirige al usuario al login
        exit();
    }
}

// Actualiza el tiempo de la última actividad
$_SESSION['ultimo_acceso'] = time();
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="apple-touch-icon" sizes="180x180" href="img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon/favicon-16x16.png">
    <title>Sistema de Cotizaciones - FFYJ Servicios SPA</title>
</head>

<body>
<header class="bg-white py-3">
    <div class="container d-flex align-items-center justify-content-center">
        <img src="img/logo.jpg" alt="Logo FFYJ Servicios SPA" class="me-3" style="width: 50px; height: auto;">
        <h1 class="m-0" style="color: #4f71be;">FFYJ Servicios SPA</h1>
    </div>
</header>


<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            <img src="img/logo.jpg" alt="Logo" width="30" height="24" class="d-inline-block align-text-top"> Servicios
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
            <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="inicioDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Inicio
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="inicioDropdown">
                        <li><a class="dropdown-item" href="misdatos.php"><i class="bi bi-file-text"></i> Mis Datos</a></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
                    </ul>
                </li>                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="cotizarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Cotizar
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="cotizarDropdown">
                    <li><a class="dropdown-item" href="cotizar_transporte.php"><i class="bi bi-truck"></i> Transporte</a></li>
                    <li><a class="dropdown-item" href="cotizar_arriendo.php"><i class="bi bi-house-door"></i> Arriendo</a></li>
                    <li><a class="dropdown-item" href="cotizar_servicio.php"><i class="bi bi-tools"></i> Reparación y Servicios</a></li>
                    <li><a class="dropdown-item" href="cotizar_ventas.php"><i class="bi bi-basket"></i> Ventas</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="administrarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Gestión
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="administrarDropdown">
                    <?php if (isset($_SESSION['rol_usuario']) && $_SESSION['rol_usuario'] === 'Administrador'): ?>
                        <li><a class="dropdown-item" href="user.php"><i class="bi bi-people"></i> Usuarios</a></li>
                        <li><hr class="dropdown-divider"></li>
                    <?php endif; ?>
                    <li><a class="dropdown-item" href="clientes.php"><i class="bi bi-person-badge"></i> Clientes</a></li>
                    <li><a class="dropdown-item" href="conductores.php"><i class="bi bi-person-bounding-box"></i> Conductores</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="camiones.php"><i class="bi bi-truck"></i> Camiones</a></li>
                    <li><a class="dropdown-item" href="ramplas.php"><i class="bi bi-truck-flatbed"></i> Ramplas</a></li>
                    <li><a class="dropdown-item" href="camabaja.php"><i class="bi bi-truck-flatbed"></i> Cama Baja</a></li>

                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="listadoDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Listados
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="listadoDropdown">
                        <li><a class="dropdown-item" href="listado_cotizaciones.php"><i class="bi bi-file-text"></i> Cotizaciones</a></li>
                        <li><a class="dropdown-item" href="listado_conductores.php"><i class="bi bi-person-bounding-box"></i> Conductores</a></li>
                        <li><a class="dropdown-item" href="listado_combustible.php"><i class="bi bi-fuel-pump-diesel-fill"></i> Listado Combustible</a></li>
                        <li><a class="dropdown-item" href="listado_viatico_peaje.php"><i class="bi bi-coin"></i> Listado Viatico/Peaje</a></li>
                        <li><a class="dropdown-item" href="listado_externos.php"><i class="bi bi-cash"></i> Listado Pagos Externos</a></li>
                        <li><a class="dropdown-item" href="listado_neumatico_lavado.php"><i class="bi bi-fan"></i> Listado Neumático/Lavado</a></li>

                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="edpDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Estado de Pago
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="edpDropdown">
                        <li><a class="dropdown-item" href="edp.php"><i class="bi bi-cash-coin"></i> Generar EDP</a></li>
                        <li><a class="dropdown-item" href="listado_edp.php"><i class="bi bi-cash-coin"></i> Listado EDP</a></li>
                    </ul>
                </li>                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="ocDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Ordenes de Compra
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="ocDropdown">
                        <li><a class="dropdown-item" href="oc.php"><i class="bi bi-file-text"></i> Orden de Compra</a></li>
                        <li><a class="dropdown-item" href="proveedores.php"><i class="bi bi-person-bounding-box"></i> Proveedores</a></li>
                        <li><a class="dropdown-item" href="listado_oc.php"><i class="bi bi-cash-coin"></i> Listado OC</a></li>

                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="navbar-text text-light text-white font-weight-bold me-3">
                        <?php if (isset($_SESSION['nombre_completo'])): ?>
                            Bienvenid@, <?= htmlspecialchars($_SESSION['nombre_completo'], ENT_QUOTES, 'UTF-8') ?>!
                        <?php else: ?>
                            Bienvenid@, Usuario!
                        <?php endif; ?>
                    </span>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="logout.php"> Cerrar Sesión <i class="bi bi-box-arrow-right"></i></a>                
                </li>
            </ul>
        </div>
    </div>
</nav>
