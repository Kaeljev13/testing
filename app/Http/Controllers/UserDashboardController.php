<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\News;
use App\Services\NotificationService;

class UserDashboardController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $user = auth()->user();
        $userDepartment = $user->department;

        // Get published announcements visible to user's department
        $announcements = Announcement::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->with('admin')
            ->latest()
            ->take(6)
            ->get();

        // Get published events visible to user's department
        // Show both upcoming and recent past events for better user experience
        $events = Event::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->with('admin')
            ->where(function($query) {
                // Show upcoming events and events from the last 30 days
                $query->where('event_date', '>=', now()->subDays(30))
                      ->orWhereNull('event_date'); // Include TBD events
            })
            ->orderByRaw('CASE WHEN event_date IS NULL THEN 1 ELSE 0 END') // TBD events last
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        // Get published news visible to user's department
        $news = News::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->with('admin')
            ->latest()
            ->take(6)
            ->get();

        // Get statistics for the hero section (filtered by department)
        $totalAnnouncements = Announcement::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->count();
        $totalEvents = Event::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->count();
        $totalNews = News::where('is_published', true)
            ->visibleToDepartment($userDepartment)
            ->count();

        // Get notification data for the current user
        $unreadNotificationsCount = $this->notificationService->getUnreadCount($user);
        $recentNotifications = $this->notificationService->getRecentNotifications($user, 5);

        return view('user.dashboard', compact(
            'announcements',
            'events',
            'news',
            'totalAnnouncements',
            'totalEvents',
            'totalNews',
            'unreadNotificationsCount',
            'recentNotifications'
        ));
    }
}
