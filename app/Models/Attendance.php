<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Attendance extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_in_location',
        'check_in_ip',
        'check_out',
        'check_out_location',
        'check_out_ip',
        'status',
        'late_duration',
        'work_hours',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'late_duration' => 'integer',
        'work_hours' => 'decimal:2',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['employee_id', 'date', 'check_in', 'check_out', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the employee that owns the attendance.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Scope a query to only include today's attendances.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', Carbon::today());
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to filter by month.
     */
    public function scopeByMonth($query, $month, $year = null)
    {
        $year = $year ?? date('Y');
        return $query->whereMonth('date', $month)
                    ->whereYear('date', $year);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include present attendances.
     */
    public function scopePresent($query)
    {
        return $query->whereIn('status', ['present', 'late']);
    }

    /**
     * Scope a query to only include absent attendances.
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Scope a query to only include late attendances.
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    /**
     * Check if check-in is late
     */
    public function getIsLateAttribute()
    {
        if (!$this->check_in) return false;

        $workStartTime = config('attendance.work_start_time', '08:00:00');
        $checkInTime = Carbon::parse($this->check_in)->format('H:i:s');
        
        return $checkInTime > $workStartTime;
    }

    /**
     * Calculate work hours
     */
    public function calculateWorkHours()
    {
        if ($this->check_in && $this->check_out) {
            $checkIn = Carbon::parse($this->check_in);
            $checkOut = Carbon::parse($this->check_out);
            
            $totalMinutes = $checkOut->diffInMinutes($checkIn);
            $breakTime = config('attendance.break_time', 60); // minutes
            
            $workMinutes = $totalMinutes - $breakTime;
            return round($workMinutes / 60, 2);
        }
        
        return 0;
    }

    /**
     * Calculate late duration in minutes
     */
    public function calculateLateDuration()
    {
        if (!$this->check_in) return 0;

        $workStartTime = config('attendance.work_start_time', '08:00:00');
        $lateTolerance = config('attendance.late_tolerance', 15); // minutes
        
        $workStart = Carbon::parse($this->date->format('Y-m-d') . ' ' . $workStartTime);
        $checkIn = Carbon::parse($this->check_in);
        
        if ($checkIn->gt($workStart)) {
            $lateMinutes = $checkIn->diffInMinutes($workStart);
            return $lateMinutes > $lateTolerance ? $lateMinutes : 0;
        }
        
        return 0;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'present' => 'success',
            'late' => 'warning',
            'absent' => 'danger',
            'leave' => 'info',
            'sick' => 'secondary',
            'permission' => 'primary',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'present' => 'Hadir',
            'late' => 'Terlambat',
            'absent' => 'Tidak Hadir (Alpha)',
            'leave' => 'Cuti',
            'sick' => 'Sakit',
            'permission' => 'Izin',
            default => 'Unknown',
        };
    }

    /**
     * Get check-in time formatted
     */
    public function getCheckInTimeAttribute()
    {
        return $this->check_in ? $this->check_in->format('H:i') : '-';
    }

    /**
     * Get check-out time formatted
     */
    public function getCheckOutTimeAttribute()
    {
        return $this->check_out ? $this->check_out->format('H:i') : '-';
    }

    /**
     * Get work hours formatted
     */
    public function getWorkHoursFormattedAttribute()
    {
        if ($this->work_hours > 0) {
            $hours = floor($this->work_hours);
            $minutes = round(($this->work_hours - $hours) * 60);
            return sprintf('%d jam %d menit', $hours, $minutes);
        }
        return '-';
    }

    /**
     * Auto-update work hours before saving
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $attendance->work_hours = $attendance->calculateWorkHours();
            }

            if ($attendance->check_in) {
                $attendance->late_duration = $attendance->calculateLateDuration();
                
                if ($attendance->late_duration > 0) {
                    $attendance->status = 'late';
                } elseif ($attendance->status !== 'absent') {
                    $attendance->status = 'present';
                }
            }
        });
    }
}
