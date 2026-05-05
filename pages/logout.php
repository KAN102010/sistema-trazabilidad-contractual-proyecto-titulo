<?php
if (is_logged_in()) {
    logout_user();
}
set_flash('success', 'Sesión cerrada correctamente.');
redirect('login');
