<?php

/*
 * This file is part of ianm/no-meta-title.
 *
 * Copyright (c) 2021 - 2026 IanM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace IanM\NoMetaTitle;

use Flarum\Frontend\Document;
use Flarum\Frontend\Driver\BasicTitleDriver;
use Flarum\Frontend\Driver\TitleDriverInterface;
use Illuminate\Support\Arr;
use Psr\Http\Message\ServerRequestInterface;

class NoForumNameTitleDriver implements TitleDriverInterface
{
    private const PLACEHOLDER = "\u{E000}forum-name\u{E000}";

    /**
     * @var BasicTitleDriver
     */
    protected $core;

    public function __construct(BasicTitleDriver $core)
    {
        $this->core = $core;
    }

    public function makeTitle(Document $document, ServerRequestInterface $request, array $forumApiDocument): string
    {
        $onHomePage = rtrim($request->getUri()->getPath(), '/') === '';

        if ($onHomePage || ! $document->title) {
            return $this->core->makeTitle($document, $request, $forumApiDocument);
        }

        if (($document->page ?? 1) <= 1) {
            return $document->title;
        }

        // Later pages need the translated "Page N" wording, so render the locale's own format and cut the forum name out of it.
        $withPlaceholder = $forumApiDocument;
        Arr::set($withPlaceholder, 'data.attributes.title', self::PLACEHOLDER);

        $title = $this->core->makeTitle($document, $request, $withPlaceholder);
        $placeholder = preg_quote(self::PLACEHOLDER, '/');
        $separator = '\s*[-–—|·•:]\s*';

        $stripped = preg_replace("/$separator$placeholder|$placeholder$separator/u", '', $title, 1);

        if ($stripped === null || strpos($stripped, self::PLACEHOLDER) !== false) {
            return $this->core->makeTitle($document, $request, $forumApiDocument);
        }

        return trim($stripped);
    }
}
