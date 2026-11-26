<?php

/*
|--------------------------------------------------------------------------
| API session
|--------------------------------------------------------------------------
|
| We use the same PHP session as the rest of the application.
| This will become important when login and protected endpoints
| are moved to the API.
|
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
/*
|--------------------------------------------------------------------------
| CSRF token
|--------------------------------------------------------------------------
*/
if (empty($_SESSION['csrf_token'])) {

    $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}

/*
|--------------------------------------------------------------------------
| Response headers
|--------------------------------------------------------------------------
*/

header(
    'Content-Type: application/json; charset=utf-8'
);

header(
    'X-Content-Type-Options: nosniff'
);

header(
    'Cache-Control: no-store'
);


/*
|--------------------------------------------------------------------------
| Load API classes
|--------------------------------------------------------------------------
*/

require_once __DIR__
    . '/controllers/ApiController.php';
require_once __DIR__
    . '/controllers/JobsApiController.php';
require_once __DIR__
    . '/controllers/AuthApiController.php';
require_once
    __DIR__
    . '/controllers/ApplicationsApiController.php';
require_once
    __DIR__
    . '/controllers/EmployerJobsApiController.php';
require_once
    __DIR__
    . '/controllers/EmployerApplicationsApiController.php';
require_once
    __DIR__
    . '/controllers/AdminApiController.php';

/*
|--------------------------------------------------------------------------
| Request information
|--------------------------------------------------------------------------
|
| Example:
|
| /api/jobs
|
| becomes:
|
| index.php?url=jobs
|
*/

$url =
    trim(
        (string)(
            $_GET['url']
            ?? ''
        ),
        '/'
    );


$method =
    strtoupper(
        $_SERVER['REQUEST_METHOD']
        ?? 'GET'
    );


try {

    /*
    |--------------------------------------------------------------------------
    | GET /api/health
    |--------------------------------------------------------------------------
    |
    | A very simple endpoint which allows us to check
    | that API routing works.
    |
    */

    if (
        $url === 'health'
        &&
        $method === 'GET'
    ) {

        echo json_encode(
            [
                'success' => true,
                'service' => 'Job Portal API',
                'status' => 'online'
            ],
            JSON_UNESCAPED_SLASHES
        );

        exit;
    }
    /*
|--------------------------------------------------------------------------
| POST /api/auth/register
|--------------------------------------------------------------------------
*/

if ($url === 'auth/register') {

    $controller =
        new AuthApiController();


    $controller->register();
}
/*
|--------------------------------------------------------------------------
| POST /api/auth/login
|--------------------------------------------------------------------------
*/

if ($url === 'auth/login') {

    $controller =
        new AuthApiController();


    $controller->login();
}

/*
|--------------------------------------------------------------------------
| GET /api/applications/me
|--------------------------------------------------------------------------
*/

if (
    $url === 'applications/me'
) {

    $controller =
        new ApplicationsApiController();


    $controller->mine();
}
/*
|--------------------------------------------------------------------------
| GET /api/auth/me
|--------------------------------------------------------------------------
*/

if (
    $url === 'auth/me'
) {

    $controller =
        new AuthApiController();


    $controller->me();
}


/*
|--------------------------------------------------------------------------
| POST /api/auth/logout
|--------------------------------------------------------------------------
*/

if (
    $url === 'auth/logout'
) {

    $controller =
        new AuthApiController();


    $controller->logout();
}
/*
|--------------------------------------------------------------------------
| GET /api/admin/data
|--------------------------------------------------------------------------
*/

if (
    $url === 'admin/data'
) {

    $controller =
        new AdminApiController();


    $controller->data();
}


/*
|--------------------------------------------------------------------------
| POST /api/admin/users
|--------------------------------------------------------------------------
*/

if (
    $url === 'admin/users'
) {

    $controller =
        new AdminApiController();


    $controller->createUser();
}


/*
|--------------------------------------------------------------------------
| PATCH /api/admin/users/{id}/password
|--------------------------------------------------------------------------
*/

if (
    preg_match(
        '#^admin/users/([0-9]+)/password$#',
        $url,
        $matches
    )
) {

    $controller =
        new AdminApiController();


    $controller->updateUserPassword(
        (int)$matches[1]
    );
}


/*
|--------------------------------------------------------------------------
| /api/admin/users/{id}
|--------------------------------------------------------------------------
|
| PATCH  = update
| DELETE = delete
|
*/

if (
    preg_match(
        '#^admin/users/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $userId =
        (int)$matches[1];


    $controller =
        new AdminApiController();


    if ($method === 'DELETE') {

        $controller->deleteUser(
            $userId
        );
    }


    /*
     * updateUser() itself requires PATCH.
     */
    $controller->updateUser(
        $userId
    );
}
/*
|--------------------------------------------------------------------------
| ADMIN JOBS
|--------------------------------------------------------------------------
*/

if ($url === 'admin/jobs') {

    $controller =
        new AdminApiController();

    $controller->createJob();
}


if (
    preg_match(
        '#^admin/jobs/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $controller =
        new AdminApiController();

    $jobId =
        (int)$matches[1];


    if ($method === 'DELETE') {

        $controller->deleteJob(
            $jobId
        );
    }


    $controller->updateJob(
        $jobId
    );
}


/*
|--------------------------------------------------------------------------
| ADMIN APPLICATIONS
|--------------------------------------------------------------------------
*/

if ($url === 'admin/applications') {

    $controller =
        new AdminApiController();

    $controller->createApplication();
}


if (
    preg_match(
        '#^admin/applications/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $controller =
        new AdminApiController();

    $applicationId =
        (int)$matches[1];


    if ($method === 'DELETE') {

        $controller->deleteApplication(
            $applicationId
        );
    }


    $controller->updateApplication(
        $applicationId
    );
}


/*
|--------------------------------------------------------------------------
| ADMIN CATEGORIES
|--------------------------------------------------------------------------
*/

if ($url === 'admin/categories') {

    $controller =
        new AdminApiController();

    $controller->createCategory();
}


if (
    preg_match(
        '#^admin/categories/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $controller =
        new AdminApiController();

    $categoryId =
        (int)$matches[1];


    if ($method === 'DELETE') {

        $controller->deleteCategory(
            $categoryId
        );
    }


    $controller->updateCategory(
        $categoryId
    );
}


/*
|--------------------------------------------------------------------------
| ADMIN LOCATIONS
|--------------------------------------------------------------------------
*/

if ($url === 'admin/locations') {

    $controller =
        new AdminApiController();

    $controller->createLocation();
}


if (
    preg_match(
        '#^admin/locations/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $controller =
        new AdminApiController();

    $locationId =
        (int)$matches[1];


    if ($method === 'DELETE') {

        $controller->deleteLocation(
            $locationId
        );
    }


    $controller->updateLocation(
        $locationId
    );
}
/*
|--------------------------------------------------------------------------
| GET /api/employer/jobs/{id}/applications
|--------------------------------------------------------------------------
*/

if (
    preg_match(
        '#^employer/jobs/([0-9]+)/applications$#',
        $url,
        $matches
    )
) {

    $controller =
        new EmployerApplicationsApiController();


    $controller->index(
        (int)$matches[1]
    );
}


/*
|--------------------------------------------------------------------------
| PATCH /api/employer/applications/{id}/status
|--------------------------------------------------------------------------
*/

if (
    preg_match(
        '#^employer/applications/([0-9]+)/status$#',
        $url,
        $matches
    )
) {

    $controller =
        new EmployerApplicationsApiController();


    $controller->updateStatus(
        (int)$matches[1]
    );
}

/*
|--------------------------------------------------------------------------
| PATCH /api/employer/jobs/{id}/status
|--------------------------------------------------------------------------
*/

if (
    preg_match(
        '#^employer/jobs/([0-9]+)/status$#',
        $url,
        $matches
    )
) {

    $controller =
        new EmployerJobsApiController();


    $controller->updateStatus(
        (int)$matches[1]
    );
}
/*
|--------------------------------------------------------------------------
| /api/employer/jobs/{id}
|--------------------------------------------------------------------------
|
| GET = load job
| PUT = update job
|
*/

if (
    preg_match(
        '#^employer/jobs/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $jobId =
        (int)$matches[1];


    $controller =
        new EmployerJobsApiController();


    if ($method === 'PUT') {

        $controller->update(
            $jobId
        );
    }


    /*
     * show() itself requires GET.
     */
    $controller->show(
        $jobId
    );
}
/*
|--------------------------------------------------------------------------
| GET /api/employer/job-options
|--------------------------------------------------------------------------
*/

if (
    $url === 'employer/job-options'
) {

    $controller =
        new EmployerJobsApiController();


    $controller->options();
}
/*
|--------------------------------------------------------------------------
| GET /api/employer/jobs
|--------------------------------------------------------------------------
*/

if (
    $url === 'employer/jobs'
) {

    $controller =
        new EmployerJobsApiController();


    if ($method === 'POST') {

        $controller->store();
    }


    /*
     * index() itself requires GET,
     * so any unsupported method
     * will return 405.
     */
    $controller->index();
}
/*
|--------------------------------------------------------------------------
| POST /api/jobs/{id}/apply
|--------------------------------------------------------------------------
|
| Example:
|
| /api/jobs/3/apply
|
*/

if (
    preg_match(
        '#^jobs/([0-9]+)/apply$#',
        $url,
        $matches
    )
) {

    $jobId =
        (int)$matches[1];


    $controller =
        new ApplicationsApiController();


    $controller->apply(
        $jobId
    );
}
    /*
    |--------------------------------------------------------------------------
    | GET /api/jobs(id)
    |--------------------------------------------------------------------------
    */

if (
    preg_match(
        '#^jobs/([0-9]+)$#',
        $url,
        $matches
    )
) {

    $jobId =
        (int)$matches[1];


    $controller =
        new JobsApiController();


    $controller->show(
        $jobId
    );
}


/*
|--------------------------------------------------------------------------
| GET /api/jobs
|--------------------------------------------------------------------------
*/

if ($url === 'jobs') {

    $controller =
        new JobsApiController();


    $controller->index();
}
    /*
    |--------------------------------------------------------------------------
    | API 404
    |--------------------------------------------------------------------------
    */

    http_response_code(404);


    echo json_encode([
        'success' => false,
        'message' => 'API endpoint not found.'
    ]);


} catch (PDOException $exception) {

    /*
     * The real database error is written
     * to the Apache/PHP error log.
     */
    error_log(
        'API database error: '
        . $exception->getMessage()
    );


    /*
     * Do NOT return the SQL error to the browser.
     */
    http_response_code(500);


    echo json_encode([
        'success' => false,
        'message' => 'A database error occurred.'
    ]);


} catch (Throwable $exception) {

    error_log(
        'API error: '
        . $exception->getMessage()
    );


    http_response_code(500);


    echo json_encode([
        'success' => false,
        'message' => 'An unexpected server error occurred.'
    ]);
}
