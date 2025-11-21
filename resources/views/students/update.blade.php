<h2>Edit Student</h2>
<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <label>Name:</label>
    <input type="text" name="name" value="{{ $student->name }}"><br><br>

    <label>Roll No:</label>
    <input type="text" name="roll_no" value="{{ $student->roll_no }}"><br><br>

    <label>Phone Number:</label>
    <input type="text" name="phone" value="{{ $student->phone }}"><br><br>

    <label>Address:</label>
    <textarea name="address">{{ $student->address }}</textarea><br><br>

    <label>Batch:</label>
    <input type="number" name="batch" value="{{ $student->batch }}"><br><br>

    <button type="submit">Update</button>
</form>