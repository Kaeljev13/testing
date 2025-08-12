
@extends('layouts.public')

@section('title', $announcement->title . ' - MCC Portal')

@section('content')
<div class="public-content">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('user.dashboard') }}"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <article class="content-article">
            <header class="article-header">
                <div class="article-meta">
                    <span class="badge">Announcement</span>
                    <span class="date">{{ $announcement->created_at->format('F d, Y g:i A') }}</span>
                </div>
                <h1 class="article-title">{{ $announcement->title }}</h1>
                <div class="article-author">
                    <i class="fas fa-user"></i>
                    Published by {{ $announcement->admin->username }}
                </div>
            </header>

            <div class="article-media">
                @if($announcement->image_path)
                    <div class="media-item">
                        @php
                            $imagePath = asset('storage/' . $announcement->image_path);
                            $imageExists = file_exists(public_path('storage/' . $announcement->image_path));
                        @endphp

                        @if($imageExists)
                            <img src="{{ $imagePath }}"
                                 alt="{{ $announcement->title }}"
                                 class="article-image"
                                 onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'image-error\'><i class=\'fas fa-exclamation-triangle\'></i><p>Image could not be loaded<br><small>Path: {{ $announcement->image_path }}</small></p></div>';">
                        @else
                            <div class="image-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p>Image file not found</p>
                                <small>Path: {{ $announcement->image_path }}</small>
                                <small>Full path: {{ $imagePath }}</small>
                            </div>
                        @endif
                    </div>
                @endif

                @if($announcement->video_path)
                    <div class="media-item">
                        <h4><i class="fas fa-video"></i> Video</h4>
                        @php
                            $videoPath = asset('storage/' . $announcement->video_path);
                            $videoExists = file_exists(public_path('storage/' . $announcement->video_path));
                            $extension = pathinfo($announcement->video_path, PATHINFO_EXTENSION);
                            $mimeType = match(strtolower($extension)) {
                                'mp4' => 'video/mp4',
                                'webm' => 'video/webm',
                                'avi' => 'video/x-msvideo',
                                'mov' => 'video/quicktime',
                                'wmv' => 'video/x-ms-wmv',
                                'flv' => 'video/x-flv',
                                default => 'video/mp4'
                            };
                        @endphp

                        <div class="video-container">
                            <video controls class="article-video" preload="metadata" playsinline>
                                <source src="{{ $videoPath }}" type="{{ $mimeType }}">
                                <!-- Always add MP4 fallback -->
                                <source src="{{ $videoPath }}" type="video/mp4">
                                <p>Your browser does not support the video tag. <a href="{{ $videoPath }}" target="_blank" download>Download the video</a> to watch it.</p>
                            </video>

                            <!-- Debug info (remove in production) -->
                            <div style="font-size: 0.75rem; color: #666; margin-top: 0.5rem;">
                                <strong>Debug:</strong> {{ $announcement->video_path }} ({{ $mimeType }})
                            </div>
                        </div>

                        @if(!$videoExists)
                        <div style="margin-top: 1rem;">
                            <div class="video-error">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p>Video file not found on server</p>
                                <small>Path: {{ $announcement->video_path }}</small>
                                <small>Full path: {{ $videoPath }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                @endif

                @if($announcement->csv_path)
                    <div class="media-item">
                        <h4><i class="fas fa-file-csv"></i> Downloadable File</h4>
                        <div class="file-download">
                            <div class="file-info">
                                <i class="fas fa-file-csv"></i>
                                <div>
                                    <p class="file-name">{{ basename($announcement->csv_path) }}</p>
                                    <a href="{{ asset('storage/' . $announcement->csv_path) }}" download class="btn btn-download">
                                        <i class="fas fa-download"></i> Download File
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="article-content">
                {!! nl2br(e($announcement->content)) !!}
            </div>
        </article>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal">
    <span class="close">&times;</span>
    <img id="modalImage" src="" alt="">
</div>

<script>
// Image modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const images = document.querySelectorAll('.article-image');
    const closeBtn = document.querySelector('.image-modal .close');

    // Add click event to all images
    images.forEach(img => {
        img.addEventListener('click', function() {
            modal.style.display = 'block';
            modalImg.src = this.src;
            modalImg.alt = this.alt;
        });
    });

    // Close modal when clicking the close button
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    // Close modal when clicking outside the image
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
        }
    });

    // Video error handling and fallback
    const videos = document.querySelectorAll('.article-video');
    videos.forEach(video => {
        video.addEventListener('error', function() {
            const container = this.parentElement;
            const errorMsg = document.createElement('div');
            errorMsg.className = 'video-error';
            errorMsg.innerHTML = `
                <div style="background: #fee2e2; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem; text-align: center; color: #991b1b;">
                    <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                    Unable to play this video format.
                    <a href="${this.querySelector('source').src}" target="_blank" style="color: #dc2626; text-decoration: underline;">
                        Click here to download and play with your media player
                    </a>
                </div>
            `;
            container.appendChild(errorMsg);
            this.style.display = 'none';
        });

        // Add loading indicator
        video.addEventListener('loadstart', function() {
            const container = this.parentElement;
            const loader = document.createElement('div');
            loader.className = 'video-loader';
            loader.innerHTML = `
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <div>Loading video...</div>
                </div>
            `;
            container.appendChild(loader);
        });

        video.addEventListener('canplay', function() {
            const loader = this.parentElement.querySelector('.video-loader');
            if (loader) {
                loader.remove();
            }
        });
    });
});
</script>
@endsection

@section('styles')
<style>
.public-content {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    background: #3b82f6;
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

.article-author {
    color: #6b7280;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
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
    max-height: 500px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    object-fit: contain;
    object-position: center;
    background: #f8fafc;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.article-image:hover {
    transform: scale(1.02);
}

.video-container {
    position: relative;
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.article-video {
    width: 100%;
    height: auto;
    min-height: 300px;
    max-height: 500px;
    display: block;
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

    .article-video {
        min-height: 200px;
    }

    .article-image {
        max-height: 300px;
    }
}

/* Image Modal Styles */
.image-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.9);
    cursor: pointer;
}

.image-modal img {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

.image-modal .close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.image-modal .close:hover {
    color: #bbb;
}

.image-error {
    background: #fee2e2;
    border: 1px solid #fecaca;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    color: #991b1b;
}

.image-error i {
    font-size: 2rem;
    margin-bottom: 1rem;
    display: block;
}

.image-error p {
    margin: 0;
    font-weight: 500;
}

.video-error {
    background: #fee2e2;
    border: 1px solid #fecaca;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    color: #991b1b;
}

.video-error i {
    font-size: 2rem;
    margin-bottom: 1rem;
    display: block;
}

.video-error p {
    margin: 0 0 1rem 0;
    font-weight: 500;
}

.video-error small {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.75rem;
    opacity: 0.8;
}
</style>
@endsection


