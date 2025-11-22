@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-barber-dark border-gray-700 text-white placeholder-gray-500 focus:border-barber-gold focus:ring focus:ring-barber-gold/40 rounded-md shadow-sm']) }}>
