<?php
/**
 * Property Controller
 * 
 * Handles property CRUD operations
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\FilterPreset;
use App\Utilities\Validator;
use App\Utilities\FileUpload;
use App\Utilities\Security;
use App\Utilities\FilterBuilder;

class PropertyController extends BaseController
{
    private $propertyModel;
    private $imageModel;
    private $activityLog;
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->propertyModel = new Property();
        $this->imageModel = new PropertyImage();
        $this->activityLog = new ActivityLog();
        $this->userModel = new User();
    }

    /**
     * List all properties
     */
    public function index(): void
    {
        $user = $this->getUser();
        $userRole = $user['role'] ?? '';

        // Get all filter parameters
        $filters = [
            'status' => $this->input('status'),
            'search' => $this->input('search'),
            'marketer_id' => $this->input('marketer_id'),
            'type' => $this->input('type'),
            'price_min' => $this->input('price_min'),
            'price_max' => $this->input('price_max'),
            'date_from' => $this->input('date_from'),
            'date_to' => $this->input('date_to'),
        ];

        $db = \App\Core\Database::getInstance();
        $filterBuilder = new FilterBuilder();

        // Role-based base query
        if ($userRole === ROLE_MARKETER) {
            $filterBuilder->where('assigned_to', $user['id']);
        } elseif ($userRole === ROLE_CLIENT) {
            // Clients see only properties linked to their invoices
            $sql = "SELECT DISTINCT p.* 
                    FROM properties p
                    INNER JOIN invoices i ON p.property_id = i.property_id
                    WHERE i.client_id = ?";
            $params = [$user['id']];
            
            // Apply additional filters
            if ($filters['status']) {
                $sql .= " AND p.status = ?";
                $params[] = $filters['status'];
            }
            
            if ($filters['search']) {
                $sql .= " AND (p.title LIKE ? OR p.description LIKE ? OR p.location LIKE ?)";
                $searchTerm = "%{$filters['search']}%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            $sql .= " ORDER BY p.created_at DESC";
            $properties = $db->fetchAll($sql, $params);
        } else {
            // Build SQL query with filters
            $sql = "SELECT p.* FROM properties p";
            $params = [];

            // Apply filters
            if ($filters['status']) {
                $filterBuilder->where('status', $filters['status'], '=', 'p');
            }
            
            if ($filters['marketer_id']) {
                $filterBuilder->where('assigned_to', $filters['marketer_id'], '=', 'p');
            }
            
            if ($filters['type']) {
                $filterBuilder->where('type', $filters['type'], '=', 'p');
            }
            
            if ($filters['price_min'] || $filters['price_max']) {
                if ($filters['price_min'] && $filters['price_max']) {
                    $filterBuilder->where('price', [(float)$filters['price_min'], (float)$filters['price_max']], 'BETWEEN', 'p');
                } elseif ($filters['price_min']) {
                    $filterBuilder->where('price', (float)$filters['price_min'], '>=', 'p');
                } elseif ($filters['price_max']) {
                    $filterBuilder->where('price', (float)$filters['price_max'], '<=', 'p');
                }
            }
            
            if ($filters['date_from'] || $filters['date_to']) {
                if ($filters['date_from'] && $filters['date_to']) {
                    $filterBuilder->where('created_at', [$filters['date_from'], $filters['date_to']], 'BETWEEN', 'p');
                } elseif ($filters['date_from']) {
                    $filterBuilder->where('created_at', $filters['date_from'], '>=', 'p');
                } elseif ($filters['date_to']) {
                    $filterBuilder->where('created_at', $filters['date_to'], '<=', 'p');
                }
            }
            
            if ($filters['search']) {
                $filterBuilder->orWhere(function($subBuilder) use ($filters) {
                    $subBuilder->where('title', $filters['search'], 'LIKE', 'p');
                    $subBuilder->where('description', $filters['search'], 'LIKE', 'p');
                    $subBuilder->where('location', $filters['search'], 'LIKE', 'p');
                });
            }

            $filterBuilder->orderBy('p.created_at', 'DESC');
            $queryParts = $filterBuilder->build();
            
            $sql .= ' ' . $queryParts['joins'];
            $sql .= ' ' . $queryParts['where'];
            $sql .= ' ' . $queryParts['orderBy'];
            
            $properties = $db->fetchAll($sql, $queryParts['params']);
        }

        // Get marketers for filter dropdown
        $marketers = $this->userModel->getByRole(ROLE_MARKETER);
        
        // Get property types for filter
        $propertyTypes = $db->fetchAll("SELECT DISTINCT type FROM properties WHERE type IS NOT NULL AND type != '' ORDER BY type");
        $typeOptions = ['' => 'All Types'];
        foreach ($propertyTypes as $pt) {
            $typeOptions[$pt['type']] = ucfirst($pt['type']);
        }

        // Get filter presets
        $presetModel = new FilterPreset();
        $presets = $presetModel->getUserPresets($user['id'], 'properties');

        // Format data for display (keep price as numeric for view to format)
        $tableData = [];
        foreach ($properties as $property) {
            $tableData[] = [
                'id' => $property['property_id'],
                'title' => $property['title'],
                'type' => $property['type'],
                'location' => $property['location'] ?? '-',
                'price' => (float)($property['price'] ?? 0), // Keep as numeric
                'status' => $property['status'], // Keep original status for badge logic
                'created_at' => date('M d, Y', strtotime($property['created_at']))
            ];
        }

        // Prepare filter configuration
        $filterConfig = [
            'module' => 'properties',
            'fields' => [
                'search' => [
                    'type' => 'text',
                    'placeholder' => 'Search by title, description, or location...',
                    'label' => 'Search',
                    'col' => 'col-md-3'
                ],
                'status' => [
                    'type' => 'select',
                    'options' => [
                        '' => 'All Statuses',
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'sold' => 'Sold',
                        'rented' => 'Rented',
                        'archived' => 'Archived'
                    ],
                    'label' => 'Status',
                    'col' => 'col-md-2'
                ],
                'type' => [
                    'type' => 'select',
                    'options' => $typeOptions,
                    'label' => 'Property Type',
                    'col' => 'col-md-2'
                ],
                'marketer_id' => [
                    'type' => 'select',
                    'options' => array_merge(['' => 'All Marketers'], array_column($marketers, 'full_name', 'id')),
                    'label' => 'Assigned To',
                    'col' => 'col-md-2'
                ],
                'price_min' => [
                    'type' => 'number',
                    'placeholder' => 'Min Price',
                    'label' => 'Price Range',
                    'col' => 'col-md-2'
                ],
                'price_max' => [
                    'type' => 'number',
                    'placeholder' => 'Max Price',
                    'label' => '',
                    'col' => 'col-md-2'
                ],
                'date_from' => [
                    'type' => 'date',
                    'label' => 'Date From',
                    'col' => 'col-md-2'
                ],
                'date_to' => [
                    'type' => 'date',
                    'label' => 'Date To',
                    'col' => 'col-md-2'
                ]
            ],
            'currentFilters' => array_filter($filters),
            'presets' => $presets,
            'showAdvanced' => !empty(array_filter($filters))
        ];

        $this->render('properties/index', [
            'pageTitle' => 'Properties',
            'properties' => $tableData,
            'marketers' => $marketers,
            'currentFilters' => array_filter($filters),
            'filterConfig' => $filterConfig
        ]);
    }

    /**
     * Show create property form
     */
    public function create(): void
    {
        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        $this->render('properties/create', [
            'pageTitle' => 'Add New Property',
            'marketers' => $marketers
        ]);
    }

    /**
     * Store new property
     */
    public function store(): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/properties/create');
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'price' => $this->input('price'),
            'type' => $this->input('type'),
            'location' => $this->input('location'),
            'bedrooms' => $this->input('bedrooms'),
            'bathrooms' => $this->input('bathrooms'),
            'area_sqft' => $this->input('area_sqft'),
            'status' => $this->input('status', PROPERTY_AVAILABLE),
            'assigned_to' => $this->input('assigned_to') ?: null
        ];

        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'type' => 'required',
            'status' => 'required'
        ])) {
            $errors = $validator->getErrors();
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect('/properties/create');
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);
        $data['created_by'] = $this->getUserId();

        // Create property
        $propertyId = $this->propertyModel->create($data);

        // Handle image uploads
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $upload = new FileUpload('image');
            $uploadedFiles = $upload->uploadMultiple($_FILES['images']);
            
            foreach ($uploadedFiles as $index => $filename) {
                $this->imageModel->create([
                    'property_id' => $propertyId,
                    'file_path' => $filename,
                    'is_primary' => $index === 0 ? 1 : 0,
                    'uploaded_by' => $this->getUserId()
                ]);
            }
        }

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_CREATE,
            'properties',
            $propertyId,
            "Created property: {$data['title']}"
        );

        $this->setFlash('success', 'Property created successfully!');
        $this->redirect('/properties');
    }

    /**
     * Show property details
     */
    public function show(int $id): void
    {
        $property = $this->propertyModel->getWithImages($id);

        if (!$property) {
            $this->setFlash('error', 'Property not found.');
            $this->redirect('/properties');
            return;
        }

        // Get creator and assignee info
        if ($property['created_by']) {
            $creator = $this->userModel->find($property['created_by']);
            $property['creator_name'] = $creator['full_name'] ?? 'Unknown';
        }

        if ($property['assigned_to']) {
            $assignee = $this->userModel->find($property['assigned_to']);
            $property['assignee_name'] = $assignee['full_name'] ?? 'Unknown';
        }

        $this->render('properties/show', [
            'pageTitle' => $property['title'],
            'property' => $property
        ]);
    }

    /**
     * Show edit property form
     */
    public function edit(int $id): void
    {
        $property = $this->propertyModel->getWithImages($id);

        if (!$property) {
            $this->setFlash('error', 'Property not found.');
            $this->redirect('/properties');
            return;
        }

        $marketers = $this->userModel->getByRole(ROLE_MARKETER);

        $this->render('properties/edit', [
            'pageTitle' => 'Edit Property',
            'property' => $property,
            'marketers' => $marketers
        ]);
    }

    /**
     * Update property
     */
    public function update(int $id): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/properties/{$id}/edit");
            return;
        }

        // Validate input
        $validator = new Validator();
        $data = [
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'price' => $this->input('price'),
            'type' => $this->input('type'),
            'location' => $this->input('location'),
            'bedrooms' => $this->input('bedrooms'),
            'bathrooms' => $this->input('bathrooms'),
            'area_sqft' => $this->input('area_sqft'),
            'status' => $this->input('status'),
            'assigned_to' => $this->input('assigned_to') ?: null
        ];

        if (!$validator->validate($data, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'price' => 'required|numeric|min:0',
            'type' => 'required',
            'status' => 'required'
        ])) {
            $this->setFlash('error', 'Please fix the validation errors.');
            $this->redirect("/properties/{$id}/edit");
            return;
        }

        // Sanitize data
        $data = Security::sanitize($data);

        // Convert numeric fields to proper types
        $data['price'] = (float)($data['price'] ?? 0);
        $data['bedrooms'] = !empty($data['bedrooms']) ? (int)$data['bedrooms'] : null;
        $data['bathrooms'] = !empty($data['bathrooms']) ? (int)$data['bathrooms'] : null;
        $data['area_sqft'] = !empty($data['area_sqft']) ? (float)$data['area_sqft'] : null;

        // Update property
        $this->propertyModel->update($id, $data);

        // Handle new image uploads
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $upload = new FileUpload('image');
            $uploadedFiles = $upload->uploadMultiple($_FILES['images']);
            
            foreach ($uploadedFiles as $filename) {
                $this->imageModel->create([
                    'property_id' => $id,
                    'file_path' => $filename,
                    'is_primary' => 0,
                    'uploaded_by' => $this->getUserId()
                ]);
            }
        }

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_UPDATE,
            'properties',
            $id,
            "Updated property: {$data['title']}"
        );

        $this->setFlash('success', 'Property updated successfully!');
        $this->redirect('/properties');
    }

    /**
     * Delete property
     */
    public function delete(int $id): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/properties');
            return;
        }

        $property = $this->propertyModel->find($id);
        
        if (!$property) {
            $this->setFlash('error', 'Property not found.');
            $this->redirect('/properties');
            return;
        }

        // Delete images
        $images = $this->imageModel->findByProperty($id);
        foreach ($images as $image) {
            $this->imageModel->deleteImage($image['image_id']);
        }

        // Delete property
        $this->propertyModel->delete($id);

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_DELETE,
            'properties',
            $id,
            "Deleted property: {$property['title']}"
        );

        $this->setFlash('success', 'Property deleted successfully!');
        $this->redirect('/properties');
    }

    /**
     * Approve property
     */
    public function approve(int $id): void
    {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect('/properties');
            return;
        }

        $property = $this->propertyModel->find($id);
        
        if (!$property) {
            $this->setFlash('error', 'Property not found.');
            $this->redirect('/properties');
            return;
        }

        $this->propertyModel->approveProperty($id, $this->getUserId());

        // Log activity
        $this->activityLog->logAction(
            $this->getUserId(),
            ACTION_APPROVE,
            'properties',
            $id,
            "Approved property: {$property['title']}"
        );

        $this->setFlash('success', 'Property approved successfully!');
        $this->redirect('/properties');
    }

    /**
     * Set primary image
     */
    public function setPrimaryImage(int $propertyId, int $imageId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/properties/{$propertyId}/edit");
            return;
        }

        $this->imageModel->setPrimary($imageId, $propertyId);

        $this->setFlash('success', 'Primary image updated successfully.');
        $this->redirect("/properties/{$propertyId}/edit");
    }

    /**
     * Delete image
     */
    public function deleteImage(int $propertyId, int $imageId): void
    {
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid security token.');
            $this->redirect("/properties/{$propertyId}/edit");
            return;
        }

        $this->imageModel->deleteImage($imageId);

        $this->setFlash('success', 'Image deleted successfully.');
        $this->redirect("/properties/{$propertyId}/edit");
    }
}

