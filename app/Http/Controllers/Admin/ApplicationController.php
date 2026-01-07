<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('recruitment');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $applications = $query->latest()->paginate(15);

        return view('admin.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
        $application->load('recruitment');
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewing,approved,rejected',
            'admin_note' => 'nullable|string'
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? $application->admin_note,
            'reviewed_at' => now()
        ]);

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn ứng tuyển!');
    }

    public function destroy(Application $application)
    {
        // Xóa file CV nếu có
        if ($application->cv_file) {
            Storage::disk('public')->delete($application->cv_file);
        }

        $application->delete();

        return redirect()->route('admin.applications.index')->with('success', 'Đã xóa đơn ứng tuyển!');
    }
}
