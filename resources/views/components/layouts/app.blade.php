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
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-60 flex-col border-r border-line bg-surface transform -translate-x-full lg:translate-x-0 transition-transform">
            <div class="flex h-14 shrink-0 items-center gap-2 border-b border-line px-4">
                <span class="flex h-8 w-8 items-center justify-center rounded-control bg-primary text-sm font-semibold text-white">N</span>
                <div class="leading-tight">
                    <div class="font-semibold text-ink">Northwind</div>
                    <div class="text-[11px] text-muted">Holdings Sdn Bhd</div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 text-sm">
                @include('partials.sidebar-nav')
            </nav>

            <div class="border-t border-line px-4 py-3 text-[11px] leading-relaxed text-muted">
                Northwind HR Portal<br>v1.0.0 · © {{ date('Y') }} Northwind Holdings Sdn Bhd
            </div>
        </aside>

        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/30 lg:hidden"></div>

        <div class="flex min-h-screen w-full flex-col lg:pl-60">
            <header class="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-line bg-surface px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle" type="button" class="nw-btn-secondary h-9 w-9 p-0 lg:hidden" aria-label="Toggle navigation">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>
                    <div class="relative hidden sm:block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-2.5 top-2 h-4 w-4 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m20 20-3-3" /></svg>
                        <input type="search" placeholder="Search" class="nw-input h-9 w-56 pl-8" aria-label="Search">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" class="nw-btn-secondary relative h-9 w-9 p-0" aria-label="Notifications">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17H9m7 0a2 2 0 0 0 2-2v-4a6 6 0 1 0-12 0v4a2 2 0 0 0 2 2m2 0a2 2 0 0 0 4 0" /></svg>
                    </button>
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-control px-2 py-1.5 hover:bg-neutral-soft">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-soft text-xs font-semibold text-primary">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="hidden text-left leading-tight sm:block">
                                <span class="block text-[13px] font-medium text-ink">{{ auth()->user()->name }}</span>
                                <span class="block text-[11px] capitalize text-muted">{{ auth()->user()->role }}</span>
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 9 6 6 6-6" /></svg>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-1 w-44 rounded-control border border-line bg-surface py-1 shadow-sm" style="display:none">
                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-ink hover:bg-neutral-soft">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-3 py-2 text-left text-sm text-ink hover:bg-neutral-soft">Log out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 lg:px-6">
                <nav class="mb-3 flex items-center gap-1.5 text-xs text-muted" aria-label="Breadcrumb">
                    <span>Home</span>
                    @foreach ($breadcrumbs ?? [] as $crumb)
                        <span class="text-line">/</span>
                        <span @class(['text-ink' => $loop->last])>{{ $crumb }}</span>
                    @endforeach
                </nav>

                @if (isset($title))
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
                        @isset($actions)<div class="flex items-center gap-2">{{ $actions }}</div>@endisset
                    </div>
                @endif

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
