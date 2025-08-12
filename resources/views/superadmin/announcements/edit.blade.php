@extends('layouts.app')

@section('title', 'Edit Announcement - Super Admin')

@section('content')
<div class="dashboard">
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleSidebar()" style="display: none; position: fixed; top: 1rem; left: 1rem; z-index: 1001; background: var(--primary-color); color: white; border: none; padding: 0.75rem; border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-crown"></i> Super Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('superadmin.dashboard') }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a></li>
            <li><a href="{{ route('superadmin.admins.index') }}">
                <i class="fas fa-users-cog"></i> Admin Management
            </a></li>
            <li><a href="{{ route('superadmin.office-admins.index') }}" class="active">
                    <i class="fas fa-briefcase"></i> Officer Management
                </a></li>
            <li><a href="{{ route('superadmin.announcements.index') }}" class="active">
                <i class="fas fa-bullhorn"></i> Announcements
            </a></li>
            <li><a href="{{ route('superadmin.events.index') }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a></li>
            <li><a href="{{ route('superadmin.news.index') }}">
                <i class="fas fa-newspaper"></i> News
            </a></li>
            <li><a href="{{ route('superadmin.faculty.index') }}">
                <i class="fas fa-chalkboard-teacher"></i> Faculty
            </a></li>
            <li><a href="{{ route('superadmin.students.index') }}">
                <i class="fas fa-user-graduate"></i> Students
            </a></li>
            
               
            
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div>
                <h1><i class="fas fa-edit"></i> Edit Announcement</h1>
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Update announcement information</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('superadmin.announcements.show', $announcement) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('superadmin.announcements.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin: 0.5rem 0 0 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="form-container">
            <!-- Announcement Info Header -->
            <div class="announcement-info">
                <div class="info-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="info-content">
                    <h2>{{ $announcement->title }}</h2>
                    <div class="info-meta">
                        <span>Created {{ $announcement->created_at->format('M d, Y') }}</span>
                        <span class="separator">•</span>
                        <span class="status-badge {{ $announcement->is_published ? 'published' : 'draft' }}">
                            <i class="fas fa-{{ $announcement->is_published ? 'check' : 'eye-slash' }}"></i>
                            {{ $announcement->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <span class="separator">•</span>
                        <span>By {{ $announcement->admin->username }}</span>
                        @if($announcement->admin->department)
                        <span class="separator">•</span>
                        <span class="department-badge">{{ $announcement->admin->department }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('superadmin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="announcement-form">
                @csrf
                @method('PUT')
                
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Title *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-input @error('title') error @enderror" 
                               value="{{ old('title', $announcement->title) }}" 
                               placeholder="Enter announcement title..."
                               required>
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="content" class="form-label">
                            <i class="fas fa-align-left"></i> Content *
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  class="form-textarea @error('content') error @enderror" 
                                  rows="8" 
                                  placeholder="Write your announcement content here..."
                                  required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-cog"></i> Settings</h3>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i> Visibility
                        </label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio"
                                       name="visibility_scope"
                                       value="department"
                                       {{ old('visibility_scope', $announcement->visibility_scope) === 'department' ? 'checked' : '' }}
                                       class="radio-input"
                                       onchange="toggleTargetOptions()">
                                <span class="radio-custom"></span>
                                <span class="radio-text">
                                    <i class="fas fa-building"></i> Specific Department
                                </span>
                            </label>
                            <label class="radio-label">
                                <input type="radio"
                                       name="visibility_scope"
                                       value="office"
                                       {{ old('visibility_scope', $announcement->visibility_scope) === 'office' ? 'checked' : '' }}
                                       class="radio-input"
                                       onchange="toggleTargetOptions()">
                                <span class="radio-custom"></span>
                                <span class="radio-text">
                                    <i class="fas fa-briefcase"></i> Specific Office
                                </span>
                            </label>
                            <label class="radio-label">
                                <input type="radio"
                                       name="visibility_scope"
                                       value="all"
                                       {{ old('visibility_scope', $announcement->visibility_scope ?? 'all') === 'all' ? 'checked' : '' }}
                                       class="radio-input"
                                       onchange="toggleTargetOptions()">
                                <span class="radio-custom"></span>
                                <span class="radio-text">
                                    <i class="fas fa-globe"></i> All Departments & Offices
                                </span>
                            </label>
                        </div>
                        <small class="form-help" style="margin-top: 0.5rem; color: #666;">
                            Select the visibility scope for this announcement.
                        </small>
                    </div>

                    <!-- Target Department Selection -->
                    <div class="form-group" id="target-department-group" style="display: none;">
                        <label for="target_department" class="form-label">
                            <i class="fas fa-building"></i> Target Department
                        </label>
                        <select id="target_department"
                                name="target_department"
                                class="form-input @error('target_department') error @enderror">
                            <option value="">Select Department</option>
                            <option value="BSIT" {{ old('target_department', $announcement->target_department) === 'BSIT' ? 'selected' : '' }}>BSIT - Bachelor of Science in Information Technology</option>
                            <option value="BSBA" {{ old('target_department', $announcement->target_department) === 'BSBA' ? 'selected' : '' }}>BSBA - Bachelor of Science in Business Administration</option>
                            <option value="BEED" {{ old('target_department', $announcement->target_department) === 'BEED' ? 'selected' : '' }}>BEED - Bachelor of Elementary Education</option>
                            <option value="BSHM" {{ old('target_department', $announcement->target_department) === 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                            <option value="BSED" {{ old('target_department', $announcement->target_department) === 'BSED' ? 'selected' : '' }}>BSED - Bachelor of Secondary Education</option>
                        </select>
                        @error('target_department')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Target Office Selection -->
                    <div class="form-group" id="target-office-group" style="display: none;">
                        <label for="target_office" class="form-label">
                            <i class="fas fa-briefcase"></i> Target Office
                        </label>
                        <select id="target_office"
                                name="target_office"
                                class="form-input @error('target_office') error @enderror">
                            <option value="">Select Office</option>
                            <option value="NSTP" {{ old('target_office', $announcement->target_office) === 'NSTP' ? 'selected' : '' }}>NSTP - National Service Training Program</option>
                            <option value="SSC" {{ old('target_office', $announcement->target_office) === 'SSC' ? 'selected' : '' }}>SSC - Student Services Center</option>
                            <option value="GUIDANCE" {{ old('target_office', $announcement->target_office) === 'GUIDANCE' ? 'selected' : '' }}>GUIDANCE - Guidance Office</option>
                            <option value="REGISTRAR" {{ old('target_office', $announcement->target_office) === 'REGISTRAR' ? 'selected' : '' }}>REGISTRAR - Registrar Office</option>
                            <option value="CLINIC" {{ old('target_office', $announcement->target_office) === 'CLINIC' ? 'selected' : '' }}>CLINIC - Medical Clinic</option>
                        </select>
                        @error('target_office')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox"
                                       name="is_published"
                                       value="1"
                                       {{ old('is_published', $announcement->is_published) ? 'checked' : '' }}
                                       class="checkbox-input">
                                <span class="checkbox-custom"></span>
                                <span class="checkbox-text">
                                    <i class="fas fa-eye"></i> Published
                                </span>
                            </label>
                            <small class="form-help">Check to make this announcement visible to users</small>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-image"></i> Featured Image</h3>
                    
                    @if($announcement->image_path)
                    <div class="current-image">
                        <label class="form-label">Current Image</label>
                        <div class="image-preview">
                            <img src="{{ asset('storage/' . $announcement->image_path) }}" alt="Current image" class="current-image-display">
                            <div class="image-actions">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remove_image" value="1" class="checkbox-input">
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-text">Remove current image</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="image" class="form-label">
                            <i class="fas fa-camera"></i> {{ $announcement->image_path ? 'Replace Image' : 'Upload Image' }}
                        </label>
                        <div class="file-upload-area" id="imageUploadArea">
                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="file-input @error('image') error @enderror"
                                   accept="image/*">
                            <div class="file-upload-content">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload or drag and drop</p>
                                <small>PNG, JPG, GIF, WEBP up to 5MB</small>
                            </div>
                        </div>
                        @error('image')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    @if($announcement->video_path)
                    <div class="current-video">
                        <label class="form-label">Current Video</label>
                        <div class="video-preview">
                            <video controls style="max-width: 300px; max-height: 200px; border-radius: var(--radius-md);">
                                <source src="{{ asset('storage/' . $announcement->video_path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <div class="video-actions">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remove_video" value="1" class="checkbox-input">
                                    <span class="checkbox-text">Remove current video</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="video" class="form-label">
                            <i class="fas fa-video"></i> {{ $announcement->video_path ? 'Replace Video' : 'Upload Video' }}
                        </label>
                        <div class="file-upload-area" id="videoUploadArea">
                            <input type="file"
                                   id="video"
                                   name="video"
                                   class="file-input @error('video') error @enderror"
                                   accept="video/*">
                            <div class="file-upload-content">
                                <i class="fas fa-video"></i>
                                <p>Click to upload or drag and drop</p>
                                <small>MP4, AVI, MOV, WMV, FLV, WEBM up to 50MB</small>
                            </div>
                        </div>
                        @error('video')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    @if($announcement->csv_path)
                    <div class="current-csv">
                        <label class="form-label">Current CSV File</label>
                        <div class="csv-preview">
                            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: #f8fafc; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                                <i class="fas fa-file-csv" style="font-size: 2rem; color: var(--primary-color);"></i>
                                <div>
                                    <p style="margin: 0; font-weight: 500;">{{ basename($announcement->csv_path) }}</p>
                                    <a href="{{ asset('storage/' . $announcement->csv_path) }}" download class="btn btn-sm btn-outline-primary" style="margin-top: 0.5rem;">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                            <div class="csv-actions">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remove_csv" value="1" class="checkbox-input">
                                    <span class="checkbox-text">Remove current CSV file</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="csv_file" class="form-label">
                            <i class="fas fa-file-csv"></i> {{ $announcement->csv_path ? 'Replace CSV File' : 'Upload CSV File' }}
                        </label>
                        <div class="file-upload-area" id="csvUploadArea">
                            <input type="file"
                                   id="csv_file"
                                   name="csv_file"
                                   class="file-input @error('csv_file') error @enderror"
                                   accept=".csv,.txt">
                            <div class="file-upload-content">
                                <i class="fas fa-file-csv"></i>
                                <p>Click to upload or drag and drop</p>
                                <small>CSV, TXT up to 2MB</small>
                            </div>
                        </div>
                        @error('csv_file')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="update" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Announcement
                    </button>
                    @if(!$announcement->is_published)
                    <button type="submit" name="action" value="update_and_publish" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Update & Publish
                    </button>
                    @endif
                    <a href="{{ route('superadmin.announcements.show', $announcement) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <a href="{{ route('superadmin.announcements.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .header {
        background: white;
        padding: 2rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid var(--border-color);
    }

    .header h1 {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header h1 i {
        color: var(--primary-color);
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    .form-container {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .announcement-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 2rem;
        border-bottom: 1px solid var(--border-color);
        background: #f8fafc;
    }

    .info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), #8b5cf6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .info-content h2 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 0.5rem 0;
        line-height: 1.3;
    }

    .info-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
        flex-wrap: wrap;
    }

    .separator {
        color: var(--border-color);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-badge.published {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.draft {
        background: #fef3c7;
        color: #92400e;
    }

    .department-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .announcement-form {
        padding: 2rem;
    }

    .form-section {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .form-section h3 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-section h3 i {
        color: var(--primary-color);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: var(--primary-color);
        width: 16px;
    }

    .form-input,
    .form-textarea,
    .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-input:focus,
    .form-textarea:focus,
    .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
        font-family: inherit;
    }

    .form-input.error,
    .form-textarea.error,
    .form-select.error {
        border-color: #ef4444;
    }

    .error-message {
        display: block;
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }

    .checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        font-weight: 500;
        color: var(--text-primary);
    }

    .checkbox-input {
        display: none;
    }

    .checkbox-custom {
        width: 20px;
        height: 20px;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-sm);
        position: relative;
        transition: all 0.3s ease;
    }

    .checkbox-input:checked + .checkbox-custom {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }

    .checkbox-input:checked + .checkbox-custom::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .checkbox-text {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-help {
        color: var(--text-secondary);
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }

    .current-image {
        margin-bottom: 1.5rem;
    }

    .image-preview {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .current-image-display {
        max-width: 300px;
        max-height: 200px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
    }

    .image-actions {
        display: flex;
        align-items: center;
    }

    .file-upload-area {
        border: 2px dashed var(--border-color);
        border-radius: var(--radius-md);
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }

    .file-upload-area:hover {
        border-color: var(--primary-color);
        background: rgba(79, 70, 229, 0.05);
    }

    .file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-content i {
        font-size: 2rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .file-upload-content p {
        margin: 0 0 0.5rem 0;
        font-weight: 500;
        color: var(--text-primary);
    }

    .file-upload-content small {
        color: var(--text-secondary);
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border-color);
        flex-wrap: wrap;
    }

    .alert {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        border: 1px solid;
    }

    .alert-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .alert-icon {
        font-size: 1.25rem;
        margin-top: 0.125rem;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 0.25rem;
    }

    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .header-actions {
            width: 100%;
            justify-content: center;
        }

        .announcement-info {
            flex-direction: column;
            text-align: center;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .announcement-form {
            padding: 1.5rem;
        }

        .info-meta {
            justify-content: center;
        }
    }
</style>

<script>
    // File upload preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('imageUploadArea');
        const originalInput = e.target;

        if (file) {
            const reader = new FileReader();
            reader.onload = function(readerEvent) {
                // Hide the original input and show preview
                originalInput.style.display = 'none';

                // Create preview element
                const previewDiv = document.createElement('div');
                previewDiv.className = 'file-preview';
                previewDiv.innerHTML = `
                    <img src="${readerEvent.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: var(--radius-md);">
                    <p style="margin: 1rem 0 0 0; font-weight: 500;">${file.name}</p>
                    <button type="button" onclick="clearFileUpload()" style="margin-top: 0.5rem; padding: 0.25rem 0.5rem; background: #ef4444; color: white; border: none; border-radius: var(--radius-sm); cursor: pointer;">
                        <i class="fas fa-times"></i> Remove
                    </button>
                `;

                // Add preview after the input
                uploadArea.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        }
    });

    function clearFileUpload() {
        const imageInput = document.getElementById('image');
        const uploadArea = document.getElementById('imageUploadArea');
        const preview = uploadArea.querySelector('.file-preview');

        // Clear the file input
        imageInput.value = '';

        // Show the input again
        imageInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // Video upload preview
    document.getElementById('video').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('videoUploadArea');

        if (file) {
            // Hide the original input
            e.target.style.display = 'none';

            // Create preview element
            const previewDiv = document.createElement('div');
            previewDiv.className = 'file-preview';
            previewDiv.innerHTML = `
                <i class="fas fa-video" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <p style="margin: 1rem 0 0 0; font-weight: 500;">${file.name}</p>
                <small style="color: var(--text-secondary);">${(file.size / (1024 * 1024)).toFixed(2)} MB</small>
                <button type="button" onclick="clearVideoUpload()" style="margin-top: 0.5rem; padding: 0.25rem 0.5rem; background: #ef4444; color: white; border: none; border-radius: var(--radius-sm); cursor: pointer;">
                    <i class="fas fa-times"></i> Remove
                </button>
            `;

            // Add preview after the input
            uploadArea.appendChild(previewDiv);
        }
    });

    function clearVideoUpload() {
        document.getElementById('video').value = '';
        document.getElementById('videoUploadArea').innerHTML = `
            <input type="file" id="video" name="video" class="file-input" accept="video/*">
            <div class="file-upload-content">
                <i class="fas fa-video"></i>
                <p>Click to upload or drag and drop</p>
                <small>MP4, AVI, MOV, WMV, FLV, WEBM up to 50MB</small>
            </div>
        `;

        // Re-attach event listener
        document.getElementById('video').addEventListener('change', arguments.callee.caller);
    }

    // CSV upload preview
    document.getElementById('csv_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('csvUploadArea');

        if (file) {
            uploadArea.innerHTML = `
                <div class="file-preview">
                    <i class="fas fa-file-csv" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                    <p style="margin: 1rem 0 0 0; font-weight: 500;">${file.name}</p>
                    <small style="color: var(--text-secondary);">${(file.size / 1024).toFixed(2)} KB</small>
                    <button type="button" onclick="clearCsvUpload()" style="margin-top: 0.5rem; padding: 0.25rem 0.5rem; background: #ef4444; color: white; border: none; border-radius: var(--radius-sm); cursor: pointer;">
                        <i class="fas fa-times"></i> Remove
                    </button>
                </div>
            `;
        }
    });

    function clearCsvUpload() {
        document.getElementById('csv_file').value = '';
        document.getElementById('csvUploadArea').innerHTML = `
            <input type="file" id="csv_file" name="csv_file" class="file-input" accept=".csv,.txt">
            <div class="file-upload-content">
                <i class="fas fa-file-csv"></i>
                <p>Click to upload or drag and drop</p>
                <small>CSV, TXT up to 2MB</small>
            </div>
        `;

        // Re-attach event listener
        document.getElementById('csv_file').addEventListener('change', arguments.callee.caller);
    }

    // Form validation
    document.querySelector('.announcement-form').addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const content = document.getElementById('content').value.trim();

        if (!title || !content) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
    });

    // Auto-save functionality (optional)
    let autoSaveTimer;
    const form = document.querySelector('.announcement-form');
    const inputs = form.querySelectorAll('input, textarea, select');

    inputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                // Auto-save logic here if needed
                console.log('Auto-saving...');
            }, 2000);
        });
    });

    // Toggle target options based on visibility scope
    function toggleTargetOptions() {
        const visibilityScope = document.querySelector('input[name="visibility_scope"]:checked').value;
        const departmentGroup = document.getElementById('target-department-group');
        const officeGroup = document.getElementById('target-office-group');

        // Hide all target groups first
        departmentGroup.style.display = 'none';
        officeGroup.style.display = 'none';

        // Show appropriate target group
        if (visibilityScope === 'department') {
            departmentGroup.style.display = 'block';
        } else if (visibilityScope === 'office') {
            officeGroup.style.display = 'block';
        }
    }

    // Initialize target options on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleTargetOptions();
    });
</script>
@endsection
