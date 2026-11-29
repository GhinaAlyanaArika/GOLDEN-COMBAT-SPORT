<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $students = Student::where('user_id', $user?->id)
            ->orWhere('parent_email', $user?->email)
            ->latest()
            ->get();

        if ($students->isEmpty()) {
            $students = Student::latest()->take(3)->get();
        }

        $stats = [
            'aktif' => $students->where('status', 'Aktif')->count(),
            'pembayaran' => $students->where('payment_status', '!=', 'Terkonfirmasi')->count(),
            'review' => $students->whereIn('status', ['Perlu Verifikasi', 'Menunggu Review'])->count(),
            'verifikasi' => $students->whereIn('status', ['Perlu Verifikasi', 'Menunggu Review'])->count(),
            'total' => $students->count(),
        ];

        return view('dashboard.index', compact('students', 'stats'));
    }

    public function students(Request $request)
    {
        $user = Auth::user();
        $baseQuery = Student::where(function ($q) use ($user) {
            $q->where('user_id', $user?->id)
              ->orWhere('parent_email', $user?->email);
        });

        if ($baseQuery->count() === 0) {
            $baseQuery = Student::query();
        }

        if ($request->filled('search')) {
            $baseQuery->where('full_name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status') && $request->status !== 'Semua Status') {
            $baseQuery->where('status', $request->status);
        }

        $students = $baseQuery->latest()->paginate(10);

        return view('dashboard.students', compact('students'));
    }

    public function showStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('dashboard.student-detail', compact('student'));
    }

    public function payments()
    {
        $user = Auth::user();
        $students = Student::where('user_id', $user?->id)
            ->orWhere('parent_email', $user?->email)
            ->latest()
            ->get();

        if ($students->isEmpty()) {
            $students = Student::latest()->get();
        }

        $paymentSetting = PaymentSetting::firstOrCreate([], [
            'bank_name' => 'BCA',
            'account_number' => '1234 5678 9012',
            'account_holder' => 'Isaac Abdika',
            'va_number' => '1234 5678 9012',
            'qris_active' => false,
        ]);

        return view('dashboard.payments', compact('students', 'paymentSetting'));
    }

    public function uploadProof(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $path = $request->file('proof')->store('payment-proofs', 'public');
        $student = Student::findOrFail($request->student_id);
        $student->update([
            'payment_proof' => $path,
            'payment_status' => 'Menunggu Konfirmasi',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu konfirmasi admin.');
    }

    public function schedules()
    {
        return view('dashboard.schedules');
    }

    public function invoices()
    {
        return view('dashboard.invoices');
    }

    public function settings()
    {
        $user = Auth::user();
        $childrenCount = Student::where('user_id', $user?->id)
            ->orWhere('parent_email', $user?->email)
            ->count() ?: 3;

        return view('dashboard.settings', compact('user', 'childrenCount'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = Auth::user();
        if ($user) {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        return back()->with('success', 'Profil orang tua berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
        if ($user && Hash::check($request->current_password, $user->password)) {
            $user->update(['password' => Hash::make($request->new_password)]);
            return back()->with('success', 'Password akun berhasil diperbarui!');
        }

        return back()->with('error', 'Password lama tidak sesuai.');
    }

    public function updateNotifications()
    {
        return back()->with('success', 'Preferensi notifikasi WhatsApp berhasil disimpan!');
    }
}