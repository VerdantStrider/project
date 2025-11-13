<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id', // ← Udah ada, bagus!
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    // ========================================
    // RELASI BARU - TAMBAH INI! ✅
    // ========================================

    /**
     * Relasi ke Department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // ========================================
    // RELASI LAINNYA (udah ada)
    // ========================================

    /**
     * Get the employee record associated with the user.
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Get all activity logs for this user.
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Leave requests approved by this user.
     */
    public function approvedLeaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'approved_by');
    }

    /**
     * Permission requests approved by this user.
     */
    public function approvedPermissionRequests()
    {
        return $this->hasMany(PermissionRequest::class, 'approved_by');
    }

    /**
     * Sick leaves verified by this user.
     */
    public function verifiedSickLeaves()
    {
        return $this->hasMany(SickLeave::class, 'verified_by');
    }

    /**
     * Documents verified by this user.
     */
    public function verifiedDocuments()
    {
        return $this->hasMany(Document::class, 'verified_by');
    }

    // ========================================
    // HELPER METHODS
    // ========================================

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is admin or HRD
     */
    public function isAdminOrHrd()
    {
        return $this->hasRole(['admin', 'hrd']);
    }

    /**
     * Check if user is manager
     */
    public function isManager()
    {
        return $this->hasRole(['manager', 'supervisor']);
    }

    /**
     * Check if user can approve leaves
     */
    public function canApproveLeaves()
    {
        return $this->hasPermissionTo('approve_leaves');
    }

    /**
     * Get department name (helper)
     */
    public function getDepartmentNameAttribute()
    {
        return $this->department ? $this->department->name : 'Tidak ada departemen';
    }
}
