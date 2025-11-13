<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SickLeave extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'request_number',
        'employee_id',
        'start_date',
        'end_date',
        'total_days',
        'diagnosis',
        'doctor_name',
        'hospital_clinic',
        'medical_certificate',
        'notes',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'verified_at' => 'datetime',
        'total_days' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['request_number', 'employee_id', 'diagnosis', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the employee that owns the sick leave.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who verified the sick leave.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope a query to only include pending sick leaves.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved sick leaves.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected sick leaves.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->where(function($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function($q2) use ($startDate, $endDate) {
                  $q2->where('start_date', '<=', $startDate)
                     ->where('end_date', '>=', $endDate);
              });
        });
    }

    /**
     * Scope a query to filter by month.
     */
    public function scopeByMonth($query, $month, $year = null)
    {
        $year = $year ?? date('Y');
        return $query->whereMonth('start_date', $month)
                    ->whereYear('start_date', $year);
    }

    /**
     * Calculate total days
     */
    public function calculateTotalDays()
    {
        if ($this->start_date && $this->end_date) {
            // Count only working days (exclude weekends)
            $days = 0;
            $currentDate = $this->start_date->copy();
            
            while ($currentDate->lte($this->end_date)) {
                // Skip weekends (Saturday=6, Sunday=0)
                if ($currentDate->dayOfWeek != 0 && $currentDate->dayOfWeek != 6) {
                    $days++;
                }
                $currentDate->addDay();
            }
            
            return $days;
        }
        return 1; // Default 1 day if no end date
    }

    /**
     * Generate unique request number
     */
    public static function generateRequestNumber()
    {
        $prefix = 'SK';
        $year = date('Y');
        $month = date('m');
        
        $lastRequest = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();
        
        $sequence = $lastRequest ? (intval(substr($lastRequest->request_number, -4)) + 1) : 1;
        
        return sprintf('%s%s%s%04d', $prefix, $year, $month, $sequence);
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'approved' => 'Diverifikasi',
            'rejected' => 'Ditolak',
            default => 'Unknown',
        };
    }

    /**
     * Check if sick leave has medical certificate
     */
    public function hasMedicalCertificate()
    {
        return !empty($this->medical_certificate);
    }

    /**
     * Check if sick leave is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if sick leave is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if sick leave is single day
     */
    public function isSingleDay()
    {
        return $this->total_days === 1;
    }

    /**
     * Get date range formatted
     */
    public function getDateRangeAttribute()
    {
        if ($this->isSingleDay()) {
            return $this->start_date->format('d M Y');
        }
        return sprintf(
            '%s - %s',
            $this->start_date->format('d M Y'),
            $this->end_date->format('d M Y')
        );
    }

    /**
     * Get hospital or clinic name
     */
    public function getHealthFacilityAttribute()
    {
        return $this->hospital_clinic ?? '-';
    }

    /**
     * Auto-generate request number before creating
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sickLeave) {
            if (empty($sickLeave->request_number)) {
                $sickLeave->request_number = self::generateRequestNumber();
            }
            
            if (empty($sickLeave->total_days)) {
                $sickLeave->total_days = $sickLeave->calculateTotalDays();
            }
        });
    }
}
