<?php 

namespace App\Services;

use App\Repositories\StudentRepository;
use App\DTOs\StudentDTO;
use Exception;

class EnrollmentService{

    public function __construct(private StudentRepository $repo)
    {}

    public function enrollStudent(StudentDTO $dto){
        $isClassFull = false;

        if ($isClassFull) {
            throw new Exception("Class is full");
        }
        return $this->repo->createStudent($dto->toArray());
    }

    public function updateStudentData(int $id, StudentDTO $dto){
        return $this->repo->updateStudent($dto->toArray(), $id);
    }

    public function deleteStudent($id){
        $student=$this->repo->findStudentById($id);

        if ($student->status==="active") {
            throw new Exception("Student is active");
        }
        return $this->repo->deleteStudent($id);
    }
}