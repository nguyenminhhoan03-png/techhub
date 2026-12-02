<?php

declare(strict_types=1);

namespace Presentation\WebsiteBuilder\Requests;

use Application\WebsiteBuilder\Services\Templates\IndustryTemplateProvider;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateWebsiteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $rawDomain = trim((string) $this->input('custom_domain', ''));
        if ('' !== $rawDomain) {
            $cleaned = preg_replace('#^https?://#i', '', $rawDomain) ?? $rawDomain;
            $cleaned = explode('/', $cleaned)[0];
            $cleaned = mb_strtolower(trim($cleaned));
            $this->merge(['custom_domain' => '' !== $cleaned ? $cleaned : null]);
        } else {
            $this->merge(['custom_domain' => null]);
        }

        $rawSub = trim((string) $this->input('subdomain', ''));
        if ('' === $rawSub) {
            $this->merge(['subdomain' => null]);
        }
    }

    public function rules(): array
    {
        $allowedTemplates = array_merge(['default'], array_keys(IndustryTemplateProvider::catalog()));

        return [
            'name'          => ['required', 'string', 'min:2', 'max:150'],
            'subdomain'     => ['nullable', 'string', 'min:3', 'max:63', 'regex:/^[a-z0-9\-]+$/i'],
            'custom_domain' => ['nullable', 'string', 'max:253', 'regex:/^([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/i', 'unique:website_domains,domain'],
            'template'      => ['nullable', 'string', Rule::in($allowedTemplates)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Tên website là bắt buộc.',
            'subdomain.regex'      => 'Subdomain chỉ được chứa chữ cái, số và dấu gạch ngang (-).',
            'custom_domain.regex'  => 'Tên miền riêng không hợp lệ (ví dụ: tenmiencuaban.com).',
            'custom_domain.unique' => 'Tên miền riêng này đã được gắn cho một website khác.',
        ];
    }
}
