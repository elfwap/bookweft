<?php
namespace App\Controller;

use Cake\Controller\Controller;

class UsersController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
    }

    public function register()
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());

            if ($this->Users->save($user)) {
                $this->Flash->success('Account created successfully. Please log in.');
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error('Failed to create account');
        }

        $this->set(compact('user'));
    }

    public function login()
    {
        if ($this->request->is('post')) {
            $result = $this->Authentication->getResult();
            if ($result && $result->isValid()) {
                return $this->redirect(['controller' => 'Pages', 'action' => 'home']);
            } else {
                $this->Flash->error('Invalid email or password');
            }
        }
    }

    public function logout()
    {
        $this->Authentication->logout();
        return $this->redirect(['controller' => 'Pages', 'action' => 'home']);
    }

    public function profile()
    {
        $user = $this->Authentication->getIdentity();
        if (!$user) {
            return $this->redirect(['action' => 'login']);
        }

        $this->set(compact('user'));
    }
}
