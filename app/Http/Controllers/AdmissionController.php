<?php

namespace App\Http\Controllers;

use App\Models\Admission;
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
        return view('admission.create');
    }

    public function edit($id)
    {
        $admission = Admission::find($id);
        return view('admission.edit', compact('admission'));
    }

    public function store(Request $form_data)
    {
        // return $form_data;
        $admission = new Admission();
        $admission->name = $form_data->name;
        $admission->price = $form_data->price;
        $admission->description = $form_data->description;
        $admission->save();
        return redirect()->route('admission.index');
    }

    public function update(Request $form_data, $id)
    {
        // return $form_data;
        $admission = Admission::find($id);
        $admission->name = $form_data->name;
        $admission->price = $form_data->price;
        $admission->description = $form_data->description;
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
