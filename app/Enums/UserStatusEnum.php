<?php

namespace App\Enums;

enum UserStatusEnum: string
{
    case ACTIVO = 'ACTIVO';
    case INACTIVO = 'INACTIVO';
    case PENDIENTE = 'PENDIENTE';
}
