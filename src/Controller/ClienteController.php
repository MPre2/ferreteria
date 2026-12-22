<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de clientes.
 *
 * @property \App\Model\Table\ClienteTable $Cliente
 */
class ClienteController extends AppController
{
    /**
     * Listado de clientes.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->Cliente->find();
        $cliente = $this->paginate($query);

        $this->set(compact('cliente'));
    }

    /**
     * Detalle de un cliente.
     *
     * @param string|null $id ID del cliente.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $clienteEntity = $this->Cliente->get($id, contain: []);
        $this->set(compact('clienteEntity'));
    }

    /**
     * Alta de un cliente.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $clienteEntity = $this->Cliente->newEmptyEntity();
        if ($this->request->is('post')) {
            $clienteEntity = $this->Cliente->patchEntity($clienteEntity, $this->request->getData());
            if ($this->Cliente->save($clienteEntity)) {
                $this->Flash->success(__('El cliente se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el cliente. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('clienteEntity'));
    }

    /**
     * Edición de un cliente.
     *
     * @param string|null $id ID del cliente.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $clienteEntity = $this->Cliente->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $clienteEntity = $this->Cliente->patchEntity($clienteEntity, $this->request->getData());
            if ($this->Cliente->save($clienteEntity)) {
                $this->Flash->success(__('El cliente se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el cliente. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('clienteEntity'));
    }

    /**
     * Baja de un cliente.
     *
     * @param string|null $id ID del cliente.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $clienteEntity = $this->Cliente->get($id);
        if ($this->Cliente->delete($clienteEntity)) {
            $this->Flash->success(__('El cliente fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el cliente. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
