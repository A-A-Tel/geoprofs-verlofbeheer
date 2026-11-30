# GeoProfs verlofbeheer

## Projectopzet

Installeer de deps met:
```shell
composer install --dev
npm install --include=dev
```

Voor het opzetten van de ontwikkelingsomgeving voer je deze commando's uit:
```shell
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```
Voor productieomgeving:
```shell
cp .env.production.example .env
docker compose down -v
docker compose up -d
php artisan key:generate
php artisan migrate:fresh --seed
```

Je kan het project uitvoeren met:
```shell
composer run dev
```

## Format

Met deze commando's kun je de code standaardiseren.

PHP:
```shell
php ./vendor/bin/pint
```
React:
```shell
npm run format
npm run lint
```

## Testen

Met deze commando kun je testen uitvoeren

### Laravel
Laravel gebruikt PHPUnit voor testen, deze zijn gemakkelijk uit de voeren met:
```shell
php artisan test
```
