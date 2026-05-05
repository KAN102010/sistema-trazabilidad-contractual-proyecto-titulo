<?php
$user = current_user();
$flash = get_flash();
$appName = app_config('app_name');

$routeKey = $route ?? 'dashboard';
$isAdmin = $user && ($user['role_slug'] ?? '') === 'admin';

$primaryMenu = [
    ['label' => 'Panel principal', 'href' => 'index.php?route=dashboard', 'routes' => ['dashboard']],
];

if ($isAdmin) {
    $primaryMenu = array_merge($primaryMenu, [
        ['label' => 'Empresas', 'href' => 'index.php?route=companies', 'routes' => ['companies']],
        ['label' => 'Contratos', 'href' => 'index.php?route=contracts', 'routes' => ['contracts']],
        ['label' => 'Categorías', 'href' => 'index.php?route=categories', 'routes' => ['categories']],
        ['label' => 'Productos', 'href' => 'index.php?route=products', 'routes' => ['products']],
        ['label' => 'Proveedores', 'href' => 'index.php?route=suppliers', 'routes' => ['suppliers']],
        ['label' => 'Lotes', 'href' => 'index.php?route=lots', 'routes' => ['lots']],
    ]);
}

$primaryMenu = array_merge($primaryMenu, [
    ['label' => 'Movimientos', 'href' => 'index.php?route=movements', 'routes' => ['movements']],
    ['label' => 'Alertas', 'href' => 'index.php?route=alerts', 'routes' => ['alerts']],
    ['label' => 'Solicitudes', 'href' => 'index.php?route=requests', 'routes' => ['requests']],
    ['label' => 'Trazabilidad', 'href' => 'index.php?route=traceability', 'routes' => ['traceability']],
]);

if ($isAdmin) {
    $primaryMenu[] = ['label' => 'Usuarios', 'href' => 'index.php?route=users', 'routes' => ['users']];
}

$quickMenu = [
    ['label' => 'Crear empresa', 'href' => 'index.php?route=companies#formulario', 'admin_only' => true],
    ['label' => 'Crear contrato', 'href' => 'index.php?route=contracts#formulario', 'admin_only' => true],
    ['label' => 'Crear categoría', 'href' => 'index.php?route=categories#formulario', 'admin_only' => true],
    ['label' => 'Crear proveedor', 'href' => 'index.php?route=suppliers#formulario', 'admin_only' => true],
    ['label' => 'Crear producto', 'href' => 'index.php?route=products#formulario', 'admin_only' => true],
    ['label' => 'Crear lote', 'href' => 'index.php?route=lots#formulario', 'admin_only' => true],
    ['label' => 'Registrar movimiento', 'href' => 'index.php?route=movements#formulario', 'admin_only' => false],
    ['label' => 'Crear solicitud', 'href' => 'index.php?route=requests#formulario', 'admin_only' => false],
    ['label' => 'Crear usuario', 'href' => 'index.php?route=users#formulario', 'admin_only' => true],
];

$didacticSteps = $isAdmin
    ? [
        '1. Crear empresa cliente.',
        '2. Crear contrato asociado a la empresa.',
        '3. Crear categoría y luego producto.',
        '4. Crear proveedor y registrar lote.',
        '5. Registrar ingreso y salida de stock.',
        '6. Revisar alertas, solicitudes y trazabilidad.',
        '7. Crear usuarios nuevos por rol.',
    ]
    : [
        '1. Registrar ingresos o salidas de stock.',
        '2. Revisar alertas del contrato.',
        '3. Crear solicitud de reposición.',
        '4. Consultar trazabilidad por lote o producto.',
    ];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($pageTitle ?? 'Sistema') . ' | ' . $appName) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if ($user): ?>
    <div class="app-shell">
        <header class="app-topbar">
            <h1><?= e($pageTitle ?? 'Panel principal') ?></h1>
            <div class="topbar-actions">
                <div class="topbar-user">
                    <span><?= e($user['full_name']) ?></span>
                    <small><?= e($isAdmin ? 'Administrador' : 'Operador') ?></small>
                </div>
                <a class="button button-primary button-small" href="index.php?route=logout">Salir</a>
            </div>
        </header>

        <div class="app-body">
            <aside class="module-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-title">Módulos principales</h2>
                    <nav class="module-nav">
                        <?php foreach ($primaryMenu as $item): ?>
                            <?php $isActive = in_array($routeKey, $item['routes'], true); ?>
                            <a class="<?= $isActive ? 'active' : '' ?>" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
                        <?php endforeach; ?>
                    </nav>
                </section>

                <section class="sidebar-section sidebar-section-secondary">
                    <h2 class="sidebar-title">Accesos rápidos</h2>
                    <nav class="quick-nav">
                        <?php foreach ($quickMenu as $item): ?>
                            <?php if (!empty($item['admin_only']) && !$isAdmin) { continue; } ?>
                            <a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
                        <?php endforeach; ?>
                    </nav>
                </section>

                <section class="sidebar-section sidebar-guide">
                    <h2 class="sidebar-title">Ruta didáctica</h2>
                    <ol>
                        <?php foreach ($didacticSteps as $step): ?>
                            <li><?= e($step) ?></li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </aside>

            <main class="app-main">
                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
                <?php endif; ?>
<?php else: ?>
    <main class="auth-shell">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
<?php endif; ?>
