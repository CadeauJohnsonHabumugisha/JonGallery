<?php
namespace App\Core;

use App\Core\Router;

class App
{
    protected $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    protected function registerRoutes()
    {
        // Public
        $this->router->get('/', 'App\\Controllers\\HomeController@index');
        $this->router->get('/gallery', 'App\\Controllers\\GalleryController@index');
        $this->router->get('/media', 'App\\Controllers\\GalleryController@show');

        // Auth
        $this->router->get('/login', 'App\\Controllers\\AuthController@showLogin');
        $this->router->post('/login', 'App\\Controllers\\AuthController@login');
        $this->router->get('/register', 'App\\Controllers\\AuthController@showRegister');
        $this->router->post('/register', 'App\\Controllers\\AuthController@register');
        $this->router->get('/logout', 'App\\Controllers\\AuthController@logout');

        // User
        $this->router->get('/user/dashboard', 'App\\Controllers\\UserController@dashboard');
        $this->router->get('/user/upload', 'App\\Controllers\\UserController@showUpload');
        $this->router->post('/user/upload', 'App\\Controllers\\UserController@upload');
        $this->router->get('/user/gallery', 'App\\Controllers\\UserController@myGallery');
        $this->router->post('/user/media/delete', 'App\\Controllers\\UserController@deleteMedia');
        // Downloads and media access
        $this->router->get('/media/serve', 'App\\Controllers\\MediaController@serve');
        $this->router->get('/media/download', 'App\\Controllers\\MediaController@download');
        $this->router->get('/media/thumb', 'App\\Controllers\\MediaController@thumbnail');
        // profile
        $this->router->get('/user/profile', 'App\\Controllers\\ProfileController@edit');
        $this->router->post('/user/profile', 'App\\Controllers\\ProfileController@update');
        $this->router->get('/user/change-password', 'App\\Controllers\\ProfileController@changePassword');
        $this->router->post('/user/change-password', 'App\\Controllers\\ProfileController@changePassword');
        $this->router->get('/user/favorites', 'App\\Controllers\\UserController@favorites');
        // Admin
        $this->router->get('/admin', 'App\\Controllers\\AdminController@dashboard');
        $this->router->get('/admin/users', 'App\\Controllers\\AdminController@users');
        $this->router->post('/admin/users/action', 'App\\Controllers\\AdminController@userAction');
        $this->router->get('/admin/reports', 'App\\Controllers\\AdminController@reports');
        $this->router->get('/admin/media', 'App\\Controllers\\AdminController@media');
        $this->router->post('/admin/media/moderate', 'App\\Controllers\\AdminController@moderate');
        $this->router->get('/admin/categories', 'App\\Controllers\\CategoryController@index');
        $this->router->post('/admin/categories/create', 'App\\Controllers\\CategoryController@create');
        $this->router->post('/admin/categories/delete', 'App\\Controllers\\CategoryController@delete');
        $this->router->get('/admin/tags', 'App\\Controllers\\TagController@index');
        $this->router->post('/admin/tags/create', 'App\\Controllers\\TagController@create');
        $this->router->post('/admin/tags/delete', 'App\\Controllers\\TagController@delete');
        // Favorites
        $this->router->post('/favorite/add', 'App\\Controllers\\FavoriteController@add');
        $this->router->post('/favorite/remove', 'App\\Controllers\\FavoriteController@remove');
        // Reports
        $this->router->post('/report', 'App\\Controllers\\ReportController@create');
    }

    public function run()
    {
        $this->router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    }
}
