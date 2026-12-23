<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PageController;
use App\Models\Contact;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, "home"])->name("home");


Route::get("/about-us", [PageController::class, "about"])->name('about');


// Course Routes
Route::get("/course/index", [CourseController::class, 'index'])->name('course.index');
Route::get("/course/create", [CourseController::class, "create"])->name('course.create');
Route::get("/course/edit/{id}", [CourseController::class, "edit"])->name('course.edit');
Route::post("/course/store", [CourseController::class, "store"])->name('course.store');
Route::patch("/course/update/{id}", [CourseController::class, "update"])->name('course.update');
// route parameter | dynamic route
Route::delete("/course/delete/{id}", [CourseController::class, "delete"])->name('course.delete');


// Route::get("/demo/{hello}", function($p){
//     return "demo $p";
// });

// HTTP methods
// Get- view/read data
// Post- create/store data
// Put/Patch- update
// Delete- delete




Route::get("/contact/index", function () {
    $contacts = Contact::all();
    return view('contact.index', compact('contacts'));
})->name('contact.index');


Route::get("/contact/create", function () {
    return view('contact.create');
})->name('contact.create');


Route::get("/contact/edit/{id}", function ($id) {
    $contact = Contact::find($id);
    return view('contact.edit', compact('contact'));
})->name('contact.edit');


Route::post("/contact/store", function (Request $form_data) {
    // return $form_data;
    $contact = new Contact();
    $contact->name = $form_data->name;
    $contact->phone = $form_data->phone;
    $contact->message = $form_data->message;
    $contact->save();
    return redirect()->route('contact.index');
})->name('contact.store');

Route::patch("/contact/update/{id}", function (Request $form_data, $id) {
    // return $form_data;
    $contact = Contact::find($id);
    $contact->name = $form_data->name;
    $contact->phone = $form_data->phone;
    $contact->message = $form_data->message;
    $contact->save();
    return redirect()->route('contact.index');
})->name('contact.update');


Route::delete("/contact/delete/{id}", function ($id) {
    Contact::find($id)->delete();
    return redirect()->route('contact.index');
})->name('contact.delete');



// Admission Routes
Route::get("/admission/index", [AdmissionController::class, 'index'])->name('admission.index');
Route::get("/admission/create", [AdmissionController::class, "create"])->name('admission.create');
Route::get("/admission/edit/{id}", [AdmissionController::class, "edit"])->name('admission.edit');
Route::post("/admission/store", [AdmissionController::class, "store"])->name('admission.store');
Route::patch("/admission/update/{id}", [AdmissionController::class, "update"])->name('admission.update');
Route::delete("/admission/delete/{id}", [AdmissionController::class, "delete"])->name('admission.delete');
