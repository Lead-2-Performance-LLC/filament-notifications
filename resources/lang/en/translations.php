<?php

return [
    'messages' => [
        'editing-not-allowed' => 'You cannot edit this notification, since it has already been sent.',
    ],

    'general' => [
        'words' => [
            'notification-class' => 'Notification class',
            'notifiable-type' => 'Notifiable (recipient) type',
            'notifiable' => 'Recipient',
            'notifiables' => 'Recipients',
            'read_at' => 'Read at',
            'created_at' => 'Sent at',
            'new' => 'NEW',
            'inbox' => 'Inbox',
            'read' => 'Read',
            'all' => 'All',
            'not-read' => 'Unread',
            'done' => 'Done',
            'not-done' => 'Not done',
            'bookmarked' => 'Bookmarked',
            'not-bookmarked' => 'Not bookmarked',
            'title' => 'Title',
            'message' => 'Message',
            'on-demand notification' => 'Dynamic notification',
            'primary' => 'Primary',
            'warning' => 'Warning',
            'danger' => 'Danger',
            'icon' => 'Icon',
            'icon-color' => 'Icon color',
            'actions' => 'Actions',
        ],

        'phrases' => [
            'mark-as-read' => 'Mark as read',
            'mark-as-unread' => 'Mark as unread',
            'mark-as-done' => 'Mark as done',
            'mark-as-not-done' => 'Mark as not done',
            'mark-as-bookmarked' => 'Bookmark',
            'mark-as-not-bookmarked' => 'Remove bookmark',
            'select-all' => 'Select all',
            'view' => 'View',
        ],
    ],

    'pages' => [
        'notifications' => [
            'title' => 'Notifications',
            'table' => [
                'columns' => [
                    'icon' => [
                        'label' => 'Icon',
                    ],
                    'message' => [
                        'label' => 'Message',
                    ],
                    'badge' => [
                        'label' => 'Badge',
                    ],
                    'created_at' => [
                        'label' => 'Created at',
                    ],
                ],
                'filters' => [
                    'read' => [
                        'label' => 'Read',
                    ],
                    'done' => [
                        'label' => 'Done',
                    ],
                    'bookmarked' => [
                        'label' => 'Bookmarked',
                    ],
                ],
            ],
        ],
    ],

    'resources' => [
        'notification-resource' => [
            'form' => [
                'schema' => [
                    'basics' => [
                        'heading' => 'Basics',
                        'description' => 'Define the basic settings of the notification, like the type and recipient(s).',
                        'schema' => [
                            'notification_class' => [
                                'label' => 'Notification',
                                'helper_text' => 'Select the type of notification that you want to send.',
                            ],
                            'notifiable_group' => [
                                'label' => 'Notifiable (recipient) group',
                                'helper_text' => 'Optionally, select a group that you want to limit the recipient selection to.',
                            ],
                            'notifiable_type' => [
                                'label' => 'Notifiable (recipient) type',
                                'helper_text' => 'Select the type of recipient that you want the notification to send to.',
                            ],
                            'recipients' => [
                                'label' => 'Recipient settings',
                            ],
                            'notifiables' => [
                                'label' => 'Recipient(s)',
                                'helper_text' => 'Select the recipients you want to send the notification so.',
                            ],
                            'select_all_notifiables' => [
                                'label' => 'Select all recipients',
                            ],
                        ],
                    ],
                    'notification' => [
                        'heading' => 'Configure',
                        'description' => 'Configure the notification selected using the provided form.',
                    ],
                ],
            ],
        ],
    ],
];
