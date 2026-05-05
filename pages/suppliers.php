<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de proveedores';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE suppliers SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Proveedor desactivado correctamente.');
        redirect('suppliers');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'name' => normalize_text((string) ($_POST['name'] ?? '')),
        'tax_id' => normalize_text((string) ($_POST['tax_id'] ?? '')),
        'contact_name' => normalize_text((string) ($_POST['contact_name'] ?? '')),
        'contact_email' => normalize_text((string) ($_POST['contact_email'] ?? '')),
        'phone' => normalize_text((string) ($_POST['phone'] ?? '')),
    ];

    if ($data['name'] === '') {
        set_flash('error', 'El nombre del proveedor es obligatorio.');
        redirect('suppliers');
    }

    if ($id > 0) {
        execute_sql('UPDATE suppliers SET name=:name, tax_id=:tax_id, contact_name=:contact_name, contact_email=:contact_email, phone=:phone WHERE id=:id', $data + ['id' => $id]);
        set_flash('success', 'Proveedor actualizado correctamente.');
    } else {
        execute_sql('INSERT INTO suppliers (name, tax_id, contact_name, contact_email, phone, is_active, created_at) VALUES (:name,:tax_id,:contact_name,:contact_email,:phone,1,:created_at)', $data + ['created_at' => now()]);
        set_flash('success', 'Proveedor creado correctamente.');
    }

    redirect('suppliers');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId ? query_one('SELECT * FROM suppliers WHERE id = :id', ['id' => $editId]) : null;
$suppliers = query_all('SELECT * FROM suppliers ORDER BY is_active DESC, name');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de proveedores</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Nombre</label>
                    <input name="name" value="<?= e((string) ($editing['name'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>RUT</label>
                    <input name="tax_id" value="<?= e((string) ($editing['tax_id'] ?? '')) ?>">
                </div>
                <div>
                    <label>Contacto</label>
                    <input name="contact_name" value="<?= e((string) ($editing['contact_name'] ?? '')) ?>">
                </div>
                <div>
                    <label>Correo</label>
                    <input type="email" name="contact_email" value="<?= e((string) ($editing['contact_email'] ?? '')) ?>">
                </div>
                <div class="full">
                    <label>Teléfono</label>
                    <input name="phone" value="<?= e((string) ($editing['phone'] ?? '')) ?>">
                </div>
            </div>
            <div class="button-group" style="margin-top:16px;">
                <button type="submit">Guardar proveedor</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=suppliers">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>
    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de proveedores</h2>
            <div class="search-box"><input data-filter-target="#suppliers-table" placeholder="Buscar proveedor..."></div>
        </div>
        <div class="table-wrap">
            <table id="suppliers-table">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>RUT</th>
                        <th>Contacto</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($suppliers as $supplier): ?>
                    <tr>
                        <td><?= e($supplier['name']) ?></td>
                        <td><?= e($supplier['tax_id']) ?></td>
                        <td><?= e($supplier['contact_name']) ?></td>
                        <td><?= e($supplier['contact_email']) ?></td>
                        <td><?= e($supplier['phone']) ?></td>
                        <td><span class="<?= e(badge_class_for_status($supplier['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $supplier['is_active'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=suppliers&edit=<?= e((string) $supplier['id']) ?>">Editar</a>
                                <?php if ((int) $supplier['is_active'] === 1): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $supplier['id']) ?>">
                                    <button class="button button-danger" type="submit" data-confirm="¿Desactivar proveedor?">Desactivar</button>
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
