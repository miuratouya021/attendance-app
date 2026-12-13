<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AttendanceRecord;
use App\Models\AttendanceBreak;

class BreakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 全ての勤怠記録を取得
        $attendanceRecords = AttendanceRecord::all();

        // 各勤怠記録に1件ずつ休憩記録を作成
        foreach ($attendanceRecords as $attendanceRecord) {
            AttendanceBreak::create([
                'attendance_record_id' => $attendanceRecord->id,
                'break_in' => '12:00:00',
                'break_out' => '13:00:00',
            ]);
        }
    }
}
