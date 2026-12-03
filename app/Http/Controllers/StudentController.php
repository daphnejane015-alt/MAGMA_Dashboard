<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
     public function index()
    {
        $students = User::all();
       
         return view('students.index',compact('students'));
    }

    public function create ()
    {
        return view('students.create');
    }


    public function store(Request $request)
    {
        $request ->validate([
            'name'=> 'required',
            'email'=> 'required|email|unique:users,email',
            'password'=> 'nullable|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',

        ]);

        User::create([
            'name'=> $request ->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);

        return redirect()->route('students.index')
                         ->with ('success','Student created successfully.');
    }

    // Show student details
     public function show(User $student)
     {
        return view('students.show', compact('student'));
     }

     // Show student edit form
     public function edit(User $student)
     {
        return view('students.edit', compact('student'));
     }

     // Update student
     public function update(Request $request, User $student)
     {
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'nullable|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:255',
        ]);

        /*$student->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
        ]);*/

        $student->name         = $request->name;
        $student->email        = $request->email;
        $student->phone_number = $request->phone_number;
        $student->address      = $request->address;

        // Update password only if a new one is entered
        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
        }

        $student->save();



          return redirect()->route('students.index')
                         ->with ('success','Student created successfully.');
     }

     //delete student 
     public function destroy(User $student)
     {
        $student->delete();

        return redirect()->route('students.index')
                         ->with ('success','Student created successfully.');
     }
}