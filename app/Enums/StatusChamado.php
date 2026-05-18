<?php

namespace App\Enums;
enum StatusChamado: string
{
    case ABERTO = 'aberto';
    case EM_ANDAMENTO = 'em_andamento';
    case FECHADO = 'fechado';
}