<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuarioEntity
 * @var array<string, string> $roles
 * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null $currentUser
 */

$isSelf = ($currentUser['id_usuario'] ?? null) === (int)$usuarioEntity->id_usuario;
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?php if (!$isSelf) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar'),
                    ['action' => 'delete', $usuarioEntity->id_usuario],
                    [
                        'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir'),
                        'class' => 'side-nav-item',
                    ],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar usuarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuario form content">
            <?= $this->Form->create($usuarioEntity) ?>
            <fieldset>
                <legend><?= __('Editar usuario') ?></legend>
                <?= $this->Form->control('nombre_usuario', [
                    'label' => 'Nombre de usuario',
                    'maxlength' => 50,
                    'autocomplete' => 'off',
                ]) ?>
                <?= $this->Form->control('contrasena', [
                    'type' => 'password',
                    'label' => 'Nueva contraseña (dejar en blanco para mantener la actual)',
                    'value' => '',
                    'required' => false,
                    'autocomplete' => 'new-password',
                ]) ?>
                <?= $this->Form->control('rol', [
                    'type' => 'select',
                    'label' => 'Rol y permisos',
                    'options' => $roles,
                    'required' => true,
                ]) ?>
            </fieldset>
            <?= $this->Form->button(__('Guardar cambios')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
