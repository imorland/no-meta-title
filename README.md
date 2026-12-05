# No Meta Title

![License](https://img.shields.io/badge/license-MIT-blue.svg) [![Latest Stable Version](https://img.shields.io/packagist/v/ianm/no-meta-title.svg)](https://packagist.org/packages/ianm/no-meta-title) [![Compatibility](https://flarum-badge-api.davwheat.dev/v1/compat-latest/ianm/no-meta-title)](https://flarum-badge-api.davwheat.dev/v1/compat-latest/ianm/no-meta-title)

A [Flarum](http://flarum.org) extension. Removes Forum name from html title meta

Usually, Flarum will present the `<title>` meta as `Discussion title - Forum title`. This extension removes `Forum title` from this, resulting in `Discussion title` only.

This works in every language, as it doesn't rely on translations. It sets Flarum's title driver, so it can't be combined with another extension that sets its own title driver.

### Installation

Install with composer:

```sh
composer require ianm/no-meta-title:"*"
```

### Updating

```sh
composer update ianm/no-meta-title:"*"
php flarum cache:clear
```

### Commissioned

This is extension was commissioned by [heyitsritesh](https://discuss.flarum.org/u/heyitsritesh)

### Links

- [Packagist](https://packagist.org/packages/ianm/no-meta-title)
- [GitHub](https://github.com/imorland/no-meta-title)
- [Discuss](https://discuss.flarum.org/d/27924)
