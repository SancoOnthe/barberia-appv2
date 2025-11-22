@extends(
    $user->role === 'admin' ? 'layouts.admin' : (
        $user->role === 'barber' ? 'layouts.barber' : 'layouts.app'
    )
)

@section('title', 'Mi Perfil')
@section('header-title', 'Mi Cuenta')

@section('content')
<div class="space-y-8">
    @if($user->role === 'barber')
        <div class="flex justify-end">
            <a href="{{ route('barber.agenda') }}" class="btn-barber inline-flex items-center gap-2 px-4 py-2">
                <i class="bi bi-calendar3"></i> Mi Agenda
            </a>
        </div>
    @endif
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
            <div class="p-6 border-b border-gray-800 bg-black/20">
                <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                    <i class="bi bi-person-lines-fill text-barber-gold mr-2"></i> Información Personal
                </h3>
                <p class="text-gray-400 text-xs mt-1">Actualiza tu nombre y correo electrónico.</p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bg-barber-panel rounded-xl shadow-xl border border-barber-gold/10 overflow-hidden">
            <div class="p-6 border-b border-gray-800 bg-black/20">
                <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
                    <i class="bi bi-shield-lock-fill text-barber-gold mr-2"></i> Seguridad
                </h3>
                <p class="text-gray-400 text-xs mt-1">Asegúrate de usar una contraseña segura.</p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>

    <div class="bg-red-900/10 rounded-xl shadow-none border border-red-900/30 overflow-hidden">
        <div class="p-6 border-b border-red-900/20">
            <h3 class="text-lg font-bold text-red-500 font-display uppercase tracking-wide">
                <i class="bi bi-exclamation-triangle-fill mr-2"></i> Zona de Peligro
            </h3>
        </div>
        <div class="p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection