# 📦 Laravel Models - Sistem Kepegawaian

## ✅ SEMUA MODEL LENGKAP!

Ini adalah **10 Model lengkap** dengan semua relationships, scopes, accessors, dan methods yang siap pakai!

---

## 📁 Daftar Model

### 1. **User.php** ✅
**Fungsi:** Model untuk autentikasi dan user management
**Features:**
- HasRoles (Spatie Permission)
- Activity logging
- Relationships: employee, activityLogs, approvedLeaveRequests, verifiedDocuments
- Helper methods: isAdminOrHrd(), isManager(), canApproveLeaves()

### 2. **Department.php** ✅
**Fungsi:** Model untuk departemen/divisi perusahaan
**Features:**
- Activity logging
- Relationships: employees, activeEmployees
- Scopes: active()
- Attributes: total_employees, active_employees_count

### 3. **Position.php** ✅
**Fungsi:** Model untuk jabatan karyawan
**Features:**
- Activity logging
- Relationships: employees, activeEmployees
- Scopes: active(), orderByLevel()
- Attributes: level_name, total_employees

### 4. **Employee.php** ✅
**Fungsi:** Model untuk data karyawan lengkap
**Features:**
- Soft deletes
- Media library (photos, documents)
- Activity logging
- Relationships: user, department, position, attendances, leaveRequests, documents, dll
- Scopes: active(), byDepartment(), byPosition(), byStatus()
- Attributes: age, years_of_service, status_label, status_color
- Methods: isOnProbation(), isPermanent(), getRemainingAnnualLeave()

### 5. **Attendance.php** ✅
**Fungsi:** Model untuk absensi harian
**Features:**
- Activity logging
- Auto-calculate work hours
- Auto-detect late status
- Relationships: employee
- Scopes: today(), dateRange(), byMonth(), byStatus(), present(), absent(), late()
- Attributes: is_late, status_label, status_color, work_hours_formatted
- Methods: calculateWorkHours(), calculateLateDuration()

### 6. **LeaveBalance.php** ✅
**Fungsi:** Model untuk saldo cuti karyawan
**Features:**
- Relationships: employee
- Scopes: byYear(), currentYear()
- Methods: deductAnnualLeave(), addAnnualLeave(), hasEnoughAnnualLeave()
- Attributes: annual_leave_usage_percentage
- Static: resetForNewYear() untuk scheduled task

### 7. **LeaveRequest.php** ✅
**Fungsi:** Model untuk pengajuan cuti
**Features:**
- Activity logging
- Auto-generate request number
- Auto-calculate total days
- Relationships: employee, approver
- Scopes: pending(), approved(), rejected(), byType(), dateRange()
- Attributes: leave_type_label, status_label, status_color
- Methods: calculateTotalDays(), isPending(), canBeCancelled()

### 8. **PermissionRequest.php** ✅
**Fungsi:** Model untuk pengajuan izin
**Features:**
- Activity logging
- Auto-generate request number
- Relationships: employee, approver
- Scopes: pending(), approved(), rejected(), byType(), byMonth()
- Attributes: permission_type_label, status_label, duration_hours, time_range
- Methods: isFullDay(), canBeCancelled()

### 9. **SickLeave.php** ✅
**Fungsi:** Model untuk pengajuan sakit
**Features:**
- Activity logging
- Auto-generate request number
- Auto-calculate total days
- Relationships: employee, verifier
- Scopes: pending(), approved(), rejected(), dateRange()
- Attributes: status_label, date_range, health_facility
- Methods: hasMedicalCertificate(), isSingleDay()

### 10. **Document.php** ✅
**Fungsi:** Model untuk dokumen karyawan
**Features:**
- Activity logging
- File management (upload, delete)
- Expiry tracking
- Relationships: employee, verifier
- Scopes: verified(), unverified(), expiringSoon(), expired()
- Attributes: file_size_formatted, file_url, expiry_status, file_icon
- Methods: isExpired(), isExpiringSoon(), fileExists(), deleteFile()

### 11. **ActivityLog.php** ✅
**Fungsi:** Model untuk audit trail
**Features:**
- Track all user activities
- Relationships: user, subject (polymorphic)
- Scopes: byUser(), byAction(), dateRange(), recent()
- Attributes: action_label, model_name, browser, platform
- Static: createLog() helper method

---

## 🎯 Cara Menggunakan

### Copy Models ke Laravel Project

```bash
# 1. Copy semua file model
cp models/*.php /path/to/laravel/app/Models/

# 2. Pastikan namespace benar
namespace App\Models;

# 3. Install dependencies
composer require spatie/laravel-permission
composer require spatie/laravel-medialibrary
composer require spatie/laravel-activitylog
```

---

## 📊 Relationships Diagram

```
User
├── hasOne: Employee
├── hasMany: ActivityLog
├── hasMany: LeaveRequest (as approver)
└── hasMany: Document (as verifier)

Employee
├── belongsTo: User
├── belongsTo: Department
├── belongsTo: Position
├── hasMany: Attendance
├── hasOne: LeaveBalance
├── hasMany: LeaveRequest
├── hasMany: PermissionRequest
├── hasMany: SickLeave
└── hasMany: Document

Department
└── hasMany: Employee

Position
└── hasMany: Employee

Attendance
└── belongsTo: Employee

LeaveBalance
└── belongsTo: Employee

LeaveRequest
├── belongsTo: Employee
└── belongsTo: User (as approver)

PermissionRequest
├── belongsTo: Employee
└── belongsTo: User (as approver)

SickLeave
├── belongsTo: Employee
└── belongsTo: User (as verifier)

Document
├── belongsTo: Employee
└── belongsTo: User (as verifier)

ActivityLog
├── belongsTo: User
└── morphTo: subject (any model)
```

---

## 💡 Contoh Penggunaan

### 1. Get Employee dengan Relasi
```php
$employee = Employee::with([
    'user', 
    'department', 
    'position', 
    'leaveBalance'
])->find(1);

// Akses relasi
echo $employee->full_name;
echo $employee->department->name;
echo $employee->position->name;
echo $employee->getRemainingAnnualLeave();
```

### 2. Get Today's Attendances
```php
$attendances = Attendance::today()
    ->with('employee')
    ->get();
```

### 3. Get Pending Leave Requests
```php
$pendingLeaves = LeaveRequest::pending()
    ->with('employee.department')
    ->orderBy('created_at', 'desc')
    ->get();
```

### 4. Check Employee Status
```php
$employee = Employee::find(1);

if ($employee->isPermanent()) {
    echo "Karyawan Tetap";
}

echo "Masa Kerja: " . $employee->years_of_service . " tahun";
echo "Umur: " . $employee->age . " tahun";
```

### 5. Create Attendance
```php
$attendance = Attendance::create([
    'employee_id' => 1,
    'date' => today(),
    'check_in' => now(),
    'check_in_location' => 'Office',
    'check_in_ip' => request()->ip(),
]);

// Work hours & status auto-calculated
```

### 6. Create Leave Request
```php
$leave = LeaveRequest::create([
    'employee_id' => 1,
    'leave_type' => 'annual',
    'start_date' => '2024-12-20',
    'end_date' => '2024-12-22',
    'reason' => 'Family vacation',
]);

// Request number auto-generated
// Total days auto-calculated
```

### 7. Check Document Expiry
```php
$expiringDocs = Document::expiringSoon(30)
    ->with('employee')
    ->get();

foreach ($expiringDocs as $doc) {
    echo "{$doc->document_name} akan expired dalam {$doc->days_until_expiry} hari";
}
```

### 8. Get Activity Logs
```php
$logs = ActivityLog::recent(10)
    ->with('user')
    ->get();

foreach ($logs as $log) {
    echo "{$log->user->name} {$log->action_label} {$log->model_name}";
    echo $log->time_ago;
}
```

### 9. Leave Balance Operations
```php
$balance = LeaveBalance::where('employee_id', 1)
    ->currentYear()
    ->first();

// Check availability
if ($balance->hasEnoughAnnualLeave(3)) {
    $balance->deductAnnualLeave(3);
}

// Get usage percentage
echo "Cuti terpakai: " . $balance->annual_leave_usage_percentage . "%";
```

### 10. Scopes Example
```php
// Active employees in IT department
$employees = Employee::active()
    ->byDepartment(1)
    ->with('position')
    ->get();

// Late attendances this month
$lateAttendances = Attendance::late()
    ->byMonth(date('m'))
    ->with('employee')
    ->get();

// Approved leave requests
$approvedLeaves = LeaveRequest::approved()
    ->dateRange('2024-01-01', '2024-12-31')
    ->get();
```

---

## 🔧 Features Setiap Model

### ✅ **Auto-Generate**
- Request numbers (LeaveRequest, PermissionRequest, SickLeave)
- Work hours calculation (Attendance)
- Total days calculation (LeaveRequest, SickLeave)
- Late detection (Attendance)

### ✅ **Scopes**
- Filter by status (pending, approved, rejected)
- Filter by date (today, byMonth, dateRange)
- Filter by type (byType)
- Filter by employee/department/position

### ✅ **Attributes/Accessors**
- Formatted dates
- Status labels with colors
- Calculated fields (age, years_of_service, work_hours)
- File URLs and sizes

### ✅ **Methods**
- Check status (isPending, isApproved, isExpired)
- Permission checks (canBeCancelled, canBeEdited)
- Calculations (calculateWorkHours, calculateTotalDays)
- File operations (deleteFile, fileExists)

### ✅ **Activity Logging**
- Automatic logging for all important actions
- Track changes with before/after data
- IP address & user agent tracking

---

## 📝 Notes

### Dependencies Required:
```bash
composer require spatie/laravel-permission
composer require spatie/laravel-medialibrary
composer require spatie/laravel-activitylog
```

### Config Files to Publish:
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider"
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
```

### Migrations:
Semua migrations sudah tersedia di folder `migrations/`

### Seeders:
Semua seeders sudah tersedia di folder `seeders/`

---

## 🎉 Status: READY TO USE!

Semua **10 Models** sudah lengkap dengan:
- ✅ Relationships
- ✅ Scopes
- ✅ Accessors/Mutators
- ✅ Helper Methods
- ✅ Activity Logging
- ✅ Validation Logic
- ✅ Auto-calculations
- ✅ File Management
- ✅ Comments lengkap

**Total Lines:** ~2,500+ baris kode PHP production-ready!

Tinggal copy ke project Laravel Anda dan langsung bisa dipakai! 🚀
