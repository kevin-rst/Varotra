<?php

namespace app\services;

use app\models\UserModel;

class UserService
{
    private $repo;

    public function __construct(UserModel $repo)
    {
        $this->repo = $repo;
    }

    public function register(array $values, $plainPassword, $role)
    {
        $hash = password_hash((string)$plainPassword, PASSWORD_DEFAULT);
        
        return $this->repo->create(
            $values['nom'],
            $values['email'],
            $hash,
            $role
        );
    }
}