# NévTár – Magyarnevek.hu API kliens (Laravel 11)

Iskolai Laravel projekt a magyarnevek.hu nyilvános REST API-jához. A csomag **egy frissen létrehozott Laravel 11 projektbe bemásolható kész kliens**, nem helyettesíti a Laravel keretrendszer `vendor/` könyvtárát.

## Elindítás Windows + Visual Studio Code környezetben

### 1. Hozz létre egy Laravel 11 projektet

A terminálban (Composer és PHP 8.2+ szükséges):

```powershell
composer create-project laravel/laravel magyarnevek-kliens "^11.0"
cd magyarnevek-kliens
```

### 2. Másold rá a kliens fájljait

A csomag alábbi mappáinak **tartalmát** másold át a Laravel projekt azonos nevű mappáiba, a létező `routes/web.php` fájlt felülírva:

- `app/`
- `config/` (a meglévő konfigurációs fájlokat **ne töröld**)
- `resources/`
- `routes/`
- `public/`
- `tests/` (opcionális automatikus tesztek)

**Gyorsabb megoldás:** futtasd a csomag gyökeréből a mellékelt `telepites.ps1` PowerShell szkriptet. Ez egy új, `magyarnevek-kliens` nevű Laravel projektet hoz létre a csomag mappája mellé, majd bemásolja a kliens fájljait. Nem ír felül meglévő teljes projektet.

### 3. Állítsd be a hozzáférést

A létrehozott Laravel projekt `.env` fájljának végére írd:

```dotenv
MAGYARNEVEK_CLIENT_ID=boronkay
MAGYARNEVEK_API_KEY=IDE_ILLESZD_BE_A_FELADATBAN_MEGADOTT_KULCSOT
MAGYARNEVEK_ORIGIN=
SESSION_DRIVER=file
```

A kapott valódi API-kulcsot az `IDE_ILLESZD_BE...` helyére írd. Az API-kulcsot **ne tedd a Blade nézetekbe, JavaScriptbe vagy GitHubra**. A `.env` fájl maradjon gitignore alatt.

Az `MAGYARNEVEK_ORIGIN` értékét alapból hagyd üresen. Ha a szolgáltató 403-as hibával visszautasítja a kérést az Origin miatt, csak a szolgáltatónál engedélyezett domaint add meg, például a regisztrált webhelyed URL-jét. A hozzáférés szerveroldalon történik, a kulcsot nem küldi ki a böngészőnek.

### 4. Indítás

```powershell
php artisan optimize:clear
php artisan serve
```

Nyisd meg: **http://127.0.0.1:8000**

A projekt nem használ saját adatbázist, ezért nincs szükség MySQL-re, XAMPP-adatbázisra, migrációkra vagy seederekre. A Laravel session fájlban tárolja a lapozási tokeneket.

### 5. Tesztelés (opcionális)

```powershell
php artisan test --filter=NevKliensTest
```

A tesztek `Http::fake()` segítségével **nem a valódi API-t** hívják, így API-kulcs nélkül is tesztelhetők.

## Végpontok és Laravel oldalak

| API-végpont | Laravel oldal | Mit csinál? |
| --- | --- | --- |
| `GET /api/v1/names` | `/nevek` | Névlista; kezdőbetű, nem, anyakönyvezhetőség, eredetcsoport, szöveg, keresés helye, mezők, oldalméret |
| `GET /api/v1/names/{name}` | `/nevek/{name}` | Egy konkrét név összes részletes mezője (`fields=*`) |
| `GET /api/v1/namedays/{name}` | `/nevek/{name}` | Névnapdátumok, fő névnap |
| `GET /api/v1/name-forms/{name}` | `/nevek/{name}` | Latin, cirill, görög és további elérhető névalakok |
| `GET /api/v1/search` | `/kereses` | Az összes dokumentált keresési szűrő, lapozás |
| `GET /api/v1/stats` | `/statisztika` | Nevek, évek, évintervallumok, összehasonlítás, nem, limit |

A nyitóoldal keresőmezője pontos névre keres, majd a név adatlapjára irányít. A névlistán bármelyik találatra kattintva ugyanaz az adatlap nyílik meg. Az adatlapnál a 3 kapcsolódó API-hívás egymás után történik. Ha csak a névnapok vagy a névalakok lekérése hibázik, a többi elérhető adat továbbra is látható marad.

A `/names` és `/search` oldalon a **Következő** és **Előző** gomb működik. Az API `nextPageToken` értékét a munkamenet tárolja, mert ez az API **nem használ hagyományos page=1,2,3 lapozást**.

A `/search` végponthoz a szerver legalább egy valódi keresési szűrőt megkövetel. A `limit` és `fields` önmagukban nem elegendők.

## Projektfájlok

```text
app/
  Http/Controllers/NevController.php   # A 4 webes oldal működése
  Services/MagyarnevekApi.php          # A 6 API-hívás, fejlécek
config/
  magyarnevek.php                      # API URL és .env adatok
routes/
  web.php                              # Webes útvonalak
resources/views/
  layouts/app.blade.php                # Fejléc, menü, lábléc
  names/index.blade.php                # Névlista, szűrők, pontos név keresése
  names/detail.blade.php               # Név részletes adatlapja
  names/search.blade.php               # Összetett keresés
  names/stats.blade.php                # Statisztikák
  partials/name-list.blade.php         # Találatkártyák és lapozó
public/css/app.css                     # Teljes megjelenés
```

## Gyakori hibák

- **401**: hiányzó vagy hibás API-azonosító/kulcs.
- **403**: az ügyfél nincs engedélyezve az adott Origin domainhez.
- **404**: az adott pontos név nem található.
- **429**: a szolgáltató sebességkorlátja; alapértelmezésben 60 kérés/perc / kliens / IP.
- **500 / No application encryption key**: `php artisan key:generate`.
- **CSS nem látszik**: ellenőrizd, hogy a `public/css/app.css` a helyére került-e.
- **Lapozás elveszik**: ne töröld a session állományokat, és használd a lista Előző/Következő gombjait.

Dokumentáció: https://magyarnevek.hu/api-dokumentacio

**Megjegyzés:** A PHP forrásfájlok szintaxisa ellenőrizhető, a csomag Laravel-függőségeket nem tartalmaz. Valódi API-adatokkal történő futtatást internetkapcsolat és az engedélyezett hitelesítés mellett a saját gépeden érdemes kipróbálni.
