<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_id',
        'year',
        'annual_quota',
        'annual_used',
        'annual_remaining',
        'sick_used',
        'permission_used',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'year' => 'integer',
        'annual_quota' => 'integer',
        'annual_used' => 'integer',
        'annual_remaining' => 'integer',
        'sick_used' => 'integer',
        'permission_used' => 'integer',
    ];

    /**
     * Get the employee that owns the leave balance.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Scope a query to filter by year.
     */
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope a query for current year.
     */
    public function scopeCurrentYear($query)
    {
        return $query->where('year', date('Y'));
    }

    /**
     * Deduct annual leave
     */
    public function deductAnnualLeave($days)
    {
        $this->annual_used += $days;
        $this->annual_remaining -= $days;
        $this->save();
    }

    /**
     * Add annual leave (for cancellation)
     */
    public function addAnnualLeave($days)
    {
        $this->annual_used -= $days;
        $this->annual_remaining += $days;
        $this->save();
    }

    /**
     * Add sick leave usage
     */
    public function addSickLeaveUsage($days)
    {
        $this->sick_used += $days;
        $this->save();
    }

    /**
     * Add permission usage
     */
    public function addPermissionUsage()
    {
        $this->permission_used += 1;
        $this->save();
    }

    /**
     * Check if has enough annual leave
     */
    public function hasEnoughAnnualLeave($days)
    {
        return $this->annual_remaining >= $days;
    }

    /**
     * Get percentage of annual leave used
     */
    public function getAnnualLeaveUsagePercentageAttribute()
    {
        if ($this->annual_quota == 0) return 0;
        return round(($this->annual_used / $this->annual_quota) * 100, 1);
    }

    /**
     * Check if annual leave is almost used up (>80%)
     */
    public function isAnnualLeaveAlmostUsedUp()
    {
        return $this->annual_leave_usage_percentage >= 80;
    }

    /**
     * Reset annual leave for new year (called by scheduled task)
     */
    public static function resetForNewYear()
    {
        $employees = Employee::active()->get();
        $newYear = date('Y');
        $defaultQuota = config('leave.annual_leave_quota', 12);

        foreach ($employees as $employee) {
            // Check if already exists for new year
            $existingBalance = self::where('employee_id', $employee->id)
                ->where('year', $newYear)
                ->first();

            if (!$existingBalance) {
                // Get previous year balance for carryover
                $previousBalance = self::where('employee_id', $employee->id)
                    ->where('year', $newYear - 1)
                    ->first();

                $carryover = 0;
                if ($previousBalance && config('leave.allow_carryover', true)) {
                    $maxCarryover = config('leave.max_carryover', 6);
                    $carryover = min($previousBalance->annual_remaining, $maxCarryover);
                }

                self::create([
                    'employee_id' => $employee->id,
                    'year' => $newYear,
                    'annual_quota' => $defaultQuota + $carryover,
                    'annual_used' => 0,
                    'annual_remaining' => $defaultQuota + $carryover,
                    'sick_used' => 0,
                    'permission_used' => 0,
                ]);
            }
        }
    }
}
