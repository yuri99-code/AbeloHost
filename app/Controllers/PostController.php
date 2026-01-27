<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

class PostController extends Controller {
    public function show( int $id ): void {
        $post = new Post();
        $data = $post->get_post_data( $id );

        if ( empty( $data ) ) {
            $this->view->render( 'pages/404.tpl' );
            return;
        }

        $post->increment_views( $id );
        $this->view->render( 'pages/single-post.tpl', [
            'post'          => $data,
            'similar_posts' => $post->get_similar_posts( $id )
        ] );
    }
}
