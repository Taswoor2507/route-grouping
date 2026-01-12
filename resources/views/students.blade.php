<div>
    <h1>Students List</h1>
    <ul>
        {{-- @forelse($data as $student)
            <li>Name {{ $student->name }}</li>
        @empty
            <li>No students found.</li>
        @endforelse --}}

        {{-- <li>
          Name {{ $data[0]->name}}
       </li> --}}




        @forelse($data as $student)
            <li> Name : {{ $student->name }} </li>
            <li> Email :  {{ $student->email }} </li>
            <li> Batch : {{ $student->batch }} </li>
            <hr>
        @empty
            <li>No record found </li>
        @endforelse



    </ul>
    <!-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh -->
</div>
