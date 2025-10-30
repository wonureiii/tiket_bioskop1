<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\Studio;
use App\Models\Kursi;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Harga; // 🆕 Tambahkan model Harga

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 🧍 USER
        // ============================================================
        User::insert([
            [
                'name'       => 'reisa',
                'email'      => 'reisa@example.com',
                'password'   => bcrypt('1203456'),
                'no_tel'     => '08579',
                'role'       => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'meysa',
                'email'      => 'meysa@example.com',
                'password'   => bcrypt('1203456'),
                'no_tel'     => '08579',
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'geris',
                'email'      => 'geris@example.com',
                'password'   => bcrypt('1203456'),
                'no_tel'     => '08579',
                'role'       => 'owner',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'rintan',
                'email'      => 'rintan@example.com',
                'password'   => bcrypt('1203456'),
                'no_tel'     => '08579',
                'role'       => 'kasir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ============================================================
        // 🎬 STUDIO
        // ============================================================
        $studio1 = Studio::create(['nama' => 'Studio 1', 'kapasitas' => 80]);
        $studio2 = Studio::create(['nama' => 'Studio 2', 'kapasitas' => 60]);

        // ============================================================
        // 🎥 FILM
        // ============================================================
        $films = [
            [
                'studio_id'      => $studio1->id,
                'judul'          => 'ANDAI IBU TIDAK MENIKAH DENGAN AYAH',
                'genre'          => 'Drama',
                'durasi'         => 119,
                'rating_usia'    => '13+',
                'deskripsi'      => 'Sebuah kisah penuh emosi tentang keluarga dan penyesalan masa lalu.',
                'poster'         => 'img/andai.jpg',
                'status'         => 'playing',
                'tanggal_mulai'  => Carbon::parse('2025-10-01'),
            ],
            [
                'studio_id'      => $studio2->id,
                'judul'          => 'SUKMA',
                'genre'          => 'Horror',
                'durasi'         => 110,
                'rating_usia'    => '17+',
                'deskripsi'      => 'Film horor penuh misteri tentang arwah penasaran yang menghantui sebuah desa.',
                'poster'         => 'img/sukma.jpg',
                'status'         => 'playing',
                'tanggal_mulai'  => Carbon::parse('2025-09-15'),
            ],
            [
                'studio_id'      => $studio1->id,
                'judul'          => 'Chainsaw Man - The Movie: Reze Arc',
                'genre'          => 'Action',
                'durasi'         => 124,
                'rating_usia'    => '18+',
                'deskripsi'      => 'Petualangan Denji berlanjut dalam kisah penuh aksi brutal dan emosional.',
                'poster'         => 'img/chainsaw.jpg',
                'status'         => 'playing',
                'tanggal_mulai'  => Carbon::parse('2025-10-10'),
            ],
            [
                'studio_id'      => $studio2->id,
                'judul'          => 'ANDAI IBU 2',
                'genre'          => 'Drama',
                'durasi'         => 120,
                'rating_usia'    => '13+',
                'deskripsi'      => 'Sekuel dari kisah emosional keluarga yang penuh pengorbanan dan harapan.',
                'poster'         => 'img/andai.jpg',
                'status'         => 'coming_soon',
                'tanggal_mulai'  => Carbon::parse('2025-12-08'),
            ],
        ];

        Film::insert(array_map(function ($film) {
            $film['created_at'] = now();
            $film['updated_at'] = now();
            return $film;
        }, $films));

        // ============================================================
        // ⏰ JADWAL
        // ============================================================
        $films = Film::all();

        foreach ($films as $film) {
            if ($film->status === 'playing') {
                $jamTayangList = ['10:00:00', '12:30:00', '15:00:00'];
                foreach ($jamTayangList as $jam) {
                    Jadwal::create([
                        'film_id'    => $film->id,
                        'studio_id'  => $film->studio_id ?? 1,
                        'tanggal'    => now()->format('Y-m-d'),
                        'jam_tayang' => $jam,
                    ]);
                }
            } else {
                Jadwal::create([
                    'film_id'    => $film->id,
                    'studio_id'  => $film->studio_id ?? 1,
                    'tanggal'    => null,
                    'jam_tayang' => null,
                ]);
            }
        }

        // ============================================================
        // 💺 KURSI (per studio)
        // ============================================================
        $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
        $cols = range(1, 10);
        $studios = Studio::all();

        foreach ($studios as $studio) {
            foreach ($rows as $row) {
                foreach ($cols as $i) {
                    $nama = "{$row}{$i}";
                    Kursi::firstOrCreate(
                        ['studio_id' => $studio->id, 'nama' => $nama],
                        ['jadwal_id' => $studio->id, 'status' => 'available']
                    );
                }
            }
        }

        // ============================================================
        // 🎟️ HARGA TIKET
        // ============================================================
        Harga::insert([
            [
                'jenis_hari' => 'weekday',
                'harga'      => 50000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_hari' => 'weekend',
                'harga'      => 70000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
