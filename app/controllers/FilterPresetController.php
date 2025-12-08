<?php
/**
 * Filter Preset Controller
 * 
 * Handles saving, loading, and deleting filter presets
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\FilterPreset;
use App\Utilities\Security;

class FilterPresetController extends BaseController
{
    private $presetModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->presetModel = new FilterPreset();
    }

    /**
     * Save a filter preset
     */
    public function save(): void
    {
        $user = $this->getUser();
        
        // Handle JSON request body
        $input = json_decode(file_get_contents('php://input'), true);
        if ($input) {
            $module = $input['module'] ?? '';
            $name = $input['name'] ?? '';
            $filters = $input['filters'] ?? [];
        } else {
            $module = $this->input('module');
            $name = $this->input('name');
            $filters = $this->input('filters', []);
        }

        if (!$module || !$name) {
            $this->json([
                'success' => false,
                'message' => 'Module and name are required'
            ], 400);
            return;
        }

        $presetId = $this->presetModel->savePreset(
            $user['id'],
            $module,
            Security::sanitize($name),
            $filters
        );

        if ($presetId) {
            $this->json([
                'success' => true,
                'message' => 'Preset saved successfully',
                'preset_id' => $presetId
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'Failed to save preset'
            ], 500);
        }
    }

    /**
     * Load a filter preset
     */
    public function load(): void
    {
        $user = $this->getUser();
        $presetId = (int)$this->input('preset_id');

        $preset = $this->presetModel->getPreset($presetId, $user['id']);

        if ($preset) {
            $this->json([
                'success' => true,
                'preset' => $preset
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'Preset not found'
            ], 404);
        }
    }

    /**
     * Delete a filter preset
     */
    public function delete(): void
    {
        $user = $this->getUser();
        $presetId = (int)$this->input('preset_id');

        $success = $this->presetModel->deletePreset($presetId, $user['id']);

        if ($success) {
            $this->json([
                'success' => true,
                'message' => 'Preset deleted successfully'
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'Failed to delete preset'
            ], 500);
        }
    }

    /**
     * List presets for a module
     */
    public function list(): void
    {
        $user = $this->getUser();
        $module = $this->input('module');

        if (!$module) {
            $this->json([
                'success' => false,
                'message' => 'Module is required'
            ], 400);
            return;
        }

        $presets = $this->presetModel->getUserPresets($user['id'], $module);

        $this->json([
            'success' => true,
            'presets' => $presets
        ]);
    }
}

