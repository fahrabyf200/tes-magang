<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\Applicant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InternshipController extends Controller
{
    public function index(){
        $jobs = JobVacancy::with('department')->get();
        return view('guest.vacancies', compact('jobs'));
    }

    public function apply(Request $request, $id){
        Applicant::create([
            'job_vacancy_id' => $id,
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success','Berhasil mendaftar!');
    }

    public function admin(){
        $data = Applicant::with('job.department')->get();
        return view('admin.dashboard', compact('data'));
    }

    public function approve($id){
        Applicant::where('id',$id)->update(['status'=>'A']);
        return back();
    }

    public function reject($id){
        Applicant::where('id',$id)->update(['status'=>'R']);
        return back();
    }
}
