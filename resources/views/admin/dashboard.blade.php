@extends('layouts.app')

@section('title', 'ផ្ទាំងគ្រប់គ្រង | Admin Dashboard')

@section('content')
<section class="admin-layout">
    <div class="admin-header-flex">
        <div>
            <h1 class="text-gradient" style="font-size: 2.2rem; margin-bottom: 8px;">ផ្ទាំងគ្រប់គ្រងគេហទំព័រ</h1>
            <p>គ្រប់គ្រងស្នាដៃគម្រោង និងសារទំនាក់ទំនងទទួលបានពីភ្ញៀវ</p>
        </div>
        <button class="btn btn-primary" onclick="toggleModal('addProjectModal', true)">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            បន្ថែមគម្រោងថ្មី
        </button>
    </div>

    <!-- Dashboard Tabs -->
    <div class="admin-tabs">
        <button class="admin-tab active" onclick="switchTab('projects-panel', this)">គម្រោងស្នាដៃ ({{ $projects->count() }})</button>
        <button class="admin-tab" onclick="switchTab('messages-panel', this)">សារទទួលបាន ({{ $messages->count() }})</button>
    </div>

    <!-- Panel 1: Projects CRUD -->
    <div id="projects-panel" class="admin-panel active">
        <div class="table-container glass-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">លំដាប់</th>
                        <th>រូបភាព</th>
                        <th>ចំណងជើងគម្រោង</th>
                        <th>បច្ចេកវិទ្យាប្រើប្រាស់</th>
                        <th>តំណភ្ជាប់</th>
                        <th style="width: 120px; text-align: right;">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td><strong>#{{ $project->order }}</strong></td>
                            <td>
                                @if($project->image_url)
                                    <img src="{{ asset($project->image_url) }}" alt="Project Image" style="width: 60px; height: 40px; border-radius: var(--radius-sm); object-fit: cover; border: 1px solid var(--border-color);">
                                @else
                                    <div style="width: 60px; height: 40px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.05); display: flex; justify-content: center; align-items: center; border: 1px solid var(--border-color);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $project->title }}</strong></td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                    @foreach(explode(',', $project->tech_stack) as $tech)
                                        <span class="tech-tag" style="font-size: 0.7rem; padding: 2px 6px;">{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if($project->project_url)
                                    <a href="{{ $project->project_url }}" target="_blank" class="project-link" style="font-size: 0.8rem;">Live</a>
                                @endif
                                @if($project->github_url)
                                    | <a href="{{ $project->github_url }}" target="_blank" class="project-link" style="font-size: 0.8rem;">GitHub</a>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons" style="justify-content: flex-end;">
                                    <!-- Edit Trigger -->
                                    <button class="btn-icon" onclick="toggleModal('editProjectModal{{ $project->id }}', true)" title="កែសម្រួល">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    
                                    <!-- Delete Trigger -->
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបគម្រោងនេះមែនទេ? (Are you sure you want to delete this project?)')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-danger" title="លុប">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Project Modal -->
                        <div class="modal" id="editProjectModal{{ $project->id }}">
                            <div class="modal-backdrop" onclick="toggleModal('editProjectModal{{ $project->id }}', false)"></div>
                            <div class="modal-content glass-card">
                                <button class="modal-close" onclick="toggleModal('editProjectModal{{ $project->id }}', false)">&times;</button>
                                <h3 class="text-gradient" style="margin-bottom: 20px;">កែប្រែគម្រោងស្នាដៃ</h3>
                                
                                <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="form-group">
                                        <label for="title{{ $project->id }}" class="form-label">ចំណងជើងគម្រោង *</label>
                                        <input type="text" name="title" id="title{{ $project->id }}" class="form-control" value="{{ $project->title }}" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description{{ $project->id }}" class="form-label">ការពិពណ៌នា *</label>
                                        <textarea name="description" id="description{{ $project->id }}" rows="4" class="form-control" required>{{ $project->description }}</textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="tech_stack{{ $project->id }}" class="form-label">បច្ចេកវិទ្យាប្រើប្រាស់ (បំបែកដោយសញ្ញាក្បៀស) *</label>
                                        <input type="text" name="tech_stack" id="tech_stack{{ $project->id }}" class="form-control" value="{{ $project->tech_stack }}" placeholder="ឧ. Laravel, Vue.js, SQLite" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="image{{ $project->id }}" class="form-label">រូបភាពគម្រោង (ទុកទទេបើមិនចង់ដូរ)</label>
                                        <input type="file" name="image" id="image{{ $project->id }}" class="form-control">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="project_url{{ $project->id }}" class="form-label">តំណភ្ជាប់ Live Demo URL</label>
                                        <input type="url" name="project_url" id="project_url{{ $project->id }}" class="form-control" value="{{ $project->project_url }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="github_url{{ $project->id }}" class="form-label">តំណភ្ជាប់ GitHub URL</label>
                                        <input type="url" name="github_url" id="github_url{{ $project->id }}" class="form-control" value="{{ $project->github_url }}">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="order{{ $project->id }}" class="form-label">លំដាប់លំដោយបង្ហាញ (Order)</label>
                                        <input type="number" name="order" id="order{{ $project->id }}" class="form-control" value="{{ $project->order }}" required>
                                    </div>
                                    
                                    <button type="submit" style="width: 100%;" class="btn btn-primary">រក្សាទុកការផ្លាស់ប្ដូរ</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">មិនទាន់មានគម្រោងស្នាដៃនៅឡើយទេ។</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel 2: Messages Read/Delete -->
    <div id="messages-panel" class="admin-panel">
        <div class="table-container glass-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 150px;">កាលបរិច្ឆេទ</th>
                        <th style="width: 180px;">អ្នកផ្ញើ</th>
                        <th style="width: 180px;">ប្រធានបទ</th>
                        <th>ខ្លឹមសារសារ</th>
                        <th style="width: 100px;">ស្ថានភាព</th>
                        <th style="width: 100px; text-align: right;">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                        <tr style="{{ !$message->is_read ? 'background: rgba(0, 242, 254, 0.02);' : '' }}">
                            <td>{{ $message->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <strong>{{ $message->name }}</strong><br>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $message->email }}</span>
                            </td>
                            <td><strong>{{ $message->subject }}</strong></td>
                            <td><div style="max-height: 80px; overflow-y: auto; font-size: 0.9rem; white-space: pre-line;">{{ $message->message }}</div></td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge-read">អានរួច</span>
                                @else
                                    <span class="badge-unread">មិនទាន់អាន</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons" style="justify-content: flex-end;">
                                    <!-- Toggle Read -->
                                    <form action="{{ route('admin.messages.toggle-read', $message->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-icon btn-icon-success" title="{{ $message->is_read ? 'សម្គាល់ថាអានរួច' : 'សម្គាល់ថាមិនទាន់អាន' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                    </form>
                                    
                                    <!-- Delete Message -->
                                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបសារនេះមែនទេ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-danger" title="លុបសារ">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px;">មិនទាន់មានសារទទួលបាននៅឡើយទេ។</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Add Project Modal -->
<div class="modal" id="addProjectModal">
    <div class="modal-backdrop" onclick="toggleModal('addProjectModal', false)"></div>
    <div class="modal-content glass-card">
        <button class="modal-close" onclick="toggleModal('addProjectModal', false)">&times;</button>
        <h3 class="text-gradient" style="margin-bottom: 20px;">បន្ថែមគម្រោងស្នាដៃថ្មី</h3>
        
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="add_title" class="form-label">ចំណងជើងគម្រោង *</label>
                <input type="text" name="title" id="add_title" class="form-control" placeholder="ឧ. Web App គ្រប់គ្រងគម្រោង" required>
            </div>
            
            <div class="form-group">
                <label for="add_description" class="form-label">ការពិពណ៌នា *</label>
                <textarea name="description" id="add_description" rows="4" class="form-control" placeholder="រៀបរាប់ពីមុខងារសំខាន់ៗនៃគម្រោង..." required></textarea>
            </div>
            
            <div class="form-group">
                <label for="add_tech_stack" class="form-label">បច្ចេកវិទ្យាប្រើប្រាស់ (បំបែកដោយសញ្ញាក្បៀស) *</label>
                <input type="text" name="tech_stack" id="add_tech_stack" class="form-control" placeholder="ឧ. Laravel, MySQL, Bootstrap" required>
            </div>
            
            <div class="form-group">
                <label for="add_image" class="form-label">រូបភាពគម្រោង</label>
                <input type="file" name="image" id="add_image" class="form-control">
            </div>
            
            <div class="form-group">
                <label for="add_project_url" class="form-label">តំណភ្ជាប់ Live Demo URL</label>
                <input type="url" name="project_url" id="add_project_url" class="form-control" placeholder="https://example.com">
            </div>
            
            <div class="form-group">
                <label for="add_github_url" class="form-label">តំណភ្ជាប់ GitHub URL</label>
                <input type="url" name="github_url" id="add_github_url" class="form-control" placeholder="https://github.com/username/project">
            </div>
            
            <div class="form-group">
                <label for="add_order" class="form-label">លំដាប់លំដោយបង្ហាញ (Order)</label>
                <input type="number" name="order" id="add_order" class="form-control" value="0" required>
            </div>
            
            <button type="submit" style="width: 100%;" class="btn btn-primary">រក្សាទុកគម្រោង</button>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Tab switching functionality
    function switchTab(panelId, tabButton) {
        // Hide all panels
        document.querySelectorAll('.admin-panel').forEach(panel => {
            panel.classList.remove('active');
        });
        // Deactivate all tab buttons
        document.querySelectorAll('.admin-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Show target panel and activate button
        document.getElementById(panelId).classList.add('active');
        tabButton.classList.add('active');
    }

    // Modal show/hide functionality
    function toggleModal(modalId, show) {
        const modal = document.getElementById(modalId);
        if (show) {
            modal.style.display = 'flex';
        } else {
            modal.style.display = 'none';
        }
    }
</script>
@endsection
