export interface Achievement {
    id: number;
    name: string;
    description: string;
    purchase_threshold: number;
    is_unlocked: boolean;
    progress: number;
}

export interface Badge {
    id: number;
    name: string;
    description: string;
    achievements_required: number;
    is_unlocked: boolean;
    progress: number;
}

export interface AchievementStats {
    total_purchases: number;
    unlocked_achievements: number;
    total_achievements: number;
    unlocked_badges: number;
    total_badges: number;
}

export interface AchievementProgressData {
    achievements: Achievement[];
    badges: Badge[];
    stats: AchievementStats;
}

export interface AchievementSummary {
    unlocked_achievements: string[];
    next_available_achievements: string[];
    current_badge: string;
    next_badge: string | null;
    remaining_to_unlock_next_badge: number;
}
