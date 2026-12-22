<?php

use App\Models\Contact;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("home");


Route::get("/about-us", function(){
    return view('about');
})->name('about');


Route::get("/course/index", function(){
    $courses = Course::all();
    return view('course.index', compact("courses"));
})->name('course.index');


Route::get("/course/create", function(){
    return view('course.create');
})->name('course.create');


Route::get("/course/edit/{id}", function($id){
    $course = Course::find($id);
    return view('course.edit', compact('course'));
})->name('course.edit');


Route::post("/course/store", function(Request $form_data){
    // return $form_data;
    $course = new Course();
    $course->name = $form_data->name;
    $course->price = $form_data->price;
    $course->description = $form_data->description;
    $course->save();
    return redirect()->route('course.index');
})->name('course.store');


// route parameter | dynamic route
Route::delete("/course/delete/{id}", function($id){
    // Course();
    // return "deleted $id";

    Course::find($id)->delete();
    return redirect()->route('course.index');

})->name('course.delete');


// Route::get("/demo/{hello}", function($p){
//     return "demo $p";
// });

// HTTP methods
// Get- view/read data
// Post- create/store data
// Put/Patch- update
// Delete- delete




Route::get("/contact/index", function(){
    $contacts = Contact::all();
    return view('contact.index', compact('contacts'));
})->name('contact.index');


Route::get("/contact/create", function(){
    return view('contact.create');
})->name('contact.create');


Route::get("/contact/edit/{id}", function($id){
    $contact = Contact::find($id);
    return view('contact.edit', compact('contact'));
})->name('contact.edit');


Route::post("/contact/store", function(Request $form_data){
    // return $form_data;
    $contact = new Contact();
    $contact->name = $form_data->name;
    $contact->phone = $form_data->phone;
    $contact->message = $form_data->message;
    $contact->save();
    return redirect()->route('contact.index');
})->name('contact.store');


Route::delete("/contact/delete/{id}", function($id){
    Contact::find($id)->delete();
    return redirect()->route('contact.index');
})->name('contact.delete');
