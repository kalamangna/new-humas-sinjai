<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Frontend Routes
$routes->get('/', 'Frontend\Home::index');
$routes->get('posts', 'Frontend\Home::posts');
$routes->get('post/(:segment)', 'Frontend\Home::post/$1');
$routes->get('category/(:segment)', 'Frontend\Home::category/$1');
$routes->get('tag/(:segment)', 'Frontend\Home::tag/$1');
$routes->get('tags', 'Frontend\Home::tags');
$routes->get('about', 'Frontend\Page::about');
$routes->get('contact', 'Frontend\Page::contact');
$routes->get('widget', 'Frontend\Page::widget');
$routes->get('search', 'Frontend\Home::search');
$routes->get('profil/(:segment)', 'Frontend\Page::profile/$1');
$routes->get('categories', 'Frontend\Home::categories');
$routes->get('rss', 'Frontend\Home::rss');
$routes->get('sitemap.xml', 'Frontend\Home::sitemap');
$routes->get('program-prioritas', 'Frontend\Home::programPrioritas');

// Live Streaming
$routes->group('live', function ($routes) {
    $routes->get('radio', 'Frontend\Live::radio');
    $routes->get('tv', 'Frontend\Live::tv');
});

// Auth Routes
$routes->get('masuk', 'Auth\Login::index');
$routes->post('masuk', 'Auth\Login::attemptLogin');
$routes->get('logout', 'Auth\Login::logout');

// Block legacy login endpoints with 404
$routes->add('login', 'Frontend\Home::error404');
$routes->add('auth/login', 'Frontend\Home::error404');

// Public News REST API v1
$routes->group('api/v1', ['filter' => ['cors:publicApi', 'apithrottle:60,60']], static function ($routes) {
    $routes->get('posts', 'Api\V1\NewsController::index');
    $routes->get('posts/(:segment)', 'Api\V1\NewsController::show/$1');
    $routes->get('categories', 'Api\V1\NewsController::categories');
    $routes->get('tags', 'Api\V1\NewsController::tags');
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));
});

// API Routes (Protected by Admin Auth)
$routes->group('api', ['filter' => 'admin'], static function ($routes) {
    $routes->post('tags/suggest', 'Api\TagSuggestion::suggest');
    $routes->post('categories/suggest', 'Api\CategorySuggestion::suggest');

    // Analytics API
    $routes->group('analytics', static function ($routes) {
        $routes->get('overview', 'Admin\Analytics::overview');
        $routes->get('api-status', 'Admin\Analytics::apiStatus');
        $routes->get('top-pages', 'Admin\Analytics::topPages');
        $routes->get('traffic-sources', 'Admin\Analytics::trafficSources');
        $routes->get('geo', 'Admin\Analytics::geo');
        $routes->get('device-category', 'Admin\Analytics::deviceCategory');
        $routes->get('popular-posts', 'Admin\Analytics::popularPosts');
        $routes->get('monthly-post-stats', 'Admin\Analytics::monthlyPostStats');
        $routes->get('monthly-user-stats', 'Admin\Analytics::monthlyUserStats');
    });
});

// Admin Dashboard Routes
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('session/ping', 'Auth\Login::ping');
    $routes->get('profile', 'Admin\Users::profile');
    $routes->get('settings', 'Admin\Users::settings'); // Account settings
    $routes->post('users/update_settings', 'Admin\Users::update_settings');

    // Site Settings
    $routes->get('site-settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');

    // Audit Logs
    $routes->get('audit-logs', 'Admin\AuditLogs::index');

    // Reports
    $routes->group('reports', static function ($routes) {
        $routes->get('/', 'Admin\Reports::index');
        $routes->get('daily', 'Admin\Reports::daily');
        $routes->get('daily/(:segment)', 'Admin\Reports::daily/$1');
        $routes->get('download-daily-pdf/(:segment)', 'Admin\Reports::downloadDailyPdf/$1');
        $routes->get('(:num)/(:num)', 'Admin\Reports::index/$1/$2');
        $routes->get('download-pdf/(:num)/(:num)', 'Admin\Reports::downloadPdf/$1/$2');
    });

    // Admin Analytics
    $routes->group('analytics', static function ($routes) {
        $routes->get('overview', 'Admin\Analytics::overviewView');
        $routes->get('top-pages', 'Admin\Analytics::topPagesView');
        $routes->get('traffic-sources', 'Admin\Analytics::trafficSourcesView');
        $routes->get('geo', 'Admin\Analytics::geoView');
        $routes->get('device-category', 'Admin\Analytics::deviceCategoryView');
    });

    // Resources
    $routes->resource('posts', ['controller' => 'Admin\Posts']);
    $routes->post('posts/upload_image', 'Admin\Posts::upload_image');
    $routes->resource('categories', ['controller' => 'Admin\Categories']);
    $routes->post('tags/detect-duplicates', 'Admin\Tags::detectDuplicates');
    $routes->post('tags/merge-batch', 'Admin\Tags::mergeBatch');
    $routes->resource('tags', ['controller' => 'Admin\Tags']);
    
    // Profiles
    $routes->get('profiles/get_kecamatan', 'Admin\Profiles::get_kecamatan');
    $routes->get('profiles/get_wilayah', 'Admin\Profiles::get_wilayah');
    $routes->resource('profiles', ['controller' => 'Admin\Profiles']);
    $routes->resource('carousel', ['controller' => 'Admin\Carousel', 'except' => 'show']);
    $routes->resource('users', ['controller' => 'Admin\Users', 'placeholder' => '(:num)', 'filter' => 'admin']);
});

// Custom 404 page for the frontend
$routes->set404Override('App\Controllers\Frontend\Home::error404');
