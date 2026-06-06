<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Chapter $chapter
 * @var bool $isUnlocked
 */
?>
<div class="reading-container" id="reading-container" oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
    <div class="container-fluid mt-4 mb-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="reading-controls mb-4 p-3 bg-light rounded">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <button class="btn btn-sm btn-outline-secondary" id="text-decrease">A-</button>
                            <button class="btn btn-sm btn-outline-secondary" id="text-reset">A</button>
                            <button class="btn btn-sm btn-outline-secondary" id="text-increase">A+</button>
                        </div>
                        <div class="col-md-4 text-center">
                            <select class="form-control form-control-sm" id="theme-select">
                                <option value="light">Light Theme</option>
                                <option value="dark">Dark Theme</option>
                                <option value="sepia">Sepia Theme</option>
                            </select>
                        </div>
                        <div class="col-md-4 text-end">
                            <select class="form-control form-control-sm" id="font-select">
                                <option value="serif">Serif Font</option>
                                <option value="sans-serif">Sans-Serif Font</option>
                                <option value="monospace">Monospace Font</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="chapter-header mb-5">
                    <h1><?= h($chapter->title) ?></h1>
                    <p class="text-muted">
                        <?= h($chapter->book->title) ?> • Chapter <?= $chapter->chapter_number ?>
                    </p>
                    <hr>
                </div>

                <div class="chapter-content" id="chapter-content" style="font-size: 16px; line-height: 1.8;">
                    <?= $chapter->content ?>
                </div>

                <div class="chapter-navigation mt-5 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <?php if ($chapter->chapter_number > 1): ?>
                                <?= $this->Html->link('← Previous Chapter', '#', ['class' => 'btn btn-outline-primary w-100']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 text-end">
                            <?= $this->Html->link('Next Chapter →', '#', ['class' => 'btn btn-outline-primary w-100']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .reading-container.dark-theme {
        background-color: #1a1a1a;
        color: #e0e0e0;
    }
    .reading-container.sepia-theme {
        background-color: #f4ecd8;
        color: #3a3a3a;
    }
    #chapter-content {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('reading-container');
        const content = document.getElementById('chapter-content');
        const themeSelect = document.getElementById('theme-select');
        const fontSelect = document.getElementById('font-select');
        const textIncrease = document.getElementById('text-increase');
        const textDecrease = document.getElementById('text-decrease');
        const textReset = document.getElementById('text-reset');

        let currentSize = 16;
        const minSize = 12;
        const maxSize = 24;

        const savedTheme = localStorage.getItem('reading-theme') || 'light';
        const savedFont = localStorage.getItem('reading-font') || 'serif';
        const savedSize = parseInt(localStorage.getItem('reading-size')) || 16;

        themeSelect.value = savedTheme;
        fontSelect.value = savedFont;
        currentSize = savedSize;

        applyTheme(savedTheme);
        applyFont(savedFont);
        if (content) content.style.fontSize = currentSize + 'px';

        themeSelect.addEventListener('change', function() {
            applyTheme(this.value);
            localStorage.setItem('reading-theme', this.value);
        });

        fontSelect.addEventListener('change', function() {
            applyFont(this.value);
            localStorage.setItem('reading-font', this.value);
        });

        textIncrease.addEventListener('click', function() {
            if (currentSize < maxSize) {
                currentSize += 2;
                if (content) content.style.fontSize = currentSize + 'px';
                localStorage.setItem('reading-size', currentSize);
            }
        });

        textDecrease.addEventListener('click', function() {
            if (currentSize > minSize) {
                currentSize -= 2;
                if (content) content.style.fontSize = currentSize + 'px';
                localStorage.setItem('reading-size', currentSize);
            }
        });

        textReset.addEventListener('click', function() {
            currentSize = 16;
            if (content) content.style.fontSize = currentSize + 'px';
            localStorage.setItem('reading-size', currentSize);
        });

        function applyTheme(theme) {
            container.classList.remove('dark-theme', 'sepia-theme');
            if (theme === 'dark') {
                container.classList.add('dark-theme');
            } else if (theme === 'sepia') {
                container.classList.add('sepia-theme');
            }
        }

        function applyFont(font) {
            if (content) {
                content.style.fontFamily = font === 'serif' ? 'Georgia, serif' : 
                                          font === 'sans-serif' ? 'Arial, sans-serif' : 
                                          'Courier New, monospace';
            }
        }

        document.addEventListener('copy', function(e) {
            e.preventDefault();
            alert('Copying is disabled on this platform.');
            return false;
        });
    });
</script>
