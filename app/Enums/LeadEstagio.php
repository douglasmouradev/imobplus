<?php

namespace App\Enums;

enum LeadEstagio: string
{
    case Novo = 'novo';
    case Contato = 'contato';
    case VisitaAgendada = 'visita_agendada';
    case Proposta = 'proposta';
    case Fechado = 'fechado';
    case Perdido = 'perdido';

    public function label(): string
    {
        return match ($this) {
            self::Novo => 'Novo',
            self::Contato => 'Em contato',
            self::VisitaAgendada => 'Visita agendada',
            self::Proposta => 'Proposta',
            self::Fechado => 'Fechado',
            self::Perdido => 'Perdido',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Novo => 'accent',
            self::Contato => 'warning',
            self::VisitaAgendada => 'accent',
            self::Proposta => 'warning',
            self::Fechado => 'success',
            self::Perdido => 'danger',
        };
    }

    public function columnClass(): string
    {
        return match ($this) {
            self::Novo => 'ui-kanban-col-novo',
            self::Contato => 'ui-kanban-col-contato',
            self::VisitaAgendada => 'ui-kanban-col-visita',
            self::Proposta => 'ui-kanban-col-proposta',
            self::Fechado => 'ui-kanban-col-fechado',
            self::Perdido => 'ui-kanban-col-perdido',
        };
    }
}
