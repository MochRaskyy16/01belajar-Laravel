# Task Checklist — TempChat

Progress: 100%

---

### 1. Project Setup & Configuration

- [x] ✅ Tambahkan `stevebauman/purify` untuk sanitasi XSS
- [x] ✅ Atur `.env` untuk MySQL/sqlite
- [x] ✅ Generate `APP_KEY` jika belum
- [x] ✅ Setup scheduler di `bootstrap/app.php`

### 2. Database & Migration

- [x] ✅ Migration `rooms` — `id`, `code` (unique 8 char), `expired_at`, timestamps
- [x] ✅ Migration `room_users` — `id`, `room_id` (FK cascade), `name`, `last_seen`, `typing_at`, timestamps
- [x] ✅ Migration `messages` — `id`, `room_id` (FK cascade), `user_id` (FK cascade), `message` (string 500), timestamps

### 3. Models & Relationships

- [x] ✅ Model `Room` — hasMany roomUsers, hasMany messages; scope `active()`, method `isExpired()`
- [x] ✅ Model `RoomUser` — belongsTo room; scope `online()`, `typing()`
- [x] ✅ Model `Message` — belongsTo room, belongsTo roomUser

### 4. Backend Logic & API

- [x] ✅ Controller + route: `POST /room` — create room (8-char code)
- [x] ✅ Controller + route: `GET /room/{code}` — join/view chat (middleware expired check)
- [x] ✅ Controller + route: `POST /room/{code}/join` — set name session + redirect
- [x] ✅ Controller + route: `POST /room/{code}/messages` — send message (rate limited 1/detik)
- [x] ✅ Controller + route: `GET /room/{code}/messages` — fetch messages (polling)
- [x] ✅ Controller + route: `GET /room/{code}/online` — online users count
- [x] ✅ Controller + route: `POST /room/{code}/typing` — update typing_at
- [x] ✅ Controller + route: `GET /room/{code}/typing/status` — read typing status (read-only)
- [x] ✅ Controller + route: `POST /room/{code}/leave` — leave room + system message
- [x] ✅ Middleware `CheckRoomExpired`

### 5. Security (Input Sanitization, Rate Limiting, XSS Protection, CSRF)

- [x] ✅ Laravel Purifier untuk sanitasi nama & pesan
- [x] ✅ Rate limiter: 1 pesan/detik per user per room
- [x] ✅ CSRF token di setiap AJAX request (JS menyertakan _token)
- [x] ✅ Strip tag + escape output di Blade dan JSON
- [x] ✅ Validasi: nama max 30 char, pesan max 500 char

### 6. Frontend & Blade Views (Ikuti design.md)

- [x] ✅ `layouts/app.blade.php` — dark mode layout, @vite, @fonts, @stack('scripts')
- [x] ✅ `home.blade.php` — landing page + "Create Room" button
- [x] ✅ `join.blade.php` — name input for joining existing room
- [x] ✅ `chat.blade.php` — chat room (messages, input, online, typing, countdown, copy link, leave, empty state)

### 7. JavaScript & Realtime Features (inline di chat.blade.php via @push)

- [x] ✅ AJAX polling 2s (messages, online, typing status)
- [x] ✅ Debounce 300ms untuk POST typing
- [x] ✅ Smart auto scroll
- [x] ✅ Countdown realtime (warna berubah < 1 jam)
- [x] ✅ Toast notification
- [x] ✅ Copy link button
- [x] ✅ Sound notification toggle
- [x] ✅ Animasi titik-titik typing indicator

### 8. Additional Features (Sound Notification, Share, Toast, System Message, dll)

- [x] ✅ Share room via WhatsApp & Telegram
- [x] ✅ Sound notification + toggle on/off
- [x] ✅ System message "joined" / "left" (rendered centered)

### 9. Cleanup Command & Scheduler

- [x] ✅ `App\Console\Commands\CleanExpiredRooms` — `rooms:clean-expired`
- [x] ✅ Hapus rooms dengan `expired_at < now()` (cascade delete)
- [x] ✅ Jadwalkan di `bootstrap/app.php` (every minute)

### 10. Final Polish & Bug Fixes

- [x] ✅ Smoke test: migrations, routes, command berjalan
- [x] ✅ Filter current user dari typing indicator
- [x] ✅ Smart auto scroll hanya jika user di bottom
- [x] ✅ `composer test` hijau (2 passed)
