<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador del registro de accesos y auditoría.
 *
 * @property \App\Model\Table\LogAccesoTable $LogAcceso
 */
class LogAccesoController extends AppController
{
    /**
     * Listado de eventos de acceso.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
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
     * Detalle de un registro de acceso.
     *
     * @param string|null $id ID del registro de acceso.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $logAccesoEntity = $this->LogAcceso->get($id, contain: ['Usuario']);
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Alta de un registro de acceso.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $logAccesoEntity = $this->LogAcceso->newEmptyEntity();
        if ($this->request->is('post')) {
            $logAccesoEntity = $this->LogAcceso->patchEntity($logAccesoEntity, $this->request->getData());
            if ($this->LogAcceso->save($logAccesoEntity)) {
                $this->Flash->success(__('El registro de acceso se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el registro de acceso. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Edición de un registro de acceso.
     *
     * @param string|null $id ID del registro de acceso.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $logAccesoEntity = $this->LogAcceso->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $logAccesoEntity = $this->LogAcceso->patchEntity($logAccesoEntity, $this->request->getData());
            if ($this->LogAcceso->save($logAccesoEntity)) {
                $this->Flash->success(__('El registro de acceso se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el registro de acceso. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('logAccesoEntity'));
    }

    /**
     * Eliminación de un registro de acceso.
     *
     * @param string|null $id ID del registro de acceso.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $logAccesoEntity = $this->LogAcceso->get($id);
        if ($this->LogAcceso->delete($logAccesoEntity)) {
            $this->Flash->success(__('El registro de acceso fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el registro de acceso. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
