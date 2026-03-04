<?php

use yii\db\Migration;

class m260303_144352_data extends Migration
{
    public function safeUp()
    {
        $time = time();

        $this->batchInsert('author', ['full_name'], [
            ['full_name' => 'Джордж Оруэлл'],
            ['full_name' => 'Джейн Остин'],
            ['full_name' => 'Марк Твен'],
            ['full_name' => 'Фёдор Достоевский'],
            ['full_name' => 'Лев Толстой'],
            ['full_name' => 'Эрнест Хемингуэй'],
            ['full_name' => 'Джек Лондон'],
            ['full_name' => 'Агата Кристи'],
            ['full_name' => 'Стивен Кинг'],
            ['full_name' => 'Джоан Роулинг'],
            ['full_name' => 'Рэй Брэдбери'],
            ['full_name' => 'Артур Конан Дойл'],
            ['full_name' => 'Оскар Уайльд'],
            ['full_name' => 'Эдгар Аллан По'],
            ['full_name' => 'Виктор Гюго'],
        ]);

        $this->batchInsert(
            'book',
            ['title', 'image', 'year', 'description', 'isbn', 'created_at', 'updated_at'],
            [
                ['1984', 'images/default-book.png', 1949, 'Антиутопический роман о тоталитарном обществе и контроле сознания.', 'ISBN0001', $time, $time],
                ['Скотный двор', 'images/default-book.png', 1945, 'Сатирическая повесть о власти и политике.', 'ISBN0002', $time, $time],
                ['Гордость и предубеждение', 'images/default-book.png', 1813, 'Роман о любви и социальных предрассудках.', 'ISBN0003', $time, $time],
                ['Приключения Гекльберри Финна', 'images/default-book.png', 1884, 'Приключенческий роман о путешествии по Миссисипи.', 'ISBN0004', $time, $time],
                ['Преступление и наказание', 'images/default-book.png', 1866, 'Психологический роман о нравственных терзаниях Раскольникова.', 'ISBN0005', $time, $time],
                ['Война и мир', 'images/default-book.png', 1869, 'Исторический роман-эпопея о судьбах людей в эпоху наполеоновских войн.', 'ISBN0006', $time, $time],
                ['Старик и море', 'images/default-book.png', 1952, 'Повесть о борьбе человека с природой.', 'ISBN0007', $time, $time],
                ['Белый клык', 'images/default-book.png', 1906, 'Приключенческий роман о жизни дикого волка.', 'ISBN0008', $time, $time],
                ['Убийство в Восточном экспрессе', 'images/default-book.png', 1934, 'Детективный роман о расследовании убийства в поезде.', 'ISBN0009', $time, $time],
                ['Сияние', 'images/default-book.png', 1977, 'Роман ужасов о зловещем отеле и сверхъестественных силах.', 'ISBN0010', $time, $time],
                ['Гарри Поттер и философский камень', 'images/default-book.png', 1997, 'Фэнтези-роман о юном волшебнике.', 'ISBN0011', $time, $time],
                ['451 градус по Фаренгейту', 'images/default-book.png', 1953, 'Антиутопический роман о мире, где запрещены книги.', 'ISBN0012', $time, $time],
                ['Портрет Дориана Грея', 'images/default-book.png', 1890, 'Философский роман о красоте и нравственном падении.', 'ISBN0013', $time, $time],
                ['Ворон', 'images/default-book.png', 1845, 'Знаменитая поэма о скорби и мистике.', 'ISBN0014', $time, $time],
                ['Отверженные', 'images/default-book.png', 1862, 'Исторический роман о судьбах людей во Франции XIX века.', 'ISBN0015', $time, $time],
            ]
        );

        $this->batchInsert(
            'book_author',
            ['book_id', 'author_id'],
            [
                [1, 1],
                [2, 1],
                [3, 2],
                [4, 3],
                [5, 4],
                [6, 5],
                [7, 6],
                [8, 7],
                [9, 8],
                [10, 9],
                [11, 10],
                [12, 11],
                [13, 13],
                [14, 14],
                [15, 15],
                [6, 4],
                [10, 8],
                [12, 1],
            ]
        );
    }

    public function safeDown()
    {
        $this->delete('book_author');
        $this->delete('book');
        $this->delete('author');
    }
}