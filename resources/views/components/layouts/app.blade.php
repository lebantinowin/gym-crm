<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Gym Management System' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-collapsed .nav-label, .sidebar-collapsed .brand-name, .sidebar-collapsed .section-label { display:none; }
        .sidebar-collapsed .nav-item { justify-content:center; }
        .sidebar-nav-link { color: rgba(255, 255, 255, 0.78); }
        .sidebar-nav-link:hover, .sidebar-nav-link.active { background: rgba(255, 255, 255, 0.16); color: #fff; }
        .sidebar-muted { color: rgba(255, 255, 255, 0.58); }
        @keyframes gms-spin { to { transform: rotate(360deg); } }
        .gms-spinner { animation: gms-spin .75s linear infinite; }
    </style>
</head>
@php
    $settings = [];
    try { $settings = \App\Models\SystemSetting::allGrouped(); } catch (Throwable $e) {}
    $systemName = $settings['system_name'] ?? 'Gym Management System';
    $systemColor = $settings['system_color'] ?? '#1d4ed8';
    $systemLogo = $settings['system_logo'] ?? '';
@endphp
<body class="min-h-screen bg-slate-100 text-slate-800">
@auth
    <div id="appShell" class="flex min-h-screen">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-black/10 shadow-xl transition-all duration-200" style="background-color: {{ $systemColor }}">
            <div class="flex h-16 items-center justify-between px-4">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    @if($systemLogo)
                        <img src="{{ asset('storage/'.$systemLogo) }}" class="h-9 w-9 rounded-lg bg-white/90 object-contain p-1" alt="Logo">
                    @else
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-white ring-1 ring-white/20"><i class="fa-solid fa-dumbbell"></i></div>
                    @endif
                    <div class="brand-name min-w-0"><p class="truncate text-sm font-bold text-white">{{ $systemName }}</p><p class="sidebar-muted text-[11px]">GMS · POS · CRM</p></div>
                </a>
                <button id="collapseSidebar" type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-white/80 hover:bg-white/15" title="Collapse sidebar"><i class="fa-solid fa-angles-left text-sm"></i></button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="section-label sidebar-muted px-3 pb-2 text-[11px] font-bold uppercase tracking-wider">Management</p>
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-chart-line w-5 text-center"></i><span class="nav-label">Dashboard</span></a>
                <a href="{{ route('members') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('members') || request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fa-solid fa-users w-5 text-center"></i><span class="nav-label">Members</span></a>
                <a href="{{ route('attendance') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('attendance') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check w-5 text-center"></i><span class="nav-label">Attendance</span></a>
                <a href="{{ route('workouts') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('workouts') ? 'active' : '' }}"><i class="fa-solid fa-dumbbell w-5 text-center"></i><span class="nav-label">Training</span></a>

                <p class="section-label sidebar-muted px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider">Operations</p>
                <a href="{{ route('pos') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('pos') ? 'active' : '' }}"><i class="fa-solid fa-cash-register w-5 text-center"></i><span class="nav-label">POS / Billing</span></a>
                <a href="{{ route('reports') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('reports') ? 'active' : '' }}"><i class="fa-solid fa-chart-pie w-5 text-center"></i><span class="nav-label">Reports</span></a>
                <a href="{{ route('chat') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('chat') ? 'active' : '' }}"><i class="fa-solid fa-headset w-5 text-center"></i><span class="nav-label">CRM Messages</span></a>

                @if(auth()->user()->isAdmin())
                    <p class="section-label sidebar-muted px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider">Administration</p>
                    <a href="{{ route('admin.users') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fa-solid fa-user-shield w-5 text-center"></i><span class="nav-label">Users & Roles</span></a>
                    <a href="{{ route('admin.settings') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fa-solid fa-sliders w-5 text-center"></i><span class="nav-label">Site Administration</span></a>
                @endif
            </nav>

            <div class="border-t border-white/15 p-3">
                <a href="{{ route('profile') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm font-bold text-white ring-1 ring-white/25">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="nav-label min-w-0"><p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p><p class="sidebar-muted text-xs">{{ ucfirst(auth()->user()->role) }}</p></div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf<button class="sidebar-nav-link nav-item flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm"><i class="fa-solid fa-arrow-right-from-bracket w-5 text-center"></i><span class="nav-label">Sign out</span></button></form>
            </div>
        </aside>

        <div id="mainContent" class="ml-64 min-w-0 flex-1 transition-all duration-200">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                <div><p class="text-sm font-bold text-slate-900">{{ $systemName }}</p><p class="text-xs text-slate-500">Gym Management System</p></div>
                <a href="{{ route('notifications') }}" class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"><i class="fa-regular fa-bell"></i></a>
            </header>
            <main class="p-6">{{ $slot ?? '' }}</main>
        </div>
    </div>
@else
    <main class="min-h-screen">{{ $slot ?? '' }}</main>
@endauth

<div x-data="{ open: false }" x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30" style="display: none;">
    <div class="flex flex-col items-center justify-center rounded-lg bg-white p-4 text-center shadow-lg">
        <div class="gms-spinner mb-2 h-10 w-10 rounded-full border-4 border-t-transparent border-blue-500"></div>
        <p class="text-sm font-semibold text-slate-700">Processing, please wait...</p>
    </div>
</div>

<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const button = document.getElementById('collapseSidebar');
    if (!sidebar || !button) return;
    const saved = localStorage.getItem('gymSidebarCollapsed') === 'true';
    function apply(collapsed) {
        sidebar.classList.toggle('sidebar-collapsed', collapsed);
        sidebar.style.width = collapsed ? '72px' : '256px';
        if (main) main.style.marginLeft = collapsed ? '72px' : '256px';
        button.innerHTML = collapsed ? '<i class="fa-solid fa-angles-right text-sm"></i>' : '<i class="fa-solid fa-angles-left text-sm"></i>';
    }
    apply(saved);
    button.addEventListener('click', function () { const collapsed = !sidebar.classList.contains('sidebar-collapsed'); localStorage.setItem('gymSidebarCollapsed', String(collapsed)); apply(collapsed); });
    window.addEventListener('system-settings-updated', function () { window.location.reload(); });
    document.addEventListener('livewire:init', function () {
        Livewire.on('system-settings-updated', function () { window.location.reload(); });
    });
})();

document.addEventListener('livewire:load', function () {
    Livewire.on('startLoading', () => { document.querySelector('[x-data]').__x.$data.open = true; });
    Livewire.on('stopLoading', () => { document.querySelector('[x-data]').__x.$data.open = false; });
});
</script>
@livewireScripts

<div wire:loading.delay.shortest class="fixed inset-0 z-100 flex items-center justify-center bg-slate-950/15 backdrop-blur-[1px]">
    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-2xl">
        <span class="gms-spinner h-5 w-5 rounded-full border-2 border-slate-200 border-t-slate-700"></span>
        <div>
            <p class="text-sm font-bold text-slate-900">Processing</p>
            <p class="text-xs text-slate-500">Please wait...</p>
        </div>
    </div>
</div>
</body>
</html>
