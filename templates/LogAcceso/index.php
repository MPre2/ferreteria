<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LogAcceso> $logAcceso
 */

use App\Security\AccessControl;
?>
<div class="logAcceso index content">
    <h3><?= __('Registro de accesos') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_log', __('ID')) ?></th>
                    <th><?= $this->Paginator->sort('id_usuario', __('Usuario')) ?></th>
                    <th><?= __('Rol') ?></th>
                    <th><?= $this->Paginator->sort('fecha_hora', __('Fecha y hora')) ?></th>
                    <th><?= $this->Paginator->sort('accion', __('Acción')) ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logAcceso as $logAccesoEntity): ?>
                <?php $usuarioLog = $logAccesoEntity->usuario ?? null; ?>
                <tr>
                    <td><?= $this->Number->format($logAccesoEntity->id_log) ?></td>
                    <td>
                        <?= $usuarioLog !== null
                            ? h($usuarioLog->nombre_usuario)
                            : 'Usuario #' . $this->Number->format($logAccesoEntity->id_usuario) ?>
                    </td>
                    <td>
                        <?php if ($usuarioLog !== null) : ?>
                            <span class="role-pill role-pill-<?= h(strtolower((string)$usuarioLog->rol)) ?>">
                                <?= h(AccessControl::roleLabel($usuarioLog->rol)) ?>
                            </span>
                        <?php else : ?>
                            —
                        <?php endif; ?>
                    </td>
                    <td><?= h($logAccesoEntity->fecha_hora) ?></td>
                    <td><?= h($logAccesoEntity->accion) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $logAccesoEntity->id_log]) ?>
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