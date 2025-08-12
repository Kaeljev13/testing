<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'video',
        'csv_file',
        'is_published',
        'visibility_scope',
        'target_department',
        'target_office',
        'admin_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Check if news is visible to a specific department
     */
    public function isVisibleToDepartment($department)
    {
        if ($this->visibility_scope === 'all') {
            return true;
        }

        return $this->visibility_scope === 'department' && $this->target_department === $department;
    }

    /**
     * Scope to get news visible to a specific department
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
}
