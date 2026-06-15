# Functional PRD

## Main Routes

- `/` landing page
- `/signup`
- `/login`
- `/update-password`
- `/onboarding`
- `/dashboard`
- `/log`
- `/kid?id=...`
- `/settings`
- `/settings?tab=household`
- `/settings?tab=tasks`
- `/settings?tab=rewards`
- `/settings?tab=billing`
- `/settings?tab=referrals`
- `/settings/shortcuts`
- `/invite?token=...`
- `/insights`
- `/privacy`
- `/terms`

## Authentication

### Requirements

- Email/password signup.
- Email/password login.
- Password recovery.
- Password update route.
- Auth guard for private parent routes.
- Redirect authenticated users from landing page to the app.
- Store parent profile with display name, email, avatar emoji, and household role.

### Roles

- Owner.
- Parent/co-parent.
- Child without login account.

## Onboarding

### Goal

Move a new parent from signup to a usable household quickly.

### Steps

1. Ask for family/household name.
2. Add kids.
3. Choose starter tasks.
4. Save and open parent dashboard.

### Kid Fields

- Name.
- Emoji avatar.
- Approximate age group.

### Age Groups

- Under 5.
- 5-8.
- 9-12.
- 13+.

### Starter Task Library

Original task examples:

- Brush teeth, 3 pts.
- Feed the pet, 5 pts.
- Put toys away, 3 pts.
- Get dressed by myself, 5 pts.
- Wash hands before meals, 2 pts.
- Make bed, 5 pts.
- Set the table, 5 pts.
- Pack school bag, 5 pts.
- Read for 20 min, 10 pts.
- Do homework, 10 pts.
- Clean room, 10 pts.
- Empty dishwasher, 10 pts.
- Take out recycling, 10 pts.
- Vacuum living room, 15 pts.
- Walk the dog, 10 pts.
- Practice instrument, 10 pts.
- Cook dinner, 20 pts.
- Do laundry, 15 pts.
- Mow the lawn, 20 pts.

Tunisia-friendly additions:

- Ranger le cartable.
- Préparer les affaires de l'école.
- Débarrasser la table.
- Ranger les chaussures.
- Aider avec les courses.
- Arroser les plantes.
- Réviser les leçons.

## Parent Dashboard

### Goal

Give parents a fast overview and a quick way to log tasks.

### Requirements

- Show household and kids overview.
- Show today's task count.
- Show dashboard insight carousel.
- Show next reward progress per kid.
- Show recent activity.
- Filter activity by kid.
- Delete/reverse task completions and reward redemptions.
- Link to logging, settings, insights, and kid pages.
- Show setup checklist for new households.

### Recent Activity Items

Completion:

- Task name.
- Kid name.
- Timestamp.
- Logged by.
- Positive points.

Redemption:

- Reward name.
- Kid name.
- Timestamp.
- Negative points.

## Log Task Flow

### Flow

1. Select kid.
2. Select task.
3. Save completion.
4. Add points to kid balance.
5. Show celebration/confirmation screen.

### Requirements

- Show kid cards with current balances.
- Show available tasks for selected kid.
- Mark tasks already completed today.
- Apply daily Doubler or streak bonus when active.
- Show points earned and updated balance.
- Return quickly to logging flow.

## Kid View

### Access

- Child opens a secure link like `/kid?id=...`.
- Child does not need an account.
- Link ID/token must be unguessable.

### Requirements

- Show kid avatar and name.
- Show point balance.
- Show streak count.
- Show 7-day streak progress.
- Show active double-points status.
- Rewards tab.
- My History tab.
- Claim reward when enough points.
- Show not-enough-points error.
- Show claim success animation.
- Show invalid/stale link message.

