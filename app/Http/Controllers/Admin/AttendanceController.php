<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AttendanceRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // 管理者用勤怠一覧画面
    public function index(Request $request)
    {
        $date = Carbon::parse(
            $request->query('date', now('Asia/Tokyo')->toDateString()),
            'Asia/Tokyo'
        );

        $previousDay = $date->copy()->subDay()->toDateString();
        $nextDay = $date->copy()->addDay()->toDateString();

        $users = User::where('admin_status', false)->get();

        $attendanceRecords = AttendanceRecord::whereDate(
            'date', $date->toDateString()
        )->get();

        foreach ($attendanceRecords as $record) {
            $record->clock_in = $this->formatTime($record->clock_in);
            $record->clock_out = $this->formatTime($record->clock_out);
            $record->total_break_time = null;
            $record->total_time = null;
        }

        return view('admin.admin-attendance-list', compact(
            'date',
            'previousDay',
            'nextDay',
            'users',
            'attendanceRecords'
        ));
    }

    // 管理者用勤怠詳細画面
    public function show($id)
    {
        $record = AttendanceRecord::with(['user', 'breaks'])
            ->findOrFail($id);

        $user = $record->user;
        $date = Carbon::parse($record->date);

        $attendanceRecord = [
            'id' => $record->id,
            'year' => $date->format('Y年'),
            'date' => $date->format('n月j日'),
            'clock_in' => $this->formatTime($record->clock_in),
            'clock_out' => $this->formatTime($record->clock_out),
            'breaks' => $record->breaks->map(function ($break) {
                return [
                    'break_in' => $this->formatTime($break->break_in),
                    'break_out' => $this->formatTime($break->break_out),
                ];
            })->toArray(),
            'comment' => $record->comment,
        ];

        return view('admin.admin-detail', compact(
            'user',
            'attendanceRecord'
        ));
    }

    private function formatTime($value)
    {
        return $value
            ? Carbon::parse($value, 'UTC')->setTimezone('Asia/Tokyo')->format('H:i')
            : '';
    }
}
