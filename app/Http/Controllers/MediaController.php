<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image; // Make sure you install intervention/image package

class MediaController extends Controller
{
    public function get_media(){
       return view('admin.get_form');
    }


    public function media_store(Request $request){
       
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('media'), $imageName);

        // Store full URL path in DB
        $imagePath = asset('media/' . $imageName);
    }

    DB::table('media')->insert([
        'title' => $request->title,
        'image' => $imagePath, // full path like https://yourdomain.com/slider/xyz.jpg
        'created_at' => now(),
        'updated_at' => now(),
    ]);
     return redirect()->route('media.table')->with('success', 'added successfully.');
}

    public function media_table(){
         $sliders = DB::table('media')->get();
        return view('admin.media_table')->with('sliders', $sliders);
    }



     public function media_edit($id){
        $media = DB::table('media')->where('id', $id)->first();
        return view('admin.media_edit', compact('media'));
    }

   public function update_media(Request $request, $id)
{
    $request->validate([
        'title' => 'nullable|string|max:50',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = [
        'title' => $request->title,
        'updated_at' => now(),
    ];

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('media'), $imageName);

        // Store full URL path in DB
        $imagePath = asset('media/' . $imageName);
        $data['image'] = $imagePath;
    }

    DB::table('media')->where('id', $id)->update($data);

    return redirect()->route('media.table')->with('success', 'Media updated successfully.');
}

    public function destroy_media($id)
    {
        DB::table('media')->where('id', $id)->delete();
       return back()->with('success', 'Media deleted successfully.');

    }

}