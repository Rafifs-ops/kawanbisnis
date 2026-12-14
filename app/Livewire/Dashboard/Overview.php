<?php

namespace App\Livewire\Dashboard;

use App\Models\BusinessPassport;
use App\Models\BusinessSnapshot;
use App\Models\GrowthDiagnosis;
use App\Models\GrowthGoal;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Overview extends Component
{
    public ?BusinessPassport $passport = null;

    public ?GrowthDiagnosis $latestDiagnosis = null;

    public ?GrowthDiagnosis $processingDiagnosis = null;

    public ?BusinessSnapshot $latestSnapshot = null;

    public ?BusinessSnapshot $previousSnapshot = null;

    /** @var Collection<int, GrowthDiagnosis> */
    public Collection $recentDiagnoses;

    /** @var list<array{title: string, date: string|null, status: string}> */
    public array $timelineSteps = [];

    public ?string $activeGoal = null;

    public bool $hasCompletedDiagnosis = false;

    public bool $hasCheckIn = false;

    public function mount(): void
    {
        /** @var User $user */
        $user = auth()->user();
        $this->passport = $user->businessPassport;
        $this->recentDiagnoses = new Collection;

        if (! $this->passport) {
            return;
        }

        $goalType = $this->passport->growthGoals()
            ->where('status', 'active')
            ->latest('id')
            ->value('goal_type');
        $this->activeGoal = $goalType ? GrowthGoal::labelFor($goalType) : null;

        $snapshots = $this->passport->snapshots()->latest('id')->take(2)->get();
        $this->latestSnapshot = $snapshots->first();
        $this->previousSnapshot = $snapshots->get(1);

        $this->recentDiagnoses = GrowthDiagnosis::whereHas('growthGoal', fn ($q) => $q->where('business_passport_id', $this->passport->id))
            ->with(['growthGoal', 'actionPlans.checkInFeedbacks'])
            ->latest('id')
            ->take(3)
            ->get();

        $this->processingDiagnosis = $this->recentDiagnoses->firstWhere('status', 'processing');
        $this->latestDiagnosis = $this->recentDiagnoses->firstWhere('status', 'completed');
        $this->hasCompletedDiagnosis = $this->latestDiagnosis !== null;
        $this->hasCheckIn = $this->recentDiagnoses
            ->flatMap(fn (GrowthDiagnosis $diagnosis) => $diagnosis->actionPlans)
            ->contains(fn ($plan) => $plan->checkInFeedbacks->isNotEmpty());

        if ($this->latestDiagnosis) {
            $this->timelineSteps = $this->buildTimeline($this->latestDiagnosis);
        }
    }

    /**
     * Percentage change between the latest and previous snapshot for a metric.
     */
    public function changePercent(string $metric): ?float
    {
        if ($this->latestSnapshot === null || $this->previousSnapshot === null) {
            return null;
        }

        $previous = (float) $this->previousSnapshot->{$metric};

        if ($previous <= 0) {
            return null;
        }

        return round((((float) $this->latestSnapshot->{$metric}) - $previous) / $previous * 100, 1);
    }

    /**
     * Horizontal roadmap data. A step only counts as done once its plan has a
     * check-in; a past step without one is overdue rather than silently "done".
     *
     * @return list<array{title: string, date: string|null, status: string}>
     */
    private function buildTimeline(GrowthDiagnosis $diagnosis): array
    {
        $today = now()->format('Y-m-d');
        $steps = [];

        foreach ($diagnosis->actionPlans->sortBy('priority_rank') as $plan) {
            $planDone = $plan->checkInFeedbacks->isNotEmpty();

            foreach ($plan->steps ?? [] as $step) {
                $date = $step['date'] ?? null;

                if (! $date) {
                    continue;
                }

                $steps[] = [
                    'title' => $step['title'],
                    'date' => $date,
                    'status' => match (true) {
                        $planDone => 'done',
                        $date === $today => 'today',
                        $date < $today => 'overdue',
                        default => 'pending',
                    },
                ];
            }
        }

        usort($steps, fn (array $a, array $b) => strcmp($a['date'], $b['date']));

        return $steps;
    }

    public function render(): View
    {
        return view('livewire.dashboard.overview');
    }
}
