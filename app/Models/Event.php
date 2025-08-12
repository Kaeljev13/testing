<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'event_time',
        'location',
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
        'event_date' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get the status of the event based on its date
     */
    public function getEventStatus()
    {
        if (!$this->event_date) {
            return [
                'status' => 'tbd',
                'text' => 'TBD',
                'icon' => 'calendar-question'
            ];
        }

        $now = Carbon::now();
        $eventStart = Carbon::parse($this->event_date);
        $eventEnd = $eventStart->copy()->addHours(24); // Event is considered ongoing for 24 hours

        if ($now < $eventStart) {
            return [
                'status' => 'upcoming',
                'text' => 'Upcoming',
                'icon' => 'calendar-plus'
            ];
        } elseif ($now >= $eventStart && $now <= $eventEnd) {
            return [
                'status' => 'ongoing',
                'text' => 'Ongoing',
                'icon' => 'calendar-day'
            ];
        } else {
            return [
                'status' => 'past',
                'text' => 'Past',
                'icon' => 'calendar-check'
            ];
        }
    }

    /**
     * Check if event is visible to a specific department
     */
    public function isVisibleToDepartment($department)
    {
        if ($this->visibility_scope === 'all') {
            return true;
        }

        return $this->visibility_scope === 'department' && $this->target_department === $department;
    }

    /**
     * Scope to get events visible to a specific department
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
