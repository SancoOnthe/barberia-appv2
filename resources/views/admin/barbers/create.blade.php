@extends('layouts.admin')

@section('title', 'Nuevo Barbero')
@section('header-title', 'Registrar Barbero')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-person-plus-fill text-barber-gold mr-2"></i> Datos del Profesional
            </h3>
        </div>

        <div class="p-8">
            <form action="{{ route('admin.barbers.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nombre Completo *</label>
                        <input type="text" name="name" required placeholder="Ej: Juan Pérez"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Cédula / ID *</label>
                        <input type="text" name="cedula" required
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <input type="email" name="email" required placeholder="juan@barberia.com"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Teléfono *</label>
                        <input type="text" name="phone" required
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Contraseña *</label>
                        <input type="password" name="password" required placeholder="Mínimo 8 caracteres"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Especialidad</label>
                        <input type="text" name="specialty" placeholder="Ej: Cortes Clásicos, Barba"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Años de Experiencia</label>
                        <input type="number" name="experience" min="0" placeholder="0"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Biografía / Perfil</label>
                    <textarea name="bio" rows="3" placeholder="Breve descripción del barbero..."
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3"></textarea>
                </div>

                <div class="flex items-center bg-barber-dark p-4 rounded-lg border border-gray-700">
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" name="activo" value="1" id="activo" checked
                        class="rounded border-gray-600 bg-gray-800 text-barber-gold focus:ring-offset-gray-900 focus:ring-barber-gold h-5 w-5">
                    <label for="activo" class="ml-3 text-sm text-white font-medium cursor-pointer">Barbero Activo (Disponible para citas)</label>
                </div>

                <div class="flex justify-end gap-4 pt-6 border-t border-gray-800">
                    <a href="{{ route('admin.barbers.index') }}" class="text-gray-400 hover:text-white text-sm font-medium py-3 px-4">Cancelar</a>
                    <button type="submit" class="btn-barber">Guardar Barbero</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection