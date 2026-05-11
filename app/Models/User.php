<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use function Laravel\Prompts\select;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Role constants
     */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SCHOOL_ADMIN = 'school admin';
    public const ROLE_ACCOUNTANT = 'accountant';

    public const ACTIVE = 1;
    public const INACTIVE = 0;

    public const MALE = 'male';
    public const FEMALE = 'female';
    public const OTHER = 'other';
    public const NONSPECIFIED = 'prefer not to say';

    public const GENDERS = [
        self::MALE,
        self::FEMALE,
        self::OTHER,
        self::NONSPECIFIED
    ];

    /**
     * Canonical list of roles to seed.
     * (Note: ROLE_USER is typically implicit for auth and not a permission role)
     */
    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_SCHOOL_ADMIN,
    ];

    protected static function booted()
    {
        static::deleting(function ($user) {
            $modelHasRolesTable = config('permission.table_names.model_has_roles');
            $modelHasPermissionsTable = config('permission.table_names.model_has_permissions');
            $modelMorphKey = config('permission.column_names.model_morph_key', 'model_id');

            // Delete all role assignments for this user
            DB::table($modelHasRolesTable)
                ->where('model_type', static::class)
                ->where($modelMorphKey, $user->id)
                ->delete();

            // Delete all permission assignments for this user
            DB::table($modelHasPermissionsTable)
                ->where('model_type', static::class)
                ->where($modelMorphKey, $user->id)
                ->delete();
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'school_id',
        'active',
        'department',
        'phone',
        'gender'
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
        ];
    }

    public function accounts(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(SchoolAccount::class, 'account_users', 'user_id', 'school_account_id')->withTimestamps();
    }

}
