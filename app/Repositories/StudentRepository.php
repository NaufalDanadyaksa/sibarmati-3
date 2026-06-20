<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepository{
    public function findActiveStudent(){
        return Student::where('status', 'active')->get();
    }

    public function findStudentById($id){
        return Student::findOrFail($id);
    }

    public function createStudent(array $data){
        return Student::create($data);
    }

    public function updateStudent(array $data, $id){
        return Student::where('id', $id)->update($data);
    }

    public function deleteStudent($id){
        return Student::where('id', $id)->delete();
    }
    
}