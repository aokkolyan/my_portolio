<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ប្រវត្តិរូបសង្ខេប និងគម្រោងស្នាដៃរបស់ខ្ញុំ (My Portfolio and Projects)">
    <title>@yield('title', 'ប្រវត្តិរូបសង្ខេប | Portfolio')</title>
    <!-- Google Fonts: Inter & Kantumruy Pro for Khmer support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Background Decoration Grid & Gradients -->
    <div class="bg-glow-1"></div>
    <div class="bg-glow-2"></div>
    <div class="bg-grid"></div>

    <!-- Navigation Header -->
    <header class="header">
        <div class="header-container">
            <a href="{{ route('portfolio.index') }}" class="logo">
                <span class="logo-accent">&lt;</span>Developer<span class="logo-accent"> /&gt;</span>
            </a>

            <nav class="nav">
                <a href="#home" class="nav-link active">ទំព័រដើម</a>
                <a href="#about" class="nav-link">អំពីខ្ញុំ</a>
                <a href="#projects" class="nav-link">ស្នាដៃ</a>
                <a href="#contact" class="nav-link">ទំនាក់ទំនង</a>
                @if(session('admin_logged_in'))
                    <a href="{{ route('admin.dashboard') }}" class="nav-link admin-tag">គ្រប់គ្រង</a>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">ចាកចេញ</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="login-icon-btn" title="ចូលប្រព័ន្ធគ្រប់គ្រង">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </a>
                @endif
            </nav>

            <button class="mobile-toggle" aria-label="Toggle navigation">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Success / Error Toast Alerts -->
    @if(session('success'))
        <div class="toast success-toast" id="toast">
            <span class="toast-icon">✓</span>
            <span class="toast-text">{{ session('success') }}</span>
            <button class="toast-close" onclick="document.getElementById('toast').remove()">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="toast error-toast" id="toast">
            <span class="toast-icon">✕</span>
            <span class="toast-text">{{ $errors->first() }}</span>
            <button class="toast-close" onclick="document.getElementById('toast').remove()">&times;</button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; {{ date('Y') }} រក្សាសិទ្ធិគ្រប់យ៉ាង។ រចនាឡើងជាមួយ <span class="heart">❤️AOk KOLYAN</span></p>
            <div class="footer-links">
                <a href="#home">ទំព័រដើម</a>
                <a href="#about">អំពីខ្ញុំ</a>
                <a href="#projects">ស្នាដៃ</a>
                @if(!session('admin_logged_in'))
                    <a href="{{ route('admin.login') }}">ចូលប្រព័ន្ធ</a>
                @endif
            </div>
        </div>
    </footer>

    <!-- Mobile Nav Script and Navigation Intercept -->
    <script>
        // Mobile Toggle Menu
        const mobileToggle = document.querySelector('.mobile-toggle');
        const nav = document.querySelector('.nav');

        mobileToggle.addEventListener('click', () => {
            nav.classList.toggle('nav-open');
        });

        // Close nav when clicking links on mobile
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('nav-open');
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            });
        });

        // Toast auto hide
        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => {
                toast.classList.add('toast-fadeout');
                setTimeout(() => toast.remove(), 500);
            }, 5000);
        }
    </script>
    @yield('scripts')
</body>
</html>
