<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Book $book
 */
?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-3">
            <img src="<?= h($book->cover_image ?? 'https://via.placeholder.com/200x300') ?>" class="img-fluid mb-3" alt="<?= h($book->title) ?>">
            <div class="card">
                <div class="card-body">
                    <h5>By <?= h($book->user->username) ?></h5>
                    <p><?= h($book->user->bio) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <h1><?= h($book->title) ?></h1>
            <p class="lead"><?= h($book->description) ?></p>
            
            <div class="mb-3">
                <span class="badge bg-primary"><?= ucfirst($book->format) ?></span>
                <span class="badge bg-info"><?= h($book->genre) ?></span>
            </div>

            <h3>Chapters</h3>
            <div class="list-group">
                <?php if ($book->chapters): ?>
                    <?php foreach ($book->chapters as $chapter): ?>
                        <a href="<?= $this->Url->build(['controller' => 'Chapters', 'action' => 'read', $chapter->id]) ?>" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h5 class="mb-1">Chapter <?= $chapter->chapter_number ?>: <?= h($chapter->title) ?></h5>
                                <small>
                                    <?php if ($chapter->paywall_type === 'premium'): ?>
                                        <span class="badge bg-warning">Premium - <?= $chapter->token_price ?> tokens</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Free</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                            <p class="mb-1 text-muted"><?= number_format($chapter->view_count) ?> views • <?= number_format($chapter->word_count) ?> words</p>
                            <small><?= isset($chapter->published_at) ? $this->Time->timeAgoInWords($chapter->published_at) : 'Not published' ?></small>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">No chapters published yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
