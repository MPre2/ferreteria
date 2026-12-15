<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Compra Entity
 *
 * @property int $id_compra
 * @property int $id_proveedor
 * @property string $numero_remito
 * @property \Cake\I18n\DateTime $fecha_emision
 * @property string $monto_total
 */
class Compra extends Entity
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
        'id_proveedor' => true,
        'numero_remito' => true,
        'fecha_emision' => true,
        'monto_total' => true,
    ];
}
