<?php
/**
 * @var \App\View\AppView $this
 * @var string|null $redirectTarget
 * @var string $usernameValue
 * @var array<string, string> $roleDescriptions
 * @var array<string, string> $roleLabels
 */

$this->assign('title', 'Bienvenida e inicio de sesión');
?>
<main class="auth-shell">
    <section class="auth-hero" aria-label="Bienvenida al sistema Sandra Bulon">
        <div class="auth-hero-art" aria-hidden="true">
            <span class="auth-orb auth-orb-one"></span>
            <span class="auth-orb auth-orb-two"></span>
        </div>

        <div class="auth-hero-content">
            <div class="brand auth-brand">
                <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
                <span class="brand-copy">
                    <strong>Sandra <span>Bulon</span></strong>
                    <small>FERRETERÍA · GESTIÓN</small>
                </span>
            </div>

            <p class="eyebrow auth-eyebrow">SISTEMA INTEGRAL DE GESTIÓN</p>
            <h1>Bienvenido a tu espacio de trabajo diario</h1>
            <p class="auth-hero-lead">
                Administrá ventas, stock, clientes, cuentas corrientes, compras y auditoría
                de accesos desde un solo lugar, con permisos claros para cada perfil.
            </p>

            <ul class="auth-features">
                <li>
                    <span class="auth-feature-icon" aria-hidden="true">↗</span>
                    <div>
                        <strong>Ventas y stock en tiempo real</strong>
                        <p>Control automático de existencias y alertas de stock mínimo.</p>
                    </div>
                </li>
                <li>
                    <span class="auth-feature-icon" aria-hidden="true">≡</span>
                    <div>
                        <strong>Clientes y cuentas corrientes</strong>
                        <p>Seguimiento de saldos y validación de límites de crédito.</p>
                    </div>
                </li>
                <li>
                    <span class="auth-feature-icon" aria-hidden="true">◉</span>
                    <div>
                        <strong>Acceso seguro y trazable</strong>
                        <p>Cada ingreso, cierre e intento se registra para auditoría.</p>
                    </div>
                </li>
            </ul>

            <div class="auth-roles" aria-label="Perfiles del sistema">
                <p class="auth-roles-title">PERFILES DE ACCESO</p>
                <div class="auth-role-grid">
                    <?php foreach ($roleLabels as $roleKey => $roleName) : ?>
                        <article class="auth-role-card">
                            <span class="role-pill role-pill-<?= h(strtolower($roleKey)) ?>"><?= h($roleName) ?></span>
                            <p><?= h($roleDescriptions[$roleKey] ?? '') ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <footer class="auth-hero-footer">
            <span>Sandra Bulon · Ferretería - BGP Group</span>
            <span>Acceso exclusivo para personal autorizado</span>
        </footer>
    </section>

    <section class="auth-panel" aria-labelledby="login-title">
        <div class="auth-card">
            <div class="auth-card-header">
                <p class="eyebrow">INGRESO AL SISTEMA</p>
                <h2 id="login-title">Iniciar sesión</h2>
                <p class="auth-card-subtitle">Ingresá con tu usuario y contraseña para continuar.</p>
            </div>

            <?= $this->Flash->render() ?>

            <?= $this->Form->create(null, [
                'url' => ['controller' => 'Usuario', 'action' => 'login'],
                'class' => 'auth-form',
            ]) ?>
                <?php if ($redirectTarget !== null) : ?>
                    <?= $this->Form->hidden('redirect', ['value' => $redirectTarget]) ?>
                <?php endif; ?>

                <div class="auth-field">
                    <?= $this->Form->label('nombre_usuario', 'Nombre de usuario') ?>
                    <?= $this->Form->text('nombre_usuario', [
                        'id' => 'nombre_usuario',
                        'value' => $usernameValue,
                        'placeholder' => 'Ej: admin o vendedor1',
                        'autocomplete' => 'username',
                        'required' => true,
                        'autofocus' => true,
                    ]) ?>
                </div>

                <div class="auth-field">
                    <?= $this->Form->label('contrasena', 'Contraseña') ?>
                    <div class="password-field">
                        <?= $this->Form->password('contrasena', [
                            'id' => 'contrasena',
                            'value' => '',
                            'placeholder' => 'Ingresá tu contraseña',
                            'autocomplete' => 'current-password',
                            'required' => true,
                        ]) ?>
                        <button
                            type="button"
                            class="password-toggle"
                            id="toggle-password"
                            aria-label="Mostrar contraseña"
                            aria-controls="contrasena"
                            aria-pressed="false"
                        >Mostrar</button>
                    </div>
                </div>

                <?= $this->Form->button('Ingresar al sistema', [
                    'class' => 'button button-primary auth-submit',
                    'type' => 'submit',
                ]) ?>
            <?= $this->Form->end() ?>

            <div class="auth-help">
                <span aria-hidden="true">✦</span>
                <p>
                    ¿No tenés acceso o olvidaste tu contraseña?
                    Solicitá el alta o restablecimiento a un <strong>Administrador</strong>.
                </p>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const toggle = document.getElementById('toggle-password');
    const input = document.getElementById('contrasena');
    if (!toggle || !input) {
        return;
    }

    toggle.addEventListener('click', function () {
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        toggle.textContent = showing ? 'Mostrar' : 'Ocultar';
        toggle.setAttribute('aria-pressed', showing ? 'false' : 'true');
        toggle.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
    });
})();
</script>
