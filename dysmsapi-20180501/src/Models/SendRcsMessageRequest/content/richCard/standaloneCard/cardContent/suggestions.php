<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\reply;

class suggestions extends Model
{
    /**
     * @var action
     */
    public $action;

    /**
     * @var reply
     */
    public $reply;

    /**
     * @var string
     */
    public $suggestionDisplay;
    protected $_name = [
        'action' => 'Action',
        'reply' => 'Reply',
        'suggestionDisplay' => 'SuggestionDisplay',
    ];

    public function validate()
    {
        if (null !== $this->action) {
            $this->action->validate();
        }
        if (null !== $this->reply) {
            $this->reply->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->action) {
            $res['Action'] = null !== $this->action ? $this->action->toArray($noStream) : $this->action;
        }

        if (null !== $this->reply) {
            $res['Reply'] = null !== $this->reply ? $this->reply->toArray($noStream) : $this->reply;
        }

        if (null !== $this->suggestionDisplay) {
            $res['SuggestionDisplay'] = $this->suggestionDisplay;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['Action'])) {
            $model->action = action::fromMap($map['Action']);
        }

        if (isset($map['Reply'])) {
            $model->reply = reply::fromMap($map['Reply']);
        }

        if (isset($map['SuggestionDisplay'])) {
            $model->suggestionDisplay = $map['SuggestionDisplay'];
        }

        return $model;
    }
}
