<?php
require_login();
require_role('admin');
$pageTitle = 'Gestión de categorías';

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'deactivate') {
        execute_sql('UPDATE categories SET is_active = 0 WHERE id = :id', ['id' => (int) $_POST['id']]);
        set_flash('success', 'Categoría desactivada correctamente.');
        redirect('categories');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $name = normalize_text((string) ($_POST['name'] ?? ''));
    $description = normalize_text((string) ($_POST['description'] ?? ''));

    if ($name === '') {
        set_flash('error', 'El nombre de la categoría es obligatorio.');
        redirect('categories');
    }

    if ($id > 0) {
        execute_sql('UPDATE categories SET name = :name, description = :description WHERE id = :id', compact('name', 'description', 'id'));
        set_flash('success', 'Categoría actualizada correctamente.');
    } else {
        execute_sql('INSERT INTO categories (name, description, is_active, created_at) VALUES (:name,:description,1,:created_at)', [
            'name' => $name,
            'description' => $description,
            'created_at' => now(),
        ]);
        set_flash('success', 'Categoría creada correctamente.');
    }

    redirect('categories');
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editing = $editId ? query_one('SELECT * FROM categories WHERE id = :id', ['id' => $editId]) : null;
$categories = query_all('SELECT * FROM categories ORDER BY is_active DESC, name ASC');

require __DIR__ . '/../partials/header.php';
?>
<section class="grid grid-2">
    <article class="card" id="formulario">
        <h2 class="mt-0">Formulario CRUD de categorías</h2>
        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? 0)) ?>">
            <div class="mb-3">
                <label>Nombre</label>
                <input name="name" value="<?= e((string) ($editing['name'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="description"><?= e((string) ($editing['description'] ?? '')) ?></textarea>
            </div>
            <div class="button-group">
                <button type="submit">Guardar categoría</button>
                <?php if ($editing): ?><a class="button button-secondary" href="index.php?route=categories">Cancelar</a><?php endif; ?>
            </div>
        </form>
    </article>
    <article class="card" id="listado">
        <div class="tools">
            <h2 class="mt-0 mb-0">Listado de categorías</h2>
            <div class="search-box"><input data-filter-target="#categories-table" placeholder="Buscar categoría..."></div>
        </div>
        <div class="table-wrap">
            <table id="categories-table">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= e($category['name']) ?></td>
                        <td><?= e($category['description']) ?></td>
                        <td><span class="<?= e(badge_class_for_status($category['is_active'] ? 'Activa' : 'Inactiva')) ?>"><?= $category['is_active'] ? 'Activa' : 'Inactiva' ?></span></td>
                        <td>
                            <div class="button-group">
                                <a class="button button-secondary" href="index.php?route=categories&edit=<?= e((string) $category['id']) ?>">Editar</a>
                                <?php if ((int) $category['is_active'] === 1): ?>
                                <form method="post">
                                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="deactivate">
                                    <input type="hidden" name="id" value="<?= e((string) $category['id']) ?>">
                                    <button class="button button-danger" type="submit" data-confirm="¿Desactivar categoría?">Desactivar</button>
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
