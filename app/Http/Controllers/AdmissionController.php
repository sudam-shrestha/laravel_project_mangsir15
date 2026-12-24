<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Course;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::all();
        return view('admission.index', compact("admissions"));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admission.create', compact("courses"));
    }

    public function edit($id)
    {
        $admission = Admission::find($id);
        $courses = Course::all();
        return view('admission.edit', compact('admission', 'courses'));
    }

    public function store(Request $form_data)
    {
        // return $form_data;
        $admission = new Admission();
        $admission->name = $form_data->name;
        $admission->phone = $form_data->phone;
        $admission->email = $form_data->email;
        $admission->course_id = $form_data->course_id;
        $admission->save();
        return redirect()->route('admission.index');
    }

    public function update(Request $form_data, $id)
    {
        // return $form_data;
        $admission = Admission::find($id);
        $admission->name = $form_data->name;
        $admission->phone = $form_data->phone;
        $admission->email = $form_data->email;
        $admission->course_id = $form_data->course_id;
        $admission->save();
        return redirect()->route('admission.index');
    }

    public function delete($id)
    {
        // Admission();
        // return "deleted $id";

        Admission::find($id)->delete();
        return redirect()->route('admission.index');
    }
}
