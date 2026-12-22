<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad LogAcceso.
 *
 * @property int $id_log
 * @property int $id_usuario
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property string $accion
 */
class LogAcceso extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'id_usuario' => true,
        'fecha_hora' => true,
        'accion' => true,
    ];
}
