@extends('layouts.admin')

@section('title', 'Nuevo Servicio')
@section('header-title', 'Crear Servicio')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-plus-circle text-barber-gold mr-2"></i> Detalles del Nuevo Servicio
            </h3>
            <p class="text-gray-400 text-sm mt-1">Añade un nuevo corte o tratamiento al catálogo.</p>
        </div>

        <div class="p-8">
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nombre del Servicio</label>
                    <input type="text" name="name" id="name" required autofocus placeholder="Ej: Corte Fade + Barba"
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 placeholder-gray-600">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Descripción</label>
                    <textarea name="description" id="description" rows="3" placeholder="Describe en qué consiste el servicio..."
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold block p-3 placeholder-gray-600"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-300 mb-2">Precio ($)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">$</span>
                            </div>
                            <input type="number" name="price" id="price" step="0.01" required placeholder="0.00"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold pl-7 p-3 placeholder-gray-600">
                        </div>
                    </div>

                    <div>
                        <label for="duration_min" class="block text-sm font-medium text-gray-300 mb-2">Duración (minutos)</label>
                        <div class="relative">
                            <input type="number" name="duration_min" id="duration_min" required placeholder="30"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 placeholder-gray-600">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-sm text-gray-500">
                                min
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-300 mb-2">Imagen del Servicio</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="block w-full text-sm text-gray-400
                        file:mr-4 file:py-2.5 file:px-4
                        file:rounded-full file:border-0
                        file:text-xs file:font-semibold
                        file:bg-barber-gold/10 file:text-barber-gold
                        hover:file:bg-barber-gold/20 cursor-pointer
                        bg-barber-dark rounded-lg border border-gray-700">
                    <p class="mt-1 text-xs text-gray-500">Formatos: JPG, PNG. Máx 2MB.</p>
                </div>

                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-800 mt-6">
                    <a href="{{ route('admin.services.index') }}" class="text-gray-400 hover:text-white text-sm font-medium transition-colors px-4 py-2">
                        Cancelar
                    </a>
                    <button type="submit" class="bg-barber hover:bg-barber-hover text-white font-bold py-3 px-6 rounded-lg shadow-lg shadow-barber/20 transition-all duration-200 transform hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="bi bi-check-lg"></i> Guardar Servicio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection