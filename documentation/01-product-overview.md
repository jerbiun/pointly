# Product Overview PRD

## Product

Build a Tunisia-localized bilingual version of Pointly for families.

Working names:

- Pointly Tunisia
- Pointly Famille
- Nokat Family

## Core Concept

Parents create a household, add children, define chores/tasks with point values, define rewards, and log completed work. Children earn points and can redeem rewards through a child-friendly page.

## Target Users

### Parent / Household Owner

- Creates the family account.
- Manages household settings.
- Adds kids, tasks, and rewards.
- Logs task completion.
- Manages billing/subscription.
- Invites co-parents.

### Co-Parent

- Joins an existing household.
- Helps manage or log chores depending on permissions.
- Cannot manage billing unless made owner.

### Child

- Does not need an email or password.
- Opens a secure kid link.
- Sees point balance, rewards, streaks, and history.
- Claims rewards when enough points are available.

### Admin / Operator

- Supports users.
- Manages subscriptions if local payment provider needs manual operations.
- Handles abuse, support, and account deletion issues.

## Languages

- French: default parent-facing language option.
- Arabic: full RTL interface.
- Optional future enhancement: Tunisian Arabic copy for informal child-facing text.

## Business Model

Suggested model:

- Free tier for basic household use.
- Pro tier for unlimited usage and advanced features.

Free tier:

- Up to 2 kids.
- Up to 5 active tasks.
- Up to 3 active rewards.
- Streaks.
- Daily Surprise Doubler.
- Kid reward links.

Pro tier:

- Unlimited kids, tasks, and rewards.
- Custom emoji per kid.
- Per-kid task filtering.
- Parent-pinned daily Doubler task.
- Advanced insights.

## Tunisia Adaptation

- Prices should be in TND.
- Payment provider should be selected based on Tunisian availability.
- Candidate providers: Paymee, Konnect, Flouci, D17/manual transfer, or Stripe if the operating company can use it.
- Use Tunisia-friendly chore examples.
- Use `fr-TN` and `ar-TN` date/number formatting.

## Main Product Areas

- Landing website.
- Authentication.
- Onboarding.
- Parent dashboard.
- Task logging.
- Kid view.
- Settings.
- Task management.
- Reward management.
- Kid management.
- Streaks and bonuses.
- Insights.
- Invites.
- Referrals.
- Billing.
- PWA installation.

