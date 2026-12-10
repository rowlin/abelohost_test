<?php

declare(strict_types=1);

namespace Database\Factories;

final class CategoryFactory
{
    private const TITLES = [
        'Technology',
        'Travel',
        'Cooking',
        'Science',
        'Design',
        'Books',
        'Sports',
        'Music',
        'Photography',
        'Health',
    ];

    private const DESCRIPTIONS = [
        'Articles and notes about %s: practice, tools and experience.',
        'A selection of materials on "%s": tips, breakdowns and examples.',
        'Everything about %s: guides, ideas and inspiration.',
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
