<?php
namespace App\Modules\User\Models;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Passport\Contracts\OAuthenticatable;

class User extends Authenticatable implements OAuthenticatable
{
  use HasFactory, Notifiable, HasApiTokens;
  use HasRoles, HasUuids;

  protected static function boot()
  {
    parent::boot();
    static::creating(function ($model) {
      if (!$model->id) {
        $model->id = (string) Str::uuid();
      }
    });
  }

  protected $table = 'users';
  protected $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'role_id',
    'gender',
    'birth_date',
    'city',
    'bio',
    'profile_image',
    'registration_date',
    'last_login_date'
  ];
  
  protected $hidden = ['password', 'remember_token'];

  public function forumPosts()
  {
      return $this->hasMany(\App\Modules\Community\Models\ForumPost::class);
  }

  public function forumComments()
  {
      return $this->hasMany(\App\Modules\Community\Models\ForumComment::class);
  }
}
