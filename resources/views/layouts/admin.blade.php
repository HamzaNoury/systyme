<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .sidebar-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; border-radius: 0.5rem; font-weight: 700; transition: all 0.2s; color: #4b5563; }
        .sidebar-link.active { background-color: #3b82f6; color: white; }
        .sidebar-link:not(.active):hover { background-color: #f3f4f6; }
        .icon { width: 1.5rem; height: 1.5rem; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white p-4 shadow-lg flex flex-col">
            <h1 class="text-2xl font-black text-center mb-10 text-gray-800">السيستم</h1>
            <nav class="flex flex-col gap-2">
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-14L4 7v10l8 4m0-14v10"></path></svg>
                    <span>المنتجات</span>
                </a>
                <a href="{{ route('admin.pixels.index') }}" class="sidebar-link {{ request()->routeIs('admin.pixels.*') ? 'active' : '' }}">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>البيكسلات</span>
                </a>
                <a href="{{ route('admin.domains.index') }}" class="sidebar-link {{ request()->routeIs('admin.domains.*') ? 'active' : '' }}">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2h8a2 2 0 002-2v-1a2 2 0 012-2h1.945M7.8 11.945l.242.585a1 1 0 001.916 0l.242-.585M12 12h.01M15.9 11.945l.242.585a1 1 0 001.916 0l.242-.585M5.56 16.182c.43.43 1.006.707 1.625.817m9.63 0c.619-.11 1.195-.387 1.625-.817M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>النطاقات</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>
