<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\LogAcceso $logAccesoEntity
 */

use App\Security\AccessControl;

$usuarioLog = $logAccesoEntity->usuario ?? null;
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Menu') ?></h4>
            <?= $this->Html->link(__('Volver al registro'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="logAcceso view content">
            <h3><?= h($logAccesoEntity->accion) ?></h3>
            <table>
                <tr>
                    <th><?= __('Acción') ?></th>
                    <td><?= h($logAccesoEntity->accion) ?></td>
                </tr>
                <tr>
                    <th><?= __('ID de registro') ?></th>
                    <td><?= $this->Number->format($logAccesoEntity->id_log) ?></td>
                </tr>
                <tr>
                    <th><?= __('Usuario') ?></th>
                    <td>
                        <?= $usuarioLog !== null
                            ? h($usuarioLog->nombre_usuario) . ' (#' . $this->Number->format($logAccesoEntity->id_usuario) . ')'
                            : 'Usuario #' . $this->Number->format($logAccesoEntity->id_usuario) ?>
                    </td>
                </tr>
                <?php if ($usuarioLog !== null) : ?>
                    <tr>
                        <th><?= __('Rol') ?></th>
                        <td>
                            <span class="role-pill role-pill-<?= h(strtolower((string)$usuarioLog->rol)) ?>">
                                <?= h(AccessControl::roleLabel($usuarioLog->rol)) ?>
                            </span>
                        </td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th><?= __('Fecha y hora') ?></th>
                    <td><?= h($logAccesoEntity->fecha_hora) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>