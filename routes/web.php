<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminExamController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GrammarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\VocabularyController;
use App\Models\User;

// Hiển thị trang chủ cho Guest 
// HomeController lấy chữ Hán ngẫu nhiên từ cơ sở dữ liệu và chuyển user đến bảng điều khiển.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bai-hoc', [LessonController::class, 'index'])->name('lessons.index');
Route::get('/on-tap', [LessonController::class, 'reviewGuest'])->name('review.index');
Route::get('/on-tap/{lesson}', [LessonController::class, 'reviewLessonGuest'])->name('review.lesson');
Route::post('/on-tap/{lesson}/kiem-tra', [LessonController::class, 'checkReview'])->name('review.check');
Route::get('/bai-hoc/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
Route::post('/bai-hoc/{lesson}/kiem-tra', [LessonController::class, 'check'])->name('lessons.check');

// Hiển thị form đăng nhập; 
// Nếu đã đăng nhập thì chuyển thẳng đến dashboard trang chủ.
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('pages/pagelog', ['page' => 'login']);
})->name('login');

// Xác thực thông tin đăng nhập, tạo phiên mới và chuyển user đến bảng điều khiển.
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        if (! $request->user()->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Tài khoản đã bị vô hiệu hóa.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        DB::table('login_histories')->insert([
            'user_id' => $request->user()->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'logged_in_at' => now(),
        ]);
        return redirect()->route('dashboard');
    }

    return back()->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.'])->onlyInput('email');
});

// Hiển thị form register; nếu đã login thì chuyển đến dashboard.
Route::get('/register', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('pages/pagelog', ['page' => 'register']);
});

// Tạo tài khoản mới, đăng nhập tài khoản vừa tạo và chuyển đến dashboard.
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'full_name' => ['required', 'string', 'max:100'],
        'username' => ['required', 'string', 'max:50', 'unique:users,username'],
        'email' => ['required', 'email', 'max:120', 'unique:users,email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $user = User::create([
        'username' => $data['username'],
        'full_name' => $data['full_name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    Auth::login($user);
    $request->session()->regenerate();
    DB::table('login_histories')->insert([
        'user_id' => $user->id,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'logged_in_at' => now(),
    ]);

    return redirect()->route('dashboard');
});

// Hiển thị form yêu cầu đặt lại mật khẩu.
Route::get('/forgot-password', fn () => view('pages/pagelog', ['page' => 'forgot-password']));

// Gửi liên kết đặt lại mật khẩu đến email đã đăng ký.
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => ['required', 'email']]);
    $status = Password::sendResetLink($request->only('email'));

    return $status === Password::RESET_LINK_SENT
        ? back()->with('status', 'Chúng tôi đã gửi liên kết đặt lại mật khẩu vào email của bạn.')
        : back()->withErrors(['email' => 'Không tìm thấy tài khoản với email này.']);
});

// Hiển thị form đặt lại mật khẩu kèm mã xác thực trong đường dẫn.
Route::get('/reset-password/{token}', fn (Request $request) =>
    view('pages/pagelog', ['page' => 'reset-password', 'request' => $request])
)->name('password.reset');

// Kiểm tra mã xác thực và lưu mật khẩu mới đã được mã hóa.
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill(['password' => Hash::make($password)])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect('/login')->with('status', 'Mật khẩu đã được cập nhật.')
        : back()->withErrors(['email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.']);
});

// Đăng xuất, hủy phiên và chuyển đến trang thông báo.
Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Hiển thị bảng điều khiển; 
// Lớp kiểm tra user có đang đang nhập không.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/lessons/create', [AdminController::class, 'lessonWorkspaceCreate'])->name('lessons.workspace.create');
    Route::get('/lessons/{lesson}/workspace', [AdminController::class, 'lessonWorkspace'])->name('lessons.workspace');
    Route::post('/lessons/{lesson}/vocabulary', [AdminController::class, 'lessonVocabularyStore'])->name('lessons.vocabulary.store');
    Route::patch('/lessons/{lesson}/vocabulary/{vocabulary}', [AdminController::class, 'lessonVocabularyUpdate'])->name('lessons.vocabulary.update');
    Route::delete('/lessons/{lesson}/vocabulary/{vocabulary}', [AdminController::class, 'lessonVocabularyDestroy'])->name('lessons.vocabulary.destroy');
    Route::get('/exams', [AdminExamController::class, 'index'])->name('exams.index');
    Route::post('/exams', [AdminExamController::class, 'store'])->name('exams.store');
    Route::get('/exams/{exam}', [AdminExamController::class, 'show'])->name('exams.show');
    Route::patch('/exams/{exam}', [AdminExamController::class, 'update'])->name('exams.update');
    Route::delete('/exams/{exam}', [AdminExamController::class, 'destroy'])->name('exams.destroy');
    Route::post('/exams/{exam}/questions', [AdminExamController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::patch('/exams/{exam}/questions/{question}', [AdminExamController::class, 'updateQuestion'])->name('exams.questions.update');
    Route::delete('/exams/{exam}/questions/{question}', [AdminExamController::class, 'destroyQuestion'])->name('exams.questions.destroy');
    Route::get('/content', [AdminController::class, 'contentIndex'])->name('content');
    Route::post('/content/{resource}', [AdminController::class, 'contentStore'])->name('content.store');
    Route::patch('/content/{resource}/{id}', [AdminController::class, 'contentUpdate'])->name('content.update');
    Route::delete('/content/{resource}/{id}', [AdminController::class, 'contentDestroy'])->name('content.destroy');
    Route::get('/content/{resource}/export', [AdminController::class, 'contentExport'])->name('content.export');
    Route::post('/content/{resource}/import', [AdminController::class, 'contentImport'])->name('content.import');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/users/{user}', [AdminController::class, 'userShow'])->name('users.show');
    Route::put('/users/{user}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('users.destroy');
    Route::get('/login-history', [AdminController::class, 'loginHistory'])->name('login-history');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/tai-khoan/on-tap', [ExamController::class, 'reviewIndex'])->name('review.user');
    Route::get('/tai-khoan/on-tap/{lesson}', [LessonController::class, 'reviewLessonUser'])->name('review.lesson.user');
    Route::get('/luyen-thi', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/luyen-thi/{exam}', [ExamController::class, 'show'])->name('exams.show');
    Route::post('/luyen-thi/{exam}/start', [ExamController::class, 'start'])->name('exams.start');
    Route::get('/luyen-thi/{exam}/attempts/{attempt}', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/luyen-thi/{exam}/attempts/{attempt}', [ExamController::class, 'submit'])->name('exams.submit');
    Route::get('/luyen-thi/{exam}/attempts/{attempt}/result', [ExamController::class, 'result'])->name('exams.result');
    Route::get('/dich-thuat', [TranslationController::class, 'index'])->name('translation.index');
    Route::post('/dich-thuat', [TranslationController::class, 'translate'])
        ->middleware('throttle:5,1')
        ->name('translation.translate');
    Route::delete('/dich-thuat/history/{history}', [TranslationController::class, 'destroyHistory'])
        ->name('translation.history.destroy');
    Route::post('/tu-vung/dich-cau', [VocabularyController::class, 'translateSentence'])
        ->middleware('throttle:10,1')
        ->name('vocabulary.translate');
    Route::get('/ngu-phap', [GrammarController::class, 'index'])->name('grammar.user');
    Route::post('/ngu-phap/{grammarPoint}/progress', [GrammarController::class, 'updateProgress'])
        ->name('grammar.progress.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/tim-kiem', [SearchController::class, 'index'])
    ->middleware('throttle:30,1')
    ->name('search.index');

// Tra cứu từ vựng cho Guest; bộ điều khiển chuyển user đã đăng nhập sang trang riêng.
Route::get('/tra-cuu', [VocabularyController::class, 'index'])
    ->name('vocabulary.guest');

Route::get('/tu-vung/goi-y', [VocabularyController::class, 'suggestions'])
    ->name('vocabulary.suggestions');

// Tìm từ vựng trong cơ sở dữ liệu bằng yêu cầu bất đồng bộ; chỉ user đã đăng nhập mới được sử dụng.
Route::get('/tu-vung/tim-kiem', [VocabularyController::class, 'searchUser'])
    ->middleware(['auth', 'active'])
    ->name('vocabulary.user.search');

// Hiển thị trang từ vựng dành riêng cho user đã login.
Route::get('/tu-vung', [VocabularyController::class, 'userIndex'])
    ->middleware(['auth', 'active'])
    ->name('vocabulary.user');