<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;
use Faker\Factory as Faker;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 1; $i <= 20; $i++) {
            Message::create([
                'name' => $faker->name,
                'email' => $faker->safeEmail,
                'subject' => $faker->sentence(3),
                'message' => $faker->paragraph(4), // এখানে পরিবর্তন
            ]);
        }
    }
}
