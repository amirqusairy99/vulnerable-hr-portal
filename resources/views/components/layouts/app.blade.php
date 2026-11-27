<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Northwind HR' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="flex min-h-screen">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-60 flex-col bg-navy text-white transform -translate-x-full lg:translate-x-0 transition-transform">
            <div class="flex h-[52px] shrink-0 items-center gap-2.5 border-b border-white/10 px-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-[5px] bg-primary text-sm font-semibold">N</span>
                <div class="leading-tight">
                    <div class="text-[14px] font-semibold tracking-tight">Northwind</div>
                    <div class="text-[10px] text-slate-muted">Holdings Sdn Bhd</div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-2 py-4">
                @include('partials.sidebar-nav')
            </nav>

            <div class="shrink-0 border-t border-white/10 px-4 py-3">
                @php $u = auth()->user(); @endphp
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-[12px] font-semibold text-white">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                    <div class="min-w-0 leading-tight">
                        <div class="truncate text-[12px] font-medium text-white">{{ $u->name }}</div>
                        <div class="truncate text-[10px] capitalize text-slate-muted">{{ $u->role }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

        <div class="flex min-h-screen w-full flex-col lg:pl-60">
            <header class="sticky top-0 z-20 flex h-[52px] shrink-0 items-center justify-between border-b border-line bg-surface px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle" type="button" class="nw-btn-secondary h-9 w-9 p-0 lg:hidden" aria-label="Toggle navigation">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>
                    <div class="relative hidden sm:block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-2.5 top-2.5 h-4 w-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m20 20-3-3" /></svg>
                        <input type="search" placeholder="Search employees, claims, leave…" class="nw-input w-56 pl-8 sm:w-64" aria-label="Global search">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" class="relative flex h-9 w-9 items-center justify-center rounded-control text-muted hover:bg-neutral-soft hover:text-ink" aria-label="Notifications">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17H9m7 0a2 2 0 0 0 2-2v-4a6 6 0 1 0-12 0v4a2 2 0 0 0 2 2m2 0a2 2 0 0 0 4 0" /></svg>
                        <span class="absolute right-2 top-1.5 h-2 w-2 rounded-full border-2 border-surface bg-danger"></span>
                    </button>
                    <span class="hidden h-5 w-px bg-line sm:block"></span>
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-control px-1.5 py-1 hover:bg-neutral-soft">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-soft text-[11px] font-semibold text-primary">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                            <span class="hidden text-left leading-tight sm:block">
                                <span class="block text-[12px] font-medium text-ink">{{ $u->name }}</span>
                                <span class="block text-[10px] text-muted">{{ $u->role === 'admin' ? 'HR Admin' : ($u->role === 'hr' ? 'HR Admin' : ucfirst($u->role)) }}</span>
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 9 6 6 6-6" /></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-1 w-48 rounded-control border border-line bg-surface py-1 shadow-md" style="display:none">
                            <div class="border-b border-line px-3 py-2">
                                <div class="truncate text-[12px] font-medium text-ink">{{ $u->name }}</div>
                                <div class="truncate text-[11px] text-muted">{{ $u->email }}</div>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-[13px] text-ink hover:bg-neutral-soft">My profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-3 py-2 text-left text-[13px] text-ink hover:bg-neutral-soft">Log out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-5 lg:px-6">
                <div class="mb-4">
                    <nav class="mb-2 flex items-center gap-1.5 text-[12px] text-muted" aria-label="Breadcrumb">
                        <span>Home</span>
                        @foreach ($breadcrumbs ?? [] as $crumb)
                            <span class="text-line">/</span>
                            <span @class(['font-medium text-ink' => $loop->last])>{{ $crumb }}</span>
                        @endforeach
                    </nav>

                    @if (isset($title))
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h1 class="text-[20px] font-semibold tracking-tight text-ink">{{ $title }}</h1>
                                @isset($subtitle)<p class="mt-0.5 text-[13px] text-muted">{{ $subtitle }}</p>@endisset
                            </div>
                            @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
                        </div>
                    @endif
                </div>

                @if (session('status'))
                    <div class="mb-4"><x-alert tone="success">{{ session('status') }}</x-alert></div>
                @endif
                @if ($errors->any())
                    <div class="mb-4"><x-alert tone="error">Please correct the errors below.</x-alert></div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggle = document.getElementById('sidebar-toggle');
            if (!toggle) return;
            function close() { sidebar.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); }
            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            });
            backdrop.addEventListener('click', close);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</body>
</html>
