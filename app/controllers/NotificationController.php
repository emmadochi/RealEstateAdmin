<?php
/**
 * Notification Controller
 * 
 * Handles user notifications display
 */

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\ActivityLog;

class NotificationController extends BaseController
{
    private $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->activityLog = new ActivityLog();
    }

    /**
     * Display all notifications (activity logs)
     */
    public function index(): void
    {
        $user = $this->getUser();
        
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/dashboard');
            return;
        }

        $userId = $user['id'];

        // Get all activities for this user (as notifications)
        $notifications = $this->activityLog->getByUser($userId, 100);

        // Format notifications with time ago
        $formattedNotifications = [];
        foreach ($notifications as $notification) {
            $formattedNotifications[] = [
                'id' => $notification['id'],
                'action' => $notification['action'] ?? 'action',
                'description' => $notification['description'] ?? '',
                'model_type' => $notification['model_type'] ?? null,
                'model_id' => $notification['model_id'] ?? null,
                'created_at' => $notification['created_at'] ?? null,
                'time_ago' => $this->timeAgo($notification['created_at'] ?? null)
            ];
        }

        $this->render('notifications/index', [
            'pageTitle' => 'Notifications',
            'notifications' => $formattedNotifications
        ]);
    }

    /**
     * Get time ago string
     * 
     * @param string|null $datetime
     * @return string
     */
    private function timeAgo(?string $datetime): string
    {
        if (!$datetime) {
            return 'Unknown time';
        }

        $timestamp = strtotime($datetime);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 2592000) {
            $weeks = floor($diff / 604800);
            return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
        } else {
            return date('M d, Y', $timestamp);
        }
    }
}

