<?php
$pageTitle = 'Ingreso al sistema';

if ($dbException instanceof Throwable) {
    require __DIR__ . '/../partials/header.php';
    ?>
    <section class="card" style="max-width: 860px; width: 100%;">
        <h2 class="mt-0">Servicio temporalmente no disponible</h2>
        <p>
            En este momento no fue posible establecer conexión con la base de datos.
            Por favor, intenta nuevamente más tarde o contacta al administrador del sistema.
        </p>
    </section>
    <?php
    require __DIR__ . '/../partials/footer.php';
    return;
}

if (is_logged_in()) {
    redirect('dashboard');
}

if (is_post()) {
    verify_csrf();

    $email = normalize_text((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        set_flash('error', 'Ingresa tu correo y tu contraseña.');
        redirect('login');
    }

    if (!attempt_login($email, $password)) {
        set_flash('error', 'Credenciales inválidas o usuario inactivo.');
        redirect('login');
    }

    set_flash('success', 'Bienvenido. La sesión quedó iniciada correctamente.');
    redirect('dashboard');
}

require __DIR__ . '/../partials/header.php';
?>

<section class="auth-card">
    <div class="auth-hero">
        <span class="badge badge-neutral">Proyecto de título 2026</span>

        <h1>Controla contratos, lotes y alertas sin planillas sueltas.</h1>

        <p>
            Este sistema aterriza el informe en una solución web real:
            autenticación, perfiles, CRUD, trazabilidad por lote,
            movimientos, alertas y reposición inteligente.
        </p>

        <div class="kpis">
            <div>2 perfiles: administrador de inventario y operador de contrato.</div>
            <div>12 tablas alineadas con el modelo relacional del informe.</div>
            <div>Alertas por stock mínimo, vencimiento, sobrestock y sugerencia de redistribución.</div>
        </div>
    </div>

    <div class="auth-form">
        <h2 class="mt-0">Iniciar sesión</h2>

        <p class="muted" style="color: var(--muted);">
            Ingresa tus credenciales asignadas para acceder al sistema.
        </p>

        <form method="post">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

            <div class="mb-3">
                <label for="email">Correo</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?= e((string) old('email')) ?>"
                    placeholder="correo@empresa.cl"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="password">Contraseña</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Ingresa tu contraseña"
                    required
                >
            </div>

            <button type="submit">Entrar al sistema</button>
        </form>
    </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>