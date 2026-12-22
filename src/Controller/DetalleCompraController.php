<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de detalles de compra.
 *
 * @property \App\Model\Table\DetalleCompraTable $DetalleCompra
 */
class DetalleCompraController extends AppController
{
    /**
     * Listado de detalles de compra.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->DetalleCompra->find()->contain(['Compra', 'Producto']);
        $detalleCompra = $this->paginate($query);

        $this->set(compact('detalleCompra'));
    }

    /**
     * Detalle de un ítem de compra.
     *
     * @param string|null $id ID del detalle de compra.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view(?string $id = null)
    {
        $detalleCompraEntity = $this->DetalleCompra->get($id, contain: ['Compra', 'Producto']);
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Alta de un ítem de compra.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $detalleCompraEntity = $this->DetalleCompra->newEmptyEntity();
        if ($this->request->is('post')) {
            $detalleCompraEntity = $this->DetalleCompra->patchEntity($detalleCompraEntity, $this->request->getData());
            if ($this->DetalleCompra->save($detalleCompraEntity)) {
                $this->Flash->success(__('El detalle de compra se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el detalle de compra. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Edición de un ítem de compra.
     *
     * @param string|null $id ID del detalle de compra.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit(?string $id = null)
    {
        $detalleCompraEntity = $this->DetalleCompra->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $detalleCompraEntity = $this->DetalleCompra->patchEntity($detalleCompraEntity, $this->request->getData());
            if ($this->DetalleCompra->save($detalleCompraEntity)) {
                $this->Flash->success(__('El detalle de compra se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el detalle de compra. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('detalleCompraEntity'));
    }

    /**
     * Baja de un ítem de compra.
     *
     * @param string|null $id ID del detalle de compra.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete(?string $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $detalleCompraEntity = $this->DetalleCompra->get($id);
        if ($this->DetalleCompra->delete($detalleCompraEntity)) {
            $this->Flash->success(__('El detalle de compra fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el detalle de compra. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
