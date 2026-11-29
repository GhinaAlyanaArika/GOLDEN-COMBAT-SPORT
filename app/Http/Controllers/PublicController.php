<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function program()
    {
        return view('pages.program');
    }

    public function freeTrial()
    {
        return view('pages.free-trial');
    }

    public function memberships()
    {
        return view('pages.memberships');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'whatsapp' => 'required|string|max:20',
            'subject' => 'required|string|max:150',
            'message' => 'required|string',
        ]);

        return view('pages.contact-success');
    }

    public function registerForm(Request $request)
    {
        $type = $request->query('type', 'regular');
        $selectedPackage = $request->query('paket', 'Paket 1');

        return view('pages.register', compact('type', 'selectedPackage'));
    }

    public function storeRegistration(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'street_address' => 'required|string|max:255',
            'house_number' => 'required|string|max:20',
            'rt' => 'required|string|max:10',
            'rw' => 'required|string|max:10',
            'village' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|digits:5',
            'medical_history' => 'nullable|string',
            'parent_name' => 'required|string|max:150',
            'whatsapp' => 'required|numeric',
            'instagram' => 'nullable|string|max:100',
            'program' => 'required|string',
            'package' => 'nullable|string',
            'type' => 'nullable|string',
            'agreement' => 'accepted',
        ]);

        $lastId = (Student::max('id') ?? 0) + 152;
        $regNumber = 'GCS-' . date('Y') . '-' . str_pad($lastId, 6, '0', STR_PAD_LEFT);

        $student = Student::create([
            'registration_number' => $regNumber,
            'full_name' => $validated['full_name'],
            'gender' => $validated['gender'],
            'birth_place' => $validated['birth_place'],
            'birth_date' => $validated['birth_date'],
            'street_address' => $validated['street_address'],
            'house_number' => $validated['house_number'],
            'rt' => $validated['rt'],
            'rw' => $validated['rw'],
            'village' => $validated['village'],
            'district' => $validated['district'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'postal_code' => $validated['postal_code'],
            'medical_history' => $validated['medical_history'] ?? null,
            'parent_name' => $validated['parent_name'],
            'whatsapp' => $validated['whatsapp'],
            'instagram' => $validated['instagram'] ?? null,
            'program' => $validated['program'],
            'package' => ($validated['type'] ?? 'regular') === 'trial' ? 'Free Trial' : ($validated['package'] ?? 'Paket 1'),
            'status' => 'Menunggu Review',
        ]);

        return view('pages.register-success', compact('student'));
    }
}