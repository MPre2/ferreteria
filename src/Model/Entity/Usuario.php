<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Usuario Entity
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
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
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
     * Fields excluded from JSON/array serialization.
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'contrasena',
    ];

    /**
     * Hashes plain-text passwords before persisting while avoiding double-hashing.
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
