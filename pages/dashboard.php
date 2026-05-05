<?php
require_login();
$pageTitle = 'Panel principal del sistema';

if ($dbException instanceof Throwable) {
    redirect('login');
}

try {
    recalculate_alerts();
} catch (Throwable $exception) {
    // No romper la interfaz si existe alguna inconsistencia temporal.
}

$stats = get_dashboard_stats();
$user = current_user();
$isAdmin = ($user['role_slug'] ?? '') === 'admin';

$summaryRows = query_all(
    "SELECT c.id AS contract_id, c.code AS contract_code, c.name AS contract_name, p.id AS product_id, p.name AS product_name,
            COALESCE(MAX(l.lot_code), '—') AS lot_code,
            COALESCE(SUM(mt.direction * sm.quantity), 0) AS stock, c.priority
     FROM contracts c
     INNER JOIN stock_movements sm ON sm.contract_id = c.id
     INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
     INNER JOIN lots l ON l.id = sm.lot_id
     INNER JOIN products p ON p.id = l.product_id
     WHERE c.is_active = 1
     GROUP BY c.id, c.code, c.name, p.id, p.name, c.priority
     ORDER BY FIELD(c.priority, 'Alta','Media','Baja'), stock ASC, c.name ASC
     LIMIT 8"
);

if (isset($_GET['export']) && $_GET['export'] === 'dashboard_csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="resumen_operacional.csv"');
    echo "\xEF\xBB\xBF";
    $output = fopen('php://output', 'wb');
    fputcsv($output, ['Contrato', 'Servicio', 'Producto', 'Lote', 'Stock', 'Prioridad'], ';');
    foreach ($summaryRows as $row) {
        fputcsv($output, [
            $row['contract_code'],
            $row['contract_name'],
            $row['product_name'],
            $row['lot_code'],
            number_format((float) $row['stock'], 2, ',', '.'),
            $row['priority'],
        ], ';');
    }
    fclose($output);
    exit;
}

$adminSteps = [
    ['title' => 'Empresas', 'text' => 'Primero se crea la empresa cliente que recibirá contratos y operación.', 'href' => 'index.php?route=companies'],
    ['title' => 'Contratos', 'text' => 'Después se vincula el servicio, prioridad operativa y fechas del contrato.', 'href' => 'index.php?route=contracts'],
    ['title' => 'Categorías', 'text' => 'Clasifican productos y ordenan el catálogo del sistema.', 'href' => 'index.php?route=categories'],
    ['title' => 'Productos', 'text' => 'Aquí se define SKU, unidad, stock mínimo y descripción del insumo.', 'href' => 'index.php?route=products'],
    ['title' => 'Proveedores', 'text' => 'Guarda RUT, contacto y correo del proveedor asociado al lote.', 'href' => 'index.php?route=suppliers'],
    ['title' => 'Lotes', 'text' => 'Permite registrar código, vencimiento, costo y trazabilidad base.', 'href' => 'index.php?route=lots'],
    ['title' => 'Movimientos', 'text' => 'Con ingresos y salidas se mueve el stock real del contrato.', 'href' => 'index.php?route=movements'],
    ['title' => 'Usuarios', 'text' => 'Se crean nuevos accesos para administrador u operador.', 'href' => 'index.php?route=users'],
    ['title' => 'Alertas', 'text' => 'Muestra stock mínimo, sobrestock, vencimiento y sugerencias.', 'href' => 'index.php?route=alerts'],
    ['title' => 'Solicitudes', 'text' => 'Desde aquí se pide reposición y el admin puede aprobar o rechazar.', 'href' => 'index.php?route=requests'],
    ['title' => 'Trazabilidad', 'text' => 'Consulta el historial del producto o lote desde ingreso a salida.', 'href' => 'index.php?route=traceability'],
];

$operatorSteps = [
    ['title' => 'Movimientos', 'text' => 'Registra ingresos o salidas del contrato donde opera.', 'href' => 'index.php?route=movements'],
    ['title' => 'Alertas', 'text' => 'Revisa quiebres, vencimientos y sugerencias de abastecimiento.', 'href' => 'index.php?route=alerts'],
    ['title' => 'Solicitudes', 'text' => 'Solicita reposición cuando detecta riesgo operativo.', 'href' => 'index.php?route=requests'],
    ['title' => 'Trazabilidad', 'text' => 'Consulta el historial completo por lote o producto.', 'href' => 'index.php?route=traceability'],
];

$steps = $isAdmin ? $adminSteps : $operatorSteps;

require __DIR__ . '/../partials/header.php';
?>
<section class="dashboard-grid">
    <article class="card card-contrast">
        <h2 class="summary-title">Guía de uso del sistema</h2>
        <p class="summary-note">Este panel resume exactamente qué revisar en la exposición y en qué orden conviene probar los módulos.</p>
        <?php if ($isAdmin): ?>
            <ol class="info-list">
                <li><strong>Maestros del sistema:</strong> crear empresa, contrato, categoría, producto, proveedor y lote.</li>
                <li><strong>Operación:</strong> registrar ingresos y salidas de stock por contrato y lote.</li>
                <li><strong>Control:</strong> revisar alertas, solicitudes de reposición y trazabilidad.</li>
                <li><strong>Seguridad:</strong> crear usuarios por rol y controlar qué perfil puede operar.</li>
            </ol>
        <?php else: ?>
            <ol class="info-list">
                <li><strong>Operación diaria:</strong> ingresar movimientos de stock del contrato.</li>
                <li><strong>Seguimiento:</strong> revisar alertas activas y solicitudes enviadas.</li>
                <li><strong>Consulta:</strong> validar trazabilidad para defender el flujo del sistema.</li>
            </ol>
        <?php endif; ?>
    </article>

    <article class="card">
        <h2 class="mt-0">Qué cubre el proyecto</h2>
        <ul class="info-list">
            <li>Autenticación con perfiles de administrador y operador.</li>
            <li>CRUD para empresas, contratos, categorías, productos, proveedores, lotes y usuarios.</li>
            <li>Registro de ingresos y salidas por contrato, lote y responsable.</li>
            <li>Alertas por stock mínimo, sobrestock, vencimiento y prioridad operativa.</li>
            <li>Solicitudes de reposición y consulta de trazabilidad completa.</li>
        </ul>
    </article>
</section>

<section class="card card-contrast">
    <h2 class="summary-title">Ruta de prueba sugerida</h2>
    <p class="summary-note">Puedes entrar a cada módulo desde el menú izquierdo. Acá también quedaron como accesos didácticos directos.</p>
    <div class="step-links">
        <?php foreach ($steps as $step): ?>
            <a class="step-link" href="<?= e($step['href']) ?>">
                <strong><?= e($step['title']) ?></strong>
                <span><?= e($step['text']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="card card-contrast">
    <h2 class="summary-title">Resumen operacional</h2>

    <section class="stats">
        <article class="stat-card">
            <strong><?= e((string) $stats['contratos']) ?></strong>
            <span>Contratos activos</span>
        </article>
        <article class="stat-card">
            <strong><?= e((string) $stats['productos']) ?></strong>
            <span>Productos registrados</span>
        </article>
        <article class="stat-card">
            <strong><?= e((string) $stats['alertas']) ?></strong>
            <span>Alertas abiertas</span>
        </article>
        <article class="stat-card">
            <strong><?= e((string) $stats['solicitudes']) ?></strong>
            <span>Reposiciones pendientes</span>
        </article>
    </section>

    <div class="table-wrap dashboard-table">
        <table>
            <thead>
                <tr>
                    <th>Contrato</th>
                    <th>Servicio</th>
                    <th>Producto</th>
                    <th>Lote</th>
                    <th>Stock</th>
                    <th>Prioridad</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($summaryRows as $row): ?>
                <tr>
                    <td><?= e($row['contract_code']) ?></td>
                    <td><?= e($row['contract_name']) ?></td>
                    <td><?= e($row['product_name']) ?></td>
                    <td><?= e($row['lot_code']) ?></td>
                    <td><?= e(number_format((float) $row['stock'], 2, ',', '.')) ?></td>
                    <td><span class="<?= e(badge_class_for_priority($row['priority'])) ?>"><?= e($row['priority']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$summaryRows): ?>
                <tr>
                    <td colspan="6" class="text-center">Todavía no existen datos suficientes para mostrar el resumen operacional.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="button-group dashboard-actions">
        <a class="button button-secondary" href="index.php?route=dashboard&amp;export=dashboard_csv">Exportar</a>
        <a class="button button-primary" href="index.php?route=alerts">Ver alertas</a>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
