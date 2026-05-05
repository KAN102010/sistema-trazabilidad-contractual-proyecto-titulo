<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de productos';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE products SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Producto desactivado correctamente.');
        redirect('products');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'category_id' => (int) ($_POST['category_id'] ?? 0),
        'name' => normalize_text((string) ($_POST['name'] ?? '')),
        'sku' => normalize_text((string) ($_POST['sku'] ?? '')),
        'unit' => normalize_text((string) ($_POST['unit'] ?? 'unidad')),
        'min_stock' => (float) ($_POST['min_stock'] ?? 0),
        'description' => normalize_text((string) ($_POST['description'] ?? '')),
    ];

    if ($data['category_id'] <= 0 || $data['name'] === '') {
        set_flash('error', 'Categoría y nombre del producto son obligatorios.');
        redirect('products');
    }

    if ($id > 0) {
        execute_sql(
            'UPDATE products SET category_id=:category_id, name=:name, sku=:sku, unit=:unit, min_stock=:min_stock, description=:description WHERE id=:id',
            $data + ['id' => $id]
        );
        set_flash('success', 'Producto actualizado correctamente.');
    } else {
        execute_sql(
            'INSERT INTO products (category_id, name, sku, unit, min_stock, description, is_active, created_at) VALUES (:category_id,:name,:sku,:unit,:min_stock,:description,1,:created_at)',
            $data + ['created_at' => now()]
        );
        set_flash('success', 'Producto creado correctamente.');
    }

    redirect('products');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId ? query_one('SELECT * FROM products WHERE id = :id', ['id' => $editId]) : null;
$categories = query_all('SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name');
$products = query_all('SELECT p.*, c.name AS category_name FROM products p INNER JOIN categories c ON c.id = p.category_id ORDER BY p.is_active DESC, p.name');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de productos</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Categoría</label>
                    <select name="category_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e((string) $category['id']) ?>" <?= (int) ($editing['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>SKU</label>
                    <input name="sku" value="<?= e((string) ($editing['sku'] ?? '')) ?>">
                </div>
                <div>
                    <label>Nombre</label>
                    <input name="name" value="<?= e((string) ($editing['name'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>Unidad</label>
                    <input name="unit" value="<?= e((string) ($editing['unit'] ?? 'unidad')) ?>">
                </div>
                <div>
                    <label>Stock mínimo</label>
                    <input type="number" step="0.01" min="0" name="min_stock" value="<?= e((string) ($editing['min_stock'] ?? '0')) ?>">
                </div>
                <div class="full">
                    <label>Descripción</label>
                    <textarea name="description"><?= e((string) ($editing['description'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar producto</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=products">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>
    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de productos</h2>
            <div class="search-box"><input data-filter-target="#products-table" placeholder="Buscar producto, SKU o categoría..."></div>
        </div>
        <div class="table-wrap">
            <table id="products-table">
                <thead>
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>SKU</th>
                    <th>Unidad</th>
                    <th>Stock mínimo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= e($product['name']) ?></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e($product['sku']) ?></td>
                        <td><?= e($product['unit']) ?></td>
                        <td><?= e(number_format((float) $product['min_stock'], 2, ',', '.')) ?></td>
                        <td><span class="<?= e(badge_class_for_status($product['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $product['is_active'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=products&edit=<?= e((string) $product['id']) ?>">Editar</a>
                                <?php if ((int) $product['is_active'] === 1): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $product['id']) ?>">
                                    <button class="button button-danger" type="submit" data-confirm="¿Desactivar producto?">Desactivar</button>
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
