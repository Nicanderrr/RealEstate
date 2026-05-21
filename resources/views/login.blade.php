<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Estate Access | Login</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 text-slate-100">
        <div class="min-h-screen flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-lg rounded-3xl border border-slate-700/60 bg-slate-900/70 p-8 shadow-xl">
                <div class="mb-6">
                    <p class="text-xs uppercase tracking-[0.2em] text-emerald-300">Estate Access</p>
                    <h1 class="mt-2 text-3xl font-semibold">Secure Entry Console</h1>
                    <p class="mt-2 text-sm text-slate-300">
                        Sign in to manage visitors, security checks, and audit logs.
                    </p>
                </div>

                <form id="login-form" class="space-y-4">
                    <div>
                        <label class="text-xs uppercase tracking-wide text-slate-400">Email</label>
                        <input
                            type="email"
                            name="email"
                            required
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                        />
                    </div>
                    <div>
                        <label class="text-xs uppercase tracking-wide text-slate-400">Password</label>
                        <input
                            type="password"
                            name="password"
                            required
                            class="mt-2 w-full rounded-xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                        />
                    </div>
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-400/90 px-4 py-3 text-sm font-semibold text-slate-900 hover:bg-emerald-300"
                    >
                        Sign In
                    </button>
                    <p id="login-error" class="text-sm text-rose-400"></p>
                </form>
            </div>
        </div>

        <script>
            const form = document.getElementById('login-form');
            const errorEl = document.getElementById('login-error');
            const setCookie = (name, value) => {
                document.cookie = `${name}=${encodeURIComponent(value)}; path=/; SameSite=Lax`;
            };

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                errorEl.textContent = '';
                const data = new FormData(form);

                const response = await fetch('/api/v1/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: data.get('email'),
                        password: data.get('password'),
                    }),
                });

                const payload = await response.json();
                if (!response.ok) {
                    errorEl.textContent = payload.message || 'Login failed.';
                    return;
                }

                localStorage.setItem('estate_token', payload.token);
                localStorage.setItem('estate_user', JSON.stringify(payload.user));
                setCookie('estate_token', payload.token);

                const role = payload.user.role;
                const redirectMap = {
                    admin: '/dashboard/admin',
                    security: '/dashboard/security',
                    resident: '/dashboard/resident',
                };

                window.location.href = redirectMap[role] || '/dashboard/resident';
            });
        </script>
    </body>
</html>
