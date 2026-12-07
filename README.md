# SocSit

Školní sociální síť v Laravelu 13. Uživatel publikuje příspěvky s fotkou, sleduje další účty, komentuje, dává lajky a posílá soukromé zprávy. Na hlavní stránce vidí své příspěvky a příspěvky sledovaných účtů. Manager moderuje příspěvky a komentáře. Admin navíc spravuje uživatele, sledování, lajky a zprávy na `/admin`. Formulář pro správu uživatele dovoluje upravit jméno, e-mail, roli a bio.

## Lokální spuštění

Projekt vyžaduje PHP 8.3+ s PDO SQLite a Composer. Ve složce s připraveným souborem `.env`, databází a složkou `vendor` stačí spustit:

```sh
php artisan serve
```

Docker obraz obsahuje optimalizátory fotek i potřebné limity PHP. Sestavení a spuštění z kořene projektu:

```sh
docker build -t socsit-photos:8.3 docker
docker run --rm -p 127.0.0.1:8000:8000 -v "$PWD:/app" -w /app socsit-photos:8.3 php artisan serve --host=0.0.0.0
```

Při provozu bez Dockeru nastav PHP podle `docker/uploads.ini` a zpřístupni příkazy `jpegtran`, `optipng` a `gifsicle`. Případná reverzní proxy musí povolit alespoň 56 MiB na požadavek.

Příspěvek přijímá fotku do 50 MiB. Fotky HEIC/HEIF převede ImageMagick s dekodérem libheif do WebP s bezeztrátovým kódováním, pro náhled před zveřejněním vytvoří zmenšenou kopii. Server se pokusí bezeztrátově optimalizovat JPEG, PNG a GIF nebo převést BMP na PNG. Menší výsledek uloží ve stejném rozlišení. WebP, snímky nad 50 megapixelů a soubory, u kterých optimalizace nepřinese úsporu nebo překročí 15 sekund, se uloží v původní podobě.

Aplikace běží na http://127.0.0.1:8000. Pro živé zprávy spusť ve druhém terminálu `php artisan reverb:start`. Předpřipravený klient očekává Reverb na 127.0.0.1:8080. Bez WebSocketu se zprávy ukládají a objeví se po obnovení stránky.

Při nové instalaci spusť `composer install`, zkopíruj `.env.example` do `.env`, nastav vlastní `REVERB_APP_SECRET` a spusť `php artisan key:generate`. Pokud chybí databáze, vytvoř prázdný soubor `database/database.sqlite` a spusť `php artisan migrate --seed`. Pro existující databázi použij `php artisan migrate`. Obrázky zpřístupní příkaz `php artisan storage:link`, pokud už v public není odkaz storage.

Vzhled dodává sestavený Vue frontend v `public/build`. Zdroje Vue komponent jsou v `resources/js`. Běžné spuštění používá manifest a nevyžaduje Node ani vývojový server Vite. Nové editační formuláře vazeb jsou v `resources/views/admin`.

Demo účty vytvořené seederem mají heslo `password`: `admin@example.com`, `manager@example.com`, `jan@example.com`, `petra@example.com` a `tomas@example.com`.

## Architektura

| Vrstva | Odpovědnost |
| --- | --- |
| Presentation | V `app/Presentation` jsou controllery, HTTP middleware a validace včetně pravidla CleanText. Controller přijme požadavek, předá operaci službě a vrátí pohled, Inertia odpověď nebo přesměrování. Routy jsou v `routes`. |
| Application | `app/Application/Services` obsahuje operace s účty, přihlášením, příspěvky, komentáři a zprávami. Databázové operace zadává přes rozhraní v `app/Application/Contracts`. |
| Domain | `app/Domain/Models` obsahuje entity a vztahy. Jde o Laravel Eloquent modely. Pravidla oprávnění k objektům jsou v `app/Domain/Policies`. |
| Infrastructure | `app/Infrastructure/Repositories` implementuje rozhraní pomocí Eloquentu. RepositoryServiceProvider registruje vazby v Laravel kontejneru. |

Například přidání komentáře vede z routy přes StoreCommentRequest a CommentController do CommentService. Služba určí autora a příspěvek, zavolá CommentRepositoryInterface a implementace uloží komentář. Feed, hledání i výpisy pro administraci používají stejný směr závislostí.

## Databázový návrh

Schéma určují code-first migrace v `database/migrations`. Cizí klíče propojují šest entit.

| Entita | Vazby a účel |
| --- | --- |
| User | Profil, přihlašovací údaje a role. |
| Post | Příspěvek s textem a volitelnou fotkou. `user_id` odkazuje na autora. |
| Comment | Text komentáře, autor v `user_id`, příspěvek v `post_id`. |
| PostLike | Vazba uživatele a příspěvku. Dvojice je unikátní. |
| Follow | Sledování mezi dvěma účty. Dvojice `follower_id` a `followed_id` je unikátní. |
| Message | Soukromá zpráva mezi `sender_id` a `receiver_id`. `read_at` označuje okamžik přečtení. |

## Kontroly

```sh
vendor/bin/deptrac analyse
php artisan test
```

Pravidla v `deptrac.php` zakazují závislosti Presentation na Infrastructure i přímé použití rozhraní repozitářů v Presentation. Application může používat rozhraní a Domain. Testy běží nad samostatnou SQLite databází v paměti.
