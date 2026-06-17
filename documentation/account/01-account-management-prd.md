# Account, Household, And Settings PRD

## Purpose

This PRD documents the authenticated parent account experience for Pointly, covering household setup, member management, kids, chores, rewards, gamification, localization, and account-level permissions. It improves the previous account PRD by grounding requirements in the observed production UI snapshots and the current Laravel/Livewire implementation.

## Product Context

Pointly is a family chore and reward tracker. Parents create a household, add kids, define point-earning tasks, define point-spending rewards, log completions, and optionally invite another parent into the same household.

Primary account roles:

- `Owner`: the household creator and billing authority. Can edit household settings, manage kids/tasks/rewards, send and cancel invites, manage billing, request or configure integrations, and access owner-only commerce flows.
- `Parent`: invited co-parent. Can participate in household operations but cannot manage owner-only billing or invite controls.
- `Kid`: passwordless child view accessed through a generated kid link. Kids do not authenticate with email/password.

## Source Evidence

- Live production snapshots under `.playwright-mcp/` dated June 17, 2026.
- Production shell HTML from `https://www.pointly.family`, including fonts, PWA metadata, manifest behavior, and bundled assets.
- Local implementation in `app/Livewire/Pointly`, `resources/views/livewire/pointly`, `app/Services`, `app/Models/Household.php`, and `config/pointly.php`.

The current session did not expose a Playwright MCP tool directly. Existing Playwright MCP snapshots and source inspection were used instead.

## Design System Requirements

### Typography

- App shell uses Google Fonts loaded from production HTML:
  - Display: `Fredoka`, weights `600` and `700`.
  - Body/UI: `Nunito`, weights `600`, `700`, and `800`.
- Laravel/Livewire views use utility classes that emphasize bold UI text: `font-bold`, `font-black`, uppercase section labels, and compact helper copy.
- Numeric values such as balances, counts, and prices should use large, heavy weights for quick scanning.

### Color And Visual Style

- Production shell light background: `#FAF8F5`.
- Production shell dark background: `#1c1917`.
- Loading spinner border: `#E0D9D0`, top accent `#F5A200`.
- Authenticated Laravel views use a restrained utility palette:
  - Primary action: teal, commonly `bg-teal-600`, `text-teal-700`, `border-teal-500`.
  - Primary dark action: slate/black, commonly `bg-slate-950`.
  - Surfaces: white cards on slate/off-white backgrounds.
  - Dividers: `border-slate-200` and `border-slate-300`.
  - Muted text: `text-slate-400`, `text-slate-500`, `text-slate-600`.
  - Warning/info: amber backgrounds and text.
  - Danger/destructive: rose/red text and borders.
- Production React snapshots additionally show OKLCH tokens for the SPA:
  - Accent: peach/orange around `oklch(80% .17 72)`.
  - Page: warm off-white around `oklch(97.5% .008 80)`.
  - Card: white in light mode and dark slate in dark mode.

### Component Style

- Cards use `rounded-2xl` or `rounded-3xl` for major panels; smaller task rows use `rounded-xl`.
- Buttons commonly use pill shapes: `rounded-full`.
- Inputs use `rounded-xl`, clear borders, and generous vertical padding.
- Settings tabs are pill buttons in Livewire and tablist controls in the production React snapshots.
- Kid/task/reward entities are represented with emoji avatars as primary visual identifiers.
- Empty states use dashed borders, centered copy, and simple emoji illustrations.

### PWA And App Shell

- Production app dynamically chooses manifest:
  - Default: `/manifest.json`.
  - Kid route: `/api/kid-manifest?id={kid_id}` when `/kid?id=...` is opened.
- PWA metadata includes `apple-mobile-web-app-capable=yes`, app title `Pointly`, theme colors for light/dark, and `apple-touch-icon`.
- `/kid` links must remain mobile-friendly and suitable for adding to a child device home screen.

## Settings Information Architecture

The Livewire settings surface has these tabs:

- `Household`
- `Kids`
- `Tasks`
- `Rewards`
- `Invites`
- `Referrals`
- `Billing`

The production React snapshot shows the equivalent grouped tablist:

- `Family`
- `Tasks`
- `Rewards`
- `Billing`
- `Earn`

Implementation should preserve the same functional grouping even if naming differs by app surface.

## Household Settings

### Functional Requirements

- Owner or parent can view and edit:
  - Household name.
  - Their display name within the household.
  - Their account email as read-only text.
- Gamification toggles:
  - Streaks enabled/disabled.
  - Bonus chore / Doubler enabled/disabled.
- Language selection:
  - French.
  - Arabic.
  - Locale is saved to user profile, applied immediately, and persisted through a `locale` cookie.
- Members list:
  - Show each household member display name.
  - Show role label: owner or parent.
- Free-plan limit warning:
  - If household is not Pro, show a limit warning and link to billing.

### Validation And Data Rules

- Household name is required and max 100 characters.
- Display name is required and max 150 characters.
- Locale changes are limited to `fr` and `ar`.
- Gamification settings update `streak_enabled` and `bonus_chore_enabled` on the household.

### User Stories

- As a parent, I want to rename my household so the app matches how our family refers to itself.
- As a co-parent, I want a household display name so activity and membership are recognizable to others.
- As an Arabic-speaking or French-speaking parent, I want to switch the interface language without leaving settings.
- As a parent, I want to disable streaks or the Doubler if those mechanics stop motivating my kids.

## Kids Management

### Functional Requirements

- Show every active kid as a card with:
  - Avatar emoji.
  - Kid name.
  - Read-only kid access URL.
  - Regenerate-link action.
  - Delete action with confirmation.
- Add a kid with:
  - Name.
  - Avatar emoji.
- Delete kid:
  - Deletes associated completions and redemptions.
  - Deletes the kid record.
- Regenerate kid link:
  - Replaces the kid token.
  - Previous link should no longer be trusted.

### Limits

- Free tier: maximum 2 active kids.
- Pro tier: unlimited kids.

### Validation

- Kid name is required and max 50 characters.
- Add action is blocked when the current plan cannot add more kids.

### User Stories

- As a parent, I want to add each child with a recognizable emoji so I can log tasks quickly.
- As a parent, I want a passwordless kid link so a child can open their view without handling credentials.
- As a parent, I want to regenerate a kid link if it was shared too widely.
- As a parent, I want deleting a kid to remove their points and history so the household state stays consistent.

## Task Management

### Functional Requirements

- Show every active task as a card with:
  - Emoji.
  - Task name.
  - Point value.
  - Delete/archive action.
  - Pro-only pin Doubler action.
  - Pro-only kid assignment controls.
- Add a task with:
  - Name.
  - Emoji.
  - Point value.
- Delete task:
  - Archives the task by setting `archived_at`.
  - Historical completions remain available for history/analytics.
- Pro assignment model:
  - Parents can choose which kids can see each task.
  - Assignment save replaces existing task assignments.
- Production React snapshot also shows:
  - New task form with emoji picker, task name, points, disabled `Add` until valid.
  - Help text: tasks are visible to all kids by default and kid avatars remove assignment.
  - Task examples: Wash hands before meals, Brush teeth, Put toys away, Pack school bag, Set the table, Make bed, Get dressed by myself, Do homework, Empty dishwasher, Clean room, Read for 20 min.

### Limits

- Free tier: maximum 5 active tasks.
- Pro tier: unlimited tasks.

### Validation

- Task name is required and max 100 characters.
- Points are required integer between 1 and 9999.
- Add action is blocked when the current plan cannot add more tasks.

### User Stories

- As a parent, I want each chore to have a point value so effort maps to reward progress.
- As a parent, I want to archive old chores without losing historical activity.
- As a Pro parent, I want some tasks assigned only to specific kids so age-appropriate chores stay clear.
- As a Pro parent, I want to pin today’s Doubler task so I can guide family focus.

## Reward Management

### Functional Requirements

- Show every active reward as a card or row with:
  - Emoji.
  - Reward name.
  - Point cost.
  - Delete/archive action.
- Add a reward with:
  - Name.
  - Emoji.
  - Point cost.
- Delete reward:
  - Archives the reward by setting `archived_at`.
  - Historical redemptions remain available.
- Production React snapshot also shows quick-start reward prompts:
  - Movie night, 100 pts.
  - Ice cream, 75 pts.
  - 30 min screen time, 50 pts.
  - A helper estimate such as `~8 tasks`.

### Limits

- Free tier: maximum 3 active rewards.
- Pro tier: unlimited rewards.

### Validation

- Reward name is required and max 100 characters.
- Point cost is required integer between 1 and 9999.
- Add action is blocked when the current plan cannot add more rewards.

### User Stories

- As a parent, I want rewards to give points a concrete destination.
- As a parent, I want starter reward suggestions so I can finish setup quickly.
- As a parent, I want to remove a reward without destroying past redemption history.

## Gamification

### Streaks

- A streak increments when a kid completes at least one task today and their prior completion date was yesterday.
- If the kid already completed a task today, streak does not increment again.
- If there is a gap, the streak resets to 1.
- Milestones are configurable and currently `[3, 7, 14, 30]`.
- Kid view shows a fire badge when `current_streak > 0`.
- Kid view shows a 7-day completion row with today highlighted.

### Doubler

- When bonus chore is enabled, one eligible task can earn 2x points.
- The first unresolved daily bonus for a kid is reused until claimed.
- If Pro and a pinned Doubler exists for the household today, each kid receives that pinned task as their bonus candidate.
- Otherwise the system randomly selects an active task.
- Once a bonus completion is claimed, the `claimed_completion_id` is recorded.
- Production and local UI labels include `The Doubler`, `Doubler task`, `double points`, and `pinned today`.

### User Stories

- As a kid, I want streaks to show that I have kept up my tasks.
- As a parent, I want the Doubler to make routine chores feel more engaging.
- As a Pro parent, I want to pin the Doubler to encourage a specific task today.

## Invites And Household Membership

### Functional Requirements

- Owner can invite a co-parent by email.
- Owner can cancel a pending invite.
- Pending invites display email and relative expiry.
- Non-owner members see owner-only messaging instead of invite controls.
- Invite acceptance supports:
  - Invalid token state.
  - Expired token state.
  - Already accepted state.
  - Valid invite state.
  - Guest sign-in/sign-up links with redirect back to invite token.
  - Authenticated accept action.

### Invite Rules

- Only household owner can create or cancel invites.
- Invite email is normalized to lowercase and trimmed.
- Inviting an existing member is rejected.
- Creating a new invite for the same pending email removes prior active invites for that email.
- Invite expires after 7 days.
- Accepting requires the authenticated user email to match invite email.
- A user already in a household cannot accept another household invite.
- Accepted member role is `Parent`.

### User Stories

- As a household owner, I want to invite a co-parent so another adult can help log tasks.
- As an invited parent, I want the invite link to guide me through sign-in or registration.
- As an owner, I want to cancel an unused invite so access can be controlled.

## Permissions And Ownership

- Billing management is owner-only.
- Upgrade request is available to non-owner parents.
- Invite management is owner-only.
- Reward card shop/order/activation is owner-only.
- Local payments are owner-only.
- Task assignment and pinned Doubler are Pro-only.
- Free plan limits apply at add time for kids, tasks, and rewards.

## Accessibility Requirements

- Keep skip link to `#main-content`.
- Use semantic headings for page title and section titles.
- Use clear button labels such as `Delete`, `Save`, `Regenerate link`, and `Send`.
- Destructive actions must require confirmation.
- Tab controls must visibly indicate active state.
- Read-only URLs should be selectable and copyable.

## Acceptance Criteria

- A parent can update household name and display name and see persisted values after refresh.
- Locale switching to French or Arabic persists across navigation.
- Free households cannot exceed 2 kids, 5 tasks, or 3 rewards.
- Pro households can exceed those limits.
- Deleting tasks/rewards archives them and keeps historical activity.
- Deleting a kid removes their completions and redemptions.
- Owner can send and cancel an invite; non-owner cannot.
- Invite acceptance rejects invalid, expired, mismatched-email, and already-household users.
- Kid link regeneration produces a new access token.
- Gamification toggles affect task logging and kid view indicators.
