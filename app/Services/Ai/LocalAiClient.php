<?php

namespace App\Services\Ai;

class LocalAiClient
{
    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $system = $this->findMessage($messages, 'system');
        $user = $this->findMessage($messages, 'user', fromEnd: true);

        if ($system && str_contains($system, 'JSON válido')) {
            return $this->leadSuggestionJson($user ?? '');
        }

        if ($system && str_contains($system, 'redator')) {
            return $this->imovelDescription($user ?? '');
        }

        return $this->generalReply($user ?? '');
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     */
    private function findMessage(array $messages, string $role, bool $fromEnd = false): ?string
    {
        $list = $fromEnd ? array_reverse($messages) : $messages;

        foreach ($list as $message) {
            if (($message['role'] ?? '') === $role) {
                return $message['content'] ?? null;
            }
        }

        return null;
    }

    private function generalReply(string $question): string
    {
        $q = mb_strtolower($question);

        if (str_contains($q, 'publicar') || str_contains($q, 'cadastrar') || str_contains($q, 'imóvel') || str_contains($q, 'imovel')) {
            return "Para publicar um imóvel no Imob+:\n\n"
                ."1. Acesse **Imóveis → Novo imóvel**\n"
                ."2. Preencha título, tipo, valor, endereço e fotos\n"
                ."3. Use **Gerar descrição com IA** se quiser ajuda no texto\n"
                ."4. Marque **Publicar no site** e salve\n\n"
                .'O anúncio aparecerá no site público e no feed XML para portais.';
        }

        if (str_contains($q, 'lead') || str_contains($q, 'converter') || str_contains($q, 'funil') || str_contains($q, 'kanban')) {
            return "Dicas para converter leads:\n\n"
                ."• Responda em até 1 hora — leads do site esfriam rápido\n"
                ."• Use o kanban em **Leads** para mover estágios (Novo → Contato → Visita)\n"
                ."• Na ficha do lead, clique em **Analisar lead com IA** para mensagem sugerida\n"
                ."• Agende visita assim que houver interesse real\n"
                .'• Registre cada contato em **Registrar interação** para não perder histórico';
        }

        if (str_contains($q, 'visita') || str_contains($q, 'agenda')) {
            return "Para visitas no Imob+:\n\n"
                ."1. Abra o lead e clique em **Agendar visita**\n"
                ."2. Escolha imóvel, data/hora e corretor\n"
                ."3. Na ficha da visita, exporte **.ics** para o calendário\n\n"
                .'Lembretes automáticos são enviados ao corretor antes da visita.';
        }

        if (str_contains($q, 'relatório') || str_contains($q, 'relatorio') || str_contains($q, 'export')) {
            return 'Em **Relatórios** você vê métricas de imóveis e leads, e pode exportar CSV para planilhas. '
                .'Use **Atividade** para auditoria de ações da equipe.';
        }

        if (str_contains($q, 'plano') || str_contains($q, 'assinatura') || str_contains($q, 'limite')) {
            return 'Limites de imóveis e usuários dependem do seu plano. '
                .'Veja alertas na **Visão geral** ou acesse **Assinatura** para upgrade. '
                .'O assistente de IA está disponível em todos os planos.';
        }

        return "Sou o assistente Imob+ (modo demonstração local). Posso ajudar com:\n\n"
            ."• Cadastro e publicação de imóveis\n"
            ."• Gestão de leads e visitas\n"
            ."• Relatórios e boas práticas de vendas\n\n"
            .'Pergunte algo específico ou use os atalhos abaixo. '
            .'Para respostas com GPT, configure `IMOBPLUS_OPENAI_API_KEY` no `.env`.';
    }

    private function imovelDescription(string $prompt): string
    {
        preg_match('/Título:\s*(.+)/i', $prompt, $titulo);
        preg_match('/Tipo:\s*(.+)/i', $prompt, $tipo);
        preg_match('/Cidade:\s*(.+)/i', $prompt, $cidade);
        preg_match('/Bairro:\s*(.+)/i', $prompt, $bairro);
        preg_match('/Quartos:\s*(\d+)/i', $prompt, $quartos);
        preg_match('/Área m²:\s*([\d.,]+)/i', $prompt, $area);

        $t = trim($titulo[1] ?? 'Este imóvel');
        $tipoLabel = trim($tipo[1] ?? 'imóvel');
        $cidadeLabel = trim($cidade[1] ?? '');
        $bairroLabel = trim($bairro[1] ?? '');
        $qtdQuartos = $quartos[1] ?? null;
        $areaLabel = $area[1] ?? null;

        $local = trim($bairroLabel.($cidadeLabel ? ", {$cidadeLabel}" : ''));

        $p1 = "{$t} é um {$tipoLabel} que combina conforto e praticidade"
            .($local ? " no bairro {$local}" : '')
            .'.';

        $p2 = collect(array_filter([
            $qtdQuartos ? "São {$qtdQuartos} quarto(s) bem distribuídos" : null,
            $areaLabel ? "com aproximadamente {$areaLabel} m² de área" : null,
        ]))->implode(', ');

        $p2 = $p2 ? ucfirst($p2).'.' : 'Ambientes funcionais e bem iluminados.';

        $p3 = 'Ideal para quem busca qualidade de vida e fácil acesso a comércio e serviços. '
            .'Agende uma visita e conheça pessoalmente todos os detalhes.';

        return "{$p1}\n\n{$p2}\n\n{$p3}";
    }

    private function leadSuggestionJson(string $context): string
    {
        preg_match('/Nome:\s*(.+)/i', $context, $nome);
        preg_match('/Estágio:\s*(.+)/i', $context, $estagio);

        $nomeLead = trim($nome[1] ?? 'cliente');
        $estagioLabel = mb_strtolower(trim($estagio[1] ?? 'novo'));

        $score = match (true) {
            str_contains($estagioLabel, 'novo') => 72,
            str_contains($estagioLabel, 'contato') => 58,
            str_contains($estagioLabel, 'visita') => 85,
            default => 65,
        };

        $mensagem = "Olá, {$nomeLead}! Vi seu interesse e gostaria de ajudar a encontrar o imóvel ideal. "
            .'Posso enviar mais fotos e agendar uma visita no melhor horário para você?';

        return json_encode([
            'score' => $score,
            'mensagem' => $mensagem,
            'proximos_passos' => [
                'Enviar mensagem em até 2 horas',
                'Confirmar imóvel de interesse',
                'Propor 2 horários para visita',
            ],
        ], JSON_UNESCAPED_UNICODE);
    }
}
