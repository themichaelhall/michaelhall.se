<?php

declare(strict_types=1);

namespace App\Core\Login\Model;

use App\Repository\UserModelTrait as RepositoryUserModelTrait;
use App\Core\Login\Module;

/**
 * User model.
 */
class User
{
    use RepositoryUserModelTrait;

    /**
     * @param string   $username
     * @param string   $passwordHash
     * @param string   $name
     * @param Module[] $allowedModules
     *
     * @return self
     */
    public static function build(string $username, string $passwordHash, string $name, array $allowedModules): self
    {
        return new self(
            id: 0,
            username: $username,
            passwordHash: $passwordHash,
            name: $name,
            allowedModules: $allowedModules,
        );
    }

    /**
     * @param int $id
     *
     * @return self|null
     */
    public static function loadById(int $id): ?self
    {
        return self::selectById($id);
    }

    /**
     * @param string $username
     *
     * @return self|null
     */
    public static function loadByUsername(string $username): ?self
    {
        return self::selectByUsername($username);
    }

    /**
     * To string.
     */
    public function __toString(): string
    {
        return $this->username;
    }

    /**
     * Builds a model from a row.
     *
     * @param array{'Id': int, 'Username': string, 'PasswordHash': string, 'Name': string, 'AllowedModules': string[]} $row The row.
     *
     * @return self The model.
     */
    protected static function fromRow(array $row): User
    {
        return new self(
            id: $row['Id'],
            username: $row['Username'],
            passwordHash: $row['PasswordHash'],
            name: $row['Name'],
            allowedModules: array_map(fn(string $module) => Module::from($module), $row['AllowedModules']),
        );
    }

    /**
     * Builds a row from a model.
     *
     * @param self $model The model.
     *
     * @return array{'Id': int, 'Username': string, 'PasswordHash': string, 'Name': string, 'AllowedModules': string[]} The row.
     *
     * @disregard P1038
     */
    protected static function toRow(User $model): array
    {
        return [
            'Id'             => $model->id,
            'Username'       => $model->username,
            'PasswordHash'   => $model->passwordHash,
            'Name'           => $model->name,
            'AllowedModules' => array_map(fn(Module $module) => $module->value, $model->allowedModules),
        ];
    }

    /**
     * @param int $id
     */
    protected function onUpdateId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @param int      $id
     * @param string   $username
     * @param string   $passwordHash
     * @param string   $name
     * @param Module[] $allowedModules
     */
    private function __construct(
        public private(set) int $id,
        public private(set) readonly string $username,
        public private(set) readonly string $passwordHash,
        public private(set) readonly string $name,
        public private(set) readonly array $allowedModules,
    ) {}
}
