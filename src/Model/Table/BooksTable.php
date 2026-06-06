<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class BooksTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('books');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'className' => 'Users'
        ]);

        $this->hasMany('Chapters', [
            'foreignKey' => 'book_id',
            'className' => 'Chapters'
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonEmpty('title', 'Title is required')
            ->minLength('title', 3, 'Title must be at least 3 characters')
            ->nonEmpty('format', 'Format is required')
            ->inList('format', ['novel', 'comic'], 'Format must be novel or comic');

        return $validator;
    }

    public function getPublishedChapters($bookId)
    {
        return $this->Chapters->find()
            ->where(['book_id' => $bookId, 'status' => 'published'])
            ->orderBy(['chapter_number' => 'ASC'])
            ->toArray();
    }
}
