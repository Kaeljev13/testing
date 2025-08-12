@extends('layouts.app')

@section('title', 'Create News - Office Admin')

@section('content')
<div class="dashboard">
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleSidebar()" style="display: none; position: fixed; top: 1rem; left: 1rem; z-index: 1001; background: var(--primary-color); color: white; border: none; padding: 0.75rem; border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-briefcase"></i> Office Admin Panel</h3>
            <div class="office-info">{{ Auth::guard('admin')->user()->office_display }}</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('office-admin.dashboard') }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a></li>
            <li><a href="{{ route('office-admin.announcements.index') }}">
                <i class="fas fa-bullhorn"></i> Announcements
            </a></li>
            <li><a href="{{ route('office-admin.events.index') }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a></li>
            <li><a href="{{ route('office-admin.news.index') }}" class="active">
                <i class="fas fa-newspaper"></i> News
            </a></li>
            <li>
               
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div>
                <h1><i class="fas fa-plus-circle"></i> Create News Article</h1>
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Publish a news update from {{ Auth::guard('admin')->user()->office_display }}</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('office-admin.news.index') }}" class="btn btn-secondary">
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
            <form method="POST" action="{{ route('office-admin.news.store') }}" enctype="multipart/form-data" class="news-form">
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
                    <h3><i class="fas fa-image"></i> Featured Image</h3>

                    <div class="form-group">
                        <label for="image" class="form-label">
                            <i class="fas fa-upload"></i> Upload Image (optional)
                        </label>
                        <div class="file-upload-area" onclick="document.getElementById('image').click()">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload image</p>
                                <small>Supported formats: JPG, PNG, GIF (Max: 2MB)</small>
                            </div>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   class="file-input @error('image') error @enderror"
                                   accept="image/*"
                                   onchange="previewImage(this)">
                        </div>
                        <div id="image-preview" class="image-preview" style="display: none;">
                            <img id="preview-img" src="" alt="Preview">
                            <button type="button" class="remove-image" onclick="removeImage()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @error('image')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="action" value="save_and_publish" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Publish News
                    </button>

                    <a href="{{ route('office-admin.news.index') }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .dashboard { display: flex; min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .sidebar { width: 280px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 0 20px 20px 0; padding: 2rem 0; box-shadow: 0 10px 30px rgba(0,0,0,0.1); position: fixed; height: 100vh; overflow-y: auto; z-index: 1000; transition: transform 0.3s ease; }
    .sidebar-header { padding: 0 2rem 2rem; border-bottom: 1px solid rgba(102,126,234,0.1); margin-bottom: 2rem; }
    .sidebar-header h3 { color: #4c51bf; margin: 0 0 0.5rem 0; font-size: 1.25rem; font-weight: 600; }
    .office-info { color: #6b7280; font-size: 0.875rem; font-weight: 500; }
    .sidebar-menu { list-style: none; padding: 0; margin: 0; }
    .sidebar-menu li { margin: 0.5rem 0; }
    .sidebar-menu a { display: flex; align-items: center; padding: 1rem 2rem; color: #4b5563; text-decoration: none; transition: all 0.3s ease; border-radius: 0 25px 25px 0; margin-right: 1rem; }
    .sidebar-menu a:hover, .sidebar-menu a.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; transform: translateX(5px); }
    .sidebar-menu a i { margin-right: 0.75rem; width: 20px; text-align: center; }
    .logout-btn { background: none; border: none; color: #ef4444; padding: 1rem 2rem; width: 100%; text-align: left; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; }
    .logout-btn:hover { background: rgba(239,68,68,0.1); transform: translateX(5px); }
    .logout-btn i { margin-right: 0.75rem; width: 20px; text-align: center; }
    .main-content { flex: 1; margin-left: 280px; padding: 2rem; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 20px 0 0 20px; margin-right: 2rem; margin-top: 2rem; margin-bottom: 2rem; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.2); }
    .header h1 { color: white; margin: 0; font-size: 2rem; font-weight: 700; }
    .header p { color: rgba(255,255,255,0.8); margin: 0.5rem 0 0 0; }
    .btn { padding: 0.75rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 0.5rem; border: none; cursor: pointer; }
    .btn-primary { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(16,185,129,0.4); }
    .btn-secondary { background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.3); }
    .btn-secondary:hover { background: rgba(255,255,255,0.3); transform: translateY(-2px); }
    .btn-outline { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.3); }
    .btn-outline:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.5); }
    .form-container { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 20px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .form-section { margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(102,126,234,0.1); }
    .form-section:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .form-section h3 { color: #4c51bf; margin: 0 0 1.5rem 0; font-size: 1.25rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; }
    .form-group { margin-bottom: 1.5rem; }
    .form-label { display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; }
    .form-input, .form-textarea { width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb; border-radius: 10px; font-size: 1rem; transition: all 0.3s ease; background: white; }
    .form-input:focus, .form-textarea:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
    .form-input.error, .form-textarea.error { border-color: #ef4444; }
    .error-message { color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block; }
    .file-upload-area { border: 2px dashed #d1d5db; border-radius: 10px; padding: 2rem; text-align: center; cursor: pointer; transition: all 0.3s ease; background: #f9fafb; }
    .file-upload-area:hover { border-color: #667eea; background: rgba(102,126,234,0.05); }
    .upload-content i { font-size: 3rem; color: #9ca3af; margin-bottom: 1rem; }
    .upload-content p { margin: 0 0 0.5rem 0; color: #374151; font-weight: 600; }
    .upload-content small { color: #6b7280; }
    .file-input { display: none; }
    .image-preview { margin-top: 1rem; position: relative; display: inline-block; }
    .image-preview img { max-width: 200px; max-height: 200px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .remove-image { position: absolute; top: -10px; right: -10px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .form-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(102,126,234,0.1); }
    .alert { padding: 1rem 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 1rem; }
    .alert-danger { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #dc2626; }
    .alert-icon { font-size: 1.25rem; margin-top: 0.125rem; }
    .alert-content { flex: 1; }
    .alert-content strong { display: block; margin-bottom: 0.5rem; }
    .alert-content ul { margin: 0; padding-left: 1.5rem; }
    @media (max-width: 768px) { .sidebar { transform: translateX(-100%); width: 100%; border-radius: 0; } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; margin-right: 1rem; margin-top: 1rem; margin-bottom: 1rem; border-radius: 20px; } .mobile-menu-btn { display: block !important; } .header { flex-direction: column; gap: 1rem; } .form-actions { flex-direction: column; } }
</style>

<script>
    function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }
    function previewImage(input) { const preview = document.getElementById('image-preview'); const img = document.getElementById('preview-img'); if (input.files && input.files[0]) { const reader = new FileReader(); reader.onload = e => { img.src = e.target.result; preview.style.display = 'block'; }; reader.readAsDataURL(input.files[0]); } }
    function removeImage() { document.getElementById('image-preview').style.display = 'none'; document.getElementById('image').value = ''; }
</script>
@endsection
