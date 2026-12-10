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

        #loginPassword::-ms-reveal,
        #loginPassword::-ms-clear { display: none; }
        #loginPassword::-webkit-credentials-auto-fill-button,
        #loginPassword::-webkit-textfield-decoration-container { display: none; }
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
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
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
                <a href="{{ route('dashboard') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-chart-line w-5 text-center"></i><span class="nav-label">Dashboard</span></a>
                <a href="{{ route('members') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('members') || request()->routeIs('admin.users') ? 'active' : '' }}"><i class="fa-solid fa-users w-5 text-center"></i><span class="nav-label">Members</span></a>
                <a href="{{ route('attendance') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('attendance') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check w-5 text-center"></i><span class="nav-label">Attendance</span></a>

                <p class="section-label sidebar-muted px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider">Operations</p>
                <a href="{{ route('pos') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('pos') ? 'active' : '' }}"><i class="fa-solid fa-cash-register w-5 text-center"></i><span class="nav-label">POS / Billing</span></a>
                <a href="{{ route('reports') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('reports') ? 'active' : '' }}"><i class="fa-solid fa-chart-pie w-5 text-center"></i><span class="nav-label">Reports</span></a>
                <a href="{{ route('recycle-bin') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('recycle-bin') ? 'active' : '' }}"><i class="fa-solid fa-trash-can-arrow-up w-5 text-center"></i><span class="nav-label">Recycle Bin</span></a>

                @if(auth()->user()->isAdmin())
                    <p class="section-label sidebar-muted px-3 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider">Administration</p>
                    <a href="{{ route('admin.settings') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fa-solid fa-sliders w-5 text-center"></i><span class="nav-label">Site Administration</span></a>
                @endif
            </nav>

            <div class="border-t border-white/15 p-3">
                <a href="{{ route('profile') }}" class="sidebar-nav-link nav-item flex items-center gap-3 rounded-lg px-3 py-2.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm font-bold text-white ring-1 ring-white/25">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="nav-label min-w-0"><p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p><p class="sidebar-muted text-xs">{{ ucfirst(auth()->user()->role) }}</p></div>
                </a>
                <button type="button" id="openLogoutModal" class="sidebar-nav-link nav-item flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm"><i class="fa-solid fa-arrow-right-from-bracket w-5 text-center" style="color:{{ $systemColor }}"></i><span class="nav-label">Sign out</span></button>
            </div>
        </aside>

        <div id="mainContent" class="ml-64 min-w-0 flex-1 transition-all duration-200">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                <div><p class="text-sm font-bold text-slate-900">{{ $systemName }}</p><p class="text-xs text-slate-500">Gym Management System</p></div>
                <a href="{{ route('notifications') }}" class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"><i class="fa-regular fa-bell"></i></a>
            </header>
            <main class="p-6">{{ $slot ?? '' }}</main>

            <div wire:loading.delay.shortest class="fixed inset-0 z-100 flex items-center justify-center bg-slate-950/15 backdrop-blur-[1px]">
                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-2xl">
                    <span class="gms-spinner h-5 w-5 rounded-full border-2 border-slate-200 border-t-slate-700"></span>
                    <div><p class="text-sm font-bold text-slate-900">Processing</p><p class="text-xs text-slate-500">Please wait...</p></div>
                </div>
            </div>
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

        @if(session('success') || session('error'))
            @php
                $actionMessage = session('success') ?: session('error');
                $actionSuccess = (bool) session('success');
            @endphp
            <div id="actionNoticeModal" class="fixed left-1/2 top-1/2 z-200 w-[calc(100%-2rem)] max-w-sm -translate-x-1/2 -translate-y-1/2 rounded-xl border border-slate-200 bg-white p-5 text-center shadow-2xl" role="alert">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $actionSuccess ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                        <i class="fa-solid {{ $actionSuccess ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                    </div>
                    <div class="min-w-0 flex-1"><p class="text-sm font-bold text-slate-900">{{ $actionSuccess ? 'Success' : 'Action failed' }}</p><p class="mt-1 text-sm text-slate-500">{{ $actionMessage }}</p></div>
                    <button type="button" id="closeActionNotice" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>
        @endif
    </div>
@else
    <main class="min-h-screen">{{ $slot ?? '' }}</main>
@endauth

<script>
(function () {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const button = document.getElementById('collapseSidebar');
    if (sidebar && button) {
        const saved = localStorage.getItem('gymSidebarCollapsed') === 'true';
        function apply(collapsed) {
            sidebar.classList.toggle('sidebar-collapsed', collapsed);
            sidebar.style.width = collapsed ? '72px' : '256px';
            if (main) main.style.marginLeft = collapsed ? '72px' : '256px';
            button.innerHTML = collapsed ? '<i class="fa-solid fa-angles-right text-sm"></i>' : '<i class="fa-solid fa-angles-left text-sm"></i>';
        }
        apply(saved);
        button.addEventListener('click', function () { const collapsed = !sidebar.classList.contains('sidebar-collapsed'); localStorage.setItem('gymSidebarCollapsed', String(collapsed)); apply(collapsed); });
    }

    const modal = document.getElementById('logoutModal');
    const openButton = document.getElementById('openLogoutModal');
    const cancelButton = document.getElementById('cancelLogoutModal');
    const logoutForm = document.getElementById('logoutForm');
    const confirmButton = document.getElementById('confirmLogout');
    const confirmLabel = document.getElementById('confirmLogoutLabel');

    if (!modal || !openButton || !cancelButton || !logoutForm || !confirmButton) return;

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    openButton.addEventListener('click', function () {
        confirmButton.disabled = false;
        confirmLabel.innerHTML = 'Sign out';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    cancelButton.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape') closeModal(); });

    logoutForm.addEventListener('submit', function () {
        confirmButton.disabled = true;
        confirmLabel.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Signing out...</span>';
    });

    const actionNotice = document.getElementById('actionNoticeModal');
    const closeActionNotice = document.getElementById('closeActionNotice');

    if (actionNotice) {
        const hideNotice = () => {
            actionNotice.style.opacity = '0';
            actionNotice.style.transform = 'translateY(-8px)';
            setTimeout(() => actionNotice.remove(), 180);
        };

        actionNotice.style.transition = 'opacity 180ms ease, transform 180ms ease';
        if (closeActionNotice) closeActionNotice.addEventListener('click', hideNotice);
        setTimeout(hideNotice, 3000);
    }
})();
</script>
@livewireScripts
</body>
</html>
