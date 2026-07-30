<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;  // <-- Ye add karo
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
      
    public function index(){
    $sliders = DB::table('sliders')->get();
    $media = DB::table('media')->get();
      $programs = DB::table('programs')
        ->leftJoin('program_images', 'programs.id', '=', 'program_images.program_id')
        ->select(
            'programs.id as program_id',
            'programs.title',
            'programs.explanation',
            'programs.created_at as program_created_at',
            'programs.updated_at as program_updated_at',
            'program_images.id as image_id',
            'program_images.image_path',
        )
        ->get();

    $grouped = [];

    foreach ($programs as $program) {
        $id = $program->program_id;

        if (!isset($grouped[$id])) {
            $grouped[$id] = [
                'program_id' => $id,
                'title' => $program->title,
                'explanation' => $program->explanation,
                'program_created_at' => $program->program_created_at,
                'program_updated_at' => $program->program_updated_at,
                'images' => [],
            ];
        }

        if ($program->image_id) {
            $grouped[$id]['images'][] = [
                'image_id' => $program->image_id,
                'image_path' => $program->image_path,
            ];
        }
    }

    $groupedPrograms = array_values($grouped); // indexed array

    
  $setting = DB::table('settings')->where('id', 1)->first();
$skills = [];

if ($setting && !empty($setting->name)) {
    $decoded = json_decode($setting->name, true);
    $skills = is_array($decoded) ? $decoded : [];
}

// Extract only skill names
$skillNames = array_column($skills, 'skill');

// Implode with semicolon
$skillList = implode('; ', $skillNames);


        //dd($groupedPrograms);
    return view('index', compact('sliders','media','groupedPrograms','skillList'));
}

      public function login() {
         if(session()->has('admin_logged_in') && session('admin_logged_in') === true) {
        return redirect()->route('admin.dashboard');
        }
        return view('login');
     }
    
 public function login_match(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    $email = $request->input('email');
    $password = $request->input('password');
    $user = DB::table('users')->where('email', $email)->first();
    if (!$user) {
        return back()->with('error', 'Invalid credentials');
    }
    if ($password !== $user->password) {
        return back()->with('error', 'Invalid credentials');
    }
    Session::put('admin_logged_in', true);
    Session::put('admin_user_id', $user->id);
    Session::put('admin_email', $user->email);
    return redirect()->route('admin.dashboard')->with('success', 'Welcome back!');
}

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }
        $member_total_donation = DB::table('donations')->where('status', 2)->sum('amount');
        $total_donation = DB::table('donations')->where('status', 1)->sum('amount');
        $total_messages = DB::table('contacts')->count('id');

        return view('admin.dashboard', compact('member_total_donation', 'total_donation', 'total_messages'));
    }
    
    public function logout(){
    Session::flush(); // Clear all session data
    return redirect()->route('login')->with('success', 'You have been logged out.');
    }

	
	 public function change_password()
    {
        // Get the admin user data (assuming id = 1 from your screenshot)
        $data = DB::table('users')->where('id', 1)->first();
        
        return view('admin.change_password', compact('data'));
    }

    /**
     * Update the password
     */
    public function update_password(Request $request)
{
    // Validate the request
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
        'new_password_confirmation' => 'required'
    ]);

    // Get the user (assuming id = 1)
    $user = DB::table('users')->where('id', 1)->first();

    // Check if current password matches (assuming plain text password from your screenshot)
    if ($user->password !== $request->current_password) {
        return back()->with('error', 'Current password is incorrect!');
    }

    // Update the password
    DB::table('users')
        ->where('id', 1)
        ->update([
            'password' => $request->new_password,
            'updated_at' => now()
        ]);

    return redirect()->route('change_password')->with('success', 'Password updated successfully!');
}

}
