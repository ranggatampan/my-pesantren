<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicCalendarSettingRequest;
use App\Http\Requests\Admin\AcademicEventRequest;
use App\Models\AcademicCalendarSetting;
use App\Models\AcademicEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $events = AcademicEvent::query()
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        return view('admin.kalender', [
            'user' => $request->user(),
            'events' => $events,
            'setting' => AcademicCalendarSetting::current(),
            'kategoriOptions' => AcademicEvent::KATEGORI,
            'semesterOptions' => AcademicEvent::SEMESTER,
            'summary' => [
                'total' => $events->count(),
                'publik' => $events->where('is_public', true)->count(),
                'khususWali' => $events->where('is_public', false)->count(),
                'mendatang' => $events->filter(fn (AcademicEvent $e): bool => $e->tanggal_selesai->toDateString() >= now()->toDateString())->count(),
            ],
        ]);
    }

    public function store(AcademicEventRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public', true);

        $event = AcademicEvent::query()->create($data);

        return back()->with('success', "Agenda \"{$event->judul}\" berhasil ditambahkan ke kalender akademik.");
    }

    public function update(AcademicEventRequest $request, AcademicEvent $event): RedirectResponse
    {
        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public');

        $event->update($data);

        return back()->with('success', "Agenda \"{$event->judul}\" berhasil diperbarui.");
    }

    public function destroy(AcademicEvent $event): RedirectResponse
    {
        $judul = $event->judul;
        $event->delete();

        return back()->with('success', "Agenda \"{$judul}\" berhasil dihapus dari kalender.");
    }

    public function updateSettings(AcademicCalendarSettingRequest $request): RedirectResponse
    {
        $setting = AcademicCalendarSetting::query()->first() ?? new AcademicCalendarSetting;
        $setting->label_periode = $request->validated('label_periode');

        if ($request->boolean('hapus_pdf') && $setting->file_pdf) {
            Storage::disk('public')->delete($setting->file_pdf);
            $setting->file_pdf = null;
        }

        if ($request->hasFile('file_pdf')) {
            if ($setting->file_pdf) {
                Storage::disk('public')->delete($setting->file_pdf);
            }

            $setting->file_pdf = $request->file('file_pdf')->store('kalender', 'public');
        }

        $setting->save();

        return back()->with('success', 'Pengaturan kalender akademik dan dokumen PDF berhasil diperbarui.');
    }
}
