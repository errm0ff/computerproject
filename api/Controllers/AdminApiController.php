<?php

class AdminApiController extends ApiController
{
    private PDO $pdo;


    public function __construct()
    {
        require_once
            __DIR__
            . '/../../controllers/DBController.php';


        $database =
            new DBController();


        $this->pdo =
            $database->getConnection();
    }


    /**
     * Check Admin authentication.
     */
    private function requireAdmin(
        bool $writeRequest = false
    ): int
    {
        $adminId =
            $this->requireAuthentication();


        /*
         * 3 = Admin
         */
        $this->requirePrivilege(
            3
        );


        if ($writeRequest) {

            $this->requireCsrf();
        }


        return $adminId;
    }


/**
 * GET /api/admin/data
 *
 * Return all information required
 * by the one-page admin dashboard.
 */
public function data(): never
{
    $this->requireMethod('GET');

    $this->requireAdmin();


    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->query(
            "
            SELECT
                u.u_id,
                u.u_type,
                u.u_privilege,
                u.u_fname,
                u.u_lname,
                u.u_email,
                u.u_phone,
                u.u_regdate,
                u.u_account_status,
                u.u_rating,
                u.u_education_lv,
                u.u_sharecode,
                u.u_dob,

                p.p_name AS privilege_name,
                a.a_s_name AS account_status_name

            FROM users_table u

            JOIN user_privilege p
                ON u.u_privilege = p.p_id

            JOIN account_status a
                ON u.u_account_status = a.a_s_id

            ORDER BY u.u_id DESC
            "
        );


    $users =
        $statement->fetchAll(
            PDO::FETCH_ASSOC
        );


    foreach ($users as &$user) {

        $user['u_id'] =
            (int)$user['u_id'];

        $user['u_type'] =
            (int)$user['u_type'];

        $user['u_privilege'] =
            (int)$user['u_privilege'];

        $user['u_account_status'] =
            (int)$user['u_account_status'];

        $user['u_rating'] =
            (int)$user['u_rating'];

        $user['u_education_lv'] =
            (int)$user['u_education_lv'];

        $user['u_sharecode'] =
            (int)$user['u_sharecode'];
    }

    unset($user);


    /*
    |--------------------------------------------------------------------------
    | Jobs
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->query(
            "
            SELECT
                jp.j_id,
                jp.u_id,
                jp.j_post_date,
                jp.j_title,
                jp.j_descr,
                jp.j_location,
                jp.j_location_latitude,
                jp.j_location_longitude,
                jp.j_price,
                jp.j_available,
                jp.j_skills_required,
                jp.j_category,

                CONCAT(
                    u.u_fname,
                    ' ',
                    u.u_lname
                ) AS employer_name,

                u.u_email AS employer_email,

                jl.l_name AS location_name,
                jc.cat_name AS category_name,

                (
                    SELECT COUNT(*)
                    FROM job_applications ja
                    WHERE ja.j_id = jp.j_id
                ) AS applications_count

            FROM jobs_posts jp

            JOIN users_table u
                ON jp.u_id = u.u_id

            JOIN jobs_locations jl
                ON jp.j_location = jl.l_id

            JOIN jobs_categories jc
                ON jp.j_category = jc.cat_id

            ORDER BY
                jp.j_post_date DESC,
                jp.j_id DESC
            "
        );


    $jobs =
        $statement->fetchAll(
            PDO::FETCH_ASSOC
        );


    foreach ($jobs as &$job) {

        $job['j_id'] =
            (int)$job['j_id'];

        $job['u_id'] =
            (int)$job['u_id'];

        $job['j_location'] =
            (int)$job['j_location'];

        $job['j_category'] =
            (int)$job['j_category'];

        $job['j_price'] =
            (int)$job['j_price'];

        $job['j_available'] =
            (bool)$job['j_available'];

        $job['j_skills_required'] =
            (bool)$job['j_skills_required'];

        $job['applications_count'] =
            (int)$job['applications_count'];
    }

    unset($job);


    /*
    |--------------------------------------------------------------------------
    | Applications
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->query(
            "
            SELECT
                ja.j_a_id,
                ja.u_id,
                ja.j_id,
                ja.j_a_status,
                ja.j_a_applied_at,

                CONCAT(
                    u.u_fname,
                    ' ',
                    u.u_lname
                ) AS applicant_name,

                u.u_email AS applicant_email,

                jp.j_title,

                jas.status_name

            FROM job_applications ja

            JOIN users_table u
                ON ja.u_id = u.u_id

            JOIN jobs_posts jp
                ON ja.j_id = jp.j_id

            JOIN job_application_status jas
                ON ja.j_a_status = jas.status_id

            ORDER BY
                ja.j_a_applied_at DESC,
                ja.j_a_id DESC
            "
        );


    $applications =
        $statement->fetchAll(
            PDO::FETCH_ASSOC
        );


    foreach ($applications as &$application) {

        $application['j_a_id'] =
            (int)$application['j_a_id'];

        $application['u_id'] =
            (int)$application['u_id'];

        $application['j_id'] =
            (int)$application['j_id'];

        $application['j_a_status'] =
            (int)$application['j_a_status'];
    }

    unset($application);


    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    $categories =
        $this->pdo
            ->query(
                "
                SELECT
                    cat_id,
                    cat_name

                FROM jobs_categories

                ORDER BY cat_name ASC
                "
            )
            ->fetchAll(
                PDO::FETCH_ASSOC
            );


    foreach ($categories as &$category) {

        $category['cat_id'] =
            (int)$category['cat_id'];
    }

    unset($category);


    /*
    |--------------------------------------------------------------------------
    | Locations
    |--------------------------------------------------------------------------
    */

    $locations =
        $this->pdo
            ->query(
                "
                SELECT
                    l_id,
                    l_name

                FROM jobs_locations

                ORDER BY l_name ASC
                "
            )
            ->fetchAll(
                PDO::FETCH_ASSOC
            );


    foreach ($locations as &$location) {

        $location['l_id'] =
            (int)$location['l_id'];
    }

    unset($location);


    /*
    |--------------------------------------------------------------------------
    | Lookup tables
    |--------------------------------------------------------------------------
    */

    $privileges =
        $this->pdo
            ->query(
                "
                SELECT p_id, p_name
                FROM user_privilege
                ORDER BY p_id
                "
            )
            ->fetchAll(
                PDO::FETCH_ASSOC
            );


    $accountStatuses =
        $this->pdo
            ->query(
                "
                SELECT a_s_id, a_s_name
                FROM account_status
                ORDER BY a_s_id
                "
            )
            ->fetchAll(
                PDO::FETCH_ASSOC
            );


    $applicationStatuses =
        $this->pdo
            ->query(
                "
                SELECT status_id, status_name
                FROM job_application_status
                ORDER BY status_id
                "
            )
            ->fetchAll(
                PDO::FETCH_ASSOC
            );


    /*
    |--------------------------------------------------------------------------
    | Statistics
    |--------------------------------------------------------------------------
    */

    $statistics = [

        'users' =>
            count($users),

        'jobs' =>
            count($jobs),

        'applications' =>
            count($applications)
    ];


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,

        'data' => [

            'statistics' =>
                $statistics,

            'users' =>
                $users,

            'jobs' =>
                $jobs,

            'applications' =>
                $applications,

            'categories' =>
                $categories,

            'locations' =>
                $locations,

            'privileges' =>
                $privileges,

            'account_statuses' =>
                $accountStatuses,

            'application_statuses' =>
                $applicationStatuses
        ]
    ]);
}


    /**
     * POST /api/admin/users
     */
    public function createUser(): never
    {
        $this->requireMethod(
            'POST'
        );


        $this->requireAdmin(
            true
        );


        $data =
            $this->body();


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
            preg_replace(
                '/[\s\-\(\)]/',
                '',
                trim(
                    (string)(
                        $data['phone']
                        ?? ''
                    )
                )
            );


        $dob =
            trim(
                (string)(
                    $data['dob']
                    ?? ''
                )
            );


        $education =
            (int)(
                $data['education_level']
                ?? 0
            );


        $shareCode =
            (int)(
                $data['sharecode']
                ?? 0
            );


        $privilege =
            (int)(
                $data['privilege']
                ?? 1
            );


        $accountStatus =
            (int)(
                $data['account_status']
                ?? 1
            );


        $password =
            (string)(
                $data['password']
                ?? ''
            );


        $errors = [];


        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        if (
            strlen($firstName) < 2
            ||
            strlen($firstName) > 50
        ) {

            $errors['first_name'] =
                'First name must contain between 2 and 50 characters.';
        }


        if (
            strlen($lastName) < 2
            ||
            strlen($lastName) > 50
        ) {

            $errors['last_name'] =
                'Last name must contain between 2 and 50 characters.';
        }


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


        if (
            !preg_match(
                '/^\+?[0-9]{7,14}$/',
                $phone
            )
        ) {

            $errors['phone'] =
                'Please enter a valid telephone number.';
        }


        $date =
            DateTimeImmutable::createFromFormat(
                'Y-m-d',
                $dob
            );


        if (
            !$date
            ||
            $date->format('Y-m-d')
                !== $dob
            ||
            $date >
                new DateTimeImmutable(
                    'today'
                )
        ) {

            $errors['dob'] =
                'Please enter a valid date of birth.';
        }


        if (
            !in_array(
                $education,
                [1, 2, 3, 4, 5],
                true
            )
        ) {

            $errors['education_level'] =
                'Please select a valid education level.';
        }


        if (
            !in_array(
                $privilege,
                [1, 2, 3],
                true
            )
        ) {

            $errors['privilege'] =
                'Invalid privilege.';
        }


        if (
            !in_array(
                $accountStatus,
                [1, 2, 3],
                true
            )
        ) {

            $errors['account_status'] =
                'Invalid account status.';
        }


        if (
            strlen($password) < 8
            ||
            !preg_match(
                '/[A-Z]/',
                $password
            )
            ||
            !preg_match(
                '/[a-z]/',
                $password
            )
            ||
            !preg_match(
                '/[0-9]/',
                $password
            )
        ) {

            $errors['password'] =
                'Password must contain at least 8 characters, including an upper-case letter, lower-case letter and number.';
        }


        if (!empty($errors)) {

            $this->error(
                'Please check the submitted information.',
                422,
                $errors
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Email must be unique
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT u_id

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
                'This email address is already registered.',
                409
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Create user
        |--------------------------------------------------------------------------
        */

        $passwordHash =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );


        /*
         * For the current schema u_type
         * mirrors privilege:
         *
         * 1 User
         * 2 Employer
         * 3 Admin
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
                    :type,
                    :privilege,
                    :first_name,
                    :last_name,
                    :email,
                    :password_hash,
                    :phone,
                    NOW(),
                    :account_status,
                    0,
                    :education,
                    :sharecode,
                    :dob
                )
                "
            );


        $statement->execute([
            'type' =>
                $privilege,

            'privilege' =>
                $privilege,

            'first_name' =>
                $firstName,

            'last_name' =>
                $lastName,

            'email' =>
                $email,

            'password_hash' =>
                $passwordHash,

            'phone' =>
                $phone,

            'account_status' =>
                $accountStatus,

            'education' =>
                $education,

            'sharecode' =>
                $shareCode,

            'dob' =>
                $dob
        ]);


        $this->respond(
            [
                'success' => true,

                'message' =>
                    'User created successfully.',

                'data' => [
                    'user_id' =>
                        (int)$this->pdo
                            ->lastInsertId()
                ]
            ],
            201
        );
    }


    /**
     * PATCH /api/admin/users/{id}
     */
    public function updateUser(
        int $userId
    ): never
    {
        $this->requireMethod(
            'PATCH'
        );


        $adminId =
            $this->requireAdmin(
                true
            );


        if ($userId <= 0) {

            $this->error(
                'Invalid user ID.',
                400
            );
        }


        $statement =
            $this->pdo->prepare(
                "
                SELECT u_id

                FROM users_table

                WHERE u_id = :user_id

                LIMIT 1
                "
            );


        $statement->execute([
            'user_id' =>
                $userId
        ]);


        if (
            !$statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $this->error(
                'User not found.',
                404
            );
        }


        $data =
            $this->body();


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
            preg_replace(
                '/[\s\-\(\)]/',
                '',
                trim(
                    (string)(
                        $data['phone']
                        ?? ''
                    )
                )
            );


        $privilege =
            (int)(
                $data['privilege']
                ?? 0
            );


        $accountStatus =
            (int)(
                $data['account_status']
                ?? 0
            );


        $education =
            (int)(
                $data['education_level']
                ?? 0
            );


        $shareCode =
            (int)(
                $data['sharecode']
                ?? 0
            );


        $dob =
            trim(
                (string)(
                    $data['dob']
                    ?? ''
                )
            );


        $errors = [];


        if (
            strlen($firstName) < 2
            ||
            strlen($firstName) > 50
        ) {

            $errors['first_name'] =
                'Invalid first name.';
        }


        if (
            strlen($lastName) < 2
            ||
            strlen($lastName) > 50
        ) {

            $errors['last_name'] =
                'Invalid last name.';
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $errors['email'] =
                'Invalid email address.';
        }


        if (
            !preg_match(
                '/^\+?[0-9]{7,14}$/',
                $phone
            )
        ) {

            $errors['phone'] =
                'Invalid telephone number.';
        }


        if (
            !in_array(
                $privilege,
                [1, 2, 3],
                true
            )
        ) {

            $errors['privilege'] =
                'Invalid privilege.';
        }


        if (
            !in_array(
                $accountStatus,
                [1, 2, 3],
                true
            )
        ) {

            $errors['account_status'] =
                'Invalid account status.';
        }


        if (
            !in_array(
                $education,
                [1, 2, 3, 4, 5],
                true
            )
        ) {

            $errors['education_level'] =
                'Invalid education level.';
        }


        $date =
            DateTimeImmutable::createFromFormat(
                'Y-m-d',
                $dob
            );


        if (
            !$date
            ||
            $date->format('Y-m-d')
                !== $dob
        ) {

            $errors['dob'] =
                'Invalid date of birth.';
        }


        /*
         * Do not let current administrator
         * remove their own Admin access or
         * block themselves accidentally.
         */
        if (
            $userId === $adminId
            &&
            (
                $privilege !== 3
                ||
                $accountStatus !== 1
            )
        ) {

            $this->error(
                'You cannot remove your own administrator access or deactivate your own account.',
                409
            );
        }


        if (!empty($errors)) {

            $this->error(
                'Please check the submitted information.',
                422,
                $errors
            );
        }


        /*
         * Ensure another user does not
         * already use this email.
         */
        $statement =
            $this->pdo->prepare(
                "
                SELECT u_id

                FROM users_table

                WHERE
                    u_email = :email
                    AND u_id <> :user_id

                LIMIT 1
                "
            );


        $statement->execute([
            'email' =>
                $email,

            'user_id' =>
                $userId
        ]);


        if (
            $statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $this->error(
                'This email address is already registered.',
                409
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                UPDATE users_table

                SET
                    u_type = :type,
                    u_privilege = :privilege,
                    u_fname = :first_name,
                    u_lname = :last_name,
                    u_email = :email,
                    u_phone = :phone,
                    u_account_status = :account_status,
                    u_education_lv = :education,
                    u_sharecode = :sharecode,
                    u_dob = :dob

                WHERE
                    u_id = :user_id
                "
            );


        $statement->execute([
            'type' =>
                $privilege,

            'privilege' =>
                $privilege,

            'first_name' =>
                $firstName,

            'last_name' =>
                $lastName,

            'email' =>
                $email,

            'phone' =>
                $phone,

            'account_status' =>
                $accountStatus,

            'education' =>
                $education,

            'sharecode' =>
                $shareCode,

            'dob' =>
                $dob,

            'user_id' =>
                $userId
        ]);


        $this->respond([
            'success' => true,
            'message' =>
                'User updated successfully.'
        ]);
    }


    /**
     * PATCH /api/admin/users/{id}/password
     */
    public function updateUserPassword(
        int $userId
    ): never
    {
        $this->requireMethod(
            'PATCH'
        );


        $this->requireAdmin(
            true
        );


        $data =
            $this->body();


        $password =
            (string)(
                $data['password']
                ?? ''
            );


        if (
            strlen($password) < 8
            ||
            !preg_match(
                '/[A-Z]/',
                $password
            )
            ||
            !preg_match(
                '/[a-z]/',
                $password
            )
            ||
            !preg_match(
                '/[0-9]/',
                $password
            )
        ) {

            $this->error(
                'Password must contain at least 8 characters, including an upper-case letter, lower-case letter and number.',
                422
            );
        }


        $statement =
            $this->pdo->prepare(
                "
                UPDATE users_table

                SET
                    u_password_hash =
                        :password_hash

                WHERE
                    u_id = :user_id
                "
            );


        $statement->execute([
            'password_hash' =>
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),

            'user_id' =>
                $userId
        ]);


        if (
            $statement->rowCount()
            === 0
        ) {

            $check =
                $this->pdo->prepare(
                    "
                    SELECT u_id

                    FROM users_table

                    WHERE u_id = :user_id
                    "
                );


            $check->execute([
                'user_id' =>
                    $userId
            ]);


            if (!$check->fetch()) {

                $this->error(
                    'User not found.',
                    404
                );
            }
        }


        $this->respond([
            'success' => true,

            'message' =>
                'Password changed successfully.'
        ]);
    }


    /**
     * DELETE /api/admin/users/{id}
     */
    public function deleteUser(
        int $userId
    ): never
    {
        $this->requireMethod(
            'DELETE'
        );


        $adminId =
            $this->requireAdmin(
                true
            );


        /*
         * Prevent accidental suicide.
         */
        if (
            $userId === $adminId
        ) {

            $this->error(
                'You cannot delete your own administrator account.',
                409
            );
        }


        $statement =
            $this->pdo->prepare(
                "
                SELECT u_id

                FROM users_table

                WHERE u_id = :user_id

                LIMIT 1
                "
            );


        $statement->execute([
            'user_id' =>
                $userId
        ]);


        if (!$statement->fetch()) {

            $this->error(
                'User not found.',
                404
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Transaction
        |--------------------------------------------------------------------------
        |
        | Current database uses foreign keys without
        | ON DELETE CASCADE, so dependent rows must
        | be removed explicitly.
        |
        */

        $this->pdo
            ->beginTransaction();


        try {

            /*
             * Applications made to jobs owned
             * by this user.
             */
            $statement =
                $this->pdo->prepare(
                    "
                    DELETE ja

                    FROM job_applications ja

                    JOIN jobs_posts jp
                        ON ja.j_id = jp.j_id

                    WHERE
                        jp.u_id = :user_id
                    "
                );


            $statement->execute([
                'user_id' =>
                    $userId
            ]);


            /*
             * Applications made by this user.
             */
            $statement =
                $this->pdo->prepare(
                    "
                    DELETE FROM job_applications

                    WHERE u_id = :user_id
                    "
                );


            $statement->execute([
                'user_id' =>
                    $userId
            ]);


            /*
             * Certifications.
             */
            $statement =
                $this->pdo->prepare(
                    "
                    DELETE FROM certification_table

                    WHERE u_id = :user_id
                    "
                );


            $statement->execute([
                'user_id' =>
                    $userId
            ]);


            /*
             * Jobs owned by user.
             */
            $statement =
                $this->pdo->prepare(
                    "
                    DELETE FROM jobs_posts

                    WHERE u_id = :user_id
                    "
                );


            $statement->execute([
                'user_id' =>
                    $userId
            ]);


            /*
             * Finally delete account.
             */
            $statement =
                $this->pdo->prepare(
                    "
                    DELETE FROM users_table

                    WHERE u_id = :user_id
                    "
                );


            $statement->execute([
                'user_id' =>
                    $userId
            ]);


            $this->pdo
                ->commit();


        } catch (Throwable $exception) {

            if (
                $this->pdo
                    ->inTransaction()
            ) {

                $this->pdo
                    ->rollBack();
            }


            throw $exception;
        }


        $this->respond([
            'success' => true,

            'message' =>
                'User deleted successfully.'
        ]);
    }
    /**
 * POST /api/admin/jobs
 */
public function createJob(): never
{
    $this->requireMethod('POST');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $employerId =
        (int)($data['employer_id'] ?? 0);

    $title =
        trim(
            (string)($data['title'] ?? '')
        );

    $description =
        trim(
            (string)($data['description'] ?? '')
        );

    $locationId =
        (int)($data['location_id'] ?? 0);

    $categoryId =
        (int)($data['category_id'] ?? 0);

    $price =
        (int)($data['price'] ?? 0);

    $available =
        !empty($data['available'])
            ? 1
            : 0;

    $skillsRequired =
        !empty($data['skills_required'])
            ? 1
            : 0;

    $latitude =
        trim(
            (string)(
                $data['latitude']
                ?? ''
            )
        );

    $longitude =
        trim(
            (string)(
                $data['longitude']
                ?? ''
            )
        );


    $errors = [];


    if (
        strlen($title) < 3
        ||
        strlen($title) > 70
    ) {

        $errors['title'] =
            'Job title must contain between 3 and 70 characters.';
    }


    if (
        strlen($description) < 10
        ||
        strlen($description) > 400
    ) {

        $errors['description'] =
            'Job description must contain between 10 and 400 characters.';
    }


    if ($price <= 0) {

        $errors['price'] =
            'Price must be greater than zero.';
    }


    /*
     * Employer must exist and have Employer privilege.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT u_id

            FROM users_table

            WHERE
                u_id = :user_id
                AND u_privilege = 2

            LIMIT 1
            "
        );


    $statement->execute([
        'user_id' =>
            $employerId
    ]);


    if (!$statement->fetch()) {

        $errors['employer_id'] =
            'Please select a valid employer.';
    }


    /*
     * Location.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT l_id
            FROM jobs_locations
            WHERE l_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $locationId
    ]);


    if (!$statement->fetch()) {

        $errors['location_id'] =
            'Please select a valid location.';
    }


    /*
     * Category.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT cat_id
            FROM jobs_categories
            WHERE cat_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $categoryId
    ]);


    if (!$statement->fetch()) {

        $errors['category_id'] =
            'Please select a valid category.';
    }


    if (!empty($errors)) {

        $this->error(
            'Please check the submitted information.',
            422,
            $errors
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            INSERT INTO jobs_posts
            (
                u_id,
                j_title,
                j_descr,
                j_location,
                j_location_latitude,
                j_location_longitude,
                j_price,
                j_available,
                j_skills_required,
                j_category
            )

            VALUES
            (
                :employer_id,
                :title,
                :description,
                :location_id,
                :latitude,
                :longitude,
                :price,
                :available,
                :skills_required,
                :category_id
            )
            "
        );


    $statement->execute([
        'employer_id' =>
            $employerId,

        'title' =>
            $title,

        'description' =>
            $description,

        'location_id' =>
            $locationId,

        'latitude' =>
            $latitude,

        'longitude' =>
            $longitude,

        'price' =>
            $price,

        'available' =>
            $available,

        'skills_required' =>
            $skillsRequired,

        'category_id' =>
            $categoryId
    ]);


    $this->respond(
        [
            'success' => true,

            'message' =>
                'Job created successfully.'
        ],
        201
    );
}
/**
 * PATCH /api/admin/jobs/{id}
 */
public function updateJob(
    int $jobId
): never
{
    $this->requireMethod('PATCH');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $employerId =
        (int)($data['employer_id'] ?? 0);

    $title =
        trim(
            (string)($data['title'] ?? '')
        );

    $description =
        trim(
            (string)($data['description'] ?? '')
        );

    $locationId =
        (int)($data['location_id'] ?? 0);

    $categoryId =
        (int)($data['category_id'] ?? 0);

    $price =
        (int)($data['price'] ?? 0);

    $available =
        !empty($data['available'])
            ? 1
            : 0;

    $skillsRequired =
        !empty($data['skills_required'])
            ? 1
            : 0;

    $latitude =
        trim(
            (string)($data['latitude'] ?? '')
        );

    $longitude =
        trim(
            (string)($data['longitude'] ?? '')
        );


    $statement =
        $this->pdo->prepare(
            "
            SELECT j_id
            FROM jobs_posts
            WHERE j_id = :job_id
            "
        );


    $statement->execute([
        'job_id' =>
            $jobId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Job not found.',
            404
        );
    }


    if (
        strlen($title) < 3
        ||
        strlen($title) > 70
        ||
        strlen($description) < 10
        ||
        strlen($description) > 400
        ||
        $price <= 0
    ) {

        $this->error(
            'Please check the submitted job information.',
            422
        );
    }


    /*
     * Validate employer.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT u_id

            FROM users_table

            WHERE
                u_id = :id
                AND u_privilege = 2
            "
        );


    $statement->execute([
        'id' =>
            $employerId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid employer.',
            422
        );
    }


    /*
     * Validate location.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT l_id
            FROM jobs_locations
            WHERE l_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $locationId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid location.',
            422
        );
    }


    /*
     * Validate category.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT cat_id
            FROM jobs_categories
            WHERE cat_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $categoryId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid category.',
            422
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            UPDATE jobs_posts

            SET
                u_id = :employer_id,
                j_title = :title,
                j_descr = :description,
                j_location = :location_id,
                j_location_latitude = :latitude,
                j_location_longitude = :longitude,
                j_price = :price,
                j_available = :available,
                j_skills_required = :skills_required,
                j_category = :category_id

            WHERE
                j_id = :job_id
            "
        );


    $statement->execute([
        'employer_id' =>
            $employerId,

        'title' =>
            $title,

        'description' =>
            $description,

        'location_id' =>
            $locationId,

        'latitude' =>
            $latitude,

        'longitude' =>
            $longitude,

        'price' =>
            $price,

        'available' =>
            $available,

        'skills_required' =>
            $skillsRequired,

        'category_id' =>
            $categoryId,

        'job_id' =>
            $jobId
    ]);


    $this->respond([
        'success' => true,

        'message' =>
            'Job updated successfully.'
    ]);
}
/**
 * DELETE /api/admin/jobs/{id}
 */
public function deleteJob(
    int $jobId
): never
{
    $this->requireMethod('DELETE');

    $this->requireAdmin(true);


    $this->pdo
        ->beginTransaction();


    try {

        /*
         * Applications reference jobs_posts,
         * so remove them first.
         */
        $statement =
            $this->pdo->prepare(
                "
                DELETE FROM job_applications
                WHERE j_id = :job_id
                "
            );


        $statement->execute([
            'job_id' =>
                $jobId
        ]);


        $statement =
            $this->pdo->prepare(
                "
                DELETE FROM jobs_posts
                WHERE j_id = :job_id
                "
            );


        $statement->execute([
            'job_id' =>
                $jobId
        ]);


        if (
            $statement->rowCount()
            === 0
        ) {

            $this->pdo
                ->rollBack();


            $this->error(
                'Job not found.',
                404
            );
        }


        $this->pdo
            ->commit();


    } catch (Throwable $exception) {

        if (
            $this->pdo
                ->inTransaction()
        ) {

            $this->pdo
                ->rollBack();
        }


        throw $exception;
    }


    $this->respond([
        'success' => true,

        'message' =>
            'Job deleted successfully.'
    ]);
}
/**
 * POST /api/admin/applications
 */
public function createApplication(): never
{
    $this->requireMethod('POST');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $userId =
        (int)($data['user_id'] ?? 0);

    $jobId =
        (int)($data['job_id'] ?? 0);

    $statusId =
        (int)($data['status_id'] ?? 0);


    /*
     * Applicant.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT u_id

            FROM users_table

            WHERE
                u_id = :id
                AND u_privilege = 1
            "
        );


    $statement->execute([
        'id' =>
            $userId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid applicant.',
            422
        );
    }


    /*
     * Job.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT j_id
            FROM jobs_posts
            WHERE j_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $jobId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid job.',
            422
        );
    }


    /*
     * Status.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT status_id

            FROM job_application_status

            WHERE status_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $statusId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid application status.',
            422
        );
    }


    /*
     * Duplicate application.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT j_a_id

            FROM job_applications

            WHERE
                u_id = :user_id
                AND j_id = :job_id

            LIMIT 1
            "
        );


    $statement->execute([
        'user_id' =>
            $userId,

        'job_id' =>
            $jobId
    ]);


    if ($statement->fetch()) {

        $this->error(
            'This user has already applied for this job.',
            409
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            INSERT INTO job_applications
            (
                u_id,
                j_id,
                j_a_status
            )

            VALUES
            (
                :user_id,
                :job_id,
                :status
            )
            "
        );


    $statement->execute([
        'user_id' =>
            $userId,

        'job_id' =>
            $jobId,

        'status' =>
            $statusId
    ]);


    $this->respond(
        [
            'success' => true,

            'message' =>
                'Application created successfully.'
        ],
        201
    );
}


/**
 * PATCH /api/admin/applications/{id}
 */
public function updateApplication(
    int $applicationId
): never
{
    $this->requireMethod('PATCH');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $userId =
        (int)($data['user_id'] ?? 0);

    $jobId =
        (int)($data['job_id'] ?? 0);

    $statusId =
        (int)($data['status_id'] ?? 0);


    /*
     * Application exists.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT j_a_id

            FROM job_applications

            WHERE j_a_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $applicationId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Application not found.',
            404
        );
    }


    /*
     * Applicant exists.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT u_id

            FROM users_table

            WHERE
                u_id = :id
                AND u_privilege = 1
            "
        );


    $statement->execute([
        'id' =>
            $userId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid applicant.',
            422
        );
    }


    /*
     * Job exists.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT j_id

            FROM jobs_posts

            WHERE j_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $jobId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid job.',
            422
        );
    }


    /*
     * Status exists.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT status_id

            FROM job_application_status

            WHERE status_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $statusId
    ]);


    if (!$statement->fetch()) {

        $this->error(
            'Invalid application status.',
            422
        );
    }


    /*
     * Prevent duplicate user/job pair.
     */
    $statement =
        $this->pdo->prepare(
            "
            SELECT j_a_id

            FROM job_applications

            WHERE
                u_id = :user_id
                AND j_id = :job_id
                AND j_a_id <> :application_id

            LIMIT 1
            "
        );


    $statement->execute([
        'user_id' =>
            $userId,

        'job_id' =>
            $jobId,

        'application_id' =>
            $applicationId
    ]);


    if ($statement->fetch()) {

        $this->error(
            'This user already has an application for this job.',
            409
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            UPDATE job_applications

            SET
                u_id = :user_id,
                j_id = :job_id,
                j_a_status = :status

            WHERE
                j_a_id = :application_id
            "
        );


    $statement->execute([
        'user_id' =>
            $userId,

        'job_id' =>
            $jobId,

        'status' =>
            $statusId,

        'application_id' =>
            $applicationId
    ]);


    $this->respond([
        'success' => true,

        'message' =>
            'Application updated successfully.'
    ]);
}


/**
 * DELETE /api/admin/applications/{id}
 */
public function deleteApplication(
    int $applicationId
): never
{
    $this->requireMethod('DELETE');

    $this->requireAdmin(true);


    $statement =
        $this->pdo->prepare(
            "
            DELETE FROM job_applications

            WHERE j_a_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $applicationId
    ]);


    if (
        $statement->rowCount()
        === 0
    ) {

        $this->error(
            'Application not found.',
            404
        );
    }


    $this->respond([
        'success' => true,

        'message' =>
            'Application deleted successfully.'
    ]);
}
/**
 * POST /api/admin/categories
 */
public function createCategory(): never
{
    $this->requireMethod('POST');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $name =
        trim(
            (string)($data['name'] ?? '')
        );


    if (
        strlen($name) < 2
        ||
        strlen($name) > 100
    ) {

        $this->error(
            'Invalid category name.',
            422
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            INSERT INTO jobs_categories
            (
                cat_name
            )

            VALUES
            (
                :name
            )
            "
        );


    $statement->execute([
        'name' =>
            $name
    ]);


    $this->respond(
        [
            'success' => true,

            'message' =>
                'Category created successfully.'
        ],
        201
    );
}


/**
 * PATCH /api/admin/categories/{id}
 */
public function updateCategory(
    int $categoryId
): never
{
    $this->requireMethod('PATCH');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $name =
        trim(
            (string)($data['name'] ?? '')
        );


    if (
        strlen($name) < 2
        ||
        strlen($name) > 100
    ) {

        $this->error(
            'Invalid category name.',
            422
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            UPDATE jobs_categories

            SET cat_name = :name

            WHERE cat_id = :id
            "
        );


    $statement->execute([
        'name' =>
            $name,

        'id' =>
            $categoryId
    ]);


    $this->respond([
        'success' => true,

        'message' =>
            'Category updated successfully.'
    ]);
}


/**
 * DELETE /api/admin/categories/{id}
 */
public function deleteCategory(
    int $categoryId
): never
{
    $this->requireMethod('DELETE');

    $this->requireAdmin(true);


    $statement =
        $this->pdo->prepare(
            "
            SELECT COUNT(*)

            FROM jobs_posts

            WHERE j_category = :id
            "
        );


    $statement->execute([
        'id' =>
            $categoryId
    ]);


    if (
        (int)$statement->fetchColumn()
        > 0
    ) {

        $this->error(
            'This category cannot be deleted because it is used by one or more jobs.',
            409
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            DELETE FROM jobs_categories

            WHERE cat_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $categoryId
    ]);


    if (
        $statement->rowCount()
        === 0
    ) {

        $this->error(
            'Category not found.',
            404
        );
    }


    $this->respond([
        'success' => true,

        'message' =>
            'Category deleted successfully.'
    ]);
}
/**
 * POST /api/admin/locations
 */
public function createLocation(): never
{
    $this->requireMethod('POST');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $name =
        trim(
            (string)($data['name'] ?? '')
        );


    if (
        strlen($name) < 2
        ||
        strlen($name) > 100
    ) {

        $this->error(
            'Invalid location name.',
            422
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            INSERT INTO jobs_locations
            (
                l_name
            )

            VALUES
            (
                :name
            )
            "
        );


    $statement->execute([
        'name' =>
            $name
    ]);


    $this->respond(
        [
            'success' => true,

            'message' =>
                'Location created successfully.'
        ],
        201
    );
}


/**
 * PATCH /api/admin/locations/{id}
 */
public function updateLocation(
    int $locationId
): never
{
    $this->requireMethod('PATCH');

    $this->requireAdmin(true);


    $data =
        $this->body();


    $name =
        trim(
            (string)($data['name'] ?? '')
        );


    if (
        strlen($name) < 2
        ||
        strlen($name) > 100
    ) {

        $this->error(
            'Invalid location name.',
            422
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            UPDATE jobs_locations

            SET l_name = :name

            WHERE l_id = :id
            "
        );


    $statement->execute([
        'name' =>
            $name,

        'id' =>
            $locationId
    ]);


    $this->respond([
        'success' => true,

        'message' =>
            'Location updated successfully.'
    ]);
}


/**
 * DELETE /api/admin/locations/{id}
 */
public function deleteLocation(
    int $locationId
): never
{
    $this->requireMethod('DELETE');

    $this->requireAdmin(true);


    $statement =
        $this->pdo->prepare(
            "
            SELECT COUNT(*)

            FROM jobs_posts

            WHERE j_location = :id
            "
        );


    $statement->execute([
        'id' =>
            $locationId
    ]);


    if (
        (int)$statement->fetchColumn()
        > 0
    ) {

        $this->error(
            'This location cannot be deleted because it is used by one or more jobs.',
            409
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            DELETE FROM jobs_locations

            WHERE l_id = :id
            "
        );


    $statement->execute([
        'id' =>
            $locationId
    ]);


    if (
        $statement->rowCount()
        === 0
    ) {

        $this->error(
            'Location not found.',
            404
        );
    }


    $this->respond([
        'success' => true,

        'message' =>
            'Location deleted successfully.'
    ]);
}
}