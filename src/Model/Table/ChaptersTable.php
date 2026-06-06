<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ChaptersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('chapters');
        $this->setPrimaryKey('id');

        $this->belongsTo('Books', [
            'foreignKey' => 'book_id',
            'className' => 'Books'
        ]);

        $this->hasMany('ChapterMedia', [
            'foreignKey' => 'chapter_id',
            'className' => 'ChapterMedia'
        ]);

        $this->hasMany('ChapterUnlocks', [
            'foreignKey' => 'chapter_id',
            'className' => 'ChapterUnlocks'
        ]);

        $this->hasOne('ChapterAnalytics', [
            'foreignKey' => 'chapter_id',
            'className' => 'ChapterAnalytics'
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonEmpty('title', 'Title is required')
            ->nonEmpty('book_id', 'Book is required');

        return $validator;
    }

    public function isUnlockedForUser($chapterId, $userId)
    {
        if ($this->isPremium($chapterId)) {
            $unlock = $this->ChapterUnlocks->findByChapterIdAndUserId($chapterId, $userId)->first();
            return (bool) $unlock;
        }
        return true;
    }

    public function isPremium($chapterId)
    {
        $chapter = $this->findById($chapterId)->first();
        return $chapter && $chapter->paywall_type === 'premium';
    }

    public function calculateWordCount($content)
    {
        return str_word_count(strip_tags($content));
    }

    public function calculateSentenceCount($content)
    {
        $text = strip_tags($content);
        return substr_count($text, '.') + substr_count($text, '!') + substr_count($text, '?');
    }
}
