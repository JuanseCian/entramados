<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Endpoint /api/penal para Prodenya.
 *
 * Corre solo sobre SQLite en memoria, para no borrar la base MySQL local:
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=ApiPenalTest
 */
class ApiPenalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (getenv('DB_CONNECTION') !== 'sqlite' || getenv('DB_DATABASE') !== ':memory:') {
            $this->markTestSkipped('Correr con DB_CONNECTION=sqlite DB_DATABASE=:memory: para no tocar la base local.');
        }

        parent::setUp();

        config(['services.api.key' => 'clave-de-prueba']);
    }

    /**
     * Crea un legajo junto con los registros que exigen sus claves foráneas
     * (localidad, encargado, problemática y organismo).
     *
     * @param  array<string, mixed>  $atributos
     */
    private function crearLegajo(array $atributos = []): int
    {
        $organismo = DB::table('organismos')->insertGetId(['descripcion' => 'FISCALÍA DE RESP. PENAL JUVENIL']);
        $localidad = DB::table('localidad')->insertGetId(['nombre' => 'Localidad de prueba', 'codigo_postal' => 2900]);
        $encargado = DB::table('encargado')->insertGetId([
            'nombre' => 'Ana',
            'apellido' => 'Encargada',
            'dni' => '30000000',
            'telefono' => '3364 111111',
            'direccion' => 'Calle del encargado 1',
            'id_localidad' => $localidad,
        ]);
        DB::table('problematica')->insertOrIgnore(['id' => 11, 'nombre' => 'Responsabilidad penal juvenil']);

        return DB::table('legajo')->insertGetId([
            'numero' => 'RPJ-1',
            'nombre' => 'Juan',
            'apellido' => 'Prueba',
            'dni' => '45032239',
            'fecha_ingreso' => '2026-03-01',
            'motivo_ingreso' => 'Prueba',
            'id_encargado' => $encargado,
            'id_localidad' => $localidad,
            'fecha_nacimiento' => '2009-01-01',
            'direccion' => 'Calle de prueba 123',
            'id_problematica' => 11,
            'organismo_id' => $organismo,
            'detenido' => false,
            'continua_proceso_penal' => true,
            ...$atributos,
        ]);
    }

    private function consultar(array $parametros, ?string $clave = 'clave-de-prueba')
    {
        return $this->withHeaders($clave === null ? [] : ['API-KEY' => $clave])
            ->getJson('/api/penal?'.http_build_query($parametros));
    }

    public function test_it_requires_the_api_key(): void
    {
        $this->crearLegajo();

        $this->consultar(['dni' => '45032239'], null)->assertUnauthorized();
        $this->consultar(['dni' => '45032239'], 'otra')->assertUnauthorized();
    }

    public function test_it_fails_closed_when_the_key_is_not_configured(): void
    {
        config(['services.api.key' => null]);

        $this->consultar(['dni' => '45032239'])->assertStatus(503);
    }

    public function test_it_returns_the_penal_summary_by_dni_id_or_number(): void
    {
        $id = $this->crearLegajo();
        $causa = DB::table('causa_penal')->insertGetId(['nombre' => 'Robo', 'articulo' => '164']);
        DB::table('legajo_causa_penal')->insert(['legajo_id' => $id, 'causa_penal_id' => $causa, 'IPP' => 'IPP-123', 'fecha' => '2026-02-10', 'descripcion' => 'Detalle']);
        $tipo = DB::table('tipo_intervencion')->insertGetId(['nombre' => 'ENTREVISTA->EN SEDE']);
        DB::table('intervenciones')->insert(['legajo_id' => $id, 'fecha' => '2026-03-05', 'tipo_intervencion_id' => $tipo, 'descripcion' => 'Primera entrevista']);

        foreach ([['dni' => '45.032.239'], ['id' => $id], ['numero' => 'rpj-1']] as $parametros) {
            $this->consultar($parametros)
                ->assertOk()
                ->assertJsonPath('existe', true)
                ->assertJsonPath('legajo.id', $id)
                ->assertJsonPath('legajo.organismo', 'FISCALÍA DE RESP. PENAL JUVENIL')
                ->assertJsonPath('legajo.archivado', false)
                ->assertJsonPath('causas.0.ipp', 'IPP-123')
                ->assertJsonPath('causas.0.fecha', '2026-02-10')
                ->assertJsonPath('intervenciones.0.tipo', 'ENTREVISTA->EN SEDE');
        }
    }

    public function test_it_includes_personal_data_problematica_and_the_prodenya_link(): void
    {
        DB::table('problematica')->insert(['id' => 11, 'nombre' => 'Responsabilidad penal juvenil']);
        DB::table('sub_problematica')->insert(['id' => 70, 'nombre' => 'Delito contra la propiedad', 'id_problematica' => 11]);
        $id = $this->crearLegajo(['id_sub' => 70, 'telefono' => '3364 000000']);

        $this->consultar(['id' => $id])
            ->assertJsonPath('legajo.nombre', 'Juan')
            ->assertJsonPath('legajo.fecha_nacimiento', '2009-01-01')
            ->assertJsonPath('legajo.telefono', '3364 000000')
            ->assertJsonPath('legajo.problematica', ['id' => 11, 'nombre' => 'Responsabilidad penal juvenil'])
            ->assertJsonPath('legajo.sub_problematica.id', 70)
            ->assertJsonPath('legajo.prodenya', null);

        $this->withHeaders(['API-KEY' => 'clave-de-prueba'])
            ->postJson("/api/penal/{$id}/prodenya", ['numero' => 'PRU-JUA-239', 'url' => 'https://prodenya.test/legajos/5'])
            ->assertOk()
            ->assertJsonPath('vinculado', true);

        $this->consultar(['id' => $id])
            ->assertJsonPath('legajo.prodenya', ['numero' => 'PRU-JUA-239', 'url' => 'https://prodenya.test/legajos/5']);
    }

    public function test_without_sub_problematica_on_the_legajo_it_takes_the_one_of_the_latest_matching_intervention(): void
    {
        DB::table('problematica')->insert([['id' => 11, 'nombre' => 'Responsabilidad penal juvenil'], ['id' => 4, 'nombre' => 'Negligencia']]);
        DB::table('sub_problematica')->insert([
            ['id' => 70, 'nombre' => 'Delito contra la propiedad', 'id_problematica' => 11],
            ['id' => 71, 'nombre' => 'Delito contra las personas', 'id_problematica' => 11],
            ['id' => 20, 'nombre' => 'Negligencia de cuidados', 'id_problematica' => 4],
        ]);
        $id = $this->crearLegajo(['id_problematica' => 11, 'id_sub' => null]);
        DB::table('intervenciones')->insert([
            ['legajo_id' => $id, 'fecha' => '2026-01-10', 'problematica_id' => 11, 'sub_problematica_id' => 71, 'descripcion' => 'Anterior'],
            ['legajo_id' => $id, 'fecha' => '2026-03-05', 'problematica_id' => 11, 'sub_problematica_id' => 70, 'descripcion' => 'Más reciente'],
            ['legajo_id' => $id, 'fecha' => '2026-04-01', 'problematica_id' => 4, 'sub_problematica_id' => 20, 'descripcion' => 'Otra problemática'],
        ]);

        $this->consultar(['dni' => '45032239'])
            ->assertOk()
            ->assertJsonPath('legajo.problematica', ['id' => 11, 'nombre' => 'Responsabilidad penal juvenil'])
            ->assertJsonPath('legajo.sub_problematica', ['id' => 70, 'nombre' => 'Delito contra la propiedad']);

        DB::table('legajo')->where('id', $id)->update(['id_sub' => 71]);

        $this->consultar(['dni' => '45032239'])->assertJsonPath('legajo.sub_problematica.id', 71);
    }

    public function test_it_includes_the_province_city_and_neighbourhood_names(): void
    {
        $provincia = DB::table('provincia')->insertGetId(['nombre' => 'Buenos Aires']);
        $localidad = DB::table('localidad')->insertGetId(['nombre' => 'San Nicolás de los Arroyos', 'codigo_postal' => 2900, 'id_provincia' => $provincia]);
        $barrio = DB::table('barrio')->insertGetId(['nombre' => 'Centro', 'id_localidad' => $localidad]);
        $this->crearLegajo(['id_localidad' => $localidad, 'id_barrio' => $barrio]);

        $this->consultar(['dni' => '45032239'])
            ->assertOk()
            ->assertJsonPath('legajo.provincia', 'Buenos Aires')
            ->assertJsonPath('legajo.localidad', 'San Nicolás de los Arroyos')
            ->assertJsonPath('legajo.barrio', 'Centro');
    }

    public function test_linking_from_prodenya_requires_the_key_and_a_valid_web_address(): void
    {
        $id = $this->crearLegajo();

        $this->postJson("/api/penal/{$id}/prodenya", ['numero' => 'X', 'url' => 'https://prodenya.test/legajos/5'])
            ->assertUnauthorized();

        $this->withHeaders(['API-KEY' => 'clave-de-prueba'])
            ->postJson("/api/penal/{$id}/prodenya", ['numero' => 'X', 'url' => 'javascript:alert(1)'])
            ->assertUnprocessable();

        $this->withHeaders(['API-KEY' => 'clave-de-prueba'])
            ->postJson('/api/penal/999999/prodenya', ['numero' => 'X', 'url' => 'https://prodenya.test/legajos/5'])
            ->assertNotFound();
    }

    public function test_the_dni_batch_requires_the_key_but_autocomplete_does_not(): void
    {
        $this->crearLegajo();

        $this->postJson('/api/legajos/batch', ['dnis' => ['45032239']])->assertUnauthorized();

        $this->withHeaders(['API-KEY' => 'clave-de-prueba'])
            ->postJson('/api/legajos/batch', ['dnis' => ['45032239']])
            ->assertOk()
            ->assertJsonPath('data.0.dni', '45032239');

        $this->getJson('/api/legajo/45032239')
            ->assertOk()
            ->assertJsonPath('existe', true);
    }

    public function test_it_reports_archived_legajos_and_unknown_people(): void
    {
        $this->crearLegajo(['deleted_at' => now()]);

        $this->consultar(['dni' => '45032239'])->assertJsonPath('legajo.archivado', true);
        $this->consultar(['dni' => '11111111'])->assertExactJson(['existe' => false]);
        $this->consultar([])->assertUnprocessable();
    }
}
