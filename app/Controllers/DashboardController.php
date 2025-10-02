<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Property;
use App\Models\Lead;
use App\Models\User;
use App\Models\Location;
use App\Services\ImageService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $propertyModel = new Property();
        $leadModel = new Lead();

        $data = [
            'user' => $user,
            'totalProperties' => $propertyModel->count('user_id = ?', [$user['id']]),
            'activeProperties' => $propertyModel->count('user_id = ? AND status = ?', [$user['id'], 'active']),
            'totalViews' => $this->getTotalViews($user['id']),
            'totalLeads' => $leadModel->count('user_id = ?', [$user['id']]),
            'recentProperties' => $propertyModel->where('user_id = ?', [$user['id']], 'created_at DESC', 5),
            'recentLeads' => $leadModel->where('user_id = ?', [$user['id']], 'created_at DESC', 10),
        ];

        $this->view('dashboard/index', $data);
    }

    public function properties()
    {
        $user = Auth::user();
        $propertyModel = new Property();

        $page = $this->input('page', 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $properties = $propertyModel->where('user_id = ?', [$user['id']], 'created_at DESC', $perPage, $offset);
        $total = $propertyModel->count('user_id = ?', [$user['id']]);

        $data = [
            'properties' => $properties,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
        ];

        $this->view('dashboard/properties', $data);
    }

    public function createProperty()
    {
        $locationModel = new Location();

        $data = [
            'cities' => $locationModel->getCities(),
        ];

        $this->view('dashboard/create-property', $data);
    }

    public function storeProperty()
    {
        $user = Auth::user();

        $validated = $this->validate([
            'title' => 'required|min:3|max:255',
            'type' => 'required',
            'purpose' => 'required',
            'price' => 'required',
            'city_id' => 'required',
            'district_id' => 'required',
        ]);

        $propertyModel = new Property();

        $propertyData = [
            'user_id' => $user['id'],
            'agency_id' => $user['agency_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->generateSlug($validated['title']),
            'description' => $this->input('description', ''),
            'type' => $validated['type'],
            'purpose' => $validated['purpose'],
            'price' => $validated['price'],
            'currency' => $this->input('currency', 'TRY'),
            'area_size' => $this->input('area_size', 0),
            'rooms' => $this->input('rooms', 0),
            'bathrooms' => $this->input('bathrooms', 0),
            'floor' => $this->input('floor', 0),
            'building_age' => $this->input('building_age', 0),
            'city_id' => $validated['city_id'],
            'district_id' => $validated['district_id'],
            'neighborhood_id' => $this->input('neighborhood_id', null),
            'address' => $this->input('address', ''),
            'latitude' => $this->input('latitude', null),
            'longitude' => $this->input('longitude', null),
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $propertyId = $propertyModel->create($propertyData);

        // Handle image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $imageService = new ImageService();
            $imageService->uploadPropertyImages($propertyId, $_FILES['images']);
        }

        $_SESSION['success'] = 'İlan başarıyla oluşturuldu. Onay bekliyor.';
        $this->redirect('/dashboard/properties');
    }

    public function editProperty($id)
    {
        $user = Auth::user();
        $propertyModel = new Property();
        $locationModel = new Location();

        $property = $propertyModel->findById($id);

        if (!$property || $property['user_id'] != $user['id']) {
            $_SESSION['error'] = 'İlan bulunamadı.';
            $this->redirect('/dashboard/properties');
            return;
        }

        $data = [
            'property' => $property,
            'media' => $propertyModel->getMedia($id),
            'features' => $propertyModel->getFeatures($id),
            'cities' => $locationModel->getCities(),
            'districts' => $locationModel->getDistricts($property['city_id']),
        ];

        $this->view('dashboard/edit-property', $data);
    }

    public function updateProperty($id)
    {
        $user = Auth::user();
        $propertyModel = new Property();

        $property = $propertyModel->findById($id);

        if (!$property || $property['user_id'] != $user['id']) {
            $_SESSION['error'] = 'İlan bulunamadı.';
            $this->redirect('/dashboard/properties');
            return;
        }

        $validated = $this->validate([
            'title' => 'required|min:3|max:255',
            'type' => 'required',
            'purpose' => 'required',
            'price' => 'required',
        ]);

        $updateData = [
            'title' => $validated['title'],
            'description' => $this->input('description', ''),
            'type' => $validated['type'],
            'purpose' => $validated['purpose'],
            'price' => $validated['price'],
            'area_size' => $this->input('area_size', 0),
            'rooms' => $this->input('rooms', 0),
            'bathrooms' => $this->input('bathrooms', 0),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $propertyModel->update($id, $updateData);

        // Handle new image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $imageService = new ImageService();
            $imageService->uploadPropertyImages($id, $_FILES['images']);
        }

        $_SESSION['success'] = 'İlan başarıyla güncellendi.';
        $this->redirect('/dashboard/properties/' . $id . '/edit');
    }

    public function leads()
    {
        $user = Auth::user();
        $leadModel = new Lead();

        $page = $this->input('page', 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $leads = $leadModel->where('user_id = ?', [$user['id']], 'created_at DESC', $perPage, $offset);
        $total = $leadModel->count('user_id = ?', [$user['id']]);

        $data = [
            'leads' => $leads,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
        ];

        $this->view('dashboard/leads', $data);
    }

    public function favorites()
    {
        $user = Auth::user();
        $propertyModel = new Property();

        $sql = "SELECT p.* FROM properties p
                INNER JOIN favorites f ON p.id = f.property_id
                WHERE f.user_id = ?
                ORDER BY f.created_at DESC";

        $favorites = $propertyModel->db->fetchAll($sql, [$user['id']]);

        $data = [
            'favorites' => $favorites,
        ];

        $this->view('dashboard/favorites', $data);
    }

    public function profile()
    {
        $user = Auth::user();

        $data = [
            'user' => $user,
        ];

        $this->view('dashboard/profile', $data);
    }

    public function updateProfile()
    {
        $user = Auth::user();
        $userModel = new User();

        $validated = $this->validate([
            'name' => 'required|min:2|max:255',
            'phone' => 'required',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'about' => $this->input('about', ''),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Handle password change
        if (!empty($this->input('password'))) {
            $updateData['password'] = password_hash($this->input('password'), PASSWORD_ARGON2ID);
        }

        // Handle avatar upload
        if (!empty($_FILES['avatar']['name'])) {
            $imageService = new ImageService();
            $avatarPath = $imageService->uploadAvatar($_FILES['avatar']);
            if ($avatarPath) {
                $updateData['avatar'] = $avatarPath;
            }
        }

        $userModel->update($user['id'], $updateData);

        $_SESSION['success'] = 'Profil başarıyla güncellendi.';
        $this->redirect('/dashboard/profile');
    }

    private function getTotalViews($userId)
    {
        $propertyModel = new Property();
        $sql = "SELECT SUM(views) as total FROM properties WHERE user_id = ?";
        $result = $propertyModel->db->fetchOne($sql, [$userId]);
        return $result['total'] ?? 0;
    }

    private function generateSlug($title)
    {
        $slug = mb_strtolower($title);
        $slug = preg_replace('/[^a-z0-9\s-]/u', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');
        return $slug . '-' . uniqid();
    }
}
