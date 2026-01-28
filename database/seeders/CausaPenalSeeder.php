<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CausaPenalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $causas = [
            ['id' => 1, 'nombre' => 'Homicidio simple', 'articulo' => 'Art. 79 CP'],
            ['id' => 2, 'nombre' => 'Homicidio agravado', 'articulo' => 'Art. 80 CP'],
            ['id' => 3, 'nombre' => 'Homicidio culposo', 'articulo' => 'Art. 84 CP'],
            ['id' => 4, 'nombre' => 'Lesiones leves', 'articulo' => 'Art. 89 CP'],
            ['id' => 5, 'nombre' => 'Lesiones graves', 'articulo' => 'Art. 90 CP'],
            ['id' => 6, 'nombre' => 'Lesiones gravísimas', 'articulo' => 'Art. 91 CP'],
            ['id' => 7, 'nombre' => 'Violencia de género', 'articulo' => 'Ley 26.485'],
            ['id' => 8, 'nombre' => 'Amenazas', 'articulo' => 'Art. 149 bis CP'],
            ['id' => 9, 'nombre' => 'Coacción', 'articulo' => 'Art. 149 ter CP'],
            ['id' => 10, 'nombre' => 'Privación ilegítima de la libertad', 'articulo' => 'Art. 141 CP'],
            ['id' => 11, 'nombre' => 'Secuestro extorsivo', 'articulo' => 'Art. 170 CP'],
            ['id' => 12, 'nombre' => 'Abuso sexual simple', 'articulo' => 'Art. 119 CP'],
            ['id' => 13, 'nombre' => 'Abuso sexual agravado', 'articulo' => 'Art. 119 CP'],
            ['id' => 14, 'nombre' => 'Corrupción de menores', 'articulo' => 'Art. 125 CP'],
            ['id' => 15, 'nombre' => 'Grooming', 'articulo' => 'Ley 27.737'],
            ['id' => 16, 'nombre' => 'Explotación sexual', 'articulo' => 'Art. 127 CP'],
            ['id' => 17, 'nombre' => 'Trata de personas', 'articulo' => 'Ley 26.364'],
            ['id' => 18, 'nombre' => 'Robo simple', 'articulo' => 'Art. 164 CP'],
            ['id' => 19, 'nombre' => 'Robo agravado', 'articulo' => 'Art. 166 CP'],
            ['id' => 20, 'nombre' => 'Robo con arma', 'articulo' => 'Art. 166 inc. 2 CP'],
            ['id' => 21, 'nombre' => 'Hurto', 'articulo' => 'Art. 162 CP'],
            ['id' => 22, 'nombre' => 'Hurto agravado', 'articulo' => 'Art. 163 CP'],
            ['id' => 23, 'nombre' => 'Daños', 'articulo' => 'Art. 183 CP'],
            ['id' => 24, 'nombre' => 'Usurpación', 'articulo' => 'Art. 181 CP'],
            ['id' => 25, 'nombre' => 'Estafa', 'articulo' => 'Art. 172 CP'],
            ['id' => 26, 'nombre' => 'Defraudación', 'articulo' => 'Art. 173 CP'],
            ['id' => 27, 'nombre' => 'Administración fraudulenta', 'articulo' => 'Art. 173 inc. 7 CP'],
            ['id' => 28, 'nombre' => 'Falsificación de documento público', 'articulo' => 'Art. 292 CP'],
            ['id' => 29, 'nombre' => 'Falsificación de documento privado', 'articulo' => 'Art. 296 CP'],
            ['id' => 30, 'nombre' => 'Uso de documento falso', 'articulo' => 'Art. 296 CP'],
            ['id' => 31, 'nombre' => 'Tenencia de estupefacientes', 'articulo' => 'Ley 23.737'],
            ['id' => 32, 'nombre' => 'Tenencia de estupefacientes para consumo personal', 'articulo' => 'Ley 23.737'],
            ['id' => 33, 'nombre' => 'Comercialización de estupefacientes', 'articulo' => 'Ley 23.737'],
            ['id' => 34, 'nombre' => 'Tráfico de estupefacientes', 'articulo' => 'Ley 23.737'],
            ['id' => 35, 'nombre' => 'Portación ilegal de arma de fuego', 'articulo' => 'Ley 20.429'],
            ['id' => 36, 'nombre' => 'Tenencia ilegal de arma de fuego', 'articulo' => 'Ley 20.429'],
            ['id' => 37, 'nombre' => 'Disparo de arma de fuego', 'articulo' => 'Art. 104 CP'],
            ['id' => 38, 'nombre' => 'Resistencia a la autoridad', 'articulo' => 'Art. 239 CP'],
            ['id' => 39, 'nombre' => 'Atentado contra la autoridad', 'articulo' => 'Art. 237 CP'],
            ['id' => 40, 'nombre' => 'Desobediencia judicial', 'articulo' => 'Art. 239 CP'],
            ['id' => 41, 'nombre' => 'Falso testimonio', 'articulo' => 'Art. 275 CP'],
            ['id' => 42, 'nombre' => 'Encubrimiento', 'articulo' => 'Art. 277 CP'],
            ['id' => 43, 'nombre' => 'Abandono de persona', 'articulo' => 'Art. 106 CP'],
            ['id' => 44, 'nombre' => 'Omisión de auxilio', 'articulo' => 'Art. 108 CP'],
            ['id' => 45, 'nombre' => 'Incumplimiento de los deberes de asistencia familiar', 'articulo' => 'Ley 13.944'],
            ['id' => 46, 'nombre' => 'Violación de domicilio', 'articulo' => 'Art. 150 CP'],
            ['id' => 47, 'nombre' => 'Usurpación de identidad', 'articulo' => 'Art. 139 CP'],
            ['id' => 48, 'nombre' => 'Lavado de activos', 'articulo' => 'Ley 25.246'],
            ['id' => 49, 'nombre' => 'Evasión tributaria', 'articulo' => 'Ley 24.769'],
            ['id' => 50, 'nombre' => 'Delitos informáticos', 'articulo' => 'Ley 26.388'],
            ['id' => 51, 'nombre' => 'Acceso indebido a sistema informático', 'articulo' => 'Ley 26.388'],
            ['id' => 52, 'nombre' => 'Averiguación de ilícito', 'articulo' => null],
            ['id' => 53, 'nombre' => 'Averiguación de paradero', 'articulo' => null],
            ['id' => 54, 'nombre' => 'Averiguación de causales de muerte', 'articulo' => null],
        ];

        foreach ($causas as $causa) {
            DB::table('causa_penal')->updateOrInsert(
                ['id' => $causa['id']],
                [
                    'nombre' => $causa['nombre'],
                    'articulo' => $causa['articulo'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}