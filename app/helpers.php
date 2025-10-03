<?php

    if (!function_exists('userHasRole')) {
        function userHasRole($roleName): bool
        {
            return auth()->check() && auth()->user()->hasRole($roleName);
        }
    }

?>