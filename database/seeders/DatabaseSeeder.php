<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\activities;
use App\Models\buildings;
use App\Models\organizations;
use App\Models\organization_phones;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create activities
        $food = activities::create(['name' => 'Еда', 'level' => 1]);
        $meat = activities::create(['name' => 'Мясная продукция', 'parent_id' => $food->id, 'level' => 2]);
        $dairy = activities::create(['name' => 'Молочная продукция', 'parent_id' => $food->id, 'level' => 2]);
        
        $auto = activities::create(['name' => 'Автомобили', 'level' => 1]);
        $trucks = activities::create(['name' => 'Грузовые', 'parent_id' => $auto->id, 'level' => 2]);
        $cars = activities::create(['name' => 'Легковые', 'parent_id' => $auto->id, 'level' => 2]);
        $parts = activities::create(['name' => 'Запчасти', 'parent_id' => $cars->id, 'level' => 3]);
        $accessories = activities::create(['name' => 'Аксессуары', 'parent_id' => $cars->id, 'level' => 3]);

        // Create buildings
        $building1 = buildings::create([
            'address' => 'г. Москва, ул. Ленина 1, офис 3',
            'latitude' => 55.7558,
            'longitude' => 37.6173
        ]);

        $building2 = buildings::create([
            'address' => 'г. Москва, ул. Блюхера 32/1',
            'latitude' => 55.7600,
            'longitude' => 37.6200
        ]);

        // Create organizations
        $org1 = organizations::create([
            'name' => 'ООО "Рога и Копыта"',
            'building_id' => $building1->id
        ]);

        $org1->phones()->createMany([
            ['phone' => '2-222-222'],
            ['phone' => '3-333-333'],
            ['phone' => '8-923-666-13-13']
        ]);

        $org1->activities()->attach([$meat->id, $dairy->id]);

        $org2 = organizations::create([
            'name' => 'АвтоМир',
            'building_id' => $building2->id
        ]);

        $org2->phones()->createMany([
            ['phone' => '4-444-444'],
            ['phone' => '5-555-555']
        ]);

        $org2->activities()->attach([$cars->id, $parts->id]);
    }
}
