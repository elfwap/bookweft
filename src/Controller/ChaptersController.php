<?php
namespace App\Controller;

use Cake\Controller\Controller;

class ChaptersController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
    }

    public function read($id = null)
    {
        $chapter = $this->Chapters->findById($id)
            ->contain(['Books', 'ChapterUnlocks', 'ChapterAnalytics'])
            ->first();

        if (!$chapter) {
            throw new \Cake\Http\Exception\NotFoundException('Chapter not found');
        }

        $user = $this->Authentication->getIdentity();
        $userId = $user ? $user->id : null;
        $isOwner = $user && $chapter->book->user_id === $userId;
        $isUnlocked = $userId ? $this->Chapters->isUnlockedForUser($id, $userId) : false;

        if ($chapter->status !== 'published' && !$isOwner && ($user && $user->role !== 'admin')) {
            throw new \Cake\Http\Exception\ForbiddenException('Chapter not available');
        }

        if ($chapter->paywall_type === 'premium' && !$isUnlocked && !$isOwner) {
            return $this->redirect(['action' => 'unlock', $id]);
        }

        $this->set(compact('chapter', 'isUnlocked'));
    }

    public function unlock($id = null)
    {
        $chapter = $this->Chapters->findById($id)->contain(['Books'])->first();

        if (!$chapter || $chapter->paywall_type !== 'premium') {
            throw new \Cake\Http\Exception\NotFoundException('Chapter not found');
        }

        $user = $this->Authentication->getIdentity();
        if (!$user) {
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        $userTokens = $user->token_balance;
        $canAfford = $userTokens >= $chapter->token_price;

        $this->set(compact('chapter', 'userTokens', 'canAfford'));
    }

    public function purchaseChapter($chapterId = null)
    {
        if (!$this->request->is('post')) {
            throw new \Cake\Http\Exception\MethodNotAllowedException();
        }

        $user = $this->Authentication->getIdentity();
        if (!$user) {
            return $this->response->withStatus(401)->withType('application/json');
        }

        $chapter = $this->Chapters->findById($chapterId)->first();
        if (!$chapter || $chapter->paywall_type !== 'premium') {
            return $this->response->withStatus(404)->withType('application/json');
        }

        $usersTable = $this->getTableLocator()->get('Users');
        $currentUser = $usersTable->findById($user->id)->first();

        if ($currentUser->token_balance < $chapter->token_price) {
            return $this->response->withStatus(400)->withType('application/json')
                ->withStringBody(json_encode(['error' => 'Insufficient tokens']));
        }

        // Deduct tokens and create unlock record
        $usersTable->deductTokens($user->id, $chapter->token_price, "Purchased chapter: {$chapter->title}");
        
        $chapterUnlocksTable = $this->getTableLocator()->get('ChapterUnlocks');
        $unlock = $chapterUnlocksTable->newEntity([
            'user_id' => $user->id,
            'chapter_id' => $chapterId,
            'unlock_method' => 'purchased'
        ]);
        $chapterUnlocksTable->save($unlock);

        // Credit writer
        $book = $this->getTableLocator()->get('Books')->findById($chapter->book_id)->first();
        $usersTable->addTokens($book->user_id, $chapter->token_price, 'earned', "Reader purchased chapter: {$chapter->title}");

        return $this->response->withType('application/json')
            ->withStringBody(json_encode(['success' => true]));
    }

    public function create($bookId = null)
    {
        $user = $this->Authentication->getIdentity();
        if (!$user || !in_array($user->role, ['writer', 'admin'])) {
            throw new \Cake\Http\Exception\ForbiddenException('Not authorized');
        }

        $book = $this->getTableLocator()->get('Books')->findById($bookId)->first();

        if (!$book) {
            throw new \Cake\Http\Exception\NotFoundException('Book not found');
        }

        if ($book->user_id !== $user->id && $user->role !== 'admin') {
            throw new \Cake\Http\Exception\ForbiddenException('Not authorized');
        }

        $chapter = $this->Chapters->newEmptyEntity();

        if ($this->request->is('post')) {
            $chapter = $this->Chapters->patchEntity($chapter, $this->request->getData());
            $chapter->book_id = $bookId;

            if ($book->format === 'novel') {
                $chapter->word_count = $this->Chapters->calculateWordCount($chapter->content);
            }

            if ($this->Chapters->save($chapter)) {
                $this->Flash->success('Chapter created successfully');
                return $this->redirect(['controller' => 'Books', 'action' => 'edit', $bookId]);
            }
            $this->Flash->error('Failed to create chapter');
        }

        $this->set(compact('chapter', 'book'));
    }
}
