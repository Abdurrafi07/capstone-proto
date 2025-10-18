<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use Faker\Factory as Faker;

class DataPendudukSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // ====== Generate 20 Kartu Keluarga ======
        for ($i = 1; $i <= 20; $i++) {
            $no_kk = '3276' . $faker->unique()->numerify('0123#######');
            $kepalaNama = $faker->name('male');

            // Buat data KK
            $kk = KartuKeluarga::create([
                'no_kk' => $no_kk,
                'kepala_keluarga' => $kepalaNama,
                'alamat' => $faker->streetAddress(),
                'rt' => str_pad($faker->numberBetween(1, 10), 2, '0', STR_PAD_LEFT),
                'rw' => str_pad($faker->numberBetween(1, 10), 2, '0', STR_PAD_LEFT),
                'kelurahan' => $faker->randomElement(['Sukamaju', 'Cibeureum', 'Citamiang', 'Benteng']),
                'kecamatan' => $faker->randomElement(['Cikole', 'Warudoyong', 'Baros']),
                'kota' => 'Sukabumi',
                'provinsi' => 'Jawa Barat',
                'kode_pos' => $faker->numerify('43###'),
            ]);

            // Kepala keluarga
            Penduduk::create([
                'nik' => '3276' . $faker->unique()->numerify('0102#######'),
                'no_kk' => $no_kk,
                'nama' => $kepalaNama,
                'tempat_lahir' => $faker->randomElement(['Sukabumi', 'Bandung', 'Jakarta', 'Bogor']),
                'tanggal_lahir' => $faker->dateTimeBetween('-55 years', '-35 years')->format('Y-m-d'),
                'jenis_kelamin' => 'Laki-laki',
                'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha']),
                'status_perkawinan' => 'Kawin',
                'pendidikan' => $faker->randomElement(['SMA/SMK', 'Diploma', 'Sarjana']),
                'pekerjaan' => $faker->randomElement(['PNS', 'Wiraswasta', 'Petani']),
                'hubungan_dalam_keluarga' => 'Kepala Keluarga',
                'nama_ayah' => $faker->name('male'),
                'nama_ibu' => $faker->name('female'),
                'golongan_darah' => $faker->randomElement(['A', 'B', 'AB', 'O']),
                'kewarganegaraan' => 'WNI',
            ]);

            // ====== Tambah anggota keluarga (2–5 orang per KK) ======
            $anggotaCount = rand(2, 5);

            for ($j = 1; $j <= $anggotaCount; $j++) {
                $gender = $faker->randomElement(['Laki-laki', 'Perempuan']);
                $isMale = $gender === 'Laki-laki';

                // Hubungan sesuai format Dukcapil
                $hubungan = $faker->randomElement([
                    'Istri', 'Anak', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain'
                ]);

                Penduduk::create([
                    'nik' => '3276' . $faker->unique()->numerify('0102#######'),
                    'no_kk' => $no_kk,
                    'nama' => $faker->name($isMale ? 'male' : 'female'),
                    'tempat_lahir' => $faker->randomElement(['Sukabumi', 'Bandung', 'Jakarta', 'Bogor']),
                    'tanggal_lahir' => $faker->dateTimeBetween('-50 years', '-1 years')->format('Y-m-d'),
                    'jenis_kelamin' => $gender,
                    'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha']),
                    'status_perkawinan' => $faker->randomElement(['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati']),
                    'pendidikan' => $faker->randomElement([
                        'Tidak/Belum Sekolah', 'SD', 'SMP', 'SMA/SMK', 'Diploma', 'Sarjana', 'Pascasarjana'
                    ]),
                    'pekerjaan' => $faker->randomElement([
                        'Pelajar', 'Mahasiswa', 'PNS', 'Wiraswasta', 'Ibu Rumah Tangga', 'Petani'
                    ]),
                    'hubungan_dalam_keluarga' => $hubungan,
                    'nama_ayah' => $faker->name('male'),
                    'nama_ibu' => $faker->name('female'),
                    'golongan_darah' => $faker->randomElement(['A', 'B', 'AB', 'O']),
                    'kewarganegaraan' => 'WNI',
                ]);
            }
        }

        echo "✅ Seeder berhasil! 20 KK lengkap dengan anggota keluarga sesuai format Dukcapil.\n";
    }
}
