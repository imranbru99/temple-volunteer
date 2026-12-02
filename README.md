# Sevamandir

Sevamandir assigns a volunteer to a temple duty, the shift, and whether they have confirmed.

![List in Sevamandir](docs/screenshots/list.svg)

![Form in Sevamandir](docs/screenshots/form.svg)

![Pocket view of Sevamandir](docs/screenshots/pocket.svg)

Sevamandir is a Hinduism desk for **Temple Volunteer**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Seva** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Sevamandir, that week is not a banner. You open **Seva** and write **Volunteer** while the date is still true. Sevamandir assigns a volunteer to a temple duty, the shift, and whether they have confirmed.

## Screens

The three pictures are this product. The list shows saved seva rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Volunteer | `volunteer` | string | written by the steward |
| Shift | `shift_on` | date | written by the steward |
| Duty | `duty` | select | darshan, kitchen, shoes, festival, cleaning |
| Temple | `temple_name` | string | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Hours | `hours` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Volunteer.** On the Seva form this is the string a steward fills for Sevamandir. A saved example from the seeder looks like: Volunteer 1.

**Shift.** On the Seva form this is the date a steward fills for Sevamandir. A saved example from the seeder looks like: 2026-12-02.

**Duty.** On the Seva form this is the select a steward fills for Sevamandir. A saved example from the seeder looks like: darshan.

**Temple.** On the Seva form this is the string a steward fills for Sevamandir. A saved example from the seeder looks like: Temple 1.

**Confirmed.** On the Seva form this is the bool a steward fills for Sevamandir. A saved example from the seeder looks like: yes.

**Hours.** On the Seva form this is the int a steward fills for Sevamandir. A saved example from the seeder looks like: 3.

**Note.** On the Seva form this is the text a steward fills for Sevamandir. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Volunteer | Shift | Duty | Temple | Confirmed | Hours | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Volunteer 1 | 2026-12-02 | darshan | Temple 1 | yes | 3 | Notes for note on record 1. |
| Volunteer 2 | 2026-12-03 | kitchen | Temple 2 | no | 7 | Notes for note on record 2. |
| Volunteer 3 | 2026-12-04 | shoes | Temple 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Seva can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts seva rows and families.
3. Open **Seva**. Edit a seeded row or create one.
4. Fill Volunteer, Shift, Duty, Temple, Confirmed, Hours, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Sevamandir does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `seva_shifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Shift** falls due.
- Let two people edit the same Sevamandir row without overwriting each other’s last note.
- Keep a weekly digest that lists open seva rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

