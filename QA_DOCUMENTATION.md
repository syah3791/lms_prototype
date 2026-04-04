# QA Documentation - LMS Application Test Cases

## Test Case Table

| No | Test Scenario | Test Steps | Expected Result | Actual Result | Status |
|----|---------------|------------|-----------------|----------------|--------|
| 1 | Login with valid credentials | 1. Navigate to /login<br>2. Enter email: test@example.com<br>3. Enter password: password<br>4. Click Sign in | Redirect to /materials page | | |
| 2 | Login with invalid credentials | 1. Navigate to /login<br>2. Enter email: wrong@example.com<br>3. Enter password: wrongpass<br>4. Click Sign in | Show error message "The provided credentials do not match our records." | | |
| 3 | Access protected route without login | 1. Open /materials in browser without logging in | Redirect to /login page | | |
| 4 | Material page displays embed content | 1. Login as valid user<br>2. Navigate to /materials<br>3. Verify material with type='embed' shows iframe | Google Slides iframe renders correctly | | |
| 5 | Material page displays text content | 1. Login as valid user<br>2. Navigate to /materials<br>3. Verify material with type='text' shows text | Text content displays in readable format | | |
| 6 | Quiz loads with shuffled question order | 1. Login as valid user<br>2. Navigate to /quiz<br>3. Refresh page multiple times<br>4. Note question order | Questions appear in different order on each load | | |
| 7 | Timer counts down correctly | 1. Navigate to /quiz<br>2. Observe timer display<br>3. Wait 60 seconds | Timer decrements from 10:00 to 9:00 | | |
| 8 | Timer auto-submits at 0 | 1. Let timer reach 0 OR set QUIZ_DURATION to 10 seconds<br>2. Wait for timer to expire | Quiz auto-submits and redirects to result page | | |
| 9 | User selects answers | 1. Navigate to /quiz<br>2. Click on option radio buttons | Selected option is highlighted, value stored in state | | |
| 10 | Submit without answering all questions | 1. Answer only some questions<br>2. Click Submit button | Button shows "Answer all questions to submit", disabled | | |
| 11 | Submit with all answers | 1. Answer all questions<br>2. Click Submit button | Form submits, redirects to result page | | |
| 12 | Score calculation accuracy | 1. Submit quiz with known correct answers<br>2. Verify score | Score matches expected correct count | | |
| 13 | Result page displays correct breakdown | 1. Complete quiz<br>2. View result page | Each question shows: question text, selected answer, correct answer, pass/fail indicator | | |
| 14 | Retry quiz resets state | 1. Complete quiz<br>2. Click Retry Quiz button<br>3. Verify new question order | New shuffled questions load, timer resets to 10:00 | | |
| 15 | Navigation active state highlights correctly | 1. Navigate to different pages<br>2. Observe navbar | Active page link has different styling (indigo border) | | |
| 16 | Logout clears session | 1. Login as valid user<br>2. Click Logout button<br>3. Try to access /materials | Redirected to /login, session cleared | | |

## Test Credentials

- **Test User**: test@example.com / password
- **Admin User**: admin@example.com / admin123

## Quiz Configuration

- **Duration**: 10 minutes (600 seconds)
- **Passing Score**: 60%

## Notes

- PostgreSQL driver (php_pgsql) must be installed for database connection to Supabase
- All seeders must be run before testing: `php artisan db:seed`
- Timer auto-submits when it reaches 0
- Question order is randomized using Fisher-Yates algorithm
- is_correct field is never exposed to frontend (server-side only)
