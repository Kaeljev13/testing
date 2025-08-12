<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only see their own events
        if ($admin->isDepartmentAdmin()) {
            $events = Event::with('admin')
                           ->where('admin_id', $admin->id)
                           ->latest()
                           ->get();
            return view('department-admin.events.index', compact('events'));
        }

        // Office admins can only see events for their office
        if ($admin->isOfficeAdmin()) {
            $events = Event::with('admin')
                           ->where('target_office', $admin->office)
                           ->latest()
                           ->get();
            return view('office-admin.events.index', compact('events'));
        }

        // Super admins and regular admins can see all events
        $events = Event::with('admin')->latest()->get();

        // Determine view based on admin type
        if ($admin->isSuperAdmin()) {
            return view('superadmin.events.index', compact('events'));
        }

        return view('superadmin.events.index', compact('events'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.events.create');
        }

        if ($admin->isOfficeAdmin()) {
            return view('office-admin.events.create');
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.events.create');
        }

        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date|after_or_equal:today',
            'event_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv,flv,webm|max:51200',
            'csv_file' => 'nullable|mimes:csv,txt|max:2048',
            'is_published' => 'boolean',
            'visibility_scope' => 'required|in:department,office,all',
            'target_department' => 'nullable|in:BSIT,BSBA,BEED,BSHM,BSED',
            'target_office' => 'nullable|in:NSTP,SSC,GUIDANCE,REGISTRAR,CLINIC',
        ]);

        // Handle file uploads
        $imagePath = null;
        $videoPath = null;
        $csvPath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('event-images', 'public');
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('event-videos', 'public');
        }

        if ($request->hasFile('csv_file')) {
            $csvPath = $request->file('csv_file')->store('event-csv', 'public');
        }

        // Handle department and office visibility logic
        $admin = Auth::guard('admin')->user();
        $visibilityScope = $request->input('visibility_scope', 'all');
        $targetDepartment = null;
        $targetOffice = null;

        // If department admin and scope is department, set target to admin's department
        if ($admin->isDepartmentAdmin() && $visibilityScope === 'department') {
            $targetDepartment = $admin->department;
        } elseif ($admin->isOfficeAdmin()) {
            // Office admins always create content for their office
            $targetOffice = $admin->office;
            $visibilityScope = 'office';
        } elseif ($visibilityScope === 'department' && $request->has('target_department')) {
            $targetDepartment = $request->input('target_department');
        } elseif ($visibilityScope === 'office' && $request->has('target_office')) {
            $targetOffice = $request->input('target_office');
        }

        Event::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'event_date' => $request->input('event_date'),
            'event_time' => $request->input('event_time'),
            'location' => $request->input('location'),
            'image' => $imagePath,
            'video' => $videoPath,
            'csv_file' => $csvPath,
            'is_published' => $request->has('is_published'),
            'visibility_scope' => $visibilityScope,
            'target_department' => $targetDepartment,
            'target_office' => $targetOffice,
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.events.index')
                ->with('success', 'Event created successfully!');
        }

        if ($admin->isOfficeAdmin()) {
            return redirect()->route('office-admin.events.index')
                ->with('success', 'Event created successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.events.index')
                ->with('success', 'Event created successfully!');
        }

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only view their own events
        if ($admin->isDepartmentAdmin() && $event->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this event.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.events.show', compact('event'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.events.show', compact('event'));
        }

        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only edit their own events
        if ($admin->isDepartmentAdmin() && $event->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this event.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.events.edit', compact('event'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.events.edit', compact('event'));
        }

        return view('superadmin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        // DEBUG: Log the incoming request
        \Log::info('Event Update Debug - Event ID: ' . $event->id, [
            'request_data' => $request->all(),
            'has_image_file' => $request->hasFile('image'),
            'files' => $request->allFiles(),
            'current_image' => $event->image,
        ]);

        // For updates, only validate date as future if it's being changed to a new date
        $dateValidation = 'required|date';
        $newEventDate = $request->input('event_date');
        $currentEventDate = $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : null;

        // Only require future date if the date is being changed to a new value
        if ($newEventDate !== $currentEventDate && $newEventDate) {
            $dateValidation = 'required|date|after_or_equal:today';
        }

        $admin = Auth::guard('admin')->user();

        $validationRules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => $dateValidation,
            'event_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv,flv,webm|max:51200',
            'csv_file' => 'nullable|mimes:csv,txt|max:2048',
            'is_published' => 'boolean',
        ];

        // Add visibility scope validation for superadmin
        if ($admin->isSuperAdmin()) {
            $validationRules['visibility_scope'] = 'required|in:department,office,all';
            $validationRules['target_department'] = 'nullable|in:BSIT,BSBA,BEED,BSHM,BSED';
            $validationRules['target_office'] = 'nullable|in:NSTP,SSC,GUIDANCE,REGISTRAR,CLINIC';
        }

        $request->validate($validationRules);

        // Handle file uploads
        $updateData = [
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'event_date' => $request->input('event_date'),
            'event_time' => $request->input('event_time'),
            'location' => $request->input('location'),
            'is_published' => $request->has('is_published'),
        ];

        // Handle visibility scope and targets for superadmin
        if ($admin->isSuperAdmin()) {
            $visibilityScope = $request->input('visibility_scope', 'all');
            $targetDepartment = null;
            $targetOffice = null;

            if ($visibilityScope === 'department' && $request->has('target_department')) {
                $targetDepartment = $request->input('target_department');
            } elseif ($visibilityScope === 'office' && $request->has('target_office')) {
                $targetOffice = $request->input('target_office');
            }

            $updateData['visibility_scope'] = $visibilityScope;
            $updateData['target_department'] = $targetDepartment;
            $updateData['target_office'] = $targetOffice;
        }

        // Handle image removal
        if ($request->has('remove_image') && $event->image) {
            if (\Storage::disk('public')->exists($event->image)) {
                \Storage::disk('public')->delete($event->image);
            }
            $updateData['image'] = null;
        } elseif ($request->hasFile('image')) {
            // Delete old image if exists
            if ($event->image && \Storage::disk('public')->exists($event->image)) {
                \Storage::disk('public')->delete($event->image);
            }
            $updateData['image'] = $request->file('image')->store('event-images', 'public');
        }

        // Handle video removal
        if ($request->has('remove_video') && $event->video) {
            if (\Storage::disk('public')->exists($event->video)) {
                \Storage::disk('public')->delete($event->video);
            }
            $updateData['video'] = null;
        } elseif ($request->hasFile('video')) {
            // Delete old video if exists
            if ($event->video && \Storage::disk('public')->exists($event->video)) {
                \Storage::disk('public')->delete($event->video);
            }
            $updateData['video'] = $request->file('video')->store('event-videos', 'public');
        }

        // Handle CSV removal
        if ($request->has('remove_csv') && $event->csv_file) {
            if (\Storage::disk('public')->exists($event->csv_file)) {
                \Storage::disk('public')->delete($event->csv_file);
            }
            $updateData['csv_file'] = null;
        } elseif ($request->hasFile('csv_file')) {
            // Delete old CSV if exists
            if ($event->csv_file && \Storage::disk('public')->exists($event->csv_file)) {
                \Storage::disk('public')->delete($event->csv_file);
            }
            $updateData['csv_file'] = $request->file('csv_file')->store('event-csv', 'public');
        }

        $event->update($updateData);

        // DEBUG: Log the result after update
        $event->refresh();
        \Log::info('Event Update Debug - After Update', [
            'event_id' => $event->id,
            'final_image' => $event->image,
            'update_data_image' => $updateData['image'] ?? 'NOT_SET',
            'updated_at' => $event->updated_at,
        ]);

        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.events.index')
                ->with('success', 'Event updated successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.events.index')
                ->with('success', 'Event updated successfully!');
        }

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only delete their own events
        if ($admin->isDepartmentAdmin() && $event->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this event.');
        }

        // Delete associated files
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        if ($event->video && Storage::disk('public')->exists($event->video)) {
            Storage::disk('public')->delete($event->video);
        }

        if ($event->csv_file && Storage::disk('public')->exists($event->csv_file)) {
            Storage::disk('public')->delete($event->csv_file);
        }

        $event->delete();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.events.index')
                ->with('success', 'Event deleted successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.events.index')
                ->with('success', 'Event deleted successfully!');
        }

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
