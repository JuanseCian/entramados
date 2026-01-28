<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubProblematicaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sub_problematica')->insert([
            ['id'=>1,'nombre'=>'Progenitor/a privado de libertad','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>3,'nombre'=>'Progenitor con problematica de salud','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>4,'nombre'=>'Progenitor/a con mediante de prot.excepcional','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>5,'nombre'=>'Abandono por parte del guardador','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>6,'nombre'=>'Progenitora victima de femicidio','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>7,'nombre'=>'Niño hallado en la via publica','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>8,'nombre'=>'Bebe hallado en via publica','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>9,'nombre'=>'Madre decide der bebe en adopicion','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>10,'nombre'=>'Situacion de calle','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>11,'nombre'=>'Progenitor/a fallecido/s','id_problematica'=>1,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>12,'nombre'=>'Fisico por parte de adulto/s responsable','id_problematica'=>3,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>13,'nombre'=>'Fisico entre pares','id_problematica'=>3,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>14,'nombre'=>'Psicologico hacia el NNoA','id_problematica'=>3,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>15,'nombre'=>'NNoA victima de violencia de genero a su madre','id_problematica'=>3,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>16,'nombre'=>'NNoA victima violencia de genero','id_problematica'=>3,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>17,'nombre'=>'Negligencia','id_problematica'=>4,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>18,'nombre'=>'Intrafamiliar del padre','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>19,'nombre'=>'Intrafamiliar de la madre','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>20,'nombre'=>'Intrafamiliar de la pareja de la madre','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>21,'nombre'=>'Intrafamiliar del abuelo','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>22,'nombre'=>'Intrafamiliar del hermano','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>23,'nombre'=>'Intrafamiliar del tio/a','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>24,'nombre'=>'Intrafamiliar por parte de otro/a','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>25,'nombre'=>'Intrafamiliar se desconoce perpetroador','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>26,'nombre'=>'por parte de referente comunitario','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>27,'nombre'=>'Extrafamiliar','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>28,'nombre'=>'Sexting','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>29,'nombre'=>'Grooming o ciberacoso','id_problematica'=>6,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>30,'nombre'=>'Sexual sin calificacion de trata','id_problematica'=>7,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>31,'nombre'=>'sexual con calificacion de trata','id_problematica'=>7,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>32,'nombre'=>'Laboral sin calificacion de trata','id_problematica'=>7,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>33,'nombre'=>'laboral con calificacion de trata','id_problematica'=>7,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>34,'nombre'=>'Acceso a seguridad social','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>35,'nombre'=>'Educacion / desercion','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>36,'nombre'=>'Ecucacion / dificultades de acceso','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>37,'nombre'=>'Alimentacion','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>38,'nombre'=>'Vivienda / inminente desalojo','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>39,'nombre'=>'Vivienda / vivienda inadecuada','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>40,'nombre'=>'Vivienda / familia en situacion de calle','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>41,'nombre'=>'Integracion social/desarrollo competencia laboral','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>42,'nombre'=>'Integracion social / recreacion, cultura, deporte','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>43,'nombre'=>'Niños/as en contexto de encierro','id_problematica'=>8,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>44,'nombre'=>'Seguridad','id_problematica'=>9,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>45,'nombre'=>'Educacion','id_problematica'=>9,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>46,'nombre'=>'Salud','id_problematica'=>9,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>47,'nombre'=>'Poder judicial','id_problematica'=>9,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>48,'nombre'=>'Organismo o dispositivos de proteccion','id_problematica'=>9,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>49,'nombre'=>'Inscripcion','id_problematica'=>10,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>50,'nombre'=>'Documentacion','id_problematica'=>10,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>51,'nombre'=>'Genero','id_problematica'=>10,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>52,'nombre'=>'Origen','id_problematica'=>10,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>53,'nombre'=>'ART.63 LEY 13.634 (no publico)','id_problematica'=>11,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>54,'nombre'=>'ART.63 LEY 13.634 (punible c/medida)','id_problematica'=>11,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>55,'nombre'=>'Consulta juridicas','id_problematica'=>12,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>56,'nombre'=>'Autolesion - intento de suicidio','id_problematica'=>13,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>57,'nombre'=>'Consumo problematica de sustancias (adicciones)','id_problematica'=>13,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>58,'nombre'=>'Mental','id_problematica'=>13,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>59,'nombre'=>'Discapacidad','id_problematica'=>13,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>60,'nombre'=>'Plan enia','id_problematica'=>13,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>61,'nombre'=>'Med. de abrigo en institución','id_problematica'=>15,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>62,'nombre'=>'Med. ampliada 60 días','id_problematica'=>15,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>63,'nombre'=>'Med. ampliada 180 días','id_problematica'=>15,'created_at'=>'2024-10-24 02:02:08'],
            ['id'=>64,'nombre'=>'SERVICIOS-EDUCACION','id_problematica'=>8,'created_at'=>'2024-10-24 03:07:50'],
        ]);
    }
}
