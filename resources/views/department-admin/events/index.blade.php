@extends('layouts.app')

@section('title', 'Events - Department Admin')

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
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="header-text">
                    <h1>Department Events</h1>
                    <p>Manage and organize department events</p>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('department-admin.events.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Event
                </a>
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

        @if(session('error'))
            <div class="alert alert-danger">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon published">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $events->where('is_published', true)->count() }}</h3>
                    <p>Published Events</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon draft">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $events->where('is_published', false)->count() }}</h3>
                    <p>Draft Events</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $events->count() }}</h3>
                    <p>Total Events</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon departments">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ auth('admin')->user()->department }}</h3>
                    <p>Department</p>
                </div>
            </div>
        </div>

        <!-- Enhanced Content Controls -->
        <div class="content-controls">
            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search events by title, description, or location..." autocomplete="off">
                    <div class="search-shortcut">Ctrl+K</div>
                </div>
                <div class="search-suggestions" id="searchSuggestions"></div>
            </div>
            <div class="filter-container">
                <div class="filter-group">
                    <label for="statusFilter" class="filter-label">
                        <i class="fas fa-filter"></i> Status
                    </label>
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="published">📢 Published</option>
                        <option value="draft">📝 Draft</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="sortFilter" class="filter-label">
                        <i class="fas fa-sort"></i> Sort
                    </label>
                    <select id="sortFilter" class="filter-select">
                        <option value="newest">🕒 Newest First</option>
                        <option value="oldest">🕐 Oldest First</option>
                        <option value="title">🔤 Title A-Z</option>
                    </select>
                </div>
                <div class="view-controls">
                    <button class="view-toggle active" data-view="grid" title="Grid View">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="view-toggle" data-view="list" title="List View">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="results-summary" id="resultsSummary">
            <span class="results-count">Showing <strong id="visibleCount">{{ $events->count() }}</strong> of <strong>{{ $events->count() }}</strong> events</span>
            <button class="clear-filters" id="clearFilters" style="display: none;">
                <i class="fas fa-times"></i> Clear Filters
            </button>
        </div>

        <!-- Events List -->
        <div class="events-container">
            @forelse($events as $event)
                <div class="event-card" data-title="{{ strtolower($event->title) }}" data-status="{{ $event->is_published ? 'published' : 'draft' }}" data-date="{{ $event->created_at->timestamp }}">
                    <div class="card-header">
                        <div class="card-meta">
                            <span class="status-badge {{ $event->is_published ? 'published' : 'draft' }}">
                                <i class="fas fa-{{ $event->is_published ? 'check' : 'eye-slash' }}"></i>
                                {{ $event->is_published ? 'Published' : 'Draft' }}
                            </span>
                            <span class="date">{{ $event->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="card-actions">
                            <a href="{{ route('department-admin.events.show', $event) }}" class="btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('department-admin.events.edit', $event) }}" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('department-admin.events.destroy', $event) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon delete" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ $event->title }}</h3>
                        <p class="card-description">{{ Str::limit($event->description, 150) }}</p>
                        @if($event->event_date)
                            <div class="event-date">
                                <i class="fas fa-calendar"></i>
                                <span>{{ $event->event_date->format('F d, Y') }}</span>
                                @if($event->event_time)
                                    <i class="fas fa-clock"></i>
                                    <span>{{ \Carbon\Carbon::parse($event->event_time)->format('g:i A') }}</span>
                                @endif
                            </div>
                        @else
                            <div class="event-date">
                                <i class="fas fa-calendar"></i>
                                <span class="text-muted">Date to be determined</span>
                            </div>
                        @endif
                        @if($event->location)
                            <div class="event-location">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $event->location }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>No Events Found</h3>
                    <p>You haven't created any events yet. Start by creating your first event!</p>
                    <a href="{{ route('department-admin.events.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Your First Event
                    </a>
                </div>
            @endforelse
        </div>

        @if(method_exists($events, 'hasPages') && $events->hasPages())
            <!-- Pagination -->
            <div class="pagination-container">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    /* Enhanced Page Header */
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 2rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .header-content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .header-text h1 {
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }

    .header-text p {
        margin: 0;
        opacity: 0.9;
        font-size: 1rem;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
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

    /* Statistics Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
    }

    .stat-icon.published {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .stat-icon.draft {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .stat-icon.total {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .stat-icon.departments {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .stat-content h3 {
        font-size: 1.875rem;
        font-weight: 700;
        margin: 0;
        color: var(--text-primary);
    }

    .stat-content p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
    }

    /* Enhanced Content Controls */
    .content-controls {
        background: white;
        padding: 1.5rem 2rem;
        border-radius: var(--radius-lg);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .search-container {
        position: relative;
        flex: 1;
        min-width: 300px;
    }

    .search-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        color: var(--text-secondary);
        z-index: 2;
    }

    .search-box input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 2.5rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .search-box input:focus {
        outline: none;
        border-color: #10b981;
        background: white;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .search-shortcut {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: #e5e7eb;
        color: #6b7280;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.625rem;
        font-weight: 600;
        pointer-events: none;
    }

    .search-suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid var(--border-color);
        border-top: none;
        border-radius: 0 0 var(--radius-md) var(--radius-md);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 10;
        display: none;
    }

    .suggestion-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
        border-bottom: 1px solid #f3f4f6;
        transition: background-color 0.2s ease;
    }

    .suggestion-item:hover {
        background: #f8fafc;
    }

    .suggestion-item:last-child {
        border-bottom: none;
    }

    .filter-container {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .view-controls {
        display: flex;
        gap: 0.25rem;
        background: #f1f5f9;
        padding: 0.25rem;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
    }

    .view-toggle {
        padding: 0.5rem 0.75rem;
        border: none;
        background: transparent;
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .view-toggle:hover {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .view-toggle.active {
        background: #10b981;
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
    }

    /* Results Summary */
    .results-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        background: #f8fafc;
        border-radius: var(--radius-md);
        margin-bottom: 1.5rem;
        border: 1px solid var(--border-color);
    }

    .results-count {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .results-count strong {
        color: var(--text-primary);
        font-weight: 600;
    }

    .clear-filters {
        background: #ef4444;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .clear-filters:hover {
        background: #dc2626;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }

    .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 150px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #10b981;
        background: white;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    /* Enhanced Events Container */
    .events-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .events-container.list-view {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .events-container.list-view .event-card {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 1rem 1.5rem;
    }

    .events-container.list-view .card-header {
        margin-bottom: 0;
        flex-direction: row;
        align-items: center;
        min-width: 200px;
    }

    .events-container.list-view .card-content {
        flex: 1;
        margin-bottom: 0;
    }

    .events-container.list-view .card-title {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    .events-container.list-view .card-description {
        font-size: 0.8rem;
        -webkit-line-clamp: 1;
        margin-bottom: 0;
    }

    .events-container.list-view .event-date,
    .events-container.list-view .event-location {
        display: inline-flex;
        margin-right: 1rem;
        margin-bottom: 0;
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }

    .events-container.list-view .card-actions {
        margin-left: auto;
    }

    /* Enhanced Event Cards */
    .event-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .event-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #10b981, #059669);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .event-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        border-color: #10b981;
    }

    .event-card:hover::before {
        opacity: 1;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        gap: 1rem;
    }

    .card-meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        transition: all 0.3s ease;
    }

    .status-badge.published {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        border: 1px solid #10b981;
    }

    .status-badge.draft {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
        border: 1px solid #f59e0b;
    }

    .card-meta .date {
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        background: #f1f5f9;
        border-radius: var(--radius-sm);
        display: inline-block;
        width: fit-content;
    }

    .card-actions {
        display: flex;
        gap: 0.5rem;
        align-items: flex-start;
    }

    .btn-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-icon i {
        font-size: 14px;
        line-height: 1;
    }

    .btn-icon:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        color: white;
    }

    .btn-icon[title="View"]:hover {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-color: #3b82f6;
    }

    .btn-icon[title="Edit"]:hover {
        background: linear-gradient(135deg, #10b981, #059669);
        border-color: #10b981;
    }

    .btn-icon.delete:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border-color: #ef4444;
    }

    .card-content {
        margin-bottom: 1rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.75rem 0;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-description {
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0 0 1rem 0;
        font-size: 0.875rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .event-date, .event-location {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
        padding: 0.5rem;
        background: #f8fafc;
        border-radius: var(--radius-sm);
        border-left: 3px solid #10b981;
    }

    .event-date i, .event-location i {
        color: #10b981;
        width: 16px;
        text-align: center;
    }

    .event-date span, .event-location span {
        font-weight: 500;
    }

    /* Empty State Enhancement */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: var(--radius-lg);
        border: 2px dashed var(--border-color);
        margin: 2rem 0;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: var(--text-secondary);
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 0.5rem 0;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin: 0 0 2rem 0;
        font-size: 1rem;
    }

    .empty-state .btn {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 0.875rem 1.5rem;
        border-radius: var(--radius-md);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        border: none;
    }

    .empty-state .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
    }

    /* Pagination Enhancement */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }

    /* Loading States */
    .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-lg);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .loading-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 3px solid #f3f4f6;
        border-top: 3px solid #10b981;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .events-container {
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1rem;
        }

        .content-controls {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .search-container {
            min-width: auto;
        }

        .filter-container {
            justify-content: space-between;
        }
    }

    @media (max-width: 768px) {
        .events-container {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .event-card {
            padding: 1.25rem;
        }

        .card-header {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }

        .card-meta {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }

        .card-actions {
            justify-content: center;
            padding-top: 0.5rem;
            border-top: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 1.125rem;
        }

        .content-controls {
            padding: 1rem;
        }

        .filter-container {
            flex-direction: column;
            gap: 0.75rem;
        }

        .filter-select {
            min-width: auto;
        }
    }

    @media (max-width: 480px) {
        .page-header {
            padding: 1.5rem;
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .header-actions {
            justify-content: center;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .event-card {
            padding: 1rem;
        }

        .card-title {
            font-size: 1rem;
        }

        .card-description {
            font-size: 0.8rem;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            font-size: 0.75rem;
        }

        .status-badge {
            font-size: 0.625rem;
            padding: 0.25rem 0.5rem;
        }

        .event-date, .event-location {
            font-size: 0.8rem;
            padding: 0.375rem;
        }

        .empty-state {
            padding: 2rem 1rem;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.25rem;
        }

        .empty-state p {
            font-size: 0.875rem;
        }
    }

    /* Animation Enhancements */
    .event-card {
        animation: fadeInUp 0.6s ease-out;
    }

    .event-card:nth-child(1) { animation-delay: 0.1s; }
    .event-card:nth-child(2) { animation-delay: 0.2s; }
    .event-card:nth-child(3) { animation-delay: 0.3s; }
    .event-card:nth-child(4) { animation-delay: 0.4s; }
    .event-card:nth-child(5) { animation-delay: 0.5s; }
    .event-card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Focus States for Accessibility */
    .btn-icon:focus,
    .search-box input:focus,
    .filter-select:focus {
        outline: 2px solid #10b981;
        outline-offset: 2px;
    }

    /* Print Styles */
    @media print {
        .sidebar,
        .header-actions,
        .content-controls,
        .card-actions,
        .pagination-container {
            display: none !important;
        }

        .event-card {
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid #000;
        }

        .events-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    // Mobile menu toggle function
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('open');
    }

    // Enhanced filter and search functionality
    function filterEvents() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const sortFilter = document.getElementById('sortFilter').value;
        const eventCards = document.querySelectorAll('.event-card');
        const eventsContainer = document.querySelector('.events-container');

        // Add loading state
        showLoadingState();

        setTimeout(() => {
            let visibleCards = Array.from(eventCards).filter(card => {
                const title = card.dataset.title;
                const status = card.dataset.status;
                const description = card.querySelector('.card-description')?.textContent.toLowerCase() || '';
                const location = card.querySelector('.event-location span')?.textContent.toLowerCase() || '';

                const matchesSearch = title.includes(searchTerm) ||
                                    description.includes(searchTerm) ||
                                    location.includes(searchTerm);
                const matchesStatus = !statusFilter || status === statusFilter;

                return matchesSearch && matchesStatus;
            });

            // Sort cards
            if (sortFilter === 'newest') {
                visibleCards.sort((a, b) => b.dataset.date - a.dataset.date);
            } else if (sortFilter === 'oldest') {
                visibleCards.sort((a, b) => a.dataset.date - b.dataset.date);
            } else if (sortFilter === 'title') {
                visibleCards.sort((a, b) => a.dataset.title.localeCompare(b.dataset.title));
            }

            // Hide all cards first with animation
            eventCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 150);
            });

            // Show filtered and sorted cards with staggered animation
            setTimeout(() => {
                if (visibleCards.length === 0) {
                    showNoResultsMessage();
                } else {
                    hideNoResultsMessage();
                    visibleCards.forEach((card, index) => {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                }

                // Update results summary
                const totalCount = eventCards.length;
                updateResultsSummary(visibleCards.length, totalCount);

                hideLoadingState();
            }, 200);
        }, 300);
    }

    // Loading state functions
    function showLoadingState() {
        const container = document.querySelector('.events-container');
        if (!container.querySelector('.loading-overlay')) {
            const loadingOverlay = document.createElement('div');
            loadingOverlay.className = 'loading-overlay';
            loadingOverlay.innerHTML = '<div class="loading-spinner"></div>';
            container.style.position = 'relative';
            container.appendChild(loadingOverlay);
        }
        container.querySelector('.loading-overlay').classList.add('active');
    }

    function hideLoadingState() {
        const overlay = document.querySelector('.loading-overlay');
        if (overlay) {
            overlay.classList.remove('active');
        }
    }

    // No results message
    function showNoResultsMessage() {
        const container = document.querySelector('.events-container');
        if (!container.querySelector('.no-results')) {
            const noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>No Events Found</h3>
                    <p>No events match your current search criteria. Try adjusting your filters or search terms.</p>
                </div>
            `;
            container.appendChild(noResults);
        }
        container.querySelector('.no-results').style.display = 'block';
    }

    function hideNoResultsMessage() {
        const noResults = document.querySelector('.no-results');
        if (noResults) {
            noResults.style.display = 'none';
        }
    }

    // Enhanced search with debouncing and suggestions
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    const searchSuggestions = document.getElementById('searchSuggestions');

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const value = this.value.toLowerCase();

        if (value.length > 0) {
            showSearchSuggestions(value);
        } else {
            hideSearchSuggestions();
        }

        searchTimeout = setTimeout(filterEvents, 300);
    });

    searchInput.addEventListener('focus', function() {
        if (this.value.length > 0) {
            showSearchSuggestions(this.value.toLowerCase());
        }
    });

    searchInput.addEventListener('blur', function() {
        setTimeout(hideSearchSuggestions, 200);
    });

    function showSearchSuggestions(query) {
        const eventCards = document.querySelectorAll('.event-card');
        const suggestions = new Set();

        eventCards.forEach(card => {
            const title = card.dataset.title;
            const description = card.querySelector('.card-description')?.textContent.toLowerCase() || '';
            const location = card.querySelector('.event-location span')?.textContent.toLowerCase() || '';

            if (title.includes(query)) suggestions.add(card.querySelector('.card-title').textContent);
            if (location.includes(query)) suggestions.add(card.querySelector('.event-location span')?.textContent);
        });

        if (suggestions.size > 0) {
            searchSuggestions.innerHTML = Array.from(suggestions).slice(0, 5).map(suggestion =>
                `<div class="suggestion-item" onclick="selectSuggestion('${suggestion}')">${suggestion}</div>`
            ).join('');
            searchSuggestions.style.display = 'block';
        } else {
            hideSearchSuggestions();
        }
    }

    function hideSearchSuggestions() {
        searchSuggestions.style.display = 'none';
    }

    function selectSuggestion(suggestion) {
        searchInput.value = suggestion;
        hideSearchSuggestions();
        filterEvents();
    }

    // Real-time filter updates
    document.getElementById('statusFilter').addEventListener('change', filterEvents);
    document.getElementById('sortFilter').addEventListener('change', filterEvents);

    // View toggle functionality
    document.querySelectorAll('.view-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const view = this.dataset.view;
            const container = document.querySelector('.events-container');

            // Update active state
            document.querySelectorAll('.view-toggle').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Update container class
            if (view === 'list') {
                container.classList.add('list-view');
            } else {
                container.classList.remove('list-view');
            }

            // Save preference
            localStorage.setItem('eventsViewPreference', view);
        });
    });

    // Load saved view preference
    const savedView = localStorage.getItem('eventsViewPreference');
    if (savedView) {
        const toggle = document.querySelector(`[data-view="${savedView}"]`);
        if (toggle) {
            toggle.click();
        }
    }

    // Clear filters functionality
    document.getElementById('clearFilters').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('sortFilter').value = 'newest';
        hideSearchSuggestions();
        filterEvents();
    });

    // Update results summary
    function updateResultsSummary(visibleCount, totalCount) {
        const visibleCountEl = document.getElementById('visibleCount');
        const clearFiltersBtn = document.getElementById('clearFilters');

        visibleCountEl.textContent = visibleCount;

        const hasFilters = document.getElementById('searchInput').value ||
                          document.getElementById('statusFilter').value;

        if (hasFilters && visibleCount < totalCount) {
            clearFiltersBtn.style.display = 'flex';
        } else {
            clearFiltersBtn.style.display = 'none';
        }
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }

        // Escape to clear search
        if (e.key === 'Escape') {
            const searchInput = document.getElementById('searchInput');
            if (searchInput.value) {
                searchInput.value = '';
                filterEvents();
            }
        }
    });

    // Card interaction enhancements
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects to cards
        const eventCards = document.querySelectorAll('.event-card');
        eventCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-4px)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add click to expand functionality
        eventCards.forEach(card => {
            const description = card.querySelector('.card-description');
            if (description && description.scrollHeight > description.clientHeight) {
                const expandBtn = document.createElement('button');
                expandBtn.className = 'expand-btn';
                expandBtn.innerHTML = '<i class="fas fa-chevron-down"></i> Show more';
                expandBtn.style.cssText = `
                    background: none;
                    border: none;
                    color: #10b981;
                    font-size: 0.75rem;
                    cursor: pointer;
                    margin-top: 0.5rem;
                    display: flex;
                    align-items: center;
                    gap: 0.25rem;
                `;

                expandBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (description.style.webkitLineClamp === 'none') {
                        description.style.webkitLineClamp = '3';
                        this.innerHTML = '<i class="fas fa-chevron-down"></i> Show more';
                    } else {
                        description.style.webkitLineClamp = 'none';
                        this.innerHTML = '<i class="fas fa-chevron-up"></i> Show less';
                    }
                });

                description.parentNode.insertBefore(expandBtn, description.nextSibling);
            }
        });

        // Add tooltips to action buttons
        const actionButtons = document.querySelectorAll('.btn-icon');
        actionButtons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                const title = this.getAttribute('title');
                if (title) {
                    const tooltip = document.createElement('div');
                    tooltip.className = 'tooltip';
                    tooltip.textContent = title;
                    tooltip.style.cssText = `
                        position: absolute;
                        background: #1f2937;
                        color: white;
                        padding: 0.5rem;
                        border-radius: 0.375rem;
                        font-size: 0.75rem;
                        white-space: nowrap;
                        z-index: 1000;
                        bottom: 100%;
                        left: 50%;
                        transform: translateX(-50%);
                        margin-bottom: 0.5rem;
                        opacity: 0;
                        transition: opacity 0.3s ease;
                    `;

                    this.style.position = 'relative';
                    this.appendChild(tooltip);

                    setTimeout(() => {
                        tooltip.style.opacity = '1';
                    }, 100);
                }
            });

            btn.addEventListener('mouseleave', function() {
                const tooltip = this.querySelector('.tooltip');
                if (tooltip) {
                    tooltip.remove();
                }
            });
        });
    });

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




