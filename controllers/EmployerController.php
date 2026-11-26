<?php

class EmployerController
{
    /**
     * Employer dashboard.
     */
    public function index()
    {
        /*
         * Must be logged in.
         */
        if (
            empty(
                $_SESSION['user_id']
            )
        ) {

            header(
                'Location: /computerproject/auth/login'
            );

            exit;
        }


        /*
         * Must be Employer.
         *
         * 2 = Employer
         */
        if (
            (int)(
                $_SESSION['user_privilege']
                ?? 0
            )
            !== 2
        ) {

            http_response_code(
                403
            );


            echo
                'You do not have permission '
                .
                'to access this page.';


            return;
        }


        $this->render(
            'employer'
        );
    }

    /**
 * Create Job page.
 */
public function create()
{
    /*
     * User must be logged in.
     */
    if (
        empty(
            $_SESSION['user_id']
        )
    ) {

        header(
            'Location: /computerproject/auth/login'
        );

        exit;
    }


    /*
     * Employer only.
     *
     * 2 = Employer
     */
    if (
        (int)(
            $_SESSION['user_privilege']
            ?? 0
        )
        !== 2
    ) {

        http_response_code(
            403
        );


        echo
            'You do not have permission '
            .
            'to access this page.';


        return;
    }


    $this->render(
        'employer-create'
    );
}/**
 * Edit Job page.
 */
public function edit($id)
{
    /*
     * Authentication
     */
    if (
        empty(
            $_SESSION['user_id']
        )
    ) {

        header(
            'Location: /computerproject/auth/login'
        );

        exit;
    }


    /*
     * Employer only.
     */
    if (
        (int)(
            $_SESSION['user_privilege']
            ?? 0
        )
        !== 2
    ) {

        http_response_code(
            403
        );


        echo
            'You do not have permission '
            .
            'to access this page.';


        return;
    }


    /*
     * Validate URL ID.
     */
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

        http_response_code(
            404
        );


        echo
            'Job not found.';


        return;
    }


    $this->render(
        'employer-edit',
        [
            'jobId' =>
                $jobId
        ]
    );
}
/**
 * Applicants page.
 */
public function applicants($id)
{
    /*
     * Authentication.
     */
    if (
        empty(
            $_SESSION['user_id']
        )
    ) {

        header(
            'Location: /computerproject/auth/login'
        );

        exit;
    }


    /*
     * Employer only.
     */
    if (
        (int)(
            $_SESSION['user_privilege']
            ?? 0
        )
        !== 2
    ) {

        http_response_code(
            403
        );


        echo
            'You do not have permission '
            .
            'to access this page.';


        return;
    }


    /*
     * Validate job ID.
     */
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

        http_response_code(
            404
        );


        echo
            'Job not found.';


        return;
    }


    $this->render(
        'employer-applicants',
        [
            'jobId' =>
                $jobId
        ]
    );
}
    private function render(
        $view,
        $data = []
    ) {

        extract($data);


        require
            __DIR__
            . '/../views/'
            . $view
            . '.php';
    }
}