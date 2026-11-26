<?php
/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
*/

if (
    session_status()
    === PHP_SESSION_NONE
) {

    session_start();
}


/*
|--------------------------------------------------------------------------
| CSRF token
|--------------------------------------------------------------------------
*/

if (
    empty(
        $_SESSION['csrf_token']
    )
) {

    $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}


/*
|--------------------------------------------------------------------------
| Controller autoloader
|--------------------------------------------------------------------------
|
| Example:
|
| JobsController
| ->
| /controllers/JobsController.php
|
*/

spl_autoload_register(
    function ($class) {

        $file =
            __DIR__
            . '/controllers/'
            . $class
            . '.php';


        if (
            file_exists($file)
        ) {

            require_once $file;
        }
    }
);


/*
|--------------------------------------------------------------------------
| 404 helper
|--------------------------------------------------------------------------
*/

function show404(): never
{
    http_response_code(
        404
    );


    $file =
        __DIR__
        . '/views/404.php';


    if (
        file_exists($file)
    ) {

        require $file;

    } else {

        echo '<h1>404 - Page Not Found</h1>';
    }


    exit;
}


/*
|--------------------------------------------------------------------------
| Get requested URL
|--------------------------------------------------------------------------
|
| Examples:
|
| jobs
| jobs/details/4
| applications
| employer/create
| employer/edit/5
| admin
| auth/login
| about
| contact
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


/*
|--------------------------------------------------------------------------
| Fallback home route
|--------------------------------------------------------------------------
|
| Normally .htaccess redirects:
|
| /
| /home
| /index
| /index.php
|
| to /jobs.
|
| This fallback protects the application even if the
| rewrite redirect is bypassed.
|
*/

if (
    $url === ''
    ||
    $url === 'home'
    ||
    $url === 'index'
    ||
    $url === 'index.php'
) {

    $url =
        'jobs';
}


/*
|--------------------------------------------------------------------------
| Static pages
|--------------------------------------------------------------------------
|
| About and Contact both use PagesController.
|
| They are special cases because the generic router would
| otherwise look for AboutController and ContactController.
|
*/

if (
    $url === 'about'
) {

    $controller =
        new PagesController();


    $controller->about();


    exit;
}


if (
    $url === 'contact'
) {

    $controller =
        new PagesController();


    $controller->contact();


    exit;
}


/*
|--------------------------------------------------------------------------
| Dynamic MVC routing
|--------------------------------------------------------------------------
|
| /jobs
|     JobsController::index()
|
| /jobs/details/4
|     JobsController::details(4)
|
| /applications
|     ApplicationsController::index()
|
| /employer
|     EmployerController::index()
|
| /employer/create
|     EmployerController::create()
|
| /employer/edit/4
|     EmployerController::edit(4)
|
| /employer/applicants/4
|     EmployerController::applicants(4)
|
| /auth/login
|     AuthController::login()
|
| /admin
|     AdminController::index()
|
*/

$segments =
    explode(
        '/',
        $url
    );


/*
 * First URL segment = controller.
 *
 * jobs
 * ->
 * JobsController
 */
$controllerName =
    ucfirst(
        $segments[0]
    )
    . 'Controller';


/*
 * Second URL segment = method.
 *
 * If no method is supplied,
 * use index().
 */
$method =
    $segments[1]
    ?? 'index';


/*
 * Everything after the method
 * becomes a method parameter.
 *
 * jobs/details/4
 *
 * 4 becomes:
 *
 * JobsController::details(4)
 */
$params =
    array_slice(
        $segments,
        2
    );


/*
|--------------------------------------------------------------------------
| Execute route
|--------------------------------------------------------------------------
*/

try {

    /*
     * Does controller exist?
     */
    if (
        !class_exists(
            $controllerName
        )
    ) {

        show404();
    }


    $controller =
        new $controllerName();


    /*
     * Does controller method exist?
     */
    if (
        !method_exists(
            $controller,
            $method
        )
    ) {

        show404();
    }


    /*
     * Run controller method
     * and pass URL parameters.
     */
    call_user_func_array(
        [
            $controller,
            $method
        ],
        $params
    );


} catch (Throwable $exception) {

    /*
     * Do not expose internal PHP errors
     * to normal users.
     *
     * Keep technical details in the
     * server/PHP error log.
     */

    error_log(
        $exception->__toString()
    );


    show404();
}