<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image; // Make sure you install intervention/image package

class SliderController extends Controller
{
    public function sliders()
    {
        $sliders = DB::table('sliders')->get();
        return view('admin.sliders');
    }

    public function get_sliders(){
         $sliders = DB::table('sliders')->get();
        return view('admin.sliders_table')->with('sliders', $sliders);
    }


public function store(Request $request){
    $request->validate([
        'title' => 'nullable|string|max:50',
        'description' => 'nullable|string|max:120',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('slider'), $imageName);

        // Store full URL path in DB
        $imagePath = asset('slider/' . $imageName);
    }

    DB::table('sliders')->insert([
        'title' => $request->title,
        'description' => $request->description,
        'image' => $imagePath, // full path like https://yourdomain.com/slider/xyz.jpg
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Slider added successfully.');
}


    public function edit($id)
    {
        $slider = DB::table('sliders')->where('id', $id)->first();
        return view('admin.sliders_edit', compact('slider'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'nullable|string|max:50',
        'description' => 'nullable|string|max:120',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'updated_at' => now(),
    ];

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('slider'), $imageName);

        // Store full URL path in DB
        $imagePath = asset('slider/' . $imageName);
        $data['image'] = $imagePath;
    }

    DB::table('sliders')->where('id', $id)->update($data);

    return redirect()->route('get_sliders')->with('success', 'Slider updated successfully.');
}

    public function destroy($id)
    {
        DB::table('sliders')->where('id', $id)->delete();
       return back()->with('success', 'Slider deleted successfully.');

    }
}
