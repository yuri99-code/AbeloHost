<?php

namespace App\Repositories;

use App\Core\Repository;
use PDO;

class PostRepository extends Repository {
    public function fetch_posts_by_category( array $args ): array {
        $order_by = $args['sort_by'];
        $order    = $args['sort_order'];

        $sql = <<<SQL
            SELECT
                p.id,
                p.title,
                p.image,
                p.short_description,
                p.created_at
            FROM posts p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = ?
            ORDER BY $order_by $order
            LIMIT ? OFFSET ?
            SQL;

        $stmt = $this->db->prepare( $sql );
        $stmt->bindValue( 1, $args['id'], PDO::PARAM_INT );
        $stmt->bindValue( 2, $args['limit'], PDO::PARAM_INT );
        $stmt->bindValue( 3, $args['offset'], PDO::PARAM_INT );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function fetch_post_data( int $id ): array {
        $sql = <<<SQL
            SELECT
                title,
                image,
                content,
                views,
                created_at
            FROM posts
            WHERE id = ?
            SQL;

        $stmt = $this->db->prepare( $sql );
        $stmt->execute( [ $id ] );
        return $stmt->fetch( PDO::FETCH_ASSOC ) ?: [];
    }

    public function count_posts_by_category( int $id ): int {
        $sql = <<<SQL
            SELECT COUNT(*)
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = :id
            SQL;

        $stmt = $this->db->prepare( $sql );
        $stmt->execute( [ 'id' => $id ] );

        return (int) $stmt->fetchColumn();
    }

    function fetch_similar_posts( int $id ): array {
        $sql = <<<SQL
            SELECT
                p.id,
                p.title,
                p.image,
                p.short_description,
                p.created_at
            FROM posts p
            INNER JOIN post_category pc ON p.id = pc.post_id
            WHERE pc.category_id IN (
                SELECT pc2.category_id 
                FROM post_category pc2 
                WHERE pc2.post_id = ?
            )
            AND p.id != ?
            ORDER BY RAND()
            LIMIT 3
            SQL;

        $stmt = $this->db->prepare( $sql );
        $stmt->bindValue( 1, $id, PDO::PARAM_INT );
        $stmt->bindValue( 2, $id, PDO::PARAM_INT );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function increment_views( int $post_id ): void {
        $sql  = <<<SQL
            UPDATE posts
            SET views = views + 1
            WHERE id = ?
            SQL;
        $stmt = $this->db->prepare( $sql );
        $stmt->execute( [ $post_id ] );
    }
}
