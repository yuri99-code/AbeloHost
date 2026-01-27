<?php

namespace App\Repositories;

use App\Core\Repository;
use PDO;

class CategoryRepository extends Repository {
    public function fetch_with_posts( int $limit = 3 ): array {
        $sql  = <<<SQL
            SELECT
                c.id as cat_id,
                c.title as cat_title,
                p.id as post_id,
                p.title as post_title,
                p.image as post_image,
                p.short_description as post_description,
                p.created_at as post_created_at
            FROM categories c
            JOIN LATERAL (
                SELECT p.id, p.title, p.image, p.short_description, p.created_at
                FROM post_category pc
                JOIN posts p ON p.id = pc.post_id
                WHERE pc.category_id = c.id
                ORDER BY p.created_at DESC
                LIMIT ?
            ) p ON TRUE
            SQL;
        $stmt = $this->db->prepare( $sql );
        $stmt->bindValue( 1, $limit, PDO::PARAM_INT );
        $stmt->execute();
        return $stmt->fetchAll( PDO::FETCH_ASSOC );
    }

    public function fetch_is_exist( int $id ): bool {
        $sql = <<<SQL
            SELECT EXISTS (
                SELECT 1 
                FROM categories 
                WHERE id = :id
            )
            SQL;

        $stmt = $this->db->prepare( $sql );
        $stmt->execute( [ 'id' => $id ] );
        return (bool) $stmt->fetchColumn();
    }

    public function fetch_data( int $id ): array {
        $sql  = <<<SQL
            SELECT title, description
            FROM categories
            WHERE id = :id
            SQL;
        $stmt = $this->db->prepare( $sql );
        $stmt->execute( [ 'id' => $id ] );
        return $stmt->fetch( PDO::FETCH_ASSOC );
    }
}
