<?php

/*
 * This file is part of ianm/no-meta-title.
 *
 * Copyright (c) 2021 - 2022 IanM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace IanM\NoMetaTitle\Tests\unit;

use Flarum\Frontend\Document;
use Flarum\Frontend\Driver\BasicTitleDriver;
use Flarum\Locale\Translator;
use IanM\NoMetaTitle\NoForumNameTitleDriver;
use Illuminate\Contracts\View\Factory;
use Laminas\Diactoros\ServerRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\ArrayLoader;

class NoForumNameTitleDriverTest extends TestCase
{
    private const CORE_EN = [
        'core.lib.meta_titles.with_page_title'    => '{pageNumber, plural, =1 {{pageTitle} - {forumName}} other {{pageTitle}: Page # - {forumName}}}',
        'core.lib.meta_titles.without_page_title' => '{pageNumber, plural, =1 {{forumName}} other {Page # - {forumName}}}',
    ];

    private function makeTitle(array $strings, string $path, ?string $pageTitle, int $page = 1): string
    {
        $translator = new Translator('xx');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', $strings, 'xx', 'messages+intl-icu');

        $forumApiDocument = ['data' => ['attributes' => ['title' => 'My Forum']]];
        $request = new ServerRequest([], [], 'http://example.com'.$path);

        $document = new Document($this->createMock(Factory::class), $forumApiDocument, $request);
        $document->title = $pageTitle;
        $document->page = $page;

        $driver = new NoForumNameTitleDriver(new BasicTitleDriver($translator));

        return $driver->makeTitle($document, $request, $forumApiDocument);
    }

    #[Test]
    public function homepage_shows_forum_name()
    {
        $this->assertEquals('My Forum', $this->makeTitle(self::CORE_EN, '/', 'All Discussions'));
    }

    #[Test]
    public function page_without_title_shows_forum_name()
    {
        $this->assertEquals('My Forum', $this->makeTitle(self::CORE_EN, '/some-page', null));
    }

    #[Test]
    public function homepage_beyond_first_page_keeps_core_title()
    {
        $this->assertEquals('Page 2 - My Forum', $this->makeTitle(self::CORE_EN, '/', 'All Discussions', 2));
    }

    #[Test]
    public function page_title_is_used_alone()
    {
        $this->assertEquals('Tom & Jerry', $this->makeTitle(self::CORE_EN, '/d/1-tom-jerry', 'Tom & Jerry'));
    }

    #[Test]
    public function first_page_ignores_the_translation_format()
    {
        $strings = ['core.lib.meta_titles.with_page_title' => '{forumName} :: {pageTitle}'];

        $this->assertEquals('Tags', $this->makeTitle($strings, '/tags', 'Tags'));
    }

    #[Test]
    public function later_pages_keep_the_translated_page_number()
    {
        $this->assertEquals('All Discussions: Page 2', $this->makeTitle(self::CORE_EN, '/all', 'All Discussions', 2));
    }

    public static function translatedFormats(): array
    {
        return [
            'hyphen'           => ['{pageTitle}: Seite {pageNumber} - {forumName}', 'Alle Diskussionen: Seite 3'],
            'en dash'          => ['{pageTitle} (Seite {pageNumber}) – {forumName}', 'Alle Diskussionen (Seite 3)'],
            'em dash'          => ['{pageTitle}, Seite {pageNumber} — {forumName}', 'Alle Diskussionen, Seite 3'],
            'pipe'             => ['{pageTitle}: Seite {pageNumber} | {forumName}', 'Alle Diskussionen: Seite 3'],
            'forum name first' => ['{forumName} | {pageTitle}: Seite {pageNumber}', 'Alle Diskussionen: Seite 3'],
            'double colon'     => ['{pageTitle}: Seite {pageNumber} :: {forumName}', 'Alle Diskussionen: Seite 3'],
            'no spaces'        => ['{pageTitle}: Seite {pageNumber}|{forumName}', 'Alle Diskussionen: Seite 3'],
        ];
    }

    #[Test]
    #[DataProvider('translatedFormats')]
    public function later_pages_remove_the_forum_name_and_its_separator(string $format, string $expected)
    {
        $strings = ['core.lib.meta_titles.with_page_title' => $format];

        $this->assertEquals($expected, $this->makeTitle($strings, '/all', 'Alle Diskussionen', 3));
    }

    #[Test]
    public function later_pages_keep_punctuation_that_belongs_to_the_page_title()
    {
        $strings = ['core.lib.meta_titles.with_page_title' => '{forumName}|{pageTitle} ({pageNumber})'];

        $this->assertEquals('::before and ::after (2)', $this->makeTitle($strings, '/all', '::before and ::after', 2));
    }

    #[Test]
    public function later_pages_fall_back_to_core_when_the_forum_name_cannot_be_separated()
    {
        $strings = ['core.lib.meta_titles.with_page_title' => '{pageTitle}, page {pageNumber} of {forumName}'];

        $this->assertEquals('All Discussions, page 2 of My Forum', $this->makeTitle($strings, '/all', 'All Discussions', 2));
    }
}
