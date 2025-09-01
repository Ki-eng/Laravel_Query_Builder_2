<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\JoinClause;



class StudentController extends Controller
{

    public function chunkData(){

        $students = DB::table('students')
        ->orderBy('id')
        ->chunk(3, function($students){
            echo "<div style= 'border:1px solid red; margin-bottom:15px;'>";
            foreach($students as $student){
                echo $student->name. '<br>';
            }
           echo "</div>";
        });
    }


    public function whenData(){

        $students = DB::table('students')
        ->when(false, function($query){
            $query->where('age', '<', 23);
        },function($query){
            $query->where('age', '=', 23);
        })
        ->get();

        return $students;
    }
    public function unionData(){

        $lecturers = DB::table('lecturers')
        ->select('name', 'email', 'city_name')
        ->join('cities', 'lecturers.city', '=', 'cities.id')
        ->where('city_name', '=', 'karachi');

        $students =DB::table('students')
        ->select('name','email', 'city_name')
        ->join('cities', 'students.city', '=', 'cities.id')
        ->where('city_name', '=', 'lahore')
        ->union($lecturers)
        ->get();

        return $students;
    }




    public function showStudents(){

                $students = DB::table('students')
        ->leftJoin('cities',function(JoinClause $join){
            $join->on('students.city', '=', 'cities.id');
            
        })
        ->where('students.name', 'like', 's%')
        ->select('students.*','cities.city_name')
        ->get();

        return $students;
        
        }

        
}
