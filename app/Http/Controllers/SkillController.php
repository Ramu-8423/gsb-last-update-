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

class SkillController extends Controller
{
  public function skill()
{
    $setting = DB::table('settings')->where('id', 1)->first();
    $skills = [];

    if ($setting && !empty($setting->name)) {
        $decoded = json_decode($setting->name, true);
        $skills = is_array($decoded) ? $decoded : [];
    }

    return view('admin.skill', ['skills' => $skills]);
}
        public function deleteSkill($id)
        {
            $setting = DB::table('settings')->where('id', 1)->first();

            if ($setting && !empty($setting->name)) {
                $skills = json_decode($setting->name, true);

                // Remove item with matching ID
                $skills = array_filter($skills, function ($skill) use ($id) {
                    return $skill['id'] != $id;
                });

                // Re-index
                $skills = array_values($skills);

                DB::table('settings')->where('id', 1)->update([
                    'name' => json_encode($skills),
                ]);
            }

            return redirect()->route('skill_index')->with('success', 'Skill deleted successfully!');
        }

 public function skill_store(Request $request)
{
    $request->validate([
        'skill' => 'required|string|max:255',
    ]);

    // Get existing skills or initialize empty array
    $existing = DB::table('settings')
                ->where('id', 1)
                ->first();

    $skills = [];
    $lastId = 0;
    
    if ($existing && $existing->name) {
        $skills = json_decode($existing->name, true);
        // Get the last used ID
        $lastId = count($skills) > 0 ? max(array_column($skills, 'id')) : 0;
    }

    // Add new skill with auto-incremented ID
    $skills[] = [
        'id' => $lastId + 1,
        'skill' => $request->skill
    ];

    // Update database
    DB::table('settings')->updateOrInsert(
        ['id' => 1],
        [
            'name' => json_encode($skills),
            'updated_at' => now()
        ]
    );

    return back()->with('success', 'Skill added with ID!');
}

    

  public function registration()
{
    $setting = DB::table('settings')->where('id', 1)->first();

    $skills = [];

    if ($setting && !empty($setting->name)) {
        $decoded = json_decode($setting->name, true);
        $skills = is_array($decoded) ? $decoded : [];
    }

    return view('AshokVatika.registration', ['skills' => $skills]);
}

public function skill_form_submit(Request $request)
{
    // Validate fields
    $request->validate([
        'name' => 'required',
        'father_name' => 'required',
        'address' => 'required',
        'skill_type' => 'required',
        'mobile' => 'required',
        'email' => 'nullable|email',
        'signature' => 'nullable|file',
        'photo' => 'nullable|file',
        'caste_certificate' => 'nullable|file',
        'domicile_certificate' => 'nullable|file',
        'aadhaar_card' => 'nullable|file',
        'passbook' => 'nullable|file',
        'payment_screenshot' => 'nullable|file',
    ]);

    // Upload files
    $uploadedFiles = [];
    $fileFields = [
        'signature', 'photo', 'caste_certificate', 'domicile_certificate',
        'aadhaar_card', 'passbook', 'payment_screenshot'
    ];

    foreach ($fileFields as $field) {
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('skill_form'), $filename);
            $uploadedFiles[$field] = $filename;
        } else {
            $uploadedFiles[$field] = null;
        }
    }

    // ✅ Generate Unique Reg No
    $prefix = 'REG' . date('Ym'); // e.g., REG202506
    $last = DB::table('skill_applications')
        ->where('reg_no', 'like', $prefix . '%')
        ->orderByDesc('id')
        ->value('reg_no');

    $number = 1;
    if ($last) {
        $lastNumber = (int)substr($last, -4); // get last 4 digits
        $number = $lastNumber + 1;
    }
    $reg_no = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT); // e.g., REG2025060002

    // Insert into DB
    DB::table('skill_applications')->insert([
        'reg_no' => $reg_no, // ✅ Inserted here
        'name' => $request->name,
        'father_name' => $request->father_name,
        'address' => $request->address,
        'skill_type' => $request->skill_type,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'signature' => $uploadedFiles['signature'],
        'photo' => $uploadedFiles['photo'],
        'caste_certificate' => $uploadedFiles['caste_certificate'],
        'domicile_certificate' => $uploadedFiles['domicile_certificate'],
        'aadhaar_card' => $uploadedFiles['aadhaar_card'],
        'passbook' => $uploadedFiles['passbook'],
        'payment_screenshot' => $uploadedFiles['payment_screenshot'],
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Form submitted successfully! Your Reg. No: ' . $reg_no);
}

    public function showApplications()
{
    $applications = DB::table('skill_applications')->get();
    return view('admin.show', compact('applications'));
}
public function toggle($id)
{
    $app = DB::table('skill_applications')->where('id', $id)->first();
    if ($app) {
        DB::table('skill_applications')->where('id', $id)->update([
            'status' => $app->status ? 0 : 1
        ]);
        return back()->with('success', 'Status updated successfully.');
    }
    return back()->with('error', 'Application not found.');
}

public function destroy($id)
{
    DB::table('skill_applications')->where('id', $id)->delete();
    return back()->with('success', 'Application deleted.');
}


public function certificateSkills()
{
    // Fetch only approved skill applications
    $approvedSkills = DB::table('skill_applications')
        ->where('status', 1)
        ->orderBy('created_at', 'desc')
        ->get();
   //dd($approvedSkills);
    return view('admin.Certificate', ['skills' => $approvedSkills]);
}

public function update(Request $request)
{
    $request->validate([
        'id' => 'required|exists:skill_applications,id',
        'name' => 'required|string',
        'mobile' => 'required|string',
        'skill_type' => 'required|string',
        'start_course' => 'nullable|date',
        'end_course' => 'nullable|date',
    ]);

    // Get the existing record
    $existing = DB::table('skill_applications')->where('id', $request->id)->first();

    // Update with fallback to old values
    DB::table('skill_applications')->where('id', $request->id)->update([
        'name'         => $request->name,
        'mobile'       => $request->mobile,
        'skill_type'   => $request->skill_type,
        'start_course' => $request->start_course ?? $existing->start_course,
        'end_course'   => $request->end_course ?? $existing->end_course,
        'updated_at'   => now(),
    ]);

    return back()->with('success', 'Skill application updated successfully!');
}

    public function downloadCertificate($id){
        $data = DB::table('skill_applications')->where('id', $id)->first();
        if (!$data) {
            return back()->with('error', 'Record not found.');
        }
        if (empty($data->start_course) || empty($data->end_course)) {
            return back()->with('error', 'Start or end date is missing.');
        }
        $start_course = Carbon::parse($data->start_course)->format('d-m-Y');
        $end_course = Carbon::parse($data->end_course)->format('d-m-Y');
        $current_date = Carbon::now()->format('d-m-Y');
        $name = $data->name;
        $father_name = $data->father_name;
        $address = $data->address;
        $skill_type = $data->skill_type;
        dd([
            'start_course' => $start_course,
            'end_course' => $end_course,
            'current_date' => $current_date,
            'name' => $name,
            'father_name' => $father_name,
            'address' => $address,
            'skill_type' => $skill_type,
        ]);
        return view('admin.certificate.download', compact('data'));
    }

   public function candidate_details($id){
      // dd($id);
    $data = DB::table('skill_applications')->where('reg_no', $id)->first();
    if (!$data) {
        return response()->json([
            'status' => false,
            'message' => 'Record not found.'
        ], 404);
    }

    // Check if course is not completed
    if (
        $data->status == 0 &&
        (empty($data->start_course) || $data->start_course == 0) &&
        (empty($data->end_course) || $data->end_course == 0)
    ) {
        return response()->json([
            'status' => false,
            'message' => 'Course not completed.'
        ], 200);
    }

    // Prepare data to pass to view
    $details = [
        'start_course' => Carbon::parse($data->start_course)->format('d-m-Y'),
        'end_course' => Carbon::parse($data->end_course)->format('d-m-Y'),
        'current_date' => Carbon::now()->format('d-m-Y'),
        'reg_no' => $data->reg_no,
        'name' => $data->name,
        'father_name' => $data->father_name,
        'address' => $data->address,
        'skill_type' => $data->skill_type,
    ];
   //dd($details);
    return view('AshokVatika.details', compact('details'));
  }

}
