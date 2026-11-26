<?php

class JobsController
{
    /**
     * Jobs list page.
     */
    public function index()
    {
        $this->render(
            'jobs'
        );
    }


    /**
     * Individual job page.
     *
     * Example:
     *
     * /jobs/details/3
     */
    public function details($id)
    {
        $jobId =
            filter_var(
                $id,
                FILTER_VALIDATE_INT
            );


        if (
            $jobId === false
            ||
            $jobId <= 0
        ) {

            http_response_code(404);

            echo 'Job not found.';

            return;
        }


        $this->render(
            'job',
            [
                'jobId' => $jobId
            ]
        );
    }


    private function render(
        $view,
        $data = []
    ) {

        extract($data);


        require __DIR__
            . '/../views/'
            . $view
            . '.php';
    }
}