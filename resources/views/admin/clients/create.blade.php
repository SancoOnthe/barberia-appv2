@extends('layouts.admin')

@section('title', 'Nuevo Cliente')
@section('header-title', 'Registrar Cliente')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
        
        <div class="p-6 border-b border-gray-800 bg-black/20">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                <i class="bi bi-person-plus text-barber-gold mr-2"></i> Nuevo Cliente
            </h3>
        </div>

        <div class="p-8">
            <form action="{{ route('admin.clients.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Nombre Completo *</label>
                    <input type="text" name="name" required placeholder="Ej: Carlos Rodríguez"
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <input type="email" name="email" required placeholder="carlos@email.com"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Teléfono *</label>
                        <input type="text" name="phone" required placeholder="+57 300..."
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Contraseña Inicial</label>
                    <input type="password" name="password" placeholder="Mínimo 8 caracteres (Opcional, se genera auto si vacío)"
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Notas / Preferencias</label>
                    <textarea name="notes" rows="3" placeholder="Ej: Alergia a ciertos productos, prefiere cita los viernes..."
                        class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3"></textarea>
                </div>

                <div class="flex items-center bg-barber-dark p-4 rounded-lg border border-gray-700">
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" name="activo" value="1" id="activo" checked
                        class="rounded border-gray-600 bg-gray-800 text-barber-gold focus:ring-offset-gray-900 focus:ring-barber-gold h-5 w-5">
                    <label for="activo" class="ml-3 text-sm text-white font-medium cursor-pointer">Cliente Activo</label>
                </div>

                <div class="flex justify-end gap-4 pt-6 border-t border-gray-800">
                    <a href="{{ route('admin.clients.index') }}" class="text-gray-400 hover:text-white text-sm font-medium py-3 px-4">Cancelar</a>
                    <button type="submit" class="btn-barber">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
