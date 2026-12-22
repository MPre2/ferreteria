<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad DetalleCompra.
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
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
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
