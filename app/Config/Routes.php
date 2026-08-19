<?php

declare(strict_types=1);

/**
 * Tabla de rutas de la aplicación.
 *
 * Formato: 'action' => [Controlador::class, 'método', 'rol_requerido']
 * rol_requerido: 'any' = cualquier usuario autenticado, 'admin' = solo administradores
 */

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\TaskController;
use App\Controllers\TimerController;
use App\Controllers\ActivityController;
use App\Controllers\AdminController;
use App\Controllers\GreetingController;

return [
    // Autenticación (sin restricción de rol)
    'login'               => [AuthController::class,      'login',        'guest'],
    'logout'              => [AuthController::class,      'logout',       'any'],

    // Dashboard
    'dashboard'           => [DashboardController::class, 'index',        'any'],

    // Tareas
    'tasks'               => [TaskController::class,      'list',         'any'],
    'task.create'         => [TaskController::class,      'create',       'admin'],
    'task.store'          => [TaskController::class,      'store',        'admin'],
    'task.edit'           => [TaskController::class,      'edit',         'any'],
    'task.update'         => [TaskController::class,      'update',       'any'],
    'task.detail'         => [TaskController::class,      'detail',       'any'],
    'task.status'         => [TaskController::class,      'updateStatus', 'any'],
    'task.delete'         => [TaskController::class,      'delete',       'admin'],

    // Cronómetro (respuesta JSON)
    'timer.start'         => [TimerController::class,     'start',        'any'],
    'timer.pause'         => [TimerController::class,     'pause',        'any'],
    'timer.resume'        => [TimerController::class,     'resume',       'any'],
    'timer.stop'          => [TimerController::class,     'stop',         'any'],
    'timer.status'        => [TimerController::class,     'status',       'any'],

    // Actividad / comentarios (respuesta JSON)
    'activity.add'        => [ActivityController::class,  'add',          'any'],
    'activity.list'       => [ActivityController::class,  'list',         'any'],

    // Administración
    'admin.users'         => [AdminController::class,     'users',        'admin'],
    'admin.user.create'   => [AdminController::class,     'createForm',   'admin'],
    'admin.user.store'    => [AdminController::class,     'store',        'admin'],
    'admin.user.edit'     => [AdminController::class,     'editForm',     'admin'],
    'admin.user.update'   => [AdminController::class,     'update',       'admin'],
    'admin.user.toggle'   => [AdminController::class,     'toggle',       'admin'],

    // Plataforma de saludos (público, sin sesión requerida)
    'saludos'                 => [GreetingController::class, 'wizard',          'public'],
    'saludos.lookup'          => [GreetingController::class, 'lookupMember',    'public'],
    'saludos.submit'          => [GreetingController::class, 'submit',          'public'],
    'saludos.pago'            => [GreetingController::class, 'payment',         'public'],
    'saludos.pago.confirmar'  => [GreetingController::class, 'confirmPayment',  'public'],
    'saludos.confirmacion'    => [GreetingController::class, 'confirmation',    'public'],
];
