<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // 申請一覧画面
    public function index()
    {
        $user = auth()->user();

        if ($user->admin_status) {
            $applications = collect();

            return view('admin.admin-application-list', compact(
                'applications'
            ));
        }

        $formattedApplications = collect();

        return view('user.user-application-list', compact(
            'user',
            'formattedApplications'
        ));
    }
}
