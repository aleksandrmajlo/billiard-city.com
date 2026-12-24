<?php

namespace App\Http\Controllers;

use App\Actions\SendBookingToCrmAction;
use App\Mail\BookingMail;
use App\Models\HeroContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $hero = HeroContent::query()->first();

        return view('home', compact('hero'));
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function send(Request $request, SendBookingToCrmAction $crmAction)
    {
        $validated = $request->validate([
            'email'      => 'nullable|email',
            'date'       => 'required|string',
            'start_time' => 'required|string',
            'end_time'   => 'required|string',
            'phone'      => 'required|string',
            'table'      => 'required|string',
        ]);

        $to = $this->resolveBookingEmailByAppUrl();

        Mail::to($to)->send(new BookingMail($validated));

        $crmResponse = $crmAction->execute($validated);

        if ($this->isLocalAppUrl()) {
            return response()->json([
                'status'  => 'MF000',
                'mail_to' => $to,
                'crm'     => $crmResponse,
            ]);
        }

        return response()->json(['status' => 'MF000']);
    }

    private function resolveBookingEmailByAppUrl(): string
    {
        if ($this->isLocalAppUrl()) {
            return 'alekslv74@gmail.com';
        }

        return 'Billiardcity1@gmail.com';
    }

    private function isLocalAppUrl(): bool
    {
        $appUrl = rtrim((string) config('app.url'), '/');

        return in_array($appUrl, [
            'http://localhost',
            'https://localhost',
            'http://127.0.0.1',
            'https://127.0.0.1',
        ], true);
    }

    public function sendTest(Request $request)
    {
        $data = $request->all() ?: [
            'email'      => 'test@example.com',
            'date'       => '2025-08-30',
            'start_time' => '12:00',
            'end_time'   => '14:00',
            'phone'      => '+380671234567',
            'table'      => 'Піраміда',
        ];

        $validated = validator($data, [
            'email'      => 'required|email',
            'date'       => 'required|string',
            'start_time' => 'required|string',
            'end_time'   => 'required|string',
            'phone'      => 'required|string',
            'table'      => 'required|string',
        ])->validate();

        $to = $this->resolveBookingEmailByAppUrl();

        Mail::to($to)->send(new BookingMail($validated));

        return response()->json([
            'status'  => 'MF000',
            'mail_to' => $to,
            'data'    => $validated,
        ]);
    }
}
