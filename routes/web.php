<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingsController;
use App\Http\Middleware\CheckUserSession;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\SkillController;

// Error Route
Route::get('/error', function () {
    abort(500);
});


Route::get('/', [AuthController::class, 'index'])->name('index');
Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::get('/change_password', [AuthController::class, 'change_password'])->name('change_password');
Route::post('/update_password', [AuthController::class, 'update_password'])->name('update_password'); 

Route::post('admin/login', [AuthController::class, 'login_match'])->name('admin.login.submit');


Route::post('/donation', [DonationController::class, 'donation'])->name('donation');
Route::post('/contact-submit', [DonationController::class, 'submit'])->name('contact.submit');

Route::middleware([CheckUserSession::class])->group(function () {
	
// ======================== AuthController ========================
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');



    Route::get('/sliders', [SliderController::class, 'sliders'])->name('sliders.create');
    Route::get('/get_sliders', [SliderController::class, 'get_sliders'])->name('get_sliders');
    Route::post('/sliders/store', [SliderController::class, 'store'])->name('sliders.store');
    Route::get('/sliders/edit/{id}', [SliderController::class, 'edit'])->name('sliders.edit');
    Route::post('/sliders/update/{id}', [SliderController::class, 'update'])->name('sliders.update');
    Route::get('/sliders/delete/{id}', [SliderController::class, 'destroy'])->name('sliders.delete');

     Route::get('/get_media', [MediaController::class, 'get_media'])->name('get_media');
     Route::post('/media/store', [MediaController::class, 'media_store'])->name('media.store');
     Route::get('/media/store', [MediaController::class, 'media_table'])->name('media.table');
     Route::get('/media/edit/{id}', [MediaController::class, 'media_edit'])->name('media.edit');
     Route::post('/media/update/{id}', [MediaController::class, 'update_media'])->name('media.update');
     Route::get('/media/delete/{id}', [MediaController::class, 'destroy_media'])->name('media.delete');

     
    Route::any('/get_donation', [DonationController::class, 'get_donation'])->name('get_donation');
    Route::delete('admin/donation/{id}/delete', [DonationController::class, 'destroy'])->name('admin.donation.delete');
    Route::any('/contacts', [DonationController::class, 'contacts'])->name('contacts');
    Route::delete('admin/contacts/delete/{id}', [DonationController::class, 'deleteContact'])->name('admin.contacts.delete');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::get('/add_program', [ProgramController::class, 'add_program'])->name('add_program');
    Route::post('/add_program/store', [ProgramController::class, 'program_store'])->name('program.store');
    Route::get('/view_program', [ProgramController::class, 'view_program'])->name('view_program');

    


Route::put('/admin/programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
Route::post('/admin/program_images', [ProgramController::class, 'store'])->name('program_images.store');
Route::delete('/admin/program_images/{image}', [ProgramController::class, 'destroy'])->name('program_images.destroy');
Route::get('/admin/programs/delete/{program}', [ProgramController::class, 'destroy_program'])->name('programs.destroy');



Route::get('/skill', [SkillController::class, 'skill'])->name('skill');
Route::post('/skill_store', [SkillController::class, 'skill_store'])->name('skill_store');

Route::get('/admin/skill', [SkillController::class, 'skill'])->name('skill_index');
Route::delete('/admin/skill/delete/{index}', [SkillController::class, 'deleteSkill'])->name('skill_delete');
Route::get('/admin/skill-applications', [SkillController::class, 'showApplications'])->name('skill_applications');
Route::put('/admin/applications/toggle/{id}', [SkillController::class, 'toggle'])->name('applications.toggle');
Route::delete('/admin/applications/delete/{id}', [SkillController::class, 'destroy'])->name('applications.delete');
Route::get('/certificate', [SkillController::class, 'certificateSkills'])->name('certificateSkills');
Route::post('/skills/update', [SkillController::class, 'update'])->name('skills.update');
Route::get('/certificate/download/{id}', [SkillController::class, 'downloadCertificate'])->name('certificate.download');

Route::get('/download-report/{id}', [PdfController::class, 'downloadReport'])->name('download');

 });

Route::get('/certificate/details/{id}', [SkillController::class, 'detailsinfo'])->name('detailsinfo');
Route::get('/registration', [SkillController::class, 'registration'])->name('registration');
Route::post('/skill_form_submit', [SkillController::class, 'skill_form_submit'])->name('skill_form_submit');

Route::get('/details/{id}', [SkillController::class, 'candidate_details'])->name('candidate_details');
 