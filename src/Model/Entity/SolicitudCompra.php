<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad SolicitudCompra.
 *
 * @property int $id_solicitud_compra
 * @property int $id_producto
 * @property int|null $id_venta
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property int $stock_actual
 * @property int $stock_minimo
 * @property int|null $cantidad_solicitada
 * @property string $estado
 * @property \App\Model\Entity\Producto $producto
 */
class SolicitudCompra extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id_producto' => true,
        'id_venta' => true,
        'fecha_hora' => true,
        'stock_actual' => true,
        'stock_minimo' => true,
        'cantidad_solicitada' => true,
        'estado' => true,
        'producto' => true,
    ];
}
