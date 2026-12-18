<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intervencion;
use App\Models\Legajo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Resumen penal juvenil de un legajo, para sistemas vinculados (Prodenya).
 *
 * Se busca por id, número o DNI (en ese orden de prioridad). Incluye legajos archivados.
 * Solo lectura; protegido por VerificarApiKey.
 */
class LegajoPenalController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'numero' => ['nullable', 'string', 'max:50'],
            'dni' => ['nullable', 'string', 'max:15'],
        ]);

        $consulta = Legajo::withTrashed()->with([
            'organismo',
            'causasPenales',
            'intervenciones' => fn ($query) => $query->with(['tipoIntervencion', 'derivacion'])->orderByDesc('fecha'),
        ]);

        if (! empty($filtros['id'])) {
            $consulta->whereKey($filtros['id']);
        } elseif (! empty($filtros['numero'])) {
            $consulta->where('numero', strtoupper(ltrim(trim($filtros['numero']), '0')));
        } elseif (! empty($filtros['dni'])) {
            $dni = preg_replace('/\D/', '', $filtros['dni']);

            if ($dni === '') {
                return response()->json(['existe' => false]);
            }

            $consulta->where('dni', $dni);
        } else {
            return response()->json(['message' => 'Indicá id, número o DNI.'], 422);
        }

        $legajo = $consulta->first();

        if (! $legajo) {
            return response()->json(['existe' => false]);
        }

        return response()->json([
            'existe' => true,
            'legajo' => [
                'id' => $legajo->id,
                'numero' => $legajo->numero,
                'dni' => $legajo->dni,
                'fecha_ingreso' => $this->fecha($legajo->fecha_ingreso),
                'organismo' => $legajo->organismo?->descripcion,
                'detenido' => $legajo->detenido,
                'continua_proceso_penal' => $legajo->continua_proceso_penal,
                'fecha_aprehension' => $this->fecha($legajo->fecha_aprehension),
                'archivado' => $legajo->trashed(),
            ],
            'causas' => $legajo->causasPenales->map(fn ($causa) => [
                'nombre' => $causa->nombre,
                'articulo' => $causa->articulo,
                'ipp' => $causa->pivot->IPP,
                'fecha' => $this->fecha($causa->pivot->fecha),
                'descripcion' => $causa->pivot->descripcion,
            ])->values(),
            'intervenciones' => $legajo->intervenciones->map(fn (Intervencion $intervencion) => [
                'fecha' => $this->fecha($intervencion->fecha),
                'tipo' => $intervencion->tipoIntervencion?->nombre,
                'derivacion' => $intervencion->derivacion?->descripcion,
                'descripcion' => $intervencion->descripcion,
            ])->values(),
        ]);
    }

    private function fecha(mixed $valor): ?string
    {
        return $valor ? Carbon::parse($valor)->toDateString() : null;
    }
}
