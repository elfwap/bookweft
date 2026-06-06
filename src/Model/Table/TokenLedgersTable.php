<?php
namespace App\Model\Table;

use Cake\ORM\Table;

class TokenLedgersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('token_ledgers');
        $this->setPrimaryKey('id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'className' => 'Users'
        ]);
    }

    public function getUserLedger($userId, $limit = 50)
    {
        return $this->find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => 'DESC'])
            ->limit($limit)
            ->toArray();
    }

    public function getTotalEarned($userId)
    {
        $result = $this->find()
            ->select(['total' => 'SUM(amount)'])
            ->where([
                'user_id' => $userId,
                'transaction_type IN' => ['earned', 'purchase']
            ])
            ->first();

        return $result->total ?? 0;
    }

    public function getTotalSpent($userId)
    {
        $result = $this->find()
            ->select(['total' => 'SUM(amount)'])
            ->where([
                'user_id' => $userId,
                'transaction_type' => 'spent'
            ])
            ->first();

        return $result->total ?? 0;
    }
}
