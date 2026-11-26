<?php

class AuthApiController
    extends ApiController
{
    private PDO $pdo;


    public function __construct()
    {
        /*
         * For now we continue using your existing
         * DBController.
         */
        require_once __DIR__
            . '/../../controllers/DBController.php';


        $database =
            new DBController();


        $this->pdo =
            $database->getConnection();
    }


    /**
     * POST /api/auth/register
     */
    public function register(): never
    {
        /*
         * Registration must only accept POST.
         */
        $this->requireMethod('POST');
        $this->requireCsrf(); //CSRF token check

        /*
         * Read JSON sent by the client.
         */
        $data =
            $this->body();


        /*
        |--------------------------------------------------------------------------
        | Read input
        |--------------------------------------------------------------------------
        */

        $firstName =
            trim(
                (string)(
                    $data['first_name']
                    ?? ''
                )
            );


        $lastName =
            trim(
                (string)(
                    $data['last_name']
                    ?? ''
                )
            );


        $email =
            strtolower(
                trim(
                    (string)(
                        $data['email']
                        ?? ''
                    )
                )
            );


        $phone =
            trim(
                (string)(
                    $data['phone']
                    ?? ''
                )
            );


        $dob =
            trim(
                (string)(
                    $data['dob']
                    ?? ''
                )
            );


        $educationLevel =
            (int)(
                $data['education_level']
                ?? 0
            );


        $password =
            (string)(
                $data['password']
                ?? ''
            );


        $passwordConfirmation =
            (string)(
                $data['password_confirmation']
                ?? ''
            );


        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $errors = [];


        /*
         * First name.
         */
        if (
            strlen($firstName) < 2
            ||
            strlen($firstName) > 50
        ) {

            $errors['first_name'] =
                'First name must contain between 2 and 50 characters.';
        }


        /*
         * Last name.
         */
        if (
            strlen($lastName) < 2
            ||
            strlen($lastName) > 50
        ) {

            $errors['last_name'] =
                'Last name must contain between 2 and 50 characters.';
        }


        /*
         * Email.
         */
        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
            ||
            strlen($email) > 60
        ) {

            $errors['email'] =
                'Please enter a valid email address.';
        }


        /*
        |--------------------------------------------------------------------------
        | Telephone
        |--------------------------------------------------------------------------
        |
        | Remove spaces, brackets and hyphens.
        |
        | Example:
        |
        | 07459 440 390
        |
        | becomes:
        |
        | 07459440390
        |
        */

        $cleanPhone =
            preg_replace(
                '/[\s\-\(\)]/',
                '',
                $phone
            );


        if (
            !preg_match(
                '/^\+?[0-9]{7,15}$/',
                $cleanPhone
            )
        ) {

            $errors['phone'] =
                'Please enter a valid telephone number.';
        }


        /*
        |--------------------------------------------------------------------------
        | Date of birth
        |--------------------------------------------------------------------------
        */

        $dateOfBirth =
            DateTimeImmutable::createFromFormat(
                'Y-m-d',
                $dob
            );


        $dateIsValid =
            $dateOfBirth !== false
            &&
            $dateOfBirth->format('Y-m-d')
                === $dob
            &&
            $dateOfBirth
                <= new DateTimeImmutable('today');


        if (!$dateIsValid) {

            $errors['dob'] =
                'Please enter a valid date of birth.';
        }


        /*
        |--------------------------------------------------------------------------
        | Education level
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $educationLevel,
                [1, 2, 3, 4, 5],
                true
            )
        ) {

            $errors['education_level'] =
                'Please select a valid education level.';
        }


        /*
        |--------------------------------------------------------------------------
        | Password
        |--------------------------------------------------------------------------
        */

        if (
            strlen($password) < 8
        ) {

            $errors['password'] =
                'Password must contain at least 8 characters.';
        }


        if (
            !isset(
                $errors['password']
            )
            &&
            !preg_match(
                '/[A-Z]/',
                $password
            )
        ) {

            $errors['password'] =
                'Password must contain at least one upper-case letter.';
        }


        if (
            !isset(
                $errors['password']
            )
            &&
            !preg_match(
                '/[a-z]/',
                $password
            )
        ) {

            $errors['password'] =
                'Password must contain at least one lower-case letter.';
        }


        if (
            !isset(
                $errors['password']
            )
            &&
            !preg_match(
                '/[0-9]/',
                $password
            )
        ) {

            $errors['password'] =
                'Password must contain at least one number.';
        }


        /*
         * Password confirmation.
         */
        if (
            $password
            !==
            $passwordConfirmation
        ) {

            $errors[
                'password_confirmation'
            ] =
                'The passwords do not match.';
        }


        /*
        |--------------------------------------------------------------------------
        | Stop if validation failed
        |--------------------------------------------------------------------------
        */

        if (!empty($errors)) {

            $this->error(
                'Please check the submitted information.',
                422,
                $errors
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Check whether email already exists
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    u_id

                FROM users_table

                WHERE u_email = :email

                LIMIT 1
                "
            );


        $statement->execute([
            'email' => $email
        ]);


        if (
            $statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $this->error(
                'An account with this email address already exists.',
                409,
                [
                    'email' =>
                        'This email address is already registered.'
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Password hashing
        |--------------------------------------------------------------------------
        |
        | The original password must NEVER be stored.
        |
        */

        $passwordHash =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );


        /*
        |--------------------------------------------------------------------------
        | Create user
        |--------------------------------------------------------------------------
        |
        | For now registration creates a normal job-seeker account:
        |
        | u_type           = 1
        | u_privilege      = 1 (User)
        | u_account_status = 1 (Active)
        | u_rating         = 0
        |
        | u_sharecode is currently NOT NULL in your database,
        | therefore we temporarily use 0.
        |
        */

        $statement =
            $this->pdo->prepare(
                "
                INSERT INTO users_table
                (
                    u_type,
                    u_privilege,
                    u_fname,
                    u_lname,
                    u_email,
                    u_password_hash,
                    u_phone,
                    u_regdate,
                    u_account_status,
                    u_rating,
                    u_education_lv,
                    u_sharecode,
                    u_dob
                )
                VALUES
                (
                    1,
                    1,
                    :first_name,
                    :last_name,
                    :email,
                    :password_hash,
                    :phone,
                    NOW(),
                    1,
                    0,
                    :education_level,
                    0,
                    :dob
                )
                "
            );


        try {

            $statement->execute([
                'first_name' =>
                    $firstName,

                'last_name' =>
                    $lastName,

                'email' =>
                    $email,

                'password_hash' =>
                    $passwordHash,

                'phone' =>
                    $cleanPhone,

                'education_level' =>
                    $educationLevel,

                'dob' =>
                    $dob
            ]);


        } catch (PDOException $exception) {

            /*
             * MySQL error 1062 = duplicate value
             * in a UNIQUE column.
             */
            if (
                (int)(
                    $exception
                        ->errorInfo[1]
                    ?? 0
                )
                === 1062
            ) {

                $this->error(
                    'An account with this email address already exists.',
                    409
                );
            }


            /*
             * Pass unexpected database errors
             * to api/index.php.
             */
            throw $exception;
        }


        /*
        |--------------------------------------------------------------------------
        | New user's ID
        |--------------------------------------------------------------------------
        */

        $userId =
            (int)
            $this->pdo
                ->lastInsertId();


        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        $this->respond(
            [
                'success' => true,

                'message' =>
                    'Account created successfully.',

                'data' => [
                    'user_id' =>
                        $userId,

                    'email' =>
                        $email
                ]
            ],
            201
        );
    }
   /**
 * POST /api/auth/login
 */
public function login(): never
{
    /*
     * Login only accepts POST requests.
     */
    $this->requireMethod('POST');
    $this->requireCsrf(); //CSRF Check


    /*
     * Read JSON request body.
     */
    $data =
        $this->body();


    /*
    |--------------------------------------------------------------------------
    | Read input
    |--------------------------------------------------------------------------
    */

    $email =
        strtolower(
            trim(
                (string)(
                    $data['email']
                    ?? ''
                )
            )
        );


    $password =
        (string)(
            $data['password']
            ?? ''
        );


    /*
    |--------------------------------------------------------------------------
    | Basic validation
    |--------------------------------------------------------------------------
    */

    if (
        $email === ''
        ||
        $password === ''
    ) {

        $this->error(
            'Please enter your email address and password.',
            422
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Find user
    |--------------------------------------------------------------------------
    |
    | We only request the fields required for authentication.
    |
    */

    $statement =
        $this->pdo->prepare(
            "
            SELECT
                u_id,
                u_type,
                u_privilege,
                u_fname,
                u_lname,
                u_email,
                u_password_hash,
                u_account_status

            FROM users_table

            WHERE u_email = :email

            LIMIT 1
            "
        );


    $statement->execute([
        'email' => $email
    ]);


    $user =
        $statement->fetch(
            PDO::FETCH_ASSOC
        );


    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    |
    | Return the same error whether the email does not exist
    | or the password is incorrect.
    |
    | This avoids revealing whether a particular account exists.
    |
    */

    if (
        !$user
        ||
        !password_verify(
            $password,
            $user['u_password_hash']
        )
    ) {

        $this->error(
            'Invalid email address or password.',
            401
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Account status
    |--------------------------------------------------------------------------
    |
    | In your database:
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

        $this->error(
            'This account is not currently active.',
            403
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Regenerate session ID
    |--------------------------------------------------------------------------
    |
    | Prevents session fixation attacks.
    |
    */

    session_regenerate_id(true);


    /*
    |--------------------------------------------------------------------------
    | Store authenticated user in session
    |--------------------------------------------------------------------------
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


    /*
    |--------------------------------------------------------------------------
    | Successful response
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,

        'message' =>
            'Login successful.',

        'data' => [

            'user_id' =>
                (int)$user['u_id'],

            'first_name' =>
                $user['u_fname'],

            'privilege' =>
                (int)$user['u_privilege']
        ],

        /*
         * For now all users go to Jobs.
         *
         * We can introduce different dashboards
         * for employers and administrators later.
         */
        'redirect' =>
            '/computerproject/jobs'
    ]);
}
/**
 * GET /api/auth/me
 *
 * Return information about
 * the current authenticated user.
 */
public function me(): never
{
    $this->requireMethod(
        'GET'
    );


    /*
    |--------------------------------------------------------------------------
    | Guest
    |--------------------------------------------------------------------------
    */

    if (
        empty(
            $_SESSION['user_id']
        )
    ) {

        $this->respond([
            'success' => true,

            'data' => [
                'authenticated' => false,
                'user' => null
            ]
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Authenticated user
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,

        'data' => [

            'authenticated' => true,

            'user' => [

                'user_id' =>
                    (int)$_SESSION['user_id'],

                'first_name' =>
                    $_SESSION['user_name']
                    ?? '',

                'email' =>
                    $_SESSION['user_email']
                    ?? '',

                'privilege' =>
                    (int)(
                        $_SESSION[
                            'user_privilege'
                        ]
                        ?? 0
                    ),

                'user_type' =>
                    (int)(
                        $_SESSION[
                            'user_type'
                        ]
                        ?? 0
                    )
            ]
        ]
    ]);
}
/**
 * POST /api/auth/logout
 */
public function logout(): never
{
    /*
    |--------------------------------------------------------------------------
    | HTTP method
    |--------------------------------------------------------------------------
    */

    $this->requireMethod(
        'POST'
    );


    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    $this->requireAuthentication();


    /*
    |--------------------------------------------------------------------------
    | CSRF protection
    |--------------------------------------------------------------------------
    */

    $this->requireCsrf();


    /*
    |--------------------------------------------------------------------------
    | Clear session data
    |--------------------------------------------------------------------------
    */

    $_SESSION = [];


    /*
    |--------------------------------------------------------------------------
    | Delete PHP session cookie
    |--------------------------------------------------------------------------
    */

    if (
        ini_get(
            'session.use_cookies'
        )
    ) {

        $params =
            session_get_cookie_params();


        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Destroy server-side session
    |--------------------------------------------------------------------------
    */

    session_destroy();


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,

        'message' =>
            'Logged out successfully.',

        'redirect' =>
            '/computerproject/jobs'
    ]);
}
}

