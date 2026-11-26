<?php

abstract class ApiController
{
    /**
     * Return a JSON response.
     */
    protected function respond(
        array $data,
        int $statusCode = 200
    ): never {

        http_response_code($statusCode);

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );

        exit;
    }


    /**
     * Return an API error.
     */
    protected function error(
        string $message,
        int $statusCode = 400,
        array $errors = []
    ): never {

        $response = [
            'success' => false,
            'message' => $message
        ];


        /*
         * Field validation errors are optional.
         */
        if (!empty($errors)) {

            $response['errors'] =
                $errors;
        }


        $this->respond(
            $response,
            $statusCode
        );
    }


    /**
     * Check HTTP method.
     */
    protected function requireMethod(
        string $requiredMethod
    ): void {

        $currentMethod =
            strtoupper(
                $_SERVER['REQUEST_METHOD']
                ?? 'GET'
            );


        $requiredMethod =
            strtoupper(
                $requiredMethod
            );


        if (
            $currentMethod
            !==
            $requiredMethod
        ) {

            header(
                'Allow: '
                . $requiredMethod
            );


            $this->error(
                'Method not allowed.',
                405
            );
        }
    }


    /**
     * Read JSON request body.
     */
    protected function body(): array
    {
        $rawBody =
            file_get_contents(
                'php://input'
            );


        /*
         * Allow ordinary POST data as a fallback.
         * This is also useful during development.
         */
        if (
            $rawBody === false
            ||
            trim($rawBody) === ''
        ) {

            return $_POST ?: [];
        }


        $data =
            json_decode(
                $rawBody,
                true
            );


        /*
         * Invalid JSON.
         */
        if (
            json_last_error()
            !==
            JSON_ERROR_NONE
            ||
            !is_array($data)
        ) {

            $this->error(
                'Invalid JSON request body.',
                400
            );
        }


        return $data;
    }
  /**
 * Validate CSRF token for state-changing requests.
 */
protected function requireCsrf(): void
{
    /*
     * JavaScript sends the token using:
     *
     * X-CSRF-Token: ...
     */
    $receivedToken =
        $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? '';


    $sessionToken =
        $_SESSION['csrf_token']
        ?? '';


    /*
     * Token must exist on both sides.
     */
    if (
        $receivedToken === ''
        ||
        $sessionToken === ''
    ) {

        $this->error(
            'Invalid security token.',
            419
        );
    }


    /*
     * Secure comparison.
     */
    if (
        !hash_equals(
            $sessionToken,
            $receivedToken
        )
    ) {

        $this->error(
            'Invalid security token.',
            419
        );
    }
}
/**
 * Require an authenticated and active user.
 *
 * User data is checked against the database
 * on every protected API request.
 */
protected function requireAuthentication(): int
{
    /*
    |--------------------------------------------------------------------------
    | Session must contain a user
    |--------------------------------------------------------------------------
    */

    if (
        empty(
            $_SESSION['user_id']
        )
    ) {

        $this->error(
            'Authentication required.',
            401
        );
    }


    $userId =
        (int)$_SESSION['user_id'];


    /*
    |--------------------------------------------------------------------------
    | Check current database state
    |--------------------------------------------------------------------------
    |
    | This is important because an administrator may:
    |
    | - block a user;
    | - suspend a user;
    | - change their privilege;
    | - delete the account.
    |
    | We must not rely only on old session values.
    |
    */

    require_once
        __DIR__
        . '/../../controllers/DBController.php';


    $database =
        new DBController();


    $pdo =
        $database->getConnection();


    $statement =
        $pdo->prepare(
            "
            SELECT
                u_id,
                u_type,
                u_privilege,
                u_fname,
                u_email,
                u_account_status

            FROM users_table

            WHERE u_id = :user_id

            LIMIT 1
            "
        );


    $statement->execute([
        'user_id' =>
            $userId
    ]);


    $user =
        $statement->fetch(
            PDO::FETCH_ASSOC
        );


    /*
    |--------------------------------------------------------------------------
    | User was deleted
    |--------------------------------------------------------------------------
    */

    if (!$user) {

        $_SESSION = [];


        session_destroy();


        $this->error(
            'Authentication required.',
            401
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Account must be active
    |--------------------------------------------------------------------------
    |
    | 1 = Active
    | 2 = Suspended
    | 3 = Blocked
    |
    */

    if (
        (int)$user['u_account_status']
        !== 1
    ) {

        $_SESSION = [];


        session_destroy();


        $this->error(
            'This account is not currently active.',
            403
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Refresh session information
    |--------------------------------------------------------------------------
    |
    | If Admin changes User -> Employer, for example,
    | the new privilege becomes effective immediately.
    |
    */

    $_SESSION['user_id'] =
        (int)$user['u_id'];


    $_SESSION['user_type'] =
        (int)$user['u_type'];


    $_SESSION['user_privilege'] =
        (int)$user['u_privilege'];


    $_SESSION['user_name'] =
        $user['u_fname'];


    $_SESSION['user_email'] =
        $user['u_email'];


    return (int)$user['u_id'];
}

/**
 * Require a particular user privilege.
 */
protected function requirePrivilege(
    int $requiredPrivilege
): void
{
    $userPrivilege =
        (int)(
            $_SESSION['user_privilege']
            ?? 0
        );


    if (
        $userPrivilege
        !== $requiredPrivilege
    ) {

        $this->error(
            'You do not have permission to perform this action.',
            403
        );
    }
}
}