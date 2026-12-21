# AETS — Android Employee Tracking System

AETS (Android Employee Tracking System) is a GPS-based attendance and field-task tracking system for a company that works across several sites. It has two parts: a Flutter mobile app that employees and supervisors use in the field, and a PHP + MySQL web dashboard that admins use on a desktop.

Built as a two-person graduation project (AETS).

## Screenshots

Mobile app:

<p>
  <img src="screenshots/mobile-login.jpg" width="240" alt="Employee login screen">
  <img src="screenshots/mobile-attendance.jpg" width="240" alt="Attendance and check-in screen">
</p>

Web dashboard:

<p>
  <img src="screenshots/web-login.jpg" width="380" alt="Dashboard sign-in page">
  <img src="screenshots/web-dashboard.jpg" width="380" alt="Dashboard overview with the task status chart and the attendance map">
</p>

## What it does

- **GPS check-in / check-out.** The employee taps check-in in the app. The app reads the device position with `geolocator` (asking for permission and checking that location services are on) and sends latitude and longitude with the request. Each attendance row stores the date, check-in time, check-out time and the coordinates it was recorded at.
- **Late / absent detection.** The company check-in time, check-out time and a late threshold in minutes live in `company_settings`. `calculateStatus()` in `attendance.php` marks a record `present` when the check-in is within the threshold, `late` when it is after it, and `absent` when there is no check-in time at all.
- **Field tasks.** A supervisor or admin assigns a task to an employee with a title and a description. The employee moves it through `pending`, `in_progress`, `completed` or `issue` and writes a report on the work; the dashboard can also attach a proof image to the task.
- **Internal messaging.** Users message each other inside the system (admin, supervisor and employee accounts), with an unread flag per message.
- **Site management.** Branches are stored in `locations` with a name, address, latitude and longitude, picked on a Leaflet map with a place-search geocoder.
- **Arabic / English.** The dashboard ships both languages (`config_lang.php` plus per-page dictionaries) and switches text direction between RTL and LTR. The app keeps its own strings in `lib/services/app_lang.dart`.

## How the geofencing works

1. Every branch in `locations` has its own latitude and longitude. A user is attached to a branch through `users.location_id`, and an employee's attendance row is linked to the branch through that user.
2. When the app records attendance it sends the device coordinates, which are stored on the attendance row (`attendance.lat`, `attendance.lng`).
3. On check-in, `api/attendance.php` joins the employee to their branch, takes the branch latitude, longitude and `radius` (100 m when the column is null), and computes the great-circle distance between that point and the coordinates the phone sent, using the haversine formula on an Earth radius of 6,371,000 m.
4. If the distance is larger than the branch radius the check-in is refused with `code: outside_geofence` and the site name, so the app can tell the employee which site they were expected at. Inside the radius the row is written with the coordinates and a `present` / `late` status taken from the company check-in time and the late threshold.
5. The dashboard does the same calculation for display: `haversineDistance()` in `attendance.php` compares every record against the branch position with a 100 m radius and shows the distance plus a within-range / out-of-range label in the attendance log.

## Stack

| Part | What it uses |
| --- | --- |
| Mobile app | Flutter (Dart SDK `>=3.0.0 <4.0.0`), `http`, `geolocator ^11.0.0`, `shared_preferences`, `flutter_localizations`. Android, iOS and web targets are in the repo. |
| Backend | PHP 8 with PDO and sessions, `password_hash` / `password_verify` for accounts, bearer tokens for the app. |
| Database | MySQL / MariaDB (`utf8mb4`), schema in `company_system_db.sql`. |
| Dashboard front end | Bootstrap 5, Font Awesome 6, Chart.js (task status chart), Leaflet 1.9.4 with OpenStreetMap tiles and Leaflet Control Geocoder. |

## Repository layout

```
.
├── lib/                        Flutter app source
│   ├── main.dart               app entry point
│   ├── splash_screen.dart      splash, then the login screen
│   ├── login_screen.dart       login, saves the session, routes by role
│   ├── config/api_config.dart  the one place the backend host is set
│   ├── services/               api_service.dart, app_lang.dart, app_translations.dart
│   ├── theme/app_theme.dart    colours, radii, text styles
│   └── screens/                employee tabs, task detail, chat, profile, contacts
├── test/widget_test.dart
├── android/  ios/  web/        platform projects
├── api/                        JSON API the mobile app talks to
│   ├── .htaccess               passes the Authorization header through to PHP
│   ├── db.php                  PDO connection used by home.php
│   ├── auth_helper.php         reads the Bearer token from the request headers
│   ├── login.php               app sign-in, issues the api_token
│   ├── home.php                home summary for one employee
│   ├── attendance.php          today, history, check-in, check-out
│   ├── tasks.php               task list, task update, proof image upload
│   ├── messages.php            conversations, chat history, send
│   ├── get_contacts.php        everyone the user can message
│   └── uploads/tasks/          proof images written at runtime (not committed)
├── *.php                       PHP dashboard
│   ├── config.php              database connection and shared page chrome
│   ├── config.example.php      the same connection block with empty values
│   ├── config_lang.php         Arabic / English dictionary
│   ├── login.php  logout.php   dashboard sign-in
│   ├── index.php               dashboard: counters, task chart, live attendance map
│   ├── employees.php           employee accounts
│   ├── tasks.php               task assignment and status
│   ├── attendance.php          attendance log, distance to site
│   ├── messages.php            internal messaging
│   ├── locations.php           branches on a map
│   └── settings.php            company hours, late threshold, password
├── company_system_db.sql       database schema and sample data
└── pubspec.yaml
```

The PHP files sit at the repository root next to the Flutter project, because that is how the project was developed: the dashboard is dropped into a web root and the Flutter project is opened beside it.

## Running it locally

### 1. Database

Create a database called `company_system_db` and import the dump:

```bash
mysql -u root -p -e "CREATE DATABASE company_system_db CHARACTER SET utf8mb4;"
mysql -u root -p company_system_db < company_system_db.sql
```

The dump creates `users`, `locations`, `attendance`, `tasks`, `messages` and `company_settings`, with keys and foreign keys. It ships with four demo accounts and a few sample rows; all coordinates are `0,0` placeholders.

### 2. Backend

1. Copy the PHP files into your web root, for example `htdocs/appemp/`, and keep the `api/` folder inside it, so the app's `<host>/api/...` URLs resolve to `htdocs/appemp/api/`.
2. Open `config.php` and set `$host`, `$dbname`, `$username` and `$password`. `config.example.php` shows the same block with empty values.
3. Set the same four values in the six API files that open their own connection: `api/db.php`, `api/login.php`, `api/get_contacts.php`, `api/attendance.php`, `api/tasks.php`, `api/messages.php`.
4. Make `api/uploads/tasks/` writable by the web server; that is where proof images are written.
5. `api/.htaccess` needs Apache with `mod_rewrite` (and `CGIPassAuth` on) so the `Authorization` header reaches PHP. On nginx, pass that header through yourself.
6. Start Apache and open `http://localhost/appemp/login.php`. The dashboard accepts `admin` and `supervisor` accounts only.

Demo accounts from the dump (password `password123` for all four):

| Email | Role |
| --- | --- |
| `admin@example.com` | admin |
| `supervisor@example.com` | supervisor |
| `employee1@example.com` | employee |
| `employee2@example.com` | employee |

Change these before using the system for anything real. To create a password hash yourself: `php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"`.

### 3. Flutter app

```bash
flutter pub get
flutter run
```

The backend host is set in one place, `lib/config/api_config.dart`:

```dart
static const String host = 'localhost';
```

Keep `localhost` for the web build or an emulator on the same machine. On a physical phone, put the IP of the machine running PHP there (`192.168.1.10`, for example) and make sure the phone is on the same network. The app then calls `http://<host>/api/*.php`.

## App screens

- **Splash** — branded loading screen for five seconds, then the login screen.
- **Login** — email and password. A successful login stores the API token, the user name, id and role in `SharedPreferences` and then routes by role.
- **Employee home** — three tabs: attendance, tasks, messages, with the signed-in name in the app bar and a logout action.
- **Attendance tab** — shows whether you are checked in and checked out today, the check-in and check-out times, and the history of past days. Check-in and check-out ask for the GPS position first and post it to the backend. Missing location services, a denied permission and a permanently denied permission each produce their own message.
- **Tasks tab** — the employee's tasks with a status filter. Opening a task shows the title, description, current status and the report field, and saves the new status and report back to the server.
- **Messages tab** — the list of conversations, then a chat screen for the selected contact.
- **Profile** — the name, email and branch held in the saved session.
- **Supervisor home** — a placeholder screen; the supervisor role is handled on the web dashboard in this version.

`lib/screens/` also contains an earlier set of screens (`employee_dashboard.dart`, `tasks_screen.dart`, `attendance_screen.dart`, `messages_screen.dart`, `contacts_screen.dart`, `task_detail_screen.dart`) built on a shared theme, and `lib/login_screen.dart` is the one the app starts with.

## Web dashboard pages

- **Dashboard** (`index.php`) — employee count, today's attendance, task counters, a Chart.js doughnut of task status, the five most recent tasks, and a Leaflet map of today's check-ins. A supervisor sees only their own branch; an admin sees everything.
- **Employees** (`employees.php`) — create, edit and delete accounts, set the role, the supervisor and the branch.
- **Tasks** (`tasks.php`) — assign a task to an employee, change status, read the worker report, optional proof image.
- **Attendance** (`attendance.php`) — filter by date, employee and status; each row shows check-in, check-out, the required times, a Google Maps link for the recorded position, the site, the distance in metres and the within-range / out-of-range label.
- **Messages** (`messages.php`) — conversations between users, unread handling.
- **Locations** (`locations.php`) — branches, with a map to pick the coordinates and a geocoder to search for an address.
- **Settings** (`settings.php`) — company check-in and check-out time, late threshold, and the signed-in user's password.

## API endpoints

The app calls JSON under `<host>/api/`. Everything is answered as `{"status": "success" | "error", ...}`.

Every endpoint except `login.php` requires `Authorization: Bearer <api_token>` with the token returned at login. The server looks the caller up by that token and takes the user id from it; a `user_id` in the URL or body is ignored. A missing or unknown token answers `{"status": "error", "message": "Unauthorized"}` and does nothing else.

| Endpoint | Call | What it does |
| --- | --- | --- |
| `login.php` | `POST` JSON `{email, password}` | Checks the password against `users.password_hash`, refuses roles other than `employee` and `supervisor`, creates an `api_token` (32 random bytes, hex) if the account has none, and returns `user` with `id`, `name`, `email`, `role` and `api_token`. |
| `home.php` | `GET`, `Authorization: Bearer <api_token>` | Resolves the user from the token and returns `user_name`, today's attendance row and a count of tasks per status. |
| `attendance.php` | `GET`/`POST` with `action=today`, `history`, `check_in`, `check_out`, Bearer token | `today` returns whether the user is checked in and out plus the times, `history` the last seven records, `check_in` takes `lat`/`lng`, runs the geofence check and writes the row, `check_out` closes it. |
| `tasks.php` | `GET` with `action=get_tasks`, Bearer token | The employee's tasks with status, worker report and an absolute URL for the proof image when there is one. |
| `tasks.php` | `POST` with `action=update_task`, Bearer token, body `{task_id, status, worker_report}` or multipart with `task_image` | Checks the task belongs to that employee, then saves the status and report. Proof images must be JPG, PNG or WEBP and at most 5 MB; they land in `api/uploads/tasks/`. |
| `messages.php` | `GET` with `action=get_conversations`, Bearer token | Conversation list with the last message, its time and an unread flag. |
| `messages.php` | `GET` with `action=get_chat&other_user_id`, Bearer token | The full thread in time order, and marks the incoming side as read. |
| `messages.php` | `POST` with `action=send_message`, Bearer token, body `{receiver_id, content}` | Stores a new message. |
| `get_contacts.php` | `GET`, `Authorization: Bearer <api_token>` | Every user except the caller, as `id`, `name`, `role`. |

`auth_helper.php` pulls the bearer token out of the request headers and resolves it to a user (`requireAuthUser()`), `db.php` holds the PDO connection used by `home.php`, and `.htaccess` keeps Apache from dropping the `Authorization` header before PHP sees it. The app sends that header from `lib/services/session.dart`, which reads the token `login.php` returned and saved at sign-in.

## Known gaps in this snapshot

- `lib/services/api_service.dart` and the screens in `lib/screens/` are an earlier client generation. They expect a different contract from the API above: they read the token from `data['data']['api_token']` while `login.php` returns `user`, they call `tasks.php`, `attendance.php` and `messages.php` without the `action` parameter, and they send no `Authorization` header, so those calls would now be refused as unauthorised as well. The flow the app actually starts with (`lib/login_screen.dart` and `lib/screens/employee/`) matches the endpoints above and does send the token.
- `attendance.php`, `tasks.php` and `messages.php` used to identify the caller by the `user_id` query parameter alone. They now require the bearer token and take the user from it, like `home.php` and `get_contacts.php` already did, and the app sends that token on every one of those calls. `user_id` is still sent by the app but is ignored by the server.
- The supervisor home screen in the app is still a placeholder.
- The schema shipped here adds two columns the code needs and the original export did not have: `locations.radius` and `tasks.task_image`.

## Notes

- Sample data only: the names, emails, coordinates and messages in `company_system_db.sql` are invented.
- `config.php` and the six API files hold placeholders; no real credentials are in this repository.
- `api/uploads/tasks/` is kept out of git: the images written there are whatever employees uploaded.
