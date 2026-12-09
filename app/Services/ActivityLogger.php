<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogger
{
    public function __construct(private readonly Request $request)
    {
    }

    public function record(string $action, string $module, Model $record, string $description): void
    {
        if (! $this->request->session()->get('login')) {
            return;
        }

        ActivityLog::create([
            'user_name' => (string) $this->request->session()->get('username', 'Staff'),
            'role' => (string) $this->request->session()->get('role', 'operator'),
            'action' => strtoupper($action),
            'module' => $module,
            'record_id' => $record->getKey(),
            'description' => $description,
            'ip_address' => $this->request->ip(),
        ]);
    }
}
