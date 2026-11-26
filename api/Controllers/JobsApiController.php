<?php

class JobsApiController extends ApiController {

    private PDO $pdo;

    public function __construct() {
        /*
         * For the first migration stage we reuse
         * the existing database connection class.
         *
         * Later we can move the database connection
         * to a dedicated configuration layer.
         */
        require_once __DIR__
                . '/../../controllers/DBController.php';

        $database = new DBController();

        $this->pdo = $database->getConnection();
    }

    /**
     * GET /api/jobs
     *
     * Return all currently available jobs.
     */
    public function index(): never {
        $this->requireMethod('GET');

        $statement = $this->pdo->prepare(
                "
                SELECT
                    jp.j_id,
                    jp.j_title,
                    jp.j_descr,
                    jp.j_price,
                    jp.j_skills_required,
                    jp.j_post_date,

                    jl.l_name
                        AS location_name,

                    jc.cat_name
                        AS category_name

                FROM jobs_posts jp

                JOIN jobs_locations jl
                    ON jp.j_location = jl.l_id

                JOIN jobs_categories jc
                    ON jp.j_category = jc.cat_id

                WHERE jp.j_available = 1

                ORDER BY
                    jp.j_post_date DESC
                "
        );

        $statement->execute();

        $jobs = $statement->fetchAll(
                PDO::FETCH_ASSOC
        );

        /*
         * PDO usually returns numeric database values
         * as strings.
         *
         * Convert them to suitable JSON types.
         */
        foreach ($jobs as &$job) {

            $job['j_id'] = (int) $job['j_id'];

            $job['j_price'] = (int) $job['j_price'];

            $job['j_skills_required'] = (bool) $job['j_skills_required'];
        }

        unset($job);

        $this->respond([
            'success' => true,
            'data' => $jobs
        ]);
    }

    /**
     * GET /api/jobs/{id}
     *
     * Return one available job.
     */
    public function show(int $jobId): never {
        $this->requireMethod('GET');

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

        $statement = $this->pdo->prepare(
                "
            SELECT
                jp.j_id,
                jp.u_id,
                jp.j_post_date,
                jp.j_title,
                jp.j_descr,
                jp.j_price,
                jp.j_available,
                jp.j_skills_required,
                jp.j_location_latitude,
                jp.j_location_longitude,

                jl.l_name
                    AS location_name,

                jc.cat_name
                    AS category_name,

                u.u_fname
                    AS employer_first_name,

                u.u_lname
                    AS employer_last_name

            FROM jobs_posts jp

            JOIN jobs_locations jl
                ON jp.j_location = jl.l_id

            JOIN jobs_categories jc
                ON jp.j_category = jc.cat_id

            JOIN users_table u
                ON jp.u_id = u.u_id

            WHERE
                jp.j_id = :job_id

                AND jp.j_available = 1

            LIMIT 1
            "
        );

        $statement->execute([
            'job_id' => $jobId
        ]);

        $job = $statement->fetch(
                PDO::FETCH_ASSOC
        );

        /*
          |--------------------------------------------------------------------------
          | Job not found
          |--------------------------------------------------------------------------
         */

        if (!$job) {

            $this->error(
                    'Job not found.',
                    404
            );
        }


        /*
          |--------------------------------------------------------------------------
          | Convert database values to proper JSON types
          |--------------------------------------------------------------------------
         */

        $job['j_id'] = (int) $job['j_id'];

        $job['u_id'] = (int) $job['u_id'];

        $job['j_price'] = (int) $job['j_price'];

        $job['j_available'] = (bool) $job['j_available'];

        $job['j_skills_required'] = (bool) $job['j_skills_required'];

        /*
          |--------------------------------------------------------------------------
          | Response
          |--------------------------------------------------------------------------
         */

        $this->respond([
            'success' => true,
            'data' => $job
        ]);
    }

}
