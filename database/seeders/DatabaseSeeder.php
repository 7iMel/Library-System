<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Book::firstOrCreate([
            'title' => 'Noli Me Tangere',
            'author' => 'Jose Rizal',
        ]);

        Book::firstOrCreate([
            'title' => 'El Filibusterismo',
            'author' => 'Jose Rizal',
        ]);
    }
}
