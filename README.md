# Littledeen

Littledeen holds a children's seerah or prophet story, the age it fits, and the moral you tell before the children leave.

![List in Littledeen](docs/screenshots/list.svg)

![Form in Littledeen](docs/screenshots/form.svg)

![Pocket view of Littledeen](docs/screenshots/pocket.svg)

Littledeen is a Islam desk for **Islamic Kids Stories**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Stories** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Littledeen, that week is not a banner. You open **Stories** and write **Story** while the date is still true. Littledeen holds a children's seerah or prophet story, the age it fits, and the moral you tell before the children leave.

## Screens

The three pictures are this product. The list shows saved stories rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Story | `story_title` | string | written by the steward |
| Age | `age_band` | select | 4to6, 7to9, 10to12 |
| Moral | `moral_line` | string | written by the steward |
| Told | `told_on` | date | written by the steward |
| Told | `told` | bool | written by the steward |
| Teller | `teller` | string | written by the steward |
| Script | `script` | text | written by the steward |

**Story.** On the Stories form this is the string a steward fills for Littledeen. A saved example from the seeder looks like: Story 1.

**Age.** On the Stories form this is the select a steward fills for Littledeen. A saved example from the seeder looks like: 4to6.

**Moral.** On the Stories form this is the string a steward fills for Littledeen. A saved example from the seeder looks like: Moral 1.

**Told.** On the Stories form this is the date a steward fills for Littledeen. A saved example from the seeder looks like: 2026-12-02.

**Told.** On the Stories form this is the bool a steward fills for Littledeen. A saved example from the seeder looks like: yes.

**Teller.** On the Stories form this is the string a steward fills for Littledeen. A saved example from the seeder looks like: Teller 1.

**Script.** On the Stories form this is the text a steward fills for Littledeen. A saved example from the seeder looks like: Notes for script on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Story | Age | Moral | Told | Told | Teller | Script |
| --- | --- | --- | --- | --- | --- | --- |
| Story 1 | 4to6 | Moral 1 | 2026-12-02 | yes | Teller 1 | Notes for script on record 1. |
| Story 2 | 7to9 | Moral 2 | 2026-12-03 | no | Teller 2 | Notes for script on record 2. |
| Story 3 | 10to12 | Moral 3 | 2026-12-04 | yes | Teller 3 | Notes for script on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Stories can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts stories rows and households.
3. Open **Stories**. Edit a seeded row or create one.
4. Fill Story, Age, Moral, Told, Told, Teller, Script.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Littledeen does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `child_seerahs` when a household asks for its own copy.
- Remind stewards the day before a dated **Age** falls due.
- Let two people edit the same Littledeen row without overwriting each other’s last note.
- Keep a weekly digest that lists open stories rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

