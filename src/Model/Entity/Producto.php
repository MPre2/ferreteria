<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Producto Entity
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
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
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
