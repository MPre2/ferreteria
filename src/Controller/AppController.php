<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\Security\AccessControl;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\Log\Log;
use Throwable;

/**
 * Controlador de la aplicación.
 *
 * Los métodos comunes agregados en esta clase serán heredados
 * por todos los controladores del sistema.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{
    public const AUTH_SESSION_KEY = 'Auth.User';

    /**
     * Datos del usuario autenticado obtenidos de la sesión, o null si no inició sesión.
     *
     * @var array{id_usuario: int, nombre_usuario: string, rol: string}|null
     */
    protected ?array $currentUser = null;

    /**
     * Método de inicialización.
     *
     * Se utiliza para cargar componentes comunes del sistema.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
    }

    /**
     * Exige autenticación y valida permisos por rol en cada solicitud.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event Instancia del evento.
     * @return \Cake\Http\Response|null|void
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $this->currentUser = $this->loadCurrentUser();
        $controller = (string)$this->request->getParam('controller');
        $action = (string)$this->request->getParam('action');

        $this->set('currentUser', $this->currentUser);
        $this->set('currentRole', $this->currentUser['rol'] ?? null);
        $this->set('currentRoleLabel', AccessControl::roleLabel($this->currentUser['rol'] ?? null));
        $this->set('isAdmin', AccessControl::isAdmin($this->currentUser['rol'] ?? null));
        $this->set('canViewCosts', AccessControl::canViewCosts($this->currentUser['rol'] ?? null));

        if (AccessControl::isPublic($controller, $action)) {
            return;
        }

        if ($this->currentUser === null) {
            return $this->redirectToLogin($controller, $action);
        }

        if (!AccessControl::canAccess($this->currentUser['rol'], $controller, $action)) {
            $this->recordAccessLog(
                $this->currentUser['id_usuario'],
                sprintf('Acceso denegado: %s/%s', $controller, $action),
            );

            if ($this->request->is('ajax') || $this->request->accepts('application/json') && !$this->request->accepts('text/html')) {
                throw new ForbiddenException('No tenés permisos para realizar esta acción.');
            }

            $this->Flash->error('No tenés permisos para acceder a esta sección con tu perfil actual.');

            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }
    }

    /**
     * Obtiene y valida los datos del usuario autenticado guardados en la sesión.
     *
     * @return array{id_usuario: int, nombre_usuario: string, rol: string}|null
     */
    protected function loadCurrentUser(): ?array
    {
        $user = $this->request->getSession()->read(self::AUTH_SESSION_KEY);
        if (
            !is_array($user)
            || !isset($user['id_usuario'], $user['nombre_usuario'], $user['rol'])
            || !is_int($user['id_usuario'])
            || !is_string($user['nombre_usuario'])
            || !is_string($user['rol'])
        ) {
            return null;
        }

        return [
            'id_usuario' => $user['id_usuario'],
            'nombre_usuario' => $user['nombre_usuario'],
            'rol' => $user['rol'],
        ];
    }

    /**
     * Redirige a los usuarios sin sesión iniciada hacia la pantalla de bienvenida y login.
     */
    protected function redirectToLogin(string $controller, string $action): Response
    {
        $pass = (array)$this->request->getParam('pass', []);
        $isHome = $controller === 'Pages' && $action === 'display' && ($pass[0] ?? 'home') === 'home';

        $loginUrl = ['controller' => 'Usuario', 'action' => 'login'];
        if (!$isHome) {
            $this->Flash->warning('Iniciá sesión para acceder al sistema.');
            $target = $this->request->getRequestTarget();
            if ($this->isSafeRedirectTarget($target)) {
                $loginUrl['?'] = ['redirect' => $target];
            }
        }

        return $this->redirect($loginUrl);
    }

    /**
     * Verifica que la ruta de redirección sea interna y relativa para evitar redirecciones abiertas.
     */
    protected function isSafeRedirectTarget(?string $target): bool
    {
        if ($target === null || $target === '') {
            return false;
        }
        if (!str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return false;
        }
        if (str_contains($target, '://') || str_contains($target, "\n") || str_contains($target, "\r")) {
            return false;
        }

        $path = strtolower((string)parse_url($target, PHP_URL_PATH));
        if (in_array($path, ['/login', '/logout', '/usuario/login', '/usuario/logout'], true)) {
            return false;
        }

        return true;
    }

    /**
     * Registra un evento de auditoría en log_acceso sin interrumpir el flujo si falla.
     */
    protected function recordAccessLog(int $userId, string $action): void
    {
        try {
            $logsTable = $this->fetchTable('LogAcceso');
            $entry = $logsTable->newEntity([
                'id_usuario' => $userId,
                'fecha_hora' => date('Y-m-d H:i:s'),
                'accion' => mb_substr(trim($action), 0, 100),
            ]);
            $logsTable->save($entry);
        } catch (Throwable $e) {
            Log::warning('No se pudo registrar evento en log_acceso: ' . $e->getMessage());
        }
    }
}
