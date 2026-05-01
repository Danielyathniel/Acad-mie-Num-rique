<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\CertificatController;
use App\Http\Controllers\TableauBordController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ApprenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Toutes les routes de l'application - Version sans Livewire
|
*/

// ==================== ROUTES PUBLIQUES (NON AUTHENTIFIÉES) ====================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cours', [CoursController::class, 'index'])->name('cours');
Route::get('/certificats', [CertificatController::class, 'index'])->name('certificats');
Route::get('/certificates/verify/{uuid}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');

// ==================== ROUTES D'AUTHENTIFICATION ====================

// Routes accessibles uniquement aux invités (non connectés)
Route::middleware('guest')->group(function () {
    
    // Connexion
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // Inscription
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
    
    // Mot de passe oublié
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Déconnexion (accessible uniquement aux connectés)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== ROUTES REDIRECTION ====================

// Redirection dashboard principal après connexion
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'professeur') {
        return redirect()->route('professeur.dashboard');
    } else {
        return redirect()->route('apprenant.dashboard');
    }
})->name('dashboard')->middleware('auth');

// ==================== ROUTES AUTHENTIFIÉES (TOUS RÔLES) ====================

Route::middleware(['auth'])->group(function () {
    
    // Tableau de bord générique
    Route::get('/tableau-bord', [TableauBordController::class, 'index'])->name('tableau-bord');
    
    // Cours et inscriptions
    Route::get('/mes-cours', [EnrollmentController::class, 'myCourses'])->name('my-courses');
    Route::post('/enroll/{course}', [EnrollmentController::class, 'enroll'])->name('enroll');
    Route::get('/courses/{slug}', [CoursController::class, 'show'])->name('courses.show');
    Route::get('/courses/{slug}/exam', [ExamController::class, 'courseExam'])->name('courses.exam');
    
    // Examens
    Route::get('/exams/{exam}', [ExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/{exam}/submit', [ExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exams/result/{submission}', [ExamController::class, 'result'])->name('exams.result');
    
    // Certificats
    Route::get('/certificates/{course}', [CertificateController::class, 'generate'])->name('certificates.generate');
    
    // Progression
    Route::post('/lessons/{lesson}/complete', [ProgressController::class, 'markComplete'])->name('lessons.complete');
    
    // Paiements
    Route::get('/checkout/{course}', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/checkout/{course}', [PaymentController::class, 'process'])->name('payments.process');
    
    // Bulletin
    Route::get('/bulletin', [BulletinController::class, 'generate'])->name('bulletin');
    Route::get('/bulletin/{userId}', [BulletinController::class, 'generate'])->name('bulletin.user');
});

// ==================== ROUTES ADMIN UNIQUEMENT ====================

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des utilisateurs
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'userDetail'])->name('users.show');
    Route::post('/users/{user}/validate', [AdminController::class, 'validateUser'])->name('users.validate');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Gestion des cours
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.delete');
    
    // Gestion des examens
    Route::get('/exams', [AdminController::class, 'exams'])->name('exams');
    Route::get('/exams/create', [AdminController::class, 'createExam'])->name('exams.create');
    Route::post('/exams', [AdminController::class, 'storeExam'])->name('exams.store');
    Route::get('/exams/{exam}/edit', [AdminController::class, 'editExam'])->name('exams.edit');
    Route::put('/exams/{exam}', [AdminController::class, 'updateExam'])->name('exams.update');
    Route::delete('/exams/{exam}', [AdminController::class, 'deleteExam'])->name('exams.delete');
    
    // Gestion des catégories
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    
    // Statistiques
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/statistics/revenue', [AdminController::class, 'revenueStats'])->name('statistics.revenue');
    Route::get('/statistics/users', [AdminController::class, 'userStats'])->name('statistics.users');
    
    // Paramètres
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

// ==================== ROUTES PROFESSEUR UNIQUEMENT ====================

Route::middleware(['auth', 'role:professeur'])->prefix('professeur')->name('professeur.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [ProfesseurController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des cours
    Route::get('/mes-cours', [ProfesseurController::class, 'myCourses'])->name('my-courses');
    Route::get('/cours/create', [ProfesseurController::class, 'createCourse'])->name('course.create');
    Route::post('/cours', [ProfesseurController::class, 'storeCourse'])->name('course.store');
    Route::get('/cours/{course}/edit', [ProfesseurController::class, 'editCourse'])->name('course.edit');
    Route::put('/cours/{course}', [ProfesseurController::class, 'updateCourse'])->name('course.update');
    Route::delete('/cours/{course}', [ProfesseurController::class, 'deleteCourse'])->name('course.delete');
    
    // Gestion des leçons
    Route::get('/cours/{course}/lessons', [ProfesseurController::class, 'lessons'])->name('lessons');
    Route::post('/cours/{course}/lessons', [ProfesseurController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [ProfesseurController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [ProfesseurController::class, 'deleteLesson'])->name('lessons.delete');
    
    // Gestion des étudiants
    Route::get('/etudiants', [ProfesseurController::class, 'students'])->name('students');
    Route::get('/etudiants/{user}/progress', [ProfesseurController::class, 'studentProgress'])->name('student.progress');
    Route::get('/etudiants/{user}/results', [ProfesseurController::class, 'studentResults'])->name('student.results');
    
    // Gestion des examens
    Route::get('/examens', [ProfesseurController::class, 'exams'])->name('exams');
    Route::get('/examens/create', [ProfesseurController::class, 'createExam'])->name('exams.create');
    Route::post('/examens', [ProfesseurController::class, 'storeExam'])->name('exams.store');
    Route::get('/examens/{exam}/edit', [ProfesseurController::class, 'editExam'])->name('exams.edit');
    Route::put('/examens/{exam}', [ProfesseurController::class, 'updateExam'])->name('exams.update');
    Route::delete('/examens/{exam}', [ProfesseurController::class, 'deleteExam'])->name('exams.delete');
    Route::get('/examens/{exam}/results', [ProfesseurController::class, 'examResults'])->name('exams.results');
    Route::post('/examens/{submission}/grade', [ProfesseurController::class, 'gradeSubmission'])->name('exams.grade');
    
    // Questions d'examen
    Route::get('/examens/{exam}/questions', [ProfesseurController::class, 'questions'])->name('exams.questions');
    Route::post('/examens/{exam}/questions', [ProfesseurController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::put('/questions/{question}', [ProfesseurController::class, 'updateQuestion'])->name('exams.questions.update');
    Route::delete('/questions/{question}', [ProfesseurController::class, 'deleteQuestion'])->name('exams.questions.delete');
    
    // Notes et évaluations
    Route::get('/notes', [ProfesseurController::class, 'grades'])->name('grades');
    Route::post('/notes/{submission}', [ProfesseurController::class, 'updateGrade'])->name('grades.update');
});

// ==================== ROUTES APPRENANT UNIQUEMENT ====================

Route::middleware(['auth', 'role:apprenant'])->prefix('apprenant')->name('apprenant.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [ApprenantController::class, 'dashboard'])->name('dashboard');
    
    // Mes cours
    Route::get('/mes-cours', [ApprenantController::class, 'myCourses'])->name('my-courses');
    Route::get('/cours/{course}', [ApprenantController::class, 'courseDetail'])->name('course.detail');
    Route::post('/cours/{course}/rate', [ApprenantController::class, 'rateCourse'])->name('course.rate');
    
    // Progression
    Route::get('/progression', [ApprenantController::class, 'progress'])->name('progress');
    Route::get('/progression/{course}', [ApprenantController::class, 'courseProgress'])->name('course.progress');
    
    // Certificats obtenus
    Route::get('/mes-certificats', [ApprenantController::class, 'myCertificates'])->name('certificates');
    Route::get('/certificats/{certificate}/download', [ApprenantController::class, 'downloadCertificate'])->name('certificate.download');
    
    // Examens passés
    Route::get('/mes-examens', [ApprenantController::class, 'myExams'])->name('exams');
    Route::get('/examens/{submission}/result', [ApprenantController::class, 'examResult'])->name('exam.result');
    
    // Paiements
    Route::get('/mes-paiements', [ApprenantController::class, 'myPayments'])->name('payments');
    Route::get('/factures/{payment}', [ApprenantController::class, 'invoice'])->name('invoice');
    
    // Profil
    Route::get('/profil', [ApprenantController::class, 'profile'])->name('profile');
    Route::put('/profil', [ApprenantController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/avatar', [ApprenantController::class, 'updateAvatar'])->name('profile.avatar');
});

// ==================== ROUTES DE TEST ====================

Route::get('/test-admin', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return response()->json([
        'user' => auth()->user()->name,
        'email' => auth()->user()->email,
        'role' => auth()->user()->role,
        'status' => auth()->user()->status,
    ]);
})->name('test.auth');



// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/validate', [AdminController::class, 'validateUser'])->name('users.validate');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.delete');
    Route::get('/certificates', [AdminController::class, 'certificates'])->name('certificates');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    // ===== AJOUTE CETTE ROUTE =====
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
});

// Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/validate', [AdminController::class, 'validateUser'])->name('users.validate');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::post('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
    
    // ===== NOUVELLES ROUTES =====
    Route::get('/validations', [AdminController::class, 'validations'])->name('validations');
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/certificates', [AdminController::class, 'certificates'])->name('certificates');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

// Routes Apprenant
Route::middleware(['auth', 'role:apprenant'])->prefix('apprenant')->name('apprenant.')->group(function () {
    Route::get('/dashboard', [ApprenantController::class, 'dashboard'])->name('dashboard');
    Route::get('/mes-cours', [ApprenantController::class, 'cours'])->name('cours');
    Route::get('/cours/{course}', [ApprenantController::class, 'coursDetail'])->name('cours.detail');
    Route::get('/cours/{course}/video/{video}', [ApprenantController::class, 'lecteur'])->name('lecteur');
    Route::post('/video/{video}/watched', [ApprenantController::class, 'markWatched'])->name('video.watched');
    Route::get('/mes-certificats', [ApprenantController::class, 'certificats'])->name('certificats');
    Route::get('/ma-progression', [ApprenantController::class, 'progression'])->name('progression');
    Route::get('/mes-examens', [ApprenantController::class, 'examens'])->name('examens');
    Route::get('/communaute', [ApprenantController::class, 'communaute'])->name('communaute');
    Route::get('/mentorat', [ApprenantController::class, 'mentorat'])->name('mentorat');
    Route::get('/mon-profil', [ApprenantController::class, 'profil'])->name('profil');
    Route::put('/mon-profil', [ApprenantController::class, 'updateProfil'])->name('profil.update');
});

// Routes Apprenant
Route::middleware(['auth', 'role:apprenant'])->prefix('apprenant')->name('apprenant.')->group(function () {
    Route::get('/dashboard', [ApprenantController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [ApprenantController::class, 'profil'])->name('profil');
    Route::put('/profil', [ApprenantController::class, 'updateProfil'])->name('profil.update');
    
    // Cours et matières
    Route::get('/cours', [ApprenantController::class, 'cours'])->name('cours');
    Route::get('/matiere/{matiere}', [ApprenantController::class, 'matiere'])->name('matiere');
    
    // Examens
    Route::get('/examen/{matiere}', [ApprenantController::class, 'examen'])->name('examen');
    Route::post('/examen/{matiere}/soumettre', [ApprenantController::class, 'soumettreExamen'])->name('examen.soumettre');
    
    // Notifications et statistiques
    Route::get('/notifications', [ApprenantController::class, 'notifications'])->name('notifications');
    Route::get('/statistiques', [ApprenantController::class, 'statistiques'])->name('statistiques');
    Route::get('/certificats', [ApprenantController::class, 'certificats'])->name('certificats');
});

Route::get('/mes-examens', function () {
    return redirect('https://academie-composition.onrender.com/accueil/');
})->name('examens');