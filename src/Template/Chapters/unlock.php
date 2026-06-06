<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Chapter $chapter
 * @var int $userTokens
 * @var bool $canAfford
 */
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h1 class="mb-3">🔒 Premium Chapter</h1>
                    <h3><?= h($chapter->title) ?></h3>
                    <p class="text-muted">Chapter <?= $chapter->chapter_number ?></p>
                    
                    <hr>
                    
                    <h2 class="mb-4"><?= $chapter->token_price ?> <span class="h5">Tokens</span></h2>
                    
                    <div class="mb-4">
                        <p class="lead">Your Balance: <strong class="<?= $canAfford ? 'text-success' : 'text-danger' ?>"><?= $userTokens ?> Tokens</strong></p>
                    </div>
                    
                    <?php if ($canAfford): ?>
                        <button class="btn btn-lg btn-primary w-100 mb-2" id="purchase-btn">
                            Unlock with <?= $chapter->token_price ?> Tokens
                        </button>
                    <?php else: ?>
                        <div class="alert alert-warning mb-3">
                            You need <?= ($chapter->token_price - $userTokens) ?> more tokens to unlock this chapter.
                        </div>
                        <?= $this->Html->link('Buy Tokens', ['controller' => 'Tokens', 'action' => 'shop'], ['class' => 'btn btn-lg btn-success w-100 mb-2']) ?>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <small class="text-muted">OR</small>
                    </div>
                    
                    <button class="btn btn-outline-secondary w-100 mb-2" id="watch-ad-btn">
                        👁️ Watch Ad to Unlock
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('purchase-btn').addEventListener('click', function() {
        fetch('<?= $this->Url->build(['controller' => 'Chapters', 'action' => 'purchaseChapter', $chapter->id]) ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '<?= $this->Url->build(['action' => 'read', $chapter->id]) ?>';
            }
        })
        .catch(error => console.error('Error:', error));
    });
    
    document.getElementById('watch-ad-btn').addEventListener('click', function() {
        alert('Ad feature coming soon!');
    });
</script>
