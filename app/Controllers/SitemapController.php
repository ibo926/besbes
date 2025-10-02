<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Services\SitemapService;

class SitemapController extends Controller
{
    public function generate()
    {
        $sitemapService = new SitemapService();

        // Check if sitemap exists and is recent (less than 1 day old)
        $sitemapPath = __DIR__ . '/../../public/sitemap.xml';
        if (file_exists($sitemapPath) && (time() - filemtime($sitemapPath) < 86400)) {
            // Serve existing sitemap
            header('Content-Type: application/xml; charset=utf-8');
            readfile($sitemapPath);
            exit;
        }

        // Generate new sitemap
        $sitemapService->generate();

        // Serve the sitemap
        header('Content-Type: application/xml; charset=utf-8');
        readfile($sitemapPath);
        exit;
    }
}
