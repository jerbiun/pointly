# AGENTS.md

## Critical Workflow Reminders
*   **Cache Invalidation:** If changes to models, plans, or categories aren't reflecting, clear caches using `php artisan cache:clear`, `php artisan config:clear`, and utilize model-specific cache clearing methods (e.g., `$user->clearUserCache()`, `Plan::clearCache()`).
*   **Wave Core vs. App:** Avoid modifying files in `wave/`. Extend functionality within `app/` or create new features via plugins in `resources/plugins/`.
*   **Central Brain:** `wave/src/WaveServiceProvider.php` governs core framework behavior (middleware, plugins, themes). Review this before major structural changes.
*   **Testing:** Prefer `vendor/bin/pest` for targeted test execution rather than the full suite for faster feedback.
