<?php

namespace App\Enums;

enum BonusType: string
{
    case None = 'none';
    case DailyDoubler = 'daily_doubler';
    case StreakBonus = 'streak_bonus';
    case PinnedDoubler = 'pinned_doubler';
}
