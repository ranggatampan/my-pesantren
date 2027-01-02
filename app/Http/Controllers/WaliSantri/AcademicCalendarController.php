<?php

namespace App\Http\Controllers\WaliSantri;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function __invoke(): View
    {
        $events = AcademicEvent::query()
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get()
            ->map(fn (AcademicEvent $event): array => $event->toCalendarArray())
            ->values()
            ->all();

        return view('wali-santri.kalender', [
            'setting' => AcademicCalendarSetting::current(),
            'events' => $events,
            'kategoriOptions' => AcademicEvent::KATEGORI,
        ]);
    }
}
