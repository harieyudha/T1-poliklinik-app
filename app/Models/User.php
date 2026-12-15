<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string|null $no_rm
 * @property string|null $nama
 * @property string|null $role
 * @property int|null $id_poli
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            if ($user->role === 'pasien' && !$user->no_rm) {
                $user->no_rm = static::generateNoRm();
            }
        });
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'alamat',
        'no_ktp',
        'no_hp',
        'no_rm',
        'role',
        'id_poli',
        'email',
        'password',
    ];

    /**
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
        ];
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class, 'id_poli');
    }

    public function jadwalPeriksas()
    {
        return $this->hasMany(JadwalPeriksa::class, 'id_dokter');
    }

    /**
     * Buat nomor rekam medis otomatis, format: TahunBulan-Urutan (contoh: 202611-001)
     */
    public static function generateNoRm(): string
    {
        $prefix = now()->format('Ym');

        $terakhir = static::where('no_rm', 'like', $prefix . '-%')
            ->orderByDesc('no_rm')
            ->value('no_rm');

        $urut = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $prefix . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }
}