<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-300 mb-2">
                {{ __('Contraseña Actual') }}
            </label>
            <input type="password" name="current_password" id="update_password_current_password" autocomplete="current-password"
                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 transition-colors">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-400 text-xs" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-300 mb-2">
                {{ __('Nueva Contraseña') }}
            </label>
            <input type="password" name="password" id="update_password_password" autocomplete="new-password"
                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 transition-colors">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-400 text-xs" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                {{ __('Confirmar Contraseña') }}
            </label>
            <input type="password" name="password_confirmation" id="update_password_password_confirmation" autocomplete="new-password"
                class="w-full bg-barber-dark border border-gray-700 text-white rounded-lg focus:ring-barber-gold focus:border-barber-gold p-3 transition-colors">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-400 text-xs" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="btn-barber">
                {{ __('Actualizar Contraseña') }}
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400 flex items-center gap-1">
                    <i class="bi bi-check-circle-fill"></i> {{ __('Guardado.') }}
                </p>
            @endif
        </div>
    </form>
</section>