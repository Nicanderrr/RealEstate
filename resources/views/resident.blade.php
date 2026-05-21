<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Resident Dashboard</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-background">
        <div id="sidebar-overlay" class="sidebar-overlay"></div>
        <div id="sidebar-panel" class="sidebar-backdrop">
            <aside class="sidebar-panel">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Resident Console</span>
                    <span class="role-chip">Resident</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#overview"><span>Overview</span><span>01</span></a>
                    <a class="nav-link" href="#create"><span>Create Visit</span><span>02</span></a>
                    <a class="nav-link" href="#qr"><span>QR Pass</span><span>03</span></a>
                    <a class="nav-link" href="#upcoming"><span>Upcoming</span><span>04</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="resident-name-mobile" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn-mobile" class="logout-btn">Logout</button>
                </div>
            </aside>
        </div>
        <div class="app-shell">
            <aside class="app-sidebar">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Resident Console</span>
                    <span class="role-chip">Resident</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#overview"><span>Overview</span><span>01</span></a>
                    <a class="nav-link" href="#create"><span>Create Visit</span><span>02</span></a>
                    <a class="nav-link" href="#qr"><span>QR Pass</span><span>03</span></a>
                    <a class="nav-link" href="#upcoming"><span>Upcoming</span><span>04</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="resident-name" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn" class="logout-btn">Logout</button>
                </div>
            </aside>

            <div class="app-main">
                <header class="app-topbar">
                    <div>
                        <p class="panel-kicker">Resident Console</p>
                        <h1 class="headline">Visitor Pre-Registration</h1>
                        <p class="subheadline">Create passes, share QR codes, and keep your entry list tidy.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button id="sidebar-toggle" class="sidebar-toggle">Menu</button>
                        <button id="refresh-btn" class="action-btn">Refresh</button>
                    </div>
                </header>

                <main class="app-content">
                    <section id="overview" class="panel reveal-up">
                        <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
                            <div id="create" class="space-y-5">
                                <div>
                                    <p class="panel-kicker">Create Visit</p>
                                    <h2 class="panel-title">Generate QR Pass</h2>
                                    <p class="text-sm text-slate-400">Fill in visitor details and schedule their entry.</p>
                                </div>
                                <form id="visit-form" class="space-y-4">
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Visitor Name</label>
                                        <input
                                            type="text"
                                            name="visitor_name"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Visitor Phone</label>
                                        <input
                                            type="text"
                                            name="visitor_phone"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Visitor Email</label>
                                        <input
                                            type="email"
                                            name="visitor_email"
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                                            required
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Purpose</label>
                                        <input
                                            type="text"
                                            name="purpose"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Expected Time</label>
                                        <input
                                            type="datetime-local"
                                            name="expected_time"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-emerald-400 focus:outline-none"
                                        />
                                    </div>
                                    <button type="submit" class="accent-btn w-full rounded-2xl px-4 py-3 text-sm font-semibold">
                                        Generate QR Pass
                                    </button>
                                    <p id="visit-error" class="text-sm text-rose-400"></p>
                                </form>
                            </div>

                            <div id="qr" class="space-y-5">
                                <div>
                                    <p class="panel-kicker">Latest QR Pass</p>
                                    <h2 class="panel-title">Ready For The Gate</h2>
                                    <p class="text-sm text-slate-400">Share the QR with your visitor once created.</p>
                                </div>
                                <div id="qr-panel" class="flex flex-col items-center justify-center gap-4 rounded-2xl border border-dashed border-slate-700 p-6 text-center text-sm text-slate-400">
                                    Generate a visit to view the QR code.
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="upcoming" class="panel reveal-up reveal-delay-1">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="panel-kicker">Upcoming</p>
                                <h2 class="panel-title">Scheduled Visits</h2>
                            </div>
                            <span class="text-xs text-slate-400">Tap refresh after creating a new pass.</span>
                        </div>
                        <div class="mt-5 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="text-xs uppercase tracking-widest text-slate-500">
                                    <tr>
                                        <th class="py-3">Visitor</th>
                                        <th>Phone</th>
                                        <th>Purpose</th>
                                        <th>Expected</th>
                                        <th>Status</th>
                                        <th>Code</th>
                                    </tr>
                                </thead>
                                <tbody id="visits-body" class="text-slate-200"></tbody>
                            </table>
                        </div>
                    </section>
                </main>
            </div>
        </div>

        <script>
            const getCookie = (name) => {
                const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                return match ? decodeURIComponent(match[2]) : null;
            };
            const getToken = () => localStorage.getItem('estate_token') || getCookie('estate_token');
            const clearAuth = () => {
                localStorage.clear();
                document.cookie = 'estate_token=; Max-Age=0; path=/; SameSite=Lax';
            };
            const token = getToken();
            const user = JSON.parse(localStorage.getItem('estate_user') || '{}');
            const visitForm = document.getElementById('visit-form');
            const errorEl = document.getElementById('visit-error');
            const visitsBody = document.getElementById('visits-body');
            const qrPanel = document.getElementById('qr-panel');

            document.getElementById('resident-name').textContent = user?.name ? `Welcome, ${user.name}` : '';
            document.getElementById('resident-name-mobile').textContent = user?.name ? `Welcome, ${user.name}` : '';

            const authHeaders = () => ({
                'Content-Type': 'application/json',
            });

            const ensureAuth = () => {
                if (!getToken() || user?.role !== 'resident') window.location.href = '/login';
            };

            const loadVisits = async () => {
                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch('/api/v1/resident/visits', {
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                });
                if (!response.ok) return;
                const payload = await response.json();
                visitsBody.innerHTML = '';
                payload.data.data.forEach((visit) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="py-3">${visit.visitor.name}</td>
                        <td>${visit.visitor.phone}</td>
                        <td>${visit.purpose}</td>
                        <td>${new Date(visit.expected_time).toLocaleString()}</td>
                        <td><span class="rounded-full bg-slate-800 px-3 py-1 text-xs uppercase">${visit.status}</span></td>
                        <td>${visit.visit_code}</td>
                    `;
                    visitsBody.appendChild(row);
                });
            };

            visitForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                errorEl.textContent = '';
                const data = new FormData(visitForm);
                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch('/api/v1/resident/visits', {
                    method: 'POST',
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                    body: JSON.stringify({
                        visitor_name: data.get('visitor_name'),
                        visitor_phone: data.get('visitor_phone'),
                        visitor_email: data.get('visitor_email'),
                        purpose: data.get('purpose'),
                        expected_time: data.get('expected_time'),
                    }),
                });

                const payload = await response.json();
                if (!response.ok) {
                    errorEl.textContent = payload.message || 'Failed to create visit.';
                    return;
                }

                qrPanel.innerHTML = `
                    ${payload.qr_data_uri ? `<img src="${payload.qr_data_uri}" alt="QR Code" class="h-48 w-48 rounded-xl border border-slate-700 bg-white p-2" />` : ''}
                    <div class="text-sm text-slate-300">Visit Code: <strong>${payload.visit.visit_code}</strong></div>
                    <div class="text-xs text-slate-400 break-all">Token: ${payload.qr_token}</div>
                `;
                visitForm.reset();
                loadVisits();
            });

            document.getElementById('refresh-btn').addEventListener('click', loadVisits);
            document.getElementById('logout-btn').addEventListener('click', () => {
                clearAuth();
                window.location.href = '/login';
            });
            document.getElementById('logout-btn-mobile').addEventListener('click', () => {
                clearAuth();
                window.location.href = '/login';
            });

            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const sidebarPanel = document.getElementById('sidebar-panel');
            const closeSidebar = () => {
                sidebarOverlay.classList.remove('is-open');
                sidebarPanel.classList.remove('is-open');
            };
            const openSidebar = () => {
                sidebarOverlay.classList.add('is-open');
                sidebarPanel.classList.add('is-open');
            };
            sidebarToggle?.addEventListener('click', openSidebar);
            sidebarOverlay?.addEventListener('click', closeSidebar);
            sidebarPanel?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeSidebar();
            });

            ensureAuth();
            loadVisits();
        </script>
    </body>
</html>
