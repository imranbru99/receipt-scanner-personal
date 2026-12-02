# Slipkeep

Slipkeep stores a personal receipt: merchant, total, the date, and what you bought.

![List of Receipt Scanner Personal records in Slipkeep](docs/screenshots/list.svg)

![New Slips form in Slipkeep](docs/screenshots/form.svg)

![Pocket view of Slipkeep](docs/screenshots/pocket.svg)

Slipkeep is the Receipt Scanner Personal for a person in Porto. The only working list in the admin is **Slips**. Records live in `receipt_slips`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Slipkeep when they need merchant written down before the day moves on. Slipkeep stores a personal receipt: merchant, total, the date, and what you bought. The city on the home page is Porto because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Slips, and add a row. Each row is one receipt scanner personal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Slipkeep screens, not a shared mock. The list shows saved rows. The form shows a new slips entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Merchant, Total, Date, What you bought.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Merchant | `merchant` | string | free value |
| Total | `total` | decimal | free value |
| Date | `bought_on` | date | free value |
| What you bought | `bought` | text | free value |

- **Merchant** (`merchant`) is the string a person fills when they are working in Slipkeep. On the Slips screen it is not optional decoration. Example: Merchant 1.
- **Total** (`total`) is the decimal a person fills when they are working in Slipkeep. On the Slips screen it is not optional decoration. Example: 18.50.
- **Date** (`bought_on`) is the date a person fills when they are working in Slipkeep. On the Slips screen it is not optional decoration. Example: 2026-12-02.
- **What you bought** (`bought`) is the text a person fills when they are working in Slipkeep. On the Slips screen it is not optional decoration. Example: Notes for what you bought on record 1..

## A worked week

| Merchant | Total | Date | What you bought |
| --- | --- | --- | --- |
| Merchant 1 | 18.50 | 2026-12-02 | Notes for what you bought on record 1. |
| Merchant 2 | 36.50 | 2026-12-03 | Notes for what you bought on record 2. |
| Merchant 3 | 54.50 | 2026-12-04 | Notes for what you bought on record 3. |

Read the first row as a real entry a person in Porto would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many slips rows exist.
3. Open **Slips**.
4. Create a row. Start with **Merchant**.
5. Fill Total, Date, What you bought.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Slipkeep does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on receipt scanner personal.

## Road ahead

- Export the `receipt_slips` table when a person asks for their own copy.
- Remind Porto users the day before a dated **Total** falls due.
- Let two people share one Slipkeep login without overwriting each other's last edit.
- Add a quiet weekly email that lists open slips rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

