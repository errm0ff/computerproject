<?php

class EmployerJobsApiController extends ApiController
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
     * GET /api/employer/jobs
     *
     * Return jobs created by
     * the currently authenticated employer.
     */
    public function index(): never
    {
        /*
        |--------------------------------------------------------------------------
        | HTTP method
        |--------------------------------------------------------------------------
        */

        $this->requireMethod(
            'GET'
        );


        /*
        |--------------------------------------------------------------------------
        | Authentication
        |--------------------------------------------------------------------------
        */

        $employerId =
            $this->requireAuthentication();


        /*
         * 2 = Employer
         */
        $this->requirePrivilege(
            2
        );


        /*
        |--------------------------------------------------------------------------
        | Load employer jobs
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    jp.j_id,
                    jp.j_post_date,
                    jp.j_title,
                    jp.j_descr,
                    jp.j_price,
                    jp.j_available,
                    jp.j_skills_required,

                    jl.l_name
                        AS location_name,

                    jc.cat_name
                        AS category_name,

                    (
                        SELECT COUNT(*)

                        FROM job_applications ja

                        WHERE
                            ja.j_id = jp.j_id
                    )
                        AS applications_count

                FROM jobs_posts jp

                JOIN jobs_locations jl
                    ON jp.j_location = jl.l_id

                JOIN jobs_categories jc
                    ON jp.j_category = jc.cat_id

                WHERE
                    jp.u_id = :employer_id

                ORDER BY
                    jp.j_post_date DESC,
                    jp.j_id DESC
                "
            );


        $statement->execute([
            'employer_id' =>
                $employerId
        ]);


        $jobs =
            $statement->fetchAll(
                PDO::FETCH_ASSOC
            );


        /*
        |--------------------------------------------------------------------------
        | Convert database values
        |--------------------------------------------------------------------------
        */

        foreach (
            $jobs
            as
            &$job
        ) {

            $job['j_id'] =
                (int)$job['j_id'];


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
        | Response
        |--------------------------------------------------------------------------
        */

        $this->respond([
            'success' => true,
            'data' => $jobs
        ]);
    }
    /**
 * GET /api/employer/job-options
 *
 * Return categories and locations
 * required by the Create Job form.
 */
public function options(): never
{
    $this->requireMethod(
        'GET'
    );


    /*
     * Employer must be authenticated.
     */
    $this->requireAuthentication();


    /*
     * 2 = Employer
     */
    $this->requirePrivilege(
        2
    );


    /*
    |--------------------------------------------------------------------------
    | Locations
    |--------------------------------------------------------------------------
    */

    $locationStatement =
        $this->pdo->query(
            "
            SELECT
                l_id,
                l_name

            FROM jobs_locations

            ORDER BY l_name ASC
            "
        );


    $locations =
        $locationStatement->fetchAll(
            PDO::FETCH_ASSOC
        );


    foreach (
        $locations
        as
        &$location
    ) {

        $location['l_id'] =
            (int)$location['l_id'];
    }


    unset($location);


    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    $categoryStatement =
        $this->pdo->query(
            "
            SELECT
                cat_id,
                cat_name

            FROM jobs_categories

            ORDER BY cat_name ASC
            "
        );


    $categories =
        $categoryStatement->fetchAll(
            PDO::FETCH_ASSOC
        );


    foreach (
        $categories
        as
        &$category
    ) {

        $category['cat_id'] =
            (int)$category['cat_id'];
    }


    unset($category);


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,

        'data' => [
            'locations' => $locations,
            'categories' => $categories
        ]
    ]);
}
/**
 * POST /api/employer/jobs
 *
 * Create a new job belonging to
 * the currently authenticated employer.
 */
public function store(): never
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
    | Authentication and authorisation
    |--------------------------------------------------------------------------
    */

    $employerId =
        $this->requireAuthentication();


    /*
     * 2 = Employer
     */
    $this->requirePrivilege(
        2
    );


    /*
    |--------------------------------------------------------------------------
    | CSRF
    |--------------------------------------------------------------------------
    */

    $this->requireCsrf();


    /*
    |--------------------------------------------------------------------------
    | Request body
    |--------------------------------------------------------------------------
    */

    $data =
        $this->body();


    $title =
        trim(
            (string)(
                $data['title']
                ?? ''
            )
        );


    $description =
        trim(
            (string)(
                $data['description']
                ?? ''
            )
        );


    $locationId =
        (int)(
            $data['location_id']
            ?? 0
        );


    $categoryId =
        (int)(
            $data['category_id']
            ?? 0
        );


    $price =
        (int)(
            $data['price']
            ?? 0
        );


    $skillsRequired =
        !empty(
            $data['skills_required']
        )
            ? 1
            : 0;


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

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


    if ($locationId <= 0) {

        $errors['location_id'] =
            'Please select a location.';
    }


    if ($categoryId <= 0) {

        $errors['category_id'] =
            'Please select a category.';
    }


    /*
    |--------------------------------------------------------------------------
    | Check location exists
    |--------------------------------------------------------------------------
    */

    if ($locationId > 0) {

        $statement =
            $this->pdo->prepare(
                "
                SELECT l_id

                FROM jobs_locations

                WHERE l_id = :location_id

                LIMIT 1
                "
            );


        $statement->execute([
            'location_id' =>
                $locationId
        ]);


        if (
            !$statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $errors['location_id'] =
                'The selected location is invalid.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Check category exists
    |--------------------------------------------------------------------------
    */

    if ($categoryId > 0) {

        $statement =
            $this->pdo->prepare(
                "
                SELECT cat_id

                FROM jobs_categories

                WHERE cat_id = :category_id

                LIMIT 1
                "
            );


        $statement->execute([
            'category_id' =>
                $categoryId
        ]);


        if (
            !$statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $errors['category_id'] =
                'The selected category is invalid.';
        }
    }


    /*
     * Return all validation errors together.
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
    | Create job
    |--------------------------------------------------------------------------
    |
    | Coordinates are currently stored as empty strings.
    |
    | We will deal with proper coordinates/geocoding
    | separately when the location system is improved.
    |
    */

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
                '',
                '',
                :price,
                1,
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

        'price' =>
            $price,

        'skills_required' =>
            $skillsRequired,

        'category_id' =>
            $categoryId
    ]);


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $jobId =
        (int)$this->pdo
            ->lastInsertId();


    $this->respond(
        [
            'success' => true,

            'message' =>
                'Job created successfully.',

            'data' => [
                'job_id' =>
                    $jobId
            ],

            'redirect' =>
                '/computerproject/employer'
        ],
        201
    );
}
/**
 * GET /api/employer/jobs/{id}
 *
 * Return one job belonging to
 * the current employer.
 */
public function show(int $jobId): never
{
    $this->requireMethod('GET');


    $employerId =
        $this->requireAuthentication();


    /*
     * 2 = Employer
     */
    $this->requirePrivilege(2);


    if ($jobId <= 0) {

        $this->error(
            'Invalid job ID.',
            400
        );
    }


    $statement =
        $this->pdo->prepare(
            "
            SELECT
                j_id,
                j_post_date,
                j_title,
                j_descr,
                j_location,
                j_price,
                j_available,
                j_skills_required,
                j_category

            FROM jobs_posts

            WHERE
                j_id = :job_id
                AND u_id = :employer_id

            LIMIT 1
            "
        );


    $statement->execute([
        'job_id' =>
            $jobId,

        'employer_id' =>
            $employerId
    ]);


    $job =
        $statement->fetch(
            PDO::FETCH_ASSOC
        );


    /*
     * We return 404 even if the job exists
     * but belongs to another employer.
     */
    if (!$job) {

        $this->error(
            'Job not found.',
            404
        );
    }


    $job['j_id'] =
        (int)$job['j_id'];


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


    $this->respond([
        'success' => true,
        'data' => $job
    ]);
}
/**
 * PUT /api/employer/jobs/{id}
 *
 * Update an existing job belonging
 * to the current employer.
 */
public function update(int $jobId): never
{
    $this->requireMethod('PUT');


    $employerId =
        $this->requireAuthentication();


    $this->requirePrivilege(2);


    $this->requireCsrf();


    if ($jobId <= 0) {

        $this->error(
            'Invalid job ID.',
            400
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Make sure the job belongs to employer
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->prepare(
            "
            SELECT j_id

            FROM jobs_posts

            WHERE
                j_id = :job_id
                AND u_id = :employer_id

            LIMIT 1
            "
        );


    $statement->execute([
        'job_id' =>
            $jobId,

        'employer_id' =>
            $employerId
    ]);


    if (
        !$statement->fetch(
            PDO::FETCH_ASSOC
        )
    ) {

        $this->error(
            'Job not found.',
            404
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Request body
    |--------------------------------------------------------------------------
    */

    $data =
        $this->body();


    $title =
        trim(
            (string)(
                $data['title']
                ?? ''
            )
        );


    $description =
        trim(
            (string)(
                $data['description']
                ?? ''
            )
        );


    $locationId =
        (int)(
            $data['location_id']
            ?? 0
        );


    $categoryId =
        (int)(
            $data['category_id']
            ?? 0
        );


    $price =
        (int)(
            $data['price']
            ?? 0
        );


    $skillsRequired =
        !empty(
            $data['skills_required']
        )
            ? 1
            : 0;


    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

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


    if ($locationId <= 0) {

        $errors['location_id'] =
            'Please select a location.';
    }


    if ($categoryId <= 0) {

        $errors['category_id'] =
            'Please select a category.';
    }


    /*
    |--------------------------------------------------------------------------
    | Validate location
    |--------------------------------------------------------------------------
    */

    if ($locationId > 0) {

        $statement =
            $this->pdo->prepare(
                "
                SELECT l_id

                FROM jobs_locations

                WHERE l_id = :location_id

                LIMIT 1
                "
            );


        $statement->execute([
            'location_id' =>
                $locationId
        ]);


        if (
            !$statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $errors['location_id'] =
                'The selected location is invalid.';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Validate category
    |--------------------------------------------------------------------------
    */

    if ($categoryId > 0) {

        $statement =
            $this->pdo->prepare(
                "
                SELECT cat_id

                FROM jobs_categories

                WHERE cat_id = :category_id

                LIMIT 1
                "
            );


        $statement->execute([
            'category_id' =>
                $categoryId
        ]);


        if (
            !$statement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $errors['category_id'] =
                'The selected category is invalid.';
        }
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
    | Update job
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->prepare(
            "
            UPDATE jobs_posts

            SET
                j_title = :title,
                j_descr = :description,
                j_location = :location_id,
                j_price = :price,
                j_skills_required = :skills_required,
                j_category = :category_id

            WHERE
                j_id = :job_id
                AND u_id = :employer_id
            "
        );


    $statement->execute([
        'title' =>
            $title,

        'description' =>
            $description,

        'location_id' =>
            $locationId,

        'price' =>
            $price,

        'skills_required' =>
            $skillsRequired,

        'category_id' =>
            $categoryId,

        'job_id' =>
            $jobId,

        'employer_id' =>
            $employerId
    ]);


    $this->respond([
        'success' => true,

        'message' =>
            'Job updated successfully.',

        'data' => [
            'job_id' =>
                $jobId
        ]
    ]);
}
/**
 * PATCH /api/employer/jobs/{id}/status
 *
 * Open or close an employer's job.
 */
public function updateStatus(
    int $jobId
): never
{
    $this->requireMethod(
        'PATCH'
    );


    $employerId =
        $this->requireAuthentication();


    $this->requirePrivilege(
        2
    );


    $this->requireCsrf();


    $data =
        $this->body();


    /*
     * We require a real JSON boolean:
     *
     * true  = open
     * false = closed
     */
    if (
        !array_key_exists(
            'available',
            $data
        )
        ||
        !is_bool(
            $data['available']
        )
    ) {

        $this->error(
            'Invalid availability value.',
            422
        );
    }


    $available =
        $data['available']
            ? 1
            : 0;


    /*
    |--------------------------------------------------------------------------
    | Update only employer's own job
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->prepare(
            "
            UPDATE jobs_posts

            SET
                j_available = :available

            WHERE
                j_id = :job_id
                AND u_id = :employer_id
            "
        );


    $statement->execute([
        'available' =>
            $available,

        'job_id' =>
            $jobId,

        'employer_id' =>
            $employerId
    ]);


    /*
     * No matching job.
     */
    if (
        $statement->rowCount() === 0
    ) {

        /*
         * rowCount() may also be 0 if the value
         * was already identical, so check ownership.
         */

        $checkStatement =
            $this->pdo->prepare(
                "
                SELECT j_id

                FROM jobs_posts

                WHERE
                    j_id = :job_id
                    AND u_id = :employer_id

                LIMIT 1
                "
            );


        $checkStatement->execute([
            'job_id' =>
                $jobId,

            'employer_id' =>
                $employerId
        ]);


        if (
            !$checkStatement->fetch(
                PDO::FETCH_ASSOC
            )
        ) {

            $this->error(
                'Job not found.',
                404
            );
        }
    }


    $this->respond([
        'success' => true,

        'message' =>
            $available
                ? 'Job reopened successfully.'
                : 'Job closed successfully.',

        'data' => [
            'job_id' =>
                $jobId,

            'available' =>
                (bool)$available
        ]
    ]);
}
}