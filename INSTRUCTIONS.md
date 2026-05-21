# Estate Access System Instructions

This file explains how to install, run, log in, and navigate the system.

## Install
1. Install dependencies.
```bash
composer install
npm install
```

2. Create your environment file and app key.
```bash
cp .env.example .env
php artisan key:generate
```

3. Configure required `.env` values:
- `DB_*` (MySQL connection)
- `JWT_SECRET`
- `APP_URL` (use `http://127.0.0.1:8000`)

4. Run migrations.
```bash
php artisan migrate
```

5. Start the app.
```bash
npm run dev
php artisan serve
```

Open `http://127.0.0.1:8000/login`.

## Login
Use any account created in the database. Example accounts created earlier:
- `admin@example.com` / `password`
- `security@example.com` / `password`
- `resident@example.com` / `password`

If you need to create users manually:
```bash
php artisan tinker
>>> \App\Models\User::create([
... 'name' => 'Admin User',
... 'email' => 'admin@example.com',
... 'password' => \Illuminate\Support\Facades\Hash::make('password'),
... 'role' => 'admin',
... ]);
```

## Navigation
The login page redirects based on role:
- Admin: `/dashboard/admin`
- Security: `/dashboard/security`
- Resident: `/dashboard/resident`

On mobile, the sidebar collapses into a **Menu** button. Tap the overlay or press **Esc** to close.

## Roles and What They Do
### Resident
- Create visits and generate QR passes.
- Provide visitor name, phone, optional email, purpose, and expected time.
- The QR pass shows on screen and can be emailed to the visitor.

### Security
- Validate QR token or visit code.
- Approve a visit (security approval).
- Check in and check out visitors.
- Scanner supports camera QR scan, manual token, or visit code.

### Admin
- Approve or reject visits.
- Create users for all roles.
- Export visit logs to CSV.
- Analytics dashboard shows:
  - total residents
  - average visitors per day
  - total visits
  - peak hour
  - most active resident
  - weekly curve
  - security approvals

## Email (Gmail SMTP)
If you want QR emails:
1. Set Gmail SMTP in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your.email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_TIMEOUT=5
MAIL_FROM_ADDRESS="your.email@gmail.com"
MAIL_FROM_NAME="Estate Access"
```
2. Clear config cache:
```bash
php artisan config:clear
```
3. Enable GD so QR images render inline in Gmail:
- Open `C:\xampp\php\php.ini`
- Uncomment `extension=gd`
- Restart Apache (XAMPP)

If GD is off or SMTP fails, the system still generates the visit and shows the QR on-screen.

## What Runs What
- Laravel API + pages: `php artisan serve`
- Frontend assets: `npm run dev`
- Database: MySQL (configured via `DB_*`)

## Common Troubleshooting
- **401 Unauthorized**: log out and log in again; make sure you’re on `127.0.0.1`.
- **Invalid token**: token expired; re-login.
- **QR email not showing**: enable GD and ensure SMTP works.
