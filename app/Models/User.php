<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
<<<<<<< HEAD
     * The attributes that are mass assignable.
=======
     * Atribut yang dapat diisi secara massal.
     * Field sensitif (role, is_active) tidak dimasukkan ke fillable untuk mencegah mass assignment.
>>>>>>> 2583089 (uas-pertemuan-15)
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nama_lengkap',
        'email',
        'username',
        'password',
<<<<<<< HEAD
        'nomor_hp',
        'jabatan',
        'instansi',
        'alamat',
        'role',
        'status',
        'last_login',
        'email_verified_at',
=======
        'phone',
        'profile_photo',
        'last_login_at',
>>>>>>> 2583089 (uas-pertemuan-15)
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login' => 'datetime',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

<<<<<<< HEAD
    /**
     * Check if user is dosen
     */
    public function isDosen(): bool
=======
    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'operator'], true);
    }

    public function isUser(): bool
>>>>>>> 2583089 (uas-pertemuan-15)
    {
        return $this->role === 'dosen';
    }

    /**
     * Check if user is mahasiswa
     */
    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    /**
     * Get user's display name (nama_lengkap or name)
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->nama_lengkap ?? $this->name;
    }

    /**
     * Get user's role badge color
     */
    public function getRoleBadgeColorAttribute(): string
    {
        return match($this->role) {
            'admin' => 'bg-gray-900 text-white',
            'dosen' => 'bg-teal-600 text-white',
            'mahasiswa' => 'bg-blue-600 text-white',
            default => 'bg-gray-500 text-white',
        };
    }

    /**
     * Get user's status badge color
     */
    public function getStatusBadgeColorAttribute(): string
    {
        return $this->status === 'Aktif' 
            ? 'bg-teal-600 text-white' 
            : 'bg-red-500 text-white';
    }

    /**
     * Get formatted last login
     */
    public function getLastLoginFormattedAttribute(): string
    {
        return $this->last_login 
            ? $this->last_login->format('d/m/Y H:i') 
            : 'Belum pernah';
    }

    /**
     * Scope: Filter by role
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope: Filter by status
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Aktif');
    }

    /**
     * Scope: Search by name or username
     */
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('nama_lengkap', 'like', "%{$keyword}%")
              ->orWhere('username', 'like', "%{$keyword}%")
              ->orWhere('email', 'like', "%{$keyword}%");
        });
    }
}