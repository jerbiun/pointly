# Feature PRDs

## Landing Page

### Goal

Explain the product and convert parents to signup.

### Requirements

- Hero section with brand, value proposition, and primary CTA.
- CTA labels in French and Arabic.
- Login link.
- Sections:
  - How it works.
  - Parent testimonials.
  - Pricing.
  - FAQ.
  - Privacy and Terms footer.
- Mention chores, points, rewards, streaks, daily Doubler, kid links, and PWA install.
- Show referral banner when referral code exists in URL.

## Task Management

### Goal

Parents can create and manage chores.

### Requirements

- Add task with name, emoji, point value, recurring flag, and sort order.
- Edit task name, emoji, and points.
- Remove task with confirmation modal.
- Keep historical logs when a task is removed.
- Assign task to all kids by default.
- Allow per-kid task filtering in Pro.
- Validate points between 1 and 9999.
- Validate task name length.

### Free/Pro Behavior

- Free: 5 active tasks.
- Pro: unlimited tasks and per-kid filtering.

## Reward Management

### Goal

Parents define rewards children can spend points on.

### Requirements

- Add reward with name, emoji, and point cost.
- Edit reward.
- Remove reward with confirmation modal.
- Removed rewards should no longer appear to kids.
- Validate reward cost between 1 and 9999.
- Validate reward name length.

### Free/Pro Behavior

- Free: 3 active rewards.
- Pro: unlimited rewards.

### Tunisia Reward Examples

- 30 minutes d'écran.
- Choisir le dîner.
- Sortie au parc.
- Petit cadeau.
- Cinéma.
- Temps PlayStation.
- Glace, crêpe, or bambalouni.

## Kid Management

### Goal

Parents manage children in a household.

### Requirements

- Add kid.
- Edit kid name.
- Edit emoji avatar.
- Delete kid with confirmation.
- Deleting a kid removes that kid's points, completions, redemptions, and history.
- Generate secure kid link.
- Allow kid link regeneration.

### Free/Pro Behavior

- Free: 2 kids.
- Pro: unlimited kids and custom emoji per kid.

## Streaks and Bonuses

### Goal

Increase motivation through lightweight gamification.

### Requirements

- Track daily completion streak per kid.
- Show milestone celebrations at 3, 7, 14, and 30 days.
- Daily Surprise Doubler randomly chooses one task for 2x points.
- Streak bonus can make one task worth 2x points.
- Parent can enable/disable streaks.
- Parent can enable/disable bonus chores.
- Pro parent can pin today's Doubler task manually.

## Insights

### Goal

Help parents understand household activity.

### Requirements

- Weekly task completion chart.
- Stacked bars by kid.
- Today highlighted.
- Total tasks this week.
- Total points this week.
- Per-kid summary:
  - Tasks completed.
  - Points earned.
  - Current streak.
- Top tasks this week.
- Empty state when no tasks are logged.
- Trend labels:
  - Quiet week.
  - Slower than usual.
  - Busier than normal.
  - Busiest in a while.

## Household Settings

### Requirements

- Edit household name.
- Edit parent display name.
- Show current user email.
- Show household members.
- Show owner vs parent role.
- Sign out.
- Delete account after typed confirmation.
- Delete all household data during account deletion.

## Invites

### Goal

Let another adult join the household.

### Requirements

- Generate invite token/link.
- Invite accept page.
- Sign in to accept.
- Sign up and accept.
- Show failed/expired invite state.
- Assign invited user as co-parent.
- Show pending invites and expiration dates.
- Cancel pending invite.

## Referrals

### Goal

Create a parent referral growth loop.

### Requirements

- Household referral code and link.
- Landing page detects referral code.
- Show referral banner.
- Track referrer and referred household.
- Credit free Pro month after qualifying signup.
- Show referral history:
  - You invited a family.
  - You were invited.
  - Signup date.
  - Pending or credited status.
- Cap reward months, suggested maximum 12.

## Billing

### Goal

Monetize with a Free and Pro plan.

### Requirements

- Owner-only billing management.
- Co-parent sees owner-only message.
- Co-parent can request owner upgrade by email/notification.
- Checkout flow.
- Billing portal.
- Upgrade success toast.
- Upgrade cancelled event.
- Trial support.
- If Pro expires, extra data is archived/limited but not deleted.

### Tunisia Payment Options

- Paymee.
- Konnect.
- Flouci.
- D17/manual transfer.
- Stripe if available through company setup.

## PWA Install

### Requirements

- Web app manifest.
- Apple touch icon.
- Theme colors.
- iOS Safari install banner.
- Add-to-home-screen instructions.
- Optional per-kid manifest for kid-specific installed app name/icon.

## Siri Shortcuts

### Goal

Allow iOS users to log chores with Apple Shortcuts.

### Requirements

- Shortcut token page.
- Copy token.
- Regenerate token and invalidate old shortcuts.
- API endpoint `/api/log`.
- Task and kid IDs for shortcut setup.
- Token authentication.

### Priority

Post-MVP unless iPhone automation is a key audience requirement.

