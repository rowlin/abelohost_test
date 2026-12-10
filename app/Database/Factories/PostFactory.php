<?php

declare(strict_types=1);

namespace Database\Factories;

final class PostFactory
{
    private const SUBJECTS = [
        'Docker',
        'MVC на практике',
        'Composer autoload',
        'REST API',
        'Чистая архитектура',
        'MySQL',
        'Smarty',
        'Кэширование',
        'Nginx',
        'Рефакторинг',
        'Тестирование',
        'Паттерны проектирования',
        'Работа с формами',
        'Безопасность веб-приложений',
        'Производительность PHP',
        'Git',
        'CI/CD',
        'Логирование',
        'Фоновые задачи',
        'Работа с изображениями',
    ];

    private const ASPECTS = [
        'для небольших проектов',
        'без лишних зависимостей',
        'на понятных примерах',
        'типичные ошибки',
        'пошаговая инструкция',
        'что изменилось в PHP 8',
        'в продакшене',
        'для начинающих',
        'разбор под капотом',
        'чек-лист перед релизом',
    ];

    private const DESCRIPTIONS = [
        'Как разобраться в теме и применить знания на практике.',
        'Практические советы, примеры и типичные ошибки.',
        'Короткий разбор с примерами кода и выводами.',
        'Что стоит знать перед тем, как браться за задачу.',
        'Подходы, компромиссы и опыт реальных проектов.',
        'Пошаговый разбор от постановки задачи до результата.',
    ];

    private const PARAGRAPHS = [
        'Начните с простого решения и усложняйте его только тогда, когда появляется реальная потребность. Так проще понять, где именно возникает сложность.',
        'Практика важнее теории: небольшой работающий пример даёт больше, чем несколько страниц документации. Сохраните его как основу для следующих задач.',
        'Разделяйте ответственность: каждый слой должен заниматься своим делом. Это упрощает тестирование и позволяет менять части системы независимо.',
        'Обращайте внимание на краевые случаи: пустые данные, ошибки сети и неожиданные значения часто ломают код, который хорошо работал на демо-данных.',
        'Измеряйте перед оптимизацией. Профилировщик покажет реальное узкое место, а не то, что кажется медленным на первый взгляд.',
        'Документируйте неочевидные решения в коде одной строкой. Комментарий должен объяснять «почему», а не пересказывать «что».',
        'Автоматизируйте повторяющиеся действия: миграции, сиды и проверки экономят время и уменьшают количество ошибок.',
        'Не бойтесь удалять код. Чем меньше сущностей и абстракций, тем легче поддерживать проект.',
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
