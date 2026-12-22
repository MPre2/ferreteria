<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de compras.
 *
 * @property \App\Model\Table\CompraTable $Compra
 */
class CompraController extends AppController
{
    /**
     * Listado de compras.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->Compra->find()
            ->contain(['Proveedor']);
        $compra = $this->paginate($query);

        $this->set(compact('compra'));
    }

    /**
     * Detalle de una compra.
     *
     * @param string|null $id ID de la compra.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
   public function view($id = null)
    {
        $compraEntity = $this->Compra->get($id, contain: [
            'Proveedor',
            'DetalleCompra' => ['Producto'],
        ]);
        $this->set(compact('compraEntity'));
    }
    
    /**
     * Alta de una compra.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $compraEntity = $this->Compra->newEmptyEntity();
        if ($this->request->is('post')) {
            $compraEntity = $this->Compra->patchEntity($compraEntity, $this->request->getData());
            if ($this->Compra->save($compraEntity)) {
                $this->Flash->success(__('The compra has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The compra could not be saved. Please, try again.'));
        }
        $this->set(compact('compraEntity'));
    }

    /**
     * Edición de una compra.
     *
     * @param string|null $id ID de la compra.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $compraEntity = $this->Compra->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $compraEntity = $this->Compra->patchEntity($compraEntity, $this->request->getData());
            if ($this->Compra->save($compraEntity)) {
                $this->Flash->success(__('The compra has been saved.'));

            return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The compra could not be saved. Please, try again.'));
        }

        $proveedores = $this->Compra->Proveedor->find('list', [
            'keyField' => 'id_proveedor', // Cambia a 'id' si tu PK en proveedores se llama 'id'
            'valueField' => 'razon_social', // Cambia si el campo en BD tiene otro nombre
        ])->orderBy(['razon_social' => 'ASC']);

        $this->set(compact('compraEntity', 'proveedores'));
    }

    /**
     * Baja de una compra.
     *
     * @param string|null $id ID de la compra.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $compraEntity = $this->Compra->get($id);
        if ($this->Compra->delete($compraEntity)) {
            $this->Flash->success(__('The compra has been deleted.'));
        } else {
            $this->Flash->error(__('The compra could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
