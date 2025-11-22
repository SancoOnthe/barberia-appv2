@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header-title', 'Panel de Control')

@section('content')
<div class="py-2">
    <div class="mb-8">
        <h3 class="text-3xl font-bold text-white font-display uppercase tracking-wide">
            Hola, <span class="text-barber-gold">{{ Auth::user()->name }}</span> 👋
        </h3>
        <p class="text-gray-400 mt-1">Aquí tienes el resumen de actividad de hoy.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-barber-panel overflow-hidden shadow-lg rounded-xl border border-barber-gold/10 relative group">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Citas Hoy</p>
                        <p class="text-4xl font-display font-bold text-white group-hover:text-barber-gold transition-colors mt-2">
                            {{ $stats['citas_hoy'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-4 rounded-full bg-barber-gold/10 text-barber-gold group-hover:bg-barber-gold group-hover:text-barber-dark transition-all duration-300">
                        <i class="bi bi-calendar-check text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-barber-gold transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
        </div>

        <div class="bg-barber-panel overflow-hidden shadow-lg rounded-xl border border-barber-gold/10 relative group">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Servicios</p>
                        <p class="text-4xl font-display font-bold text-white group-hover:text-green-400 transition-colors mt-2">
                            {{ $stats['servicios'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-4 rounded-full bg-green-900/20 text-green-500 group-hover:bg-green-500 group-hover:text-white transition-all duration-300">
                        <i class="bi bi-scissors text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-green-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
        </div>

        <div class="bg-barber-panel overflow-hidden shadow-lg rounded-xl border border-barber-gold/10 relative group">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Clientes</p>
                        <p class="text-4xl font-display font-bold text-white group-hover:text-blue-400 transition-colors mt-2">
                            {{ $stats['clientes'] ?? 0 }}
                        </p>
                    </div>
                    <div class="p-4 rounded-full bg-blue-900/20 text-blue-400 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300">
                        <i class="bi bi-people text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-blue-400 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-barber-panel rounded-xl shadow-lg border border-barber-gold/10 overflow-hidden">
    <div class="p-6 border-b border-gray-800 flex justify-between items-center bg-black/20">
        <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide">
            <i class="bi bi-clock-history text-barber-gold mr-2"></i> Próximas Citas
        </h3>
        <a href="{{ route('admin.appointments.index') }}" class="text-xs font-bold text-barber-gold hover:text-white uppercase tracking-wider transition-colors border border-barber-gold/30 px-3 py-1 rounded hover:bg-barber-gold hover:border-transparent hover:text-black">
            Ver Calendario
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-black/40 text-gray-400 text-xs uppercase font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-4">Cliente</th>
                    <th class="px-6 py-4">Servicio</th>
                    <th class="px-6 py-4">Fecha</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800 text-sm">
                @forelse($upcomingAppointments as $cita)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">{{ $cita->client->name ?? 'Invitado' }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $cita->service->name ?? 'General' }}</td>
                    <td class="px-6 py-4 text-barber-gold">
                        {{ \Carbon\Carbon::parse($cita->appointment_date)->format('H:i') }}
                        <span class="text-xs text-gray-500 ml-1">{{ \Carbon\Carbon::parse($cita->appointment_date)->format('d/m') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-md text-xs font-medium 
                            {{ $cita->status === 'confirmed' ? 'text-green-400 bg-green-900/30' : 
                               ($cita->status === 'cancelled' ? 'text-red-400 bg-red-900/30' : 'text-yellow-500 bg-yellow-900/30') }}">
                            {{ ucfirst($cita->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(Route::has('admin.appointments.edit'))
                            <a href="{{ route('admin.appointments.edit', $cita->id) }}" class="text-gray-400 hover:text-barber-gold transition-colors" title="Editar Cita">
                                <i class="bi bi-pencil-square text-xl"></i>
                            </a>
                        @else
                             <a href="{{ route('admin.appointments.index') }}" class="text-gray-400 hover:text-barber-gold transition-colors">
                                <i class="bi bi-eye text-xl"></i>
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        No hay citas próximas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

        <div class="bg-barber-panel rounded-xl shadow-lg border border-barber-gold/10 p-6 flex flex-col">
            <h3 class="text-lg font-bold text-white font-display uppercase tracking-wide mb-6 border-b border-gray-800 pb-4">
                <i class="bi bi-pie-chart text-barber-gold mr-2"></i> Resumen Estados
            </h3>
            <div class="flex-1 flex items-center justify-center min-h-[300px]">
                <div id="chart-estados" class="w-full"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Datos reales pasados desde el controlador
        const statusCounts = {!! json_encode($statusCounts ?? []) !!};

        var optionsDonut = {
            series: [
                statusCounts.programada || 0, 
                statusCounts.confirmada || 0, 
                statusCounts.completada || 0, 
                statusCounts.cancelada || 0
            ],
            chart: {
                type: 'donut',
                height: 320,
                fontFamily: 'Figtree, sans-serif',
                background: 'transparent'
            },
            labels: ['Programada', 'Confirmada', 'Completada', 'Cancelada'],
            colors: ['#3b82f6', '#d4af37', '#10b981', '#ef4444'], // Azul, Dorado, Verde, Rojo
            stroke: { show: false }, // Quitar bordes blancos del gráfico
            legend: {
                position: 'bottom',
                labels: { colors: '#9ca3af' } // Leyenda gris claro
            },
            dataLabels: { enabled: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: { show: false },
                            value: {
                                show: true,
                                fontSize: '24px',
                                fontWeight: 'bold',
                                color: '#ffffff', // Valor central blanco
                                offsetY: 8
                            },
                            total: {
                                show: true,
                                showAlways: true,
                                label: 'Total',
                                color: '#9ca3af',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                }
                            }
                        }
                    }
                }
            },
            theme: { mode: 'dark' } // Modo oscuro para tooltips
        };

        var chartDonut = new ApexCharts(document.querySelector("#chart-estados"), optionsDonut);
        chartDonut.render();
    });
</script>
@endpush