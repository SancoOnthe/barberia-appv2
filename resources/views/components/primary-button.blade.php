<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-barber border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-barber-hover focus:bg-barber-hover active:bg-barber-hover focus:outline-none focus:ring-2 focus:ring-barber-gold focus:ring-offset-2 focus:ring-offset-barber-dark transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
