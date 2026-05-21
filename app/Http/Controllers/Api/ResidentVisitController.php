<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\Visitor;
use App\Mail\VisitPassMail;
use App\Services\JwtService;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ResidentVisitController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Visit::with('visitor')
            ->where('resident_id', $user->id)
            ->orderByDesc('expected_time');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('expected_time', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('expected_time', '<=', $request->string('to')->toString());
        }

        return response()->json([
            'data' => $query->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'visitor_name' => ['required', 'string', 'max:255'],
            'visitor_phone' => ['required', 'string', 'max:30'],
            'visitor_email' => ['nullable', 'email', 'max:255'],
            'purpose' => ['required', 'string', 'max:255'],
            'expected_time' => ['required', 'date'],
        ]);

        $visitor = Visitor::firstOrCreate(
            [
                'estate_id' => $user->estate_id,
                'phone' => $data['visitor_phone'],
            ],
            [
                'name' => $data['visitor_name'],
                'email' => $data['visitor_email'] ?? null,
                'purpose' => $data['purpose'],
            ]
        );

        if (
            $visitor->name !== $data['visitor_name'] ||
            $visitor->purpose !== $data['purpose'] ||
            $visitor->email !== ($data['visitor_email'] ?? null)
        ) {
            $visitor->update([
                'name' => $data['visitor_name'],
                'email' => $data['visitor_email'] ?? null,
                'purpose' => $data['purpose'],
            ]);
        }

        $expected = Carbon::parse($data['expected_time']);
        $expiry = (clone $expected)->addMinutes((int) config('security.visit_grace_minutes', 30));

        $visit = Visit::create([
            'estate_id' => $user->estate_id,
            'visitor_id' => $visitor->id,
            'resident_id' => $user->id,
            'visit_code' => $this->generateVisitCode(),
            'purpose' => $data['purpose'],
            'qr_token_hash' => 'pending',
            'status' => Visit::STATUS_PENDING,
            'expected_time' => $expected,
            'expiry_time' => $expiry,
        ]);

        $token = app(JwtService::class)->issueVisitToken($visit);
        $visit->update([
            'qr_token_hash' => hash('sha256', $token),
        ]);

        $qrDataUri = null;
        $qrEmailDataUri = null;
        if (class_exists(QrCodeService::class)) {
            try {
                $qrService = app(QrCodeService::class);
                $qrDataUri = $qrService->buildDataUri($token);
                $qrEmailDataUri = $qrService->buildPngDataUri($token);
            } catch (\Throwable $e) {
                $qrDataUri = null;
                $qrEmailDataUri = null;
            }
        }

        if (!empty($data['visitor_email'])) {
            try {
                $mailDataUri = $qrEmailDataUri ?: $qrDataUri;
                Mail::to($data['visitor_email'])->send(new VisitPassMail($visit, $token, $mailDataUri));
            } catch (\Throwable $e) {
                Log::warning('Visit email failed', [
                    'visit_id' => $visit->id,
                    'visitor_email' => $data['visitor_email'],
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'visit' => $visit->load('visitor'),
            'qr_token' => $token,
            'qr_data_uri' => $qrDataUri,
        ], 201);
    }

    public function show(Request $request, Visit $visit)
    {
        $this->authorizeVisit($request, $visit);

        return response()->json([
            'visit' => $visit->load('visitor', 'accessLog'),
        ]);
    }

    private function authorizeVisit(Request $request, Visit $visit): void
    {
        if ($visit->resident_id !== $request->user()->id) {
            abort(403, 'Forbidden.');
        }
    }

    private function generateVisitCode(): string
    {
        do {
            $code = 'VIS-' . Str::upper(Str::random(8));
        } while (Visit::where('visit_code', $code)->exists());

        return $code;
    }
}
