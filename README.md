# Sublist

Sublist names a subscription, the renewal date, the price, and whether you still want it.

![List of Subscription Tracker records in Sublist](docs/screenshots/list.svg)

![New Subs form in Sublist](docs/screenshots/form.svg)

![Pocket view of Sublist](docs/screenshots/pocket.svg)

Sublist is the Subscription Tracker for a person in Austin. The only working list in the admin is **Subs**. Records live in `subscriptions`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Sublist when they need name written down before the day moves on. Sublist names a subscription, the renewal date, the price, and whether you still want it. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Subs, and add a row. Each row is one subscription tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Sublist screens, not a shared mock. The list shows saved rows. The form shows a new subs entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Renews, Price, Still want it.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Renews | `renews_on` | date | free value |
| Price | `price` | decimal | free value |
| Still want it | `keep` | bool | free value |
| Note | `note` | text | free value |

- **Name** (`name`) is the string a person fills when they are working in Sublist. On the Subs screen it is not optional decoration. Example: Name 1.
- **Renews** (`renews_on`) is the date a person fills when they are working in Sublist. On the Subs screen it is not optional decoration. Example: 2026-12-02.
- **Price** (`price`) is the decimal a person fills when they are working in Sublist. On the Subs screen it is not optional decoration. Example: 18.50.
- **Still want it** (`keep`) is the bool a person fills when they are working in Sublist. On the Subs screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Sublist. On the Subs screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Name | Renews | Price | Still want it | Note |
| --- | --- | --- | --- | --- |
| Name 1 | 2026-12-02 | 18.50 | yes | Notes for note on record 1. |
| Name 2 | 2026-12-03 | 36.50 | no | Notes for note on record 2. |
| Name 3 | 2026-12-04 | 54.50 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many subs rows exist.
3. Open **Subs**.
4. Create a row. Start with **Name**.
5. Fill Renews, Price, Still want it, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Sublist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on subscription tracker.

## Road ahead

- Export the `subscriptions` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Renews** falls due.
- Let two people share one Sublist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open subs rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

