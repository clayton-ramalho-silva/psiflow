<?php

namespace App\Services;

use App\Models\Tenant;

class TenantProfileService
{
    public function getRules(Tenant $tenant): array
    {
        $isPsicologa = $tenant->profile_type === 'psicologa';
        $isPsicanalista = $tenant->profile_type === 'psicanalista';

        $terminology = $isPsicologa
            ? ['patient' => 'Paciente', 'record' => 'Prontuário', 'session' => 'Sessão']
            : ['patient' => 'Analisando', 'record' => 'Registro de Sessão', 'session' => 'Sessão'];

        $requiresCrp = $isPsicologa;

        return [
            'profile_type' => $tenant->profile_type,
            'profile' => $tenant->profile_type,

            // CRP requirements
            'requires_crp' => $requiresCrp,
            'require_crp' => $requiresCrp,
            'requires_crp_number' => $requiresCrp,
            'crp_required' => $requiresCrp,
            'crp_optional' => ! $requiresCrp,

            // CFP 06/2019 documents
            'enables_cfp_documents' => $isPsicologa,
            'enable_cfp_documents' => $isPsicologa,
            'cfp_06_2019_documents' => $isPsicologa,
            'cfp_documents_enabled' => $isPsicologa,

            // Receita Saúde
            'enables_receita_saude' => $isPsicologa,
            'enable_receita_saude' => $isPsicologa,
            'receita_saude_enabled' => $isPsicologa,
            'receita_saude_batch' => $isPsicologa,
            'receita_saude_generator' => $isPsicologa,

            // Psychological reports / attestations
            'show_psychological_reports' => $isPsicologa,
            'show_reports' => $isPsicologa,
            'show_attestations' => $isPsicologa,
            'laudos_enabled' => $isPsicologa,
            'atestados_enabled' => $isPsicologa,
            'hide_reports' => $isPsicanalista,
            'hidden_features' => $isPsicanalista ? ['laudos', 'atestados', 'receita_saude'] : [],

            // Terminology
            'terminology' => $terminology,
            'terms' => $terminology,
            'labels' => $terminology,

            // Feature flags convenience
            'features' => [
                'crp_required' => $requiresCrp,
                'cfp_documents' => $isPsicologa,
                'receita_saude' => $isPsicologa,
                'psychological_reports' => $isPsicologa,
            ],
        ];
    }
}
