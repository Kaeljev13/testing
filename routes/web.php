<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminFacultyController;
use App\Http\Controllers\AdminStudentController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\DepartmentAdminDashboardController;
use App\Http\Controllers\OfficeAdminController;
use App\Http\Controllers\OfficeAdminDashboardController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\DepartmentAdminAuthController;
use App\Http\Controllers\OfficeAdminAuthController;
use App\Http\Controllers\SuperAdminAuthController;
use App\Http\Controllers\PublicContentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UnifiedAuthController;

// Show welcome page at root
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Unified login route
Route::get('/login', [UnifiedAuthController::class, 'showLoginForm'])->name('unified.login');

// Default login route - redirects to unified login
Route::get('/login-old', function () {
    return redirect()->route('user.login');
})->name('login');

// Test route for image debugging (remove in production)
Route::get('/test-images', function () {
    return view('test-images');
})->name('test.images');

// Public content routes (no authentication required)
Route::get('/announcements', [PublicContentController::class, 'announcements'])->name('public.announcements.index');
Route::get('/announcements/{announcement}', [PublicContentController::class, 'showAnnouncement'])->name('public.announcements.show');
Route::get('/events', [PublicContentController::class, 'events'])->name('public.events.index');
Route::get('/events/{event}', [PublicContentController::class, 'showEvent'])->name('public.events.show');
Route::get('/news', [PublicContentController::class, 'news'])->name('public.news.index');
Route::get('/news/{news}', [PublicContentController::class, 'showNews'])->name('public.news.show');






// Admin Routes
Route::prefix('admin')->group(function () {
    // Auth routes
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::get('register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('register', [AdminAuthController::class, 'register']);
    
    // Protected routes - Only department admins can access these
    Route::middleware(['auth:admin', \App\Http\Middleware\DepartmentAdminAuth::class])->group(function () {
        Route::get('dashboard', [DepartmentAdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
        
        // Content management routes (to be implemented)
        // Announcements CRUD
        Route::resource('announcements', AnnouncementController::class);

        // Events CRUD  
        Route::resource('events', EventController::class);

        // News CRUD
        Route::resource('news', NewsController::class);
        
        // Faculty management routes
        Route::get('faculty', [AdminFacultyController::class, 'index'])->name('admin.faculty.index');
        Route::get('faculty/{faculty}/edit', [AdminFacultyController::class, 'edit'])->name('admin.faculty.edit');
        Route::put('faculty/{faculty}', [AdminFacultyController::class, 'update'])->name('admin.faculty.update');
        Route::delete('faculty/{faculty}', [AdminFacultyController::class, 'destroy'])->name('admin.faculty.delete');
        
        // Student management routes
        Route::get('students', [AdminStudentController::class, 'index'])->name('admin.students');
        Route::get('students/{student}/edit', [AdminStudentController::class, 'edit'])->name('admin.students.edit');
        Route::put('students/{student}', [AdminStudentController::class, 'update'])->name('admin.students.update');
        Route::delete('students/{student}', [AdminStudentController::class, 'destroy'])->name('admin.students.delete');
    });
});

// SuperAdmin Routes
Route::prefix('superadmin')->group(function () {
    // Auth routes (dedicated super admin auth)
    Route::get('login', [SuperAdminAuthController::class, 'showLoginForm'])->name('superadmin.login');
    Route::post('login', [SuperAdminAuthController::class, 'login']);
    Route::post('logout', [SuperAdminAuthController::class, 'logout'])->name('superadmin.logout');

    // Protected SuperAdmin routes
    Route::middleware(['auth:admin', \App\Http\Middleware\SuperAdminAuth::class])->group(function () {
        Route::get('dashboard', [SuperAdminDashboardController::class, 'index'])->name('superadmin.dashboard');

        // Admin management routes
        Route::resource('admins', SuperAdminController::class, [
            'as' => 'superadmin'
        ]);

        // Department Admin management routes
        Route::get('department-admins/create', [SuperAdminController::class, 'createDepartmentAdmin'])->name('superadmin.department-admins.create');
        Route::post('department-admins', [SuperAdminController::class, 'storeDepartmentAdmin'])->name('superadmin.department-admins.store');
        Route::get('department-admins', [SuperAdminController::class, 'departmentAdmins'])->name('superadmin.department-admins.index');

        // Office Admin management routes
        Route::resource('office-admins', OfficeAdminController::class, [
            'as' => 'superadmin'
        ]);

        // Content management routes (inherited from admin)
        Route::resource('announcements', AnnouncementController::class, [
            'as' => 'superadmin'
        ]);
        Route::resource('events', EventController::class, [
            'as' => 'superadmin'
        ]);
        Route::resource('news', NewsController::class, [
            'as' => 'superadmin'
        ]);

        // Faculty management routes
        Route::get('faculty', [AdminFacultyController::class, 'index'])->name('superadmin.faculty.index');
        Route::get('faculty/create', [AdminFacultyController::class, 'create'])->name('superadmin.faculty.create');
        Route::post('faculty', [AdminFacultyController::class, 'store'])->name('superadmin.faculty.store');
        Route::get('faculty/{faculty}', [AdminFacultyController::class, 'show'])->name('superadmin.faculty.show');
        Route::get('faculty/{faculty}/edit', [AdminFacultyController::class, 'edit'])->name('superadmin.faculty.edit');
        Route::put('faculty/{faculty}', [AdminFacultyController::class, 'update'])->name('superadmin.faculty.update');
        Route::delete('faculty/{faculty}', [AdminFacultyController::class, 'destroy'])->name('superadmin.faculty.destroy');

        // Student management routes
        Route::get('students', [AdminStudentController::class, 'index'])->name('superadmin.students.index');
        Route::get('students/create', [AdminStudentController::class, 'create'])->name('superadmin.students.create');
        Route::post('students', [AdminStudentController::class, 'store'])->name('superadmin.students.store');
        Route::get('students/{student}', [AdminStudentController::class, 'show'])->name('superadmin.students.show');
        Route::get('students/{student}/edit', [AdminStudentController::class, 'edit'])->name('superadmin.students.edit');
        Route::put('students/{student}', [AdminStudentController::class, 'update'])->name('superadmin.students.update');
        Route::delete('students/{student}', [AdminStudentController::class, 'destroy'])->name('superadmin.students.destroy');
    });
});

// Department Admin Routes
Route::prefix('department-admin')->group(function () {
    // Auth routes (dedicated department admin auth)
    Route::get('login', [DepartmentAdminAuthController::class, 'showLoginForm'])->name('department-admin.login');
    Route::post('login', [DepartmentAdminAuthController::class, 'login']);
    Route::post('logout', [DepartmentAdminAuthController::class, 'logout'])->name('department-admin.logout');

    // Protected Department Admin routes
    Route::middleware(['auth:admin', \App\Http\Middleware\DepartmentAdminAuth::class])->group(function () {
        Route::get('dashboard', [DepartmentAdminDashboardController::class, 'index'])->name('department-admin.dashboard');

        // Content management routes (limited to department admin's content)
        Route::resource('announcements', AnnouncementController::class, [
            'as' => 'department-admin'
        ]);
        Route::resource('events', EventController::class, [
            'as' => 'department-admin'
        ]);
        Route::resource('news', NewsController::class, [
            'as' => 'department-admin'
        ]);
    });
});

// Office Admin Routes
Route::prefix('office-admin')->name('office-admin.')->group(function () {
    Route::get('login', [OfficeAdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [OfficeAdminAuthController::class, 'login']);

    // Protected Office Admin routes
    Route::middleware(['auth:admin', \App\Http\Middleware\OfficeAdminAuth::class])->group(function () {
        Route::get('dashboard', [OfficeAdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('logout', [OfficeAdminAuthController::class, 'logout'])->name('logout');

        // Content management routes (limited to office admin's content)
        Route::resource('announcements', AnnouncementController::class);
        Route::resource('events', EventController::class);
        Route::resource('news', NewsController::class);
    });
});

// User Routes
Route::prefix('user')->group(function () {
    // Auth routes
    Route::get('login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('login', [UserAuthController::class, 'login']);
    Route::get('register', [UserAuthController::class, 'showRegisterForm'])->name('user.register');
    Route::post('register', [UserAuthController::class, 'register']);
    
    // Protected routes
    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
        Route::post('logout', [UserAuthController::class, 'logout'])->name('user.logout');

        // Notification routes
        Route::get('notifications', [NotificationController::class, 'index'])->name('user.notifications.index');
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('user.notifications.read');
        Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('user.notifications.mark-all-read');
        Route::get('notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('user.notifications.unread-count');
    });
    // Test route for DeepSeek API
Route::get('/test-deepseek', function () {
    // Check if API key exists in environment
    $apiKey = env('DEEPSEEK_API_KEY');
    
    // Debug information
    $debugInfo = [
        'api_key_exists' => !empty($apiKey),
        'api_key_length' => $apiKey ? strlen($apiKey) : 0,
        'api_key_prefix' => $apiKey ? substr($apiKey, 0, 10) . '...' : 'Not found',
        'env_file_exists' => file_exists(base_path('.env')),
        'config_cached' => file_exists(base_path('bootstrap/cache/config.php'))
    ];
    if (!$apiKey) {
        return response()->json([
            'error' => 'API key not configured',
            'debug' => $debugInfo,
            'instructions' => [
                '1. Make sure DEEPSEEK_API_KEY is in your .env file',
                '2. Run: php artisan config:clear',
                '3. Run: php artisan cache:clear',
                '4. Restart your server'
            ]
        ]);
         }
    
    try {
        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.deepseek.com/v1/chat/completions', [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'user', 'content' => 'Hello, can you respond with "API connection successful"?']
            ],
            'max_tokens' => 50,
            'temperature' => 0.7
        ]);
        
        return response()->json([
            'status' => $response->status(),
            'success' => $response->successful(),
            'debug' => $debugInfo,
            'response' => $response->json(),
            'raw_response' => $response->body()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'debug' => $debugInfo,
            'trace' => $e->getTraceAsString()
        ]);
    }
})->name('test.deepseek');
// Chatbot API route (accessible from welcome page and dashboard)
Route::post('/api/chatbot', [ChatbotController::class, 'chat'])->name('api.chatbot');
Route::put('/user/update-settings', [UserAuthController::class, 'updateSettings'])->name('user.update-settings');

});

// Test route for department visibility
Route::get('/test-department-counts', function () {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }

    $userDepartment = $user->department;

    $totalAnnouncements = App\Models\Announcement::where('is_published', true)
        ->visibleToDepartment($userDepartment)
        ->count();
    $totalEvents = App\Models\Event::where('is_published', true)
        ->visibleToDepartment($userDepartment)
        ->count();
    $totalNews = App\Models\News::where('is_published', true)
        ->visibleToDepartment($userDepartment)
        ->count();

    $allAnnouncements = App\Models\Announcement::where('is_published', true)->count();
    $allEvents = App\Models\Event::where('is_published', true)->count();
    $allNews = App\Models\News::where('is_published', true)->count();

    return response()->json([
        'user_department' => $userDepartment,
        'visible_to_user' => [
            'announcements' => $totalAnnouncements,
            'events' => $totalEvents,
            'news' => $totalNews
        ],
        'total_published' => [
            'announcements' => $allAnnouncements,
            'events' => $allEvents,
            'news' => $allNews
        ]
    ]);
})->middleware('auth');

// Test route for all departments visibility
Route::get('/test-all-departments', function () {
    $departments = ['BSIT', 'BSBA', 'BEED', 'BSHM', 'BSED'];
    $results = [];

    foreach ($departments as $dept) {
        $results[$dept] = [
            'announcements' => App\Models\Announcement::where('is_published', true)
                ->visibleToDepartment($dept)
                ->count(),
            'events' => App\Models\Event::where('is_published', true)
                ->visibleToDepartment($dept)
                ->count(),
            'news' => App\Models\News::where('is_published', true)
                ->visibleToDepartment($dept)
                ->count(),
        ];
    }

    $totalCounts = [
        'announcements' => App\Models\Announcement::where('is_published', true)->count(),
        'events' => App\Models\Event::where('is_published', true)->count(),
        'news' => App\Models\News::where('is_published', true)->count(),
    ];

    return response()->json([
        'department_visibility' => $results,
        'total_published' => $totalCounts,
        'admins' => App\Models\Admin::where('role', 'department_admin')->get(['username', 'department'])
    ]);
});

// Test route for student profiles
Route::get('/test-student-profiles', function () {
    $students = App\Models\User::where('role', 'student')
        ->whereNotNull('department')
        ->get(['first_name', 'surname', 'department', 'year_level', 'ms365_account']);

    return response()->json([
        'students' => $students,
        'total_students' => $students->count(),
        'departments' => $students->groupBy('department')->map(function($group) {
            return $group->count();
        })
    ]);
});