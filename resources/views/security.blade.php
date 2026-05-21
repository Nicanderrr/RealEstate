<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Security Dashboard</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-background">
        <div id="sidebar-overlay" class="sidebar-overlay"></div>
        <div id="sidebar-panel" class="sidebar-backdrop">
            <aside class="sidebar-panel">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Gate Control</span>
                    <span class="role-chip">Security</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#overview"><span>Overview</span><span>01</span></a>
                    <a class="nav-link" href="#scan"><span>Scan Pass</span><span>02</span></a>
                    <a class="nav-link" href="#result"><span>Result</span><span>03</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="security-name-mobile" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn-mobile" class="logout-btn">Logout</button>
                </div>
            </aside>
        </div>
        <div class="app-shell">
            <aside class="app-sidebar">
                <div class="brand-block">
                    <span class="brand-title">Estate Access</span>
                    <span class="panel-kicker">Gate Control</span>
                    <span class="role-chip">Security</span>
                </div>

                <nav class="nav-stack">
                    <a class="nav-link nav-active" href="#overview"><span>Overview</span><span>01</span></a>
                    <a class="nav-link" href="#scan"><span>Scan Pass</span><span>02</span></a>
                    <a class="nav-link" href="#result"><span>Result</span><span>03</span></a>
                </nav>

                <div class="sidebar-footer">
                    <div class="user-pill">
                        <span class="panel-kicker">Signed In</span>
                        <span id="security-name" class="text-sm text-slate-200"></span>
                    </div>
                    <button id="logout-btn" class="logout-btn">Logout</button>
                </div>
            </aside>

            <div class="app-main">
                <header class="app-topbar">
                    <div>
                        <p class="panel-kicker">Gate Control</p>
                        <h1 class="headline">Security Verification</h1>
                        <p class="subheadline">Validate tokens, check in visitors, and confirm departures.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button id="sidebar-toggle" class="sidebar-toggle">Menu</button>
                    </div>
                </header>

                <main class="app-content">
                    <section id="overview" class="panel reveal-up">
                        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                            <div id="scan" class="space-y-5">
                                <div>
                                    <p class="panel-kicker">Scan Or Enter Pass</p>
                                    <h2 class="panel-title">Verify Visitor</h2>
                                    <p class="text-sm text-slate-400">Paste the QR token or use the visit code.</p>
                                </div>
                                <form id="scan-form" class="space-y-4">
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">QR Token</label>
                                        <textarea
                                            name="qr_token"
                                            rows="4"
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-xs text-slate-100 focus:border-amber-400 focus:outline-none"
                                        ></textarea>
                                    </div>
                                    <div>
                                        <label class="text-xs uppercase tracking-wide text-slate-400">Visit Code</label>
                                        <input
                                            type="text"
                                            name="visit_code"
                                            class="mt-2 w-full rounded-2xl border border-slate-700 bg-slate-950/60 px-4 py-3 text-slate-100 focus:border-amber-400 focus:outline-none"
                                        />
                                    </div>
                                    <div class="rounded-2xl border border-slate-800/70 bg-slate-950/40 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <p class="text-xs uppercase tracking-widest text-slate-400">Live QR Scan</p>
                                            <div class="flex gap-2">
                                                <button id="scan-start" type="button" class="action-btn">Start Scan</button>
                                                <button id="scan-stop" type="button" class="action-btn">Stop</button>
                                            </div>
                                        </div>
                                        <p id="scan-status" class="mt-2 text-xs text-slate-400">Camera idle.</p>
                                        <div class="mt-3 overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/60">
                                            <video id="qr-video" class="h-48 w-full object-cover" muted playsinline></video>
                                        </div>
                                        <canvas id="qr-canvas" class="hidden"></canvas>
                                    </div>
                                    <div class="grid gap-3 md:grid-cols-3">
                                        <button data-action="validate" type="submit" class="action-btn">
                                            Validate
                                        </button>
                                        <button data-action="approve" type="submit" class="action-btn">
                                            Approve
                                        </button>
                                        <button data-action="check-in" type="submit" class="accent-btn rounded-2xl px-4 py-3 text-xs font-semibold uppercase tracking-widest text-slate-900">
                                            Check In
                                        </button>
                                        <button data-action="check-out" type="submit" class="action-btn">
                                            Check Out
                                        </button>
                                    </div>
                                    <p id="scan-error" class="text-sm text-rose-400"></p>
                                </form>
                            </div>

                            <div id="result" class="space-y-5">
                                <div>
                                    <p class="panel-kicker">Result</p>
                                    <h2 class="panel-title">Gate Status</h2>
                                    <p class="text-sm text-slate-400">The latest validation response will appear here.</p>
                                </div>
                                <div id="scan-result" class="rounded-2xl border border-dashed border-slate-700 p-6 text-sm text-slate-300">
                                    Awaiting scan...
                                </div>
                            </div>
                        </div>
                    </section>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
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
            document.getElementById('security-name').textContent = user?.name ? `Officer ${user.name}` : '';
            document.getElementById('security-name-mobile').textContent = user?.name ? `Officer ${user.name}` : '';

            const scanForm = document.getElementById('scan-form');
            const scanResult = document.getElementById('scan-result');
            const scanError = document.getElementById('scan-error');
            const scanStatus = document.getElementById('scan-status');
            const qrVideo = document.getElementById('qr-video');
            const qrCanvas = document.getElementById('qr-canvas');
            const scanStartBtn = document.getElementById('scan-start');
            const scanStopBtn = document.getElementById('scan-stop');
            const qrTokenField = scanForm.querySelector('textarea[name="qr_token"]');

            const authHeaders = () => ({
                'Content-Type': 'application/json',
            });

            const ensureAuth = () => {
                if (!getToken() || user?.role !== 'security') window.location.href = '/login';
            };

            let scanStream = null;
            let scanning = false;
            let detector = null;

            const stopScan = () => {
                scanning = false;
                if (scanStream) {
                    scanStream.getTracks().forEach((track) => track.stop());
                    scanStream = null;
                }
                qrVideo.srcObject = null;
                scanStatus.textContent = 'Camera idle.';
            };

            const scanWithCanvas = () => {
                if (!scanning || !window.jsQR) return;
                const context = qrCanvas.getContext('2d', { willReadFrequently: true });
                const width = qrVideo.videoWidth;
                const height = qrVideo.videoHeight;
                if (!width || !height) {
                    requestAnimationFrame(scanWithCanvas);
                    return;
                }
                qrCanvas.width = width;
                qrCanvas.height = height;
                context.drawImage(qrVideo, 0, 0, width, height);
                const imageData = context.getImageData(0, 0, width, height);
                const code = window.jsQR(imageData.data, width, height);
                if (code?.data) {
                    qrTokenField.value = code.data;
                    scanStatus.textContent = 'QR captured. You can validate or check in now.';
                    stopScan();
                    return;
                }
                requestAnimationFrame(scanWithCanvas);
            };

            const scanLoop = async () => {
                if (!scanning || !detector) return;
                try {
                    const barcodes = await detector.detect(qrVideo);
                    if (barcodes.length) {
                        qrTokenField.value = barcodes[0].rawValue;
                        scanStatus.textContent = 'QR captured. You can validate or check in now.';
                        stopScan();
                        return;
                    }
                } catch (error) {
                    scanStatus.textContent = 'Barcode detector failed. Switching to fallback scan.';
                    detector = null;
                    scanWithCanvas();
                    return;
                }
                requestAnimationFrame(scanLoop);
            };

            const startScan = async () => {
                try {
                    scanStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    qrVideo.srcObject = scanStream;
                    await qrVideo.play();
                    scanning = true;
                    scanStatus.textContent = 'Scanning... point the camera at the QR code.';
                    if ('BarcodeDetector' in window) {
                        detector = new BarcodeDetector({ formats: ['qr_code'] });
                        scanLoop();
                        return;
                    }
                    if (window.jsQR) {
                        scanWithCanvas();
                        return;
                    }
                    scanStatus.textContent = 'QR scanning not supported in this browser. Paste the token instead.';
                } catch (error) {
                    scanStatus.textContent = 'Camera access denied or unavailable.';
                    stopScan();
                }
            };

            scanStartBtn.addEventListener('click', startScan);
            scanStopBtn.addEventListener('click', stopScan);

            scanForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                scanError.textContent = '';
                const action = event.submitter?.dataset?.action || 'validate';
                const data = new FormData(scanForm);
                const payload = {
                    qr_token: data.get('qr_token') || null,
                    visit_code: data.get('visit_code') || null,
                };

                const endpointMap = {
                    validate: '/api/v1/security/visits/validate',
                    approve: '/api/v1/security/visits/approve',
                    'check-in': '/api/v1/security/visits/check-in',
                    'check-out': '/api/v1/security/visits/check-out',
                };

                const tokenValue = getToken();
                if (!tokenValue) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }

                const response = await fetch(endpointMap[action], {
                    method: 'POST',
                    headers: {
                        ...authHeaders(),
                        Authorization: `Bearer ${tokenValue}`,
                    },
                    body: JSON.stringify(payload),
                });

                if (response.status === 401) {
                    clearAuth();
                    window.location.href = '/login';
                    return;
                }

                const res = await response.json();
                if (!response.ok) {
                    scanError.textContent = res.message || 'Action failed.';
                    scanResult.innerHTML = `
                        <div class="text-xs uppercase tracking-widest text-rose-300">${res.message || 'Action failed.'}</div>
                    `;
                    return;
                }

                if (action === 'check-out') {
                    scanResult.innerHTML = `<div class="text-emerald-300">${res.message || 'Check-out complete.'}</div>`;
                    return;
                }

                if (action === 'approve') {
                    const visit = res.visit;
                    scanResult.innerHTML = `
                        <div class="text-xs uppercase tracking-widest text-emerald-300">${res.message || 'Approved.'}</div>
                        <div class="mt-3 text-lg font-semibold">${visit.visitor.name}</div>
                        <div class="mt-2 text-sm text-slate-400">
                            Purpose: ${visit.purpose}<br />
                            Expected: ${new Date(visit.expected_time).toLocaleString()}<br />
                            Status: ${visit.status}
                        </div>
                    `;
                    return;
                }

                if (action === 'check-in') {
                    const visit = res.visit;
                    scanResult.innerHTML = `
                        <div class="text-xs uppercase tracking-widest text-emerald-300">${res.message || 'Checked in.'}</div>
                        <div class="mt-3 text-lg font-semibold">${visit.visitor.name}</div>
                        <div class="mt-2 text-sm text-slate-400">
                            Purpose: ${visit.purpose}<br />
                            Expected: ${new Date(visit.expected_time).toLocaleString()}<br />
                            Status: ${visit.status}
                        </div>
                    `;
                    return;
                }

                const visit = res.visit;
                const color = res.ok ? 'text-emerald-300' : 'text-rose-300';
                const warning = res.flags?.rejected
                    ? 'Visit rejected. Do not allow entry.'
                    : res.flags?.expired
                      ? 'Visit expired. Do not allow entry.'
                      : res.flags?.pending
                        ? 'Pending approval. Ask admin/security to approve.'
                        : '';
                scanResult.innerHTML = `
                    <div class="text-xs uppercase tracking-widest ${color}">${res.status}</div>
                    ${warning ? `<div class="mt-2 text-xs text-rose-300 uppercase tracking-widest">${warning}</div>` : ''}
                    <div class="mt-3 text-lg font-semibold">${visit.visitor.name}</div>
                    <div class="mt-2 text-sm text-slate-400">
                        Purpose: ${visit.purpose}<br />
                        Expected: ${new Date(visit.expected_time).toLocaleString()}<br />
                        Status: ${visit.status}
                    </div>
                `;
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

            window.addEventListener('beforeunload', stopScan);

            ensureAuth();
        </script>
    </body>
</html>
