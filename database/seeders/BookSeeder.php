<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Dế Mèn Phiêu Lưu Ký',
                'author' => 'Tô Hoài',
                'year' => 1941,
                'description' => 'Tác phẩm thiếu nhi kinh điển về hành trình khám phá và trưởng thành của Dế Mèn.',
            ],
            [
                'title' => 'Tuổi Trẻ Đáng Giá Bao Nhiêu',
                'author' => 'Rosie Nguyễn',
                'year' => 2016,
                'description' => 'Cuốn sách truyền cảm hứng về việc định hướng cuộc đời cho giới trẻ Việt Nam.',
            ],
            [
                'title' => 'Harry Potter và Hòn Đá Phù Thủy',
                'author' => 'J.K. Rowling',
                'year' => 1997,
                'description' => 'Phần đầu tiên trong series nổi tiếng Harry Potter, mở đầu hành trình tại Hogwarts.',
            ],
            [
                'title' => 'Đắc Nhân Tâm',
                'author' => 'Dale Carnegie',
                'year' => 1936,
                'description' => 'Sách kỹ năng giao tiếp và thuyết phục kinh điển mọi thời đại.',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
