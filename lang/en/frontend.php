<?php

return [

    'nav' => [
        'articles'     => 'Articles',
        'my_articles'  => 'My Articles',
        'categories'   => 'Categories',
        'new_article'  => '+ New Article',
        'login'        => 'Login',
    ],

    'profile' => [
        'settings'        => 'Profile Settings',
        'update_password' => 'Update Password',
        'delete_account'  => 'Delete Account',
        'logout'          => 'Logout',
    ],

    'messages' => [
        'success' => 'Operation completed successfully',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common / Global
    |--------------------------------------------------------------------------
    */
    'common' => [
        'save'     => 'Save',
        'cancel'   => 'Cancel',
        'confirm'  => 'Confirm',
        'close'    => 'Close',
        'loading'  => 'Loading...',
        'user_fallback' => 'User #:id',
        'toggle_theme' => 'Toggle theme',
        'search' => 'Search',

        'navigation' => [
            'dashboard' => 'Dashboard',
            'profile'   => 'Profile',
            'logout'    => 'Log out',
        ],

        'logged_in' => "You're logged in!",
    ],

    'states' => [
        'no_results' => 'No results found',
        'no_data'    => 'No data available',
        'error'      => 'An unexpected error occurred',
    ],

    'confirmations' => [
        'delete' => 'Are you sure you want to delete?',
        'logout' => 'Are you sure you want to logout?',
    ],

    /*
    |--------------------------------------------------------------------------
    | Articles
    |--------------------------------------------------------------------------
    */
    'articles' => [
        // Titles / headings
        'create_title'   => 'Create Article',
        'create_heading' => 'Create New Article',
        'edit_title'     => 'Edit Article',
        'edit_heading'   => 'Edit Article',
        'index_title'    => 'Articles',
        'my_title'       => 'My Articles',
        'my_heading'     => 'My Articles',

        // Fields
        'field_title'             => 'Title',
        'field_short_description' => 'Short Description',
        'field_category'          => 'Category',
        'field_content'           => 'Content',
        'field_attachment_opt'    => 'Attachment (optional)',
        'field_new_attachment'    => 'New Attachment (optional)',
        'current_attachment'      => 'Current Attachment:',

        // Placeholders
        'select_category'         => '-- Select Category --',
        'search_all_placeholder'  => 'Search articles...',
        'search_my_placeholder'   => 'Search my articles...',
        'search_results_for'      => 'Search results for:',

        // Buttons
        'btn_save_draft'          => 'Save as Draft',
        'btn_save_submit'         => 'Save & Submit for Review',
        'btn_save_changes'        => 'Save Changes',
        'btn_read_more'           => 'Read More',
        'btn_view'                => 'View',
        'btn_edit'                => 'Edit',
        'btn_submit'              => 'Submit',
        'btn_back_to_articles'    => 'Back to Articles',
        'btn_add_comment'         => '+ Add Comment',
        'btn_view_comments'       => 'View Comments',
        'btn_view_attachment'     => 'View Attachment',
        'btn_delete'              => 'Delete',

        // Table / labels
        'table_title'   => 'Title',
        'table_status'  => 'Status',
        'table_created' => 'Created',
        'table_actions' => 'Actions',

        'no_articles'     => 'No articles found.',
        'no_my_articles'  => 'You have no articles yet.',

        // Statuses
        'status_draft'     => 'Draft',
        'status_pending'   => 'Pending',
        'status_published' => 'Published',
        'status_rejected'  => 'Rejected',

        'category_label' => 'Category:',

        'flash_created'   => 'Article created successfully.',
        'flash_updated'   => 'Article updated successfully.',
        'flash_submitted' => 'Article submitted for review.',
        'flash_deleted'   => 'Article deleted (You can restore it later)',
        'cannot_delete_published' => 'Cannot delete a published article',
        'confirm_delete'  => 'Are you sure you want to delete this article?',
        'only_editable_draft_pending' => 'Only draft or pending articles can be edited.',
        'only_draft_can_submit' => 'Only draft articles can be submitted for review.',

        // Validation - Articles
        'Article title is required' => 'Article title is required',
        'Article content is required' => 'Article content is required',
        'Category is required' => 'Category is required',
        'Selected category does not exist' => 'Selected category does not exist',

    ],


    /*
    |--------------------------------------------------------------------------
    | Comments
    |--------------------------------------------------------------------------
    */
    'comments' => [
        'heading'         => 'Comments',
        'add_label'       => 'Add a comment',
        'add_placeholder' => 'Write your comment here...',
        'add_placeholder_short' => 'Write a comment...',
        'send'            => 'Send',

        'none'            => 'No comments yet.',
        'confirm_delete'  => 'Delete this comment?',
        'flash_added' => 'Comment added successfully.',
        'flash_deleted' => 'Comment deleted successfully.',

        'counter' => [
            'label'  => '{0} No comments|{1} 1 comment|[2,*] :count comments',
            'so_far' => '{0} No comments yet|{1} 1 comment so far|[2,*] :count comments so far',
            'more'   => '+ :count more comments… (open article to see all)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Rating
    |--------------------------------------------------------------------------
    */
    'rating' => [
        'button' => 'Rate',

        'labels' => [
            1 => '1 - Very bad',
            2 => '2 - Bad',
            3 => '3 - Okay',
            4 => '4 - Good',
            5 => '5 - Excellent',
        ],

        'no_ratings'      => 'No rating yet',
        'based_on_single' => 'Based on 1 rating',
        'based_on_multi'  => 'Based on :count ratings',
        'avg_from'        => ':avg/5 (from :count ratings)',
        'flash_saved'     => 'Your rating has been saved.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */
    'categories' => [
        // Titles / headings
        'create_title'   => 'Create Category',
        'create_heading' => 'Create New Category',
        'edit_title'     => 'Edit Category',
        'edit_heading'   => 'Edit Category',
        'index_title'    => 'Categories',
        'index_heading'  => 'Categories',

        // Fields
        'field_name'        => 'Name',
        'field_description' => 'Description',

        // Placeholders
        'search_placeholder'  => 'Search categories...',
        'search_results_for'  => 'Search results for:',

        // Buttons
        'btn_save'               => 'Save Category',
        'btn_update'             => 'Update Category',
        'btn_new'                => '+ New',
        'btn_view'               => 'View',
        'btn_search'             => 'Search',
        'btn_back_to_categories' => 'Back to Categories',

        // Messages
        'no_categories'           => 'No categories found.',
        'show_articles_heading'   => 'Articles in this category',
        'no_articles_in_category' => 'No articles in this category yet.',
        'badge_articles'          => 'articles',
        'show_meta_label'         => '',
        'flash_created' => 'Category created successfully.',
        'flash_updated' => 'Category updated successfully.',
        'flash_deleted' => 'Category deleted successfully.',

        'btn_edit'    => 'Edit',
        'btn_delete'  => 'Delete',
        'confirm_delete' => 'Are you sure you want to delete this category?',
        'subscription_updated' => 'Subscription updated',
        'subscribe'   => 'Subscribe',
        'unsubscribe' => 'Unsubscribe',

    ],

    'tags' => [
        'label'        => 'Tags',
        'select_help'  => 'You can select multiple tags',
        'add_new'      => 'Add new tag',
        'placeholder'  => 'Example: Laravel',
        'all'          => '-- All Tags --',
    ],

    'excel' => [
        'send'     => 'Send',
        'download' => 'Download Articles',
        'import_success' => 'Articles imported successfully',

    ],

    'notifications' => [
        'title'        => 'Notifications',
        'clear_all'    => 'Clear all',
        'clear_confirm' => 'Delete all notifications?',
        'none'         => 'No notifications yet',
        'category'     => 'Category',
        'delete_one_confirm' => 'Delete this notification?',
    ],

    'emails' => [
        'welcome' => [
            'title'   => 'Welcome :name 🎉',
            'line_1'  => 'We’re happy to have you with us!',
            'line_2'  => 'Excited to work with you ✨',
        ],
    ],

];
