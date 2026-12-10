<?php

declare(strict_types=1);

namespace Database\Factories;

final class CategoryFactory
{
    private const TITLES = [
        'Технологии',
        'Путешествия',
        'Кулинария',
        'Наука',
        'Дизайн',
        'Книги',
        'Спорт',
        'Музыка',
        'Фотография',
        'Здоровье',
    ];

    private const DESCRIPTIONS = [
        'Статьи и заметки о %s: практика, инструменты и опыт.',
        'Подборка материалов по теме «%s»: советы, разборы и примеры.',
        'Всё о %s: руководства, идеи и вдохновение.',
    ];

    /**
     * @return array{title: string, description: string}
     */
    public function make(int $index): array
    {
        $title = self::TITLES[($index - 1) % count(self::TITLES)];
        if ($index > count(self::TITLES)) {
            $title .= ' #' . $index;
        }

        return [
            'title' => $title,
            'description' => sprintf(
                self::DESCRIPTIONS[$index % count(self::DESCRIPTIONS)],
                $title
            ),
        ];
    }
}
