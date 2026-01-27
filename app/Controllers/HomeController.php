<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class HomeController extends Controller {
    public function index(): void {
        $this->view->render( 'pages/home.tpl', [
            'data' => ( new Category() )->get_with_latest_posts()
        ] );
    }
}
