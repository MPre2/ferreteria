<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Venta Entity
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
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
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
