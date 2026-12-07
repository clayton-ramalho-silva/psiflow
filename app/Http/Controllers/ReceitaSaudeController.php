<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Services\ReceitaSaudeService;
use Illuminate\Http\Request;

class ReceitaSaudeController extends Controller
{
    public function __construct(protected ReceitaSaudeService $service)
    {
    }

    public function batch(Request $request, Tenant $tenant)
    {
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $content = $this->service->generateBatchFile($tenant, $year, $month);

        $filename = sprintf('receita-saude-%d-%02d.txt', $year, $month);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=Windows-1252',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function unissued(Tenant $tenant)
    {
        return response()->json($this->service->unissuedPayments($tenant));
    }
}
