<?php

class AuthController
{
    /**
     * Display login page.
     */
    public function login()
    {
        if (!empty($_SESSION['user_id'])) {

            header(
                'Location: /computerproject/jobs'
            );

            exit;
        }


        $this->render(
            'login'
        );
    }


    /**
     * Old registration URL.
     */
    public function register()
    {
        header(
            'Location: /computerproject/register'
        );

        exit;
    }


    /**
     * Logout will be moved to API shortly.
     *
     * For the moment this old handler may remain.
     */
   public function logout()
{
    /*
     *
     * POST /api/auth/logout
     *
     * GET requests must not destroy
     * authentication state.
     */

    header(
        'Location: /computerproject/jobs'
    );

    exit;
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