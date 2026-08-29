@extends('layouts.app')

@section('title', 'ចូលប្រព័ន្ធគ្រប់គ្រង | Admin Login')

@section('content')
<section style="min-height: 80vh; display: flex; justify-content: center; align-items: center; padding-top: 140px;">
    <div class="glass-card" style="max-width: 450px; width: 100%; padding: 40px; text-align: center;">
        <div style="margin-bottom: 30px;">
            <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(0, 242, 254, 0.08); display: inline-flex; justify-content: center; align-items: center; margin-bottom: 16px; color: var(--accent-primary); border: 1px solid rgba(0, 242, 254, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-gradient" style="font-size: 1.8rem; margin-bottom: 8px;">ចូលប្រព័ន្ធគ្រប់គ្រង</h2>
            <p style="font-size: 0.9rem; color: var(--text-secondary);">បំពេញព័ត៌មានខាងក្រោមដើម្បីគ្រប់គ្រងគេហទំព័រ</p>
        </div>

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username" class="form-label">ឈ្មោះគណនី (Username)</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="បញ្ចូលឈ្មោះគណនី..." required autofocus>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">ពាក្យសម្ងាត់ (Password)</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="បញ្ចូលពាក្យសម្ងាត់..." required>
            </div>

            <button type="submit" style="width: 100%; margin-top: 10px;" class="btn btn-primary">ចូលគណនី</button>
        </form>
    </div>
</section>
@endsection
