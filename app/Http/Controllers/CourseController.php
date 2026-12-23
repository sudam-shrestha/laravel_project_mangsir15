<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('course.index', compact("courses"));
    }

    public function create()
    {
        return view('course.create');
    }

    public function edit($id)
    {
        $course = Course::find($id);
        return view('course.edit', compact('course'));
    }

    public function store(Request $form_data)
    {
        // return $form_data;
        $course = new Course();
        $course->name = $form_data->name;
        $course->price = $form_data->price;
        $course->description = $form_data->description;
        $course->save();
        return redirect()->route('course.index');
    }

    public function update(Request $form_data, $id)
    {
        // return $form_data;
        $course = Course::find($id);
        $course->name = $form_data->name;
        $course->price = $form_data->price;
        $course->description = $form_data->description;
        $course->save();
        return redirect()->route('course.index');
    }

    public function delete($id)
    {
        // Course();
        // return "deleted $id";

        Course::find($id)->delete();
        return redirect()->route('course.index');
    }
}
