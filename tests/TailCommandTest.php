<?php

namespace Spatie\Tail\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class TailCommandTest extends TestCase
{
    #[Test]
    public function it_will_throw_an_exception_if_the_given_environment_is_not_configured()
    {
        $this->expectExceptionMessageMatches('/^No configuration set/');

        $this->artisan('tail', [
            'environment' => 'non-existing-environment',
        ]);
    }

    #[Test]
    public function the_tail_command_is_correct()
    {
        $this
            ->artisan('tail', [
                '--debug' => true,
            ])
            ->expectsOutput('\\tail -f -n 0 "`\\ls -t | \\head -1`"');
    }

    #[Test]
    public function the_tail_command_with_file_is_correct()
    {
        $this
            ->artisan('tail', [
                '--debug' => true,
                '--file' => 'file.log',
            ])
            ->expectsOutput('\\tail -f -n 0 "file.log"');
    }

    #[Test]
    public function the_command_when_grepping_is_correct()
    {
        $this
            ->artisan('tail', [
                '--debug' => true,
                '--grep' => 'test',
            ])
            ->expectsOutput('\\tail -f -n 0 "`\\ls -t | \\head -1`" | \\grep \'test\'');
    }

    #[Test]
    #[DataProvider('grepPatterns')]
    public function the_grep_pattern_is_passed_to_grep_as_is(string $pattern, string $quotedPattern)
    {
        $locale = setlocale(LC_CTYPE, 0);
        setlocale(LC_CTYPE, 'C');

        try {
            $this
                ->artisan('tail', [
                    '--debug' => true,
                    '--grep' => $pattern,
                ])
                ->expectsOutput('\\tail -f -n 0 "`\\ls -t | \\head -1`" | \\grep '.$quotedPattern)
                ->run();
        } finally {
            setlocale(LC_CTYPE, $locale);
        }
    }

    public static function grepPatterns(): array
    {
        return [
            'shell expansions and double quotes' => ['user "$name" `id`', '\'user "$name" `id`\''],
            'apostrophe' => ["user's login", "'user'\\''s login'"],
            'backslashes' => ['path\\\\file', "'path\\\\file'"],
            'regular expression' => ['^ERROR.*[0-9]$', "'^ERROR.*[0-9]$'"],
            'escaped regular expression' => ['\\[error\\]', "'\\[error\\]'"],
            'command substitution' => ['$(id); echo unexpected', "'$(id); echo unexpected'"],
            'non-ASCII characters' => ['café 日本語 💥', "'café 日本語 💥'"],
        ];
    }
}
