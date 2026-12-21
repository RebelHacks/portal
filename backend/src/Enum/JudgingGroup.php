<?php

namespace App\Enum;

// Teams are judged in two halves: group A before lunch, group B after.
enum JudgingGroup: string
{
    case A = 'a';
    case B = 'b';
}
