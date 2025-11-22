<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController; // <--- Importamos el controlador Admin
use App\Http\Controllers\ServiceController; // <--- Importamos ServiceController
use App\Http\Controllers\AppointmentController; // <-- nueva importación si no existe
use App\Http\Controllers\BarberController; // <--- No olvides importar esto arriba
use App\Http\Controllers\BarberManagementController; // <--- Agregamos el nuevo controlador para CRUD de barberos
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientManagementController; // <--- Importar arriba
use App\Http\Controllers\ConfigController; // <--- Importar arriba
use App\Http\Controllers\ScheduleController; // <--- Importar ScheduleController
use App\Http\Controllers\MessageController; // <--- Importar MessageController
use Illuminate\Support\Facades\Route;
use App\Models\Service; // <--- Import importante para traer los servicios
use Illuminate\Support\Facades\Auth; // <-- agrega esta importación si no existe

Route::get('/', function () {
    // Traemos todos los servicios
    $services = Service::all();

    // Traemos también los barberos activos (usuarios con role = 'barber')
    $barbers = \App\Models\User::where('role', 'barber')
                ->where('activo', true)
                ->get();

    // Traer configuraciones (collection `settings`) y convertir a array [key => value]
    $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();

    // Se los enviamos a la vista 'welcome'
    return view('welcome', compact('services', 'barbers', 'settings'));
});

// GESTIÓN DE CLIENTES
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/clientes', [ClientManagementController::class, 'index'])->name('admin.clients.index');
    Route::get('/admin/clientes/crear', [ClientManagementController::class, 'create'])->name('admin.clients.create'); // <--- NUEVA
    Route::post('/admin/clientes', [ClientManagementController::class, 'store'])->name('admin.clients.store');
    Route::get('/admin/clientes/{id}/editar', [ClientManagementController::class, 'edit'])->name('admin.clients.edit'); // <--- NUEVA
    Route::put('/admin/clientes/{id}', [ClientManagementController::class, 'update'])->name('admin.clients.update');
    Route::delete('/admin/clientes/{id}', [ClientManagementController::class, 'destroy'])->name('admin.clients.destroy');
});

// Ruta inteligente: Si entran a /dashboard, los manda a donde pertenecen
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.index');
    } elseif ($user->role === 'barber') {
        return redirect()->route('barber.agenda');
    } else {
        // Si es cliente o no tiene rol, va a su panel de cliente
        return redirect()->route('client.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// GRUPO DE RUTAS PARA EL ADMINISTRADOR
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard (Panel)
    Route::get('/panel', [AdminController::class, 'index'])->name('index');
    
    // GESTIÓN DE BARBEROS (CRUD COMPLETO)
    Route::get('/barberos', [BarberManagementController::class, 'index'])->name('barbers.index');
    Route::get('/barberos/create', [BarberManagementController::class, 'create'])->name('barbers.create');
    Route::post('/barberos', [BarberManagementController::class, 'store'])->name('barbers.store');
    Route::get('/barberos/{id}/edit', [BarberManagementController::class, 'edit'])->name('barbers.edit');
    Route::put('/barberos/{id}', [BarberManagementController::class, 'update'])->name('barbers.update');
    Route::delete('/barberos/{id}', [BarberManagementController::class, 'destroy'])->name('barbers.destroy');
    
    // GESTIÓN DE SERVICIOS
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // GESTIÓN DE CITAS
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    
    // NUEVAS RUTAS AGREGADAS:
    Route::get('/appointments/{id}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{id}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::patch('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');

    // CONFIGURACIÓN DEL SISTEMA
    Route::get('/configuracion', [ConfigController::class, 'index'])->name('config.index');
    Route::post('/configuracion', [ConfigController::class, 'update'])->name('config.update');

    // GESTIÓN DE HORARIOS
    Route::get('/horarios', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/horarios', [ScheduleController::class, 'store'])->name('schedules.store');

    // GESTIÓN DE CLIENTES
    // (Se movieron las rutas de clientes fuera del grupo admin para usar rutas con el prefijo /admin explícito)
    
    // GESTIÓN DE MENSAJES (Bandeja de Entrada)
    Route::get('/mensajes', [MessageController::class, 'index'])->name('messages.index');
    Route::patch('/mensajes/{id}/toggle', [MessageController::class, 'toggleRead'])->name('messages.toggle');
    Route::delete('/mensajes/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

// GRUPO DE RUTAS PARA BARBEROS
Route::middleware(['auth', 'role:barber'])->group(function () {
    Route::get('/barber/agenda', [BarberController::class, 'index'])->name('barber.agenda');

    // NUEVA RUTA PARA CAMBIAR ESTADO:
    Route::patch('/barber/appointments/{id}', [BarberController::class, 'updateStatus'])->name('barber.appointments.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// GRUPO DE RUTAS PARA CLIENTES
Route::middleware(['auth'])->group(function () {
    Route::get('/client/dashboard', [ClientController::class, 'index'])->name('client.dashboard'); // <--- ESTA ES LA QUE FALTA
    Route::get('/client/book', [ClientController::class, 'create'])->name('client.appointments.create');
    Route::post('/client/book', [ClientController::class, 'store'])->name('client.appointments.store');
    // Permitir que el cliente cancele sus propias citas
    Route::patch('/client/appointments/{id}/cancel', [ClientController::class, 'cancel'])->name('client.appointments.cancel');
});

require __DIR__.'/auth.php';

// RUTA PÚBLICA: Formulario de contacto en la web pública
Route::post('/contact', function (Illuminate\Http\Request $request) {
    // Validación básica
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    // Crear el mensaje en la base de datos
    \App\Models\Message::create([
        'name' => $request->name,
        'email' => $request->email,
        'subject' => 'Contacto Web', // Asunto por defecto
        'body' => $request->message,
        'read' => false,
    ]);

    return back()->with('status', '¡Mensaje enviado! Te contactaremos pronto.');
})->name('contact.send');
