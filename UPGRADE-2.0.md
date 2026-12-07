# Upgrade from 1.x to 2.0

Version 2.0 runs on Sylius 2. The database schema, the configuration keys under
`cyfrowe_sylius_nps`, the service ids, the routes, the email codes and the translation keys stay
as they were, so the upgrade is mostly about templates.

Sylius 1.14 stays on version 1.x of the package (`^1.0`, the `develop1.14` branch).

## Requirements

| | 1.x | 2.0 |
| :---- | :---- | :---- |
| Sylius | ~1.14.0 | ^2.0.4 |
| Symfony | ^6.4 | ^6.4, ^7.1 or ^8.0 |
| PHP | ^8.2 | ^8.2 |

## Steps

1. Require the new version together with Sylius 2: `composer require cyfrowe/sylius-nps-plugin:^2.0`.
2. Clear the cache and run `bin/console assets:install`. There is no migration to run.
3. Go through the sections below for anything your shop configured or overrode.

## Default layouts

| Setting | 1.x default | 2.0 default |
| :---- | :---- | :---- |
| `cyfrowe_sylius_nps.email.layout` | `@SyliusShop/Email/layout.html.twig` | `@SyliusShop/email/layout.html.twig` |
| `cyfrowe_sylius_nps.shop.layout` | `@SyliusShop/layout.html.twig` | `@SyliusShop/shared/layout/base.html.twig` |

A shop that set either of them to a Sylius 1 template has to point it at its Sylius 2 counterpart.

## Admin panel

The admin pages are rewritten for the Bootstrap and Tabler based admin of Sylius 2. Overrides of
templates under `templates/bundles/CyfroweSyliusNpsPlugin/admin/` have to be rewritten as well.

- The figures above the list of responses were a block of the `cyfrowe_nps.admin.survey.index` UI
  event. They are now the `nps_summary` hookable of the `cyfrowe_nps.admin.survey.index.content.grid`
  Twig hook. `admin/survey/_summary.html.twig` reads the grid view from
  `hookable_metadata.context.resources`.
- The response card renders the `cyfrowe_nps.admin.survey.show` Twig hook. Its `{% block handling %}`
  is replaced by the `handling` hookable of `cyfrowe_nps.admin.survey.show.content.body`, next to
  `details`.
- The list and the settings screens use the Sylius 2 CRUD templates (`@SyliusAdmin\shared\crud`)
  with the hook prefixes `cyfrowe_nps.admin.survey` and `cyfrowe_nps.admin.channel_configuration`.
- The menu uses Tabler icons.

## Survey pages

The survey pages use Bootstrap 5 markup and Symfony's Bootstrap 5 form theme. Overrides under
`templates/bundles/CyfroweSyliusNpsPlugin/shop/` have to be rewritten. `public/css/survey.css` no
longer styles Semantic UI classes; the `--nps-scale-color` variable still sets the colour of the
scale.

## Code

- `Survey` keeps its dates as `\DateTime`, the only type DBAL 4 accepts for a `datetime` column. The
  setters still take any `\DateTimeInterface` and store a mutable copy of it, so a getter returns an
  equal date rather than the same object.
- `cyfrowe_nps.factory.channel_configuration` is a `TranslatableFactory`, so a new channel
  configuration starts with its current and fallback locale set.
