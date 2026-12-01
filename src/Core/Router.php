<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private const TOKENS = [
        '{id}' => '(?P<id>[1-9][0-9]{0,9})',
        '{slug}' => '(?P<slug>[a-z0-9]+(?:-[a-z0-9]+)*)',
    ];

    private array $routes = [];

    public function get(string $pattern, array $handler, ?string $role = null): void
    {
        $this->add('GET', $pattern, $handler, $role);
    }

    public function post(string $pattern, array $handler, ?string $role = null): void
    {
        $this->add('POST', $pattern, $handler, $role);
    }

    public function dispatch(string $method, string $path): string
    {
        $known = false;
        foreach ($this->routes as [$routeMethod, $regex, $handler, $role]) {
            if (preg_match($regex, $path, $matches) !== 1) {
                continue;
            }
            if ($routeMethod !== $method) {
                $known = true;
                continue;
            }
            if ($role !== null) {
                Auth::requireRole($role);
            }
            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[] = $key === 'id' ? (int) $value : $value;
                }
            }
            [$class, $action] = $handler;
            return (new $class())->$action(...$params);
        }
        throw new HttpException($known ? 405 : 404);
    }

    private function add(string $method, string $pattern, array $handler, ?string $role): void
    {
        $regex = '#^' . strtr($pattern, self::TOKENS) . '$#';
        $this->routes[] = [$method, $regex, $handler, $role];
    }
}
