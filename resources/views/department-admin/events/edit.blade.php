@extends('layouts.app')

@section('title', 'Edit Event - Department Admin')

@push('styles')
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
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #10b981, #059669);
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
        background: rgba(16, 185, 129, 0.1);
        padding: 0.5rem;
        border-radius: 8px;
    }

    .header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.875rem;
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
        position: relative;
    }

    .form-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .event-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 2rem;
        border-bottom: 1px solid var(--border-color);
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.02), rgba(5, 150, 105, 0.02));
    }

    .info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .info-content h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.75rem 0;
    }

    .info-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .info-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-meta i {
        color: #10b981;
    }

    .separator {
        color: var(--border-color);
        font-weight: bold;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.published {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-badge.draft {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.2);
    }

    .department-badge {
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .form-header {
        padding: 2rem 2rem 1rem 2rem;
        border-bottom: 1px solid var(--border-color);
        background: rgba(248, 250, 252, 0.5);
    }

    .form-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-header h2 i {
        color: #10b981;
    }

    .form-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .event-form {
        padding: 2rem;
    }

    .form-section {
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .section-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(16, 185, 129, 0.1);
        position: relative;
    }

    .section-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 1px;
    }

    .section-header h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-header h3 i {
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        padding: 0.5rem;
        border-radius: 8px;
        font-size: 1rem;
    }

    .section-header p {
        margin: 0;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: color 0.2s ease;
    }

    .form-label i {
        color: #10b981;
        width: 16px;
        font-size: 0.875rem;
    }

    .form-input,
    .form-textarea,
    .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
        color: var(--text-primary);
    }

    .form-input:focus,
    .form-textarea:focus,
    .form-select:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        transform: translateY(-1px);
    }

    .form-input:hover,
    .form-textarea:hover,
    .form-select:hover {
        border-color: #10b981;
    }

    .form-textarea {
        resize: vertical;
        min-height: 120px;
        font-family: inherit;
    }

    .form-help {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-style: italic;
    }

    .error-message {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
        color: #ef4444;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .form-input.error,
    .form-textarea.error,
    .form-select.error {
        border-color: #ef4444;
        background: rgba(239, 68, 68, 0.02);
    }

    .form-input.error:focus,
    .form-textarea.error:focus,
    .form-select.error:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    /* File Upload Styling */
    .file-upload-area {
        border: 2px dashed var(--border-color);
        border-radius: var(--radius-lg);
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
        background: rgba(248, 250, 252, 0.5);
        position: relative;
        overflow: hidden;
    }

    .file-upload-area:hover {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.02);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
    }

    .file-upload-area.dragover {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.05);
        transform: scale(1.02);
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

    .upload-content {
        pointer-events: none;
    }

    .upload-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: transform 0.3s ease;
    }

    .file-upload-area:hover .upload-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .upload-text {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .upload-title {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 1rem;
    }

    .upload-subtitle {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .upload-formats {
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-style: italic;
    }

    /* Current File Display */
    .current-file {
        margin-bottom: 1.5rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        overflow: hidden;
        background: white;
        box-shadow: var(--shadow-sm);
    }

    .current-file-header {
        padding: 1rem 1.5rem;
        background: rgba(248, 250, 252, 0.8);
        border-bottom: 1px solid var(--border-color);
    }

    .file-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .file-type-badge.image {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .file-type-badge.video {
        background: rgba(168, 85, 247, 0.1);
        color: #a855f7;
        border: 1px solid rgba(168, 85, 247, 0.2);
    }

    .file-type-badge.csv {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .current-file-content {
        padding: 1.5rem;
    }

    .image-preview {
        position: relative;
        border-radius: var(--radius-md);
        overflow: hidden;
        background: rgba(248, 250, 252, 0.5);
    }

    .current-image-display {
        width: 100%;
        max-height: 300px;
        object-fit: cover;
        border-radius: var(--radius-md);
        transition: transform 0.3s ease;
    }

    .current-image-display:hover {
        transform: scale(1.02);
    }

    .image-actions,
    .file-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-color);
    }

    .video-display {
        border-radius: var(--radius-md);
        overflow: hidden;
        background: #000;
    }

    .video-display video {
        width: 100%;
        max-height: 300px;
        border-radius: var(--radius-md);
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: rgba(248, 250, 252, 0.5);
        border-radius: var(--radius-md);
    }

    .file-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .file-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.875rem;
    }

    .file-size {
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    /* Toggle Switch Styling */
    .toggle-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        user-select: none;
        transition: all 0.2s ease;
    }

    .toggle-label:hover {
        transform: translateX(2px);
    }

    .toggle-input {
        position: relative;
        width: 44px;
        height: 24px;
        appearance: none;
        background: #e5e7eb;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        outline: none;
    }

    .toggle-input:checked {
        background: #10b981;
    }

    .toggle-input::before {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .toggle-input:checked::before {
        transform: translateX(20px);
    }

    .toggle-text {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .toggle-text strong {
        color: var(--text-primary);
        font-size: 0.875rem;
    }

    .toggle-text small {
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    /* Button Styling */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .btn-secondary {
        background: #6b7280;
        color: white;
        box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
    }

    .btn-secondary:hover {
        background: #4b5563;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);
    }

    .btn-info {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-outline {
        background: white;
        color: var(--text-primary);
        border: 2px solid var(--border-color);
        box-shadow: var(--shadow-sm);
    }

    .btn-outline:hover {
        border-color: #10b981;
        color: #10b981;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.1);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem;
        background: rgba(248, 250, 252, 0.5);
        border-top: 1px solid var(--border-color);
        margin-top: 2rem;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
    }

    .form-info {
        color: var(--text-secondary);
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-info i {
        color: #10b981;
    }

    /* Alert Styling */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        margin-bottom: 2rem;
        border-left: 4px solid;
        box-shadow: var(--shadow-sm);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.05);
        border-left-color: #ef4444;
        color: #dc2626;
    }

    .alert-success {
        background: rgba(34, 197, 94, 0.05);
        border-left-color: #22c55e;
        color: #16a34a;
    }

    .alert-icon {
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .alert-content {
        flex: 1;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .alert-content ul {
        margin: 0;
        padding-left: 1.5rem;
    }

    .alert-content li {
        margin-bottom: 0.25rem;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .header {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }

        .header-actions {
            width: 100%;
            justify-content: center;
        }

        .event-info {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .form-actions {
            flex-direction: column;
            gap: 1.5rem;
            align-items: stretch;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .btn {
            justify-content: center;
            width: 100%;
        }

        .event-form {
            padding: 1.5rem;
        }

        .form-header {
            padding: 1.5rem 1.5rem 1rem 1.5rem;
        }

        .info-meta {
            justify-content: center;
        }

        .file-upload-area {
            padding: 1.5rem 1rem;
        }

        .upload-icon {
            width: 50px;
            height: 50px;
        }

        .upload-icon i {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 640px) {
        .header {
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .header h1 {
            font-size: 1.5rem;
        }

        .event-form {
            padding: 1rem;
        }

        .form-header {
            padding: 1rem;
        }

        .section-header h3 {
            font-size: 1.1rem;
        }

        .form-input,
        .form-textarea,
        .form-select {
            padding: 0.75rem;
            font-size: 0.875rem;
        }

        .toggle-label {
            padding: 0.75rem;
        }

        .btn {
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
        }

        .file-upload-area {
            padding: 1rem;
        }

        .upload-icon {
            width: 40px;
            height: 40px;
        }

        .upload-icon i {
            font-size: 1rem;
        }

        .upload-title {
            font-size: 0.875rem;
        }

        .upload-subtitle {
            font-size: 0.75rem;
        }
    }

    /* Loading and Animation Effects */
    .form-section {
        animation: fadeInUp 0.6s ease-out;
    }

    .form-section:nth-child(1) { animation-delay: 0.1s; }
    .form-section:nth-child(2) { animation-delay: 0.2s; }
    .form-section:nth-child(3) { animation-delay: 0.3s; }
    .form-section:nth-child(4) { animation-delay: 0.4s; }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-input:focus + .form-label,
    .form-textarea:focus + .form-label,
    .form-select:focus + .form-label {
        color: #10b981;
    }

    /* Progress indicator */
    .form-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(135deg, #10b981, #059669);
        transition: width 0.3s ease;
        z-index: 9999;
    }

    /* Floating action button for mobile */
    .floating-save {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 1000;
        display: none;
    }

    .floating-save:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(16, 185, 129, 0.5);
    }

    @media (max-width: 768px) {
        .floating-save {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>
@endpush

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
        <div class="header">
            <div>
                <h1><i class="fas fa-edit"></i> Edit Event</h1>
                <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">Update event information for {{ auth('admin')->user()->department }} Department</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('department-admin.events.show', $event) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> View
                </a>
                <a href="{{ route('department-admin.events.index') }}" class="btn btn-secondary">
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
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                <div class="alert-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="alert-content">
                    <strong>Success!</strong> {{ session('success') }}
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
                        <span><i class="fas fa-clock"></i> Created {{ $event->created_at ? $event->created_at->format('M d, Y') : 'Unknown' }}</span>
                        <span class="separator">•</span>
                        <span class="status-badge {{ $event->is_published ? 'published' : 'draft' }}">
                            <i class="fas fa-{{ $event->is_published ? 'check' : 'eye-slash' }}"></i>
                            {{ $event->is_published ? 'Published' : 'Draft' }}
                        </span>
                        <span class="separator">•</span>
                        <span><i class="fas fa-user"></i> {{ $event->admin->username }}</span>
                        @if($event->admin->department)
                        <span class="separator">•</span>
                        <span class="department-badge"><i class="fas fa-building"></i> {{ $event->admin->department }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-header">
                <h2><i class="fas fa-edit"></i> Update Event Details</h2>
                <p>Modify the information below to update your event</p>
            </div>

            <form method="POST" action="{{ route('department-admin.events.update', $event) }}" enctype="multipart/form-data" class="event-form" id="eventForm">
                @csrf
                @method('PUT')

                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                        <p>Essential details about your event</p>
                    </div>

                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-heading"></i> Event Title *
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               class="form-input @error('title') error @enderror"
                               value="{{ old('title', $event->title) }}"
                               required
                               maxlength="255"
                               placeholder="Enter a compelling event title">
                        <small class="form-help">Choose a clear, descriptive title for your event</small>
                        @error('title')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i> Event Description *
                        </label>
                        <textarea id="description"
                                  name="description"
                                  class="form-textarea @error('description') error @enderror"
                                  required
                                  rows="6"
                                  maxlength="2000"
                                  placeholder="Provide a detailed description of your event, including what attendees can expect, agenda, and any special instructions">{{ old('description', $event->description) }}</textarea>
                        <small class="form-help">Provide comprehensive details about your event</small>
                        @error('description')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date" class="form-label">
                                <i class="fas fa-calendar"></i> Event Date *
                            </label>
                            <input type="date"
                                   id="event_date"
                                   name="event_date"
                                   class="form-input @error('event_date') error @enderror"
                                   value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d') : '') }}"
                                   required
                                   min="{{ date('Y-m-d') }}">
                            <small class="form-help">Select the date when your event will take place</small>
                            @error('event_date')
                                <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="event_time" class="form-label">
                                <i class="fas fa-clock"></i> Event Time
                            </label>
                            <input type="time"
                                   id="event_time"
                                   name="event_time"
                                   class="form-input @error('event_time') error @enderror"
                                   value="{{ old('event_time', $event->event_time ?? '') }}">
                            <small class="form-help">Optional: Specify the start time</small>
                            @error('event_time')
                                <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="location" class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Event Location
                        </label>
                        <input type="text"
                               id="location"
                               name="location"
                               class="form-input @error('location') error @enderror"
                               value="{{ old('location', $event->location) }}"
                               maxlength="255"
                               placeholder="Enter the venue or location details">
                        <small class="form-help">Specify where the event will take place</small>
                        @error('location')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fas fa-image"></i> Event Media</h3>
                        <p>Add visual content to make your event more engaging</p>
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-camera"></i> Event Image
                        </label>

                        @if($event->image)
                        <div class="current-file">
                            <div class="current-file-header">
                                <span class="file-type-badge image">
                                    <i class="fas fa-image"></i> Current Image
                                </span>
                            </div>
                            <div class="current-image">
                                <label class="form-label">Current Image</label>
                                <div class="image-preview">
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="Current image" class="current-image-display">
                                    <div class="image-actions">
                                        <label class="toggle-label">
                                            <input type="checkbox" name="remove_image" value="1" class="toggle-input">
                                            <span class="toggle-slider"></span>
                                            <span class="toggle-text">Remove current image</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="file-upload-area" data-upload-type="image">
                            <input type="file" id="image" name="image" accept="image/*" class="file-input">
                            <div class="upload-content">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="upload-text">
                                    <span class="upload-title">{{ $event->image ? 'Replace Image' : 'Upload Event Image' }}</span>
                                    <span class="upload-subtitle">Drag and drop or click to browse</span>
                                    <span class="upload-formats">Supports: JPEG, PNG, JPG, GIF, WEBP (Max: 5MB)</span>
                                </div>
                            </div>
                        </div>
                        @error('image')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Video Upload -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-video"></i> Event Video
                        </label>

                        @if($event->video)
                        <div class="current-file">
                            <div class="current-file-header">
                                <span class="file-type-badge video">
                                    <i class="fas fa-video"></i> Current Video
                                </span>
                            </div>
                            <div class="current-file-content">
                                <div class="video-display">
                                    <video controls style="max-width: 100%; height: 300px;">
                                        <source src="{{ asset('storage/' . $event->video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <div class="file-actions">
                                    <a href="{{ asset('storage/' . $event->video) }}" target="_blank" class="btn btn-outline">
                                        <i class="fas fa-external-link-alt"></i> View Full Size
                                    </a>
                                    <label class="toggle-label">
                                        <input type="checkbox" name="remove_video" value="1" class="toggle-input">
                                        <span class="toggle-slider"></span>
                                        <span class="toggle-text">Remove current video</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="file-upload-area" data-upload-type="video">
                            <input type="file" id="video" name="video" accept="video/*" class="file-input">
                            <div class="upload-content">
                                <div class="upload-icon">
                                    <i class="fas fa-film"></i>
                                </div>
                                <div class="upload-text">
                                    <span class="upload-title">{{ $event->video ? 'Replace Video' : 'Upload Event Video' }}</span>
                                    <span class="upload-subtitle">Drag and drop or click to browse</span>
                                    <span class="upload-formats">Supports: MP4, AVI, MOV, WMV, FLV, WEBM (Max: 50MB)</span>
                                </div>
                            </div>
                        </div>
                        @error('video')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CSV Upload -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-file-csv"></i> CSV File
                        </label>

                        @if($event->csv_file)
                        <div class="current-file">
                            <div class="current-file-header">
                                <span class="file-type-badge csv">
                                    <i class="fas fa-file-csv"></i> Current CSV File
                                </span>
                            </div>
                            <div class="current-file-content">
                                <div class="file-info">
                                    <div class="file-details">
                                        <span class="file-name">{{ basename($event->csv_file) }}</span>
                                        <span class="file-size">CSV File</span>
                                    </div>
                                </div>
                                <div class="file-actions">
                                    <a href="{{ asset('storage/' . $event->csv_file) }}" download class="btn btn-outline">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <label class="toggle-label">
                                        <input type="checkbox" name="remove_csv_file" value="1" class="toggle-input">
                                        <span class="toggle-slider"></span>
                                        <span class="toggle-text">Remove current CSV file</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="file-upload-area" data-upload-type="csv">
                            <input type="file" id="csv_file" name="csv_file" accept=".csv,.txt" class="file-input">
                            <div class="upload-content">
                                <div class="upload-icon">
                                    <i class="fas fa-file-csv"></i>
                                </div>
                                <div class="upload-text">
                                    <span class="upload-title">{{ $event->csv_file ? 'Replace CSV File' : 'Upload CSV File' }}</span>
                                    <span class="upload-subtitle">Drag and drop or click to browse</span>
                                    <span class="upload-formats">Supports: CSV, TXT (Max: 2MB)</span>
                                </div>
                            </div>
                        </div>
                        @error('csv_file')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-header">
                        <h3><i class="fas fa-cog"></i> Publishing Options</h3>
                        <p>Control the visibility of your event</p>
                    </div>

                    <div class="form-group">
                        <label class="toggle-label">
                            <input type="checkbox" name="is_published" value="1" class="toggle-input" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                            <span class="toggle-text">
                                <strong>Publish Event</strong>
                                <small>Make this event visible to students and faculty</small>
                            </span>
                        </label>
                        @error('is_published')
                            <span class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Event
                        </button>
                        <a href="{{ route('department-admin.events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                    <div class="form-info">
                        <small><i class="fas fa-info-circle"></i> All fields marked with * are required</small>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Progress bar
    const progressBar = document.createElement('div');
    progressBar.className = 'form-progress';
    document.body.appendChild(progressBar);

    // Floating save button
    const floatingSave = document.createElement('button');
    floatingSave.className = 'floating-save';
    floatingSave.innerHTML = '<i class="fas fa-save"></i>';
    floatingSave.title = 'Save Event';
    floatingSave.onclick = () => document.getElementById('eventForm').submit();
    document.body.appendChild(floatingSave);

    // Form progress tracking
    function updateProgress() {
        const form = document.getElementById('eventForm');
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        let filled = 0;

        inputs.forEach(input => {
            if (input.value.trim() !== '') filled++;
        });

        const progress = (filled / inputs.length) * 100;
        progressBar.style.width = progress + '%';
    }

    // File upload enhancements
    function setupFileUpload() {
        const uploadAreas = document.querySelectorAll('.file-upload-area');

        uploadAreas.forEach(area => {
            const input = area.querySelector('.file-input');
            const uploadText = area.querySelector('.upload-title');
            const originalText = uploadText.textContent;

            // Drag and drop
            area.addEventListener('dragover', (e) => {
                e.preventDefault();
                area.classList.add('dragover');
            });

            area.addEventListener('dragleave', () => {
                area.classList.remove('dragover');
            });

            area.addEventListener('drop', (e) => {
                e.preventDefault();
                area.classList.remove('dragover');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    handleFileSelect(input, uploadText, originalText);
                }
            });

            // File input change
            input.addEventListener('change', () => {
                handleFileSelect(input, uploadText, originalText);
            });
        });
    }

    function handleFileSelect(input, uploadText, originalText) {
        if (input.files.length > 0) {
            const file = input.files[0];
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);

            uploadText.innerHTML = `
                <strong>${fileName}</strong><br>
                <small>${fileSize} MB selected</small>
            `;

            // Add success styling
            input.closest('.file-upload-area').style.borderColor = '#10b981';
            input.closest('.file-upload-area').style.background = 'rgba(16, 185, 129, 0.05)';
        } else {
            uploadText.textContent = originalText;
            input.closest('.file-upload-area').style.borderColor = '';
            input.closest('.file-upload-area').style.background = '';
        }
        updateProgress();
    }

    // Form validation with enhanced UX
    function setupFormValidation() {
        const form = document.getElementById('eventForm');
        const inputs = form.querySelectorAll('input, textarea, select');

        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('blur', () => {
                validateField(input);
                updateProgress();
            });

            input.addEventListener('input', () => {
                if (input.classList.contains('error')) {
                    validateField(input);
                }
                updateProgress();
            });
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            let isValid = true;

            inputs.forEach(input => {
                if (!validateField(input)) {
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();

                // Scroll to first error
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                // Show error notification
                showNotification('Please fix the errors before submitting.', 'error');
                return false;
            }

            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
            submitBtn.disabled = true;

            // Re-enable after 5 seconds (fallback)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });
    }

    function validateField(input) {
        const value = input.value.trim();
        let isValid = true;

        // Remove existing error
        input.classList.remove('error');
        const existingError = input.parentNode.querySelector('.error-message');
        if (existingError && !existingError.innerHTML.includes('fas fa-exclamation-circle')) {
            existingError.remove();
        }

        // Required field validation
        if (input.hasAttribute('required') && value === '') {
            showFieldError(input, 'This field is required.');
            isValid = false;
        }

        // Email validation
        if (input.type === 'email' && value && !isValidEmail(value)) {
            showFieldError(input, 'Please enter a valid email address.');
            isValid = false;
        }

        // Date validation
        if (input.type === 'date' && value) {
            const selectedDate = new Date(value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (selectedDate < today) {
                showFieldError(input, 'Event date must be today or in the future.');
                isValid = false;
            }
        }

        // File size validation
        if (input.type === 'file' && input.files.length > 0) {
            const file = input.files[0];
            const maxSize = input.accept.includes('image') ? 5 * 1024 * 1024 :
                           input.accept.includes('video') ? 50 * 1024 * 1024 :
                           2 * 1024 * 1024;

            if (file.size > maxSize) {
                const maxSizeMB = maxSize / 1024 / 1024;
                showFieldError(input, `File size must be less than ${maxSizeMB}MB.`);
                isValid = false;
            }
        }

        return isValid;
    }

    function showFieldError(input, message) {
        input.classList.add('error');

        const errorElement = document.createElement('span');
        errorElement.className = 'error-message';
        errorElement.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;

        input.parentNode.appendChild(errorElement);
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : 'success'}`;
        notification.style.position = 'fixed';
        notification.style.top = '2rem';
        notification.style.right = '2rem';
        notification.style.zIndex = '9999';
        notification.style.maxWidth = '400px';
        notification.style.animation = 'slideInRight 0.3s ease';

        notification.innerHTML = `
            <div class="alert-icon">
                <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'check-circle'}"></i>
            </div>
            <div class="alert-content">
                <strong>${message}</strong>
            </div>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Character counting for textareas
    function setupCharacterCounting() {
        const textareas = document.querySelectorAll('textarea[maxlength]');

        textareas.forEach(textarea => {
            const maxLength = textarea.getAttribute('maxlength');
            const counter = document.createElement('div');
            counter.className = 'char-counter';
            counter.style.textAlign = 'right';
            counter.style.fontSize = '0.75rem';
            counter.style.color = 'var(--text-secondary)';
            counter.style.marginTop = '0.5rem';

            function updateCounter() {
                const remaining = maxLength - textarea.value.length;
                counter.textContent = `${textarea.value.length}/${maxLength}`;
                counter.style.color = remaining < 50 ? '#ef4444' : 'var(--text-secondary)';
            }

            textarea.addEventListener('input', updateCounter);
            textarea.parentNode.appendChild(counter);
            updateCounter();
        });
    }

    // Smooth scrolling for form sections
    function setupSmoothScrolling() {
        const sections = document.querySelectorAll('.section-header');

        sections.forEach(section => {
            section.style.cursor = 'pointer';
            section.addEventListener('click', () => {
                section.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });
    }

    // Auto-save functionality (optional)
    function setupAutoSave() {
        const form = document.getElementById('eventForm');
        const inputs = form.querySelectorAll('input, textarea, select');
        let autoSaveTimeout;

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(() => {
                    // Save form data to localStorage
                    const formData = new FormData(form);
                    const data = {};
                    for (let [key, value] of formData.entries()) {
                        if (input.type !== 'file') {
                            data[key] = value;
                        }
                    }
                    localStorage.setItem('event_edit_draft', JSON.stringify(data));

                    // Show auto-save indicator
                    showNotification('Draft saved automatically', 'success');
                }, 2000);
            });
        });
    }

    // Initialize all functionality
    updateProgress();
    setupFileUpload();
    setupFormValidation();
    setupCharacterCounting();
    setupSmoothScrolling();
    setupAutoSave();

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
});
</script>
@endpush
