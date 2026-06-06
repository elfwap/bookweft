<?php
/**
 * @var \App\View\AppView $this
 * @var array $ledger
 */
?>
<div class="container mt-5">
    <h1 class="mb-4">Token Ledger</h1>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <p class="text-muted">Current Balance</p>
                    <h2 class="text-primary"><?= $this->request->getAttribute('identity')->token_balance ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Transaction History</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance After</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ledger as $transaction): ?>
                        <tr>
                            <td><?= $this->Time->format($transaction->created_at, 'MMM dd, yyyy HH:mm') ?></td>
                            <td>
                                <?php
                                    $badgeClass = match($transaction->transaction_type) {
                                        'purchase' => 'bg-info',
                                        'earned' => 'bg-success',
                                        'spent' => 'bg-warning',
                                        'refund' => 'bg-secondary',
                                        'payout' => 'bg-danger',
                                        default => 'bg-light'
                                    };
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= ucfirst($transaction->transaction_type) ?></span>
                            </td>
                            <td class="<?= $transaction->amount > 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $transaction->amount > 0 ? '+' : '' ?><?= $transaction->amount ?>
                            </td>
                            <td><strong><?= $transaction->balance_after ?></strong></td>
                            <td><?= h($transaction->description) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
