<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Collection\CollectionInterface $books
 */
?>
<div class="container mt-5">
    <h1>Discover Stories</h1>
    <p class="lead">Explore thousands of novels and comics</p>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
            <?= $this->Form->control('genre', [
                'options' => [
                    'romance' => 'Romance',
                    'sci-fi' => 'Science Fiction',
                    'fantasy' => 'Fantasy',
                    'horror' => 'Horror',
                    'mystery' => 'Mystery',
                    'action' => 'Action',
                    'drama' => 'Drama'
                ],
                'empty' => 'All Genres',
                'label' => 'Filter by Genre',
                'class' => 'form-control mb-2'
            ]) ?>
            <?= $this->Form->control('format', [
                'options' => ['novel' => 'Novels', 'comic' => 'Comics'],
                'empty' => 'All Formats',
                'label' => 'Format',
                'class' => 'form-control mb-2'
            ]) ?>
            <?= $this->Form->submit('Filter', ['class' => 'btn btn-primary w-100']) ?>
            <?= $this->Form->end() ?>
        </div>
        <div class="col-md-9">
            <div class="row">
                <?php foreach ($books as $book): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 book-card">
                            <img src="<?= h($book->cover_image ?? 'https://via.placeholder.com/200x300') ?>" class="card-img-top" alt="<?= h($book->title) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= h($book->title) ?></h5>
                                <p class="card-text text-muted"><?= h($book->user->username) ?></p>
                                <p class="card-text small"><?= substr(h($book->description), 0, 100) ?>...</p>
                                <span class="badge bg-primary"><?= ucfirst($book->format) ?></span>
                                <span class="badge bg-info"><?= h($book->genre) ?></span>
                            </div>
                            <div class="card-footer bg-white">
                                <?= $this->Html->link('Read Now', ['action' => 'view', $book->id], ['class' => 'btn btn-sm btn-primary w-100']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?= $this->Paginator->prev('« Previous') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('Next »') ?>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
    .book-card {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>
