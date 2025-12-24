<!DOCTYPE html>
<html>
<head>
    <title>GPA Simulator</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">GPA Simulator / Calculator</h2>

    <form id="gpaForm">
        <table class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Credit Hours</th>
                    <th>Grade (0-100)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                <tr>
                    <td>{{ $course['code'] }}</td>
                    <td>{{ $course['title'] }}</td>
                    <td class="credit">{{ $course['credit'] }}</td>
                    <td>
                        <input type="number" class="form-control grade" min="0" max="100" required>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="button" class="btn btn-primary" onclick="calculateGPA()">Calculate GPA</button>
    </form>

    <div class="mt-4">
        <h4>GPA Result: <span id="gpaResult"></span></h4>
    </div>

    <!-- JavaScript -->
    <script>
        function calculateGPA() {
            const grades = document.querySelectorAll('.grade');
            const credits = document.querySelectorAll('.credit');
            let totalPoints = 0;
            let totalCredits = 0;
            let valid = true;

            grades.forEach((input, index) => {
                const grade = parseFloat(input.value);
                const credit = parseFloat(credits[index].innerText);

                if(isNaN(grade) || grade < 0 || grade > 100) valid = false;

                let point = 0;
                if(grade >= 90) point = 4.0;
                else if(grade >= 80) point = 3.5;
                else if(grade >= 70) point = 3.0;
                else if(grade >= 60) point = 2.5;
                else if(grade >= 50) point = 2.0;
                else point = 0;

                totalPoints += point * credit;
                totalCredits += credit;
            });

            if(!valid) {
                alert('Please enter valid grades (0-100) for all courses.');
                return;
            }

            const gpa = (totalPoints / totalCredits).toFixed(2);
            document.getElementById('gpaResult').innerText = gpa;
        }
    </script>

</body>
</html>
