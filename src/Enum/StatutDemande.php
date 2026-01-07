<?php
namespace App\Enum;

enum StatutDemande: string
{
    case EN_ATTENTE = 'EN ATTENTE';
    case VALIDEE = 'VALIDEE';
    case REFUSEE = 'REFUSEE';
}
