<?php

namespace App\Models;

use App\Core\Model;
use App\Factories\RepositoryFactory;

class Post extends Model {
    public function get_posts_by_category( array $args ): array {
        return RepositoryFactory::post()->fetch_posts_by_category( $args );
    }

    public function get_post_data( int $id ): array {
        $post = RepositoryFactory::post()->fetch_post_data( $id );

        if ( empty( $post ) ) {
            return [];
        }

        $post['created_at'] = date( 'Y-m-d', strtotime( $post['created_at'] ) );
        return $post;
    }

    public function count_posts_by_category( int $id ): int {
        return RepositoryFactory::post()->count_posts_by_category( $id );
    }

    public function get_similar_posts( int $id ): array {
        return RepositoryFactory::post()->fetch_similar_posts( $id );
    }

    public function increment_views( int $id ): void {
        RepositoryFactory::post()->increment_views( $id );
    }
}
