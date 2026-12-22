<?php
declare(strict_types=1);

namespace App\Controller;

use App\Security\AccessControl;
use Cake\Database\Exception\QueryException;

/**
 * Controlador de usuarios y autenticación.
 *
 * @property \App\Model\Table\UsuarioTable $Usuario
 */
class UsuarioController extends AppController
{
    /**
     * Pantalla de bienvenida e inicio de sesión.
     *
     * @return \Cake\Http\Response|null|void Muestra el login o redirige si ya hay sesión activa.
     */
    public function login()
    {
        if ($this->currentUser !== null) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $this->viewBuilder()->setLayout('auth');
        $redirectTarget = $this->request->getQuery('redirect');
        if (!is_string($redirectTarget) || !$this->isSafeRedirectTarget($redirectTarget)) {
            $redirectTarget = null;
        }

        $usernameValue = '';
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $usernameValue = is_string($data['nombre_usuario'] ?? null) ? trim($data['nombre_usuario']) : '';
            $password = is_string($data['contrasena'] ?? null) ? $data['contrasena'] : '';

            $postedRedirect = $data['redirect'] ?? null;
            if (is_string($postedRedirect) && $this->isSafeRedirectTarget($postedRedirect)) {
                $redirectTarget = $postedRedirect;
            }

            if ($usernameValue === '' || $password === '') {
                $this->Flash->error('Ingresá tu usuario y contraseña.');
            } else {
                $user = $this->Usuario->find()
                    ->where(['nombre_usuario' => $usernameValue])
                    ->first();

                if ($user !== null && password_verify($password, (string)$user->contrasena)) {
                    if (password_needs_rehash((string)$user->contrasena, PASSWORD_DEFAULT)) {
                        $user->contrasena = $password;
                        $this->Usuario->save($user);
                    }

                    $session = $this->request->getSession();
                    $session->renew();
                    $session->write(self::AUTH_SESSION_KEY, [
                        'id_usuario' => (int)$user->id_usuario,
                        'nombre_usuario' => (string)$user->nombre_usuario,
                        'rol' => (string)$user->rol,
                    ]);

                    $this->recordAccessLog((int)$user->id_usuario, 'Inicio de sesión exitoso');
                    $this->Flash->success(sprintf(
                        'Bienvenido, %s (%s).',
                        $user->nombre_usuario,
                        AccessControl::roleLabel($user->rol),
                    ));

                    if ($redirectTarget !== null) {
                        return $this->redirect($redirectTarget);
                    }

                    return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
                }

                if ($user !== null) {
                    $this->recordAccessLog((int)$user->id_usuario, 'Intento de inicio de sesión fallido');
                }
                $this->Flash->error('Usuario o contraseña incorrectos.');
            }
        }

        $this->set(compact('redirectTarget', 'usernameValue'));
        $this->set('roleDescriptions', AccessControl::ROLE_DESCRIPTIONS);
        $this->set('roleLabels', AccessControl::ROLE_LABELS);
    }

    /**
     * Cierra la sesión del usuario actual mediante POST (protegido con CSRF).
     *
     * @return \Cake\Http\Response|null Redirige a la pantalla de login.
     */
    public function logout()
    {
        $this->request->allowMethod(['post']);

        if ($this->currentUser !== null) {
            $this->recordAccessLog($this->currentUser['id_usuario'], 'Cierre de sesión');
        }

        $this->request->getSession()->destroy();
        $this->Flash->success('Sesión cerrada correctamente.');

        return $this->redirect(['action' => 'login']);
    }

    /**
     * Listado de usuarios.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->Usuario->find()->orderBy(['nombre_usuario' => 'ASC']);
        $usuario = $this->paginate($query);

        $this->set(compact('usuario'));
        $this->set('roleLabels', AccessControl::ROLE_LABELS);
    }

    /**
     * Detalle de un usuario.
     *
     * @param string|null $id ID del usuario.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $usuarioEntity = $this->Usuario->get($id, contain: []);
        $this->set(compact('usuarioEntity'));
        $this->set('roleLabels', AccessControl::ROLE_LABELS);
    }

    /**
     * Alta de un nuevo usuario.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $usuarioEntity = $this->Usuario->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['fecha_creacion'] = $data['fecha_creacion'] ?? date('Y-m-d H:i:s');
            if ($data['fecha_creacion'] === '') {
                $data['fecha_creacion'] = date('Y-m-d H:i:s');
            }

            $usuarioEntity = $this->Usuario->patchEntity(
                $usuarioEntity,
                $data,
                ['fields' => ['nombre_usuario', 'contrasena', 'rol', 'fecha_creacion']],
            );
            if ($this->Usuario->save($usuarioEntity)) {
                if ($this->currentUser !== null) {
                    $this->recordAccessLog(
                        $this->currentUser['id_usuario'],
                        sprintf('Alta de usuario: %s (%s)', $usuarioEntity->nombre_usuario, $usuarioEntity->rol),
                    );
                }
                $this->Flash->success('El usuario fue creado correctamente.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('No se pudo guardar el usuario. Revisá los datos e intentá nuevamente.');
        }

        $this->set(compact('usuarioEntity'));
        $this->set('roles', AccessControl::roleOptions());
    }

    /**
     * Edición de un usuario existente.
     *
     * @param string|null $id ID del usuario.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $usuarioEntity = $this->Usuario->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $fields = ['nombre_usuario', 'rol'];

            if (is_string($data['contrasena'] ?? null) && $data['contrasena'] !== '') {
                $fields[] = 'contrasena';
            } else {
                unset($data['contrasena']);
            }

            $usuarioEntity = $this->Usuario->patchEntity($usuarioEntity, $data, ['fields' => $fields]);
            if ($this->Usuario->save($usuarioEntity)) {
                if (
                    $this->currentUser !== null
                    && $this->currentUser['id_usuario'] === (int)$usuarioEntity->id_usuario
                ) {
                    $this->request->getSession()->write(self::AUTH_SESSION_KEY, [
                        'id_usuario' => (int)$usuarioEntity->id_usuario,
                        'nombre_usuario' => (string)$usuarioEntity->nombre_usuario,
                        'rol' => (string)$usuarioEntity->rol,
                    ]);
                }

                if ($this->currentUser !== null) {
                    $this->recordAccessLog(
                        $this->currentUser['id_usuario'],
                        sprintf('Edición de usuario: %s (%s)', $usuarioEntity->nombre_usuario, $usuarioEntity->rol),
                    );
                }
                $this->Flash->success('Los datos del usuario se actualizaron correctamente.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('No se pudo actualizar el usuario. Revisá los datos e intentá nuevamente.');
        }

        $this->set(compact('usuarioEntity'));
        $this->set('roles', AccessControl::roleOptions());
    }

    /**
     * Baja de un usuario.
     *
     * @param string|null $id ID del usuario.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usuarioEntity = $this->Usuario->get($id);

        if (
            $this->currentUser !== null
            && $this->currentUser['id_usuario'] === (int)$usuarioEntity->id_usuario
        ) {
            $this->Flash->error('No podés eliminar tu propio usuario con la sesión activa.');

            return $this->redirect(['action' => 'index']);
        }

        $deletedName = (string)$usuarioEntity->nombre_usuario;
        try {
            if ($this->Usuario->delete($usuarioEntity)) {
                if ($this->currentUser !== null) {
                    $this->recordAccessLog(
                        $this->currentUser['id_usuario'],
                        sprintf('Eliminación de usuario: %s', $deletedName),
                    );
                }
                $this->Flash->success('El usuario fue eliminado correctamente.');
            } else {
                $this->Flash->error('No se pudo eliminar el usuario. Puede tener registros de acceso asociados.');
            }
        } catch (QueryException) {
            $this->Flash->error('No se puede eliminar este usuario porque tiene registros de acceso asociados.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
