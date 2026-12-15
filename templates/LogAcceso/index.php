<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\LogAcceso> $logAcceso
 */
?>
<div class="logAcceso index content">
    <!-- <?= $this->Html->link(__('New Log Acceso'), ['action' => 'add'], ['class' => 'button float-right']) ?> -->
    <h3><?= __('Log Acceso') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id_log') ?></th>
                    <th><?= $this->Paginator->sort('id_usuario') ?></th>
                    <th><?= $this->Paginator->sort('fecha_hora') ?></th>
                    <th><?= $this->Paginator->sort('accion') ?></th>
                    <th class="actions"><?= __('Menu') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logAcceso as $logAccesoEntity): ?>
                <tr>
                    <td><?= $this->Number->format($logAccesoEntity->id_log) ?></td>
                    <td><?= $this->Number->format($logAccesoEntity->id_usuario) ?></td>
                    <td><?= h($logAccesoEntity->fecha_hora) ?></td>
                    <td><?= h($logAccesoEntity->accion) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Ver'), ['action' => 'view', $logAccesoEntity->id_log]) ?>
                       <!-- <?= $this->Html->link(__('Editar'), ['action' => 'edit', $logAccesoEntity->id_log]) ?>
                        <?= $this->Form->postLink(
                            __('Eliminar'),
                            ['action' => 'delete', $logAccesoEntity->id_log],
                            [
                                'method' => 'delete',
                                'confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $logAccesoEntity->id_log),
                            ]
                        ) ?>-->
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