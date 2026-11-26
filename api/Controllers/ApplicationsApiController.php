<?php

class ApplicationsApiController
    extends ApiController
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
     * POST /api/jobs/{id}/apply
     */
    public function apply(
        int $jobId
    ): never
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

        $userId =
            $this->requireAuthentication();


        /*
         * Only ordinary job-seeker accounts
         * may apply for jobs.
         *
         * 1 = User
         */
        $this->requirePrivilege(
            1
        );


        /*
        |--------------------------------------------------------------------------
        | CSRF protection
        |--------------------------------------------------------------------------
        */

        $this->requireCsrf();


        /*
        |--------------------------------------------------------------------------
        | Validate job ID
        |--------------------------------------------------------------------------
        */

        if ($jobId <= 0) {

            $this->error(
                'Invalid job ID.',
                400
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Find job
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    j_id,
                    j_available

                FROM jobs_posts

                WHERE j_id = :job_id

                LIMIT 1
                "
            );


        $statement->execute([
            'job_id' => $jobId
        ]);


        $job =
            $statement->fetch(
                PDO::FETCH_ASSOC
            );


        /*
         * Job does not exist.
         */
        if (!$job) {

            $this->error(
                'Job not found.',
                404
            );
        }


        /*
         * Job exists but is no longer accepting applications.
         */
        if (
            (int)$job['j_available']
            !== 1
        ) {

            $this->error(
                'This job is no longer available.',
                409
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Check for existing application
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    j_a_id

                FROM job_applications

                WHERE
                    u_id = :user_id

                    AND j_id = :job_id

                LIMIT 1
                "
            );


        $statement->execute([
            'user_id' => $userId,
            'job_id' => $jobId
        ]);


        $existingApplication =
            $statement->fetch(
                PDO::FETCH_ASSOC
            );


        if ($existingApplication) {

            $this->error(
                'You have already applied for this job.',
                409
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Create application
        |--------------------------------------------------------------------------
        |
        | j_a_status = 1
        |
        | 1 = Applied
        |
        | j_a_applied_at is automatically created
        | by the database.
        |
        */

        try {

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
                        1
                    )
                    "
                );


            $statement->execute([
                'user_id' => $userId,
                'job_id' => $jobId
            ]);


        } catch (PDOException $exception) {

            /*
             * MariaDB duplicate key error.
             *
             * This can happen if two requests
             * are submitted almost simultaneously.
             */
            if (
                isset(
                    $exception->errorInfo[1]
                )
                &&
                (int)$exception->errorInfo[1]
                    === 1062
            ) {

                $this->error(
                    'You have already applied for this job.',
                    409
                );
            }


            /*
             * Let api/index.php handle
             * unexpected database errors.
             */
            throw $exception;
        }


        /*
        |--------------------------------------------------------------------------
        | Successful response
        |--------------------------------------------------------------------------
        */

        $applicationId =
            (int)$this->pdo
                ->lastInsertId();


        $this->respond(
            [
                'success' => true,

                'message' =>
                    'Application submitted successfully.',

                'data' => [

                    'application_id' =>
                        $applicationId,

                    'job_id' =>
                        $jobId,

                    'status' =>
                        'Applied'
                ]
            ],
            201
        );
    }
   /**
 * GET /api/applications/me
 *
 * Return all applications belonging
 * to the currently authenticated user.
 */
public function mine(): never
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

    $userId =
        $this->requireAuthentication();


    /*
     * Only normal job seekers have
     * personal job applications.
     *
     * 1 = User
     */
    $this->requirePrivilege(
        1
    );


    /*
    |--------------------------------------------------------------------------
    | Load applications
    |--------------------------------------------------------------------------
    */

    $statement =
        $this->pdo->prepare(
            "
            SELECT
                ja.j_a_id,
                ja.j_id,
                ja.j_a_status,
                ja.j_a_applied_at,

                jp.j_title,
                jp.j_descr,
                jp.j_price,
                jp.j_available,

                jl.l_name
                    AS location_name,

                jc.cat_name
                    AS category_name,

                jas.status_name,

                employer.u_fname
                    AS employer_first_name,

                employer.u_lname
                    AS employer_last_name

            FROM job_applications ja

            JOIN jobs_posts jp
                ON ja.j_id = jp.j_id

            JOIN jobs_locations jl
                ON jp.j_location = jl.l_id

            JOIN jobs_categories jc
                ON jp.j_category = jc.cat_id

            JOIN job_application_status jas
                ON ja.j_a_status = jas.status_id

            JOIN users_table employer
                ON jp.u_id = employer.u_id

            WHERE ja.u_id = :user_id

            ORDER BY
                ja.j_a_applied_at DESC,
                ja.j_a_id DESC
            "
        );


    $statement->execute([
        'user_id' => $userId
    ]);


    $applications =
        $statement->fetchAll(
            PDO::FETCH_ASSOC
        );


    /*
    |--------------------------------------------------------------------------
    | Convert database values
    |--------------------------------------------------------------------------
    */

    foreach (
        $applications
        as
        &$application
    ) {

        $application['j_a_id'] =
            (int)$application['j_a_id'];


        $application['j_id'] =
            (int)$application['j_id'];


        $application['j_a_status'] =
            (int)$application['j_a_status'];


        $application['j_price'] =
            (int)$application['j_price'];


        $application['j_available'] =
            (bool)$application['j_available'];
    }


    unset($application);


    /*
    |--------------------------------------------------------------------------
    | Response
    |--------------------------------------------------------------------------
    */

    $this->respond([
        'success' => true,
        'data' => $applications
    ]);
} 
}