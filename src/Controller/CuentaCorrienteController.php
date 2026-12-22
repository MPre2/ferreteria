<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de cuentas corrientes.
 *
 * @property \App\Model\Table\CuentaCorrienteTable $CuentaCorriente
 */
class CuentaCorrienteController extends AppController
{
    /**
     * Listado de movimientos de cuenta corriente.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->CuentaCorriente->find()
            ->contain(['Cliente', 'Venta']);
        $cuentaCorriente = $this->paginate($query);

        $this->set(compact('cuentaCorriente'));
    }

    /**
     * Detalle de un movimiento de cuenta corriente.
     *
     * @param string|null $id ID del movimiento.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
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
     * Alta de un movimiento de cuenta corriente.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $cuentaCorrienteEntity = $this->CuentaCorriente->newEmptyEntity();
        if ($this->request->is('post')) {
            $cuentaCorrienteEntity = $this->CuentaCorriente->patchEntity($cuentaCorrienteEntity, $this->request->getData());
            if ($this->CuentaCorriente->save($cuentaCorrienteEntity)) {
                $this->Flash->success(__('El movimiento de cuenta corriente se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el movimiento de cuenta corriente. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('cuentaCorrienteEntity'));
    }

    /**
     * Edición de un movimiento de cuenta corriente.
     *
     * @param string|null $id ID del movimiento.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $cuentaCorrienteEntity = $this->CuentaCorriente->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cuentaCorrienteEntity = $this->CuentaCorriente->patchEntity($cuentaCorrienteEntity, $this->request->getData());
            if ($this->CuentaCorriente->save($cuentaCorrienteEntity)) {
                $this->Flash->success(__('El movimiento de cuenta corriente se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el movimiento de cuenta corriente. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('cuentaCorrienteEntity'));
    }

    /**
     * Baja de un movimiento de cuenta corriente.
     *
     * @param string|null $id ID del movimiento.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cuentaCorrienteEntity = $this->CuentaCorriente->get($id);
        if ($this->CuentaCorriente->delete($cuentaCorrienteEntity)) {
            $this->Flash->success(__('El movimiento de cuenta corriente fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el movimiento de cuenta corriente. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
