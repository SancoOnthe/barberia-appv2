<x-guest-layout>
    <div class="max-w-xl w-full">
        <div class="bg-barber-panel rounded-2xl p-6 sm:p-10 border border-barber-gold/30 shadow-2xl shadow-black/50 relative overflow-hidden">
            
            <div class="text-center mb-8 relative z-10">
                <a href="/" class="block mb-4">
                    <x-application-logo class="w-20 h-20 fill-current mx-auto text-barber-gold" />
                </a>
                <h1 class="text-3xl font-bold text-white font-display">Iniciar Sesión</h1>
                <p class="text-gray-400 mt-1">Accede a tu cuenta de cliente o administrador</p>
            </div>
            
            <div class="mb-4">
                <x-auth-session-status class="mb-4" :status="session('status')" />
                @if ($errors->any())
                    <div class="p-4 rounded-lg bg-red-900/30 border border-red-500/50 text-red-400">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6 relative z-10">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <div class="relative">
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="correo@ejemplo.com"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Contraseña</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="Ingresa tu contraseña"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                    </div>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-700 bg-barber-dark text-barber-gold shadow-sm focus:ring-barber-gold h-4 w-4">
                        <span class="ms-2 text-gray-400">{{ __('Recordarme') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="underline text-gray-400 hover:text-barber-gold transition-colors" href="{{ route('password.request') }}">
                            {{ __('¿Olvidaste tu contraseña?') }}
                        </a>
                    @endif
                </div>
                
                <button type="submit" class="btn-barber w-full py-3.5 mt-6 text-lg tracking-wider shadow-lg shadow-barber-gold/30">
                    {{ __('Ingresar') }}
                </button>
            </form>

            @if (Route::has('register'))
            <div class="relative text-center my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-700"></div>
                </div>
                <span class="relative z-10 bg-barber-panel text-gray-500 px-3 text-sm font-medium">{{ __('O') }}</span>
            </div>
            
            <div class="text-center text-gray-300">
                {{ __('¿No tienes cuenta?') }} <a href="{{ route('register') }}" class="text-barber-gold font-bold hover:underline transition-colors">{{ __('Regístrate aquí') }}</a>
            </div>
            @endif
        </div>
        
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-gray-400 hover:text-barber-gold transition-colors inline-flex items-center gap-2">
                <i class="bi bi-arrow-left"></i> {{ __('Volver al inicio') }}
            </a>
        </div>
    </div>
</x-guest-layout>