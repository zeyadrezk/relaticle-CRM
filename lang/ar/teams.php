<?php

declare(strict_types=1);

return [
    'form' => [
        'team_name' => [
            'label' => 'اسم الفريق',
        ],
        'email' => [
            'label' => 'البريد الإلكتروني',
        ],
    ],

    'sections' => [
        'update_team_name' => [
            'title' => 'اسم الفريق',
            'description' => 'اسم الفريق ومعلومات المالك.',
        ],
        'add_team_member' => [
            'title' => 'إضافة عضو للفريق',
            'description' => 'أضف عضواً جديداً إلى فريقك للتعاون معك.',
            'notice' => 'يرجى تقديم البريد الإلكتروني للشخص الذي ترغب في إضافته إلى هذا الفريق.',
        ],
        'team_members' => [
            'title' => 'أعضاء الفريق',
            'description' => 'جميع الأشخاص الذين هم جزء من هذا الفريق.',
        ],
        'pending_team_invitations' => [
            'title' => 'دعوات الفريق المعلقة',
            'description' => 'تم دعوة هؤلاء الأشخاص إلى فريقك وتم إرسال دعوة بالبريد الإلكتروني. يمكنهم الانضمام للفريق من خلال قبول الدعوة.',
        ],
        'delete_team' => [
            'title' => 'حذف الفريق',
            'description' => 'حذف هذا الفريق نهائياً.',
            'notice' => 'بمجرد حذف الفريق، سيتم حذف جميع موارده وبياناته نهائياً. قبل حذف هذا الفريق، يرجى تحميل أي بيانات أو معلومات ترغب في الاحتفاظ بها.',
        ],
    ],

    'actions' => [
        'save' => 'حفظ',
        'add_team_member' => 'إضافة',
        'update_team_role' => 'إدارة الدور',
        'remove_team_member' => 'إزالة',
        'leave_team' => 'مغادرة',
        'resend_team_invitation' => 'إعادة إرسال',
        'cancel_team_invitation' => 'إلغاء',
        'delete_team' => 'حذف الفريق',
    ],

    'notifications' => [
        'save' => [
            'success' => 'تم الحفظ.',
        ],
        'team_invitation_sent' => [
            'success' => 'تم إرسال دعوة الفريق.',
        ],
        'team_invitation_cancelled' => [
            'success' => 'تم إلغاء دعوة الفريق.',
        ],
        'team_member_removed' => [
            'success' => 'تم إزالة عضو الفريق.',
        ],
        'leave_team' => [
            'success' => 'لقد غادرت الفريق.',
        ],
        'team_deleted' => [
            'success' => 'تم حذف الفريق!',
        ],
        'permission_denied' => [
            'cannot_update_team_member' => 'ليس لديك إذن لتحديث عضو الفريق هذا.',
            'cannot_leave_team' => 'لا يمكنك مغادرة فريق قمت بإنشائه.',
            'cannot_remove_team_member' => 'ليس لديك إذن لإزالة عضو الفريق هذا.',
        ],
    ],

    'validation' => [
        'email_already_invited' => 'تمت دعوة هذا المستخدم بالفعل إلى الفريق.',
    ],

    'modals' => [
        'leave_team' => [
            'notice' => 'هل أنت متأكد من رغبتك في مغادرة هذا الفريق؟',
        ],
        'delete_team' => [
            'notice' => 'هل أنت متأكد من رغبتك في حذف هذا الفريق؟ بمجرد حذف الفريق، سيتم حذف جميع موارده وبياناته نهائياً.',
        ],
    ],

    'edit_team' => 'تعديل الفريق',
];
