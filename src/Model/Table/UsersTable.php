<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('users');
        $this->setPrimaryKey('id');

        $this->hasMany('Books', [
            'foreignKey' => 'user_id',
            'className' => 'Books'
        ]);

        $this->hasMany('TokenLedgers', [
            'foreignKey' => 'user_id',
            'className' => 'TokenLedgers'
        ]);

        $this->hasMany('ChapterUnlocks', [
            'foreignKey' => 'user_id',
            'className' => 'ChapterUnlocks'
        ]);

        $this->hasMany('PayoutRequests', [
            'foreignKey' => 'user_id',
            'className' => 'PayoutRequests'
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonEmpty('email', 'Email is required')
            ->email('email', false, 'Please provide a valid email')
            ->nonEmpty('username', 'Username is required')
            ->minLength('password', 8, 'Password must be at least 8 characters')
            ->requirePresence('role', false);

        return $validator;
    }

    public function beforeSave(\Cake\Event\EventInterface $event)
    {
        $entity = $event->getData('entity');

        if ($entity->isNew() || $entity->isDirty('password')) {
            $entity->password = password_hash($entity->password, PASSWORD_BCRYPT);
        }

        return true;
    }

    public function getTokenBalance($userId)
    {
        $user = $this->findById($userId)->first();
        return $user->token_balance ?? 0;
    }

    public function addTokens($userId, $amount, $transactionType, $description = null)
    {
        $user = $this->findById($userId)->first();
        if (!$user) {
            return false;
        }

        $newBalance = $user->token_balance + $amount;
        $user->token_balance = max(0, $newBalance);

        if ($this->save($user)) {
            // Log to ledger
            $ledgersTable = $this->getTableLocator()->get('TokenLedgers');
            $ledgersTable->save($ledgersTable->newEntity([
                'user_id' => $userId,
                'transaction_type' => $transactionType,
                'amount' => $amount,
                'balance_after' => $user->token_balance,
                'description' => $description
            ]));
            return true;
        }
        return false;
    }

    public function deductTokens($userId, $amount, $description = null)
    {
        return $this->addTokens($userId, -$amount, 'spent', $description);
    }
}
