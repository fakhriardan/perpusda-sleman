<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cerita = Genre::create([
            'name' => 'Cerita',
        ]);

        $novel = Genre::updateOrCreate([
            'name' => 'Novel',
            ]);

        /** @var array<int, array{judul: string, harga: int, deskripsi: string}> $books */
        $ceritaBukus = [

            ['judul' => 'Sang Alkemis', 'harga' => 69000, 'deskripsi' => 'Santiago, seorang penggembala dari Andalusia, mengikuti mimpinya mencari harta karun di Mesir.'],
            ['judul' => 'Harry Potter dan Batu Bertuah', 'harga' => 150000, 'deskripsi' => 'Harry mengetahui bahwa dirinya penyihir dan memulai pendidikan di Hogwarts, tempat ia menemukan rahasia tentang Batu Bertuah.'],
            ['judul' => 'The Hobbit', 'harga' => 135000, 'deskripsi' => 'Bilbo Baggins bergabung dengan Thorin dan para kurcaci dalam perjalanan untuk merebut kembali Erebor dari naga Smaug.'],
            ['judul' => 'Pride and Prejudice', 'harga' => 89000, 'deskripsi' => 'Elizabeth Bennet dan Mr. Darcy menghadapi prasangka, harga diri, serta tuntutan sosial dalam kisah karya Jane Austen.'],
            ['judul' => 'To Kill a Mockingbird', 'harga' => 129000, 'deskripsi' => 'Scout Finch menyaksikan ayahnya membela Tom Robinson dalam perkara rasial di kota kecil Alabama pada era Depresi.'],
            ['judul' => '1984', 'harga' => 75000, 'deskripsi' => 'Winston Smith hidup di bawah pengawasan Partai totaliter dan mulai mempertanyakan kebenaran yang ditetapkan negara.'],
            ['judul' => 'Animal Farm', 'harga' => 69000, 'deskripsi' => 'Hewan-hewan menggulingkan pemilik peternakan, tetapi kepemimpinan babi kemudian menciptakan penindasan baru.'],
            ['judul' => 'The Great Gatsby', 'harga' => 69000, 'deskripsi' => 'Nick Carraway menyaksikan Jay Gatsby mengejar kembali Daisy di tengah kekayaan dan kehidupan sosial Amerika tahun 1920-an.'],
            ['judul' => 'The Kite Runner', 'harga' => 119000, 'deskripsi' => 'Persahabatan dan pengkhianatan Amir terhadap Hassan di Afghanistan membentuk pencarian penebusan bertahun-tahun kemudian.'],
            ['judul' => 'A Thousand Splendid Suns', 'harga' => 139000, 'deskripsi' => 'Kehidupan Mariam dan Laila bertaut di tengah pergolakan politik dan perang yang berlangsung selama beberapa dekade di Afghanistan.'],
            ['judul' => 'The Book Thief', 'harga' => 149000, 'deskripsi' => 'Liesel mencuri dan membaca buku di Jerman Nazi, sementara keluarga asuhnya menyembunyikan seorang pria Yahudi.'],

        ];

        $novelBukus = [
            ['judul' => 'Bumi Manusia', 'harga' => 85000, 'deskripsi' => 'Buku pertama dari Tetralogi Buru karya Pramoedya Ananta Toer yang pertama kali diterbitkan oleh Hasta Mitra pada tahun 1980. Buku ini ditulis Pramoedya Ananta Toer ketika masih mendekam di Pulau Buru.'],
            ['judul' => 'Laut Bercerita', 'harga' => 95000, 'deskripsi' => 'Laut Bercerita adalah novel karya Leila S. Chudori yang diterbitkan oleh Kepustakaan Populer Gramedia Jakarta pada tahun 2017. Novel ini berkisah tentang persahabatan, cinta, keluarga, dan kehilangan para tokoh-tokohnya.'],
        ];

        foreach ($ceritaBukus as $buku) {
            $cerita->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }

                foreach ($novelBukus as $buku) {
            $novel->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }

    }
}
