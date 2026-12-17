# Changelog Blätter Formatters

All notable changes to this module, grouped by topic. New entries go into the "Unreleased" section at the top; on every Live deploy it becomes a section with the date of the deploy.

Sections per version: Features, Security, Bugs, Removed, Maintenance (omit empty sections).

## Unreleased

## 2026-12-17

### Maintenance
- Tests run on Drupal 11.5, where the body field of books needs the new core module "text_with_summary". Nothing changes on the site.

## 2026-12-10

### Features
- Environment in the browser tab on every page, the admin theme included: `$settings['palm_title_prefix']` of `settings.php` (e.g. `'LOKAL'`, `'STAGE'`) is put in front of the page title (`src/Hook/TitlePrefixHooks.php`, `hook_preprocess_html` with `Order::Last`, so after Metatag built the title). Moved from Palm, where it only reached the frontend; the name of the setting stays. Without the setting, as on live, the title stays as it is

## 2026-12-09 and earlier

### Features
- New token `[node:blaetter_issue]`: the issue (content type `ausgabe`) an article belongs to in the book outline, with all node tokens of the issue behind it, e.g. `[node:blaetter_issue:field_jahr]`. The Pathauto pattern of articles can use it instead of `[node:book:parent:…]`: Token 8.x-1.18 no longer provides the book tokens once Book implements its own (Book 2.0.4 only provides `[node:book:parents:join-path]`), and Token 2.0 removes them. For all 14,337 articles of the local database both patterns give the same alias. German labels in `translations/de.po`.

### Security
- Bots used the cancellation form to send its copy (always sent to the entered address) to strangers. The cancellation and SEPA mandate forms now reject implausible values with an error at the field, before any mail is sent: the postcode needs 5 digits in Germany, 4 in Austria and Switzerland and at least one digit elsewhere; a subscription or customer number, when entered, starts with a digit; names and address must not contain links or mail addresses, the message no links. Rejections are logged with form and rule, without the entered data. German texts in the new `translations/de.po` (interface translation project).
- The mails of the cancellation and SEPA mandate forms label the number "Abo- oder Kundennummer" (was "Kundennummer"), like the field.
- The copy of a cancellation for the customer leaves out the free text "Nachricht", which only goes to the shop; a link in it still stops both mails.

### Bugs
- Saving an account failed with a TypeError in `Html::escape()` when an address field was filled that had been empty, or was emptied: the customer got an error page and the shop no mail about the change, although the change was saved. Empty values are now empty text in the mail.

## 2026-10-27

### Features
- Cookie consent records of EU Cookie Compliance (with IP address) are deleted after six months: a cron job deletes the older records in batches (at most 50,000 per run, `ConsentRetention`); the module itself never deleted them

### Security
- Grid blocks only show views the current user may access
- The copy of a SEPA mandate for the customer only shows the masked IBAN; the complete IBAN is only sent to the shop

### Bugs
- Embedded videos in texts with the format Full HTML can be loaded again: "Convert line breaks" runs after "Embed media" and may wrap the consent button in a paragraph, so the script now finds the placeholder with `closest()` instead of the parent element (`JSON.parse` error, content not loaded after the consent in the cookie banner)
- Embedded videos and other external content were not loaded automatically after the user agreed to external content in the cookie banner: the consent was checked before the cookie banner had read it; it is checked after all behaviors are attached, and the content is loaded right away when the user agrees in the banner (without reload)
- Contact forms without subject and name field (SEPA mandate) failed on Drupal 11 with a TypeError in `Html::escape()` and sent no mails: the subject and the sender name are taken from the first and last name (otherwise the mail address and the label of the form), so the mails have the subject "[SEPA-Lastschriftmandat] First Last"
- New embed and social media blocks showed PHP warnings in their settings form (missing default configuration)
- The social media block stored unchecked providers as 0
- The notification about changed addresses had no recipient without the NodeShop settings; the site mail address is used as fallback
- A grid block referencing a deleted or renamed view broke the whole page; missing views, displays and blocks are now skipped and logged
- Embedded videos and other external content could not be loaded when the cookie banner script was missing, and content loaded later (e.g. via AJAX) got no consent button
- The provider options of media were cached for the first media type and then offered for all others

### Removed
- Honeypot with time restriction on the search form of the search page (from the time of the paid Bing search): it asked users who searched again within 5 seconds to wait and made the search pages uncacheable

### Maintenance
- Config schema for the issue formatter and the grid, social media and embed blocks
- Dependencies in `info.yml`, license and PHP version in `composer.json`, help page describes all features
- Unit tests for the grid block, the block settings, the config schema and the module hooks
- Compatibility with PHP 8.4 (explicitly nullable parameters) and Drupal 12 (original entity via `getOriginal()`)
- Consent script uses Drupal behaviors and declares its dependencies
