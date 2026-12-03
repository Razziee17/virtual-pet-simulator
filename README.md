# Moss & Moon

Moss & Moon is an original mixed-pet collection and care game built with Laravel. Its longer-term direction is an island-and-habitat progression loop, with original creatures, eggs, and art. The web app is the first platform; its PostgreSQL-backed Laravel models and services are intended to support the mobile API in a later phase.

## Current gameplay

- Register and sign in to a persistent player account.
- Adopt one of three themed eggs, each with its own possible hatchlings.
- Rotate the original 3D-style egg model by dragging and tap it to see it react.
- Warm, clean, and comfort eggs to build care stats and hatching progress.
- Hatch an egg after five care actions and when each care need is at least 70%.
- Review adopted eggs, care levels, progress, and hatched companions in your garden.
- Choose a cozy cage or a leash for each hatched pet, and switch between them anytime.
- Feed, clean, play with, and let hatched pets rest; their needs change as game time passes.

## Local setup

Requirements: PHP 8.3+, Composer, and PostgreSQL.

1. Install PHP dependencies:

   ```powershell
   composer install
   ```

2. Create the local environment file if needed:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Create a PostgreSQL database named `virtual_pet_simulator`. Set `DB_USERNAME` and `DB_PASSWORD` in `.env` to a PostgreSQL role that can access it.

4. Create the schema and starter egg types:

   ```powershell
   php artisan migrate --seed
   ```

5. Start the web app:

   ```powershell
   php artisan serve
   ```

Open `http://localhost:8000`. Automated tests use an isolated in-memory SQLite connection and do not require a local PostgreSQL password.

## Development status

The current web gameplay slice includes authentication, egg adoption and hatching, pet placement, and basic pet care with elapsed-time needs. Illness and treatment, weather, mini-games, the shop, achievements, administration, REST API endpoints, and the Expo client remain future work.
