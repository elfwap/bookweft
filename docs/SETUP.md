# Bookweft - Setup Guide

## Prerequisites

- PHP 8.1 or higher
- MySQL 5.7 or higher
- Composer
- Git

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/elfwap/bookweft.git
cd bookweft
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Edit `.env` and configure:
- `DATABASE_URL` - MySQL connection
- `STRIPE_PUBLIC_KEY` and `STRIPE_SECRET_KEY`
- `OPENAI_API_KEY`
- `AWS_S3_*` credentials

### 4. Create Database

```bash
bin/cake migrations migrate
```

### 5. Run Development Server

```bash
bin/cake server
```

Visit: `http://localhost:8765`

## Configuration

### Stripe Setup

1. Create account at https://stripe.com
2. Get API keys from Dashboard
3. Set webhook endpoint to `https://yourapp.com/stripe-webhook`
4. Update `.env` with keys

### AWS S3 Setup

1. Create S3 bucket
2. Create IAM user with S3 access
3. Get access key and secret
4. Update `.env` with credentials

### OpenAI Setup

1. Create account at https://openai.com
2. Generate API key
3. Update `.env` with `OPENAI_API_KEY`

## Database Migration

### Create Migration

```bash
bin/cake bake migration CreateMyTable
```

### Run Migrations

```bash
bin/cake migrations migrate
```

### Rollback

```bash
bin/cake migrations rollback
```

## Testing

```bash
vendor/bin/phpunit
```

## Deployment

### Production Checklist

- [ ] Update `.env` with production values
- [ ] Set `DEBUG=false`
- [ ] Configure SSL certificate
- [ ] Setup cloud storage
- [ ] Configure email
- [ ] Setup background job worker
- [ ] Configure database backups
- [ ] Setup monitoring

### Deploy with Git

```bash
git push production main
```

## Troubleshooting

### Database Connection Error

- Check `DATABASE_URL` in `.env`
- Ensure MySQL is running
- Verify database exists

### Payment Not Working

- Check Stripe keys
- Verify webhook endpoint
- Check logs for errors

### AI Analysis Failing

- Verify `OPENAI_API_KEY`
- Check rate limits
- Test API connectivity

## Support

For issues: support@bookweft.com
