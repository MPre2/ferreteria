<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de proveedores.
 *
 * @property \App\Model\Table\ProveedorTable $Proveedor
 */
class ProveedorController extends AppController
{
    /**
     * Listado de proveedores.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->Proveedor->find();
        $proveedor = $this->paginate($query);

        $this->set(compact('proveedor'));
    }

    /**
     * Detalle de un proveedor.
     *
     * @param string|null $id ID del proveedor.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $proveedorEntity = $this->Proveedor->get($id, contain: []);
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Alta de un proveedor.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $proveedorEntity = $this->Proveedor->newEmptyEntity();
        if ($this->request->is('post')) {
            $proveedorEntity = $this->Proveedor->patchEntity($proveedorEntity, $this->request->getData());
            if ($this->Proveedor->save($proveedorEntity)) {
                $this->Flash->success(__('El proveedor se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el proveedor. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Edición de un proveedor.
     *
     * @param string|null $id ID del proveedor.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $proveedorEntity = $this->Proveedor->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $proveedorEntity = $this->Proveedor->patchEntity($proveedorEntity, $this->request->getData());
            if ($this->Proveedor->save($proveedorEntity)) {
                $this->Flash->success(__('El proveedor se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el proveedor. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Baja de un proveedor.
     *
     * @param string|null $id ID del proveedor.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $proveedorEntity = $this->Proveedor->get($id);
        if ($this->Proveedor->delete($proveedorEntity)) {
            $this->Flash->success(__('El proveedor fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el proveedor. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
