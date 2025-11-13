<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Employee extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'employee_number',
        'full_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'id_card_number',
        'department_id',
        'position_id',
        'employment_status',
        'join_date',
        'permanent_date',
        'resign_date',
        'photo',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'permanent_date' => 'date',
        'resign_date' => 'date',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['full_name', 'email', 'employment_status', 'department_id', 'position_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the user that owns the employee.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that the employee belongs to.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the position of the employee.
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get all attendances for the employee.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the leave balance for the employee.
     */
    public function leaveBalance()
    {
        return $this->hasOne(LeaveBalance::class)
            ->where('year', date('Y'));
    }

    /**
     * Get all leave balances for the employee.
     */
    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    /**
     * Get all leave requests for the employee.
     */
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get all permission requests for the employee.
     */
    public function permissionRequests()
    {
        return $this->hasMany(PermissionRequest::class);
    }

    /**
     * Get all sick leaves for the employee.
     */
    public function sickLeaves()
    {
        return $this->hasMany(SickLeave::class);
    }

    /**
     * Get all documents for the employee.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Scope a query to only include active employees.
     */
    public function scopeActive($query)
    {
        return $query->where('employment_status', '!=', 'resigned');
    }

    /**
     * Scope a query to filter by department.
     */
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope a query to filter by position.
     */
    public function scopeByPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }

    /**
     * Scope a query to filter by employment status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('employment_status', $status);
    }

    /**
     * Get employee's age
     */
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    /**
     * Get years of service
     */
    public function getYearsOfServiceAttribute()
    {
        return $this->join_date ? $this->join_date->diffInYears(now()) : 0;
    }

    /**
     * Get months of service
     */
    public function getMonthsOfServiceAttribute()
    {
        return $this->join_date ? $this->join_date->diffInMonths(now()) : 0;
    }

    /**
     * Check if employee is on probation
     */
    public function isOnProbation()
    {
        return $this->employment_status === 'probation';
    }

    /**
     * Check if employee is permanent
     */
    public function isPermanent()
    {
        return $this->employment_status === 'permanent';
    }

    /**
     * Check if employee has resigned
     */
    public function hasResigned()
    {
        return $this->employment_status === 'resigned';
    }

    /**
     * Get full address
     */
    public function getFullAddressAttribute()
    {
        return $this->address;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->employment_status) {
            'permanent' => 'success',
            'contract' => 'info',
            'intern' => 'warning',
            'probation' => 'secondary',
            'resigned' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->employment_status) {
            'permanent' => 'Karyawan Tetap',
            'contract' => 'Karyawan Kontrak',
            'intern' => 'Magang',
            'probation' => 'Masa Percobaan',
            'resigned' => 'Mengundurkan Diri',
            default => 'Unknown',
        };
    }

    /**
     * Get attendance summary for current month
     */
    public function getCurrentMonthAttendanceSummary()
    {
        return $this->attendances()
            ->whereMonth('date', date('m'))
            ->whereYear('date', date('Y'))
            ->selectRaw('
                COUNT(*) as total_days,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_count,
                SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_count,
                AVG(work_hours) as avg_work_hours
            ')
            ->first();
    }

    /**
     * Get remaining annual leave
     */
    public function getRemainingAnnualLeave()
    {
        $balance = $this->leaveBalance;
        return $balance ? $balance->annual_remaining : 0;
    }

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')
            ->singleFile()
            ->useDisk('public');

        $this->addMediaCollection('documents')
            ->useDisk('public');
    }
}
