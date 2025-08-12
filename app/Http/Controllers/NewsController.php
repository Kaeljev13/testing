<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only see their own news
        if ($admin->isDepartmentAdmin()) {
            $news = News::with('admin')
                        ->where('admin_id', $admin->id)
                        ->latest()
                        ->get();
            return view('department-admin.news.index', compact('news'));
        }

        // Office admins can only see news for their office
        if ($admin->isOfficeAdmin()) {
            $news = News::with('admin')
                        ->where('target_office', $admin->office)
                        ->latest()
                        ->get();
            return view('office-admin.news.index', compact('news'));
        }

        // Super admins and regular admins can see all news
        $news = News::with('admin')->latest()->get();

        // Determine view based on admin type
        if ($admin->isSuperAdmin()) {
            return view('superadmin.news.index', compact('news'));
        }

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.news.create');
        }

        if ($admin->isOfficeAdmin()) {
            return view('office-admin.news.create');
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.news.create');
        }

        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        // Debug logging
        \Log::info('News creation started', [
            'title' => $request->title,
            'has_image' => $request->hasFile('image'),
            'has_video' => $request->hasFile('video'),
            'has_csv' => $request->hasFile('csv_file'),
            'admin_id' => Auth::guard('admin')->id()
        ]);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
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
            try {
                $imagePath = $request->file('image')->store('news-images', 'public');
                \Log::info('Image uploaded successfully', ['path' => $imagePath]);
            } catch (\Exception $e) {
                \Log::error('Image upload failed', ['error' => $e->getMessage()]);
            }
        }

        if ($request->hasFile('video')) {
            try {
                $videoPath = $request->file('video')->store('news-videos', 'public');
                \Log::info('Video uploaded successfully', ['path' => $videoPath]);
            } catch (\Exception $e) {
                \Log::error('Video upload failed', ['error' => $e->getMessage()]);
            }
        }

        if ($request->hasFile('csv_file')) {
            try {
                $csvPath = $request->file('csv_file')->store('news-csv', 'public');
                \Log::info('CSV uploaded successfully', ['path' => $csvPath]);
            } catch (\Exception $e) {
                \Log::error('CSV upload failed', ['error' => $e->getMessage()]);
            }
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

        $news = News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'video' => $videoPath,
            'csv_file' => $csvPath,
            'is_published' => $request->has('is_published'),
            'visibility_scope' => $visibilityScope,
            'target_department' => $targetDepartment,
            'target_office' => $targetOffice,
            'admin_id' => Auth::guard('admin')->id(),
        ]);

        \Log::info('News created successfully', [
            'news_id' => $news->id,
            'image_path' => $imagePath,
            'video_path' => $videoPath,
            'csv_path' => $csvPath
        ]);

        $admin = Auth::guard('admin')->user();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.news.index')
                ->with('success', 'News created successfully!');
        }

        if ($admin->isOfficeAdmin()) {
            return redirect()->route('office-admin.news.index')
                ->with('success', 'News created successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.news.index')
                ->with('success', 'News created successfully!');
        }

        return redirect()->route('news.index')
            ->with('success', 'News created successfully!');
    }

    public function show(News $news)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only view their own news
        if ($admin->isDepartmentAdmin() && $news->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this news.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.news.show', compact('news'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.news.show', compact('news'));
        }

        return view('admin.news.show', compact('news'));
    }

    public function edit(News $news)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only edit their own news
        if ($admin->isDepartmentAdmin() && $news->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this news.');
        }

        if ($admin->isDepartmentAdmin()) {
            return view('department-admin.news.edit', compact('news'));
        }

        if ($admin->isSuperAdmin()) {
            return view('superadmin.news.edit', compact('news'));
        }

        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only update their own news
        if ($admin->isDepartmentAdmin() && $news->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this news.');
        }

        $validationRules = [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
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
            'title' => $request->title,
            'content' => $request->content,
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
        if ($request->has('remove_image') && $news->image) {
            if (Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            $updateData['image'] = null;
        } elseif ($request->hasFile('image')) {
            // Delete old image if exists
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
            $updateData['image'] = $request->file('image')->store('news-images', 'public');
        }

        // Handle video removal
        if ($request->has('remove_video') && $news->video) {
            if (Storage::disk('public')->exists($news->video)) {
                Storage::disk('public')->delete($news->video);
            }
            $updateData['video'] = null;
        } elseif ($request->hasFile('video')) {
            // Delete old video if exists
            if ($news->video && Storage::disk('public')->exists($news->video)) {
                Storage::disk('public')->delete($news->video);
            }
            $updateData['video'] = $request->file('video')->store('news-videos', 'public');
        }

        // Handle CSV removal
        if ($request->has('remove_csv') && $news->csv_file) {
            if (Storage::disk('public')->exists($news->csv_file)) {
                Storage::disk('public')->delete($news->csv_file);
            }
            $updateData['csv_file'] = null;
        } elseif ($request->hasFile('csv_file')) {
            // Delete old CSV if exists
            if ($news->csv_file && Storage::disk('public')->exists($news->csv_file)) {
                Storage::disk('public')->delete($news->csv_file);
            }
            $updateData['csv_file'] = $request->file('csv_file')->store('news-csv', 'public');
        }

        $news->update($updateData);

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.news.index')
                ->with('success', 'News updated successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.news.index')
                ->with('success', 'News updated successfully!');
        }

        return redirect()->route('news.index')
            ->with('success', 'News updated successfully!');
    }

    public function destroy(News $news)
    {
        $admin = Auth::guard('admin')->user();

        // Department admins can only delete their own news
        if ($admin->isDepartmentAdmin() && $news->admin_id !== $admin->id) {
            abort(403, 'Unauthorized access to this news.');
        }

        // Delete associated files
        if ($news->image && Storage::disk('public')->exists($news->image)) {
            Storage::disk('public')->delete($news->image);
        }

        if ($news->video && Storage::disk('public')->exists($news->video)) {
            Storage::disk('public')->delete($news->video);
        }

        if ($news->csv_file && Storage::disk('public')->exists($news->csv_file)) {
            Storage::disk('public')->delete($news->csv_file);
        }

        $news->delete();

        if ($admin->isDepartmentAdmin()) {
            return redirect()->route('department-admin.news.index')
                ->with('success', 'News deleted successfully!');
        }

        if ($admin->isSuperAdmin()) {
            return redirect()->route('superadmin.news.index')
                ->with('success', 'News deleted successfully!');
        }

        return redirect()->route('news.index')
            ->with('success', 'News deleted successfully!');
    }
}
