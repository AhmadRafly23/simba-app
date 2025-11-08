<?php

if (!function_exists('hasRole')) {
    function hasRole($roles)
    {
        $userRole = session()->get('user_role');

        if (is_array($roles)) {
            return in_array($userRole, $roles);
        }

        return $userRole == $roles;
    }
}
