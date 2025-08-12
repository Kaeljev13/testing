<?php
namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only see their own announcements
        if ($admin->isDepartmentAdmin()) {
            $announcements = Announcement::with('admin')
                                        ->where('admin_id', $admin->id)
                                        ->latest()
                                        ->get();
            return view('department-admin.announcements.index', compact('announcements'));
        }

        // Office admins can only see announcements for their office
        if ($admin->isOfficeAdmin()) {
            $announcements = Announcement::with('admin')
                                        ->where('target_office', $admin->office)
                                        ->latest()
                                        ->get();
            return view('office-admin.announcements.index', compact('announcements'));
        }

        // Super admins and regular admins can see all announcements
        $announcements = Announcement::with('admin')->latest()->get();

        // Determine view based on admin type
        if ($admin->isSuperAdmin()) {
            return view('superadmin.announcements.index', compact('announcements'));
        }

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.announcements.create');
        }

        if ($admin->isOfficeAdmin()) {
            return view('office-admin.announcements.create');
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.announcements.create');
        }

        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'expires_at' => 'nullable|date|after:now',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'video' => 'nullable|mimes:mp4,avi,mov,wmv,flv,webm|max:51200',
            'csv_file' => 'nullable|mimes:csv,txt|max:2048',
            'is_published' => 'boolean',
            'visibility_scope' => 'required|in:department,office,all',
            'target_department' => 'nullable|in:BSIT,BSBA,BEED,BSHM,BSED',
            'target_office' => 'nullable|in:NSTP,SSC,GUIDANCE,REGISTRAR,CLINIC',
        ]);

        // Initialize file path variables
        $imagePath = null;
        $videoPath = null;
        $csvPath = null;

        // File upload handling
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcement-images', 'public');
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('announcement-videos', 'public');
        }

        if ($request->hasFile('csv_file')) {
            $csvPath = $request->file('csv_file')->store('announcement-csv', 'public');
        }

        // Determine if announcement should be published
        // Either checkbox is checked OR "Save & Publish" button was clicked
        $isPublished = $request->has('is_published') || $request->input('action') === 'save_and_publish';

        // Handle visibility logic for different admin types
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

        Announcement::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'expires_at' => $request->input('expires_at'),
            'image_path' => $imagePath,
            'video_path' => $videoPath,
            'csv_path' => $csvPath,
            'is_published' => $isPublished,
            'visibility_scope' => $visibilityScope,
            'target_department' => $targetDepartment,
            'target_office' => $targetOffice,
            'admin_id' => Auth::guard('admin')->id(),
            'created_at' => now(), // Explicitly set to current timestamp
            'updated_at' => now(), // Explicitly set to current timestamp
        ]);

        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.announcements.index')
                ->with('success', 'Announcement created successfully!');
        }

        if ($admin->isOfficeAdmin()) {
            return redirect()->route('office-admin.announcements.index')
                ->with('success', 'Announcement created successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.announcements.index')
                ->with('success', 'Announcement created successfully!');
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    public function show(Announcement $announcement)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only view their own announcements
        if ($admin->isDepartmentAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        // Office admins can only view their own announcements
        if ($admin->isOfficeAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.announcements.show', compact('announcement'));
        }

        if ($admin->isOfficeAdmin()) {
            return view('office-admin.announcements.show', compact('announcement'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.announcements.show', compact('announcement'));
        }

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only edit their own announcements
        if ($admin->isDepartmentAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        // Office admins can only edit their own announcements
        if ($admin->isOfficeAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.announcements.edit', compact('announcement'));
        }

        if ($admin->isOfficeAdmin()) {
            return view('office-admin.announcements.edit', compact('announcement'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.announcements.edit', compact('announcement'));
        }

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $admin = Auth::guard('admin')->user();

        $validationRules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'expires_at' => 'nullable|date|after:now',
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
        // Determine if announcement should be published
        // Either checkbox is checked OR "Save & Publish" button was clicked
        $isPublished = $request->has('is_published') || $request->input('action') === 'save_and_publish';

        $updateData = [
            'title' => $request->title,
            'content' => $request->content,
            'expires_at' => $request->expires_at,
            'is_published' => $isPublished,
            'updated_at' => now(), // Explicitly set to current timestamp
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

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($announcement->image_path && \Storage::disk('public')->exists($announcement->image_path)) {
                \Storage::disk('public')->delete($announcement->image_path);
            }
            $updateData['image_path'] = $request->file('image')->store('announcement-images', 'public');
        }

        // Handle video removal
        if ($request->has('remove_video') && $announcement->video_path) {
            if (\Storage::disk('public')->exists($announcement->video_path)) {
                \Storage::disk('public')->delete($announcement->video_path);
            }
            $updateData['video_path'] = null;
        } elseif ($request->hasFile('video')) {
            // Delete old video if exists
            if ($announcement->video_path && \Storage::disk('public')->exists($announcement->video_path)) {
                \Storage::disk('public')->delete($announcement->video_path);
            }
            $updateData['video_path'] = $request->file('video')->store('announcement-videos', 'public');
        }

        // Handle CSV removal
        if ($request->has('remove_csv') && $announcement->csv_path) {
            if (\Storage::disk('public')->exists($announcement->csv_path)) {
                \Storage::disk('public')->delete($announcement->csv_path);
            }
            $updateData['csv_path'] = null;
        } elseif ($request->hasFile('csv_file')) {
            // Delete old CSV if exists
            if ($announcement->csv_path && \Storage::disk('public')->exists($announcement->csv_path)) {
                \Storage::disk('public')->delete($announcement->csv_path);
            }
            $updateData['csv_path'] = $request->file('csv_file')->store('announcement-csv', 'public');
        }

        $announcement->update($updateData);

        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.announcements.index')
                ->with('success', 'Announcement updated successfully!');
        }

        if ($admin->isOfficeAdmin()) {
            return redirect()->route('office-admin.announcements.index')
                ->with('success', 'Announcement updated successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.announcements.index')
                ->with('success', 'Announcement updated successfully!');
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only delete their own announcements
        if ($admin->isDepartmentAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        // Office admins can only delete their own announcements
        if ($admin->isOfficeAdmin() && $announcement->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this announcement.');
        }

        // Delete associated files
        if ($announcement->image_path && \Storage::disk('public')->exists($announcement->image_path)) {
            \Storage::disk('public')->delete($announcement->image_path);
        }

        if ($announcement->video_path && \Storage::disk('public')->exists($announcement->video_path)) {
            \Storage::disk('public')->delete($announcement->video_path);
        }

        if ($announcement->csv_path && \Storage::disk('public')->exists($announcement->csv_path)) {
            \Storage::disk('public')->delete($announcement->csv_path);
        }

        $announcement->delete();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.announcements.index')
                ->with('success', 'Announcement deleted successfully!');
        }

        if ($admin->isOfficeAdmin()) {
            return redirect()->route('office-admin.announcements.index')
                ->with('success', 'Announcement deleted successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.announcements.index')
                ->with('success', 'Announcement deleted successfully!');
        }

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }
}
