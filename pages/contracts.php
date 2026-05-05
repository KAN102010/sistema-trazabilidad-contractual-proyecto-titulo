<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de contratos';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE contracts SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Contrato desactivado correctamente.');
        redirect('contracts');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'company_id' => (int) ($_POST['company_id'] ?? 0),
        'name' => normalize_text((string) ($_POST['name'] ?? '')),
        'code' => normalize_text((string) ($_POST['code'] ?? '')),
        'priority' => normalize_text((string) ($_POST['priority'] ?? 'Media')),
        'start_date' => $_POST['start_date'] ?: null,
        'end_date' => $_POST['end_date'] ?: null,
        'notes' => normalize_text((string) ($_POST['notes'] ?? '')),
    ];

    if ($data['company_id'] <= 0 || $data['name'] === '' || $data['code'] === '') {
        set_flash('error', 'Empresa, nombre y código del contrato son obligatorios.');
        redirect('contracts');
    }

    if ($id > 0) {
        execute_sql(
            'UPDATE contracts SET company_id=:company_id, name=:name, code=:code, priority=:priority, start_date=:start_date, end_date=:end_date, notes=:notes WHERE id=:id',
            $data + ['id' => $id]
        );
        set_flash('success', 'Contrato actualizado correctamente.');
    } else {
        execute_sql(
            'INSERT INTO contracts (company_id, name, code, priority, start_date, end_date, notes, is_active, created_at) VALUES (:company_id,:name,:code,:priority,:start_date,:end_date,:notes,1,:created_at)',
            $data + ['created_at' => now()]
        );
        set_flash('success', 'Contrato creado correctamente.');
    }
    redirect('contracts');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId > 0 ? query_one('SELECT * FROM contracts WHERE id = :id', ['id' => $editId]) : null;
$companies = query_all('SELECT id, name FROM companies WHERE is_active = 1 ORDER BY name');
$contracts = query_all('SELECT ct.*, cp.name AS company_name FROM contracts ct INNER JOIN companies cp ON cp.id = ct.company_id ORDER BY ct.is_active DESC, ct.name ASC');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de contratos</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Empresa</label>
                    <select name="company_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= e((string) $company['id']) ?>" <?= (int) ($editing['company_id'] ?? 0) === (int) $company['id'] ? 'selected' : '' ?>><?= e($company['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Código</label>
                    <input name="code" value="<?= e((string) ($editing['code'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>Nombre del contrato</label>
                    <input name="name" value="<?= e((string) ($editing['name'] ?? '')) ?>" required>
                </div>
                <div>
                    <label>Prioridad operativa</label>
                    <select name="priority">
                        <?php foreach (['Alta','Media','Baja'] as $priority): ?>
                            <option value="<?= e($priority) ?>" <?= (($editing['priority'] ?? 'Media') === $priority) ? 'selected' : '' ?>><?= e($priority) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Inicio</label>
                    <input type="date" name="start_date" value="<?= e((string) ($editing['start_date'] ?? '')) ?>">
                </div>
                <div>
                    <label>Término</label>
                    <input type="date" name="end_date" value="<?= e((string) ($editing['end_date'] ?? '')) ?>">
                </div>
                <div class="full">
                    <label>Notas</label>
                    <textarea name="notes"><?= e((string) ($editing['notes'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar contrato</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=contracts">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>

    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de contratos</h2>
            <div class="search-box"><input data-filter-target="#contracts-table" placeholder="Buscar contrato..."></div>
        </div>
        <div class="table-wrap">
            <table id="contracts-table">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Contrato</th>
                    <th>Empresa</th>
                    <th>Prioridad</th>
                    <th>Vigencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($contracts as $contract): ?>
                    <tr>
                        <td><?= e($contract['code']) ?></td>
                        <td><?= e($contract['name']) ?></td>
                        <td><?= e($contract['company_name']) ?></td>
                        <td><span class="<?= e(badge_class_for_priority($contract['priority'])) ?>"><?= e($contract['priority']) ?></span></td>
                        <td><?= e(format_date($contract['start_date'])) ?> al <?= e(format_date($contract['end_date'])) ?></td>
                        <td><span class="<?= e(badge_class_for_status($contract['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $contract['is_active'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=contracts&edit=<?= e((string) $contract['id']) ?>">Editar</a>
                                <?php if ((int) $contract['is_active'] === 1): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $contract['id']) ?>">
                                    <button type="submit" class="button button-danger" data-confirm="¿Desactivar contrato?">Desactivar</button>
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
