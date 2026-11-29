<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Fluent;

class ApplicationController extends Controller
{
    // 修正申請承認画面（仮表示）
    public function show($attendance_correct_request_id)
    {
        $user = User::where('admin_status', false)->firstOrFail();

        $application = new Fluent([
            'id' => $attendance_correct_request_id,
            'new_date' => Carbon::today('Asia/Tokyo'),
            'new_clock_in' => '09:00',
            'new_clock_out' => '18:00',
            'proposalBreaks' => collect(),
            'comment' => '画面確認用の仮データ',
            'approval_status' => '承認待ち',
        ]);

        return view('admin.admin-application-detail', compact(
            'user',
            'application'
        ));
    }
}
