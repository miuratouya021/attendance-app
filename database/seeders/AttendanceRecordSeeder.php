<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AttendanceRecord;

class AttendanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // 全てのユーザーを取得
        $users = User::all();

        $dates = [
            // 11月分
            '2026-11-16',
            '2026-11-17',
            '2026-11-18',
            '2026-11-19',
            '2026-11-20',
            '2026-11-24',
            '2026-11-25',
            '2026-11-26',
            '2026-11-27',
            '2026-11-30',

            // 12月分
            '2026-12-01',
            '2026-12-02',
            '2026-12-03',
            '2026-12-04',
            '2026-12-07',
            '2026-12-08',
            '2026-12-09',
            '2026-12-10',
            '2026-12-11',
        ];

        // 各ユーザーに19日分の勤怠記録を作成
        foreach ($users as $user) {
            foreach ($dates as $date) {
                AttendanceRecord::create([
                    'user_id' => $user->id,
                    'date' => $date,
                    'clock_in' => '09:00:00',
                    'clock_out' => '18:00:00',
                    'comment' => null,
                ]);
            }
        }
    }
}