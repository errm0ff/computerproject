<?php

class ApplicationsController
{
    /**
     * My Applications page.
     */
    public function index()
    {
        /*
         * User must be authenticated.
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
         * Only normal users can access
         * My Applications.
         */
        if (
            (int)(
                $_SESSION['user_privilege']
                ?? 0
            )
            !== 1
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
            'applications'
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

