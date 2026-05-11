<?php

class BaseController
{
    protected function view($path)
    {
        require BASE_PATH . '/app/Views/' . ltrim($path, '/');
    }
}
