@extends('layouts.app')

@section('title', 'View Event - Department Admin')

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
            <li><a href="{{ route('department-admin.events.index') }}" class="active">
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
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="header-text">
                    <h1>{{ $event->title }}</h1>
                    <div class="header-meta">
                        <span class="status-badge {{ $event->is_published ? 'published' : 'draft' }}">
                            <i class="fas fa-{{ $event->is_published ? 'check' : 'eye-slash' }}"></i>
                            {{ $event->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <span class="separator">•</span>
                        <span>Created {{ $event->created_at->format('M d, Y') }}</span>
                        <span class="separator">•</span>
                        <span>By {{ $event->admin->username }}</span>
                        @if($event->admin->department)
                        <span class="separator">•</span>
                        <span class="department-badge">{{ $event->admin->department }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('department-admin.events.edit', $event) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('department-admin.events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <form method="POST" action="{{ route('department-admin.events.destroy', $event) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?')">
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

        <!-- Event Details -->
        <div class="event-container">
            <!-- Event Image -->
            @if($event->image)
            <div class="event-image">
                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="event-image-display">
            </div>
            @endif

            <!-- Event Info Cards -->
            <div class="event-info-grid">
                @if($event->event_date)
                <div class="info-card">
                    <div class="info-icon date">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="info-content">
                        <h4>Event Date</h4>
                        <p>{{ $event->event_date->format('F d, Y') }}</p>
                        <small>{{ $event->event_date->format('l') }}</small>
                    </div>
                </div>
                @else
                <div class="info-card">
                    <div class="info-icon date">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="info-content">
                        <h4>Event Date</h4>
                        <p class="text-muted">Date to be determined</p>
                        <small>TBD</small>
                    </div>
                </div>
                @endif

                @if($event->event_time)
                <div class="info-card">
                    <div class="info-icon time">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h4>Event Time</h4>
                        <p>{{ \Carbon\Carbon::parse($event->event_time)->format('g:i A') }}</p>
                        <small>{{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} (24h)</small>
                    </div>
                </div>
                @else
                <div class="info-card">
                    <div class="info-icon time">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-content">
                        <h4>Event Time</h4>
                        <p class="text-muted">Time to be determined</p>
                        <small>TBD</small>
                    </div>
                </div>
                @endif

                @if($event->location)
                <div class="info-card">
                    <div class="info-icon location">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>Location</h4>
                        <p>{{ $event->location }}</p>
                        <small>Event venue</small>
                    </div>
                </div>
                @endif

                <div class="info-card">
                    <div class="info-icon department">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="info-content">
                        <h4>Department</h4>
                        <p>{{ $event->admin->department ?? 'N/A' }}</p>
                        <small>Organizing department</small>
                    </div>
                </div>
            </div>

            <!-- Event Description -->
            <div class="event-description">
                <h3><i class="fas fa-align-left"></i> Event Description</h3>
                <div class="description-content">
                    {!! nl2br(e($event->description)) !!}
                </div>
            </div>

            <!-- Event Metadata -->
            <div class="event-metadata">
                <h3><i class="fas fa-info-circle"></i> Event Information</h3>
                <div class="metadata-grid">
                    <div class="metadata-item">
                        <span class="metadata-label">Created:</span>
                        <span class="metadata-value">{{ $event->created_at->format('F d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Last Updated:</span>
                        <span class="metadata-value">{{ $event->updated_at->format('F d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Status:</span>
                        <span class="metadata-value">
                            <span class="status-badge {{ $event->is_published ? 'published' : 'draft' }}">
                                <i class="fas fa-{{ $event->is_published ? 'check' : 'eye-slash' }}"></i>
                                {{ $event->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </span>
                    </div>
                    <div class="metadata-item">
                        <span class="metadata-label">Created By:</span>
                        <span class="metadata-value">{{ $event->admin->username }} ({{ $event->admin->department ?? 'N/A' }})</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 2rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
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
        background: rgba(16, 185, 129, 0.2);
        color: #d1fae5;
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

    .event-container {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .event-image {
        background: white;
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .event-image-display {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: var(--radius-md);
    }

    .event-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .info-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .info-icon {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
    }

    .info-icon.date {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .info-icon.time {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .info-icon.location {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .info-icon.department {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .info-content h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 0.25rem 0;
    }

    .info-content p {
        font-size: 1.125rem;
        font-weight: 500;
        color: var(--text-primary);
        margin: 0 0 0.25rem 0;
    }

    .info-content small {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .event-description,
    .event-metadata {
        background: white;
        border-radius: var(--radius-lg);
        padding: 2rem;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .event-description h3,
    .event-metadata h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-description h3 i,
    .event-metadata h3 i {
        color: #10b981;
    }

    .description-content {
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

        .event-info-grid {
            grid-template-columns: 1fr;
        }

        .info-card {
            flex-direction: column;
            text-align: center;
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
