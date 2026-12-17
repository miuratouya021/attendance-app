<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttendanceRecord;

class AttendanceController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();

        if ($user->admin_status) {
            abort(403);
        }
        $now = now();

        $attendanceRecord = AttendanceRecord::where('user_id', $user->id)->where('date', $now->format('Y-m-d'))->first();

        if (!$attendanceRecord) {
            $status = '勤務外';
        } elseif ($attendanceRecord->clock_out) {
            $status = '退勤済';
        } elseif ($attendanceRecord->breaks()->whereNull('break_out')->first()) {
            $status = '休憩中';
        } else {
            $status = '出勤中';
        }

        $formattedDate = $now->format('Y年m月d日');
        $formattedTime = $now->format('H:i');

        return view('user.attendance-register', [
            'formattedDate' => $formattedDate,
            'formattedTime' => $formattedTime,
            'user' => $user,
            'status' => $status,
        ]);
    }

    public function stamp(Request $request)
    {
        $user = $request->user();

        if ($user->admin_status) {
            abort(403);
        }
        $now = now();

        $attendanceRecord = AttendanceRecord::where('user_id', $user->id)->where('date', $now->format('Y-m-d'))->first();

        $action = $request->action;

        if ($action === 'clock_in' && !$attendanceRecord) {
            $attendanceRecord = AttendanceRecord::create([
                'user_id' => $user->id,
                'date' => $now->format('Y-m-d'),
                'clock_in' => $now->format('H:i:s'),
            ]);

        } elseif ($action === 'break_in' && $attendanceRecord) {

            AttendanceRecord::create([
                'user_id' => $user->id,
                'date' => $now->format('Y-m-d'),
            ]);
        }


        return redirect('/attendance');
    }
}