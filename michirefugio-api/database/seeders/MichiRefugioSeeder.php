<?php

namespace Database\Seeders;

use App\Models\Adopcion;
use App\Models\Adoptante;
use App\Models\EvaluacionHogar;
use App\Models\Gato;
use Illuminate\Database\Seeder;

class MichiRefugioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Adoptantes
        $ana = Adoptante::create([
            'nombre' => 'Ana Sofía Morales',
            'correo' => 'ana.morales@ejemplo.com',
            'telefono' => '971-123-4567',
            'direccion' => 'Av. Tampico 412, Col. Centro, Salina Cruz',
        ]);

        $carlos = Adoptante::create([
            'nombre' => 'Carlos Eduardo Ruiz',
            'correo' => 'carlos.ruiz@ejemplo.com',
            'telefono' => '971-987-6543',
            'direccion' => 'Calle Mazatlán 88, Barrio Espinal',
        ]);

        $laura = Adoptante::create([
            'nombre' => 'Laura Elena Méndez',
            'correo' => 'laura.mendez@ejemplo.com',
            'telefono' => '971-555-0192',
            'direccion' => 'Blvd. Manuel Ávila Camacho 205',
        ]);

        // 2. Evaluaciones de Hogar (1:1 con Adoptante)
        EvaluacionHogar::create([
            'adoptante_id' => $ana->id,
            'tipo_vivienda' => 'casa',
            'tiene_mallas_proteccion' => true,
            'tiene_otras_mascotas' => false,
            'horas_solo_al_dia' => 4,
            'aprobado' => true,
            'observaciones' => 'Patio bardeado y ventanas protegidas. Apta para adopción.',
        ]);

        EvaluacionHogar::create([
            'adoptante_id' => $carlos->id,
            'tipo_vivienda' => 'departamento',
            'tiene_mallas_proteccion' => true,
            'tiene_otras_mascotas' => true,
            'horas_solo_al_dia' => 5,
            'aprobado' => true,
            'observaciones' => 'Tiene un gato tranquilo ya esterilizado y balcón con red.',
        ]);

        EvaluacionHogar::create([
            'adoptante_id' => $laura->id,
            'tipo_vivienda' => 'departamento',
            'tiene_mallas_proteccion' => false,
            'tiene_otras_mascotas' => false,
            'horas_solo_al_dia' => 10,
            'aprobado' => false,
            'observaciones' => 'Pendiente colocar mallas en ventanas del tercer piso.',
        ]);

        // 3. Gatos
        $pelusa = Gato::create([
            'nombre' => 'Pelusa',
            'color_pelaje' => 'Blanco con manchas grises',
            'edad_meses' => 8,
            'temperamento' => 'carinoso',
            'esterilizado' => true,
            'vacunas_al_dia' => true,
            'estado' => 'disponible',
        ]);

        $naranjoso = Gato::create([
            'nombre' => 'Mazapán',
            'color_pelaje' => 'Naranja atigrado',
            'edad_meses' => 14,
            'temperamento' => 'jugueton',
            'esterilizado' => true,
            'vacunas_al_dia' => true,
            'estado' => 'disponible',
        ]);

        $luna = Gato::create([
            'nombre' => 'Luna',
            'color_pelaje' => 'Negro azabache',
            'edad_meses' => 24,
            'temperamento' => 'tranquilo',
            'esterilizado' => true,
            'vacunas_al_dia' => true,
            'estado' => 'en_proceso',
        ]);

        $simba = Gato::create([
            'nombre' => 'Simba',
            'color_pelaje' => 'Crema siamés',
            'edad_meses' => 18,
            'temperamento' => 'independiente',
            'esterilizado' => true,
            'vacunas_al_dia' => true,
            'estado' => 'adoptado',
        ]);

        // 4. Adopciones (N:M)
        // Una en proceso (pendiente de entrega)
        Adopcion::create([
            'adoptante_id' => $ana->id,
            'gato_id' => $luna->id,
            'fecha_solicitud' => '2026-12-01',
            'fecha_entrega' => null,
            'estado' => 'pendiente',
            'notas' => 'Visita de convivencia programada para esta semana.',
        ]);

        // Una ya completada
        Adopcion::create([
            'adoptante_id' => $carlos->id,
            'gato_id' => $simba->id,
            'fecha_solicitud' => '2026-11-15',
            'fecha_entrega' => '2026-11-20',
            'estado' => 'completada',
            'notas' => 'Simba se adaptó sin problemas al departamento.',
        ]);
    }
}
