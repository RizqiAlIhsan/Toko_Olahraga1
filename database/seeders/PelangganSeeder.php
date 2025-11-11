<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar nama pelanggan random
        $namaPelanggans = [
            'Ahmad Rizki', 'Budi Santoso', 'Cahya Putri', 'Dian Sari', 'Eko Wijaya',
            'Fajar Pratama', 'Gita Lestari', 'Hadi Kurniawan', 'Indah Permata', 'Joko Widodo',
            'Kartika Dewi', 'Lukman Hakim', 'Maya Sari', 'Nur Hidayat', 'Oki Setiawan',
            'Putri Ayu', 'Qori Sandria', 'Rina Wati', 'Sari Dewi', 'Taufik Hidayat',
            'Umi Khotimah', 'Vina Putri', 'Wawan Setiawan', 'Yuni Kartika', 'Zainal Abidin',
            'Amanda Sari', 'Bagas Pratama', 'Cinta Laura', 'Dedi Kurniawan', 'Eva Nurhaliza',
            'Fauzi Azmi', 'Galuh Prameswari', 'Hendra Gunawan', 'Intan Permata', 'Jefri Nicholas',
            'Kiki Laila', 'Laras Astuti', 'Mochammad Reza', 'Nadia Rahmawati', 'Oman Suryadi',
            'Puspita Sari', 'Qori Sandria', 'Ridwan Kamil', 'Sinta Nuria', 'Tasya Kamila',
            'Udin Sedunia', 'Vira Anggraini', 'Widi Astuti', 'Yusuf Mansur', 'Zaskia Gotik',
            'Ade Rai', 'Bambang Pamungkas', 'Chelsea Islan', 'Dewi Persik', 'Eross Chandra',
            'Fitri Tropica', 'Gading Marten', 'Hesti Purwadinata', 'Indira Soediro', 'Jihan Fahira',
            'Kartika Putri', 'Luna Maya', 'Maudy Ayunda', 'Narji Cagur', 'Opick',
            'Pepeng Naik Delman', 'Queen K', 'Raffi Ahmad', 'Sherina Munaf', 'Tulus'
        ];

        // Daftar domain email
        $emailDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'mail.com', 'protonmail.com'];

        // Ambil semua barang yang ada untuk dijadikan favorit
        $barangs = Barang::all();

        // Buat 60 pelanggan random
        foreach ($namaPelanggans as $index => $nama) {
            // Generate email unik
            $username = strtolower(str_replace(' ', '', $nama)) . rand(100, 999);
            $domain = $emailDomains[array_rand($emailDomains)];
            $email = $username . '@' . $domain;

            // Pastikan email unik
            while (User::where('email', $email)->exists()) {
                $username = strtolower(str_replace(' ', '', $nama)) . rand(1000, 9999);
                $email = $username . '@' . $domain;
            }

            // Buat user dengan tanggal random dalam 12 bulan terakhir
            $randomDays = rand(0, 365);
            $createdAt = Carbon::now()->subDays($randomDays);

            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('123'), // Password default untuk semua
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Tambahkan random favorit produk (0-5 produk per user)
            if ($barangs->count() > 0) {
                $jumlahFavorit = rand(0, min(5, $barangs->count()));
                if ($jumlahFavorit > 0) {
                    $randomBarangs = $barangs->random($jumlahFavorit);
                    foreach ($randomBarangs as $barang) {
                        $user->favoritBarangs()->attach($barang->id, [
                            'created_at' => Carbon::now()->subDays(rand(0, 30)),
                            'updated_at' => Carbon::now()->subDays(rand(0, 30)),
                        ]);
                    }
                }
            }
        }

        $this->command->info('Berhasil membuat ' . count($namaPelanggans) . ' pelanggan dummy!');
    }
}
