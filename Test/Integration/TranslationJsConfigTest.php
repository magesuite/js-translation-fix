<?php

declare(strict_types=1);

namespace MageSuite\JsTranslationFix\Test\Integration;

class TranslationJsConfigTest extends \PHPUnit\Framework\TestCase
{
    protected ?\Magento\Translation\Model\Js\Config $config;
    protected ?\Magento\Translation\Model\Js\DataProvider $phraseProvider;

    public function setUp(): void
    {
        $this->config = \Magento\TestFramework\Helper\Bootstrap::getObjectManager()
            ->create(\Magento\Translation\Model\Js\Config::class);

        $this->phraseProvider = \Magento\TestFramework\Helper\Bootstrap::getObjectManager()
            ->create(\Magento\Translation\Model\Js\DataProvider::class);
    }

    public function testThatConfigContainsMoreThanOneRegexp(): void
    {
        /* This is to ensure that we haven't completely overwritten it. */
        $this->assertGreaterThan(1, count($this->config->getPatterns()));
    }

    public function testThatConfigContainsAdditionalRegexp(): void
    {
        $this->assertArrayHasKey('cs_translation_widget', $this->config->getPatterns());
    }

    /**
     * @dataProvider codeSnippetsProvider
     */
    public function testThatPhraseIsExtractedFromMinifiedCode(string $code, string $phrase): void
    {
        $getPhrases = new \ReflectionMethod(\Magento\Translation\Model\Js\DataProvider::class, 'getPhrases');
        $getPhrases->setAccessible(true);
        $phrases = $getPhrases->invoke($this->phraseProvider, $code);

        $this->assertContains($phrase, $phrases);
    }

    public static function codeSnippetsProvider(): array
    {
        return [
            ['function(e){return/\d/.test(e)},e.mage.__("Please provide house number."))}}', 'Please provide house number.']
        ];
    }
}
