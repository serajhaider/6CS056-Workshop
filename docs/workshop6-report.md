# Workshop 6: Styling a Laravel Application with Tailwind CSS

## Objective

Improve the appearance and responsive behaviour of the existing Training Institute Management System while preserving its Laravel routes, controllers, validation, authentication, Blade components, and JavaScript interactions.

## Existing application

The application manages students and courses, includes user and administrator roles, and provides login, registration, logout, listing, detail, create, and edit flows. Workshop 6 focused on presentation only; application behaviour and database structure were preserved.

## Tailwind CSS v4 setup

- Replaced the contents of `resources/css/app.css` with the Tailwind CSS v4 entry imports and Laravel source directives.
- Kept the existing Vite and `@tailwindcss/vite` configuration.
- Updated the shared layout to load `resources/css/app.css` and `resources/js/app.js` through `@vite`.
- Added the standard viewport meta tag.
- Confirmed that `npm run build` produced the compiled Tailwind CSS and JavaScript assets.

## Shared layout and components

The shared layout now uses a mobile-first `min-h-screen` flex structure so the footer remains below short pages. The navbar is dark and responsive, with active blue route highlighting and a consistently styled logout control. The footer has a light background and subtle top border.

Added shared Blade components for success alerts and text, textarea, and select fields. Course and student forms use these components while preserving their existing names, actions, IDs, values, CSRF directives, method spoofing, and validation directives.

## Responsive implementation

The application uses a light-gray background, white cards and panels, blue primary actions, distinct gray secondary actions, green success messages, and red validation messages. Listings retain their tables in local horizontal-scroll containers. Detail pages use a single-column mobile grid and a two-column medium-screen grid. Authentication panels use a centred `max-w-md` width.

## Testing results

### Automated verification

- `npm install`: completed.
- `npm run build`: passed.
- `php artisan view:cache`: passed.
- `php artisan test --compact`: 19 tests passed with 123 assertions.
- `git diff --check`: passed.

### Browser and responsive verification performed

- Visually opened the login page in the integrated browser.
- Logged in successfully with an existing demo account and opened the student listing.
- Checked the student listing at 320, 390, 768, 1024, 1440, and 1920 CSS pixels.
- At every checked width, the page-wide horizontal overflow was `0`.
- At 320px and 390px, the student table intentionally overflowed only inside its horizontal-scroll container.
- Verified course and student listing markup, course/student create and edit markup, detail grids, authentication markup, and validation components through compiled Blade views.

### Functional checks

The following existing project tests passed: course CRUD, student CRUD, authentication authorization, and search behavior.

Not all live manual flows could be completed in this environment. Logout, delete confirmation, and disposable-record CRUD were not submitted as browser actions. Existing PHPUnit coverage provides automated verification for the CRUD and authorization behavior.

## Responsive screenshots

The integrated browser showed real rendered screens, but this session could not persist generated browser screenshots into repository files. The screenshot checklist below is therefore pending for submission:

| Checklist | Page | Suggested viewport |
|---|---|---|
| Pending | Login | 390px or 1440px |
| Pending | Student listing and responsive navigation | 375px and 1440px |
| Pending | Course or student create form | 768px |
| Pending | Course or student detail page | 390px |
| Pending | Course or student validation messages | 768px |
| Pending | Course or student success alert | 390px or 1440px |

Save real PNG captures under `docs/` and update this report with captions or Markdown image links before submission.

## Remaining limitations

- Live browser screenshot files could not be written by the available browser session.
- Live delete and logout browser actions remain unverified manually.
- Keep both `npm run dev` and `php artisan serve` running for final local visual inspection.
