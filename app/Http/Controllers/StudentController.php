<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
class StudentController extends Controller
{
    //
     public function getAll(){
        $students = Student::all();
         return view("students" , ["data" => $students]);
     }
}
