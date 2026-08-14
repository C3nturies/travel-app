# Travel Booking App

Ovaj projekt izrađen je u svrhu završnog rada na temu optimizacije performansi web sučelja u web aplikacijama. Aplikacija prikazuje turističke destinacije, detalje putovanja i obrazac za rezervaciju, uz implementirane optimizacije slika, CSS-a, JavaScripta i dohvaćanja podataka.

Projekt je napravljen pomoću Laravela, Bladea, Vue 3 komponenti, Vitea, SCSS-a, Bootstrapa i MySQL baze podataka.

## Preduvjeti

Za lokalno pokretanje projekta potrebno je imati:

```txt
Laragon ili slično lokalno razvojno okruženje
PHP 8.3
Apache
MySQL
Composer
Node.js i npm
```

Preporučeno je projekt smjestiti u Laragon `www` direktorij, npr.:

```txt
C:\laragon\www\travel-booking-app
```

Ako Laragon koristi virtual hostove, aplikacija se može otvoriti preko adrese:

```txt
http://travel-booking-app.test
```

Ako se koristi drugi naziv foldera, adresa će ovisiti o nazivu tog foldera.

## Pokretanje projekta

Nakon kloniranja repozitorija potrebno je ući u folder projekta:

```bash
cd C:\laragon\www\travel-booking-app
```

Zatim instalirati PHP i JavaScript dependencyje:

```bash
composer install
npm install
```

Nakon toga treba napraviti `.env` datoteku iz primjera:

```bash
copy .env.example .env
```

U `.env` datoteci potrebno je postaviti podatke za bazu podataka. Primjer za Laragon:

```env
APP_NAME="Travel Booking App"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://travel-booking-app.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=travel_booking_app
DB_USERNAME=root
DB_PASSWORD=
```

Zatim treba generirati aplikacijski ključ:

```bash
php artisan key:generate
```

U MySQL-u je potrebno kreirati praznu bazu podataka s nazivom koji je naveden u `.env` datoteci, npr.:

```txt
travel_booking_app
```

Nakon toga pokreću se migracije, seederi i produkcijski frontend build:

```bash
php artisan migrate
php artisan db:seed
npm run build
php artisan optimize:clear
```

Nakon uspješnog izvođenja naredbi aplikacija se može otvoriti u pregledniku.

## Napomena o podacima i slikama

Seederi stvaraju početne podatke potrebne za rad aplikacije, uključujući destinacije i galerijske slike. Slike se nalaze u direktoriju:

```txt
public/images
```

Taj direktorij mora biti prisutan u projektu jer se slike koriste na početnoj stranici, stranici destinacija i stranici detalja pojedine destinacije.

Ako se projekt pokreće iz svježe kloniranog repozitorija, preporučeni redoslijed je:

```bash
composer install
npm install
php artisan migrate
php artisan db:seed
npm run build
php artisan optimize:clear
```

## Česti problemi

Ako se nakon promjene `.env` datoteke aplikacija ponaša kao da koristi stare postavke, potrebno je pokrenuti:

```bash
php artisan optimize:clear
```

Ako se pojavi greška vezana uz Vite manifest ili frontend datoteke, potrebno je ponovno pokrenuti:

```bash
npm run build
php artisan optimize:clear
```

Ako se stranice poput `/destinations` ne otvaraju u Laragonu, projekt ne treba otvarati preko `/public` poddirektorija. Umjesto toga treba koristiti Laragon virtual host, npr.:

```txt
http://travel-booking-app.test
```

ili pokrenuti Laravel preko naredbe:

```bash
php artisan serve
```

## Završna napomena

Projekt je namijenjen za demonstraciju funkcionalnosti i optimizacija u sklopu završnog rada. Nije namijenjen za stvarnu produkcijsku upotrebu bez dodatnih sigurnosnih, administracijskih i infrastrukturnih dorada.


The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
