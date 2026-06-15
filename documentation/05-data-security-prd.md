# Data and Security PRD

## Core Data Model

### Users

- id
- email
- display_name
- avatar_emoji
- created_at

### Households

- id
- name
- owner_user_id
- subscription_status
- referral_code
- referred_by_household_id
- streak_enabled
- bonus_chore_enabled
- created_at

### Household Members

- id
- household_id
- user_id
- role
- display_name
- avatar_emoji
- created_at

Roles:

- owner
- parent

### Household Invites

- id
- household_id
- email
- token
- role
- expires_at
- accepted_at
- created_at

### Kids

- id
- household_id
- name
- avatar_emoji
- public_token
- created_at
- archived_at

### Tasks

- id
- household_id
- name
- emoji
- points
- recurring
- sort_order
- archived_at
- created_at

### Task Assignments

- id
- household_id
- task_id
- kid_id
- created_at

### Rewards

- id
- household_id
- name
- emoji
- point_cost
- archived_at
- created_at

### Completions

- id
- household_id
- kid_id
- task_id
- points_earned
- logged_by_user_id
- bonus_type
- completed_at

Bonus types:

- none
- daily_doubler
- streak_bonus
- pinned_doubler

### Redemptions

- id
- household_id
- kid_id
- reward_id
- points_spent
- redeemed_at

### Task Bonuses

- id
- household_id
- kid_id
- task_id
- bonus_type
- date
- pinned
- claimed_completion_id

### Shortcut Tokens

- id
- household_id
- token_hash
- created_at
- revoked_at

### Subscriptions

- id
- household_id
- provider
- provider_customer_id
- provider_subscription_id
- status
- plan
- trial_ends_at
- current_period_ends_at

### Referrals

- id
- referrer_household_id
- referee_household_id
- status
- signup_at
- credited_at

### Analytics Events

- id
- household_id
- user_id
- kid_id
- event_name
- payload
- created_at

## Access Control

### Parent Routes

Authenticated user must be a member of the household.

### Owner Actions

Only owner can:

- Manage billing.
- Delete household/account.
- Transfer ownership if implemented.

### Co-Parent Actions

Co-parent can:

- Log tasks.
- View dashboard.
- Manage tasks/rewards/kids if allowed by product policy.
- Request upgrade from owner.

### Kid Links

- Kid public token must be unguessable.
- Kid view should only expose that kid's data.
- Kid view should not expose parent emails or household member details.
- Parents should be able to regenerate kid links.

## Validation

### Task Validation

- Name required.
- Name max length: 100 characters.
- Points required.
- Points min: 1.
- Points max: 9999.

### Reward Validation

- Name required.
- Name max length: 100 characters.
- Point cost min: 1.
- Point cost max: 9999.

### Parent Validation

- Display name max length: 150 characters.
- Email required for auth users.

## Privacy Requirements

- Children should not need email, phone, or account credentials.
- Store minimal child data: chosen name and emoji.
- Do not sell child or household data.
- Provide account deletion.
- Account deletion removes household data.
- Privacy policy must be available in French and Arabic.
- Terms must be available in French and Arabic.

## Security Requirements

- Row-level security or equivalent authorization checks.
- Server-side validation for all mutations.
- Rate-limit auth, invite, shortcut, and kid-link endpoints.
- Hash shortcut tokens at rest.
- Do not log full tokens.
- Use secure random IDs for kid links and invites.
- Prevent cross-household data access.
- Protect billing webhooks with provider signature validation.

## Audit and Analytics Events

Suggested events:

- onboarding_started
- onboarding_completed
- task_created
- task_completed
- reward_created
- reward_claimed
- kid_created
- invite_created
- invite_accepted
- referral_signup
- upgrade_started
- upgrade_success
- upgrade_cancelled
- account_deleted
- pwa_install_banner_shown
- pwa_install_instructions_opened

