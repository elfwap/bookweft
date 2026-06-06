<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title mb-4">Log In</h1>
                    
                    <?= $this->Form->create() ?>
                    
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
                        <?= $this->Form->label('password', 'Password') ?>
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'class' => 'form-control',
                            'placeholder' => 'Your password',
                            'required' => true
                        ]) ?>
                    </div>
                    
                    <?= $this->Form->submit('Log In', ['class' => 'btn btn-primary btn-lg w-100']) ?>
                    
                    <?= $this->Form->end() ?>
                    
                    <hr>
                    
                    <p class="text-center mt-3">
                        Don't have an account? <?= $this->Html->link('Sign up', ['action' => 'register']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
