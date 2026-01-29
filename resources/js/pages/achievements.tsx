import { Head, usePage } from '@inertiajs/react';
import { Award, Gift, ShoppingBag, Star, Trophy, Zap } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Progress } from '@/components/ui/progress';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem, SharedData } from '@/types';
import type { AchievementProgressData } from '@/types/achievements';

interface PageProps extends SharedData {
    achievementData: AchievementProgressData;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Achievements',
        href: '/achievements',
    },
];

const badgeIcons: Record<string, React.ReactNode> = {
    Beginner: <Star className="h-8 w-8" />,
    Bronze: <Award className="h-8 w-8" />,
    Silver: <Trophy className="h-8 w-8" />,
    Gold: <Zap className="h-8 w-8" />,
    Platinum: <Gift className="h-8 w-8" />,
};

const badgeColors: Record<string, string> = {
    Beginner: 'from-gray-400 to-gray-600',
    Bronze: 'from-amber-600 to-amber-800',
    Silver: 'from-slate-300 to-slate-500',
    Gold: 'from-yellow-400 to-yellow-600',
    Platinum: 'from-purple-400 to-purple-600',
};

export default function Achievements() {
    const { achievementData } = usePage<PageProps>().props;
    const { achievements, badges, stats } = achievementData;

    const currentBadge = badges.filter((b) => b.is_unlocked).sort((a, b) => b.achievements_required - a.achievements_required)[0];
    const nextBadge = badges.filter((b) => !b.is_unlocked).sort((a, b) => a.achievements_required - b.achievements_required)[0];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Achievements" />
            <div className="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
                {/* Stats Overview */}
                <div className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Total Purchases</CardTitle>
                            <ShoppingBag className="text-muted-foreground h-4 w-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{stats.total_purchases}</div>
                            <p className="text-muted-foreground text-xs">Keep shopping to unlock more!</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Achievements Unlocked</CardTitle>
                            <Award className="text-muted-foreground h-4 w-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.unlocked_achievements} / {stats.total_achievements}
                            </div>
                            <Progress value={(stats.unlocked_achievements / stats.total_achievements) * 100} className="mt-2" />
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Current Badge</CardTitle>
                            <Trophy className="text-muted-foreground h-4 w-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{currentBadge?.name || 'Beginner'}</div>
                            <p className="text-muted-foreground text-xs">Your loyalty rank</p>
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Badges Earned</CardTitle>
                            <Star className="text-muted-foreground h-4 w-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {stats.unlocked_badges} / {stats.total_badges}
                            </div>
                            <Progress value={(stats.unlocked_badges / stats.total_badges) * 100} className="mt-2" />
                        </CardContent>
                    </Card>
                </div>

                {/* Current Badge Display */}
                <Card>
                    <CardHeader>
                        <CardTitle>Your Loyalty Status</CardTitle>
                        <CardDescription>Your current badge and progress toward the next level</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="flex flex-col items-center gap-6 md:flex-row md:items-start md:justify-around">
                            {/* Current Badge */}
                            <div className="flex flex-col items-center">
                                <div
                                    className={`mb-2 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br ${badgeColors[currentBadge?.name || 'Beginner']} text-white shadow-lg`}
                                >
                                    {badgeIcons[currentBadge?.name || 'Beginner'] || <Star className="h-8 w-8" />}
                                </div>
                                <h3 className="text-lg font-semibold">{currentBadge?.name || 'Beginner'}</h3>
                                <p className="text-muted-foreground text-sm">{currentBadge?.description || 'Just getting started with shopping'}</p>
                            </div>

                            {/* Progress to Next Badge */}
                            {nextBadge && (
                                <div className="flex flex-1 flex-col items-center">
                                    <div className="mb-4 text-center">
                                        <p className="text-muted-foreground text-sm">Progress to next badge</p>
                                        <p className="text-lg font-semibold">{nextBadge.name}</p>
                                    </div>
                                    <div className="w-full max-w-xs">
                                        <Progress value={nextBadge.progress} className="h-3" />
                                        <p className="mt-2 text-center text-sm">
                                            {stats.unlocked_achievements} / {nextBadge.achievements_required} achievements
                                        </p>
                                    </div>
                                    <p className="text-muted-foreground mt-2 text-sm">
                                        {nextBadge.achievements_required - stats.unlocked_achievements} more achievement
                                        {nextBadge.achievements_required - stats.unlocked_achievements !== 1 ? 's' : ''} to unlock
                                    </p>
                                </div>
                            )}

                            {/* Next Badge Preview */}
                            {nextBadge && (
                                <div className="flex flex-col items-center opacity-50">
                                    <div
                                        className={`mb-2 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br ${badgeColors[nextBadge.name] || 'from-gray-400 to-gray-600'} text-white shadow-lg`}
                                    >
                                        {badgeIcons[nextBadge.name] || <Star className="h-8 w-8" />}
                                    </div>
                                    <h3 className="text-lg font-semibold">{nextBadge.name}</h3>
                                    <Badge variant="outline">Locked</Badge>
                                </div>
                            )}
                        </div>
                    </CardContent>
                </Card>

                {/* Badges Grid */}
                <Card>
                    <CardHeader>
                        <CardTitle>All Badges</CardTitle>
                        <CardDescription>Unlock badges by earning achievements. Each new badge earns you 300 Naira cashback!</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                            {badges.map((badge) => (
                                <div
                                    key={badge.id}
                                    className={`flex flex-col items-center rounded-lg border p-4 transition-all ${
                                        badge.is_unlocked
                                            ? 'border-primary/50 bg-primary/5'
                                            : 'border-muted bg-muted/30 opacity-60'
                                    }`}
                                >
                                    <div
                                        className={`mb-2 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br ${badgeColors[badge.name] || 'from-gray-400 to-gray-600'} text-white shadow-md ${
                                            !badge.is_unlocked ? 'grayscale' : ''
                                        }`}
                                    >
                                        {badgeIcons[badge.name] || <Star className="h-6 w-6" />}
                                    </div>
                                    <h4 className="font-medium">{badge.name}</h4>
                                    <p className="text-muted-foreground text-center text-xs">{badge.description}</p>
                                    {badge.is_unlocked ? (
                                        <Badge className="mt-2" variant="default">
                                            Unlocked
                                        </Badge>
                                    ) : (
                                        <Badge className="mt-2" variant="outline">
                                            {badge.achievements_required} achievements
                                        </Badge>
                                    )}
                                </div>
                            ))}
                        </div>
                    </CardContent>
                </Card>

                {/* Achievements List */}
                <Card>
                    <CardHeader>
                        <CardTitle>Achievements</CardTitle>
                        <CardDescription>Complete purchases to unlock achievements and climb the ranks</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            {achievements.map((achievement) => (
                                <div
                                    key={achievement.id}
                                    className={`relative overflow-hidden rounded-lg border p-4 transition-all ${
                                        achievement.is_unlocked
                                            ? 'border-primary/50 bg-primary/5'
                                            : 'border-muted bg-muted/30'
                                    }`}
                                >
                                    <div className="mb-2 flex items-start justify-between">
                                        <div
                                            className={`flex h-10 w-10 items-center justify-center rounded-full ${
                                                achievement.is_unlocked ? 'bg-primary text-primary-foreground' : 'bg-muted'
                                            }`}
                                        >
                                            <Award className="h-5 w-5" />
                                        </div>
                                        {achievement.is_unlocked && (
                                            <Badge variant="default" className="text-xs">
                                                Unlocked
                                            </Badge>
                                        )}
                                    </div>
                                    <h4 className="font-medium">{achievement.name}</h4>
                                    <p className="text-muted-foreground mb-3 text-sm">{achievement.description}</p>
                                    {!achievement.is_unlocked && (
                                        <>
                                            <Progress value={achievement.progress} className="mb-1 h-2" />
                                            <p className="text-muted-foreground text-xs">
                                                {stats.total_purchases} / {achievement.purchase_threshold} purchases
                                            </p>
                                        </>
                                    )}
                                    {achievement.is_unlocked && (
                                        <p className="text-primary text-xs font-medium">
                                            Completed after {achievement.purchase_threshold} purchases
                                        </p>
                                    )}
                                </div>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
