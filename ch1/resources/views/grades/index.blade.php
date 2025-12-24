@foreach($grades as $term => $termGrades)
<h3>{{ $term }}</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Course Code</th>
            <th>Course Title</th>
            <th>Credit Hours</th>
            <th>Grade</th>
        </tr>
    </thead>
    <tbody>
        @php
            $totalCH = 0;
            $totalPoints = 0;
        @endphp
        @foreach($termGrades as $grade)
            <tr>
                <td>{{ $grade->course_code }}</td>
                <td>{{ $grade->course_title }}</td>
                <td>{{ $grade->credit_hours }}</td>
                <td>{{ $grade->grade }}</td>
            </tr>
            @php
                $totalCH += $grade->credit_hours;
                $totalPoints += $grade->grade * $grade->credit_hours;
            @endphp
        @endforeach
        <tr>
            <td colspan="2"><b>Total</b></td>
            <td><b>{{ $totalCH }}</b></td>
            <td><b>GPA: {{ $totalPoints / $totalCH }}</b></td>
        </tr>
    </tbody>
</table>
@endforeach

@php
$cumulativeCH = $grades->sum(function($termGrades) {
    return $termGrades->sum('credit_hours');
});
$cumulativePoints = $grades->sum(function($termGrades) {
    return $termGrades->sum(function($g){ return $g->grade * $g->credit_hours; });
});
@endphp

<h4>Cumulative CGPA: {{ $cumulativeCH > 0 ? $cumulativePoints / $cumulativeCH : 0 }}</h4>
<h4>Total Credit Hours (CCH): {{ $cumulativeCH }}</h4>
