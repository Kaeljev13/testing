@extends('layouts.app')

@section('title', 'Create News Article - Super Admin')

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
            <li><a href="{{ route('superadmin.department-admins.create') }}">
                <i class="fas fa-building"></i> Create Department Admin
            </a></li>
            <li><a href="{{ route('superadmin.announcements.index') }}">
                <i class="fas fa-bullhorn"></i> Announcements
            </a></li>
            <li><a href="{{ route('superadmin.events.index') }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a></li>
            <li><a href="{{ route('superadmin.news.index') }}" class="active">
                <i class="fas fa-newspaper"></i> News
            </a></li>
            <li><a href="{{ route('superadmin.faculty.index') }}">
                <i class="fas fa-chalkboard-teacher"></i> Faculty
            </a></li>
            <li><a href="{{ route('superadmin.students.index') }}">
                <i class="fas fa-user-graduate"></i> Students
            </a></li>
            <li>
                
            </li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div>
                <h1><i class="fas fa-plus-circle"></i> Create News Article</h1>
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Share news and updates with the campus community</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('superadmin.news.index') }}" class="btn btn-secondary">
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
            <form method="POST" action="{{ route('superadmin.news.store') }}" enctype="multipart/form-data" class="news-form">
                @csrf
                
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Article Information</h3>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Article Title *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-input @error('title') error @enderror" 
                               value="{{ old('title') }}" 
                               placeholder="Enter article title..."
                               required>
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="content" class="form-label">
                            <i class="fas fa-align-left"></i> Article Content *
                        </label>
                        <textarea id="content" 
                                  name="content" 
                                  class="form-textarea @error('content') error @enderror" 
                                  rows="10" 
                                  placeholder="Write your news article content here..."
                                  required>{{ old('content') }}</textarea>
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
                                       {{ old('visibility_scope', 'all') === 'department' ? 'checked' : '' }}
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
                                       {{ old('visibility_scope') === 'office' ? 'checked' : '' }}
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
                                       {{ old('visibility_scope', 'all') === 'all' ? 'checked' : '' }}
                                       class="radio-input"
                                       onchange="toggleTargetOptions()">
                                <span class="radio-custom"></span>
                                <span class="radio-text">
                                    <i class="fas fa-globe"></i> All Departments & Offices
                                </span>
                            </label>
                        </div>
                        <small class="form-help" style="margin-top: 0.5rem; color: #666;">
                            Select the visibility scope for this news article.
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
                            <option value="BSIT" {{ old('target_department') === 'BSIT' ? 'selected' : '' }}>BSIT - Bachelor of Science in Information Technology</option>
                            <option value="BSBA" {{ old('target_department') === 'BSBA' ? 'selected' : '' }}>BSBA - Bachelor of Science in Business Administration</option>
                            <option value="BEED" {{ old('target_department') === 'BEED' ? 'selected' : '' }}>BEED - Bachelor of Elementary Education</option>
                            <option value="BSHM" {{ old('target_department') === 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                            <option value="BSED" {{ old('target_department') === 'BSED' ? 'selected' : '' }}>BSED - Bachelor of Secondary Education</option>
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
                            <option value="NSTP" {{ old('target_office') === 'NSTP' ? 'selected' : '' }}>NSTP - National Service Training Program</option>
                            <option value="SSC" {{ old('target_office') === 'SSC' ? 'selected' : '' }}>SSC - Student Services Center</option>
                            <option value="GUIDANCE" {{ old('target_office') === 'GUIDANCE' ? 'selected' : '' }}>GUIDANCE - Guidance Office</option>
                            <option value="REGISTRAR" {{ old('target_office') === 'REGISTRAR' ? 'selected' : '' }}>REGISTRAR - Registrar Office</option>
                            <option value="CLINIC" {{ old('target_office') === 'CLINIC' ? 'selected' : '' }}>CLINIC - Medical Clinic</option>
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
                                       {{ old('is_published') ? 'checked' : '' }}
                                       class="checkbox-input">
                                <span class="checkbox-custom"></span>
                                <span class="checkbox-text">
                                    <i class="fas fa-eye"></i> Publish immediately
                                </span>
                            </label>
                            <small class="form-help">If unchecked, the article will be saved as a draft</small>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-paperclip"></i> Attachments (Optional)</h3>

                    <div class="form-group">
                        <label for="image" class="form-label">
                            <i class="fas fa-camera"></i> Article Image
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

                    <div class="form-group">
                        <label for="video" class="form-label">
                            <i class="fas fa-video"></i> Video File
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

                    <div class="form-group">
                        <label for="csv_file" class="form-label">
                            <i class="fas fa-file-csv"></i> CSV File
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
                    
                    <button type="submit" name="action" value="save_and_publish" class="btn btn-success">
                        <i class="fas fa-paper-plane"></i> Create News
                    </button>
                    <a href="{{ route('superadmin.news.index') }}" class="btn btn-secondary">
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
        color: #f59e0b;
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

    .news-form {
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
        color: #f59e0b;
    }

    .form-group {
        margin-bottom: 1.5rem;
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
        color: #f59e0b;
        width: 16px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 200px;
        font-family: inherit;
    }

    .form-input.error,
    .form-textarea.error {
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
        background: #f59e0b;
        border-color: #f59e0b;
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
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.05);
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
        color: #f59e0b;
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

    /* Radio Group Styling */
    .radio-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin: 1rem 0;
    }

    .radio-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        padding: 1rem;
        border: 2px solid #e5e7eb;
        border-radius: var(--radius-lg);
        transition: all 0.3s ease;
        background: #f9fafb;
    }

    .radio-label:hover {
        border-color: #f59e0b;
        background: #fef3c7;
    }

    .radio-input {
        display: none;
    }

    .radio-custom {
        width: 20px;
        height: 20px;
        border: 2px solid #d1d5db;
        border-radius: 50%;
        position: relative;
        transition: all 0.3s ease;
        background: white;
    }

    .radio-input:checked + .radio-custom {
        background: #f59e0b;
        border-color: #f59e0b;
    }

    .radio-input:checked + .radio-custom::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: white;
    }

    .radio-text {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .radio-text i {
        color: #f59e0b;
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

        .form-actions {
            flex-direction: column;
        }

        .news-form {
            padding: 1.5rem;
        }
    }
</style>

<script>
    // Debug logging
    console.log('News creation form loaded');

    // Image upload preview (using announcements pattern)
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('imageUploadArea');
        const originalInput = e.target;

        console.log('Image file selected:', file ? file.name : 'none');

        if (file) {
            console.log('Image file details:', {
                name: file.name,
                size: file.size,
                type: file.type
            });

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
                    <small style="color: var(--text-secondary);">${(file.size / 1024).toFixed(2)} KB</small>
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

        console.log('Clearing image upload');

        // Clear the file input
        imageInput.value = '';

        // Show the input again
        imageInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // Video upload preview (using announcements pattern)
    document.getElementById('video').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('videoUploadArea');
        const originalInput = e.target;

        console.log('Video file selected:', file ? file.name : 'none');

        if (file) {
            console.log('Video file details:', {
                name: file.name,
                size: file.size,
                type: file.type
            });

            // Hide the original input
            originalInput.style.display = 'none';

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
        const videoInput = document.getElementById('video');
        const uploadArea = document.getElementById('videoUploadArea');
        const preview = uploadArea.querySelector('.file-preview');

        console.log('Clearing video upload');

        // Clear the file input
        videoInput.value = '';

        // Show the input again
        videoInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // CSV upload preview (using announcements pattern)
    document.getElementById('csv_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('csvUploadArea');
        const originalInput = e.target;

        console.log('CSV file selected:', file ? file.name : 'none');

        if (file) {
            console.log('CSV file details:', {
                name: file.name,
                size: file.size,
                type: file.type
            });

            // Hide the original input
            originalInput.style.display = 'none';

            // Create preview element
            const previewDiv = document.createElement('div');
            previewDiv.className = 'file-preview';
            previewDiv.innerHTML = `
                <i class="fas fa-file-csv" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <p style="margin: 1rem 0 0 0; font-weight: 500;">${file.name}</p>
                <small style="color: var(--text-secondary);">${(file.size / 1024).toFixed(2)} KB</small>
                <button type="button" onclick="clearCsvUpload()" style="margin-top: 0.5rem; padding: 0.25rem 0.5rem; background: #ef4444; color: white; border: none; border-radius: var(--radius-sm); cursor: pointer;">
                    <i class="fas fa-times"></i> Remove
                </button>
            `;

            // Add preview after the input
            uploadArea.appendChild(previewDiv);
        }
    });

    function clearCsvUpload() {
        const csvInput = document.getElementById('csv_file');
        const uploadArea = document.getElementById('csvUploadArea');
        const preview = uploadArea.querySelector('.file-preview');

        console.log('Clearing CSV upload');

        // Clear the file input
        csvInput.value = '';

        // Show the input again
        csvInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // Form submission debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log('Form submission started');

        const imageFile = document.getElementById('image').files[0];
        const videoFile = document.getElementById('video').files[0];
        const csvFile = document.getElementById('csv_file').files[0];

        console.log('Files being submitted:', {
            image: imageFile ? imageFile.name : 'none',
            video: videoFile ? videoFile.name : 'none',
            csv: csvFile ? csvFile.name : 'none'
        });

        if (!imageFile && !videoFile && !csvFile) {
            console.warn('⚠️ WARNING: No files selected for upload! The article will be created without media.');

            // Optional: Show a confirmation dialog
            if (!confirm('No media files selected. Do you want to create the article without any images or videos?')) {
                e.preventDefault();
                return false;
            }
        } else {
            console.log('✅ Files detected, proceeding with upload');
        }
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
