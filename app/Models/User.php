<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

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


    /**
     * 4. TAMBAHKAN FUNGSI CONFIG LOG INI
     * Mengatur data apa saja yang otomatis dicatat saat ada perubahan
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable() // Mencatat semua field yang ada di fillable (name, email)
            ->logOnlyDirty(); // Hanya mencatat data yang berubah saja saat update
    }

    /**
     * 🔥 HELPER PRESTISIUS: Menyuntikkan Perubahan Role ke dalam Log Otomatis Spatie
     */
    public function tapActivity(Activity $activity, string $eventName)
    {
        if ($eventName === 'updated') {
            $properties = $activity->properties->toArray();

            // 1. Tangkap perubahan Role jika dikirim lewat request
            if (request()->has('role')) {
                $newRole = request()->input('role');
                $oldRole = $this->getRoleNames()->first(); // Mengambil role lama sebelum disinkronisasi oleh controller

                if ($oldRole !== $newRole) {
                    // Pastikan struktur array 'old' dan 'attributes' sudah terbentuk
                    if (!isset($properties['old'])) $properties['old'] = [];
                    if (!isset($properties['attributes'])) $properties['attributes'] = [];

                    $properties['old']['role'] = $oldRole;
                    $properties['attributes']['role'] = $newRole;
                }
            }

            // 2. Keamanan: Jika password ikut tercatat, samarkan teks hash-nya
            if (isset($properties['attributes']['password'])) {
                $properties['old']['password'] = '******';
                $properties['attributes']['password'] = 'CHANGED';
            }

            // Kembalikan data properti yang sudah diperbarui ke Spatie
            $activity->properties = collect($properties);
        }
    }
}
