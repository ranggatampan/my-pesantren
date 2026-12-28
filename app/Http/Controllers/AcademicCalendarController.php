<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use Illuminate\Contracts\View\View;

class AcademicCalendarController extends Controller
{
    public function __invoke(): View
    {
        $events = AcademicEvent::query()
            ->publik()
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        return view('kalender', [
            'pesantren' => config('pesantren'),
            'anchorBase' => route('landing'),
            'calendarSetting' => AcademicCalendarSetting::current(),
            'calendarEvents' => $events->map(fn (AcademicEvent $event): array => $event->toCalendarArray())->values()->all(),
            'kategoriOptions' => AcademicEvent::KATEGORI,
        ]);
    }
}
