<?php

use MailSo\Base\Exceptions\InvalidArgumentException;
use MailSo\Imap\ImapClient;
use PHPUnit\Framework\TestCase;

class ImapQuotedStringTest extends TestCase
{
    public function testEscapesQuotesAndBackslashes(): void
    {
        $value = 'a "quote" and a \\ backslash';
        $this->assertSame('"a \\"quote\\" and a \\\\ backslash"', ImapClient::NewInstance()->EscapeString($value));
    }

    /** @dataProvider invalidCharacters */
    public function testRejectsControlCharacters(string $character): void
    {
        $this->expectException(InvalidArgumentException::class);
        ImapClient::NewInstance()->EscapeString('example' . $character . 'test');
    }

    public static function invalidCharacters(): array
    {
        return [["\r"], ["\n"], ["\0"]];
    }
}
