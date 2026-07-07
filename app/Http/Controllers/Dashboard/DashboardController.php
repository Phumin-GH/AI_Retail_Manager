namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function redirectByRole(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('cashier')) {
            return redirect()->route('cashier.dashboard');
        }

        if ($user->hasRole('owner')) {
            return redirect()->route('owner.dashboard');
        }

        // ป้องกันกรณีผู้ใช้ไม่มีสิทธิ์อะไรเลย (ดีดออกไปหน้าแรก หรือส่ง 403)
        abort(403, 'คุณไม่มีสิทธิ์เข้าถึงระบบนี้');
    }
}