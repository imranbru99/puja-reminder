# Pujabell

Pujabell reminds one household of a weekly puja, the deity, the time, and who lights the lamp.

![List in Pujabell](docs/screenshots/list.svg)

![Form in Pujabell](docs/screenshots/form.svg)

![Pocket view of Pujabell](docs/screenshots/pocket.svg)

Pujabell is a Hinduism desk for **Puja Reminder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Reminders** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Pujabell, that week is not a banner. You open **Reminders** and write **Puja** while the date is still true. Pujabell reminds one household of a weekly puja, the deity, the time, and who lights the lamp.

## Visuals

The three pictures are this product. The list shows saved reminders rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Puja | `puja_name` | string | written by the steward |
| Next | `next_on` | datetime | written by the steward |
| Deity | `deity` | string | written by the steward |
| Who lights the lamp | `lamp_person` | string | written by the steward |
| Weekly | `weekly` | bool | written by the steward |
| Home | `home_name` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Puja.** On the Reminders form this is the string a steward fills for Pujabell. A saved example from the seeder looks like: Puja 1.

**Next.** On the Reminders form this is the datetime a steward fills for Pujabell. A saved example from the seeder looks like: 2026-12-02 07:30.

**Deity.** On the Reminders form this is the string a steward fills for Pujabell. A saved example from the seeder looks like: Deity 1.

**Who lights the lamp.** On the Reminders form this is the string a steward fills for Pujabell. A saved example from the seeder looks like: Who lights the lamp 1.

**Weekly.** On the Reminders form this is the bool a steward fills for Pujabell. A saved example from the seeder looks like: yes.

**Home.** On the Reminders form this is the string a steward fills for Pujabell. A saved example from the seeder looks like: Home 1.

**Note.** On the Reminders form this is the text a steward fills for Pujabell. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Puja | Next | Deity | Who lights the lamp | Weekly | Home | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Puja 1 | 2026-12-02 07:30 | Deity 1 | Who lights the lamp 1 | yes | Home 1 | Notes for note on record 1. |
| Puja 2 | 2026-12-03 08:30 | Deity 2 | Who lights the lamp 2 | no | Home 2 | Notes for note on record 2. |
| Puja 3 | 2026-12-04 09:30 | Deity 3 | Who lights the lamp 3 | yes | Home 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Reminders can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts reminders rows and families.
3. Open **Reminders**. Edit a seeded row or create one.
4. Fill Puja, Next, Deity, Who lights the lamp, Weekly, Home, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Pujabell does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `puja_bells` when a household asks for its own copy.
- Remind stewards the day before a dated **Next** falls due.
- Let two people edit the same Pujabell row without overwriting each other’s last note.
- Keep a weekly digest that lists open reminders rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

