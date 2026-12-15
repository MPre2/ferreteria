<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Proveedor Controller
 *
 * @property \App\Model\Table\ProveedorTable $Proveedor
 */
class ProveedorController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Proveedor->find();
        $proveedor = $this->paginate($query);

        $this->set(compact('proveedor'));
    }

    /**
     * View method
     *
     * @param string|null $id Proveedor id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $proveedorEntity = $this->Proveedor->get($id, contain: []);
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $proveedorEntity = $this->Proveedor->newEmptyEntity();
        if ($this->request->is('post')) {
            $proveedorEntity = $this->Proveedor->patchEntity($proveedorEntity, $this->request->getData());
            if ($this->Proveedor->save($proveedorEntity)) {
                $this->Flash->success(__('The proveedor has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The proveedor could not be saved. Please, try again.'));
        }
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Proveedor id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $proveedorEntity = $this->Proveedor->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $proveedorEntity = $this->Proveedor->patchEntity($proveedorEntity, $this->request->getData());
            if ($this->Proveedor->save($proveedorEntity)) {
                $this->Flash->success(__('The proveedor has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The proveedor could not be saved. Please, try again.'));
        }
        $this->set(compact('proveedorEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Proveedor id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $proveedorEntity = $this->Proveedor->get($id);
        if ($this->Proveedor->delete($proveedorEntity)) {
            $this->Flash->success(__('The proveedor has been deleted.'));
        } else {
            $this->Flash->error(__('The proveedor could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
