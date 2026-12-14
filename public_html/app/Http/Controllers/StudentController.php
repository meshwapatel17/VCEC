<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Quotation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class StudentController extends Controller
{
    
  
    public function student_login(Request $request) {
      
    
        $email = $request->email;  
   $password = $request->password;

  
   $login = DB::table('app_program_enquiries')
   ->where('login_email', '=', $email)
   ->where('login_password', '=', $password)
   ->where('login_status','=','1')
    ->first();

   if (is_null($login)) {
     
     
    return response()->json(['success'=>'0']);
    
    
  }else{
  
    
    $data =  DB::table('app_program_enquiries')
    ->where('login_email', '=', $email)
    ->where('login_password', '=', $password)
    ->where('login_status','=','1')
    ->get();
    


    session()->put('student_login',$data);

    return response()->json([
      'data' => $data,
      'success' => '1'
    ]);




  }
        
      
         
   }
   
   public function two_fa_login(Request $request){
    
    $email= $request->email;
    $password= $request->password;
    
    
    
     $data =  DB::table('app_program_admin_teacher')
    ->where('email', '=', $email)
    ->where('password','=',$password)
    ->get();

    session()->put('teacher_login',$data);

    return response()->json([
      'data' => $data,
      'success' => '1'
    ]);
}
    
  public function student_logout(Request $request){
  
   
    // Alternatively, if you only want to clear specific session data, you can use:
    $request->session()->forget('student_login');
    

    // Redirect to the student login page
    return redirect('student/login');
}


public function teacher_access_module($id){
    

    
    $details = DB::table('app_program_admin_teacher')->where('id',$id)->first();
    
    return view('Admin.teacher.teacher-access-module',compact('details'));
}


public function attempt_quiz($id)
{
    $student_id = '';

    // Get logged-in student ID
    if (session()->has('student_login')) {
        foreach (session()->get('student_login') as $student_login) {
            $student_id = $student_login->id;
        }
    }

    // Check if the exam is assigned to this student
    $assign_check = DB::table('app_program_assigned_exam')
        ->where('student_id', $student_id)
        ->where('exam_id', $id)
        ->first();

    if ($assign_check) {
        $attempt = DB::table('app_program_quiz_attempt_count')
            ->where('student_id', $student_id)
            ->where('examination_id', $id)
            ->count();

        $exam_details = DB::table('app_program_online_exam')->where('id', $id)->first();

        if ($attempt < $exam_details->attempt_no) {
            // Allow new attempt
            DB::table('app_program_quiz_attempt_count')->insert([
                'student_id' => $student_id,
                'examination_id' => $id,
            ]);

            return view('Admin.student.quiz-details', compact('exam_details'));
        } else {
            // Attempt limit reached
            return view('Admin.student.all-quiz')->with('message', 'You have already reached the maximum number of attempts for this exam.');
        }
    } else {
        // Not assigned
        return view('Admin.student.all-quiz')->with('message', 'You are not assigned to this exam.');
    }
}

public function attempt_question_api(Request $request){
    
    $examination_id= $request ->examination_id;

    $question = DB::table('app_program_quiz_question')->where('examination_id',$examination_id)->get();
    
    return response()->json([
      'data' => $question,
      'success' => '1'
    ]);
}
public function submit_answer_api(Request $request){
    

$data= array();

$data['affiliate_id']= $request->affiliate_id;
$data['student_id']= $request->student_id;
$data['examination_id']= $request->examination_id;
$data['question_id']= $request->question_id;
$data['selected_answer']= $request->selected_answer;

$existing_data = DB::table('app_program_quiz_response')
               ->where('student_id',$request->student_id)
               ->where('examination_id',$request->examination_id)
               ->where('question_id',$request->question_id)
               ->first();
               
if(empty($existing_data)){
    
    $question = DB::table('app_program_quiz_response')->insert($data);

    return response()->json([
      'data' => '1',
      'success' => '1'
    ]);
    
}else{
    
        $question = DB::table('app_program_quiz_response')->where('id',$existing_data->id)->update($data);

    
    return response()->json([
      'data' => '1',
      'success' => '1'
    ]);
    
    
}
}

public function detailsofexambyadmin($id){
    

    $student_details = DB::table('app_program_enquiries')->where('id',$id)->first();
    // Base query
  $exam =  DB::table('app_program_quiz_response')
    ->join('app_program_enquiries', 'app_program_quiz_response.student_id', '=', 'app_program_enquiries.id')
    ->join('app_program_quiz_question', 'app_program_quiz_response.question_id', '=', 'app_program_quiz_question.id')
    ->join('app_program_online_exam', 'app_program_quiz_response.examination_id', '=', 'app_program_online_exam.id')
    ->select(
        'app_program_quiz_response.*',
        'app_program_online_exam.from_date', 
        'app_program_online_exam.timing', 
        'app_program_online_exam.result_publish_date', 
        'app_program_online_exam.duration_hours', 
        'app_program_online_exam.duration_minutes', 
        'app_program_online_exam.attempt_no', 
        'app_program_online_exam.passing_percentage', 
        'app_program_quiz_question.question', 
        'app_program_quiz_question.option1', 
        'app_program_quiz_question.option2', 
        'app_program_quiz_question.option3', 
        'app_program_quiz_question.option4', 
        DB::raw("
            CASE 
                WHEN app_program_quiz_question.correct_answer = 'option1' THEN app_program_quiz_question.option1
                WHEN app_program_quiz_question.correct_answer = 'option2' THEN app_program_quiz_question.option2
                WHEN app_program_quiz_question.correct_answer = 'option3' THEN app_program_quiz_question.option3
                WHEN app_program_quiz_question.correct_answer = 'option4' THEN app_program_quiz_question.option4
                ELSE null
            END as correct_answer_text
        "), 
        'app_program_online_exam.exam_title'   
    )
    ->groupby('app_program_quiz_response.examination_id')
    ->where('app_program_quiz_response.student_id', $id)->get();
    
    
    return view('Admin.attempt_exams',compact('exam','student_details'));
    
}

public function detailsofexambystaff($id){
    

    $student_details = DB::table('app_program_enquiries')->where('id',$id)->first();
    // Base query
  $exam =  DB::table('app_program_quiz_response')
    ->join('app_program_enquiries', 'app_program_quiz_response.student_id', '=', 'app_program_enquiries.id')
    ->join('app_program_quiz_question', 'app_program_quiz_response.question_id', '=', 'app_program_quiz_question.id')
    ->join('app_program_online_exam', 'app_program_quiz_response.examination_id', '=', 'app_program_online_exam.id')
    ->select(
        'app_program_quiz_response.*',
        'app_program_online_exam.from_date', 
        'app_program_online_exam.timing', 
        'app_program_online_exam.result_publish_date', 
        'app_program_online_exam.duration_hours', 
        'app_program_online_exam.duration_minutes', 
        'app_program_online_exam.attempt_no', 
        'app_program_online_exam.passing_percentage', 
        'app_program_quiz_question.question', 
        'app_program_quiz_question.option1', 
        'app_program_quiz_question.option2', 
        'app_program_quiz_question.option3', 
        'app_program_quiz_question.option4', 
        DB::raw("
            CASE 
                WHEN app_program_quiz_question.correct_answer = 'option1' THEN app_program_quiz_question.option1
                WHEN app_program_quiz_question.correct_answer = 'option2' THEN app_program_quiz_question.option2
                WHEN app_program_quiz_question.correct_answer = 'option3' THEN app_program_quiz_question.option3
                WHEN app_program_quiz_question.correct_answer = 'option4' THEN app_program_quiz_question.option4
                ELSE null
            END as correct_answer_text
        "), 
        'app_program_online_exam.exam_title'   
    )
    ->groupby('app_program_quiz_response.examination_id')
    ->where('app_program_quiz_response.student_id', $id)->get();
    
    
    return view('Admin.teacher.attempt_exams',compact('exam','student_details'));
    
}


}