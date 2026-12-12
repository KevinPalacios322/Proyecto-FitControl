<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ejercicio\IndexEjercicioRequest;
use App\Http\Requests\Ejercicio\StoreEjercicioRequest;
use App\Http\Requests\Ejercicio\UpdateEjercicioRequest;
use App\Models\Ejercicio;
use App\Models\Equipamiento;
use App\Models\EstadoEjercicio;
use App\Models\GrupoMuscular;
use App\Queries\EjercicioQuery;
use App\Services\EjercicioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EjercicioController extends Controller
{
    public function index(IndexEjercicioRequest $request, EjercicioQuery $query): View
    {
        $datos = ['ejercicios' => $query->paginar($request->validated()), 'grupos' => GrupoMuscular::where('activo', true)->orderBy('nombre')->get(), 'equipamientos' => Equipamiento::where('activo', true)->orderBy('nombre')->get(), 'estados' => EstadoEjercicio::orderBy('nombre')->get()];

        if ($request->ajax()) {
            return view('ejercicios._tabla', $datos);
        }

        return view('ejercicios.index', $datos);
    }

    public function create(): View
    {
        return view('ejercicios.create', $this->catalogos());
    }

    public function store(StoreEjercicioRequest $request, EjercicioService $service): RedirectResponse
    {
        $ejercicio = $service->crear($request->validated());

        return redirect()->route('ejercicios.show', $ejercicio)->with('success', 'Ejercicio creado correctamente.');
    }

    public function show(Ejercicio $ejercicio): View
    {
        return view('ejercicios.show', ['ejercicio' => $ejercicio->load(['grupoMuscular', 'estadoEjercicio', 'equipamientos', 'creador'])]);
    }

    public function edit(Ejercicio $ejercicio): View
    {
        return view('ejercicios.edit', ['ejercicio' => $ejercicio->load('equipamientos')] + $this->catalogos());
    }

    public function update(UpdateEjercicioRequest $request, Ejercicio $ejercicio, EjercicioService $service): RedirectResponse
    {
        $service->actualizar($ejercicio, $request->validated());

        return redirect()->route('ejercicios.show', $ejercicio)->with('success', 'Ejercicio actualizado correctamente.');
    }

    public function destroy(Ejercicio $ejercicio, EjercicioService $service): RedirectResponse
    {
        $service->eliminar($ejercicio);

        return redirect()->route('ejercicios.index')->with('success', 'Ejercicio enviado a la papelera.');
    }

    public function papelera(): View
    {
        return view('ejercicios.papelera', ['ejercicios' => Ejercicio::onlyTrashed()->with(['grupoMuscular', 'estadoEjercicio'])->orderBy('nombre')->paginate(15)]);
    }

    public function restaurar(int $id, EjercicioService $service): RedirectResponse
    {
        $service->restaurar($id);

        return back()->with('success', 'Ejercicio restaurado correctamente.');
    }

    private function catalogos(): array
    {
        return ['grupos' => GrupoMuscular::where('activo', true)->orderBy('nombre')->get(), 'equipamientos' => Equipamiento::where('activo', true)->orderBy('nombre')->get(), 'estados' => EstadoEjercicio::orderBy('nombre')->get()];
    }
}
