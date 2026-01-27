<?php

namespace App\Services;

use App\Config\Database;
use PDO;

class Seeder {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function run(): void {
        $this->seedCategories();
        $this->seedPosts();
    }

    private function seedCategories(): void {
        $categories = [
            [ "Technology", 'All about tech' ],
            [ "Business", 'Business and finance' ],
            [ "Lifestyle", 'Life and everyday topics' ],
        ];

        foreach ( $categories as $category ) {
            $sql = <<<SQL
                INSERT IGNORE INTO categories (title, description)
                VALUES (?, ?)
                SQL;

            $stmt = $this->db->prepare( $sql );
            $stmt->execute( $category );
        }
    }

    private function seedPosts(): void {
        $posts = [
            [
                "First Tech Post",
                'tech.jpg',
                'Short description of tech post',
                'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias architecto cum fuga, quaerat saepe veritatis voluptas. Aliquid amet asperiores aut consectetur dicta dolorem eveniet ex excepturi, facere facilis harum ipsa iure magni mollitia necessitatibus nemo nihil nisi officiis omnis quasi quos reprehenderit sed similique sunt tempore ut voluptas voluptates. Aliquam assumenda consequuntur dolorum enim eos est et excepturi exercitationem, harum ipsam laboriosam minima minus nemo pariatur placeat provident saepe? Accusantium aspernatur consectetur, corporis dolor earum eligendi eveniet explicabo fugiat harum hic id illum ipsam mollitia natus nihil nostrum obcaecati perferendis placeat quaerat quibusdam recusandae soluta tempore tenetur ullam vel vitae!',
                1
            ],
            [
                "Business Insights",
                'business.jpg',
                'Short description of business post',
                'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias architecto cum fuga, quaerat saepe veritatis voluptas. Aliquid amet asperiores aut consectetur dicta dolorem eveniet ex excepturi, facere facilis harum ipsa iure magni mollitia necessitatibus nemo nihil nisi officiis omnis quasi quos reprehenderit sed similique sunt tempore ut voluptas voluptates. Aliquam assumenda consequuntur dolorum enim eos est et excepturi exercitationem, harum ipsam laboriosam minima minus nemo pariatur placeat provident saepe? Accusantium aspernatur consectetur, corporis dolor earum eligendi eveniet explicabo fugiat harum hic id illum ipsam mollitia natus nihil nostrum obcaecati perferendis placeat quaerat quibusdam recusandae soluta tempore tenetur ullam vel vitae!',
                2
            ],
            [
                "Healthy Lifestyle",
                'lifestyle.jpg',
                'Short description of lifestyle post',
                'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias architecto cum fuga, quaerat saepe veritatis voluptas. Aliquid amet asperiores aut consectetur dicta dolorem eveniet ex excepturi, facere facilis harum ipsa iure magni mollitia necessitatibus nemo nihil nisi officiis omnis quasi quos reprehenderit sed similique sunt tempore ut voluptas voluptates. Aliquam assumenda consequuntur dolorum enim eos est et excepturi exercitationem, harum ipsam laboriosam minima minus nemo pariatur placeat provident saepe? Accusantium aspernatur consectetur, corporis dolor earum eligendi eveniet explicabo fugiat harum hic id illum ipsam mollitia natus nihil nostrum obcaecati perferendis placeat quaerat quibusdam recusandae soluta tempore tenetur ullam vel vitae!',
                3
            ],
        ];

        foreach ( $posts as $post ) {
            $sql = <<<SQL
                INSERT IGNORE INTO posts
                (title, image, short_description, content, views)
                VALUES (?, ?, ?, ?, 0)
                SQL;

            $stmt = $this->db->prepare( $sql );
            $stmt->execute( array_slice( $post, 0, 4 ) );

            $postId = $this->db->lastInsertId();

            if ( $postId ) {
                $sql = <<<SQL
                    INSERT INTO post_category (post_id, category_id)
                    VALUES (?, ?)
                    SQL;

                $stmt = $this->db->prepare( $sql );
                $stmt->execute( [ $postId, $post[4] ] );
            }
        }
    }
}
