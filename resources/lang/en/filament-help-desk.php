<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Navigation
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'tickets' => 'Tickets',
        'departments' => 'Departments',
        'categories' => 'Categories',
        'canned_responses' => 'Canned Responses',
        'email_channels' => 'Email Channels',
    ],

    /*
    |--------------------------------------------------------------------------
    | Resource Labels
    |--------------------------------------------------------------------------
    */
    'resource' => [
        'department' => [
            'navigation_label' => 'Departments',
            'model_label' => 'Department',
            'plural_model_label' => 'Departments',
            'relation_managers' => [
                'operators' => 'Operators',
            ],
        ],
        'category' => [
            'navigation_label' => 'Categories',
            'model_label' => 'Category',
            'plural_model_label' => 'Categories',
        ],
        'canned_response' => [
            'navigation_label' => 'Canned Responses',
            'model_label' => 'Canned Response',
            'plural_model_label' => 'Canned Responses',
        ],
        'email_channel' => [
            'navigation_label' => 'Email Channels',
            'model_label' => 'Email Channel',
            'plural_model_label' => 'Email Channels',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fields
    |--------------------------------------------------------------------------
    */
    'fields' => [
        'reference_number' => 'Reference',
        'title' => 'Title',
        'description' => 'Description',
        'status' => 'Status',
        'priority' => 'Priority',
        'department' => 'Department',
        'category' => 'Category',
        'assigned_to' => 'Assigned To',
        'requester' => 'Requester',
        'application' => 'Application',
        'company' => 'Company',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
        'closed_at' => 'Closed At',
        'due_at' => 'Due Date',
        'source' => 'Source',
        'attachments' => 'Attachments',
        'name' => 'Name',
        'slug' => 'Slug',
        'email' => 'Email',
        'email_address' => 'Email Address',
        'is_active' => 'Active',
        'sort_order' => 'Sort Order',
        'parent_category' => 'Parent Category',
        'body' => 'Content',
        'driver' => 'Driver',
        'settings' => 'Settings',
        'last_polled_at' => 'Last Polled',
        'last_error' => 'Last Error',
        'role' => 'Role',
        'is_internal' => 'Internal Note',
        'internal_note' => 'Internal Note',
        'reply' => 'Reply',
        'tickets_count' => 'Tickets',
        'setting_key' => 'Key',
        'setting_value' => 'Value',
        'operator' => 'Operator',
        'other_open_tickets' => 'Other Open Tickets',
        'email_notifications' => 'Email Notifications',
    ],

    /*
    |--------------------------------------------------------------------------
    | Statuses
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'open' => 'Open',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'on_hold' => 'On Hold',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ],

    /*
    |--------------------------------------------------------------------------
    | Priorities
    |--------------------------------------------------------------------------
    */
    'priorities' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ],

    /*
    |--------------------------------------------------------------------------
    | Enums
    |--------------------------------------------------------------------------
    */
    'enums' => [
        'department_role' => [
            'operator' => 'Operator',
            'manager' => 'Manager',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Actions
    |--------------------------------------------------------------------------
    */
    'actions' => [
        'create_ticket' => 'Create Ticket',
        'view_ticket' => 'View Ticket',
        'edit_ticket' => 'Edit Ticket',
        'close_ticket' => 'Close Ticket',
        'reopen_ticket' => 'Reopen Ticket',
        'resolve_ticket' => 'My Problem Is Solved',
        'assign_to_me' => 'Assign to Me',
        'assign' => 'Assign',
        'unassign' => 'Unassign',
        'change_status' => 'Change Status',
        'change_priority' => 'Change Priority',
        'submit_reply' => 'Send Reply to Requester',
        'submit_note' => 'Save Private Internal Note',
        'use_canned_response' => 'Use Canned Response',
        'add_comment' => 'Add Comment',
        'delete' => 'Delete',
        'restore' => 'Restore',
        'test_connection' => 'Test Connection',
        'enable_email_notifications' => 'Enable Emails',
        'disable_email_notifications' => 'Disable Emails',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tabs
    |--------------------------------------------------------------------------
    */
    'tabs' => [
        'all' => 'All',
        'my_tickets' => 'My Tickets',
        'unassigned' => 'Unassigned',
        'open' => 'Open',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'on_hold' => 'On Hold',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sections
    |--------------------------------------------------------------------------
    */
    'sections' => [
        'ticket_details' => 'Ticket Details',
        'attachments' => 'Attachments',
        'requester' => 'Requester',
        'ticket_metadata' => 'Ticket Info',
    ],

    /*
    |--------------------------------------------------------------------------
    | Knowledge Base Deflection
    |--------------------------------------------------------------------------
    */
    'deflection' => [
        'heading' => 'Does this solve your problem?',
        'description' => 'A few articles that might already answer this, based on what you have typed so far.',
        'empty' => 'No related articles found.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Comments
    |--------------------------------------------------------------------------
    */
    'comments' => [
        'reply' => 'Reply',
        'note' => 'Note',
        'internal_note' => 'Internal Note',
        'reply_mode' => 'Reply Mode',
        'mode_public' => 'Public Reply',
        'mode_internal' => 'Private Note',
        'system' => 'System',
        'empty' => 'No comments yet.',
        'reply_placeholder' => 'Write your reply...',
        'internal_note_help' => 'Internal notes are only visible to operators and admins.',
        'submitted' => 'Comment submitted successfully.',
        'ticket_closed_message' => 'This ticket is currently :status. Reopen it to add new replies.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    */
    'widgets' => [
        'admin_stats' => [
            'total_tickets' => 'Total Tickets',
            'open_tickets' => 'Open Tickets',
            'unassigned_tickets' => 'Unassigned Tickets',
            'overdue_tickets' => 'Overdue Tickets',
            'trend_description' => ':trend from :period',
            'last_7_days' => 'last 7 days',
        ],
        'user_stats' => [
            'open_tickets' => 'Open Tickets',
            'open_tickets_description' => 'Tickets awaiting response',
            'pending_tickets' => 'Pending Tickets',
            'pending_tickets_description' => 'Tickets being processed',
            'resolved_tickets' => 'Resolved Tickets',
            'resolved_tickets_description' => 'Successfully resolved tickets',
            'total_tickets' => 'Total Tickets',
            'total_tickets_description' => 'All your tickets',
        ],
        'tickets_by_status' => 'Tickets by Status',
        'tickets_by_priority' => [
            'heading' => 'Tickets by Priority',
            'dataset_label' => 'Tickets',
        ],
        'tickets_by_category' => [
            'heading' => 'Tickets by Category',
            'dataset_label' => 'Tickets',
        ],
        'operator_workload' => [
            'heading' => 'Operator Workload',
            'pending_label' => 'Pending',
            'resolved_label' => 'Resolved',
        ],
        'my_assigned_tickets' => 'My Assigned Tickets',
    ],

    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'attachment_unavailable' => 'The file could not be opened.',
        'ticket_created' => 'Ticket created successfully.',
        'ticket_updated' => 'Ticket updated successfully.',
        'ticket_closed' => 'Ticket closed.',
        'ticket_reopened' => 'Ticket reopened.',
        'ticket_resolved' => 'Glad we could help! Your ticket is marked resolved.',
        'ticket_assigned' => 'Ticket assigned successfully.',
        'status_changed' => 'Status changed successfully.',
        'priority_changed' => 'Priority changed successfully.',
        'comment_added' => 'Comment added successfully.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Placeholders
    |--------------------------------------------------------------------------
    */
    'placeholders' => [
        'unassigned' => 'Unassigned',
        'no_category' => 'N/A',
        'no_department' => 'N/A',
        'all_departments' => 'All Departments',
        'select_department' => 'Select a department',
        'select_category' => 'Select a category',
        'select_priority' => 'Select a priority',
        'select_status' => 'Select a status',
        'select_operator' => 'Select an operator',
        'select_canned_response' => 'Select a canned response',
        'root' => 'Root',
        'na' => 'N/A',
        'none' => 'None',
    ],

    /*
    |--------------------------------------------------------------------------
    | Empty States
    |--------------------------------------------------------------------------
    */
    'empty_states' => [
        'user_heading' => 'No tickets yet',
        'user_description' => 'Open your first ticket and our team will take it from there.',
        'user_action' => 'Create my first ticket',
        'operator_my_heading' => 'Nothing assigned to you',
        'operator_my_description' => 'Claim a ticket from the Unassigned tab, or wait for one to come your way.',
        'operator_unassigned_heading' => 'No unassigned tickets',
        'operator_unassigned_description' => 'Nice work — the queue is clear.',
        'operator_all_heading' => 'No tickets yet',
        'operator_all_description' => 'Tickets will show up here once requesters start opening them.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Operators Relation
    |--------------------------------------------------------------------------
    */
    'operators' => [
        'label' => 'Operators',
        'roles' => [
            'operator' => 'Operator',
            'manager' => 'Manager',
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
