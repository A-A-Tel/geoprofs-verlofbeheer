# GeoProfs verlofbeheer

## Projectopzet

Installeer de deps met:
```shell
composer install --dev
npm ci --include=dev
```

Voor het opzetten van de ontwikkelingsomgeving voer je deze commando's uit:
```shell
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```
Voor de productieomgeving:
```shell
cp .env.production.example .env
docker compose down -v
docker compose up -d --wait
php artisan key:generate
php artisan migrate:fresh --seed
```
Let wel op dat het uitvoeren van deze commando's alle data reset!

Je kan het project dan uitvoeren met:
```shell
composer run dev
```

## Format

Met deze commando's kun je de code standaardiseren:
```shell
composer lint
npm run format
npm run lint
```

## Testen

Laravel gebruikt PHPUnit voor testen, deze zijn gemakkelijk uit de voeren met:
```shell
php artisan test
npm run vitest:run
npm run playwright:run
```
