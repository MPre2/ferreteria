<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.3.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App;

use App\Middleware\HostHeaderMiddleware;
use Cake\Core\Configure;
use Cake\Core\ContainerInterface;
use Cake\Datasource\FactoryLocator;
use Cake\Error\Middleware\ErrorHandlerMiddleware;
use Cake\Event\EventManagerInterface;
use Cake\Http\BaseApplication;
use Cake\Http\Middleware\BodyParserMiddleware;
use Cake\Http\Middleware\CsrfProtectionMiddleware;
use Cake\Http\MiddlewareQueue;
use Cake\ORM\Locator\TableLocator;
use Cake\Routing\Middleware\AssetMiddleware;
use Cake\Routing\Middleware\RoutingMiddleware;

/**
 * Clase de configuración principal de la aplicación.
 *
 * Define la lógica de arranque y las capas de middleware que utiliza la aplicación.
 *
 * @extends \Cake\Http\BaseApplication<\App\Application>
 */
class Application extends BaseApplication
{
    /**
     * Carga la configuración y la lógica de inicialización de la aplicación.
     *
     * @return void
     */
    public function bootstrap(): void
    {
        // Llama al método padre para cargar los archivos de arranque.
        parent::bootstrap();

        // Por defecto, no permite clases Table de respaldo automáticas.
        FactoryLocator::add(
            'Table',
            (new TableLocator())->allowFallbackClass(false),
        );
    }

    /**
     * Configura la cola de middlewares de la aplicación.
     *
     * @param \Cake\Http\MiddlewareQueue $middlewareQueue Cola de middlewares a configurar.
     * @return \Cake\Http\MiddlewareQueue Cola de middlewares actualizada.
     */
    public function middleware(MiddlewareQueue $middlewareQueue): MiddlewareQueue
    {
        $middlewareQueue
            // Captura cualquier excepción en capas inferiores y genera la página/respuesta de error.
            ->add(new ErrorHandlerMiddleware(Configure::read('Error'), $this))

            // Valida el encabezado Host para prevenir ataques de Host Header Injection.
            // En producción verifica que App.fullBaseUrl esté configurado y coincida.
            ->add(new HostHeaderMiddleware())

            // Gestiona los recursos estáticos de plugins y temas.
            ->add(new AssetMiddleware([
                'cacheTime' => Configure::read('Asset.cacheTime'),
            ]))

            // Agrega el middleware de enrutamiento.
            // Si hay muchas rutas definidas, conviene activar el caché de rutas en producción.
            ->add(new RoutingMiddleware($this))

            // Parsea los distintos tipos de cuerpo de solicitud para exponerlos en $request->getData().
            ->add(new BodyParserMiddleware())

            // Protección contra falsificación de solicitudes en sitios cruzados (CSRF).
            ->add(new CsrfProtectionMiddleware([
                'httponly' => true,
            ]));

        return $middlewareQueue;
    }

    /**
     * Registra servicios en el contenedor de dependencias de la aplicación.
     *
     * @param \Cake\Core\ContainerInterface $container Contenedor a actualizar.
     * @return void
     * @link https://book.cakephp.org/5/en/development/dependency-injection.html#dependency-injection
     */
    public function services(ContainerInterface $container): void
    {
        // Permite inyectar las tablas como dependencias.
        //$container->delegate(new \Cake\ORM\Locator\TableContainer());
    }

    /**
     * Registra escuchas de eventos personalizados.
     *
     * @param \Cake\Event\EventManagerInterface $eventManager Gestor de eventos.
     * @return \Cake\Event\EventManagerInterface
     * @link https://book.cakephp.org/5/en/core-libraries/events.html#registering-listeners
     */
    public function events(EventManagerInterface $eventManager): EventManagerInterface
    {
        // $eventManager->on(new SomeCustomListenerClass());

        return $eventManager;
    }
}
