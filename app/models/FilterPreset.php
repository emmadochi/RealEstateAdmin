<?php
/**
 * Filter Preset Model
 * 
 * Handles saving and retrieving user filter presets
 */

namespace App\Models;

use App\Core\BaseModel;

class FilterPreset extends BaseModel
{
    protected $table = 'filter_presets';
    protected $primaryKey = 'id';

    /**
     * Get presets for a user and module
     * 
     * @param int $userId
     * @param string $module
     * @return array
     */
    public function getUserPresets(int $userId, string $module): array
    {
        return $this->findAll([
            'user_id' => $userId,
            'module' => $module
        ], 'name ASC');
    }

    /**
     * Get a specific preset
     * 
     * @param int $presetId
     * @param int $userId
     * @return array|null
     */
    public function getPreset(int $presetId, int $userId): ?array
    {
        $preset = $this->findOne(['id' => $presetId, 'user_id' => $userId]);
        if ($preset && $preset['filters']) {
            $preset['filters'] = json_decode($preset['filters'], true);
        }
        return $preset;
    }

    /**
     * Save a preset
     * 
     * @param int $userId
     * @param string $module
     * @param string $name
     * @param array $filters
     * @return int|false Preset ID or false on failure
     */
    public function savePreset(int $userId, string $module, string $name, array $filters)
    {
        $data = [
            'user_id' => $userId,
            'module' => $module,
            'name' => $name,
            'filters' => json_encode($filters),
            'created_at' => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }

    /**
     * Update a preset
     * 
     * @param int $presetId
     * @param int $userId
     * @param string $name
     * @param array $filters
     * @return bool
     */
    public function updatePreset(int $presetId, int $userId, string $name, array $filters): bool
    {
        $data = [
            'name' => $name,
            'filters' => json_encode($filters),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        return $this->update($presetId, $data, ['user_id' => $userId]);
    }

    /**
     * Delete a preset
     * 
     * @param int $presetId
     * @param int $userId
     * @return bool
     */
    public function deletePreset(int $presetId, int $userId): bool
    {
        return $this->delete($presetId, ['user_id' => $userId]);
    }
}


