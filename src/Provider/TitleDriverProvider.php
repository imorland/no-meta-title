<?php

/*
 * This file is part of ianm/no-meta-title.
 *
 * Copyright (c) 2021 - 2026 IanM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace IanM\NoMetaTitle\Provider;

use Flarum\Foundation\AbstractServiceProvider;
use Flarum\Frontend\Driver\TitleDriverInterface;
use IanM\NoMetaTitle\NoForumNameTitleDriver;

class TitleDriverProvider extends AbstractServiceProvider
{
    public function register()
    {
        $this->container->singleton(TitleDriverInterface::class, NoForumNameTitleDriver::class);
    }
}
