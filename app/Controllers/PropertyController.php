<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Property;
use App\Models\Location;

class PropertyController extends Controller
{
    public function index()
    {
        $propertyModel = new Property();
        $locationModel = new Location();

        $filters = [
            'type' => $this->input('type'),
            'purpose' => $this->input('purpose'),
            'city_id' => $this->input('city_id'),
            'district_id' => $this->input('district_id'),
            'min_price' => $this->input('min_price'),
            'max_price' => $this->input('max_price'),
            'rooms' => $this->input('rooms'),
            'min_area' => $this->input('min_area'),
            'max_area' => $this->input('max_area'),
            'sort' => $this->input('sort', 'created_at'),
            'page' => $this->input('page', 1),
            'per_page' => 20,
        ];

        $properties = $propertyModel->search($filters);
        $total = $propertyModel->countSearch($filters);

        $data = [
            'properties' => $properties,
            'total' => $total,
            'filters' => $filters,
            'cities' => $locationModel->getCities(),
            'districts' => !empty($filters['city_id']) ? $locationModel->getDistricts($filters['city_id']) : [],
        ];

        $this->view('properties/index', $data);
    }

    public function show($slug)
    {
        $propertyModel = new Property();
        $property = $propertyModel->findBySlug($slug);

        if (!$property) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }

        // Increment views
        $propertyModel->incrementViews($property['id']);

        $data = [
            'property' => $property,
            'media' => $propertyModel->getMedia($property['id']),
            'features' => $propertyModel->getFeatures($property['id']),
        ];

        $this->view('properties/show', $data);
    }
}
