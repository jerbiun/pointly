# Roadmap and Implementation Prompt

## MVP Scope

Build first:

1. Authentication.
2. Household onboarding.
3. Add/edit/delete kids.
4. Add/edit/delete tasks.
5. Add/edit/delete rewards.
6. Parent dashboard.
7. Log task flow.
8. Kid view with reward claiming.
9. French/Arabic localization.
10. PWA manifest and mobile install basics.

## Phase 2

Build after MVP:

1. Streaks.
2. Daily Surprise Doubler.
3. Parent-pinned Doubler.
4. Insights dashboard.
5. Co-parent invites.
6. Referrals.
7. Billing and Pro limits.

## Phase 3

Build later:

1. Siri Shortcuts.
2. WhatsApp parent notifications.
3. Advanced analytics.
4. Native mobile wrapper.
5. School/calendar integrations.
6. Admin support console.

## Open Product Decisions

- Final brand name.
- Exact TND pricing.
- Payment provider for Tunisia.
- Whether child-facing Arabic should be Modern Standard Arabic or Tunisian Arabic.
- Whether co-parents can manage all settings or only log tasks.
- Whether task completion can be logged multiple times per day.
- Whether reward claiming requires parent approval or immediately subtracts points.

## Recommended Tech Requirements

- Mobile-first PWA.
- React or Next.js frontend.
- Translation framework with RTL support.
- Database with household-level authorization.
- Secure random public tokens for kid links.
- Server-side mutations for logging, claiming rewards, and billing.
- Optimistic UI where safe.
- Real-time updates optional for MVP, useful for parent/kid sync.

## Implementation Prompt

Use this prompt with Codex or Claude Code:

```text
Build a bilingual French/Arabic family chore tracking PWA for Tunisia, inspired by Pointly.family.

Core users are parents and kids. Parents sign up, create a household, add kids, create tasks with point values, create rewards with point costs, and log completed tasks. Kids access a secure kid link without login, see their point balance, streak, rewards, and history, and can claim rewards when they have enough points.

The app must support French and Arabic with RTL layout for Arabic. Start mobile-first. Implement auth, household onboarding, parent dashboard, task logging, kid view, settings for kids/tasks/rewards, and basic PWA manifest. Use TND-ready pricing fields but billing can be stubbed for MVP.

Prioritize clean data model, secure household access, unguessable kid links, and full localization through translation files. Do not hardcode English strings in components.
```

## Acceptance Criteria for MVP

- A parent can sign up and create a household.
- A parent can complete onboarding in under 3 minutes.
- A parent can add at least one kid.
- A parent can add at least one task.
- A parent can add at least one reward.
- A parent can log a completed task and see points increase.
- A kid can open their link and see their current points.
- A kid can claim a reward when enough points are available.
- French and Arabic can be switched from the UI.
- Arabic layout renders RTL without broken navigation or overlapping text.
- The app can be installed as a PWA on mobile.

