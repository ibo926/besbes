<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Property;
use App\Models\User;
use App\Models\Agency;
use App\Models\Lead;
use App\Models\Order;

class AdminController extends Controller
{
    public function index()
    {
        $this->checkAdmin();

        $propertyModel = new Property();
        $userModel = new User();
        $leadModel = new Lead();
        $orderModel = new Order();

        $data = [
            'totalProperties' => $propertyModel->count(),
            'activeProperties' => $propertyModel->count('status = ?', ['active']),
            'pendingProperties' => $propertyModel->count('status = ?', ['pending']),
            'totalUsers' => $userModel->count(),
            'totalLeads' => $leadModel->count(),
            'totalOrders' => $orderModel->count(),
            'recentProperties' => $propertyModel->where('1=1', [], 'created_at DESC', 10),
            'recentUsers' => $userModel->where('1=1', [], 'created_at DESC', 10),
            'recentLeads' => $leadModel->where('1=1', [], 'created_at DESC', 10),
        ];

        $this->view('admin/index', $data);
    }

    public function properties()
    {
        $this->checkAdmin();

        $propertyModel = new Property();

        $page = $this->input('page', 1);
        $status = $this->input('status', '');
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        if ($status) {
            $properties = $propertyModel->where('status = ?', [$status], 'created_at DESC', $perPage, $offset);
            $total = $propertyModel->count('status = ?', [$status]);
        } else {
            $properties = $propertyModel->where('1=1', [], 'created_at DESC', $perPage, $offset);
            $total = $propertyModel->count();
        }

        $data = [
            'properties' => $properties,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'status' => $status,
        ];

        $this->view('admin/properties', $data);
    }

    public function approveProperty($id)
    {
        $this->checkAdmin();

        $propertyModel = new Property();
        $propertyModel->update($id, [
            'status' => 'active',
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        $_SESSION['success'] = 'İlan onaylandı.';
        $this->back();
    }

    public function rejectProperty($id)
    {
        $this->checkAdmin();

        $propertyModel = new Property();
        $propertyModel->update($id, [
            'status' => 'rejected',
        ]);

        $_SESSION['success'] = 'İlan reddedildi.';
        $this->back();
    }

    public function deleteProperty($id)
    {
        $this->checkAdmin();

        $propertyModel = new Property();
        $propertyModel->delete($id);

        $_SESSION['success'] = 'İlan silindi.';
        $this->back();
    }

    public function users()
    {
        $this->checkAdmin();

        $userModel = new User();

        $page = $this->input('page', 1);
        $role = $this->input('role', '');
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        if ($role) {
            $users = $userModel->where('role = ?', [$role], 'created_at DESC', $perPage, $offset);
            $total = $userModel->count('role = ?', [$role]);
        } else {
            $users = $userModel->where('1=1', [], 'created_at DESC', $perPage, $offset);
            $total = $userModel->count();
        }

        $data = [
            'users' => $users,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'role' => $role,
        ];

        $this->view('admin/users', $data);
    }

    public function activateUser($id)
    {
        $this->checkAdmin();

        $userModel = new User();
        $userModel->update($id, [
            'status' => 'active',
        ]);

        $_SESSION['success'] = 'Kullanıcı aktifleştirildi.';
        $this->back();
    }

    public function deactivateUser($id)
    {
        $this->checkAdmin();

        $userModel = new User();
        $userModel->update($id, [
            'status' => 'inactive',
        ]);

        $_SESSION['success'] = 'Kullanıcı deaktive edildi.';
        $this->back();
    }

    public function deleteUser($id)
    {
        $this->checkAdmin();

        $user = Auth::user();
        if ($user['id'] == $id) {
            $_SESSION['error'] = 'Kendi hesabınızı silemezsiniz.';
            $this->back();
            return;
        }

        $userModel = new User();
        $userModel->delete($id);

        $_SESSION['success'] = 'Kullanıcı silindi.';
        $this->back();
    }

    public function agencies()
    {
        $this->checkAdmin();

        $agencyModel = new Agency();

        $page = $this->input('page', 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $agencies = $agencyModel->where('1=1', [], 'created_at DESC', $perPage, $offset);
        $total = $agencyModel->count();

        $data = [
            'agencies' => $agencies,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
        ];

        $this->view('admin/agencies', $data);
    }

    public function settings()
    {
        $this->checkAdmin();

        // Load config
        $config = require __DIR__ . '/../../config.php';

        $data = [
            'config' => $config,
        ];

        $this->view('admin/settings', $data);
    }

    public function updateSettings()
    {
        $this->checkAdmin();

        // In a real application, you would update the config.php file
        // For security, this is just a placeholder

        $_SESSION['success'] = 'Ayarlar güncellendi.';
        $this->redirect('/admin/settings');
    }

    private function checkAdmin()
    {
        $user = Auth::user();
        if (!$user || $user['role'] !== 'admin') {
            $_SESSION['error'] = 'Bu sayfaya erişim yetkiniz yok.';
            $this->redirect('/');
            exit;
        }
    }
}
