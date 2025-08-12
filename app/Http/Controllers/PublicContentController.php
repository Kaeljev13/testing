<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Request;

class PublicContentController extends Controller
{
    /**
     * Display a listing of published announcements
     */
    public function announcements()
    {
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        $query = Announcement::where('is_published', true)->with('admin');

        // If user is logged in and has a department, filter by visibility
        if ($userDepartment) {
            $query->visibleToDepartment($userDepartment);
        } else {
            // For non-logged in users or users without department, show only 'all' visibility
            $query->where('visibility_scope', 'all');
        }

        $announcements = $query->latest()->paginate(12);

        return view('public.announcements.index', compact('announcements'));
    }

    /**
     * Display a specific published announcement
     */
    public function showAnnouncement(Announcement $announcement)
    {
        // Only show published announcements
        if (!$announcement->is_published) {
            abort(404);
        }

        // Check if user can view this announcement based on department visibility
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        if ($userDepartment) {
            if (!$announcement->isVisibleToDepartment($userDepartment)) {
                abort(404);
            }
        } else {
            // For non-logged in users, only show 'all' visibility announcements
            if ($announcement->visibility_scope !== 'all') {
                abort(404);
            }
        }

        return view('public.announcements.show', compact('announcement'));
    }

    /**
     * Display a listing of published events
     */
    public function events()
    {
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        $query = Event::where('is_published', true)->with('admin');

        // If user is logged in and has a department, filter by visibility
        if ($userDepartment) {
            $query->visibleToDepartment($userDepartment);
        } else {
            // For non-logged in users or users without department, show only 'all' visibility
            $query->where('visibility_scope', 'all');
        }

        $events = $query->orderBy('event_date', 'asc')->paginate(12);

        return view('public.events.index', compact('events'));
    }

    /**
     * Display a specific published event
     */
    public function showEvent(Event $event)
    {
        // Only show published events
        if (!$event->is_published) {
            abort(404);
        }

        // Check if user can view this event based on department visibility
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        if ($userDepartment) {
            if (!$event->isVisibleToDepartment($userDepartment)) {
                abort(404);
            }
        } else {
            // For non-logged in users, only show 'all' visibility events
            if ($event->visibility_scope !== 'all') {
                abort(404);
            }
        }

        return view('public.events.show', compact('event'));
    }

    /**
     * Display a listing of published news
     */
    public function news()
    {
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        $query = News::where('is_published', true)->with('admin');

        // If user is logged in and has a department, filter by visibility
        if ($userDepartment) {
            $query->visibleToDepartment($userDepartment);
        } else {
            // For non-logged in users or users without department, show only 'all' visibility
            $query->where('visibility_scope', 'all');
        }

        $news = $query->latest()->paginate(12);

        return view('public.news.index', compact('news'));
    }

    /**
     * Display a specific published news article
     */
    public function showNews(News $news)
    {
        // Only show published news
        if (!$news->is_published) {
            abort(404);
        }

        // Check if user can view this news based on department visibility
        $user = auth()->user();
        $userDepartment = $user ? $user->department : null;

        if ($userDepartment) {
            if (!$news->isVisibleToDepartment($userDepartment)) {
                abort(404);
            }
        } else {
            // For non-logged in users, only show 'all' visibility news
            if ($news->visibility_scope !== 'all') {
                abort(404);
            }
        }

        return view('public.news.show', compact('news'));
    }
}
