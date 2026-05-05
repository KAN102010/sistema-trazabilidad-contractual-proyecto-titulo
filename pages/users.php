<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de usuarios';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE users SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Usuario desactivado correctamente.');
        redirect('users');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'role_id' => (int) ($_POST['role_id'] ?? 0),
        'full_name' => normalize_text((string) ($_POST['full_name'] ?? '')),
        'email' => normalize_text((string) ($_POST['email'] ?? '')),
    ];
    $password = (string) ($_POST['password'] ?? '');

    if ($data['role_id'] <= 0 || $data['full_name'] === '' || $data['email'] === '') {
        set_flash('error', 'Rol, nombre y correo son obligatorios.');
        redirect('users');
    }

    if ($id > 0) {
        execute_sql('UPDATE users SET role_id=:role_id, full_name=:full_name, email=:email WHERE id=:id', $data + ['id' => $id]);
        if ($password !== '') {
            execute_sql('UPDATE users SET password_hash = :password_hash WHERE id = :id', [
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'id' => $id,
            ]);
        }
        set_flash('success', 'Usuario actualizado correctamente.');
    } else {
        if ($password === '') {
            set_flash('error', 'La contraseña es obligatoria para crear usuarios.');
            redirect('users');
        }
        execute_sql('INSERT INTO users (role_id, full_name, email, password_hash, is_active, created_at) VALUES (:role_id,:full_name,:email,:password_hash,1,:created_at)', $data + [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => now(),
        ]);
        set_flash('success', 'Usuario creado correctamente.');
    }

    redirect('users');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId ? query_one('SELECT * FROM users WHERE id = :id', ['id' => $editId]) : null;
$roles = query_all('SELECT id, name, slug FROM roles ORDER BY id');
$users = query_all('SELECT u.*, r.name AS role_name, r.slug AS role_slug FROM users u INNER JOIN roles r ON r.id = u.role_id ORDER BY u.is_active DESC, u.full_name');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de usuarios</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="form-grid">
                <div>
                    <label>Rol</label>
                    <select name="role_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= e((string) $role['id']) ?>" <?= (int) ($editing['role_id'] ?? 0) === (int) $role['id'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Nombre completo</label>
                    <input name="full_name" value="<?= e((string) ($editing['full_name'] ?? '')) ?>" required>
                </div>
                <div class="full">
                    <label>Correo</label>
                    <input type="email" name="email" value="<?= e((string) ($editing['email'] ?? '')) ?>" required>
                </div>
                <div class="full">
                    <label><?= $editing ? 'Nueva contraseña (solo si quieres cambiarla)' : 'Contraseña' ?></label>
                    <input type="password" name="password" <?= $editing ? '' : 'required' ?>>
                </div>
            </div>
            <div class="button-group" style="margin-top: 16px;">
                <button type="submit">Guardar usuario</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=users">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>
    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de usuarios</h2>
            <div class="search-box"><input data-filter-target="#users-table" placeholder="Buscar usuario o rol..."></div>
        </div>
        <div class="table-wrap">
            <table id="users-table">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $userRow): ?>
                    <tr>
                        <td><?= e($userRow['full_name']) ?></td>
                        <td><?= e($userRow['email']) ?></td>
                        <td><span class="badge badge-neutral"><?= e($userRow['role_name']) ?></span></td>
                        <td><span class="<?= e(badge_class_for_status($userRow['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $userRow['is_active'] ? 'Activo' : 'Inactivo' ?></span></td>
                        <td><?= e(format_datetime($userRow['created_at'])) ?></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=users&edit=<?= e((string) $userRow['id']) ?>">Editar</a>
                                <?php if ((int) $userRow['is_active'] === 1 && (int) $userRow['id'] !== (int) current_user()['id']): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $userRow['id']) ?>">
                                    <button class="button button-danger" type="submit" data-confirm="¿Desactivar usuario?">Desactivar</button>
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
