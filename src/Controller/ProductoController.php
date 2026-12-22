<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de productos y stock.
 *
 * @property \App\Model\Table\ProductoTable $Producto
 */
class ProductoController extends AppController
{
    /**
     * Listado de productos.
     *
     * @return \Cake\Http\Response|null|void Muestra la vista.
     */
    public function index()
    {
        $query = $this->Producto->find();
        $producto = $this->paginate($query);

        $this->set(compact('producto'));
    }

    /**
     * Detalle de un producto.
     *
     * @param string|null $id ID del producto.
     * @return \Cake\Http\Response|null|void Muestra la vista.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function view($id = null)
    {
        $productoEntity = $this->Producto->get($id, contain: []);
        $this->set(compact('productoEntity'));
    }

    /**
     * Alta de un producto.
     *
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     */
    public function add()
    {
        $productoEntity = $this->Producto->newEmptyEntity();
        if ($this->request->is('post')) {
            $productoEntity = $this->Producto->patchEntity($productoEntity, $this->request->getData());
            if ($this->Producto->save($productoEntity)) {
                $this->Flash->success(__('El producto se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el producto. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('productoEntity'));
    }

    /**
     * Edición de un producto.
     *
     * @param string|null $id ID del producto.
     * @return \Cake\Http\Response|null|void Redirige al guardar correctamente o muestra el formulario.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function edit($id = null)
    {
        $productoEntity = $this->Producto->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productoEntity = $this->Producto->patchEntity($productoEntity, $this->request->getData());
            if ($this->Producto->save($productoEntity)) {
                $this->Flash->success(__('El producto se guardó correctamente.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('No se pudo guardar el producto. Por favor, intentá nuevamente.'));
        }
        $this->set(compact('productoEntity'));
    }

    /**
     * Baja de un producto.
     *
     * @param string|null $id ID del producto.
     * @return \Cake\Http\Response|null Redirige al listado.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Cuando no se encuentra el registro.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productoEntity = $this->Producto->get($id);
        if ($this->Producto->delete($productoEntity)) {
            $this->Flash->success(__('El producto fue eliminado correctamente.'));
        } else {
            $this->Flash->error(__('No se pudo eliminar el producto. Por favor, intentá nuevamente.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
