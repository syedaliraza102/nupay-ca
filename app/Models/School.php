<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class School extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUSPENDED = 'suspended';

    /**
     * @return array<int, string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_PENDING,
            self::STATUS_INACTIVE,
            self::STATUS_SUSPENDED,
        ];
    }

    protected $fillable = [
        'name',
        'slug',
        'base_url',
        'sch_address',
        'admin_email',
        'total_students',
        'status',
        'last_sync',
        'hand_in_cash',
        'default_currency_id',
    ];

    protected $casts = [
        'hand_in_cash' => 'float',
        'last_sync' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (School $school) {
            // Only generate slug if not provided
            if (empty($school->slug)) {
                $school->slug = self::generateUniqueSlug($school->name ?: (string) Str::uuid());
            }
        });

        // Optional: handle slug regeneration if the name is updated
        static::updating(function (School $school) {
            if ($school->isDirty('name')) {
                $school->slug = self::generateUniqueSlug($school->name);
            }
        });

        static::created(function (School $school) {
            // copy admin default categories to new school
            $adminDefaults = Category::query()
                ->whereNull('school_id')
                ->where('is_admin_default', true)
                ->get();
            foreach ($adminDefaults as $cat) {
                Category::create([
                    'school_id' => $school->id,
                    'name' => $cat->name,
                    'type' => $cat->type,
                    'description' => $cat->description,
                    'is_admin_default' => false,
                    'is_default' => true,
                ]);
            }
        });

    }

    /**
     * Ensure the school has an admin user. Creates one if missing.
     * Returns the existing or newly created user.
     */
    public function ensureAdminUser(): User
    {
        $slug = Str::slug((string)($this->name ?? 'school'));
        $finalName = str_replace('-', '', $slug);
        $domain = strtolower($finalName) . '.com';
        $email = 'school_admin@' . $domain;

        if (User::where('email', $email)->exists()) {
            $email = 'school_admin-' . $this->id . '@' . $domain;
        }

        $passwordPlain = $finalName . '1234';

        $user = User::create([
            'name' => 'School Admin - ' . ($this->name ?? 'School ' . $this->id),
            'email' => $email,
            'password' => Hash::make($passwordPlain),
            'school_id' => $this->id,
        ]);

        $user->assignRole(User::ROLE_SCHOOL_ADMIN);

        $role = Role::findByName(User::ROLE_SCHOOL_ADMIN);
        $user->syncPermissions($role->permissions);

        return $user;

    }

    public static function generateUniqueSlug(string $source): string
    {
        $base = Str::slug($source);

        if ($base === '') {
            // fallback if slug() results in empty (e.g., name in unsupported chars)
            $base = Str::random(6);
        }

        $slug = $base;
        $i = 1;

        // Check for uniqueness
        while (self::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(SchoolAccount::class);
    }

    public function transactions(): BelongsToMany
    {
        return $this->belongsToMany(Transaction::class, 'school_transaction')
            ->using(SchoolTransaction::class)
            ->withTimestamps();
    }

    public function defaultCurrency(): HasOne
    {
        return $this->hasOne(Currency::class, 'id', 'default_currency_id');
    }
}


