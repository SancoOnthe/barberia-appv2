<x-guest-layout>
    <div class="max-w-xl w-full">
        <div class="bg-barber-panel rounded-2xl p-6 sm:p-10 border border-barber-gold/30 shadow-2xl shadow-black/50 relative overflow-hidden">
            
            <div class="text-center mb-8 relative z-10">
                <a href="/" class="block mb-4">
                    <x-application-logo class="w-20 h-20 fill-current mx-auto text-barber-gold" />
                </a>
                <h1 class="text-3xl font-bold text-white font-display">Crear Cuenta</h1>
                <p class="text-gray-400 mt-1">Únete a nuestra comunidad de clientes</p>
            </div>
            
            <div id="formAlert" class="mb-4">
                <x-auth-session-status class="mb-4" :status="session('status')" />
                <x-input-error class="mb-4" :messages="$errors->all()" />
            </div>

            <form method="POST" action="{{ route('register') }}" id="registerForm" class="space-y-4 relative z-10">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nombre Completo *</label>
                    <div class="relative">
                        <input type="text" name="name" id="nombre" value="{{ old('name') }}" required autofocus placeholder="Juan Pérez"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-person absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="cedula" class="block text-sm font-medium text-gray-300 mb-2">Cédula *</label>
                    <div class="relative">
                        <input type="text" name="cedula" id="cedula" value="{{ old('cedula') }}" required placeholder="1234567890"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-card-text absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                        <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                        <div class="relative">
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="correo@ejemplo.com"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                            <i class="bi bi-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Teléfono *</label>
                        <div class="relative">
                            <input type="tel" name="phone" id="telefono" value="{{ old('phone') }}" required placeholder="3001234567"
                                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                            <i class="bi bi-telephone absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <div>
                    <label for="direccion" class="block text-sm font-medium text-gray-300 mb-2">Dirección (Opcional)</label>
                    <div class="relative">
                        <input type="text" name="direccion" id="direccion" value="{{ old('direccion') }}" placeholder="Calle 30 #15-20"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-geo-alt absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                        <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Contraseña *</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                        <button type="button" class="password-toggle absolute right-3 top-1/2 transform -translate-y-1/2 bg-transparent border-none text-gray-500 cursor-pointer text-lg z-20 hover:text-barber-gold transition-colors" 
                            onclick="window.togglePassword('password', 'passwordToggleIcon')">
                            <i id="passwordToggleIcon" class="bi bi-eye"></i>
                        </button>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div class="w-full h-1 mt-2 bg-gray-700 rounded overflow-hidden relative">
                        <div id="passwordStrengthBar" class="h-full transition-all duration-300 ease-in-out" role="progressbar" aria-live="polite" aria-label="Seguridad de la contraseña"></div>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirmar Contraseña *</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="passwordConfirm" required autocomplete="new-password" placeholder="Repite tu contraseña"
                            class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg pl-10 p-3 focus:ring-barber-gold focus:border-barber-gold transition-colors outline-none">
                        <i class="bi bi-lock-fill absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg"></i>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>
                
                <div class="flex items-start gap-3 mt-4 pt-2">
                    <input type="checkbox" name="terms" id="terms" required 
                        class="rounded border-gray-700 bg-barber-dark text-barber-gold focus:ring-offset-gray-900 focus:ring-barber-gold h-4 w-4 mt-1 cursor-pointer">
                    <label for="terms" class="text-sm text-gray-400 cursor-pointer">
                        Acepto los <a href="#" class="text-barber-gold hover:underline">términos y condiciones</a> y la 
                        <a href="#" class="text-barber-gold hover:underline">política de privacidad</a>
                    </label>
                </div>

                <button type="submit" class="btn-barber w-full py-3.5 mt-6 text-lg tracking-wider shadow-lg shadow-barber-gold/30" id="btnRegister">
                    <i class="bi bi-person-plus"></i> Crear Cuenta
                </button>
            </form>

            <div class="relative text-center my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-700"></div>
                </div>
                <span class="relative z-10 bg-barber-panel text-gray-500 px-3 text-sm font-medium">O</span>
            </div>
            
            <div class="text-center text-gray-300">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-barber-gold font-bold hover:underline transition-colors">Inicia sesión aquí</a>
            </div>
        </div>
        
        <div class="text-center mt-6">
            <a href="{{ url('/') }}" class="text-gray-400 hover:text-barber-gold transition-colors inline-flex items-center gap-2">
                <i class="bi bi-arrow-left"></i> Volver al inicio
            </a>
        </div>
    </div>
</x-guest-layout>

@push('scripts')
<style>
    /* Clases de colores para la barra de fuerza de contraseña (Mantenidas para la lógica JS) */
    .bg-red-500 { background-color: #ef4444; }
    .bg-orange-500 { background-color: #f97316; }
    .bg-yellow-500 { background-color: #f59e0b; }
    .bg-green-500 { background-color: #10b981; }
</style>
<script>
    // --- Lógica de Seguridad y Interacción ---

    // 1. Toggle Mostrar/Ocultar Contraseña
    window.togglePassword = function (inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Listas de clases Tailwind para la barra
    const allColorClasses = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];

    // 2. Evaluador de Fuerza de Contraseña
    function evaluatePasswordStrength(pwd) {
        let score = 0;
        if (pwd.length >= 8) score++;
        if (/[a-z]/.test(pwd) && /[A-Z]/.test(pwd)) score++;
        if (/[0-9]/.test(pwd)) score++;
        if (/[^a-zA-Z0-9]/.test(pwd)) score++;
        return score; // 0-4
    }

    // 3. Actualizador de Barra Visual
    function updateStrengthBar() {
        const pwd = document.getElementById('password').value;
        const confirmPwd = document.getElementById('passwordConfirm').value;
        const bar = document.getElementById('passwordStrengthBar');
        
        // 1. Limpiar todas las clases de color anteriores
        bar.classList.remove(...allColorClasses);
        
        if (!pwd) {
            bar.style.width = '0';
            return;
        }
        
        let newClass = '';
        let percent = 0;
        const score = evaluatePasswordStrength(pwd);

        // Mismatch prioridad
        if (confirmPwd && pwd !== confirmPwd) {
            bar.style.width = '100%';
            newClass = 'bg-red-500'; // Contraseñas no coinciden
        } else {
            // Aplicar color y ancho basado en el puntaje
            percent = [0, 25, 50, 75, 100][score];
            bar.style.width = percent + '%';

            if (score <= 1) {
                newClass = 'bg-red-500'; // Débil
            } else if (score <= 2) {
                newClass = 'bg-orange-500'; // Media
            } else if (score <= 3) {
                newClass = 'bg-yellow-500'; // Buena
            } else {
                newClass = 'bg-green-500'; // Fuerte
            }
        }
        
        // Aplicar la clase de color final
        if (newClass) {
            bar.classList.add(newClass);
        }
    }

    // 4. Asignar Eventos de Input
    document.getElementById('password').addEventListener('input', updateStrengthBar);
    document.getElementById('passwordConfirm').addEventListener('input', updateStrengthBar);
</script>
@endpush