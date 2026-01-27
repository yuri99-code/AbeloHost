<?php

namespace App\Factories;

use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

class RepositoryFactory {
    public static function post(): PostRepository {
        return new PostRepository();
    }

    public static function category(): CategoryRepository {
        return new CategoryRepository();
    }
}