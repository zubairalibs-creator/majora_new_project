<?php

if (!function_exists('userHasRole')) {
    function userHasRole($roleName): bool
    {
        return auth()->check() && auth()->user()->hasRole($roleName);
    }
}

if (!function_exists('arabic_number')) {
    /**
     * Convert Western digits to Arabic-Indic digits
     *
     * @param int|float|string $number
     * @return string
     */
    function arabic_number($number) {
        $western = ['0','1','2','3','4','5','6','7','8','9'];
        $arabic  = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
        return str_replace($western, $arabic, (string)$number);
    }
}

?>