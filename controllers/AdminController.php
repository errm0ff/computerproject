<?php

class AdminController
{
    public function index()
    {
        /*
         * Login required.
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
         * Admin only.
         *
         * 3 = Admin
         */
        if (
            (int)(
                $_SESSION['user_privilege']
                ?? 0
            )
            !== 3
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


        require
            __DIR__
            . '/../views/admin.php';
    }
}