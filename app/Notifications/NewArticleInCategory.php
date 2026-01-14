<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewArticleInCategory extends Notification
{
    public function __construct(
        public Article $article
    ) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'article_id'   => $this->article->id,
            'title'        => $this->article->title,
            'category_id'  => $this->article->category_id,
            'category'     => $this->article->category->name,
        ];
    }
}
