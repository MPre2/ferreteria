<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Cliente.
 *
 * @property int $id_cliente
 * @property string $razon_social
 * @property string|null $cuit_cuil
 * @property string|null $limite_credito
 * @property bool|null $estado
 */
class Cliente extends Entity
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
        'cuit_cuil' => true,
        'limite_credito' => true,
        'estado' => true,
    ];
}
