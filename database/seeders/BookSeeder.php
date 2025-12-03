<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            // Sastra Indonesia
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => 2005, 'stock' => 10],
            ['title' => 'Sang Pemimpi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => 2006, 'stock' => 8],
            ['title' => 'Edensor', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => 2007, 'stock' => 7],
            ['title' => 'Maryamah Karpov', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => 2008, 'stock' => 6],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1980, 'stock' => 15],
            ['title' => 'Anak Semua Bangsa', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1980, 'stock' => 12],
            ['title' => 'Jejak Langkah', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1985, 'stock' => 10],
            ['title' => 'Rumah Kaca', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => 1988, 'stock' => 9],
            ['title' => 'Ronggeng Dukuh Paruk', 'author' => 'Ahmad Tohari', 'publisher' => 'Gramedia', 'year' => 1982, 'stock' => 11],
            ['title' => 'Lintang Kemukus Dini Hari', 'author' => 'Ahmad Tohari', 'publisher' => 'Gramedia', 'year' => 1985, 'stock' => 8],

            // Novel Populer Indonesia
            ['title' => 'Negeri 5 Menara', 'author' => 'Ahmad Fuadi', 'publisher' => 'Gramedia', 'year' => 2009, 'stock' => 20],
            ['title' => 'Ranah 3 Warna', 'author' => 'Ahmad Fuadi', 'publisher' => 'Gramedia', 'year' => 2011, 'stock' => 18],
            ['title' => 'Rantau 1 Muara', 'author' => 'Ahmad Fuadi', 'publisher' => 'Gramedia', 'year' => 2013, 'stock' => 15],
            ['title' => 'Perahu Kertas', 'author' => 'Dee Lestari', 'publisher' => 'Bentang Pustaka', 'year' => 2009, 'stock' => 14],
            ['title' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'author' => 'Dee Lestari', 'publisher' => 'Truedee', 'year' => 2001, 'stock' => 12],
            ['title' => 'Rectoverso', 'author' => 'Dee Lestari', 'publisher' => 'Truedee', 'year' => 2008, 'stock' => 10],
            ['title' => 'Cantik Itu Luka', 'author' => 'Eka Kurniawan', 'publisher' => 'Gramedia', 'year' => 2002, 'stock' => 13],
            ['title' => 'Lelaki Harimau', 'author' => 'Eka Kurniawan', 'publisher' => 'Gramedia', 'year' => 2004, 'stock' => 11],
            ['title' => 'Pulang', 'author' => 'Leila S. Chudori', 'publisher' => 'Kepustakaan Populer Gramedia', 'year' => 2012, 'stock' => 9],
            ['title' => 'Hujan', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2016, 'stock' => 16],

            // Serial Bumi - Tere Liye
            ['title' => 'Bumi', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 22],
            ['title' => 'Bulan', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2015, 'stock' => 20],
            ['title' => 'Matahari', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2016, 'stock' => 19],
            ['title' => 'Bintang', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2017, 'stock' => 18],
            ['title' => 'Ceros dan Batozar', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2018, 'stock' => 17],
            ['title' => 'Komet', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2018, 'stock' => 16],
            ['title' => 'Komet Minor', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2019, 'stock' => 15],
            ['title' => 'Selena', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2020, 'stock' => 14],

            // Novel Romance
            ['title' => 'Dilan: Dia adalah Dilanku Tahun 1990', 'author' => 'Pidi Baiq', 'publisher' => 'Pastel Books', 'year' => 2014, 'stock' => 25],
            ['title' => 'Dilan: Dia adalah Dilanku Tahun 1991', 'author' => 'Pidi Baiq', 'publisher' => 'Pastel Books', 'year' => 2015, 'stock' => 23],
            ['title' => 'Milea: Suara dari Dilan', 'author' => 'Pidi Baiq', 'publisher' => 'Pastel Books', 'year' => 2016, 'stock' => 21],
            ['title' => 'Critical Eleven', 'author' => 'Ika Natassa', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2015, 'stock' => 12],
            ['title' => 'Divortiare', 'author' => 'Ika Natassa', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2008, 'stock' => 8],
            ['title' => 'Susah Sinyal', 'author' => 'Ika Natassa', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 10],

            // Self Improvement & Motivasi
            ['title' => 'Filosofi Teras', 'author' => 'Henry Manampiring', 'publisher' => 'Penerbit Buku Kompas', 'year' => 2018, 'stock' => 30],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2019, 'stock' => 28],
            ['title' => 'Berani Tidak Disukai', 'author' => 'Ichiro Kishimi & Fumitake Koga', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2019, 'stock' => 26],
            ['title' => 'Sebuah Seni untuk Bersikap Bodo Amat', 'author' => 'Mark Manson', 'publisher' => 'Gramedia Widiasarana', 'year' => 2018, 'stock' => 24],
            ['title' => 'Habits', 'author' => 'Tere Liye', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2020, 'stock' => 15],
            ['title' => 'Man Search for Meaning', 'author' => 'Viktor E. Frankl', 'publisher' => 'Noura Books', 'year' => 2017, 'stock' => 18],

            // Bisnis & Ekonomi
            ['title' => 'Rich Dad Poor Dad', 'author' => 'Robert T. Kiyosaki', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2011, 'stock' => 22],
            ['title' => 'The Richest Man in Babylon', 'author' => 'George S. Clason', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2015, 'stock' => 16],
            ['title' => 'Think and Grow Rich', 'author' => 'Napoleon Hill', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 14],
            ['title' => 'Cashflow Quadrant', 'author' => 'Robert T. Kiyosaki', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2012, 'stock' => 12],
            ['title' => 'The 4-Hour Workweek', 'author' => 'Timothy Ferriss', 'publisher' => 'Elex Media Komputindo', 'year' => 2016, 'stock' => 10],

            // Teknologi & Programming
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'publisher' => 'Pearson', 'year' => 2008, 'stock' => 15],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt & David Thomas', 'publisher' => 'Addison-Wesley', 'year' => 1999, 'stock' => 12],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'publisher' => 'Addison-Wesley', 'year' => 1994, 'stock' => 10],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'publisher' => 'MIT Press', 'year' => 2009, 'stock' => 8],
            ['title' => 'JavaScript: The Good Parts', 'author' => 'Douglas Crockford', 'publisher' => "O'Reilly Media", 'year' => 2008, 'stock' => 11],

            // Fiksi Internasional
            ['title' => 'Harry Potter and the Philosopher Stone', 'author' => 'J.K. Rowling', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2000, 'stock' => 20],
            ['title' => 'Harry Potter and the Chamber of Secrets', 'author' => 'J.K. Rowling', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2000, 'stock' => 18],
            ['title' => 'Harry Potter and the Prisoner of Azkaban', 'author' => 'J.K. Rowling', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2001, 'stock' => 17],
            ['title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2012, 'stock' => 14],
            ['title' => 'The Lord of the Rings', 'author' => 'J.R.R. Tolkien', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 16],
            ['title' => '1984', 'author' => 'George Orwell', 'publisher' => 'Bentang Pustaka', 'year' => 2015, 'stock' => 13],
            ['title' => 'Animal Farm', 'author' => 'George Orwell', 'publisher' => 'Bentang Pustaka', 'year' => 2014, 'stock' => 12],
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 10],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2015, 'stock' => 11],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2012, 'stock' => 9],

            // Thriller & Mystery
            ['title' => 'The Da Vinci Code', 'author' => 'Dan Brown', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2006, 'stock' => 15],
            ['title' => 'Angels and Demons', 'author' => 'Dan Brown', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2005, 'stock' => 13],
            ['title' => 'The Lost Symbol', 'author' => 'Dan Brown', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2010, 'stock' => 12],
            ['title' => 'Inferno', 'author' => 'Dan Brown', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 11],
            ['title' => 'Origin', 'author' => 'Dan Brown', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2017, 'stock' => 10],
            ['title' => 'The Girl with the Dragon Tattoo', 'author' => 'Stieg Larsson', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2011, 'stock' => 9],
            ['title' => 'Gone Girl', 'author' => 'Gillian Flynn', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 8],
            ['title' => 'The Silent Patient', 'author' => 'Alex Michaelides', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2020, 'stock' => 12],

            // Sains & Sejarah
            ['title' => 'Sapiens: A Brief History of Humankind', 'author' => 'Yuval Noah Harari', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2017, 'stock' => 20],
            ['title' => 'Homo Deus', 'author' => 'Yuval Noah Harari', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2018, 'stock' => 18],
            ['title' => '21 Lessons for the 21st Century', 'author' => 'Yuval Noah Harari', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2019, 'stock' => 16],
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2011, 'stock' => 14],
            ['title' => 'The Theory of Everything', 'author' => 'Stephen Hawking', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2015, 'stock' => 12],
            ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 10],
            ['title' => 'Educated', 'author' => 'Tara Westover', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2019, 'stock' => 15],

            // Biografi & Memoir
            ['title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'publisher' => 'Bentang Pustaka', 'year' => 2015, 'stock' => 13],
            ['title' => 'Elon Musk', 'author' => 'Ashlee Vance', 'publisher' => 'Bentang Pustaka', 'year' => 2017, 'stock' => 12],
            ['title' => 'Long Walk to Freedom', 'author' => 'Nelson Mandela', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 10],
            ['title' => 'The Diary of a Young Girl', 'author' => 'Anne Frank', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2012, 'stock' => 11],
            ['title' => 'Becoming', 'author' => 'Michelle Obama', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2020, 'stock' => 14],

            // Agama & Spiritualitas
            ['title' => 'The Power of Now', 'author' => 'Eckhart Tolle', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2016, 'stock' => 12],
            ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 18],
            ['title' => 'The Prophet', 'author' => 'Kahlil Gibran', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 10],
            ['title' => 'Siddhartha', 'author' => 'Hermann Hesse', 'publisher' => 'Bentang Pustaka', 'year' => 2015, 'stock' => 9],
            ['title' => 'The Art of Happiness', 'author' => 'Dalai Lama', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2016, 'stock' => 11],

            // Anak-anak & Remaja
            ['title' => 'Kumpulan Dongeng Nusantara', 'author' => 'Various', 'publisher' => 'Erlangga', 'year' => 2015, 'stock' => 20],
            ['title' => 'Si Kancil', 'author' => 'Djohan Yos', 'publisher' => 'Erlangga', 'year' => 2010, 'stock' => 15],
            ['title' => 'Timun Mas', 'author' => 'Various', 'publisher' => 'Erlangga', 'year' => 2012, 'stock' => 12],
            ['title' => 'The Little Prince', 'author' => 'Antoine de Saint-Exupéry', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 16],
            ['title' => 'Charlotte Web', 'author' => 'E.B. White', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2013, 'stock' => 14],
            ['title' => 'Wonder', 'author' => 'R.J. Palacio', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2017, 'stock' => 13],
            ['title' => 'The Fault in Our Stars', 'author' => 'John Green', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2014, 'stock' => 15],
            ['title' => 'Percy Jackson and the Lightning Thief', 'author' => 'Rick Riordan', 'publisher' => 'Gramedia Pustaka Utama', 'year' => 2010, 'stock' => 12],

            // Komik & Manga
            ['title' => 'Naruto Vol. 1', 'author' => 'Masashi Kishimoto', 'publisher' => 'Elex Media Komputindo', 'year' => 2008, 'stock' => 25],
            ['title' => 'One Piece Vol. 1', 'author' => 'Eiichiro Oda', 'publisher' => 'Elex Media Komputindo', 'year' => 2007, 'stock' => 30],
            ['title' => 'Attack on Titan Vol. 1', 'author' => 'Hajime Isayama', 'publisher' => 'Elex Media Komputindo', 'year' => 2013, 'stock' => 22],
            ['title' => 'Detective Conan Vol. 1', 'author' => 'Gosho Aoyama', 'publisher' => 'Elex Media Komputindo', 'year' => 2006, 'stock' => 18],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
