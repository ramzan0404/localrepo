<h2>Add New Agent</h2>
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <label>Name:</label>
    <input type="text" name="name"><br><br>

    <label>Roll No:</label>
    <input type="text" name="roll_no"><br><br>

    <label>Phone:</label>
    <input type="text" name="phone"><br><br>

    <label>Address:</label>
    <input type="text" name="address"><br><br>

    <label>Batch:</label>
    <input type="text" name="batch"><br><br>

    <button type="submit">Save</button>
</form>
