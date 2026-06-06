<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class ChapterUnlocksTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('chapter_unlocks');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'className' => 'Users'
        ]);

        $this->belongsTo('Chapters', [
            'foreignKey' => 'chapter_id',
            'className' => 'Chapters'
        ]);
    }
}
