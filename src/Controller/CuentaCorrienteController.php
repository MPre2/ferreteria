<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CuentaCorriente Controller
 *
 * @property \App\Model\Table\CuentaCorrienteTable $CuentaCorriente
 */
class CuentaCorrienteController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CuentaCorriente->find()
            ->contain(['Cliente', 'Venta']);
        $cuentaCorriente = $this->paginate($query);

        $this->set(compact('cuentaCorriente'));
    }

    /**
     * View method
     *
     * @param string|null $id Cuenta Corriente id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $cuentaCorrienteEntity = $this->CuentaCorriente->get($id, contain: 
        [
            'Cliente',
            'Venta',
        ]);
        $this->set(compact('cuentaCorrienteEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $cuentaCorrienteEntity = $this->CuentaCorriente->newEmptyEntity();
        if ($this->request->is('post')) {
            $cuentaCorrienteEntity = $this->CuentaCorriente->patchEntity($cuentaCorrienteEntity, $this->request->getData());
            if ($this->CuentaCorriente->save($cuentaCorrienteEntity)) {
                $this->Flash->success(__('The cuenta corriente has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cuenta corriente could not be saved. Please, try again.'));
        }
        $this->set(compact('cuentaCorrienteEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Cuenta Corriente id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $cuentaCorrienteEntity = $this->CuentaCorriente->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cuentaCorrienteEntity = $this->CuentaCorriente->patchEntity($cuentaCorrienteEntity, $this->request->getData());
            if ($this->CuentaCorriente->save($cuentaCorrienteEntity)) {
                $this->Flash->success(__('The cuenta corriente has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cuenta corriente could not be saved. Please, try again.'));
        }
        $this->set(compact('cuentaCorrienteEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cuenta Corriente id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cuentaCorrienteEntity = $this->CuentaCorriente->get($id);
        if ($this->CuentaCorriente->delete($cuentaCorrienteEntity)) {
            $this->Flash->success(__('The cuenta corriente has been deleted.'));
        } else {
            $this->Flash->error(__('The cuenta corriente could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
