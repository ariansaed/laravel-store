<?php

namespace App\Enums;

enum UserStatus:string
{
    case active = 'active';
    case banned = 'banned';
    case verified = 'verified';
    case unverified = 'unverified';
}
