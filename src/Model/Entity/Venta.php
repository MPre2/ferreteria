<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Venta.
 *
 * @property int $id_venta
 * @property string $numero_factura
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property int|null $id_cliente
 * @property string $forma_pago
 * @property string $monto_total
 * @property string|null $cae_afip
 * @property string|null $referencia_interna
 */
class Venta extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'numero_factura' => true,
        'fecha_hora' => true,
        'id_cliente' => true,
        'forma_pago' => true,
        'monto_total' => true,
        'cae_afip' => true,
        'referencia_interna' => true,
    ];
}
