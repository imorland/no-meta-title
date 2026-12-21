<?php

/*
 * This file is part of ianm/no-meta-title.
 *
 * Copyright (c) 2021 - 2022 IanM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace IanM\NoMetaTitle\Tests\integration;

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Post\Post;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class TitleTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('ianm-no-meta-title');
        $this->setting('forum_title', 'My Forum');

        $discussions = [
            ['id' => 1, 'title' => 'Tom & Jerry', 'slug' => 'tom-jerry', 'created_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 1, 'is_private' => 0],
        ];
        $posts = [
            ['id' => 1, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Hello</p></t>', 'number' => 1],
        ];

        // Enough for the discussion list to have a second page.
        foreach (range(2, 25) as $id) {
            $discussions[] = ['id' => $id, 'title' => "Discussion $id", 'slug' => "discussion-$id", 'created_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => $id, 'comment_count' => 1, 'is_private' => 0];
            $posts[] = ['id' => $id, 'discussion_id' => $id, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Hello</p></t>', 'number' => 1];
        }

        $this->prepareDatabase([
            User::class       => [$this->normalUser()],
            Discussion::class => $discussions,
            Post::class       => $posts,
        ]);
    }

    private function titleOf(string $path, array $query = []): ?string
    {
        $body = (string) $this->send($this->request('GET', $path)->withQueryParams($query))->getBody();

        return preg_match('#<title>(.*?)</title>#s', $body, $matches) ? $matches[1] : null;
    }

    #[Test]
    public function homepage_title_is_the_forum_name()
    {
        $this->assertEquals('My Forum', $this->titleOf('/'));
    }

    #[Test]
    public function discussion_title_has_no_forum_name()
    {
        $this->assertEquals('Tom &amp; Jerry', $this->titleOf('/d/1-tom-jerry'));
    }

    #[Test]
    public function later_pages_keep_the_page_number_without_the_forum_name()
    {
        $this->assertEquals('All Discussions: Page 2', $this->titleOf('/all', ['page' => 2]));
    }
}
