<?php

namespace App\Http\Controllers\Api;

use App\DTOs\StudentDTO;
use App\Http\Controllers\Controller;
use App\Repositories\StudentRepository;
use App\Services\EnrollmentService;
use Exception;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct( private EnrollmentService $enrollmentService, private StudentRepository $studentRepo)
    {}

    public function index(){
        $students= $this->studentRepo->findActiveStudent();

        return response()->json([
            'status'=>'success',
            'message'=>'data berhasil diambil',
            'data'=>$students
        ], 200);
    }

    public function store(Request $request){
        try{
            $studentDto= new StudentDTO(
                name: $request->input('name'),
                nim : $request->input('nim')
            );

            $student= $this->enrollmentService->enrollStudent($studentDto);

            return response()->json([
                'status'=>'success',
                'message'=>'data berhasil ditambahkan',
                'data'=>$student
            ], 201);
        }catch(Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage(),
                'data'=>null
            ], 500);
        }
    }

    public function update(Request $request, $id){
        try{
            $studentDto= new StudentDTO(
                name: $request->input('name'),
                nim : $request->input('nim')
            );

            $student = $this->enrollmentService->updateStudentData($id, $studentDto);

            return response()->json([
                'status'=>'success',
                'message'=>'data berhasil diubah',
                'data'=>$student
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage(),
                'data'=>null
            ], 500);
        }
    }

    public function destroy($id){
        try{
            $student = $this->enrollmentService->deleteStudent($id);

            return response()->json([
                'status'=>'success',
                'message'=>'data berhasil dihapus',
                'data'=>$student
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'status'=>'error',
                'message'=>$e->getMessage(),
                'data'=>null
            ], 500);
        }
    }
}
