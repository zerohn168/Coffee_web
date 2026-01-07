<?php

namespace App\Http\Controllers;

use App\Models\Recruitment;
use Illuminate\Http\Request;

class RecruitmentController extends Controller
{
    /**
     * Danh sách tuyển dụng
     */
    public function index()
    {
        $recruitments = Recruitment::active()
            ->notExpired()
            ->latest()
            ->paginate(12);

        return view('client.recruitments.index', compact('recruitments'));
    }

    /**
     * Chi tiết tin tuyển dụng
     */
    public function show($id)
    {
        $recruitment = Recruitment::active()->findOrFail($id);
        
        // Lấy các tin tuyển dụng liên quan
        $relatedRecruitments = Recruitment::active()
            ->notExpired()
            ->where('id', '!=', $id)
            ->latest()
            ->take(4)
            ->get();

        return view('client.recruitments.show', compact('recruitment', 'relatedRecruitments'));
    }
}
