
@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')

<div class="modern-dashboard">
    <!-- Top Navigation -->
    <nav class="top-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <div class="brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="brand-text">
                    <h3>MCC Portal</h3>
                    <span>Student Dashboard</span>
                </div>
            </div>

            <div class="nav-search">
                <div class="search-container">
                    <input type="text" placeholder="Search announcements, events, news..." class="search-input" id="globalSearch">
                    <i class="fas fa-search search-icon"></i>
                </div>
            </div>

            <div class="nav-user">
                <!-- Notification Bell -->
                <div class="notification-bell" onclick="toggleNotifications()">
                    <i class="fas fa-bell"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="notification-badge">{{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}</span>
                    @endif

                    <!-- Notification Dropdown -->
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            @if($unreadNotificationsCount > 0)
                                <button class="mark-all-read-btn" onclick="markAllNotificationsAsRead()">
                                    Mark all as read
                                </button>
                            @endif
                        </div>
                        <div class="notification-list">
                            @forelse($recentNotifications as $notification)
                                <div class="notification-item {{ $notification->is_read ? 'read' : 'unread' }}"
                                     data-notification-id="{{ $notification->id }}">
                                    <div class="notification-icon {{ $notification->color_class }}">
                                        <i class="{{ $notification->icon }}"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-title">{{ $notification->title }}</div>
                                        <div class="notification-message">{{ Str::limit($notification->message, 80) }}</div>
                                        <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if(!$notification->is_read)
                                        <button class="mark-read-btn" onclick="markNotificationAsRead({{ $notification->id }})">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="no-notifications">
                                    <i class="fas fa-bell-slash"></i>
                                    <p>No notifications yet</p>
                                </div>
                            @endforelse
                        </div>
                        @if($recentNotifications->count() > 0)
                            <div class="notification-footer">
                                <a href="#" onclick="viewAllNotifications()">View all notifications</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="user-menu">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->first_name ?? auth()->user()->name }}</span>
                        <span class="user-role">
                            Student
                            @if(auth()->user()->getAttribute('department'))
                                <span class="user-department">• {{ auth()->user()->getAttribute('department') }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="dropdown-menu">
                        <a href="#" class="dropdown-item" onclick="showProfile()">
                            <i class="fas fa-user-circle"></i> Profile
                        </a>
                        <a href="#" class="dropdown-item" onclick="showSettings()">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('user.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success" id="successAlert">
            <div class="alert-content">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button class="alert-close" onclick="closeAlert('successAlert')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error" id="errorAlert">
            <div class="alert-content">
                <i class="fas fa-exclamation-circle"></i>
                <div class="alert-messages">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
                <button class="alert-close" onclick="closeAlert('errorAlert')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Welcome back, {{ auth()->user()->first_name ?? auth()->user()->name }}!</h1>
                    <p>
                        @if(auth()->user()->getAttribute('department'))
                            Stay updated with the latest announcements, events, and news for {{ auth()->user()->getAttribute('department') }} students and the MCC community
                        @else
                            Stay updated with the latest announcements, events, and news from MCC
                        @endif
                    </p>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">{{ $totalAnnouncements ?? $announcements->count() }}</div>
                        <div class="stat-label">Announcements</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $totalEvents ?? $events->count() }}</div>
                        <div class="stat-label">Events</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">{{ $totalNews ?? $news->count() }}</div>
                        <div class="stat-label">News Articles</div>
                    </div>
                    <div class="stat-item notification-stat">
                        <div class="stat-number">{{ $unreadNotificationsCount }}</div>
                        <div class="stat-label">New Updates</div>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="floating-card">
                    <i class="fas fa-bell"></i>
                    <span>Latest Updates</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            <!-- Announcements Section -->
            <section id="announcements" class="content-section">
                <div class="section-header">
                    <div class="section-title-group">
                        <h2 class="section-title">
                            <i class="fas fa-bullhorn"></i>
                            Latest Announcements
                        </h2>
                        <p class="section-subtitle">Stay informed with important updates and notices</p>
                    </div>
                    <div class="section-actions">
                        <button class="filter-btn active" onclick="filterContent('announcements', 'all')">All</button>
                        <button class="filter-btn" onclick="filterContent('announcements', 'recent')">Recent</button>
                    </div>
                </div>

                <div class="content-grid" id="announcements-grid">
                    @forelse($announcements->take(6) as $announcement)
                        <a href="{{ route('public.announcements.show', $announcement) }}" class="content-card announcement-card" data-date="{{ $announcement->created_at->format('Y-m-d') }}">
                            @if($announcement->image_path)
                                <div class="card-image">
                                    @php
                                        $imagePath = asset('storage/' . $announcement->image_path);
                                    @endphp

                                    <img src="{{ $imagePath }}"
                                         alt="{{ $announcement->title }}"
                                         loading="lazy"
                                         style="width: 100%; height: 100%; object-fit: contain; object-position: center; background: white;"
                                         onload="this.style.opacity='1';"
                                         onerror="console.log('Image load error:', this.src); this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder\'><i class=\'fas fa-exclamation-triangle\'></i><span>Image not available</span><small>{{ $announcement->image_path }}</small></div>';">
                                    <div class="image-overlay">
                                        <i class="fas fa-eye"></i>
                                        <span>View Details</span>
                                    </div>
                                </div>
                            @endif
                            <div class="card-header">
                                <div class="card-icon announcement-icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div class="card-meta">
                                    <span class="card-date">{{ $announcement->created_at->format('M d, Y') }}</span>
                                    <span class="card-badge">Announcement</span>
                                </div>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $announcement->title }}</h3>
                                <p class="card-excerpt">{{ Str::limit($announcement->content, 120) }}</p>
                                @if($announcement->video_path || $announcement->csv_path)
                                    <div class="media-indicators">
                                        @if($announcement->video_path)
                                            <span class="media-indicator video-indicator"><i class="fas fa-video"></i> Video Available</span>
                                        @endif
                                        @if($announcement->csv_path)
                                            <span class="media-indicator"><i class="fas fa-file-csv"></i> CSV</span>
                                        @endif
                                    </div>
                                @endif
                                @if($announcement->admin)
                                    <div class="event-organizer">
                                        <i class="fas fa-user-shield"></i>
                                        <span>
                                            @if($announcement->admin->role === 'superadmin')
                                                MCC Administration
                                            @elseif($announcement->admin->role === 'department_admin')
                                                {{ $announcement->admin->department }} Department
                                            @else
                                                {{ $announcement->admin->name }}
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                <div class="card-action-hint">
                                    <i class="fas fa-mouse-pointer"></i>
                                    <span>Click to view full details{{ $announcement->video_path ? ' and watch video' : '' }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-bullhorn"></i>
                            <h3>No announcements</h3>
                            <p>Check back later for important updates</p>
                        </div>
                    @endforelse
                </div>

                @if($announcements->count() > 6)
                    <div class="section-footer">
                        <button class="load-more-btn" onclick="loadMore('announcements')">
                            Load More Announcements
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                @endif
            </section>

            <!-- Events Section -->
            <section id="events" class="content-section">
                <div class="section-header">
                    <div class="section-title-group">
                        <h2 class="section-title">
                            <i class="fas fa-calendar-alt"></i>
                            Upcoming Events
                        </h2>
                        <p class="section-subtitle">Don't miss out on campus activities and events</p>
                    </div>
                    <div class="section-actions">
                        <button class="filter-btn active" onclick="filterContent('events', 'all')">All</button>
                        <button class="filter-btn" onclick="filterContent('events', 'upcoming')">Upcoming</button>
                        <button class="filter-btn" onclick="filterContent('events', 'this-week')">This Week</button>
                    </div>
                </div>

                <div class="content-grid" id="events-grid">
                    @forelse($events->take(6) as $event)
                        @php
                            $eventStatus = $event->getEventStatus();
                            $status = $eventStatus['status'];
                            $statusText = $eventStatus['text'];
                        @endphp
                        <a href="{{ route('public.events.show', $event) }}" class="content-card event-card" data-date="{{ $event->event_date ? $event->event_date->format('Y-m-d') : '9999-12-31' }}">
                            @if($event->image)
                                <div class="card-image">
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" loading="lazy">
                                    <div class="image-overlay">
                                        <i class="fas fa-eye"></i>
                                        <span>View Details</span>
                                    </div>
                                </div>
                            @endif
                            <div class="card-header">
                                <div class="card-icon event-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="card-meta">
                                    <span class="card-date">
                                        @if($event->event_date)
                                            {{ $event->event_date->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">Date TBD</span>
                                        @endif
                                    </span>
                                    <span class="card-badge {{ $status }}">{{ $statusText }}</span>
                                </div>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $event->title }}</h3>
                                <p class="card-excerpt">{{ Str::limit($event->description, 120) }}</p>
                                @if($event->video || $event->csv_file)
                                    <div class="media-indicators">
                                        @if($event->video)
                                            <span class="media-indicator video-indicator"><i class="fas fa-video"></i> Video Available</span>
                                        @endif
                                        @if($event->csv_file)
                                            <span class="media-indicator"><i class="fas fa-file-csv"></i> CSV</span>
                                        @endif
                                    </div>
                                @endif
                                @if($event->location)
                                    <div class="event-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $event->location }}</span>
                                    </div>
                                @endif
                                @if($event->admin)
                                    <div class="event-organizer">
                                        <i class="fas fa-user-tie"></i>
                                        <span>
                                            @if($event->admin->role === 'superadmin')
                                                MCC Administration
                                            @elseif($event->admin->role === 'department_admin')
                                                {{ $event->admin->department }} Department
                                            @else
                                                {{ $event->admin->name }}
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                <div class="card-action-hint">
                                    <i class="fas fa-mouse-pointer"></i>
                                    <span>Click to view full details{{ $event->video ? ' and watch video' : '' }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-calendar-alt"></i>
                            <h3>No events scheduled</h3>
                            <p>Check back later for upcoming activities</p>
                        </div>
                    @endforelse
                </div>

                @if($events->count() > 6)
                    <div class="section-footer">
                        <button class="load-more-btn" onclick="loadMore('events')">
                            Load More Events
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                @endif
            </section>

            <!-- News Section -->
            <section id="news" class="content-section">
                <div class="section-header">
                    <div class="section-title-group">
                        <h2 class="section-title">
                            <i class="fas fa-newspaper"></i>
                            Latest News
                        </h2>
                        <p class="section-subtitle">Stay updated with campus news and stories</p>
                    </div>
                    <div class="section-actions">
                        <button class="filter-btn active" onclick="filterContent('news', 'all')">All</button>
                        <button class="filter-btn" onclick="filterContent('news', 'recent')">Recent</button>
                    </div>
                </div>
                
                <div class="content-grid" id="news-grid">
                    @forelse($news->take(6) as $article)
                        <a href="{{ route('public.news.show', $article) }}" class="content-card news-card" data-date="{{ $article->created_at->format('Y-m-d') }}">
                            @if($article->image)
                                <div class="card-image">
                                    @php
                                        $imagePath = asset('storage/' . $article->image);
                                    @endphp

                                    <img src="{{ $imagePath }}"
                                         alt="{{ $article->title }}"
                                         loading="lazy"
                                         style="width: 100%; height: 100%; object-fit: contain; object-position: center; background: white;"
                                         onload="this.style.opacity='1';"
                                         onerror="console.log('News image load error:', this.src); this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-placeholder\'><i class=\'fas fa-exclamation-triangle\'></i><span>Image not available</span><small>{{ $article->image }}</small></div>';">
                                    <div class="image-overlay">
                                        <i class="fas fa-eye"></i>
                                        <span>View Details</span>
                                    </div>
                                </div>
                            @endif
                            <div class="card-header">
                                <div class="card-icon news-icon">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                                <div class="card-meta">
                                    <span class="card-date">{{ $article->created_at->format('M d, Y') }}</span>
                                    <span class="card-badge">News</span>
                                </div>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $article->title }}</h3>
                                <p class="card-excerpt">{{ Str::limit($article->content, 120) }}</p>
                                @if($article->video || $article->csv_file)
                                    <div class="media-indicators">
                                        @if($article->video)
                                            <span class="media-indicator video-indicator"><i class="fas fa-video"></i> Video Available</span>
                                        @endif
                                        @if($article->csv_file)
                                            <span class="media-indicator"><i class="fas fa-file-csv"></i> CSV</span>
                                        @endif
                                    </div>
                                @endif
                                @if($article->admin)
                                    <div class="event-organizer">
                                        <i class="fas fa-user-edit"></i>
                                        <span>
                                            @if($article->admin->role === 'superadmin')
                                                MCC Administration
                                            @elseif($article->admin->role === 'department_admin')
                                                {{ $article->admin->department }} Department
                                            @else
                                                {{ $article->admin->name }}
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                <div class="card-action-hint">
                                    <i class="fas fa-mouse-pointer"></i>
                                    <span>Click to view full details{{ $article->video ? ' and watch video' : '' }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-newspaper"></i>
                            <h3>No news articles</h3>
                            <p>Check back later for the latest updates</p>
                        </div>
                    @endforelse
                </div>
                
                @if($news->count() > 6)
                    <div class="section-footer">
                        <button class="load-more-btn" onclick="loadMore('news')">
                            Load More News
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                @endif
            </section>
        </div>
    </main>



   <!-- AI Chatbot Widget -->
<div id="chatbot-widget" class="chatbot-widget">
    <button id="chatbot-toggle" class="chatbot-toggle" title="Chat with MCC AI Assistant">
        <i class="fas fa-comments"></i>
        <span class="chatbot-badge">Need Help?</span>
    </button>
    
    <div id="chatbot-container" class="chatbot-container">
        <div class="chatbot-header">
            <div class="chatbot-title">
                <i class="fas fa-robot"></i>
                <span>MCC AI Assistant</span>
                <div class="status-indicator"></div>
            </div>
            <button class="chatbot-minimize" onclick="toggleChatbot()">
                <i class="fas fa-minus"></i>

            </button>
        </div>
        
        <div class="chatbot-messages" id="chatbot-messages">
    <div class="message bot-message">
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="message-content">
            <p>Hello! Welcome to MCC Portal! 👋 I'm your AI assistant. How can I help you today?</p>
            <div class="suggested-questions">
                <p>Try asking about:</p>
                <div class="quick-response-buttons">
                    <button class="quick-response-btn" onclick="quickQuestion('What programs does MCC offer?')">Programs</button>
                    <button class="quick-response-btn" onclick="quickQuestion('What are the admission requirements?')">Admissions</button>
                    <button class="quick-response-btn" onclick="quickQuestion('How much is the tuition fee?')">Tuition</button>
                    <button class="quick-response-btn" onclick="quickQuestion('Where is MCC located?')">Location</button>
                </div>
            </div>
            <span class="message-time">Now</span>
        </div>
    </div>
</div>
        
        <div class="chatbot-input">
            <div class="input-container">
                <input type="text" id="chatbot-input" placeholder="Ask me about MCC programs, events, or anything else..." maxlength="500">
                <button id="chatbot-send" onclick="sendMessage()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Profile Modal -->
<div id="profileModal" class="modal" style="display: none;">
    <div class="modal-content profile-modal-content">
        <div class="modal-header profile-modal-header">
            <h2><i class="fas fa-user-circle"></i> My Profile</h2>
            <span class="close profile-close" onclick="closeModal('profileModal')">&times;</span>
        </div>
        <div class="modal-body profile-modal-body">
            <div class="profile-container">
                <!-- Profile Header Section -->
                <div class="profile-header-section">
                    <div class="profile-avatar-large">
                        {{ strtoupper(substr(auth()->user()->first_name ?? auth()->user()->name, 0, 1) . substr(auth()->user()->surname ?? '', 0, 1)) }}
                    </div>
                    <div class="profile-name-section">
                        <h3 class="profile-full-name">
                            {{ auth()->user()->first_name }}
                            @if(auth()->user()->middle_name)
                                {{ auth()->user()->middle_name }}
                            @endif
                            {{ auth()->user()->surname }}
                        </h3>
                        <p class="profile-email">{{ auth()->user()->ms365_account }}</p>
                        <div class="profile-badges">
                            <span class="role-badge role-{{ auth()->user()->getAttribute('role') }}">
                                <i class="fas fa-user-graduate"></i> {{ ucfirst(auth()->user()->getAttribute('role')) }}
                            </span>
                            @if(auth()->user()->getAttribute('department'))
                                <span class="department-badge-compact department-{{ strtolower(auth()->user()->getAttribute('department')) }}">
                                    <i class="fas fa-building"></i> {{ auth()->user()->getAttribute('department') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Profile Details Section -->
                <div class="profile-details-section">
                    <h4 class="section-title">
                        <i class="fas fa-info-circle"></i> Personal Information
                    </h4>

                    <div class="profile-grid">
                        @if(auth()->user()->getAttribute('department'))
                        <div class="profile-card">
                            <div class="profile-card-header">
                                <i class="fas fa-graduation-cap profile-card-icon"></i>
                                <span class="profile-card-title">Academic Program</span>
                            </div>
                            <div class="profile-card-content">
                                @php
                                    $department = auth()->user()->getAttribute('department');
                                    $departmentNames = [
                                        'BSIT' => 'Bachelor of Science in Information Technology',
                                        'BSBA' => 'Bachelor of Science in Business Administration',
                                        'BEED' => 'Bachelor of Elementary Education',
                                        'BSHM' => 'Bachelor of Science in Hospitality Management',
                                        'BSED' => 'Bachelor of Secondary Education'
                                    ];
                                @endphp
                                <div class="department-info">
                                    <span class="department-code">{{ $department }}</span>
                                    <span class="department-name">{{ $departmentNames[$department] ?? $department }}</span>
                                </div>
                                @if(auth()->user()->getAttribute('role') === 'student' && auth()->user()->getAttribute('year_level'))
                                <div class="year-level-info">
                                    <i class="fas fa-layer-group"></i>
                                    <span>{{ auth()->user()->getAttribute('year_level') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="profile-card">
                            <div class="profile-card-header">
                                <i class="fas fa-calendar-alt profile-card-icon"></i>
                                <span class="profile-card-title">Account Information</span>
                            </div>
                            <div class="profile-card-content">
                                <div class="info-item">
                                    <i class="fas fa-calendar-plus"></i>
                                    <div class="info-content">
                                        <span class="info-label">Member Since</span>
                                        <span class="info-value">{{ auth()->user()->getAttribute('created_at')->format('F d, Y') }}</span>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <i class="fas fa-clock"></i>
                                    <div class="info-content">
                                        <span class="info-label">Last Updated</span>
                                        <span class="info-value">{{ auth()->user()->getAttribute('updated_at')->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div id="settingsModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-cog"></i> Account Settings</h2>
            <span class="close" onclick="closeModal('settingsModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form id="settingsForm" method="POST" action="{{ route('user.update-settings') }}">
                @csrf
                @method('PUT')

                <div class="settings-section">
                    <h3><i class="fas fa-user-edit"></i> Profile Information</h3>
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text"
                               id="first_name"
                               name="first_name"
                               class="form-control"
                               value="{{ auth()->user()->first_name }}"
                               pattern="[A-Za-z' ]+"
                               title="Only letters and single quotation marks are allowed"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text"
                               id="middle_name"
                               name="middle_name"
                               class="form-control"
                               value="{{ auth()->user()->middle_name }}"
                               pattern="[A-Za-z' ]+"
                               title="Only letters and single quotation marks are allowed"
                               placeholder="Optional">
                    </div>

                    <div class="form-group">
                        <label for="surname">Surname</label>
                        <input type="text"
                               id="surname"
                               name="surname"
                               class="form-control"
                               value="{{ auth()->user()->surname }}"
                               pattern="[A-Za-z' ]+"
                               title="Only letters and single quotation marks are allowed"
                               required>
                    </div>

                    @if(auth()->user()->getAttribute('role') === 'student')
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department"
                                name="department"
                                class="form-control"
                                required>
                            <option value="">Select Department</option>
                            <option value="BSIT" {{ auth()->user()->getAttribute('department') == 'BSIT' ? 'selected' : '' }}>BSIT - Bachelor of Science in Information Technology</option>
                            <option value="BSBA" {{ auth()->user()->getAttribute('department') == 'BSBA' ? 'selected' : '' }}>BSBA - Bachelor of Science in Business Administration</option>
                            <option value="BEED" {{ auth()->user()->getAttribute('department') == 'BEED' ? 'selected' : '' }}>BEED - Bachelor of Elementary Education</option>
                            <option value="BSHM" {{ auth()->user()->getAttribute('department') == 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                            <option value="BSED" {{ auth()->user()->getAttribute('department') == 'BSED' ? 'selected' : '' }}>BSED - Bachelor of Secondary Education</option>
                            <option value="BSHM" {{ auth()->user()->getAttribute('department') == 'BSHM' ? 'selected' : '' }}>BSHM - Bachelor of Science in Hospitality Management</option>
                            <option value="BSED" {{ auth()->user()->getAttribute('department') == 'BSED' ? 'selected' : '' }}>BSED - Bachelor of Secondary Education</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="year_level">Year Level</label>
                        <select id="year_level"
                                name="year_level"
                                class="form-control"
                                required>
                            <option value="">Select Year Level</option>
                            <option value="1st Year" {{ auth()->user()->getAttribute('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                            <option value="2nd Year" {{ auth()->user()->getAttribute('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                            <option value="3rd Year" {{ auth()->user()->getAttribute('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                            <option value="4th Year" {{ auth()->user()->getAttribute('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                        </select>
                    </div>
                    @endif
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-envelope"></i> Account Information</h3>
                    <div class="form-group">
                        <label for="ms365_account">Email Address</label>
                        <input type="email"
                               id="ms365_account"
                               name="ms365_account"
                               class="form-control"
                               value="{{ auth()->user()->ms365_account }}"
                               required>
                    </div>
                </div>

                <div class="settings-section">
                    <h3><i class="fas fa-lock"></i> Change Password</h3>
                    <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem;">
                        Leave password fields empty to keep your current password unchanged.
                    </p>

                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="form-control"
                               placeholder="Enter your current password">
                    </div>

                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password"
                               id="new_password"
                               name="new_password"
                               class="form-control"
                               placeholder="Enter new password (min. 6 characters)">
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation">Confirm New Password</label>
                        <input type="password"
                               id="new_password_confirmation"
                               name="new_password_confirmation"
                               class="form-control"
                               placeholder="Confirm your new password">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('settingsModal')">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Enhanced Styles -->
<style>
/* Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.modern-dashboard {
    min-height: 100vh;
    background:
        linear-gradient(rgba(248, 250, 252, 0.4), rgba(248, 250, 252, 0.6)),
        url('{{ asset('images/mccfront.jpg') }}') center/cover no-repeat fixed;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    position: relative;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Top Navigation - Clean */
.top-nav {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(229, 231, 235, 0.3);
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
}

.nav-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.brand-icon {
    width: 40px;
    height: 40px;
    background: #3b82f6;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.125rem;
}

.brand-text h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.brand-text span {
    font-size: 0.875rem;
    color: #6b7280;
}

.nav-search {
    flex: 1;
    max-width: 500px;
}

.search-container {
    position: relative;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    background: #f9fafb;
    transition: all 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 0.875rem;
}

.search-input:focus + .search-icon {
    color: #3b82f6;
}

.nav-user {
    position: relative;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.user-menu:hover {
    background: #f3f4f6;
}

.user-avatar {
    width: 36px;
    height: 36px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 500;
    color: #1f2937;
    font-size: 0.875rem;
}

.user-role {
    font-size: 0.75rem;
    color: #6b7280;
    display: flex;
    align-items: center;
    gap: 4px;
}

.user-department {
    color: #3b82f6;
    font-weight: 500;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    min-width: 180px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-5px);
    transition: all 0.2s ease;
    z-index: 1001;
}

.user-menu:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    transition: all 0.2s ease;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #3b82f6;
}

.dropdown-item:first-child {
    border-radius: 8px 8px 0 0;
}

.dropdown-item:last-child {
    border-radius: 0 0 8px 8px;
}

.dropdown-divider {
    height: 1px;
    background: #e5e7eb;
    margin: 0.25rem 0;
}

.logout-btn {
    color: #dc2626 !important;
}

/* Notification Bell Styles */
.notification-bell {
    position: relative;
    margin-right: 1rem;
    cursor: pointer;
}

.notification-bell > i {
    font-size: 1.25rem;
    color: #6b7280;
    transition: color 0.2s ease;
}

.notification-bell:hover > i {
    color: #3b82f6;
}

.notification-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ef4444;
    color: white;
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 600;
    line-height: 1;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    border: 1px solid #e5e7eb;
    width: 380px;
    max-height: 500px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1002;
    overflow: hidden;
}

.notification-bell.active .notification-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.notification-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f8fafc;
}

.notification-header h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
}

.mark-all-read-btn {
    background: none;
    border: none;
    color: #3b82f6;
    font-size: 0.875rem;
    cursor: pointer;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.mark-all-read-btn:hover {
    background: #eff6ff;
}

.notification-list {
    max-height: 350px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f3f4f6;
    transition: background-color 0.2s ease;
    position: relative;
}

.notification-item:hover {
    background: #f8fafc;
}

.notification-item.unread {
    background: #eff6ff;
    border-left: 3px solid #3b82f6;
}

.notification-item.unread:hover {
    background: #dbeafe;
}

.notification-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    flex-shrink: 0;
    background: #f3f4f6;
}

.notification-icon.text-blue-600 {
    background: #dbeafe;
    color: #2563eb;
}

.notification-icon.text-green-600 {
    background: #dcfce7;
    color: #16a34a;
}

.notification-icon.text-purple-600 {
    background: #f3e8ff;
    color: #9333ea;
}

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-title {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.notification-message {
    color: #6b7280;
    font-size: 0.8125rem;
    line-height: 1.4;
    margin-bottom: 0.5rem;
}

.notification-time {
    color: #9ca3af;
    font-size: 0.75rem;
}

.mark-read-btn {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.mark-read-btn:hover {
    background: #f3f4f6;
    color: #3b82f6;
}

.no-notifications {
    text-align: center;
    padding: 2rem 1.25rem;
    color: #9ca3af;
}

.no-notifications i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    display: block;
}

.notification-footer {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid #f3f4f6;
    text-align: center;
    background: #f8fafc;
}

.notification-footer a {
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
}

.notification-footer a:hover {
    text-decoration: underline;
}

/* Responsive Notification Styles */
@media (max-width: 768px) {
    .notification-dropdown {
        width: 320px;
        right: -50px;
    }

    .notification-item {
        padding: 0.875rem 1rem;
    }

    .notification-content {
        font-size: 0.875rem;
    }

    .notification-message {
        font-size: 0.8125rem;
    }
}

@media (max-width: 480px) {
    .notification-dropdown {
        width: 280px;
        right: -80px;
        max-height: 400px;
    }

    .notification-header {
        padding: 0.875rem 1rem;
    }

    .notification-header h4 {
        font-size: 0.9375rem;
    }

    .mark-all-read-btn {
        font-size: 0.8125rem;
    }

    .notification-item {
        padding: 0.75rem 1rem;
        gap: 0.5rem;
    }

    .notification-icon {
        width: 32px;
        height: 32px;
        font-size: 0.8125rem;
    }

    .notification-title {
        font-size: 0.8125rem;
    }

    .notification-message {
        font-size: 0.75rem;
    }

    .notification-time {
        font-size: 0.6875rem;
    }
}




/* Chatbot Widget Styles */
.chatbot-widget {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 1500;
}

.chatbot-toggle {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    background:
        linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(147, 51, 234, 0.9) 100%);
    backdrop-filter: blur(20px);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow:
        0 8px 32px rgba(59, 130, 246, 0.3),
        0 4px 16px rgba(59, 130, 246, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    font-size: 1rem;
}

.chatbot-toggle:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow:
        0 16px 48px rgba(59, 130, 246, 0.4),
        0 8px 24px rgba(59, 130, 246, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.chatbot-badge {
    font-size: 0.875rem;
}

.chatbot-container {
    position: absolute;
    bottom: 70px;
    right: 0;
    width: 400px;
    height: 500px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    border: 1px solid #f1f5f9;
    display: none;
    flex-direction: column;
    overflow: hidden;
}

.chatbot-container.active {
    display: flex;
    animation: chatbotSlideIn 0.3s ease;
}

@keyframes chatbotSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.chatbot-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chatbot-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
}

.status-indicator {
    width: 8px;
    height: 8px;
    background: #4ade80;
    border-radius: 50%;
    margin-left: 0.5rem;
}

.chatbot-minimize {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.chatbot-minimize:hover {
    background: rgba(255, 255, 255, 0.3);
}

.chatbot-messages {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.message {
    display: flex;
    gap: 0.75rem;
    max-width: 85%;
}

.bot-message {
    align-self: flex-start;
}

.user-message {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.user-message .message-avatar {
    background: linear-gradient(135deg, #10b981, #047857);
}

.message-content {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 16px;
    border-bottom-left-radius: 4px;
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-bottom-right-radius: 4px;
    border-bottom-left-radius: 16px;
}

.message-content p {
    margin: 0;
    line-height: 1.5;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.6;
    margin-top: 0.5rem;
    display: block;
}

.chatbot-input {
    padding: 1.5rem;
    border-top: 1px solid #f1f5f9;
}

.chatbot-input .input-container {
    display: flex;
    gap: 0.75rem;
}

.chatbot-input input {
    flex: 1;
    padding: 0.875rem 1rem;
    border: 2px solid #f1f5f9;
    border-radius: 12px;
    font-size: 0.875rem;
    outline: none;
    transition: all 0.3s ease;
}

.chatbot-input input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.chatbot-input button {
    padding: 0.875rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chatbot-input button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Responsive Chatbot */
@media (max-width: 768px) {
    .chatbot-container {
        width: 350px;
    }
}

@media (max-width: 480px) {
    .chatbot-container {
        width: 280px;
        height: 400px;
    }
    
    .chatbot-widget {
        bottom: 1rem;
        right: 1rem;
    }
}


.logout-btn:hover {
    background: #fef2f2 !important;
}

/* Alert Messages */
.alert {
    position: fixed;
    top: 80px;
    right: 2rem;
    z-index: 1100;
    min-width: 300px;
    max-width: 500px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    animation: slideInRight 0.3s ease-out;
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border: 1px solid #10b981;
    color: #065f46;
}

.alert-error {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    border: 1px solid #ef4444;
    color: #991b1b;
}

.alert-content {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
}

.alert-content i {
    font-size: 1.25rem;
    margin-top: 0.125rem;
    flex-shrink: 0;
}

.alert-messages {
    flex: 1;
    line-height: 1.5;
}

.alert-close {
    background: none;
    border: none;
    color: inherit;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: background-color 0.2s ease;
    flex-shrink: 0;
}

.alert-close:hover {
    background: rgba(0, 0, 0, 0.1);
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(100%);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Auto-hide alerts after 5 seconds */
.alert {
    animation: slideInRight 0.3s ease-out, fadeOut 0.3s ease-out 4.7s forwards;
}

@keyframes fadeOut {
    to {
        opacity: 0;
        transform: translateX(100%);
    }
}

/* Hero Section - Clean */
.hero-section {
    padding: 4rem 0;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(5px);
    border-bottom: 1px solid rgba(229, 231, 235, 0.3);
}

.hero-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
}

.hero-content {
    color: #1f2937;
}

.hero-text h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    line-height: 1.2;
    color: #1f2937;
}

.hero-text p {
    font-size: 1.125rem;
    margin-bottom: 2rem;
    line-height: 1.6;
    color: #6b7280;
}

.hero-stats {
    display: flex;
    gap: 2rem;
}

.stat-item {
    text-align: center;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #3b82f6;
}

.stat-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
}

.notification-stat {
    border: 2px solid #3b82f6;
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
}

.notification-stat .stat-number {
    color: #1d4ed8;
}

.notification-stat .stat-label {
    color: #1e40af;
    font-weight: 600;
}

.hero-visual {
    position: relative;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.floating-card {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 1.5rem;
    color: #1f2937;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease;
}

.floating-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.floating-card i {
    font-size: 1.25rem;
    color: #3b82f6;
}

.floating-card span {
    font-weight: 500;
    font-size: 0.875rem;
}

/* Content Sections */
.content-container {
    padding: 2rem;
}

.section-title {
    font-size: 1.875rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-title i {
    color: #3b82f6;
}





/* Main Content - Enhanced */
.main-content {
    background:
        linear-gradient(180deg, rgba(248, 250, 252, 0.3) 0%, rgba(255, 255, 255, 0.5) 100%);
    backdrop-filter: blur(3px);
    padding: 6rem 0;
    position: relative;
}

.main-content::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 10% 20%, rgba(120, 119, 198, 0.05) 0%, transparent 50%),
        radial-gradient(circle at 90% 80%, rgba(255, 119, 198, 0.05) 0%, transparent 50%);
    pointer-events: none;
}

.content-section {
    margin-bottom: 8rem;
    position: relative;
    opacity: 0;
    animation: slideInUp 0.8s ease-out forwards;
}

.content-section:nth-child(1) {
    animation-delay: 0.2s;
}

.content-section:nth-child(2) {
    animation-delay: 0.4s;
}

.content-section:nth-child(3) {
    animation-delay: 0.6s;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 4rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #f8fafc;
}

.section-title-group .section-title {
    font-size: 2.25rem;
    font-weight: 800;
    color: #1f2937;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    text-align: left;
}

.section-title i {
    color: #667eea;
    font-size: 2rem;
}

.section-subtitle {
    color: #6b7280;
    font-size: 1.125rem;
}

.section-actions {
    display: flex;
    gap: 0.75rem;
}

.filter-btn {
    padding: 0.75rem 1.5rem;
    border: 2px solid #f1f5f9;
    background: white;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.filter-btn:hover,
.filter-btn.active {
    border-color: #667eea;
    color: #667eea;
    background: #f8fafc;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}

/* Content Grid - Enhanced */
.content-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2.5rem;
}

.content-card {
    background:
        linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.9) 100%);
    backdrop-filter: blur(20px);
    border-radius: 28px;
    overflow: hidden;
    box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.06),
        0 4px 16px rgba(0, 0, 0, 0.04),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    display: block;
    text-decoration: none;
    color: inherit;
}

.content-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.05) 0%, transparent 50%);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.content-card:hover {
    transform: translateY(-16px) scale(1.02);
    box-shadow:
        0 32px 80px rgba(0, 0, 0, 0.12),
        0 16px 40px rgba(0, 0, 0, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

.content-card:hover::before {
    opacity: 1;
}

.card-image {
    height: 220px;
    overflow: hidden;
    position: relative;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-image img {
    object-fit: contain;        /* Clear, undistorted images */
    object-position: center;    /* Properly centered */
    background: white;          /* Clean background */
}

.content-card:hover .card-image img {
    transform: scale(1.08);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.content-card:hover .image-overlay {
    opacity: 1;
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    color: #9ca3af;
    font-size: 0.875rem;
    text-align: center;
    padding: 1rem;
}

.image-placeholder i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.image-placeholder small {
    font-size: 0.75rem;
    opacity: 0.7;
    margin-top: 0.5rem;
    word-break: break-all;
}

.default-news-image {
    background: linear-gradient(135deg, #f59e0b, #f97316);
    color: white;
}

.default-image-content {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 0.875rem;
    font-weight: 500;
}

.default-image-content i {
    font-size: 3rem;
    margin-bottom: 0.5rem;
    opacity: 0.8;
}

.default-image-content span {
    opacity: 0.9;
}

.media-available {
    background: #dcfce7 !important;
    color: #166534 !important;
    border-color: #bbf7d0 !important;
}

.media-missing {
    background: #fee2e2 !important;
    color: #991b1b !important;
    border-color: #fecaca !important;
}

.card-header {
    padding: 2rem 2rem 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.card-icon {
    width: 50px;
    height: 50px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.announcement-icon {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.event-icon {
    background: linear-gradient(135deg, #10b981, #047857);
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.news-icon {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.card-meta {
    text-align: right;
}

.card-date {
    display: block;
    font-size: 0.8rem;
    color: #9ca3af;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.card-badge {
    display: inline-block;
    padding: 0.375rem 1rem;
    background: #f8fafc;
    color: #6b7280;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.card-badge.upcoming {
    background: #d1fae5;
    color: #065f46;
}

.card-badge.ongoing {
    background: #fef3c7;
    color: #92400e;
    animation: pulse 2s infinite;
}

.card-badge.past {
    background: #fee2e2;
    color: #991b1b;
}

.card-badge.tbd {
    background: #f3f4f6;
    color: #6b7280;
    border: 1px solid #d1d5db;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.text-muted {
    color: #6b7280 !important;
    font-style: italic;
}

.card-content {
    padding: 1.5rem 2rem;
}

.card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.media-indicators {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

.media-indicator {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.5rem;
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
}

.media-indicator.video-indicator {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    font-weight: 600;
}

.card-action-hint {
    margin-top: 1rem;
    padding: 0.75rem;
    background: rgba(59, 130, 246, 0.05);
    border-radius: 0.5rem;
    border: 1px dashed rgba(59, 130, 246, 0.2);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: #6b7280;
    transition: all 0.3s ease;
}

.content-card:hover .card-action-hint {
    background: rgba(59, 130, 246, 0.1);
    border-color: rgba(59, 130, 246, 0.3);
    color: #3b82f6;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
    gap: 0.5rem;
}

.image-overlay span {
    font-size: 0.875rem;
    font-weight: 500;
}

.card-excerpt {
    color: #6b7280;
    line-height: 1.7;
    margin-bottom: 1.5rem;
    font-size: 1rem;
}

.event-location {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
    color: #9ca3af;
    margin-top: 1rem;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 12px;
}

.event-organizer {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.75rem;
    padding: 0.5rem 0.75rem;
    background: #f3f4f6;
    border-radius: 8px;
    border-left: 3px solid #3b82f6;
}

.event-organizer i {
    color: #3b82f6;
    font-size: 0.75rem;
}



/* Section Footer - Enhanced */
.section-footer {
    text-align: center;
    margin-top: 4rem;
}

.load-more-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem 2.5rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 16px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.load-more-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
}

/* Empty State - Enhanced */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 5rem 2rem;
    color: #9ca3af;
}

.empty-state i {
    font-size: 5rem;
    margin-bottom: 2rem;
    opacity: 0.4;
}

.empty-state h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #6b7280;
    font-weight: 600;
}

.empty-state p {
    font-size: 1.125rem;
}



/* Chatbot Widget */
.chatbot-widget {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 1500;
}

.chatbot-toggle {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem 1.5rem;
    background:
        linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(147, 51, 234, 0.9) 100%);
    backdrop-filter: blur(20px);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow:
        0 8px 32px rgba(59, 130, 246, 0.3),
        0 4px 16px rgba(59, 130, 246, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    font-size: 1rem;
}

.chatbot-toggle:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow:
        0 16px 48px rgba(59, 130, 246, 0.4),
        0 8px 24px rgba(59, 130, 246, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
}

.chatbot-badge {
    font-size: 0.875rem;
}

.chatbot-container {
    position: absolute;
    bottom: 70px;
    right: 0;
    width: 400px;
    height: 500px;
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    border: 1px solid #f1f5f9;
    display: none;
    flex-direction: column;
    overflow: hidden;
}

.chatbot-container.active {
    display: flex;
    animation: chatbotSlideIn 0.3s ease;
}

@keyframes chatbotSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.chatbot-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chatbot-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
}

.chatbot-minimize {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}

.chatbot-minimize:hover {
    background: rgba(255, 255, 255, 0.3);
}

.chatbot-messages {
    flex: 1;
    padding: 1.5rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.message {
    display: flex;
    gap: 0.75rem;
    max-width: 85%;
}

.bot-message {
    align-self: flex-start;
}

.user-message {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.user-message .message-avatar {
    background: linear-gradient(135deg, #10b981, #047857);
}

.message-content {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 16px;
    border-bottom-left-radius: 4px;
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-bottom-right-radius: 4px;
    border-bottom-left-radius: 16px;
}

.message-content p {
    margin: 0;
    line-height: 1.5;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.6;
    margin-top: 0.5rem;
    display: block;
}

.chatbot-input {
    padding: 1.5rem;
    border-top: 1px solid #f1f5f9;
}

.chatbot-input .input-container {
    display: flex;
    gap: 0.75rem;
}

.chatbot-input input {
    flex: 1;
    padding: 0.875rem 1rem;
    border: 2px solid #f1f5f9;
    border-radius: 12px;
    font-size: 0.875rem;
    outline: none;
    transition: all 0.3s ease;
}

.chatbot-input input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.chatbot-input button {
    padding: 0.875rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chatbot-input button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* Responsive Design - Enhanced */
@media (max-width: 1024px) {
    .hero-container {
        grid-template-columns: 1fr;
        gap: 3rem;
        text-align: center;
    }

    .hero-visual {
        height: 250px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .floating-card {
        position: relative !important;
        top: auto !important;
        right: auto !important;
        bottom: auto !important;
        animation: none;
    }

    .nav-container {
        flex-direction: column;
        gap: 1.5rem;
    }

    .nav-search {
        order: 3;
        max-width: none;
    }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.5rem;
    }

    .content-grid {
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    }

    .quick-nav-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .container {
        padding: 0 1.5rem;
    }

    .nav-container {
        padding: 1rem 1.5rem;
    }

    .hero-section {
        padding: 3rem 0;
    }

    .hero-text h1 {
        font-size: 2.5rem;
    }

    .hero-text p {
        font-size: 1.125rem;
    }

    .hero-stats {
        flex-direction: column;
        gap: 1.5rem;
    }

    .quick-nav-section {
        padding: 3rem 0;
    }

    .section-title {
        font-size: 2rem;
    }

    .section-title-group .section-title {
        font-size: 1.875rem;
    }

    .quick-nav-card {
        padding: 2rem;
    }

    .content-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .modal-content {
        margin: 1rem;
        max-height: calc(100vh - 2rem);
    }

    .modal-header,
    .modal-body {
        padding: 2rem;
    }

    .modal-meta {
        flex-direction: column;
        gap: 0.75rem;
    }

    .chatbot-container {
        width: 350px;
    }
}

@media (max-width: 640px) {
    .nav-container {
        padding: 1rem;
    }

    .brand-text h3 {
        font-size: 1.125rem;
    }

    .user-info {
        display: none;
    }

    .hero-text h1 {
        font-size: 2rem;
    }

    .floating-card {
        padding: 1.5rem;
        font-size: 0.875rem;
    }

    .quick-nav-card {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }

    .nav-arrow {
        display: none;
    }

    .section-actions {
        flex-wrap: wrap;
    }

    .filter-btn {
        font-size: 0.8rem;
        padding: 0.625rem 1.25rem;
    }

    .card-header,
    .card-content {
        padding: 1.5rem;
    }

    .modal-header h2 {
        font-size: 1.5rem;
    }

    .chatbot-container {
        width: 320px;
        height: 450px;
    }

    .chatbot-widget {
        bottom: 1rem;
        right: 1rem;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 1rem;
    }

    .hero-section {
        padding: 2rem 0;
    }

    .hero-text h1 {
        font-size: 1.75rem;
    }

    .section-title {
        font-size: 1.75rem;
    }

    .chatbot-container {
        width: 280px;
        height: 400px;
    }

    .chatbot-messages {
        padding: 1rem;
    }

    .chatbot-input {
        padding: 1rem;
    }
}

/* Modal Styles */
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    backdrop-filter: blur(5px);
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    padding: 0;
    border-radius: 12px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: modalSlideIn 0.3s ease-out;
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 30px;
    border-radius: 12px 12px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 1.5rem;
}

.close {
    color: white;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: opacity 0.3s;
}

.close:hover {
    opacity: 0.7;
}

.modal-body {
    padding: 30px;
}

/* Profile Modal Styles */
.profile-modal-content {
    max-width: 700px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}

.profile-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 30px;
    border-radius: 12px 12px 0 0;
    position: relative;
}

.profile-modal-header h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.profile-close {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.5rem;
    color: white;
    cursor: pointer;
    transition: opacity 0.3s ease;
}

.profile-close:hover {
    opacity: 0.7;
}

.profile-modal-body {
    padding: 0;
}

.profile-container {
    background: #f8fafc;
}

/* Profile Header Section */
.profile-header-section {
    background: white;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
    border-bottom: 1px solid #e2e8f0;
}

.profile-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    flex-shrink: 0;
}

.profile-name-section {
    flex: 1;
}

.profile-full-name {
    margin: 0 0 8px 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1a202c;
    line-height: 1.2;
}

.profile-email {
    margin: 0 0 15px 0;
    color: #64748b;
    font-size: 0.95rem;
    font-weight: 500;
}

.profile-badges {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.department-badge-compact {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Department-specific compact badge colors */
.department-badge-compact.department-bsit {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1565c0;
    border: 1px solid #90caf9;
}

.department-badge-compact.department-bsba {
    background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
    color: #7b1fa2;
    border: 1px solid #ce93d8;
}

.department-badge-compact.department-beed {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.department-badge-compact.department-bshm {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc02 100%);
    color: #ef6c00;
    border: 1px solid #ffb74d;
}

.department-badge-compact.department-bsed {
    background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
    color: #c2185b;
    border: 1px solid #f48fb1;
}

/* Profile Details Section */
.profile-details-section {
    padding: 30px;
}

.section-title {
    margin: 0 0 25px 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
}

/* Profile Cards */
.profile-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.profile-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.profile-card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    padding: 15px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.profile-card-icon {
    color: #667eea;
    font-size: 1.1rem;
}

.profile-card-title {
    font-weight: 600;
    color: #374151;
    font-size: 0.95rem;
}

.profile-card-content {
    padding: 20px;
}

/* Department Info */
.department-info {
    margin-bottom: 15px;
}

.department-code {
    display: block;
    font-size: 1.1rem;
    font-weight: 700;
    color: #1565c0;
    margin-bottom: 5px;
}

.department-name {
    display: block;
    font-size: 0.9rem;
    color: #64748b;
    line-height: 1.4;
}

.year-level-info {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    background: #f1f5f9;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #475569;
}

/* Info Items */
.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f1f5f9;
}

.info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-item i {
    color: #667eea;
    font-size: 1rem;
    width: 16px;
    text-align: center;
}

.info-content {
    flex: 1;
}

.info-label {
    display: block;
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 500;
    margin-bottom: 2px;
}

.info-value {
    display: block;
    font-size: 0.9rem;
    color: #374151;
    font-weight: 600;
}

@media (min-width: 640px) {
    .profile-grid {
        grid-template-columns: 1fr 1fr;
    }

    .profile-header-section {
        padding: 40px;
    }

    .profile-details-section {
        padding: 40px;
    }
}

@media (max-width: 639px) {
    .profile-header-section {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }

    .profile-badges {
        justify-content: center;
    }
}

.role-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
}

.role-student {
    background: #e3f2fd;
    color: #1976d2;
}

.role-faculty {
    background: #f3e5f5;
    color: #7b1fa2;
}

.department-badge {
    background: #e8f5e8;
    color: #2e7d32;
    padding: 8px 16px;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-block;
    text-align: center;
    line-height: 1.4;
}

/* Department-specific colors */
.department-bsit {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    color: #1565c0;
    border: 1px solid #90caf9;
}

.department-bsba {
    background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
    color: #7b1fa2;
    border: 1px solid #ce93d8;
}

.department-beed {
    background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}

.department-bshm {
    background: linear-gradient(135deg, #fff3e0 0%, #ffcc02 100%);
    color: #ef6c00;
    border: 1px solid #ffb74d;
}

.department-bsed {
    background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
    color: #c2185b;
    border: 1px solid #f48fb1;
}

.year-level-badge {
    background: #e3f2fd;
    color: #1565c0;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

/* Settings Styles */
.settings-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.settings-section:last-of-type {
    border-bottom: none;
}

.settings-section h3 {
    color: #555;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #f0f0f0;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-secondary {
    background: #f5f5f5;
    color: #666;
}

.btn-secondary:hover {
    background: #e0e0e0;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 10% auto;
    }
    
    .modal-body {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<!-- Enhanced JavaScript -->
<script>
// Global search functionality
document.getElementById('globalSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const allCards = document.querySelectorAll('.content-card');

    allCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm) || searchTerm === '') {
            card.style.display = '';
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.style.display = 'none';
        }
    });
});

// Smooth scrolling to sections
function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        section.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Filter content by type and criteria
function filterContent(type, filter) {
    const grid = document.getElementById(type + '-grid');
    const cards = grid.querySelectorAll('.content-card');
    const buttons = grid.parentElement.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    const today = new Date();
    const weekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
    
    cards.forEach(card => {
        const cardDate = new Date(card.getAttribute('data-date'));
        let show = true;
        
        switch(filter) {
            case 'recent':
                const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                show = cardDate >= weekAgo;
                break;
            case 'upcoming':
                show = cardDate > today;
                break;
            case 'this-week':
                show = cardDate >= today && cardDate <= weekFromNow;
                break;
            case 'all':
            default:
                show = true;
        }
        
        if (show) {
            card.style.display = '';
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.style.display = 'none';
        }
    });
}

// Load more content
function loadMore(type) {
    console.log('Loading more ' + type);
    
    // Show loading state
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    btn.disabled = true;
    
    // Simulate loading delay
    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        // Here you would typically make an AJAX request to load more content
        alert('More ' + type + ' would be loaded here via AJAX');
    }, 1500);
}



// Enhanced Chatbot functionality
function toggleChatbot() {
    const container = document.getElementById('chatbot-container');
    container.classList.toggle('active');
}

function sendMessage() {
    const input = document.getElementById('chatbot-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    // Add user message
    addMessage(message, 'user');
    input.value = '';
    
    // Show typing indicator
    showTypingIndicator();
    
    // Process message locally first (for quick responses)
    const quickResponse = getQuickResponse(message);
    if (quickResponse) {
        setTimeout(() => {
            hideTypingIndicator();
            addMessage(quickResponse, 'bot');
        }, 800);
        return;
    }
    
    // Call the API endpoint for more complex queries
    fetch('/api/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message: message })
    })
    .then(response => response.json())
    .then(data => {
        hideTypingIndicator();
        if (data.success) {
            addMessage(data.response, 'bot');
        } else {
            addMessage(getFallbackResponse(message), 'bot');
        }
    })
    .catch(error => {
        hideTypingIndicator();
        addMessage(getFallbackResponse(message), 'bot');
        console.error('Chatbot error:', error);
    });
}

// Enhanced pattern matching for quick responses
function getQuickResponse(message) {
    const msg = message.toLowerCase();
    
    // Greetings
    if (/(hi|hello|hey|greetings|good\s(morning|afternoon|evening))/i.test(msg)) {
        return "Hello! Welcome to MCC Portal! 👋 How can I assist you today?";
    }
    
    // Thank you
    if (/(thanks|thank you|appreciate)/i.test(msg)) {
        return "You're welcome! 😊 Is there anything else I can help you with?";
    }
    
    // Programs
    if (/(programs?|courses?|degrees?|bachelor|bsit|bsba|beed|bsed|bshm)/i.test(msg)) {
        return "MCC offers these programs: <br><br>" +
               "🎓 <strong>BSIT</strong> - Bachelor of Science in Information Technology<br>" +
               "🎓 <strong>BSBA</strong> - Bachelor of Science in Business Administration<br>" +
               "🎓 <strong>BEED</strong> - Bachelor of Elementary Education<br>" +
               "🎓 <strong>BSED</strong> - Bachelor of Secondary Education<br>" +
               "🎓 <strong>BSHM</strong> - Bachelor of Science in Hospitality Management<br><br>" +
               "Would you like details about a specific program?";
    }
    
    // Admissions
    if (/(admission|enroll|apply|application|requirements?|documents?)/i.test(msg)) {
        return "📋 <strong>Admission Requirements:</strong><br><br>" +
               "1. Completed application form<br>" +
               "2. Form 138 (Report Card)<br>" +
               "3. 2x2 ID pictures<br>" +
               "4. PSA Birth Certificate<br>" +
               "5. Good Moral Certificate<br><br>" +
               "For more details, email <strong>admissions@mcc-nac.edu.ph</strong>";
    }
    
    // Fees
    if (/(fee|tuition|payment|cost|price|how much)/i.test(msg)) {
        return "💰 <strong>No Tuition Fees :</strong><br><br>" +
               "• The registration fee is exclusive only for incoming first year cost (100 peso) registration for SSC for courses BSIT/BSBA/BSHM/BEED/BSED<br>" +
                 "• Note: for more information visit us <strong>infog@mcc-nac.edu.ph<br>" +
               "<em>Note: Exact fees may vary. For accurate information, please contact the accounting office.</em>";
    }
    
    // Contact
    if (/(contact|email|phone|address|location|where|how to reach)/i.test(msg)) {
        return "📞 <strong>Contact MCC:</strong><br><br>" +
               "📍 <strong>Address:</strong> Bunakan, Madridejos, Cebu, Philippines<br>" +
               "📧 <strong>Email:</strong> info@mcc-nac.edu.ph<br>" +
               "📞 <strong>Phone:</strong> (032) 123-4567<br><br>" +
               "Our office hours are 8:00 AM to 5:00 PM, Monday to Friday.";
    }
    
    // Events
    if (/(event|activity|schedule|calendar)/i.test(msg)) {
        return "📅 <strong>Upcoming Events:</strong><br><br>" +
               "• Foundation Week (March)<br>" +
               "• Intramurals (Sports Competition)<br>" +
               "• IT Days (Technology Seminars)<br>" +
               "• Teacher's Day Celebration<br><br>" +
               "Check the Events section above for details or ask about a specific event!";
    }
    
    // Academics
    if (/(academic|schedule|class|subject|curriculum|syllabus)/i.test(msg)) {
        return "📚 <strong>Academic Information:</strong><br><br>" +
               "• Classes typically run from <strong>8:00 AM to 5:00 PM</strong><br>" +
               "• Academic calendar follows semesters (June-Oct, Nov-Mar)<br>" +
               "• Each program has its own curriculum<br><br>" +
               "Would you like details about a specific program's schedule?";
    }
    
    // Scholarships
    if (/(scholarship|financial aid|discount|assistance)/i.test(msg)) {
        return "🎗️ <strong>Scholarship Opportunities:</strong><br><br>" +
               "• TES Grante<br>" +
               "• CHED Grants<br>" +
               "• LGU Scholarships (for Madridejos residents)<br><br>" +
               "Contact the Registrar's Office for application details.";
    }
    
    // Facilities
    if (/(facilit(y|ies)|library|lab|laboratory|computer|gym|cafeteria)/i.test(msg)) {
        return "🏫 <strong>Campus Facilities:</strong><br><br>" +
               "• Fully-equipped Computer Labs<br>" +
               "• Comprehensive Library (8AM-5PM)<br>" +
               "• Science Laboratories<br>" +
               "• Gymnasium for sports activities<br>" +
               "• Student Cafeteria<br><br>" +
               "All facilities are available for student use during operating hours.";
    }
    
    // Staff/Department contacts
    if (/(dean|registrar|professor|teacher|faculty|staff)/i.test(msg)) {
        return "👨‍🏫 <strong>Department Contacts:</strong><br><br>" +
               "• Registrar's Office: registrar@mcc-nac.edu.ph<br>" +
               "• Dean's Office: dean@mcc-nac.edu.ph<br>" +
               "• Faculty Office: faculty@mcc-nac.edu.ph<br><br>" +
               "For specific faculty members, please check the MCC directory.";
    }
    if (/(dino|bsit head|instructor|it department)/i.test(msg)) {
        return "👨‍🏫 <strong>Bachelor of Science Information Technology:</strong><br><br>" +
               "•BSIT Head: Mr.Dino ilustrisimo<br><br>" +
               "•Instructor : Mr.Alvin Billones<br><br>" +
               "•Instructor : Mr.Richar Bracero <br><br>" +
               "•Instructor : Mr.Jered Cueva <br><br>" +
               "•Instructor : Mr.Juniel Marfa <br><br>" +
               "•Instructor : Mrs.Jessica Alcazar <br><br>" +
               "•Instructor : Mrs.Emily Ilustrisimo <br><br>" +
               "•Instructor : Mr.Danilo Villarino <br><br>" +
               "For specific faculty members, please check the MCC directory.";
    }
    
    // Portal help
    if (/(portal|login|password|account|dashboard|help with portal)/i.test(msg)) {
        return "💻 <strong>Portal Assistance:</strong><br><br>" +
               "For portal-related issues:<br>" +
               "• Reset password: Use 'Forgot Password' link<br>" +
               "• Technical issues: Contact IT support at it@mcc-nac.edu.ph<br>" +
               "• Account problems: Visit the Registrar's Office<br><br>" +
               "What specific portal issue are you experiencing?";
    }
    
    return null; // No quick response available
}

// Enhanced fallback response
function getFallbackResponse(message) {
    const msg = message.toLowerCase();
    
    if (msg.includes('?')) {
        return "I'm not entirely sure about that specific question. For accurate information, you might want to:<br><br>" +
               "• Check the relevant section above<br>" +
               "• Contact MCC directly at info@mcc-nac.edu.ph<br>" +
               "• Visit the campus at Bunakan, Madridejos, Cebu<br><br>" +
               "I can help with general questions about programs, admissions, or campus life!";
    }
    
    return "Thank you for your message! 😊 How else can I assist you with MCC-related questions? " +
           "I can help with information about programs, admissions, events, and more.";
}

// (Keep the existing showTypingIndicator, hideTypingIndicator, addMessage functions)

function showTypingIndicator() {
    const messagesContainer = document.getElementById('chatbot-messages');
    const typingDiv = document.createElement('div');
    typingDiv.className = 'message bot-message typing-indicator';
    typingDiv.innerHTML = `
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="message-content">
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <span class="message-time">Now</span>
        </div>
    `;
    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function hideTypingIndicator() {
    const typingIndicator = document.querySelector('.typing-indicator');
    if (typingIndicator) {
        typingIndicator.remove();
    }
}

function addMessage(text, sender) {
    const messagesContainer = document.getElementById('chatbot-messages');
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}-message`;
    
    const now = new Date();
    const timeStr = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    
    messageDiv.innerHTML = `
        <div class="message-avatar">
            <i class="fas fa-${sender === 'user' ? 'user' : 'robot'}"></i>
        </div>
        <div class="message-content">
            <p>${text}</p>
            <span class="message-time">${timeStr}</span>
        </div>
    `;
    
    messagesContainer.appendChild(messageDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

// Enter key to send message
document.getElementById('chatbot-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

// Initialize chatbot toggle
document.getElementById('chatbot-toggle').addEventListener('click', toggleChatbot);

// Add typing indicator styles
const typingStyles = document.createElement('style');
typingStyles.textContent = `
    .typing-indicator .message-content {
        min-width: 60px;
    }
    
    .typing-dots {
        display: flex;
        gap: 5px;
        padding: 10px 0;
    }
    
    .typing-dots span {
        width: 8px;
        height: 8px;
        background: #9ca3af;
        border-radius: 50%;
        display: inline-block;
        animation: typingAnimation 1.4s infinite both;
    }
    
    .typing-dots span:nth-child(1) {
        animation-delay: 0s;
    }
    
    .typing-dots span:nth-child(2) {
        animation-delay: 0.2s;
    }
    
    .typing-dots span:nth-child(3) {
        animation-delay: 0.4s;
    }
    
    @keyframes typingAnimation {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-5px); }
    }
`;
document.head.appendChild(typingStyles);

// Add loading animations
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.content-card, .quick-nav-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});

// Intersection Observer for scroll animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all sections
document.querySelectorAll('.content-section').forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(50px)';
    section.style.transition = 'all 0.8s ease';
    observer.observe(section);
});

// Add CSS animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(248, 250, 252, 0.5);
    }

    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.6), rgba(147, 51, 234, 0.6));
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(147, 51, 234, 0.8));
    }

    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }

    /* Selection styling */
    ::selection {
        background: rgba(59, 130, 246, 0.2);
        color: #1f2937;
    }
`;
document.head.appendChild(style);

// Modal Functions
function showProfile() {
    document.getElementById('profileModal').style.display = 'block';
}

function showSettings() {
    document.getElementById('settingsModal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Alert Functions
function closeAlert(alertId) {
    const alert = document.getElementById(alertId);
    if (alert) {
        alert.style.animation = 'fadeOut 0.3s ease-out forwards';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}

// Notification Functions
function toggleNotifications() {
    const notificationBell = document.querySelector('.notification-bell');
    const dropdown = document.getElementById('notificationDropdown');

    notificationBell.classList.toggle('active');

    // Close dropdown when clicking outside
    if (notificationBell.classList.contains('active')) {
        document.addEventListener('click', closeNotificationsOnOutsideClick);
    } else {
        document.removeEventListener('click', closeNotificationsOnOutsideClick);
    }
}

function closeNotificationsOnOutsideClick(event) {
    const notificationBell = document.querySelector('.notification-bell');
    if (!notificationBell.contains(event.target)) {
        notificationBell.classList.remove('active');
        document.removeEventListener('click', closeNotificationsOnOutsideClick);
    }
}

function markNotificationAsRead(notificationId) {
    fetch(`/user/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the notification item
            const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                notificationItem.classList.add('read');
                const markReadBtn = notificationItem.querySelector('.mark-read-btn');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
            }

            // Update the badge count
            updateNotificationBadge(data.unread_count);
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
    });
}

function markAllNotificationsAsRead() {
    fetch('/user/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update all notification items
            const unreadItems = document.querySelectorAll('.notification-item.unread');
            unreadItems.forEach(item => {
                item.classList.remove('unread');
                item.classList.add('read');
                const markReadBtn = item.querySelector('.mark-read-btn');
                if (markReadBtn) {
                    markReadBtn.remove();
                }
            });

            // Hide the "mark all as read" button
            const markAllBtn = document.querySelector('.mark-all-read-btn');
            if (markAllBtn) {
                markAllBtn.style.display = 'none';
            }

            // Update the badge count
            updateNotificationBadge(0);
        }
    })
    .catch(error => {
        console.error('Error marking all notifications as read:', error);
    });
}

function updateNotificationBadge(count) {
    const badge = document.querySelector('.notification-badge');
    if (count > 0) {
        if (badge) {
            badge.textContent = count > 99 ? '99+' : count;
        } else {
            // Create badge if it doesn't exist
            const bell = document.querySelector('.notification-bell');
            const newBadge = document.createElement('span');
            newBadge.className = 'notification-badge';
            newBadge.textContent = count > 99 ? '99+' : count;
            bell.appendChild(newBadge);
        }
    } else {
        if (badge) {
            badge.remove();
        }
    }
}

function viewAllNotifications() {
    // This can be implemented later to show a full notifications page
    console.log('View all notifications - to be implemented');
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.parentNode) {
                alert.style.animation = 'fadeOut 0.3s ease-out forwards';
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }
        }, 5000);
    });
});

// Close modal when clicking outside
window.onclick = function(event) {
    const profileModal = document.getElementById('profileModal');
    const settingsModal = document.getElementById('settingsModal');
    
    if (event.target == profileModal) {
        profileModal.style.display = 'none';
    }
    if (event.target == settingsModal) {
        settingsModal.style.display = 'none';
    }
}

// Name input validation function
function validateNameInput(event) {
    const allowedChars = /[A-Za-z' ]/;
    if (!allowedChars.test(event.key)) {
        event.preventDefault();
    }
}

// Settings form validation
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    const firstName = document.getElementById('first_name').value.trim();
    const surname = document.getElementById('surname').value.trim();
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('new_password_confirmation').value;

    // Validate required fields
    if (!firstName || !surname) {
        e.preventDefault();
        alert('Please fill in all required fields (First Name and Surname).');
        return false;
    }

    // Validate password if provided
    if (newPassword && newPassword !== confirmPassword) {
        e.preventDefault();
        alert('New passwords do not match!');
        return false;
    }

    if (newPassword && newPassword.length < 6) {
        e.preventDefault();
        alert('New password must be at least 6 characters long!');
        return false;
    }
});

// Apply name validation to name input fields
document.addEventListener('DOMContentLoaded', function() {
    const firstNameField = document.getElementById('first_name');
    const middleNameField = document.getElementById('middle_name');
    const surnameField = document.getElementById('surname');

    if (firstNameField) firstNameField.addEventListener('keypress', validateNameInput);
    if (middleNameField) middleNameField.addEventListener('keypress', validateNameInput);
    if (surnameField) surnameField.addEventListener('keypress', validateNameInput);
});

// Handle Enter key in chatbot input
document.getElementById('chatbot-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

// Initialize chatbot toggle
document.getElementById('chatbot-toggle').addEventListener('click', function() {
    toggleChatbot();
});

// Add fade-in animation keyframes
const fadeInKeyframes = `
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
`;

// Add keyframes to existing styles
const existingStyle = document.querySelector('style');
if (existingStyle) {
    existingStyle.textContent += fadeInKeyframes;
}
</script>

@endsection
