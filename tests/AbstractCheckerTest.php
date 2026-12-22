<?php

declare(strict_types=1);

use JonathanNaylor\AbstractCheck\AbstractChecker;
use PHPUnit\Framework\TestCase;

final class AbstractCheckerTest extends TestCase
{
    private function keys(string $t): array
    {
        return array_keys((new AbstractChecker(1, 60))->check($t));
    }

    public function testCleanAbstract(): void
    {
        self::assertSame([], $this->keys('This study surveyed 120 nurses in the National Health Service (NHS). NHS staff reported higher stress in 2025. The findings support flexible rotas in the UK.'));
    }

    public function testLength(): void
    {
        $c = new AbstractChecker(3, 4);
        self::assertArrayHasKey('too_short', $c->check('Two words'));
        self::assertArrayHasKey('too_long', $c->check('One two three four five'));
        self::assertSame(4, $c->wordCount("Students' well-being wasn't 3.5"));
    }

    public function testProblems(): void
    {
        self::assertSame(['future_tense'], $this->keys('This study will explore stress.'));
        self::assertSame(['citation'], $this->keys('Stress is common (Smith, 2020).'));
        self::assertSame(['citation'], $this->keys('Stress is common [3, 4].'));
        self::assertSame([], $this->keys('Records from one school (2019–2022) were analysed.'));
        self::assertSame(['paragraphs'], $this->keys("First part.\n\nSecond part."));
        self::assertSame(['list'], $this->keys("Aims:\n- one\n- two"));
        self::assertSame(['acronyms'], $this->keys('The PCA showed two factors.'));
    }

    public function testBadLimits(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new AbstractChecker(300, 100);
    }
}
