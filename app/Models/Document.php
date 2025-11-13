<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Document extends Model
{
    use HasFactory, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'employee_id',
        'document_type',
        'document_name',
        'document_number',
        'file_path',
        'file_type',
        'file_size',
        'issue_date',
        'expiry_date',
        'is_verified',
        'verified_by',
        'verified_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'file_size' => 'integer',
    ];

    /**
     * Get activity log options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['document_type', 'document_name', 'is_verified'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the employee that owns the document.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who verified the document.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope a query to only include verified documents.
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope a query to only include unverified documents.
     */
    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    /**
     * Scope a query to filter by document type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('document_type', $type);
    }

    /**
     * Scope a query to filter documents that will expire soon.
     */
    public function scopeExpiringSoon($query, $days = 30)
    {
        $date = now()->addDays($days);
        return $query->whereNotNull('expiry_date')
                    ->where('expiry_date', '<=', $date)
                    ->where('expiry_date', '>=', now());
    }

    /**
     * Scope a query to filter expired documents.
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
                    ->where('expiry_date', '<', now());
    }

    /**
     * Get document type label
     */
    public function getDocumentTypeLabelAttribute()
    {
        return match($this->document_type) {
            'ktp' => 'KTP',
            'kk' => 'Kartu Keluarga',
            'npwp' => 'NPWP',
            'diploma' => 'Ijazah',
            'certificate' => 'Sertifikat',
            'bpjs_health' => 'BPJS Kesehatan',
            'bpjs_employment' => 'BPJS Ketenagakerjaan',
            'contract' => 'Kontrak Kerja',
            'sk' => 'Surat Keputusan',
            'other' => 'Lainnya',
            default => 'Unknown',
        };
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSizeFormattedAttribute()
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unitIndex = 0;
        
        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }
        
        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Get file URL
     */
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    /**
     * Get download URL
     */
    public function getDownloadUrlAttribute()
    {
        return route('documents.download', $this->id);
    }

    /**
     * Check if document is expired
     */
    public function isExpired()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if document is expiring soon (within 30 days)
     */
    public function isExpiringSoon($days = 30)
    {
        if (!$this->expiry_date) return false;
        
        $expiryDate = $this->expiry_date;
        $checkDate = now()->addDays($days);
        
        return $expiryDate->isBetween(now(), $checkDate);
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) return null;
        
        return now()->diffInDays($this->expiry_date, false);
    }

    /**
     * Get expiry status
     */
    public function getExpiryStatusAttribute()
    {
        if (!$this->expiry_date) {
            return 'no_expiry';
        }
        
        if ($this->isExpired()) {
            return 'expired';
        }
        
        if ($this->isExpiringSoon(30)) {
            return 'expiring_soon';
        }
        
        return 'valid';
    }

    /**
     * Get expiry status color
     */
    public function getExpiryStatusColorAttribute()
    {
        return match($this->expiry_status) {
            'expired' => 'danger',
            'expiring_soon' => 'warning',
            'valid' => 'success',
            'no_expiry' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Get expiry status label
     */
    public function getExpiryStatusLabelAttribute()
    {
        return match($this->expiry_status) {
            'expired' => 'Expired',
            'expiring_soon' => 'Akan Expired',
            'valid' => 'Berlaku',
            'no_expiry' => 'Tidak Ada Masa Berlaku',
            default => 'Unknown',
        };
    }

    /**
     * Check if file exists in storage
     */
    public function fileExists()
    {
        return Storage::exists($this->file_path);
    }

    /**
     * Delete file from storage
     */
    public function deleteFile()
    {
        if ($this->fileExists()) {
            return Storage::delete($this->file_path);
        }
        return false;
    }

    /**
     * Get file icon based on file type
     */
    public function getFileIconAttribute()
    {
        $extension = strtolower($this->file_type);
        
        return match($extension) {
            'pdf' => 'fa-file-pdf',
            'doc', 'docx' => 'fa-file-word',
            'xls', 'xlsx' => 'fa-file-excel',
            'jpg', 'jpeg', 'png', 'gif' => 'fa-file-image',
            'zip', 'rar' => 'fa-file-archive',
            default => 'fa-file',
        };
    }

    /**
     * Auto-delete file when document is deleted
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($document) {
            $document->deleteFile();
        });
    }
}
