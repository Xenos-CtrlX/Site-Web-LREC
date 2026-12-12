<?php

declare(strict_types=1);

final class Routeur
{
    private array $routes = [];

    public function get(string $action, array $cible): void
    {
        $this->routes[$action]['GET'] = $cible;
    }

    public function post(string $action, array $cible): void
    {
        $this->routes[$action]['POST'] = $cible;
    }

    public function executer(): void
    {
        $action = filter_input(INPUT_GET, 'action') ?? 'accueil';
        $methode = $_SERVER['REQUEST_METHOD'];
        if (!isset($this->routes[$action])) {
            http_response_code(404);
            echo 'Page introuvable.';
            return;
        }
        if (!isset($this->routes[$action][$methode])) {
            http_response_code(405);
            header('Allow: ' . implode(', ', array_keys($this->routes[$action])));
            return;
        }

        [$classe, $fonction] = $this->routes[$action][$methode];
        (new $classe())->$fonction();
    }
}
