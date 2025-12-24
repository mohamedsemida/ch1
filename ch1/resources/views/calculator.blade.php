<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Simple Calculator</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="num1" class="form-label">Number 1</label>
                <input type="number" class="form-control" id="num1">
            </div>

            <div class="mb-3">
                <label for="num2" class="form-label">Number 2</label>
                <input type="number" class="form-control" id="num2">
            </div>

            <div class="mb-3">
                <label for="operation" class="form-label">Operation</label>
                <select class="form-select" id="operation">
                    <option value="add">Addition (+)</option>
                    <option value="subtract">Subtraction (-)</option>
                    <option value="multiply">Multiplication (×)</option>
                    <option value="divide">Division (÷)</option>
                </select>
            </div>

            <button class="btn btn-primary" onclick="calculate()">Calculate</button>
        </div>

        <div class="col-md-6">
            <h4>Result:</h4>
            <p id="result" class="fs-4 fw-bold"></p>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function calculate() {
            const num1 = parseFloat(document.getElementById('num1').value);
            const num2 = parseFloat(document.getElementById('num2').value);
            const op = document.getElementById('operation').value;
            let result = '';

            if(isNaN(num1) || isNaN(num2)) {
                result = 'Please enter valid numbers!';
            } else {
                switch(op) {
                    case 'add':
                        result = num1 + num2;
                        break;
                    case 'subtract':
                        result = num1 - num2;
                        break;
                    case 'multiply':
                        result = num1 * num2;
                        break;
                    case 'divide':
                        result = num2 !== 0 ? num1 / num2 : 'Cannot divide by zero';
                        break;
                }
            }

            document.getElementById('result').innerText = result;
        }
    </script>

</body>
</html>
