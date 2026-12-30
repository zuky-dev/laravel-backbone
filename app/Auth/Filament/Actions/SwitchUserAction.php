<?php

namespace App\Auth\Filament\Actions;

use App\Auth\Services\UserSwitchService;
use App\Core\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class SwitchUserAction extends Action
{
    private const MAX_OPTIONS = 50;

    public static function getDefaultName(): ?string
    {
        return 'switchUser';
    }

    protected function setUp(): void
    {
        parent::setUp();

        // The panel is built before the language is known, so every text is a closure
        $this
            ->label(fn(): string => __('user_switch.start'))
            ->icon(Heroicon::ArrowsRightLeft)
            ->visible(fn(UserSwitchService $switch): bool => $switch->canSwitch(auth()->user()))
            ->modalHeading(fn(): string => __('user_switch.start'))
            ->modalDescription(fn(): string => __('user_switch.hint'))
            ->modalWidth(Width::Medium)
            ->modalSubmitActionLabel(fn(): string => __('user_switch.confirm'))
            ->schema([
                Select::make('user_id')
                    ->label(fn(): string => __('fields.user'))
                    ->required()
                    ->searchable()
                    ->options(fn(): array => $this->getOptions())
                    ->getSearchResultsUsing(fn(string $search): array => $this->getOptions($search))
                    ->getOptionLabelUsing(fn(mixed $value): ?string => ($user = $this->getUsersQuery()->find($value)) ? $this->getUserLabel($user) : null),
            ])
            ->action(function (array $data, UserSwitchService $switch): void {
                $switch->start($this->getUsersQuery()->findOrFail($data['user_id']));

                // The current page does not have to be allowed for the other user
                $this->redirect(Filament::getUrl());
            });
    }

    /**
     * @return array<int, string>
     */
    private function getOptions(string $search = ''): array
    {
        return $this->getUsersQuery()
            ->when($search !== '', fn(Builder $query) => $query->whereAny(
                ['account', 'email', 'first_name', 'last_name'],
                'like',
                '%' . addcslashes($search, '\\%_') . '%'
            ))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->orderBy('account')
            ->limit(self::MAX_OPTIONS)
            ->get()
            ->mapWithKeys(fn(User $user): array => [$user->getKey() => $this->getUserLabel($user)])
            ->all();
    }

    /**
     * @return Builder<User>
     */
    private function getUsersQuery(): Builder
    {
        return User::query()->whereKeyNot(auth()->id());
    }

    private function getUserLabel(User $user): string
    {
        return "$user->name ($user->email)";
    }
}
