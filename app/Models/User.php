<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use BezhanSalleh\FilamentShield\Traits\HasFilamentShield;
use Edwink\FilamentUserActivity\Traits\UserActivityTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Filament\Panel;
use Filament\Models\Contracts\HasName;


class User extends Authenticatable implements FilamentUser, HasName
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasApiTokens, HasFactory, Notifiable ;
    
    use HasRoles;
    use HasPanelShield;
    use UserActivityTrait;
    

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    public function getFilamentName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
   

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url;
    }

    public function isFilamentAdmin()
{
    return $this->email === 'uqu@gmail.com';
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];
    public function isAdmin()
{
    return $this->role === 'admin'; // Adjust based on your role implementation
}


    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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

    public function scopeSearch($query,$value){
        $query->where('name', 'like',"%{$value}%")->orWhere('email', 'like',"%{$value}%");
    }

    // User model
public function posts()
{
    return $this->hasMany(Post::class);
}


public function cart()
{
    return $this->hasMany(Cart::class);
}

public function publish(User $user)
{
    return $user->can('publish_post');
} 

protected static function booted(): void
{
    
    static::created(function (User $user) {
        // ...
    });
}

//public function transactions()
//{
   // return $this->hasMany(Transaction::class);
//}


//public function activities()
   // {
      //  return $this->hasMany(UserActivity::class, 'user_id');
   // }

    public function isOnline($timeframe = 15)
    {
        $lastActivity = DB::table('user_activities')
            ->where('user_id', $this->id)
            ->latest('created_at')
            ->first();

        if ($lastActivity) {
            $lastSeen = Carbon::parse($lastActivity->created_at);
            return $lastSeen->greaterThanOrEqualTo(now()->subMinutes($timeframe));
        }

        return false;
    }

    public function messages()
{
    return $this->hasMany(Message::class);
}

    
    
}
