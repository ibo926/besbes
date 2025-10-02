<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;

class PageController extends Controller
{
    public function show($slug)
    {
        $pageModel = new Page();
        $page = $pageModel->findBySlug($slug);

        if (!$page) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }

        $data = [
            'page' => $page,
        ];

        $this->view('pages/show', $data);
    }

    public function about()
    {
        $this->show('about');
    }

    public function contact()
    {
        $this->view('pages/contact');
    }

    public function contactSubmit()
    {
        $data = $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // TODO: Send email or save to database

        flash('success', __('contact.message_sent'));
        $this->redirect('/contact');
    }
}
