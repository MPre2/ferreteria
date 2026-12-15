<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DetalleCompra Controller
 *
 * @property \App\Model\Table\DetalleCompraTable $DetalleCompra
 */
class DetalleCompraController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DetalleCompra->find()->contain(['Compra', 'Producto']);
        $detalleCompra = $this->paginate($query);

        $this->set(compact('detalleCompra'));
    }

    /**
     * View method
     *
     * @param string|null $id Detalle Compra id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(?string $id = null)
    {
        $detalleCompraEntity = $this->DetalleCompra->get($id, contain: ['Compra', 'Producto']);
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $detalleCompraEntity = $this->DetalleCompra->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleCompraEntity = $this->DetalleCompra->patchEntity($detalleCompraEntity, $this->request->getData());
            if ($this->DetalleCompra->save($detalleCompraEntity)) {
                $this->Flash->success(__('The detalle compra has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle compra could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Detalle Compra id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(?string $id = null)
    {
        $detalleCompraEntity = $this->DetalleCompra->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleCompraEntity = $this->DetalleCompra->patchEntity($detalleCompraEntity, $this->request->getData());
            if ($this->DetalleCompra->save($detalleCompraEntity)) {
                $this->Flash->success(__('The detalle compra has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle compra could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Detalle Compra id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(?string $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleCompraEntity = $this->DetalleCompra->get($id);
        if ($this->DetalleCompra->delete($detalleCompraEntity)) {
            $this->Flash->success(__('The detalle compra has been deleted.'));
        } else {
            $this->Flash->error(__('The detalle compra could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
