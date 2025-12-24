<h2>Start Exam</h2>

<form action="{{ route('exam.submit') }}" method="POST">
    @csrf
    @foreach($questions as $question)
        <div style="margin-bottom: 20px;">
            <p><strong>{{ $loop->iteration }}. {{ $question->question_text }}</strong></p>
            <label><input type="radio" name="answers[{{ $question->id }}]" value="a"> {{ $question->option_a }}</label><br>
            <label><input type="radio" name="answers[{{ $question->id }}]" value="b"> {{ $question->option_b }}</label><br>
            <label><input type="radio" name="answers[{{ $question->id }}]" value="c"> {{ $question->option_c }}</label><br>
            <label><input type="radio" name="answers[{{ $question->id }}]" value="d"> {{ $question->option_d }}</label><br>
        </div>
    @endforeach
    <button type="submit">Submit Exam</button>
</form>
