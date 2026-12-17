<?php

namespace Spatie\Tail\Tests;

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
    public function the_grep_pattern_is_passed_to_grep_as_is()
    {
        $this
            ->artisan('tail', [
                '--debug' => true,
                '--grep' => 'user "$name" `id`',
            ])
            ->expectsOutput('\\tail -f -n 0 "`\\ls -t | \\head -1`" | \\grep \'user "$name" `id`\'');
    }
}
