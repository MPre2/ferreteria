<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * LogAcceso Controller
 *
 * @property \App\Model\Table\LogAccesoTable $LogAcceso
 */
class LogAccesoController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->LogAcceso->find()
            ->contain(['Usuario'])
            ->orderBy(['LogAcceso.fecha_hora' => 'DESC', 'LogAcceso.id_log' => 'DESC']);
        $logAcceso = $this->paginate($query);

        $this->set(compact('logAcceso'));
    }

    /**
     * View method
     *
     * @param string|null $id Log Acceso id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $logAccesoEntity = $this->LogAcceso->get($id, contain: ['Usuario']);
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $logAccesoEntity = $this->LogAcceso->newEmptyEntity();
        if ($this->request->is('post')) {
            $logAccesoEntity = $this->LogAcceso->patchEntity($logAccesoEntity, $this->request->getData());
            if ($this->LogAcceso->save($logAccesoEntity)) {
                $this->Flash->success(__('The log acceso has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The log acceso could not be saved. Please, try again.'));
        }
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Log Acceso id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $logAccesoEntity = $this->LogAcceso->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $logAccesoEntity = $this->LogAcceso->patchEntity($logAccesoEntity, $this->request->getData());
            if ($this->LogAcceso->save($logAccesoEntity)) {
                $this->Flash->success(__('The log acceso has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The log acceso could not be saved. Please, try again.'));
        }
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Log Acceso id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $logAccesoEntity = $this->LogAcceso->get($id);
        if ($this->LogAcceso->delete($logAccesoEntity)) {
            $this->Flash->success(__('The log acceso has been deleted.'));
        } else {
            $this->Flash->error(__('The log acceso could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
