<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Producto.
 *
 * @property int $id_producto
 * @property string $codigo_barras
 * @property string $descripcion
 * @property string $precio_costo
 * @property string $precio_venta
 * @property int $stock_actual
 * @property int $stock_minimo
 */
class Producto extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'codigo_barras' => true,
        'descripcion' => true,
        'precio_costo' => true,
        'precio_venta' => true,
        'stock_actual' => true,
        'stock_minimo' => true,
    ];
}
