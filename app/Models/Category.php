<?php

namespace App\Models;

use App\Core\Model;
use App\Factories\RepositoryFactory;

class Category extends Model {
    public function is_exist( int $id ): bool {
        return RepositoryFactory::category()->fetch_is_exist( $id );
    }

    public function get_data( int $id ): array {
        return RepositoryFactory::category()->fetch_data( $id );
    }

    public function get_with_latest_posts( int $limit = 3 ): array {
        $data = RepositoryFactory::category()->fetch_with_posts( $limit );

        if ( empty( $data ) ) {
            return [];
        }

        return array_reduce( $data, function ( $carry, $row ) {
            $catId = $row['cat_id'];

            if ( ! isset( $carry[ $catId ] ) ) {
                $carry[ $catId ] = [
                    'cat_id'    => $row['cat_id'],
                    'cat_title' => $row['cat_title'],
                    'posts'     => [],
                ];
            }

            $carry[ $catId ]['posts'][] = [
                'post_id'          => $row['post_id'],
                'post_title'       => $row['post_title'],
                'post_image'       => $row['post_image'],
                'post_description' => $row['post_description'],
                'post_created_at'  => date( 'Y-m-d', strtotime( $row['post_created_at'] ) ),
            ];

            return $carry;
        }, [] );
    }
}
