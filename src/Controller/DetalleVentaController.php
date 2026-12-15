<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DetalleVenta Controller
 *
 * @property \App\Model\Table\DetalleVentaTable $DetalleVenta
 */
class DetalleVentaController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DetalleVenta->find();
        $detalleVenta = $this->paginate($query);

        $this->set(compact('detalleVenta'));
    }

    /**
     * View method
     *
     * @param string|null $id Detalle Ventum id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $detalleVentum = $this->DetalleVenta->get($id, contain: []);
        $this->set(compact('detalleVentum'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $detalleVentum = $this->DetalleVenta->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleVentum = $this->DetalleVenta->patchEntity($detalleVentum, $this->request->getData());
            if ($this->DetalleVenta->save($detalleVentum)) {
                $this->Flash->success(__('The detalle ventum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle ventum could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleVentum'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Detalle Ventum id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $detalleVentum = $this->DetalleVenta->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleVentum = $this->DetalleVenta->patchEntity($detalleVentum, $this->request->getData());
            if ($this->DetalleVenta->save($detalleVentum)) {
                $this->Flash->success(__('The detalle ventum has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The detalle ventum could not be saved. Please, try again.'));
        }
        $this->set(compact('detalleVentum'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Detalle Ventum id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleVentum = $this->DetalleVenta->get($id);
        if ($this->DetalleVenta->delete($detalleVentum)) {
            $this->Flash->success(__('The detalle ventum has been deleted.'));
        } else {
            $this->Flash->error(__('The detalle ventum could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
