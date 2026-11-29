<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // 勤怠登録画面
    public function create()
    {
        $user = auth()->user();
        $now = Carbon::now('Asia/Tokyo');

        $user->attendance_status = '勤務外';

        $formattedDate = $now->isoFormat('YYYY年M月D日(ddd)');
        $formattedTime = $now->format('H:i');

        return view('user.attendance-register', compact(
            'user',
            'formattedDate',
            'formattedTime'
        ));
    }

    // 勤怠一覧画面
    public function index(Request $request)
    {
        $date = Carbon::parse(
            $request->query('date', now('Asia/Tokyo')->toDateString()),
            'Asia/Tokyo'
        )->startOfMonth();

        $previousMonth = $date->copy()->subMonth()->format('Y-m-d');
        $nextMonth = $date->copy()->addMonth()->format('Y-m-d');

        $records = AttendanceRecord::where('user_id', auth()->id())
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

        return view('user.user-attendance-list', compact(
            'date',
            'previousMonth',
            'nextMonth',
            'formattedAttendanceRecords'
        ));
    }

    // 勤怠詳細画面
    public function show($id)
    {
        $user = auth()->user();

        $record = AttendanceRecord::with('breaks')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $date = Carbon::parse($record->date);

        $data = [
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
            'application' => null,
        ];

        return view('user.user-detail', compact('user', 'data'));
    }

    // UTCから日本時間への変換
    private function formatTime($value)
    {
        return $value
            ? Carbon::parse($value, 'UTC')->setTimezone('Asia/Tokyo')->format('H:i')
            : '';
    }
}