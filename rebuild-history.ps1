$ErrorActionPreference = 'Continue'
$WarningPreference = 'SilentlyContinue'

function Commit-Group($message, [string[]]$paths) {
    $existing = git log --format='%s' 2>&1
    if ($existing -contains $message) { return }
    foreach ($p in $paths) {
        if (Test-Path $p) { git add -- $p 2>&1 | Out-Null }
    }
    $staged = git diff --cached --name-only
    if ($staged) {
        git -c user.name="ANON" -c user.email="anon@northwind.test" commit -q -m $message 2>&1 | Out-Null
        $n = ($staged | Measure-Object).Count
        Write-Output "[$n files] $message"
    }
}

# unstage everything first (keep working tree)
$hasHead = $true
git rev-parse HEAD 2>&1 | Out-Null
if ($LASTEXITCODE -ne 0) { $hasHead = $false }
if ($hasHead) { git restore --staged . 2>&1 | Out-Null } else { git rm -rf --cached . 2>&1 | Out-Null }

Commit-Group "chore: scaffold Laravel 12 project and dependencies" @(
    'composer.json','composer.lock','artisan','package.json','package-lock.json',
    'vite.config.js','phpunit.xml','config','bootstrap','public/index.php','public/.htaccess','public/robots.txt'
)

Commit-Group "chore: project configuration, environment template and docs" @(
    '.env.example','.gitignore','.editorconfig','.gitattributes','README.md'
)

Commit-Group "feat: database migrations for users and workflow tables" @(
    'database/migrations'
)

Commit-Group "feat: Eloquent models and relationships" @(
    'app/Models'
)

Commit-Group "feat: database seeders with fake HR data" @(
    'database/seeders','database/factories','database/.gitignore'
)

Commit-Group "feat: role middleware and authorization policies" @(
    'app/Http/Middleware','app/Policies'
)

Commit-Group "feat: authentication and profile controllers and form requests" @(
    'app/Http/Controllers/Auth','app/Http/Requests'
)

Commit-Group "feat: core feature controllers" @(
    'app/Http/Controllers/DashboardController.php',
    'app/Http/Controllers/ProfileController.php',
    'app/Http/Controllers/DirectoryController.php',
    'app/Http/Controllers/LeaveController.php',
    'app/Http/Controllers/LeaveBalanceController.php',
    'app/Http/Controllers/ExpenseClaimController.php',
    'app/Http/Controllers/PayslipController.php',
    'app/Http/Controllers/ApprovalController.php',
    'app/Http/Controllers/Controller.php'
)

Commit-Group "feat: admin and API controllers" @(
    'app/Http/Controllers/Admin',
    'app/Http/Controllers/Api',
    'app/Http/Controllers/ReportController.php'
)

Commit-Group "feat: Blade view components" @(
    'app/View'
)

Commit-Group "feat: application shell, layouts and navigation partials" @(
    'resources/views/components/layouts',
    'resources/views/partials'
)

Commit-Group "feat: reusable Blade UI components" @(
    'resources/views/components/alert.blade.php',
    'resources/views/components/badge.blade.php',
    'resources/views/components/button.blade.php',
    'resources/views/components/card.blade.php',
    'resources/views/components/empty-state.blade.php',
    'resources/views/components/input.blade.php',
    'resources/views/components/pagination.blade.php',
    'resources/views/components/status-badge.blade.php'
)

Commit-Group "feat: authentication and error views" @(
    'resources/views/auth','resources/views/errors'
)

Commit-Group "feat: dashboard, profile and directory views" @(
    'resources/views/dashboard.blade.php',
    'resources/views/profile',
    'resources/views/directory'
)

Commit-Group "feat: leave, claims, payslips and approval views" @(
    'resources/views/leave','resources/views/claims','resources/views/payslips','resources/views/approvals'
)

Commit-Group "feat: admin, reports and settings views" @(
    'resources/views/admin','resources/views/reports'
)

Commit-Group "feat: web and api routes" @(
    'routes'
)

Commit-Group "feat: Tailwind theme, styles and frontend scripts" @(
    'resources/css','resources/js'
)

Commit-Group "chore: default tests and storage placeholders" @(
    'tests','storage'
)

# anything left over
$left = git status --porcelain
if ($left) {
    git add -A 2>&1 | Out-Null
    git -c user.name="ANON" -c user.email="anon@northwind.test" commit -q -m "chore: remaining project files" 2>&1 | Out-Null
    Write-Output "[remaining] chore: remaining project files"
}

Write-Output "--- total commits ---"
(git log --oneline | Measure-Object).Count
