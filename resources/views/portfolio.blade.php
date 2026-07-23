@extends('layouts.app')

@section('title', 'ប្រវត្តិរូបសង្ខេប | Portfolio Website')

@section('content')
<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-content">
        <span class="hero-welcome">សូមស្វាគមន៍មកកាន់គេហទំព័រខ្ញុំ</span>
        <h1 class="hero-title">ខ្ញុំបាទ <span class="text-gradient">អ្នកអភិវឌ្ឍន៍ Web</span></h1>
        <p class="hero-desc">ខ្ញុំជាអ្នកអភិវឌ្ឍន៍គេហទំព័រដែលមានជំនាញក្នុងការបង្កើត Web Applications,App Applications ទំនើបៗ និងមានប្រសិទ្ធភាពខ្ពស់ ដោយប្រើប្រាស់, Flutter,Python, Laravel, PHP, JavaScript និង CSS។</p>
        <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">មើលស្នាដៃខ្ញុំ</a>
            <a href="#contact" class="btn btn-secondary">ទាក់ទងមកខ្ញុំ</a>
        </div>
    </div>
    <div class="hero-graphic">
        <div class="glass-sphere-container">
            <div class="glass-sphere-inner">
                <span class="sphere-code">&lt;Code /&gt;</span>
                <p style="font-size: 0.85rem; font-weight: 600; color: var(--text-secondary);"></p>
                <div style="margin-top: 15px; font-family: monospace; font-size: 0.75rem; color: var(--text-muted);">
                    <div>$portfolio->status = 'Active';</div>
                    <div>$portfolio->render();</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="section-header">
        <h2 class="section-title text-gradient">អំពីខ្ញុំ</h2>
        <p class="section-subtitle">ស្វែងយល់បន្ថែមអំពីប្រវត្តិការងារ ការសិក្សា និងជំនាញបច្ចេកទេសរបស់ខ្ញុំ</p>
    </div>

    <div class="about-grid">
        <!-- Skills & Summary -->
        <div class="about-info">
            <h3>ជំនាញ និងសមត្ថភាព</h3>
            <p class="about-text">ខ្ញុំចូលចិត្តដោះស្រាយបញ្ហាស្មុគស្មាញ និងបង្កើតប្រព័ន្ធដែលមានដំណើរការលឿន ងាយស្រួលប្រើប្រាស់ និងមានសុវត្ថិភាព។ ខ្ញុំតែងតែធ្វើបច្ចុប្បន្នភាពចំណេះដឹងផ្នែកបច្ចេកវិទ្យាថ្មីៗជានិច្ច។</p>

            <div class="skills-container">
                <div class="skill-category">
                    <div style="display: flex; justify-content: space-between;" class="skill-category-title">
                        <span>Backend (Laravel / PHP)</span>
                        <span>90%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 90%;"></div>
                    </div>
                </div>

                <div class="skill-category">
                    <div style="display: flex; justify-content: space-between;" class="skill-category-title">
                        <span>Database (SQLite / MySQL / PostgreSQL)</span>
                        <span>85%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 85%;"></div>
                    </div>
                </div>

                <div class="skill-category">
                    <div style="display: flex; justify-content: space-between;" class="skill-category-title">
                        <span>Frontend (HTML5 / Vanilla CSS / JS)</span>
                        <span>80%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 80%;"></div>
                    </div>
                </div>

                <div class="skill-category">
                    <div style="display: flex; justify-content: space-between;" class="skill-category-title">
                        <span>Version Control (Git / GitHub)</span>
                        <span>85%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 85%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Experience & Education Timeline -->
        <div>
            <h3>ប្រវត្តិរូបសង្ខេប</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">២០២៦ - បច្ចុប្បន្ន</div>
                    <h4 class="timeline-title">អ្នកអភិវឌ្ឍន៍ Web ជាន់ខ្ពស់ (Senior Web Developer)</h4>
                    <div class="timeline-company">ក្រសួងធនធានទឹក និងឧតុនិយម (Ministry of Water Resources and Meteorology)</div>
                    <p class="timeline-desc">ទទួលបន្ទុកដឹកនាំការអភិវឌ្ឍន៍ប្រព័ន្ធគ្រប់គ្រងផ្ទៃក្នុង និង API integrations ធំៗរបស់ក្រុមហ៊ុនដោយជោគជ័យ។</p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-date">២០២២ - ២០២៤</div>
                    <h4 class="timeline-title">អ្នកអភិវឌ្ឍន៍ Full Stack (Full Stack Developer)</h4>
                    <div class="timeline-company">មហានគរហិញ្ញវត្ថុ (Mohanokor MFI)</div>
                    <p class="timeline-desc">បង្កើត និងរៀបចំគម្រោងវេបសាយពាណិជ្ជកម្មអេឡិចត្រូនិច និងគេហទំព័រព័ត៌មានជាង ២០ គម្រោងផ្សេងៗគ្នា។</p>
                </div>

                <div class="timeline-item">
                    <div class="timeline-date">២០១៨ - ២០២២</div>
                    <h4 class="timeline-title">បរិញ្ញាបត្រ វិទ្យាសាស្ត្រកុំព្យូទ័រ (Bachelor of Computer Science)</h4>
                    <div class="timeline-company">សាកលវិទ្យាល័យភ្នំពេញអន្តរជាតិ (University International University PPIU)</div>
                    <p class="timeline-desc">បានបញ្ចប់ការសិក្សាថ្នាក់បរិញ្ញាបត្រដោយជោគជ័យ  (Software Developer)។</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="projects-section">
    <div class="section-header">
        <h2 class="section-title text-gradient">គម្រោងស្នាដៃ</h2>
        <p class="section-subtitle">ខាងក្រោមនេះជាគម្រោងស្នាដៃថ្មីៗដែលខ្ញុំបានរចនា និងអភិវឌ្ឍន៍រួចមក</p>
    </div>

    <div class="projects-grid">
        @forelse($projects as $project)
            <div class="project-card glass-card">
                @if($project->image_url)
                    <div class="project-image-placeholder" style="background-image: url('{{ asset($project->image_url) }}'); background-size: cover; background-position: center; height: 200px;"></div>
                @else
                    <div class="project-image-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                @endif
                <div class="project-body">
                    <h3 class="project-title">{{ $project->title }}</h3>
                    <p class="project-desc">{{ $project->description }}</p>

                    <div class="project-tech">
                        @foreach(explode(',', $project->tech_stack) as $tech)
                            <span class="tech-tag">{{ trim($tech) }}</span>
                        @endforeach
                    </div>

                    <div class="project-links">
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" class="project-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                គេហទំព័រដើម
                            </a>
                        @endif
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" class="project-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.464-1.11-1.464-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.579.688.481C19.137 20.162 22 16.418 22 12c0-5.523-4.477-10-10-10z" />
                                </svg>
                                GitHub
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 40px;" class="glass-card">
                <p>Trov ka Develop tt pong dor</p>
            </div>
        @endforelse
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="section-header">
        <h2 class="section-title text-gradient">ទំនាក់ទំនង</h2>
        <p class="section-subtitle">អ្នកអាចផ្ញើសារសាកសួរព័ត៌មាន ឬសហការការងារផ្សេងៗមកខ្ញុំបានតាមទម្រង់ខាងក្រោម</p>
    </div>

    <div class="contact-grid">
        <!-- Contact Details -->
        <div class="contact-info">
            <h3>ព័ត៌មានទំនាក់ទំនង</h3>
            <p>សូមបំពេញទម្រង់ផ្ញើសារ ឬទំនាក់ទំនងមកខ្ញុំផ្ទាល់តាមរយៈព័ត៌មានខាងក្រោម៖</p>

            <div class="contact-details">
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-text-title">អ៊ីម៉ែល</div>
                        <div class="contact-text-value">kolyanaoklove@gmail.com</div>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-text-title">លេខទូរស័ព្ទ</div>
                        <div class="contact-text-value">+855 85 359 682</div>
                        <div class="contact-text-value">+855 96 25 55 879</div>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="contact-text-title">អាសយដ្ឋាន</div>
                        <div class="contact-text-value">រាជធានីភ្នំពេញ, ព្រះរាជាណាចក្រកម្ពុជា</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-card glass-card">
            <form action="{{ route('portfolio.contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name" class="form-label">ឈ្មោះពេញ *</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="ឧ. ឈ្មោះរបស់អ្នក" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">អ៊ីម៉ែល *</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="ឧ. test@example.com" required>
                </div>

                <div class="form-group">
                    <label for="subject" class="form-label">ប្រធានបទ *</label>
                    <input type="text" name="subject" id="subject" class="form-control" placeholder="ឧ. សាកសួរពីការរៀបចំវេបសាយ" required>
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">សាររបស់លោកអ្នក *</label>
                    <textarea name="message" id="message" rows="5" class="form-control" placeholder="សូមសរសេរសាររបស់អ្នកនៅទីនេះ..." required></textarea>
                </div>

                <button type="submit" style="width: 100%;" class="btn btn-primary">ផ្ញើសារឥឡូវនេះ</button>
            </form>
        </div>
    </div>
</section>
@endsection
