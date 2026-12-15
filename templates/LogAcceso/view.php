<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LogAcceso $logAccesoEntity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
           <!-- <?= $this->Html->link(__('Edit Log Acceso'), ['action' => 'edit', $logAccesoEntity->id_log], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Log Acceso'), ['action' => 'delete', $logAccesoEntity->id_log], ['confirm' => __('Esta seguro que desea eliminar? Esta accion no se puede revertir', $logAccesoEntity->id_log), 'class' => 'side-nav-item']) ?> -->
            <?= $this->Html->link(__('List Log Acceso'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
          <!--  <?= $this->Html->link(__('New Log Acceso'), ['action' => 'add'], ['class' => 'side-nav-item']) ?> -->
        </div>
    </aside>
    <div class="column column-80">
        <div class="logAcceso view content">
            <h3><?= h($logAccesoEntity->accion) ?></h3>
            <table>
                <tr>
                    <th><?= __('Accion') ?></th>
                    <td><?= h($logAccesoEntity->accion) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Log') ?></th>
                    <td><?= $this->Number->format($logAccesoEntity->id_log) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id Usuario') ?></th>
                    <td><?= $this->Number->format($logAccesoEntity->id_usuario) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fecha Hora') ?></th>
                    <td><?= h($logAccesoEntity->fecha_hora) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>