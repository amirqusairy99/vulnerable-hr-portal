<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Northwind HR' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface">
    <div class="flex min-h-screen">
        <section class="relative hidden w-1/2 shrink-0 flex-col overflow-hidden bg-navy px-12 py-10 text-white lg:flex">
            <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.12]" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <pattern id="nw-grid" width="44" height="44" patternUnits="userSpaceOnUse">
                        <path d="M44 0H0V44" fill="none" stroke="#ffffff" stroke-width="1" />
                        <path d="M0 22h44M22 0v44" fill="none" stroke="#ffffff" stroke-width="0.5" opacity="0.5" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#nw-grid)" />
            </svg>

            <div class="relative z-10 flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-[5px] border border-white/20 bg-white/10 text-base font-semibold tracking-tight">N</span>
                <div class="leading-tight">
                    <div class="text-[15px] font-semibold tracking-tight">Northwind</div>
                    <div class="text-[11px] text-slate-muted">Holdings Sdn Bhd</div>
                </div>
            </div>

            <div class="relative z-10 my-auto max-w-md">
                <div class="mb-5 h-0.5 w-9 bg-primary"></div>
                <h2 class="text-2xl font-semibold leading-snug tracking-tight">Internal HR &amp; Operations Portal</h2>
                <p class="mt-3 text-[13px] leading-relaxed text-slate-muted">
                    Northwind Holdings Sdn Bhd — Internal HR &amp; Operations Portal. Authorised personnel only.
                </p>
            </div>

            <div class="relative z-10 flex items-end justify-between text-[11px] text-slate-muted">
                <div class="leading-relaxed">
                    <div class="mb-1 font-medium text-white/80">IT Helpdesk</div>
                    <div>ext. 1800 · it.helpdesk@northwind.test</div>
                    <div>Mon–Fri, 8:00am–5:00pm (MYT)</div>
                </div>
                <div class="text-right leading-relaxed">
                    <div>v1.0.0</div>
                    <div>© {{ date('Y') }} Northwind Holdings Sdn Bhd</div>
                </div>
            </div>
        </section>

        <section class="flex w-full items-center justify-center bg-surface px-6 py-12 lg:w-1/2 lg:px-14">
            <div class="w-full max-w-[380px]">
                <div class="mb-8 flex items-center gap-2 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-[5px] bg-primary text-sm font-semibold text-white">N</span>
                    <span class="text-[15px] font-semibold tracking-tight text-ink">Northwind</span>
                </div>

                {{ $slot }}
            </div>
        </section>
    </div>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.getAttribute('data-password-toggle'));
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                button.innerHTML = show
                    ? '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.2A10.6 10.6 0 0 1 12 4c5 0 9 4.5 10 8a12.7 12.7 0 0 1-2.2 3.9M6.2 6.3A12.6 12.6 0 0 0 2 12c1 3.5 5 8 10 8a10.7 10.7 0 0 0 3.8-.7" /></svg>'
                    : '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-8 10-8 10 8 10 8-3.5 8-10 8-10-8-10-8Z" /><circle cx="12" cy="12" r="3" /></svg>';
            });
        });
    </script>
</body>
</html>
