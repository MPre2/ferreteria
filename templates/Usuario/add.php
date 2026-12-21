<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuarioEntity
 * @var array<string, string> $roles
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Listar usuarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuario form content">
            <?= $this->Form->create($usuarioEntity) ?>
            <fieldset>
                <legend><?= __('Nuevo usuario') ?></legend>
                <?= $this->Form->control('nombre_usuario', [
                    'label' => 'Nombre de usuario',
                    'maxlength' => 50,
                    'autocomplete' => 'off',
                ]) ?>
                <?= $this->Form->control('contrasena', [
                    'type' => 'password',
                    'label' => 'Contraseña (mínimo 6 caracteres)',
                    'value' => '',
                    'autocomplete' => 'new-password',
                    'required' => true,
                ]) ?>
                <?= $this->Form->control('rol', [
                    'type' => 'select',
                    'label' => 'Rol y permisos',
                    'options' => $roles,
                    'empty' => 'Seleccioná un rol',
                    'required' => true,
                ]) ?>
            </fieldset>
            <?= $this->Form->button(__('Guardar usuario')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
