<?php

namespace App\Core\Routing;

use Illuminate\Routing\ResourceRegistrar as BaseResourceRegistrar;
use Illuminate\Routing\Route;

class ResourceRegistrar extends BaseResourceRegistrar
{
    /**
     * The default actions for a resourceful controller.
     *
     * @var string[]
     */
    protected $resourceDefaults = [
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
        'destroy',
        'indexTrashed',
        'renew'
    ];

    /**
     * The verbs used in the resource URIs.
     *
     * @var string[]
     */
    protected static $verbs = [
        'create' => 'create',
        'edit' => 'edit',
        'indexTrashed' => 'trashed',
        'renew' => 'renew',
    ];

    /**
     * Add the indexTrashed method for a resourceful route.
     */
    protected function addResourceIndexTrashed(string $name, string $base, string $controller, array $options): Route
    {
        $uri = $this->getResourceUri($name) . '/' . static::$verbs['indexTrashed'];

        $action = $this->getResourceAction($name, $controller, 'indexTrashed', $options);
        $action['as'] = str_replace('indexTrashed', 'index.trashed', $action['as']);

        return $this->router->get($uri, $action);
    }

    /**
     * Add the renew method for a resourceful route.
     */
    protected function addResourceRenew(string $name, string $base, string $controller, array $options): Route
    {
        $name = $this->getShallowName($name, $options);

        $uri = $this->getResourceUri($name) . '/{' . $base . '}/' . static::$verbs['renew'];

        $action = $this->getResourceAction($name, $controller, 'renew', $options);

        return $this->router->match(['PUT', 'PATCH'], $uri, $action);
    }
}
