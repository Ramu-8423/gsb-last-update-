<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ProgramController extends Controller
{
   public function add_program(){
       return view('admin.add_Program');
   }

 public function program_store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'about' => 'required|string',
    ]);

    $currentTime = \Carbon\Carbon::now('Asia/Kolkata');

    DB::table('programs')->insert([
        'title' => $request->title,      
        'explanation' => $request->about,
        'created_at' => $currentTime,
        'updated_at' => $currentTime,
    ]);
     return redirect()->route('view_program')->with('success', 'Program added successfully!');
}
     public function view_program(){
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

   // dd($groupedPrograms);

    return view('admin.view_program', ['programs' => $groupedPrograms]);
}

    public function update(Request $request, $programId){
    $request->validate([
        'title' => 'required|string|max:255',
        'explanation' => 'required|string',
    ]);
   // dd($request->all());
    DB::table('programs')
        ->where('id', $programId)
        ->update([
            'title' => $request->title,
            'explanation' => $request->explanation,
            'updated_at' => now(), 
        ]);
    return redirect()->back()->with('success', 'Program updated successfully.');
}
   


    public function destroy($imageId){
    $image = DB::table('program_images')->where('id', $imageId)->first();
    if (!$image){
        return redirect()->back()->with('error', 'Image not found.');
    }
    $imagePath = $image->image_path;
    if (str_starts_with($imagePath, '/storage/')) {
        $imagePath = substr($imagePath, 9);
    }
    if (Storage::disk('public')->exists($imagePath)) {
        Storage::disk('public')->delete($imagePath);
    } else {
        $publicPath = public_path($imagePath);
        if (file_exists($publicPath)) {
         
            unlink($publicPath);
        }
    }
    DB::table('program_images')->where('id', $imageId)->delete();

    return redirect()->back()->with('success', 'Image deleted successfully.');
}
    public function store(Request $request){
    $request->validate([
        'program_id' => 'required|',
        'new_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);
   // dd($request->all());
    if ($request->hasFile('new_images')) {
        foreach ($request->file('new_images') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('program'), $filename);
            $path = '/program/' . $filename;
            DB::table('program_images')->insert([
                'program_id' => $request->program_id,
                'image_path' => $path,
                'created_at' => now()
            ]);
        }
    }

    return redirect()->back()->with('success', 'Images added successfully.');
}

 public function destroy_program($programId) {
    $images = DB::table('program_images')->where('program_id', $programId)->get();
    foreach ($images as $image) {
        $imagePath = public_path($image->image_path);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }
    DB::table('program_images')->where('program_id', $programId)->delete();
    DB::table('programs')->where('id', $programId)->delete();

    return redirect()->back()->with('success', 'Program and its images deleted successfully.');
}
}