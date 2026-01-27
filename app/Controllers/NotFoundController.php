<?php

namespace App\Controllers;

use App\Core\Controller;

class NotFoundController extends Controller {
    public function index(): void {
        $this->view->render( 'pages/404.tpl' );
    }
}
