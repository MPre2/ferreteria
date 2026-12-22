<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Compra.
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
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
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
