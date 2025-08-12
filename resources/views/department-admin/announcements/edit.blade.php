<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement - Department Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #181212ff, #242323ff);
            color: white;
        }

        .sidebar-header h3 {
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-header h3 i {
            font-size: 1.6rem;
            color: #94a3b8;
        }

        .sidebar-header .dept-info {
            font-size: 0.9rem;
            margin-top: 0.5rem;
            opacity: 0.9;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
        }

        .sidebar-menu li {
            margin: 0.5rem 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            gap: 0.75rem;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover i,
        .sidebar-menu a.active i {
            transform: scale(1.1);
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            background: #f8fafc;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header h1 i {
            color: #10b981;
            font-size: 2.2rem;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(16, 185, 129, 0.2);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
            background: white;
        }

        .form-control.error {
            border-color: #ef4444;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .error-message {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-secondary {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 2px solid rgba(16, 185, 129, 0.2);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #10b981;
        }

        .checkbox-group label {
            margin: 0;
            text-transform: none;
            letter-spacing: normal;
            font-weight: 500;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-building"></i> Department Admin</h3>
                <div class="dept-info">{{ auth('admin')->user()->department }} Department</div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('department-admin.dashboard') }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a></li>
                <li><a href="{{ route('department-admin.announcements.index') }}" class="active">
                    <i class="fas fa-bullhorn"></i> Announcements
                </a></li>
                <li><a href="{{ route('department-admin.events.index') }}">
                    <i class="fas fa-calendar-alt"></i> Events
                </a></li>
                <li><a href="{{ route('department-admin.news.index') }}">
                    <i class="fas fa-newspaper"></i> News
                </a></li>
                <li>
                   
                </li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-edit"></i> Edit Announcement</h1>
                <a href="{{ route('department-admin.announcements.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>

            <div class="form-container">
                <form action="{{ route('department-admin.announcements.update', $announcement) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="title">Announcement Title</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control @error('title') error @enderror" 
                               value="{{ old('title', $announcement->title) }}"
                               placeholder="Enter announcement title"
                               required>
                        @error('title')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea id="content" 
                                  name="content" 
                                  class="form-control @error('content') error @enderror" 
                                  placeholder="Enter announcement content"
                                  required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Current Files Display -->
                    @if($announcement->image_path || $announcement->video_path || $announcement->csv_path)
                        <div class="form-group">
                            <label>Current Files</label>
                            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                @if($announcement->image_path)
                                    <div style="margin-bottom: 0.5rem;">
                                        <i class="fas fa-image" style="color: #28a745;"></i>
                                        <strong>Image:</strong> {{ basename($announcement->image_path) }}
                                        <a href="{{ asset('storage/' . $announcement->image_path) }}" target="_blank" style="margin-left: 10px; color: #007bff;">
                                            <i class="fas fa-external-link-alt"></i> View
                                        </a>
                                    </div>
                                @endif
                                @if($announcement->video_path)
                                    <div style="margin-bottom: 0.5rem;">
                                        <i class="fas fa-video" style="color: #dc3545;"></i>
                                        <strong>Video:</strong> {{ basename($announcement->video_path) }}
                                        <a href="{{ asset('storage/' . $announcement->video_path) }}" target="_blank" style="margin-left: 10px; color: #007bff;">
                                            <i class="fas fa-external-link-alt"></i> View
                                        </a>
                                    </div>
                                @endif
                                @if($announcement->csv_path)
                                    <div style="margin-bottom: 0.5rem;">
                                        <i class="fas fa-file-csv" style="color: #ffc107;"></i>
                                        <strong>CSV:</strong> {{ basename($announcement->csv_path) }}
                                        <a href="{{ asset('storage/' . $announcement->csv_path) }}" download style="margin-left: 10px; color: #007bff;">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- File Upload Section -->
                    <div class="form-group">
                        <label for="image">{{ $announcement->image_path ? 'Replace Image' : 'Upload Image' }} (Optional)</label>
                        <input type="file"
                               id="image"
                               name="image"
                               class="form-control @error('image') error @enderror"
                               accept="image/*">
                        <small style="color: #666; margin-top: 0.5rem; display: block;">
                            Supported formats: JPEG, PNG, JPG, GIF, WEBP (Max: 5MB)
                        </small>
                        @error('image')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="video">{{ $announcement->video_path ? 'Replace Video' : 'Upload Video' }} (Optional)</label>
                        <input type="file"
                               id="video"
                               name="video"
                               class="form-control @error('video') error @enderror"
                               accept="video/*">
                        <small style="color: #666; margin-top: 0.5rem; display: block;">
                            Supported formats: MP4, AVI, MOV, WMV, FLV, WEBM (Max: 50MB)
                        </small>
                        @if($announcement->video_path)
                            <div style="margin-top: 0.5rem;">
                                <label style="display: flex; align-items: center; font-weight: normal;">
                                    <input type="checkbox" name="remove_video" value="1" style="margin-right: 0.5rem;">
                                    Remove current video
                                </label>
                            </div>
                        @endif
                        @error('video')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="csv_file">{{ $announcement->csv_path ? 'Replace CSV File' : 'Upload CSV File' }} (Optional)</label>
                        <input type="file"
                               id="csv_file"
                               name="csv_file"
                               class="form-control @error('csv_file') error @enderror"
                               accept=".csv,.txt">
                        <small style="color: #666; margin-top: 0.5rem; display: block;">
                            Supported formats: CSV, TXT (Max: 2MB)
                        </small>
                        @if($announcement->csv_path)
                            <div style="margin-top: 0.5rem;">
                                <label style="display: flex; align-items: center; font-weight: normal;">
                                    <input type="checkbox" name="remove_csv" value="1" style="margin-right: 0.5rem;">
                                    Remove current CSV file
                                </label>
                            </div>
                        @endif
                        @error('csv_file')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox"
                                   id="is_published"
                                   name="is_published"
                                   value="1"
                                   {{ old('is_published', $announcement->is_published) ? 'checked' : '' }}>
                            <label for="is_published">Publish immediately</label>
                        </div>
                        <small style="color: #666; margin-top: 0.5rem; display: block;">
                            If unchecked, the announcement will be saved as a draft
                        </small>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('department-admin.announcements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Announcement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
