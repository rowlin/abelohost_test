<?php

declare(strict_types=1);

namespace Database\Factories;

final class PostFactory
{
    private const SUBJECTS = [
        'Docker',
        'MVC in practice',
        'Composer autoload',
        'REST API',
        'Clean architecture',
        'MySQL',
        'Smarty',
        'Caching',
        'Nginx',
        'Refactoring',
        'Testing',
        'Design patterns',
        'Forms',
        'Web security',
        'PHP performance',
        'Git',
        'CI/CD',
        'Logging',
        'Background jobs',
        'Image processing',
    ];

    private const ASPECTS = [
        'for small projects',
        'without extra dependencies',
        'with clear examples',
        'common mistakes',
        'step-by-step guide',
        'what changed in PHP 8',
        'in production',
        'for beginners',
        'under the hood',
        'pre-release checklist',
    ];

    private const DESCRIPTIONS = [
        'How to understand the topic and apply it in practice.',
        'Practical tips, examples and common mistakes.',
        'A short breakdown with code samples and conclusions.',
        'What to know before starting the task.',
        'Approaches, trade-offs and real project experience.',
        'A step-by-step walkthrough from task to result.',
    ];

    private const PARAGRAPHS = [
        'Start with a simple solution and add complexity only when there is a real need. This makes it easier to see where the difficulty actually comes from.',
        'Practice matters more than theory: a small working example teaches more than several pages of documentation. Keep it as a foundation for the next tasks.',
        'Separate responsibilities: each layer should do its own job. This makes testing easier and lets you change parts of the system independently.',
        'Pay attention to edge cases: empty data, network errors and unexpected values often break code that worked well on demo data.',
        'Measure before optimizing. A profiler will show the real bottleneck, not what looks slow at first glance.',
        'Document non-obvious decisions in the code with a single line. A comment should explain "why", not retell "what".',
        'Automate repetitive actions: migrations, seeds and checks save time and reduce the number of errors.',
        'Do not be afraid to delete code. The fewer entities and abstractions, the easier the project is to maintain.',
    ];

    /** @var array<string, true> */
    private array $usedTitles = [];

    private const MIN_PARAGRAPHS = 3;

    private const MAX_PARAGRAPHS = 12;

    /**
     * @return array{title: string, description: string, content: string, image: string, views: int, created_at: string}
     */
    public function make(int $index): array
    {
        $subject = self::SUBJECTS[($index - 1) % count(self::SUBJECTS)];
        $aspect = self::ASPECTS[intdiv($index - 1, count(self::SUBJECTS)) % count(self::ASPECTS)];

        $title = $subject . ': ' . $aspect;
        if (isset($this->usedTitles[$title])) {
            $title .= ' #' . $index;
        }
        $this->usedTitles[$title] = true;

        return [
            'title' => $title,
            'description' => self::DESCRIPTIONS[$index % count(self::DESCRIPTIONS)],
            'content' => $this->randomContent(),
            'image' => 'https://picsum.photos/seed/abelohost-' . $index . '/640/400',
            'views' => random_int(0, 500),
            'created_at' => date('Y-m-d H:i:s', time() - random_int(0, 180 * 86400)),
        ];
    }

    private function randomContent(): string
    {
        $paragraphs = [];
        $paragraphCount = random_int(self::MIN_PARAGRAPHS, self::MAX_PARAGRAPHS);

        for ($p = 0; $p < $paragraphCount; $p++) {
            $sentences = [];
            $sentenceCount = random_int(2, 5);

            for ($s = 0; $s < $sentenceCount; $s++) {
                $sentences[] = self::PARAGRAPHS[array_rand(self::PARAGRAPHS)];
            }

            $paragraphs[] = implode(' ', $sentences);
        }

        return implode("\n\n", $paragraphs);
    }
}
