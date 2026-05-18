<?php

namespace App\Enums;

enum Solicitacao
{
    case SUPORTE_TECNICO = 'suporte_tecnico';
    case FINANCEIRO = 'financeiro';
    case CONSULTORIA = 'consultoria';
    case ERRO_SISTEMA = 'erro_sistema';
    case OUTROS = 'outros';
}
