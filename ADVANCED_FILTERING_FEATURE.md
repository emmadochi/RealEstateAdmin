# Advanced Filtering & Search Feature

## Overview
This feature adds comprehensive filtering and search capabilities across the application with support for multiple criteria, saved filter presets, and a reusable filter panel component.

## Components Created

### 1. FilterBuilder Utility (`app/utilities/FilterBuilder.php`)
A powerful query builder for constructing complex filter queries with support for:
- Multiple WHERE conditions (AND/OR)
- LIKE searches
- IN/NOT IN conditions
- BETWEEN ranges
- JOIN clauses
- ORDER BY and LIMIT
- Request parameter parsing

### 2. FilterPreset Model (`app/models/FilterPreset.php`)
Manages user-defined filter presets:
- Save filter configurations per user and module
- Load saved presets
- Update and delete presets
- JSON storage of filter criteria

### 3. FilterPresetController (`app/controllers/FilterPresetController.php`)
API endpoints for filter preset management:
- `POST /api/filter-presets/save` - Save a new preset
- `GET /api/filter-presets/load` - Load a specific preset
- `DELETE /api/filter-presets/delete` - Delete a preset
- `GET /api/filter-presets/list` - List all presets for a module

### 4. Filter Panel Component (`app/views/partials/filter_panel.php`)
Reusable filter UI component with:
- Multiple field types (text, date, select, multiselect, range)
- Collapsible panel
- Preset selection dropdown
- Save preset modal
- Responsive design

### 5. Database Migration (`database/migrations/007_create_filter_presets_table.php`)
Creates the `filter_presets` table to store user filter configurations.

## Implementation Example: Properties Module

The Properties module has been enhanced with advanced filtering:

### Available Filters:
- **Search**: Text search across title, description, and location
- **Status**: Filter by property status (pending, approved, sold, etc.)
- **Type**: Filter by property type
- **Assigned To**: Filter by assigned marketer
- **Price Range**: Min/max price filtering
- **Date Range**: Filter by creation date

### Usage:
```php
// In PropertyController
$filterConfig = [
    'module' => 'properties',
    'fields' => [
        'search' => ['type' => 'text', 'placeholder' => 'Search...'],
        'status' => ['type' => 'select', 'options' => [...]],
        // ... more fields
    ],
    'currentFilters' => $filters,
    'presets' => $presets
];

// In view
partial('partials/filter_panel', ['filterConfig' => $filterConfig]);
```

## Features

### 1. Multiple Filter Criteria
- Combine multiple filters with AND logic
- Support for OR conditions via FilterBuilder
- Range filters (price, date)
- Text search across multiple fields

### 2. Saved Filter Presets
- Users can save frequently used filter combinations
- Presets are module-specific
- Quick access via dropdown
- One-click application of saved filters

### 3. Reusable Components
- FilterBuilder can be used in any controller
- Filter panel component can be included in any view
- Consistent UI/UX across modules

### 4. Role-Based Filtering
- Filters respect role-based access control
- Clients see only their properties
- Marketers see only assigned properties
- Admins and Heads see all with full filtering

## Database Schema

```sql
CREATE TABLE filter_presets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    module VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    filters TEXT NOT NULL,  -- JSON encoded
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_module (user_id, module),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## Extending to Other Modules

To add advanced filtering to other modules:

1. **Update Controller**:
```php
use App\Utilities\FilterBuilder;
use App\Models\FilterPreset;

// Build filters
$filterBuilder = new FilterBuilder();
$filterBuilder->where('field', $value);
// ... more filters

// Get presets
$presetModel = new FilterPreset();
$presets = $presetModel->getUserPresets($user['id'], 'module_name');
```

2. **Configure Filter Panel**:
```php
$filterConfig = [
    'module' => 'module_name',
    'fields' => [
        // Define filter fields
    ],
    'currentFilters' => $filters,
    'presets' => $presets
];
```

3. **Include in View**:
```php
partial('partials/filter_panel', ['filterConfig' => $filterConfig]);
```

## Benefits

1. **Improved User Experience**: Users can quickly find what they need with multiple filter options
2. **Time Saving**: Saved presets eliminate repetitive filter setup
3. **Consistency**: Reusable components ensure consistent filtering across modules
4. **Scalability**: Easy to add filtering to new modules
5. **Performance**: Database-level filtering is more efficient than post-query filtering

## Future Enhancements

- Export filtered results
- Share filter presets between users
- Advanced date range presets (Last 7 days, This month, etc.)
- Filter validation and error handling
- Filter history/undo functionality

