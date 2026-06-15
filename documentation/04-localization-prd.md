# Localization PRD

## Goal

The product must work naturally in French and Arabic for families in Tunisia.

## Language Requirements

- French locale: `fr-TN`.
- Arabic locale: `ar-TN`.
- Arabic interface must use `dir="rtl"`.
- French interface must use `dir="ltr"`.
- Language switcher must be available in the app.
- Persist selected language.
- Auto-detect browser language on first visit.

## Translation Architecture

### Requirements

- All UI copy must live in translation files.
- Do not hardcode English strings inside components.
- Include translation keys for:
  - Navigation.
  - Forms.
  - Buttons.
  - Errors.
  - Toasts.
  - Empty states.
  - Confirmation modals.
  - Onboarding copy.
  - PWA install instructions.
  - Emails.
  - SEO metadata.
  - Privacy and Terms.

## RTL Requirements

- Layout should mirror in Arabic.
- Icons that imply direction must flip when appropriate.
- Avoid hardcoded left/right spacing; use logical CSS where possible:
  - `margin-inline-start`
  - `margin-inline-end`
  - `padding-inline`
  - `border-inline-start`
- Charts should remain readable in Arabic.
- Numeric point values can stay Latin digits for MVP unless Arabic digits are explicitly desired.

## Suggested Core Labels

| English | French | Arabic |
| --- | --- | --- |
| Tasks | Tâches | المهام |
| Rewards | Récompenses | المكافآت |
| Points | Points | نقاط |
| Log task | Valider une tâche | تسجيل مهمة |
| Settings | Paramètres | الإعدادات |
| Dashboard | Tableau de bord | لوحة التحكم |
| My History | Mon historique | سجلي |
| Kids | Enfants | الأطفال |
| Household | Famille | العائلة |
| Add kid | Ajouter un enfant | إضافة طفل |
| Add task | Ajouter une tâche | إضافة مهمة |
| Add reward | Ajouter une récompense | إضافة مكافأة |
| Claim | Réclamer | استبدال |
| Not enough points | Pas assez de points | لا توجد نقاط كافية |
| Streak | Série | سلسلة |
| Today | Aujourd'hui | اليوم |

## French Tone

- Parent-facing copy should be clear and practical.
- Child-facing copy can be warmer and playful.
- Use simple vocabulary suitable for busy parents.

## Arabic Tone

- Use clear Modern Standard Arabic.
- Keep child-facing text short.
- Avoid complex formal phrasing in buttons.

## Date and Currency

### Dates

- Use localized date formatting.
- French example: `15 juin 2026`.
- Arabic example should follow `ar-TN` browser output.

### Currency

- Currency: TND.
- Show prices as `5 TND/mois`, `50 TND/an`, or agreed business pricing.
- Arabic: `د.ت` or `دينار تونسي`.

## Tunisia Chore Library

### French Examples

- Se brosser les dents.
- Ranger les jouets.
- Faire le lit.
- Préparer le cartable.
- Réviser les leçons.
- Faire les devoirs.
- Ranger la chambre.
- Mettre la table.
- Débarrasser la table.
- Aider avec les courses.
- Arroser les plantes.
- Ranger les chaussures.

### Arabic Examples

- تنظيف الأسنان.
- ترتيب الألعاب.
- ترتيب السرير.
- تحضير المحفظة.
- مراجعة الدروس.
- إنجاز الواجبات.
- ترتيب الغرفة.
- تجهيز الطاولة.
- المساعدة في ترتيب الطاولة.
- المساعدة في المشتريات.
- سقي النباتات.
- ترتيب الأحذية.

