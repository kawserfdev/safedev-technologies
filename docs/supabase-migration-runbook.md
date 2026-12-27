# TiDB (MySQL) → Supabase (PostgreSQL) সরানোর Runbook

তারিখ: ২৭ ডিসেম্বর ২০২৬ · Branch: `supabase-postgres` · Supabase project: `safedevtech` (ref `qleqsbcdovihvpbqcanh`, Singapore ap-southeast-1, Free, খালি)

## গুরুত্বপূর্ণ সতর্কতা (local test-এ ধরা পড়েছে)

- Fresh `php artisan migrate:fresh` PostgreSQL-এ এখন সবুজ (৮৪টি migration), কিন্তু মাত্র **১৬টি table** তৈরি হয়। Production-এর বেশিরভাগ table (`generalsettings`, `products`, `services`, `admins`, `orders`, `licenses` ইত্যাদি) migration-এ তৈরি হয় না — সেগুলো legacy database থেকে এসেছে।
- তাই **শুধু migrate চালিয়ে Supabase-এ গেলে site ভাঙবে**। পুরো schema + data TiDB থেকে convert করে তুলতে হবে। Migration গুলো শুধু সেই convert করা schema-র উপর ভবিষ্যতে চলার জন্য ঠিক করা হয়েছে।
- Convert করা schema-তে `migrations` table-ও আনতে হবে, নাহলে Laravel পুরোনো migration আবার চালাতে চাইবে। একটি migration rename হয়েছে (`2026_01_29_153415_create_facebook_pages_table`, আগে `...153416...`); convert-এর সময় `migrations` table-এ ওই নামটি update করে দিতে হবে, অথবা guard থাকায় আবার চললেও ক্ষতি নেই (table থাকলে skip করে)।

## যা যা লাগবে (credential কার কাছে)

| জিনিস | কোথায় পাওয়া যাবে | কে দেবেন |
|---|---|---|
| TiDB connection (host/port/user/password/db) | Vercel project `safedev-technologies` env: `DATABASE_URL` / `DB_*` | ব্যবহারকারী নিজে Vercel থেকে দেখে secure ভাবে দেবেন, chat-এ নয় |
| Supabase DB password | Project settings → Database → Reset database password (আগেরটা generate করা, লেখা নেই) | ব্যবহারকারী reset করে secure ভাবে দেবেন |
| Supabase pooler connection | Dashboard → Connect → Transaction pooler (port 6543, user `postgres.qleqsbcdovihvpbqcanh`) | Dashboard থেকে |
| Supabase direct connection | Dashboard → Connect → Direct (port 5432) — data load-এর জন্য এটাই | Dashboard থেকে |

## ক্রম

1. **Backup:** TiDB থেকে পুরো dump নিন (`mysqldump --single-transaction --routines --triggers`, অথবা TiDB Cloud console-এর backup/export)। Dump ফাইল নিরাপদ জায়গায় রাখুন — এটাই rollback-এর ভিত্তি।
2. **Convert:** `pgloader` দিয়ে MySQL → PostgreSQL সরাসরি load করা সবচেয়ে নির্ভরযোগ্য পথ:
   - `pgloader mysql://USER:PASS@HOST:4000/DB postgresql://postgres:PASS@db.qleqsbcdovihvpbqcanh.supabase.co:5432/postgres`
   - TiDB-তে SSL লাগে; pgloader-এর MySQL SSL option যাচাই করে নিন। বিকল্প: dump → `mysql2pgsql` / `pgloader` file mode।
   - খেয়াল রাখুন: enum → varchar/check, `tinyint(1)` → boolean, JSON কলাম, zero-date (`0000-00-00`) → NULL, unsigned বড় সংখ্যা, auto-increment sequence reset।
3. **Sequence ঠিক করা:** Load-এর পর প্রতিটি identity/serial sequence `MAX(id)`-এর উপরে set করুন (pgloader সাধারণত করে; যাচাই করুন)।
4. **migrations table:** Convert করা `migrations` table আছে কিনা ও rename করা migration-এর নাম মিলিয়ে নিন।
5. **Preview test:** Branch-টি Vercel Preview-তে deploy করে Preview env-এ বসান: `DB_CONNECTION=pgsql`, `DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com` (dashboard-এর Connect থেকে হুবহু নিন), `DB_PORT=6543`, `DB_DATABASE=postgres`, `DB_USERNAME=postgres.qleqsbcdovihvpbqcanh`, `DB_PASSWORD=<reset করা password>`, `DB_SSLMODE=require`। পুরোনো `DATABASE_URL` থাকলে সেটা সরান/বদলান, নাহলে সেটাই প্রাধান্য পাবে। `vercel.json`-এ ইতিমধ্যে pgsql/6543/sslmode বসানো আছে branch-এ।
   - যাচাই: homepage, `/admin/login`-এ আসল admin দিয়ে login, একটি product/service page, order/payment flow-এর read অংশ, site visit tracker।
6. **Go-live (আলাদা অনুমোদন):** Preview সবুজ হলে Production env একইভাবে বদলে branch merge + deploy। Deploy-এর পর সঙ্গে সঙ্গে homepage ও admin login যাচাই।
7. **TiDB বন্ধ করা:** কয়েকদিন স্থিতিশীল চলার পর TiDB cluster pause/delete — তার আগে নয়।

## যাচাই query (Supabase SQL editor / psql)

```sql
SELECT count(*) FROM information_schema.tables WHERE table_schema='public';
SELECT count(*) FROM users;
SELECT count(*) FROM generalsettings;
SELECT count(*) FROM products;
SELECT migration FROM migrations ORDER BY id DESC LIMIT 5;
```

TiDB-র একই count-এর সঙ্গে মিলিয়ে দেখুন। Admin user-এর email মিলিয়ে নিন (password hash bcrypt হলে 그대로 চলবে)।

## Rollback

- Production env আগের MySQL মানগুলোতে ফিরিয়ে (`DB_CONNECTION=mysql`, port 4000, আগের `DATABASE_URL`/`DB_*`) redeploy করলেই TiDB-তে ফেরা যাবে, যতক্ষণ TiDB cluster ও data অক্ষত আছে।
- Supabase-এ যাওয়ার পর নতুন data (order ইত্যাদি) জমলে rollback-এ সেই data TiDB-তে থাকবে না — তাই go-live-এর পর প্রথম কয়েকদিন নজর রাখুন, সমস্যা হলে দ্রুত সিদ্ধান্ত নিন।

## জানা সীমাবদ্ধতা

- App-এর দুটি MySQL JSON raw query (`JSON_UNQUOTE(JSON_EXTRACT(...))`) PostgreSQL-এর জন্য LIKE fallback দিয়ে বদলানো হয়েছে branch-এ।
- Supabase Free project ১ সপ্তাহ নিষ্ক্রিয় থাকলে pause হতে পারে; site live থাকলে নিয়মিত query-তে active থাকবে।
- Pooler (6543, transaction mode) prepared statement সীমাবদ্ধতা: Laravel PDO-তে সমস্যা হলে `DB_...` options-এ emulate prepares যাচাই করতে হবে Preview test-এ।
