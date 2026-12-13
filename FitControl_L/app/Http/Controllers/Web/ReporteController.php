<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\EstadoPago;
use App\Models\Membresia;
use App\Models\Pago;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(): View
    {
        $inicioMes = now()->startOfMonth();
        $finMes = now()->endOfMonth();
        $pagosConfirmados = Pago::whereHas('estadoPago', fn ($q) => $q->where('codigo', EstadoPago::CONFIRMADO));
        $ingresosMes = (clone $pagosConfirmados)->whereBetween('fecha_pago', [$inicioMes, $finMes])->sum('monto');
        $asistenciasMes = Asistencia::whereBetween('fecha_entrada', [$inicioMes, $finMes])->count();
        $asistenciasHoy = Asistencia::whereDate('fecha_entrada', today())->count();
        $membresiasVencidas = Membresia::whereDate('fecha_fin', '<', today())->count();
        $proximasAVencer = Membresia::with(['cliente', 'tipoMembresia'])->whereDate('fecha_fin', '>=', today())->whereDate('fecha_fin', '<=', today()->copy()->addDays(7))->orderBy('fecha_fin')->get();
        $ingresosPorMes = (clone $pagosConfirmados)->where('fecha_pago', '>=', now()->copy()->subMonths(5)->startOfMonth())->selectRaw("DATE_FORMAT(fecha_pago, '%Y-%m') as periodo, SUM(monto) as total")->groupBy('periodo')->orderBy('periodo')->get();
        $ingresosPorMetodo = (clone $pagosConfirmados)->whereBetween('fecha_pago', [$inicioMes, $finMes])->join('metodos_pago', 'pagos.metodo_pago_id', '=', 'metodos_pago.id')->select('metodos_pago.nombre', DB::raw('SUM(pagos.monto) as total'))->groupBy('metodos_pago.id', 'metodos_pago.nombre')->orderByDesc('total')->get();
        $clientesFrecuentes = Asistencia::with('cliente')->whereBetween('fecha_entrada', [$inicioMes, $finMes])->select('cliente_id', DB::raw('COUNT(*) as total_visitas'))->groupBy('cliente_id')->orderByDesc('total_visitas')->limit(5)->get();

        return view('reportes.index', compact('ingresosMes', 'asistenciasMes', 'asistenciasHoy', 'membresiasVencidas', 'proximasAVencer', 'ingresosPorMes', 'ingresosPorMetodo', 'clientesFrecuentes'));
    }
}
