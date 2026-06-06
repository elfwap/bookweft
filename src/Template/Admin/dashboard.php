<?php
/**
 * @var \App\View\AppView $this
 * @var array $stats
 */
?>
<div class="container-fluid mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Admin Dashboard</h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Users</h6>
                    <h2 class="text-primary"><?= $stats['total_users'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Active Writers</h6>
                    <h2 class="text-success"><?= $stats['total_writers'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Published Books</h6>
                    <h2 class="text-info"><?= $stats['total_books'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Pending Reports</h6>
                    <h2 class="text-warning"><?= $stats['pending_reports'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <?= $this->Html->link('Review Reports', ['action' => 'reports'], ['class' => 'btn btn-warning']) ?>
                    <?= $this->Html->link('Approve Payouts', ['action' => 'payouts'], ['class' => 'btn btn-success']) ?>
                    <?= $this->Html->link('Manage Users', ['action' => 'users'], ['class' => 'btn btn-info']) ?>
                    <?= $this->Html->link('System Settings', ['action' => 'settings'], ['class' => 'btn btn-secondary']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
