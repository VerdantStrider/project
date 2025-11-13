<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'properties' => 'array',
    ];

    /**
     * Get the user that performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the model that the action was performed on.
     */
    public function subject()
    {
        if ($this->model_type && $this->model_id) {
            return $this->morphTo('subject', 'model_type', 'model_id');
        }
        return null;
    }

    /**
     * Scope a query to filter by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to filter by action.
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope a query to filter by model type.
     */
    public function scopeByModelType($query, $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope a query to get recent activities.
     */
    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Get action label
     */
    public function getActionLabelAttribute()
    {
        return match($this->action) {
            'create' => 'Membuat',
            'update' => 'Mengubah',
            'delete' => 'Menghapus',
            'login' => 'Login',
            'logout' => 'Logout',
            'approve' => 'Menyetujui',
            'reject' => 'Menolak',
            'verify' => 'Memverifikasi',
            'check_in' => 'Absen Masuk',
            'check_out' => 'Absen Pulang',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get model name
     */
    public function getModelNameAttribute()
    {
        if (!$this->model_type) return '-';
        
        $modelClass = class_basename($this->model_type);
        
        return match($modelClass) {
            'Employee' => 'Karyawan',
            'Department' => 'Departemen',
            'Position' => 'Jabatan',
            'Attendance' => 'Absensi',
            'LeaveRequest' => 'Pengajuan Cuti',
            'PermissionRequest' => 'Pengajuan Izin',
            'SickLeave' => 'Sakit',
            'Document' => 'Dokumen',
            'User' => 'Pengguna',
            default => $modelClass,
        };
    }

    /**
     * Get browser name from user agent
     */
    public function getBrowserAttribute()
    {
        if (!$this->user_agent) return 'Unknown';
        
        $ua = $this->user_agent;
        
        if (str_contains($ua, 'Chrome')) return 'Chrome';
        if (str_contains($ua, 'Firefox')) return 'Firefox';
        if (str_contains($ua, 'Safari')) return 'Safari';
        if (str_contains($ua, 'Edge')) return 'Edge';
        if (str_contains($ua, 'Opera')) return 'Opera';
        
        return 'Unknown';
    }

    /**
     * Get platform name from user agent
     */
    public function getPlatformAttribute()
    {
        if (!$this->user_agent) return 'Unknown';
        
        $ua = $this->user_agent;
        
        if (str_contains($ua, 'Windows')) return 'Windows';
        if (str_contains($ua, 'Mac')) return 'MacOS';
        if (str_contains($ua, 'Linux')) return 'Linux';
        if (str_contains($ua, 'Android')) return 'Android';
        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) return 'iOS';
        
        return 'Unknown';
    }

    /**
     * Get formatted date time
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, H:i');
    }

    /**
     * Get time ago
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Create activity log
     */
    public static function createLog($action, $description, $model = null, $properties = [])
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
