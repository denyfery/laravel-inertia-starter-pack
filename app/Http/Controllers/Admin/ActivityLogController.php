<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;
use Inertia\Inertia;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Hanya Super Admin yang boleh melihat jejak audit ini
        if (Gate::denies('Super Admin')) {
            abort(403, 'Unauthorized');
        }

        // Ambil 50 log aktivitas terbaru beserta user pelakunya (causer)
        $logs = Activity::with('causer')
            ->latest()
            ->limit(50)
            ->get()
            ->map(function ($log) {
                // 1. Deteksi kolom mana yang berisi data perubahan
                $changes = !empty($log->attribute_changes)
                    ? json_decode($log->attribute_changes, true)
                    : $log->properties->toArray();

                // 2. 🔥 SENSOR TOTAL PASSWORD DI LEVEL CONTROLLER
                if (is_array($changes)) {
                    // Sensor password baru/saat ini di bagian 'attributes'
                    if (isset($changes['attributes']['password'])) {
                        $changes['attributes']['password'] = '******';
                    }

                    // Sensor password lama di bagian 'old'
                    if (isset($changes['old']['password'])) {
                        $changes['old']['password'] = '******';
                    }
                }

                return [
                    'id' => $log->id,
                    'description' => $log->description,
                    'actor' => $log->causer ? $log->causer->name : 'System/Anonym',
                    'target_type' => str_replace('App\\Models\\', '', $log->subject_type),
                    'properties' => $changes, // Data yang dikirim ke React dijamin sudah bersih dari hash password!
                    'created_at' => $log->created_at->translatedFormat('d M Y H:i:s'),
                ];
            });

        return Inertia::render('Admin/ActivityLogs/Index', [
            'logs' => $logs
        ]);
    }
}
