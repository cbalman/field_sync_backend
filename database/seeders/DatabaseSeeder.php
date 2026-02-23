<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\FormTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario admin
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@fieldsync.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Usuario técnico de prueba
        User::create([
            'name'     => 'Juan Técnico',
            'email'    => 'tecnico@fieldsync.com',
            'password' => Hash::make('password'),
            'role'     => 'technician',
        ]);

        // Activos de prueba
        Asset::insert([
            ['name' => 'Camión Ford F-350', 'type' => 'vehicle', 'location' => 'Planta Norte', 'serial_number' => 'FRD-001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Generador Caterpillar 500kW', 'type' => 'machinery', 'location' => 'Subsuelo B2', 'serial_number' => 'CAT-500-02', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tablero Eléctrico Principal', 'type' => 'electrical', 'location' => 'Sala de Máquinas', 'serial_number' => 'ELEC-001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Camioneta Toyota Hilux', 'type' => 'vehicle', 'location' => 'Planta Sur', 'serial_number' => 'TOY-HIL-003', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Compresor Atlas Copco', 'type' => 'machinery', 'location' => 'Taller Central', 'serial_number' => 'AC-COMP-01', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Form template de prueba
        FormTemplate::create([
            'form_id' => 'auto_check_v1',
            'version' => 1,
            'title'   => 'Revisión de Vehículo',
            'schema'  => [
                'form_id' => 'auto_check_v1',
                'version' => 1,
                'title'   => 'Revisión de Vehículo',
                'sections' => [
                    [
                        'id'     => 'sec_general',
                        'title'  => 'Datos Generales',
                        'fields' => [
                            ['id' => 'tire_pressure', 'type' => 'number', 'label' => 'Presión de neumáticos', 'hint' => 'En PSI', 'required' => true, 'validation' => ['min' => 20, 'max' => 50]],
                            ['id' => 'oil_level', 'type' => 'select', 'label' => 'Nivel de aceite', 'required' => true, 'options' => [['value' => 'low', 'label' => 'Bajo'], ['value' => 'ok', 'label' => 'Normal'], ['value' => 'high', 'label' => 'Alto']]],
                            ['id' => 'damage_found', 'type' => 'boolean', 'label' => '¿Se encontraron daños?', 'required' => true],
                            ['id' => 'damage_description', 'type' => 'textarea', 'label' => 'Descripción del daño', 'required' => true, 'visible_when' => ['field' => 'damage_found', 'equals' => true]],
                        ],
                    ],
                    [
                        'id'     => 'sec_evidencia',
                        'title'  => 'Evidencia',
                        'fields' => [
                            ['id' => 'photos', 'type' => 'photo', 'label' => 'Fotos del estado', 'max_files' => 3, 'required' => false],
                            ['id' => 'technician_signature', 'type' => 'signature', 'label' => 'Firma del técnico', 'required' => true],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
