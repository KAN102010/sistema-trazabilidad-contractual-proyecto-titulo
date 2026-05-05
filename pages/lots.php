<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de lotes';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE lots SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Lote desactivado correctamente.');
        redirect('lots');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'product_id' => (int) ($_POST['product_id'] ?? 0),
        'supplier_id' => (int) ($_POST['supplier_id'] ?? 0),
        'lot_code' => normalize_text((string) ($_POST['lot_code'] ?? '')),
        'expiry_date' => $_POST['expiry_date'] ?: null,
        'unit_cost' => (float) ($_POST['unit_cost'] ?? 0),
        'notes' => normalize_text((string) ($_POST['notes'] ?? '')),
    ];

    if ($data['product_id'] <= 0 || $data['supplier_id'] <= 0 || $data['lot_code'] === '') {
        set_flash('error', 'Producto, proveedor y código de lote son obligatorios.');
        redirect('lots');
    }

    if ($id > 0) {
        execute_sql(
            'UPDATE lots SET product_id=:product_id, supplier_id=:supplier_id, lot_code=:lot_code, expiry_date=:expiry_date, unit_cost=:unit_cost, notes=:notes WHERE id=:id',
            $data + ['id' => $id]
        );
        set_flash('success', 'Lote actualizado correctamente.');
    } else {
        execute_sql(
            'INSERT INTO lots (product_id, supplier_id, lot_code, expiry_date, unit_cost, notes, is_active, created_at) VALUES (:product_id,:supplier_id,:lot_code,:expiry_date,:unit_cost,:notes,1,:created_at)',
            $data + ['created_at' => now()]
        );
        set_flash('success', 'Lote creado correctamente.');
    }

    redirect('lots');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId ? query_one('SELECT * FROM lots WHERE id = :id', ['id' => $editId]) : null;
$products = query_all('SELECT id, name FROM products WHERE is_active = 1 ORDER BY name');
$suppliers = query_all('SELECT id, name FROM suppliers WHERE is_active = 1 ORDER BY name');
$lots = query_all(
    'SELECT l.*, p.name AS product_name, s.name AS supplier_name
     FROM lots l
     INNER JOIN products p ON p.id = l.product_id
     INNER JOIN suppliers s ON s.id = l.supplier_id
     ORDER BY l.is_active DESC, l.created_at DESC'
);

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de lotes</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Producto</label>
                    <select name="product_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= e((string) $product['id']) ?>" <?= (int) ($editing['product_id'] ?? 0) === (int) $product['id'] ? 'selected' : '' ?>><?= e($product['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Proveedor</label>
                    <select name="supplier_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= e((string) $supplier['id']) ?>" <?= (int) ($editing['supplier_id'] ?? 0) === (int) $supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Código de lote</label>
                    <input name="lot_code" value="<?= e((string) ($editing['lot_code'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>Vencimiento</label>
                    <input type="date" name="expiry_date" value="<?= e((string) ($editing['expiry_date'] ?? '')) ?>">
                </div>
                <div>
                    <label>Costo unitario</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" value="<?= e((string) ($editing['unit_cost'] ?? '0')) ?>">
                </div>
                <div class="full">
                    <label>Notas</label>
                    <textarea name="notes"><?= e((string) ($editing['notes'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar lote</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=lots">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>
    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de lotes</h2>
            <div class="search-box"><input data-filter-target="#lots-table" placeholder="Buscar lote, producto o proveedor..."></div>
        </div>
        <div class="table-wrap">
            <table id="lots-table">
                <thead>
                <tr>
                    <th>Lote</th>
                    <th>Producto</th>
                    <th>Proveedor</th>
                    <th>Vencimiento</th>
                    <th>Costo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($lots as $lot): ?>
                    <tr>
                        <td><?= e($lot['lot_code']) ?></td>
                        <td><?= e($lot['product_name']) ?></td>
                        <td><?= e($lot['supplier_name']) ?></td>
                        <td><?= e(format_date($lot['expiry_date'])) ?></td>
                        <td>$<?= e(number_format((float) $lot['unit_cost'], 0, ',', '.')) ?></td>
                        <td><span class="<?= e(badge_class_for_status($lot['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $lot['is_active'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=lots&edit=<?= e((string) $lot['id']) ?>">Editar</a>
                                <?php if ((int) $lot['is_active'] === 1): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $lot['id']) ?>">
                                    <button class="button button-danger" type="submit" data-confirm="¿Desactivar lote?">Desactivar</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
