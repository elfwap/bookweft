<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class InitialSchema extends AbstractMigration
{
    public function change(): void
    {
        // Users table
        $this->table('users')
            ->addColumn('email', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('username', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('role', 'enum', ['values' => ['reader', 'writer', 'admin'], 'default' => 'reader'])
            ->addColumn('status', 'enum', ['values' => ['active', 'suspended', 'banned'], 'default' => 'active'])
            ->addColumn('token_balance', 'integer', ['default' => 0])
            ->addColumn('earned_tokens', 'integer', ['default' => 0])
            ->addColumn('profile_pic', 'string', ['null' => true])
            ->addColumn('bio', 'text', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addIndex(['email'], ['unique' => true])
            ->addIndex(['username'], ['unique' => true])
            ->create();

        // Books table
        $this->table('books')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('genre', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('cover_image', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('format', 'enum', ['values' => ['novel', 'comic'], 'null' => false])
            ->addColumn('status', 'enum', ['values' => ['draft', 'published', 'archived'], 'default' => 'draft'])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->create();

        // Chapters table
        $this->table('chapters')
            ->addColumn('book_id', 'integer', ['null' => false])
            ->addColumn('chapter_number', 'integer', ['null' => false])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('content', 'longtext', ['null' => true])
            ->addColumn('paywall_type', 'enum', ['values' => ['free', 'premium'], 'default' => 'free'])
            ->addColumn('token_price', 'integer', ['default' => 0])
            ->addColumn('status', 'enum', ['values' => ['draft', 'scheduled', 'published'], 'default' => 'draft'])
            ->addColumn('scheduled_at', 'datetime', ['null' => true])
            ->addColumn('view_count', 'integer', ['default' => 0])
            ->addColumn('word_count', 'integer', ['default' => 0])
            ->addColumn('published_at', 'timestamp', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('book_id', 'books', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['book_id', 'chapter_number'], ['unique' => true])
            ->create();

        // Chapter media
        $this->table('chapter_media')
            ->addColumn('chapter_id', 'integer', ['null' => false])
            ->addColumn('media_url', 'string', ['limit' => 500, 'null' => false])
            ->addColumn('media_order', 'integer', ['null' => false])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('chapter_id', 'chapters', 'id', ['delete' => 'CASCADE'])
            ->create();

        // Token ledger
        $this->table('token_ledgers')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('transaction_type', 'enum', ['values' => ['purchase', 'earned', 'spent', 'refund', 'payout'], 'null' => false])
            ->addColumn('amount', 'integer', ['null' => false])
            ->addColumn('balance_after', 'integer', ['null' => false])
            ->addColumn('reference_id', 'integer', ['null' => true])
            ->addColumn('reference_type', 'string', ['limit' => 50, 'null' => true])
            ->addColumn('description', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['user_id', 'created_at'])
            ->create();

        // Chapter unlocks
        $this->table('chapter_unlocks')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('chapter_id', 'integer', ['null' => false])
            ->addColumn('unlock_method', 'enum', ['values' => ['purchased', 'ad_watched', 'free'], 'null' => false])
            ->addColumn('unlocked_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->addForeignKey('chapter_id', 'chapters', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['user_id', 'chapter_id'], ['unique' => true])
            ->create();

        // Payout requests
        $this->table('payout_requests')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('amount_tokens', 'integer', ['null' => false])
            ->addColumn('amount_usd', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => true])
            ->addColumn('status', 'enum', ['values' => ['pending', 'approved', 'paid', 'rejected'], 'default' => 'pending'])
            ->addColumn('stripe_payout_id', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('requested_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('processed_at', 'timestamp', ['null' => true])
            ->addColumn('notes', 'text', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->create();

        // Reports
        $this->table('reports')
            ->addColumn('chapter_id', 'integer', ['null' => false])
            ->addColumn('reporter_id', 'integer', ['null' => false])
            ->addColumn('reason', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'longtext', ['null' => true])
            ->addColumn('status', 'enum', ['values' => ['pending', 'reviewed', 'resolved', 'dismissed'], 'default' => 'pending'])
            ->addColumn('admin_notes', 'text', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('chapter_id', 'chapters', 'id', ['delete' => 'CASCADE'])
            ->addForeignKey('reporter_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->create();

        // Chapter analytics
        $this->table('chapter_analytics')
            ->addColumn('chapter_id', 'integer', ['null' => false])
            ->addColumn('word_count', 'integer', ['null' => true])
            ->addColumn('sentence_count', 'integer', ['null' => true])
            ->addColumn('avg_sentence_length', 'decimal', ['precision' => 5, 'scale' => 2, 'null' => true])
            ->addColumn('dialogue_density', 'decimal', ['precision' => 5, 'scale' => 2, 'null' => true])
            ->addColumn('action_density', 'decimal', ['precision' => 5, 'scale' => 2, 'null' => true])
            ->addColumn('hook_score', 'integer', ['null' => true])
            ->addColumn('emotional_density', 'integer', ['null' => true])
            ->addColumn('pacing_score', 'integer', ['null' => true])
            ->addColumn('genre_compatibility', 'integer', ['null' => true])
            ->addColumn('ai_analysis', 'json', ['null' => true])
            ->addColumn('analyzed_at', 'timestamp', ['null' => true])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('chapter_id', 'chapters', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['chapter_id'], ['unique' => true])
            ->create();

        // Ad impressions
        $this->table('ad_impressions')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('ad_network', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('ad_id', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('impression_type', 'enum', ['values' => ['viewed', 'clicked', 'completed'], 'null' => false])
            ->addColumn('tokens_earned', 'integer', ['default' => 0])
            ->addColumn('verified', 'boolean', ['default' => false])
            ->addColumn('created_at', 'timestamp', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
            ->addIndex(['user_id', 'created_at'])
            ->create();
    }
}
