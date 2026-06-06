<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title mb-4">Create Account</h1>
                    
                    <?= $this->Form->create($user) ?>
                    
                    <div class="form-group mb-3">
                        <?= $this->Form->label('email', 'Email') ?>
                        <?= $this->Form->control('email', [
                            'type' => 'email',
                            'class' => 'form-control',
                            'placeholder' => 'your@email.com',
                            'required' => true
                        ]) ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <?= $this->Form->label('username', 'Username') ?>
                        <?= $this->Form->control('username', [
                            'class' => 'form-control',
                            'placeholder' => 'Choose a username',
                            'required' => true
                        ]) ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <?= $this->Form->label('password', 'Password') ?>
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'class' => 'form-control',
                            'placeholder' => 'Minimum 8 characters',
                            'required' => true
                        ]) ?>
                    </div>
                    
                    <div class="form-group mb-3">
                        <?= $this->Form->label('role', 'Account Type') ?>
                        <?= $this->Form->control('role', [
                            'options' => [
                                'reader' => 'Reader - Discover and read stories',
                                'writer' => 'Writer - Publish your stories'
                            ],
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    
                    <?= $this->Form->submit('Sign Up', ['class' => 'btn btn-primary btn-lg w-100']) ?>
                    
                    <?= $this->Form->end() ?>
                    
                    <hr>
                    
                    <p class="text-center mt-3">
                        Already have an account? <?= $this->Html->link('Log in', ['action' => 'login']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
