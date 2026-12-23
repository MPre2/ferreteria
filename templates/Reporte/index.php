<?php
/**
 * @var \App\View\AppView $this
 * @var bool $isAdmin
 * @var string $today
 * @var array<string, string> $reportTypes
 */

$this->assign('title', 'Arqueo y reportes');
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">CONTROL DEL NEGOCIO</p>
        <h1>Arqueo y reportes</h1>
        <p class="page-intro">
            <?= $isAdmin
                ? 'Consultá ventas, artículos vendidos y compras para un período determinado.'
                : 'Generá el arqueo de ventas y artículos vendidos del día en curso.' ?>
        </p>
    </div>
</section>

<section class="content">
    <h2><?= $isAdmin ? 'Generar reporte' : 'Arqueo de caja' ?></h2>
    <?= $this->Form->create(null, [
        'url' => ['controller' => 'Reporte', 'action' => 'generar'],
        'type' => 'get',
        'target' => '_blank',
        'class' => 'report-form',
    ]) ?>
        <?php if ($isAdmin) : ?>
            <?= $this->Form->control('tipo', [
                'type' => 'select',
                'options' => $reportTypes,
                'label' => 'Tipo de reporte',
                'required' => true,
            ]) ?>
            <div class="report-date-fields">
                <?= $this->Form->control('desde', [
                    'type' => 'date',
                    'value' => $today,
                    'label' => 'Desde',
                    'required' => true,
                ]) ?>
                <?= $this->Form->control('hasta', [
                    'type' => 'date',
                    'value' => $today,
                    'label' => 'Hasta',
                    'required' => true,
                ]) ?>
            </div>
        <?php else : ?>
            <p class="report-today">
                <strong>Fecha del arqueo:</strong>
                <?= h((new DateTimeImmutable($today))->format('d/m/Y')) ?>
            </p>
        <?php endif; ?>
        <?= $this->Form->button(
            $isAdmin ? 'Abrir reporte para imprimir / guardar PDF' : 'Abrir arqueo para imprimir / guardar PDF',
            ['class' => 'button button-primary'],
        ) ?>
    <?= $this->Form->end() ?>
    <p class="report-help">
        El reporte se abre en una pestaña nueva. Desde allí podés imprimirlo o elegir
        “Guardar como PDF” en el diálogo de impresión del navegador.
    </p>
</section>
