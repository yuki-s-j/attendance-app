<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AttendanceRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // スタッフ一覧画面
    public function index()
    {
        $users = User::where('admin_status', false)->get();

        return view('admin.staff-list', compact('users'));
    }

    // スタッフ別勤怠一覧画面
    public function show(Request $request, $id)
    {
        $user = User::where('admin_status', false)
            ->findOrFail($id);

        $date = Carbon::parse(
            $request->query('date', now('Asia/Tokyo')->toDateString()),
            'Asia/Tokyo'
        )->startOfMonth();

        $previousMonth = $date->copy()->subMonth()->toDateString();
        $nextMonth = $date->copy()->addMonth()->toDateString();

        $records = AttendanceRecord::where('user_id', $user->id)
            ->whereBetween('date', [
                $date->toDateString(),
                $date->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('date')
            ->get();

        $formattedAttendanceRecords = $records->map(function ($record) {
            return [
                'id' => $record->id,
                'date' => Carbon::parse($record->date)->isoFormat('MM/DD(ddd)'),
                'clock_in' => $this->formatTime($record->clock_in),
                'clock_out' => $this->formatTime($record->clock_out),
                'total_break_time' => null,
                'total_time' => null,
            ];
        });

        return view('admin.staff-attendance-list', compact(
            'user',
            'date',
            'previousMonth',
            'nextMonth',
            'formattedAttendanceRecords'
        ));
    }

    private function formatTime($value)
    {
        return $value
            ? Carbon::parse($value, 'UTC')->setTimezone('Asia/Tokyo')->format('H:i')
            : '';
    }
}
