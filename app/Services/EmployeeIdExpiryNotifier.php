<?php

namespace App\Services;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Models\Employee;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\DatabaseNotification;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmployeeIdExpiryNotifier
{
    public const WARNING_DAYS = 30;

    public function notifyAll(): int
    {
        $cutoff = today()->addDays(self::WARNING_DAYS);

        $employees = Employee::query()
            ->where('is_active', true)
            ->whereNotNull('id_expiry_date')
            ->whereDate('id_expiry_date', '<=', $cutoff)
            ->with(['company', 'branch'])
            ->get();

        $sentCount = 0;

        foreach ($employees as $employee) {
            $sentCount += $this->notifyForEmployee($employee);
        }

        return $sentCount;
    }

    public function notifyForEmployee(Employee $employee): int
    {
        if (! $employee->is_active || blank($employee->id_expiry_date)) {
            return 0;
        }

        $expiryDate = Carbon::parse($employee->id_expiry_date)->startOfDay();
        $today = today();

        if ($expiryDate->gt($today->copy()->addDays(self::WARNING_DAYS))) {
            return 0;
        }

        $isExpired = $expiryDate->lt($today);
        $alertType = $isExpired ? 'expired' : 'expiring_soon';
        $expiryDateString = $expiryDate->toDateString();

        $daysLeft = (int) $today->diffInDays($expiryDate, false);
        $title = $isExpired
            ? "انتهت هوية الموظف: {$employee->name}"
            : "تنبيه قرب انتهاء هوية: {$employee->name}";

        $body = $isExpired
            ? "انتهت الهوية بتاريخ {$expiryDateString} (منذ " . abs($daysLeft) . ' يوم).'
            : ($daysLeft === 0
                ? "تنتهي الهوية اليوم ({$expiryDateString})."
                : "متبقي {$daysLeft} يوم على انتهاء الهوية ({$expiryDateString}).");

        $notification = Notification::make()
            ->title($title)
            ->body($body)
            ->icon($isExpired ? 'heroicon-o-exclamation-circle' : 'heroicon-o-identification')
            ->status($isExpired ? 'danger' : 'warning')
            ->actions([
                Action::make('viewEmployee')
                    ->label('عرض الموظف')
                    ->url(EmployeeResource::getUrl('edit', ['record' => $employee]))
                    ->markAsRead(),
            ]);

        $payload = array_merge($notification->getDatabaseMessage(), [
            'employee_id' => $employee->getKey(),
            'id_expiry_date' => $expiryDateString,
            'alert_type' => $alertType,
        ]);

        $sentCount = 0;

        foreach ($this->recipientsFor($employee) as $user) {
            $alreadySent = DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $user->getKey())
                ->where('data->employee_id', $employee->getKey())
                ->where('data->id_expiry_date', $expiryDateString)
                ->where('data->alert_type', $alertType)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $user->notifyNow(new DatabaseNotification($payload));
            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * @return Collection<int, User>
     */
    protected function recipientsFor(Employee $employee): Collection
    {
        return User::query()
            ->where(function (Builder $query) use ($employee): void {
                $query->whereHas('roles', fn (Builder $roles) => $roles->where('name', 'system-admin'));

                if (app()->isLocal()) {
                    $query->orWhere(function (Builder $localUsers) use ($employee): void {
                        $localUsers
                            ->whereDoesntHave('roles')
                            ->where(function (Builder $scope) use ($employee): void {
                                $scope
                                    ->whereDoesntHave('employee')
                                    ->orWhereHas('employee', function (Builder $emp) use ($employee): void {
                                        $emp->where('company_id', $employee->company_id)
                                            ->where(function (Builder $branch) use ($employee): void {
                                                $branch->whereNull('branch_id');

                                                if ($employee->branch_id !== null) {
                                                    $branch->orWhere('branch_id', $employee->branch_id);
                                                }
                                            });
                                    });
                            });
                    });
                }

                $query->orWhere(function (Builder $companyUsers) use ($employee): void {
                    $companyUsers
                    ->whereHas('employee', function (Builder $emp) use ($employee): void {
                        $emp->where('company_id', $employee->company_id)
                            ->where(function (Builder $scope) use ($employee): void {
                                $scope->whereNull('branch_id');

                                if ($employee->branch_id !== null) {
                                    $scope->orWhere('branch_id', $employee->branch_id);
                                }
                            });
                    })
                        ->where(function (Builder $perms): void {
                            $perms
                                ->whereHas('permissions', fn (Builder $p) => $p->whereIn('name', ['employees.viewAny', 'employees.view']))
                                ->orWhereHas('roles.permissions', fn (Builder $p) => $p->whereIn('name', ['employees.viewAny', 'employees.view']));
                        });
                });
            })
            ->get()
            ->unique('id')
            ->values();
    }
}
