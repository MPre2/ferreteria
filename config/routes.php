<?php
/**
 * Configuración de rutas.
 *
 * Permite conectar las distintas URLs con los controladores y acciones del sistema.
 * Se carga dentro de `Application::routes()`, que recibe una instancia de `RouteBuilder`.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * Este archivo se carga en el contexto de la clase `Application`,
 * por lo que `$this` referencia la instancia de la aplicación si hace falta.
 */
return function (RouteBuilder $routes): void {
    /*
     * Clase de ruta por defecto para todas las rutas.
     * Usar DashedRoute evita inconsistencias de mayúsculas/minúsculas en las URLs.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        // Conecta '/' con la pantalla principal (templates/Pages/home.php).
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);
        // Rutas explícitas de inicio y cierre de sesión.
        $builder->connect('/login', ['controller' => 'Usuario', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Usuario', 'action' => 'logout']);

        // Conecta el resto de las vistas estáticas de Pages.
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Rutas genéricas de respaldo para los controladores:
         * '/{controller}' -> index y '/{controller}/{action}/*'.
         */
        $builder->fallbacks();
    });

    /*
     * Si se requiere un grupo de rutas con otro middleware (por ejemplo, una API),
     * se puede abrir un nuevo scope con $routes->scope('/api', ...).
     */
};
