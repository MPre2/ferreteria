<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Proveedor.
 *
 * @property int $id_proveedor
 * @property string $razon_social
 * @property string $cuit
 * @property string|null $telefono
 */
class Proveedor extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'razon_social' => true,
        'cuit' => true,
        'telefono' => true,
    ];
}
