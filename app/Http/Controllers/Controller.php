<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function jsonOrView($jsonData, $viewOrRedirect, $viewData = [])
    {
        if (request()->expectsJson()) {
            return response()->json($jsonData);
        }

        if ($viewOrRedirect instanceof \Illuminate\Http\RedirectResponse) {
            return $viewOrRedirect;
        }

        return view($viewOrRedirect, $viewData);
    }

    public function logActivity(int $userId, string $action, string $target, int $targetId, string $description)
    {
        Log::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'target' => $target,
            'target_id' => $targetId,
            'description' => $description
        ]);
    }
}
