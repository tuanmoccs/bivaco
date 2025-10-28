<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'parent_id', 'status', 'title', 'total_sales', 'total_reward', 'months_without_5m'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function rewards(): HasMany
    {
        return $this->hasMany(MonthlyReward::class);
    }

    // Lấy tất cả NPP trong nhánh (F1, F2, ...)
    public function getAllDescendants()
    {
        $descendants = collect();
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        return $descendants;
    }

    // Tính doanh số nhánh
    public function getBranchSales($month, $year)
    {
        $descendants = $this->getAllDescendants();
        return Order::whereIn('user_id', $descendants->pluck('id'))
            ->where('month', $month)
            ->where('year', $year)
            ->sum('amount');
    }

    // Lấy danh sách các nhánh đạt chuẩn
    public function getQualifiedBranches($month, $year)
    {
        $qualifiedBranches = [];
        foreach ($this->children as $child) {
            $branchSales = $child->getBranchSales($month, $year);
            if ($branchSales >= 250000000) {
                $qualifiedBranches[] = [
                    'user' => $child,
                    'sales' => $branchSales
                ];
            }
        }
        return $qualifiedBranches;
    }
}
