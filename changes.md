# Changes

## 2026-12-14 - Authentication and dashboards

- Added role-based login for candidates, employers, and administrators.
- Added candidate and employer registration with role-specific profile fields. New users are signed in and redirected to `/dashboard`.
- Restricted administrator creation to signed-in administrators. Bootstrap the first administrator with `php artisan app:create-admin`.
- Added role-aware dashboards: candidates and employers see their account profile; administrators see account totals and recently registered candidates and employers.
- Updated dashboard navigation and logout actions, and made dashboard scripts safe for pages without the admin search/table controls.
- Login and logout now redirect to the dashboard and login page respectively.
- Configured the PHPUnit base URL to avoid the local project subdirectory being prepended to test request paths.
- Added authentication, registration, and dashboard feature tests.

Verification: 14 tests passed; Blade compilation and Pint checks passed.

## 2026-12-14 - Job and employer listings

- Added named `/jobs` and `/employers` listing routes and connected the site navigation.
- Built the job listing from the supplied design with working keyword, location, date, and category filters, sorting, pagination, and CSV/TXT exports.
- Built the employer directory from registered employer company profiles, with country filtering, search, sorting, pagination, and no contact details exposed.
- Added responsive listing styles and feature tests for route rendering and employer-only visibility.
- Guarded shared footer scripts so homepage-only interactions do not throw errors on the listing routes.

## 2026-12-14 - Job posting management

- Added employer-owned job postings with database persistence, validation, status management, and admin oversight.
- Added employer create/edit/delete management at `/dashboard/jobs`; employers only see and modify their own postings.
- Connected the public job listing to active database postings and linked employer/admin dashboards to job management.
- Shared the active admin sidebar between the dashboard overview and jobs panel.
- Added coverage for posting lifecycle, employer ownership, public active-job visibility, and admin access.
- Added a create-job modal for employers and administrators with Name, Country, Job Type, Salary, and Job Nature fields; administrators' postings are attributed to their account.
- Added persistent salary values to the dashboard and public job cards and included them in listing exports.
- Added selectable salary currencies and formatted currency symbols across dashboard and public job listings.
- Added admin country management with active/inactive statuses and connected active countries to the job create/edit dropdowns.
- Refined the dashboard job edit form with a responsive two-column layout and improved salary input sizing.
- Added a dedicated job edit page and replaced the inline edit form with navigation to that page.
- Added admin-only passport record CRUD with search, country filtering, validation, and dedicated create, edit, and detail pages.
- Added a public Candidate Listing from admin-approved passport profiles, limited to name, occupation, nationality, and interested country.
- Added passport candidate job-type interests, public display of selected interests, and a job-type filter for the candidate listing.
- Added a disabled-by-default, admin- and token-protected temporary web migration runner for cPanel deployments.
- Added admin-only passport file uploads with file-type labels, private per-passport storage, and protected downloads.
- Added passport video-link management and display, with validation and storage cleanup when a passport is deleted.
- Added a profile-picture upload for each passport and display it on public candidate cards; private candidate photos remain inaccessible.
