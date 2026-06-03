<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\EquipoController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        $stats = [
            'total_laboratorios' => \App\Models\Laboratorio::count(),
            'total_equipos' => \App\Models\Equipo::count(),
            'equipos_disponibles' => \App\Models\Equipo::where('estado', 'Disponible')->count(),
            'equipos_mantenimiento' => \App\Models\Equipo::where('estado', 'En Mantenimiento')->count(),
            'equipos_fuera' => \App\Models\Equipo::where('estado', 'Fuera de Servicio')->count(),
        ];
        
        $recientes = \App\Models\Equipo::with('laboratorio')
            ->latest()
            ->take(5)
            ->get();
            
        return Inertia\Inertia::render('Dashboard', [
            'stats' => $stats,
            'recientes' => $recientes
        ]);
    })->name('dashboard');
    
    Route::resource('laboratorios', LaboratorioController::class);
    Route::resource('equipos', EquipoController::class);
});

require __DIR__.'/settings.php';
