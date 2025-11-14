<?php

declare(strict_types=1);

namespace Relaticle\SystemAdmin\Filament\Widgets;

use App\Enums\CreationSource;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Relaticle\SystemAdmin\Filament\Widgets\Concerns\HasCustomFieldQueries;

final class BusinessOverviewWidget extends BaseWidget
{
    use HasCustomFieldQueries;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $businessData = $this->getBusinessData();

        return [
            Stat::make(__('crm.dashboard.widgets.business_overview.pipeline_value'), $this->formatCurrency($businessData['pipeline_value']))
                ->description($this->getPipelineDescription($businessData['pipeline_value']))
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success')
                ->chart($businessData['pipeline_trend'])
                ->extraAttributes([
                    'class' => 'relative overflow-hidden',
                ]),

            Stat::make(__('crm.dashboard.widgets.business_overview.active_opportunities'), number_format($businessData['total_opportunities']))
                ->description($this->getGrowthDescription($businessData['opportunities_growth'], __('crm.dashboard.widgets.business_overview.types.opportunities')))
                ->descriptionIcon($businessData['opportunities_growth'] >= 0 ? 'heroicon-o-arrow-trending-up' : 'heroicon-o-arrow-trending-down')
                ->color($this->getGrowthColor($businessData['opportunities_growth']))
                ->extraAttributes([
                    'class' => 'relative overflow-hidden',
                ]),

            Stat::make(__('crm.dashboard.widgets.business_overview.task_completion'), $businessData['completion_rate'].'%')
                ->description($this->getCompletionDescription($businessData['completion_rate']))
                ->descriptionIcon($this->getCompletionIcon($businessData['completion_rate']))
                ->color($this->getCompletionColor($businessData['completion_rate']))
                ->extraAttributes([
                    'class' => 'relative overflow-hidden',
                ]),

            Stat::make(__('crm.dashboard.widgets.business_overview.total_companies'), number_format($businessData['total_companies']))
                ->description($this->getGrowthDescription($businessData['companies_growth'], __('crm.dashboard.widgets.business_overview.types.companies')))
                ->descriptionIcon($businessData['companies_growth'] >= 0 ? 'heroicon-o-building-office-2' : 'heroicon-o-building-office')
                ->color($this->getGrowthColor($businessData['companies_growth']))
                ->extraAttributes([
                    'class' => 'relative overflow-hidden',
                ]),
        ];
    }

    /**
     * @return array{pipeline_value: float, total_opportunities: int, completion_rate: float, total_companies: int, opportunities_growth: float, companies_growth: float, pipeline_trend: array<int, float>}
     */
    private function getBusinessData(): array
    {
        $opportunities = $this->getOpportunitiesWithAmounts();
        $pipelineValue = $opportunities->sum('amount') ?? 0;
        $totalOpportunities = $opportunities->count();

        $totalTasks = Task::where('creation_source', '!=', CreationSource::SYSTEM)->count();
        $completedTasks = $this->countCompletedEntities('tasks', 'task', 'status');
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $totalCompanies = Company::where('creation_source', '!=', CreationSource::SYSTEM)->count();

        [$opportunitiesGrowth, $companiesGrowth] = $this->calculateMonthlyGrowth();
        $pipelineTrend = $this->generatePipelineTrend($opportunities);

        return [
            'pipeline_value' => $pipelineValue,
            'total_opportunities' => $totalOpportunities,
            'completion_rate' => $completionRate,
            'total_companies' => $totalCompanies,
            'opportunities_growth' => $opportunitiesGrowth,
            'companies_growth' => $companiesGrowth,
            'pipeline_trend' => $pipelineTrend,
        ];
    }

    /**
     * @return Collection<int, \stdClass>
     */
    private function getOpportunitiesWithAmounts(): Collection
    {
        return DB::table('opportunities')
            ->leftJoin('custom_field_values as cfv_amount', fn (mixed $join) => $join->on('opportunities.id', '=', 'cfv_amount.entity_id')
                ->where('cfv_amount.entity_type', 'opportunity')
            )
            ->leftJoin('custom_fields as cf_amount', fn (mixed $join) => $join->on('cfv_amount.custom_field_id', '=', 'cf_amount.id')
                ->where('cf_amount.code', 'amount')
            )
            ->whereNull('opportunities.deleted_at')
            ->where('opportunities.creation_source', '!=', CreationSource::SYSTEM->value)
            ->select('cfv_amount.float_value as amount', 'opportunities.created_at')
            ->get();
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function calculateMonthlyGrowth(): array
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        $opportunitiesThisMonth = Opportunity::where('created_at', '>=', $currentMonth)
            ->where('creation_source', '!=', CreationSource::SYSTEM)
            ->count();
        $opportunitiesLastMonth = Opportunity::whereBetween('created_at', [$lastMonth, $currentMonth])
            ->where('creation_source', '!=', CreationSource::SYSTEM)
            ->count();

        $companiesThisMonth = Company::where('created_at', '>=', $currentMonth)
            ->where('creation_source', '!=', CreationSource::SYSTEM)
            ->count();
        $companiesLastMonth = Company::whereBetween('created_at', [$lastMonth, $currentMonth])
            ->where('creation_source', '!=', CreationSource::SYSTEM)
            ->count();

        $opportunitiesGrowth = $this->calculateGrowthRate($opportunitiesThisMonth, $opportunitiesLastMonth);
        $companiesGrowth = $this->calculateGrowthRate($companiesThisMonth, $companiesLastMonth);

        return [$opportunitiesGrowth, $companiesGrowth];
    }

    private function calculateGrowthRate(int $current, int $previous): float
    {
        if ($previous === 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100);
    }

    /**
     * @param  Collection<int, \stdClass>  $opportunities
     * @return array<int, float>
     */
    private function generatePipelineTrend(\Illuminate\Support\Collection $opportunities): array
    {
        return collect(range(6, 0))
            ->map(fn (int $daysAgo): array => [
                'date' => now()->subDays($daysAgo),
                'value' => $opportunities
                    ->whereBetween('created_at', [
                        now()->subDays($daysAgo)->startOfDay(),
                        now()->subDays($daysAgo)->endOfDay(),
                    ])
                    ->sum('amount') ?? 0,
            ])
            ->pluck('value')
            ->toArray();
    }

    private function formatCurrency(float $amount): string
    {
        return match (true) {
            $amount >= 1000000 => '$'.number_format($amount / 1000000, 1).'M',
            $amount >= 1000 => '$'.number_format($amount / 1000, 1).'K',
            default => '$'.number_format($amount, 0)
        };
    }

    private function getPipelineDescription(float $amount): string
    {
        return match (true) {
            $amount >= 1000000 => __('crm.dashboard.widgets.business_overview.descriptions.pipeline.high'),
            $amount >= 100000 => __('crm.dashboard.widgets.business_overview.descriptions.pipeline.medium'),
            $amount > 0 => __('crm.dashboard.widgets.business_overview.descriptions.pipeline.low'),
            default => __('crm.dashboard.widgets.business_overview.descriptions.pipeline.none')
        };
    }

    private function getGrowthDescription(float $growth, string $type): string
    {
        return match (true) {
            $growth > 50 => __('crm.dashboard.widgets.business_overview.descriptions.growth.exceptional', ['type' => $type]),
            $growth > 20 => __('crm.dashboard.widgets.business_overview.descriptions.growth.strong', ['type' => $type]),
            $growth > 0 => __('crm.dashboard.widgets.business_overview.descriptions.growth.positive', ['type' => $type]),
            default => __('crm.dashboard.widgets.business_overview.descriptions.growth.declining', ['type' => $type])
        };
    }

    private function getCompletionDescription(float $rate): string
    {
        return match (true) {
            $rate >= 90 => __('crm.dashboard.widgets.business_overview.descriptions.completion.exceptional'),
            $rate >= 70 => __('crm.dashboard.widgets.business_overview.descriptions.completion.strong'),
            $rate >= 50 => __('crm.dashboard.widgets.business_overview.descriptions.completion.average'),
            $rate > 0 => __('crm.dashboard.widgets.business_overview.descriptions.completion.below'),
            default => __('crm.dashboard.widgets.business_overview.descriptions.completion.none')
        };
    }

    private function getGrowthColor(float $growth): string
    {
        return match (true) {
            $growth > 20 => 'success',
            $growth > 0 => 'info',
            $growth === 0.0 => 'warning',
            default => 'danger'
        };
    }

    private function getCompletionColor(float $rate): string
    {
        return match (true) {
            $rate >= 80 => 'success',
            $rate >= 60 => 'info',
            $rate >= 40 => 'warning',
            default => 'danger'
        };
    }

    private function getCompletionIcon(float $rate): string
    {
        return match (true) {
            $rate >= 80 => 'heroicon-o-check-badge',
            $rate >= 60 => 'heroicon-o-check-circle',
            $rate >= 40 => 'heroicon-o-clock',
            default => 'heroicon-o-exclamation-triangle'
        };
    }
}
