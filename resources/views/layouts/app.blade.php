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
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-slate-200 bg-white transition-all duration-200">
            <div class="flex h-16 items-center justify-between px-4">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
                    @if($systemLogo)
                        <img src="{{ asset('storage/'.$systemLogo) }}" class="h-9 w-9 rounded-lg object-contain" alt="Logo">
                    @else
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-white" style="background:{{ $systemColor }}"><i class="fa-solid fa-dumbbell"></i></div>
                    @endif
                    <div class="brand-name min-w-0"><p class="truncate text-sm font-bold text-slate-900">{{ $systemName }}</p><p class="text-[11px] text-slate-500">GMS · POS · CRM</p></div>
                </a>
                <button id="collapseSidebar" type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" title="Collapse sidebar"><i class="fa-solid fa-angles-left text-sm"></i></button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="section-label px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Management</p>
                <a href="{{ route('dashboard') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950 {{ request()->routeIs('dashboard') ? 'bg-slate-100 text-slate-950' : '' }}"><i class="fa-solid fa-chart-line w-5 text-center"></i><span class="nav-label">Dashboard</span></a>
                <a href="{{ route('members') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-users w-5 text-center"></i><span class="nav-label">Members</span></a>
                <a href="{{ route('attendance') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-calendar-check w-5 text-center"></i><span class="nav-label">Attendance</span></a>
                <a href="{{ route('workouts') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-dumbbell w-5 text-center"></i><span class="nav-label">Training</span></a>

                <p class="section-label px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Operations</p>
                <a href="{{ route('pos') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-cash-register w-5 text-center"></i><span class="nav-label">POS / Billing</span></a>
                <a href="{{ route('reports') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-chart-pie w-5 text-center"></i><span class="nav-label">Reports</span></a>
                <a href="{{ route('chat') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-headset w-5 text-center"></i><span class="nav-label">CRM Messages</span></a>
                <a href="{{ route('recycle-bin') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-trash-can-arrow-up w-5 text-center"></i><span class="nav-label">Recycle Bin</span></a>

                @if(auth()->user()->isAdmin())
                    <p class="section-label px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Administration</p>
                    <a href="{{ route('admin.users') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-user-shield w-5 text-center"></i><span class="nav-label">Users & Roles</span></a>
                    <a href="{{ route('admin.settings') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-950"><i class="fa-solid fa-sliders w-5 text-center"></i><span class="nav-label">Site Administration</span></a>
                @endif
            </nav>

            <div class="border-t border-slate-200 p-3">
                <a href="{{ route('profile') }}" class="nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-slate-100">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-700">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="nav-label min-w-0"><p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</p></div>
                </a>
                <button type="button" id="openLogoutModal" class="nav-item flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm text-slate-500 hover:bg-slate-100 hover:text-slate-900"><i class="fa-solid fa-arrow-right-from-bracket w-5 text-center" style="color:{{ $systemColor }}"></i><span class="nav-label">Sign out</span></button>
            </div>
        </aside>

        <div id="mainContent" class="ml-64 min-w-0 flex-1 transition-all duration-200">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                <div><p class="text-sm font-bold text-slate-900">{{ $systemName }}</p><p class="text-xs text-slate-500">Gym Management System</p></div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('notifications') }}" class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"><i class="fa-regular fa-bell"></i></a>
                </div>
            </header>
            <main class="p-6">{{ $slot ?? '' }}</main>
        </div>

        <div id="logoutModal" class="fixed inset-0 z-120 hidden items-center justify-center bg-slate-950/45 px-4 backdrop-blur-[2px]" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle">
            <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full" style="background:{{ $systemColor }}18;color:{{ $systemColor }}"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
                <h2 id="logoutModalTitle" class="mt-4 text-center text-lg font-bold text-slate-900">Sign Out Confirmation</h2>
                <p class="mt-2 text-center text-sm text-slate-500">Are you sure you want to log out of your session?</p>
                <div class="mt-6 flex gap-3">
                    <button type="button" id="cancelLogoutModal" class="flex-1 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-slate-100">Cancel</button>
                    <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="flex-1">@csrf<button id="confirmLogout" type="submit" class="flex h-full w-full items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-bold text-white disabled:cursor-wait disabled:opacity-75" style="background:{{ $systemColor }}"><span id="confirmLogoutLabel">Sign out</span></button></form>
                </div>
            </div>
        </div>

        <div id="actionNoticeModal" class="fixed left-1/2 top-1/2 z-200 w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 -translate-y-1/2 rounded-xl border border-slate-200 bg-white p-5 text-center shadow-2xl" role="alert">
            @if(session('success') || session('error'))
                @php
                    $actionMessage = session('success') ?: session('error');
                    $actionSuccess = (bool) session('success');
                @endphp
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $actionSuccess ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}"><i class="fa-solid {{ $actionSuccess ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i></div>
                    <div class="min-w-0 flex-1"><p class="text-sm font-bold text-slate-900">{{ $actionSuccess ? 'Success' : 'Action failed' }}</p><p class="mt-1 text-sm text-slate-500">{{ $actionMessage }}</p></div>
                    <button type="button" id="closeActionNotice" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
        </div>
    </div>
@endauth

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
})();

document.getElementById('openLogoutModal')?.addEventListener('click', function () {
    document.getElementById('confirmLogout').disabled = false;
    document.getElementById('confirmLogoutLabel').innerHTML = 'Sign out';
    document.getElementById('logoutModal').classList.remove('hidden');
    document.getElementById('logoutModal').classList.add('flex');
});

document.getElementById('cancelLogoutModal')?.addEventListener('click', function () {
    document.getElementById('logoutModal').classList.add('hidden');
    document.getElementById('logoutModal').classList.remove('flex');
});

document.getElementById('logoutModal')?.addEventListener('click', function (event) {
    if (event.target === document.getElementById('logoutModal')) {
        event.currentTarget.classList.add('hidden');
        event.currentTarget.classList.remove('flex');
    }
});

document.getElementById('logoutForm')?.addEventListener('submit', function () {
    document.getElementById('confirmLogout').disabled = true;
    document.getElementById('confirmLogoutLabel').innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Signing out...</span>';
});

const actionNotice = document.getElementById('actionNoticeModal');
if (actionNotice) {
    const hideNotice = () => {
        actionNotice.style.opacity = '0';
        actionNotice.style.transform = 'translateY(-8px)';
        setTimeout(() => actionNotice.remove(), 180);
    };
    actionNotice.style.transition = 'opacity 180ms ease, transform 180ms ease';
    document.getElementById('closeActionNotice')?.addEventListener('click', hideNotice);
    setTimeout(hideNotice, 3000);
}
</script>
@livewireScripts
</body>
</html>
