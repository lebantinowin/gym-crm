<?php

use App\Models\Attendance;
use App\Models\User;
use App\Models\Workout;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        $user = auth()->user();
        $workouts = $user->workouts()->latest('date')->take(7)->get();
        $attendanceTotal = $user->attendances()->count();
        $attendancePresent = $user->attendances()->where('attended', 1)->count();

        $attendanceTrend = collect();
        $workoutTrend = collect();

        for ($offset = 6; $offset >= 0; $offset--) {
            $date = now()->subDays($offset)->toDateString();
            $attendanceTrend->push([
                'label' => now()->subDays($offset)->format('M d'),
                'value' => Attendance::where('date', $date)->where('attended', 1)->count(),
            ]);
            $workoutTrend->push([
                'label' => now()->subDays($offset)->format('M d'),
                'value' => Workout::where('date', $date)->count(),
            ]);
        }

        $activityYear = now()->year;
        $activityStart = Carbon::create($activityYear, 1, 1)->startOfDay();
        $activityEnd = Carbon::create($activityYear, 12, 31)->endOfDay();
        $activityGridStart = $activityStart->copy()->startOfWeek(Carbon::MONDAY);

        $activityCounts = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.role', 'user')
            ->where('attendance.attended', 1)
            ->whereBetween('attendance.date', [$activityStart->toDateString(), $activityEnd->toDateString()])
            ->selectRaw('attendance.date, COUNT(DISTINCT attendance.user_id) as activity_count')
            ->groupBy('attendance.date')
            ->pluck('activity_count', 'date');

        $gymActivity = collect();
        $cursor = $activityGridStart->copy();
        while ($cursor->lte($activityEnd->copy()->endOfWeek(Carbon::SUNDAY))) {
            $gymActivity->push([
                'date' => $cursor->toDateString(),
                'label' => $cursor->format('M d, Y'),
                'count' => (int) ($activityCounts[$cursor->toDateString()] ?? 0),
                'inYear' => $cursor->year === $activityYear,
            ]);
            $cursor->addDay();
        }

        $activityMax = max(1, (int) $gymActivity->max('count'));

        $monthLabels = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($activityYear, $month, 1);
            $weekIndex = intdiv($activityGridStart->diffInDays($monthStart->copy()->startOfWeek(Carbon::MONDAY)), 7);
            $monthLabels[$weekIndex] = $monthStart->format('M');
        }

        $settings = \App\Models\SystemSetting::allGrouped();
        $systemColor = $settings['system_color'] ?? '#1d4ed8';

        $recentActivity = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.role', 'user')
            ->where('attendance.attended', 1)
            ->orderByDesc('attendance.date')
            ->limit(7)
            ->get(['users.name', 'attendance.date']);

        $memberProfiles = User::where('role', 'user')->get(['gender', 'birth_date']);
        $maleCount = $memberProfiles->where('gender', 'male')->count();
        $femaleCount = $memberProfiles->where('gender', 'female')->count();
        $otherGenderCount = $memberProfiles->where('gender', 'other')->count();
        $unknownGenderCount = $memberProfiles->whereNull('gender')->count();

        $ageGroups = ['Under 18' => 0, '18–30' => 0, '31–45' => 0, '46+' => 0, 'Unknown' => 0];
        foreach ($memberProfiles as $member) {
            if (!$member->birth_date) {
                $ageGroups['Unknown']++;
                continue;
            }
            $age = $member->birth_date->age;
            if ($age < 18) $ageGroups['Under 18']++;
            elseif ($age <= 30) $ageGroups['18–30']++;
            elseif ($age <= 45) $ageGroups['31–45']++;
            else $ageGroups['46+']++;
        }

        return [
            'user' => $user,
            'workouts' => $workouts,
            'attendanceRate' => $attendanceTotal ? round($attendancePresent / $attendanceTotal * 100, 1) : 0,
            'memberCount' => User::where('role', 'user')->count(),
            'newMembers7Days' => User::where('role', 'user')->where('created_at', '>=', now()->subDays(7))->count(),
            'systemWorkoutCount' => Workout::count(),
            'todayAttendance' => Attendance::where('date', now()->toDateString())->where('attended', 1)->count(),
            'attendanceTrend' => $attendanceTrend,
            'workoutTrend' => $workoutTrend,
            'gymActivity' => $gymActivity,
            'activityMax' => $activityMax,
            'activityYear' => $activityYear,
            'monthLabels' => $monthLabels,
            'systemColor' => $systemColor,
            'recentActivity' => $recentActivity,
            'maleCount' => $maleCount,
            'femaleCount' => $femaleCount,
            'otherGenderCount' => $otherGenderCount,
            'unknownGenderCount' => $unknownGenderCount,
            'ageGroups' => $ageGroups,
        ];
    }
};
?>

<x-layouts.app>
    <div>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Operations Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Overview of members, attendance, and training activity.</p>
        </div>

        <div class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="mb-4 flex items-center justify-between"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid fa-users"></i></div><span class="flex items-center gap-1 text-xs font-semibold text-emerald-600"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Member indicator</span></div>
                <div class="grid grid-cols-2 divide-x divide-slate-200"><div><p class="text-sm text-slate-500">Members</p><p class="mt-1 text-2xl font-bold">{{ $memberCount }}</p></div><div class="pl-5"><p class="text-sm text-slate-500">New · 7 days</p><p class="mt-1 text-2xl font-bold">{{ $newMembers7Days }}</p></div></div>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid fa-calendar-check"></i></div><p class="text-sm text-slate-500">Today's attendance</p><p class="mt-1 text-2xl font-bold">{{ $todayAttendance }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid fa-dumbbell"></i></div><p class="text-sm text-slate-500">Training sessions</p><p class="mt-1 text-2xl font-bold">{{ $systemWorkoutCount }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid fa-chart-line"></i></div><p class="text-sm text-slate-500">Your attendance rate</p><p class="mt-1 text-2xl font-bold">{{ $attendanceRate }}%</p></div>
        </div>

        <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="flex items-center gap-2 font-bold"><i class="fa-solid fa-calendar-days" style="color:{{ $systemColor }}"></i>Gym Activity</h2>
                <span class="text-sm text-slate-500">{{ $activityYear }}</span>
            </div>
            @php $activityWeeks = ceil($gymActivity->count() / 7); $rgb = sscanf($systemColor, '#%02x%02x%02x'); @endphp
            <div class="overflow-x-auto pb-1">
                <div class="min-w-190">
                    <div class="mb-2 ml-12 grid" style="grid-template-columns:repeat({{ $activityWeeks }}, minmax(12px, 1fr));">
                        @for($week = 0; $week < $activityWeeks; $week++)<span class="text-[10px] text-slate-500">{{ $monthLabels[$week] ?? '' }}</span>@endfor
                    </div>
                    <div class="flex gap-3">
                        <div class="grid h-28 w-9 shrink-0 grid-rows-7 text-[10px] text-slate-500">
                            <span></span><span class="flex items-center">Mon</span><span></span><span class="flex items-center">Wed</span><span></span><span class="flex items-center">Fri</span><span></span>
                        </div>
                        <div class="grid flex-1 gap-1" style="grid-template-columns:repeat({{ $activityWeeks }}, minmax(12px, 1fr));grid-template-rows:repeat(7, 14px);grid-auto-flow:column;">
                            @foreach($gymActivity as $day)
                                @php
                                    $level = 0;
                                    if ($day['count'] > 0) { $ratio = $day['count'] / $activityMax; $level = $ratio <= 0.25 ? 1 : ($ratio <= 0.5 ? 2 : ($ratio <= 0.75 ? 3 : 4)); }
                                    $alphas = [0, 0.28, 0.48, 0.72, 1];
                                    $background = $day['inYear'] ? ($level === 0 ? '#eef2f7' : "rgba({$rgb[0]}, {$rgb[1]}, {$rgb[2]}, {$alphas[$level]})") : '#f8fafc';
                                @endphp
                                <div class="group relative cursor-pointer rounded-[3px] border border-slate-100/60 transition-transform duration-150 hover:z-20 hover:scale-150" style="background:{{ $background }}">
                                    <div class="pointer-events-none absolute bottom-full left-1/2 mb-2 hidden w-max -translate-x-1/2 rounded-md bg-slate-900 px-2 py-1 text-[10px] text-white shadow-lg group-hover:block">{{ $day['label'] }} · {{ $day['count'] }} member{{ $day['count'] === 1 ? '' : 's' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-3 flex items-center justify-end gap-2 text-xs text-slate-500"><span>Less</span>@for($level = 0; $level <= 4; $level++)@php $alphas = [0, 0.28, 0.48, 0.72, 1]; $legendBackground = $level === 0 ? '#eef2f7' : "rgba({$rgb[0]}, {$rgb[1]}, {$rgb[2]}, {$alphas[$level]})"; @endphp<span class="h-3 w-3 rounded-[3px]" style="background:{{ $legendBackground }}"></span>@endfor<span>More</span></div>
                </div>
            </div>
        </section>

        <div class="mb-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Attendance analytics</h2><span class="text-xs text-slate-500">Last 7 days</span></div>
                <div class="flex h-36 items-end gap-3">
                    @foreach($attendanceTrend as $day)
                        @php $height = $day['value'] > 0 ? max(12, min(100, $day['value'] * 12)) : 6; @endphp
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2"><span class="text-xs font-bold text-slate-600">{{ $day['value'] }}</span><div class="w-full max-w-10 rounded-t-md bg-slate-700" style="height: {{ $height }}%"></div><span class="text-[10px] text-slate-400">{{ $day['label'] }}</span></div>
                    @endforeach
                </div>
            </section>
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Workout analytics</h2><span class="text-xs text-slate-500">Last 7 days</span></div>
                <div class="flex h-36 items-end gap-3">
                    @foreach($workoutTrend as $day)
                        @php $height = $day['value'] > 0 ? max(12, min(100, $day['value'] * 12)) : 6; @endphp
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2"><span class="text-xs font-bold text-slate-600">{{ $day['value'] }}</span><div class="w-full max-w-10 rounded-t-md bg-blue-600" style="height: {{ $height }}%"></div><span class="text-[10px] text-slate-400">{{ $day['label'] }}</span></div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <section class="rounded-xl border border-slate-200 bg-white p-5 xl:col-span-2">
                <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Recent Activity</h2><a href="{{ route('attendance') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-900">View all</a></div>
                @forelse($recentActivity as $activity)
                    <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-100 p-4"><div><p class="font-semibold">{{ $activity->name }}</p><p class="mt-1 text-xs text-slate-500">Gym session completed</p></div><span class="text-sm font-bold text-slate-600">{{ \Illuminate\Support\Carbon::parse($activity->date)->format('M d, Y') }}</span></div>
                @empty
                    <p class="rounded-lg border border-dashed p-10 text-center text-sm text-slate-400">No recent customer activity.</p>
                @endforelse
            </section>
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="mb-5 font-bold">Quick actions</h2>
                <div class="space-y-3"><a href="{{ route('members') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50"><i class="fa-solid fa-user-plus w-5 text-slate-500"></i>Manage members</a><a href="{{ route('pos') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50"><i class="fa-solid fa-cash-register w-5 text-slate-500"></i>Open POS</a><a href="{{ route('attendance') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50"><i class="fa-solid fa-calendar-check w-5 text-slate-500"></i>Record attendance</a></div>
            </section>
        </div>

        @php
            $genderTotal = max(1, $maleCount + $femaleCount + $otherGenderCount + $unknownGenderCount);
            $malePct = round(($maleCount / $genderTotal) * 100, 1);
            $femalePct = round(($femaleCount / $genderTotal) * 100, 1);
            $otherPct = round(($otherGenderCount / $genderTotal) * 100, 1);
            $unknownGenderPct = round(($unknownGenderCount / $genderTotal) * 100, 1);

            $genderMaleEnd = $malePct;
            $genderFemaleEnd = $malePct + $femalePct;
            $genderOtherEnd = $genderFemaleEnd + $otherPct;

            $genderGradient = $genderTotal === 1
                ? 'conic-gradient(#1d4ed8 0 100%)'
                : "conic-gradient(#2563eb 0 {$genderMaleEnd}%, #ec4899 {$genderMaleEnd}% {$genderFemaleEnd}%, #8b5cf6 {$genderFemaleEnd}% {$genderOtherEnd}%, #cbd5e1 {$genderOtherEnd}% 100%)";

            $ageTotal = max(1, array_sum($ageGroups));
            $ageColors = ['#2563eb', '#14b8a6', '#f59e0b', '#ef4444', '#cbd5e1'];
            $ageStart = 0;
            $ageSegments = [];
            foreach (array_values($ageGroups) as $index => $count) {
                $pct = round(($count / $ageTotal) * 100, 1);
                $ageSegments[] = $ageColors[$index].' '.$ageStart.'% '.($ageStart + $pct).'%' ;
                $ageStart += $pct;
            }
            $ageGradient = 'conic-gradient('.implode(', ', $ageSegments).')';
        @endphp

        <div class="mb-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="mb-5 font-bold">Members by Gender</h2>
                <div class="flex items-center justify-center gap-8">
                    <div class="h-36 w-36 shrink-0 rounded-full border border-slate-100" style="background:{{ $genderGradient }}"></div>
                    <div class="space-y-2 text-sm">
                        <p class="flex items-center gap-2"><span class="h-3 w-3 rounded-sm bg-blue-600"></span><span class="text-slate-500">Male</span><strong class="ml-auto">{{ $maleCount }}</strong></p>
                        <p class="flex items-center gap-2"><span class="h-3 w-3 rounded-sm bg-pink-500"></span><span class="text-slate-500">Female</span><strong class="ml-auto">{{ $femaleCount }}</strong></p>
                        <p class="flex items-center gap-2"><span class="h-3 w-3 rounded-sm bg-violet-500"></span><span class="text-slate-500">Other</span><strong class="ml-auto">{{ $otherGenderCount }}</strong></p>
                        <p class="flex items-center gap-2"><span class="h-3 w-3 rounded-sm bg-slate-300"></span><span class="text-slate-500">Unknown</span><strong class="ml-auto">{{ $unknownGenderCount }}</strong></p>
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="mb-5 font-bold">Members by Age</h2>
                <div class="flex items-center justify-center gap-8">
                    <div class="h-36 w-36 shrink-0 rounded-full border border-slate-100" style="background:{{ $ageGradient }}"></div>
                    <div class="space-y-2 text-sm">
                        @foreach($ageGroups as $label => $count)
                            <p class="flex items-center gap-2"><span class="h-3 w-3 rounded-sm" style="background:{{ $ageColors[$loop->index] }}"></span><span class="text-slate-500">{{ $label }}</span><strong class="ml-auto">{{ $count }}</strong></p>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>