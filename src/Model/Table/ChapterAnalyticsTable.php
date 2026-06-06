<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class ChapterAnalyticsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('chapter_analytics');
        $this->setPrimaryKey('id');

        $this->belongsTo('Chapters', [
            'foreignKey' => 'chapter_id',
            'className' => 'Chapters'
        ]);
    }
}
