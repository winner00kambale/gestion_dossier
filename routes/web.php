<?php

use App\Http\Controllers\AttributionController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\ClassementController;
use App\Http\Controllers\ClasseurController;
use App\Http\Controllers\dashboard\DashController;
use App\Http\Controllers\EtagereController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\NiveauEtagereController;
use App\Http\Controllers\ObjetSaisiController;
use App\Http\Controllers\OMPController;
use App\Http\Controllers\PrevenuController;
use App\Http\Controllers\RDController;
use App\Http\Controllers\REController;
use App\Http\Controllers\RIController;
use App\Http\Controllers\RMPController;
use App\Http\Controllers\ROSController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'index'])->name('login.index');
Route::controller(AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('auth.login');
    Route::get('/logout', 'logout')->name('logout');
    Route::get('/getUsers', 'getUsers')->name('user.index');
    Route::post('/createUser', 'store')->name('user.create');
    Route::put('/user/{user}', 'update')->name('user.update');
    Route::delete('/user/{id}', 'destroy')->name('user.destroy');
});

Route::controller(DashController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashBoard.index');
    Route::get('/rapport-index','getRapport')->name('rapport.index');
});

Route::controller(PrevenuController::class)->group(function () {
    Route::get('/getPrevenu', 'index')->name('prevenu.index');
    Route::get('/new', 'caalAdd')->name('new.prevenu');
    Route::post('/createPrevenu', 'store')->name('create.Prevenu');
    Route::get('/prevenu/{prevenu}/edit', 'edit')->name('prevenu.edit');
    Route::put('/prevenu/{prevenu}', 'update')->name('prevenu.update');
    Route::delete('/prevenu/{id}', 'destroy')->name('prevenu.destroy');
    // rapport
    Route::get('/rapport/prevenus','rapport')->name('prevenu.rapport');
    Route::get('/rapport/prevenu/{id}', 'rapportIndividuel')->name('Oneprevenu.rapport');
});

Route::controller(OMPController::class)->group(function () {
    Route::get('/getOmp', 'index')->name('omp.index');
    Route::get('/newOmp', 'callAdd')->name('new.omp');
    Route::post('/createOmp', 'store')->name('create.Omp');
    Route::get('/omps/{omp}/edit', 'edit')->name('omp.edit');
    Route::put('/omps/{omp}', 'update')->name('omp.update');
    Route::delete('/omp/{id}', 'destroy')->name('omp.destroy');
    Route::get('/omp-rapport','rapport')->name('omp.rapport');
});

Route::controller(GradeController::class)->group(function () {
    Route::post('/createGrade', 'store')->name('new.grade');
});

Route::controller(EtagereController::class)->group(function () {
    Route::post('/createEtagere', 'store')->name('etagere.create');
});

Route::controller(NiveauEtagereController::class)->group(function () {
    Route::get('/niveauEtagere', 'index')->name('niveau.index');
    Route::post('/createNiveau', 'store')->name('niveau.create');
    Route::get('/newNiveau', 'CreateForm')->name('niveau.form');
});

Route::controller(ClassementController::class)->group(function () {
    Route::get('/getClassement', 'index')->name('classement.index');

    Route::get('/classement-create', 'create')->name('classement.create');
    Route::post('/classement-store', 'store')->name('classement.store');
    Route::get('/classement/{id}/edit', 'edit')->name('classement.edit');
    Route::put('/classement/{id}', 'update')->name('classement.update');
    Route::delete('/classement/{classement}', 'destroy')->name('classement.destroy');
});

Route::controller(AttributionController::class)->group(function () {
    Route::get('/attributions', 'index')->name('attribution.index');
    Route::delete('/attribution/{id}', 'destroy')->name('attribution.destroy');
    Route::get('/getCreateForm', 'getCreateForm')->name('attribution.createForm');
    Route::post('/createAttribution', 'store')->name('attribution.create');
    Route::get('/attribution/{id}/edit', 'edit')->name('attribution.edit');
    Route::put('/attribution/{id}', 'update')->name('attribution.update');
    Route::get('/attribution-rapport','rapport')->name('attribution.rapport');
});

Route::controller(RDController::class)->group(function () {
    Route::get('/rds-index', 'index')->name('rds.index');
    Route::get('/rds-create', 'create')->name('rds.create');
    Route::post('/rds-store', 'store')->name('rds.store');
    Route::get('/rds/{rds}/edit', 'edit')->name('rds.edit');
    Route::put('/rds/{rds}', 'update')->name('rds.update');
    Route::delete('/rds/{rds}', 'destroy')->name('rds.destroy');
    Route::get('/rds-rapport','rapport')->name('rds.rapport');
});

Route::controller(RIController::class)->group(function () {
    Route::get('/ris-index', 'index')->name('ris.index');
    Route::get('/ris-create', 'create')->name('ris.create');
    Route::post('/ris-store', 'store')->name('ris.store');
    Route::get('/ris/{ris}/edit', 'edit')->name('ris.edit');
    Route::put('/ris/{ris}', 'update')->name('ris.update');
    Route::delete('/ris/{ris}', 'destroy')->name('ris.destroy');
    Route::get('/ris-rapport','rapport')->name('ris.rapport');
});

Route::controller(RMPController::class)->group(function () {
    Route::get('/rmps-index', 'index')->name('rmps.index');
    Route::get('/rmps-create', 'create')->name('rmps.create');
    Route::post('/rmps-store', 'store')->name('rmps.store');
    Route::get('/rmps/{rmps}/edit', 'edit')->name('rmps.edit');
    Route::put('/rmps/{rmps}', 'update')->name('rmps.update');
    Route::delete('/rmps/{rmps}', 'destroy')->name('rmps.destroy');
    Route::get('/rmps-rapport','rapport')->name('rmps.rapport');
});

Route::controller(REController::class)->group(function () {
    Route::get('/res-index', 'index')->name('res.index');
    Route::get('/res-create', 'create')->name('res.create');
    Route::post('/res-store', 'store')->name('res.store');
    Route::get('/res/{res}/edit', 'edit')->name('res.edit');
    Route::put('/res/{res}', 'update')->name('res.update');
    Route::delete('/res/{res}', 'destroy')->name('res.destroy');
    Route::get('/res-rapport','rapport')->name('res.rapport');
});

Route::controller(ROSController::class)->group(function () {
    Route::get('/ross-index', 'index')->name('ross.index');
    Route::get('/ross-create', 'create')->name('ross.create');
    Route::post('/ross-store', 'store')->name('ross.store');
    Route::get('/ross/{ross}/edit', 'edit')->name('ross.edit');
    Route::put('/ross/{ross}', 'update')->name('ross.update');
    Route::delete('/ross/{ross}', 'destroy')->name('ross.destroy');
});

Route::controller(ObjetSaisiController::class)->group(function () {
    Route::post('/createObjet', 'store')->name('objet.store');
});

Route::controller(ClasseurController::class)->group(function () {
    Route::get('/classeur-create', 'create')->name('classeur.create');
    Route::post('/classeur-store', 'store')->name('classeur.store');
    Route::get('/classeur/{id}/edit', 'edit')->name('classeur.edit');
    Route::put('/classeur/{id}', 'update')->name('classeur.update');
    Route::delete('/classeur/{classeur}', 'destroy')->name('classeur.destroy');
});
