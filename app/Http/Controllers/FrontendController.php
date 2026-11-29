<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        // Data jadwal interaktif kalender November 2026 (Kamis & Sabtu)[cite: 2, 6]
        $schedules = [
            '2026-11-05' => ['title' => 'Latihan Silat', 'time' => 'Kamis, 16.00 – 18.00 WIB'],
            '2026-11-07' => ['title' => 'Latihan Silat', 'time' => 'Sabtu, 07.30 – 09.30 WIB'],
            '2026-11-12' => ['title' => 'Latihan Silat', 'time' => 'Kamis, 16.00 – 18.00 WIB'],
            '2026-11-14' => ['title' => 'Latihan Silat', 'time' => 'Sabtu, 07.30 – 09.30 WIB'],
            '2026-11-19' => ['title' => 'Latihan Silat', 'time' => 'Kamis, 16.00 – 18.00 WIB'],
            '2026-11-21' => ['title' => 'Latihan Silat', 'time' => 'Sabtu, 07.30 – 09.30 WIB'],
            '2026-11-26' => ['title' => 'Latihan Silat', 'time' => 'Kamis, 16.00 – 18.00 WIB'],
            '2026-11-28' => ['title' => 'Latihan Silat', 'time' => 'Sabtu, 07.30 – 09.30 WIB'],
        ];

        return view('pages.home', compact('schedules'));
    }

    public function about() { return view('pages.about'); }
    public function program() { return view('pages.program'); }
    public function freeTrial() { return view('pages.free-trial'); }
    public function memberships() { return view('pages.memberships'); }
    public function contact() { return view('pages.contact'); }

    public function registerForm(Request $request)
    {
        $type = $request->query('type', 'reguler'); // 'reguler' atau 'trial'
        $selectedPackage = $request->query('paket', 'Paket 1');
        return view('pages.register', compact('type', 'selectedPackage'));
    }

    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'street_address' => 'required|string',
            'house_number' => 'required|string|max:20',
            'rt' => 'required|string|max:5',
            'rw' => 'required|string|max:5',
            'village' => 'required|string',
            'district' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'required|digits:5',
            'medical_history' => 'nullable|string',
            'parent_name' => 'required|string|max:255',
            'whatsapp' => 'required|regex:/^[0-9]+$/|min:10|max:15',
            'instagram' => 'nullable|string|max:100',
            'program' => 'required|string',
            'agreement' => 'accepted',
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'postal_code.digits' => 'Kode pos harus 5 digit angka.',
            'whatsapp.regex' => 'Hanya angka, tanpa spasi atau tanda baca.',
            'agreement.accepted' => 'Anda harus menyetujui pernyataan pendaftaran.',
        ]);

        $lastId = Student::max('id') ?? 150;
        $regNumber = 'GCS-' . date('Y') . '-' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);

        Student::create(array_merge($validated, [
            'registration_number' => $regNumber,
            'type' => $request->input('type', 'reguler'),
            'package' => $request->input('type') === 'trial' ? 'Free Trial' : $request->input('package', 'Paket 1'),
            'status' => 'Menunggu Review',
        ]));

        return view('pages.register-success');
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'whatsapp' => 'required|string',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        // Generate URL WhatsApp Admin
        $text = urlencode("Halo Admin GCS,\nNama: {$data['name']}\nSubjek: {$data['subject']}\nPesan: {$data['message']}");
        $waUrl = "https://wa.me/6281807851183?text={$text}";

        return view('pages.contact-success', compact('waUrl'));
    }
}