# Replyo

Replyo is an AI-powered SaaS web application that automates customer review handling.

## What Replyo does

- Accepts incoming reviews (MVP simulation)
- Detects sentiment with OpenAI (`positive`, `neutral`, `negative`)
- Calculates confidence score (`0-100`)
- Generates short Dutch replies based on a company tone of voice
- Auto-posts safe replies
- Sends risky reviews to manual approval

## Tech stack

- Laravel 13
- Blade + Bootstrap 5
- MySQL
- Laravel Breeze authentication
- Laravel Queues (database driver)
- Laravel Scheduler (cron)
- OpenAI API (`openai-php/laravel`)

## Main features

- Multi-tenant ownership isolation: users can only access their own companies and reviews
- Company management (tone of voice + auto-reply toggle)
- Review management:
  - create simulated reviews
  - generate AI replies manually
  - approve and post
  - edit generated reply
- Dashboard stats:
  - total reviews
  - pending reviews
  - auto-posted reviews
- Queue-driven review processing (`ProcessReviewJob`)
- Scheduler command running every minute (`app:process-new-reviews`)
- Posting simulation service with structured logs (`ReplyPosterService`)

## Environment setup

1. Install dependencies

```bash
composer install
npm install
```

2. Copy environment file

```bash
cp .env.example .env
```

3. Configure environment values in `.env`

```dotenv
APP_NAME=Replyo
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=replyo
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
OPENAI_API_KEY=your_openai_api_key
OPENAI_MODEL=gpt-4o-mini
```

4. Generate app key

```bash
php artisan key:generate
```

5. Run database migrations

```bash
php artisan migrate
```

6. Build frontend assets

```bash
npm run build
```

7. (Optional) Seed demo data

```bash
php artisan db:seed
```

## Running Replyo locally

Run these in separate terminals:

```bash
php artisan serve
php artisan queue:work
```

Scheduler for local/dev testing:

```bash
php artisan schedule:work
```

## Production scheduler (cron)

Add this cron entry:

```cron
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Automation flow

1. New review is stored with status `new`
2. Scheduler dispatches `ProcessReviewJob`
3. Job:
   - detects sentiment
   - gets confidence score
   - generates Dutch reply
4. Decision:
   - if sentiment is `positive`
   - and confidence is `>= 80`
   - and company has `auto_reply_enabled = true`
     - then reply is auto-posted (`status=posted`, `posted_at` set)
   - else review moves to `pending` for approval

## Test suite

```bash
php artisan test
```
