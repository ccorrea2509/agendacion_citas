<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Inertia\Inertia;

class IngresoController extends Controller
{
    public function index()
    {
        $ingresos = Ingreso::with(['servicio'])->get();
        
        // Balance principal: Solo los pagados
        $balanceTotal = Ingreso::where('estado', 'Pagado')->sum('monto_total');

        // Conteo y suma de pendientes
        $pendientesTotal = Ingreso::where('estado', 'Pendiente')->sum('monto_total');
        $pendientesCantidad = Ingreso::where('estado', 'Pendiente')->count();

        return Inertia::render('dashboard/ingresos/index', [
            'ingresos' => $ingresos,
            'balanceTotal' => $balanceTotal,
            'pendientesTotal' => $pendientesTotal,
            'pendientesCantidad' => $pendientesCantidad,
        ]);
    }

    public function create()
    {
        $servicios = Servicio::all();

        return Inertia::render('dashboard/ingresos/create', [
            'servicios' => $servicios
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_servicio' => 'required|exists:servicios,id',
            'monto_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
        ]);

        Ingreso::create([
            'id_servicio' => $request->id_servicio,
            'monto_total' => $request->monto_total,
            'estado' => $request->estado,
        ]);

        return redirect()->route('ingresos.index')->with('success', 'Ingreso registrado exitosamente.');
    }

    public function edit($id)
    {
        $ingreso = Ingreso::findOrFail($id);
        $servicios = Servicio::all();

        return Inertia::render('dashboard/ingresos/edit', [
            'ingreso' => $ingreso,
            'servicios' => $servicios
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_servicio' => 'required|exists:servicios,id',
            'monto_total' => 'required|numeric|min:0',
            'estado' => 'required|string',
        ]);

        $ingreso = Ingreso::findOrFail($id);
        $ingreso->update([
            'id_servicio' => $request->id_servicio,
            'monto_total' => $request->monto_total,
            'estado' => $request->estado,
        ]);

        return redirect()->route('ingresos.index')->with('success', 'Ingreso actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $ingreso = Ingreso::findOrFail($id);
        $ingreso->delete();

        return redirect()->route('ingresos.index')->with('success', 'Ingreso eliminado exitosamente.');
    }
}