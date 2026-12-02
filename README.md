# Stockdesk

Stockdesk is an item, the quantity on hand, the reorder point, and the bin.

![List of Inventory Manager records in Stockdesk](docs/screenshots/list.svg)

![New Stock form in Stockdesk](docs/screenshots/form.svg)

![Pocket view of Stockdesk](docs/screenshots/pocket.svg)

Stockdesk is the Inventory Manager for a person in Lagos. The only working list in the admin is **Stock**. Records live in `stock_items`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Stockdesk when they need item written down before the day moves on. Stockdesk is an item, the quantity on hand, the reorder point, and the bin. The city on the home page is Lagos because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Stock, and add a row. Each row is one inventory manager entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Stockdesk screens, not a shared mock. The list shows saved rows. The form shows a new stock entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Item, On hand, Reorder at, Bin.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Item | `item` | string | free value |
| On hand | `on_hand` | int | free value |
| Reorder at | `reorder_at` | int | free value |
| Bin | `bin` | string | free value |

- **Item** (`item`) is the string a person fills when they are working in Stockdesk. On the Stock screen it is not optional decoration. Example: Item 1.
- **On hand** (`on_hand`) is the int a person fills when they are working in Stockdesk. On the Stock screen it is not optional decoration. Example: 3.
- **Reorder at** (`reorder_at`) is the int a person fills when they are working in Stockdesk. On the Stock screen it is not optional decoration. Example: 3.
- **Bin** (`bin`) is the string a person fills when they are working in Stockdesk. On the Stock screen it is not optional decoration. Example: Bin 1.

## Three saved records

| Item | On hand | Reorder at | Bin |
| --- | --- | --- | --- |
| Item 1 | 3 | 3 | Bin 1 |
| Item 2 | 7 | 7 | Bin 2 |
| Item 3 | 11 | 11 | Bin 3 |

Read the first row as a real entry a person in Lagos would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many stock rows exist.
3. Open **Stock**.
4. Create a row. Start with **Item**.
5. Fill On hand, Reorder at, Bin.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Stockdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on inventory manager.

## What ships next

- Export the `stock_items` table when a person asks for their own copy.
- Remind Lagos users the day before a dated **On hand** falls due.
- Let two people share one Stockdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open stock rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

