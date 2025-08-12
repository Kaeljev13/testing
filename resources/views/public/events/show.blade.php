@extends('layouts.public')

@section('title', $event->title . ' - MCC Portal')

@section('content')
<div class="public-content">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('user.dashboard') }}"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <article class="content-article">
            <header class="article-header">
                <div class="article-meta">
                    <span class="badge">Event</span>
                    <span class="date">
                        @if($event->event_date)
                            {{ $event->event_date->format('F d, Y g:i A') }}
                        @else
                            Date TBD
                        @endif
                    </span>
                </div>
                <h1 class="article-title">{{ $event->title }}</h1>
                <div class="event-details">
                    @if($event->location)
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $event->location }}</span>
                        </div>
                    @endif
                    <div class="detail-item">
                        <i class="fas fa-user"></i>
                        <span>Organized by {{ $event->admin->username }}</span>
                    </div>
                </div>
            </header>

            <div class="article-media">
                @if($event->image)
                    <div class="media-item">
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="article-image">
                    </div>
                @endif

                @if($event->video)
                    <div class="media-item">
                        <h4><i class="fas fa-video"></i> Event Video</h4>
                        <video controls class="article-video" preload="metadata">
                            <source src="{{ asset('storage/' . $event->video) }}" type="video/mp4">
                            <source src="{{ asset('storage/' . $event->video) }}" type="video/webm">
                            <source src="{{ asset('storage/' . $event->video) }}" type="video/ogg">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                @endif

                @if($event->csv_file)
                    <div class="media-item">
                        <h4><i class="fas fa-file-csv"></i> Event Resources</h4>
                        <div class="file-download">
                            <div class="file-info">
                                <i class="fas fa-file-csv"></i>
                                <div>
                                    <p class="file-name">{{ basename($event->csv_file) }}</p>
                                    <a href="{{ asset('storage/' . $event->csv_file) }}" download class="btn btn-download">
                                        <i class="fas fa-download"></i> Download File
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="article-content">
                <h3>Event Description</h3>
                {!! nl2br(e($event->description)) !!}
            </div>
        </article>
    </div>
</div>
@endsection

@section('styles')
<style>
.public-content {
    min-height: 100vh;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    padding: 2rem 0;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 1rem;
}

.breadcrumb {
    margin-bottom: 2rem;
}

.breadcrumb a {
    color: white;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    transition: background-color 0.2s ease;
}

.breadcrumb a:hover {
    background: rgba(255, 255, 255, 0.2);
}

.content-article {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.article-header {
    padding: 2rem;
    border-bottom: 1px solid #e5e7eb;
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.badge {
    background: #f59e0b;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 500;
}

.date {
    color: #6b7280;
    font-size: 0.875rem;
}

.article-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1rem;
    line-height: 1.3;
}

.event-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    font-size: 0.875rem;
}

.detail-item i {
    color: #f59e0b;
}

.article-media {
    padding: 0 2rem;
}

.media-item {
    margin-bottom: 2rem;
}

.media-item h4 {
    color: #1f2937;
    font-size: 1.1rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.article-image {
    width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.article-video {
    width: 100%;
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    background: #000;
}

.article-video:focus {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}

.file-download {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 1.5rem;
}

.file-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.file-info > i {
    font-size: 2.5rem;
    color: #10b981;
}

.file-name {
    font-weight: 500;
    color: #1f2937;
    margin-bottom: 0.5rem;
}

.btn-download {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: #10b981;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: background-color 0.2s ease;
}

.btn-download:hover {
    background: #059669;
}

.article-content {
    padding: 2rem;
}

.article-content h3 {
    color: #1f2937;
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #374151;
}

@media (max-width: 768px) {
    .article-title {
        font-size: 1.5rem;
    }
    
    .article-header,
    .article-media,
    .article-content {
        padding: 1.5rem;
    }
    
    .file-info {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .event-details {
        gap: 0.75rem;
    }
}
</style>
@endsection
