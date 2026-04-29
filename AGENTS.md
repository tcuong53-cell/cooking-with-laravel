# AI Agent Instructions for "Cooking with Laravel"

Welcome! You are assisting in the development of **Cooking with Laravel**, a recipe management web application built to collect, store, and share recipes. 

Please adhere to the following rules, context, and best practices when working on this repository.

## 1. Project Context & Tech Stack
- **Backend:** Laravel 12 (PHP 8.4)
- **Frontend:** Vue.js 3, Inertia.js, Tailwind CSS
- **Development Environment:** Docker via Laravel Sail

## 2. Command Execution (Crucial)
The development environment runs inside a Docker container using Laravel Sail. You **must** prefix all PHP, Composer, and NPM commands with `./vendor/bin/sail` to ensure they run inside the container. 

**Examples:**
```bash
# Correct
./vendor/bin/sail artisan route:list
./vendor/bin/sail composer require some/package
./vendor/bin/sail npm run dev

# Incorrect (DO NOT DO THIS)
php artisan route:list
composer require some/package
npm run dev
```

## 3. Code Style & Comments
- **No Unnecessary Comments:** Never include comments in the code unless absolutely necessary. If you feel the need to add a comment explaining what the code does, stop and consider if the code can be refactored to be self-explanatory (e.g., better variable/method names).
- Example of what to avoid:
  ```css
  .flash-success {
      background-color: #e6ffed; /* Light green */
      color: #2d764a; /* Darker green */
  }
  ```
  *Reason: These comments add no value and become a maintenance burden if the colors are changed.*

## 4. Key Workflows
- **Recipe Import:** The app heavily uses advanced recipe importing (Schema.org, Firecrawl, OpenAI). Be aware of the `brick/structured-data` and `openai-php/client` packages in use.
- **Frontend Assets:** We use Vite. For building assets locally, use `./vendor/bin/sail npm run dev` or `./vendor/bin/sail npm run build`.

## 5. Deployment
- The project uses [Deployer](https://deployer.org/). The configuration is in `deploy.php`.
- Symlinking storage is necessary after the first deployment (`php artisan storage:link`).

## 6. Testing & URLs
- The website is reachable and testable locally via [http://localhost:81/](http://localhost:81/).
- To test translations and localized domains, you can use:
  - English: [http://savedflavors.local.com:81/](http://savedflavors.local.com:81/)
  - Dutch: [http://savedflavors.local.nl:81/](http://savedflavors.local.nl:81/)
