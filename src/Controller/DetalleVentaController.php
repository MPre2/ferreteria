<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de detalles de venta.
 *
 * @property \App\Model\Table\DetalleVentaTable $DetalleVenta
 */
class DetalleVentaController extends AppController
{
    /**
     * Listado de detalles de venta.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->DetalleVenta->find();
        $detalleVenta = $this->paginate($query);

        $this->set(compact('detalleVenta'));
    }

    /**
     * Detalle de un ítem de venta.
     *
     * @param string|null $id ID del detalle de venta.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $detalleVentum = $this->DetalleVenta->get($id, contain: []);
        $this->set(compact('detalleVentum'));
    }

    /**
     * Alta de un ítem de venta.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $detalleVentum = $this->DetalleVenta->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleVentum = $this->DetalleVenta->patchEntity($detalleVentum, $this->request->getData());
            if ($this->DetalleVenta->save($detalleVentum)) {
                $this->Flash->success(__('El detalle de venta se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el detalle de venta. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('detalleVentum'));
    }

    /**
     * Edición de un ítem de venta.
     *
     * @param string|null $id ID del detalle de venta.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $detalleVentum = $this->DetalleVenta->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleVentum = $this->DetalleVenta->patchEntity($detalleVentum, $this->request->getData());
            if ($this->DetalleVenta->save($detalleVentum)) {
                $this->Flash->success(__('El detalle de venta se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el detalle de venta. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('detalleVentum'));
    }

    /**
     * Baja de un ítem de venta.
     *
     * @param string|null $id ID del detalle de venta.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleVentum = $this->DetalleVenta->get($id);
        if ($this->DetalleVenta->delete($detalleVentum)) {
            $this->Flash->success(__('El detalle de venta fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el detalle de venta. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
