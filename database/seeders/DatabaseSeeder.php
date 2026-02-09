<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ProvinciaSeeder::class,
            LocalidadSeeder::class,
            ZonaBarrioSeeder::class,
            BarrioSeeder::class,
            CausaPenalSeeder::class,
            DerivacionSeeder::class,
            GeneroSeeder::class,
            EncargadoSeeder::class,
            OrganismosSeeder::class,
            ProblematicaSeeder::class,
            SubProblematicaSeeder::class,
            TipoIntervencionSeeder::class,
            NivelSeeder::class,
            UserSeeder::class,
            ]);
            }
            }
