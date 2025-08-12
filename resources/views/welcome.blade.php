<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MCC-NAC Portal System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="welcome-page">
    <!-- Header Navigation -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo-section">
                <div class="logo-circle">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span class="logo-text">MCC-NAC</span>
            </div>
            
            <nav class="main-nav">
                <a href="#" class="nav-link"></a>
                <a href="#" class="nav-link">   </a>
                <a href="{{ route('unified.login') }}" class="nav-link">Login</a>
                <a href="{{ route('user.register') }}" class="nav-link signup-btn">Signup</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <img src="images/mccfront.jpg" alt="Madridejos Community College" class="hero-image">
            <div class="hero-overlay"></div>
        </div>
        
        <div class="hero-content">
            <div class="hero-text">
                <h1>Welcome to MCC-NAC Portal</h1>
                <p>Madridejos Community College News Aggregator with Chatbot</p>
                <p class="hero-subtitle">Access your academic resources and stay connected with campus life</p>
            </div>
        </div>
    </section>

    <!-- Learning Begins Section -->
    <section class="learning-section">
        <div class="container">
            <div class="learning-content">
                <div class="learning-text-left slide-in-left">
                    <h2>Learning Begins With Us</h2>
                    <p>We, at Madridejos Community College offer supportive and inspirational environments for young enquiring minds to learn and grow with us. Our passion for learning means we achieve more than outstanding results. We strive to build confident and creative thinkers and aim at delivering an education that is truly relevant to their future.</p>
                </div>
                <div class="learning-text-right slide-in-right">
                    <p>We are an early learning academy focused on social-emotional development and early literacy and numeracy. Our students walk out with the character and confidence to make their mark in the world, equipped with the knowledge and real-world skills that take them way ahead in the industry they may serve.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Curriculum Overview Section -->
    <section class="curriculum-section">
        <div class="container">
            <div class="curriculum-header">
                <div class="curriculum-title slide-in-left">
                    <h2>Curriculum Overview</h2>
                </div>
                <div class="curriculum-description slide-in-right">
                    <p>The Madridejos Community College aims at offering all our students a broad and balanced curriculum that provides rewarding and stimulating activities to prepare them for the best social and cultural life.</p>
                </div>
            </div>
            
            <div class="programs-grid">
                <div class="program-card fade-in-up" data-delay="0.2">
                    <div class="program-image">
                        <img src="images/BSIT.jpg" alt="BSIT Program" class="program-img">
                       
                        <div class="program-overlay">
                            <div class="overlay-content">
                                <h4>Learn More</h4>
                                <p>Discover our comprehensive IT curriculum</p>
                            </div>
                        </div>
                    </div>
                    <div class="program-department" style="text-align:center; font-weight:600; color:#1e40af; margin-top:0.5rem;">Department: BSIT</div>
                    <div class="program-info">
                        <h3>Bachelor of Science in Information Technology</h3>
                        <p>Comprehensive IT education covering programming, systems analysis, and emerging technologies.</p>
                    </div>
                </div>
                
                <div class="program-card fade-in-up" data-delay="0.4">
                    <div class="program-image">
                        <img src="images/BSBA.jpg" alt="BSBA Program" class="program-img">
                        <div class="program-overlay">
                            <div class="overlay-content">
                                <h4>Learn More</h4>
                                <p>Explore business administration opportunities</p>
                            </div>
                        </div>
                    </div>
                    <div class="program-department" style="text-align:center; font-weight:600; color:#be185d; margin-top:0.5rem;">Department: BSBA</div>
                    <div class="program-info">
                        <h3>Bachelor of Science in Business Administration</h3>
                        <p>Strategic business education focusing on management, marketing, and entrepreneurship.</p>
                    </div>
                </div>
                
                <div class="program-card fade-in-up" data-delay="0.6">
                    <div class="program-image">
                        <img src="images/BEED.jpg" alt="BEED Program" class="program-img">
                        <div class="program-overlay">
                            <div class="overlay-content">
                                <h4>Learn More</h4>
                                <p>Shape young minds through education</p>
                            </div>
                        </div>
                    </div>
                    <div class="program-department" style="text-align:center; font-weight:600; color:#ea580c; margin-top:0.5rem;">Department: BEED</div>
                    <div class="program-info">
                        <h3>Bachelor of Elementary Education</h3>
                        <p>Comprehensive teacher training program for elementary education professionals.</p>
                    </div>
                </div>
                
                <div class="program-card fade-in-up" data-delay="0.8">
                    <div class="program-image">
                        <img src="images/BSED.jpg" alt="BSED Program" class="program-img">
                        <div class="program-overlay">
                            <div class="overlay-content">
                                <h4>Learn More</h4>
                                <p>Advanced secondary education training</p>
                            </div>
                        </div>
                    </div>
                    <div class="program-department" style="text-align:center; font-weight:600; color:#1e40af; margin-top:0.5rem;">Department: BSED</div>
                    <div class="program-info">
                        <h3>Bachelor of Secondary Education</h3>
                        <p>Advanced teacher preparation for secondary school educators across various subjects.</p>
                    </div>
                </div>
                
                <div class="program-card fade-in-up" data-delay="1.0">
                    <div class="program-image">
                        <img src="images/BSHM.jpg" alt="BSHM Program" class="program-img">
                        <div class="program-overlay">
                            <div class="overlay-content">
                                <h4>Learn More</h4>
                                <p>Excellence in hospitality management</p>
                            </div>
                        </div>
                    </div>
                    <div class="program-department" style="text-align:center; font-weight:600; color:#16a34a; margin-top:0.5rem;">Department: BSHM</div>
                    <div class="program-info">
                        <h3>Bachelor of Science in Hospitality Management</h3>
                        <p>Professional training in hotel management, tourism, and hospitality services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portal Selection Section -->
    <section class="portal-section">
        <div class="container">
            <div class="section-header">
                <h2>Choose Your Portal</h2>
                <p>Select the appropriate portal to access your account and resources</p>
            </div>
            
            <div class="portal-cards">
                <div class="portal-card admin-portal">
                    <div class="portal-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="portal-info">
                        <h3>Admin Portal</h3>
                        <p>Manage system content, users, and administrative functions</p>
                        <ul class="portal-features">
                            <li><i class="fas fa-check"></i> Content Management</li>
                            <li><i class="fas fa-check"></i> User Administration</li>
                            <li><i class="fas fa-check"></i> System Analytics</li>
                        </ul>
                    </div>
                    <div class="portal-actions">
                        <a href="{{ route('admin.login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Admin Login
                        </a>

                    </div>
                </div>
                
                <div class="portal-card user-portal">
                    <div class="portal-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="portal-info">
                        <h3>Student/Faculty Portal</h3>
                        <p>Access announcements, events, news, and academic resources</p>
                        <ul class="portal-features">
                            <li><i class="fas fa-check"></i> View Announcements</li>
                            <li><i class="fas fa-check"></i> Campus Events</li>
                            <li><i class="fas fa-check"></i> Latest News</li>
                        </ul>
                    </div>
                    <div class="portal-actions">
                        <a href="{{ route('user.login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Student Login
                        </a>
                        <a href="{{ route('user.register') }}" class="btn btn-outline">
                            <i class="fas fa-user-plus"></i> Register Account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2>Portal Features</h2>
                <p>Discover what our portal system offers</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h4>Announcements</h4>
                    <p>Stay updated with the latest campus announcements and important notices</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h4>Events</h4>
                    <p>Never miss important campus events, seminars, and academic activities</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <h4>News</h4>
                    <p>Read the latest news and updates from the college community</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Community</h4>
                    <p>Connect with fellow students, faculty, and staff members</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <div class="logo-circle">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <span class="logo-text">MCC-NAC</span>
                    </div>
                    <p>Madridejos Community College<br>News Aggregator with Chatbot</p>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('unified.login') }}">Login</a></li>
                        <li><a href="{{ route('user.register') }}">Register</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Bunakan, Madridejos, Cebu</p>
                    <p><i class="fas fa-envelope"></i> info@mcc-nac.edu.ph</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Madridejos Community College. All rights reserved.</p>
            </div>
        </div>
    </footer>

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
                        <p>Hello! Welcome to MCC Portal! 👋<br><br>I'm your AI assistant. I can help you with:</p>
                        <p>• Information about our academic programs<br>• Admission and enrollment guidance<br>• Campus events and announcements<br>• Contact information<br>• General questions about MCC</p>
                        <p>How can I assist you today?</p>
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
</div>

<style>
/* Welcome Page Styles */
.welcome-page {
    min-height: 100vh;
    background: #f8fafc;
}

/* Header Styles */
.main-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.header-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.logo-circle {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1e40af;
    font-size: 1.25rem;
}

.logo-text {
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: 0.05em;
}

.main-nav {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.nav-link {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.signup-btn {
    background: #10b981;
    color: white !important;
    font-weight: 600;
}

.signup-btn:hover {
    background: #059669;
    transform: translateY(-1px);
}

/* Hero Section */
.hero-section {
    position: relative;
    height: 70vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.hero-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    color: white;
    max-width: 800px;
    padding: 0 2rem;
}

.hero-text h1 {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.hero-text p {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.hero-subtitle {
    font-size: 1.125rem !important;
    opacity: 0.9;
    margin-top: 1rem !important;
}

/* Common Styles */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 0.875rem;
}

.btn-primary {
    background: #1e40af;
    color: white;
}

.btn-primary:hover {
    background: #1e3a8a;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
}

.btn-outline {
    background: transparent;
    color: #1e40af;
    border: 2px solid #1e40af;
}

.btn-outline:hover {
    background: #1e40af;
    color: white;
    transform: translateY(-2px);
}

/* Portal Section */
.portal-section {
    padding: 5rem 0;
    background: white;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1rem;
}

.section-header p {
    font-size: 1.125rem;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
}

.portal-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 3rem;
    max-width: 1000px;
    margin: 0 auto;
}

.portal-card {
    background: white;
    border-radius: 1rem;
    padding: 2.5rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.portal-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #1e40af, #3b82f6);
}

.portal-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.portal-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
    margin-bottom: 2rem;
}

.portal-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 1rem;
}

.portal-info p {
    color: #6b7280;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.portal-features {
    list-style: none;
    padding: 0;
    margin-bottom: 2rem;
}

.portal-features li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
    color: #374151;
}

.portal-features i {
    color: #10b981;
    font-size: 0.875rem;
}

.portal-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

/* Features Section */
.features-section {
    padding: 5rem 0;
    background: #f8fafc;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    max-width: 1000px;
    margin: 0 auto;
}

.feature-item {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 1rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.feature-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.feature-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin: 0 auto 1.5rem;
}

.feature-item h4 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1rem;
}

.feature-item p {
    color: #6b7280;
    line-height: 1.6;
}

/* Footer */
.main-footer {
    background: #1f2937;
    color: white;
    padding: 3rem 0 1rem;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.footer-section h4 {
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: white;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 0.5rem;
}

.footer-section ul li a {
    color: #d1d5db;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-section ul li a:hover {
    color: white;
}

.footer-section p {
    color: #d1d5db;
    line-height: 1.6;
    margin-bottom: 0.5rem;
}

.footer-section i {
    margin-right: 0.5rem;
    color: #3b82f6;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.footer-bottom {
    border-top: 1px solid #374151;
    padding-top: 2rem;
    text-align: center;
}

.footer-bottom p {
    color: #9ca3af;
    margin: 0;
}

/* Learning Begins Section */
.learning-section {
    padding: 5rem 0;
    background: #f8fafc;
}

.learning-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: start;
}

.learning-text-left h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 2rem;
    line-height: 1.2;
}

.learning-text-left p,
.learning-text-right p {
    font-size: 1rem;
    line-height: 1.8;
    color: #4b5563;
    text-align: justify;
}

/* Curriculum Section */
.curriculum-section {
    padding: 5rem 0;
    background: white;
}

.curriculum-header {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    margin-bottom: 4rem;
    align-items: start;
}

.curriculum-title h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    line-height: 1.2;
}

.curriculum-description p {
    font-size: 1rem;
    line-height: 1.8;
    color: #4b5563;
    text-align: justify;
}

.programs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
    margin-bottom: 3rem;
}

.programs-grid .program-card:nth-child(4),
.programs-grid .program-card:nth-child(5) {
    grid-column: span 1;
}

.programs-grid .program-card:nth-child(4) {
    margin-left: 25%;
}

.programs-grid .program-card:nth-child(5) {
    margin-right: 25%;
}

.program-card {
    background: white;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #e5e7eb;
    opacity: 0;
    transform: translateY(30px);
}

.program-card.animate {
    opacity: 1;
    transform: translateY(0);
}

.program-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
}

.program-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
    position: relative;
}

.program-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.program-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(30, 64, 175, 0.9), rgba(59, 130, 246, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    transform: translateY(20px);
}

.program-card:hover .program-overlay {
    opacity: 1;
    transform: translateY(0);
}

.program-card:hover .program-img {
    transform: scale(1.1);
}

.overlay-content {
    text-align: center;
    color: white;
    padding: 1rem;
}

.overlay-content h4 {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    transform: translateY(10px);
    transition: transform 0.3s ease 0.1s;
}

.overlay-content p {
    font-size: 0.9rem;
    opacity: 0.9;
    transform: translateY(10px);
    transition: transform 0.3s ease 0.2s;
}

.program-card:hover .overlay-content h4,
.program-card:hover .overlay-content p {
    transform: translateY(0);
}

.program-info {
    padding: 1.5rem;
}

.program-info h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.program-card:hover .program-info h3 {
    color: #3b82f6;
}

.program-info p {
    font-size: 0.875rem;
    color: #6b7280;
    line-height: 1.6;
    margin: 0;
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
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    font-size: 1rem;
}

.chatbot-toggle:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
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
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
    margin-left: 8px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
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
    background: #f8fafc;
}

.chatbot-messages::-webkit-scrollbar {
    width: 6px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.message {
    display: flex;
    gap: 0.75rem;
    max-width: 85%;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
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
    background: white;
    padding: 1rem;
    border-radius: 16px;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: 1px solid #e5e7eb;
}

.user-message .message-content {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-bottom-right-radius: 4px;
    border-bottom-left-radius: 16px;
    border: none;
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
    background: white;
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

.chatbot-input button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.chatbot-input button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* Animation Classes */
.slide-in-left {
    opacity: 0;
    transform: translateX(-50px);
    animation: slideInLeft 0.8s ease forwards;
}

.slide-in-right {
    opacity: 0;
    transform: translateX(50px);
    animation: slideInRight 0.8s ease forwards;
}

.fade-in-up {
    opacity: 0;
    transform: translateY(30px);
}

@keyframes slideInLeft {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideInRight {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .programs-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .programs-grid .program-card:nth-child(4),
    .programs-grid .program-card:nth-child(5) {
        grid-column: span 1;
        margin: 0;
    }
}

@media (max-width: 768px) {
    .header-container {
        flex-direction: column;
        gap: 1rem;
        padding: 0 1rem;
    }

    .main-nav {
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero-text h1 {
        font-size: 2.5rem;
    }

    .hero-text p {
        font-size: 1.25rem;
    }

    .portal-cards {
        grid-template-columns: 1fr;
        padding: 0 1rem;
    }

    .portal-actions {
        flex-direction: column;
    }

    .portal-actions .btn {
        width: 100%;
        justify-content: center;
    }

    .features-grid {
        grid-template-columns: 1fr;
        padding: 0 1rem;
    }

    .section-header h2 {
        font-size: 2rem;
    }
    
    .learning-content,
    .curriculum-header {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .learning-text-left h2,
    .curriculum-title h2 {
        font-size: 2rem;
    }
    
    .programs-grid {
        grid-template-columns: 1fr;
    }
    
    .programs-grid .program-card:nth-child(4),
    .programs-grid .program-card:nth-child(5) {
        margin: 0;
    }

    .chatbot-container {
        width: 350px;
    }
}

@media (max-width: 480px) {
    .hero-text h1 {
        font-size: 2rem;
    }

    .portal-card {
        padding: 1.5rem;
    }

    .feature-item {
        padding: 1.5rem;
    }

    .chatbot-widget {
        bottom: 1rem;
        right: 1rem;
    }
    
    .chatbot-container {
        width: 320px;
        height: 450px;
    }
}
</style>

<script>
    let conversationContext = {
    currentTopic: null,
    followUp: false,
    lastQuestion: null
};
// Intersection Observer for curriculum cards animation
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('animate');
                }, delay * 1000);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all program cards
    document.querySelectorAll('.fade-in-up').forEach(card => {
        observer.observe(card);
    });
});

// Chatbot functionality
function toggleChatbot() {
    const container = document.getElementById('chatbot-container');
    container.classList.toggle('active');
    
    if (container.classList.contains('active')) {
        document.getElementById('chatbot-input').focus();
    }
}

async function sendMessage() {
    const input = document.getElementById('chatbot-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    addMessage(message, 'user');
    input.value = '';
    input.disabled = true;
    document.getElementById('chatbot-send').disabled = true;
    
    showTypingIndicator();
    
    try {
        const response = await fetch('{{ route("api.chatbot") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                message: message,
                context: conversationContext
            })
        });
        
        const data = await response.json();
        hideTypingIndicator();
        
        if (data.success) {
            addMessage(data.response.message, 'bot');
            if (data.response.context) {
                conversationContext = data.response.context;
            }
        } else {
            const response = getResponseForUserMessage(message);
            addMessage(response.message, 'bot');
            conversationContext = response.context || conversationContext;
        }
    } catch (error) {
        hideTypingIndicator();
        console.error('Chatbot error:', error);
        const response = getResponseForUserMessage(message);
        addMessage(response.message, 'bot');
        conversationContext = response.context || conversationContext;
    } finally {
        input.disabled = false;
        document.getElementById('chatbot-send').disabled = false;
        input.focus();
    }
}

async function sendMessage() {
    const input = document.getElementById('chatbot-input');
    const message = input.value.trim();
    
    if (!message) return;
    
    addMessage(message, 'user');
    input.value = '';
    
    // Disable input while processing
    input.disabled = true;
    document.getElementById('chatbot-send').disabled = true;
    
    // Show typing indicator
    showTypingIndicator();
    
    try {
        const response = await fetch('{{ route("api.chatbot") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                message: message
            })
        });
        
        const data = await response.json();
        
        hideTypingIndicator();
        
        if (data.success) {
            addMessage(data.response, 'bot');
        } else {
            addMessage("Sorry, I encountered an issue. Please try again.", 'bot');
        }
        
    } catch (error) {
        hideTypingIndicator();
        console.error('Chatbot error:', error);
        addMessage("Sorry, I encountered an error. Please try again later.", 'bot');
    } finally {
        // Re-enable input
        input.disabled = false;
        document.getElementById('chatbot-send').disabled = false;
        input.focus();
    }
}


function getFallbackResponse(userMessage) {
    const message = userMessage.toLowerCase();
    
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

function showTypingIndicator() {
    const messagesContainer = document.getElementById('chatbot-messages');
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'message bot-message';
    typingDiv.innerHTML = `
        <div class="message-avatar">
            <i class="fas fa-robot"></i>
        </div>
        <div class="message-content">
            <p>Thinking...</p>
        </div>
    `;
    messagesContainer.appendChild(typingDiv);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function hideTypingIndicator() {
    const indicator = document.getElementById('typing-indicator');
    if (indicator) {
        indicator.remove();
    }
}

// Enter key to send message
document.getElementById('chatbot-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
});

// Initialize chatbot toggle
document.getElementById('chatbot-toggle').addEventListener('click', toggleChatbot);

// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
</body>
</html>
