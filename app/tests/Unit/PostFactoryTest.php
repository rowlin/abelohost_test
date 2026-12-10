<?php

declare(strict_types=1);

namespace Tests\Unit;

use Database\Factories\PostFactory;
use PHPUnit\Framework\TestCase;

final class PostFactoryTest extends TestCase
{
    public function testContentHasRandomLengthAndValidParagraphs(): void
    {
        $factory = new PostFactory();
        $lengths = [];

        for ($index = 1; $index <= 50; $index++) {
            $post = $factory->make($index);
            $content = $post['content'];

            $this->assertNotSame('', $content);
            $this->assertTrue(mb_check_encoding($content, 'UTF-8'));
            $this->assertMatchesRegularExpression('/^https:\/\/picsum\.photos\/seed\/abelohost-\d+\/640\/400$/', $post['image']);

            $paragraphs = explode("\n\n", $content);
            $this->assertGreaterThanOrEqual(3, count($paragraphs));
            $this->assertLessThanOrEqual(12, count($paragraphs));

            foreach ($paragraphs as $paragraph) {
                $this->assertNotSame('', trim($paragraph));
            }

            $lengths[] = mb_strlen($content);
        }

        $this->assertGreaterThan(1, count(array_unique($lengths)), 'Content length must vary between posts');
        $this->assertGreaterThan(1000, max($lengths));
    }
}
