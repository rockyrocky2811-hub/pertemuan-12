<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Controllers/SiswaController.php';
require_once __DIR__ . '/../app/Controllers/KelasController.php';

$router = new Router();

// Route GET & POST untuk entitas utama Siswa
$router->get('/', [SiswaController::class, 'index']);
$router->get('/siswa', [SiswaController::class, 'index']);
$router->get('/siswa/create', [SiswaController::class, 'create']);
$router->post('/siswa/store', [SiswaController::class, 'store']);
$router->get('/siswa/edit', [SiswaController::class, 'edit']);
$router->post('/siswa/update', [SiswaController::class, 'update']);
$router->post('/siswa/delete', [SiswaController::class, 'delete']);

// Route Controller kedua (KelasController)
$router->get('/kelas', [KelasController::class, 'index']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
