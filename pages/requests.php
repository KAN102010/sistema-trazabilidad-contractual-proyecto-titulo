<?php
require_login();
$pageTitle = 'Solicitudes de reposición';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $contractId = (int) ($_POST['contract_id'] ?? 0);
        $productId = (int) ($_POST['product_id'] ?? 0);
        $priority = normalize_text((string) ($_POST['priority'] ?? 'Media'));
        $quantity = (float) ($_POST['requested_quantity'] ?? 0);
        $reason = normalize_text((string) ($_POST['reason'] ?? ''));

        if ($contractId <= 0 || $productId <= 0 || $quantity <= 0 || $reason === '') {
            set_flash('error', 'Debes completar contrato, producto, cantidad y motivo.');
            redirect('requests');
        }

        execute_sql(
            "INSERT INTO replenishment_requests (contract_id, product_id, requested_by_user_id, priority, requested_quantity, reason, status, created_at, updated_at)
             VALUES (:contract_id,:product_id,:requested_by_user_id,:priority,:requested_quantity,:reason,'Pendiente',:created_at,:updated_at)",
            [
                'contract_id' => $contractId,
                'product_id' => $productId,
                'requested_by_user_id' => current_user()['id'],
                'priority' => $priority,
                'requested_quantity' => $quantity,
                'reason' => $reason,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        set_flash('success', 'Solicitud registrada correctamente.');
        redirect('requests');
    }

    if (in_array($action, ['approve', 'reject'], true)) {
        require_role('admin');
        $status = $action === 'approve' ? 'Aprobada' : 'Rechazada';
        execute_sql('UPDATE replenishment_requests SET status = :status, updated_at = :updated_at WHERE id = :id', [
            'status' => $status,
            'updated_at' => now(),
            'id' => (int) $_POST['id'],
        ]);
        set_flash('success', 'Solicitud actualizada correctamente.');
        redirect('requests');
    }
}

$contracts = query_all('SELECT id, code, name FROM contracts WHERE is_active = 1 ORDER BY name');
$products = query_all('SELECT id, name FROM products WHERE is_active = 1 ORDER BY name');
$requests = query_all(
    "SELECT rr.*, c.name AS contract_name, c.code AS contract_code, p.name AS product_name, u.full_name AS requested_by_name
     FROM replenishment_requests rr
     INNER JOIN contracts c ON c.id = rr.contract_id
     INNER JOIN products p ON p.id = rr.product_id
     INNER JOIN users u ON u.id = rr.requested_by_user_id
     ORDER BY (rr.status = 'Pendiente') DESC, FIELD(rr.priority, 'Alta','Media','Baja'), rr.created_at DESC"
);

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario de solicitud de reposición</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
            <div class="form-grid">
                <div>
                    <label>Contrato</label>
                    <select name="contract_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($contracts as $contract): ?>
                            <option value="<?= e((string) $contract['id']) ?>"><?= e($contract['code'] . ' - ' . $contract['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Producto</label>
                    <select name="product_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= e((string) $product['id']) ?>"><?= e($product['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Prioridad</label>
                    <select name="priority">
                        <?php foreach (['Alta','Media','Baja'] as $priority): ?>
                            <option value="<?= e($priority) ?>"><?= e($priority) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Cantidad solicitada</label>
                    <input type="number" min="0.01" step="0.01" name="requested_quantity" required>
                </div>
                <div class="full">
                    <label>Motivo</label>
                    <textarea name="reason" required></textarea>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar solicitud</button>
            </div>
        </form>
    </article>

    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Bandeja de solicitudes</h2>
            <div class="search-box"><input data-filter-target="#requests-table" placeholder="Buscar solicitud..."></div>
        </div>
        <div class="table-wrap">
            <table id="requests-table">
                <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Contrato</th>
                    <th>Producto</th>
                    <th>Prioridad</th>
                    <th>Cantidad</th>
                    <th>Solicitante</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?= e(format_datetime($request['created_at'])) ?></td>
                        <td><?= e($request['contract_code'] . ' - ' . $request['contract_name']) ?></td>
                        <td><?= e($request['product_name']) ?></td>
                        <td><span class="<?= e(badge_class_for_priority($request['priority'])) ?>"><?= e($request['priority']) ?></span></td>
                        <td><?= e(number_format((float) $request['requested_quantity'], 2, ',', '.')) ?></td>
                        <td><?= e($request['requested_by_name']) ?></td>
                        <td><?= e($request['reason']) ?></td>
                        <td><span class="<?= e(badge_class_for_status($request['status'])) ?>"><?= e($request['status']) ?></span></td>
                        <td>
                            <?php if (current_user()['role_slug'] === 'admin' && $request['status'] === 'Pendiente'): ?>
                                <div class="button-group">
                                    <form method="post">
                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="id" value="<?= e((string) $request['id']) ?>">
                                        <button class="button button-success" type="submit">Aprobar</button>
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <input type="hidden" name="id" value="<?= e((string) $request['id']) ?>">
                                        <button class="button button-danger" type="submit">Rechazar</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="small" style="color: var(--muted);">Sin acciones</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
