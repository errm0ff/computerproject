<?php

class PagesController
{
    /**
     * About Us page.
     */
    public function about()
    {
        $this->render(
            'about'
        );
    }


    /**
     * Contact Us page.
     */
    public function contact()
    {
        $this->render(
            'contact'
        );
    }


    /**
     * Render view.
     */
    private function render(
        string $view,
        array $data = []
    )
    {
        extract(
            $data
        );


        require
            __DIR__
            . '/../views/'
            . $view
            . '.php';
    }
}