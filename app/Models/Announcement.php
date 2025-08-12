<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image_path',
        'video_path',
        'csv_path',
        'expires_at',
        'is_published',
        'visibility_scope',
        'target_department',
        'target_office',
        'admin_id',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get the real-time formatted created date
     */
    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->setTimezone(config('app.timezone', 'UTC'))->format('M d, Y \a\t g:i A');
    }

    /**
     * Get the real-time formatted created date for display
     */
    public function getCreatedDateAttribute()
    {
        return $this->created_at->setTimezone(config('app.timezone', 'UTC'))->format('M d, Y');
    }

    /**
     * Check if announcement is visible to a specific department
     */
    public function isVisibleToDepartment($department)
    {
        if ($this->visibility_scope === 'all') {
            return true;
        }

        return $this->visibility_scope === 'department' && $this->target_department === $department;
    }

    /**
     * Scope to get announcements visible to a specific department
     */
    public function scopeVisibleToDepartment($query, $department)
    {
        return $query->where(function($q) use ($department) {
            // Show content marked for all departments or null/empty visibility_scope (backward compatibility)
            $q->where('visibility_scope', 'all')
              ->orWhereNull('visibility_scope')
              ->orWhere('visibility_scope', '')
              // Show content specifically targeted to this department
              ->orWhere(function($subQ) use ($department) {
                  $subQ->where('visibility_scope', 'department')
                       ->where('target_department', $department);
              });
        });
    }

    /**
     * Get the real-time formatted created time for display
     */
    public function getCreatedTimeAttribute()
    {
        return $this->created_at->setTimezone(config('app.timezone', 'UTC'))->format('H:i');
    }
}
