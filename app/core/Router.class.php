<?php
class Router {
    protected $routes = [];
    public function add($method, $path, $handler) { $this->routes[] = compact('method','path','handler'); }
    public function dispatch($method, $uri) { /* basic dispatch logic */ }
}
