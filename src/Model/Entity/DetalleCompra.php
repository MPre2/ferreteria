<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DetalleCompra Entity
 *
 * @property int $id_detalle_compra
 * @property int $id_compra
 * @property int $id_producto
 * @property int $cantidad
 * @property string $precio_costo_unitario
 * @property string $subtotal
 * @property \App\Model\Entity\Compra $compra
 * @property \App\Model\Entity\Producto $producto
 */
class DetalleCompra extends Entity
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
        'id_compra' => true,
        'id_producto' => true,
        'cantidad' => true,
        'precio_costo_unitario' => true,
        'subtotal' => true,
    ];
}
