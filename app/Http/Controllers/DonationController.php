<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class DonationController extends Controller
{



  public function donation(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'amount' => 'required',
        'mobile' => 'required|numeric|digits:10|',
        'seva' => 'required',
        'screenshort' => 'required|image|mimes:jpeg,png,jpg|max:4000',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $name = $request->name;
    $status = $request->status;
    $amount = $request->amount;
    $mobile = $request->mobile;
    $seva = $request->seva;

    $screenshort = $request->file('screenshort');
    $originalName = time() . '_' . $screenshort->getClientOriginalName(); // avoid overwriting
    $path = 'uploads/' . $originalName;
    $fullpath = env('APP_URL') . '/' . $path;

    if (!file_put_contents(public_path($path), file_get_contents($screenshort->getRealPath()))) {
        return redirect()->back()->with('message', 'Failed to upload image!');
    }
    DB::table('donations')->insert([
        'name' => $name,
        'mobils' => $mobile,
        'seva' => $seva,
        'status' => $status,
        'amount' => $amount,
        'screenshot_path' => $fullpath,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

   return redirect()->back()->with('success', '🙏 Thanks for your support! 🌼');

}

    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'mobile' => 'required|digits:10',
            'feedback' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::table('contacts')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'feedback' => $request->feedback,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', '🙏 Thank you for your message! We will get back to you soon.');
    }


      public function get_donation(){
        $data = DB::table('donations')->get();
       
        return view('admin.donation_table')->with('data', $data);
      }

      public function destroy($id){
      $donation = DB::table('donations')->where('id', $id)->first();
        if (!$donation) {
            return redirect()->back()->with('error', 'Donation not found.');
        }
        if ($donation->screenshot_path && file_exists(public_path($donation->screenshot_path))) {
            unlink(public_path($donation->screenshot_path));
        }
     DB::table('donations')->where('id', $id)->delete();

    return redirect()->back()->with('success', 'Donation deleted successfully.');
}
     
    public function contacts(){
     $data = DB::table('contacts')->get(); 
     //dd($data);
     return view('admin.contactss')->with('data', $data);

    }


    public function deleteContact($id){
    DB::table('contacts')->where('id', $id)->delete();
    return redirect()->route('contacts')->with('success', 'Contact deleted successfully.');
}
}