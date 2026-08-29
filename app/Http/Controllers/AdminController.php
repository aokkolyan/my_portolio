<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\Message;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    private function checkAuth()
    {
        return session('admin_logged_in') === true;
    }

    public function loginView()
    {
        if ($this->checkAuth()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $envUsername = env('ADMIN_USERNAME', 'admin');
        $envPassword = env('ADMIN_PASSWORD', 'admin123');

        if ($request->username === $envUsername && $request->password === $envPassword) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard')->with('success', 'បានចូលប្រព័ន្ធដោយជោគជ័យ! (Logged in successfully!)');
        }

        return redirect()->back()->withErrors(['auth' => 'ឈ្មោះអ្នកប្រើប្រាស់ ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវឡើយ។ (Invalid username or password.)']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('portfolio.index')->with('success', 'បានចេញពីប្រព័ន្ធដោយជោគជ័យ។ (Logged out successfully.)');
    }

    public function dashboard()
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        $projects = Project::orderBy('order', 'asc')->get();
        $messages = Message::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('projects', 'messages'));
    }

    public function storeProject(Request $request)
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'order' => 'integer',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            
            // Ensure the directory exists
            $destinationPath = public_path('/images/projects');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $imageName);
            $data['image_url'] = '/images/projects/' . $imageName;
        }

        Project::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'បានបង្កើតគម្រោងថ្មីដោយជោគជ័យ! (Project created successfully!)');
    }

    public function updateProject(Request $request, Project $project)
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'order' => 'integer',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            // Delete old image if it exists and is local
            if ($project->image_url && File::exists(public_path($project->image_url))) {
                File::delete(public_path($project->image_url));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            
            $destinationPath = public_path('/images/projects');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $imageName);
            $data['image_url'] = '/images/projects/' . $imageName;
        }

        $project->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'បានកែប្រែគម្រោងដោយជោគជ័យ! (Project updated successfully!)');
    }

    public function deleteProject(Project $project)
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        if ($project->image_url && File::exists(public_path($project->image_url))) {
            File::delete(public_path($project->image_url));
        }

        $project->delete();

        return redirect()->route('admin.dashboard')->with('success', 'បានលុបគម្រោងដោយជោគជ័យ! (Project deleted successfully!)');
    }

    public function toggleMessageRead(Message $message)
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        $message->update(['is_read' => !$message->is_read]);

        return redirect()->route('admin.dashboard')->with('success', 'បានផ្លាស់ប្ដូរស្ថានភាពសាររួចរាល់! (Message status updated!)');
    }

    public function deleteMessage(Message $message)
    {
        if (!$this->checkAuth()) {
            return redirect()->route('admin.login');
        }

        $message->delete();

        return redirect()->route('admin.dashboard')->with('success', 'បានលុបសារដោយជោគជ័យ! (Message deleted successfully!)');
    }
}
