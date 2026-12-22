<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\ORM\Entity;
use Cake\ORM\Table;
use Faker\Factory;
use Faker\Generator;

class SeedTestDataCommand extends Command
{
    /**
     * Define la cantidad de registros y las opciones de confirmación explícita.
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return $parser
            ->setDescription('Inserta datos de prueba relacionados usando Faker.')
            ->addOption('count', [
                'short' => 'c',
                'default' => '10',
                'help' => 'Cantidad de registros por entidad (de 1 a 1000).',
            ])
            ->addOption('confirm', [
                'boolean' => true,
                'help' => 'Confirma la inserción en la base configurada.',
            ]);
    }

    /**
     * Inserta registros relacionados generados con Faker en la fuente de datos por defecto.
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        if (!$args->getOption('confirm')) {
            $io->err(
                'No se insertaron datos. Agregá --confirm solo para una base local/de prueba.',
            );

            return static::CODE_ERROR;
        }

        $count = filter_var($args->getOption('count'), FILTER_VALIDATE_INT);
        if (!is_int($count) || $count < 1 || $count > 1000) {
            $io->err('El valor de --count debe ser un entero entre 1 y 1000.');

            return static::CODE_ERROR;
        }

        $tables = [
            'cliente' => $this->fetchTable('Cliente'),
            'producto' => $this->fetchTable('Producto'),
            'proveedor' => $this->fetchTable('Proveedor'),
            'venta' => $this->fetchTable('Venta'),
            'cuenta_corriente' => $this->fetchTable('CuentaCorriente'),
            'detalle_venta' => $this->fetchTable('DetalleVenta'),
            'compra' => $this->fetchTable('Compra'),
            'detalle_compra' => $this->fetchTable('DetalleCompra'),
            'usuario' => $this->fetchTable('Usuario'),
            'log_acceso' => $this->fetchTable('LogAcceso'),
        ];

        $connection = $tables['cliente']->getConnection();
        $faker = Factory::create('es_AR');
        $counts = $connection->transactional(
            fn(): array => $this->insertRecords($tables, $faker, $count),
        );

        foreach ($counts as $table => $inserted) {
            $io->out(sprintf('%s: %d registros', $table, $inserted));
        }
        $io->success('Datos de prueba insertados correctamente.');

        return static::CODE_SUCCESS;
    }

    /**
     * @param array<string, \Cake\ORM\Table> $tables
     * @return array<string, int>
     */
    private function insertRecords(array $tables, Generator $faker, int $count): array
    {
        $clients = [];
        $products = [];
        $providers = [];
        $users = [];

        for ($i = 0; $i < $count; $i++) {
            $client = $this->save($tables['cliente'], [
                'razon_social' => $faker->company(),
                'cuit_cuil' => $faker->numerify('##-########-#'),
                'limite_credito' => $faker->randomFloat(2, 10000, 500000),
                'estado' => 1,
            ]);
            $clients[] = (int)$client->get('id_cliente');

            $cost = $faker->randomFloat(2, 100, 100000);
            $product = $this->save($tables['producto'], [
                'codigo_barras' => $this->uniqueBarcode($tables['producto'], $faker),
                'descripcion' => $faker->words(4, true),
                'precio_costo' => $cost,
                'precio_venta' => round($cost * $faker->randomFloat(2, 1.05, 1.6), 2),
                'stock_actual' => $faker->numberBetween(10, 500),
                'stock_minimo' => $faker->numberBetween(1, 20),
            ]);
            $products[] = [
                'id' => (int)$product->get('id_producto'),
                'cost' => (float)$product->get('precio_costo'),
                'price' => (float)$product->get('precio_venta'),
            ];

            $provider = $this->save($tables['proveedor'], [
                'razon_social' => $faker->company(),
                'cuit' => $faker->numerify('##-########-#'),
                'telefono' => $faker->numerify('##########'),
            ]);
            $providers[] = (int)$provider->get('id_proveedor');

            $username = $this->uniqueUsername($tables['usuario'], $faker);
            $user = $this->save($tables['usuario'], [
                'nombre_usuario' => $username,
                'contrasena' => password_hash('Prueba1234!', PASSWORD_DEFAULT),
                'rol' => $faker->randomElement(['ADMIN', 'VENDEDOR']),
                'fecha_creacion' => date('Y-m-d H:i:s'),
            ]);
            $users[] = (int)$user->get('id_usuario');
        }

        $totals = [
            'cliente' => $count,
            'producto' => $count,
            'proveedor' => $count,
            'usuario' => $count,
            'venta' => 0,
            'cuenta_corriente' => 0,
            'detalle_venta' => 0,
            'compra' => 0,
            'detalle_compra' => 0,
            'log_acceso' => 0,
        ];

        for ($i = 0; $i < $count; $i++) {
            $product = $products[$i];
            $quantity = $faker->numberBetween(1, 5);
            $saleTotal = round($product['price'] * $quantity, 2);
            $sale = $this->save($tables['venta'], [
                'numero_factura' => $faker->unique()->numerify('####-########'),
                'fecha_hora' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
                'id_cliente' => $clients[$i],
                'forma_pago' => $faker->randomElement(['EFECTIVO', 'TARJETA', 'TRANSFERENCIA']),
                'monto_total' => $saleTotal,
                'cae_afip' => $faker->numerify('##############'),
            ]);
            $saleId = (int)$sale->get('id_venta');
            $this->save($tables['detalle_venta'], [
                'id_venta' => $saleId,
                'id_producto' => $product['id'],
                'cantidad' => $quantity,
                'precio_unitario' => $product['price'],
                'subtotal' => $saleTotal,
            ]);
            $this->save($tables['cuenta_corriente'], [
                'id_cliente' => $clients[$i],
                'fecha_hora' => date('Y-m-d H:i:s'),
                'tipo_movimiento' => 'DEBITO',
                'monto' => $saleTotal,
                'saldo_resultante' => $saleTotal,
                'id_venta' => $saleId,
            ]);
            $totals['venta']++;
            $totals['detalle_venta']++;
            $totals['cuenta_corriente']++;

            $purchaseQuantity = $faker->numberBetween(5, 50);
            $purchaseTotal = round($product['cost'] * $purchaseQuantity, 2);
            $purchase = $this->save($tables['compra'], [
                'id_proveedor' => $providers[$i],
                'numero_remito' => $faker->unique()->numerify('REM-########'),
                'fecha_emision' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
                'monto_total' => $purchaseTotal,
            ]);
            $this->save($tables['detalle_compra'], [
                'id_compra' => (int)$purchase->get('id_compra'),
                'id_producto' => $product['id'],
                'cantidad' => $purchaseQuantity,
                'precio_costo_unitario' => $product['cost'],
                'subtotal' => $purchaseTotal,
            ]);
            $this->save($tables['log_acceso'], [
                'id_usuario' => $users[$i],
                'fecha_hora' => date('Y-m-d H:i:s'),
                'accion' => $faker->sentence(6),
            ]);
            $totals['compra']++;
            $totals['detalle_compra']++;
            $totals['log_acceso']++;
        }

        return $totals;
    }

    /**
     * Crea y guarda una entidad, fallando si los datos no son válidos.
     *
     * @param array<string, mixed> $data
     */
    private function save(Table $table, array $data): Entity
    {
        $entity = $table->newEntity($data);
        $table->saveOrFail($entity);

        return $entity;
    }

    /**
     * Genera un código de barras que no exista previamente en la base de datos.
     */
    private function uniqueBarcode(Table $products, Generator $faker): string
    {
        do {
            $barcode = $faker->unique()->numerify('#############');
        } while ($products->exists(['codigo_barras' => $barcode]));

        return $barcode;
    }

    /**
     * Genera un nombre de usuario que no exista previamente en la base de datos.
     */
    private function uniqueUsername(Table $users, Generator $faker): string
    {
        do {
            $username = substr($faker->userName(), 0, 30) . '_' . bin2hex(random_bytes(6));
        } while ($users->exists(['nombre_usuario' => $username]));

        return $username;
    }
}
