<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Agency;

class AgencyController extends Controller
{
    public function index()
    {
        $agencyModel = new Agency();
        $agencies = $agencyModel->getActive();

        $data = [
            'agencies' => $agencies,
        ];

        $this->view('agencies/index', $data);
    }

    public function show($slug)
    {
        $agencyModel = new Agency();
        $agency = $agencyModel->findBySlug($slug);

        if (!$agency) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }

        $data = [
            'agency' => $agency,
            'properties' => $agencyModel->getProperties($agency['id']),
            'agents' => $agencyModel->getAgents($agency['id']),
        ];

        $this->view('agencies/show', $data);
    }
}
