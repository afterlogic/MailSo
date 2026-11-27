<?php

use MailSo\Base\HtmlUtils;
use PHPUnit\Framework\TestCase;

class MessageHtmlTest extends TestCase
{
    public function testPlainTextLinkKeepsQuotesAndAmpersandsAsData(): void
    {
        $url = 'https://example.test/search?q="hello"&page=2';
        $dom = HtmlUtils::GetDomFromText(HtmlUtils::ConvertPlainToHtml($url));
        $link = $dom->getElementsByTagName('a')->item(0);

        $this->assertSame($url, $link->getAttribute('href'));
        $this->assertSame($url, $link->textContent);
        $this->assertSame(3, $link->attributes->length);
    }

    public function testTextContainersAreRemovedWithTheirContents(): void
    {
        foreach (['noscript', 'xmp', 'noembed', 'noframes', 'textarea', 'plaintext'] as $tag) {
            $html = '<div>before<'.$tag.'>discard</'.$tag.'>after</div>';
            $dom = HtmlUtils::GetDomFromText(HtmlUtils::ClearHtmlSimple($html));

            $this->assertSame(0, $dom->getElementsByTagName($tag)->length, $tag);
            $this->assertSame('beforeafter', $dom->getElementsByTagName('div')->item(0)->textContent, $tag);
        }
    }

    public function testLiteralMarkerSurvivesInLinksAndText(): void
    {
        $value = 'docs@@_KOS_@@reference';
        $html = '<a href="'.$value.'">'.$value.'</a>';
        $dom = HtmlUtils::GetDomFromText(HtmlUtils::ClearHtmlSimple($html));
        $link = $dom->getElementsByTagName('a')->item(0);

        $this->assertSame($value, $link->getAttribute('href'));
        $this->assertSame($value, $link->textContent);
    }

    public function testGeneratedHtmlLinkPreservesItsLabel(): void
    {
        $html = '<p>https://example.test/path?a=1&amp;b=2</p>';
        $dom = HtmlUtils::GetDomFromText(HtmlUtils::ClearHtmlSimple($html, false, true));
        $link = $dom->getElementsByTagName('a')->item(0);

        $this->assertSame('https://example.test/path?a=1&b=2', $link->textContent);
        $this->assertSame($link->textContent, $link->getAttribute('href'));
    }
}
