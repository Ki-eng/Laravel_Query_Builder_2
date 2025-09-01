<h1>All Students Data</h1>

@foreach ($students as $student)

<h2>{{$student->id}} | 
{{$student->name}} | 
{{$student->email}} | 
{{$student->age}} | 
{{$student->city_name}}  </h2>
    
@endforeach