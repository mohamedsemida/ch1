<?php
use Illuminate\Http\Request;

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/minitest', function () {

    $bill = [
        [
            'item' => 'Milk',
            'price' => 15,
            'quantity' => 2
        ],
        [
            'item' => 'Bread',
            'price' => 5,
            'quantity' => 3
        ],
        [
            'item' => 'Eggs',
            'price' => 1.5,
            'quantity' => 12
        ]
    ];

    return view('minitest', compact('bill'));
});

Route::get('/transcript', function () {

    $student = [
        'name' => 'Mohamed Semida',
        'id'   => '240103434'
    ];

    $courses = [
        ['code' => 'CET101', 'name' => 'Introduction to IT', 'grade' => 'A'],
        ['code' => 'CET112', 'name' => 'Object Oriented Programming', 'grade' => 'B+'],
        ['code' => 'CET233', 'name' => 'Digital Forensics', 'grade' => 'A-'],
        ['code' => 'CET261', 'name' => 'Advanced Computer Networks', 'grade' => 'B']
    ];

    return view('transcript', compact('student', 'courses'));
});

Route::get('/products', function () {
    $products = [
        ['name'=>'Laptop','image'=>'https://via.placeholder.com/150','price'=>12000,'description'=>'High performance laptop'],
        ['name'=>'Smartphone','image'=>'https://via.placeholder.com/150','price'=>5000,'description'=>'Latest model'],
        ['name'=>'Headphones','image'=>'https://via.placeholder.com/150','price'=>800,'description'=>'Noise-cancelling'],
        ['name'=>'Keyboard','image'=>'https://via.placeholder.com/150','price'=>400,'description'=>'Mechanical keyboard']
    ];
    return view('products', compact('products'));
});

Route::post('/add-to-cart', function(Request $request){
    $productName = $request->input('product_name');
    $cart = session()->get('cart', []);
    $cart[] = $productName;
    session(['cart' => $cart]);
    return redirect()->back()->with('success', $productName.' added to cart!');
});
Route::post('/add-to-cart', function(Request $request){
    $productName = $request->input('product_name'); // دلوقتي هتشتغل تمام
    $cart = session()->get('cart', []);
    $cart[] = $productName;
    session(['cart' => $cart]);
    return redirect()->back()->with('success', $productName.' added to cart!');
});
Route::get('/calculator', function () {
    return view('calculator');
});
Route::get('/gpa-calculator', function () {
    $courses = [
        ['code' => 'CET101', 'title' => 'Introduction to IT', 'credit' => 3],
        ['code' => 'CET112', 'title' => 'Object Oriented Programming', 'credit' => 4],
        ['code' => 'CET233', 'title' => 'Digital Forensics', 'credit' => 3],
        ['code' => 'CET261', 'title' => 'Advanced Computer Networks', 'credit' => 3]
    ];

    return view('gpa-calculator', compact('courses'));
});
use App\Http\Controllers\UserController;

Route::resource('users', UserController::class);
use App\Http\Controllers\GradeController;

Route::resource('grades', GradeController::class);

Route::resource('questions', QuestionController::class);

// Exam routes
Route::get('exam/start', [ExamController::class, 'start'])->name('exam.start');
Route::post('exam/submit', [ExamController::class, 'submit'])->name('exam.submit');

Route::get('/exam/start', [ExamController::class, 'start'])->name('exam.start');
Route::post('/exam/submit', [ExamController::class, 'submit'])->name('exam.submit');
