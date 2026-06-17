# Onboarding, Dashboard, Logging, And Kid Experience PRD

## Purpose

This PRD documents the user-facing product flows after authentication: onboarding, parent dashboard, task logging, kid profile, rewards claiming, history, insights, Siri/API shortcuts, WhatsApp notification settings, and calendar/native app affordances.

It improves the previous PRD by replacing broad assumptions with requirements observed in production snapshots and current Laravel/Livewire code.

## Source Evidence

- Production snapshots:
  - Settings task/reward/billing/earn pages.
  - Log task task-pick, confirm, and celebration states.
- Local views:
  - `resources/views/livewire/pointly/onboarding.blade.php`
  - `dashboard.blade.php`
  - `task-log.blade.php`
  - `kid-view.blade.php`
  - `insights.blade.php`
  - `shortcuts.blade.php`
- Local services/classes:
  - `app/Livewire/Pointly/Onboarding.php`
  - `TaskLog.php`
  - `TaskLogService.php`
  - `BonusService.php`
  - `config/pointly.php`

## Product Goals

- Let a new parent create a usable household in under three steps.
- Let a returning parent log a completed task in a few taps.
- Let kids check points, streaks, reward availability, and history without parent credentials.
- Give parents enough dashboard and insight data to manage routines without spreadsheet-level complexity.
- Keep automation options available for power users without crowding the core workflow.

## Onboarding Flow

### Steps

The implemented onboarding flow has three steps with a horizontal progress indicator.

1. Household name
   - Input: household name.
   - Required, max 100 characters.
   - Continue button advances to step 2.
2. Kids
   - One kid row exists by default.
   - Each kid requires name and supports avatar emoji plus age group.
   - Age groups:
     - `under-5`
     - `5-8`
     - `9-12`
     - `13+`
   - Parent can add another kid.
   - Parent can remove a kid if more than one exists.
3. Starter tasks
   - Parent selects at least one starter task.
   - Selected task keys are passed to onboarding service.
   - Finish creates household, kids, tasks, and referral association if a referral code exists in session.
   - Success redirects to dashboard.

### Default Starter Task Selection

The current default selected task indexes are `[0, 1, 4, 6, 8]`.

Starter task catalog from `config/pointly.php`:

| Task | Emoji | Points |
| --- | --- | ---: |
| Se brosser les dents | 🪥 | 3 |
| Nourrir le chat | 🐱 | 5 |
| Ranger les jouets | 🧸 | 3 |
| Faire le lit | 🛏️ | 5 |
| Se laver les mains | 🧼 | 2 |
| Mettre la table | 🍽️ | 5 |
| Préparer le cartable | 🎒 | 5 |
| Lire 20 minutes | 📖 | 10 |
| Faire les devoirs | 📝 | 10 |
| Ranger la chambre | 🧹 | 10 |
| Débarrasser la table | 🍽️ | 5 |
| Ranger les chaussures | 👟 | 3 |
| Aider avec les courses | 🛒 | 10 |
| Arroser les plantes | 🌱 | 5 |
| Réviser les leçons | 📚 | 10 |

### Onboarding Design Requirements

- Centered layout, max width around `max-w-2xl`.
- Page title uses large, heavy text.
- Three progress bars use teal for completed/current progress and slate for incomplete.
- Step panels use white cards with `rounded-2xl`, `border-slate-200`, and `shadow-sm`.
- Primary continuation buttons use `bg-slate-950` or `bg-teal-600`.
- Selected starter task cards use teal border/background.

### User Stories

- As a new parent, I want setup broken into small steps so I can start without learning the whole app.
- As a parent, I want starter chore suggestions so I do not need to invent a system from scratch.
- As a parent with multiple kids, I want to add all kids during setup so the dashboard is useful immediately.
- As a referred family, I want my referral to be recorded during onboarding so the inviting family can receive credit later.

## Parent Dashboard

### Dashboard Content

The dashboard is the parent command center. It includes:

- Page heading and description.
- Setup checklist if household setup is incomplete.
- Today’s task completion count.
- Household summary panel with:
  - Household name.
  - `Log task` action linking to `/log`.
  - Kid cards with emoji, name, and points balance.
- Next reward section when reward progress exists:
  - Kid identity.
  - Next reward emoji/name.
  - Progress bar.
- Recent activity feed:
  - Filter dropdown for all kids or a specific kid.
  - Completion rows with task emoji/name, kid, positive points, and relative time.
  - Redemption rows with reward emoji/name, kid, negative points, and relative time.
  - Reverse action for each activity.
  - Empty state when no activity exists.

### Setup Checklist

The checklist appears when setup is not complete and includes status for:

- Kids.
- Tasks.
- Rewards.

Each item is marked with either a check or open circle based on whether the household has corresponding records.

### Activity Reversal

- Completion reversal marks completion reversed and decrements kid points by points earned.
- Redemption reversal should restore points and mark the redemption reversed.
- UI exposes a `Reverse` action on recent activity rows.

### Dashboard Design Requirements

- Summary cards use a responsive grid: single column on mobile, three columns on larger screens.
- Metric labels are uppercase, letter-spaced, muted slate text.
- Primary counts use `text-4xl font-black`.
- Kid cards use compact horizontal layout with round emoji avatar.
- Progress bars use slate track and teal fill.

### User Stories

- As a parent, I want to see today’s completions so I know whether the family has made progress.
- As a parent, I want a quick log action from the dashboard so I can record a chore immediately.
- As a parent, I want to filter recent activity by kid so I can audit one child’s points.
- As a parent, I want to reverse mistakes so accidental logs or claims do not corrupt balances.

## Task Logging Flow

### Flow

1. Parent opens `/log`.
2. Parent selects a kid.
3. System loads tasks assigned to that kid.
4. Parent selects an available task.
5. Parent confirms.
6. System creates completion, updates points, applies Doubler if applicable, updates streak if enabled, tracks analytics, optionally sends WhatsApp notification, and shows success state.

### Task Availability Rules

- A task can only be logged if the kid and task belong to the same household.
- A task can only be logged once per kid per day.
- Already-completed tasks are disabled and labeled as completed today.
- Assigned task list is kid-specific.
- If a Doubler task exists for the kid, the row is highlighted and labeled.

### Success State

The local Livewire success state shows:

- Celebration emoji.
- Success title.
- Message with points and kid name.
- Doubler active message if bonus was applied.
- Streak milestone message if current streak hits 3, 7, 14, or 30.
- Updated points balance.
- Actions:
  - Log another.
  - Back to dashboard.

The production React snapshot shows a richer celebration with confetti-like emoji and actions:

- `Log another for {kid}`
- `Different kid`
- `Undo`
- `Enjoying Pointly? Invite a family`

These are valid target behaviors for the production SPA and should remain documented for parity.

### Logging Design Requirements

- Two-column layout on large screens: kid selection and task selection.
- Kid cards use emoji, name, and current balance.
- Selected cards use teal border/background.
- Doubler task uses amber border/background.
- Disabled completed tasks use low opacity and muted colors.
- Confirm button appears only after task selection.

### User Stories

- As a busy parent, I want to log a task in a few taps so the app does not slow down real family routines.
- As a parent, I want completed-today tasks disabled so I do not accidentally award points twice.
- As a kid, I want Doubler points applied automatically so bonus rules feel consistent.
- As a parent, I want visible success feedback so I know the completion was saved.

## Kid View

### Access Model

- Kid view is accessed through a generated kid URL, not through parent credentials.
- Production shell changes the manifest to `/api/kid-manifest?id={id}` for the `/kid` route, supporting child-specific PWA installation.
- Invalid kid links route to an invalid state.

### Kid Dashboard Content

The kid view shows:

- Large avatar emoji.
- Kid name.
- Current points balance.
- Points label.
- Current streak badge when streak is greater than zero.
- Seven-day streak dots with today highlighted.
- Double-points message when an unclaimed Doubler exists.
- Claim success banner.
- Claim error banner.
- Segmented tabs:
  - Rewards.
  - History.

### Rewards Tab

- Lists active rewards.
- Each reward row shows emoji, name, and point cost.
- If balance is sufficient, show `Claim`.
- If balance is insufficient, show `Not enough points`.
- Empty state appears when no rewards exist.
- Claiming a reward deducts points and creates redemption.

### History Tab

- Shows completions and redemptions in reverse chronological order.
- Completion rows show task emoji/name and positive points.
- Redemption rows show reward emoji/name and negative points.
- Relative time is displayed.
- Empty state appears when no history exists.

### Kid View Design Requirements

- Use a narrow centered layout, around `max-w-lg`.
- Main kid summary panel uses `rounded-3xl`, border, subtle teal-to-white gradient, centered content, and large points number.
- Rewards/history switch uses a pill segmented control.
- Claim buttons use teal pill buttons.

### User Stories

- As a kid, I want to see my points immediately so I know how close I am to a reward.
- As a kid, I want to claim available rewards myself so the system feels participatory.
- As a parent, I want kids to access their view without email/password so setup is low-friction.
- As a kid, I want history to show what I earned and spent so points feel transparent.

## Insights

### Functional Requirements

Insights display household progress when data exists:

- Empty state with chart emoji and copy when there is no data.
- Trend badge using configured trend copy.
- Total tasks.
- Total points.
- Weekly chart:
  - Seven-day bar chart.
  - Today highlighted.
  - Per-kid counts stacked by day.
- Kid summary cards:
  - Avatar and name.
  - Tasks completed.
  - Points earned.
  - Current streak.
- Top tasks list with completion counts.
- Advanced analytics panel if analytics events exist:
  - Week growth percent.
  - Top events and counts.

### Design Requirements

- Use white cards with rounded corners and slate borders.
- Chart height is fixed to avoid layout shift.
- Highlight today in teal.
- Use compact, uppercase section headings.

### User Stories

- As a parent, I want weekly activity trends so I can understand whether routines are improving.
- As a parent, I want per-kid summaries so I can compare progress fairly.
- As a parent, I want top tasks so I know which chores are actually getting done.

## Siri Shortcuts And Automation

### Siri/API Token

- Shortcuts page shows an iOS Siri integration section.
- Owner can generate or regenerate a token.
- Token is shown once after generation.
- If a token already exists, show active-token status.
- API documentation is shown inline:
  - `POST {apiUrl}`
  - JSON body with `token`, `kid_id`, and `task_id`.
- If kids and tasks exist, page lists their IDs and names for shortcut configuration.

### WhatsApp

- WhatsApp section includes:
  - Number input with `+216...` placeholder.
  - Enable notifications checkbox.
  - Save action.
- Task logging calls WhatsApp notification service after completion.

### Calendar

- Calendar section shows calendar feed description.
- If calendar URL exists, show read-only feed URL.

### Native App

- Native app section shows configured bundle ID.
- Default bundle ID from config: `tn.pointly.famille`.
- Native app name from config: `Pointly Famille`.

### User Stories

- As a power user, I want a Siri shortcut token so I can log tasks through iOS automations.
- As a parent, I want kid/task IDs visible so I can configure shortcuts without digging into the database.
- As a parent, I want WhatsApp notifications so household updates can reach me outside the app.
- As a parent, I want a calendar feed so chore activity can appear in calendar workflows.

## Acceptance Criteria

- Onboarding blocks progress until required household name and kid names are provided.
- Onboarding requires at least one starter task.
- Completing onboarding redirects to dashboard.
- Dashboard shows setup checklist until kids, tasks, and rewards exist.
- Dashboard recent activity can be filtered by kid.
- Logging blocks duplicate task completion for the same kid on the same day.
- Logging applies 2x points when the kid’s active Doubler task is completed.
- Logging updates streak only once per day.
- Kid view shows rewards as claimable only when balance is sufficient.
- Kid reward claims deduct points and show success or error feedback.
- Insights show empty state with no data and charts/cards with data.
- Shortcut token generation is owner-only and token value is shown once.
- WhatsApp settings can be saved and task completion notification is attempted after logging.
