# Billing, Referrals, Payments, And Commerce PRD

## Purpose

This PRD documents Pointly account monetization and growth features: plan limits, owner billing controls, referral tracking, local Tunisia payments, reward card commerce, and upgrade request behavior.

It improves the previous billing/referral PRD by including both observed production UI and local account functionality that was not previously documented.

## Source Evidence

- Production snapshots under `.playwright-mcp/`:
  - Billing tab with Pro Trial, monthly/annual plan selector, Subscribe action, and Terms link.
  - Earn tab with referral link, QR image, referral page name, history, and cap.
- Local implementation:
  - `resources/views/livewire/pointly/family-settings.blade.php`
  - `tunisia-subscription.blade.php`
  - `reward-cards.blade.php`
  - `app/Services/ReferralService.php`
  - `app/Models/Household.php`
  - `config/pointly.php`

## Plan Model

### Current Tier Rules

Household Pro status is determined by the owner user:

- Owner is an active subscriber, or
- Owner is currently on trial.

If neither condition is true, the household is treated as Free.

### Free Limits

Configured in `config/pointly.php`:

| Resource | Free Limit | Pro Limit |
| --- | ---: | --- |
| Kids | 2 | Unlimited |
| Active tasks | 5 | Unlimited |
| Active rewards | 3 | Unlimited |

### Pro-Only Features

- Unlimited kids, tasks, and rewards.
- Per-task kid assignments.
- Pinned Doubler task.
- Owner-level advanced integrations and commercial controls where enabled.

### User Stories

- As a parent on Free, I want clear limits so I understand what Pro unlocks.
- As a Pro parent, I want unlimited household setup so the app can scale with my family.
- As a parent, I want trial status to count as Pro so I can test the full product before paying.

## Production Billing Tab

### Observed UI

The production Billing tab shows:

- Heading: `Billing`.
- Trial status, for example: `Pro Trial — 12 days remaining (ends Jun 29, 2026).`
- Plan selection group:
  - Monthly, `$2 CAD per month`.
  - Annual, `save ~17%`, `$20 CAD per year`.
- `Subscribe` button.
- Terms copy:
  - Link to `/terms`.
  - Automatic renewal notice.
  - Taxes may apply.
  - Cancel anytime before next renewal.

### Functional Requirements

- Default plan selection is monthly.
- Parent can switch between monthly and annual.
- Subscribe starts checkout for selected plan.
- Renewal copy must update to match selected plan and price.
- Terms link must remain accessible.
- Trial end date should be shown as an absolute date plus remaining days.

### Acceptance Criteria

- Billing tab displays current plan/trial state.
- Selecting annual changes selected plan.
- Subscribe uses the selected billing interval.
- Terms link opens `/terms`.
- Renewal notice is visible before purchase.

## Local Settings Billing Controls

### Owner Experience

In the settings billing tab:

- Owner sees a message that the owner manages billing.
- Owner gets a link to the subscription route.
- If Pro, show Pro active status.
- If Free, show free-plan status.

### Co-Parent Experience

If the current user is not the household owner:

- Show message explaining co-parent billing limitations.
- Show `Request upgrade` action.
- When clicked, owner receives `UpgradeRequestNotification`.
- UI shows upgrade request confirmation when session flag exists.

### User Stories

- As a household owner, I want billing controls centralized so only one person manages payment.
- As a co-parent, I want to request an upgrade without needing owner credentials.
- As an owner, I want to be notified when a co-parent needs Pro features.

## Referrals / Earn Program

### Production Earn Tab

Observed production UI includes:

- Heading: `Refer a family, earn 1 month of Pro`.
- Qualification copy: referred family must redeem 2 rewards across 3 active days.
- Cap copy: up to 12 months earned.
- Read-only referral URL, for example `https://www.pointly.family/?ref=qj7q-cyhg-5c5`.
- `Copy` button.
- QR code image.
- Helper copy: friend can scan to join.
- Counter: `Pro months from referrals: 0 / 12`.
- Referral page name section:
  - Optional display name shown on the landing page.
  - Default when blank: `A Pointly family`.
  - Text input and `Save` button.
- Referral history section with empty state.

### Local Referral Implementation

The local settings referral tab exposes:

- Household referral code.
- Referral link: `/?ref={household.referral_code}`.
- Received referral status if the household was invited by another household.
- Sent referral history with referred household and status.

Referral service behavior:

- Records signup only when referrer exists and is not the same household.
- Does not duplicate a referral for the same referee household.
- New referral status starts as `pending`.
- Crediting:
  - Only pending referrals can be credited.
  - Credit is currently applied to the referrer owner’s `trial_ends_at`.
  - If the owner has a future trial end, add one month to it.
  - Otherwise set trial end to one month from now.
  - Referral status becomes `credited`.
- Referral cap:
  - Maximum credited referrals per referrer is `pointly.referral_max_months`, currently 12.
  - If cap reached, referral status becomes `cap_reached`.

### Important Product Gap

The production copy says both households receive `+1 month`, but the current local `ReferralService::creditReferrer()` credits only the referrer owner. If the intended product requirement is mutual credit, implementation should add referee credit as well.

### Referral Statuses

Documented statuses:

- `pending`
- `credited`
- `cap_reached`

Additional UI should gracefully handle unknown statuses.

### User Stories

- As a parent, I want a referral link and QR code so I can share Pointly with another family.
- As a parent, I want to see how many Pro months I have earned so I understand referral value.
- As a referred family, I want the app to remember who referred me during onboarding.
- As a product owner, I want a monthly credit cap so referrals cannot create unlimited free Pro.

### Acceptance Criteria

- Every household has a unique referral code.
- Referral link includes `?ref={code}`.
- Signup through referral records a pending referral during onboarding.
- Referrals are not created for self-referrals.
- Duplicate referee signups do not create multiple referral records.
- Credited referrals add one month to referrer owner trial/subscription access.
- A household cannot earn more than 12 referral months through this program.
- Referral history shows sent and received referrals with statuses.

## Local Tunisia Payments

### Availability

The Tunisia payment flow is controlled by `POINTLY_TUNISIA_PAYMENTS_ENABLED`, defaulting to enabled in config.

### Owner-Only Access

- Non-owners see owner-only notice.
- If payments are not configured, show not-configured notice.
- If a pending payment order exists, show pending order state.

### Payment Flow

1. Owner opens subscription/payment page.
2. Owner chooses billing cycle:
   - Monthly.
   - Yearly.
3. Owner selects a plan.
4. Owner chooses a local payment method.
5. System shows amount in TND and method-specific instructions.
6. Owner submits:
   - Payment reference.
   - Proof file, image or PDF.
   - Optional notes.
7. System creates a pending order and shows submitted state.

### Supported Local Methods

The UI supports method-specific instructions for:

- D17:
  - D17 number.
  - Account name.
- Bank transfer:
  - Bank name.
  - RIB.
  - Account holder.
- Postal transfer:
  - CCP.
  - RIB.
  - Account holder.

### Pending State

If a pending order exists:

- Show pending title.
- Show order ID.
- Show amount in TND.
- Show localized status.

### User Stories

- As a Tunisia-based owner, I want local payment methods so I can subscribe without international card friction.
- As an owner, I want payment instructions tailored to the selected method so I can complete transfer correctly.
- As an admin/operator, I want proof and reference captured so manual payment review is possible.

### Acceptance Criteria

- Non-owner cannot submit local payment.
- Owner cannot submit payment without selecting plan and method.
- Amount is shown in TND with three decimal places.
- File upload accepts images and PDFs.
- Submitted orders enter a pending review state.
- Existing pending order blocks duplicate submissions until resolved.

## Reward Cards Commerce

### Feature Availability

Reward cards are enabled by `POINTLY_REWARD_CARDS_ENABLED`, defaulting to true.

### Owner-Only Access

- Non-owners see owner-only notice.
- Owners can access:
  - Shop.
  - Orders.
  - Activate.

### Shop Flow

- Show reward card products with:
  - Title.
  - Description.
  - Price in TND.
  - Included Pro duration in months.
  - Delivery included note.
- Quantity controls:
  - Increment.
  - Decrement.
  - Quantity display.
- If cart has items, show checkout panel.
- Checkout collects:
  - Recipient name.
  - Phone.
  - Governorate.
  - City.
  - Address line.
  - Optional notes.
- Governorate list comes from config and includes all Tunisian governorates.
- Checkout uses cash-on-delivery notice and total.
- Place order creates an order and transitions to success.

### Orders Flow

- Orders tab lists prior orders.
- Each order shows:
  - Order ID.
  - Status badge.
  - Total in TND.
  - Created date.
  - Ordered line items.
- Empty state appears when there are no orders.

Supported order statuses in UI styling:

- `pending`
- `shipped`
- `delivered`
- `cancelled`

### Activate Flow

- Owner enters activation code in format placeholder `PLT-XXXX-XXXX`.
- Activation applies reward card benefit.
- Success message appears after activation.

### User Stories

- As an owner, I want to buy reward cards so I can gift or extend Pro access offline.
- As an owner in Tunisia, I want cash-on-delivery ordering so purchase fits local payment habits.
- As an owner, I want to track order status so I know whether my card has shipped.
- As an owner, I want to activate a physical card code so Pro time is applied to my household.

### Acceptance Criteria

- Only owner can shop, view orders, or activate codes.
- Cart quantity cannot go below zero.
- Checkout requires recipient, phone, governorate, city, and address.
- Order total is calculated from selected product quantities.
- Success state shows last order ID.
- Activation rejects invalid or already-used codes and confirms valid activation.

## Commercial Design Requirements

- Billing and commerce screens should preserve the broader app style:
  - White cards, slate borders, rounded corners.
  - Teal for positive/primary actions.
  - Slate/black for selected tabs and important primary actions.
  - Amber for pending states.
  - Red/rose for cancelled, invalid, or destructive states.
- Prices should be prominent and use heavy font weight.
- Payment instructions should use clear definition-list style labels.
- Order/payment statuses should use colored pill badges.
- Referral URL fields should be read-only, selectable, and paired with an explicit copy control.
- QR code should be large enough for mobile scanning.

## Metrics

Recommended metrics to track:

- Billing tab views.
- Plan selection changes.
- Checkout starts by monthly vs annual.
- Upgrade requests from co-parents.
- Referral link copies.
- Referral QR views/scans where measurable.
- Referral signups.
- Referral credits.
- Local payment submissions.
- Reward card orders and activation success/failure.

## Open Product Decisions

- Decide whether referral credit should apply to both referrer and referee. Production copy says both; local service credits only referrer.
- Decide whether CAD Stripe pricing and TND local payment plans are both active in production or represent separate market flows.
- Decide whether referral page name customization exists in the local Laravel implementation or only production React SPA.
- Decide whether reward card purchases should be available to all Pro households or only specific markets.
