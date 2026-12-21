<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Usuario $usuarioEntity
 * @var array<string, string> $roleLabels
 * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null $currentUser
 */

use App\Security\AccessControl;

$isSelf = ($currentUser['id_usuario'] ?? null) === (int)$usuarioEntity->id_usuario;
$roleKey = strtoupper((string)$usuarioEntity->rol);
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Editar usuario'), ['action' => 'edit', $usuarioEntity->id_usuario], ['class' => 'side-nav-item']) ?>
            <?php if (!$isSelf) : ?>
                <?= $this->Form->postLink(
                    __('Eliminar usuario'),
                    ['action' => 'delete', $usuarioEntity->id_usuario],
                    [
                        'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir'),
                        'class' => 'side-nav-item',
                    ],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(__('Listar usuarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('Nuevo Usuario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuario view content">
            <h3>
                <?= h($usuarioEntity->nombre_usuario) ?>
                <?php if ($isSelf) : ?>
                    <span class="badge-self">Tu sesión</span>
                <?php endif; ?>
            </h3>
            <table>
                <tr>
                    <th><?= __('Rol') ?></th>
                    <td>
                        <span class="role-pill role-pill-<?= h(strtolower($roleKey)) ?>">
                            <?= h($roleLabels[$usuarioEntity->rol] ?? AccessControl::roleLabel($usuarioEntity->rol)) ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th><?= __('Alcance') ?></th>
                    <td><?= h(AccessControl::ROLE_DESCRIPTIONS[$roleKey] ?? '') ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha de creación') ?></th>
                    <td><?= h($usuarioEntity->fecha_creacion) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
