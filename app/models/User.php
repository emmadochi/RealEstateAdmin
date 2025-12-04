<?php
/**
 * User Model
 * 
 * Handles user data operations
 * Extends BaseModel for automatic CRUD operations
 */

namespace App\Models;

use App\Core\BaseModel;
use App\Utilities\Security;

class User extends BaseModel
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    /**
     * Find user by email
     * 
     * @param string $email
     * @return array|null
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findOne(['email' => $email]);
    }

    /**
     * Update user password
     * 
     * @param int $userId
     * @param string $newPassword
     * @return int Number of affected rows
     */
    public function updatePassword(int $userId, string $newPassword): int
    {
        $hashedPassword = Security::hashPassword($newPassword);
        return $this->update($userId, ['password' => $hashedPassword]);
    }

    /**
     * Update user status
     * 
     * @param int $userId
     * @param string $status
     * @return int Number of affected rows
     */
    public function updateStatus(int $userId, string $status): int
    {
        return $this->update($userId, ['status' => $status]);
    }

    /**
     * Set password reset token
     * 
     * @param int $userId
     * @param string $token
     * @param int $expiresInHours
     * @return int Number of affected rows
     */
    public function setPasswordResetToken(int $userId, string $token, int $expiresInHours = 1): int
    {
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$expiresInHours} hours"));
        return $this->update($userId, [
            'password_reset_token' => $token,
            'password_reset_expires' => $expiresAt
        ]);
    }

    /**
     * Find user by password reset token
     * 
     * @param string $token
     * @return array|null
     */
    public function findByResetToken(string $token): ?array
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE password_reset_token = ? 
                AND password_reset_expires > NOW() 
                LIMIT 1";
        return $this->getDb()->fetch($sql, [$token]);
    }

    /**
     * Clear password reset token
     * 
     * @param int $userId
     * @return int Number of affected rows
     */
    public function clearPasswordResetToken(int $userId): int
    {
        return $this->update($userId, [
            'password_reset_token' => null,
            'password_reset_expires' => null
        ]);
    }

    /**
     * Update last login timestamp
     * 
     * @param int $userId
     * @return int Number of affected rows
     */
    public function updateLastLogin(int $userId): int
    {
        return $this->update($userId, ['last_login' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get users by role
     * 
     * @param string $role
     * @return array
     */
    public function getByRole(string $role): array
    {
        return $this->findAll(['role' => $role]);
    }

    /**
     * Get users by unit
     * 
     * @param string $unit
     * @return array
     */
    public function getByUnit(string $unit): array
    {
        return $this->findAll(['unit' => $unit]);
    }

    /**
     * Get active users
     * 
     * @return array
     */
    public function getActive(): array
    {
        return $this->findAll(['status' => 'active']);
    }
}

