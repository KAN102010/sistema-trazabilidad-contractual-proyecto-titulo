<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de empresas';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE companies SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Empresa desactivada correctamente.');
        redirect('companies');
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
        set_flash('error', 'El nombre de la empresa es obligatorio.');
        redirect('companies');
    }

    if ($id > 0) {
        execute_sql(
            'UPDATE companies SET name=:name, tax_id=:tax_id, contact_name=:contact_name, contact_email=:contact_email, phone=:phone WHERE id=:id',
            $data + ['id' => $id]
        );
        set_flash('success', 'Empresa actualizada correctamente.');
    } else {
        execute_sql(
            'INSERT INTO companies (name, tax_id, contact_name, contact_email, phone, is_active, created_at) VALUES (:name,:tax_id,:contact_name,:contact_email,:phone,1,:created_at)',
            $data + ['created_at' => now()]
        );
        set_flash('success', 'Empresa registrada correctamente.');
    }

    redirect('companies');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId > 0 ? query_one('SELECT * FROM companies WHERE id = :id', ['id' => $editId]) : null;
$companies = query_all('SELECT * FROM companies ORDER BY is_active DESC, name ASC');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de empresas</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Nombre</label>
                    <input name="name" value="<?= e((string) ($editing['name'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>RUT empresa</label>
                    <input name="tax_id" value="<?= e((string) ($editing['tax_id'] ?? '')) ?>">
                </div>
                <div>
                    <label>Contacto</label>
                    <input name="contact_name" value="<?= e((string) ($editing['contact_name'] ?? '')) ?>">
                </div>
                <div>
                    <label>Correo contacto</label>
                    <input type="email" name="contact_email" value="<?= e((string) ($editing['contact_email'] ?? '')) ?>">
                </div>
                <div class="full">
                    <label>Teléfono</label>
                    <input name="phone" value="<?= e((string) ($editing['phone'] ?? '')) ?>">
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar empresa</button>
                <?php if ($editing): ?>
                    <a class="button button-secondary" href="index.php?route=companies">Cancelar edición</a>
                <?php endif; ?>
            </div>
        </form>
    </article>

    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de empresas</h2>
            <div class="search-box">
                <input data-filter-target="#companies-table" placeholder="Buscar empresa...">
            </div>
        </div>
        <div class="table-wrap">
            <table id="companies-table">
                <thead>
                    <tr>
                        <th>Empresa</th>
                        <th>RUT</th>
                        <th>Contacto</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?= e($company['name']) ?></td>
                        <td><?= e($company['tax_id']) ?></td>
                        <td><?= e($company['contact_name']) ?></td>
                        <td><?= e($company['contact_email']) ?></td>
                        <td><span class="<?= e(badge_class_for_status($company['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $company['is_active'] ? 'Activa' : 'Inactiva' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=companies&edit=<?= e((string) $company['id']) ?>">Editar</a>
                                <?php if ((int) $company['is_active'] === 1): ?>
                                    <form method="post">
                                        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="deactivate">
                                        <input type="hidden" name="id" value="<?= e((string) $company['id']) ?>">
                                        <button class="button button-danger" type="submit" data-confirm="¿Seguro que quieres desactivar esta empresa?">Desactivar</button>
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
