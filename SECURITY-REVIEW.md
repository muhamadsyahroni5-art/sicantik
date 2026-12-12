# SICANTIK Security Review

## Scope and limitations

This is a defensive, static review of the application source. It identifies implementation risks and suggested remediations; it is not a penetration test and cannot guarantee that the application is immune to compromise. No credential values or sensitive record contents are included here.

## Findings

| # | Severity | File | Lines | Vulnerability | Confidence |
|---|----------|------|-------|---------------|------------|
| 1 | 🔴 CRITICAL | [api.php](./api.php) | 210-212, 247-254, 335, 441-461, 557-571 | API actions lack authentication and authorization; bootstrap exposes sensitive records and sync accepts data capable of modifying accounts and records | 10/10 |
| 2 | 🟠 HIGH | [koneksi.php](./koneksi.php), [login.php](./login.php), [api.php](./api.php) | `koneksi.php` 10-14, 197-209; `login.php` 15-22; `api.php` 10-14, 197-204 | Shared default account credentials, hardcoded database credential fallbacks, and compatibility with plaintext passwords | 10/10 |
| 3 | 🟠 HIGH | [users.php](./users.php) | 29-61, 112-113, 204-215, 329 | User passwords are stored and rendered in plaintext in the user-management page | 10/10 |
| 4 | 🟠 HIGH | [form_cuti.php](./form_cuti.php), [usulan_cuti.php](./usulan_cuti.php), [uploads/](./uploads/) | `form_cuti.php` 84-88; `usulan_cuti.php` 146-159, 320-346 | Uploaded documents are under the web root and can bypass authentication and unit-level access checks; uploaded data is also present in version control | 9/10 |
| 5 | 🟠 HIGH | [sicantik_kemenag_lebak.sql](./sicantik_kemenag_lebak.sql) | 141 | A database dump containing user records is in the application document root and may be downloadable directly | 8/10 |
| 6 | 🟡 MEDIUM | [form_cuti.php](./form_cuti.php) | 3-7, 19-22, 109-114 | Admin requests are not consistently restricted to employees in the admin's unit | 9/10 |
| 7 | 🟡 MEDIUM | [cetak_form_cuti.php](./cetak_form_cuti.php) | 3-10 | The print route checks login but does not check unit authorization for the requested leave record | 9/10 |

## Recommended remediation order

1. **Protect API actions first.** Require authentication and role authorization for every action; limit synchronization to authorized administrators and permitted data scopes; never return password fields; add CSRF protection for state-changing cookie-authenticated requests.
2. **Remove default credentials and plaintext password handling.** Provision the first administrator through a one-time secure setup, remove database credential fallbacks from source, hash passwords with `password_hash()`, and use password reset/rotation rather than displaying stored passwords. Plan a safe migration for existing accounts before removing legacy plaintext login support.
3. **Protect uploaded files and database dumps.** Store uploads outside the document root and deliver them through an authenticated handler with record- and unit-level authorization. Deny direct access to database dumps and backups, and remove sensitive uploaded data from version control and its history.
4. **Enforce unit authorization server-side.** Apply the same unit-scope checks to admin and operator leave submissions and to printed leave forms, independent of client-supplied IDs.
5. **Review repository contents before publishing.** Do not commit uploaded documents, database exports, duplicate application copies, or generated dependency trees unless intentionally required and verified safe.

## Validation performed

- PHP syntax check: 21 application PHP files passed `php -l`.
- Configured TypeScript check (`npm run lint`): passed.
- Configured Vite build (`npm run build`): passed. Vite emitted a forward-compatibility warning about `__dirname` in `vite.config.ts`.
- Local smoke checks: login page returned HTTP 200; protected application pages redirected unauthenticated requests to login (HTTP 302).
- These checks did not exercise authenticated workflows, authorization across real user accounts, or production server configuration.
