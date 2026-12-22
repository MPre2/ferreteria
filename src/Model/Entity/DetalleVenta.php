<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad DetalleVentum.
 *
 * @property int $id_detalle_venta
 * @property int $id_venta
 * @property int $id_producto
 * @property int $cantidad
 * @property string $precio_unitario
 * @property string $subtotal
 */
class DetalleVentum extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id_venta' => true,
        'id_producto' => true,
        'cantidad' => true,
        'precio_unitario' => true,
        'subtotal' => true,
    ];
}
