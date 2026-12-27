<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navegação
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'tickets' => 'Tickets',
        'departments' => 'Departamentos',
        'categories' => 'Categorias',
        'canned_responses' => 'Respostas Prontas',
        'email_channels' => 'Canais de Email',
    ],

    /*
    |--------------------------------------------------------------------------
    | Labels de Recursos
    |--------------------------------------------------------------------------
    */
    'resource' => [
        'department' => [
            'navigation_label' => 'Departamentos',
            'model_label' => 'Departamento',
            'plural_model_label' => 'Departamentos',
            'relation_managers' => [
                'operators' => 'Operadores',
            ],
        ],
        'category' => [
            'navigation_label' => 'Categorias',
            'model_label' => 'Categoria',
            'plural_model_label' => 'Categorias',
        ],
        'canned_response' => [
            'navigation_label' => 'Respostas Prontas',
            'model_label' => 'Resposta Pronta',
            'plural_model_label' => 'Respostas Prontas',
        ],
        'email_channel' => [
            'navigation_label' => 'Canais de Email',
            'model_label' => 'Canal de Email',
            'plural_model_label' => 'Canais de Email',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Campos
    |--------------------------------------------------------------------------
    */
    'fields' => [
        'reference_number' => 'Referência',
        'title' => 'Título',
        'description' => 'Descrição',
        'status' => 'Status',
        'priority' => 'Prioridade',
        'department' => 'Departamento',
        'category' => 'Categoria',
        'assigned_to' => 'Atribuído a',
        'requester' => 'Solicitante',
        'application' => 'Aplicação',
        'company' => 'Empresa',
        'created_at' => 'Criado em',
        'updated_at' => 'Atualizado em',
        'closed_at' => 'Fechado em',
        'due_at' => 'Data Limite',
        'source' => 'Origem',
        'attachments' => 'Anexos',
        'name' => 'Nome',
        'slug' => 'Slug',
        'email' => 'Email',
        'email_address' => 'Endereço de Email',
        'is_active' => 'Ativo',
        'sort_order' => 'Ordem',
        'parent_category' => 'Categoria Pai',
        'body' => 'Conteúdo',
        'driver' => 'Driver',
        'settings' => 'Configurações',
        'last_polled_at' => 'Última Verificação',
        'last_error' => 'Último Erro',
        'role' => 'Função',
        'is_internal' => 'Nota Interna',
        'internal_note' => 'Nota Interna',
        'reply' => 'Resposta',
        'tickets_count' => 'Tickets',
        'setting_key' => 'Chave',
        'setting_value' => 'Valor',
        'operator' => 'Operador',
        'other_open_tickets' => 'Outros Chamados Abertos',
        'email_notifications' => 'Notificações por E-mail',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'open' => 'Aberto',
        'pending' => 'Pendente',
        'in_progress' => 'Em Andamento',
        'on_hold' => 'Em Espera',
        'resolved' => 'Resolvido',
        'closed' => 'Fechado',
    ],

    /*
    |--------------------------------------------------------------------------
    | Prioridades
    |--------------------------------------------------------------------------
    */
    'priorities' => [
        'low' => 'Baixa',
        'medium' => 'Média',
        'high' => 'Alta',
        'urgent' => 'Urgente',
    ],

    /*
    |--------------------------------------------------------------------------
    | Enums
    |--------------------------------------------------------------------------
    */
    'enums' => [
        'department_role' => [
            'operator' => 'Operador',
            'manager' => 'Gerente',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Ações
    |--------------------------------------------------------------------------
    */
    'actions' => [
        'create_ticket' => 'Criar Ticket',
        'view_ticket' => 'Ver Ticket',
        'edit_ticket' => 'Editar Ticket',
        'close_ticket' => 'Fechar Ticket',
        'reopen_ticket' => 'Reabrir Ticket',
        'resolve_ticket' => 'Meu Problema Foi Resolvido',
        'assign_to_me' => 'Atribuir a Mim',
        'assign' => 'Atribuir',
        'unassign' => 'Desatribuir',
        'change_status' => 'Alterar Status',
        'change_priority' => 'Alterar Prioridade',
        'submit_reply' => 'Enviar Resposta ao Solicitante',
        'submit_note' => 'Salvar Nota Interna Privada',
        'use_canned_response' => 'Usar Resposta Pronta',
        'add_comment' => 'Adicionar Comentário',
        'delete' => 'Excluir',
        'restore' => 'Restaurar',
        'test_connection' => 'Testar Conexão',
        'enable_email_notifications' => 'Ativar E-mails',
        'disable_email_notifications' => 'Desativar E-mails',
    ],

    /*
    |--------------------------------------------------------------------------
    | Abas
    |--------------------------------------------------------------------------
    */
    'tabs' => [
        'all' => 'Todos',
        'my_tickets' => 'Meus Tickets',
        'unassigned' => 'Não Atribuídos',
        'open' => 'Abertos',
        'pending' => 'Pendentes',
        'in_progress' => 'Em Andamento',
        'on_hold' => 'Em Espera',
        'resolved' => 'Resolvidos',
        'closed' => 'Fechados',
    ],

    /*
    |--------------------------------------------------------------------------
    | Seções
    |--------------------------------------------------------------------------
    */
    'sections' => [
        'ticket_details' => 'Detalhes do Ticket',
        'attachments' => 'Anexos',
        'requester' => 'Solicitante',
        'ticket_metadata' => 'Informações do Chamado',
    ],

    /*
    |--------------------------------------------------------------------------
    | Deflection de Base de Conhecimento
    |--------------------------------------------------------------------------
    */
    'deflection' => [
        'heading' => 'Isso resolve seu problema?',
        'description' => 'Alguns artigos que talvez já respondam isso, com base no que você digitou até agora.',
        'empty' => 'Nenhum artigo relacionado encontrado.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Comentários
    |--------------------------------------------------------------------------
    */
    'comments' => [
        'reply' => 'Resposta',
        'note' => 'Nota',
        'internal_note' => 'Nota Interna',
        'reply_mode' => 'Modo de Resposta',
        'mode_public' => 'Resposta Pública',
        'mode_internal' => 'Nota Privada',
        'system' => 'Sistema',
        'empty' => 'Nenhum comentário ainda.',
        'reply_placeholder' => 'Escreva sua resposta...',
        'internal_note_help' => 'Notas internas são visíveis apenas para operadores e administradores.',
        'submitted' => 'Comentário enviado com sucesso.',
        'ticket_closed_message' => 'Este ticket está atualmente :status. Reabra-o para adicionar novas respostas.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    */
    'widgets' => [
        'admin_stats' => [
            'total_tickets' => 'Total de Tickets',
            'open_tickets' => 'Tickets Abertos',
            'unassigned_tickets' => 'Tickets Não Atribuídos',
            'overdue_tickets' => 'Tickets Atrasados',
            'trend_description' => ':trend em relação aos :period',
            'last_7_days' => 'últimos 7 dias',
        ],
        'user_stats' => [
            'open_tickets' => 'Tickets Abertos',
            'open_tickets_description' => 'Tickets aguardando resposta',
            'pending_tickets' => 'Tickets Pendentes',
            'pending_tickets_description' => 'Tickets em processamento',
            'resolved_tickets' => 'Tickets Resolvidos',
            'resolved_tickets_description' => 'Tickets resolvidos com sucesso',
            'total_tickets' => 'Total de Tickets',
            'total_tickets_description' => 'Todos os seus tickets',
        ],
        'tickets_by_status' => 'Tickets por Status',
        'tickets_by_priority' => [
            'heading' => 'Tickets por Prioridade',
            'dataset_label' => 'Tickets',
        ],
        'tickets_by_category' => [
            'heading' => 'Tickets por Categoria',
            'dataset_label' => 'Tickets',
        ],
        'operator_workload' => [
            'heading' => 'Carga de Trabalho por Operador',
            'pending_label' => 'Pendentes',
            'resolved_label' => 'Resolvidos',
        ],
        'my_assigned_tickets' => 'Meus Tickets Atribuídos',
    ],

    /*
    |--------------------------------------------------------------------------
    | Notificações
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'attachment_unavailable' => 'Não foi possível abrir o arquivo.',
        'ticket_created' => 'Ticket criado com sucesso.',
        'ticket_updated' => 'Ticket atualizado com sucesso.',
        'ticket_closed' => 'Ticket fechado.',
        'ticket_reopened' => 'Ticket reaberto.',
        'ticket_resolved' => 'Que bom que ajudamos! Seu ticket foi marcado como resolvido.',
        'ticket_assigned' => 'Ticket atribuído com sucesso.',
        'status_changed' => 'Status alterado com sucesso.',
        'priority_changed' => 'Prioridade alterada com sucesso.',
        'comment_added' => 'Comentário adicionado com sucesso.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Placeholders
    |--------------------------------------------------------------------------
    */
    'placeholders' => [
        'unassigned' => 'Não Atribuído',
        'no_category' => 'N/A',
        'no_department' => 'N/A',
        'all_departments' => 'Todos os Departamentos',
        'select_department' => 'Selecione um departamento',
        'select_category' => 'Selecione uma categoria',
        'select_priority' => 'Selecione uma prioridade',
        'select_status' => 'Selecione um status',
        'select_operator' => 'Selecione um operador',
        'select_canned_response' => 'Selecione uma resposta pronta',
        'root' => 'Raiz',
        'na' => 'N/A',
        'none' => 'Nenhum',
    ],

    /*
    |--------------------------------------------------------------------------
    | Estados Vazios
    |--------------------------------------------------------------------------
    */
    'empty_states' => [
        'user_heading' => 'Nenhum chamado ainda',
        'user_description' => 'Abra seu primeiro chamado e nossa equipe cuida do resto.',
        'user_action' => 'Abrir meu primeiro chamado',
        'operator_my_heading' => 'Nada atribuído a você',
        'operator_my_description' => 'Assuma um chamado na aba Não atribuídos, ou espere um chegar até você.',
        'operator_unassigned_heading' => 'Nenhum chamado não atribuído',
        'operator_unassigned_description' => 'Bom trabalho — a fila está limpa.',
        'operator_all_heading' => 'Nenhum chamado ainda',
        'operator_all_description' => 'Os chamados vão aparecer aqui assim que os solicitantes começarem a abri-los.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Relação de Operadores
    |--------------------------------------------------------------------------
    */
    'operators' => [
        'label' => 'Operadores',
        'roles' => [
            'operator' => 'Operador',
            'manager' => 'Gerente',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Drivers
    |--------------------------------------------------------------------------
    */
    'drivers' => [
        'imap' => 'IMAP',
        'mailgun' => 'Mailgun',
        'sendgrid' => 'SendGrid',
        'resend' => 'Resend',
        'postmark' => 'Postmark',
    ],

];
