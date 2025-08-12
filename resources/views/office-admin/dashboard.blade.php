<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $office }} Office Dashboard - MCC News Aggregator</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            @if($office === 'NSTP')
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            @elseif($office === 'SSC')
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            @elseif($office === 'GUIDANCE')
                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            @elseif($office === 'REGISTRAR')
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            @elseif($office === 'CLINIC')
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            @else
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            @endif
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
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .sidebar-header h3 i {
            @if($office === 'NSTP')
                color: #10b981;
            @elseif($office === 'SSC')
                color: #3b82f6;
            @elseif($office === 'GUIDANCE')
                color: #8b5cf6;
            @elseif($office === 'REGISTRAR')
                color: #f59e0b;
            @elseif($office === 'CLINIC')
                color: #ef4444;
            @else
                color: #ffd700;
            @endif
            font-size: 1.5rem;
        }

        .office-info {
            color: #cbd5e1;
            font-size: 0.875rem;
            margin-top: 0.5rem;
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

        .logout-btn {
            background: none;
            border: none;
            color: #cbd5e1;
            font-weight: 500;
            width: 100%;
            text-align: left;
            padding: 0.875rem 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .logout-btn i {
            width: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .logout-btn:hover i {
            transform: scale(1.1);
        }

        .main-content {
            margin-left: 280px;
            padding: 2rem;
            width: calc(100% - 280px);
        }

        .header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header h1 i {
            @if($office === 'NSTP')
                color: #10b981;
            @elseif($office === 'SSC')
                color: #3b82f6;
            @elseif($office === 'GUIDANCE')
                color: #8b5cf6;
            @elseif($office === 'REGISTRAR')
                color: #f59e0b;
            @elseif($office === 'CLINIC')
                color: #ef4444;
            @else
                color: #667eea;
            @endif
            font-size: 2.2rem;
        }

        .header p {
            color: #6b7280;
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.announcements {
            @if($office === 'NSTP')
                background: linear-gradient(135deg, #10b981, #059669);
            @elseif($office === 'SSC')
                background: linear-gradient(135deg, #3b82f6, #2563eb);
            @elseif($office === 'GUIDANCE')
                background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            @elseif($office === 'REGISTRAR')
                background: linear-gradient(135deg, #f59e0b, #d97706);
            @elseif($office === 'CLINIC')
                background: linear-gradient(135deg, #ef4444, #dc2626);
            @else
                background: linear-gradient(135deg, #667eea, #764ba2);
            @endif
        }

        .stat-icon.events {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }

        .stat-icon.news {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .stat-icon.total {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .stat-content h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .stat-content p {
            color: #6b7280;
            font-weight: 500;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: relative;
            height: 400px; /* Fixed height to prevent stretching */
        }

        .chart-container h3 {
            color: #1f2937;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-container h3 i {
            @if($office === 'NSTP')
                color: #10b981;
            @elseif($office === 'SSC')
                color: #3b82f6;
            @elseif($office === 'GUIDANCE')
                color: #8b5cf6;
            @elseif($office === 'REGISTRAR')
                color: #f59e0b;
            @elseif($office === 'CLINIC')
                color: #ef4444;
            @else
                color: #667eea;
            @endif
        }

        .chart-wrapper {
            position: relative;
            height: 300px; /* Fixed height for chart wrapper */
            width: 100%;
        }

        /* Quick Actions Styles */
        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .quick-action-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            color: #1f2937;
            transition: all 0.3s ease;
            text-align: center;
            display: block;
        }

        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            color: #1f2937;
            text-decoration: none;
        }

        .quick-action-card .action-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            @if($office === 'NSTP')
                color: #10b981;
            @elseif($office === 'SSC')
                color: #3b82f6;
            @elseif($office === 'GUIDANCE')
                color: #8b5cf6;
            @elseif($office === 'REGISTRAR')
                color: #f59e0b;
            @elseif($office === 'CLINIC')
                color: #ef4444;
            @else
                color: #667eea;
            @endif
        }

        .quick-action-card h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .quick-action-card p {
            font-size: 0.9rem;
            color: #6b7280;
            margin: 0;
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
                width: 100%;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions-grid {
                grid-template-columns: 1fr;
            }

            .chart-container {
                height: 350px;
            }

            .chart-wrapper {
                height: 250px;
            }
        }

        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: #1e293b;
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Mobile Menu Button -->
        <button class="mobile-menu-btn" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <div class="sidebar">
            <div class="sidebar-header">
                <h3>
                    @if($office === 'NSTP')
                        <i class="fas fa-flag"></i>
                    @elseif($office === 'SSC')
                        <i class="fas fa-users"></i>
                    @elseif($office === 'GUIDANCE')
                        <i class="fas fa-heart"></i>
                    @elseif($office === 'REGISTRAR')
                        <i class="fas fa-file-alt"></i>
                    @elseif($office === 'CLINIC')
                        <i class="fas fa-stethoscope"></i>
                    @else
                        <i class="fas fa-briefcase"></i>
                    @endif
                    {{ $office }} Office
                </h3>
                <div class="office-info">{{ $admin->username }}</div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('office-admin.dashboard') }}" class="active">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a></li>
                <li><a href="{{ route('office-admin.announcements.index') }}">
                    <i class="fas fa-bullhorn"></i> Announcements
                </a></li>
                <li><a href="{{ route('office-admin.events.index') }}">
                    <i class="fas fa-calendar-alt"></i> Events
                </a></li>
                <li><a href="{{ route('office-admin.news.index') }}">
                    <i class="fas fa-newspaper"></i> News
                </a></li>
                <li>
                   
                </li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>
                    @if($office === 'NSTP')
                        <i class="fas fa-flag"></i> NSTP Office Dashboard
                    @elseif($office === 'SSC')
                        <i class="fas fa-users"></i> Student Supreme Council Dashboard
                    @elseif($office === 'GUIDANCE')
                        <i class="fas fa-heart"></i> Guidance Office Dashboard
                    @elseif($office === 'REGISTRAR')
                        <i class="fas fa-file-alt"></i> Registrar Office Dashboard
                    @elseif($office === 'CLINIC')
                        <i class="fas fa-stethoscope"></i> Clinic Office Dashboard
                    @else
                        <i class="fas fa-briefcase"></i> Office Dashboard
                    @endif
                </h1>
                <p>Welcome back, {{ $admin->username }}! Manage your office content and activities.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon announcements">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $counts['announcements'] }}</h3>
                        <p>Published Announcements</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon events">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $counts['events'] }}</h3>
                        <p>Published Events</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon news">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $counts['news'] }}</h3>
                        <p>Published News</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon total">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $officeStats['total_content'] }}</h3>
                        <p>Total Content</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="chart-container">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div class="quick-actions-grid">
                    <a href="{{ route('office-admin.announcements.create') }}" class="quick-action-card">
                        <div class="action-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h4>New Announcement</h4>
                        <p>Create office announcement</p>
                    </a>
                    <a href="{{ route('office-admin.events.create') }}" class="quick-action-card">
                        <div class="action-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <h4>Schedule Event</h4>
                        <p>Add office event</p>
                    </a>
                    <a href="{{ route('office-admin.news.create') }}" class="quick-action-card">
                        <div class="action-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4>Publish News</h4>
                        <p>Share office news</p>
                    </a>
                </div>
            </div>

            <div class="content-grid">
                <div class="chart-container">
                    <h3><i class="fas fa-chart-line"></i> Content Activity (Last 7 Days)</h3>
                    <div class="chart-wrapper">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }

        // Chart.js configuration
        const ctx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    label: 'Announcements',
                    data: {!! json_encode($chartData['announcements']) !!},
                    borderColor: '@if($office === "NSTP") #10b981 @elseif($office === "SSC") #3b82f6 @elseif($office === "GUIDANCE") #8b5cf6 @elseif($office === "REGISTRAR") #f59e0b @elseif($office === "CLINIC") #ef4444 @else #667eea @endif',
                    backgroundColor: '@if($office === "NSTP") rgba(16, 185, 129, 0.1) @elseif($office === "SSC") rgba(59, 130, 246, 0.1) @elseif($office === "GUIDANCE") rgba(139, 92, 246, 0.1) @elseif($office === "REGISTRAR") rgba(245, 158, 11, 0.1) @elseif($office === "CLINIC") rgba(239, 68, 68, 0.1) @else rgba(102, 126, 234, 0.1) @endif',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }, {
                    label: 'Events',
                    data: {!! json_encode($chartData['events']) !!},
                    borderColor: '#06b6d4',
                    backgroundColor: 'rgba(6, 182, 212, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }, {
                    label: 'News',
                    data: {!! json_encode($chartData['news']) !!},
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '@if($office === "NSTP") #10b981 @elseif($office === "SSC") #3b82f6 @elseif($office === "GUIDANCE") #8b5cf6 @elseif($office === "REGISTRAR") #f59e0b @elseif($office === "CLINIC") #ef4444 @else #667eea @endif',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 4,
                        hoverRadius: 6
                    }
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            activityChart.resize();
        });
    </script>
</body>
</html>
