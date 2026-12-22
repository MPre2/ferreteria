<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Entidad Usuario.
 *
 * @property int $id_usuario
 * @property string $nombre_usuario
 * @property string $contrasena
 * @property string $rol
 * @property \Cake\I18n\DateTime $fecha_creacion
 */
class Usuario extends Entity
{
    /**
     * Campos habilitados para asignación masiva con newEntity() o patchEntity().
     *
     * Por seguridad, se recomienda asignar explícitamente solo los campos permitidos.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'nombre_usuario' => true,
        'contrasena' => true,
        'rol' => true,
        'fecha_creacion' => true,
    ];

    /**
     * Campos excluidos al serializar la entidad a JSON o arreglo.
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'contrasena',
    ];

    /**
     * Cifra contraseñas en texto plano antes de guardarlas evitando doble hash.
     */
    protected function _setContrasena(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return null;
        }

        $info = password_get_info($password);
        if (($info['algo'] ?? null) !== null) {
            return $password;
        }

        return password_hash($password, PASSWORD_DEFAULT);
    }
}
