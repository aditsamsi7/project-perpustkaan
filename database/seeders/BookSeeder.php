<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            // NOVEL
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'isbn' => '9789793062792',
                'stok' => 5,
                'kategori' => 'Novel',
            ],
            [
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2014,
                'isbn' => '9786020332956',
                'stok' => 4,
                'kategori' => 'Novel',
            ],
            [
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2009,
                'isbn' => '9789792248616',
                'stok' => 3,
                'kategori' => 'Novel',
            ],
            [
                'judul' => 'Hujan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2016,
                'isbn' => '9786020324784',
                'stok' => 6,
                'kategori' => 'Novel',
            ],

            // KOMIK
            [
                'judul' => 'One Piece Volume 1',
                'penulis' => 'Eiichiro Oda',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2002,
                'isbn' => '9789792033588',
                'stok' => 5,
                'kategori' => 'Komik',
            ],
            [
                'judul' => 'Naruto Volume 1',
                'penulis' => 'Masashi Kishimoto',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2000,
                'isbn' => '9789792033410',
                'stok' => 4,
                'kategori' => 'Komik',
            ],
            [
                'judul' => 'Detektif Conan Volume 1',
                'penulis' => 'Gosho Aoyama',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 1997,
                'isbn' => '9789792030105',
                'stok' => 3,
                'kategori' => 'Komik',
            ],
            [
                'judul' => 'Doraemon Volume 1',
                'penulis' => 'Fujiko F. Fujio',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 1991,
                'isbn' => '9789794030012',
                'stok' => 7,
                'kategori' => 'Komik',
            ],

            // SAINS
            [
                'judul' => 'Fisika Dasar',
                'penulis' => 'Halliday, Resnick, Walker',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2014,
                'isbn' => '9786022981238',
                'stok' => 4,
                'kategori' => 'Sains',
            ],
            [
                'judul' => 'Biologi',
                'penulis' => 'Neil A. Campbell',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2012,
                'isbn' => '9789790758835',
                'stok' => 3,
                'kategori' => 'Sains',
            ],
            [
                'judul' => 'Kimia Dasar',
                'penulis' => 'Raymond Chang',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2010,
                'isbn' => '9789790758903',
                'stok' => 5,
                'kategori' => 'Sains',
            ],
            [
                'judul' => 'Matematika Diskrit',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2010,
                'isbn' => '9786028758576',
                'stok' => 4,
                'kategori' => 'Sains',
            ],

            // TEKNOLOGI
            [
                'judul' => 'Clean Code',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'isbn' => '9780132350884',
                'stok' => 5,
                'kategori' => 'Teknologi',
            ],
            [
                'judul' => 'The Pragmatic Programmer',
                'penulis' => 'David Thomas dan Andrew Hunt',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 2019,
                'isbn' => '9780135957059',
                'stok' => 3,
                'kategori' => 'Teknologi',
            ],
            [
                'judul' => 'Learning PHP, MySQL & JavaScript',
                'penulis' => 'Robin Nixon',
                'penerbit' => 'O’Reilly Media',
                'tahun_terbit' => 2021,
                'isbn' => '9781492093824',
                'stok' => 4,
                'kategori' => 'Teknologi',
            ],
            [
                'judul' => 'Database System Concepts',
                'penulis' => 'Abraham Silberschatz',
                'penerbit' => 'McGraw-Hill',
                'tahun_terbit' => 2019,
                'isbn' => '9780078022159',
                'stok' => 3,
                'kategori' => 'Teknologi',
            ],

            // SEJARAH
            [
                'judul' => 'Sejarah Indonesia Modern',
                'penulis' => 'M.C. Ricklefs',
                'penerbit' => 'Gadjah Mada University Press',
                'tahun_terbit' => 2005,
                'isbn' => '9789794206998',
                'stok' => 4,
                'kategori' => 'Sejarah',
            ],
            [
                'judul' => 'Indonesia dalam Arus Sejarah',
                'penulis' => 'Taufik Abdullah',
                'penerbit' => 'Ichtiar Baru van Hoeve',
                'tahun_terbit' => 2012,
                'isbn' => '9789794040005',
                'stok' => 3,
                'kategori' => 'Sejarah',
            ],
            [
                'judul' => 'Sejarah Dunia yang Disembunyikan',
                'penulis' => 'Jonathan Black',
                'penerbit' => 'Alvabet',
                'tahun_terbit' => 2015,
                'isbn' => '9786029193500',
                'stok' => 2,
                'kategori' => 'Sejarah',
            ],
            [
                'judul' => 'Perang Jawa',
                'penulis' => 'Peter Carey',
                'penerbit' => 'Komunitas Bambu',
                'tahun_terbit' => 2012,
                'isbn' => '9789793731584',
                'stok' => 3,
                'kategori' => 'Sejarah',
            ],
        ];

        foreach ($books as $book) {
            $category = Category::where(
                'nama_kategori',
                $book['kategori']
            )->first();

            if (!$category) {
                continue;
            }

            Book::updateOrCreate(
                ['isbn' => $book['isbn']],
                [
                    'judul' => $book['judul'],
                    'penulis' => $book['penulis'],
                    'penerbit' => $book['penerbit'],
                    'tahun_terbit' => $book['tahun_terbit'],
                    'stok' => $book['stok'],
                    'category_id' => $category->id,
                ]
            );
        }
    }
}
