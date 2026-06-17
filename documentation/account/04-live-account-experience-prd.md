# Live Account Experience PRD

## Purpose

This PRD documents the authenticated Pointly production account experience observed with Playwright MCP on June 17, 2026. It covers the live parent account, kid view, task logging, settings, billing, referrals, shortcuts, visible UI style, user stories, use cases, and acceptance criteria.

The audit used the account `khalil.jerbi@otospex.com`. Secrets are intentionally not stored in this document.

## Source Evidence

- Live production login and authenticated routes at `https://www.pointly.family`.
- Playwright MCP navigation, snapshots, route text extraction, control extraction, and computed style inspection.
- Observed routes:
  - `/dashboard`
  - `/log`
  - `/insights`
  - `/kid?id={kid_id}`
  - `/settings`
  - `/settings?tab=tasks`
  - `/settings?tab=rewards`
  - `/settings?tab=billing`
  - `/settings?tab=referrals`
  - `/settings/shortcuts`

## Product Summary

Pointly is a family chore, points, reward, and light gamification app. Parents manage a household, add kids, configure point-earning tasks, define rewards, log completed tasks, track weekly activity, share kid-device setup links, invite another parent, manage billing, and promote the app through referrals. Kids have a simplified profile view that shows points, streaks, rewards, and history without exposing parent controls.

## Primary Personas

- Parent owner: manages the household, billing, referrals, kids, tasks, rewards, invites, and account safety.
- Co-parent: joins a household through invite and helps operate the family account.
- Kid: views their own points, streak, rewards, and history through a kid-specific link.
- Referred family: receives a referral link or QR code and can sign up through the referring household.

## Design And UI Style

### Typography

- Body/UI font: `Nunito, system-ui, sans-serif`.
- The app uses bold, friendly, rounded text treatment for family and kid-focused interactions.
- Labels frequently use compact uppercase text, for example `TODAY`, `PICK A TASK`, and `THIS WEEK`.
- Numeric values such as points and counts are visually prominent and optimized for quick scanning.

### Colors

Observed computed style tokens:

| Token | Value | Usage |
| --- | --- | --- |
| App background | `oklch(0.975 0.008 80)` | Warm off-white page background |
| Foreground text | `oklch(0.18 0.015 80)` | Main body text |
| Card surface | `oklch(1 0 0)` | Header, cards, and summary panels |
| Accent | `oklch(80% .17 72)` | Warm orange/peach brand accent |
| Muted | `oklch(44% .015 80)` | Secondary copy and low-emphasis labels |

Visual styling:

- Cards and grouped panels use white surfaces on a warm background.
- Large dashboard summary panels use approximately `16px` radius.
- Navigation and icon links use smaller radii around `8px`.
- Buttons combine icon/emoji identity with direct labels.
- Kid avatars are emoji-led and appear as primary entity identifiers.
- The UI is mobile-first, vertically stacked, and dense enough for repeated daily use.

### Interaction Style

- Parent flows use full-page sections and inline editors instead of heavy modal chrome.
- Dangerous actions require explicit confirmation, such as typing the household name before deleting.
- Kid-facing screens are simplified, large-touch-target, and emotionally lighter than parent settings.
- The app includes a `Skip to content` accessibility link on observed authenticated pages.

## Information Architecture

### App Header

Observed on parent routes:

- `Pointly` home link routes to `/dashboard`.
- Settings icon/link routes to `/settings` from the dashboard.
- Settings pages show breadcrumb-style context: `Pointly / Settings`.

Acceptance criteria:

- The Pointly brand link must always return parents to the dashboard.
- Authenticated pages must expose a skip link for keyboard and screen-reader users.
- Settings must remain reachable from the dashboard without relying on browser navigation.

## Dashboard

### Observed UI

Route: `/dashboard`

The dashboard shows:

- Household name: `My Family`.
- Time-based greeting: `GOOD MORNING`.
- Kid cards:
  - `fifo`, bear avatar, `4 pts`.
  - `lilo`, butterfly avatar, `0 pts`.
- Today insight card:
  - `Insights ->`
  - `2 pts`
  - `same as yesterday`
  - `1 task logged`
  - Per-kid weekly activity, for example `fifo: active 2 of 7 days this week`.
- Getting started checklist:
  - `Add your kids` completed.
  - `Add tasks to log` completed.
  - `Set up reward goals ->`
  - `Share with another family ->`
  - Dismiss control.
- Primary action: `+ Log task`.

### Functional Requirements

- Parents can see household-level status immediately after login.
- Each kid card links to that kid's profile route.
- The insight card links to weekly insights.
- The setup checklist must reflect account progress and allow dismissal.
- The log task action must be persistent and visually easy to find.

### User Stories

- As a parent, I want to see each kid's current points so I can decide who needs attention.
- As a parent, I want a quick daily summary so I can understand today's activity without opening reports.
- As a new parent, I want setup prompts so I can finish configuring rewards and referrals.
- As a parent, I want one obvious task logging action so daily use is fast.

### Use Cases

- Parent opens Pointly after breakfast and logs the first completed chore.
- Parent checks whether both kids have been active this week.
- Parent follows the setup checklist to add reward goals.

### Acceptance Criteria

- Dashboard loads after successful authentication.
- Kid point totals are visible without scrolling on common mobile viewports.
- `+ Log task` opens the task logging flow.
- `Insights ->` opens weekly insights.
- Dismissing the setup checklist removes or hides that checklist for the current account state.

## Task Logging

### Observed UI

Route: `/log`

Initial state:

- Heading: `Who did a task?`
- Kid choices:
  - `fifo`, `4 pts`.
  - `lilo`, `0 pts`.

After selecting `fifo`:

- Selected kid summary with avatar, name, points, and `change`.
- `Cancel` link.
- Section label: `PICK A TASK`.
- Task list with emoji, task name, completion status, and points:
  - `Wash hands before meals`, `done`, `+2 pts`.
  - `Brush teeth`, `+3 pts`.
  - `Put toys away`, `+3 pts`.
  - `Pack school bag`, `+5 pts`.
  - `Set the table`, `+5 pts`.
  - `Make bed`, `+5 pts`.
  - `Get dressed by myself`, `+5 pts`.
  - `Do homework`, `+10 pts`.
  - `Empty dishwasher`, `+10 pts`.
  - `Clean room`, `+10 pts`.
  - `Read for 20 min`, `+10 pts`.

### Functional Requirements

- Task logging is a two-step flow: choose kid, then choose task.
- Already completed tasks for the selected kid and day are marked with `done`.
- Each task displays the exact points awarded.
- Parents can change the selected kid before logging.
- Parents can cancel back out of the flow.

### User Stories

- As a parent, I want to log a chore in two taps so the habit stays lightweight.
- As a parent, I want completed tasks marked so I do not accidentally duplicate today's chores.
- As a parent, I want the point value visible before logging so I can explain it to my child.

### Use Cases

- Parent selects a kid and logs `Brush teeth`.
- Parent starts with the wrong kid and uses `change` before selecting a task.
- Parent sees that a task is already done and chooses a different task.

### Acceptance Criteria

- Selecting a kid updates the page to show only task choices.
- Task buttons include emoji, title, completion state when applicable, and points.
- Completed-state display does not obscure the task name or point value.
- Canceling leaves the logging flow without changing points.

## Kid Profile

### Observed UI

Route: `/kid?id={kid_id}`

For `fifo`, the kid view shows:

- Back control.
- Large kid avatar and name.
- Current balance: `4 pts`.
- Streak indicator: `2`.
- Doubler progress: `5 more days to Doubler`.
- Tabs:
  - `Rewards`
  - `My History`
- Empty reward state:
  - Gift icon.
  - `No rewards yet`.
  - `Ask a grown-up to add some!`

### Functional Requirements

- Kids can view their point balance without parent settings.
- Kids can switch between rewards and history.
- Kids see streak and Doubler progress when gamification is enabled.
- Empty reward states must be encouraging and clearly tell the child to ask a grown-up.

### User Stories

- As a kid, I want to see my points so I know how close I am to a reward.
- As a kid, I want to see rewards so I know what I can earn.
- As a kid, I want to see history so I can remember what I completed.
- As a parent, I want the kid view to avoid billing, invite, and delete controls.

### Use Cases

- Parent opens a kid link on a child's device.
- Kid checks whether they have enough points for a reward.
- Kid checks streak progress after completing chores.

### Acceptance Criteria

- Kid routes do not expose parent account controls.
- The balance, avatar, name, streak, and Doubler progress are visible.
- Rewards and history tabs are touch-friendly.
- Empty states are visible when no rewards are configured.

## Insights

### Observed UI

Route: `/insights`

The insights page shows:

- Date range: `Jun 11 - Jun 17`.
- Week strip: `T F S S M T W`.
- Weekly summary: `2 tasks - 4 pts earned`.
- By-kid breakdown:
  - `fifo`: `2 tasks - 4 pts`, streak `2`.
  - `lilo`: `0 tasks - 0 pts`.
- Top tasks:
  - `Wash hands before meals x2`.

### Functional Requirements

- Show current week activity by date range.
- Summarize total tasks and points.
- Break activity down by kid.
- Highlight top completed tasks and counts.

### User Stories

- As a parent, I want a weekly view so I can spot who is participating.
- As a parent, I want top tasks so I know which habits are working.
- As a parent, I want points and task counts together so effort and reward are both visible.

### Acceptance Criteria

- Insights are reachable from the dashboard summary card.
- Weekly totals match the visible per-kid and top-task data.
- Zero-activity kids are still shown.

## Settings: Family

### Observed UI

Route: `/settings`

Visible tabs:

- `Family`
- `Tasks`
- `Rewards`
- `Billing`
- `Earn`

Family tab sections:

- Parents:
  - Household name: `My Family`.
  - Role: `Owner`.
  - Editable parent name field with placeholder `Your name`.
  - `Sign out`.
  - Pending invite with expiry date, for example `expires 6/23/2026`.
  - `Revoke`.
  - `+ Invite another parent`.
- Kids:
  - Kid rows with avatar, name, age, rename, remove, and phone setup.
  - `Set up fifo's phone`, `Share ->`.
  - `Set up lilo's phone`, `Share ->`.
  - `+ Add a kid`.
- Danger Zone:
  - Change password.
  - Delete household.

### Invite Parent Flow

Observed after pressing `+ Invite another parent`:

- Helper text: send the link by iMessage, WhatsApp, or email.
- Optional email field: `Their email (optional)`.
- `Get link`.
- `Done`.

Acceptance criteria:

- Parent can create an invite link with or without an email address.
- Pending invites show expiry and can be revoked.
- Invite copy should clarify that the recipient joins the household.

### Kid Management Flow

Observed add kid state:

- Title: `Add a kid`.
- Avatar selector button, default `lion`.
- `Kid's name`.
- `Age (optional)`.
- `Cancel`.
- `Add`.

Observed rename state:

- Inline name field.
- Inline age field.
- `Save`.
- Cancel/close control.

Functional requirements:

- Parent can add a kid with name and optional age.
- Parent can rename a kid and update age inline.
- Parent can remove a kid through a dedicated remove action.
- Parent can open a phone setup/share flow for each kid.
- Kid rows must keep avatar, name, age, and actions readable on mobile.

### Account Safety Flow

Observed change password state:

- Triggering change password shows `Check your email`.
- The app sends a password reset link to the account email.
- A cancel control remains visible.

Observed delete household state:

- Confirmation heading: `Delete household?`
- Explains permanent deletion of kids, tasks, rewards, and history.
- Requires typing the household name, for example `My Family`.
- `Cancel`.
- `Delete`.

Acceptance criteria:

- Password change does not expose password fields in the authenticated settings page; it sends an email reset link.
- Household deletion requires exact household-name confirmation.
- Delete confirmation must explain the data loss before allowing deletion.

## Settings: Tasks

### Observed UI

Route: `/settings?tab=tasks`

Features:

- New task composer:
  - Emoji selector button.
  - `New task name`.
  - `Points`.
  - `Add`.
- Info note: tasks are visible to all kids by default, and kid avatars can be tapped to remove them from a task.
- Task list with edit buttons, emoji, task name, points, and assignment toggles.
- Assignment controls show kid avatars, names, and checkmarks.
- Game features:
  - `Streaks`: track consecutive active days and celebrate milestones.
  - `The Doubler`: each day, one task earns 2x points.
- Advanced:
  - `Siri Shortcuts`, `iOS`, opens `/settings/shortcuts`.

### Functional Requirements

- Parent can add tasks with title, emoji, and point value.
- Parent can edit existing tasks.
- Parent can assign or unassign tasks per kid by tapping kid avatars.
- New tasks default to visible for all kids.
- Parent can toggle Streaks and Doubler features.
- Parent can access Siri shortcut setup from the tasks tab.

### User Stories

- As a parent, I want to create a chore with a point value so my family has clear incentives.
- As a parent, I want to assign tasks per kid so chores match age and ability.
- As a parent, I want streaks and a daily Doubler so the system stays engaging.
- As a parent with an iPhone, I want Siri setup instructions so I can log chores by voice.

### Acceptance Criteria

- Adding a task requires a non-empty name and valid point value.
- Task assignment state is visible through checkmarks.
- Game feature toggles preserve their state after navigation.
- The shortcuts link opens the shortcut setup page.

## Settings: Rewards

### Observed UI

Route: `/settings?tab=rewards`

Features:

- Heading: `Rewards`.
- Empty/setup prompt: `Give points a destination`.
- Quick starts:
  - `Movie night - 100 pts`.
  - `Ice cream - 75 pts`.
  - `30 min screen time - 50 pts`.
- New reward composer:
  - Emoji selector.
  - `New reward name`.
  - `Point cost`.
  - `Add`.
- Estimate copy: `~8 tasks`.
- Dismiss control for the setup prompt.

### Functional Requirements

- Parent can add quick-start rewards instantly.
- Parent can create custom rewards with name, emoji, and point cost.
- UI should translate reward cost into approximate task effort when enough data exists.
- Setup prompt can be dismissed.

### User Stories

- As a parent, I want starter rewards so setup is quick.
- As a parent, I want custom rewards so incentives fit my family.
- As a kid, I want rewards visible in my profile so points have a purpose.

### Acceptance Criteria

- Quick-start reward buttons create rewards with predefined cost and label.
- Custom rewards require a non-empty name and positive point cost.
- Added rewards appear in the kid reward view when available.

## Billing

### Observed UI

Route: `/settings?tab=billing`

Features:

- Trial status: `Pro Trial - 12 days remaining (ends Jun 29, 2026).`
- Plan chooser:
  - Monthly: `$2 CAD per month`.
  - Annual: `save ~17%`, `$20 CAD per year`.
- `Subscribe`.
- Terms link to `/terms`.
- Renewal copy:
  - Subscription renews automatically.
  - Taxes may apply.
  - Cancel anytime before next renewal.

### Functional Requirements

- Parent can choose monthly or annual billing.
- Subscribe uses the currently selected plan.
- Trial state and end date are visible.
- Legal/renewal copy is visible before subscribing.

### User Stories

- As a parent, I want to compare monthly and annual prices so I can choose the right plan.
- As a trial user, I want to know when the trial ends so I am not surprised.
- As a subscriber, I want clear renewal terms before paying.

### Acceptance Criteria

- Monthly and annual radio options are mutually exclusive.
- Price copy updates with selected plan.
- Terms link remains accessible before subscription.
- Subscribe cannot silently proceed without selected plan context.

## Referrals And Earn

### Observed UI

Route: `/settings?tab=referrals`

Features:

- Headline: `Refer a family, earn 1 month of Pro`.
- Reward rule: when the referred family redeems 2 rewards across 3 active days, both households get +1 month.
- Cap: up to 12 months earned.
- Referral link field, for example `https://www.pointly.family/?ref=...`.
- `Copy`.
- QR/share prompt: `Show this to a friend - they can scan it to join`.
- Progress: `Pro months from referrals: 0 / 12`.
- Referral page name field.
- Helper: optional, shown on landing page; blank falls back to `A Pointly family`.
- `Save`.
- Referral history empty state.

Note: `/settings?tab=earn` currently displayed the Family tab content in the observed session, while the visible `Earn` tab button exists. The implementation should ensure the Earn tab and referral route resolve consistently.

### Functional Requirements

- Parent can copy a referral link.
- Parent can show a QR code or scan-friendly referral state.
- Parent can set a referral page display name.
- Parent can track earned Pro months against a cap.
- Parent can review referral history.

### User Stories

- As a parent, I want to share a referral link so another family can join.
- As a referring parent, I want to know the qualification rule so I understand when credit is earned.
- As a parent, I want a QR option for in-person sharing.
- As a parent, I want referral history so I can track progress.

### Acceptance Criteria

- Copy button copies the referral URL.
- Saved page name persists and is used on referral landing pages.
- Referral cap is displayed as earned months over 12.
- Empty referral history explains how to start.
- Earn tab routing should open the referral/earn surface rather than defaulting to unrelated family content.

## Siri Shortcuts

### Observed UI

Route: `/settings/shortcuts`

Features:

- Breadcrumb: `Settings / Siri Shortcuts`.
- Shortcut token display.
- `Copy token`.
- `Regenerate`.
- Warning that regenerating invalidates existing shortcuts.
- Setup steps:
  - Open iOS Shortcuts.
  - Add `Get contents of URL`.
  - Use endpoint `https://www.pointly.family/api/log?token={token}`.
  - Set method to `POST`.
  - Set request body to JSON.
  - Add `kid` with exact kid name.
  - Add `task_id` from task list.
  - Read response `message`.
  - Speak the result.
  - Rename shortcut.
  - Add to Siri.
- Task IDs list with one `Copy` control per task.

### Functional Requirements

- Parent can copy the token.
- Parent can regenerate the token.
- Parent can copy each task ID.
- Regeneration must invalidate existing shortcuts.
- The endpoint and JSON requirements must stay visible and exact.

### User Stories

- As a parent, I want to log tasks with Siri so chores can be recorded hands-free.
- As a parent, I want task IDs copied directly so setup is not error-prone.
- As a parent, I want to regenerate a token if I think it was shared incorrectly.

### Acceptance Criteria

- Copy token copies the full token.
- Copy task ID copies only the selected task ID.
- Regenerate requires clear warning because it breaks existing shortcuts.
- Setup instructions remain complete enough to configure a shortcut without external docs.

## Cross-Feature User Journeys

### New Household Setup

1. Parent signs in.
2. Dashboard checklist prompts remaining setup.
3. Parent adds kids in Family settings.
4. Parent verifies or creates tasks in Tasks.
5. Parent adds rewards in Rewards.
6. Parent logs first task from `/log`.
7. Parent checks the kid profile to confirm points and reward state.

### Daily Chore Logging

1. Parent opens dashboard.
2. Parent taps `+ Log task`.
3. Parent selects kid.
4. Parent selects task.
5. Dashboard and insights update points, task count, and streak state.

### Kid Device Setup

1. Parent opens Family settings.
2. Parent taps `Set up {kid}'s phone`.
3. Parent shares or opens the kid-specific link on the child device.
4. Kid sees only kid-safe balance, rewards, history, streak, and Doubler progress.

### Referral Growth

1. Parent opens Earn/referrals.
2. Parent copies referral URL or shows QR.
3. Referred family signs up.
4. Qualification occurs after 2 rewards across 3 active days.
5. Both households receive one Pro month, subject to 12-month cap.

## Non-Functional Requirements

- Mobile-first layout with large tap targets for parent and kid flows.
- Accessible skip link on authenticated routes.
- Clear focus and button states for keyboard users.
- No parent-only controls in kid routes.
- Dangerous actions must require confirmation and be cancelable.
- Copy actions must provide success feedback.
- Empty states should explain the next action.
- Dates and trial expiries should be shown in user-readable format.

## Open Issues And Follow-Ups

- `/settings?tab=earn` displayed Family tab content during the live audit, while `/settings?tab=referrals` displayed the Earn/referral experience. Confirm intended route mapping and update the tab behavior if needed.
- Password reset was triggered from the settings page and immediately showed a `Check your email` state. Confirm whether this action should require an additional confirmation step before sending mail.
- Rewards were empty for the audited household, so reward redemption behavior could not be fully observed from the kid profile.
- Task logging success confirmation was not submitted during the audit to avoid mutating account data.
