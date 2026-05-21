# Estate Access System

Estate Access is a Laravel app for resident visitor pre-registration, gate verification, and admin oversight.

**Quick Start**
1. Install dependencies.

```bash
composer install
npm install
```

2. Configure environment.

```bash
cp .env.example .env
php artisan key:generate
```

Set these in `.env`:
- `DB_*` for your MySQL database
- `JWT_SECRET` for auth tokens

3. Migrate and (optionally) seed.

```bash
php artisan migrate
php artisan db:seed
```

4. Build or run frontend assets.

```bash
npm run dev
```

5. Serve the app.

```bash
php artisan serve
```

Visit `http://localhost:8000/login`.

**Roles And Dashboards**
- Resident: `/dashboard/resident`
- Security: `/dashboard/security`
- Admin: `/dashboard/admin`

The login page redirects to the appropriate dashboard based on role.

**Getting An Admin Account**
If you seed, the default user is `test@example.com` with password `password` and role `resident`.
Promote a user to admin with tinker:

```bash
php artisan tinker
>>> \App\Models\User::where('email', 'test@example.com')->update(['role' => 'admin']);
```

**Core Flows**
Resident:
- Create visits, generate QR passes, and view upcoming visits.

Security:
- Validate QR token or visit code.
- Check in and check out visits.

Admin:
- Review and approve/reject visits.
- Create users for any role.
- Export visit logs to CSV.

**Email QR Setup (Gmail + Inline QR Images)**
1. Enable Gmail SMTP in `.env` (replace with your Gmail + app password):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your.email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your.email@gmail.com"
MAIL_FROM_NAME="Estate Access"
```

2. Enable the PHP GD extension so the QR renders inline in Gmail:
- Open `C:\xampp\php\php.ini`
- Find `;extension=gd` and remove the leading `;`
- Restart Apache in XAMPP

3. Verify GD is enabled:

```bash
php -m | Select-String -Pattern "^gd$"
```

If GD is disabled, the email still includes the QR as an attachment.

**CSV Export**
In the admin dashboard, click `Export CSV` to download the visit log.
API endpoint:
- `GET /api/v1/admin/visits/export`

Filters supported (query params):
- `status`
- `resident_id`
- `from` (YYYY-MM-DD)
- `to` (YYYY-MM-DD)

**API Summary**
Auth:
- `POST /api/v1/auth/login`
- `POST /api/v1/auth/register`
- `GET /api/v1/auth/me`

Resident:
- `GET /api/v1/resident/visits`
- `POST /api/v1/resident/visits`
- `GET /api/v1/resident/visits/{visit}`

Security:
- `POST /api/v1/security/visits/validate`
- `POST /api/v1/security/visits/check-in`
- `POST /api/v1/security/visits/check-out`

Admin:
- `GET /api/v1/admin/visits`
- `GET /api/v1/admin/visits/analytics`
- `GET /api/v1/admin/visits/export`
- `POST /api/v1/admin/visits/{visit}/approve`
- `POST /api/v1/admin/visits/{visit}/reject`
- `POST /api/v1/admin/users`
