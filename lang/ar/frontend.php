<?php

return [

    'nav' => [
        'articles'     => 'المقالات',
        'my_articles'  => 'مقالاتي',
        'categories'   => 'التصنيفات',
        'new_article'  => '+ مقالة جديدة',
        'login'        => 'تسجيل دخول',
    ],

    'profile' => [
        'settings'        => 'إعدادات الحساب',
        'update_password' => 'تحديث كلمة المرور',
        'delete_account'  => 'حذف الحساب',
        'logout'          => 'تسجيل خروج',
    ],

    'messages' => [
        'success' => 'تم تنفيذ العملية بنجاح',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common / Global
    |--------------------------------------------------------------------------
    */
    'common' => [
        'save'     => 'حفظ',
        'cancel'   => 'إلغاء',
        'confirm'  => 'تأكيد',
        'close'    => 'إغلاق',
        'loading'  => 'جاري التحميل...',
        'user_fallback' => 'المستخدم #:id',
        'toggle_theme' => 'تبديل الوضع',
        'search' => 'بحث',

        'navigation' => [
            'dashboard' => 'لوحة التحكم',
            'profile'   => 'الملف الشخصي',
            'logout'    => 'تسجيل الخروج',
        ],

        'logged_in' => 'تم تسجيل دخولك بنجاح 🎉',

    ],

    'states' => [
        'no_results' => 'لا توجد نتائج',
        'no_data'    => 'لا توجد بيانات',
        'error'      => 'حدث خطأ غير متوقع',
    ],

    'confirmations' => [
        'delete' => 'هل أنت متأكد من عملية الحذف؟',
        'logout' => 'هل أنت متأكد من تسجيل الخروج؟',
    ],

    /*
    |--------------------------------------------------------------------------
    | Articles
    |--------------------------------------------------------------------------
    */
    'articles' => [
        // Titles / headings
        'create_title'   => 'إنشاء مقالة',
        'create_heading' => 'إنشاء مقالة جديدة',
        'edit_title'     => 'تعديل مقالة',
        'edit_heading'   => 'تعديل مقالة',
        'index_title'    => 'المقالات',
        'index_heading'  => 'قاعدة المعرفة',
        'my_title'       => 'مقالاتي',
        'my_heading'     => 'مقالاتي',

        // Fields
        'field_title'             => 'العنوان',
        'field_short_description' => 'وصف مختصر',
        'field_category'          => 'التصنيف',
        'field_content'           => 'المحتوى',
        'field_attachment_opt'    => 'مرفق (اختياري)',
        'field_new_attachment'    => 'مرفق جديد (اختياري)',
        'current_attachment'      => 'المرفق الحالي:',

        // Placeholders
        'select_category'         => '-- اختر تصنيفاً --',
        'search_all_placeholder'  => 'ابحث في المقالات...',
        'search_my_placeholder'   => 'ابحث في مقالاتي...',
        'search_results_for'      => 'نتائج البحث عن:',

        // Buttons
        'btn_save_draft'          => 'حفظ كمسودة',
        'btn_save_submit'         => 'حفظ وإرسال للمراجعة',
        'btn_save_changes'        => 'حفظ التعديلات',
        'btn_read_more'           => 'اقرأ المزيد',
        'btn_view'                => 'عرض',
        'btn_edit'                => 'تعديل',
        'btn_submit'              => 'إرسال',
        'btn_back_to_articles'    => 'العودة إلى المقالات',
        'btn_add_comment'         => '+ إضافة تعليق',
        'btn_view_comments'       => 'عرض التعليقات',
        'btn_view_attachment'     => 'عرض المرفق',
        'btn_delete'              => 'حذف',

        // Table / labels
        'table_title'   => 'العنوان',
        'table_status'  => 'الحالة',
        'table_created' => 'تاريخ الإنشاء',
        'table_actions' => 'الخيارات',

        'no_articles'     => 'لا توجد مقالات.',
        'no_my_articles'  => 'لا توجد لديك مقالات بعد.',

        // Statuses
        'status_draft'     => 'مسودة',
        'status_pending'   => 'قيد المراجعة',
        'status_published' => 'منشور',
        'status_rejected'  => 'مرفوض',

        'category_label' => 'التصنيف:',

        'flash_created'   => 'تم إنشاء المقالة بنجاح.',
        'flash_updated'   => 'تم تحديث المقالة بنجاح.',
        'flash_submitted' => 'تم إرسال المقالة للمراجعة.',
        'flash_deleted'   => 'تم حذف المقال (يمكنك استرجاعه لاحقاً)',
        'cannot_delete_published' => 'لا يمكن حذف مقال منشور',
        'confirm_delete'  => 'هل أنت متأكد أنك تريد حذف هذا المقال؟',
        'only_editable_draft_pending' => 'يمكن تعديل المقالات المسودة أو قيد المراجعة فقط.',
        'only_draft_can_submit' => 'يمكن إرسال المقالات المسودة فقط للمراجعة.',

        // Validation - المقالات
        'Article title is required' => 'عنوان المقال مطلوب',
        'Article content is required' => 'محتوى المقال مطلوب',
        'Category is required' => 'التصنيف مطلوب',
        'Selected category does not exist' => 'التصنيف المحدد غير موجود',

    ],

    /*
    |--------------------------------------------------------------------------
    | Comments
    |--------------------------------------------------------------------------
    */
    'comments' => [
        'heading'         => 'التعليقات',
        'add_label'       => 'أضف تعليقاً',
        'add_placeholder' => 'اكتب تعليقك هنا...',
        'add_placeholder_short' => 'اكتب تعليقاً...',
        'send'            => 'إرسال',

        'none'            => 'لا توجد تعليقات بعد.',
        'confirm_delete'  => 'هل أنت متأكد من حذف هذا التعليق؟',
        'flash_added' => 'تمت إضافة التعليق بنجاح.',
        'flash_deleted' => 'تم حذف التعليق بنجاح.',

        'counter' => [
            'label'  => '{0} لا توجد تعليقات|{1} تعليق واحد|[2,*] :count تعليقات',
            'so_far' => '{0} لا توجد تعليقات بعد|{1} تعليق واحد حتى الآن|[2,*] :count تعليقات حتى الآن',
            'more'   => '+ :count تعليق إضافي… (افتح المقال لعرض الكل)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Rating
    |--------------------------------------------------------------------------
    */
    'rating' => [
        'button' => 'تقييم',

        'labels' => [
            1 => '1 - سيء جداً',
            2 => '2 - سيء',
            3 => '3 - مقبول',
            4 => '4 - جيد',
            5 => '5 - ممتاز',
        ],

        'no_ratings'      => 'لا توجد تقييمات بعد',
        'based_on_single' => 'بناءً على تقييم واحد',
        'based_on_multi'  => 'بناءً على :count تقييم',
        'avg_from'        => ':avg من 5 (بناءً على :count تقييم)',
        'flash_saved'     => 'تم حفظ تقييمك بنجاح.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */
    'categories' => [
        // Titles / headings
        'create_title'   => 'إنشاء تصنيف',
        'create_heading' => 'إنشاء تصنيف جديد',
        'edit_title'     => 'تعديل تصنيف',
        'edit_heading'   => 'تعديل تصنيف',
        'index_title'    => 'التصنيفات',
        'index_heading'  => 'التصنيفات',

        // Fields
        'field_name'        => 'الاسم',
        'field_description' => 'الوصف',

        // Placeholders
        'search_placeholder'  => 'ابحث في التصنيفات...',
        'search_results_for'  => 'نتائج البحث عن:',

        // Buttons
        'btn_save'               => 'حفظ التصنيف',
        'btn_update'             => 'تحديث التصنيف',
        'btn_new'                => '+ جديد',
        'btn_view'               => 'عرض',
        'btn_search'             => 'بحث',
        'btn_back_to_categories' => 'العودة إلى التصنيفات',

        // Messages
        'no_categories'           => 'لا توجد تصنيفات.',
        'show_articles_heading'   => 'المقالات ضمن هذا التصنيف',
        'no_articles_in_category' => 'لا توجد مقالات ضمن هذا التصنيف بعد.',
        'badge_articles'          => 'مقالات',
        'show_meta_label'         => '',
        'flash_created' => 'تم إنشاء التصنيف بنجاح.',
        'flash_updated' => 'تم تحديث التصنيف بنجاح.',
        'flash_deleted' => 'تم حذف التصنيف بنجاح.',

        'btn_edit'    => 'تعديل',
        'btn_delete'  => 'حذف',
        'confirm_delete' => 'هل أنت متأكد من حذف هذا التصنيف؟',
        'subscription_updated' => 'تم تحديث الاشتراك بنجاح',
        'subscribe'   => 'اشتراك',
        'unsubscribe' => 'إلغاء الاشتراك',

    ],

    'tags' => [
        'label'        => 'الوسوم',
        'select_help'  => 'يمكنك اختيار أكثر من وسم',
        'add_new'      => 'إضافة وسم جديد',
        'placeholder'  => 'مثال: Laravel',
        'all'          => '-- كل الوسوم --',
    ],

    'excel' => [
        'send'     => 'إرسال',
        'download' => 'تحميل المقالات',
        'import_success' => 'تم استيراد المقالات بنجاح',

    ],

    'notifications' => [
        'title'        => 'الإشعارات',
        'clear_all'    => 'مسح الكل',
        'clear_confirm' => 'هل أنت متأكد من حذف جميع الإشعارات؟',
        'none'         => 'لا توجد إشعارات بعد',
        'category'     => 'التصنيف',
        'delete_one_confirm' => 'هل تريد حذف هذا الإشعار؟',
    ],

    'emails' => [
        'welcome' => [
            'title'   => 'مرحبًا :name 🎉',
            'line_1'  => 'نورت/تِ شركتنا!',
            'line_2'  => 'كلنا حماس للعمل معك/كِ ✨',
        ],
    ],

];
