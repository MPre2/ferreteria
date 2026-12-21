<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Usuario> $usuario
 * @var array<string, string> $roleLabels
 * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null $currentUser
 */

use App\Security\AccessControl;

$activeUserId = $currentUser['id_usuario'] ?? null;
?>
<div class="usuario index content">
    <?= $this->Html->link(__('Nuevo Usuario'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Usuarios') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('nombre_usuario', __('Usuario')) ?></th>
                    <th><?= $this->Paginator->sort('rol', __('Rol')) ?></th>
                    <th><?= $this->Paginator->sort('fecha_creacion', __('Fecha de creación')) ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuario as $usuarioEntity): ?>
                <?php $isSelf = $activeUserId !== null && (int)$usuarioEntity->id_usuario === $activeUserId; ?>
                <tr>
                    <td>
                        <?= h($usuarioEntity->nombre_usuario) ?>
                        <?php if ($isSelf) : ?>
                            <span class="badge-self">Tu sesión</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="role-pill role-pill-<?= h(strtolower((string)$usuarioEntity->rol)) ?>">
                            <?= h($roleLabels[$usuarioEntity->rol] ?? AccessControl::roleLabel($usuarioEntity->rol)) ?>
                        </span>
                    </td>
                    <td><?= h($usuarioEntity->fecha_creacion) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $usuarioEntity->id_usuario]) ?>
                        <?= $this->Html->link(__('Editar'), ['action' => 'edit', $usuarioEntity->id_usuario]) ?>
                        <?php if (!$isSelf) : ?>
                            <?= $this->Form->postLink(
                                __('Eliminar'),
                                ['action' => 'delete', $usuarioEntity->id_usuario],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir'),
                                ]
                            ) ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('Anterior')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('Siguiente') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Pagina {{page}} de {{pages}}, mostrando {{current}} registro(s) de {{count}} total')) ?></p>
    </div>
</div>
