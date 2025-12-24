<!DOCTYPE html>
<html>
<head>
    <title>Student Transcript</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4>Student Transcript</h4>
        </div>

        <div class="card-body">
            <p><strong>Name:</strong> {{ $student['name'] }}</p>
            <p><strong>Student ID:</strong> {{ $student['id'] }}</p>

            <table class="table table-bordered table-striped mt-4">
                <thead class="table-secondary">
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Grade</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td>{{ $course['code'] }}</td>
                            <td>{{ $course['name'] }}</td>
                            <td>{{ $course['grade'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
