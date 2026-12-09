# GeoProfs verlofbeheer

## Vereisten

Voor de ontwikkelingsomgeving:
- De laatste versie van Node V24
- PHP 8.5
- composer
- npm

Voor de productieomgeving:
- Alles voor de ontwikkelingsomgeving
- docker
- docker-compose

## Projectopzet

Installeer de afhankelijkheden met:
```shell
composer install
npm install
npx playwright install chromium firefox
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
php artisan key:generate
docker compose down -v
docker compose up -d --wait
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

Laravel gebruikt PHPUnit voor testen. De frontend gebruikt daarvoor Vitest en Playwright.
Deze zijn gemakkelijk uit te voeren met:
```shell
php artisan test
npm run vitest:run
npm run playwright:run
```
Je kunt de laatste twee commando's ook uitvoeren zonder ':run' voor een lichte UI.

## Storybook

We maken ook gebruik van Storybook om onze componenten toegankelijk te houden.
Start Storybook met:
```shell
npm run storybook
```
