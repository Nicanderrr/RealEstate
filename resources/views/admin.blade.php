<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Admin Dashboard</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-background">
        <div id="sidebar-overlay" class="sidebar-overlay"></div>
        <div id="sidebar-panel" class="sidebar-backdrop">
            <aside class="sidebar-panel">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Admin Control</span>
                    <span class="role-chip">Administrator</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#dashboard"><span>Dashboard</span><span>01</span></a>
                    <a class="nav-link" href="#visits"><span>Visitor Logs</span><span>02</span></a>
                    <a class="nav-link" href="#users"><span>Add Users</span><span>03</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="admin-name-mobile" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn-mobile" class="logout-btn">Logout</button>
                </div>
            </aside>
        </div>
        <div class="app-shell">
            <aside class="app-sidebar">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Admin Control</span>
                    <span class="role-chip">Administrator</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#dashboard"><span>Dashboard</span><span>01</span></a>
                    <a class="nav-link" href="#visits"><span>Visitor Logs</span><span>02</span></a>
                    <a class="nav-link" href="#users"><span>Add Users</span><span>03</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="admin-name" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn" class="logout-btn">Logout</button>
                </div>
            </aside>

            <div class="app-main">
                <header class="app-topbar">
                    <div>
                        <p class="panel-kicker">Admin Control</p>
                        <h1 class="headline">Estate Oversight</h1>
                        <p class="subheadline">Monitor approvals, visitor activity, and resident access patterns.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button id="sidebar-toggle" class="sidebar-toggle">Menu</button>
                        <button id="export-btn" class="action-btn">Export CSV</button>
                        <button id="refresh-btn" class="action-btn">Refresh</button>
                    </div>
                </header>

                <main class="app-content">
                    <section id="dashboard" class="panel reveal-up">
                        <div class="space-y-5">
                            <div>
                                <p class="panel-kicker">Analytics</p>
                                <h2 class="panel-title">Last 30 Days</h2>
                                <p class="text-sm text-slate-400">Track peaks and overall visitor flow.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-800/70 bg-slate-950/40 p-4">
                                <button data-range="7" class="action-btn">Last 7</button>
                                <button data-range="30" class="action-btn">Last 30</button>
                                <button data-range="90" class="action-btn">Last 90</button>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
                                    <span>Custom</span>
                                    <input id="range-from" type="date" class="rounded-xl border border-slate-700 bg-slate-950/60 px-3 py-2 text-slate-100" />
                                    <input id="range-to" type="date" class="rounded-xl border border-slate-700 bg-slate-950/60 px-3 py-2 text-slate-100" />
                                    <button id="range-apply" class="action-btn">Apply</button>
                                </div>
                            </div>
                            <div id="kpi-cards" class="grid gap-4 md:grid-cols-3"></div>
                            <div class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
                                <div class="rounded-2xl border border-slate-800/70 bg-slate-950/40 p-4">
                                    <p class="panel-kicker">Most Visited Weeks</p>
                                    <div id="weekly-chart" class="mt-3 text-xs text-slate-400">Loading...</div>
                                </div>
                                <div class="rounded-2xl border border-slate-800/70 bg-slate-950/40 p-4">
                                    <p class="panel-kicker">Security Approvals</p>
                                    <div id="security-approvals" class="mt-3 space-y-3 text-sm text-slate-300"></div>
                                </div>
                            </div>
                            <div class="rounded-2xl border border-slate-800/70 bg-slate-950/40 p-4 text-xs text-slate-400">
                                Refresh the dashboard after approvals to keep metrics current.
                            </div>
                        </div>
                    </section>

                    <section id="users" class="panel reveal-up reveal-delay-1">
                        <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
                            <div class="space-y-5">
                                <div>
                                    <p class="panel-kicker">User Controls</p>
                                    <h2 class="panel-title">Create User</h2>
                                    <p class="text-sm text-slate-400">Invite admins, security staff, or residents to the system.</p>
                                </div>
                                <form id="user-form" class="space-y-4">
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Name</label>
                                        <input
                                            type="text"
                                            name="name"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-sky-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Email</label>
                                        <input
                                            type="email"
                                            name="email"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-sky-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Password</label>
                                        <input
                                            type="password"
                                            name="password"
                                            required
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-sky-400 focus:outline-none"
                                        />
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Role</label>
                                        <select
                                            name="role"
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-sky-400 focus:outline-none"
                                        >
                                            <option value="resident">Resident</option>
                                            <option value="security">Security</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Estate ID (optional)</label>
                                        <input
                                            type="number"
                                            name="estate_id"
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-sky-400 focus:outline-none"
                                        />
                                    </div>
                                    <button type="submit" class="accent-btn w-full rounded-2xl px-4 py-3 text-sm font-semibold">
                                        Create User
                                    </button>
                                    <p id="user-error" class="text-sm text-rose-400"></p>
                                    <p id="user-success" class="text-sm text-emerald-300"></p>
                                </form>
                            </div>
                            <div class="rounded-2xl border border-slate-800/70 bg-slate-950/40 p-6 text-sm text-slate-400">
                                <p class="panel-kicker">Tips</p>
                                <h3 class="mt-2 text-base font-semibold text-slate-200">Role Guidance</h3>
                                <ul class="mt-3 space-y-2">
                                    <li>Residents can create visitor passes.</li>
                                    <li>Security validates QR codes and checks visitors in/out.</li>
                                    <li>Admins oversee all activity and analytics.</li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <section id="visits" class="panel reveal-up reveal-delay-2">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="panel-kicker">Visitor Logs</p>
                                <h2 class="panel-title">Pending Approvals</h2>
                            </div>
                            <div class="text-xs text-slate-400">
                                Use the actions column to approve or reject visits.
                            </div>
                        </div>
                        <div class="mt-5 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="text-xs uppercase tracking-widest text-slate-500">
                                    <tr>
                                        <th class="py-3">Visitor</th>
                                        <th>Resident</th>
                                        <th>Security</th>
                                        <th>Expected</th>
                                        <th>Status</th>
                                        <th>Actions</th>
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
            document.getElementById('admin-name').textContent = user?.name ? `Admin ${user.name}` : '';
            document.getElementById('admin-name-mobile').textContent = user?.name ? `Admin ${user.name}` : '';

            const authHeaders = () => ({
                'Content-Type': 'application/json',
            });

            const ensureAuth = () => {
                if (!getToken() || user?.role !== 'admin') window.location.href = '/login';
            };

            const rangeButtons = document.querySelectorAll('[data-range]');
            const rangeFrom = document.getElementById('range-from');
            const rangeTo = document.getElementById('range-to');
            const rangeApply = document.getElementById('range-apply');

            const today = new Date();
            const formatDate = (date) => date.toISOString().slice(0, 10);
            const state = {
                from: formatDate(new Date(today.getTime() - 29 * 86400000)),
                to: formatDate(today),
            };

            const updateRangeInputs = () => {
                rangeFrom.value = state.from;
                rangeTo.value = state.to;
            };

            const loadVisits = async () => {
                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch('/api/v1/admin/visits', {
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                });
                if (!response.ok) return;
                const payload = await response.json();
                const body = document.getElementById('visits-body');
                body.innerHTML = '';
                payload.data.data.forEach((visit) => {
                    const row = document.createElement('tr');
                    const securityName = visit.access_log?.security?.name || '—';
                    row.innerHTML = `
                        <td class="py-3">${visit.visitor.name}</td>
                        <td>${visit.resident.name}</td>
                        <td>${securityName}</td>
                        <td>${new Date(visit.expected_time).toLocaleString()}</td>
                        <td><span class="rounded-full bg-slate-800 px-3 py-1 text-xs uppercase">${visit.status}</span></td>
                        <td class="flex flex-wrap gap-2 py-3">
                            <button data-id="${visit.id}" data-action="approve" class="rounded-full bg-emerald-400/90 px-3 py-1 text-xs text-slate-900">Approve</button>
                            <button data-id="${visit.id}" data-action="reject" class="rounded-full border border-rose-400/80 px-3 py-1 text-xs text-rose-200">Reject</button>
                        </td>
                    `;
                    body.appendChild(row);
                });
            };

            const loadAnalytics = async () => {
                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const query = new URLSearchParams({ from: state.from, to: state.to }).toString();
                const response = await fetch(`/api/v1/admin/visits/analytics?${query}`, {
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                });
                if (!response.ok) {
                    document.getElementById('weekly-chart').textContent = `Failed to load analytics (${response.status}).`;
                    document.getElementById('kpi-cards').innerHTML = '<div class="text-xs text-slate-400">No analytics available.</div>';
                    document.getElementById('security-approvals').innerHTML = '<div class="text-xs text-slate-400">No approvals data.</div>';
                    return;
                }
                const payload = await response.json();
                const kpi = document.getElementById('kpi-cards');
                const visitsPerDay = payload.visits_per_day || [];
                const totalVisits = visitsPerDay.reduce((sum, item) => sum + item.total, 0);
                const topResident = payload.top_resident || null;
                kpi.innerHTML = `
                    <div class="rounded-2xl border border-slate-700 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Total Residents</p>
                        <p class="mt-2 text-2xl font-semibold">${payload.total_residents ?? 0}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-700 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Avg Visitors / Day</p>
                        <p class="mt-2 text-2xl font-semibold">${payload.avg_visitors_per_day ?? 0}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-700 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Total Visits</p>
                        <p class="mt-2 text-2xl font-semibold">${totalVisits}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-700 p-4">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Peak Hour</p>
                        <p class="mt-2 text-2xl font-semibold">${payload.peak_hours?.[0] ? payload.peak_hours[0].hour + ':00' : 'N/A'}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-700 p-4 md:col-span-2">
                        <p class="text-xs uppercase tracking-widest text-slate-500">Most Active Resident</p>
                        <p class="mt-2 text-lg font-semibold">
                            ${topResident ? `${topResident.name} (${topResident.total} visits)` : 'N/A'}
                        </p>
                        <p class="text-xs text-slate-400">${topResident?.email || ''}</p>
                    </div>
                `;

                const weekly = document.getElementById('weekly-chart');
                const weeklyData = payload.weekly_counts || [];
                if (!weeklyData.length) {
                    weekly.textContent = 'No data yet.';
                } else {
                    const totals = weeklyData.map((row) => row.total);
                    const max = Math.max(...totals, 1);
                    const width = 520;
                    const height = 160;
                    const points = totals
                        .map((value, index) => {
                            const x = (width / (totals.length - 1 || 1)) * index;
                            const y = height - (value / max) * (height - 20) - 10;
                            return `${x},${y}`;
                        })
                        .join(' ');
                    weekly.innerHTML = `
                        <svg viewBox="0 0 ${width} ${height}" class="w-full">
                            <defs>
                                <linearGradient id="weeklyGlow" x1="0" x2="1" y1="0" y2="0">
                                    <stop offset="0%" stop-color="#38bdf8" />
                                    <stop offset="100%" stop-color="#818cf8" />
                                </linearGradient>
                            </defs>
                            <polyline points="${points}" fill="none" stroke="url(#weeklyGlow)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="${points.split(' ').slice(-1)[0].split(',')[0]}" cy="${points.split(' ').slice(-1)[0].split(',')[1]}" r="5" fill="#38bdf8" />
                        </svg>
                        <div class="mt-2 text-xs text-slate-400">
                            Weeks tracked: ${weeklyData.length} · Peak week: ${Math.max(...totals)}
                        </div>
                    `;
                }

                const approvals = document.getElementById('security-approvals');
                if (!payload.security_approvals || !payload.security_approvals.length) {
                    approvals.innerHTML = '<div class="text-xs text-slate-400">No approvals yet.</div>';
                } else {
                    approvals.innerHTML = payload.security_approvals
                        .map((row) => `
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="text-slate-200">${row.security || 'Security'} approved ${row.visitor || 'Visitor'}</div>
                                    <div class="text-xs text-slate-400">Resident: ${row.resident || 'N/A'}</div>
                                </div>
                                <div class="text-xs text-slate-500">${row.check_in || ''}</div>
                            </div>
                        `)
                        .join('');
                }
            };

            document.getElementById('refresh-btn').addEventListener('click', () => {
                loadVisits();
                loadAnalytics();
            });

            rangeButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const days = parseInt(button.dataset.range, 10);
                    const start = new Date();
                    start.setDate(start.getDate() - (days - 1));
                    state.from = formatDate(start);
                    state.to = formatDate(new Date());
                    updateRangeInputs();
                    loadAnalytics();
                });
            });

            rangeApply.addEventListener('click', () => {
                if (!rangeFrom.value || !rangeTo.value) return;
                state.from = rangeFrom.value;
                state.to = rangeTo.value;
                loadAnalytics();
            });
            document.getElementById('export-btn').addEventListener('click', async () => {
                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch('/api/v1/admin/visits/export', {
                    headers: { Authorization: `Bearer ${tokenValue}` },
                });
                if (!response.ok) return;
                const blob = await response.blob();
                const disposition = response.headers.get('Content-Disposition') || '';
                const match = disposition.match(/filename="?([^";]+)"?/i);
                const fallbackDate = new Date().toISOString().slice(0, 10);
                const filename = match?.[1] || `visit-logs-${fallbackDate}.csv`;
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.URL.revokeObjectURL(url);
            });
            document.getElementById('visits-body').addEventListener('click', async (event) => {
                const action = event.target.dataset.action;
                const id = event.target.dataset.id;
                if (!action || !id) return;

                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch(`/api/v1/admin/visits/${id}/${action}`, {
                    method: 'POST',
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                });
                if (response.ok) {
                    loadVisits();
                }
            });

            document.getElementById('user-form').addEventListener('submit', async (event) => {
                event.preventDefault();
                const form = event.target;
                const data = new FormData(form);
                document.getElementById('user-error').textContent = '';
                document.getElementById('user-success').textContent = '';

                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }
                const response = await fetch('/api/v1/admin/users', {
                    method: 'POST',
                    headers: { ...authHeaders(), Authorization: `Bearer ${tokenValue}` },
                    body: JSON.stringify({
                        name: data.get('name'),
                        email: data.get('email'),
                        password: data.get('password'),
                        role: data.get('role'),
                        estate_id: data.get('estate_id') || null,
                    }),
                });

                const payload = await response.json();
                if (!response.ok) {
                    document.getElementById('user-error').textContent = payload.message || 'Failed to create user.';
                    return;
                }

                document.getElementById('user-success').textContent = 'User created successfully.';
                form.reset();
            });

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
            updateRangeInputs();
            loadVisits();
            loadAnalytics();
        </script>
    </body>
</html>
