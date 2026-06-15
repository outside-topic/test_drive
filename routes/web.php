<?php

use App\Http\Controllers\AccreditationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ApplicationFormApplyController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommonBrochureController;
use App\Http\Controllers\CommonBrochureRequestController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseBrochureController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseModeController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OfficeAddressController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\RegistryFormDataController;
use App\Http\Controllers\RequestInfoApplicationController;
use App\Http\Controllers\SearchMultiApplication;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UniversityController;
use App\Models\Contact;
use App\Models\CourseBrochure;
use Illuminate\Support\Facades\Route;


Route::controller(FrontendController::class)->group(function(){
    Route::get('/', 'homepage');
    Route::get('/about', 'about');
    Route::get('/contact', 'contact');
    Route::get('/mba', 'mba');
    Route::get('/masters', 'master');
    Route::get('/doctorate', 'doctorate');
    Route::get('/eiu-paris', 'eiu');
    Route::get('/courses', 'courses');
    Route::get('/application-form', 'applicationForm');
    Route::get('/privacy-policy', 'privacyPolicy');
    Route::get('/terms-condition', 'termsCondition');
    Route::get('/refund-policy', 'refundPolicy');
    Route::get('/assesment-details', 'assesmentDetails');
    Route::get('/partner-with-us', 'partnerWithUs');
    Route::get('/prospective-student-admission-and-reactivation', 'prospectiveAdReact');
    Route::get('/prospective-student-tuition-and-fees', 'prospectiveTuitionFees');
    Route::get('/existing-student-grades-and-transcript', 'exStudnetGradeTranscript');
    Route::get('/existing-student-services', 'exStudentServices');
    Route::get('/existing-student-sap-standards', 'exStudentSapStandards');
});

Route::controller(CourseController::class)->group(function(){
    Route::get('/course/{course}/{slug}', 'show');
    Route::get('/courses/suggest', 'allCourseSuggest');
    Route::get('/courses/search', 'searchCourses');
});

Route::post('/contact', [ContactController::class, 'store']);

Route::controller(RegistryFormDataController::class)->group(function(){
    Route::post('/registry-form', 'store');
});

Route::controller(ApplicationFormApplyController::class)->group(function(){
    Route::post('/application-form-apply/store', 'store');
});

Route::controller(RequestInfoApplicationController::class)->group(function(){
    Route::post('/request-info-application/{course}', 'store');
});

Route::controller(CommonBrochureRequestController::class)->group(function(){
    Route::post('/request-common-brochure', 'submitForm');
    Route::get('/request-common-brochure/link/{token}', 'showDownloadPage');
});

Route::controller(CommonBrochureController::class)->group(function(){
    Route::get('/request-common-brochure/download/{token}', 'download');
});


Route::controller(PartnerController::class)->group(function(){
    Route::post('/partner-application', 'applyForParnter');
});

//
// all admin route
Route::prefix('admin')
    ->group(function(){
    
    Route::middleware(['auth', 'role:admin'])->group(function(){

        // admin controller
        Route::controller(AdminController::class)->group(function(){
            Route::get('/', 'dashboard');    
            Route::get('/accreditation-list', 'accreditationlist');
            Route::get('/add-accreditation', 'addaccreditation');
            Route::get('/add-admin', 'addAdminUser');
            Route::get('/all-category', 'allCategories');
            Route::get('/add-category', 'addCategory');
            Route::get('/add-course', 'addCourse');
            Route::get('/all-users', 'adminUsers');
            Route::get('/all-courses/{category?}', 'allCourses');
            Route::get('/application-details', 'applicationDetails');
            Route::get('/request-info-list', 'applications');
            Route::get('/course-mode', 'courseMode');
            Route::get('/university', 'universities');
        });

        Route::controller(PartnerController::class)->group(function(){            
            Route::get('/partner-application-list', 'applicationList');
            Route::get('/partner-application/{partnerapplication}', 'partnerApplicationDetails');
            Route::delete('/partner-application/{partnerapplication}/delete', 'destroy');
        });

        // Admin user controller
        Route::controller(AdminUserController::class)->group(function(){
            Route::post('/add-admin', 'store');
            Route::patch('/admin/{user}/update', 'update');
            // Route::delete('/admin/{user}/delete', 'destroy');
        });
        
        // university controller
        Route::controller(UniversityController::class)->group(function(){
            Route::post('/add-university', 'store');       
            Route::get('/university/{university}/edit', 'edit');       
            Route::patch('/university/{university}/update', 'update');
            Route::patch('/university/{university}/update-image', 'updateLogo');
            Route::delete('/university/{university}/delete', 'destroy');
        });

        // category controller
        Route::controller(CategoryController::class)->group(function(){
            Route::post('/add-category', 'store');
            Route::get('/category/{category}/edit', 'edit');
            Route::patch('/category/{category}/update', 'update');
            Route::delete('/category/{category}/delete', 'destroy');
        });

        // accreditation controller
        Route::controller(AccreditationController::class)->group(function(){
            Route::post("/add-accreditation", "store");
            Route::get("/accreditation/{accreditation}/edit", "edit");
            Route::patch("/accreditation/{accreditation}/update", "update");
            Route::patch("/accreditation/{accreditation}/update-logo", "changeLogo");
            Route::delete("/accreditation/{accreditation}/delete", "destroy");
        });

        // course mode controller
        Route::controller(CourseModeController::class)->group(function(){
            Route::post("/add-course-mode", "store");
            Route::get("/course-mode/{coursemode}/edit", "edit");
            Route::patch("/course-mode/{coursemode}/update", "update");
            Route::delete("/course-mode/{coursemode}/delete", "destroy");
        });
 
        // course controlle
        Route::controller(CourseController::class)->group(function(){
            Route::post("/add-course", "store");
            Route::get("/course/{course}/edit", "edit");
            Route::patch("/course/{course}/image-update", "updateImage");
            Route::patch("/course/{course}/update", "update");
            Route::patch("/course/{course}/toggle-featured", "courseFeatureToggle");
            Route::delete('/course/{course}/delete', 'destroy');
            Route::get('/course/suggest', 'allCourseSuggestAdmin');
        });

    });

    Route::get('/login', [AdminController::class , 'login'])->name('login')->middleware('guest');


    Route::controller(SessionController::class)->group(function(){
        Route::post('/login', 'create')->middleware('guest');
        Route::post('/logout', 'destroy')->middleware('auth');
    });

    Route::controller(RequestInfoApplicationController::class)->group(function(){
        Route::get('/request-info-details/export-excel', 'exportExcel')->name('request-info-details.export-excel');
        Route::get('/request-info-details/export-csv', 'exportCsv')->name('request-info-details.export-csv');
        Route::get('/request-info-details/export-pdf', 'exportPdf')->name('request-info-details.export-pdf');
        Route::get('/request-info-details/{requestinfoapplication}', 'details');
        Route::patch('/request-info-details/{requestinfoapplication}/update-status', 'statusChangeToggle');
        Route::patch('/request-info-details/{requestinfoapplication}/update-note', 'saveNote');
        Route::delete('/request-info-details/{requestinfoapplication}/delete', 'destroy');
    });

    Route::controller(ApplicationFormApplyController::class)->group(function(){
        Route::get('/application-form-apply/export-excel', 'exportExcel')->name('application-form-apply.export-excel');
        Route::get('/application-form-apply/export-csv', 'exportCsv')->name('application-form-apply.export-csv');
        Route::get('/application-form-apply/export-pdf', 'exportPdf')->name('application-form-apply.export-pdf');
        Route::get('/application-form-apply-list', 'showAll');
        Route::get("/application-form-apply/{applicationformapply}/details", "details");
        Route::patch('/application-form-apply/{applicationformapply}/status-toggle', 'statusToggle');
        Route::delete('/application-form-apply/{applicationformapply}/destroy', 'destroy');
        Route::patch('/application-form-apply/{applicationformapply}/save-note', 'saveNote');
    });

    Route::controller(RegistryFormDataController::class)->group(function(){
        Route::get('/registry-form-data/export-excel', 'exportExcel')->name('registry-form-data.export-excel');
        Route::get('/registry-form-data/export-csv', 'exportCsv')->name('registry-form-data.export-csv');
        Route::get('/registry-form-data/export-pdf', 'exportPdf')->name('registry-form-data.export-pdf');
        Route::get('/registry-form-data-list', 'allFormDataList');
        Route::get('/registry-form-data/{registryformdata}/details', 'formDataDetails');
        Route::patch('/registry-form-data/{registryformdata}/status-toggle', 'statusToggle');
        Route::patch('/registry-form-data/{registryformdata}/save-note', 'saveNote');
        Route::delete('/registry-form-data/{registryformdata}/destroy', 'destroy');
    });

    Route::controller(ContactController::class)->group(function(){
        Route::get('/contact-list', 'showAll');
        Route::delete('/contact/{contact}/delete', 'destroy');
    });

    Route::controller(OfficeAddressController::class)->group(function(){
        Route::get('/address-list', 'showAll');
        Route::post('/add-address', 'store');
        Route::get('/office-address/{officeaddress}/edit', 'edit');
        Route::get('/office-address/{officeaddress}/details', 'details');
        Route::patch('/office-address/{officeaddress}/update', 'update');
        Route::delete('/office-address/{officeaddress}/delete', 'destory');
    });

    // Route::controller()

    Route::controller(CommonBrochureController::class)->group(function(){
        Route::get('/common-brochures', 'allBrochure');
        Route::post('/common-brochures', 'store');
        Route::get('/common-brochure/{commonbrochure}/preview', 'preview');
    });

    Route::controller(CourseBrochureController::class)->group(function(){
        Route::get('/brochure', 'allBrochures');
        Route::post('/course-brochure', 'store');
        Route::delete('/course-brochure/{coursebrochure}', 'destroy');
        Route::get('/course-brochure/{coursebrochure}/edit', 'edit');
        Route::patch('/course-brochure/{coursebrochure}/update', 'update');
        Route::get('/course-brochure/{coursebrochure}/brochure-view', 'view');
    });

    Route::controller(SearchMultiApplication::class)->group(function(){
        Route::post('/search-applications', 'search');
    });

});