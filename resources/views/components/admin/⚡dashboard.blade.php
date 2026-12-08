<?php

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        $activityYear = now()->year;
        $activityStart = Carbon::create($activityYear, 1, 1)->startOfDay();
        $activityEnd = Carbon::create($activityYear, 12, 31)->endOfDay();
        $gridStart = $activityStart->copy()->startOfWeek(Carbon::MONDAY);

        $activityCounts = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.role', 'user')
            ->where('attendance.attended', 1)
            ->whereBetween('attendance.date', [$activityStart->toDateString(), $activityEnd->toDateString()])
            ->selectRaw('attendance.date, COUNT(DISTINCT attendance.user_id) as activity_count')
            ->groupBy('attendance.date')
            ->pluck('activity_count', 'date');

        $gymActivity = collect();
        $cursor = $gridStart->copy();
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
        $activityWeeks = ceil($gymActivity->count() / 7);

        $monthLabels = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($activityYear, $month, 1);
            $weekIndex = intdiv($gridStart->diffInDays($monthStart->copy()->startOfWeek(Carbon::MONDAY)), 7);
            $monthLabels[$weekIndex] = $monthStart->format('M');
        }

        $settings = \App\Models\SystemSetting::allGrouped();

        return [
            'memberCount' => User::where('role', 'user')->count(),
            'todayAttendance' => Attendance::where('date', now()->toDateString())->where('attended', 1)->whereHas('user', fn ($query) => $query->where('role', 'user'))->distinct('user_id')->count('user_id'),
            'users' => User::where('role', 'user')->latest('id')->take(8)->get(),
            'gymActivity' => $gymActivity,
            'activityMax' => $activityMax,
            'activityWeeks' => $activityWeeks,
            'activityYear' => $activityYear,
            'monthLabels' => $monthLabels,
            'systemColor' => $settings['system_color'] ?? '#1d4ed8',
        ];
    }
};
?>

<x-layouts.app>
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Gym operations and system overview.</p>
        </div>
        <a href="{{ route('admin.settings') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
            <i class="fa-solid fa-sliders mr-2"></i>Site administration
        </a>
    </div>

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Registered members</p>
            <p class="mt-2 text-3xl font-bold">{{ $memberCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Today's attendance</p>
            <p class="mt-2 text-3xl font-bold">{{ $todayAttendance }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">System status</p>
            <p class="mt-2 text-lg font-bold text-emerald-700">Operational</p>
        </div>
    </div>

    <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="flex items-center gap-2 font-bold"><i class="fa-solid fa-calendar-days" style="color:{{ $systemColor }}"></i>Gym Activity</h2>
            <span class="text-sm text-slate-500">{{ $activityYear }}</span>
        </div>

        @php $rgb = sscanf($systemColor, '#%02x%02x%02x'); @endphp
        <div class="overflow-x-auto pb-1">
            <div class="min-w-190">
                <div class="mb-2 ml-12 grid" style="grid-template-columns:repeat({{ $activityWeeks }}, minmax(12px, 1fr));">
                    @for($week = 0; $week < $activityWeeks; $week++)
                        <span class="text-[10px] text-slate-500">{{ $monthLabels[$week] ?? '' }}</span>
                    @endfor
                </div>

                <div class="flex gap-3">
                    <div class="grid h-28 w-9 shrink-0 grid-rows-7 text-[10px] text-slate-500">
                        <span></span><span class="flex items-center">Mon</span><span></span><span class="flex items-center">Wed</span><span></span><span class="flex items-center">Fri</span><span></span>
                    </div>
                    <div class="grid flex-1 gap-1" style="grid-template-columns:repeat({{ $activityWeeks }}, minmax(12px, 1fr));grid-template-rows:repeat(7, 14px);grid-auto-flow:column;">
                        @foreach($gymActivity as $day)
                            @php
                                $level = 0;
                                if ($day['count'] > 0) {
                                    $ratio = $day['count'] / $activityMax;
                                    $level = $ratio <= 0.25 ? 1 : ($ratio <= 0.5 ? 2 : ($ratio <= 0.75 ? 3 : 4));
                                }
                                $alphas = [0, 0.28, 0.48, 0.72, 1];
                                $background = $day['inYear']
                                    ? ($level === 0 ? '#eef2f7' : "rgba({$rgb[0]}, {$rgb[1]}, {$rgb[2]}, {$alphas[$level]})")
                                    : '#f8fafc';
                            @endphp
                            <div class="group relative cursor-pointer rounded-[3px] border border-slate-100/60 transition-transform duration-150 hover:z-20 hover:scale-150" style="background:{{ $background }}">
                                <div class="pointer-events-none absolute bottom-full left-1/2 mb-2 hidden w-max -translate-x-1/2 rounded-md bg-slate-900 px-2 py-1 text-[10px] text-white shadow-lg group-hover:block">{{ $day['label'] }} · {{ $day['count'] }} member{{ $day['count'] === 1 ? '' : 's' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-end gap-2 text-xs text-slate-500">
                    <span>Less</span>
                    @for($level = 0; $level <= 4; $level++)
                        @php
                            $alphas = [0, 0.28, 0.48, 0.72, 1];
                            $legendBackground = $level === 0 ? '#eef2f7' : "rgba({$rgb[0]}, {$rgb[1]}, {$rgb[2]}, {$alphas[$level]})";
                        @endphp
                        <span class="h-3 w-3 rounded-[3px]" style="background:{{ $legendBackground }}"></span>
                    @endfor
                    <span>More</span>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="mb-5 font-bold">Recent members</h2>
        @forelse($users as $user)
            <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-3">
                <div><p class="font-semibold">{{ $user->name }}</p><p class="text-xs text-slate-500">{{ $user->email }}</p></div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Member</span>
            </div>
        @empty
            <p class="rounded-lg border border-dashed p-8 text-center text-sm text-slate-400">No members registered.</p>
        @endforelse
    </section>
</x-layouts.app>