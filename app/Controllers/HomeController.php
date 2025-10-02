<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Property;
use App\Models\Agency;
use App\Models\Location;

class HomeController extends Controller
{
    public function index()
    {
        $propertyModel = new Property();
        $agencyModel = new Agency();
        $locationModel = new Location();

        $data = [
            'featured_properties' => $propertyModel->getFeatured(8),
            'latest_properties' => $propertyModel->getActive(12),
            'featured_agencies' => $agencyModel->getFeatured(6),
            'cities' => $locationModel->getCities(),
        ];

        $this->view('home/index', $data);
    }
}
