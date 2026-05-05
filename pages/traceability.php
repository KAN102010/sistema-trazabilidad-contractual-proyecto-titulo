<?php
require_login();
$pageTitle = 'Consulta de trazabilidad';

$productId = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;
$lotId = isset($_GET['lot_id']) ? (int) $_GET['lot_id'] : 0;

$products = query_all('SELECT id, name FROM products WHERE is_active = 1 ORDER BY name');
$lots = query_all('SELECT l.id, l.lot_code, p.name AS product_name FROM lots l INNER JOIN products p ON p.id = l.product_id WHERE l.is_active = 1 ORDER BY p.name, l.lot_code');

$sql = 'SELECT sm.*, c.name AS contract_name, c.code AS contract_code, l.lot_code, p.name AS product_name, mt.name AS movement_name, mt.direction, u.full_name AS responsible_name
        FROM stock_movements sm
        INNER JOIN contracts c ON c.id = sm.contract_id
        INNER JOIN lots l ON l.id = sm.lot_id
        INNER JOIN products p ON p.id = l.product_id
        INNER JOIN movement_types mt ON mt.id = sm.movement_type_id
        INNER JOIN users u ON u.id = sm.responsible_user_id
        WHERE 1=1';
$params = [];

if ($productId > 0) {
    $sql .= ' AND p.id = :product_id';
    $params['product_id'] = $productId;
}
if ($lotId > 0) {
    $sql .= ' AND l.id = :lot_id';
    $params['lot_id'] = $lotId;
}

$sql .= ' ORDER BY sm.movement_date ASC, sm.id ASC';
$rows = ($productId > 0 || $lotId > 0) ? query_all($sql, $params) : [];

$summary = null;
if ($rows) {
    $summary = [
        'movements' => count($rows),
        'first_date' => $rows[0]['movement_date'],
        'last_date' => $rows[array_key_last($rows)]['movement_date'],
    ];
}

require __DIR__ . '/../partials/header.php';
?>
<section class="card mb-3">
    <h2 class="mt-0">Filtro de trazabilidad</h2>
    <form method="get" action="index.php">
        <input type="hidden" name="route" value="traceability">
        <div class="form-grid">
            <div>
                <label>Producto</label>
                <select name="product_id">
                    <option value="0">Todos</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= e((string) $product['id']) ?>" <?= $productId === (int) $product['id'] ? 'selected' : '' ?>><?= e($product['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Lote</label>
                <select name="lot_id">
                    <option value="0">Todos</option>
                    <?php foreach ($lots as $lot): ?>
                        <option value="<?= e((string) $lot['id']) ?>" <?= $lotId === (int) $lot['id'] ? 'selected' : '' ?>><?= e($lot['product_name'] . ' | ' . $lot['lot_code']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="button-group" style="margin-top: 16px;">
            <button type="submit">Consultar trazabilidad</button>
            <a class="button button-secondary" href="index.php?route=traceability">Limpiar</a>
        </div>
    </form>
</section>

<?php if (($productId > 0 || $lotId > 0) && !$rows): ?>
    <section class="card"><div class="empty">No se encontraron movimientos para el filtro seleccionado.</div></section>
<?php elseif ($rows): ?>
    <section class="stats mb-3" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
        <article class="stat-card"><span>Total movimientos</span><strong><?= e((string) $summary['movements']) ?></strong></article>
        <article class="stat-card"><span>Primer registro</span><strong style="font-size:1.15rem;"><?= e(format_datetime($summary['first_date'])) ?></strong></article>
        <article class="stat-card"><span>Último registro</span><strong style="font-size:1.15rem;"><?= e(format_datetime($summary['last_date'])) ?></strong></article>
    </section>

    <section class="card">
        <div class="table-wrap">
            <table>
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
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(format_datetime($row['movement_date'])) ?></td>
                        <td><?= e($row['contract_code'] . ' - ' . $row['contract_name']) ?></td>
                        <td><?= e($row['product_name']) ?></td>
                        <td><?= e($row['lot_code']) ?></td>
                        <td><span class="badge <?= (int) $row['direction'] >= 0 ? 'badge-success' : 'badge-warning' ?>"><?= e($row['movement_name']) ?></span></td>
                        <td><?= ((int) $row['direction'] >= 0 ? '+' : '-') . e(number_format((float) $row['quantity'], 2, ',', '.')) ?></td>
                        <td><?= e($row['responsible_name']) ?></td>
                        <td><?= e($row['notes']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php else: ?>
    <section class="card"><div class="empty">Selecciona un producto, un lote o ambos para revisar la trazabilidad completa.</div></section>
<?php endif; ?>
<?php require __DIR__ . '/../partials/footer.php'; ?>
