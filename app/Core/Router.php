<?php

namespace App\Core;

use App\Controllers\NotFoundController;

class Router {
    private array $routes = [];

    public function add( string $method, string $path, $handler ): void {
        $this->routes[] = [
            'method'  => strtoupper( $method ),
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function get( string $path, $handler ): void {
        $this->add( 'GET', $path, $handler );
    }

    public function post( string $path, $handler ): void {
        $this->add( 'POST', $path, $handler );
    }

    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri    = $_SERVER['REQUEST_URI'] ?? '/';
        $requestPath   = parse_url( $requestUri, PHP_URL_PATH );

        foreach ( $this->routes as $route ) {
            $pattern = $this->convertPathToRegex( $route['path'] );

            if ( $route['method'] !== $requestMethod ) {
                continue;
            }

            if ( ! preg_match( $pattern, $requestPath, $matches ) ) {
                continue;
            }

            if ( ! is_callable( $route['handler'] ) ) {
                continue;
            }

            call_user_func_array( $route['handler'], $matches );
            return;
        }

        ( new NotFoundController() )->index();
    }

    private function convertPathToRegex( string $path ): string {
        $pattern = preg_replace( '/\{([^}]+)\}/', '([^/]+)', $path );
        return '#^' . $pattern . '$#';
    }
}
