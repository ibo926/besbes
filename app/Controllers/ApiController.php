<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Property;
use App\Models\Lead;
use App\Models\Location;
use App\Services\Mailer;

class ApiController extends Controller
{
    public function toggleFavorite()
    {
        $user = Auth::user();
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Giriş yapmalısınız'], 401);
        }

        $propertyId = $this->input('property_id');
        if (!$propertyId) {
            return $this->json(['success' => false, 'message' => 'İlan ID gerekli'], 400);
        }

        $propertyModel = new Property();
        $property = $propertyModel->findById($propertyId);
        if (!$property) {
            return $this->json(['success' => false, 'message' => 'İlan bulunamadı'], 404);
        }

        // Check if already favorited
        $sql = "SELECT * FROM favorites WHERE user_id = ? AND property_id = ?";
        $favorite = $propertyModel->db->fetchOne($sql, [$user['id'], $propertyId]);

        if ($favorite) {
            // Remove from favorites
            $deleteSql = "DELETE FROM favorites WHERE user_id = ? AND property_id = ?";
            $propertyModel->db->execute($deleteSql, [$user['id'], $propertyId]);
            return $this->json(['success' => true, 'favorited' => false, 'message' => 'Favorilerden kaldırıldı']);
        } else {
            // Add to favorites
            $insertSql = "INSERT INTO favorites (user_id, property_id, created_at) VALUES (?, ?, ?)";
            $propertyModel->db->execute($insertSql, [$user['id'], $propertyId, date('Y-m-d H:i:s')]);
            return $this->json(['success' => true, 'favorited' => true, 'message' => 'Favorilere eklendi']);
        }
    }

    public function contactProperty($id)
    {
        $propertyModel = new Property();
        $property = $propertyModel->findById($id);

        if (!$property) {
            return $this->json(['success' => false, 'message' => 'İlan bulunamadı'], 404);
        }

        $validated = $this->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'required|min:10',
        ]);

        // Create lead
        $leadModel = new Lead();
        $leadData = [
            'property_id' => $id,
            'user_id' => $property['user_id'],
            'agency_id' => $property['agency_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $leadId = $leadModel->create($leadData);

        // Send email notification
        try {
            $mailer = new Mailer();
            $mailer->sendLeadNotification($property, $leadData);
        } catch (\Exception $e) {
            // Log error but don't fail the request
            error_log('Mail error: ' . $e->getMessage());
        }

        return $this->json([
            'success' => true,
            'message' => 'Mesajınız gönderildi. En kısa sürede dönüş yapılacaktır.'
        ]);
    }

    public function getDistricts($cityId)
    {
        $locationModel = new Location();
        $districts = $locationModel->getDistricts($cityId);

        return $this->json([
            'success' => true,
            'data' => $districts
        ]);
    }

    public function getNeighborhoods($districtId)
    {
        $locationModel = new Location();
        $neighborhoods = $locationModel->getNeighborhoods($districtId);

        return $this->json([
            'success' => true,
            'data' => $neighborhoods
        ]);
    }

    public function searchProperties()
    {
        $propertyModel = new Property();

        $filters = [
            'q' => $this->input('q'),
            'type' => $this->input('type'),
            'purpose' => $this->input('purpose'),
            'city_id' => $this->input('city_id'),
            'min_price' => $this->input('min_price'),
            'max_price' => $this->input('max_price'),
            'page' => $this->input('page', 1),
            'per_page' => $this->input('per_page', 20),
        ];

        $properties = $propertyModel->search($filters);
        $total = $propertyModel->countSearch($filters);

        return $this->json([
            'success' => true,
            'data' => $properties,
            'total' => $total,
            'page' => $filters['page'],
            'per_page' => $filters['per_page'],
        ]);
    }
}
