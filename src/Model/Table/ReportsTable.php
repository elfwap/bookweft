<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class ReportsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('reports');
        $this->setPrimaryKey('id');

        $this->belongsTo('Chapters', [
            'foreignKey' => 'chapter_id',
            'className' => 'Chapters'
        ]);

        $this->belongsTo('Users', [
            'foreignKey' => 'reporter_id',
            'className' => 'Users',
            'propertyName' => 'reporter'
        ]);
    }
}
