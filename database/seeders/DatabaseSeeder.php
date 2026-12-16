<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->call(JenisAnggotaTableSeeder::class);
        $this->call(KategoriTableSeeder::class);
        $this->call(PenerbitTableSeeder::class);
        $this->call(PengarangTableSeeder::class);
        $this->call(PetugasTableSeeder::class);
        $this->call(AnggotaTableSeeder::class);
        $this->call(JudulBukuTableSeeder::class);
        $this->call(JudulPengarangTableSeeder::class);
        $this->call(EksemplarTableSeeder::class);
        $this->call(PeminjamanTableSeeder::class);
        $this->call(DetailPeminjamanTableSeeder::class);
        $this->call(DendaTableSeeder::class);
        $this->call(PembayaranDendaTableSeeder::class);
        $this->call(LogAktivitasTableSeeder::class);
    }
}
