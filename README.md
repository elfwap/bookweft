# Bookweft - Serialized Publishing Platform MVP

A CakePHP-based platform for publishing serialized novels and comics with built-in monetization, ad systems, and AI editorial analytics.

## Features

### Core Features (Phase 1-2)
- 📚 Dual-format content (Novels & Comics)
- 👥 User roles (Reader, Writer, Admin)
- ✍️ Rich-text editor for writers
- 📱 Responsive reader interface
- 🖼️ Bulk image uploader for comics

### Monetization (Phase 3-4)
- 💳 Stripe payment integration
- 🎫 Token-based economy
- 📊 Transaction ledger
- 💰 Writer payout system
- 📺 Ad-to-unlock system

### Analytics & AI (Phase 5)
- 📈 Editorial analytics dashboard
- 🤖 AI-powered chapter analysis
- 📊 Local heuristics (word count, pacing, etc.)
- 🧠 Semantic analysis via LLM

### Safety & Moderation (Phase 6)
- 🛡️ Content reporting system
- 👮 Admin moderation panel
- 🔒 Anti-piracy measures
- 📋 Payout verification

## Quick Start

### Prerequisites
- PHP 8.1+
- MySQL 5.7+
- Composer
- Node.js (optional, for asset management)

### Installation

1. **Clone the repository**
```bash
git clone https://github.com/elfwap/bookweft.git
cd bookweft
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
# Edit .env with your configuration
```

4. **Create database**
```bash
bin/cake migrations migrate
```

5. **Run development server**
```bash
bin/cake server
```

Visit: `http://localhost:8765`

## Project Structure

```
bookweft/
├── src/
│   ├── Controller/       # Application controllers
│   ├── Model/
│   │   ├── Table/       # Database models
│   │   └── Entity/      # Entity classes
│   ├── View/            # Templates
│   ├── Command/         # CLI commands
│   └── View/Helper/     # View helpers
├── config/
│   ├── app.php          # App configuration
│   ├── routes.php       # URL routes
│   └── schema/          # Database migrations
├── tests/               # Test suites
├── webroot/             # Public files (CSS, JS, images)
└── bin/                 # CLI executables
```

## API Endpoints

### Books
- `GET /catalog` - Browse books
- `GET /books/:id` - View book details
- `POST /books` - Create book (writer)
- `PATCH /books/:id` - Update book (writer)

### Chapters
- `GET /chapters/:id/read` - Read chapter
- `GET /chapters/:id/unlock` - Unlock page
- `POST /chapters/:id/purchase` - Purchase chapter
- `POST /chapters` - Create chapter (writer)

### Tokens
- `POST /tokens/purchase` - Buy tokens (Stripe)
- `POST /stripe-webhook` - Stripe webhook
- `GET /token-ledger` - View transaction history

### Admin
- `GET /admin/dashboard` - Admin overview
- `GET /admin/reports` - Content reports
- `GET /admin/payouts` - Payout requests
- `GET /admin/users` - User management

## Database Schema

### Main Tables
- `users` - User accounts (reader, writer, admin)
- `books` - Published books
- `chapters` - Individual chapters
- `chapter_media` - Comic/manga images
- `token_ledgers` - Transaction history
- `chapter_unlocks` - Purchase records
- `payout_requests` - Writer payouts
- `reports` - Content reports
- `chapter_analytics` - AI analysis results
- `ad_impressions` - Ad tracking

## Configuration

### Payment (Stripe)
```php
STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
```

### Cloud Storage
```php
AWS_S3_BUCKET=your-bucket
AWS_S3_KEY=your-key
AWS_S3_SECRET=your-secret
```

### AI Analysis
```php
OPENAI_API_KEY=sk_...
LLM_MODEL=gpt-4o-mini
```

## Development

### Running Tests
```bash
vendor/bin/phpunit
```

### Database Migrations
```bash
# Create migration
bin/cake bake migration CreateUsers

# Run migrations
bin/cake migrations migrate

# Rollback
bin/cake migrations rollback
```

### Background Jobs
```bash
# Run queue worker
bin/cake queue_runner

# Analyze chapter
bin/cake analyze_chapter 1

# Process payouts
bin/cake process_payouts
```

## Deployment

### Production Checklist
- [ ] Set `DEBUG=false` in .env
- [ ] Configure SSL certificate
- [ ] Setup cloud storage (S3/R2)
- [ ] Configure email sending
- [ ] Setup background job worker
- [ ] Configure database backups
- [ ] Setup monitoring/logging

### Docker Deployment
```bash
docker build -t bookweft .
docker run -p 8765:8765 bookweft
```

## Documentation

- [Setup Guide](docs/SETUP.md)
- [API Documentation](docs/API.md)
- [Database Schema](docs/DATABASE.md)
- [Configuration](docs/CONFIG.md)

## Contributing

Contributions are welcome! Please:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

MIT License - see LICENSE file for details

## Support

For issues and questions:
- GitHub Issues: https://github.com/elfwap/bookweft/issues
- Email: support@bookweft.com

## Roadmap

- [x] Phase 1: Core System & Authentication
- [x] Phase 2: Content Creation & Media Delivery
- [ ] Phase 3: Token Economy & Paywall
- [ ] Phase 4: Ad Monetization
- [ ] Phase 5: AI Analytics
- [ ] Phase 6: Admin Dashboard & Launch
