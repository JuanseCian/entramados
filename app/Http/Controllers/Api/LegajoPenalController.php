<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intervencion;
use App\Models\Legajo;
use App\Models\Provincia;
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
            'localidad',
            'barrio',
            'problematica',
            'sub_problematica',
            'causasPenales',
            'intervenciones' => fn ($query) => $query->with(['tipoIntervencion', 'derivacion', 'problematica', 'subProblematica'])->orderByDesc('fecha'),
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
                'url' => route('legajo.edit', $legajo->id),
                'dni' => $legajo->dni,
                'nombre' => $legajo->nombre,
                'apellido' => $legajo->apellido,
                'fecha_nacimiento' => $this->fecha($legajo->fecha_nacimiento),
                'telefono' => $legajo->telefono,
                'direccion' => $legajo->direccion,
                'provincia' => $legajo->localidad?->id_provincia
                    ? Provincia::query()->whereKey($legajo->localidad->id_provincia)->value('nombre')
                    : null,
                'localidad' => $legajo->localidad?->nombre,
                'barrio' => $legajo->barrio?->nombre,
                ...$this->problematicaVigente($legajo),
                'prodenya' => $legajo->prodenya_legajo_numero
                    ? ['numero' => $legajo->prodenya_legajo_numero, 'url' => $legajo->prodenya_url]
                    : null,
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

    /**
     * Prodenya informa a qué legajo suyo quedó vinculado este legajo.
     */
    public function vincularProdenya(Request $request, int $id): JsonResponse
    {
        $datos = $request->validate([
            'numero' => ['required', 'string', 'max:50'],
            'url' => ['required', 'string', 'max:255', 'url:https,http'],
        ]);

        $legajo = Legajo::withTrashed()->findOrFail($id);

        $legajo->forceFill([
            'prodenya_legajo_numero' => $datos['numero'],
            'prodenya_url' => $datos['url'],
            'prodenya_vinculado_en' => now(),
        ])->saveQuietly();

        return response()->json(['vinculado' => true]);
    }

    /**
     * Problemática y sub-problemática del legajo. Si el legajo no las tiene cargadas, se toman
     * de la intervención más reciente que sí las tenga (en Entramados se pueden cargar ahí).
     *
     * @return array{problematica: ?array{id: int, nombre: string}, sub_problematica: ?array{id: int, nombre: string}}
     */
    private function problematicaVigente(Legajo $legajo): array
    {
        $problematica = $legajo->problematica;
        $sub = $legajo->sub_problematica;

        if ($problematica === null) {
            $intervencion = $legajo->intervenciones->first(fn (Intervencion $intervencion) => $intervencion->problematica !== null);
            $problematica = $intervencion?->problematica;
            $sub = $intervencion?->subProblematica;
        } elseif ($sub === null) {
            $sub = $legajo->intervenciones
                ->first(fn (Intervencion $intervencion) => (int) $intervencion->problematica_id === (int) $problematica->id && $intervencion->subProblematica !== null)
                ?->subProblematica;
        }

        if ($sub !== null && $problematica !== null && (int) $sub->id_problematica !== (int) $problematica->id) {
            $sub = null;
        }

        return [
            'problematica' => $problematica ? ['id' => $problematica->id, 'nombre' => $problematica->nombre] : null,
            'sub_problematica' => $sub ? ['id' => $sub->id, 'nombre' => $sub->nombre] : null,
        ];
    }

    private function fecha(mixed $valor): ?string
    {
        return $valor ? Carbon::parse($valor)->toDateString() : null;
    }
}
