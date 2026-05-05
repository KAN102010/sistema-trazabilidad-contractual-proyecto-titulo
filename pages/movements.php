<?php
require_login();
$pageTitle = 'Registro de movimientos';

if (is_post()) {
    verify_csrf();

    $contractId = (int) ($_POST['contract_id'] ?? 0);
    $lotId = (int) ($_POST['lot_id'] ?? 0);
    $movementTypeId = (int) ($_POST['movement_type_id'] ?? 0);
    $quantity = (float) ($_POST['quantity'] ?? 0);
    $movementDate = $_POST['movement_date'] ?: date('Y-m-d\TH:i');
    $notes = normalize_text((string) ($_POST['notes'] ?? ''));

    if ($contractId <= 0 || $lotId <= 0 || $movementTypeId <= 0 || $quantity <= 0) {
        set_flash('error', 'Completa contrato, lote, tipo de movimiento y cantidad válida.');
        redirect('movements');
    }

    if (movement_would_cause_negative_stock($contractId, $lotId, $movementTypeId, $quantity)) {
        set_flash('error', 'La salida no se puede registrar porque dejaría stock negativo en ese contrato y lote.');
        redirect('movements');
    }

    execute_sql(
        'INSERT INTO stock_movements (contract_id, lot_id, movement_type_id, quantity, movement_date, responsible_user_id, notes, created_at)
         VALUES (:contract_id,:lot_id,:movement_type_id,:quantity,:movement_date,:responsible_user_id,:notes,:created_at)',
        [
            'contract_id' => $contractId,
            'lot_id' => $lotId,
            'movement_type_id' => $movementTypeId,
            'quantity' => $quantity,
            'movement_date' => str_replace('T', ' ', $movementDate) . ':00',
            'responsible_user_id' => current_user()['id'],
            'notes' => $notes,
            'created_at' => now(),
        ]
    );

    recalculate_alerts();
    set_flash('success', 'Movimiento registrado correctamente.');
    redirect('movements');
}

$contracts = query_all('SELECT id, name, code FROM contracts WHERE is_active = 1 ORDER BY name');
$lots = query_all('SELECT l.id, l.lot_code, p.name AS product_name, l.expiry_date FROM lots l INNER JOIN products p ON p.id = l.product_id WHERE l.is_active = 1 ORDER BY p.name, l.lot_code');
$movementTypes = query_all('SELECT * FROM movement_types ORDER BY id');
$movements = query_all(
    'SELECT sm.*, c.name AS contract_name, c.code AS contract_code, l.lot_code, p.name AS product_name, mt.name AS movement_name, mt.direction, u.full_name AS responsible_name
     FROM stock_movements sm
     INNER JOIN contracts c ON c.id = sm.contract_id
     INNER JOIN lots l ON l.id = sm.lot_id
     INNER JOIN products p ON p.id = l.product_id
     INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
     INNER JOIN users u ON u.id = sm.responsible_user_id
     ORDER BY sm.movement_date DESC, sm.id DESC
     LIMIT 30'
);

$stockSummary = query_all(
    'SELECT c.name AS contract_name, p.name AS product_name, p.unit, COALESCE(SUM(mt.direction * sm.quantity),0) AS stock
     FROM contracts c
     INNER JOIN stock_movements sm ON sm.contract_id = c.id
     INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
     INNER JOIN lots l ON l.id = sm.lot_id
     INNER JOIN products p ON p.id = l.product_id
     WHERE c.is_active = 1
     GROUP BY c.id, c.name, p.id, p.name, p.unit
     ORDER BY c.name, p.name
     LIMIT 50'
);

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario de ingreso y salida de stock</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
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
                    <label>Lote / producto</label>
                    <select name="lot_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($lots as $lot): ?>
                            <option value="<?= e((string) $lot['id']) ?>"><?= e($lot['product_name'] . ' | ' . $lot['lot_code'] . ' | vence ' . format_date($lot['expiry_date'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Tipo de movimiento</label>
                    <select name="movement_type_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($movementTypes as $type): ?>
                            <option value="<?= e((string) $type['id']) ?>"><?= e($type['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Cantidad</label>
                    <input type="number" step="0.01" min="0.01" name="quantity" required>
                </div>
                <div class="full">
                    <label>Fecha y hora del movimiento</label>
                    <input type="datetime-local" name="movement_date" value="<?= e(date('Y-m-d\TH:i')) ?>" required>
                </div>
                <div class="full">
                    <label>Notas</label>
                    <textarea name="notes"></textarea>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Registrar movimiento</button>
            </div>
        </form>
    </article>

    <article class="card">
        <div class="tools">
            <h2 class="mt-0 mb-0">Stock resumido por contrato</h2>
            <div class="search-box"><input data-filter-target="#stock-summary-table" placeholder="Buscar contrato o producto..."></div>
        </div>
        <?php if (!$stockSummary): ?>
            <div class="empty">Aún no hay stock acumulado para resumir.</div>
        <?php else: ?>
        <div class="table-wrap">
            <table id="stock-summary-table">
                <thead>
                    <tr>
                        <th>Contrato</th>
                        <th>Producto</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($stockSummary as $row): ?>
                    <tr>
                        <td><?= e($row['contract_name']) ?></td>
                        <td><?= e($row['product_name']) ?></td>
                        <td><?= e(number_format((float) $row['stock'], 2, ',', '.')) . ' ' . e($row['unit']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </article>
</section>

<section class="card" style="margin-top: 18px;">
    <div class="tools">
        <h2 class="mt-0 mb-0">Últimos movimientos</h2>
        <div class="search-box"><input data-filter-target="#movements-table" placeholder="Buscar movimiento..."></div>
    </div>
    <div class="table-wrap">
        <table id="movements-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Contrato</th>
                    <th>Producto</th>
                    <th>Lote</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Responsable</th>
                    <th>Notas</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($movements as $movement): ?>
                <tr>
                    <td><?= e(format_datetime($movement['movement_date'])) ?></td>
                    <td><?= e($movement['contract_code'] . ' - ' . $movement['contract_name']) ?></td>
                    <td><?= e($movement['product_name']) ?></td>
                    <td><?= e($movement['lot_code']) ?></td>
                    <td><span class="badge <?= (int) $movement['direction'] >= 0 ? 'badge-success' : 'badge-warning' ?>"><?= e($movement['movement_name']) ?></span></td>
                    <td><?= ((int) $movement['direction'] >= 0 ? '+' : '-') . e(number_format((float) $movement['quantity'], 2, ',', '.')) ?></td>
                    <td><?= e($movement['responsible_name']) ?></td>
                    <td><?= e($movement['notes']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
