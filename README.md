# Hrpulse

Hrpulse is a month: headcount, open roles, and people out this week.

![List of HR Dashboard records in Hrpulse](docs/screenshots/list.svg)

![New HR form in Hrpulse](docs/screenshots/form.svg)

![Pocket view of Hrpulse](docs/screenshots/pocket.svg)

Hrpulse is the HR Dashboard for a person in Valencia. The only working list in the admin is **HR**. Records live in `hr_pulses`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Hrpulse when they need month written down before the day moves on. Hrpulse is a month: headcount, open roles, and people out this week. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open HR, and add a row. Each row is one hr dashboard entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Hrpulse screens, not a shared mock. The list shows saved rows. The form shows a new hr entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Month, Headcount, Open roles, Out this week.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Month | `month` | string | free value |
| Headcount | `headcount` | int | free value |
| Open roles | `open_roles` | int | free value |
| Out this week | `out_week` | int | free value |

- **Month** (`month`) is the string a person fills when they are working in Hrpulse. On the HR screen it is not optional decoration. Example: Month 1.
- **Headcount** (`headcount`) is the int a person fills when they are working in Hrpulse. On the HR screen it is not optional decoration. Example: 3.
- **Open roles** (`open_roles`) is the int a person fills when they are working in Hrpulse. On the HR screen it is not optional decoration. Example: 3.
- **Out this week** (`out_week`) is the int a person fills when they are working in Hrpulse. On the HR screen it is not optional decoration. Example: 3.

## Sample entries

| Month | Headcount | Open roles | Out this week |
| --- | --- | --- | --- |
| Month 1 | 3 | 3 | 3 |
| Month 2 | 7 | 7 | 7 |
| Month 3 | 11 | 11 | 11 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many hr rows exist.
3. Open **HR**.
4. Create a row. Start with **Month**.
5. Fill Headcount, Open roles, Out this week.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Hrpulse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on hr dashboard.

## Later

- Export the `hr_pulses` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Headcount** falls due.
- Let two people share one Hrpulse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open hr rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

