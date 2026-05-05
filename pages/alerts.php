<?php
require_login();
$pageTitle = 'Alertas y reposición inteligente';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'recalculate') {
        recalculate_alerts();
        set_flash('success', 'Alertas recalculadas correctamente.');
        redirect('alerts');
    }

    if ($action === 'resolve') {
        require_role('admin');
        execute_sql(
            "UPDATE alerts SET status='Resuelta', resolved_at=:resolved_at, resolved_by_user_id=:user_id WHERE id=:id",
            [
                'resolved_at' => now(),
                'user_id' => current_user()['id'],
                'id' => (int) $_POST['id'],
            ]
        );
        set_flash('success', 'Alerta marcada como resuelta.');
        redirect('alerts');
    }

    if ($action === 'request_from_alert') {
        $alert = query_one('SELECT * FROM alerts WHERE id = :id', ['id' => (int) $_POST['id']]);
        if ($alert && $alert['contract_id'] && $alert['product_id']) {
            execute_sql(
                "INSERT INTO replenishment_requests (contract_id, product_id, requested_by_user_id, priority, requested_quantity, reason, status, created_at, updated_at)
                 VALUES (:contract_id,:product_id,:requested_by_user_id,:priority,:requested_quantity,:reason,'Pendiente',:created_at,:updated_at)",
                [
                    'contract_id' => $alert['contract_id'],
                    'product_id' => $alert['product_id'],
                    'requested_by_user_id' => current_user()['id'],
                    'priority' => $alert['priority'],
                    'requested_quantity' => 1,
                    'reason' => 'Solicitud generada desde alerta: ' . $alert['title'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            set_flash('success', 'Se generó una solicitud de reposición desde la alerta.');
        } else {
            set_flash('error', 'No se pudo generar la solicitud desde esa alerta.');
        }
        redirect('alerts');
    }
}

$alerts = query_all(
    "SELECT a.*, c.code AS contract_code, c.name AS contract_name, p.name AS product_name, l.lot_code
     FROM alerts a
     LEFT JOIN contracts c ON c.id = a.contract_id
     LEFT JOIN products p ON p.id = a.product_id
     LEFT JOIN lots l ON l.id = a.lot_id
     ORDER BY (a.status = 'Abierta') DESC, FIELD(a.priority, 'Alta','Media','Baja'), a.created_at DESC"
);

$openAlerts = array_values(array_filter($alerts, static fn(array $alert): bool => $alert['status'] === 'Abierta'));
$criticalCount = count(array_filter($openAlerts, static fn(array $alert): bool => $alert['priority'] === 'Alta'));
$redistributionCount = count(array_filter($openAlerts, static fn(array $alert): bool => str_contains(mb_strtolower((string) $alert['suggestion']), 'redistribución')));

require __DIR__ . '/../partials/header.php';
?>
<section class="card card-contrast" id="redistribucion">
    <h2 class="summary-title">Panel de control de alertas</h2>

    <section class="panel-kpis">
        <article class="stat-card">
            <strong><?= e((string) count($openAlerts)) ?></strong>
            <span>Alertas abiertas</span>
        </article>
        <article class="stat-card">
            <strong><?= e((string) $criticalCount) ?></strong>
            <span>Alertas críticas</span>
        </article>
        <article class="stat-card">
            <strong><?= e((string) $redistributionCount) ?></strong>
            <span>Redistribución sugerida</span>
        </article>
    </section>

    <div class="tools">
        <p class="summary-note">Stock mínimo, vencimientos, sobrestock y priorización operativa por contrato.</p>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="recalculate">
            <button type="submit">Actualizar panel</button>
        </form>
    </div>

    <div class="table-wrap" id="historial">
        <table>
            <thead>
                <tr>
                    <th>Contrato</th>
                    <th>Producto</th>
                    <th>Stock actual</th>
                    <th>Acción sugerida</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($alerts as $alert): ?>
                <?php
                $currentStock = '—';
                if (!empty($alert['contract_id']) && !empty($alert['lot_id'])) {
                    $currentStock = number_format(get_contract_lot_stock((int) $alert['contract_id'], (int) $alert['lot_id']), 2, ',', '.');
                } elseif (!empty($alert['contract_id']) && !empty($alert['product_id'])) {
                    $currentStock = number_format(get_contract_product_stock((int) $alert['contract_id'], (int) $alert['product_id']), 2, ',', '.');
                }
                ?>
                <tr>
                    <td><?= e(trim(($alert['contract_code'] ? $alert['contract_code'] . ' - ' : '') . (string) $alert['contract_name'])) ?></td>
                    <td><?= e(trim((string) $alert['product_name'] . ($alert['lot_code'] ? ' | ' . $alert['lot_code'] : ''))) ?></td>
                    <td><?= e((string) $currentStock) ?></td>
                    <td><?= e((string) $alert['suggestion']) ?></td>
                    <td><span class="<?= e($alert['status'] === 'Abierta' ? badge_class_for_priority($alert['priority']) : badge_class_for_status($alert['status'])) ?>"><?= e($alert['status'] === 'Abierta' ? $alert['priority'] : $alert['status']) ?></span></td>
                    <td>
                        <div class="button-group">
                            <?php if ($alert['status'] === 'Abierta'): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="resolve">
                                    <input type="hidden" name="id" value="<?= e((string) $alert['id']) ?>">
                                    <button class="button button-secondary" type="submit">Descartar</button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="request_from_alert">
                                    <input type="hidden" name="id" value="<?= e((string) $alert['id']) ?>">
                                    <button class="button button-primary" type="submit">Reponer</button>
                                </form>
                            <?php else: ?>
                                <span class="small">Sin acciones</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$alerts): ?>
                <tr>
                    <td colspan="6" class="text-center">No hay alertas registradas todavía.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
