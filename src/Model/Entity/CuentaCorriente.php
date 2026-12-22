<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad CuentaCorriente.
 *
 * @property int $id_movimiento_cc
 * @property int $id_cliente
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property string $tipo_movimiento
 * @property string $monto
 * @property string $saldo_resultante
 * @property int|null $id_venta
 *
 * @property \App\Model\Entity\Cliente $cliente
 * @property \App\Model\Entity\Venta $venta
 */
class CuentaCorriente extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id_cliente' => true,
        'fecha_hora' => true,
        'tipo_movimiento' => true,
        'monto' => true,
        'saldo_resultante' => true,
        'id_venta' => true,
        'cliente' => true,
        'venta' => true,
    ];
}