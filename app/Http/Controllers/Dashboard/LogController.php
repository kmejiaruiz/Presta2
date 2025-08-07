<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function __invoke(Request $request): \Inertia\Response|\Inertia\ResponseFactory
    {
        $files = array_map(
            fn ($file) => basename($file),
            glob(storage_path('logs/*.log'))
        );

        $selected = $request->get('file') ?? null;

        if ($selected) {
            $content = file_get_contents(storage_path("logs/{$selected}"));
        }

        return inertia('dashboard/log/log-index', [
            'files' => $files,
            'content' => $content ?? null,
        ]);
    }
}
