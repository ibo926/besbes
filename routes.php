<?php
/**
 * Application Routes
 */

use App\Middlewares\AuthMiddleware;
use App\Middlewares\AdminMiddleware;
use App\Middlewares\GuestMiddleware;
use App\Middlewares\CsrfMiddleware;

// Public routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'PageController@about');
$router->get('/contact', 'PageController@contact');
$router->post('/contact', 'PageController@contactSubmit', [CsrfMiddleware::class]);

// Properties
$router->get('/properties', 'PropertyController@index');
$router->get('/property/{slug}', 'PropertyController@show');

// Agencies
$router->get('/agencies', 'AgencyController@index');
$router->get('/agency/{slug}', 'AgencyController@show');

// Auth routes
$router->get('/login', 'AuthController@showLogin', [GuestMiddleware::class]);
$router->post('/login', 'AuthController@login', [CsrfMiddleware::class]);
$router->get('/register', 'AuthController@showRegister', [GuestMiddleware::class]);
$router->post('/register', 'AuthController@register', [CsrfMiddleware::class]);
$router->get('/logout', 'AuthController@logout');

// User dashboard
$router->get('/dashboard', 'DashboardController@index', [AuthMiddleware::class]);
$router->get('/dashboard/properties', 'DashboardController@properties', [AuthMiddleware::class]);
$router->get('/dashboard/properties/create', 'DashboardController@createProperty', [AuthMiddleware::class]);
$router->post('/dashboard/properties/store', 'DashboardController@storeProperty', [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/dashboard/properties/{id}/edit', 'DashboardController@editProperty', [AuthMiddleware::class]);
$router->post('/dashboard/properties/{id}/update', 'DashboardController@updateProperty', [AuthMiddleware::class, CsrfMiddleware::class]);
$router->get('/dashboard/leads', 'DashboardController@leads', [AuthMiddleware::class]);
$router->get('/dashboard/favorites', 'DashboardController@favorites', [AuthMiddleware::class]);
$router->get('/dashboard/profile', 'DashboardController@profile', [AuthMiddleware::class]);
$router->post('/dashboard/profile/update', 'DashboardController@updateProfile', [AuthMiddleware::class, CsrfMiddleware::class]);

// Admin routes
$router->get('/admin', 'AdminController@index', [AdminMiddleware::class]);
$router->get('/admin/properties', 'AdminController@properties', [AdminMiddleware::class]);
$router->get('/admin/users', 'AdminController@users', [AdminMiddleware::class]);
$router->get('/admin/agencies', 'AdminController@agencies', [AdminMiddleware::class]);
$router->get('/admin/settings', 'AdminController@settings', [AdminMiddleware::class]);
$router->post('/admin/settings/update', 'AdminController@updateSettings', [AdminMiddleware::class, CsrfMiddleware::class]);

// API routes
$router->post('/api/favorites/toggle', 'ApiController@toggleFavorite', [AuthMiddleware::class]);
$router->post('/api/properties/{id}/contact', 'ApiController@contactProperty', [CsrfMiddleware::class]);
$router->get('/api/locations/districts/{cityId}', 'ApiController@getDistricts');
$router->get('/api/locations/neighborhoods/{districtId}', 'ApiController@getNeighborhoods');

// Static pages
$router->get('/page/{slug}', 'PageController@show');

// Sitemap
$router->get('/sitemap.xml', 'SitemapController@generate');
