<?php

namespace App\Http\Controllers;

use App\Models\Studentcrud;
use Illuminate\Http\Request;

class createcontroller extends Controller
{
    public function deletedataofstudent(Studentcrud $studentcrud)
    {
        if(auth()->user()->id === $studentcrud['user_id']){
             $studentcrud->delete();
        }

        return redirect('/');
    }
    
    public function actuallyupdatestudent(Studentcrud $studentcrud,Request $request)
    {
        if(auth()->user()->id !== $studentcrud['user_id']){
            return redirect('/');
        }

        $incomingFields = $request->validate([
            'StudentName' => 'required',
            'StudentRollNo' => 'required',
            'StudentContact' => 'required',
            'StudentAddress' => 'required'
        ]);

        $incomingFields['StudentName']= strip_tags( $incomingFields['StudentName']);
        $incomingFields['StudentRollNo']= strip_tags( $incomingFields['StudentRollNo']);
        $incomingFields['StudentContact']= strip_tags( $incomingFields['StudentContact']);
        $incomingFields['StudentAddress']= strip_tags( $incomingFields['StudentAddress']);

        $studentcrud->update($incomingFields);
        return redirect('/');
    }
    
    public function showupdatestudent(Studentcrud $studentcrud)
    {
        if(auth()->user()->id !== $studentcrud['user_id']){
            return redirect('/');
        }
        
        return view('update-student',['studentcrud'=>$studentcrud]);
    }
    
    public function createstudent(Request $request)
    {
        $incomingFields = $request->validate([
            'StudentName' => 'required',
            'StudentRollNo' => 'required',
            'StudentContact' => 'required',
            'StudentAddress' => 'required'
        ]);

        $incomingFields['StudentName']= strip_tags( $incomingFields['StudentName']);
        $incomingFields['StudentRollNo']= strip_tags( $incomingFields['StudentRollNo']);
        $incomingFields['StudentContact']= strip_tags( $incomingFields['StudentContact']);
        $incomingFields['StudentAddress']= strip_tags( $incomingFields['StudentAddress']);
        $incomingFields['user_id']= auth()->id();
        Studentcrud::create($incomingFields);
        // Logic to create a student record can be added here

        return redirect('/');

    }
}
