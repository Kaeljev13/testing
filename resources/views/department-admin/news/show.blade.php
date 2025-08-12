@extends('layouts.app')

@section('title', 'View News Article - Department Admin')

@section('content')
<div class="dashboard">
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleSidebar()" style="display: none; position: fixed; top: 1rem; left: 1rem; z-index: 1001; background: var(--primary-color); color: white; border: none; padding: 0.75rem; border-radius: var(--radius-md); box-shadow: var(--shadow-md);">
        <i class="fas fa-bars"></i>
    </button>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-user-shield"></i> Department Admin</h3>
            <div class="dept-info">{{ auth('admin')->user()->department }}</div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('department-admin.dashboard') }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a></li>
            <li><a href="{{ route('department-admin.announcements.index') }}">
                <i class="fas fa-bullhorn"></i> Announcements
            </a></li>
            <li><a href="{{ route('department-admin.events.index') }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a></li>
            <li><a href="{{ route('department-admin.news.index') }}" class="active">
                <i class="fas fa-newspaper"></i> News
            </a></li>
            <li>

            </li>
        </ul>
    </div>
    
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-newspaper"></i>
                </div>
                <div class="header-text">
                    <h1>{{ $news->title }}</h1>
                    <div class="header-meta">
                        <span class="status-badge {{ $news->is_published ? 'published' : 'draft' }}">
                            <i class="fas fa-{{ $news->is_published ? 'check' : 'eye-slash' }}"></i>
                            {{ $news->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <span class="separator">•</span>
                        <span>Created {{ $news->created_at->format('M d, Y') }}</span>
                        <span class="separator">•</span>
                        <span>By {{ $news->admin->username }}</span>
                        @if($news->admin->department)
                        <span class="separator">•</span>
                        <span class="department-badge">{{ $news->admin->department }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('department-admin.news.edit', $news) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('department-admin.news.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <form method="POST" action="{{ route('department-admin.news.destroy', $news) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this article?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <div class="alert-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="alert-content">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Article Content -->
        <div class="article-container">
            <!-- Featured Image -->
            @if($news->image)
            <div class="article-image">
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="article-image-display">
            </div>
            @endif

            <!-- Article Content -->
            <div class="article-content">
                <h3><i class="fas fa-align-left"></i> Article Content</h3>
                <div class="content-text">
                    {!! nl2br(e($news->content)) !!}
                </div>
            </div>

            <!-- Article Metadata -->
            <div class="article-metadata">
                <h3><i class="fas fa-info-circle"></i> Article Information</h3>
                <div class="metadata-grid">
                    <div class="metadata-item">
                        <span class="metadata-label">Created:</span>
                        <span class="metadata-value">{{ $news->created_at->format('F d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Last Updated:</span>
                        <span class="metadata-value">{{ $news->updated_at->format('F d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Status:</span>
                        <span class="metadata-value">
                            <span class="status-badge {{ $news->is_published ? 'published' : 'draft' }}">
                                <i class="fas fa-{{ $news->is_published ? 'check' : 'eye-slash' }}"></i>
                                {{ $news->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Created By:</span>
                        <span class="metadata-value">{{ $news->admin->username }} ({{ $news->admin->department ?? 'N/A' }})</span>
                    </div>
                    @if($news->image)
                    <div class="metadata-item">
                        <span class="metadata-label">Featured Image:</span>
                        <span class="metadata-value">Yes</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 2rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
    }

    .header-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .header-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .header-text h1 {
        font-size: 2.25rem;
        font-weight: 700;
        margin: 0 0 0.75rem 0;
        line-height: 1.2;
    }

    .header-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        opacity: 0.9;
        flex-wrap: wrap;
    }

    .separator {
        color: rgba(255, 255, 255, 0.6);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-badge.published {
        background: rgba(59, 130, 246, 0.2);
        color: #dbeafe;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .status-badge.draft {
        background: rgba(245, 158, 11, 0.2);
        color: #fef3c7;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .department-badge {
        background: rgba(99, 102, 241, 0.2);
        color: #e0e7ff;
        padding: 0.25rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .header-actions .btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        backdrop-filter: blur(10px);
    }

    .header-actions .btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
    }

    .article-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .article-image {
        background: white;
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .article-image-display {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: var(--radius-md);
    }

    .article-content,
    .article-metadata {
        background: white;
        border-radius: var(--radius-lg);
        padding: 2rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .article-content h3,
    .article-metadata h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .article-content h3 i,
    .article-metadata h3 i {
        color: #3b82f6;
    }

    .content-text {
        font-size: 1rem;
        line-height: 1.7;
        color: var(--text-primary);
    }

    .metadata-grid {
        display: grid;
        gap: 1rem;
    }

    .metadata-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-color);
    }

    .metadata-item:last-child {
        border-bottom: none;
    }

    .metadata-label {
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .metadata-value {
        font-weight: 500;
        color: var(--text-primary);
        text-align: right;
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

    .alert-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .alert-icon {
        font-size: 1.25rem;
        margin-top: 0.125rem;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .header-text h1 {
            font-size: 1.75rem;
        }

        .header-meta {
            justify-content: center;
        }

        .header-actions {
            justify-content: center;
            width: 100%;
        }

        .metadata-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .metadata-value {
            text-align: left;
        }
    }
</style>

<script>
    // Mobile menu toggle function
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('open');
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const mobileBtn = document.querySelector('.mobile-menu-btn');
        
        if (window.innerWidth <= 1024 && 
            !sidebar.contains(event.target) && 
            !mobileBtn.contains(event.target) && 
            sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.querySelector('.sidebar');
        if (window.innerWidth > 1024) {
            sidebar.classList.remove('open');
        }
    });
</script>
@endsection
