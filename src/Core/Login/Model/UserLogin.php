<?php

declare(strict_types=1);

namespace App\Core\Login\Model;

use App\Repository\UserLoginModelTrait;

/**
 * UserLogin model.
 */
class UserLogin
{
    use UserLoginModelTrait;

    /**
     * @param User   $user
     * @param string $cookieValue
     *
     * @return self
     */
    public static function build(User $user, string $cookieValue): self
    {
        return new self(
            id: 0,
            userId: $user->id,
            cookieValue: $cookieValue,
        );
    }

    /**
     * @param string $cookieValue
     *
     * @return self|null
     */
    public static function loadByCookieValue(string $cookieValue): ?self
    {
        return self::selectByCookieValue($cookieValue);
    }

    /**
     * @return self
     */
    public function create(): self
    {
        return $this->insert();
    }

    /**
     * @var User $user
     */
    public User $user {
        get => User::loadById($this->userId);
    }

    /**
     * Builds a model from a row.
     *
     * @param array{'Id': int, 'UserId': int, 'CookieValue': string} $row The row.
     *
     * @return self The model.
     */
    protected static function fromRow(array $row): UserLogin
    {
        return new self(
            id: $row['Id'],
            userId: $row['UserId'],
            cookieValue: $row['CookieValue'],
        );
    }

    /**
     * Builds a row from a model.
     *
     * @param self $model The model.
     *
     * @return array{'Id': int, 'UserId': int, 'CookieValue': string} The row.
     *
     * @disregard P1038
     */
    protected static function toRow(UserLogin $model): array
    {
        return [
            'Id'          => $model->id,
            'UserId'      => $model->userId,
            'CookieValue' => $model->cookieValue,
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
     * @param int    $id
     * @param int    $userId
     * @param string $cookieValue
     */
    private function __construct(
        public private(set) int $id,
        public private(set) readonly int $userId,
        public private(set) readonly string $cookieValue,
    ) {}
}
