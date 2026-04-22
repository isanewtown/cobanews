<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('news')->insert([
            'judul' => 'fsadjflakje',
            'gambar' => 'gambar.jpg',
            'isi' => 'asldkfjwairefjfasdklfjwoeifjsdkfjas;dklfja;sd',
            'created_at' => Carbon::parse('May 5, 2021')
        ]);
    }
}
