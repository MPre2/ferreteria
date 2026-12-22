<?php
declare(strict_types=1);

namespace App\Command;

use App\Security\AccessControl;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;

/**
 * Crea un usuario del sistema con contraseña cifrada.
 */
class CreateUserCommand extends Command
{
    /**
     * Define los argumentos y opciones de línea de comandos.
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Crea un usuario (ADMIN, VENDEDOR, DEPOSITO o RRHH) con contraseña cifrada.')
            ->addArgument('username', [
                'help' => 'Nombre de usuario único (máximo 50 caracteres).',
                'required' => true,
            ])
            ->addArgument('role', [
                'help' => 'Rol asignado: ADMIN, VENDEDOR, DEPOSITO o RRHH.',
                'required' => true,
                'choices' => AccessControl::roleKeys(),
            ])
            ->addOption('password', [
                'short' => 'p',
                'help' => 'Contraseña (mínimo 6 caracteres). Si se omite, se solicitará de forma interactiva.',
            ]);
    }

    /**
     * Ejecuta el alta del usuario.
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $username = trim((string)$args->getArgument('username'));
        $role = strtoupper(trim((string)$args->getArgument('role')));
        $password = $args->getOption('password');

        if (!is_string($password) || $password === '') {
            $password = $io->ask('Contraseña (mínimo 6 caracteres):');
        }

        if (strlen($password) < 6) {
            $io->err('La contraseña debe tener al menos 6 caracteres.');

            return static::CODE_ERROR;
        }

        $usuarios = $this->fetchTable('Usuario');
        if ($usuarios->exists(['nombre_usuario' => $username])) {
            $io->err(sprintf('Ya existe el usuario "%s".', $username));

            return static::CODE_ERROR;
        }

        $usuario = $usuarios->newEntity([
            'nombre_usuario' => $username,
            'contrasena' => $password,
            'rol' => $role,
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);

        if (!$usuarios->save($usuario)) {
            $io->err('No se pudo crear el usuario:');
            foreach ($usuario->getErrors() as $field => $errors) {
                $io->err(sprintf('  - %s: %s', $field, implode(', ', $errors)));
            }

            return static::CODE_ERROR;
        }

        $io->success(sprintf(
            'Usuario "%s" (%s) creado correctamente.',
            $username,
            AccessControl::roleLabel($role),
        ));

        return static::CODE_SUCCESS;
    }
}
