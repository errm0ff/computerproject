<?php

class EmployerApplicationsApiController extends ApiController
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
     * GET /api/employer/jobs/{id}/applications
     *
     * Return applications for one job
     * belonging to the current employer.
     */
    public function index(
        int $jobId
    ): never
    {
        $this->requireMethod(
            'GET'
        );


        $employerId =
            $this->requireAuthentication();


        /*
         * 2 = Employer
         */
        $this->requirePrivilege(
            2
        );


        if ($jobId <= 0) {

            $this->error(
                'Invalid job ID.',
                400
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Check job ownership
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    j_id,
                    j_title,
                    j_available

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
         * Do not reveal another
         * employer's job.
         */
        if (!$job) {

            $this->error(
                'Job not found.',
                404
            );
        }


        $job['j_id'] =
            (int)$job['j_id'];


        $job['j_available'] =
            (bool)$job['j_available'];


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
                    ja.u_id,
                    ja.j_a_status,
                    ja.j_a_applied_at,

                    jas.status_name,

                    u.u_fname,
                    u.u_lname,
                    u.u_email,
                    u.u_phone,
                    u.u_rating

                FROM job_applications ja

                JOIN users_table u
                    ON ja.u_id = u.u_id

                JOIN job_application_status jas
                    ON ja.j_a_status = jas.status_id

                WHERE
                    ja.j_id = :job_id

                ORDER BY
                    ja.j_a_applied_at DESC,
                    ja.j_a_id DESC
                "
            );


        $statement->execute([
            'job_id' =>
                $jobId
        ]);


        $applications =
            $statement->fetchAll(
                PDO::FETCH_ASSOC
            );


        foreach (
            $applications
            as
            &$application
        ) {

            $application['j_a_id'] =
                (int)$application['j_a_id'];


            $application['u_id'] =
                (int)$application['u_id'];


            $application['j_a_status'] =
                (int)$application['j_a_status'];


            $application['u_rating'] =
                (int)$application['u_rating'];
        }


        unset($application);


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        $this->respond([
            'success' => true,

            'data' => [

                'job' =>
                    $job,

                'applications' =>
                    $applications
            ]
        ]);
    }


    /**
     * PATCH /api/employer/applications/{id}/status
     *
     * Accept or reject an application.
     */
    public function updateStatus(
        int $applicationId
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


        if ($applicationId <= 0) {

            $this->error(
                'Invalid application ID.',
                400
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Request body
        |--------------------------------------------------------------------------
        */

        $data =
            $this->body();


        $status =
            (int)(
                $data['status']
                ?? 0
            );


        /*
         * Employer can currently choose:
         *
         * 2 = Accepted
         * 3 = Rejected
         */
        if (
            !in_array(
                $status,
                [2, 3],
                true
            )
        ) {

            $this->error(
                'Invalid application status.',
                422
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Find application and verify ownership
        |--------------------------------------------------------------------------
        |
        | The application must belong to a job
        | owned by the current employer.
        |
        */

        $statement =
            $this->pdo->prepare(
                "
                SELECT
                    ja.j_a_id,
                    ja.j_id,
                    ja.j_a_status

                FROM job_applications ja

                JOIN jobs_posts jp
                    ON ja.j_id = jp.j_id

                WHERE
                    ja.j_a_id = :application_id
                    AND jp.u_id = :employer_id

                LIMIT 1
                "
            );


        $statement->execute([
            'application_id' =>
                $applicationId,

            'employer_id' =>
                $employerId
        ]);


        $application =
            $statement->fetch(
                PDO::FETCH_ASSOC
            );


        if (!$application) {

            $this->error(
                'Application not found.',
                404
            );
        }


        /*
         * Completed applications cannot
         * be changed back to another status.
         */
        if (
            (int)$application['j_a_status']
            === 4
        ) {

            $this->error(
                'A completed application cannot be changed.',
                409
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Update status
        |--------------------------------------------------------------------------
        */

        $statement =
            $this->pdo->prepare(
                "
                UPDATE job_applications

                SET
                    j_a_status = :status

                WHERE
                    j_a_id = :application_id
                "
            );


        $statement->execute([
            'status' =>
                $status,

            'application_id' =>
                $applicationId
        ]);


        /*
         * Human-readable name.
         */
        $statusName =
            $status === 2
                ? 'Accepted'
                : 'Rejected';


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        $this->respond([
            'success' => true,

            'message' =>
                'Application status updated successfully.',

            'data' => [

                'application_id' =>
                    $applicationId,

                'status_id' =>
                    $status,

                'status_name' =>
                    $statusName
            ]
        ]);
    }
}