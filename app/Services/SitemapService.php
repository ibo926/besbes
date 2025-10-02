<?php
namespace App\Services;

use App\Models\Property;
use App\Models\Agency;
use App\Models\Page;

/**
 * Sitemap generator
 */
class SitemapService
{
    public function generate()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Homepage
        $xml .= $this->addUrl(url('/'), '1.0', 'daily');

        // Static pages
        $pages = ['properties', 'agencies', 'agents', 'about', 'contact'];
        foreach ($pages as $page) {
            $xml .= $this->addUrl(url('/' . $page), '0.8', 'weekly');
        }

        // Properties
        $propertyModel = new Property();
        $properties = $propertyModel->where('status = ?', ['active']);
        foreach ($properties as $property) {
            $url = url('/property/' . $property['slug']);
            $xml .= $this->addUrl($url, '0.9', 'weekly', $property['updated_at']);
        }

        // Agencies
        $agencyModel = new Agency();
        $agencies = $agencyModel->where('status = ?', ['active']);
        foreach ($agencies as $agency) {
            $url = url('/agency/' . $agency['slug']);
            $xml .= $this->addUrl($url, '0.7', 'monthly', $agency['updated_at']);
        }

        // Custom pages
        $pageModel = new Page();
        $customPages = $pageModel->where('status = ?', ['published']);
        foreach ($customPages as $page) {
            $url = url('/page/' . $page['slug']);
            $xml .= $this->addUrl($url, '0.6', 'monthly', $page['updated_at']);
        }

        $xml .= '</urlset>';

        // Save to public directory
        $sitemapPath = __DIR__ . '/../../public/sitemap.xml';
        file_put_contents($sitemapPath, $xml);

        return true;
    }

    private function addUrl($loc, $priority = '0.5', $changefreq = 'monthly', $lastmod = null)
    {
        $xml = "  <url>\n";
        $xml .= "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
        if ($lastmod) {
            $xml .= "    <lastmod>" . date('Y-m-d', strtotime($lastmod)) . "</lastmod>\n";
        }
        $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
        $xml .= "    <priority>{$priority}</priority>\n";
        $xml .= "  </url>\n";
        return $xml;
    }
}
