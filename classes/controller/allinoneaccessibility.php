<?php
namespace AllinOneAccessibility;

class Controller_AllinOneAccessibility extends \Controller
{
    public function action_index()
    {
        return \View::forge('allinoneaccessibility::allinoneaccessibility/index');
    }
}
