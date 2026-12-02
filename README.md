# Morningmercy

Morningmercy is a short reading, a written prayer, and a check that you sat down with it before the day took the hour away.

![List in Morningmercy](docs/screenshots/list.svg)

![Form in Morningmercy](docs/screenshots/form.svg)

![Pocket view of Morningmercy](docs/screenshots/pocket.svg)

Morningmercy is a Christianity desk for **Christian Devotional**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Devotions** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Morningmercy, that week is not a banner. You open **Devotions** and write **Title** while the date is still true. Morningmercy is a short reading, a written prayer, and a check that you sat down with it before the day took the hour away.

## Visuals

The three pictures are this product. The list shows saved devotions rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `devotion_title` | string | written by the steward |
| Sat on | `sat_on` | date | written by the steward |
| Reading | `reading_ref` | string | written by the steward |
| Prayer written | `wrote_prayer` | bool | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Season | `season_tone` | select | advent, lent, ordinary, feast |
| Prayer | `prayer_text` | text | written by the steward |

**Title.** On the Devotions form this is the string a steward fills for Morningmercy. A saved example from the seeder looks like: Title 1.

**Sat on.** On the Devotions form this is the date a steward fills for Morningmercy. A saved example from the seeder looks like: 2026-12-02.

**Reading.** On the Devotions form this is the string a steward fills for Morningmercy. A saved example from the seeder looks like: Reading 1.

**Prayer written.** On the Devotions form this is the bool a steward fills for Morningmercy. A saved example from the seeder looks like: yes.

**Minutes.** On the Devotions form this is the int a steward fills for Morningmercy. A saved example from the seeder looks like: 3.

**Season.** On the Devotions form this is the select a steward fills for Morningmercy. A saved example from the seeder looks like: advent.

**Prayer.** On the Devotions form this is the text a steward fills for Morningmercy. A saved example from the seeder looks like: Notes for prayer on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Title | Sat on | Reading | Prayer written | Minutes | Season | Prayer |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | 2026-12-02 | Reading 1 | yes | 3 | advent | Notes for prayer on record 1. |
| Title 2 | 2026-12-03 | Reading 2 | no | 7 | lent | Notes for prayer on record 2. |
| Title 3 | 2026-12-04 | Reading 3 | yes | 11 | ordinary | Notes for prayer on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Devotions can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts devotions rows and households.
3. Open **Devotions**. Edit a seeded row or create one.
4. Fill Title, Sat on, Reading, Prayer written, Minutes, Season, Prayer.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Morningmercy does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `devotions` when a household asks for its own copy.
- Remind stewards the day before a dated **Sat on** falls due.
- Let two people edit the same Morningmercy row without overwriting each other’s last note.
- Keep a weekly digest that lists open devotions rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

