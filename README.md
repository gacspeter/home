# Műhely

A Rust projekt PHP 8.4 és Laravel 12 alapú változata: zárt felhasználói belépés, dashboard, valamint felhasználónként tárolt, eseményalapú befektetési portfólió.

## Indítás

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan user:create
php artisan serve
```

Portfólió importálása meglévő, üres felhasználói fiókba:

```sh
php artisan portfolio:import FELHASZNALONEV < portfolio.csv
```

A portfólió mentése verziószámmal védett; az elavult módosítások ütközést adnak vissza, és nem írják felül a frissebb adatokat. A CSV-fájl formátumát a portfólió felület ellenőrzi mentés előtt és az import parancs is.

## Tesztek

```sh
php artisan test
```
