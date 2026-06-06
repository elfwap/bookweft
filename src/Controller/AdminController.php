<?php
namespace App\Controller;

use Cake\Controller\Controller;

class AdminController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Authentication.Authentication');
        
        $user = $this->Authentication->getIdentity();
        if (!$user || $user->role !== 'admin') {
            throw new \Cake\Http\Exception\ForbiddenException('Admin access only');
        }
    }

    public function dashboard()
    {
        $usersTable = $this->getTableLocator()->get('Users');
        $booksTable = $this->getTableLocator()->get('Books');
        $reportsTable = $this->getTableLocator()->get('Reports');

        $stats = [
            'total_users' => $usersTable->find()->count(),
            'total_writers' => $usersTable->find()->where(['role' => 'writer'])->count(),
            'total_books' => $booksTable->find()->count(),
            'pending_reports' => $reportsTable->find()->where(['status' => 'pending'])->count(),
            'pending_payouts' => $this->getTableLocator()->get('PayoutRequests')->find()->where(['status' => 'pending'])->count()
        ];

        $this->set(compact('stats'));
    }

    public function reports()
    {
        $reportsTable = $this->getTableLocator()->get('Reports');
        $reports = $this->paginate($reportsTable->find()
            ->contain(['Chapters', 'reporter' => ['Users']])
            ->where(['status' => 'pending'])
            ->orderBy(['created_at' => 'DESC']));

        $this->set(compact('reports'));
    }

    public function resolveReport($id = null)
    {
        $reportsTable = $this->getTableLocator()->get('Reports');
        $report = $reportsTable->findById($id)->contain(['Chapters'])->first();

        if (!$report) {
            throw new \Cake\Http\Exception\NotFoundException('Report not found');
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            $action = $this->request->getData('action');
            $notes = $this->request->getData('notes');

            if ($action === 'suspend') {
                $report->chapter->status = 'suspended';
                $this->getTableLocator()->get('Chapters')->save($report->chapter);
            }

            $report->status = 'resolved';
            $report->admin_notes = $notes;

            if ($reportsTable->save($report)) {
                $this->Flash->success('Report resolved');
                return $this->redirect(['action' => 'reports']);
            }
        }

        $this->set(compact('report'));
    }

    public function payouts()
    {
        $payoutRequestsTable = $this->getTableLocator()->get('PayoutRequests');
        $payouts = $this->paginate($payoutRequestsTable->find()
            ->contain(['Users'])
            ->where(['status' => 'pending'])
            ->orderBy(['requested_at' => 'DESC']));

        $this->set(compact('payouts'));
    }

    public function approvePayout($id = null)
    {
        $payoutRequestsTable = $this->getTableLocator()->get('PayoutRequests');
        $payout = $payoutRequestsTable->findById($id)->first();

        if (!$payout) {
            throw new \Cake\Http\Exception\NotFoundException('Payout not found');
        }

        $payout->status = 'approved';

        if ($payoutRequestsTable->save($payout)) {
            $this->Flash->success('Payout approved. Queue job to process.');
            return $this->redirect(['action' => 'payouts']);
        }

        $this->Flash->error('Failed to approve payout');
        return $this->redirect(['action' => 'payouts']);
    }

    public function users()
    {
        $usersTable = $this->getTableLocator()->get('Users');
        $users = $this->paginate($usersTable->find());

        $this->set(compact('users'));
    }

    public function suspendUser($id = null)
    {
        if (!$this->request->is('post')) {
            throw new \Cake\Http\Exception\MethodNotAllowedException();
        }

        $usersTable = $this->getTableLocator()->get('Users');
        $user = $usersTable->findById($id)->first();

        if (!$user) {
            throw new \Cake\Http\Exception\NotFoundException('User not found');
        }

        $user->status = 'suspended';

        if ($usersTable->save($user)) {
            $this->Flash->success('User suspended');
            return $this->redirect(['action' => 'users']);
        }

        $this->Flash->error('Failed to suspend user');
        return $this->redirect(['action' => 'users']);
    }

    public function settings()
    {
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            \Cake\Cache\Cache::write('system_settings', $data, 'default');
            $this->Flash->success('Settings updated');
            return $this->redirect(['action' => 'dashboard']);
        }

        $settings = \Cake\Cache\Cache::read('system_settings') ?? [];
        $this->set(compact('settings'));
    }
}
