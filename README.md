# Paw & Hatch

Paw & Hatch is an original virtual pet care game built with Laravel. Players care for one mysterious egg at a time and discover a randomly selected real-animal companion only after it hatches. The web app is the first platform; its PostgreSQL-backed Laravel models and services are intended to support the mobile API in a later phase.

## Current gameplay

- Register and sign in to a persistent player account.
- Receive one free egg on sign-up; a random dog, cat, rabbit, or bird appears only when it hatches. Birds have a 10% hatch chance, and each pet gets a random coat color.
- Rotate the interactive 3D egg model by dragging and tap it to see it react.
- Warm, clean, and comfort eggs to build care stats and hatching progress.
- Hatch an egg after five care actions and when each care need is at least 70%.
- Eggs left without care for 24 hours rot. Replacement eggs cost 500 coins.
- Review egg care, progress, and interactive Three.js pet models in your pet home.
- Choose a cozy cage or a leash for each hatched pet, and switch between them anytime.
- Feed, clean, play with, and let hatched pets rest; fur and feather detail, soft shadows, idle motion, and care-action animations play in the pet home.
- Give a living pet a custom name; its chosen name is saved to its profile and carried into its memorial.
- Start with three food portions and two medicine doses; feeding uses one portion. Play four mini-games to earn coins and buy more food or medicine in the pet shop.
- Pets left without care for 24 hours pass away; their names and passing dates are remembered in an interactive 3D grave.
- Neglect can cause Tummy Trouble or Skin Irritation; symptoms appear in the garden and treatment consumes medicine from the player's starter supply.
- Play Treat Shuffle and Pet Trivia to earn coins toward replacement eggs.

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

The current web gameplay slice includes authentication, one active egg or pet per player, egg rot and pet-death timers, a coin-based replacement egg economy, two playable mini-games, egg adoption and hatching, pet placement and care, elapsed-time needs, action animations, and basic illness treatment using a limited starter medicine supply. Dynamic weather, a replenishable shop and inventory, achievements, administration, REST API endpoints, and the Expo client remain future work. Pet models, memorial graves, and the hatch sequence use procedural Three.js geometry with generated surface textures; they are stylized models rather than photo-scanned assets.
