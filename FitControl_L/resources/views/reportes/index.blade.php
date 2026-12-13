@extends('layouts.app')

@section('title', 'Reportes | FitControl')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div><p class="text-primary fw-semibold mb-1">Vista operativa</p><h1 class="page-title h2 mb-1">Reportes y alertas</h1><p class="text-secondary mb-0">Resumen actualizado de {{ now()->translatedFormat('F Y') }}.</p></div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="metric-card h-100"><div class="metric-icon mb-3">$</div><p class="text-secondary mb-1">Ingresos confirmados</p><h2 class="h3 mb-0">L {{ number_format($ingresosMes, 2) }}</h2><small class="text-secondary">Este mes</small></div></div>
        <div class="col-sm-6 col-xl-3"><div class="metric-card h-100"><div class="metric-icon mb-3">OK</div><p class="text-secondary mb-1">Asistencias</p><h2 class="h3 mb-0">{{ $asistenciasMes }}</h2><small class="text-secondary">{{ $asistenciasHoy }} registradas hoy</small></div></div>
        <div class="col-sm-6 col-xl-3"><div class="metric-card h-100"><div class="metric-icon mb-3">!</div><p class="text-secondary mb-1">Por vencer</p><h2 class="h3 mb-0">{{ $proximasAVencer->count() }}</h2><small class="text-secondary">En los proximos 7 dias</small></div></div>
        <div class="col-sm-6 col-xl-3"><div class="metric-card h-100"><div class="metric-icon mb-3">X</div><p class="text-secondary mb-1">Membresias vencidas</p><h2 class="h3 mb-0">{{ $membresiasVencidas }}</h2><small class="text-secondary">Clientes que pueden renovar</small></div></div>
    </div>
    <div class="row g-4 mb-4"><div class="col-lg-8"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h2 class="h5 mb-3">Ingresos de los ultimos seis meses</h2><canvas id="ingresosChart" height="110"></canvas></div></div></div><div class="col-lg-4"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h2 class="h5 mb-3">Cobros por metodo</h2><canvas id="metodosChart" height="180"></canvas></div></div></div></div>
    <div class="row g-4"><div class="col-lg-7"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h2 class="h5 mb-3">Membresias proximas a vencer</h2>@forelse($proximasAVencer as $membresia)<div class="d-flex justify-content-between align-items-center py-2 border-bottom"><div><strong>{{ $membresia->cliente->nombre }} {{ $membresia->cliente->apellido }}</strong><div class="small text-secondary">{{ $membresia->tipoMembresia->nombre }}</div></div><span class="badge text-bg-warning">{{ $membresia->fecha_fin->format('d/m/Y') }}</span></div>@empty<p class="text-secondary mb-0">No hay membresias por vencer durante los proximos siete dias.</p>@endforelse</div></div></div><div class="col-lg-5"><div class="card border-0 shadow-sm h-100"><div class="card-body"><h2 class="h5 mb-3">Clientes mas frecuentes</h2>@forelse($clientesFrecuentes as $asistencia)<div class="d-flex justify-content-between align-items-center py-2 border-bottom"><span>{{ $asistencia->cliente->nombre }} {{ $asistencia->cliente->apellido }}</span><span class="badge text-bg-primary">{{ $asistencia->total_visitas }} visitas</span></div>@empty<p class="text-secondary mb-0">Aun no hay asistencias este mes.</p>@endforelse</div></div></div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('ingresosChart'), {type:'line',data:{labels:@json($ingresosPorMes->pluck('periodo')),datasets:[{label:'Ingresos (L)',data:@json($ingresosPorMes->pluck('total')),borderColor:'#1769aa',backgroundColor:'rgba(23,105,170,.12)',fill:true,tension:.35}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
new Chart(document.getElementById('metodosChart'), {type:'doughnut',data:{labels:@json($ingresosPorMetodo->pluck('nombre')),datasets:[{data:@json($ingresosPorMetodo->pluck('total')),backgroundColor:['#1769aa','#2ca58d','#f0a202','#e45756','#6c757d']}]},options:{plugins:{legend:{position:'bottom'}}}});
</script>
@endpush
