# Stage 8B: roles, accounts and developer-only controls

## Apply
1. Copy this zip into the project root (overwrite when asked).
2. `php artisan migrate`   (adds the site_settings table)
3. `php artisan optimize:clear`

## Who can do what (enforced on the server, not just hidden in the menu)
| | Developer | Super admin | Admin |
|---|---|---|---|
| Website content (programs, announcements, images, executives, ...) | yes | no | yes |
| Dashboard | yes | yes | yes |
| Audit trail (view, export) | yes | yes (view only) | no |
| See the admin list | yes (admins + super admins) | yes (admins only, never the developer) | no |
| Create admin / super admin accounts | yes | no | no |
| Edit another person's name, email, password | yes | no | no |
| Delete admin / super admin accounts | yes (never himself) | no | no |
| Delete her/his OWN account | nobody | nobody | nobody |
| Own profile: name | yes | yes | yes |
| Own profile: email | yes | yes | read-only (developer changes it) |
| Own profile: password | yes | yes | yes |
| Delete newsletter subscribers | yes | no | no (view and export only) |
| Delete program attendance records | yes | no | no |
| Map link, link to the previous website | yes (Developer dashboard) | no | no |

## What changed
- Super admin is now a supervisor: dashboard, audit trail, list of admins, own profile. Nothing else.
- Developer dashboard: Edit button for every admin / super admin (name, email, optional new password), and a
  "Protected settings" card: map link (Google Maps embed link) and the previous website name + link.
- Footer: shows the previous-website link (your old site) when you fill it in; hidden when blank.
- Profile page: the "Delete account" box is gone (and the route). Admins see their email greyed out with a note.
- Admin > Home page: the map field was removed (only you set it, in Developer dashboard).
- Subscribers and attendance pages hide the delete buttons for admins ("View only"); the delete routes themselves are
  now developer-only, so typing the URL does not work for anyone else.
- Developer routes are now protected by the developer role (before they only checked inside the controller).

## Test checklist
Log in as developer: Developer dashboard > Edit an admin (change email), Protected settings (map + old site link), footer link shows.
Log in as that admin: Profile (email greyed, name saves), Subscribers (no delete), cannot open /developer/dashboard (403 page).
Log in as super admin: sees Audit trail + Admin accounts (admins only, no buttons), Home page content links are not in the menu and
/create-program style URLs give 403.
