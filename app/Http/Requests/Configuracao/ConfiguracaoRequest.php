<?php

namespace App\Http\Requests\Configuracao;

use Illuminate\Foundation\Http\FormRequest;

class ConfiguracaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'slogan' => ['nullable', 'string', 'max:160'],
            'mensagem_whatsapp' => ['nullable', 'string', 'max:500'],
            'dominio_custom' => ['nullable', 'string', 'max:255'],
            'cor_primaria' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'require_2fa' => ['nullable', 'boolean'],
            'lead_round_robin' => ['nullable', 'boolean'],
            'api_allowed_ips' => ['nullable', 'string', 'max:500'],
            'sobre_texto' => ['nullable', 'string', 'max:10000'],
            'portal_zap_api_key' => ['nullable', 'string', 'max:255'],
            'portal_zap_api_url' => ['nullable', 'url', 'max:255'],
            'portal_vivareal_api_key' => ['nullable', 'string', 'max:255'],
            'portal_olx_api_key' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remover_logo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function configuracoes(): array
    {
        return [
            'whatsapp' => $this->input('whatsapp'),
            'slogan' => $this->input('slogan'),
            'mensagem_whatsapp' => $this->input('mensagem_whatsapp'),
            'cor_primaria' => $this->input('cor_primaria'),
            'require_2fa' => $this->boolean('require_2fa'),
            'require_2fa_roles' => ['dono', 'gerente'],
            'lead_round_robin' => $this->boolean('lead_round_robin', true),
            'api_allowed_ips' => filled($this->input('api_allowed_ips'))
                ? array_values(array_filter(array_map('trim', explode(',', (string) $this->input('api_allowed_ips')))))
                : [],
            'sobre_texto' => $this->input('sobre_texto'),
            'portal_zap_api_key' => $this->input('portal_zap_api_key'),
            'portal_zap_api_url' => $this->input('portal_zap_api_url'),
            'portal_vivareal_api_key' => $this->input('portal_vivareal_api_key'),
            'portal_olx_api_key' => $this->input('portal_olx_api_key'),
        ];
    }

    public function dominioCustom(): ?string
    {
        $value = $this->input('dominio_custom');

        return filled($value) ? strtolower(trim((string) $value)) : null;
    }
}
