<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Announcement - Department Admin</title>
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
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #181212ff, #242323ff);
        }

        .sidebar-header h3 {
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dept-info {
            font-size: 0.9rem;
            color: #10b981;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
        }

        .sidebar-menu li {
            margin: 0.25rem 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: #e2e8f0;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-left-color: #10b981;
        }

        .sidebar-menu i {
            margin-right: 0.75rem;
            width: 1.25rem;
            text-align: center;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
        }

        .page-header h1 {
            color: #1f2937;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-header p {
            color: #6b7280;
            font-size: 1.1rem;
        }

        .content-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
        }

        .announcement-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 12px;
            border-left: 4px solid #10b981;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .meta-item i {
            color: #10b981;
            width: 1.25rem;
        }

        .meta-label {
            font-weight: 600;
            color: #374151;
        }

        .meta-value {
            color: #6b7280;
        }

        .announcement-content {
            line-height: 1.8;
            color: #374151;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-published {
            background: #dcfce7;
            color: #166534;
        }

        .status-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: #10b981;
            color: white;
        }

        .btn-primary:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .announcement-meta {
                grid-template-columns: 1fr;
            }

            .action-buttons {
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
                <div class="dept-info">{{ Auth::guard('admin')->user()->department }} Department</div>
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
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <h1><i class="fas fa-eye"></i> View Announcement</h1>
                <p>Announcement details and information</p>
            </div>

            <div class="content-container">
                <div class="announcement-meta">
                    <div class="meta-item">
                        <i class="fas fa-heading"></i>
                        <div>
                            <div class="meta-label">Title</div>
                            <div class="meta-value">{{ $announcement->title }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <div class="meta-label">Created by</div>
                            <div class="meta-value">{{ $announcement->admin->username }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar"></i>
                        <div>
                            <div class="meta-label">Created</div>
                            <div class="meta-value">{{ $announcement->created_at->format('F d, Y g:i A') }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <div class="meta-label">Status</div>
                            <div class="meta-value">
                                <span class="status-badge {{ $announcement->is_published ? 'status-published' : 'status-draft' }}">
                                    <i class="fas {{ $announcement->is_published ? 'fa-check-circle' : 'fa-clock' }}"></i>
                                    {{ $announcement->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- File Attachments -->
                @if($announcement->image_path || $announcement->video_path || $announcement->csv_path)
                    <div class="announcement-attachments" style="margin: 2rem 0; padding: 1.5rem; background: #f8f9fa; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <h3 style="margin: 0 0 1rem 0; color: #374151; font-size: 1.1rem;">
                            <i class="fas fa-paperclip"></i> Attachments
                        </h3>

                        @if($announcement->image_path)
                            <div style="margin-bottom: 1.5rem;">
                                <h4 style="margin: 0 0 0.5rem 0; color: #6b7280; font-size: 0.9rem;">
                                    <i class="fas fa-image" style="color: #10b981;"></i> Featured Image
                                </h4>
                                <div style="text-align: center;">
                                    <img src="{{ asset('storage/' . $announcement->image_path) }}"
                                         alt="{{ $announcement->title }}"
                                         style="max-width: 100%; max-height: 400px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                </div>
                            </div>
                        @endif

                        @if($announcement->video_path)
                            <div style="margin-bottom: 1.5rem;">
                                <h4 style="margin: 0 0 0.5rem 0; color: #6b7280; font-size: 0.9rem;">
                                    <i class="fas fa-video" style="color: #ef4444;"></i> Video
                                </h4>
                                <div style="text-align: center;">
                                    <video controls style="max-width: 100%; max-height: 400px; border-radius: 8px;">
                                        <source src="{{ asset('storage/' . $announcement->video_path) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>
                        @endif

                        @if($announcement->csv_path)
                            <div style="margin-bottom: 1rem;">
                                <h4 style="margin: 0 0 0.5rem 0; color: #6b7280; font-size: 0.9rem;">
                                    <i class="fas fa-file-csv" style="color: #f59e0b;"></i> CSV File
                                </h4>
                                <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: white; border-radius: 8px; border: 1px solid #d1d5db;">
                                    <i class="fas fa-file-csv" style="font-size: 2rem; color: #f59e0b;"></i>
                                    <div>
                                        <p style="margin: 0; font-weight: 500; color: #374151;">{{ basename($announcement->csv_path) }}</p>
                                        <a href="{{ asset('storage/' . $announcement->csv_path) }}"
                                           download
                                           style="display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem; padding: 0.5rem 1rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 6px; font-size: 0.875rem;">
                                            <i class="fas fa-download"></i> Download CSV
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="announcement-content">
                    {!! nl2br(e($announcement->content)) !!}
                </div>

                <div class="action-buttons">
                    <a href="{{ route('department-admin.announcements.edit', $announcement->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Announcement
                    </a>
                    <a href="{{ route('department-admin.announcements.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Announcements
                    </a>
                    <button onclick="deleteAnnouncement({{ $announcement->id }})" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Announcement
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteAnnouncement(id) {
            if (confirm('Are you sure you want to delete this announcement? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/department-admin/announcements/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>
