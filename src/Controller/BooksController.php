<?php
namespace App\Controller;

use Cake\Controller\Controller;

class BooksController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        $this->loadComponent('Paginator');
    }

    public function catalog()
    {
        $books = $this->paginate($this->Books->find('published'));
        $this->set(compact('books'));
    }

    public function view($id = null)
    {
        $book = $this->Books->findById($id)
            ->contain(['Users', 'Chapters'])
            ->first();

        if (!$book) {
            throw new \Cake\Http\Exception\NotFoundException('Book not found');
        }

        $this->set(compact('book'));
    }

    public function create()
    {
        $user = $this->Authentication->getIdentity();
        if (!$user || !in_array($user->role, ['writer', 'admin'])) {
            throw new \Cake\Http\Exception\ForbiddenException('Not authorized');
        }

        $book = $this->Books->newEmptyEntity();

        if ($this->request->is('post')) {
            $book = $this->Books->patchEntity($book, $this->request->getData());
            $book->user_id = $user->id;

            if ($this->Books->save($book)) {
                $this->Flash->success('Book created successfully');
                return $this->redirect(['action' => 'edit', $book->id]);
            }
            $this->Flash->error('Failed to create book');
        }

        $this->set(compact('book'));
    }

    public function edit($id = null)
    {
        $book = $this->Books->findById($id)->first();

        if (!$book) {
            throw new \Cake\Http\Exception\NotFoundException('Book not found');
        }

        $user = $this->Authentication->getIdentity();
        if ($book->user_id !== $user->id && $user->role !== 'admin') {
            throw new \Cake\Http\Exception\ForbiddenException('Not authorized');
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $book = $this->Books->patchEntity($book, $this->request->getData());

            if ($this->Books->save($book)) {
                $this->Flash->success('Book updated successfully');
                return $this->redirect(['action' => 'view', $book->id]);
            }
            $this->Flash->error('Failed to update book');
        }

        $this->set(compact('book'));
    }
}
