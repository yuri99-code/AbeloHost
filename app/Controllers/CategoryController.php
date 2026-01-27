<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Post;

class CategoryController extends Controller {
    public function show( int $id, int $page, string $sort_by, string $sort_order ): void {
        $category = new Category();
        if ( ! $category->is_exist( $id ) ) {
            $this->view->render( 'pages/404.tpl' );
            return;
        }

        $limit       = 3;
        $post        = new Post();
        $posts_count = $post->count_posts_by_category( $id );

        $this->view->render( 'pages/single-category.tpl', [
            'category_data' => $category->get_data( $id ),
            'posts'         => $post->get_posts_by_category( [
                'id'         => $id,
                'sort_by'    => $sort_by,
                'sort_order' => $sort_order,
                'limit'      => $limit,
                'offset'     => ( $page - 1 ) * $limit,
            ] ),
            'page'          => $page,
            'limit'         => $limit,
            'posts_count'   => $posts_count,
            'total_pages'   => (int) ceil( $posts_count / $limit ),
            'sort_by'       => $sort_by,
            'sort_order'    => $sort_order,
            'category_id'   => $id,
            'sort_options'  => [
                'title'      => 'По названию',
                'created_at' => 'По дате'
            ],
        ] );
    }
}
