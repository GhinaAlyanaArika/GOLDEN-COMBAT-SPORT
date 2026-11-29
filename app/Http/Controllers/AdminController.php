<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(8);
        $stats = [
            'aktif' => Student::where('status', 'Aktif')->count(),
            'menunggu' => Student::whereIn('status', ['Perlu Verifikasi', 'Menunggu Review'])->count(),
            'tunai' => Student::where('payment_status', 'Menunggu Konfirmasi')->count(),
            'total' => Student::count(),
        ];

        return view('admin.dashboard', compact('students', 'stats'));
    }

    public function registrations(Request $request)
    {
        $query = Student::query();
        if ($request->filled('search')) {
            $query->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('registration_number', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status') && $request->status !== 'Semua Status') {
            $query->where('status', $request->status);
        }
        if ($request->filled('package') && $request->package !== 'Semua Paket') {
            $query->where('package', $request->package);
        }
        $students = $query->latest()->paginate(10);
        return view('admin.registrations', compact('students'));
    }

    public function showRegistration($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.registration-detail', compact('student'));
    }

    public function verifyStudent($id)
    {
        $student = Student::findOrFail($id);
        $student->update([
            'status' => 'Aktif',
            'payment_status' => 'Terkonfirmasi',
        ]);
        return back()->with('success', "Status siswa {$student->full_name} berhasil dikonfirmasi menjadi Aktif!");
    }

    public function payments()
    {
        $students = Student::latest()->paginate(10);
        return view('admin.payments', compact('students'));
    }

    public function createPayment()
    {
        $students = Student::all();
        return view('admin.payment-create', compact('students'));
    }

    public function storePayment(Request $request)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);
        $student = Student::findOrFail($request->student_id);
        $student->update([
            'status' => 'Aktif',
            'payment_status' => 'Terkonfirmasi',
        ]);
        return redirect()->route('admin.payments')->with('success', "Pembayaran untuk {$student->full_name} berhasil dicatat & dikonfirmasi!");
    }

    public function showPayment($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.payment-detail', compact('student'));
    }

    public function freeTrials()
    {
        $trials = Student::where('package', 'like', '%Trial%')->orWhere('status', 'Menunggu Review')->latest()->get();
        return view('admin.freetrials', compact('trials'));
    }

    public function showFreeTrial($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.freetrial-detail', compact('student'));
    }

    public function updateFreeTrial(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $status = $request->input('action') === 'finish' ? 'Aktif' : 'Menunggu Review';
        $student->update(['status' => $status]);
        return back()->with('success', 'Progres sesi Free Trial berhasil diperbarui!');
    }

    public function settings()
    {
        $paymentSetting = PaymentSetting::firstOrCreate([], [
            'bank_name' => 'BCA',
            'account_number' => '1234 5678 9012',
            'account_holder' => 'Isaac Abdika',
            'va_number' => '1234 5678 9012',
            'qris_active' => false,
        ]);

        return view('admin.settings', compact('paymentSetting'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:50',
            'account_number' => 'required|string|max:50',
            'account_holder' => 'required|string|max:100',
            'va_number' => 'required|string|max:50',
        ]);

        $validated['qris_active'] = $request->has('qris_active');

        $setting = PaymentSetting::firstOrCreate([]);
        $setting->update($validated);

        return back()->with('success', 'Pengaturan pembayaran & rekening BCA mitra berhasil diperbarui! Perubahan langsung aktif di halaman Orang Tua.');
    }

    public function logs()
    {
        return view('admin.logs');
    }
}