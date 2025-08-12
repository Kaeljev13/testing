@extends('layouts.app')

@section('title', 'Edit Event - Super Admin')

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
            <li><a href="{{ route('superadmin.announcements.index') }}">
                <i class="fas fa-bullhorn"></i> Announcements
            </a></li>
            <li><a href="{{ route('superadmin.events.index') }}" class="active">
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
            <li>

            </li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <div>
                <h1><i class="fas fa-edit"></i> Edit Event</h1>
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Update event information</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('superadmin.events.show', $event) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('superadmin.events.index') }}" class="btn btn-secondary">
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
            <!-- Event Info Header -->
            <div class="event-info">
                <div class="info-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="info-content">
                    <h2>{{ $event->title }}</h2>
                    <div class="info-meta">
                        <span>Created {{ $event->created_at->format('M d, Y') }}</span>
                        <span class="separator">•</span>
                        @php
                            $eventStatus = $event->getEventStatus();
                            $status = $eventStatus['status'];
                            $statusText = $eventStatus['text'] . ' Event';
                            $statusIcon = $eventStatus['icon'];
                        @endphp
                        <span class="status-badge {{ $status }}">
                            <i class="fas fa-{{ $statusIcon }}"></i>
                            {{ $statusText }}
                        </span>
                        <span class="separator">•</span>
                        <span>By {{ $event->admin->username }}</span>
                        @if($event->admin->department)
                        <span class="separator">•</span>
                        <span class="department-badge">{{ $event->admin->department }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('superadmin.events.update', $event) }}" enctype="multipart/form-data" class="event-form">
                @csrf
                @method('PUT')
                
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Event Information</h3>
                    
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Event Title *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-input @error('title') error @enderror" 
                               value="{{ old('title', $event->title) }}" 
                               placeholder="Enter event title..."
                               required>
                        @error('title')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i> Description *
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-textarea @error('description') error @enderror" 
                                  rows="6" 
                                  placeholder="Describe the event details..."
                                  required>{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-calendar-alt"></i> Date & Location</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date" class="form-label">
                                <i class="fas fa-calendar"></i> Event Date & Time *
                            </label>
                            <input type="datetime-local" 
                                   id="event_date" 
                                   name="event_date" 
                                   class="form-input @error('event_date') error @enderror" 
                                   value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '') }}"
                                   required>
                            @error('event_date')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="location" class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Location
                            </label>
                            <input type="text" 
                                   id="location" 
                                   name="location" 
                                   class="form-input @error('location') error @enderror" 
                                   value="{{ old('location', $event->location) }}" 
                                   placeholder="Event location...">
                            @error('location')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-image"></i> Event Image</h3>
                    
                    @if($event->image)
                    <div class="current-image">
                        <label class="form-label">Current Image</label>
                        <div class="image-preview">
                            <img src="{{ asset('storage/' . $event->image) }}" alt="Current image" class="current-image-display">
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
                            <i class="fas fa-camera"></i> {{ $event->image ? 'Replace Image' : 'Upload Image' }}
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
                                <small>PNG, JPG, GIF up to 2MB</small>
                            </div>
                        </div>
                        @error('image')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-video"></i> Event Video (Optional)</h3>

                    @if($event->video)
                    <div class="current-video">
                        <label class="form-label">Current Video</label>
                        <div class="video-preview">
                            <video controls style="max-width: 400px; max-height: 300px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                                <source src="{{ asset('storage/' . $event->video) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                            <div class="video-actions">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remove_video" value="1" class="checkbox-input">
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-text">Remove current video</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="video" class="form-label">
                            <i class="fas fa-video"></i> {{ $event->video ? 'Replace Video' : 'Upload Video' }}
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
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-file-csv"></i> Event Data (Optional)</h3>

                    @if($event->csv_file)
                    <div class="current-csv">
                        <label class="form-label">Current CSV File</label>
                        <div class="csv-preview">
                            <div class="csv-file-info">
                                <i class="fas fa-file-csv" style="font-size: 2rem; color: #10b981; margin-bottom: 0.5rem;"></i>
                                <p style="margin: 0; font-weight: 500;">{{ basename($event->csv_file) }}</p>
                                <a href="{{ asset('storage/' . $event->csv_file) }}" download class="btn btn-sm btn-info" style="margin-top: 0.5rem;">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                            <div class="csv-actions">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remove_csv" value="1" class="checkbox-input">
                                    <span class="checkbox-custom"></span>
                                    <span class="checkbox-text">Remove current CSV file</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group">
                        <label for="csv_file" class="form-label">
                            <i class="fas fa-file-csv"></i> {{ $event->csv_file ? 'Replace CSV File' : 'Upload CSV File' }}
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

                <div class="form-section">
                    <h3><i class="fas fa-cog"></i> Publishing Settings</h3>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-users"></i> Visibility
                        </label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio"
                                       name="visibility_scope"
                                       value="department"
                                       {{ old('visibility_scope', $event->visibility_scope) === 'department' ? 'checked' : '' }}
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
                                       {{ old('visibility_scope', $event->visibility_scope) === 'office' ? 'checked' : '' }}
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
                                       {{ old('visibility_scope', $event->visibility_scope ?? 'all') === 'all' ? 'checked' : '' }}
                                       class="radio-input"
                                       onchange="toggleTargetOptions()">
                                <span class="radio-custom"></span>
                                <span class="radio-text">
                                    <i class="fas fa-globe"></i> All Departments & Offices
                                </span>
                            </label>
                        </div>
                        <small class="form-help" style="margin-top: 0.5rem; color: #666;">
                            Select the visibility scope for this event.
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
                            <option value="BSIT" {{ old('target_department', $event->target_department) === 'BSIT' ? 'selected' : '' }}>BSIT - Bachelor of Science in Information Technology</option>
                            <option value="BSBA" {{ old('target_department', $event->target_department) === 'BSBA' ? 'selected' : '' }}>BSBA - Bachelor of Science in Business Administration</option>
                            <option value="BEED" {{ old('target_department', $event->target_department) === 'BEED' ? 'selected' : '' }}>BEED - Bachelor of Elementary Education</option>
                            <option value="BSHM" {{ old('target_department', $event->target_department) === 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                            <option value="BSED" {{ old('target_department', $event->target_department) === 'BSED' ? 'selected' : '' }}>BSED - Bachelor of Secondary Education</option>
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
                            <option value="NSTP" {{ old('target_office', $event->target_office) === 'NSTP' ? 'selected' : '' }}>NSTP - National Service Training Program</option>
                            <option value="SSC" {{ old('target_office', $event->target_office) === 'SSC' ? 'selected' : '' }}>SSC - Student Services Center</option>
                            <option value="GUIDANCE" {{ old('target_office', $event->target_office) === 'GUIDANCE' ? 'selected' : '' }}>GUIDANCE - Guidance Office</option>
                            <option value="REGISTRAR" {{ old('target_office', $event->target_office) === 'REGISTRAR' ? 'selected' : '' }}>REGISTRAR - Registrar Office</option>
                            <option value="CLINIC" {{ old('target_office', $event->target_office) === 'CLINIC' ? 'selected' : '' }}>CLINIC - Medical Clinic</option>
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
                                       {{ old('is_published', $event->is_published) ? 'checked' : '' }}
                                       class="checkbox-input">
                                <span class="checkbox-custom"></span>
                                <span class="checkbox-text">
                                    <i class="fas fa-eye"></i> Publish Event
                                </span>
                            </label>
                            <small class="form-help">Check to make this event visible to students and faculty</small>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Event
                    </button>
                    <a href="{{ route('superadmin.events.show', $event) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <a href="{{ route('superadmin.events.index') }}" class="btn btn-secondary">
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
        color: #10b981;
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

    .event-info {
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
        background: linear-gradient(135deg, #10b981, #059669);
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

    .status-badge.upcoming {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.ongoing {
        background: #fef3c7;
        color: #92400e;
        animation: pulse 2s infinite;
    }

    .status-badge.past {
        background: #f3f4f6;
        color: #374151;
    }

    .status-badge.tbd {
        background: #e5e7eb;
        color: #6b7280;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    .department-badge {
        background: #e0e7ff;
        color: #3730a3;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
    }

    .event-form {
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
        color: #10b981;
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
        color: #10b981;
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
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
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

    .current-video {
        margin-bottom: 1.5rem;
    }

    .video-preview {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .video-actions {
        display: flex;
        align-items: center;
    }

    .current-csv {
        margin-bottom: 1.5rem;
    }

    .csv-preview {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .csv-file-info {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        background: #f8fafc;
        text-align: center;
    }

    .csv-actions {
        display: flex;
        align-items: center;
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
        background: #10b981;
        border-color: #10b981;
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
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.05);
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
        color: #10b981;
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

    /* Checkbox Styling */
    .checkbox-group {
        margin: 1rem 0;
    }

    .checkbox-label {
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

    .checkbox-label:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }

    .checkbox-input {
        display: none;
    }

    .checkbox-custom {
        width: 20px;
        height: 20px;
        border: 2px solid #d1d5db;
        border-radius: 4px;
        position: relative;
        transition: all 0.3s ease;
        background: white;
    }

    .checkbox-input:checked + .checkbox-custom {
        background: #3b82f6;
        border-color: #3b82f6;
    }

    .checkbox-input:checked + .checkbox-custom::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 12px;
        font-weight: bold;
    }

    .checkbox-text {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        color: #374151;
    }

    .checkbox-text i {
        color: #3b82f6;
    }

    .form-help {
        display: block;
        margin-top: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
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
        border-color: #3b82f6;
        background: #eff6ff;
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
        background: #3b82f6;
        border-color: #3b82f6;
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
        color: #3b82f6;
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

        .event-info {
            flex-direction: column;
            text-align: center;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .event-form {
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
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                uploadArea.innerHTML = `
                    <div class="file-preview">
                        <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: var(--radius-md);">
                        <p style="margin: 1rem 0 0 0; font-weight: 500;">${file.name}</p>
                        <button type="button" onclick="clearFileUpload()" style="margin-top: 0.5rem; padding: 0.25rem 0.5rem; background: #ef4444; color: white; border: none; border-radius: var(--radius-sm); cursor: pointer;">
                            <i class="fas fa-times"></i> Remove
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    function clearFileUpload() {
        document.getElementById('image').value = '';
        document.getElementById('imageUploadArea').innerHTML = `
            <input type="file" id="image" name="image" class="file-input" accept="image/*">
            <div class="file-upload-content">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Click to upload or drag and drop</p>
                <small>PNG, JPG, GIF up to 2MB</small>
            </div>
        `;

        // Re-attach event listener
        document.getElementById('image').addEventListener('change', arguments.callee.caller);
    }

    // Video upload preview
    document.getElementById('video').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('videoUploadArea');
        const originalInput = e.target;

        if (file) {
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

        // Clear the file input
        videoInput.value = '';

        // Show the input again
        videoInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // CSV upload preview
    document.getElementById('csv_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const uploadArea = document.getElementById('csvUploadArea');
        const originalInput = e.target;

        if (file) {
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

        // Clear the file input
        csvInput.value = '';

        // Show the input again
        csvInput.style.display = '';

        // Remove the preview
        if (preview) {
            preview.remove();
        }
    }

    // Set minimum date and time to current date and time
    function setMinDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');

        const currentDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
        document.getElementById('event_date').min = currentDateTime;
    }

    // Set minimum date on page load
    setMinDateTime();

    // Add real-time validation for event date
    document.getElementById('event_date').addEventListener('change', function() {
        const selectedDateTime = new Date(this.value);
        const now = new Date();

        if (selectedDateTime < now) {
            this.setCustomValidity('Event date and time must be in the future');
            this.reportValidity();

            // Show error message
            const errorElement = this.parentNode.querySelector('.error-message');
            if (!errorElement) {
                const errorSpan = document.createElement('span');
                errorSpan.className = 'error-message';
                errorSpan.textContent = 'Event date and time must be in the future';
                this.parentNode.appendChild(errorSpan);
            }
        } else {
            this.setCustomValidity('');

            // Remove error message
            const errorElement = this.parentNode.querySelector('.error-message');
            if (errorElement && errorElement.textContent === 'Event date and time must be in the future') {
                errorElement.remove();
            }
        }
    });

    // Form validation before submission
    document.querySelector('.event-form').addEventListener('submit', function(e) {
        const eventDateInput = document.getElementById('event_date');
        const selectedDateTime = new Date(eventDateInput.value);
        const now = new Date();

        if (selectedDateTime < now) {
            e.preventDefault();
            alert('Please select a future date and time for the event.');
            eventDateInput.focus();
            return false;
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
