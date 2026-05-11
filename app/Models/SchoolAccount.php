<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolAccount extends Model
{
    use HasFactory;

    public const TYPE_PRIMARY = 'primary';
    public const TYPE_LOCAL = 'local';
    public const TYPE_SAVINGS = 'savings';
    public const TYPE_CASH_ON_HAND = 'cash on hand';
    public const TYPE_UNDEPOSITED_FUNDS = 'undeposited funds';
    public const TYPE_ACCOUNT = 'bank account';

    public const ACTIVE = 1;
    public const INACTIVE = 0;

    protected $fillable = [
        'school_id',
        'account_number',
        'account_password',
        'bank_name',
        'account_show_name',
        'type',
        'currency_id',
        'is_active',
    ];

    protected $hidden = [
        'account_password',
    ];

    public static function encryptAccountPassword(?string $plain): ?string
    {
        if ($plain === null || $plain === '') {
            return null;
        }

        $secret = (string) config('services.bank_account_password_key');
        if ($secret === '') {
            return null;
        }

        $salt = random_bytes(16);
        $ivLength = openssl_cipher_iv_length('aes-256-cbc');
        $iv = random_bytes($ivLength);
        $key = hash_pbkdf2('sha256', $secret, $salt, 100000, 32, true);
        $ciphertext = openssl_encrypt($plain, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            return null;
        }

        return base64_encode(json_encode([
            'salt' => base64_encode($salt),
            'iv' => base64_encode($iv),
            'ciphertext' => base64_encode($ciphertext),
        ]));
    }

    public static function decryptAccountPassword(?string $payload): ?string
    {
        if ($payload === null || $payload === '') {
            return null;
        }

        $decoded = base64_decode($payload, true);
        if ($decoded === false) {
            return null;
        }

        $data = json_decode($decoded, true);
        if (!is_array($data) || empty($data['salt']) || empty($data['iv']) || empty($data['ciphertext'])) {
            return null;
        }

        $secret = (string) config('services.bank_account_password_key');
        if ($secret === '') {
            return null;
        }

        $salt = base64_decode($data['salt'], true);
        $iv = base64_decode($data['iv'], true);
        $ciphertext = base64_decode($data['ciphertext'], true);

        if ($salt === false || $iv === false || $ciphertext === false) {
            return null;
        }

        $key = hash_pbkdf2('sha256', $secret, $salt, 100000, 32, true);

        $plain = openssl_decrypt($ciphertext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

        return $plain === false ? null : $plain;
    }

    protected $attributes = [
        'type' => self::TYPE_PRIMARY,
    ];

    /**
     * @return array<int, string>
     */
    public static function types(): array
    {
        return [
            self::TYPE_PRIMARY,
            self::TYPE_LOCAL,
            self::TYPE_SAVINGS,
            self::TYPE_CASH_ON_HAND,
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'account_users', 'school_account_id', 'user_id')->withTimestamps();
    }

    public function undepositedFunds(): HasMany
    {
        return $this->hasMany(SchoolUndepositedFund::class, 'school_account_id');
    }
}


