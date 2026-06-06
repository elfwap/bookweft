<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Book $book
 */
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1>Create New Book</h1>
            
            <?= $this->Form->create($book, ['class' => 'mt-4']) ?>
            
            <?= $this->Form->control('title', [
                'class' => 'form-control mb-3',
                'placeholder' => 'Enter book title',
                'label' => 'Title'
            ]) ?>
            
            <?= $this->Form->control('description', [
                'type' => 'textarea',
                'class' => 'form-control mb-3',
                'placeholder' => 'Describe your book...',
                'rows' => 4,
                'label' => 'Description'
            ]) ?>
            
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
                'empty' => 'Select a genre',
                'class' => 'form-control mb-3',
                'label' => 'Genre'
            ]) ?>
            
            <?= $this->Form->control('format', [
                'options' => [
                    'novel' => 'Novel (Text)',
                    'comic' => 'Comic (Images)'
                ],
                'class' => 'form-control mb-3',
                'label' => 'Format',
                'id' => 'format-select'
            ]) ?>
            
            <?= $this->Form->control('cover_image', [
                'type' => 'file',
                'accept' => 'image/*',
                'class' => 'form-control mb-3',
                'label' => 'Cover Image',
                'required' => false
            ]) ?>
            
            <div class="mt-3">
                <?= $this->Form->submit('Create Book', ['class' => 'btn btn-primary btn-lg w-100']) ?>
            </div>
            
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
